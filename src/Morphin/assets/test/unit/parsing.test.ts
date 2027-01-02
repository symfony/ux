import { afterEach, describe, expect, it } from 'vitest';
import { morph } from '../../src/morphin';

const SVG = 'http://www.w3.org/2000/svg';
const MATHML = 'http://www.w3.org/1998/Math/MathML';

afterEach(() => {
    document.documentElement.removeAttribute('lang');
    document.documentElement.innerHTML = '<head></head><body></body>';
});

describe('outer tags in HTML strings', () => {
    it('updates the body from a <body> string', () => {
        const body = document.body;
        body.innerHTML = '<main>Old</main>';
        expect(morph(body, '<body class="new"><main>New</main></body>')).toBe(body);
        expect(document.body).toBe(body);
        expect(body.className).toBe('new');
        expect(body.innerHTML).toBe('<main>New</main>');
    });

    it('updates the head from a <head> string', () => {
        const head = document.head;
        expect(morph(head, '<head><title>New</title></head>')).toBe(head);
        expect(head.innerHTML).toBe('<title>New</title>');
    });

    it.each(['', '<!doctype html>', '<!-- page -->\n<!DOCTYPE html>\n'])(
        'updates a document from a full page starting with %j',
        (prologue) => {
            const root = document.documentElement;
            const body = document.body;
            const result = morph(
                document,
                prologue + '<html lang="fr"><head><title>T</title></head><body><p>New</p></body></html>\n'
            );
            expect(result).toBe(root);
            expect(document.body).toBe(body);
            expect(root.getAttribute('lang')).toBe('fr');
            expect(document.title).toBe('T');
            expect(body.innerHTML.trim()).toBe('<p>New</p>');
        }
    );

    it('updates the children of the document element with contentOnly', () => {
        const body = document.body;
        morph(document.documentElement, '<head><title>T</title></head><body><p>New</p></body>', { contentOnly: true });
        expect(document.body).toBe(body);
        expect(body.innerHTML).toBe('<p>New</p>');
        expect(document.title).toBe('T');
    });
});

describe('foreign content in HTML strings', () => {
    function svg(markup: string) {
        document.body.innerHTML = '<svg>' + markup + '</svg>';
        return document.body.firstElementChild!;
    }

    it('keeps an SVG element in the SVG namespace', () => {
        const circle = svg('<circle r="1"></circle>').firstElementChild!;
        expect(morph(circle, '<circle r="2"></circle>')).toBe(circle);
        expect(circle.getAttribute('r')).toBe('2');
    });

    it('creates SVG children with contentOnly', () => {
        const root = svg('');
        morph(root, '<circle r="1"></circle><g><rect></rect></g>', { contentOnly: true });
        expect([...root.querySelectorAll('*')].map((node) => node.namespaceURI)).toEqual([SVG, SVG, SVG]);
    });

    it('updates the svg element from an <svg> string', () => {
        const root = svg('');
        expect(morph(root, '<svg><circle></circle></svg>')).toBe(root);
        expect(root.firstElementChild!.namespaceURI).toBe(SVG);
        expect(root.firstElementChild!.localName).toBe('circle');
    });

    it('parses HTML children of a foreignObject as HTML', () => {
        const target = svg('<foreignObject></foreignObject>').firstElementChild!;
        morph(target, '<input>', { contentOnly: true });
        expect(target.firstElementChild!.namespaceURI).toBe('http://www.w3.org/1999/xhtml');
    });

    it('creates MathML children with contentOnly', () => {
        document.body.innerHTML = '<math></math>';
        const math = document.body.firstElementChild!;
        morph(math, '<mi>x</mi>', { contentOnly: true });
        expect(math.firstElementChild!.namespaceURI).toBe(MATHML);
    });
});

it.each([
    ['<svg><desc></desc></svg>', 'desc'],
    ['<svg><title></title></svg>', 'title'],
    ['<math><mtext></mtext></math>', 'mtext'],
    ['<math><annotation-xml encoding="text/html"></annotation-xml></math>', 'annotation-xml'],
])('parses HTML children at the integration point of %s', (markup, name) => {
    document.body.innerHTML = markup;
    const target = document.body.querySelector(name)!;
    morph(target, '<a href="#">l</a>', { contentOnly: true });
    expect(target.firstElementChild!.namespaceURI).toBe('http://www.w3.org/1999/xhtml');
});

it('keeps an HTML element that breaks out of SVG content', () => {
    document.body.innerHTML = '<svg></svg>';
    const svg = document.body.firstElementChild!;
    morph(svg, '<div>x</div>', { contentOnly: true });
    expect(svg.innerHTML).toBe('<div>x</div>');
});

it.each([
    ['body', '<body>a</body><div>second</div>'],
    ['head', '<head><title>a</title></head><body>b</body>'],
] as const)('rejects a second root after the %s', (name, markup) => {
    expect(() => morph(document[name], markup)).toThrow(TypeError);
});

it('accepts closing tags, comments and blanks after the root', () => {
    morph(document.body, '<body>a</body>\n</html>\n<!-- end -->\n');
    expect(document.body.textContent!.trim()).toBe('a');
});

it('accepts a root whose text gets longer in lower case', () => {
    const text = 'İ'.repeat(20);
    morph(document.body, `<body>${text}</body>`);
    expect(document.body.textContent).toBe(text);
});
