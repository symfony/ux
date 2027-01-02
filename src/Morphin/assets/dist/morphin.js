const VIEW = Symbol();
const NODE = Symbol();
function read(view, key) {
	const form = view[NODE];
	return Reflect.get(Object.getPrototypeOf(form), key, form);
}
function write(view, key, value) {
	const form = view[NODE];
	return Reflect.set(Object.getPrototypeOf(form), key, value, form);
}
const fallback = new Proxy(Object.create(null), {
	get(_target, key, view) {
		const member = read(view, key);
		if (typeof member !== "function") return member;
		const method = member.bind(view[NODE]);
		Object.defineProperty(view, key, { value: method });
		return method;
	},
	set(_target, key, value, view) {
		return write(view, key, value);
	}
});
const formView = Object.create(fallback);
for (const key of [
	"nodeType",
	"namespaceURI",
	"localName",
	"ownerDocument",
	"id",
	"attributes",
	"parentNode",
	"parentElement",
	"firstChild",
	"lastChild",
	"previousSibling",
	"nextSibling",
	"firstElementChild",
	"nextElementSibling",
	"childNodes"
]) Object.defineProperty(formView, key, {
	get() {
		return read(this, key);
	},
	set: key === "id" ? function(value) {
		if (!write(this, key, value)) throw TypeError("Cannot write the form ID");
	} : void 0
});
function dom(node) {
	const form = node;
	if (form?.[Symbol.toStringTag] !== "HTMLFormElement") return node;
	return form[VIEW] || Object.defineProperty(form, VIEW, { value: Object.defineProperty(Object.create(formView), NODE, { value: form }) })[VIEW];
}
const key = (node) => {
	const view = dom(node);
	return view?.nodeType === 1 && view.id || null;
};
const compatibleNodes = (rawA, rawB, a = dom(rawA), b = dom(rawB)) => a.nodeType === b.nodeType && a.localName === b.localName && a.namespaceURI === b.namespaceURI;
const content = (node, view = dom(node)) => view.localName === "template" && view.namespaceURI === "http://www.w3.org/1999/xhtml" ? view.content : node;
const emptyRegistry = /* @__PURE__ */ new Map();
function record(node, state) {
	let entry = state._nodes.get(node);
	if (!entry) {
		if (state._nodes === emptyRegistry) state._nodes = /* @__PURE__ */ new Map();
		state._nodes.set(node, entry = {});
	}
	return entry;
}
function claim(target, node, state) {
	const entry = record(target, state);
	if (entry._match) record(entry._match, state)._claims--;
	state._matchCount = true;
	entry._match = node;
	const source = record(node, state);
	source._claims = (source._claims || 0) + 1;
}
const rule = (r) => typeof r === "string" ? (n) => !!dom(n).matches?.(r) : r ? (n) => dom(n).nodeType === 1 && r(n) : null;
function discard(node, state) {
	if (!state._beforeRemove || state._beforeRemove(node) !== false) dom(node).remove();
}
function keepsNode(node, state) {
	if (!state._keepMissing || dom(node).nodeType !== 1) return false;
	const entry = state._nodes.get(node);
	if (entry?._keep !== void 0) return entry._keep;
	const keep = !!state._keepMissing(node);
	if (keep || entry) (entry || record(node, state))._keep = keep;
	return keep;
}
const d = dom;
const NONE = Object.freeze({});
const ONE_ROOT = "morph() must produce one root node";
const PROBE = "template,[data-morphin=\"false\"]";
const OPTIONS = [
	"key",
	"skip",
	"keepAttributes",
	"skipContent",
	"replaceContent",
	"keepValue",
	"keepMissing",
	"beforeUpdate",
	"beforeAdd",
	"beforeRemove",
	"onWarning"
];
const warning = (w) => console.warn("Morphin: " + w.message, w.details);
const controlSelector = "template,input,textarea,select,option";
const controlName = /^(?:template|input|textarea|select|option)$/i;
const children = (n) => d(content(n)).childNodes;
const isControlElement = (v) => v.nodeType === 1 && controlName.test(v.localName);
const hasControls = (n) => {
	const view = d(n);
	return isControlElement(view) || view.firstElementChild && view.querySelector(controlSelector);
};
const live = (v, tag) => tag === "select" ? Array.from(v.selectedOptions, (n) => n.value) : tag === "input" && v.type !== "file" || tag === "textarea" ? [v.value, v.checked] : null;
function restore(v, state) {
	if (v.localName === "select") {
		for (const n of v.options) n.selected = state.includes(n.value);
		return;
	}
	if (v.value !== state[0]) v.value = state[0];
	if (v.checked !== state[1]) v.checked = state[1];
}
function increasing(seq, positions) {
	const tails = [];
	const previous = [];
	for (let i = 0; i < seq.length; i++) {
		let low = 0;
		let high = tails.length;
		while (low < high) {
			const mid = low + high >> 1;
			if (seq[tails[mid]] < seq[i]) low = mid + 1;
			else high = mid;
		}
		previous[i] = low ? tails[low - 1] : -1;
		tails[low] = i;
	}
	const result = [];
	for (let i = tails.length ? tails[tails.length - 1] : -1; i >= 0; i = previous[i]) result.push(positions[i]);
	return result;
}
const OUTER_TAG = /^(?:\s|<!--(?:(?!-->)[\s\S])*-->|<!doctype[^>]*>)*<(html|head|body)(?=[\s/>])/i;
const HOLDS_HTML = /^(?:foreignObject|desc|title|mi|mo|mn|ms|mtext)$/;
const ROOT_TAIL = /^(?:\s|<!--(?:(?!-->)[\s\S])*-->|<\/html\s*>)*$/i;
const foreign = {
	"http://www.w3.org/2000/svg": "svg",
	"http://www.w3.org/1998/Math/MathML": "math"
};
function parseHTML(current, mode, doc, markup, template = doc.createElement("template")) {
	const local = current.localName;
	const space = current.namespaceURI;
	const outer = space === "http://www.w3.org/1999/xhtml" && OUTER_TAG.exec(markup)?.[1].toLowerCase();
	if (outer && (mode ? outer === local : local === "html")) {
		const parsed = new (doc.defaultView ?? window).DOMParser().parseFromString(markup, "text/html");
		for (const noscript of parsed.querySelectorAll("noscript")) noscript.textContent = noscript.innerHTML;
		const fragment = parsed.createDocumentFragment();
		const root = parsed.documentElement;
		if (!mode) fragment.append(...root.childNodes);
		else {
			const tail = markup.split(new RegExp("</" + outer, "i")).slice(1).pop();
			if (tail !== void 0 && !ROOT_TAIL.test(tail.slice(tail.indexOf(">") + 1))) throw TypeError(ONE_ROOT);
			fragment.append(outer === "html" ? root : root.querySelector(":scope > " + outer));
		}
		return fragment;
	}
	const wrapper = space && foreign[space];
	const holdsHTML = !mode && (HOLDS_HTML.test(local) || local === "annotation-xml" && /html/i.test(current.getAttribute("encoding") ?? ""));
	if (wrapper && !holdsHTML && !(mode && local === wrapper)) {
		template.innerHTML = `<${wrapper}>${markup}</${wrapper}>`;
		const content = template.content;
		if (content.childNodes.length === 1) {
			content.replaceChildren(...content.firstChild.childNodes);
			return content;
		}
	}
	template.innerHTML = markup;
	return template.content;
}
const parsers = /* @__PURE__ */ new WeakMap();
var Morph = class Morph {
	constructor(current, options, o, owned, special) {
		const k = o.key;
		if (k === "") throw TypeError("morph() key must be a non-empty attribute name or a function");
		const attr = k == null ? "id" : typeof k === "string" ? k : null;
		const skip = o.skip;
		const inner = o.skipContent;
		this._owned = owned;
		this._nodes = emptyRegistry;
		this._matchCount = false;
		this._keySelector = attr === "id" ? "[id]" : attr && /^[a-z_][a-z0-9_-]*$/i.test(attr) ? "[" + attr + "]" : null;
		this._key = attr === "id" ? key : attr ? (n) => {
			const v = d(n);
			return v?.nodeType === 1 && v.getAttribute(attr) || null;
		} : (n) => {
			if (d(n)?.nodeType !== 1) return null;
			const value = k(n);
			return typeof value === "string" && value !== "" ? value : null;
		};
		this._beforeUpdate = o.beforeUpdate;
		this._beforeAdd = o.beforeAdd;
		this._beforeRemove = o.beforeRemove;
		this._keepMissing = options ? rule(o.keepMissing) : null;
		this._skip = skip == null ? null : rule(skip);
		const names = o.keepAttributes;
		if (typeof names === "function") this._attributes = (a, av, bv) => Morph.prototype._attributes.call(this, a, av, bv, names);
		else if (names?.length) {
			const kept = new Set(names);
			const keep = (_, name) => kept.has(name);
			this._attributes = (a, av, bv) => Morph.prototype._attributes.call(this, a, av, bv, keep);
		}
		this._skipContent = options ? rule(inner) : null;
		this._replace = options ? rule(o.replaceContent) : null;
		this._keep = options ? o.keepValue === true ? () => true : rule(o.keepValue || null) : null;
		this._probe = !this._keySelector || typeof skip === "function" || typeof inner === "function" ? null : (skip == null ? PROBE : "template," + skip) + (inner ? "," + inner : "");
		this._pending = null;
		this._selections = null;
		this._radios = null;
		this._forced = null;
		this._simple = !options;
		this._current = current;
		this._special = special;
		this._unkeyed = false;
		this._duplicates = null;
		this._round = 0;
	}
	_keepRadios(root) {
		const radios = root.querySelectorAll?.("input[type=\"radio\"]");
		if (radios) this._radios = Array.from(radios).filter((n) => n.checked && this._keep(n));
	}
	_keyed(n) {
		return this._key(n) != null;
	}
	_skipped(n, view = d(n)) {
		return view?.nodeType === 1 && (this._skip ? this._skip(n) : view.getAttribute("data-morphin") === "false");
	}
	_defaultIndex(root, source) {
		let keys = null;
		const rootView = d(root);
		const discoverControls = source && this._simple && !this._special;
		if (discoverControls) this._special = isControlElement(rootView);
		if (this._skipped(root, rootView)) {
			if (discoverControls && !this._special) this._special = !!rootView.querySelector?.(controlSelector);
			return null;
		}
		let node = d(content(root, rootView)).firstElementChild;
		const stack = [];
		while (node) {
			const view = d(node);
			const tag = view.localName;
			if (discoverControls && !this._special && controlName.test(tag)) this._special = true;
			const id = view.id;
			if (id) {
				keys ??= /* @__PURE__ */ new Map();
				if (keys.has(id)) {
					(this._duplicates ??= /* @__PURE__ */ new Set()).add(id);
					keys.set(id, null);
				} else keys.set(id, node);
			}
			const next = view.nextElementSibling;
			const child = (tag === "template" && view.namespaceURI === "http://www.w3.org/1999/xhtml" ? d(view.content) : view).firstElementChild;
			if (child) {
				if (view.getAttribute("data-morphin") !== "false") {
					if (next) stack.push(next);
					node = child;
					continue;
				}
				if (discoverControls && !this._special) this._special = !!view.querySelector(controlSelector);
			}
			node = next ?? stack.pop() ?? null;
		}
		return keys;
	}
	_index(root, source) {
		const map = /* @__PURE__ */ new Map();
		const get = this._key;
		const put = (n, k) => {
			if (k != null) {
				if (map.get(k) !== void 0) {
					(this._duplicates ??= /* @__PURE__ */ new Set()).add(k);
					map.set(k, null);
				} else map.set(k, n);
			}
		};
		if (this._probe && content(root) === root && !this._skipped(root) && !(source && this._skipContent?.(root))) {
			const view = d(root);
			if (!view.querySelector(this._probe)) {
				let e = view.firstElementChild;
				let v;
				for (; e; e = v.nextElementSibling) {
					v = d(e);
					if (v.firstElementChild) break;
					put(e, get(e));
				}
				if (e) {
					map.clear();
					for (const n of view.querySelectorAll(this._keySelector)) put(n, get(n));
				}
				return map;
			}
		}
		const walk = (n, child) => {
			if (child) put(n, get(n));
			const skipped = this._skipped(n);
			if (source && this._skipContent && d(n).nodeType === 1 && this._skipContent(n)) return;
			if (skipped) return;
			for (let c = d(content(n)).firstElementChild; c; c = d(c).nextElementSibling) walk(c, true);
		};
		walk(root);
		return map;
	}
	_attributes(a, av, bv, keep) {
		if (keep && av.localName === "input") return this._applyAttributes(a, av, bv, keep);
		const old = av.attributes;
		const incoming = bv.attributes;
		const count = old.length;
		if (count === 1 && incoming.length === 1) {
			const id = av.getAttributeNS(null, "id");
			if (id !== null) {
				if (bv.getAttributeNS(null, "id") === id) return void 0;
			} else {
				const classes = av.getAttributeNS(null, "class");
				if (classes !== null) {
					if (bv.getAttributeNS(null, "class") === classes) return void 0;
				} else {
					const name = bv.getAttributeNames()[0];
					const value = bv.getAttributeNS(null, name);
					if (value !== null && av.getAttributeNS(null, name) === value) return void 0;
				}
			}
		} else if (count > 0 && count === incoming.length) {
			const names = bv.getAttributeNames();
			let changes;
			let i = 0;
			for (; i < count; i++) {
				const name = names[i];
				const value = bv.getAttributeNS(null, name);
				const previous = av.getAttributeNS(null, name);
				if (value === null || previous === null || names.indexOf(name) !== i) break;
				if (value !== previous) {
					if (count <= 4 || !/^[a-z_][a-z0-9._-]*$/i.test(name)) break;
					(changes ??= []).push(name, value);
				}
			}
			if (i === count) {
				if (!changes) return void 0;
				const proto = Object.getPrototypeOf(a);
				const window = av.ownerDocument.defaultView;
				const tag = a[Symbol.toStringTag];
				const local = av.localName;
				if (window && proto === window[tag]?.prototype && !isControlElement(av) && local !== "form") {
					if (keep) {
						for (let j = 0; j < changes.length; j += 2) if (!keep(a, changes[j])) av.getAttributeNodeNS(null, changes[j]).value = changes[j + 1];
						return;
					}
					for (let j = 0; j < changes.length; j += 2) av.getAttributeNodeNS(null, changes[j]).value = changes[j + 1];
					return;
				}
			}
		}
		if (keep) return this._applyAttributes(a, av, bv, keep);
		for (let i = old.length - 1; i >= 0; i--) {
			const x = old[i];
			if (!bv.hasAttributeNS(x.namespaceURI, x.localName)) av.removeAttributeNS(x.namespaceURI, x.localName);
		}
		for (const x of incoming) this._writeAttribute(av, x, av.getAttributeNodeNS(x.namespaceURI, x.localName));
	}
	_applyAttributes(a, av, bv, keep) {
		const old = av.attributes;
		const incoming = bv.attributes;
		const protectedValue = av.localName === "input" && keep(a, "value") ? av.getAttribute("value") : void 0;
		for (let i = old.length - 1; i >= 0; i--) {
			const x = old[i];
			if (!bv.hasAttributeNS(x.namespaceURI, x.localName) && !keep(a, x.name)) av.removeAttributeNS(x.namespaceURI, x.localName);
		}
		for (const x of incoming) {
			const space = x.namespaceURI;
			const name = x.name;
			const o = av.getAttributeNodeNS(space, x.localName);
			if (o?.name === name && o.value === x.value) continue;
			if (keep(a, name) || o && o.name !== name && keep(a, o.name)) continue;
			this._writeAttribute(av, x, o);
		}
		return protectedValue;
	}
	_writeAttribute(av, x, o) {
		if (o?.name === x.name) {
			if (o.value !== x.value) o.value = x.value;
		} else if (x.namespaceURI === null && /^[a-z_][a-z0-9._-]*$/i.test(x.name)) av.setAttributeNS(null, x.name, x.value);
		else av.setAttributeNodeNS(av.ownerDocument.importNode(x));
	}
	_sync(a, b, instant = false, protectedValue) {
		const av = d(a);
		const bv = d(b);
		const tag = av.localName;
		if (av.namespaceURI !== "http://www.w3.org/1999/xhtml" || bv.namespaceURI !== "http://www.w3.org/1999/xhtml" || tag !== bv.localName) return;
		if (tag === "input" || tag === "textarea") {
			if ((tag === "textarea" || av.type !== "file") && av.value !== bv.value) {
				av.value = bv.value;
				if (tag === "input") {
					const v = protectedValue === void 0 ? bv.getAttribute("value") : protectedValue;
					if (av.getAttribute("value") !== v) {
						if (v == null) av.removeAttribute("value");
						else av.setAttribute("value", v);
					}
				}
			}
			if (tag === "input" && av.checked !== bv.checked) av.checked = bv.checked;
		} else if (tag === "option") {
			if (av.selected !== bv.selected) av.selected = bv.selected;
		} else if (tag === "select") {
			if (instant && !av.multiple) {
				if (av.selectedIndex !== bv.selectedIndex) av.selectedIndex = bv.selectedIndex;
				return;
			}
			(this._selections ??= []).push([
				a,
				bv.selectedIndex,
				av.multiple || !this._simple ? Array.from(bv.options, (n) => n.selected) : null
			]);
		}
	}
	_controls(a, b, copy) {
		const av = d(a);
		const self = !copy && isControlElement(av) && av.matches?.(controlSelector);
		const old = copy ?? (self ? [a] : av.firstElementChild && av.querySelectorAll(controlSelector));
		if (!old?.length) return true;
		const next = self ? [b] : d(b).querySelectorAll(controlSelector);
		for (let i = 0; i < old.length; i++) {
			if (copy) {
				this._sync(old[i], next[i], true);
				continue;
			}
			const x = d(old[i]);
			const y = d(next[i]);
			const tag = x.localName;
			if (tag === "template" || x.namespaceURI !== "http://www.w3.org/1999/xhtml") return false;
			if (tag === "option" ? x.selected !== y.selected : tag === "select" ? x.selectedIndex !== y.selectedIndex || x.multiple : x.value !== y.value || x.checked !== y.checked) return false;
		}
		return true;
	}
	_patch(a, b, root = false, fresh = false, av = d(a), bv = d(b), equal, local = av.localName, space = av.namespaceURI) {
		const element = local != null;
		if (!element && (av.nodeType === 3 || av.nodeType === 8)) {
			const value = bv.data;
			if (av.data !== value) av.data = value;
			return;
		}
		const inner = local === "template" && space === "http://www.w3.org/1999/xhtml" ? av.content : a;
		if (inner === a && !(root && bv.nodeType === 11) && (equal ?? av.isEqualNode(b))) {
			const knownControls = this._special;
			const hasChildren = knownControls !== false && !!av.firstElementChild;
			const special = knownControls !== false && (hasChildren || isControlElement(av)) && (knownControls ?? (this._special = !!hasControls(this._current)));
			if (this._beforeUpdate) {
				if (!root && (!special || this._controls(a, b)) && !this._replace?.(a)) return;
			} else if (!special) return;
			else if (this._simple && !this._duplicates) {
				const self = isControlElement(av) && av.matches?.(controlSelector);
				if (!self && hasChildren) {
					const field = av.firstElementChild;
					const view = d(field);
					const tag = view.localName;
					if (view.namespaceURI === "http://www.w3.org/1999/xhtml" && (tag === "input" || tag === "textarea" || tag === "option") && !view.nextElementSibling && !view.firstElementChild && !this._skipped(a, av) && !this._skipped(field, view)) {
						this._sync(field, bv.firstElementChild, true);
						return;
					}
				}
				const controls = !self && hasChildren ? av.querySelectorAll(controlSelector) : null;
				if (!self && !controls?.length) return;
				if (!av.matches?.("template") && !this._skipped(a, av) && (!hasChildren || !av.querySelector?.(PROBE))) {
					if (self) this._sync(a, b, true);
					else this._controls(a, b, controls);
					return;
				}
			} else if (!(hasChildren ? hasControls(a) : av.matches?.(controlSelector))) return;
		}
		const attrs = element && av.hasAttributes();
		const skipped = this._skip ? element && this._skip(a) : attrs && av.getAttribute("data-morphin") === "false";
		const plain = this._simple && !root && !fresh;
		if (skipped) {
			this._patchIslands?.(a, b);
			return;
		}
		if (!plain && !root && this._beforeUpdate && this._beforeUpdate(a, b) === false) return;
		const tag = space === "http://www.w3.org/1999/xhtml" ? local : "";
		const saved = !plain && !root && this._keep?.(a) && live(av, tag);
		const protectedValue = !root && element && (attrs || bv.hasAttributes()) ? this._attributes(a, av, bv) : void 0;
		if (!plain && this._skipContent?.(a)) {
			if (saved) restore(av, saved);
			return;
		}
		if (!saved && (tag === "input" || tag === "textarea" || tag === "select")) this._sync(a, b, false, protectedValue);
		const next = root ? content(b, bv) : local === "template" && space === "http://www.w3.org/1999/xhtml" ? bv.content : b;
		const cursor = (inner === a ? av : d(inner)).firstChild;
		const replace = fresh || !!this._replace?.(a);
		const first = (next === b ? bv : d(next)).firstChild;
		if (cursor || first) this._reconcile(inner, next, cursor, null, replace, first);
		if (tag === "option") this._sync(a, b);
		if (saved) restore(av, saved);
	}
	_reconcile(parent, target, cursor, end, replace, first = d(target).firstChild) {
		let t = first;
		const nodes = this._nodes;
		if (!replace) {
			while (cursor && cursor !== end && t) {
				const av = d(cursor);
				const bv = d(t);
				const type = av.nodeType;
				const match = type === 1 && this._matchCount && nodes.get(t)?._match;
				if (match ? match !== cursor : type !== bv.nodeType) break;
				if (type === 3 || type === 8) {
					const value = bv.data;
					if (av.data !== value) av.data = value;
				} else {
					const local = av.localName;
					if (!match && local !== bv.localName) break;
					const space = av.namespaceURI;
					if (!match && space !== bv.namespaceURI) break;
					if (type === 1) {
						if (!match && !this._unkeyed && (this._key === key ? bv.id || av.id : this._keyed(t) || this._keyed(cursor))) break;
						if (this._keepMissing && keepsNode(cursor, this)) break;
					}
					this._patch(cursor, t, false, false, av, bv, void 0, local, space);
				}
				cursor = av.nextSibling;
				t = bv.nextSibling;
			}
			if (this._simple && !this._matchCount && cursor && cursor !== end && t && d(cursor).nextSibling === end && !d(t).nextSibling && !compatibleNodes(cursor, t)) {
				this._place(parent, t, null, cursor, false, 0);
				if (d(cursor).parentNode === parent) d(cursor).remove();
				return;
			}
		}
		if (cursor && cursor !== end || t) this._divergent(parent, t, cursor, end, replace);
	}
	_hasIncomingClaim(view) {
		let node = view.firstElementChild;
		let remaining = 12;
		let stack;
		while (node) {
			if (--remaining < 0) return null;
			const child = d(node);
			if (child.localName === "template" || this._nodes.get(node)?._match && (child.hasAttribute("id") || child.matches("[id]"))) return true;
			const next = child.nextElementSibling;
			const first = child.firstElementChild;
			if (first) {
				if (next) (stack ??= []).push(next);
				node = first;
			} else node = next ?? stack?.pop() ?? null;
		}
		return false;
	}
	_spare(t, token) {
		for (let c = d(content(t)).firstElementChild; c; c = d(c).nextElementSibling) {
			const match = this._nodes.get(c)?._match;
			if (match) record(match, this)._used = token;
			this._spare(c, token);
		}
	}
	_place(parent, t, match, cursor, replace, token) {
		if (!match && !this._matchCount && !this._beforeAdd) {
			const node = this._owned ? t : cloneInput(t);
			if (node !== cursor) d(parent).insertBefore(node, cursor);
			return d(node).nextSibling;
		}
		const bv = d(t);
		const nodes = this._nodes;
		let node = match;
		let complete = false;
		if (!node) {
			complete = !this._matchCount || bv.nodeType !== 1 || !bv.firstElementChild && bv.localName !== "template";
			if (!complete && this._keySelector) {
				const view = d(content(t, bv));
				const found = this._key === key ? this._hasIncomingClaim(view) : null;
				complete = found !== true;
				if (found === null) {
					for (const n of view.querySelectorAll(this._keySelector + ",template")) if (nodes.get(n)?._match || d(n).localName === "template") {
						complete = false;
						break;
					}
				}
			}
			node = complete ? this._owned ? t : cloneInput(t) : bv.cloneNode(false);
			if (this._beforeAdd?.(node, parent) === false) {
				if (!complete) this._spare(t, token);
				if (d(this._current).parentNode === parent) record(this._current, this)._used = token;
				return cursor;
			}
		}
		if (match) record(node, this)._used = token;
		if (node !== cursor) {
			if (match && d(parent).moveBefore && d(node).parentNode) try {
				d(parent).moveBefore(node, cursor);
			} catch {
				d(parent).insertBefore(node, cursor);
			}
			else d(parent).insertBefore(node, cursor);
		}
		if (!complete && node !== t) this._patch(node, t, !match, replace && !match);
		return d(node).nextSibling;
	}
	_replaceDisjoint(parent, old, next, cursor) {
		const first = old[0];
		const shape = d(first);
		for (let i = 1; i < old.length; i++) if (!compatibleNodes(first, old[i], shape)) return false;
		for (const node of next) if (compatibleNodes(first, node, shape)) return false;
		const view = d(parent);
		for (const target of next) {
			const node = this._owned ? target : cloneInput(target);
			if (node !== cursor) view.insertBefore(node, cursor);
			cursor = d(node).nextSibling;
		}
		for (const node of old) {
			const view = d(node);
			if (view.parentNode === parent) view.remove();
		}
		return true;
	}
	_divergent(parent, start, cursor, end, replace) {
		const old = [];
		const list = [];
		const token = ++this._round;
		const nodes = this._nodes === emptyRegistry ? this._nodes = /* @__PURE__ */ new Map() : this._nodes;
		for (let n = cursor; n && n !== end; n = d(n).nextSibling) old.push(n);
		for (let n = start; n; n = d(n).nextSibling) list.push(n);
		if (this._simple && !this._matchCount && !replace && old.length >= 4 && list.length >= 3 && this._replaceDisjoint(parent, old, list, cursor)) return;
		if (replace) cursor = null;
		let kept = null;
		if (this._keepMissing) {
			for (let i = 0; i < old.length; i++) if (!nodes.get(old[i])?._claims && keepsNode(old[i], this)) (kept ??= [])[i] = true;
		}
		let matches = null;
		let stay = null;
		if (!replace && this._matchCount) {
			let position = null;
			const seq = [];
			const at = [];
			let sorted = true;
			matches = [];
			for (let j = 0; j < list.length; j++) {
				const m = matches[j] = nodes.get(list[j])?._match;
				if (!m || d(m).parentNode !== parent) continue;
				const i = old.length < 48 ? old.indexOf(m) : (position ??= new Map(old.map((n, i) => [n, i]))).get(m) ?? -1;
				if (i >= 0) {
					sorted &&= !seq.length || seq[seq.length - 1] < i;
					seq.push(i);
					at.push(j);
				}
			}
			if (seq.length) {
				stay = [];
				for (const j of sorted ? at : increasing(seq, at)) stay[j] = true;
			}
		}
		let scan = 0;
		let lastByName = null;
		for (let j = 0; j < list.length; j++) {
			const t = list[j];
			let match = matches ? matches[j] : this._matchCount ? nodes.get(t)?._match : void 0;
			while (this._keepMissing && cursor && cursor !== end && nodes.get(cursor)?._keep) cursor = d(cursor).nextSibling;
			if (replace) {
				if (match) (this._forced ??= /* @__PURE__ */ new Set()).add(match);
				match = null;
			}
			if (!match && !replace && !this._keyed(t)) {
				const view = d(t);
				const plain = this._simple;
				if (!lastByName || (lastByName.get(view.localName ?? view.nodeType) ?? -1) >= scan) {
					for (let i = scan; i < old.length; i++) {
						const n = old[i];
						if (plain && !compatibleNodes(n, t, d(n), view)) continue;
						const e = nodes.get(n);
						if (!e?._claims && !e?._keep && !this._keyed(n) && (plain || compatibleNodes(n, t, d(n), view))) {
							match = n;
							scan = i + 1;
							break;
						}
					}
					if (!match && !lastByName && plain && old.length - scan >= 8 && list.length - j >= 4) {
						lastByName = /* @__PURE__ */ new Map();
						for (let i = scan; i < old.length; i++) {
							const v = d(old[i]);
							lastByName.set(v.localName ?? v.nodeType, i);
						}
					}
				}
			}
			cursor = this._place(parent, t, match, match && stay?.[j] && match === matches[j] ? match : cursor, replace, token);
		}
		for (let i = 0; i < old.length; i++) {
			const n = old[i];
			const e = nodes.get(n);
			if (e?._used === token || d(n).parentNode !== parent) continue;
			if (e?._claims) (this._pending ??= []).push(n);
			else if (replace) (this._forced ??= /* @__PURE__ */ new Set()).add(n);
			else if (!kept?.[i]) {
				if (this._matchCount) (this._pending ??= []).push(n);
				else discard(n, this);
			}
		}
	}
	_finish() {
		const nodes = this._nodes;
		if (this._forced) {
			for (const n of this._forced) if (d(n).parentNode) d(n).remove();
		}
		if (this._pending) for (const n of this._pending) {
			const e = nodes.get(n);
			if (d(n).parentNode && !(e?._claims && (e._used || keepsNode(n, this)))) discard(n, this);
		}
		for (const n of this._radios ?? []) n.checked = true;
		for (const [n, index, values] of this._selections ?? []) {
			const v = d(n);
			if (v.multiple) {
				for (let i = 0; i < values.length; i++) if (v.options[i]) v.options[i].selected = values[i];
			} else if (v.selectedIndex !== index) v.selectedIndex = index;
		}
	}
};
function patchIslands(state, current, incoming, selector, options, doc) {
	let duplicates;
	function index(root, source) {
		const keys = /* @__PURE__ */ new Map();
		function visit(parent) {
			for (let n = d(content(parent)).firstElementChild; n; n = d(n).nextElementSibling) {
				const k = d(n).matches(selector) ? state._key(n) : null;
				if (k != null) {
					if (keys.has(k)) {
						(duplicates ??= /* @__PURE__ */ new Set()).add(k);
						keys.set(k, null);
					} else keys.set(k, n);
				} else if (!source || !state._skipContent?.(n)) visit(n);
			}
		}
		visit(root);
		return keys;
	}
	const old = index(current, true);
	if (!old.size) return;
	const next = index(incoming, false);
	if (duplicates) (options.onWarning || warning)({
		code: "duplicate-key",
		message: "duplicate island keys are ignored for identity matching",
		details: { keys: [...duplicates] }
	});
	for (const [k, target] of next) {
		const node = old.get(k);
		if (node && target && compatibleNodes(node, target)) run(node, target, options, 1, doc, state._owned, d(node));
	}
}
function run(current, input, options, mode, doc, consumeInput, currentView, template) {
	const o = options || NONE;
	const inside = !mode;
	const isHTML = typeof input === "string";
	const view = isHTML ? null : d(input);
	const type = view?.nodeType;
	let targets;
	let directTarget;
	let compatibleRoot = false;
	let carrier;
	let owned = !!consumeInput;
	if (isHTML) {
		carrier = parseHTML(currentView, mode, doc, input, template);
		owned = true;
	} else if (type === 11) carrier = input;
	if (carrier) {
		const view = d(carrier);
		const first = mode === 1 ? view.firstChild : null;
		if (first?.nodeType === 1 && !d(first).nextSibling) directTarget = first;
		else {
			targets = [...view.childNodes];
			if (mode) {
				let first = 0;
				let last = targets.length;
				const blank = (n) => n.nodeType === 3 && !n.data.trim();
				while (first < last && blank(targets[first])) first++;
				while (last > first && blank(targets[last - 1])) last--;
				if (first || last !== targets.length) {
					targets = targets.slice(first, last);
					carrier = null;
				}
			}
		}
	} else if (type === 9) {
		const root = view.documentElement;
		targets = root ? [root] : [];
	} else if (mode === 1 && type && view && compatibleNodes(current, input, currentView, view)) {
		directTarget = input;
		compatibleRoot = true;
	} else targets = type ? [input] : Array.isArray(input) ? input : Array.from(input || []);
	if (mode === 1 && !directTarget && targets.length !== 1) throw TypeError("morph() expects one root node; pass contentOnly: true to morph children");
	if (!carrier && !directTarget) {
		const parent = d(targets[0])?.parentNode;
		const siblings = parent?.nodeType === 11 ? parent.childNodes : null;
		let i = siblings?.length === targets.length ? targets.length : -1;
		while (i > 0 && siblings[i - 1] === targets[i - 1]) i--;
		if (i === 0) carrier = parent;
		else {
			const transfer = owned;
			const fragment = doc.createDocumentFragment();
			owned = true;
			for (const n of targets) fragment.append(transfer ? n : cloneInput(n));
			carrier = fragment;
			targets = [...fragment.childNodes];
		}
	}
	const target = directTarget ?? (inside ? carrier : targets[0]);
	const targetView = directTarget === input && view ? view : d(target);
	let equal;
	let special = null;
	if (!options) {
		if (inside) {
			const old = children(current);
			if (old.length === targets.length) {
				let i = 0;
				while (i < old.length && d(old[i]).isEqualNode(targets[i])) i++;
				if (i === old.length) special = !!hasControls(current);
			}
		} else {
			equal = currentView.isEqualNode(target);
			if (equal) special = !!hasControls(current);
		}
		if (special === false) return current;
	}
	const m = new Morph(current, options, o, owned, special);
	const selector = o.islands;
	if (selector != null) m._patchIslands = (a, b) => patchIslands(m, a, b, selector, o, doc);
	if (m._keep) m._keepRadios(currentView);
	const warn = o.onWarning || warning;
	const incoming = inside ? target : target || carrier;
	const ids = !!m._probe;
	const defaultIndex = m._key === key && !m._skip && !m._skipContent;
	const bare = !defaultIndex && ids && content(current, currentView) === current && !currentView.querySelector?.(m._keySelector + ",template");
	const oldKeys = defaultIndex ? m._defaultIndex(current, true) : bare ? null : m._index(current, true);
	if (oldKeys?.size) (defaultIndex ? m._defaultIndex(incoming, false) : m._index(incoming, false))?.forEach((t, k) => {
		const n = oldKeys.get(k);
		const a = n && d(n);
		const b = t && d(t);
		if (a && b && compatibleNodes(n, t, a, b) && !m._nodes.get(t)?._match) claim(t, n, m);
	});
	if (m._duplicates) warn({
		code: "duplicate-key",
		message: "duplicate keys are ignored for identity matching",
		details: { keys: [...m._duplicates] }
	});
	m._unkeyed = ids && !oldKeys?.size && !m._keyed(current) && (!d(content(incoming)).firstElementChild || !d(incoming).querySelector?.(m._keySelector));
	if (inside || compatibleRoot || compatibleNodes(current, target, currentView, targetView)) {
		m._patch(current, target, !!inside, false, currentView, targetView, equal);
		m._finish();
		return current;
	}
	const originalParent = d(current).parentNode;
	const parent = originalParent || doc.createDocumentFragment();
	if (!originalParent) d(parent).append(current);
	const before = d(current).previousSibling;
	const end = d(current).nextSibling;
	m._reconcile(parent, carrier, current, end, false);
	m._finish();
	const result = before ? d(before).nextSibling : d(parent).firstChild;
	if (result === end || d(result).nextSibling !== end) throw TypeError(ONE_ROOT);
	if (!originalParent && result === current) d(current).remove();
	return result;
}
function cloneInput(node, clone = d(node).cloneNode(true)) {
	const a = d(node);
	const b = d(clone);
	if (a.namespaceURI === "http://www.w3.org/1999/xhtml" && a.localName === "template") cloneInput(a.content, b.content);
	else if (a.namespaceURI === "http://www.w3.org/1999/xhtml" && a.localName === "select") {
		if (a.multiple) for (let i = 0; i < a.options.length; i++) b.options[i].selected = a.options[i].selected;
		else b.selectedIndex = a.selectedIndex;
	}
	for (let s = a.firstElementChild, t = b.firstElementChild; s; s = d(s).nextElementSibling, t = d(t).nextElementSibling) cloneInput(s, t);
	return clone;
}
function captureFocus(doc, current) {
	const document = doc;
	const active = document.activeElement;
	if (!active || !current.contains?.(active) || active === document.body) return null;
	const currentView = d(active);
	const id = currentView.id;
	let selection;
	try {
		const start = currentView.selectionStart;
		if (start != null) selection = [
			start,
			currentView.selectionEnd,
			currentView.selectionDirection
		];
	} catch {}
	return () => {
		const now = document.activeElement;
		const field = !(now && now !== document.body) && (document.contains(active) ? active : id && document.getElementById(id));
		if (!field) return;
		const view = d(field);
		view.focus?.({ preventScroll: true });
		if (selection && view.setSelectionRange && view.selectionStart === view.selectionEnd) try {
			view.setSelectionRange(...selection);
		} catch {}
	};
}
function morph(current, input, options) {
	let view = d(current);
	const documentElement = view.nodeType === 9 && current.documentElement;
	if (documentElement) {
		current = documentElement;
		view = d(current);
	}
	const doc = view.ownerDocument || current;
	const o = options || NONE;
	const mode = o.contentOnly ? 0 : 1;
	let only = o.islands == null;
	if (options) {
		for (const name of OPTIONS) if (o[name] !== void 0) {
			only = false;
			break;
		}
	}
	const refocus = o.keepFocus === false ? null : captureFocus(doc, view);
	let parser;
	if (only && typeof input === "string" && input.length <= 2048) {
		parser = parsers.get(doc);
		if (!parser) {
			parser = {
				template: doc.createElement("template"),
				busy: false
			};
			parsers.set(doc, parser);
		}
		if (parser.busy) parser = void 0;
	}
	if (parser) parser.busy = true;
	try {
		const result = run(current, input, only ? null : o, mode, doc, o.consumeInput === true, view, parser?.template);
		refocus?.();
		return result;
	} finally {
		if (parser) parser.busy = false;
	}
}
export { morph };
