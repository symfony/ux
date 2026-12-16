<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Icons\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\UX\Icons\Icon;
use Symfony\UX\Icons\IconFactory;

final class IconFactoryTest extends TestCase
{
    /**
     * @dataProvider provideSanitizedBodies
     */
    #[DataProvider('provideSanitizedBodies')]
    public function testFromBodySanitizes(string $body, string $expected): void
    {
        $icon = new IconFactory()->fromBody($body);

        $this->assertInstanceOf(Icon::class, $icon);
        $this->assertSame($expected, $icon->getInnerSvg());
    }

    /**
     * @dataProvider provideSafeBodies
     */
    #[DataProvider('provideSafeBodies')]
    public function testFromBodyKeepsSafeContentVerbatim(string $body): void
    {
        // Safe content must be returned byte-for-byte (no lossy re-serialization).
        $this->assertSame($body, new IconFactory()->fromBody($body)->getInnerSvg());
    }

    /**
     * @dataProvider provideInvalidBodies
     */
    #[DataProvider('provideInvalidBodies')]
    public function testFromBodyThrowsOnInvalidSvg(string $body): void
    {
        $this->expectException(\RuntimeException::class);

        new IconFactory()->fromBody($body);
    }

    public function testFromBodyKeepsGivenAttributes(): void
    {
        $icon = new IconFactory()->fromBody('<rect onload="alert(1)"/>', ['viewBox' => '0 0 16 16', 'xmlns' => 'http://www.w3.org/2000/svg']);

        $this->assertSame('<rect></rect>', $icon->getInnerSvg());
        $this->assertSame(['viewBox' => '0 0 16 16', 'xmlns' => 'http://www.w3.org/2000/svg'], $icon->getAttributes());
    }

    public function testFromFileSanitizesPrefixedAttributesOfTheRootElement(): void
    {
        $filename = tempnam(sys_get_temp_dir(), 'ux_icon_');
        try {
            file_put_contents($filename, '<svg xmlns="http://www.w3.org/2000/svg" xmlns:x="urn:x" x:onload="alert(1)" viewBox="0 0 24 24"><path d="M0 0"/></svg>');

            $this->assertSame(['xmlns' => 'http://www.w3.org/2000/svg', 'xmlns:x' => 'urn:x', 'viewBox' => '0 0 24 24'], new IconFactory()->fromFile($filename)->getAttributes());
        } finally {
            unlink($filename);
        }
    }

    public function testFromFileSanitizesDataAttributesOfTheRootElement(): void
    {
        $filename = tempnam(sys_get_temp_dir(), 'ux_icon_');
        try {
            file_put_contents($filename, '<svg xmlns="http://www.w3.org/2000/svg" xmlns:x="urn:x" data-controller="live" x:data-live-url-value="https://example.com/" viewBox="0 0 24 24"><path d="M0 0"/></svg>');

            $this->assertSame(['xmlns' => 'http://www.w3.org/2000/svg', 'xmlns:x' => 'urn:x', 'viewBox' => '0 0 24 24'], new IconFactory()->fromFile($filename)->getAttributes());
        } finally {
            unlink($filename);
        }
    }

    public function testFromFileKeepsOnlySvgAttributesOfTheRootElement(): void
    {
        $filename = tempnam(sys_get_temp_dir(), 'ux_icon_');
        try {
            file_put_contents($filename, '<svg xmlns="http://www.w3.org/2000/svg" xmlns:inkscape="http://www.inkscape.org/namespaces/inkscape" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" inkscape:version="1.0" x-init="alert(1)" hx-get="/account/delete" hx-trigger="load"><path d="M0 0"/></svg>');

            $this->assertSame(['xmlns' => 'http://www.w3.org/2000/svg', 'xmlns:inkscape' => 'http://www.inkscape.org/namespaces/inkscape', 'viewBox' => '0 0 24 24', 'fill' => 'currentColor', 'aria-hidden' => 'true'], new IconFactory()->fromFile($filename)->getAttributes());
        } finally {
            unlink($filename);
        }
    }

