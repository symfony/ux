<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\LiveComponent\Tests\Functional\EventListener;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\BrowserKit\AbstractBrowser;
use Symfony\UX\LiveComponent\Tests\LiveComponentTestHelper;
use Zenstruck\Browser\Test\HasBrowser;

final class InterceptChildComponentRenderSubscriberTest extends KernelTestCase
{
    use HasBrowser;
    use LiveComponentTestHelper;

    // The actual ids and fingerprints that will happen inside todo_list.html.twig
    // if you pass in 3 "items" with data that matches what's used by default
    // in buildUrlForTodoListComponent
    private static array $actualTodoItemFingerprints = [
        AddLiveAttributesSubscriberTest::TODO_ITEM_DETERMINISTIC_PREFIX.'0' => 'dSQ4+SgsF3QWeK4ngSOM1ROM50s6N1kWAK6bYW2JjZU=',
        AddLiveAttributesSubscriberTest::TODO_ITEM_DETERMINISTIC_PREFIX_EMBEDDED.'0' => 'sMvvf7q68tz/Cuk+vDeisDiq+7YPWzT+WZFzI37dGHY=',
        AddLiveAttributesSubscriberTest::TODO_ITEM_DETERMINISTIC_PREFIX.'1' => '8AooEz36WYQyxj54BCaDm/jKbcdDdPDLaNO4/49bcQk=',
    ];

    public function testItAllowsFullChildRenderOnMissingFingerprints(): void
    {
        $this->browser()
            ->visit($this->buildUrlForTodoListComponent([]))
            ->assertSuccessful()
            ->assertHtml()
            ->assertElementCount('ul li', 3)
            ->assertContains('todo item: wake up')
            ->assertContains('todo item: high five a friend')
        ;
    }

    public function testItRendersEmptyElementOnMatchingFingerprintBasic(): void
    {
        $this->browser()
            ->visit($this->buildUrlForTodoListComponent(self::$actualTodoItemFingerprints))
            ->assertSuccessful()
            ->assertHtml()
            // we correctly know to render an li
            ->assertElementCount('ul li', 3)
            ->assertNotContains('todo item')
        ;
    }

    public function testItRendersEmptyElementOnMatchingFingerprintWithCustomDataLiveId(): void
    {
        $fingerPrintsWithCustomLiveId = [];
        foreach (array_values(self::$actualTodoItemFingerprints) as $key => $fingerprintValue) {
            // creating fingerprints to match todo_list.html.twig
            $fingerPrintsWithCustomLiveId['todo-item-'.$key + 1] = $fingerprintValue;
        }

        $this->browser()
            ->visit($this->buildUrlForTodoListComponent($fingerPrintsWithCustomLiveId, true))
            ->assertSuccessful()
            ->assertHtml()
            ->assertElementCount('ul li', 3)
            ->assertNotContains('todo item')
        ;
    }

