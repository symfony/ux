import { readFile } from 'node:fs/promises';
import type { Page } from '@playwright/test';

const origin = 'http://synapse.test';
const distFile = new URL('../../dist/synapse.js', import.meta.url);

export const synapseModuleUrl = `${origin}/synapse.js`;

export async function openSynapsePage(page: Page, html: string): Promise<void> {
    const module = await readFile(distFile, 'utf8');
    const classicScript = module.replace(/^export \{/m, 'window.Synapse = {');
    const files: Record<string, { body: string; contentType: string }> = {
        '/': { body: html, contentType: 'text/html' },
        '/synapse.js': { body: module, contentType: 'text/javascript' },
        '/synapse.classic.js': { body: classicScript, contentType: 'text/javascript' },
    };

    await page.route(`${origin}/**`, (route) => {
        const file = files[new URL(route.request().url()).pathname];

        return file ? route.fulfill(file) : route.fulfill({ status: 404 });
    });
    await page.goto(`${origin}/`);
}
