import { Controller } from "@hotwired/stimulus";
import "leaflet/dist/leaflet.min.css";
import * as L from "leaflet";
const IconTypes = {
	Url: "url",
	Svg: "svg",
	UxIcon: "ux-icon"
};
var abstract_map_controller_default = class extends Controller {
	static values = {
		providerOptions: Object,
		center: Object,
		zoom: Number,
		minZoom: Number,
		maxZoom: Number,
		fitBoundsToMarkers: Boolean,
		markers: Array,
		polygons: Array,
		polylines: Array,
		circles: Array,
		rectangles: Array,
		options: Object,
		extra: Object,
		icons: Array
	};
	map;
	markers = /* @__PURE__ */ new Map();
	polygons = /* @__PURE__ */ new Map();
	polylines = /* @__PURE__ */ new Map();
	circles = /* @__PURE__ */ new Map();
	rectangles = /* @__PURE__ */ new Map();
	infoWindows = [];
	infoWindowsByElement = /* @__PURE__ */ new WeakMap();
	isConnected = false;
	initialValues = {};
	createMarker;
	createPolygon;
	createPolyline;
	createCircle;
	createRectangle;
	connect() {
		const extra = this.hasExtraValue ? this.extraValue : {};
		const mapDefinition = {
			center: this.hasCenterValue ? this.centerValue : null,
			zoom: this.hasZoomValue ? this.zoomValue : null,
			minZoom: this.hasMinZoomValue ? this.minZoomValue : null,
			maxZoom: this.hasMaxZoomValue ? this.maxZoomValue : null,
			options: this.optionsValue,
			extra
		};
		this.dispatchEvent("pre-connect", mapDefinition);
		this.createMarker = this.createDrawingFactory("marker", this.markers, this.doCreateMarker.bind(this));
		this.createPolygon = this.createDrawingFactory("polygon", this.polygons, this.doCreatePolygon.bind(this));
		this.createPolyline = this.createDrawingFactory("polyline", this.polylines, this.doCreatePolyline.bind(this));
		this.createCircle = this.createDrawingFactory("circle", this.circles, this.doCreateCircle.bind(this));
		this.createRectangle = this.createDrawingFactory("rectangle", this.rectangles, this.doCreateRectangle.bind(this));
		this.map = this.doCreateMap({ definition: mapDefinition });
		const markerDefinitions = this.initialValues.markers ?? this.markersValue;
		this.resolveMarkerIcons(markerDefinitions);
		markerDefinitions.forEach((definition) => {
			this.createMarker({ definition });
		});
		(this.initialValues.polygons ?? this.polygonsValue).forEach((definition) => {
			this.createPolygon({ definition });
		});
		(this.initialValues.polylines ?? this.polylinesValue).forEach((definition) => {
			this.createPolyline({ definition });
		});
		(this.initialValues.circles ?? this.circlesValue).forEach((definition) => {
			this.createCircle({ definition });
		});
		(this.initialValues.rectangles ?? this.rectanglesValue).forEach((definition) => {
			this.createRectangle({ definition });
		});
		this.initialValues = {};
		if (this.fitBoundsToMarkersValue) this.doFitBoundsToMarkers();
		this.dispatchEvent("connect", {
			map: this.map,
			markers: [...this.markers.values()],
			polygons: [...this.polygons.values()],
			polylines: [...this.polylines.values()],
			circles: [...this.circles.values()],
			rectangles: [...this.rectangles.values()],
			infoWindows: this.infoWindows,
			extra
		});
		this.isConnected = true;
	}
	disconnect() {
		this.isConnected = false;
		this.markers.clear();
		this.polygons.clear();
		this.polylines.clear();
		this.circles.clear();
		this.rectangles.clear();
		this.infoWindows = [];
	}
	createInfoWindow({ definition, element }) {
		this.dispatchEvent("info-window:before-create", {
			definition,
			element
		});
		const infoWindow = this.doCreateInfoWindow({
			definition,
			element
		});
		this.dispatchEvent("info-window:after-create", {
			infoWindow,
			definition,
			element
		});
		this.infoWindows.push(infoWindow);
		const elementInfoWindows = this.infoWindowsByElement.get(element);
		if (elementInfoWindows) elementInfoWindows.push(infoWindow);
		else this.infoWindowsByElement.set(element, [infoWindow]);
		return infoWindow;
	}
	markersValueChanged(value) {
		if (!this.isConnected) {
			this.initialValues.markers = value;
			return;
		}
		const markerDefinitions = value ?? this.markersValue;
		this.resolveMarkerIcons(markerDefinitions);
		this.onDrawChanged(this.markers, markerDefinitions, this.createMarker, this.doRemoveMarker);
		if (this.fitBoundsToMarkersValue) this.doFitBoundsToMarkers();
	}
	polygonsValueChanged(value) {
		if (!this.isConnected) {
			this.initialValues.polygons = value;
			return;
		}
		this.onDrawChanged(this.polygons, value ?? this.polygonsValue, this.createPolygon, this.doRemovePolygon);
	}
	polylinesValueChanged(value) {
		if (!this.isConnected) {
			this.initialValues.polylines = value;
			return;
		}
		this.onDrawChanged(this.polylines, value ?? this.polylinesValue, this.createPolyline, this.doRemovePolyline);
	}
	circlesValueChanged(value) {
		if (!this.isConnected) {
			this.initialValues.circles = value;
			return;
		}
		this.onDrawChanged(this.circles, value ?? this.circlesValue, this.createCircle, this.doRemoveCircle);
	}
	rectanglesValueChanged(value) {
		if (!this.isConnected) {
			this.initialValues.rectangles = value;
			return;
		}
		this.onDrawChanged(this.rectangles, value ?? this.rectanglesValue, this.createRectangle, this.doRemoveRectangle);
	}
	resolveMarkerIcons(definitions) {
		if (!this.hasIconsValue) return;
		const icons = this.iconsValue;
		for (const { icon } of definitions) {
			if (icon?.type !== IconTypes.UxIcon) continue;
			const reference = icon._generated_html;
			if (typeof reference === "number") icon._generated_html = icons[reference];
		}
	}
	createDrawingFactory(type, draws, factory) {
		const eventBefore = `${type}:before-create`;
		const eventAfter = `${type}:after-create`;
		return ({ definition }) => {
			this.dispatchEvent(eventBefore, { definition });
			const drawing = factory({ definition });
			this.dispatchEvent(eventAfter, {
				[type]: drawing,
				definition
			});
			draws.set(definition["@id"], drawing);
			return drawing;
		};
	}
	onDrawChanged(draws, newDrawDefinitions, factory, remover) {
		const idsToRemove = new Set(draws.keys());
		newDrawDefinitions.forEach((definition) => {
			idsToRemove.delete(definition["@id"]);
		});
		const removedInfoWindows = /* @__PURE__ */ new Set();
		idsToRemove.forEach((id) => {
			const draw = draws.get(id);
			const drawInfoWindows = this.infoWindowsByElement.get(draw);
			if (drawInfoWindows) {
				drawInfoWindows.forEach((infoWindow) => removedInfoWindows.add(infoWindow));
				this.infoWindowsByElement.delete(draw);
			}
			remover(draw);
			draws.delete(id);
		});
		if (removedInfoWindows.size > 0) {
			let kept = 0;
			for (const infoWindow of this.infoWindows) if (!removedInfoWindows.has(infoWindow)) this.infoWindows[kept++] = infoWindow;
			this.infoWindows.length = kept;
		}
		newDrawDefinitions.forEach((definition) => {
			if (!draws.has(definition["@id"])) factory({ definition });
		});
	}
};
var map_controller_default = class extends abstract_map_controller_default {
	connect() {
		L.Marker.prototype.options.icon = L.divIcon({
			html: "<svg xmlns=\"http://www.w3.org/2000/svg\" xml:space=\"preserve\" fill-rule=\"evenodd\" stroke-linecap=\"round\" clip-rule=\"evenodd\" viewBox=\"0 0 500 820\"><defs><linearGradient id=\"__sf_ux_map_gradient_marker_fill\" x1=\"0\" x2=\"1\" y1=\"0\" y2=\"0\" gradientTransform=\"matrix(0 -37.57 37.57 0 416.45 541)\" gradientUnits=\"userSpaceOnUse\"><stop offset=\"0\" stop-color=\"#126FC6\"/><stop offset=\"1\" stop-color=\"#4C9CD1\"/></linearGradient><linearGradient id=\"__sf_ux_map_gradient_marker_border\" x1=\"0\" x2=\"1\" y1=\"0\" y2=\"0\" gradientTransform=\"matrix(0 -19.05 19.05 0 414.48 522.49)\" gradientUnits=\"userSpaceOnUse\"><stop offset=\"0\" stop-color=\"#2E6C97\"/><stop offset=\"1\" stop-color=\"#3883B7\"/></linearGradient></defs><circle cx=\"252.31\" cy=\"266.24\" r=\"83.99\" fill=\"#fff\"/><path fill=\"url(#__sf_ux_map_gradient_marker_fill)\" stroke=\"url(#__sf_ux_map_gradient_marker_border)\" stroke-width=\"1.1\" d=\"M416.54 503.61c-6.57 0-12.04 5.7-12.04 11.87 0 2.78 1.56 6.3 2.7 8.74l9.3 17.88 9.26-17.88c1.13-2.43 2.74-5.79 2.74-8.74 0-6.18-5.38-11.87-11.96-11.87Zm0 7.16a4.69 4.69 0 1 1-.02 9.4 4.69 4.69 0 0 1 .02-9.4Z\" transform=\"translate(-7889.1 -9807.44) scale(19.54)\"/></svg>",
			iconSize: [25, 41],
			iconAnchor: [12.5, 41],
			popupAnchor: [0, -41],
			className: ""
		});
		super.connect();
	}
	disconnect() {
		if (this.isConnected) this.map.remove();
		super.disconnect();
	}
	centerValueChanged() {
		if (this.isConnected && this.hasCenterValue && this.centerValue && this.hasZoomValue && this.zoomValue) this.map.setView(this.centerValue, this.zoomValue);
	}
	zoomValueChanged() {
		if (this.isConnected && this.hasZoomValue && this.zoomValue) this.map.setZoom(this.zoomValue);
	}
	minZoomValueChanged() {
		if (this.isConnected && this.hasMinZoomValue && this.minZoomValue) this.map.setMinZoom(this.minZoomValue);
	}
	maxZoomValueChanged() {
		if (this.isConnected && this.hasMaxZoomValue && this.maxZoomValue) this.map.setMaxZoom(this.maxZoomValue);
	}
	dispatchEvent(name, payload = {}) {
		payload.L = L;
		this.dispatch(name, {
			prefix: "ux:map",
			detail: payload
		});
	}
	doCreateMap({ definition }) {
		const { center, zoom, minZoom, maxZoom, options, bridgeOptions = {} } = definition;
		this.element.replaceChildren();
		const map = L.map(this.element, {
			center: center === null ? void 0 : center,
			zoom: zoom === null ? void 0 : zoom,
			minZoom: minZoom === null ? void 0 : minZoom,
			maxZoom: maxZoom === null ? void 0 : maxZoom,
			attributionControl: false,
			zoomControl: false,
			...options,
			...bridgeOptions
		});
		if (options.tileLayer) L.tileLayer(options.tileLayer.url, {
			attribution: options.tileLayer.attribution,
			...options.tileLayer.options
		}).addTo(map);
		if (typeof options.attributionControlOptions !== "undefined") L.control.attribution({ ...options.attributionControlOptions }).addTo(map);
		if (typeof options.zoomControlOptions !== "undefined") L.control.zoom({ ...options.zoomControlOptions }).addTo(map);
		return map;
	}
	doCreateMarker({ definition }) {
		const { "@id": _id, position, title, infoWindow, icon, bridgeOptions = {} } = definition;
		const marker = L.marker(position, {
			title: title || void 0,
			riseOnHover: true,
			...bridgeOptions
		});
		if (icon) {
			if (Object.prototype.hasOwnProperty.call(bridgeOptions, "icon")) console.warn("[Symfony UX Map] Defining \"bridgeOptions.icon\" for a marker with a custom icon is not supported and will be ignored.");
			this.doCreateIcon({
				definition: icon,
				element: marker
			});
		}
		marker.addTo(this.map);
		if (infoWindow) this.createInfoWindow({
			definition: infoWindow,
			element: marker
		});
		return marker;
	}
	doRemoveMarker(marker) {
		marker.remove();
	}
	doCreatePolygon({ definition }) {
		const { "@id": _id, points, infoWindow, bridgeOptions = {} } = definition;
		const polygon = L.polygon(points, { ...bridgeOptions }).addTo(this.map);
		if (infoWindow) this.createInfoWindow({
			definition: infoWindow,
			element: polygon
		});
		return polygon;
	}
	doRemovePolygon(polygon) {
		polygon.remove();
	}
	doCreatePolyline({ definition }) {
		const { "@id": _id, points, infoWindow, bridgeOptions = {} } = definition;
		const polyline = L.polyline(points, { ...bridgeOptions }).addTo(this.map);
		if (infoWindow) this.createInfoWindow({
			definition: infoWindow,
			element: polyline
		});
		return polyline;
	}
	doRemovePolyline(polyline) {
		polyline.remove();
	}
	doCreateCircle({ definition }) {
		const { "@id": _id, center, radius, infoWindow, bridgeOptions = {} } = definition;
		const circle = L.circle(center, {
			radius,
			...bridgeOptions
		}).addTo(this.map);
		if (infoWindow) this.createInfoWindow({
			definition: infoWindow,
			element: circle
		});
		return circle;
	}
	doRemoveCircle(circle) {
		circle.remove();
	}
	doCreateRectangle({ definition }) {
		const { "@id": _id, southWest, northEast, infoWindow, bridgeOptions = {} } = definition;
		const rectangle = L.rectangle([[southWest.lat, southWest.lng], [northEast.lat, northEast.lng]], { ...bridgeOptions }).addTo(this.map);
		if (infoWindow) this.createInfoWindow({
			definition: infoWindow,
			element: rectangle
		});
		return rectangle;
	}
	doRemoveRectangle(rectangle) {
		rectangle.remove();
	}
	doCreateInfoWindow({ definition, element }) {
		const { headerContent, content, opened, autoClose, bridgeOptions = {} } = definition;
		element.bindPopup([headerContent, content].filter((x) => x).join("<br>"), { ...bridgeOptions });
		if (opened) {
			if (autoClose) this.closePopups();
			setTimeout(() => element.openPopup(), 0);
		}
		const popup = element.getPopup();
		if (!popup) throw new Error("Unable to get the Popup associated with the element.");
		popup.on("click", () => {
			if (autoClose) this.closePopups({ except: popup });
		});
		return popup;
	}
	doCreateIcon({ definition, element }) {
		const { type, width, height } = definition;
		let icon;
		if (type === IconTypes.Svg) icon = L.divIcon({
			html: definition.html,
			iconSize: [width, height],
			className: ""
		});
		else if (type === IconTypes.UxIcon) icon = L.divIcon({
			html: definition._generated_html,
			iconSize: [width, height],
			className: ""
		});
		else if (type === IconTypes.Url) icon = L.icon({
			iconUrl: definition.url,
			iconSize: [width, height],
			className: ""
		});
		else throw new Error(`Unsupported icon type: ${type}.`);
		element.setIcon(icon);
	}
	doFitBoundsToMarkers() {
		if (this.markers.size === 0) return;
		const bounds = [];
		this.markers.forEach((marker) => {
			const position = marker.getLatLng();
			bounds.push([position.lat, position.lng]);
		});
		this.map.fitBounds(bounds);
	}
	closePopups(options = {}) {
		this.infoWindows.forEach((popup) => {
			if (options.except && popup === options.except) return;
			popup.close();
		});
	}
};
export { map_controller_default as default };