    public function testFromFileSanitizesMaliciousIcon(): void
    {
        $icon = new IconFactory()->fromFile(__DIR__.'/../Fixtures/svg/malicious.svg');

        // <script>, <foreignObject>, <set attributeName="on*"> dropped; on* and javascript: attributes stripped.
        $this->assertSame(
            '<rect fill="red"></rect><a><path d="M0 0"></path></a><circle cx="1" cy="1" r="1"></circle>',
            $icon->getInnerSvg(),
        );
        // The on* attribute on the root <svg> is stripped; namespace declarations are preserved
        // so the icon renders identically to one fetched on-demand from Iconify.
        $this->assertSame(['xmlns' => 'http://www.w3.org/2000/svg', 'xmlns:xlink' => 'http://www.w3.org/1999/xlink', 'viewBox' => '0 0 24 24'], $icon->getAttributes());
    }

    /**
     * @dataProvider provideValidFiles
     */
    #[DataProvider('provideValidFiles')]
    public function testFromFileReadsValidSvg(string $name, array $expectedAttributes, string $expectedContent): void
    {
        $icon = new IconFactory()->fromFile(__DIR__.'/../Fixtures/svg/'.$name.'.svg');

        $this->assertSame($expectedContent, $icon->getInnerSvg());
        $this->assertSame($expectedAttributes, $icon->getAttributes());
    }

    /**
     * @dataProvider provideInvalidFiles
     */
    #[DataProvider('provideInvalidFiles')]
    public function testFromFileThrowsOnInvalidSvg(string $name): void
    {
        $this->expectException(\RuntimeException::class);

        new IconFactory()->fromFile(__DIR__.'/../Fixtures/svg/'.$name.'.svg');
    }

