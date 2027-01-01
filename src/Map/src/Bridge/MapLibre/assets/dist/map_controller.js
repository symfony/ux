import { Controller } from "@hotwired/stimulus";
import * as maplibregl from "maplibre-gl";
import "maplibre-gl/dist/maplibre-gl.css";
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
const EARTH_RADIUS = 6371008.8;
const CIRCLE_SIDES = 64;
const toRadians = (degrees) => degrees * Math.PI / 180;
const toDegrees = (radians) => radians * 180 / Math.PI;
function toPosition({ lat, lng }) {
	return [lng, lat];
}
function closeRing(ring) {
	const first = ring[0];
	const last = ring[ring.length - 1];
	if (!first || first[0] === last[0] && first[1] === last[1]) return ring;
	return [...ring, first];
}
function polygonCoordinates(points) {
	return (Array.isArray(points[0]) ? points : [points]).map((ring) => closeRing(ring.map(toPosition)));
}
function polylineCoordinates(points) {
	return points.map(toPosition);
}
function rectangleCoordinates(southWest, northEast) {
	return polygonCoordinates([
		southWest,
		{
			lat: southWest.lat,
			lng: northEast.lng
		},
		northEast,
		{
			lat: northEast.lat,
			lng: southWest.lng
		}
	]);
}
function circleCoordinates(center, radius) {
	const angularDistance = radius / EARTH_RADIUS;
	const centerLat = toRadians(center.lat);
	const centerLng = toRadians(center.lng);
	const ring = [];
	for (let side = 0; side < CIRCLE_SIDES; side++) {
		const bearing = -2 * Math.PI * side / CIRCLE_SIDES;
		const lat = Math.asin(Math.sin(centerLat) * Math.cos(angularDistance) + Math.cos(centerLat) * Math.sin(angularDistance) * Math.cos(bearing));
		const lng = centerLng + Math.atan2(Math.sin(bearing) * Math.sin(angularDistance) * Math.cos(centerLat), Math.cos(angularDistance) - Math.sin(centerLat) * Math.sin(lat));
		ring.push([toDegrees(lng), toDegrees(lat)]);
	}
	return [closeRing(ring)];
}
const DEFAULT_FILL_PAINT = {
	"fill-color": "#3388ff",
	"fill-opacity": .2
};
const DEFAULT_LINE_PAINT = {
	"line-color": "#3388ff",
	"line-width": 3
};
let shapesCount = 0;
function createLayers(id, geometry, options) {
	const fill = {
		id: `${id}-fill`,
		type: "fill",
		layout: { ...options.fill?.layout },
		paint: {
			...DEFAULT_FILL_PAINT,
			...options.fill?.paint
		}
	};
	const line = {
		id: `${id}-line`,
		type: "line",
		layout: { ...options.line?.layout },
		paint: {
			...DEFAULT_LINE_PAINT,
			...options.line?.paint
		}
	};
	return "Polygon" === geometry.type ? [fill, line] : [line];
}
var Shape = class {
	id;
	layerIds;
	#map;
	#geometry;
	#layers;
	#anchor;
	#subscriptions = [];
	#popup = null;
	#isHovered = false;
	constructor(map, geometry, options, anchor, styleLoaded) {
		this.id = `ux-map-${++shapesCount}`;
		this.#map = map;
		this.#geometry = geometry;
		this.#layers = createLayers(this.id, geometry, options);
		this.#anchor = anchor;
		this.layerIds = this.#layers.map(({ id }) => id);
		this.#subscriptions.push(map.on("style.load", () => this.#attach()));
		if (styleLoaded) this.#attach();
	}
	setPopup(popup) {
		if (!this.#popup) this.#subscriptions.push(this.#map.on("mouseenter", this.layerIds, () => this.#hover(true)), this.#map.on("mouseleave", this.layerIds, () => this.#hover(false)));
		this.#popup?.remove();
		this.#popup = popup;
		return this;
	}
	getPopup() {
		return this.#popup;
	}
	openPopup(lngLat = this.#anchor) {
		if (lngLat) this.#popup?.setLngLat(lngLat).addTo(this.#map);
	}
	remove() {
		for (const subscription of this.#subscriptions.splice(0)) subscription.unsubscribe();
		this.#popup?.remove();
		if (this.#isHovered) this.#hover(false);
		for (const layerId of this.layerIds) if (this.#map.getLayer(layerId)) this.#map.removeLayer(layerId);
		if (this.#map.getSource(this.id)) this.#map.removeSource(this.id);
	}
	#attach() {
		if (this.#map.getSource(this.id)) return;
		this.#map.addSource(this.id, {
			type: "geojson",
			data: {
				type: "Feature",
				properties: {},
				geometry: this.#geometry
			}
		});
		for (const layer of this.#layers) this.#map.addLayer({
			...layer,
			source: this.id
		});
	}
	#hover(isHovered) {
		this.#isHovered = isHovered;
		this.#map.getCanvas().style.cursor = isHovered ? "pointer" : "";
	}
};
function toSameOriginUrl(url, pageUrl) {
	if (new URL(url, pageUrl).origin === new URL(pageUrl).origin) return url;
	return URL.createObjectURL(new Blob([`import ${JSON.stringify(url)};`], { type: "text/javascript" }));
}
function resolveWorkerUrl() {
	const { resolve } = import.meta;
	let url;
	try {
		url = resolve("maplibre-gl/dist/maplibre-gl-worker.mjs");
	} catch {
		url = new URL("maplibre-gl/dist/maplibre-gl-worker.mjs", import.meta.url).href;
	}
	return toSameOriginUrl(url, location.href);
}
const FIT_BOUNDS_MAX_ZOOM = 17;
const FIT_BOUNDS_PADDING = 40;
const CLICK_TOLERANCE = 3;
function getBoundsCenter({ type, coordinates }) {
	const positions = "Polygon" === type ? coordinates[0] : coordinates;
	const bounds = new maplibregl.LngLatBounds();
	positions.forEach((position) => {
		bounds.extend(position);
	});
	return bounds.isEmpty() ? null : bounds.getCenter();
}
var map_controller_default = class extends abstract_map_controller_default {
	styleLoaded = false;
	disconnect() {
		this.map?.remove();
		this.styleLoaded = false;
		this.isConnected = false;
		this.markers.clear();
		this.polygons.clear();
		this.polylines.clear();
		this.circles.clear();
		this.rectangles.clear();
		this.infoWindows.length = 0;
	}
	centerValueChanged() {
		if (this.isConnected && this.hasCenterValue && this.centerValue) this.map.setCenter(this.centerValue);
	}
	zoomValueChanged() {
		if (this.isConnected && this.hasZoomValue && null !== this.zoomValue) this.map.setZoom(this.zoomValue);
	}
	minZoomValueChanged() {
		if (this.isConnected) this.map.setMinZoom(this.hasMinZoomValue ? this.minZoomValue : null);
	}
	maxZoomValueChanged() {
		if (this.isConnected) this.map.setMaxZoom(this.hasMaxZoomValue ? this.maxZoomValue : null);
	}
	dispatchEvent(name, payload = {}) {
		payload.maplibregl = maplibregl;
		this.dispatch(name, {
			prefix: "ux:map",
			detail: payload
		});
	}
	doCreateMap({ definition }) {
		const { center, zoom, minZoom, maxZoom, options, bridgeOptions = {} } = definition;
		const { style, bearing, pitch, navigationControlOptions } = options;
		if (!maplibregl.getWorkerUrl()) maplibregl.setWorkerUrl(resolveWorkerUrl());
		this.element.replaceChildren();
		const map = new maplibregl.Map({
			container: this.element,
			style,
			bearing,
			pitch,
			center: center ?? void 0,
			zoom: zoom ?? void 0,
			minZoom: minZoom ?? void 0,
			maxZoom: maxZoom ?? void 0,
			...bridgeOptions
		});
		map.on("styledataloading", () => {
			this.styleLoaded = false;
		});
		map.on("style.load", () => {
			this.styleLoaded = true;
		});
		map.on("click", (event) => this.onMapClick(event));
		if (navigationControlOptions) {
			const { position, ...controlOptions } = navigationControlOptions;
			map.addControl(new maplibregl.NavigationControl({
				...controlOptions,
				visualizePitch: true
			}), position);
		}
		return map;
	}
	doCreateMarker({ definition }) {
		const { "@id": _id, position, title, infoWindow, icon, bridgeOptions = {} } = definition;
		const markerOptions = { ...bridgeOptions };
		if (icon) {
			if (Object.prototype.hasOwnProperty.call(bridgeOptions, "element")) console.warn("[Symfony UX Map] Defining \"bridgeOptions.element\" for a marker with a custom icon is not supported and will be ignored.");
			markerOptions.element = document.createElement("div");
		}
		const marker = new maplibregl.Marker(markerOptions).setLngLat(position);
		if (title) {
			marker.getElement().title = title;
			marker.getElement().setAttribute("aria-label", title);
		}
		if (icon) this.doCreateIcon({
			definition: icon,
			element: marker
		});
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
		const { points, infoWindow, bridgeOptions } = definition;
		const geometry = {
			type: "Polygon",
			coordinates: polygonCoordinates(points)
		};
		return this.createShape(geometry, {
			infoWindow,
			bridgeOptions
		});
	}
	doRemovePolygon(polygon) {
		polygon.remove();
	}
	doCreatePolyline({ definition }) {
		const { points, infoWindow, bridgeOptions } = definition;
		const geometry = {
			type: "LineString",
			coordinates: polylineCoordinates(points)
		};
		return this.createShape(geometry, {
			infoWindow,
			bridgeOptions
		});
	}
	doRemovePolyline(polyline) {
		polyline.remove();
	}
	doCreateCircle({ definition }) {
		const { center, radius, infoWindow, bridgeOptions } = definition;
		const geometry = {
			type: "Polygon",
			coordinates: circleCoordinates(center, radius)
		};
		return this.createShape(geometry, {
			infoWindow,
			bridgeOptions,
			anchor: toPosition(center)
		});
	}
	doRemoveCircle(circle) {
		circle.remove();
	}
	doCreateRectangle({ definition }) {
		const { southWest, northEast, infoWindow, bridgeOptions } = definition;
		const geometry = {
			type: "Polygon",
			coordinates: rectangleCoordinates(southWest, northEast)
		};
		return this.createShape(geometry, {
			infoWindow,
			bridgeOptions
		});
	}
	doRemoveRectangle(rectangle) {
		rectangle.remove();
	}
	doCreateInfoWindow({ definition, element }) {
		const { headerContent, content, opened, autoClose, bridgeOptions = {} } = definition;
		const popup = new maplibregl.Popup({
			closeOnClick: autoClose,
			...bridgeOptions
		}).setHTML([headerContent, content].filter((x) => x).join("<br>"));
		popup.on("open", () => {
			if (autoClose) this.closePopups({ except: popup });
		});
		element.setPopup(popup);
		if (opened) {
			const { focusAfterOpen } = popup.options;
			popup.options.focusAfterOpen = bridgeOptions.focusAfterOpen ?? false;
			if (element instanceof Shape) element.openPopup();
			else element.togglePopup();
			popup.options.focusAfterOpen = focusAfterOpen;
		}
		return popup;
	}
	doCreateIcon({ definition, element }) {
		const { type, width, height } = definition;
		const markerElement = element.getElement();
		markerElement.style.width = `${width}px`;
		markerElement.style.height = `${height}px`;
		if (type === IconTypes.Svg) markerElement.innerHTML = definition.html;
		else if (type === IconTypes.UxIcon) markerElement.innerHTML = definition._generated_html;
		else if (type === IconTypes.Url) {
			const image = document.createElement("img");
			image.src = definition.url;
			image.alt = "";
			image.width = width;
			image.height = height;
			markerElement.replaceChildren(image);
		} else throw new Error(`Unsupported icon type: ${type}.`);
	}
	doFitBoundsToMarkers() {
		if (this.markers.size === 0) return;
		const bounds = new maplibregl.LngLatBounds();
		this.markers.forEach((marker) => {
			bounds.extend(marker.getLngLat());
		});
		const { clientWidth, clientHeight } = this.element;
		const padding = Math.min(FIT_BOUNDS_PADDING, Math.floor(Math.min(clientWidth, clientHeight) / 4));
		this.map.fitBounds(bounds, {
			bearing: this.map.getBearing(),
			padding,
			maxZoom: FIT_BOUNDS_MAX_ZOOM,
			animate: false
		});
	}
	createShape(geometry, { infoWindow, bridgeOptions = {}, anchor }) {
		const shape = new Shape(this.map, geometry, bridgeOptions, anchor ?? getBoundsCenter(geometry), this.styleLoaded);
		if (infoWindow) this.createInfoWindow({
			definition: infoWindow,
			element: shape
		});
		return shape;
	}
	onMapClick({ originalEvent, point, lngLat }) {
		if (originalEvent.target !== this.map.getCanvas()) return;
		const shapes = [
			this.polygons,
			this.polylines,
			this.circles,
			this.rectangles
		].flatMap((drawings) => [...drawings.values()]).filter((shape) => shape.getPopup());
		const layers = shapes.flatMap(({ layerIds }) => layerIds).filter((layerId) => this.map.getLayer(layerId));
		const [feature] = this.map.queryRenderedFeatures([[point.x - CLICK_TOLERANCE, point.y - CLICK_TOLERANCE], [point.x + CLICK_TOLERANCE, point.y + CLICK_TOLERANCE]], { layers });
		queueMicrotask(() => shapes.find(({ id }) => id === feature?.source)?.openPopup(lngLat));
	}
	closePopups({ except }) {
		this.infoWindows.forEach((popup) => {
			if (popup !== except) popup.remove();
		});
	}
};
export { map_controller_default as default };
