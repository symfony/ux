import path from 'node:path';
import { mergeConfig } from 'vitest/config';
import configShared from '../../../vitest.config.base.mjs';

export default mergeConfig(configShared, {
    resolve: {
        alias: {
            // TODO Remove this alias for Symfony UX 4
            '@hotwired/stimulus': path.join(import.meta.dirname, 'src', 'synapse.ts'),
        },
    },
    // The upstream tests declare the properties Synapse generates as plain class fields,
    // which would shadow them with the standard class field semantics.
    oxc: {
        assumptions: { setPublicClassFields: true },
        typescript: { removeClassFieldsWithoutInitializer: true },
    },
    test: {
        // The value tests write invalid values on purpose: the observer rethrows the error outside the test.
        onUnhandledError(error) {
            if (error.message?.startsWith('Synapse Value "test.')) {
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
