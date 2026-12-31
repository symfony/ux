import { Controller } from "@hotwired/stimulus";
export default class CropperController extends Controller {
  readonly publicUrlValue: string;
  readonly optionsValue: object;
  static values: {
    publicUrl: StringConstructor;
    options: ObjectConstructor;
  };
  private cropper;
  private img;
  connect(): void;
  disconnect(): void;
  private readSelection;
  private dispatchEvent;
}
