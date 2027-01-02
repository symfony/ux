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
import { afterEach, describe, expect, it, vi } from 'vitest';
import { clearDOM, mountDOM } from '../../../../../test/stimulus-helpers';
import NotifyController from '../../src/controller';

// Controller used to check the actual controller was properly booted
class CheckController extends Controller {
    connect() {
        this.element.addEventListener('notify:connect', () => {
            this.element.classList.add('connected');
        });
    }
    disconnect() {
        this.element.classList.remove('connected');
    }
}

const startStimulus = (): Application => {
    const application = Application.start();

    application.register('check', CheckController);
    application.register('notify', NotifyController);

    return application;
};

describe('NotifyController', () => {
    let application: Application;

    afterEach(() => {
        clearDOM();
        application.stop();
        vi.clearAllMocks();
    });

    const addEventListenerMock = vi.fn();
    const removeEventListenerMock = vi.fn();
    const closeMock = vi.fn();

    global.EventSource = vi.fn(function () {
        this.addEventListener = addEventListenerMock;
        this.removeEventListener = removeEventListenerMock;
        this.close = closeMock;
    });

    global.Notification = {};

    const mountNotify = (extraAttributes = '') =>
        mountDOM(`
            <div
                data-testid="notify"
                data-controller="check notify"
                data-notify-topics-value="&#x5B;&quot;https&#x3A;&#x5C;&#x2F;&#x5C;&#x2F;symfony.com&#x5C;&#x2F;notifier&quot;&#x5D;"
                data-notify-hub-value="http&#x3A;&#x2F;&#x2F;localhost&#x3A;9090&#x2F;.well-known&#x2F;mercure"
                ${extraAttributes}
            ></div>
        `);

    it('create and destroy event sources', async () => {
        const container = mountNotify();

        expect(getByTestId(container, 'notify')).not.toHaveClass('connected');

        application = startStimulus();

        await waitFor(() => expect(getByTestId(container, 'notify')).toHaveClass('connected'));

        const u = new URL('http://localhost:9090/.well-known/mercure');
        u.searchParams.append('topic', 'https://symfony.com/notifier');

        expect(global.EventSource).toBeCalledTimes(1);
        expect(global.EventSource).toBeCalledWith(u);
        expect(addEventListenerMock).toBeCalledTimes(1);

        clearDOM();

        await waitFor(() => expect(getByTestId(container, 'notify')).not.toHaveClass('connected'));

        expect(removeEventListenerMock).toBeCalledTimes(1);
        expect(closeMock).toBeCalledTimes(1);
    });

    it('opens new event sources when the element is moved in the DOM', async () => {
        const container = mountNotify();
        const element = getByTestId(container, 'notify');

        application = startStimulus();

        await waitFor(() => expect(element).toHaveClass('connected'));

        const target = document.createElement('div');
        container.append(target);
        target.append(element);

        await waitFor(() => expect(global.EventSource).toBeCalledTimes(2));

        const [closed, opened] = global.EventSource.mock.instances;

        expect(closeMock.mock.contexts).toHaveLength(1);
        expect(closeMock.mock.contexts[0]).toBe(closed);
        expect(addEventListenerMock).toBeCalledTimes(2);
        expect(addEventListenerMock.mock.contexts[1]).toBe(opened);
    });

    it('opens new event sources when the element is removed, then added again', async () => {
        const container = mountNotify();
        const element = getByTestId(container, 'notify');

        application = startStimulus();

        await waitFor(() => expect(element).toHaveClass('connected'));

        element.remove();

        await waitFor(() => expect(closeMock).toBeCalledTimes(1));
        expect(global.EventSource).toBeCalledTimes(1);

        container.append(element);

        await waitFor(() => expect(global.EventSource).toBeCalledTimes(2));

        expect(addEventListenerMock).toBeCalledTimes(2);
        expect(closeMock).toBeCalledTimes(1);
    });

    it('subscribes with the "match" query parameter on a Mercure protocol 1.0 hub', async () => {
        const container = mountNotify('data-notify-protocol-version-value="1.0"');

        application = startStimulus();

        await waitFor(() => expect(getByTestId(container, 'notify')).toHaveClass('connected'));

        const u = new URL('http://localhost:9090/.well-known/mercure');
        u.searchParams.append('match', 'https://symfony.com/notifier');

        expect(global.EventSource).toBeCalledTimes(1);
        expect(global.EventSource).toBeCalledWith(u);
    });
});
