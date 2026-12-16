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

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\User\InMemoryUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\UX\LiveComponent\Tests\Fixtures\Component\Component2;
use Symfony\UX\LiveComponent\Tests\Fixtures\Entity\Entity1;
use Symfony\UX\LiveComponent\Tests\LiveComponentTestHelper;
use Zenstruck\Browser\Test\HasBrowser;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

use function Zenstruck\Foundry\Persistence\persist;

/**
 * @author Kevin Bond <kevinbond@gmail.com>
 */
final class LiveComponentSubscriberTest extends KernelTestCase
{
    use Factories;
    use HasBrowser;
    use LiveComponentTestHelper;
    use ResetDatabase;

    /**
     * The deterministic id of the "component2" component in render_embedded_with_blocks.html.twig.
     * If that template changes, this will need to be updated.
     */
    public const DETERMINISTIC_ID = 21098427781;
    /**
     * The deterministic id of the "component2" component in render_multiple_embedded_with_blocks.html.twig.
     * If that template changes, this will need to be updated.
     */
    public const DETERMINISTIC_ID_MULTI_2 = 30904230242;

    public function testCanRenderComponentAsHtml()
    {
        $component = $this->mountComponent('component1', [
            'prop1' => $entity = persist(Entity1::class),
            'prop2' => $date = new \DateTime('2021-03-05 9:23'),
            'prop3' => 'value3',
            'prop4' => 'value4',
        ]);

        $dehydrated = $this->dehydrateComponent($component);

        $this->browser()
            ->throwExceptions()
            ->post('/_components/component1', [
                'body' => [
                    'data' => json_encode([
                        'props' => $dehydrated->getProps(),
                    ]),
                ],
            ])
            ->assertSuccessful()
            ->assertHeaderContains('Content-Type', 'html')
            ->assertContains('Prop1: '.$entity->id)
            ->assertContains('Prop2: 2021-03-05 9:23')
            ->assertContains('Prop3: value3')
            ->assertContains('Prop4: (none)')
        ;
    }

    public function testCanRenderComponentAsHtmlWithAlternateRoute()
    {
        $dehydrated = $this->dehydrateComponent($this->mountComponent('alternate_route'));

        $this->browser()
            ->throwExceptions()
            ->post('/alt/alternate_route', [
                'body' => [
                    'data' => json_encode([
                        'props' => $dehydrated->getProps(),
                    ]),
                ],
            ])
            ->assertSuccessful()
            ->assertOn('/alt/alternate_route', parts: ['path'])
            ->assertContains('From alternate route. (count: 0)')
        ;
    }

    /**
     * @group transient-on-windows
     */
    public function testCanExecuteComponentActionNormalRoute()
    {
        $templateName = 'render_embedded_with_blocks.html.twig';
        $obscuredName = '4bd9245af4594aa28cb77583c29e188e';
        $this->addTemplateMap($obscuredName, $templateName);

        $dehydrated = $this->dehydrateComponent(
            $this->mountComponent(
                'component2',
                [
                    'data-host-template' => $obscuredName,
                    'data-embedded-template-index' => self::DETERMINISTIC_ID,
                ]
            )
        );

        $this->browser()
            ->throwExceptions()
            ->post('/_components/component2', [
                'body' => [
                    'data' => json_encode([
                        'props' => $dehydrated->getProps(),
                    ]),
                ],
            ])
            ->assertSuccessful()
            ->assertHeaderContains('Content-Type', 'html')
            ->assertContains('Count: 1')
            ->post('/_components/component2/increase', [
                'body' => ['data' => json_encode(['props' => $dehydrated->getProps()])],
            ])
            ->assertSuccessful()
            ->assertHeaderContains('Content-Type', 'html')
            ->assertContains('Count: 2')
            ->assertSee('Embedded content with access to context, like count=2')
        ;
    }

    public function testCanExecuteComponentActionWithAlternateRoute()
    {
        $dehydrated = $this->dehydrateComponent($this->mountComponent('alternate_route'));

        $this->browser()
            ->throwExceptions()
            ->post('/alt/alternate_route', [
                'body' => [
                    'data' => json_encode([
                        'props' => $dehydrated->getProps(),
                    ]),
                ],
            ])
            ->assertSuccessful()
            ->assertContains('count: 0')
            ->post('/alt/alternate_route/increase', [
                'body' => ['data' => json_encode(['props' => $dehydrated->getProps()])],
            ])
            ->assertSuccessful()
            ->assertOn('/alt/alternate_route/increase')
            ->assertContains('count: 1')
        ;
    }

