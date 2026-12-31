/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

import { Controller } from '@hotwired/stimulus';
import Cropper from 'cropperjs';

import CropEvent = Cropper.CropEvent;

export default class CropperController extends Controller {
    declare readonly publicUrlValue: string;
    declare readonly optionsValue: object;

    static values = {
        publicUrl: String,
        options: Object,
    };

    private cropper: Cropper;
    private img: HTMLImageElement;

    connect() {
        // Create image view
        const img = document.createElement('img');
        img.classList.add('cropperjs-image');
        img.src = (this as any).publicUrlValue;

        const parent = (this.element as HTMLInputElement).parentNode;
        if (!parent) {
            throw new Error('Missing parent node for Cropperjs');
        }

        // A page restored from the cache of Turbo may still have the elements of the previous cropper
        for (const image of parent.querySelectorAll<HTMLImageElement & { cropper?: Cropper }>('.cropperjs-image')) {
            if (!image.cropper) {
                if (image.nextElementSibling?.classList.contains('cropper-container')) {
                    image.nextElementSibling.remove();
                }
                image.remove();
            }
        }

        parent.appendChild(img);

        const options: Cropper.Options = this.optionsValue;
        const selection = this.readSelection();
        if (selection) {
            options.data = selection;
            options.autoCrop = true;
        }
        this.dispatchEvent('pre-connect', { options, img });

        // Build the cropper
        const cropper = new Cropper(img, options);

        img.addEventListener('crop', (event) => {
            (this.element as HTMLInputElement).value = JSON.stringify((event as CropEvent).detail);
        });

        this.cropper = cropper;
        this.img = img;
        this.dispatchEvent('connect', { cropper, options, img });
    }

    disconnect() {
        this.cropper.destroy();
        this.img.remove();
    }

    private readSelection(): Cropper.Data | null {
        try {
            const data = JSON.parse((this.element as HTMLInputElement).value);

            return data?.width && data.height ? data : null;
        } catch {
            return null;
        }
    }

    private dispatchEvent(name: string, payload: any) {
        this.dispatch(name, { detail: payload, prefix: 'cropperjs' });
    }
}