    public function testItRendersNewPropWhenFingerprintDoesNotMatch(): void
    {
        $fingerprints = self::$actualTodoItemFingerprints;
        $fingerprints[AddLiveAttributesSubscriberTest::TODO_ITEM_DETERMINISTIC_PREFIX_EMBEDDED.'0'] = 'wrong fingerprint';
        $fingerprints[AddLiveAttributesSubscriberTest::TODO_ITEM_DETERMINISTIC_PREFIX.'1'] = 'wrong fingerprint';

        $this->browser()
            ->visit($this->buildUrlForTodoListComponent($fingerprints))
            ->assertSuccessful()
            ->assertHtml()
            ->assertElementCount('ul li', 3)
            ->assertNotContains('todo item')
            ->use(function (AbstractBrowser $browser) {
                // the expiry of the props, and so their checksum, depend on the time of the render
                $content = preg_replace('/&quot;@expires&quot;:\d++,&quot;@checksum&quot;:&quot;[^&]++&quot;/', '&quot;@expires&quot;:EXPIRES,&quot;@checksum&quot;:&quot;CHECKSUM&quot;', $browser->getResponse()->getContent());

                // 1st renders empty
                // fingerprint changed in 2nd & 3rd, so it renders new fingerprint + props
                $this->assertStringContainsString(\sprintf(
                    '<li id="%s0" data-live-preserve="true"></li>',
                    AddLiveAttributesSubscriberTest::TODO_ITEM_DETERMINISTIC_PREFIX
                ), $content);
                // new props are JUST the "textLength" + an expiry and a checksum for it specifically
                $this->assertStringContainsString(\sprintf(
                    '<li data-live-name-value="todo_item" id="%s0" data-live-fingerprint-value="sMvvf7q68tz/Cuk+vDeisDiq+7YPWzT+WZFzI37dGHY=" data-live-props-updated-from-parent-value="{&quot;textLength&quot;:18,&quot;@expires&quot;:EXPIRES,&quot;@checksum&quot;:&quot;CHECKSUM&quot;}" data-live-preserve="true"></li>',
                    AddLiveAttributesSubscriberTest::TODO_ITEM_DETERMINISTIC_PREFIX_EMBEDDED,
                ), $content);
                $this->assertStringContainsString(\sprintf(
                    '<li data-live-name-value="todo_item" id="%s1" data-live-fingerprint-value="8AooEz36WYQyxj54BCaDm/jKbcdDdPDLaNO4/49bcQk=" data-live-props-updated-from-parent-value="{&quot;textLength&quot;:10,&quot;@expires&quot;:EXPIRES,&quot;@checksum&quot;:&quot;CHECKSUM&quot;}" data-live-preserve="true"></li>',
                    AddLiveAttributesSubscriberTest::TODO_ITEM_DETERMINISTIC_PREFIX,
                ), $content);
            });
    }

    public function testItKeepsTheCustomIdWhenFingerprintDoesNotMatch(): void
    {
        // the ids set in todo_list.html.twig, with fingerprints that do not match
        $fingerprints = [
            'todo-item-1' => 'wrong fingerprint',
            'todo-item-2' => 'wrong fingerprint',
            'todo-item-3' => 'wrong fingerprint',
        ];

        $this->browser()
            ->visit($this->buildUrlForTodoListComponent($fingerprints, true))
            ->assertSuccessful()
            ->assertHtml()
            ->assertElementCount('ul li', 3)
            ->assertNotContains('todo item')
            ->assertSeeElement('li#todo-item-1[data-live-preserve][data-live-props-updated-from-parent-value]')
            ->assertSeeElement('li#todo-item-2[data-live-preserve][data-live-props-updated-from-parent-value]')
            ->assertSeeElement('li#todo-item-3[data-live-preserve][data-live-props-updated-from-parent-value]')
        ;
    }

    public function testItUsesKeysToRenderChildrenLiveIds(): void
    {
        $fingerprintValues = array_values(self::$actualTodoItemFingerprints);
        $fingerprints = [];
        $i = 0;
        foreach ($fingerprintValues as $key => $fingerprintValue) {
            $prefix = 0 !== $i++ % 2 ? 'live-4172682817-the-key' : 'live-521026374-the-key';
            // creating fingerprints keys to match todo_list_with_keys.html.twig
            $fingerprints[$prefix.$key] = $fingerprintValue;
        }
        $fingerprints['live-4172682817-the-key1'] = 'wrong fingerprint';

        $urlSimple = $this->doBuildUrlForComponent('todo_list_with_keys', []);
        $urlWithChangedFingerprints = $this->doBuildUrlForComponent('todo_list_with_keys', $fingerprints);

        $templateName = 'components/todo_list_with_keys.html.twig';
        $obscuredName = '4726a6e348c4496094a4d3bf3693078e';
        $this->addTemplateMap($obscuredName, $templateName);

        $this->browser()
            ->visit($urlSimple)
            ->assertSuccessful()
            ->assertHtml()
            ->assertElementCount('ul li', 3)
            // check for the id we expect based on the key
            ->assertContains('id="live-521026374-the-key0"')
            ->assertNotContains('key="the-key0"')
            ->visit($urlWithChangedFingerprints)
            ->assertContains('<li id="live-521026374-the-key0" data-live-preserve="true"></li>')
            // this one is changed, so it renders a full element
            ->assertContains('<li data-live-name-value="todo_item" id="live-4172682817-the-key1"')
        ;
    }

