import { Controller } from "@hotwired/stimulus";
import Cropper from "cropperjs";
var CropperController = class extends Controller {
	static values = {
		publicUrl: String,
		options: Object
	};
	cropper;
	img;
	connect() {
		const img = document.createElement("img");
		img.classList.add("cropperjs-image");
		img.src = this.publicUrlValue;
		const parent = this.element.parentNode;
		if (!parent) throw new Error("Missing parent node for Cropperjs");
		for (const image of parent.querySelectorAll(".cropperjs-image")) if (!image.cropper) {
			if (image.nextElementSibling?.classList.contains("cropper-container")) image.nextElementSibling.remove();
			image.remove();
		}
		parent.appendChild(img);
		const options = this.optionsValue;
		const selection = this.readSelection();
		if (selection) {
			options.data = selection;
			options.autoCrop = true;
		}
		this.dispatchEvent("pre-connect", {
			options,
			img
		});
		const cropper = new Cropper(img, options);
		img.addEventListener("crop", (event) => {
			this.element.value = JSON.stringify(event.detail);
		});
		this.cropper = cropper;
		this.img = img;
		this.dispatchEvent("connect", {
			cropper,
			options,
			img
		});
	}
	disconnect() {
		this.cropper.destroy();
		this.img.remove();
	}
	readSelection() {
		try {
			const data = JSON.parse(this.element.value);
			return data?.width && data.height ? data : null;
		} catch {
			return null;
		}
	}
	dispatchEvent(name, payload) {
		this.dispatch(name, {
			detail: payload,
			prefix: "cropperjs"
		});
	}
};
export { CropperController as default };
