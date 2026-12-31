import { importLibrary, setOptions } from "@googlemaps/js-api-loader";
import { Controller } from "@hotwired/stimulus";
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
let _loading = false;
let _loaded = false;
let _onLoadedCallbacks = [];
const parser = new DOMParser();
const parsedSvgs = /* @__PURE__ */ new Map();
function createSvgElement(html) {
	let parsed = parsedSvgs.get(html);
	if (void 0 === parsed) {
		parsed = parser.parseFromString(html, "image/svg+xml").documentElement;
		parsedSvgs.set(html, parsed);
	}
	return parsed.cloneNode(true);
}
var map_controller_default = class extends abstract_map_controller_default {
	async connect() {
		const onLoaded = () => {
			if (this.element.isConnected && !this.isConnected) super.connect();
		};
		if (_loaded) {
			onLoaded();
			return;
		}
		if (_loading) {
			_onLoadedCallbacks.push(onLoaded);
			return;
		}
		_loading = true;
		let { libraries = [], ...loaderOptions } = this.providerOptionsValue;
		setOptions(loaderOptions);
		libraries = ["core", ...libraries.filter((library) => library !== "core")];
		await Promise.all(libraries.map((library) => importLibrary(library)));
		_loading = false;
		_loaded = true;
		onLoaded();
		_onLoadedCallbacks.forEach((callback) => {
			callback();
		});
		_onLoadedCallbacks = [];
	}
	centerValueChanged() {
		if (this.map && this.hasCenterValue && this.centerValue) this.map.setCenter(this.centerValue);
	}
	zoomValueChanged() {
		if (this.map && this.hasZoomValue && this.zoomValue) this.map.setZoom(this.zoomValue);
	}
	minZoomValueChanged() {
		if (this.map && this.hasMinZoomValue && this.minZoomValue) this.map.setOptions({ minZoom: this.minZoomValue });
	}
	maxZoomValueChanged() {
		if (this.map && this.hasMaxZoomValue && this.maxZoomValue) this.map.setOptions({ maxZoom: this.maxZoomValue });
	}
	dispatchEvent(name, payload = {}) {
		payload.google = google;
		this.dispatch(name, {
			prefix: "ux:map",
			detail: payload
		});
	}
	doCreateMap({ definition }) {
		const { center, zoom, minZoom, maxZoom, options, bridgeOptions = {} } = definition;
		options.zoomControl = typeof options.zoomControlOptions !== "undefined";
		options.mapTypeControl = typeof options.mapTypeControlOptions !== "undefined";
		options.streetViewControl = typeof options.streetViewControlOptions !== "undefined";
		options.fullscreenControl = typeof options.fullscreenControlOptions !== "undefined";
		return new google.maps.Map(this.element, {
			center,
			zoom,
			minZoom,
			maxZoom,
			...options,
			...bridgeOptions
		});
	}
	doCreateMarker({ definition }) {
		const { "@id": _id, position, title, infoWindow, icon, bridgeOptions = {} } = definition;
		const marker = new google.maps.marker.AdvancedMarkerElement({
			position,
			title,
			map: this.map,
			...bridgeOptions
		});
		if (infoWindow) this.createInfoWindow({
			definition: infoWindow,
			element: marker
		});
		if (icon) {
			if (Object.prototype.hasOwnProperty.call(bridgeOptions, "content")) console.warn("[Symfony UX Map] Defining \"bridgeOptions.content\" for a marker with a custom icon is not supported and will be ignored.");
			this.doCreateIcon({
				definition: icon,
				element: marker
			});
		}
		return marker;
	}
	doRemoveMarker(marker) {
		marker.map = null;
	}
	doCreatePolygon({ definition }) {
		const { "@id": _id, points, infoWindow, bridgeOptions = {} } = definition;
		const polygon = new google.maps.Polygon({
			paths: points,
			map: this.map,
			...bridgeOptions
		});
		if (infoWindow) this.createInfoWindow({
			definition: infoWindow,
			element: polygon
		});
		return polygon;
	}
	doRemovePolygon(polygon) {
		polygon.setMap(null);
	}
	doCreatePolyline({ definition }) {
		const { "@id": _id, points, infoWindow, bridgeOptions = {} } = definition;
		const polyline = new google.maps.Polyline({
			path: points,
			map: this.map,
			...bridgeOptions
		});
		if (infoWindow) this.createInfoWindow({
			definition: infoWindow,
			element: polyline
		});
		return polyline;
	}
	doRemovePolyline(polyline) {
		polyline.setMap(null);
	}
	doCreateCircle({ definition }) {
		const { "@id": _id, center, radius, infoWindow, bridgeOptions = {} } = definition;
		const circle = new google.maps.Circle({
			center,
			radius,
			map: this.map,
			...bridgeOptions
		});
		if (infoWindow) this.createInfoWindow({
			definition: infoWindow,
			element: circle
		});
		return circle;
	}
	doRemoveCircle(circle) {
		circle.setMap(null);
	}
	doCreateRectangle({ definition }) {
		const { northEast, southWest, infoWindow, bridgeOptions = {} } = definition;
		const rectangle = new google.maps.Rectangle({
			bounds: new google.maps.LatLngBounds(southWest, northEast),
			map: this.map,
			...bridgeOptions
		});
		if (infoWindow) this.createInfoWindow({
			definition: infoWindow,
			element: rectangle
		});
		return rectangle;
	}
	doRemoveRectangle(rectangle) {
		rectangle.setMap(null);
	}
	doCreateInfoWindow({ definition, element }) {
		const { headerContent, content, opened, autoClose, bridgeOptions = {} } = definition;
		let position = null;
		if (element instanceof google.maps.Circle) position = element.getCenter();
		else if (element instanceof google.maps.Rectangle) position = element.getBounds()?.getCenter() || null;
		else if (element instanceof google.maps.Polygon || element instanceof google.maps.Polyline) {}
		const infoWindowOptions = {
			headerContent: this.createTextOrElement(headerContent),
			content: this.createTextOrElement(content),
			position,
			...bridgeOptions
		};
		const infoWindow = new google.maps.InfoWindow(infoWindowOptions);
		element.addListener("click", (event) => {
			if (autoClose) this.closeInfoWindowsExcept(infoWindow);
			if (infoWindowOptions.position === null) infoWindow.setPosition(event.latLng);
			infoWindow.open({
				map: this.map,
				anchor: element
			});
		});
		if (opened) {
			if (autoClose) this.closeInfoWindowsExcept(infoWindow);
			infoWindow.open({
				map: this.map,
				anchor: element
			});
		}
		return infoWindow;
	}
	doFitBoundsToMarkers() {
		if (this.markers.size === 0) return;
		const bounds = new google.maps.LatLngBounds();
		this.markers.forEach((marker) => {
			if (!marker.position) return;
			bounds.extend(marker.position);
		});
		this.map.fitBounds(bounds);
	}
	createTextOrElement(content) {
		if (!content) return null;
		if (content.includes("<")) {
			const div = document.createElement("div");
			div.innerHTML = content;
			return div;
		}
		return content;
	}
	doCreateIcon({ definition, element }) {
		const { type, width, height } = definition;
		if (type === IconTypes.Svg) element.content = createSvgElement(definition.html);
		else if (type === IconTypes.UxIcon) element.content = createSvgElement(definition._generated_html);
		else if (type === IconTypes.Url) {
			const icon = document.createElement("img");
			icon.width = width;
			icon.height = height;
			icon.src = definition.url;
			element.content = icon;
		} else throw new Error(`Unsupported icon type: ${type}.`);
	}
	closeInfoWindowsExcept(infoWindow) {
		this.infoWindows.forEach((otherInfoWindow) => {
			if (otherInfoWindow !== infoWindow) otherInfoWindow.close();
		});
	}
};
export { map_controller_default as default };
