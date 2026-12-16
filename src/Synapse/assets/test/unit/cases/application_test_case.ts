import { Application } from '../../../src/core/application';
import { DOMTestCase } from './dom_test_case';
import { Schema, defaultSchema } from '../../../src/core/schema';

export class TestApplication extends Application {
    handleError(error: Error, _message: string, _detail: object) {
        throw error;
    }
}

export class ApplicationTestCase extends DOMTestCase {
    schema: Schema = defaultSchema;
    application!: Application;

    async runTest(testName: string) {
        try {
            this.application = new TestApplication(this.fixtureElement, this.schema);
            this.setupApplication();
            void this.application.start();
            await super.runTest(testName);
        } finally {
            this.application.stop();
            this.application.router.contexts.forEach((context) => context.disconnect());
        }
    }

    setupApplication() {
        // Override in subclasses to register controllers
    }
}
