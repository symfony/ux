<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\TwigComponent\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\EventDispatcher\CompiledEventDispatcher;
use Symfony\Component\EventDispatcher\EventDispatcher;
use Symfony\Component\PropertyAccess\Exception\InvalidTypeException;
use Symfony\Component\PropertyAccess\PropertyAccessor;
use Symfony\Component\PropertyAccess\PropertyAccessorInterface;
use Symfony\Component\PropertyInfo\Attribute\WithAccessors;
use Symfony\Component\PropertyInfo\Extractor\ReflectionExtractor;
use Symfony\Component\PropertyInfo\PropertyWriteInfo;
use Symfony\Component\PropertyInfo\PropertyWriteInfoExtractorInterface;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;
use Symfony\UX\TwigComponent\ComponentFactory;
use Symfony\UX\TwigComponent\ComponentMetadata;
use Symfony\UX\TwigComponent\ComponentTemplateFinderInterface;
use Symfony\UX\TwigComponent\DependencyInjection\Compiler\TwigComponentPass;
use Symfony\UX\TwigComponent\Event\PostMountEvent;
use Symfony\UX\TwigComponent\Event\PostRenderEvent;
use Symfony\UX\TwigComponent\Event\PreCreateForRenderEvent;
use Symfony\UX\TwigComponent\Event\PreMountEvent;
use Symfony\UX\TwigComponent\Event\PreRenderEvent;
use Symfony\UX\TwigComponent\Tests\Fixtures\Component\BasicComponent;
use Twig\Environment;
use Twig\Loader\ArrayLoader;

/**
 * @author Simon André <smn.andre@gmail.com>
 */
class ComponentFactoryTest extends TestCase
{
    public function testMetadataForConfig(): void
    {
        $factory = new ComponentFactory(
            $this->createMock(ComponentTemplateFinderInterface::class),
            $this->createMock(ContainerInterface::class),
            $this->createMock(PropertyAccessorInterface::class),
            $this->createMock(EventDispatcherInterface::class),
            ['foo' => ['key' => 'foo', 'template' => 'bar.html.twig']],
            [],
            $this->createMock(Environment::class),
        );

        $metadata = $factory->metadataFor('foo');

        $this->assertSame('foo', $metadata->getName());
        $this->assertSame('bar.html.twig', $metadata->getTemplate());
    }

    public function testMetadataForResolveAlias(): void
    {
        $factory = new ComponentFactory(
            $this->createMock(ComponentTemplateFinderInterface::class),
            $this->createMock(ContainerInterface::class),
            $this->createMock(PropertyAccessorInterface::class),
            $this->createMock(EventDispatcherInterface::class),
            [
                'bar' => ['key' => 'bar', 'template' => 'bar.html.twig'],
                'foo' => ['key' => 'foo', 'template' => 'foo.html.twig'],
            ],
            ['Foo\\Bar' => 'bar'],
            $this->createMock(Environment::class),
        );

        $metadata = $factory->metadataFor('Foo\\Bar');

        $this->assertSame('bar', $metadata->getName());
        $this->assertSame('bar.html.twig', $metadata->getTemplate());
    }

    public function testMetadataForReuseAnonymousConfig(): void
    {
        $templateFinder = $this->createMock(ComponentTemplateFinderInterface::class);
        $templateFinder->expects($this->atLeastOnce())
            ->method('findAnonymousComponentTemplate')
            ->with('foo')
            ->willReturnOnConsecutiveCalls('foo.html.twig', 'bar.html.twig', 'bar.html.twig');

        $factory = new ComponentFactory(
            $templateFinder,
            $this->createMock(ContainerInterface::class),
            $this->createMock(PropertyAccessorInterface::class),
            $this->createMock(EventDispatcherInterface::class),
            [],
            [],
            $this->createMock(Environment::class),
        );

        $metadata = $factory->metadataFor('foo');
        $this->assertSame('foo', $metadata->getName());
        $this->assertSame('foo.html.twig', $metadata->getTemplate());

        $metadata = $factory->metadataFor('foo');
        $this->assertSame('foo', $metadata->getName());
        $this->assertSame('foo.html.twig', $metadata->getTemplate());

        $metadata = $factory->metadataFor('foo');
        $this->assertSame('foo', $metadata->getName());
        $this->assertSame('foo.html.twig', $metadata->getTemplate());
    }

