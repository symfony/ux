import { mergeConfig } from 'vitest/config';
import configShared from '../../../vitest.config.base.mjs';

export default mergeConfig(configShared, {
    test: {
        setupFiles: ['test/setup.ts'],
    },
});
