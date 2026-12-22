<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Icons;

/**
 * Creates sanitized {@see Icon} instances from SVG files or raw SVG bodies.
 *
 * SVG content can come from untrusted sources (the Iconify API, or local files
 * populated by user uploads) and ends up rendered as raw HTML. To prevent XSS,
 * script-capable elements and attributes are stripped from the SVG tree.
 *
 * @author Hugo Alliaume <hugo@alliau.me>
 *
 * @internal
 */
final class IconFactory
{
    // The elements of SVG that icons can need. Any other element is removed: <script> or <foreignObject>,
    // start tags after which browsers parse HTML instead of SVG, like <p> or <font>, and elements that
    // could become HTML elements, like <frame> or <noscript> when a live component is re-rendered.
    private const ALLOWED_ELEMENTS = [
        'a', 'animate', 'animatemotion', 'animatetransform', 'circle', 'clippath', 'defs', 'desc', 'ellipse',
        'feblend', 'fecolormatrix', 'fecomponenttransfer', 'fecomposite', 'feconvolvematrix', 'fediffuselighting',
        'fedisplacementmap', 'fedistantlight', 'fedropshadow', 'feflood', 'fefunca', 'fefuncb', 'fefuncg', 'fefuncr',
        'fegaussianblur', 'feimage', 'femerge', 'femergenode', 'femorphology', 'feoffset', 'fepointlight',
        'fespecularlighting', 'fespotlight', 'fetile', 'feturbulence', 'filter', 'g', 'image', 'line',
        'lineargradient', 'marker', 'mask', 'metadata', 'mpath', 'path', 'pattern', 'polygon', 'polyline',
        'radialgradient', 'rect', 'set', 'stop', 'style', 'svg', 'switch', 'symbol', 'text', 'textpath', 'title',
        'tspan', 'use', 'view',
    ];
    private const ANIMATION_ELEMENTS = ['animate', 'set', 'animatetransform', 'animatemotion'];
    private const SVG_NAMESPACE = 'http://www.w3.org/2000/svg';

    public function fromFile(string $filename): Icon
    {
        if (!class_exists(\DOMDocument::class)) {
            throw new \LogicException('The "DOM" PHP extension is required to create icons from files.');
        }

        $svg = file_get_contents($filename) ?: throw new \RuntimeException(\sprintf('The icon file "%s" could not be read.', $filename));

        // Iconify icons imported before UX Icons 2.28.2 declare this wrong namespace, and the sanitizer would remove all their elements
        $svg = str_replace(
            ['xmlns="https://www.w3.org/2000/svg"', "xmlns='https://www.w3.org/2000/svg'"],
            'xmlns="'.self::SVG_NAMESPACE.'"',
            $svg,
        );

        $document = new \DOMDocument();
        $document->preserveWhiteSpace = false;

        try {
            $document->loadXML($svg, \LIBXML_NONET);
        } catch (\Throwable $e) {
            throw new \RuntimeException(\sprintf('The icon file "%s" does not contain a valid SVG.', $filename), previous: $e);
        }

        if (null !== $document->doctype && null !== $document->documentElement) {
            $this->replaceEntityReferences($document->documentElement);
        }

        if ($this->hasMarkupInNamespaces($document)) {
            throw new \RuntimeException(\sprintf('The icon file "%s" does not contain a valid SVG.', $filename));
        }

        $svgElement = $this->singleSvgElement($document, $filename);

        $this->sanitizeElement($svgElement);

        $innerSvg = $this->innerSvg($document, $svgElement);

        if ('' === $innerSvg) {
            throw new \RuntimeException(\sprintf('The icon file "%s" contains an empty SVG.', $filename));
        }

        $attributes = array_map(static fn (\DOMAttr $a) => $a->value, [...$svgElement->attributes]);

        return new Icon($innerSvg, $attributes);
    }