    public function testAListenerAddedAtRuntimeBringsBackTheEventsOfTheComponentsOutOfTheScope(): void
    {
        $dispatcher = new EventDispatcher();
        $dispatcher->addListener(PreMountEvent::class, static function (): void {});
        $factory = new ComponentFactory(
            $this->createStub(ComponentTemplateFinderInterface::class),
            $this->createStub(ContainerInterface::class),
            $this->createStub(PropertyAccessorInterface::class),
            $dispatcher,
            [],
            [],
            $this->createStub(Environment::class),
            [PreMountEvent::class => ['live', [], 1]],
        );
        $metadata = new ComponentMetadata(['key' => 'foo', 'template' => 'foo.html.twig']);

        $beforeAddingAListener = $factory->hasListenersFor(PreMountEvent::class, $metadata, []);
        $dispatcher->addListener(PreMountEvent::class, static function (): void {});
        $afterAddingAListener = $factory->hasListenersFor(PreMountEvent::class, $metadata, []);

        $this->assertFalse($beforeAddingAListener);
        $this->assertTrue($afterAddingAListener);
    }

    public function testCheckingTheListenersOfAComponentOutOfTheirScopeDoesNotThawACompiledDispatcher(): void
    {
        if (!class_exists(CompiledEventDispatcher::class)) {
            $this->markTestSkipped('CompiledEventDispatcher requires symfony/event-dispatcher 8.2 or higher.');
        }

        $dispatcher = new CompiledEventDispatcher(
            [PreMountEvent::class => [0 => [['live_listener', '__invoke']]]],
            $this->createStub(ContainerInterface::class),
        );
        $factory = new ComponentFactory(
            $this->createStub(ComponentTemplateFinderInterface::class),
            $this->createStub(ContainerInterface::class),
            $this->createStub(PropertyAccessorInterface::class),
            $dispatcher,
            [],
            [],
            $this->createStub(Environment::class),
            [PreMountEvent::class => ['live', [], 1]],
        );
        $metadata = new ComponentMetadata(['key' => 'foo', 'template' => 'foo.html.twig']);

        $hasListeners = $factory->hasListenersFor(PreMountEvent::class, $metadata, []);

        $this->assertFalse($hasListeners);
        // a thawed dispatcher dispatches like a compiled one, only its state tells them apart
        $this->assertNull((fn () => $this->dispatcher)->call($dispatcher));
    }

    public function testTheEventsNoListenerCanActOnAreSilentOnACompiledDispatcher(): void
    {
        if (!class_exists(CompiledEventDispatcher::class)) {
            $this->markTestSkipped('CompiledEventDispatcher requires symfony/event-dispatcher 8.2 or higher.');
        }

        $dispatcher = new CompiledEventDispatcher(
            [
                PreMountEvent::class => [0 => [['props_listener', '__invoke']]],
                PostMountEvent::class => [0 => [['live_listener', '__invoke']]],
                PreRenderEvent::class => [0 => [['any_listener', '__invoke']]],
            ],
            $this->createStub(ContainerInterface::class),
        );
        $factory = $this->createFactoryWithDispatcher($dispatcher, [
            PreMountEvent::class => [null, ['data-model' => true], 1],
            PostMountEvent::class => ['live', [], 1],
        ]);
        $metadata = new ComponentMetadata(['key' => 'foo', 'template' => 'foo.html.twig']);

        $silentEvents = $factory->silentEventsFor($metadata);

        $expectedSilentEvents = [
            PreCreateForRenderEvent::class => true,
            PostMountEvent::class => true,
            PostRenderEvent::class => true,
        ];
        $this->assertSame($expectedSilentEvents, $silentEvents);
        $this->assertNull((fn () => $this->dispatcher)->call($dispatcher));
    }