    /**
     * Malicious SVG bodies and their expected sanitized inner SVG.
     */
    public static function provideSanitizedBodies(): iterable
    {
        // Event handler attributes
        yield 'onload' => ['<rect onload="alert(1)" fill="red"/>', '<rect fill="red"></rect>'];
        yield 'onclick' => ['<path onclick="x" d="M0 0"/>', '<path d="M0 0"></path>'];
        yield 'onerror' => ['<image onerror="x" href="#a"/>', '<image href="#a"></image>'];
        yield 'onmouseover (nested)' => ['<g onmouseover="x"><path d="z"/></g>', '<g><path d="z"></path></g>'];
        yield 'onfocusin' => ['<rect onfocusin="x"/>', '<rect></rect>'];
        yield 'ontoggle' => ['<rect ontoggle="x"/>', '<rect></rect>'];
        yield 'uppercase ONLOAD' => ['<rect ONLOAD="x"/>', '<rect></rect>'];
        yield 'mixed-case OnLoad' => ['<rect OnLoad="x" d="m"/>', '<rect d="m"></rect>'];

        // Stimulus, Turbo and LiveComponent run code from data-* attributes
        yield 'data-controller' => ['<g data-controller="live" data-live-url-value="https://example.com/" data-poll="$render"/>', '<g></g>'];
        yield 'data-action (nested)' => ['<g><path data-action="mousemove@window->live#action" data-live-action-param="save" d="z"/></g>', '<g><path d="z"></path></g>'];
        yield 'mixed-case Data-Controller' => ['<rect Data-Controller="live" d="m"/>', '<rect d="m"></rect>'];
        yield 'prefixed data-controller' => ['<path xmlns:x="urn:x" x:data-controller="live" d="M0 0"/>', '<path xmlns:x="urn:x" d="M0 0"></path>'];
        yield 'data-* name made with a prefix' => ['<path xmlns:data-x="urn:x" data-x:y="1" d="M0 0"/>', '<path d="M0 0"></path>'];

        // Script-capable elements
        yield 'script' => ['<script>alert(1)</script><path d="y"/>', '<path d="y"></path>'];
        yield 'self-closing script' => ['<script src="x.js"/><path d="y"/>', '<path d="y"></path>'];
        yield 'nested script' => ['<g><defs><script>x</script></defs><path d="z"/></g>', '<g><defs></defs><path d="z"></path></g>'];
        yield 'script with xlink:href' => ['<script xlink:href="https://evil/x.js"/><path d="y"/>', '<path d="y"></path>'];
        yield 'foreignObject' => ['<foreignObject><div onclick="x">hi</div></foreignObject><path d="a"/>', '<path d="a"></path>'];
        yield 'iframe' => ['<iframe src="javascript:alert(1)"></iframe><path d="b"/>', '<path d="b"></path>'];
        yield 'object' => ['<object data="x"></object><path d="b"/>', '<path d="b"></path>'];
        yield 'embed' => ['<embed src="x"/><path d="b"/>', '<path d="b"></path>'];
        yield 'handler' => ['<handler>x</handler><path d="b"/>', '<path d="b"></path>'];

        // SMIL animations installing an event handler
        yield 'smil set onload' => ['<set attributeName="onload" to="x"/><path d="c"/>', '<path d="c"></path>'];
        yield 'smil animate onclick' => ['<animate attributeName="onclick" to="x"/><path d="d"/>', '<path d="d"></path>'];
        yield 'smil animateTransform onbegin' => ['<animateTransform attributeName="onbegin" to="x"/><path d="d"/>', '<path d="d"></path>'];

        // Script-capable URLs
        yield 'href javascript:' => ['<a href="javascript:alert(1)"/>', '<a></a>'];
        yield 'xlink:href javascript:' => ['<a xlink:href="javascript:alert(1)"><path d="e"/></a>', '<a><path d="e"></path></a>'];
        yield 'href javascript: with spaces' => ['<a xlink:href="  javascript:alert(1)"><path d="f"/></a>', '<a><path d="f"></path></a>'];
        yield 'href JaVaScRiPt: case' => ['<a xlink:href="JaVaScRiPt:alert(1)"/>', '<a></a>'];
        yield 'href javascript: with control chars' => ["<a xlink:href=\"java\tscript:alert(1)\"/>", '<a></a>'];
        yield 'href data:text/html' => ['<use href="data:text/html,xxx"/>', '<use></use>'];
        yield 'href vbscript:' => ['<a href="vbscript:msgbox(1)"/>', '<a></a>'];
        yield 'href data:image/svg+xml' => ['<a href="data:image/svg+xml;base64,PHN2Zy8+"/>', '<a></a>'];
        yield 'href unknown scheme' => ['<a href="weird:payload"/>', '<a></a>'];

        // SMIL animations installing a script-capable URL via href/xlink:href
        yield 'smil animate href' => ['<a><animate attributeName="href" to="javascript:alert(1)"/><path d="z"/></a>', '<a><path d="z"></path></a>'];
        yield 'smil set xlink:href' => ['<a><set attributeName="xlink:href" to="javascript:alert(1)"/></a>', '<a></a>'];

        // CDATA sections / processing instructions: XML-parsed (inert) but HTML-serialized (raw) -> mutation XSS
        yield 'cdata mutation (re-serialized)' => ['<g onclick="x"><![CDATA[<img src=x onerror=alert(1)>]]></g>', '<g></g>'];
        yield 'cdata standalone' => ['<g><![CDATA[<svg onload=alert(1)>]]></g>', '<g></g>'];
        yield 'cdata breaks out of parent' => ['<g><![CDATA[</g><img src=x onerror=alert(1)>]]></g>', '<g></g>'];
        yield 'processing instruction' => ['<g><?foo bar?></g>', '<g></g>'];

        // <style> is kept, but its attributes and descendants are sanitized and "</style>" breakouts are dropped
        yield 'style onload attribute' => ['<style onload="alert(1)">.a{fill:red}</style>', '<style>.a{fill:red}</style>'];
        yield 'script inside style' => ['<style><script>alert(1)</script></style><path d="ok"/>', '<style></style><path d="ok"></path>'];
        yield 'event handler inside style' => ['<style><image href="#a" onerror="alert(1)"/></style>', '<style><image href="#a"></image></style>'];
        // only SVG elements are kept: an XHTML raw-text element would be serialized unescaped
        yield 'xhtml style' => ['<style xmlns="http://www.w3.org/1999/xhtml">&lt;img src=x onerror=alert(1)&gt;</style><path d="ok"/>', '<path d="ok"></path>'];
        yield 'xhtml style with cdata' => ['<style xmlns="http://www.w3.org/1999/xhtml"><![CDATA[<img src=x onerror=alert(1)>]]></style><path d="ok"/>', '<path d="ok"></path>'];
        yield 'xhtml xmp' => ['<xmp xmlns="http://www.w3.org/1999/xhtml">&lt;img src=x onerror=alert(1)&gt;</xmp><path d="ok"/>', '<path d="ok"></path>'];
        yield 'nested xhtml element' => ['<g><noembed xmlns="http://www.w3.org/1999/xhtml">&lt;img src=x onerror=alert(1)&gt;</noembed></g>', '<g></g>'];
        yield 'foreign namespace element' => ['<i:pgf xmlns:i="urn:x">data</i:pgf><path d="ok"/>', '<path d="ok"></path>'];
        // browsers parse what follows these tags as HTML, and the content of <title> and <desc> too
        yield 'html breakout tag' => ['<p>x</p><path d="ok"/>', '<path d="ok"></path>'];
        yield 'nested html breakout tag' => ['<g><IMG src="x"/></g>', '<g></g>'];
        yield 'meta refresh' => ['<meta http-equiv="refresh" content="0;url=https://example.com/"/><path d="ok"/>', '<path d="ok"></path>'];
        yield 'font' => ['<font color="red">x</font><path d="ok"/>', '<path d="ok"></path>'];
        // other elements than those of SVG could become HTML elements, like when a live component is re-rendered
        yield 'frame' => ['<frame src="javascript:alert(1)"><g id="a"/></frame><path d="ok"/>', '<path d="ok"></path>'];
        yield 'uppercase FRAME' => ['<g><FRAME src="javascript:alert(1)"/></g>', '<g></g>'];
        yield 'base' => ['<base href="https://example.com/"/><path d="ok"/>', '<path d="ok"></path>'];
        yield 'form' => ['<form action="https://example.com/"><path d="x"/></form><path d="ok"/>', '<path d="ok"></path>'];
        yield 'custom element' => ['<turbo-frame id="a" src="https://example.com/"/><path d="ok"/>', '<path d="ok"></path>'];
        yield 'noscript' => ['<noscript></noscript><path d="ok"/>', '<path d="ok"></path>'];
        yield 'textarea' => ['<textarea></textarea><path d="ok"/>', '<path d="ok"></path>'];
        yield 'local name with a prefix' => ['<g xmlns:s="http://www.w3.org/2000/svg" xmlns:h="http://www.w3.org/1999/xhtml"><s:h:iframe src="javascript:alert(1)"/></g>', '<g xmlns:s="http://www.w3.org/2000/svg" xmlns:h="http://www.w3.org/1999/xhtml"></g>'];
        // saveHtml() writes elements without their prefix, so they take the default namespace where icons are parsed as XML
        yield 'xhtml default namespace' => ['<g xmlns:s="http://www.w3.org/2000/svg"><s:g xmlns="http://www.w3.org/1999/xhtml"><s:a href="https://example.com/"><s:path d="ok"/></s:a></s:g></g>', '<g xmlns:s="http://www.w3.org/2000/svg"><g><a href="https://example.com/"><path d="ok"></path></a></g></g>'];
        yield 'element in title' => ['<title>Home<base href="https://example.com/"/></title><path d="ok"/>', '<title>Home</title><path d="ok"></path>'];
        yield 'element in desc' => ['<desc>Home<style>x</style></desc>', '<desc>Home</desc>'];
        // browsers end a comment at "<!-->" or "<!--->", so comments are dropped
        yield 'comment ended early' => ['<!--><img src=x onerror=alert(1)>--><path d="ok"/>', '<path d="ok"></path>'];
        yield 'comment ended early with a dash' => ['<!---><img src=x onerror=alert(1)>--><path d="ok"/>', '<path d="ok"></path>'];
        yield 'nested comment' => ['<g><!-- x --></g>', '<g></g>'];
        // markup in a CDATA section or an attribute value could end a <noscript> around the icon
        yield 'style cdata with markup' => ['<style><![CDATA[</noscript><img src=x onerror=alert(1)>]]></style>', '<style>&lt;/noscript&gt;&lt;img src=x onerror=alert(1)&gt;</style>'];
        yield 'attribute value with markup' => ['<path d="ok" aria-label="&lt;/noscript&gt;&lt;img src=x onerror=alert(1)&gt;"/>', '<path d="ok"></path>'];
        // attribute names are checked the way browsers read them: by local name, and case-insensitively in HTML
        yield 'smil attributeName in another case' => ['<a><set ATTRIBUTENAME="href" to="javascript:alert(1)"/><path d="z"/></a>', '<a><path d="z"></path></a>'];
        yield 'smil attributeName with a prefix in its value' => ['<a><set attributeName="q:href" to="javascript:alert(1)"/><path d="z"/></a>', '<a><path d="z"></path></a>'];
        yield 'xlink href under another prefix' => ['<a xmlns:q="http://www.w3.org/1999/xlink" q:href="javascript:alert(1)"><path d="z"/></a>', '<a xmlns:q="http://www.w3.org/1999/xlink"><path d="z"></path></a>'];
        yield 'prefixed event handler' => ['<path xmlns:x="urn:x" x:onclick="alert(1)" d="M0 0"/>', '<path xmlns:x="urn:x" d="M0 0"></path>'];
        yield 'style breakout via cdata' => ['<style><![CDATA[x{}</style><img src=x onerror=alert(1)>]]></style><path d="ok"/>', '<path d="ok"></path>'];

        // attributes that are not SVG or ARIA attributes, like the ones JavaScript libraries read
        yield 'alpine directives' => ['<g x-data="{}" x-init="alert(1)"><path d="M0 0"/></g>', '<g><path d="M0 0"></path></g>'];
        yield 'alpine directive with a prefix' => ['<path x-on:click="alert(1)" d="M0 0"/>', '<path d="M0 0"></path>'];
        yield 'alpine directive with a declared prefix' => ['<path xmlns:x-bind="urn:x" x-bind:fill="alert(1)" d="M0 0"/>', '<path xmlns:x-bind="urn:x" d="M0 0"></path>'];
        yield 'htmx attributes' => ['<path hx-get="/account/delete" hx-trigger="load" d="M0 0"/>', '<path d="M0 0"></path>'];
        yield 'vue directive' => ['<text v-html="html">A</text>', '<text>A</text>'];
        yield 'hyperscript' => ['<path _="on load call alert(1)" d="M0 0"/>', '<path d="M0 0"></path>'];
        yield 'unknown attribute' => ['<path foo="bar" d="M0 0"/>', '<path d="M0 0"></path>'];
        yield 'unknown xlink attribute' => ['<a xlink:foo="bar"><path d="M0 0"/></a>', '<a><path d="M0 0"></path></a>'];
    }

