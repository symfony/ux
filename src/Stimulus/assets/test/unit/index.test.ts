import type { TestCase } from './cases/test_case';

const modules = import.meta.glob<{ default: typeof TestCase }>('./modules/**/*_tests.ts', { eager: true });

Object.values(modules).forEach((module) => module.default.defineModule());
