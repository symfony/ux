import { readFile } from 'node:fs/promises';
import type { Page } from '@playwright/test';

const origin = 'http://stimulus.test';
const distFile = new URL('../../dist/stimulus.js', import.meta.url);

export const stimulusModuleUrl = `${origin}/stimulus.js`;

export async function openStimulusPage(page: Page, html: string): Promise<void> {
    const module = await readFile(distFile, 'utf8');
    const classicScript = module.replace(/^export \{/m, 'window.Stimulus = {');
    const files: Record<string, { body: string; contentType: string }> = {
        '/': { body: html, contentType: 'text/html' },
        '/stimulus.js': { body: module, contentType: 'text/javascript' },
        '/stimulus.classic.js': { body: classicScript, contentType: 'text/javascript' },
    };

    await page.route(`${origin}/**`, (route) => {
        const file = files[new URL(route.request().url()).pathname];

        return file ? route.fulfill(file) : route.fulfill({ status: 404 });
    });
    await page.goto(`${origin}/`);
}
