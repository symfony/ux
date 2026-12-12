import { appendFileSync } from 'node:fs';
import * as path from 'node:path';
import { Browser, BrowserTag, detectBrowserPlatform, install, resolveBuildId } from '@puppeteer/browsers';

const platform = detectBrowserPlatform();
const installBrowserCommonOpts = {
    platform,
    cacheDir: path.join(import.meta.dirname, '../browsers'),
    downloadProgressCallback: 'default',
};

// Lowest versions are computed from "defaults and fully supports es6-module" query,
// see https://browsersl.ist/#q=defaults+and+fully+supports+es6-module

export async function getBrowsers({ chromeLowest = '130.0.6669.0' } = {}) {
    // Resolving "chrome@latest" requests the Chrome for Testing API, and Playwright loads its config
    // again in every worker: resolve the browsers once and pass them on through the environment.
    if (process.env.UX_BROWSERS) {
        return JSON.parse(process.env.UX_BROWSERS);
    }

    const browsers = {
        'chrome@lowest': await install({
            ...installBrowserCommonOpts,
            browser: Browser.CHROME,
            // The lowest version where:
            // - Chrome and associated Chromedriver could easily be downloaded
            // - there is no compatibility issues like "WebDriver Bidi command \"session.subscribe\" failed with error"
            // - there is no timeout issues when requesting Vitest webserver
            // @see https://raw.githubusercontent.com/GoogleChromeLabs/chrome-for-testing/refs/heads/main/data/known-good-versions-with-downloads.json
            buildId: await resolveBuildId(Browser.CHROME, platform, chromeLowest),
        }),

        'chrome@latest': await install({
            ...installBrowserCommonOpts,
            browser: Browser.CHROME,
            buildId: await resolveBuildId(Browser.CHROME, platform, BrowserTag.STABLE),
        }),

        // TODO: I don't find a way to install a specific Firefox version and make it usable
        // with Playwright. It's surely related to patch things (https://playwright.dev/docs/browsers#firefox),
        // but even a non-branded version like Nightly doesn't work.

        // 'firefox@lowest': await install({
        //     ...installBrowserCommonOpts,
        //     browser: Browser.FIREFOX,
        //     buildId: '128.0a1',
        //     baseUrl: 'https://ftp.mozilla.org/pub/firefox/nightly/2024/06/2024-06-01-09-33-40-mozilla-central'
        // }),
        //
        // 'firefox@latest': await install({
        //     ...installBrowserCommonOpts,
        //     browser: Browser.FIREFOX,
        //     buildId: await resolveBuildId(Browser.FIREFOX, platform, BrowserTag.NIGHTLY),
        // }),
    };
    process.env.UX_BROWSERS = JSON.stringify(browsers);

    return browsers;
}

if (import.meta.main) {
    console.log('Browsers installed:', await getBrowsers());

    // On GitHub Actions, the next steps of the job reuse them.
    if (process.env.GITHUB_ENV) {
        appendFileSync(process.env.GITHUB_ENV, `UX_BROWSERS=${process.env.UX_BROWSERS}\n`);
    }
}
