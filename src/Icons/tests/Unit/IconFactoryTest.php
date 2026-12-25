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
    public function testFromBodySanitizes(string $body, string $expected)
    {
        $icon = (new IconFactory())->fromBody($body);

        $this->assertInstanceOf(Icon::class, $icon);
        $this->assertSame($expected, $icon->getInnerSvg());
    }

    /**
     * @dataProvider provideUnescapedTextBodies
     */
    #[DataProvider('provideUnescapedTextBodies')]
    public function testFromBodyKeepsTextEscaped(string $body, string $expected)
    {
        $this->assertSame($expected, (new IconFactory())->fromBody($body)->getInnerSvg());
    }

    public static function provideUnescapedTextBodies(): iterable
    {
        // the onclick attribute makes the icon change, so that it is written out again
        yield 'style text' => ['<path onclick="x"/><style>&lt;img src=x onerror=alert(1)&gt;</style>', '<path></path><style>&lt;img src=x onerror=alert(1)&gt;</style>'];
        yield 'xhtml style text' => ['<path onclick="x"/><style xmlns="http://www.w3.org/1999/xhtml">&lt;img src=x onerror=alert(1)&gt;</style>', '<path></path>'];
    }

    /**
     * @dataProvider provideSafeBodies
     */
    #[DataProvider('provideSafeBodies')]
    public function testFromBodyKeepsSafeContentVerbatim(string $body)
    {
        // Safe content must be returned byte-for-byte (no lossy re-serialization).
        $this->assertSame($body, (new IconFactory())->fromBody($body)->getInnerSvg());
    }

    /**
     * @dataProvider provideInvalidBodies
     */
    #[DataProvider('provideInvalidBodies')]
    public function testFromBodyThrowsOnInvalidSvg(string $body)
    {
        $this->expectException(\RuntimeException::class);

        (new IconFactory())->fromBody($body);
    }

    /**
     * @dataProvider provideMarkupInNamespaces
     */
    #[DataProvider('provideMarkupInNamespaces')]
    public function testFromBodyRejectsMarkupInNamespaces(string $body)
    {
        // production logs libxml warnings instead of throwing them
        $useInternalErrors = libxml_use_internal_errors(true);

        try {
            $this->expectException(\RuntimeException::class);

            (new IconFactory())->fromBody($body);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($useInternalErrors);
        }
    }

    public static function provideMarkupInNamespaces(): iterable
    {
        // saveXML() writes namespace URIs as is, so they could end a <noscript> around the icon
        yield 'prefix' => ['<path onclick="x" xmlns:x="&lt;/noscript&gt;&lt;img src=x onerror=alert(1)&gt;" d="M0 0"/>'];
        yield 'default namespace' => ['<s:g xmlns:s="http://www.w3.org/2000/svg" xmlns="&lt;/noscript&gt;"><s:path onclick="x"/></s:g>'];
    }

    public function testFromBodyKeepsGivenAttributes()
    {
        $icon = (new IconFactory())->fromBody('<rect onload="alert(1)"/>', ['viewBox' => '0 0 16 16', 'xmlns' => 'http://www.w3.org/2000/svg']);

        $this->assertSame('<rect></rect>', $icon->getInnerSvg());
        $this->assertSame(['viewBox' => '0 0 16 16', 'xmlns' => 'http://www.w3.org/2000/svg'], $icon->getAttributes());
    }

    public function testFromFileSanitizesMaliciousIcon()
    {
        $icon = (new IconFactory())->fromFile(__DIR__.'/../Fixtures/svg/malicious.svg');

        // <script>, <foreignObject>, <set attributeName="on*"> dropped; on* and javascript: attributes stripped.
        $this->assertSame(
            '<rect fill="red"></rect><a><path d="M0 0"></path></a><circle cx="1" cy="1" r="1"></circle>',
            $icon->getInnerSvg(),
        );
        // The on* attribute on the root <svg> is stripped; xmlns is dropped (namespace declaration).
        $this->assertSame(['viewBox' => '0 0 24 24'], $icon->getAttributes());
    }

    /**
     * @dataProvider provideValidFiles
     */
    #[DataProvider('provideValidFiles')]
    public function testFromFileReadsValidSvg(string $name, array $expectedAttributes, string $expectedContent)
    {
        $icon = (new IconFactory())->fromFile(__DIR__.'/../Fixtures/svg/'.$name.'.svg');

        $this->assertSame($expectedContent, $icon->getInnerSvg());
        $this->assertSame($expectedAttributes, $icon->getAttributes());
    }

    /**
     * @dataProvider provideInvalidFiles
     */
    #[DataProvider('provideInvalidFiles')]
    public function testFromFileThrowsOnInvalidSvg(string $name)
    {
        $this->expectException(\RuntimeException::class);

        (new IconFactory())->fromFile(__DIR__.'/../Fixtures/svg/'.$name.'.svg');
    }

    public function testFromFileSanitizesStyleDescendants()
    {
        $filename = tempnam(sys_get_temp_dir(), 'ux_icon_');
        try {
            foreach (self::provideSanitizedStyles() as [$body, $expected]) {
                file_put_contents($filename, '<svg xmlns="http://www.w3.org/2000/svg">'.$body.'</svg>');

                $this->assertSame($expected, (new IconFactory())->fromFile($filename)->getInnerSvg(), $body);
            }
        } finally {
            unlink($filename);
        }
    }

    public function testFromFileSanitizesPrefixedAttributesOfTheRootElement()
    {
        $filename = tempnam(sys_get_temp_dir(), 'ux_icon_');
        try {
            file_put_contents($filename, '<svg xmlns="http://www.w3.org/2000/svg" xmlns:x="urn:x" x:onload="alert(1)" viewBox="0 0 24 24"><path d="M0 0"/></svg>');

            $this->assertSame(['viewBox' => '0 0 24 24'], (new IconFactory())->fromFile($filename)->getAttributes());
        } finally {
            unlink($filename);
        }
    }

    public function testFromFileSanitizesDataAttributesOfTheRootElement()
    {
        $filename = tempnam(sys_get_temp_dir(), 'ux_icon_');
        try {
            file_put_contents($filename, '<svg xmlns="http://www.w3.org/2000/svg" xmlns:x="urn:x" data-controller="live" x:data-live-url-value="https://example.com/" viewBox="0 0 24 24"><path d="M0 0"/></svg>');

            $this->assertSame(['viewBox' => '0 0 24 24'], (new IconFactory())->fromFile($filename)->getAttributes());
        } finally {
            unlink($filename);
        }
    }

    public function testFromFileKeepsStyleCdataAsText()
    {
        $filename = tempnam(sys_get_temp_dir(), 'ux_icon_');
        try {
            file_put_contents($filename, '<svg xmlns="http://www.w3.org/2000/svg"><style><![CDATA[<script>alert(1)</script>]]></style></svg>');

            $this->assertSame('<style>&lt;script&gt;alert(1)&lt;/script&gt;</style>', (new IconFactory())->fromFile($filename)->getInnerSvg());
        } finally {
            unlink($filename);
        }
    }

    /**
     * Malicious SVG bodies and their expected sanitized inner SVG.
     */
    public static function provideSanitizedBodies(): iterable
    {
        yield from self::provideSanitizedStyles();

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
        yield 'data-* name made with a prefix' => ['<path xmlns:data-x="urn:x" data-x:y="1" d="M0 0"/>', '<path xmlns:data-x="urn:x" d="M0 0"></path>'];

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

        // <style> is kept, but its attributes are sanitized and "</style>" breakouts are dropped
        yield 'style onload attribute' => ['<style onload="alert(1)">.a{fill:red}</style>', '<style>.a{fill:red}</style>'];
        // only SVG elements are kept, other ones would be live where icons are parsed as XML
        yield 'xhtml form' => ['<form xmlns="http://www.w3.org/1999/xhtml" action="javascript:alert(1)"><button>x</button></form><path d="ok"/>', '<path d="ok"></path>'];
        yield 'xhtml base' => ['<base xmlns="http://www.w3.org/1999/xhtml" href="https://example.com/"/><path d="ok"/>', '<path d="ok"></path>'];
        yield 'nested xhtml element' => ['<g><noembed xmlns="http://www.w3.org/1999/xhtml">x</noembed></g>', '<g></g>'];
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
        yield 'element in title' => ['<title>Home<base href="https://example.com/"/></title><path d="ok"/>', '<title>Home</title><path d="ok"></path>'];
        yield 'element in desc' => ['<desc>Home<style>x</style></desc>', '<desc>Home</desc>'];
        // browsers end a comment at "<!-->" or "<!--->", so comments are dropped
        yield 'comment ended early' => ['<!--><img src=x onerror=alert(1)>--><path d="ok"/>', '<path d="ok"></path>'];
        yield 'comment ended early with a dash' => ['<!---><img src=x onerror=alert(1)>--><path d="ok"/>', '<path d="ok"></path>'];
        yield 'nested comment' => ['<g><!-- x --></g>', '<g></g>'];
        // the raw CDATA of a style could end a <noscript> around the icon
        yield 'style cdata with markup' => ['<style><![CDATA[</noscript><img src=x onerror=alert(1)>]]></style>', '<style>&lt;/noscript&gt;&lt;img src=x onerror=alert(1)&gt;</style>'];
        // attribute names are checked the way browsers read them: by local name, and case-insensitively in HTML
        yield 'smil attributeName in another case' => ['<a><set ATTRIBUTENAME="href" to="javascript:alert(1)"/><path d="z"/></a>', '<a><path d="z"></path></a>'];
        yield 'smil attributeName with a prefix in its value' => ['<a><set attributeName="q:href" to="javascript:alert(1)"/><path d="z"/></a>', '<a><path d="z"></path></a>'];
        yield 'xlink href under another prefix' => ['<a xmlns:q="http://www.w3.org/1999/xlink" q:href="javascript:alert(1)"><path d="z"/></a>', '<a xmlns:q="http://www.w3.org/1999/xlink"><path d="z"></path></a>'];
        yield 'prefixed event handler' => ['<path xmlns:x="urn:x" x:onclick="alert(1)" d="M0 0"/>', '<path xmlns:x="urn:x" d="M0 0"></path>'];
        yield 'style breakout via cdata' => ['<style><![CDATA[x{}</style><img src=x onerror=alert(1)>]]></style><path d="ok"/>', '<path d="ok"></path>'];
    }

    public static function provideSanitizedStyles(): iterable
    {
        yield 'style script' => ['<style>.a{fill:red}<script>alert(1)</script></style>', '<style>.a{fill:red}</style>'];
        yield 'style nested script' => ['<style>.a{fill:red}<g><script>alert(1)</script></g></style>', '<style>.a{fill:red}<g></g></style>'];
        yield 'style image handler' => ['<style>.a{fill:red}<img src="invalid:" onerror="alert(1)"/></style>', '<style>.a{fill:red}</style>'];
        yield 'style SVG image handler' => ['<style>.a{fill:red}<image href="#a" onload="alert(1)"/></style>', '<style>.a{fill:red}<image href="#a"></image></style>'];
        yield 'style animation handler' => ['<style>.a{fill:red}<set attributeName="onload" to="alert(1)"/></style>', '<style>.a{fill:red}</style>'];
        yield 'style animation URL' => ['<style>.a{fill:red}<animate attributeName="href" to="javascript:alert(1)"/></style>', '<style>.a{fill:red}</style>'];
        yield 'style foreignObject' => ['<style>.a{fill:red}<foreignObject><div onclick="alert(1)">x</div></foreignObject></style>', '<style>.a{fill:red}</style>'];
        yield 'style processing instruction' => ['<style>.a{fill:red}<?foo <img src=x onerror=alert(1)> ?></style>', '<style>.a{fill:red}</style>'];
        yield 'style CDATA script after sanitization' => ['<style onload="alert(1)"><![CDATA[<script>alert(1)</script>]]></style>', '<style>&lt;script&gt;alert(1)&lt;/script&gt;</style>'];
        yield 'style CDATA CSS after sanitization' => ['<style onload="alert(1)"><![CDATA[.a > b{fill:red}]]></style>', '<style>.a &gt; b{fill:red}</style>'];
        yield 'style CDATA after sibling sanitization' => ['<style><![CDATA[<script>alert(1)</script>]]></style><path onload="alert(1)"/>', '<style>&lt;script&gt;alert(1)&lt;/script&gt;</style><path></path>'];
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
        $attributes = ['viewBox' => '0 0 24 24', 'fill' => 'currentColor', 'class' => 'w-6 h-6'];

        yield 'legacy Iconify namespace' => ['legacy-iconify', ['viewBox' => '0 0 24 24'], '<path d="M0 0"></path>'];
        yield 'legacy Iconify namespace (reformatted file)' => ['legacy-iconify-reformatted', ['viewBox' => '0 0 24 24'], '<path d="M0 0"></path>'];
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
    public function testFromFileReplacesEntityReferences(string $content, string $expected)
    {
        $filename = tempnam(sys_get_temp_dir(), 'ux_icon_');
        try {
            file_put_contents($filename, '<!DOCTYPE svg [<!ENTITY colon ""><!ENTITY c ":"><!ENTITY t "text">]><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">'.$content.'</svg>');

            $this->assertSame($expected, (new IconFactory())->fromFile($filename)->getInnerSvg());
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
        yield 'href with an escaped reference after an entity' => ['<a href="&colon;javascript&amp;colon;alert(1)"><path d="M0 0"/></a>', '<a href="javascript&amp;colon;alert(1)"><path d="M0 0"></path></a>'];
        yield 'smil attributeName with an escaped reference after an entity' => ['<a><set attributeName="&colon;xlink&amp;colon;href" to="javascript:alert(1)"/><path d="M0 0"/></a>', '<a><set attributeName="xlink&amp;colon;href" to="javascript:alert(1)"></set><path d="M0 0"></path></a>'];
        yield 'text' => ['<text>&t;</text>', '<text></text>'];
    }
}
