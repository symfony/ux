import { mergeConfig } from 'vitest/config';
import configShared from '../../../vitest.config.base.mjs';

export default mergeConfig(configShared, {
    // The upstream tests declare the properties Stimulus generates as plain class fields,
    // which would shadow them with the standard class field semantics.
    oxc: {
        assumptions: { setPublicClassFields: true },
        typescript: { removeClassFieldsWithoutInitializer: true },
    },
    test: {
        // The value tests write invalid values on purpose: the observer rethrows the error outside the test.
        onUnhandledError(error) {
            if (error.message?.startsWith('Stimulus Value "test.')) {
                return false;
            }
        },
        typecheck: {
            enabled: true,
            include: ['test/types/**/*.test-d.ts'],
            tsconfig: './test/tsconfig.json',
        },
    },
});
