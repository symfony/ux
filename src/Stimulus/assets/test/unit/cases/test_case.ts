import { describe, test } from 'vitest';
import { Assert } from './assert';
import { browserOnlyTests } from '../browser_only_tests';

export class TestCase {
    readonly assert: Assert;

    static defineModule(moduleName: string = this.name) {
        describe(moduleName, () => {
            this.manifest.forEach(([type, name]) => {
                if (type === 'skip' || this.shouldSkipTest(name) || browserOnlyTests[moduleName]?.includes(name)) {
                    test.skip(name, () => {});
                } else if (type === 'todo') {
                    test.fails(name, () => this.runTest(name, new Assert()));
                } else {
                    test(name, () => this.runTest(name, new Assert()));
                }
            });
        });
    }

    static runTest(testName: string, assert: Assert) {
        const testCase = new this(assert);
        return testCase.runTest(testName);
    }

    static shouldSkipTest(_testName: string): boolean {
        return false;
    }

    static get manifest() {
        return this.testPropertyNames.map((name) => [name.slice(0, 4), name.slice(5)]);
    }

    static get testNames(): string[] {
        return this.manifest.map(([_type, name]) => name);
    }

    static get testPropertyNames(): string[] {
        return Object.getOwnPropertyNames(this.prototype).filter((name) => name.match(/^(skip|test|todo) /));
    }

    constructor(assert: Assert) {
        this.assert = assert;
    }

    async runTest(testName: string) {
        try {
            await this.setup();
            await this.runTestBody(testName);
        } finally {
            await this.teardown();
        }
    }

    async runTestBody(testName: string) {
        const testCase = (this as any)[`test ${testName}`] || (this as any)[`todo ${testName}`];
        if (typeof testCase == 'function') {
            return testCase.call(this);
        } else {
            return Promise.reject(`test not found: "${testName}"`);
        }
    }

    async setup() {
        // Override this method in your subclass to prepare your test environment
    }

    async teardown() {
        // Override this method in your subclass to clean up your test environment
    }
}
