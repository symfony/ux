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
use PHPUnit\Framework\Attributes\Group;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\HttpKernel\Event\ControllerEvent;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\User\InMemoryUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\UX\LiveComponent\LiveComponentHydrator;
use Symfony\UX\LiveComponent\Metadata\LiveComponentMetadata;
use Symfony\UX\LiveComponent\Tests\Fixtures\Component\Component2;
use Symfony\UX\LiveComponent\Tests\Fixtures\Component\WithSecuredHooks;
use Symfony\UX\LiveComponent\Tests\Fixtures\Entity\Entity1;
use Symfony\UX\LiveComponent\Tests\LiveComponentTestHelper;
use Symfony\UX\TwigComponent\ComponentMetadata;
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

    public function testCanRenderComponentAsHtml(): void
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

    public function testCanRenderComponentAsHtmlWithAlternateRoute(): void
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

    #[Group('transient-on-windows')]
    public function testCanExecuteComponentActionNormalRoute(): void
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

    public function testCanExecuteComponentActionWithAlternateRoute(): void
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

    #[DataProvider('provideNonArrayRequestData')]
    public function testNonArrayRequestDataIsRejectedWithABadRequest(string $key, mixed $value): void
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

    public function testCannotExecuteComponentActionForGetRequest(): void
    {
        $this->browser()
            ->get('/_components/component2/increase')
            ->assertStatus(405)
        ;
    }

    public function testCannotExecuteComponentDefaultActionForGetRequestWhenMethodIsPost(): void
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

    public function testCannotReachComponentWithItsClassName(): void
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

    public function testCannotExecuteAnActionThatDoesNotExist(): void
    {
        $props = $this->dehydrateComponent($this->mountComponent('component2'))->getProps();

        $this->browser()
            ->expectException(NotFoundHttpException::class, 'The action "doesNotExist" either doesn\'t exist or is not allowed')
            ->post('/_components/component2/doesNotExist', ['body' => ['data' => json_encode(['props' => $props])]])
        ;
    }

    public function testPreReRenderHookOnlyExecutedDuringAjax(): void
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

    public function testExpiredPropsAreRejectedWithTheirOwnHeader(): void
    {
        $props = $this->dehydrateComponent($this->mountComponent('component2'))->getProps();
        $this->assertArrayHasKey('@expires', $props);

        $props['@expires'] = time() - 1;
        unset($props['@checksum']);
        $props = self::getContainer()->get('ux.live_component.component_hydrator')->addChecksumToData(
            $props,
            new LiveComponentMetadata(new ComponentMetadata(['key' => 'component2', 'props_lifetime' => false]), []),
            LiveComponentHydrator::CHECKSUM_SLOT_PROPS,
        );

        $browser = $this->browser()
            ->post('/_components/component2', ['body' => ['data' => json_encode(['props' => $props])]])
            ->assertStatus(400)
        ;
        $this->assertSame('1', $browser->client()->getResponse()->headers->get('X-Live-Props-Expired'));
    }

    #[Group('transient-on-windows')]
    public function testItAddsEmbeddedTemplateContextToEmbeddedComponents(): void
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

    #[Group('transient-on-windows')]
    public function testItWorksWithNamespacedTemplateNamesForEmbeddedComponents(): void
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

    #[Group('transient-on-windows')]
    public function testItUseBlocksFromEmbeddedContextUsingMultipleComponents(): void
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

    #[Group('transient-on-windows')]
    public function testItUseBlocksFromEmbeddedContextUsingMultipleComponentsWithNamespacedTemplate(): void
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

    public function testCanRedirectFromComponentAction(): void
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

    public function testInjectsLiveArgs(): void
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

    public function testWithNullableEntity(): void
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

    public function testCanHaveControllerAttributes(): void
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

    public function testUnprocessableEntityBeforeTheActionDoesNotRenderComponent(): void
    {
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

    public function testHooksAreNotCalledWhenTheControllerAttributesDenyAccess(): void
    {
        $data = [
            'props' => $this->dehydrateComponent($this->mountComponent('with_secured_hooks'))->getProps(),
            'updated' => ['name' => 'kevin'],
        ];
        WithSecuredHooks::$calls = [];

        $this->browser()
            ->post('/_components/with_secured_hooks', ['body' => ['data' => json_encode($data)]])
            ->assertStatus(401)
            ->post('/_components/with_secured_hooks/save', ['body' => ['data' => json_encode($data)]])
            ->assertStatus(401)
            ->post('/_components/with_secured_hooks/_batch', ['body' => ['data' => json_encode([...$data, 'actions' => [['name' => 'save']]])]])
            ->assertStatus(401)
            ->actingAs(new InMemoryUser('kevin', 'pass', ['ROLE_USER']))
            ->post('/_components/with_secured_hooks/delete', ['body' => ['data' => json_encode($data)]])
            ->assertStatus(403)
            ->post('/_components/with_secured_hooks/_batch', ['body' => ['data' => json_encode([...$data, 'actions' => [['name' => 'delete'], ['name' => 'save']]])]])
            ->assertStatus(403)
        ;

        $this->assertSame([], WithSecuredHooks::$calls);
    }

    public function testHooksAreCalledOnceTheControllerAttributesAreChecked(): void
    {
        $data = [
            'props' => $this->dehydrateComponent($this->mountComponent('with_secured_hooks'))->getProps(),
            'updated' => ['name' => 'kevin'],
        ];
        $browser = $this->browser()->actingAs(new InMemoryUser('kevin', 'pass', ['ROLE_USER']));

        WithSecuredHooks::$calls = [];
        $browser
            ->post('/_components/with_secured_hooks', ['body' => ['data' => json_encode($data)]])
            ->assertSuccessful()
            ->assertSee('Name: kevin')
        ;
        $this->assertSame(['onUpdated', 'postHydrate'], WithSecuredHooks::$calls);

        WithSecuredHooks::$calls = [];
        $browser
            ->post('/_components/with_secured_hooks/save', ['body' => ['data' => json_encode($data)]])
            ->assertSuccessful()
        ;
        $this->assertSame(['onUpdated', 'postHydrate', 'save'], WithSecuredHooks::$calls);

        WithSecuredHooks::$calls = [];
        $browser
            ->post('/_components/with_secured_hooks/_batch', ['body' => ['data' => json_encode([...$data, 'actions' => [['name' => 'save'], ['name' => 'save']]])]])
            ->assertSuccessful()
        ;
        $this->assertSame(['onUpdated', 'postHydrate', 'save', 'save'], WithSecuredHooks::$calls);

        WithSecuredHooks::$calls = [];
        $browser
            ->post('/_components/with_secured_hooks/_batch', ['body' => ['data' => json_encode([...$data, 'actions' => [['name' => 'save'], ['name' => 'delete']]])]])
            ->assertStatus(403)
        ;
        $this->assertSame(['onUpdated', 'postHydrate', 'save'], WithSecuredHooks::$calls);
    }

    public function testControllerAttributesCanReadTheProps(): void
    {
        if (!method_exists(ControllerEvent::class, 'evaluate')) {
            $this->markTestSkipped('Controller attributes can read the controller since Symfony 8.1.');
        }

        $this->browser()
            ->post('/_components/with_is_granted_on_prop', ['body' => ['data' => json_encode([
                'props' => $this->dehydrateComponent($this->mountComponent('with_is_granted_on_prop', ['name' => 'allowed']))->getProps(),
            ])]])
            ->assertSuccessful()
            ->assertSee('Name: allowed')
            ->post('/_components/with_is_granted_on_prop', ['body' => ['data' => json_encode([
                'props' => $this->dehydrateComponent($this->mountComponent('with_is_granted_on_prop', ['name' => 'denied']))->getProps(),
            ])]])
            ->assertStatus(401)
        ;
    }

    public function testCanInjectSecurityUserIntoAction(): void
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

    /**
     * @return array{html: string, file: string, headers: \Symfony\Component\HttpFoundation\HeaderBag}
     */
    private function postDownloadAction(string $action, array $props): array
    {
        $browser = $this->browser()
            ->throwExceptions()
            ->post('/_components/download_file/'.$action, [
                'body' => ['data' => json_encode(['props' => $props])],
            ])
            ->assertStatus(200)
        ;

        $response = $browser->client()->getInternalResponse();
        $body = $response->getContent();
        $headers = $browser->client()->getResponse()->headers;

        $htmlLength = (int) $headers->get('X-Live-Html-Length');

        return [
            'html' => substr($body, 0, $htmlLength),
            'file' => substr($body, $htmlLength),
            'headers' => $headers,
        ];
    }

    public function testDownloadRidesAlongTheRenderedComponent(): void
    {
        $dehydrated = $this->dehydrateComponent($this->mountComponent('download_file'));

        $result = $this->postDownloadAction('download', $dehydrated->getProps());

        // the HTML part is a real component render, not a stub
        self::assertStringContainsString('data-live-props-value', $result['html']);
        self::assertSame(['foo' => 'bar'], json_decode($result['file'], true));
        self::assertSame('foo.json', rawurldecode($result['headers']->get('X-Live-Download-Filename')));
        self::assertSame('application/json', $result['headers']->get('X-Live-Download-Type'));
        self::assertSame('application/vnd.live-component+html', $result['headers']->get('Content-Type'));
    }

    public function testDownloadKeepsStateChangedByTheAction(): void
    {
        // the whole point of riding along: the action's LiveProp change survives
        $dehydrated = $this->dehydrateComponent($this->mountComponent('download_file'));

        $result = $this->postDownloadAction('download', $dehydrated->getProps());

        self::assertStringContainsString('<span id="count">1</span>', $result['html']);
    }

    public function testHtmlLengthIsExactSoTheSplitIsLossless(): void
    {
        $dehydrated = $this->dehydrateComponent($this->mountComponent('download_file'));

        $result = $this->postDownloadAction('download', $dehydrated->getProps());
        $htmlLength = (int) $result['headers']->get('X-Live-Html-Length');

        self::assertSame($htmlLength, \strlen($result['html']));
        // nothing is lost or duplicated between the two parts
        self::assertSame(
            $htmlLength + \strlen($result['file']),
            \strlen($result['html'].$result['file'])
        );
    }

    public function testDownloadOfBytesThatAreNotValidUtf8(): void
    {
        // the split must happen on bytes: decoding first would corrupt this payload
        $dehydrated = $this->dehydrateComponent($this->mountComponent('download_file'));

        $result = $this->postDownloadAction('downloadBinary', $dehydrated->getProps());

        self::assertSame("\x00\x01\x02\xFF\xFE", $result['file']);
        self::assertSame(5, \strlen($result['file']));
    }

    public function testDownloadWithMultibyteHtmlSplitsOnBytesNotCharacters(): void
    {
        // the rendered HTML carries a multibyte filename, so a character-based
        // offset would land mid-sequence and shift the file
        $dehydrated = $this->dehydrateComponent($this->mountComponent('download_file'));

        $result = $this->postDownloadAction('downloadNonAsciiFilename', $dehydrated->getProps());

        self::assertSame('résumé content', $result['file']);
        self::assertSame('résumé.txt', rawurldecode($result['headers']->get('X-Live-Download-Filename')));
    }

    public function testDownloadFilenameIsPercentEncodedForTheHeader(): void
    {
        // headers are ASCII-only: encoding sidesteps the RFC 5987 dance entirely
        $dehydrated = $this->dehydrateComponent($this->mountComponent('download_file'));

        $result = $this->postDownloadAction('downloadNonAsciiFilename', $dehydrated->getProps());
        $raw = $result['headers']->get('X-Live-Download-Filename');

        self::assertSame('r%C3%A9sum%C3%A9.txt', $raw);
        self::assertSame($raw, preg_replace('/[^\x20-\x7e]/', '', $raw));
    }

    public function testDownloadDefaultsToOctetStream(): void
    {
        $dehydrated = $this->dehydrateComponent($this->mountComponent('download_file'));

        $result = $this->postDownloadAction('downloadWithoutContentType', $dehydrated->getProps());

        self::assertSame('application/octet-stream', $result['headers']->get('X-Live-Download-Type'));
        self::assertSame('plain content', $result['file']);
    }

    public function testDownloadOfEmptyContent(): void
    {
        $dehydrated = $this->dehydrateComponent($this->mountComponent('download_file'));

        $result = $this->postDownloadAction('downloadEmpty', $dehydrated->getProps());

        self::assertSame('', $result['file']);
        self::assertSame('empty.txt', rawurldecode($result['headers']->get('X-Live-Download-Filename')));
    }

    public function testActionWithoutDownloadCarriesNoDownloadHeaders(): void
    {
        $dehydrated = $this->dehydrateComponent($this->mountComponent('download_file'));

        $this->browser()
            ->throwExceptions()
            ->post('/_components/download_file/noDownload', [
                'body' => ['data' => json_encode(['props' => $dehydrated->getProps()])],
            ])
            ->assertStatus(200)
            ->assertHeaderEquals('X-Live-Html-Length', null)
            ->assertHeaderEquals('X-Live-Download-Filename', null)
            ->assertSeeIn('#count', '1')
        ;
    }

    public function testStreamedDownloadFromAResource(): void
    {
        $dehydrated = $this->dehydrateComponent($this->mountComponent('download_file'));

        $result = $this->postDownloadAction('streamFromResource', $dehydrated->getProps());

        self::assertStringContainsString('data-live-props-value', $result['html']);
        self::assertSame(['foo' => 'bar'], json_decode($result['file'], true));
        // the component still re-rendered, exactly like the buffered variant
        self::assertStringContainsString('<span id="count">1</span>', $result['html']);
    }

    public function testStreamedDownloadFromAClosure(): void
    {
        $dehydrated = $this->dehydrateComponent($this->mountComponent('download_file'));

        $result = $this->postDownloadAction('streamFromClosure', $dehydrated->getProps());

        self::assertSame('chunk-1chunk-2', $result['file']);
        self::assertSame('chunks.txt', rawurldecode($result['headers']->get('X-Live-Download-Filename')));
    }

    public function testStreamedDownloadWithSizeCarriesContentLength(): void
    {
        // both lengths known: the browser can report progress over the whole body
        $dehydrated = $this->dehydrateComponent($this->mountComponent('download_file'));

        $result = $this->postDownloadAction('streamFromResource', $dehydrated->getProps());
        $htmlLength = (int) $result['headers']->get('X-Live-Html-Length');

        self::assertSame(
            (string) ($htmlLength + \strlen($result['file'])),
            $result['headers']->get('Content-Length')
        );
    }

    public function testStreamedDownloadWithoutSizeOmitsContentLength(): void
    {
        $dehydrated = $this->dehydrateComponent($this->mountComponent('download_file'));

        $result = $this->postDownloadAction('streamBinaryWithoutSize', $dehydrated->getProps());

        self::assertFalse($result['headers']->has('Content-Length'));
        // streaming must not corrupt bytes either
        self::assertSame("\x00\x01\x02\xFF\xFE", $result['file']);
    }

    public function testStreamedAndBufferedDownloadsProduceTheSameWireFormat(): void
    {
        // the client cannot tell the two apart: same headers, same layout
        $dehydrated = $this->dehydrateComponent($this->mountComponent('download_file'));

        $buffered = $this->postDownloadAction('download', $dehydrated->getProps());
        $streamed = $this->postDownloadAction('streamFromResource', $dehydrated->getProps());

        self::assertSame($buffered['file'], $streamed['file']);
        self::assertSame(
            $buffered['headers']->get('X-Live-Download-Filename'),
            $streamed['headers']->get('X-Live-Download-Filename')
        );
        self::assertSame(
            $buffered['headers']->get('X-Live-Html-Length'),
            $streamed['headers']->get('X-Live-Html-Length')
        );
    }

    public function testDownloadUrlLeavesTheRenderUntouched(): void
    {
        // the recommended path: the browser fetches the file itself, nothing rides along
        $dehydrated = $this->dehydrateComponent($this->mountComponent('download_file'));

        $this->browser()
            ->throwExceptions()
            ->post('/_components/download_file/downloadUrl', [
                'body' => ['data' => json_encode(['props' => $dehydrated->getProps()])],
            ])
            ->assertStatus(200)
            ->assertHeaderEquals('X-Live-Download-Url', '/downloads/report.csv')
            ->assertHeaderEquals('X-Live-Html-Length', null)
            ->assertHeaderEquals('X-Live-Download-Filename', null)
            ->assertSeeIn('#count', '1')
        ;
    }

    public function testDownloadFileFromAnSplFileInfo(): void
    {
        $dehydrated = $this->dehydrateComponent($this->mountComponent('download_file'));

        $result = $this->postDownloadAction('downloadFromSplFileInfo', $dehydrated->getProps());

        self::assertSame(['foo' => 'bar'], json_decode($result['file'], true));
        // no filename was given: it comes from the basename
        self::assertSame('foo.json', rawurldecode($result['headers']->get('X-Live-Download-Filename')));
    }

    public function testStreamedDownloadFromAGenerator(): void
    {
        $dehydrated = $this->dehydrateComponent($this->mountComponent('download_file'));

        $result = $this->postDownloadAction('streamFromGenerator', $dehydrated->getProps());

        self::assertSame('part-1part-2', $result['file']);
    }

    public function testDownloadFromALiveListener(): void
    {
        $dehydrated = $this->dehydrateComponent($this->mountComponent('download_file'));

        $result = $this->postDownloadAction('onRefreshRequested', $dehydrated->getProps());

        self::assertSame('from a listener', $result['file']);
        self::assertStringContainsString('<span id="count">1</span>', $result['html']);
    }

    public function testDownloadAlongsideABrowserEvent(): void
    {
        // both ride on the same render: the event lands in the attributes, the file after the HTML
        $dehydrated = $this->dehydrateComponent($this->mountComponent('download_file'));

        $result = $this->postDownloadAction('downloadAndDispatchBrowserEvent', $dehydrated->getProps());

        self::assertSame('with an event', $result['file']);
        self::assertStringContainsString('data-live-events-to-dispatch-value', $result['html']);
        self::assertStringContainsString('export:done', $result['html']);
    }

    public function testDownloadFromTheDefaultActionIsRejected(): void
    {
        // the default action runs on every re-render: a polling component would otherwise
        // fire a download every few hundred milliseconds
        $dehydrated = $this->dehydrateComponent($this->mountComponent('download_from_default_action'));

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage('cannot be returned from the default action');

        $this->browser()
            ->throwExceptions()
            ->post('/_components/download_from_default_action', [
                'body' => ['data' => json_encode(['props' => $dehydrated->getProps()])],
            ])
        ;
    }

    public function testAnActionCanStillRedirect(): void
    {
        // combining a redirect and a download is impossible by construction now: an action
        // returns one or the other
        $dehydrated = $this->dehydrateComponent($this->mountComponent('download_file'));

        $this->browser()
            ->throwExceptions()
            ->interceptRedirects()
            ->post('/_components/download_file/downloadThenRedirect', [
                'headers' => [
                    'Accept' => ['application/vnd.live-component+html'],
                    'X-Requested-With' => ['XMLHttpRequest'],
                ],
                'body' => ['data' => json_encode(['props' => $dehydrated->getProps()])],
            ])
            ->assertStatus(204)
            ->assertHeaderContains('X-Live-Redirect', '1')
            ->assertHeaderEquals('X-Live-Html-Length', null)
        ;
    }

    public function testDownloadIsNotCarriedOverToTheNextResponse(): void
    {
        // the responder is a shared service: a consumed download must not leak
        $dehydrated = $this->dehydrateComponent($this->mountComponent('download_file'));

        $this->postDownloadAction('download', $dehydrated->getProps());

        $this->browser()
            ->throwExceptions()
            ->post('/_components/download_file/noDownload', [
                'body' => ['data' => json_encode(['props' => $dehydrated->getProps()])],
            ])
            ->assertStatus(200)
            ->assertHeaderEquals('X-Live-Html-Length', null)
        ;
    }

    public function testDataRidesAlongTheRenderedComponent(): void
    {
        $dehydrated = $this->dehydrateComponent($this->mountComponent('live_data'));

        $result = $this->postDataAction('search', $dehydrated->getProps(), ['query' => 'foo']);

        self::assertStringContainsString('data-live-props-value', $result['html']);
        self::assertStringContainsString('<span id="count">1</span>', $result['html']);
        self::assertSame(['query' => 'foo', 'results' => ['résumé', 'foo']], json_decode($result['data'], true));
        self::assertSame('application/json', $result['headers']->get('X-Live-Data-Type'));
        self::assertSame('application/vnd.live-component+html', $result['headers']->get('Content-Type'));
        self::assertSame((string) (\strlen($result['html']) + \strlen($result['data'])), $result['headers']->get('Content-Length'));
        self::assertFalse($result['headers']->has('X-Live-Download-Filename'));
        self::assertFalse($result['headers']->has('X-Live-Download-Type'));
    }

    public function testDataAsAStringIsSentAsIs(): void
    {
        $dehydrated = $this->dehydrateComponent($this->mountComponent('live_data'));

        $result = $this->postDataAction('searchAsXml', $dehydrated->getProps());

        self::assertSame('<results><result>foo</result></results>', $result['data']);
        self::assertSame('application/xml', $result['headers']->get('X-Live-Data-Type'));
        self::assertStringContainsString('<span id="count">1</span>', $result['html']);
    }

    public function testDataKeepsBytesThatAreNotValidUtf8(): void
    {
        $dehydrated = $this->dehydrateComponent($this->mountComponent('live_data'));

        $result = $this->postDataAction('binary', $dehydrated->getProps());

        self::assertSame("\x00\x01\x02\xFF\xFE", $result['data']);
    }

    /**
     * @return array{html: string, data: string, headers: \Symfony\Component\HttpFoundation\HeaderBag}
     */
    private function postDataAction(string $action, array $props, array $args = []): array
    {
        $browser = $this->browser()
            ->throwExceptions()
            ->post('/_components/live_data/'.$action, [
                'body' => ['data' => json_encode(['props' => $props, 'args' => $args])],
            ])
            ->assertStatus(200)
        ;

        $body = $browser->client()->getInternalResponse()->getContent();
        $headers = $browser->client()->getResponse()->headers;
        $htmlLength = (int) $headers->get('X-Live-Html-Length');

        return [
            'html' => substr($body, 0, $htmlLength),
            'data' => substr($body, $htmlLength),
            'headers' => $headers,
        ];
    }
}
