/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

import { Application, Controller } from '@hotwired/stimulus';
import { getByTestId, waitFor } from '@testing-library/dom';
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { clearDOM, mountDOM } from '../../../../../test/stimulus-helpers';
import CropperjsController from '../../src/controller';

let cropper: Cropper | null = null;

// Controller used to check the actual controller was properly booted
class CheckController extends Controller {
    connect() {
        this.element.addEventListener('cropperjs:connect', (event: any) => {
            this.element.classList.add('connected');
            cropper = event.detail.cropper;
        });
    }
}

let application: Application;

const startStimulus = () => {
    application = Application.start();
    application.register('check', CheckController);
    application.register('cropperjs', CropperjsController);
};

const dataToJsonAttribute = (data: any) => {
    const container = document.createElement('div');
    container.dataset.foo = JSON.stringify(data);

    // returns the now-escaped string, ready to be used in an HTML attribute
    return container.outerHTML.match(/data-foo="(.+)"/)[1];
};

describe('CropperjsController', () => {
    let container: HTMLElement;

    beforeEach(() => {
        container = mountDOM(`
            <div id="form_photo" class="cropperjs">
                <input type="hidden" id="form_photo_options" name="form[photo][options]"
                    data-testid="input"
                    data-controller="check cropperjs"
                    data-cropperjs-public-url-value="https://symfony.com/logos/symfony_black_02.png"
                    data-cropperjs-options-value="${dataToJsonAttribute({
                        viewMode: 1,
                        dragMode: 'move',
                    })}"
                >
            </div>
        `);
    });

    afterEach(() => {
        application.stop();
        clearDOM();
        cropper = null;
    });

    it('connect', async () => {
        expect(getByTestId(container, 'input')).not.toHaveClass('connected');

        startStimulus();
        await waitFor(() => expect(getByTestId(container, 'input')).toHaveClass('connected'));
        expect(cropper.options.viewMode).toBe(1);
        expect(cropper.options.dragMode).toBe('move');
    });

    it('removes the cropper when it disconnects', async () => {
        startStimulus();
        await waitFor(() => expect(getByTestId(container, 'input')).toHaveClass('connected'));
        const destroy = vi.spyOn(cropper, 'destroy');

        getByTestId(container, 'input').removeAttribute('data-controller');
        await waitFor(() => expect(destroy).toHaveBeenCalledOnce());
        expect(container.querySelector('.cropperjs-image')).toBeNull();
    });

    it('replaces the cropper of a page restored from the cache of Turbo', async () => {
        getByTestId(container, 'input').insertAdjacentHTML(
            'afterend',
            '<img class="cropperjs-image cropper-hidden"><div class="cropper-container"></div>'
        );

        startStimulus();
        await waitFor(() => expect(getByTestId(container, 'input')).toHaveClass('connected'));
        expect(container.querySelectorAll('.cropperjs-image')).toHaveLength(1);
        expect(container.querySelector('.cropperjs-image')).not.toHaveClass('cropper-hidden');
        expect(container.querySelector('.cropper-container')).toBeNull();
    });

    it('keeps the other croppers of the same parent', async () => {
        const input = getByTestId(container, 'input');
        const otherInput = input.cloneNode() as HTMLInputElement;
        input.after(otherInput);

        startStimulus();
        await waitFor(() => expect(input).toHaveClass('connected'));
        await waitFor(() => expect(otherInput).toHaveClass('connected'));
        expect(container.querySelectorAll('.cropperjs-image')).toHaveLength(2);
    });

    it('selects the area stored in the field', async () => {
        const data = { x: 10, y: 20, width: 300, height: 200, rotate: 90, scaleX: 1, scaleY: 1 };
        const input = getByTestId(container, 'input') as HTMLInputElement;
        input.value = JSON.stringify(data);
        input.dataset.cropperjsOptionsValue = JSON.stringify({
            autoCrop: false,
            data: { x: 0, y: 0, width: 50, height: 50 },
        });

        startStimulus();
        await waitFor(() => expect(input).toHaveClass('connected'));
        expect(cropper.options.data).toEqual(data);
        expect(cropper.options.autoCrop).toBe(true);
    });

    it.each(['', '{"x":0,"y":0,"width":null,"height":null,"rotate":0}', 'invalid'])(
        'keeps the default area when the field contains "%s"',
        async (value) => {
            const data = { x: 0, y: 0, width: 50, height: 50 };
            const input = getByTestId(container, 'input') as HTMLInputElement;
            input.value = value;
            input.dataset.cropperjsOptionsValue = JSON.stringify({ data });

            startStimulus();
            await waitFor(() => expect(input).toHaveClass('connected'));
            expect(cropper.options.data).toEqual(data);
        }
    );
});
