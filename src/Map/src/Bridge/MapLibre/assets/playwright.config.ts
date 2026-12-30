import { defineConfig } from '@playwright/test';
import baseConfig from '../../../../../../playwright.config.base';

export default defineConfig({
    ...baseConfig,
    projects: baseConfig.projects?.map((project) => {
        if (!project.name?.startsWith('chrome-')) {
            return project;
        }

        return {
            ...project,
            use: {
                ...project.use,
                launchOptions: {
                    ...project.use?.launchOptions,
                    // Headless Chrome needs it to run WebGL without a GPU
                    args: ['--enable-unsafe-swiftshader'],
                },
            },
        };
    }),
});
