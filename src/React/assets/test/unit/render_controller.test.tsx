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
import { useLayoutEffect } from 'react';
import { afterEach, describe, expect, it } from 'vitest';
import { clearDOM, mountDOM } from '../../../../../test/stimulus-helpers';
import ReactController from '../../src/render_controller';

// Controller used to check the actual controller was properly booted
class CheckController extends Controller {
    connect() {
        this.element.addEventListener('react:connect', () => {
            this.element.classList.add('connected');
        });

        this.element.addEventListener('react:mount', () => {
            this.element.classList.add('mounted');
        });
    }
}

let application: Application;

const startStimulus = () => {
    application = Application.start();
    application.register('check', CheckController);
    application.register('react', ReactController);
};

function ReactComponent(props: { fullName?: string }) {
    return <div>Hello {props.fullName ? props.fullName : 'without props'}</div>;
}

function FailingCleanupComponent() {
    useLayoutEffect(
        () => () => {
            throw new Error('Cleanup failed');
        },
        []
    );

    return <div>Hello</div>;
}

(window as any).resolveReactComponent = (name: string) => {
    return name === 'FailingCleanupComponent' ? FailingCleanupComponent : ReactComponent;
};

describe('ReactController', () => {
    afterEach(() => {
        application.stop();
        clearDOM();
    });

    it('connect with props', async () => {
        const container = mountDOM(`
          <div data-testid="component"
              data-controller="check react"
              data-react-component-value="ReactComponent"
              data-react-props-value="{&quot;fullName&quot;: &quot;Titouan Galopin&quot;}" />
        `);

        const component = getByTestId(container, 'component');
        expect(component).not.toHaveClass('connected');
        expect(component).not.toHaveClass('mounted');

        startStimulus();
        await waitFor(() => expect(component).toHaveClass('connected'));
        await waitFor(() => expect(component).toHaveClass('mounted'));
        await waitFor(() => expect(component.innerHTML).toEqual('<div>Hello Titouan Galopin</div>'));

        clearDOM();
    });

    it('connect without props', async () => {
        const container = mountDOM(`
          <div data-testid="component" id="container-2"
              data-controller="check react"
              data-react-component-value="ReactComponent" />
        `);

        const component = getByTestId(container, 'component');
        expect(component).not.toHaveClass('connected');
        expect(component).not.toHaveClass('mounted');

        startStimulus();
        await waitFor(() => expect(component).toHaveClass('connected'));
        await waitFor(() => expect(component).toHaveClass('mounted'));
        await waitFor(() => expect(component.innerHTML).toEqual('<div>Hello without props</div>'));

        clearDOM();
    });

    it('renders the component again when its element is moved in the DOM', async () => {
        const container = mountDOM(`
          <div data-testid="component"
              data-controller="check react"
              data-react-component-value="ReactComponent"
              data-react-props-value="{&quot;fullName&quot;: &quot;Titouan Galopin&quot;}"></div>
          <div data-testid="target"></div>
        `);

        const component = getByTestId(container, 'component');

        startStimulus();
        await waitFor(() => expect(component).toHaveClass('mounted'));
        await waitFor(() => expect(component.innerHTML).toEqual('<div>Hello Titouan Galopin</div>'));

        component.classList.remove('mounted');
        getByTestId(container, 'target').appendChild(component);

        await waitFor(() => expect(component).toHaveClass('mounted'));
        await waitFor(() => expect(component.innerHTML).toEqual('<div>Hello Titouan Galopin</div>'));
    });

    it('renders the component again when its element is removed then added back', async () => {
        const container = mountDOM(`
          <div data-testid="component"
              data-controller="check react"
              data-react-component-value="ReactComponent"
              data-react-props-value="{&quot;fullName&quot;: &quot;Titouan Galopin&quot;}"></div>
        `);

        const component = getByTestId(container, 'component');

        startStimulus();
        await waitFor(() => expect(component).toHaveClass('mounted'));
        await waitFor(() => expect(component.innerHTML).toEqual('<div>Hello Titouan Galopin</div>'));

        component.classList.remove('mounted');
        component.remove();
        await waitFor(() => expect(component.innerHTML).toEqual(''));

        container.appendChild(component);

        await waitFor(() => expect(component).toHaveClass('mounted'));
        await waitFor(() => expect(component.innerHTML).toEqual('<div>Hello Titouan Galopin</div>'));
    });

    it('renders the component again when its cleanup failed', async () => {
        // The cleanup error is expected: React 18 throws it to Stimulus, React 19 reports it on the window
        const ignoreError = (event: ErrorEvent) => event.preventDefault();
        window.addEventListener('error', ignoreError);

        const container = mountDOM(`
          <div data-testid="component"
              data-controller="check react"
              data-react-component-value="FailingCleanupComponent"></div>
          <div data-testid="target"></div>
        `);

        const component = getByTestId(container, 'component');

        startStimulus();
        application.handleError = () => {};
        await waitFor(() => expect(component).toHaveClass('mounted'));
        await waitFor(() => expect(component.innerHTML).toEqual('<div>Hello</div>'));

        component.classList.remove('mounted');
        getByTestId(container, 'target').appendChild(component);

        await waitFor(() => expect(component).toHaveClass('mounted'));
        await waitFor(() => expect(component.innerHTML).toEqual('<div>Hello</div>'));

        application.stop();
        window.removeEventListener('error', ignoreError);
    });
});