    public static function provideSafeBodies(): iterable
    {
        yield 'path' => ['<path d="M0 0h24v24H0z" fill="none"/>'];
        yield 'group + circle' => ['<g><circle cx="12" cy="12" r="10"/></g>'];
        yield 'gradient' => ['<linearGradient id="a"><stop offset="0"/></linearGradient>'];
        yield 'clipPath' => ['<clipPath id="c"><rect width="1" height="1"/></clipPath>'];
        yield 'use fragment' => ['<use href="#a"/>'];
        yield 'anchor https' => ['<a href="https://example.com"><path d="x"/></a>'];
        yield 'image data:image' => ['<image href="data:image/png;base64,AAAA"/>'];
        yield 'animate opacity' => ['<animate attributeName="opacity" values="0;1"/>'];
        yield 'anchor mailto' => ['<a href="mailto:a@b.com"><path d="x"/></a>'];
        yield 'anchor tel' => ['<a href="tel:+33123"><path d="x"/></a>'];
        // SVG <use> sprites: fragment and relative/external references must be preserved.
        yield 'use sprite fragment' => ['<use xlink:href="#icon-a"/>'];
        yield 'use sprite external' => ['<use href="sprite.svg#icon-a"/>'];
        // <style> kept verbatim for theming (light/dark mode), including CDATA-wrapped CSS.
        yield 'style dark-mode' => ['<style>@media (prefers-color-scheme: dark){.i{fill:#fff}}</style>'];
        yield 'style cdata css' => ['<style><![CDATA[.a > b{fill:red}]]></style>'];
        yield 'filter' => ['<filter id="f"><feGaussianBlur stdDeviation="1"/><feOffset dx="1"/></filter>'];
        yield 'mask' => ['<mask id="m"><rect width="1" height="1" fill="#fff"/></mask>'];
        yield 'text' => ['<text x="0" y="10">A<tspan>B</tspan></text>'];
        yield 'symbol' => ['<defs><symbol id="s"><path d="M0 0"/></symbol></defs><use href="#s"/>'];
        yield 'animateTransform' => ['<animateTransform attributeName="transform" type="rotate" from="0" to="360" dur="1s"/>'];
        yield 'aria attributes' => ['<g role="img" aria-label="Home"><path d="M0 0"/></g>'];
        yield 'presentation attributes' => ['<path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" stroke-dasharray="16" stroke-dashoffset="16" d="M5 12l5 5l10 -10"><animate fill="freeze" attributeName="stroke-dashoffset" begin="0.2s" dur="0.4s" values="16;0"/></path>'];
        yield 'filter primitives' => ['<filter id="f" x="0" y="0" width="1" height="1" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB"><feFlood flood-opacity="0" result="a"/><feColorMatrix in="SourceAlpha" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="b"/><feBlend in="SourceGraphic" in2="a" mode="normal"/></filter>'];
        yield 'xml and xlink attributes' => ['<text xml:space="preserve">A</text><use xlink:href="#a" xlink:title="A"/>'];
    }