    public function testAnEventIsNotSilentForAComponentInTheScopeOfItsListeners(): void
    {
        if (!class_exists(CompiledEventDispatcher::class)) {
            $this->markTestSkipped('CompiledEventDispatcher requires symfony/event-dispatcher 8.2 or higher.');
        }

        $dispatcher = new CompiledEventDispatcher(
            [PostMountEvent::class => [0 => [['live_listener', '__invoke']]]],
            $this->createStub(ContainerInterface::class),
        );
        $factory = $this->createFactoryWithDispatcher($dispatcher, [PostMountEvent::class => ['live', [], 1]]);
        $metadata = new ComponentMetadata(['key' => 'foo', 'template' => 'foo.html.twig', 'live' => true]);

        $silentEvents = $factory->silentEventsFor($metadata);

        $this->assertArrayNotHasKey(PostMountEvent::class, $silentEvents);
    }

    public function testNoEventIsSilentWhenListenersCanBeAddedAtRuntime(): void
    {
        $factory = $this->createFactoryWithDispatcher(new EventDispatcher(), [PostMountEvent::class => ['live', [], 0]]);
        $metadata = new ComponentMetadata(['key' => 'foo', 'template' => 'foo.html.twig']);

        $silentEvents = $factory->silentEventsFor($metadata);

        $this->assertSame([], $silentEvents);
    }

    public function testTheSilentEventsAreFoundAgainAfterAReset(): void
    {
        if (!class_exists(CompiledEventDispatcher::class)) {
            $this->markTestSkipped('CompiledEventDispatcher requires symfony/event-dispatcher 8.2 or higher.');
        }

        $dispatcher = new CompiledEventDispatcher([], $this->createStub(ContainerInterface::class));
        $factory = $this->createFactoryWithDispatcher($dispatcher);
        $metadata = new ComponentMetadata(['key' => 'foo', 'template' => 'foo.html.twig']);
        $factory->silentEventsFor($metadata);
        $thawedDispatcher = new EventDispatcher();
        $thawedDispatcher->addListener(PostRenderEvent::class, static function (): void {});
        $thaw = function () use ($thawedDispatcher): void {
            $this->dispatcher = $thawedDispatcher;
        };
        $thaw->call($dispatcher);

        $factory->reset();
        $silentEvents = $factory->silentEventsFor($metadata);

        $this->assertArrayNotHasKey(PostRenderEvent::class, $silentEvents);
    }

    public function testAnInstantiableComponentIsCreatedWithoutTheContainer(): void
    {
        $components = $this->createMock(ContainerInterface::class);
        $components->expects($this->never())->method('get');
        $factory = $this->createFactoryWithComponents($components, [
            'key' => 'basic',
            'template' => 'basic.html.twig',
            'service_id' => 'basic',
            'class' => BasicComponent::class,
            'instantiable_class' => BasicComponent::class,
        ]);

        $firstComponent = $factory->create('basic')->getComponent();
        $secondComponent = $factory->get('basic');

        $this->assertInstanceOf(BasicComponent::class, $firstComponent);
        $this->assertInstanceOf(BasicComponent::class, $secondComponent);
        $this->assertNotSame($firstComponent, $secondComponent);
    }

    public function testAComponentThatIsNotInstantiableIsCreatedByTheContainer(): void
    {
        $component = new BasicComponent();
        $components = $this->createMock(ContainerInterface::class);
        $components->expects($this->once())->method('get')->with('basic')->willReturn($component);
        $factory = $this->createFactoryWithComponents($components, [
            'key' => 'basic',
            'template' => 'basic.html.twig',
            'service_id' => 'basic',
            'class' => BasicComponent::class,
        ]);

        $createdComponent = $factory->create('basic')->getComponent();

        $this->assertSame($component, $createdComponent);
    }