    /**
     * @param array<string, string|bool> $attributes
     */
    public function fromBody(string $body, array $attributes = []): Icon
    {
        if (!class_exists(\DOMDocument::class)) {
            throw new \LogicException('The "DOM" PHP extension is required to create icons.');
        }

        // Some libxml versions stop parsing at a NUL byte after the root element. A body could
        // close the wrapping <svg> before the NUL byte, and the rest would not be sanitized.
        if (str_contains($body, "\0")) {
            throw new \RuntimeException('The icon body is not valid SVG.');
        }

        $document = new \DOMDocument();
        $wrapped = \sprintf('<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">%s</svg>', $body);

        try {
            $document->loadXML($wrapped, \LIBXML_NONET);
        } catch (\Throwable $e) {
            throw new \RuntimeException('The icon body is not valid SVG.', previous: $e);
        }

        if (null === $svgElement = $document->documentElement) {
            throw new \RuntimeException('The icon body is not valid SVG.');
        }

        if ($this->hasMarkupInNamespaces($document)) {
            throw new \RuntimeException('The icon body is not valid SVG.');
        }

        // Re-serializing is lossy: when the body is already safe, keep it untouched so
        // benign icons stay byte-for-byte identical (and the cached value stays stable).
        if (!$this->sanitizeElement($svgElement)) {
            return new Icon($body, $attributes);
        }

        return new Icon($this->innerSvg($document, $svgElement), $attributes);
    }

    /**
     * Removes script-capable elements and attributes from $element and its descendants.
     *
     * @return bool whether anything was removed
     */
    private function sanitizeElement(\DOMElement $element): bool
    {
        $modified = $this->sanitizeAttributes($element);

        // \DOMNodeList is live, so collect before mutating.
        $children = [];
        $rawNodes = [];
        foreach ($element->childNodes as $child) {
            if ($child instanceof \DOMElement) {
                $children[] = $child;
            } elseif ($child instanceof \DOMCdataSection || $child instanceof \DOMProcessingInstruction) {
                // The tree is parsed as XML but serialized as HTML: saveHTML() emits the raw
                // payload of CDATA sections and processing instructions verbatim, turning
                // "<![CDATA[<img onerror=...>]]>" into live markup (mutation XSS). Drop them.
                $rawNodes[] = $child;
            } elseif ($child instanceof \DOMComment) {
                // Browsers end a comment at "<!-->" or "<!--->", so what follows it would be live markup
                $rawNodes[] = $child;
            }
        }
        foreach ($rawNodes as $child) {
            if ($child instanceof \DOMCdataSection && 'style' === strtolower($element->localName)) {
                // Preserve CSS as text so HTML serialization cannot turn CDATA into markup.
                $element->replaceChild($element->ownerDocument->createTextNode($child->data), $child);

                // Written out again as escaped text, since the raw CDATA could end a <noscript> around the icon
                if (str_contains($child->data, '<')) {
                    $modified = true;
                }

                continue;
            }

            $element->removeChild($child);
            $modified = true;
        }
        foreach ($children as $child) {
            $name = strtolower($child->localName);

            // Only SVG elements are kept: where icons are parsed as XML, like in the Google Maps bridge
            // of ux-map, an XHTML <form> or <base> would be a live element of the page.
            if (!\in_array($child->namespaceURI, [self::SVG_NAMESPACE, null], true)
                || !\in_array($name, self::ALLOWED_ELEMENTS, true)
                || (\in_array($name, self::ANIMATION_ELEMENTS, true) && $this->animatesDangerousAttribute($child))
            ) {
                $element->removeChild($child);
                $modified = true;

                continue;
            }

            if ('style' === $name && preg_match('#</\s*style#i', $child->textContent)) {
                $element->removeChild($child);
                $modified = true;

                continue;
            }

            // Browsers parse the content of <title> and <desc> as HTML, so only their text is kept
            if (('title' === $name || 'desc' === $name) && $this->removeChildElements($child)) {
                $modified = true;
            }

            if ($this->sanitizeElement($child)) {
                $modified = true;
            }
        }

        return $modified;
    }

    /**
     * saveXML() writes the URI of namespaces as is, so a "<" in one could end a <noscript> around the icon.
     */
    private function hasMarkupInNamespaces(\DOMDocument $document): bool
    {
        foreach ((new \DOMXPath($document))->query('//namespace::*') ?: [] as $namespace) {
            if (str_contains($namespace->nodeValue, '<')) {
                return true;
            }
        }

        return false;
    }

    private function removeChildElements(\DOMElement $element): bool
    {
        $removed = false;
        foreach (iterator_to_array($element->childNodes) as $child) {
            if ($child instanceof \DOMElement) {
                $element->removeChild($child);
                $removed = true;
            }
        }

        return $removed;
    }

