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
    public const SVG_NAMESPACE = 'http://www.w3.org/2000/svg';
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
    // The SVG attributes that icons can need, besides aria-*. Other attributes are removed, like the
    // ones that JavaScript libraries read, for example x-init for Alpine.js, hx-get for htmx or v-html for Vue.
    private const ALLOWED_ATTRIBUTES = [
        'accumulate', 'additive', 'alignment-baseline', 'amplitude', 'attributename', 'attributetype', 'azimuth',
        'basefrequency', 'baseline-shift', 'baseprofile', 'begin', 'bias', 'by', 'calcmode', 'class', 'clip',
        'clip-path', 'clip-rule', 'clippathunits', 'color', 'color-interpolation', 'color-interpolation-filters',
        'color-profile', 'color-rendering', 'cursor', 'cx', 'cy', 'd', 'diffuseconstant', 'direction', 'display',
        'divisor', 'dominant-baseline', 'dur', 'dx', 'dy', 'edgemode', 'elevation', 'enable-background', 'end',
        'exponent', 'fill', 'fill-opacity', 'fill-rule', 'filter', 'filterunits', 'flood-color', 'flood-opacity',
        'focusable', 'font', 'font-family', 'font-size', 'font-size-adjust', 'font-stretch', 'font-style',
        'font-variant', 'font-weight', 'fr', 'from', 'fx', 'fy', 'glyph-orientation-horizontal',
        'glyph-orientation-vertical', 'gradienttransform', 'gradientunits', 'height', 'href', 'id', 'image-rendering',
        'in', 'in2', 'intercept', 'k1', 'k2', 'k3', 'k4', 'kernelmatrix', 'kernelunitlength', 'kerning', 'keypoints',
        'keysplines', 'keytimes', 'lang', 'lengthadjust', 'letter-spacing', 'lighting-color', 'limitingconeangle',
        'marker', 'marker-end', 'marker-mid', 'marker-start', 'markerheight', 'markerunits', 'markerwidth', 'mask',
        'mask-type', 'maskcontentunits', 'maskunits', 'max', 'media', 'method', 'min', 'mode', 'numoctaves', 'offset',
        'opacity', 'operator', 'order', 'orient', 'origin', 'overflow', 'paint-order', 'path', 'pathlength',
        'patterncontentunits', 'patterntransform', 'patternunits', 'pointer-events', 'points', 'pointsatx', 'pointsaty',
        'pointsatz', 'preservealpha', 'preserveaspectratio', 'primitiveunits', 'r', 'radius', 'refx', 'refy',
        'repeatcount', 'repeatdur', 'requiredextensions', 'requiredfeatures', 'restart', 'result', 'role', 'rotate',
        'rx', 'ry', 'scale', 'seed', 'shape-rendering', 'side', 'slope', 'spacing', 'specularconstant',
        'specularexponent', 'spreadmethod', 'startoffset', 'stddeviation', 'stitchtiles', 'stop-color', 'stop-opacity',
        'stroke', 'stroke-dasharray', 'stroke-dashoffset', 'stroke-linecap', 'stroke-linejoin', 'stroke-miterlimit',
        'stroke-opacity', 'stroke-width', 'style', 'surfacescale', 'systemlanguage', 'tabindex', 'tablevalues',
        'target', 'targetx', 'targety', 'text-anchor', 'text-decoration', 'text-overflow', 'text-rendering',
        'textlength', 'to', 'transform', 'transform-origin', 'type', 'unicode-bidi', 'values', 'vector-effect',
        'version', 'viewbox', 'visibility', 'white-space', 'width', 'word-spacing', 'writing-mode', 'x', 'x1', 'x2',
        'xchannelselector', 'y', 'y1', 'y2', 'ychannelselector', 'z', 'zoomandpan',
    ];
    private const ALLOWED_XLINK_ATTRIBUTES = ['actuate', 'arcrole', 'href', 'role', 'show', 'title', 'type'];

    public function fromFile(string $filename): Icon
    {
        $svg = file_get_contents($filename) ?: throw new \RuntimeException(\sprintf('The icon file "%s" could not be read.', $filename));

        $document = $this->parse($svg, \sprintf('The icon file "%s" does not contain a valid SVG.', $filename));

        if (null !== $document->doctype && null !== $document->documentElement) {
            $this->replaceEntityReferences($document->documentElement);
        }

        $svgElement = $this->singleSvgElement($document, $filename);

        $this->sanitizeElement($svgElement);

        $innerSvg = $this->innerSvg($svgElement);

        if ('' === $innerSvg) {
            throw new \RuntimeException(\sprintf('The icon file "%s" contains an empty SVG.', $filename));
        }

        // Unlike the legacy \DOMDocument API, \Dom\XMLDocument exposes the SVG namespace
        // declaration as a regular "xmlns" attribute, so an icon read from disk renders
        // identically to one fetched on-demand from Iconify (which sets it explicitly).
        $attributes = array_map(static fn (\Dom\Attr $a) => $a->value, [...$svgElement->attributes]);

        return new Icon($innerSvg, $attributes);
    }

    /**
     * @param array<string, string|bool> $attributes
     */
    public function fromBody(string $body, array $attributes = []): Icon
    {
        // Some libxml versions stop parsing at a NUL byte after the root element. A body could
        // close the wrapping <svg> before the NUL byte, and the rest would not be sanitized.
        if (str_contains($body, "\0")) {
            throw new \RuntimeException('The icon body is not valid SVG.');
        }

        $wrapped = \sprintf('<svg xmlns="%s" xmlns:xlink="http://www.w3.org/1999/xlink">%s</svg>', self::SVG_NAMESPACE, $body);

        $document = $this->parse($wrapped, 'The icon body is not valid SVG.');

        if (null === $svgElement = $document->documentElement) {
            throw new \RuntimeException('The icon body is not valid SVG.');
        }

        // Re-serializing is lossy: when the body is already safe, keep it untouched so
        // benign icons stay byte-for-byte identical (and the cached value stays stable).
        if (!$this->sanitizeElement($svgElement)) {
            return new Icon($body, $attributes);
        }

        return new Icon($this->innerSvg($svgElement), $attributes);
    }

    private function parse(string $svg, string $errorMessage): \Dom\XMLDocument
    {
        try {
            // LIBXML_NOBLANKS drops ignorable whitespace between elements (indentation);
            // LIBXML_NOERROR silences libxml warnings; malformed SVG still raises a \DOMException.
            return \Dom\XMLDocument::createFromString($svg, \LIBXML_NONET | \LIBXML_NOERROR | \LIBXML_NOBLANKS);
        } catch (\Throwable $e) {
            throw new \RuntimeException($errorMessage, previous: $e);
        }
    }

    /**
     * Removes script-capable elements and attributes from $element and its descendants.
     *
     * @return bool whether anything was removed
     */
    private function sanitizeElement(\Dom\Element $element): bool
    {
        $modified = $this->sanitizeAttributes($element);

        // \Dom\NodeList is live, so collect before mutating.
        $children = [];
        $rawNodes = [];
        $cssNodes = [];
        foreach ($element->childNodes as $child) {
            if ($child instanceof \Dom\Element) {
                $children[] = $child;
            } elseif ($child instanceof \Dom\ProcessingInstruction
                || ($child instanceof \Dom\CDATASection && 'style' !== strtolower($element->localName))
            ) {
                // The tree is parsed as XML but serialized as HTML: saveHtml() emits the raw
                // payload of CDATA sections and processing instructions verbatim, turning
                // "<![CDATA[<img onerror=...>]]>" into live markup (mutation XSS). Drop them,
                // except the CSS of a <style> element, which the "</style>" check below covers.
                $rawNodes[] = $child;
            } elseif ($child instanceof \Dom\Comment) {
                // Browsers end a comment at "<!-->" or "<!--->", so what follows it would be live markup
                $rawNodes[] = $child;
            } elseif ($child instanceof \Dom\CDATASection && str_contains($child->data, '<')) {
                // Written out again as escaped text, since the raw CDATA could end a <noscript> around the icon
                $cssNodes[] = $child;
            }
        }
        foreach ($rawNodes as $child) {
            $element->removeChild($child);
            $modified = true;
        }
        foreach ($cssNodes as $child) {
            $element->replaceChild($element->ownerDocument->createTextNode($child->data), $child);
            $modified = true;
        }
        foreach ($children as $child) {
            $name = strtolower($child->localName);

            // saveHtml() serializes an XHTML <style>, <xmp>, <noembed>... as raw text, turning
            // "&lt;img onerror=...&gt;" into live markup, while the browser parses it as SVG.
            if (!\in_array($child->namespaceURI, [self::SVG_NAMESPACE, null], true)
                || !\in_array($name, self::ALLOWED_ELEMENTS, true)
                || (\in_array($name, self::ANIMATION_ELEMENTS, true) && $this->animatesDangerousAttribute($child))
            ) {
                $element->removeChild($child);
                $modified = true;

                continue;
            }

            // <style> is kept (themes rely on it, e.g. prefers-color-scheme). Unlike in HTML, an SVG
            // <style> can have child elements, so it is sanitized like any other element, and
            // dropped on a "</style>" breakout attempt.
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

    private function removeChildElements(\Dom\Element $element): bool
    {
        $removed = false;
        foreach (iterator_to_array($element->childNodes) as $child) {
            if ($child instanceof \Dom\Element) {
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
    private function replaceEntityReferences(\Dom\Element $element): void
    {
        foreach ($element->attributes as $attribute) {
            foreach ($attribute->childNodes as $child) {
                if ($child instanceof \Dom\EntityReference) {
                    // The value has its entities replaced: it's the value that the sanitizer checks
                    $attribute->value = $attribute->value;

                    break;
                }
            }
        }

        foreach (iterator_to_array($element->childNodes) as $child) {
            if ($child instanceof \Dom\EntityReference) {
                $element->removeChild($child);
            } elseif ($child instanceof \Dom\Element) {
                $this->replaceEntityReferences($child);
            }
        }
    }

    private function sanitizeAttributes(\Dom\Element $element): bool
    {
        $modified = false;

        // \Dom\NamedNodeMap is live, so collect before mutating.
        $dangerous = [];
        foreach ($element->attributes as $attribute) {
            // The local name is what matters, since XML parsers resolve prefixes and saveHtml() writes
            // XLink attributes as "xlink:...", so "q:href" or "x:onload" have to be checked too.
            // Other prefixes are written as is, so "data-x:y" is a data-* attribute for browsers.
            if (!$this->isAllowedAttribute($attribute)
                || $this->isDangerousAttribute($attribute->localName, $attribute->value)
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

    private function isAllowedAttribute(\Dom\Attr $attribute): bool
    {
        $name = strtolower($attribute->localName);

        return match ($attribute->namespaceURI) {
            // "xlink:href" has no namespace in files that don't declare the "xlink" prefix
            null => \in_array($name, self::ALLOWED_ATTRIBUTES, true) || str_starts_with($name, 'aria-') || 'xlink:href' === $name,
            'http://www.w3.org/1999/xlink' => \in_array($name, self::ALLOWED_XLINK_ATTRIBUTES, true),
            'http://www.w3.org/XML/1998/namespace' => 'space' === $name || 'lang' === $name,
            'http://www.w3.org/2000/xmlns/' => true,
            default => false,
        };
    }

    private function singleSvgElement(\Dom\XMLDocument $document, string $filename): \Dom\Element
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

    private function innerSvg(\Dom\Element $svgElement): string
    {
        // Import the sanitized SVG into an HTML document so its children serialize as HTML5:
        // the namespace-aware XML serializer would otherwise redeclare "xmlns" on every
        // top-level child and self-close elements. HTML5 output has neither, matching how the
        // icon is embedded in a page.
        $html = \Dom\HTMLDocument::createEmpty();
        $imported = $html->importNode($svgElement, true);

        $innerSvg = '';
        foreach ($imported->childNodes as $node) {
            // Ignore comments and text nodes (e.g. indentation in the source file).
            if ($node instanceof \Dom\Comment || $node instanceof \Dom\Text) {
                continue;
            }

            $innerSvg .= $html->saveHtml($node);
        }

        return $innerSvg;
    }

    private function animatesDangerousAttribute(\Dom\Element $element): bool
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

        // saveHtml() writes "<" raw in attribute values, which could end a <noscript> around the icon
        if (str_contains($value, '<')) {
            return true;
        }

        // saveHtml() writes elements without their prefix, so where icons are parsed as XML, like in the
        // Google Maps bridge of ux-map, they take the default namespace in scope, which must remain SVG
        if ('xmlns' === $name && self::SVG_NAMESPACE !== $value) {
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
