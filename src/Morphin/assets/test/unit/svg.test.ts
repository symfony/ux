import { expect, it } from 'vitest';
import { morph } from '../../src/morphin';
import { element } from '../helpers';

const xlink = 'http://www.w3.org/1999/xlink';

it('retains the SVG namespace and case-sensitive attributes', () => {
    const svg = element('<svg><circle id="a" r="1"></circle></svg>');
    const circle = svg.firstChild;
    morph(svg, '<svg viewBox="0 0 10 10"><path/><circle id="a" r="2"/></svg>');
    expect(svg.getAttribute('viewBox')).toBe('0 0 10 10');
    expect(svg.firstElementChild!.namespaceURI).toBe('http://www.w3.org/2000/svg');
    expect(svg.lastChild).toBe(circle);
    expect(svg.lastElementChild!.getAttribute('r')).toBe('2');
});

it.each([true, false])('updates qualified attributes with protection set to %s', (protect) => {
    const svg = element('<svg><use xlink:href="#a"/></svg>');
    const use = svg.firstElementChild!;
    morph(svg, '<svg><use xlink:href="#b" href="#c"/></svg>', { keepAttributes: protect ? ['xlink:href'] : [] });
    expect(svg.firstChild).toBe(use);
    expect(use.getAttributeNS(xlink, 'href')).toBe(protect ? '#a' : '#b');
    expect(use.getAttribute('href')).toBe('#c');
});

it('replaces an identically named node when the namespace changes', () => {
    const html = element('<a id="link"></a>');
    const svg = element('<svg><a id="link"/></svg>');
    const result = morph(html, svg.firstChild!);
    expect(result).not.toBe(html);
    expect(result.isEqualNode(svg.firstChild)).toBe(true);
});

it('keeps HTML children inside an SVG foreignObject in the HTML namespace', () => {
    const root = element('<svg><foreignObject><p id="a">A</p></foreignObject></svg>');
    const p = root.querySelector('p');
    morph(root, '<svg><foreignObject><b>B</b><p id="a">C</p></foreignObject></svg>');
    expect(root.querySelector('p')).toBe(p);
    expect(p!.textContent).toBe('C');
    expect(root.querySelector('b')!.namespaceURI).toBe('http://www.w3.org/1999/xhtml');
});