    public function testComponentIsOnlyServedOnTheRouteItIsConfiguredWith(): void
    {
        $props = $this->dehydrateComponent($this->mountComponent('alternate_route'))->getProps();
        $defaultRouteProps = $this->dehydrateComponent($this->mountComponent('component2'))->getProps();

        $this->browser()
            ->post('/alt/alternate_route', ['body' => ['data' => json_encode(['props' => $props])]])
            ->assertSuccessful()
            ->assertContains('count: 0')
            ->post('/alt/alternate_route/increase', ['body' => ['data' => json_encode(['props' => $props])]])
            ->assertSuccessful()
            ->assertContains('count: 1')
            ->post('/_components/alternate_route', ['body' => ['data' => json_encode(['props' => $props])]])
            ->assertStatus(404)
            ->post('/_components/alternate_route/increase', ['body' => ['data' => json_encode(['props' => $props])]])
            ->assertStatus(404)
            ->post('/_components/alternate_route/_batch', ['body' => ['data' => json_encode(['props' => $props, 'actions' => [['name' => 'increase']]])]])
            ->assertStatus(404)
            ->post('/alt/component2', ['body' => ['data' => json_encode(['props' => $defaultRouteProps])]])
            ->assertStatus(404)
        ;
    }

    /**
     * @dataProvider provideNonArrayRequestData
     */
    public function testNonArrayRequestDataIsRejectedWithABadRequest(string $key, mixed $value)
    {
        $props = $this->dehydrateComponent($this->mountComponent('component2'))->getProps();
        $data = array_merge(['props' => $props], [$key => $value]);

        $this->browser()
            ->post('/_components/component2', [
                'body' => ['data' => json_encode($data)],
            ])
            ->assertStatus(400)
            ->visit('/_components/component2?'.http_build_query(array_map('json_encode', $data)))
            ->assertStatus(400)
        ;
    }

    public static function provideNonArrayRequestData(): iterable
    {
        yield 'props is a string' => ['props', 'foo'];
        yield 'props is an integer' => ['props', 1];
        yield 'updated is a string' => ['updated', 'foo'];
        yield 'updated is an integer' => ['updated', 1];
        yield 'propsFromParent is a string' => ['propsFromParent', 'foo'];
        yield 'propsFromParent is an integer' => ['propsFromParent', 1];
        yield 'children is a string' => ['children', 'foo'];
    }

    public function testCannotExecuteComponentActionForGetRequest()
    {
        $this->browser()
            ->get('/_components/component2/increase')
            ->assertStatus(405)
        ;
    }

    public function testCannotExecuteComponentDefaultActionForGetRequestWhenMethodIsPost()
    {
        $this->browser()
            ->get('/_components/with_method_post/__invoke')
            ->assertStatus(405)
        ;
    }