    public function testMountWritesAPublicPropertyWithoutThePropertyAccessor(): void
    {
        $component = new class {
            public string $title = '';
        };
        $accessorWriteInfoExtractor = new class(new ReflectionExtractor()) implements PropertyWriteInfoExtractorInterface {
            public array $adderRemoverContexts = [];

            public function __construct(private ReflectionExtractor $extractor)
            {
            }

            public function getWriteInfo(string $class, string $property, array $context = []): ?PropertyWriteInfo
            {
                $this->adderRemoverContexts[] = $context['enable_adder_remover_extraction'];

                return $this->extractor->getWriteInfo($class, $property, $context);
            }
        };
        $accessor = new PropertyAccessor(PropertyAccessor::MAGIC_GET | PropertyAccessor::MAGIC_SET, PropertyAccessor::THROW_ON_INVALID_PROPERTY_PATH, null, null, $accessorWriteInfoExtractor);

        $this->mountWithAccessor($component, ['title' => 'Hello'], $accessor);

        $this->assertSame('Hello', $component->title);
        // isWritable() asks for the write info of an array value; setValue() would ask for the one of a string
        $this->assertSame([true], $accessorWriteInfoExtractor->adderRemoverContexts);
    }

    public function testMountPrefersASetterOverAPublicProperty(): void
    {
        $component = new class {
            public string $title = '';

            public function setTitle(string $title): void
            {
                $this->title = strtoupper($title);
            }
        };

        $this->mountWithAccessor($component, ['title' => 'Hello']);

        $this->assertSame('HELLO', $component->title);
    }

    public function testMountPrefersASetterOverASnakeCasePublicProperty(): void
    {
        $component = new class {
            public string $first_name = '';

            public function setFirstName(string $firstName): void
            {
                $this->first_name = strtoupper($firstName);
            }
        };

        $this->mountWithAccessor($component, ['first_name' => 'Hello']);

        $this->assertSame('HELLO', $component->first_name);
    }

    public function testMountPrefersAMethodNamedAfterAPublicProperty(): void
    {
        $component = new class {
            public string $title = '';

            public function title(string $title): void
            {
                $this->title = strtoupper($title);
            }
        };

        $this->mountWithAccessor($component, ['title' => 'Hello']);

        $this->assertSame('HELLO', $component->title);
    }

    public function testMountPrefersTheSetterOfTheWithAccessorsAttribute(): void
    {
        if (!class_exists(WithAccessors::class)) {
            $this->markTestSkipped('The "WithAccessors" attribute is not available.');
        }

        $component = new class {
            #[WithAccessors(setter: 'changeTitle')]
            public string $title = '';

            public function changeTitle(string $title): void
            {
                $this->title = strtoupper($title);
            }
        };

        $this->mountWithAccessor($component, ['title' => 'Hello']);

        $this->assertSame('HELLO', $component->title);
    }

    public function testMountRunsTheMagicSetterOnceWhenItFails(): void
    {
        $component = new class {
            public int $calls = 0;

            public int $count;

            public function __construct()
            {
                unset($this->count);
            }

            public function __set(string $name, mixed $value): void
            {
                ++$this->calls;
                $this->count = $value;
            }
        };

        try {
            $this->mountWithAccessor($component, ['count' => 'many']);
            $this->fail('The write should fail.');
        } catch (InvalidTypeException) {
        }

        $this->assertSame(1, $component->calls);
    }

    public function testMountUsesTheAdderAndRemoverForAnIterableValue(): void
    {
        $component = new class {
            public array $tags = ['old'];

            public function addTag(string $tag): void
            {
                $this->tags[] = strtoupper($tag);
            }

            public function removeTag(string $tag): void
            {
                $this->tags = array_values(array_diff($this->tags, [$tag]));
            }
        };

        $this->mountWithAccessor($component, ['tags' => ['a', 'b']]);

        $this->assertSame(['A', 'B'], $component->tags);
    }

