import { IntlMessageFormat } from "intl-messageformat";
const compiledPatterns = /* @__PURE__ */ new Map();
const SPECIAL_CHARS_REGEX = /([-[\]{}()*+?.\\^$|#,])/g;
function strtr(string, replacePairs) {
	const keys = Object.keys(replacePairs);
	if (keys.length === 0) return string;
	const cacheKey = keys.length === 1 ? keys[0] : keys.join("\0");
	let regex = compiledPatterns.get(cacheKey);
	if (regex === void 0) {
		const pattern = keys.map((from) => from.replace(SPECIAL_CHARS_REGEX, "\\$1")).join("|");
		regex = new RegExp(pattern, "g");
		compiledPatterns.set(cacheKey, regex);
	}
	return string.replace(regex, (matched) => replacePairs[matched].toString());
}
const intervalRegex = /^(?<interval>({\s*(-?\d+(\.\d+)?[\s*,\s*\-?\d+(.\d+)?]*)\s*})|(?<left_delimiter>[[\]])\s*(?<left>-Inf|-?\d+(\.\d+)?)\s*,\s*(?<right>\+?Inf|-?\d+(\.\d+)?)\s*(?<right_delimiter>[[\]]))\s*(?<message>.*?)$/s;
const standardRuleRegex = /^\w+:\s*(.*?)$/;
const onlyPipesRegex = /^\|+$/;
const escapedPipeRegex = /\|\|/g;
const partsRegex = /(?:\|\||[^|])+/g;
const pluralParts = /* @__PURE__ */ new Map();
function parsePluralParts(id) {
	return (onlyPipesRegex.test(id) ? id.split("|") : id.match(partsRegex) || []).map((rawPart) => {
		const part = rawPart.trim().replace(escapedPipeRegex, "|");
		const matches = part.match(intervalRegex);
		if (!matches) {
			const ruleMatch = part.match(standardRuleRegex);
			return {
				kind: "standard",
				message: ruleMatch ? ruleMatch[1] : part
			};
		}
		const matchGroups = matches.groups || {};
		if (matches[2]) return {
			kind: "set",
			numbers: matches[3].split(",").map(Number),
			message: matchGroups.message
		};
		return {
			kind: "interval",
			left: "-Inf" === matchGroups.left ? Number.NEGATIVE_INFINITY : Number(matchGroups.left),
			right: ["Inf", "+Inf"].includes(matchGroups.right) ? Number.POSITIVE_INFINITY : Number(matchGroups.right),
			leftInclusive: "[" === matchGroups.left_delimiter,
			rightInclusive: "]" === matchGroups.right_delimiter,
			message: matchGroups.message
		};
	});
}
function format(id, parameters, locale) {
	if (null === id || "" === id) return "";
	if (typeof parameters["%count%"] === "undefined" || Number.isNaN(parameters["%count%"])) return strtr(id, parameters);
	const number = Number(parameters["%count%"]);
	let parts = pluralParts.get(id);
	if (parts === void 0) {
		parts = parsePluralParts(id);
		pluralParts.set(id, parts);
	}
	const standardRules = [];
	for (const part of parts) if ("set" === part.kind) {
		if (part.numbers.includes(number)) return strtr(part.message, parameters);
	} else if ("interval" === part.kind) {
		if ((part.leftInclusive ? number >= part.left : number > part.left) && (part.rightInclusive ? number <= part.right : number < part.right)) return strtr(part.message, parameters);
	} else standardRules.push(part.message);
	const position = getPluralizationRule(number, locale);
	if (typeof standardRules[position] === "undefined") {
		if (1 === parts.length && typeof standardRules[0] !== "undefined") return strtr(standardRules[0], parameters);
		throw new Error(`Unable to choose a translation for "${id}" with locale "${locale}" for value "${number}". Double check that this translation has the correct plural options (e.g. "There is one apple|There are %count% apples").`);
	}
	return strtr(standardRules[position], parameters);
}
function getPluralizationRule(number, locale) {
	number = Math.abs(number);
	let _locale = locale;
	if (locale === "pt_BR" || locale === "en_US_POSIX") return 0;
	_locale = _locale.length > 3 ? _locale.substring(0, _locale.indexOf("_")) : _locale;
	switch (_locale) {
		case "af":
		case "bn":
		case "bg":
		case "ca":
		case "da":
		case "de":
		case "el":
		case "en":
		case "en_US_POSIX":
		case "eo":
		case "es":
		case "et":
		case "eu":
		case "fa":
		case "fi":
		case "fo":
		case "fur":
		case "fy":
		case "gl":
		case "gu":
		case "ha":
		case "he":
		case "hu":
		case "is":
		case "it":
		case "ku":
		case "lb":
		case "ml":
		case "mn":
		case "mr":
		case "nah":
		case "nb":
		case "ne":
		case "nl":
		case "nn":
		case "no":
		case "oc":
		case "om":
		case "or":
		case "pa":
		case "pap":
		case "ps":
		case "pt":
		case "so":
		case "sq":
		case "sv":
		case "sw":
		case "ta":
		case "te":
		case "tk":
		case "ur":
		case "zu": return 1 === number ? 0 : 1;
		case "am":
		case "bh":
		case "fil":
		case "fr":
		case "gun":
		case "hi":
		case "hy":
		case "ln":
		case "mg":
		case "nso":
		case "pt_BR":
		case "ti":
		case "wa": return number < 2 ? 0 : 1;
		case "be":
		case "bs":
		case "hr":
		case "ru":
		case "sh":
		case "sr":
		case "uk": return 1 === number % 10 && 11 !== number % 100 ? 0 : number % 10 >= 2 && number % 10 <= 4 && (number % 100 < 10 || number % 100 >= 20) ? 1 : 2;
		case "cs":
		case "sk": return 1 === number ? 0 : number >= 2 && number <= 4 ? 1 : 2;
		case "ga": return 1 === number ? 0 : 2 === number ? 1 : 2;
		case "lt": return 1 === number % 10 && 11 !== number % 100 ? 0 : number % 10 >= 2 && (number % 100 < 10 || number % 100 >= 20) ? 1 : 2;
		case "sl": return 1 === number % 100 ? 0 : 2 === number % 100 ? 1 : 3 === number % 100 || 4 === number % 100 ? 2 : 3;
		case "mk": return 1 === number % 10 ? 0 : 1;
		case "mt": return 1 === number ? 0 : 0 === number || number % 100 > 1 && number % 100 < 11 ? 1 : number % 100 > 10 && number % 100 < 20 ? 2 : 3;
		case "lv": return 0 === number ? 0 : 1 === number % 10 && 11 !== number % 100 ? 1 : 2;
		case "pl": return 1 === number ? 0 : number % 10 >= 2 && number % 10 <= 4 && (number % 100 < 12 || number % 100 > 14) ? 1 : 2;
		case "cy": return 1 === number ? 0 : 2 === number ? 1 : 8 === number || 11 === number ? 2 : 3;
		case "ro": return 1 === number ? 0 : 0 === number || number % 100 > 0 && number % 100 < 20 ? 1 : 2;
		case "ar": return 0 === number ? 0 : 1 === number ? 1 : 2 === number ? 2 : number % 100 >= 3 && number % 100 <= 10 ? 3 : number % 100 >= 11 && number % 100 <= 99 ? 4 : 5;
		default: return 0;
	}
}
const instances = /* @__PURE__ */ new Map();
function memoize(create) {
	const cache = /* @__PURE__ */ new Map();
	return (...args) => {
		const key = JSON.stringify(args);
		let value = cache.get(key);
		if (value === void 0) {
			value = create(...args);
			cache.set(key, value);
		}
		return value;
	};
}
const formatters = {
	getNumberFormat: memoize((locales, options) => new Intl.NumberFormat(locales, options)),
	getDateTimeFormat: memoize((locales, options) => new Intl.DateTimeFormat(locales, options)),
	getPluralRules: memoize((locales, options) => new Intl.PluralRules(locales, options))
};
function formatIntl(id, parameters, locale) {
	if (id === "") return "";
	let instancesByMessage = instances.get(locale);
	if (instancesByMessage === void 0) {
		instancesByMessage = /* @__PURE__ */ new Map();
		instances.set(locale, instancesByMessage);
	}
	let intlMessage = instancesByMessage.get(id);
	if (intlMessage === void 0) {
		intlMessage = new IntlMessageFormat(id, [locale.replaceAll("_", "-")], void 0, {
			ignoreTag: true,
			formatters
		});
		instancesByMessage.set(id, intlMessage);
	}
	let values = parameters;
	for (const key of Object.keys(parameters)) if (key.includes("%") || key.includes("{")) {
		if (values === parameters) values = { ...parameters };
		delete values[key];
		values[key.replace(/[%{} ]/g, "").trim()] = parameters[key];
	}
	return intlMessage.format(values);
}
function getDefaultLocale() {
	return getPageLocale() ?? "en";
}
function getPageLocale() {
	if (typeof document === "undefined") return null;
	return document.documentElement.getAttribute("data-symfony-ux-translator-locale") || (document.documentElement.lang ? document.documentElement.lang.replaceAll("-", "_") : null);
}
function createTranslator({ messages, defaultLocale = "en", locale = getPageLocale() ?? defaultLocale, localeFallbacks = {}, throwWhenNotFound = false }) {
	const _messages = messages;
	const _localeFallbacks = localeFallbacks;
	let _locale = locale;
	let _throwWhenNotFound = throwWhenNotFound;
	function setLocale(locale) {
		_locale = locale;
	}
	function getLocale() {
		return _locale;
	}
	function setThrowWhenNotFound(throwWhenNotFound) {
		_throwWhenNotFound = throwWhenNotFound;
	}
	function trans(id, parameters = {}, domain = "messages", locale = null) {
		if (typeof domain === "undefined") domain = "messages";
		if (typeof locale === "undefined" || null === locale) locale = _locale;
		const message = _messages[id] ?? null;
		if (message === null) return id;
		const translationsIntl = message.translations[`${domain}+intl-icu`] ?? void 0;
		if (typeof translationsIntl !== "undefined") {
			while (typeof translationsIntl[locale] === "undefined") {
				locale = _localeFallbacks[locale];
				if (!locale) break;
			}
			if (locale) return formatIntl(translationsIntl[locale], parameters, locale);
		}
		const translations = message.translations[domain] ?? void 0;
		if (typeof translations !== "undefined") {
			while (typeof translations[locale] === "undefined") {
				locale = _localeFallbacks[locale];
				if (!locale) break;
			}
			if (locale) return format(translations[locale], parameters, locale);
		}
		if (_throwWhenNotFound) throw new Error(`No translation message found with id "${id}".`);
		return id;
	}
	return {
		setLocale,
		getLocale,
		setThrowWhenNotFound,
		trans
	};
}
export { createTranslator, getDefaultLocale, getPageLocale };
