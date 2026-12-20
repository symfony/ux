import { it } from 'vitest';
import { morph } from '../../src/morphin';
import { runScenario, scenarios } from '../fixtures/scenarios';

it.each(scenarios)('$name', (scenario) => runScenario(scenario, morph));