    public function testMountThrowsTheInvalidTypeExceptionOfThePropertyAccessor(): void
    {
        $component = new class {
            public int $count = 0;
        };

        $this->expectException(InvalidTypeException::class);
        $this->expectExceptionMessage('Expected argument of type "int", "string" given at property path "count".');

        $this->mountWithAccessor($component, ['count' => 'many']);
    }

    public function testMountConvertsADateTimeForADateTimeImmutableProperty(): void
    {
        $component = new class {
            public ?\DateTimeImmutable $date = null;
        };

        $this->mountWithAccessor($component, ['date' => new \DateTime('2024-01-02 03:04:05')]);

        $this->assertInstanceOf(\DateTimeImmutable::class, $component->date);
        $this->assertSame('2024-01-02 03:04:05', $component->date->format('Y-m-d H:i:s'));
    }

    public function testMountRunsTheSetHookOfAPropertyOnceWhenItFails(): void
    {
        $component = new class {
            public int $calls = 0;

            public int $count = 0 {
                set(int|string $value) {
                    ++$this->calls;
                    $this->count = $value;
                }
            }
        };

        try {
            $this->mountWithAccessor($component, ['count' => 'many']);
            $this->fail('The write should fail.');
        } catch (\TypeError|InvalidTypeException) {
        }

        $this->assertSame(1, $component->calls);
    }

    public function testMountWritesThroughADecoratedPropertyAccessor(): void
    {
        $component = new class {
            public string $title = '';
        };
        $accessor = $this->createMock(PropertyAccessorInterface::class);
        $accessor->method('isWritable')->willReturn(true);
        $accessor->expects($this->once())->method('setValue')->with($component, 'title', 'Hello');

        $this->mountWithAccessor($component, ['title' => 'Hello'], $accessor);
    }

    public function testMountWritesThroughThePropertyAccessorForAnotherClassThanTheOneOfTheMetadata(): void
    {
        $parent = new class {
            public string $title = '';
        };
        $component = new class {
            public string $title = '';

            public function setTitle(string $title): void
            {
                $this->title = strtoupper($title);
            }
        };
        $metadata = $this->createMetadata($parent);

        $this->createFactoryWithAccessor()->mountFromObject($component, ['title' => 'Hello'], $metadata);

        $this->assertSame('HELLO', $component->title);
    }

    public function testMountWritesAPropertyWithAnIterableThenWithAScalar(): void
    {
        $component = new class {
            public array|string $tags = [];

            public function addTag(string $tag): void
            {
                $this->tags[] = strtoupper($tag);
            }

            public function removeTag(string $tag): void
            {
            }
        };
        $factory = $this->createFactoryWithAccessor();
        $metadata = $this->createMetadata($component);

        $factory->mountFromObject($component, ['tags' => ['a']], $metadata);
        $this->assertSame(['A'], $component->tags);

        $factory->mountFromObject($component, ['tags' => 'b'], $metadata);
        $this->assertSame('b', $component->tags);
    }

    public function testMountRethrowsATypeErrorThatIsNotAboutTheTypeOfTheValue(): void
    {
        $component = new class {
            public mixed $value;

            public function __construct()
            {
                $this->value = new class {
                    public function __destruct()
                    {
                        throw new \TypeError('Thrown by a destructor.');
                    }
                };
            }
        };

        $this->expectException(\TypeError::class);
        $this->expectExceptionMessage('Thrown by a destructor.');

        $this->mountWithAccessor($component, ['value' => 'new']);
    }

    public function testThePassListsTheParametersOfTheMountMethod(): void
    {
        $component = new class {
            public function mount(string $required, int $optional = 1): void
            {
            }
        };

        $metadata = $this->createMetadata($component);

        $this->assertSame(['required' => false, 'optional' => true], $metadata->getMountParameters());
    }