    public static function provideInvalidBodies(): iterable
    {
        yield 'unclosed tag' => ['<path d="M0 0"'];
        yield 'mismatched tags' => ['<g><path d="z"></g>'];
        yield 'stray ampersand' => ['<path d="a & b"/>'];
        yield 'NUL byte after the end of the svg' => ["<path d=\"M0 0\"/></svg>\0<img src=x onerror=alert(1)>"];
    }

    public static function provideValidFiles(): iterable
    {
        $path = '<path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM3.751 20.105a8.25 8.25 0 0 1 16.498 0 .75.75 0 0 1-.437.695A18.683 18.683 0 0 1 12 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 0 1-.437-.695Z" clip-rule="evenodd"></path>';
        $attributes = ['xmlns' => 'http://www.w3.org/2000/svg', 'viewBox' => '0 0 24 24', 'fill' => 'currentColor', 'class' => 'w-6 h-6'];

        yield 'valid1' => ['valid1', $attributes, $path];
        yield 'valid5 (nested group, xml prolog)' => ['valid5', $attributes, $path.'<g>'.$path.'</g>'];
    }

    public static function provideInvalidFiles(): iterable
    {
        yield 'empty file' => ['invalid1'];
        yield 'two root svgs' => ['invalid2'];
        yield 'wrapped svgs' => ['invalid3'];
        yield 'empty svg' => ['invalid4'];
    }