    #[DataProvider('provideInvalidChildTags')]
    public function testItRejectsInvalidChildTag(string $tag): void
    {
        $component = $this->mountComponent('todo_list', [
            'items' => [
                ['text' => 'wake up'],
                ['text' => 'high five a friend'],
                ['text' => 'take a nap'],
            ],
            'includeDataLiveId' => false,
        ]);

        $dehydratedProps = $this->dehydrateComponent($component);

        $children = [
            AddLiveAttributesSubscriberTest::TODO_ITEM_DETERMINISTIC_PREFIX.'0' => [
                'fingerprint' => 'anything',
                'tag' => $tag,
            ],
        ];

        $url = \sprintf('/_components/todo_list?%s', http_build_query([
            'props' => json_encode($dehydratedProps->getProps()),
            'children' => json_encode($children),
        ]));

        $this->browser()
            ->visit($url)
            ->use(function (AbstractBrowser $browser) use ($tag) {
                $response = $browser->getResponse();
                $this->assertGreaterThanOrEqual(400, $response->getStatusCode(), \sprintf('Invalid child tag %s must be rejected.', json_encode($tag)));
            })
        ;
    }

    public static function provideInvalidChildTags(): iterable
    {
        // XSS payloads
        yield 'script injection via closing angle' => ['li><script>window.__pwned=1</script><li'];
        yield 'open angle bracket' => ['<div'];
        yield 'close angle bracket' => ['div>'];
        yield 'embedded angle bracket' => ['di>v'];
        yield 'attribute injection via quote' => ['li onload="x"'];
        yield 'attribute injection via space' => ['li onclick=x'];

        // empty / whitespace
        yield 'empty string' => [''];
        yield 'single space' => [' '];
        yield 'whitespace only' => ['   '];
        yield 'leading space' => [' div'];
        yield 'trailing space' => ['div '];
        yield 'internal space' => ['di v'];
        yield 'tab' => ["di\tv"];
        yield 'newline' => ["di\nv"];
        yield 'carriage return' => ["di\rv"];
        yield 'form feed' => ["di\fv"];

        // NUL byte
        yield 'leading NUL' => ["\0div"];
        yield 'embedded NUL' => ["di\0v"];
        yield 'trailing NUL' => ["div\0"];
        yield 'NUL only' => ["\0"];

        // quotes
        yield 'wrapped in double quotes' => ['"div"'];
        yield 'wrapped in single quotes' => ["'div'"];
        yield 'trailing double quote' => ['div"'];
        yield 'trailing single quote' => ["div'"];
        yield 'backtick' => ['`div`'];

        // invalid start character
        yield 'leading digit' => ['1div'];
        yield 'digits only' => ['123'];
        yield 'leading dash' => ['-div'];
        yield 'leading underscore' => ['_div'];

        // disallowed inner characters
        yield 'underscore inside' => ['div_x'];
        yield 'dot inside' => ['my.div'];
        yield 'colon (namespace)' => ['svg:rect'];
        yield 'slash' => ['div/'];
        yield 'leading slash' => ['/div'];
        yield 'backslash' => ['di\\v'];
        yield 'equals sign' => ['div=x'];
        yield 'plus sign' => ['di+v'];
        yield 'parenthesis' => ['div()'];

        // unicode (not allowed by [a-zA-Z0-9-])
        yield 'unicode letter (accented)' => ['divé'];
        yield 'unicode latin extended' => ['divñ'];
        yield 'unicode math symbol' => ['div×'];
        yield 'unicode greek' => ['αβγ'];
        yield 'cjk' => ['日本'];
        yield 'emoji' => ['🚀'];
        yield 'unicode non-breaking space' => ["di\xc2\xa0v"];
    }

