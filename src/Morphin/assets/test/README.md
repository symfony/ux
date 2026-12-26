# Testing Morphin

## Run the suite

Install the workspace dependencies with `pnpm install` at the Symfony UX
repository root. Run the following commands from `src/Morphin/assets/`.

```sh
pnpm exec playwright install firefox ffmpeg
pnpm run build
pnpm run test
```

The shared browser configuration resolves the Chrome versions on the first
run. Rebuild after changing the source so browser tests exercise the latest
JavaScript and type tests read the latest declarations.

| Command                 | What it checks                                                                                                      |
| ----------------------- | ------------------------------------------------------------------------------------------------------------------- |
| `pnpm run test:unit`    | Vitest runs the TypeScript source in jsdom and checks the public types.                                             |
| `pnpm run test:browser` | Playwright runs both `morphin.js` and `morphin.min.js` in the minimum supported Chrome, current Chrome and Firefox. |

## Add a regression test

Use a [shared scenario](fixtures/scenarios.ts) when the same DOM update should
work in jsdom and in browsers. Each scenario runs against the source and both
builds. The runner updates the children of a `<main>` element.

- Set `before` and `incoming` to the initial and incoming HTML.
- Set `expected` when the result should differ from `incoming`.
- List selectors in `preserve` for nodes that must keep their identity.
- Pass serializable `options` so Playwright can send them to the page.

For example, the list scenarios check both the final order and whether the
original list items survived the move. Comparing HTML alone would miss a
regression that recreated every item.

Use a [unit test](unit/) for callbacks or exceptions and a [browser test](browser/)
for native behavior such as focus, selection and custom element callbacks.
Wrap browser tests in [`forEachBuild`](browser/builds.ts) to exercise both modules.
Add public type assertions to [the type tests](types/morphin.test-d.ts).

## Replay generated edits

The [tree generator](fixtures/trees.ts) uses a seed to reproduce the same
initial DOM and edits. Vitest runs 64 seeds by default, both with and without
draft preservation. Playwright runs 16 seeds per build and browser, enabling
`keepValue` for even seeds. A failure identifies the seed in the test or step name.

To replay seed 42 in both environments, run the following commands.

```sh
MORPHIN_FUZZ_SEED=42 pnpm exec vitest run test/unit/fuzz.test.ts
MORPHIN_FUZZ_SEED=42 pnpm exec playwright test test/browser/fuzz.test.ts --project=firefox-latest
```

Set `MORPHIN_FUZZ_RUNS` to run consecutive seeds starting at
`MORPHIN_FUZZ_SEED` (default `1`).

```sh
MORPHIN_FUZZ_RUNS=1000 pnpm exec vitest run test/unit/fuzz.test.ts
```

## Check DOM mutations

The [mutation tests](browser/mutations.test.ts) use `MutationObserver` to catch
unnecessary DOM writes. They check that unchanged trees and skipped regions
receive no mutations, that a one-item rotation moves only that item, and that
an insertion leaves existing siblings in place. These checks run without
wall-clock thresholds.
