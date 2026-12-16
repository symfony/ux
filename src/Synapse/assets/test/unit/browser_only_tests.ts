// These upstream tests need a real browser: jsdom does not load iframes or run injected scripts,
// does not let a named form control shadow a property of the form (contains, nodeType, getAttribute),
// and does not report mutations inside a subtree that was just removed.
export const browserOnlyTests: Record<string, string[]> = {
    ActionTests: [
        'bubbling events in a form with a control named contains',
        'nested actions on a form with a control named nodeType',
        'nested actions on a form from another window with a control named nodeType',
    ],
    ApplicationStartTests: [
        'starting an application when the document is loading',
        'starting an application when the document is interactive',
        'starting an application when the document is complete',
    ],
    AttributeObserverTests: [
        'observes descendants of a form with a control named contains',
        'observes a form with a named nodeType control being added and removed',
    ],
    ChangeLifecycleTests: ['a form stops reporting target changes when a control shadows getAttribute'],
    ChangeTests: ['removed descendants keep mutations recorded before native delivery'],
    ES6Tests: ['ES6 controller classes'],
    SelectorObserverTests: ['should unmatch when element gets removed'],
};