    /**
     * @dataProvider provideFilesWithEntityReferences
     */
    #[DataProvider('provideFilesWithEntityReferences')]
    public function testFromFileReplacesEntityReferences(string $content, string $expected): void
    {
        $filename = tempnam(sys_get_temp_dir(), 'ux_icon_');
        try {
            file_put_contents($filename, '<!DOCTYPE svg [<!ENTITY colon ""><!ENTITY c ":"><!ENTITY t "text">]><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">'.$content.'</svg>');

            $this->assertSame($expected, new IconFactory()->fromFile($filename)->getInnerSvg());
        } finally {
            unlink($filename);
        }
    }

    public static function provideFilesWithEntityReferences(): iterable
    {
        // browsers read "&colon;" as ":", not as the empty string that the DTD of the file declares
        yield 'href' => ['<a href="javascript&colon;alert(1)"><path d="M0 0"/></a>', '<a href="javascriptalert(1)"><path d="M0 0"></path></a>'];
        yield 'href with the scheme in an entity' => ['<a href="javascript&c;alert(1)"><path d="M0 0"/></a>', '<a><path d="M0 0"></path></a>'];
        yield 'smil attributeName' => ['<a><set attributeName="xlink&colon;href" to="javascript:alert(1)"/><path d="M0 0"/></a>', '<a><set attributeName="xlinkhref" to="javascript:alert(1)"></set><path d="M0 0"></path></a>'];
        yield 'text' => ['<text>&t;</text>', '<text></text>'];
    }
}
