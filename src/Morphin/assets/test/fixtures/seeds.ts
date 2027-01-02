import { env } from 'node:process';

// Replay one failure with MORPHIN_FUZZ_SEED=42. Increase coverage with MORPHIN_FUZZ_RUNS=1000.
export function fuzzSeeds(defaultRuns: number) {
    const first = Number(env.MORPHIN_FUZZ_SEED ?? 1);
    const runs = Number(env.MORPHIN_FUZZ_RUNS ?? (env.MORPHIN_FUZZ_SEED ? 1 : defaultRuns));
    if (
        !Number.isSafeInteger(first) ||
        !Number.isSafeInteger(runs) ||
        runs < 1 ||
        first < 0 ||
        first + runs > 2 ** 32
    ) {
        throw new Error('Expected a positive run count and unsigned 32-bit seeds.');
    }

    return Array.from({ length: runs }, (_, index) => first + index);
}