    public function testMountReadsTheParametersOfAComponentTheMetadataDoesNotDescribe(): void
    {
        $component = new class {
            public array $mounted = [];

            public function mount(string $required, int $optional = 1): void
            {
                $this->mounted = [$required, $optional];
            }
        };
        $metadata = new ComponentMetadata(['key' => 'foo', 'class' => $component::class, 'service_id' => 'foo', 'mount' => ['mount']]);
        $factory = $this->createFactoryWithAccessor();

        $factory->mountFromObject($component, ['required' => 'a'], $metadata);
        $this->assertSame(['a', 1], $component->mounted);

        $factory->mountFromObject($component, ['required' => 'b', 'optional' => 2], $metadata);
        $this->assertSame(['b', 2], $component->mounted);
    }

    public function testMountReadsTheParametersOfAnotherClassThanTheOneOfTheMetadata(): void
    {
        $described = new class {
            public function mount(string $title): void
            {
            }
        };
        $component = new class {
            public array $mounted = [];

            public function mount(int $count, string $label = 'none'): void
            {
                $this->mounted = [$count, $label];
            }
        };
        $metadata = $this->createMetadata($described);

        $mounted = $this->createFactoryWithAccessor()->mountFromObject($component, ['count' => 3, 'title' => 'kept'], $metadata);

        $this->assertSame([3, 'none'], $component->mounted);
        $this->assertSame('kept', $mounted->getAttributes()->all()['title']);
    }

    /**
     * @param array<class-string, array{0: string|null, 1: array<string, true>, 2: int}> $listenerScopes
     */
    private function createFactoryWithDispatcher(EventDispatcherInterface $dispatcher, array $listenerScopes = []): ComponentFactory
    {
        return new ComponentFactory(
            $this->createStub(ComponentTemplateFinderInterface::class),
            $this->createStub(ContainerInterface::class),
            $this->createStub(PropertyAccessorInterface::class),
            $dispatcher,
            [],
            [],
            $this->createStub(Environment::class),
            $listenerScopes,
        );
    }

    /**
     * @param array<string, mixed> $config The config of the "basic" component
     */
    private function createFactoryWithComponents(ContainerInterface $components, array $config): ComponentFactory
    {
        return new ComponentFactory(
            $this->createStub(ComponentTemplateFinderInterface::class),
            $components,
            new PropertyAccessor(),
            new EventDispatcher(),
            ['basic' => $config],
            [],
            new Environment(new ArrayLoader()),
        );
    }

    private function mountWithAccessor(object $component, array $data, ?PropertyAccessorInterface $accessor = null): void
    {
        $this->createFactoryWithAccessor($accessor)->mountFromObject($component, $data, $this->createMetadata($component));
    }

    private function createMetadata(object $component): ComponentMetadata
    {
        $container = new ContainerBuilder();
        $container->setParameter('ux.twig_component.component_defaults', []);
        $container->register('ux.twig_component.component_factory');
        $container->register('ux.twig_component.component_properties');
        $container->register('ux.twig_component.command.debug');
        $container->register('foo', $component::class)
            ->addTag('twig.component', ['key' => 'foo', 'template' => 'foo.html.twig']);

        new TwigComponentPass()->process($container);

        $config = $container->getDefinition('ux.twig_component.component_factory')->getArgument(4);

        return new ComponentMetadata($config['foo']);
    }

    private function createFactoryWithAccessor(?PropertyAccessorInterface $accessor = null): ComponentFactory
    {
        return new ComponentFactory(
            $this->createStub(ComponentTemplateFinderInterface::class),
            $this->createStub(ContainerInterface::class),
            $accessor ?? new PropertyAccessor(),
            new EventDispatcher(),
            [],
            [],
            new Environment(new ArrayLoader()),
        );
    }
}
