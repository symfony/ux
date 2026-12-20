import { expect, test } from '@playwright/test';
import { forEachBuild } from './builds';

forEachBuild(() => {
    test('keeps custom elements connected during native moves', async ({ page }) => {
        const result = await page.evaluate(() => {
            let disconnected = 0;
            customElements.define(
                'test-row',
                class extends HTMLElement {
                    disconnectedCallback() {
                        disconnected++;
                    }
                    connectedMoveCallback() {}
                }
            );
            const root = document.querySelector('main')!;
            root.innerHTML = '<test-row id="a"></test-row><test-row id="b"></test-row>';
            const first = root.firstChild;
            window.morph(root, '<test-row id="b"></test-row><test-row id="a"></test-row>', { contentOnly: true });
            return { same: first === root.lastChild, disconnected, native: 'moveBefore' in root };
        });
        expect(result.same).toBe(true);
        if (result.native) expect(result.disconnected).toBe(0);
    });
});
