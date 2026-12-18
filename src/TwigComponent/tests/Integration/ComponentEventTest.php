<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\TwigComponent\Tests\Integration;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\EventDispatcher\CompiledEventDispatcher;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\UX\TwigComponent\Event\PostMountEvent;
use Symfony\UX\TwigComponent\Event\PostRenderEvent;
use Symfony\UX\TwigComponent\Event\PreCreateForRenderEvent;
use Symfony\UX\TwigComponent\Event\PreMountEvent;
use Symfony\UX\TwigComponent\Event\PreRenderEvent;
use Twig\Environment;
use Twig\Loader\ArrayLoader;

/**
 * The template can be updated by PreRender event listeners.
 *
 * @author Simon André <smn.andre@gmail.com>
 */
final class ComponentEventTest extends KernelTestCase
{
    private const EVENTS = [
        PreCreateForRenderEvent::class,
        PreMountEvent::class,
        PostMountEvent::class,
        PreRenderEvent::class,
        PostRenderEvent::class,
    ];

    #[DataProvider('provideFooBarSyntaxes')]
    public function testTemplateIsUpdatedByEventListener(string $syntax): void
    {
        /** @var Environment $environment */
        $environment = self::getContainer()->get(Environment::class);
        $environment->setLoader(new ArrayLoader([
            'components/FooBar/Baz.foo_bar.html.twig' => 'updated',
            'components/FooBar/Baz.html.twig' => 'original',
        ]));

        $component = $environment->createTemplate($syntax);
        $result = $component->render();

        self::assertSame('updated', $result);
    }

    public function testEventsAreDispatchedForAnonymousComponentsWhenListenersExist(): void
    {
        $dispatched = [];
        $listener = static function (object $event) use (&$dispatched) {
            $dispatched[] = $event::class;
        };
        $dispatcher = self::getContainer()->get('event_dispatcher');
        foreach ([PreCreateForRenderEvent::class, PreMountEvent::class, PostMountEvent::class, PreRenderEvent::class, PostRenderEvent::class] as $eventClass) {
            $dispatcher->addListener($eventClass, $listener);
        }

        self::getContainer()->get(Environment::class)
            ->createTemplate('{{ component("BasicComponent") }}')
            ->render();

        self::assertSame([
            PreCreateForRenderEvent::class,
            PreMountEvent::class,
            PostMountEvent::class,
            PreRenderEvent::class,
            PostRenderEvent::class,
        ], $dispatched);
    }

    public function testScopedListenersOnlyReceiveTheEventsOfTheComponentsInTheirScope(): void
    {
        self::bootKernel(['environment' => 'scoped_listener']);

        self::getContainer()->get(Environment::class)
            ->createTemplate('{{ component("scoped_component") }}{{ component("BasicComponent") }}')
            ->render();

        // PreRender and PostRender have listeners outside the scope in this kernel, so every component still gets them
        self::assertSame([
            [PreCreateForRenderEvent::class, 'scoped_component'],
            [PreMountEvent::class, 'scoped_component'],
            [PostMountEvent::class, 'scoped_component'],
            [PreRenderEvent::class, 'scoped_component'],
            [PostRenderEvent::class, 'scoped_component'],
            [PreRenderEvent::class, 'BasicComponent'],
            [PostRenderEvent::class, 'BasicComponent'],
        ], self::getContainer()->get('scoped_listener')->events);
    }

    public function testPropsScopedListenersOnlyReceiveTheEventsOfTheComponentsRenderedWithOneOfTheirProps(): void
    {
        self::bootKernel(['environment' => 'scoped_listener']);

        self::getContainer()->get(Environment::class)
            ->createTemplate('{{ component("BasicComponent") }}{{ component("BasicComponent", {dataScoped: true}) }}')
            ->render();

        self::assertSame([
            [PreRenderEvent::class, 'BasicComponent'],
            [PostRenderEvent::class, 'BasicComponent'],
            [PreCreateForRenderEvent::class, 'BasicComponent'],
            [PreMountEvent::class, 'BasicComponent'],
            [PostMountEvent::class, 'BasicComponent'],
            [PreRenderEvent::class, 'BasicComponent'],
            [PostRenderEvent::class, 'BasicComponent'],
        ], self::getContainer()->get('props_scoped_listener')->events);
    }

    public function testAListenerAddedToACompiledDispatcherAfterTheFirstRenderIsNotCalled(): void
    {
        $dispatcher = $this->getCompiledDispatcher();
        $template = self::getContainer()->get(Environment::class)->createTemplate('{{ component("BasicComponent") }}');
        $template->render();
        $dispatched = $this->recordEvents($dispatcher);

        $template->render();

        // A fixture listens to PreRender at compile time, so this event is never silent
        self::assertSame([PreRenderEvent::class], $dispatched->getArrayCopy());
    }

    public function testAListenerAddedToACompiledDispatcherIsCalledAfterAReset(): void
    {
        $dispatcher = $this->getCompiledDispatcher();
        $template = self::getContainer()->get(Environment::class)->createTemplate('{{ component("BasicComponent") }}');
        $template->render();
        $dispatched = $this->recordEvents($dispatcher);
        self::getContainer()->get('ux.twig_component.component_factory')->reset();
        self::getContainer()->get('ux.twig_component.component_renderer')->reset();

        $template->render();

        self::assertSame(self::EVENTS, $dispatched->getArrayCopy());
    }

    public static function provideFooBarSyntaxes(): iterable
    {
        yield 'TWIG component tag' => ['{% component "FooBar:Baz" %}{% endcomponent %}'];
        yield 'TWIG component function' => ['{{ component("FooBar:Baz") }}'];
        yield 'HTML self-closing tag' => ['<twig:FooBar:Baz />'];
        yield 'HTML open-close tag' => ['<twig:FooBar:Baz></twig:FooBar:Baz>'];
    }

    private function getCompiledDispatcher(): EventDispatcherInterface
    {
        // Without debug, the profiler does not listen to the render events
        self::bootKernel(['debug' => false]);
        $dispatcher = self::getContainer()->get('event_dispatcher');
        if (!$dispatcher instanceof CompiledEventDispatcher) {
            self::markTestSkipped('CompiledEventDispatcher requires symfony/event-dispatcher 8.2 or higher.');
        }

        return $dispatcher;
    }

    /**
     * @return \ArrayObject<int, class-string>
     */
    private function recordEvents(EventDispatcherInterface $dispatcher): \ArrayObject
    {
        $dispatched = new \ArrayObject();
        foreach (self::EVENTS as $eventClass) {
            $dispatcher->addListener($eventClass, static function (object $event) use ($dispatched): void {
                $dispatched[] = $event::class;
            });
        }

        return $dispatched;
    }
}