    public function testDefaultActionOfComponentWithMethodPostOnlyAcceptsPost()
    {
        $props = $this->dehydrateComponent($this->mountComponent('with_actions'))->getProps();
        $url = '/_components/with_actions?'.http_build_query(['props' => json_encode($props)]);

        $browser = $this->browser()
            ->post($url)
            ->assertSuccessful()
        ;

        foreach (['GET', 'HEAD', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'] as $method) {
            $browser->request($method, $url)->assertStatus(405);
        }
    }

    public function testDefaultActionOfComponentWithMethodGetOnlyAcceptsGetAndPost()
    {
        $props = $this->dehydrateComponent($this->mountComponent('component2'))->getProps();
        $url = '/_components/component2?'.http_build_query(['props' => json_encode($props)]);

        $browser = $this->browser();

        foreach (['GET', 'HEAD', 'POST'] as $method) {
            $browser->request($method, $url)->assertSuccessful();
        }

        foreach (['PUT', 'PATCH', 'DELETE', 'OPTIONS'] as $method) {
            $browser->request($method, $url)->assertStatus(405);
        }
    }

    public function testCannotReachComponentWithItsClassName()
    {
        $props = $this->dehydrateComponent($this->mountComponent('component2'))->getProps();
        $url = '/_components/'.rawurlencode(Component2::class);

        $this->browser()
            ->post('/_components/component2', ['body' => ['data' => json_encode(['props' => $props])]])
            ->assertSuccessful()
            ->post($url, ['body' => ['data' => json_encode(['props' => $props])]])
            ->assertStatus(404)
            ->post($url.'/increase', ['body' => ['data' => json_encode(['props' => $props])]])
            ->assertStatus(404)
            ->post($url.'/_batch', ['body' => ['data' => json_encode(['props' => $props, 'actions' => [['name' => 'increase']]])]])
            ->assertStatus(404)
        ;
    }

    public function testCannotReachComponentWithTheDefaultActionInItsUrl()
    {
        $props = $this->dehydrateComponent($this->mountComponent('component2'))->getProps();
        $alternateRouteProps = $this->dehydrateComponent($this->mountComponent('alternate_route'))->getProps();

        $this->browser()
            ->post('/_components/component2', ['body' => ['data' => json_encode(['props' => $props])]])
            ->assertSuccessful()
            ->post('/_components/component2/get', ['body' => ['data' => json_encode(['props' => $props])]])
            ->assertStatus(404)
            ->post('/_components/component2%2Fget', ['body' => ['data' => json_encode(['props' => $props])]])
            ->assertStatus(404)
            ->post('/_components/component2/%67et', ['body' => ['data' => json_encode(['props' => $props])]])
            ->assertStatus(404)
            ->post('/alt/alternate_route', ['body' => ['data' => json_encode(['props' => $alternateRouteProps])]])
            ->assertSuccessful()
            ->post('/alt/alternate_route/get', ['body' => ['data' => json_encode(['props' => $alternateRouteProps])]])
            ->assertStatus(404)
        ;
    }

    public function testCannotExecuteAnActionThatDoesNotExist()
    {
        $props = $this->dehydrateComponent($this->mountComponent('component2'))->getProps();

        $this->browser()
            ->expectException(NotFoundHttpException::class, 'The action "doesNotExist" either doesn\'t exist or is not allowed')
            ->post('/_components/component2/doesNotExist', ['body' => ['data' => json_encode(['props' => $props])]])
        ;
    }

    public function testPreReRenderHookOnlyExecutedDuringAjax()
    {
        $dehydrated = $this->dehydrateComponent($this->mountComponent('component2'));

        $this->browser()
            ->visit('/render-template/render_component2')
            ->assertSuccessful()
            ->assertSee('PreReRenderCalled: No')
            ->post('/_components/component2', [
                'body' => [
                    'data' => json_encode([
                        'props' => $dehydrated->getProps(),
                    ]),
                ],
            ])
            ->assertSuccessful()
            ->assertSee('PreReRenderCalled: Yes')
        ;
    }

    /**
     * @group transient-on-windows
     */
    public function testItAddsEmbeddedTemplateContextToEmbeddedComponents()
    {
        $templateName = 'render_embedded_with_blocks.html.twig';
        $obscuredName = '1918f197faab43278ba06c0a672a2b97';
        $this->addTemplateMap($obscuredName, $templateName);

        $dehydrated = $this->dehydrateComponent(
            $this->mountComponent(
                'component2',
                [
                    'data-host-template' => $obscuredName,
                    'data-embedded-template-index' => self::DETERMINISTIC_ID,
                ]
            )
        );

        $this->browser()
            ->visit('/render-template/render_embedded_with_blocks')
            ->assertSuccessful()
            ->assertSee('PreReRenderCalled: No')
            ->assertSee('Embedded content with access to context, like count=1')
            ->assertSeeElement('.component2')
            ->assertElementAttributeContains('.component2', 'data-live-props-value', '"data-host-template":"'.$obscuredName.'"')
            ->assertElementAttributeContains('.component2', 'data-live-props-value', '"data-embedded-template-index":'.self::DETERMINISTIC_ID)
            ->post('/_components/component2', [
                'body' => [
                    'data' => json_encode([
                        'props' => $dehydrated->getProps(),
                    ]),
                ],
            ])
            ->assertSuccessful()
            ->assertSee('PreReRenderCalled: Yes')
            ->assertSee('Embedded content with access to context, like count=1')
        ;
    }

    /**
     * @group transient-on-windows
     */
    public function testItWorksWithNamespacedTemplateNamesForEmbeddedComponents()
    {
        $templateName = 'render_embedded_with_blocks.html.twig';
        $obscuredName = 'fb7992f74bbb43c08e47b7cf5c880edb';
        $this->addTemplateMap($obscuredName, $templateName);

        $this->browser()
            ->visit('/render-namespaced-template/render_embedded_with_blocks')
            ->assertSuccessful()
            ->assertElementAttributeContains('.component2', 'data-live-props-value', '"data-host-template":"'.$obscuredName.'"')
        ;
    }

    /**
     * @group transient-on-windows
     */
    public function testItUseBlocksFromEmbeddedContextUsingMultipleComponents()
    {
        $templateName = 'render_multiple_embedded_with_blocks.html.twig';
        $obscuredName = '5c474b02358c46cca3da7340cc79cc2e';

        $this->addTemplateMap($obscuredName, $templateName);

        $dehydrated = $this->dehydrateComponent(
            $this->mountComponent(
                'component2',
                [
                    'data-host-template' => $obscuredName,
                    'data-embedded-template-index' => self::DETERMINISTIC_ID_MULTI_2,
                ]
            )
        );

        $this->browser()
            ->visit('/render-template/render_multiple_embedded_with_blocks')
            ->assertSuccessful()
            ->assertSeeIn('#component1', 'Overridden content from component 1')
            ->assertSeeIn('#component2', 'Overridden content from component 2 on same line - count: 1')
            ->assertSeeIn('#component3', 'PreReRenderCalled: No')
            ->post('/_components/component2/increase', [
                'body' => ['data' => json_encode(['props' => $dehydrated->getProps()])],
            ])
            ->assertSuccessful()
            ->assertHeaderContains('Content-Type', 'html')
            ->assertSee('Overridden content from component 2 on same line - count: 2')
        ;
    }

    /**
     * @group transient-on-windows
     */
    public function testItUseBlocksFromEmbeddedContextUsingMultipleComponentsWithNamespacedTemplate()
    {
        $templateName = 'render_multiple_embedded_with_blocks.html.twig';
        $obscuredName = '5c474b02358c46cca3da7340cc79cc2e';

        $this->addTemplateMap($obscuredName, $templateName);

        $dehydrated = $this->dehydrateComponent(
            $this->mountComponent(
                'component2',
                [
                    'data-host-template' => $obscuredName,
                    'data-embedded-template-index' => self::DETERMINISTIC_ID_MULTI_2,
                ]
            )
        );

        $this->browser()
            ->visit('/render-namespaced-template/render_multiple_embedded_with_blocks')
            ->assertSuccessful()
            ->assertSeeIn('#component1', 'Overridden content from component 1')
            ->assertSeeIn('#component2', 'Overridden content from component 2 on same line - count: 1')
            ->assertSeeIn('#component3', 'PreReRenderCalled: No')
            ->post('/_components/component2/increase', [
                'body' => ['data' => json_encode(['props' => $dehydrated->getProps()])],
            ])
            ->assertSuccessful()
            ->assertHeaderContains('Content-Type', 'html')
            ->assertSee('Overridden content from component 2 on same line - count: 2')
        ;
    }

    public function testCanRedirectFromComponentAction()
    {
        $dehydrated = $this->dehydrateComponent($this->mountComponent('component2'));

        $this->browser()
            ->throwExceptions()
            ->post('/_components/component2', [
                'body' => [
                    'data' => json_encode([
                        'props' => $dehydrated->getProps(),
                    ]),
                ],
            ])
            ->assertSuccessful()
            ->interceptRedirects()
            // with no custom header, it redirects like a normal browser
            ->post('/_components/component2/redirect', [
                'body' => ['data' => json_encode(['props' => $dehydrated->getProps()])],
            ])
            ->assertRedirectedTo('/')

            // with custom header, a special 204 is returned
            ->post('/_components/component2/redirect', [
                'headers' => [
                    'Accept' => 'application/vnd.live-component+html',
                    'X-Requested-With' => 'XMLHttpRequest',
                ],
                'body' => ['data' => json_encode(['props' => $dehydrated->getProps()])],
            ])
            ->assertStatus(204)
            ->assertHeaderEquals('Location', '/')
            ->assertHeaderContains('X-Live-Redirect', '1')
            ->assertHeaderEquals('X-Custom-Header', '1')
        ;
    }

    public function testInjectsLiveArgs()
    {
        $dehydrated = $this->dehydrateComponent($this->mountComponent('component6'));

        $arguments = ['arg1' => 'hello', 'arg2' => 666, 'custom' => '33.3'];
        $this->browser()
            ->throwExceptions()
            ->post('/_components/component6', [
                'body' => [
                    'data' => json_encode([
                        'props' => $dehydrated->getProps(),
                    ]),
                ],
            ])
            ->assertSuccessful()
            ->assertHeaderContains('Content-Type', 'html')
            ->assertContains('Arg1: not provided')
            ->assertContains('Arg2: not provided')
            ->assertContains('Arg3: not provided')
            ->post('/_components/component6/inject', [
                'body' => [
                    'data' => json_encode([
                        'props' => $dehydrated->getProps(),
                        'args' => $arguments,
                    ]),
                ],
            ])
            ->assertSuccessful()
            ->assertHeaderContains('Content-Type', 'html')
            ->assertContains('Arg1: hello')
            ->assertContains('Arg2: 666')
            ->assertContains('Arg3: 33.3')
        ;
    }

    public function testWithNullableEntity()
    {
        $dehydrated = $this->dehydrateComponent($this->mountComponent('with_nullable_entity'));

        $this->browser()
            ->throwExceptions()
            ->post('/_components/with_nullable_entity', [
                'body' => [
                    'data' => json_encode([
                        'props' => $dehydrated->getProps(),
                    ]),
                ],
            ])
            ->assertSuccessful()
            ->assertContains('Prop1: default')
        ;
    }

    public function testCanHaveControllerAttributes()
    {
        if (!class_exists(IsGranted::class)) {
            $this->markTestSkipped('The security attributes are not available.');
        }

        $dehydrated = $this->dehydrateComponent($this->mountComponent('with_security'));

        $this->browser()
            ->post('/_components/with_security?props='.urlencode(json_encode($dehydrated->getProps())))
            ->assertStatus(401)
            ->actingAs(new InMemoryUser('kevin', 'pass', ['ROLE_USER']))
            ->assertAuthenticated('kevin')
            ->post('/_components/with_security?props='.urlencode(json_encode($dehydrated->getProps())))
            ->assertSuccessful()
        ;
    }

    public function testUnprocessableEntityBeforeTheActionDoesNotRenderComponent()
    {
        if (!class_exists(IsGranted::class) || !property_exists(MapQueryParameter::class, 'validationFailedStatusCode')) {
            $this->markTestSkipped('The security attributes or the "validationFailedStatusCode" option of #[MapQueryParameter] are not available.');
        }

        $props = $this->dehydrateComponent($this->mountComponent('with_security'))->getProps();

        $browser = $this->browser()
            ->post('/_components/with_security/goToPage?page=abc', ['body' => ['data' => json_encode(['props' => $props])]])
            ->assertStatus(422)
        ;
        $this->assertStringNotContainsString('Successful.', $browser->client()->getResponse()->getContent());

        $browser
            ->post('/_components/with_security/_batch?page=abc', ['body' => ['data' => json_encode(['props' => $props, 'actions' => [['name' => 'goToPage']]])]])
            ->assertStatus(422)
        ;
        $this->assertStringNotContainsString('Successful.', $browser->client()->getResponse()->getContent());

        $browser
            ->actingAs(new InMemoryUser('kevin', 'pass', ['ROLE_USER']))
            ->post('/_components/with_security/_batch?page=abc', ['body' => ['data' => json_encode(['props' => $props, 'actions' => [['name' => 'setUsername'], ['name' => 'goToPage']]])]])
            ->assertStatus(422)
        ;
        $this->assertStringNotContainsString('Successful.', $browser->client()->getResponse()->getContent());
    }

    public function testCanInjectSecurityUserIntoAction()
    {
        $dehydrated = $this->dehydrateComponent($this->mountComponent('with_security'));

        $this->browser()
            ->actingAs(new InMemoryUser('kevin', 'pass', ['ROLE_USER']))
            ->post('/_components/with_security', [
                'body' => [
                    'data' => json_encode([
                        'props' => $dehydrated->getProps(),
                    ]),
                ],
            ])
            ->assertSuccessful()
            ->assertNotSee('username: kevin')
            ->throwExceptions()
            ->post('/_components/with_security/setUsername', [
                'body' => [
                    'data' => json_encode([
                        'props' => $dehydrated->getProps(),
                        'args' => [],
                    ]),
                ],
            ])
            ->assertSuccessful()
            ->assertSee('username: kevin')
        ;
    }
}
