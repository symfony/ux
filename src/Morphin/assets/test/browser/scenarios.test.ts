import { test } from '@playwright/test';
import { forEachBuild } from './builds';
import { runScenario, scenarios } from '../fixtures/scenarios';

forEachBuild(() => {
    for (const scenario of scenarios) {
        test(scenario.name, async ({ page }) => {
            await page.evaluate(runScenario, scenario);
        });
    }
});
