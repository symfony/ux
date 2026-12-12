import { expect } from 'vitest';

type Matcher = RegExp | { name?: string; message?: string } | ((error: unknown) => boolean);

export class Assert {
    ok(value: unknown, message?: string): void {
        expect(value, message).toBeTruthy();
    }

    notOk(value: unknown, message?: string): void {
        expect(value, message).toBeFalsy();
    }

    equal(actual: unknown, expected: unknown, message?: string): void {
        // oxlint-disable-next-line eqeqeq
        expect(actual == expected, message ?? `expected ${String(actual)} to loosely equal ${String(expected)}`).toBe(
            true
        );
    }

    strictEqual(actual: unknown, expected: unknown, message?: string): void {
        expect(actual, message).toBe(expected);
    }

    deepEqual(actual: unknown, expected: unknown, message?: string): void {
        expect(actual, message).toEqual(expected);
    }

    throws(callback: () => unknown, matcher?: Matcher | string, message?: string): void {
        let error: unknown;
        let thrown = false;

        try {
            callback();
        } catch (caught) {
            thrown = true;
            error = caught;
        }

        expect(thrown, message ?? 'expected the callback to throw').toBe(true);

        if (matcher instanceof RegExp) {
            expect(String(error)).toMatch(matcher);
        } else if (typeof matcher === 'function') {
            expect(matcher(error)).toBe(true);
        } else if (typeof matcher === 'object') {
            expect(error).toMatchObject(matcher);
        }
    }

    raises(callback: () => unknown, matcher?: Matcher | string, message?: string): void {
        this.throws(callback, matcher, message);
    }

    pushResult({
        result,
        actual,
        expected,
        message,
    }: {
        result: boolean;
        actual: unknown;
        expected: unknown;
        message: string;
    }): void {
        if (!result) {
            expect(actual, message).toEqual(expected);
        }

        expect(result, message).toBe(true);
    }
}