    public function testItRendersNonLiveComponentsSharingALineWithALiveChild(): void
    {
        $component = $this->mountComponent('todo_list_with_sibling', [
            'items' => [['text' => 'wake up'], ['text' => 'take a nap']],
        ]);
        $url = '/_components/todo_list_with_sibling?'.http_build_query(['props' => json_encode($this->dehydrateComponent($component)->getProps())]);

        $children = [];
        foreach ($this->browser()->visit($url)->crawler()->filter('[data-live-name-value="todo_item"]') as $child) {
            $children[$child->getAttribute('id')] = [
                'fingerprint' => $child->getAttribute('data-live-fingerprint-value'),
                'tag' => 'li',
            ];
        }

        $this->browser()
            ->visit($url.'&'.http_build_query(['children' => json_encode($children)]))
            ->assertSuccessful()
            ->assertElementCount('ul > div', 2)
            ->assertElementCount('ul > li[data-live-preserve]', 2)
        ;
    }

    #[DataProvider('provideMalformedChildren')]
    public function testItRejectsMalformedChildrenPayloadWithABadRequest(mixed $children): void
    {
        $component = $this->mountComponent('todo_list', [
            'items' => [
                ['text' => 'wake up'],
            ],
            'includeDataLiveId' => false,
        ]);
        $dehydratedProps = $this->dehydrateComponent($component);
        $childId = AddLiveAttributesSubscriberTest::TODO_ITEM_DETERMINISTIC_PREFIX.'0';
        $url = \sprintf('/_components/todo_list?%s', http_build_query([
            'props' => json_encode($dehydratedProps->getProps()),
            'children' => json_encode(\is_callable($children) ? $children($childId) : $children),
        ]));

        $this->browser()
            ->visit($url)
            ->assertStatus(400)
        ;
    }

    public static function provideMalformedChildren(): iterable
    {
        yield 'children is a string' => ['foo'];
        yield 'children is an integer' => [1];
        yield 'entry is a string' => [static fn (string $id) => [$id => 'foo']];
        yield 'fingerprint is missing' => [static fn (string $id) => [$id => ['tag' => 'li']]];
        yield 'fingerprint is an array' => [static fn (string $id) => [$id => ['fingerprint' => ['foo'], 'tag' => 'li']]];
        yield 'tag is missing' => [static fn (string $id) => [$id => ['fingerprint' => 'anything']]];
        yield 'tag is an array' => [static fn (string $id) => [$id => ['fingerprint' => 'anything', 'tag' => ['li']]]];
    }

    private function buildUrlForTodoListComponent(array $childrenFingerprints, bool $includeLiveId = false): string
    {
        return $this->doBuildUrlForComponent('todo_list', $childrenFingerprints, [
            'includeDataLiveId' => $includeLiveId,
        ]);
    }

    private function doBuildUrlForComponent(string $componentName, array $childrenFingerprints, array $extraProps = []): string
    {
        $component = $this->mountComponent($componentName, array_merge([
            'items' => [
                ['text' => 'wake up'],
                ['text' => 'high five a friend'],
                ['text' => 'take a nap'],
            ],
        ], $extraProps));

        $dehydratedProps = $this->dehydrateComponent($component);

        $queryData = [
            'props' => json_encode($dehydratedProps->getProps()),
        ];

        if ($childrenFingerprints) {
            $children = [];
            foreach ($childrenFingerprints as $childId => $fingerprint) {
                $children[$childId] = [
                    'fingerprint' => $fingerprint,
                    'tag' => 'li',
                ];
            }
            $queryData['children'] = json_encode($children);
        }

        return \sprintf('/_components/%s?%s', $componentName, http_build_query($queryData));
    }
}
