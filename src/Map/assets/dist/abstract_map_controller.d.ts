import { Controller } from "@hotwired/stimulus";
export type Point = {
  lat: number;
  lng: number;
};
export type Identifier = string;
export type WithIdentifier<T extends Record<string, unknown>> = T & {
  '@id': Identifier;
};
type ExtraData = Record<string, unknown>;
export declare const IconTypes: {
  readonly Url: "url";
  readonly Svg: "svg";
  readonly UxIcon: "ux-icon";
};
export type Icon = {
  width: number;
  height: number;
} & ({
  type: typeof IconTypes.UxIcon;
  name: string;
  _generated_html: string;
} | {
  type: typeof IconTypes.Url;
  url: string;
} | {
  type: typeof IconTypes.Svg;
  html: string;
});
export type MapDefinition<MapOptions, BridgeMapOptions> = {
  center: Point | null;
  zoom: number | null;
  minZoom: number | null;
  maxZoom: number | null;
  options: MapOptions;
  bridgeOptions?: BridgeMapOptions;
  extra: ExtraData;
};
export type MarkerDefinition<BridgeMarkerOptions, BridgeInfoWindowOptions> = WithIdentifier<{
  position: Point;
  title: string | null;
  infoWindow?: Omit<InfoWindowDefinition<BridgeInfoWindowOptions>, 'position'>;
  icon?: Icon;
  bridgeOptions?: BridgeMarkerOptions;
  extra: ExtraData;
}>;
export type PolygonDefinition<BridgePolygonOptions, BridgeInfoWindowOptions> = WithIdentifier<{
  infoWindow?: Omit<InfoWindowDefinition<BridgeInfoWindowOptions>, 'position'>;
  points: Array<Point> | Array<Array<Point>>;
  bridgeOptions?: BridgePolygonOptions;
  extra: ExtraData;
}>;
export type PolylineDefinition<BridgePolylineOptions, BridgeInfoWindowOptions> = WithIdentifier<{
  infoWindow?: Omit<InfoWindowDefinition<BridgeInfoWindowOptions>, 'position'>;
  points: Array<Point>;
  bridgeOptions?: BridgePolylineOptions;
  extra: ExtraData;
}>;
export type CircleDefinition<BridgeCircleOptions, BridgeInfoWindowOptions> = WithIdentifier<{
  infoWindow?: Omit<InfoWindowDefinition<BridgeInfoWindowOptions>, 'position'>;
  center: Point;
  radius: number;
  bridgeOptions?: BridgeCircleOptions;
  extra: ExtraData;
}>;
export type RectangleDefinition<BridgeRectangleOptions, BridgeInfoWindowOptions> = WithIdentifier<{
  infoWindow?: Omit<InfoWindowDefinition<BridgeInfoWindowOptions>, 'position'>;
  southWest: Point;
  northEast: Point;
  bridgeOptions?: BridgeRectangleOptions;
  extra: ExtraData;
}>;
export type InfoWindowDefinition<BridgeInfoWindowOptions> = {
  headerContent: string | null;
  content: string | null;
  position: Point;
  opened: boolean;
  autoClose: boolean;
  bridgeOptions?: BridgeInfoWindowOptions;
  extra: ExtraData;
};
export default abstract class export_default<MapOptions, BridgeMapOptions, BridgeMap, BridgeMarkerOptions, BridgeMarker, BridgeInfoWindowOptions, BridgeInfoWindow, BridgePolygonOptions, BridgePolygon, BridgePolylineOptions, BridgePolyline, BridgeCircleOptions, BridgeCircle, BridgeRectangleOptions, BridgeRectangle> extends Controller<HTMLElement> {
  static values: {
    providerOptions: ObjectConstructor;
    center: ObjectConstructor;
    zoom: NumberConstructor;
    minZoom: NumberConstructor;
    maxZoom: NumberConstructor;
    fitBoundsToMarkers: BooleanConstructor;
    markers: ArrayConstructor;
    polygons: ArrayConstructor;
    polylines: ArrayConstructor;
    circles: ArrayConstructor;
    rectangles: ArrayConstructor;
    options: ObjectConstructor;
    extra: ObjectConstructor;
    icons: ArrayConstructor;
  };
  centerValue: Point | null;
  zoomValue: number | null;
  minZoomValue: number | null;
  maxZoomValue: number | null;
  fitBoundsToMarkersValue: boolean;
  markersValue: Array<MarkerDefinition<BridgeMarkerOptions, BridgeInfoWindowOptions>>;
  polygonsValue: Array<PolygonDefinition<BridgePolygonOptions, BridgeInfoWindowOptions>>;
  polylinesValue: Array<PolylineDefinition<BridgePolylineOptions, BridgeInfoWindowOptions>>;
  circlesValue: Array<CircleDefinition<BridgeCircleOptions, BridgeInfoWindowOptions>>;
  rectanglesValue: Array<RectangleDefinition<BridgeRectangleOptions, BridgeInfoWindowOptions>>;
  optionsValue: MapOptions;
  extraValue: Record<string, unknown>;
  iconsValue: Array<string>;
  hasCenterValue: boolean;
  hasZoomValue: boolean;
  hasMinZoomValue: boolean;
  hasMaxZoomValue: boolean;
  hasFitBoundsToMarkersValue: boolean;
  hasMarkersValue: boolean;
  hasPolygonsValue: boolean;
  hasPolylinesValue: boolean;
  hasCirclesValue: boolean;
  hasRectanglesValue: boolean;
  hasOptionsValue: boolean;
  hasExtraValue: boolean;
  hasIconsValue: boolean;
  protected map: BridgeMap;
  protected markers: Map<string, BridgeMarker>;
  protected polygons: Map<string, BridgePolygon>;
  protected polylines: Map<string, BridgePolyline>;
  protected circles: Map<string, BridgeCircle>;
  protected rectangles: Map<string, BridgeRectangle>;
  protected infoWindows: Array<BridgeInfoWindow>;
  private infoWindowsByElement;
  protected isConnected: boolean;
  private initialValues;
  private createMarker;
  private createPolygon;
  private createPolyline;
  private createCircle;
  private createRectangle;
  protected abstract dispatchEvent(name: string, payload: Record<string, unknown>): void;
  connect(): void;
  disconnect(): void;
  createInfoWindow({ definition, element }: {
    definition: Omit<InfoWindowDefinition<BridgeInfoWindowOptions>, 'position'>;
    element: BridgeMarker | BridgePolygon | BridgePolyline | BridgeCircle | BridgeRectangle;
  }): BridgeInfoWindow;
  abstract centerValueChanged(): void;
  abstract zoomValueChanged(): void;
  abstract minZoomValueChanged(): void;
  abstract maxZoomValueChanged(): void;
  markersValueChanged(value?: typeof this.markersValue): void;
  polygonsValueChanged(value?: typeof this.polygonsValue): void;
  polylinesValueChanged(value?: typeof this.polylinesValue): void;
  circlesValueChanged(value?: typeof this.circlesValue): void;
  rectanglesValueChanged(value?: typeof this.rectanglesValue): void;
  protected abstract doCreateMap({ definition }: {
    definition: MapDefinition<MapOptions, BridgeMapOptions>;
  }): BridgeMap;
  protected abstract doFitBoundsToMarkers(): void;
  protected abstract doCreateMarker({ definition }: {
    definition: MarkerDefinition<BridgeMarkerOptions, BridgeInfoWindowOptions>;
  }): BridgeMarker;
  protected abstract doRemoveMarker(marker: BridgeMarker): void;
  protected abstract doCreatePolygon({ definition }: {
    definition: PolygonDefinition<BridgePolygonOptions, BridgeInfoWindowOptions>;
  }): BridgePolygon;
  protected abstract doRemovePolygon(polygon: BridgePolygon): void;
  protected abstract doCreatePolyline({ definition }: {
    definition: PolylineDefinition<BridgePolylineOptions, BridgeInfoWindowOptions>;
  }): BridgePolyline;
  protected abstract doRemovePolyline(polyline: BridgePolyline): void;
  protected abstract doCreateCircle({ definition }: {
    definition: CircleDefinition<BridgeCircleOptions, BridgeInfoWindowOptions>;
  }): BridgeCircle;
  protected abstract doRemoveCircle(circle: BridgeCircle): void;
  protected abstract doCreateRectangle({ definition }: {
    definition: RectangleDefinition<BridgeRectangleOptions, BridgeInfoWindowOptions>;
  }): BridgeRectangle;
  protected abstract doRemoveRectangle(rectangle: BridgeRectangle): void;
  protected abstract doCreateInfoWindow({ definition, element }: {
    definition: Omit<InfoWindowDefinition<BridgeInfoWindowOptions>, 'position'>;
    element: BridgeMarker | BridgePolygon | BridgePolyline | BridgeCircle | BridgeRectangle;
  }): BridgeInfoWindow;
  protected abstract doCreateIcon({ definition, element }: {
    definition: Icon;
    element: BridgeMarker;
  }): void;
  private resolveMarkerIcons;
  private createDrawingFactory;
  private onDrawChanged;
}
export {};
