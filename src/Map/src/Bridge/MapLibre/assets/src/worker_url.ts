/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

export function toSameOriginUrl(url: string, pageUrl: string): string {
    if (new URL(url, pageUrl).origin === new URL(pageUrl).origin) {
        return url;
    }

    // MapLibre wraps such a worker itself, but webpack and Rspack break that code
    return URL.createObjectURL(new Blob([`import ${JSON.stringify(url)};`], { type: 'text/javascript' }));
}

export function resolveWorkerUrl(): string {
    // Calling "import.meta.resolve()" directly breaks with Rspack
    const { resolve } = import.meta;

    let url: string;
    try {
        // Only an importmap can resolve it, the build tools rely on the URL below
        url = resolve('maplibre-gl/dist/maplibre-gl-worker.mjs');
    } catch {
        url = new URL('maplibre-gl/dist/maplibre-gl-worker.mjs', import.meta.url).href;
    }

    return toSameOriginUrl(url, location.href);
}