    /**
     * Entities declared in the DTD of a file are not replaced while parsing, and their references
     * would be written out as "&name;", which browsers read as HTML character references instead.
     */
    private function replaceEntityReferences(\DOMElement $element): void
    {
        foreach ($element->attributes as $attribute) {
            foreach ($attribute->childNodes as $child) {
                if ($child instanceof \DOMEntityReference) {
                    // The value has its entities replaced: it's the value that the sanitizer checks.
                    // It's set as a text node, since the value setter would read "&name;" in it as a reference again.
                    $value = $attribute->value;
                    while (null !== $attribute->firstChild) {
                        $attribute->removeChild($attribute->firstChild);
                    }
                    $attribute->appendChild($attribute->ownerDocument->createTextNode($value));

                    break;
                }
            }
        }

        foreach (iterator_to_array($element->childNodes) as $child) {
            if ($child instanceof \DOMEntityReference) {
                $element->removeChild($child);
            } elseif ($child instanceof \DOMElement) {
                $this->replaceEntityReferences($child);
            }
        }
    }

    private function sanitizeAttributes(\DOMElement $element): bool
    {
        $modified = false;

        // \DOMNamedNodeMap is live, so collect before mutating.
        $dangerous = [];
        foreach ($element->attributes as $attribute) {
            // The local name is what matters: fromFile() keys the attributes of the root element by local
            // name, and XML parsers resolve prefixes, so "x:onload" or "q:href" have to be checked too.
            // saveXML() writes the prefix as is, so "data-x:y" is a data-* attribute for browsers.
            if ($this->isDangerousAttribute($attribute->localName, $attribute->value)
                || str_starts_with(strtolower($attribute->nodeName), 'data-')
            ) {
                $dangerous[] = $attribute;
            }
        }
        foreach ($dangerous as $attribute) {
            $element->removeAttributeNode($attribute);
            $modified = true;
        }

        return $modified;
    }

    private function singleSvgElement(\DOMDocument $document, string $filename): \DOMElement
    {
        $svgElements = $document->getElementsByTagName('svg');

        if (0 === $svgElements->length) {
            throw new \RuntimeException(\sprintf('The icon file "%s" does not contain a valid SVG.', $filename));
        }

        if (1 !== $svgElements->length) {
            throw new \RuntimeException(\sprintf('The icon file "%s" contains more than one SVG.', $filename));
        }

        return $svgElements->item(0) ?? throw new \RuntimeException(\sprintf('The icon file "%s" does not contain a valid SVG.', $filename));
    }

    private function innerSvg(\DOMDocument $document, \DOMElement $svgElement): string
    {
        $innerSvg = '';
        foreach ($svgElement->childNodes as $node) {
            // Ignore comments and text nodes.
            if ($node instanceof \DOMComment || $node instanceof \DOMText) {
                continue;
            }

            $innerSvg .= $document->saveXML($node, \LIBXML_NOEMPTYTAG);
        }

        return $innerSvg;
    }

    private function animatesDangerousAttribute(\DOMElement $element): bool
    {
        foreach ($element->attributes as $attribute) {
            // HTML parsers read attribute names case-insensitively, so "ATTRIBUTENAME" is "attributeName" there
            if ('attributename' !== strtolower($attribute->localName)) {
                continue;
            }

            // A SMIL animation can install an event handler (on*) or a script-capable URL
            // (href, whatever its prefix, -> "javascript:...") onto its target element.
            $name = strtolower(trim($attribute->value));
            $name = substr($name, false === ($i = strrpos($name, ':')) ? 0 : $i + 1);

            if (str_starts_with($name, 'on') || 'href' === $name) {
                return true;
            }
        }

        return false;
    }

    private function isDangerousAttribute(string $name, string $value): bool
    {
        $name = strtolower($name);

        // Event handlers (onload, onclick, onbegin, ...).
        if (str_starts_with($name, 'on')) {
            return true;
        }

        // Stimulus, Turbo and LiveComponent run code from data-* attributes, like data-controller or data-action
        if (str_starts_with($name, 'data-')) {
            return true;
        }

        if ('href' === $name || 'xlink:href' === $name) {
            // Strip whitespace and control characters used to obfuscate the scheme.
            $url = strtolower(preg_replace('/[\s\x00-\x1F]+/', '', $value) ?? '');

            // Scheme-less references (relative paths, "#fragment" used by <use> sprites) are safe.
            if (!preg_match('#^[a-z][a-z0-9+.-]*:#', $url)) {
                return false;
            }

            // Allowlist known-safe schemes; everything else (javascript:, vbscript:,
            // data:text/html, data:image/svg+xml, ...) is treated as dangerous.
            if (preg_match('#^(?:https?|mailto|tel):#', $url)) {
                return false;
            }

            // data: URLs only for non-script raster image types.
            return !preg_match('#^data:image/(?:png|jpe?g|gif|webp|bmp|avif)(?:[;,]|$)#', $url);
        }

        return false;
    }
}
