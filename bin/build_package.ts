/**
 * This file is used to compile the assets from an UX package.
 */

import * as fs from 'node:fs';
import * as path from 'node:path';
import { parseArgs } from 'node:util';
import { globSync } from 'tinyglobby';
import { build } from 'tsdown';
import { readPackageJSON } from 'pkg-types';
import { DEFAULT_BASELINE } from './baseline.ts';
import { baselineTarget } from './baseline_target.ts';

const args = parseArgs({
    allowPositionals: true,
    options: {
        watch: {
            type: 'boolean',
            description: 'Watch the source files for changes and rebuild when necessary.',
        },
    },
});

async function main() {
    const packageRoot = path.resolve(process.cwd(), args.positionals[0]);
    const isWatch = args.values.watch || false;

    if (!fs.existsSync(packageRoot)) {
        console.error(`The package directory "${packageRoot}" does not exist.`);
        process.exit(1);
    }

    if (!fs.existsSync(path.join(packageRoot, 'package.json'))) {
        console.error(`The package directory "${packageRoot}" does not contain a package.json file.`);
        process.exit(1);
    }

    const packageData = await readPackageJSON(path.join(packageRoot, 'package.json'));
    const isStimulusBundle = '@symfony/stimulus-bundle' === packageData.name;
    const isReactOrVue = '@symfony/ux-react' === packageData.name || '@symfony/ux-vue' === packageData.name;
    const isTurbo = '@symfony/ux-turbo' === packageData.name;
    const isInspector = '@symfony/ux-inspector' === packageData.name;
    const isSynapse = '@symfony/ux-synapse' === packageData.name;

    const inputJsFile = packageData?.config?.js_source;
    const inputCssFile = packageData?.config?.css_source;
    const inputFiles = [
        ...globSync('src/*controller.ts'),
        ...(inputJsFile ? [inputJsFile] : []),
        ...(isTurbo ? ['src/mercure_stream_source_element.ts'] : []),
        ...(isInspector ? ['src/inspector.ts'] : []),
        ...(isSynapse ? ['src/synapse.ts', 'src/loader.ts', 'src/controllers.ts'] : []),
        ...(isStimulusBundle ? ['src/loader.ts', 'src/controllers.ts'] : []),
        ...(isReactOrVue ? ['src/loader.ts', 'src/components.ts'] : []),
        ...(inputCssFile ? [inputCssFile] : []),
    ];

    const external = new Set([
        // We force "dependencies" and "peerDependencies" to be external to avoid bundling them.
        ...Object.keys(packageData.dependencies || {}),
        ...Object.keys(packageData.peerDependencies || {}),
        // The "controllers.js" is generated on-the-fly by StimulusLoaderJavaScriptCompiler
        ...(isStimulusBundle || isSynapse ? ['./controllers.js'] : []),
        // The application maps this name to Synapse, so the loader and the controllers share one copy
        // TODO Replace with "@symfony/ux-synapse" for Symfony UX 4
        ...(isSynapse ? ['@hotwired/stimulus'] : []),
        // The "components.js" files are generated on-the-fly by *ControllerLoaderAssetCompiler
        ...(isReactOrVue ? ['./components.js'] : []),
    ]);

    const outDir = path.join(packageRoot, 'dist');

    await build({
        entry: inputFiles,
        outDir,
        clean: true,
        watch: isWatch,
        format: 'esm',
        platform: 'browser',
        target: baselineTarget(packageData.config?.baseline ?? DEFAULT_BASELINE),
        tsconfig: path.join(packageRoot, 'tsconfig.json'),
        inputOptions: {
            experimental: {
                attachDebugInfo: 'none',
            },
        },
        dts: {
            entry: inputFiles.filter((inputFile) => !inputFile.endsWith('.css')),
        },
        ...(inputCssFile
            ? {
                  css: {
                      minify: true,
                      fileName: inputCssFile
                          .split('/')
                          .pop()
                          .replace(/\.css$/, '.min.css'),
                  },
              }
            : {}),
        // Prevent esbuild to inline relative and "external" imports (like "./components.js" for React, Vue).
        unbundle: isStimulusBundle || isReactOrVue,
        deps: {
            neverBundle: Array.from(external),
            onlyBundle: ['idiomorph'],
        },
        plugins: [
            {
                name: 'symfony-ux:clean-output',
                renderChunk(code, chunk) {
                    let result = code;

                    // Remove standalone JSDoc comments only from .js files (preserve them in .d.ts).
                    // Stop at the first closing delimiter, including for inline type casts.
                    if (chunk.fileName.endsWith('.js')) {
                        result = result.replace(/^\s*\/\*\*(?:[^*]|\*(?!\/))*\*\/[ \t]*(?:\r?\n|$)/gm, (match) =>
                            match.includes('@deprecated') ? match : ''
                        );
                    }

                    return result.endsWith('\n') ? result : `${result}\n`;
                },
            },
        ],
    });
}

main();
