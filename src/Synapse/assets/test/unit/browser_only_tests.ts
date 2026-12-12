// These upstream tests need a real browser: jsdom does not load iframes or run injected scripts,
// does not let a form control named "contains" shadow the form's method,
// and does not report mutations inside a subtree that was just removed.
export const browserOnlyTests: Record<string, string[]> = {
    ActionTests: ['bubbling events in a form with a control named contains'],
    ApplicationStartTests: [
        'starting an application when the document is loading',
        'starting an application when the document is interactive',
        'starting an application when the document is complete',
    ],
    AttributeObserverTests: ['observes descendants of a form with a control named contains'],
    ES6Tests: ['ES6 controller classes'],
    SelectorObserverTests: ['should unmatch when element gets removed'],
};
