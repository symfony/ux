<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

// @php-cs-fixer-ignore fully_qualified_strict_types Due to https://github.com/symfony/ux/pull/2768#issuecomment-2905091761

namespace Symfony\UX\LiveComponent\Tests\Integration;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\PropertyAccess\PropertyAccessorInterface;
use Symfony\Component\PropertyAccess\PropertyPath;
use Symfony\Component\PropertyAccess\PropertyPathInterface;
use Symfony\Component\Uid\Ulid;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Uid\UuidV4;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\Exception\HydrationException;
use Symfony\UX\LiveComponent\LiveComponentHydrator;
use Symfony\UX\LiveComponent\Metadata\LiveComponentMetadata;
use Symfony\UX\LiveComponent\Metadata\LiveComponentMetadataFactory;
use Symfony\UX\LiveComponent\Tests\Fixtures\Component\Component2;
use Symfony\UX\LiveComponent\Tests\Fixtures\Component\Component3;
use Symfony\UX\LiveComponent\Tests\Fixtures\Dto\Address;
use Symfony\UX\LiveComponent\Tests\Fixtures\Dto\BlogPostWithSerializationContext;
use Symfony\UX\LiveComponent\Tests\Fixtures\Dto\CustomerDetails;
use Symfony\UX\LiveComponent\Tests\Fixtures\Dto\DummyUsingPhpDoc;
use Symfony\UX\LiveComponent\Tests\Fixtures\Dto\Embeddable2;
use Symfony\UX\LiveComponent\Tests\Fixtures\Dto\HoldsArrayOfDtos;
use Symfony\UX\LiveComponent\Tests\Fixtures\Dto\HoldsArrayOfEntities;
use Symfony\UX\LiveComponent\Tests\Fixtures\Dto\Money;
use Symfony\UX\LiveComponent\Tests\Fixtures\Dto\ParentDTO;
use Symfony\UX\LiveComponent\Tests\Fixtures\Dto\ProductLine;
use Symfony\UX\LiveComponent\Tests\Fixtures\Dto\SimpleDto;
use Symfony\UX\LiveComponent\Tests\Fixtures\Dto\SimpleDtoInterface;
use Symfony\UX\LiveComponent\Tests\Fixtures\Dto\Temperature;
use Symfony\UX\LiveComponent\Tests\Fixtures\Entity\CategoryFixtureEntity;
use Symfony\UX\LiveComponent\Tests\Fixtures\Entity\Embeddable1;
use Symfony\UX\LiveComponent\Tests\Fixtures\Entity\Entity1;
use Symfony\UX\LiveComponent\Tests\Fixtures\Entity\Entity2;
use Symfony\UX\LiveComponent\Tests\Fixtures\Entity\ProductFixtureEntity;
use Symfony\UX\LiveComponent\Tests\Fixtures\Entity\User;
use Symfony\UX\LiveComponent\Tests\Fixtures\Entity\UuidIdEntity;
use Symfony\UX\LiveComponent\Tests\Fixtures\Enum\ColorEnum;
use Symfony\UX\LiveComponent\Tests\Fixtures\Enum\EmptyStringEnum;
use Symfony\UX\LiveComponent\Tests\Fixtures\Enum\IntEnum;
use Symfony\UX\LiveComponent\Tests\Fixtures\Enum\StringEnum;
use Symfony\UX\LiveComponent\Tests\Fixtures\Enum\ZeroIntEnum;
use Symfony\UX\LiveComponent\Tests\Fixtures\Factory\ProductFixtureEntityFactory;
use Symfony\UX\LiveComponent\Tests\LiveComponentTestHelper;
use Symfony\UX\TwigComponent\ComponentAttributes;
use Symfony\UX\TwigComponent\ComponentMetadata;
use Twig\Environment;
use Twig\Extra\Html\HtmlAttr\MergeableInterface;
use Twig\Runtime\EscaperRuntime;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

use function Zenstruck\Foundry\object;
use function Zenstruck\Foundry\Persistence\delete;
use function Zenstruck\Foundry\Persistence\persist;

/**
 * @author Kevin Bond <kevinbond@gmail.com>
 */
final class LiveComponentHydratorTest extends KernelTestCase
{
    use Factories;
    use LiveComponentTestHelper;
    use ResetDatabase;

    private function executeHydrationTestCase(callable $testFactory, ?int $minPhpVersion = null): void
    {
        if (null !== $minPhpVersion && $minPhpVersion > \PHP_VERSION_ID) {
            $this->markTestSkipped(\sprintf('Test requires PHP version %s or higher.', $minPhpVersion));
        }

        // lazily persist the test case so each case can prep its data with an isolated container
        $testBuilder = $testFactory();
        if (!$testBuilder instanceof HydrationTest) {
            throw new \InvalidArgumentException('Test case callable must return a HydrationTest instance.');
        }

        $metadataFactory = self::getContainer()->get('ux.live_component.metadata_factory');
        \assert($metadataFactory instanceof LiveComponentMetadataFactory);
        $testCase = $testBuilder->getTest($metadataFactory);

        $twig = self::getContainer()->get('twig');
        \assert($twig instanceof Environment);

        // keep a copy of the original, empty component object for hydration later
        $originalComponentWithData = clone $testCase->component;
        $componentAfterHydration = clone $testCase->component;
        $hydratedComponent2 = clone $testCase->component;

        $liveMetadata = $testCase->liveMetadata;
        $this->factory()->mountFromObject(
            $originalComponentWithData,
            $testCase->inputProps,
            $liveMetadata->getComponentMetadata()
        );

        $dehydratedProps = $this->hydrator()->dehydrate(
            $originalComponentWithData,
            new ComponentAttributes([], $twig->getRuntime(EscaperRuntime::class)), // not worried about testing these here
            $liveMetadata,
        );

        // this is empty, so won't be here
        $this->assertArrayNotHasKey('@attributes', $dehydratedProps->getProps());

        if (null !== $testCase->expectedDehydratedProps) {
            $expectedDehydratedProps = $testCase->expectedDehydratedProps;
            // add checksum and expiry to make comparison happy
            $expectedDehydratedProps['@expires'] = $dehydratedProps->getProps()['@expires'];
            $expectedDehydratedProps['@checksum'] = $dehydratedProps->getProps()['@checksum'];
            $this->assertEquals($expectedDehydratedProps, $dehydratedProps->getProps(), 'Dehydrated props do not match expected.');
        }

        if ($testCase->expectHydrationException) {
            $this->expectException($testCase->expectHydrationException);
            if ($testCase->expectHydrationExceptionMessage) {
                $this->expectExceptionMessageMatches($testCase->expectHydrationExceptionMessage);
            }
        }

        if ($testCase->beforeHydrationCallable) {
            ($testCase->beforeHydrationCallable)();
        }

        $originalPropsToSend = $testCase->changedOriginalProps ?? $dehydratedProps->getProps();
        // mimic sending over the wire, which can subtle change php types
        $originalPropsToSend = json_decode(json_encode($originalPropsToSend), true);

        $this->hydrator()->hydrate(
            $componentAfterHydration,
            $originalPropsToSend,
            $testCase->updatedProps,
            $liveMetadata
        );

        if (null !== $testCase->assertObjectAfterHydrationCallable) {
            ($testCase->assertObjectAfterHydrationCallable)($componentAfterHydration);
        }

        $dehydratedProps2 = $this->hydrator()->dehydrate(
            $componentAfterHydration,
            new ComponentAttributes([], $twig->getRuntime(EscaperRuntime::class)),
            $liveMetadata,
        );
        $this->hydrator()->hydrate(
            $hydratedComponent2,
            $dehydratedProps2->getProps(),
            [],
            $liveMetadata
        );
        $this->assertEquals($componentAfterHydration, $hydratedComponent2, 'After another round of (de)hydration, things still match');
    }

    #[Group('transient-on-windows')]
    #[DataProvider('provideDehydrationHydrationTests')]
    public function testCanDehydrateAndHydrateComponentWithTestCases(callable $testFactory, ?int $minPhpVersion = null): void
    {
        $this->executeHydrationTestCase($testFactory, $minPhpVersion);
    }

    public static function provideDehydrationHydrationTests(): iterable
    {
        yield 'onUpdated: exception if method not exists' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: true, onUpdated: 'onFirstNameUpdated')]
                public string $firstName;
            })
                ->mountWith(['firstName' => 'Ryan'])
                ->userUpdatesProps(['firstName' => 'Victor'])
                ->expectsExceptionDuringHydration(\Exception::class, '/onFirstNameUpdated\(\)" specified as LiveProp "onUpdated" hook does not exist/');
        }];

        yield 'onUpdated: with scalar value' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: true, onUpdated: 'onFirstNameUpdated')]
                public string $firstName;

                public function onFirstNameUpdated($oldValue): void
                {
                    if ('Victor' === $this->firstName) {
                        $this->firstName = 'Revert to '.$oldValue;
                    }
                }
            })
                ->mountWith(['firstName' => 'Ryan'])
                ->userUpdatesProps(['firstName' => 'Victor'])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame('Revert to Ryan', $object->firstName);
                });
        }];

        yield 'onUpdated: set to an array' => [static function () {
            $product = persist(ProductFixtureEntity::class, [
                'name' => 'Chicken',
            ]);

            return HydrationTest::create(new class {
                #[LiveProp(writable: ['name'], onUpdated: ['name' => 'onNameUpdated'])]
                public ProductFixtureEntity $product;

                public function onNameUpdated($oldValue): void
                {
                    if ('Rabbit' === $this->product->name) {
                        $this->product->name = 'Revert to '.$oldValue;
                    }
                }
            })
                ->mountWith(['product' => $product])
                ->userUpdatesProps(['product.name' => 'Rabbit'])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame('Revert to Chicken', $object->product->name);
                });
        }];

        yield 'onUpdated: with IDENTITY' => [static function () {
            $entityOriginal = persist(Entity1::class);
            $entityNext = persist(Entity1::class);
            \assert($entityOriginal instanceof Entity1);
            \assert($entityNext instanceof Entity1);

            return HydrationTest::create(new class {
                #[LiveProp(writable: [LiveProp::IDENTITY], onUpdated: [LiveProp::IDENTITY => 'onEntireEntityUpdated'])]
                public Entity1 $entity1;

                public function onEntireEntityUpdated($oldValue): void
                {
                    // Sanity check
                    if ($this->entity1 === $oldValue) {
                        throw new \Exception('Old value is the same entity?!');
                    }
                    if (2 === $this->entity1->id) {
                        // Revert the value
                        $this->entity1 = $oldValue;
                    }
                }
            })
                ->mountWith(['entity1' => $entityOriginal])
                ->userUpdatesProps(['entity1' => $entityNext->id])
                ->assertObjectAfterHydration(static function (object $object) use ($entityOriginal) {
                    self::assertSame(
                        $entityOriginal->id,
                        $object->entity1->id
                    );
                });
        }];

        yield 'string: (de)hydrates correctly' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp]
                public string $firstName;
            })
                ->mountWith(['firstName' => 'Ryan'])
                ->assertDehydratesTo(['firstName' => 'Ryan'])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame('Ryan', $object->firstName);
                });
        }];

        yield 'string: changing non-writable causes checksum fail' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp]
                public string $firstName;
            })
                ->mountWith(['firstName' => 'Ryan'])
                ->assertDehydratesTo(['firstName' => 'Ryan'])
                ->userChangesOriginalPropsTo(['firstName' => 'Kevin'])
                ->expectsExceptionDuringHydration(BadRequestHttpException::class, '/checksum/i');
        }];

        yield 'string: changing writable field works' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: true)]
                public string $firstName;
            })
                ->mountWith(['firstName' => 'Ryan'])
                ->assertDehydratesTo(['firstName' => 'Ryan'])
                ->userUpdatesProps(['firstName' => 'Kevin'])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame('Kevin', $object->firstName);
                })
            ;
        }];

        yield 'float: precision change to the frontend works ok' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: true)]
                public float $price;
            })
                // when the 123.00 float/double is json encoded, it becomes the
                // integer 123. If not handled correctly, this can cause a checksum
                // failure: the checksum is originally calculated with the float
                // 123.00, but then when the props are sent back to the server,
                // the float is converted to an integer 123, which causes the checksum
                // to fail.
                ->mountWith(['price' => 123.00])
                ->assertDehydratesTo(['price' => 123.00])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame(123.00, $object->price);
                })
            ;
        }];

        yield 'DateTime: (de)hydrates correctly' => [static function () {
            $date = new \DateTime('2023-03-05 9:23', new \DateTimeZone('America/New_York'));

            return HydrationTest::create(new class {
                #[LiveProp]
                public \DateTime $createdAt;
            })
                ->mountWith(['createdAt' => $date])
                ->assertDehydratesTo(['createdAt' => '2023-03-05T09:23:00-05:00'])
                ->assertObjectAfterHydration(static function (object $object) use ($date) {
                    self::assertSame(
                        $date->format('U'),
                        $object->createdAt->format('U')
                    );
                })
            ;
        }];

        yield 'Persisted entity: (de)hydration works correctly to/from id' => [static function () {
            $entity1 = persist(Entity1::class);
            \assert($entity1 instanceof Entity1);

            return HydrationTest::create(new class {
                #[LiveProp]
                public Entity1 $entity1;
            })
                ->mountWith(['entity1' => $entity1])
                ->assertDehydratesTo(['entity1' => $entity1->id])
                ->assertObjectAfterHydration(static function (object $object) use ($entity1) {
                    self::assertSame(
                        $entity1->id,
                        $object->entity1->id
                    );
                })
            ;
        }];

        yield 'Persisted entity: (de)hydration works correctly to/from id, when the entity implements an interface' => [static function () {
            $user = persist(User::class, [
                'username' => 'Fabien',
            ]);
            \assert($user instanceof User);

            return HydrationTest::create(new class {
                #[LiveProp]
                public User $user;
            })
                ->mountWith(['user' => $user])
                ->assertDehydratesTo(['user' => $user->id])
                ->assertObjectAfterHydration(static function (object $object) use ($user) {
                    self::assertSame(
                        $user->id,
                        $object->user->id
                    );
                })
            ;
        }];

        yield 'Persisted entity: writable CAN be changed via id' => [static function () {
            $entityOriginal = persist(Entity1::class);
            $entityNext = persist(Entity1::class);
            \assert($entityOriginal instanceof Entity1);
            \assert($entityNext instanceof Entity1);

            return HydrationTest::create(new class {
                #[LiveProp(writable: true)]
                public Entity1 $entity1;
            })
                ->mountWith(['entity1' => $entityOriginal])
                ->userUpdatesProps(['entity1' => $entityNext->id])
                ->assertObjectAfterHydration(static function (object $object) use ($entityNext) {
                    self::assertSame(
                        $entityNext->id,
                        $object->entity1->id
                    );
                })
            ;
        }];

        yield 'Persisted entity: writable is NOT changed via a list of ids' => [static function () {
            $entityOriginal = persist(Entity1::class);
            $entityNext = persist(Entity1::class);
            \assert($entityOriginal instanceof Entity1);
            \assert($entityNext instanceof Entity1);

            return HydrationTest::create(new class {
                #[LiveProp(writable: true)]
                public Entity1 $entity1;
            })
                ->mountWith(['entity1' => $entityOriginal])
                ->userUpdatesProps(['entity1' => ['id' => [$entityNext->id, $entityOriginal->id]]])
                ->assertObjectAfterHydration(static function (object $object) use ($entityOriginal) {
                    self::assertSame(
                        $entityOriginal->id,
                        $object->entity1->id
                    );
                })
            ;
        }];

        yield 'Persisted entity: writable (via IDENTITY constant) CAN be changed via id' => [static function () {
            $entityOriginal = persist(Entity1::class);
            $entityNext = persist(Entity1::class);
            \assert($entityOriginal instanceof Entity1);
            \assert($entityNext instanceof Entity1);

            return HydrationTest::create(new class {
                #[LiveProp(writable: [LiveProp::IDENTITY])]
                public Entity1 $entity1;
            })
                ->mountWith(['entity1' => $entityOriginal])
                ->userUpdatesProps(['entity1' => $entityNext->id])
                ->assertObjectAfterHydration(static function (object $object) use ($entityNext) {
                    self::assertSame(
                        $entityNext->id,
                        $object->entity1->id
                    );
                })
            ;
        }];

        yield 'Persisted entity: non-writable identity but with writable paths updates correctly' => [static function () {
            $product = persist(ProductFixtureEntity::class, [
                'name' => 'Rubber Chicken',
            ]);

            return HydrationTest::create(new class {
                #[LiveProp(writable: ['name'])]
                public ProductFixtureEntity $product;
            })
                ->mountWith(['product' => $product])
                ->assertDehydratesTo([
                    'product' => $product->id,
                    'product.name' => $product->name,
                ])
                ->userUpdatesProps([
                    'product.name' => 'real chicken',
                ])
                ->assertObjectAfterHydration(static function (object $object) use ($product) {
                    self::assertSame(
                        $product->id,
                        $object->product->id
                    );
                    self::assertSame(
                        'real chicken',
                        $object->product->name
                    );
                })
            ;
        }];

        yield 'Persisted entity: deleting entity between dehydration and hydration sets it to null' => [static function () {
            $product = ProductFixtureEntityFactory::createOne();

            return HydrationTest::create(new class {
                // test that event the writable path doesn't cause problems
                #[LiveProp(writable: ['name'])]
                public ?ProductFixtureEntity $product;
            })
                ->mountWith(['product' => $product])
                ->beforeHydration(static function () use ($product) {
                    delete($product);
                })
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertNull(
                        $object->product
                    );
                })
            ;
        }];

        yield 'Persisted entity: using serializer, with custom_normalizer and embeddable (de)hydrates correctly' => [static function () {
            $entity2 = persist(Entity2::class, ['embedded1' => new Embeddable1('bar'), 'embedded2' => new Embeddable2('baz')]);

            return HydrationTest::create(new class {
                #[LiveProp(useSerializerForHydration: true)]
                public Entity2 $entity2;
            })
                ->mountWith(['entity2' => $entity2])
                ->assertDehydratesTo([
                    // Entity2 has a custom normalizer
                    'entity2' => 'entity2:'.$entity2->id,
                ])
                ->assertObjectAfterHydration(static function (object $object) use ($entity2) {
                    self::assertSame($entity2->id, $object->entity2->id);
                    self::assertSame('bar', $object->entity2->embedded1->name);
                    self::assertSame('baz', $object->entity2->embedded2->name);
                })
            ;
        }];

        yield 'Non-Persisted entity: non-writable (de)hydrates correctly' => [static function () {
            $product = new ProductFixtureEntity();
            // set props: but these will be lost
            $product->name = 'original name';
            $product->price = 333;

            return HydrationTest::create(new class {
                // make a path writable, just to be tricky
                #[LiveProp(writable: ['price'])]
                public ProductFixtureEntity $product;
            })
                ->mountWith(['product' => $product])
                ->assertDehydratesTo([
                    'product' => [],
                    'product.price' => 333,
                ])
                ->userUpdatesProps([
                    'product.price' => 1000,
                ])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertNull($object->product->id);
                    // set value is lost: we simply reinstantiate the entity
                    self::assertSame('', $object->product->name);
                    // from the writable path sent by the user
                    self::assertSame(1000, $object->product->price);
                })
            ;
        }];

        yield 'Index array: (de)hydrates correctly' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp]
                public array $foods = [];
            })
                ->mountWith(['foods' => ['banana', 'popcorn']])
                ->assertDehydratesTo(['foods' => ['banana', 'popcorn']])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame(
                        ['banana', 'popcorn'],
                        $object->foods
                    );
                })
            ;
        }];

        yield 'Index array: writable allows all keys to change' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: true)]
                public array $foods = [];
            })
                ->mountWith(['foods' => ['banana', 'popcorn']])
                ->userUpdatesProps([
                    'foods' => ['apple', 'chips'],
                ])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame(
                        ['apple', 'chips'],
                        $object->foods
                    );
                })
            ;
        }];

        yield 'Associative array: (de)hyrates correctly' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp]
                public array $options = [];
            })
                ->mountWith(['options' => [
                    'show' => 'Arrested development',
                    'character' => 'Michael Bluth',
                    'quote' => 'I\'ve made a huge mistake',
                ]])
                ->assertDehydratesTo(['options' => [
                    'show' => 'Arrested development',
                    'character' => 'Michael Bluth',
                    'quote' => 'I\'ve made a huge mistake',
                ]])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame(
                        [
                            'show' => 'Arrested development',
                            'character' => 'Michael Bluth',
                            'quote' => 'I\'ve made a huge mistake',
                        ],
                        $object->options
                    );
                });
        }];

        yield 'Associative array: fully writable allows anything to change' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: true)]
                public array $options = [];
            })
                ->mountWith(['options' => [
                    'show' => 'Arrested development',
                    'character' => 'Michael Bluth',
                ]])
                ->assertDehydratesTo(['options' => [
                    'show' => 'Arrested development',
                    'character' => 'Michael Bluth',
                ]])
                ->userUpdatesProps(['options' => [
                    'show' => 'Simpsons',
                    'quote' => 'I didn\'t do it',
                ]])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame(
                        [
                            'show' => 'Simpsons',
                            'quote' => 'I didn\'t do it',
                        ],
                        $object->options
                    );
                });
        }];

        yield 'Associative array: fully writable allows partial changes' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: true)]
                public array $options = [];
            })
                ->mountWith(['options' => [
                    'show' => 'Arrested development',
                    'character' => 'Michael Bluth',
                ]])
                ->userUpdatesProps([
                    // instead of replacing the entire array, you can change
                    // just one key on the array, since it's fully writable
                    'options.character' => 'Buster Bluth',
                ])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame(
                        [
                            'show' => 'Arrested development',
                            'character' => 'Buster Bluth',
                        ],
                        $object->options
                    );
                });
        }];

        yield 'Associative array: fully writable ignores the paths that go through a scalar' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: true)]
                public array $options = [];
            })
                ->mountWith(['options' => [
                    'show' => 'Arrested development',
                    'characters' => ['main' => 'Michael Bluth'],
                ]])
                ->userUpdatesProps([
                    'options.show.title' => 'Simpsons',
                    'options.show.title.original' => 'Simpsons',
                    'options.characters.main' => 'Buster Bluth',
                ])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame(
                        [
                            'show' => 'Arrested development',
                            'characters' => ['main' => 'Buster Bluth'],
                        ],
                        $object->options
                    );
                });
        }];

        yield 'Associative array: fully writable allows deep partial changes' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: true, fieldName: 'invoice')]
                public array $formData = [];
            })
                ->mountWith(['formData' => [
                    'number' => '123',
                    'lineItems' => [
                        ['name' => 'item1', 'quantity' => 4, 'price' => 100],
                        ['name' => 'item2', 'quantity' => 2, 'price' => 200],
                        ['name' => 'item3', 'quantity' => 1, 'price' => 1000],
                    ],
                ]])
                ->assertDehydratesTo(['invoice' => [
                    'number' => '123',
                    'lineItems' => [
                        ['name' => 'item1', 'quantity' => 4, 'price' => 100],
                        ['name' => 'item2', 'quantity' => 2, 'price' => 200],
                        ['name' => 'item3', 'quantity' => 1, 'price' => 1000],
                    ],
                ]])
                ->userUpdatesProps([
                    // invoice is used as the field name
                    'invoice.lineItems.0.quantity' => 5,
                    'invoice.lineItems.1.price' => 300,
                    'invoice.number' => '456',
                    // tricky: overriding the entire array
                    'invoice.lineItems.2' => ['name' => 'item3_updated', 'quantity' => 2, 'price' => 2000],
                ])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame([
                        'number' => '456',
                        'lineItems' => [
                            ['name' => 'item1', 'quantity' => 5, 'price' => 100],
                            ['name' => 'item2', 'quantity' => 2, 'price' => 300],
                            ['name' => 'item3_updated', 'quantity' => 2, 'price' => 2000],
                        ]],
                        $object->formData
                    );
                });
        }];

        yield 'Associative array: writable paths allow those to change' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: ['character'])]
                public array $options = [];
            })
                ->mountWith(['options' => [
                    'show' => 'Arrested development',
                    'character' => 'Michael Bluth',
                ]])
                ->assertDehydratesTo([
                    'options' => [
                        'show' => 'Arrested development',
                        'character' => 'Michael Bluth',
                    ],
                    'options.character' => 'Michael Bluth',
                ])
                ->userUpdatesProps([
                    'options.character' => 'George Michael Bluth',
                ])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame(
                        [
                            'show' => 'Arrested development',
                            'character' => 'George Michael Bluth',
                        ],
                        $object->options
                    );
                });
        }];

        yield 'Associative array: writable paths do not allow OTHER keys to change' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: ['character'])]
                public array $options = [];
            })
                ->mountWith(['options' => [
                    'show' => 'Arrested development',
                    'character' => 'Michael Bluth',
                ]])
                ->assertDehydratesTo([
                    'options' => [
                        'show' => 'Arrested development',
                        'character' => 'Michael Bluth',
                    ],
                    'options.character' => 'Michael Bluth',
                ])
                ->userChangesOriginalPropsTo(['options' => [
                    'show' => 'Simpsons',
                    'character' => 'Michael Bluth',
                ]])
                ->expectsExceptionDuringHydration(BadRequestHttpException::class, '/checksum/i');
        }];

        yield 'Associative array: support for multiple levels of writable path' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: ['details.key1'])]
                public array $stuff = [];
            })
                ->mountWith(['stuff' => ['details' => [
                    'key1' => 'bar',
                    'key2' => 'baz',
                ]]])
                ->assertDehydratesTo([
                    'stuff' => ['details' => [
                        'key1' => 'bar',
                        'key2' => 'baz',
                    ]],
                    'stuff.details.key1' => 'bar',
                ])
                ->userUpdatesProps(['stuff.details.key1' => 'changed key1'])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame(['details' => [
                        'key1' => 'changed key1',
                        'key2' => 'baz',
                    ]], $object->stuff);
                })
            ;
        }];

        yield 'Associative array: a writable path can itself be an array' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: ['details'])]
                public array $stuff = [];
            })
                ->mountWith(['stuff' => ['details' => [
                    'key1' => 'bar',
                    'key2' => 'baz',
                ]]])
                ->assertDehydratesTo([
                    'stuff' => ['details' => [
                        'key1' => 'bar',
                        'key2' => 'baz',
                    ]],
                    'stuff.details' => ['key1' => 'bar', 'key2' => 'baz'],
                ])
                ->userUpdatesProps([
                    'stuff.details' => ['key1' => 'changed key1', 'new_key' => 'new value'],
                ])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame(['details' => [
                        'key1' => 'changed key1',
                        'new_key' => 'new value',
                    ]], $object->stuff);
                })
            ;
        }];

        yield 'Empty array: (de)hydrates correctly' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp]
                public array $foods = [];
            })
                ->mountWith([])
                ->assertDehydratesTo(['foods' => []])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame(
                        [],
                        $object->foods
                    );
                })
            ;
        }];

        yield 'Array with objects: (de)hydrates correctly' => [static function () {
            $prod1 = persist(ProductFixtureEntity::class, ['name' => 'item1']);
            $prod2 = new ProductFixtureEntity();
            $prod3 = persist(ProductFixtureEntity::class, ['name' => 'item3']);

            return HydrationTest::create(new DummyObjectWithObjects())
                ->mountWith(['products' => [$prod1, $prod2, $prod3]])
                ->assertDehydratesTo([
                    'products' => [$prod1->id, [], $prod3->id],
                ])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame(
                        'item1',
                        $object->products[0]->name
                    );
                    // the non-persisted one is simply reinstantiated
                    self::assertInstanceOf(
                        ProductFixtureEntity::class,
                        $object->products[1],
                    );
                    self::assertNull($object->products[1]->id);
                    self::assertSame(
                        'item3',
                        $object->products[2]->name
                    );
                })
            ;
        }];

        yield 'Array with objects: (de)hydrates entities with a Uuid identifier' => [static function () {
            $entity1 = persist(UuidIdEntity::class);
            $entity2 = persist(UuidIdEntity::class);

            return HydrationTest::create(new class {
                /**
                 * @var UuidIdEntity[]
                 */
                #[LiveProp]
                public array $entities = [];
            })
                ->mountWith(['entities' => [$entity1, $entity2]])
                ->assertDehydratesTo([
                    'entities' => [$entity1->id->toRfc4122(), $entity2->id->toRfc4122()],
                ])
                ->assertObjectAfterHydration(static function (object $object) use ($entity1, $entity2) {
                    self::assertSame($entity1, $object->entities[0]);
                    self::assertSame($entity2, $object->entities[1]);
                })
            ;
        }];

        yield 'Enum: null remains null' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp]
                public ?IntEnum $int = null;

                #[LiveProp]
                public ?StringEnum $string = null;
            })
                ->mountWith([])
                ->assertDehydratesTo(['int' => null, 'string' => null])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertNull($object->int);
                    self::assertNull($object->string);
                })
            ;
        }];

        yield 'Enum: (de)hydrates correctly' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp]
                public ?IntEnum $int = null;

                #[LiveProp]
                public ?StringEnum $string = null;
            })
                ->mountWith(['int' => IntEnum::HIGH, 'string' => StringEnum::ACTIVE])
                ->assertDehydratesTo(['int' => 10, 'string' => 'active'])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertInstanceOf(IntEnum::class, $object->int);
                    self::assertSame(10, $object->int->value);
                    self::assertInstanceOf(StringEnum::class, $object->string);
                    self::assertSame('active', $object->string->value);
                })
            ;
        }];

        yield 'Enum: writable enums can be changed' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: true)]
                public ?IntEnum $int = null;
            })
                ->mountWith(['int' => IntEnum::HIGH])
                ->userUpdatesProps(['int' => 1])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame(1, $object->int->value);
                })
            ;
        }];

        yield 'Enum: a non-scalar updated value is ignored gracefully (not a 500)' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: true)]
                public IntEnum $int = IntEnum::HIGH;
            })
                ->mountWith(['int' => IntEnum::HIGH])
                // a tampered payload sending an array instead of a scalar used to trigger
                // a TypeError (500) in BackedEnum::tryFrom() instead of being ignored
                ->userUpdatesProps(['int' => ['not-a-scalar']])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame(IntEnum::HIGH, $object->int);
                })
            ;
        }];

        yield 'Enum: null-like enum values are handled correctly' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: true)]
                public ?ZeroIntEnum $zeroInt = null;

                #[LiveProp(writable: true)]
                public ?ZeroIntEnum $zeroInt2 = null;

                #[LiveProp(writable: true)]
                public ?EmptyStringEnum $emptyString = null;
            })
                ->mountWith([])
                ->assertDehydratesTo([
                    'zeroInt' => null,
                    'zeroInt2' => null,
                    'emptyString' => null,
                ])
                ->userUpdatesProps([
                    'zeroInt' => 0,
                    'zeroInt2' => '0',
                    'emptyString' => '',
                ])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame(ZeroIntEnum::ZERO, $object->zeroInt);
                    self::assertSame(ZeroIntEnum::ZERO, $object->zeroInt2);
                    self::assertSame(EmptyStringEnum::EMPTY, $object->emptyString);
                })
            ;
        }];

        yield 'Enum: nullable enum with invalid value sets to null' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: true)]
                public ?IntEnum $int = null;
            })
                ->mountWith(['int' => IntEnum::HIGH])
                ->assertDehydratesTo(['int' => 10])
                ->userUpdatesProps(['int' => 99999])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertNull($object->int);
                })
            ;
        }];

        yield 'Object: (de)hydrates DTO correctly' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: true)]
                public ?Address $address = null;

                public function mount(): void
                {
                    $this->address = new Address();
                    $this->address->address = '1 rue du Bac';
                    $this->address->city = 'Paris';
                }
            })
                ->mountWith([])
                ->assertDehydratesTo([
                    'address' => [
                        'address' => '1 rue du Bac',
                        'city' => 'Paris',
                    ],
                ])
                ->userUpdatesProps(['address' => ['address' => '4 rue des lilas', 'city' => 'Asnieres']])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame($object->address->address, '4 rue des lilas');
                    self::assertSame($object->address->city, 'Asnieres');
                })
            ;
        }];

        yield 'Object: an unknown property in an updated object is ignored gracefully (not a 500)' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: true)]
                public ?Address $address = null;

                public function mount(): void
                {
                    $this->address = new Address();
                    $this->address->address = '1 rue du Bac';
                    $this->address->city = 'Paris';
                }
            })
                ->mountWith([])
                // a tampered payload sending an unknown property used to trigger a
                // ReflectionException (500) instead of being ignored
                ->userUpdatesProps(['address' => ['address' => '4 rue des lilas', 'unknownProperty' => 'x']])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame('1 rue du Bac', $object->address->address);
                    self::assertSame('Paris', $object->address->city);
                })
            ;
        }];

        yield 'Object: (de)hydrates correctly multidementional DTO' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: true)]
                public ?CustomerDetails $customerDetails = null;

                public function mount(): void
                {
                    $this->customerDetails = new CustomerDetails();
                    $this->customerDetails->lastName = 'Matheo';
                    $this->customerDetails->firstName = 'Daninos';
                    $this->customerDetails->address = new Address();
                    $this->customerDetails->address->address = '1 rue du Bac';
                    $this->customerDetails->address->city = 'Paris';
                }
            })
                ->mountWith([])
                ->assertDehydratesTo([
                    'customerDetails' => [
                        'lastName' => 'Matheo',
                        'firstName' => 'Daninos',
                        'address' => [
                            'address' => '1 rue du Bac',
                            'city' => 'Paris',
                        ],
                    ],
                ])
                ->userUpdatesProps(['customerDetails' => ['lastName' => 'Matheo', 'firstName' => 'Daninos', 'address' => ['address' => '3 rue du Bac', 'city' => 'Paris']]])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame($object->customerDetails->address->address, '3 rue du Bac');
                    self::assertSame($object->customerDetails->address->city, 'Paris');
                });
        }];

        yield 'Object: (de)hydrates correctly array of DTO' => [static function () {
            return HydrationTest::create(new class {
                /**
                 * @var Symfony\UX\LiveComponent\Tests\Fixtures\Dto\CustomerDetails[] $customerDetailsCollection
                 */
                #[LiveProp(writable: true)]
                public array $customerDetailsCollection = [];

                public function mount(): void
                {
                    $customerDetails = new CustomerDetails();
                    $customerDetails->lastName = 'Matheo';
                    $customerDetails->firstName = 'Daninos';
                    $customerDetails->address = new Address();
                    $customerDetails->address->address = '1 rue du Bac';
                    $customerDetails->address->city = 'Paris';

                    $this->customerDetailsCollection[] = $customerDetails;
                }
            })
                ->mountWith([])
                ->assertDehydratesTo([
                    'customerDetailsCollection' => [
                        [
                            'lastName' => 'Matheo',
                            'firstName' => 'Daninos',
                            'address' => [
                                'address' => '1 rue du Bac',
                                'city' => 'Paris',
                            ],
                        ],
                    ],
                ])
                ->userUpdatesProps(['customerDetailsCollection' => [['lastName' => 'Matheo', 'firstName' => 'Daninos', 'address' => ['address' => '3 rue du Bac', 'city' => 'Paris']]]])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame($object->customerDetailsCollection[0]->address->address, '3 rue du Bac');
                    self::assertSame($object->customerDetailsCollection[0]->address->city, 'Paris');
                });
        }];

        yield 'Array of DTOs: a null item (de)hydrates correctly' => [static function () {
            return HydrationTest::create(new class {
                /**
                 * @var Symfony\UX\LiveComponent\Tests\Fixtures\Dto\CustomerDetails[] $customerDetailsCollection
                 */
                #[LiveProp]
                public array $customerDetailsCollection = [];

                public function mount(): void
                {
                    $customerDetails = new CustomerDetails();
                    $customerDetails->lastName = 'Matheo';
                    $customerDetails->firstName = 'Daninos';
                    $customerDetails->address = new Address();
                    $customerDetails->address->address = '1 rue du Bac';
                    $customerDetails->address->city = 'Paris';

                    $this->customerDetailsCollection[] = $customerDetails;
                    // an item added by LiveCollectionTrait is null until
                    // its form entry has been filled in
                    $this->customerDetailsCollection[] = null;
                }
            })
                ->mountWith([])
                ->assertDehydratesTo([
                    'customerDetailsCollection' => [
                        [
                            'lastName' => 'Matheo',
                            'firstName' => 'Daninos',
                            'address' => [
                                'address' => '1 rue du Bac',
                                'city' => 'Paris',
                            ],
                        ],
                        null,
                    ],
                ])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertCount(2, $object->customerDetailsCollection);
                    self::assertInstanceOf(CustomerDetails::class, $object->customerDetailsCollection[0]);
                    self::assertNull($object->customerDetailsCollection[1]);
                });
        }];

        yield 'Array with DTOs: using serializer, fully writable allows anything to change' => [static function () {
            $address1 = object(Address::class, ['address' => '17 Arcadia Road', 'city' => 'London']);
            $address2 = object(Address::class, ['address' => '4 Privet Drive', 'city' => 'Little Whinging']);
            $address3 = object(Address::class, ['address' => '124 Conch St.', 'city' => 'Bikini Bottom']);
            $address4 = object(Address::class, ['address' => '32 Windsor Gardens', 'city' => 'London']);

            return HydrationTest::create(new class {
                /**
                 * @var \Symfony\UX\LiveComponent\Tests\Fixtures\Dto\Address[]
                 */
                #[LiveProp(writable: true, useSerializerForHydration: true)]
                public array $addresses = [];
            })
                ->mountWith(['addresses' => [$address1, $address2]])
                ->assertDehydratesTo(['addresses' => [
                    [
                        'address' => '17 Arcadia Road',
                        'c' => 'London',
                    ],
                    [
                        'address' => '4 Privet Drive',
                        'c' => 'Little Whinging',
                    ],
                ]])
                ->userUpdatesProps(['addresses' => [$address3, $address4]])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertEquals([
                        object(Address::class, ['address' => '124 Conch St.', 'city' => 'Bikini Bottom']),
                        object(Address::class, ['address' => '32 Windsor Gardens', 'city' => 'London']),
                    ], $object->addresses);
                });
        }];

        yield 'Array with DTOs: fully writable allows partial changes' => [static function () {
            $address1 = object(Address::class, ['address' => '1600 Pennsylvania Avenue', 'city' => 'Washington DC']);
            $address2 = object(Address::class, ['address' => '221 B Baker St', 'city' => 'Birmingham']);

            return HydrationTest::create(new class {
                /**
                 * @var \Symfony\UX\LiveComponent\Tests\Fixtures\Dto\Address[]
                 */
                #[LiveProp(writable: true)]
                public array $addresses = [];
            })
                ->mountWith(['addresses' => [$address1, $address2]])
                ->assertDehydratesTo(['addresses' => [
                    [
                        'address' => '1600 Pennsylvania Avenue',
                        'city' => 'Washington DC',
                    ],
                    [
                        'address' => '221 B Baker St',
                        'city' => 'Birmingham',
                    ],
                ]])
                ->userUpdatesProps(['addresses.1.city' => 'London'])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertEquals([
                        object(Address::class, ['address' => '1600 Pennsylvania Avenue', 'city' => 'Washington DC']),
                        object(Address::class, ['address' => '221 B Baker St', 'city' => 'London']),
                    ], $object->addresses);
                });
        }];

        yield 'Array with DTOs: using serializer, fully writable allows partial changes' => [static function () {
            $address1 = object(Address::class, ['address' => '1600 Pennsylvania Avenue', 'city' => 'Washington DC']);
            $address2 = object(Address::class, ['address' => '221 B Baker St', 'city' => 'Birmingham']);

            return HydrationTest::create(new class {
                /**
                 * @var \Symfony\UX\LiveComponent\Tests\Fixtures\Dto\Address[]
                 */
                #[LiveProp(writable: true, useSerializerForHydration: true)]
                public array $addresses = [];
            })
                ->mountWith(['addresses' => [$address1, $address2]])
                ->assertDehydratesTo(['addresses' => [
                    [
                        'address' => '1600 Pennsylvania Avenue',
                        'c' => 'Washington DC',
                    ],
                    [
                        'address' => '221 B Baker St',
                        'c' => 'Birmingham',
                    ],
                ]])
                ->userUpdatesProps(['addresses.1.city' => 'London'])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertEquals([
                        object(Address::class, ['address' => '1600 Pennsylvania Avenue', 'city' => 'Washington DC']),
                        object(Address::class, ['address' => '221 B Baker St', 'city' => 'London']),
                    ], $object->addresses);
                });
        }];

        yield 'Array with DTOs: fully writable allows deep partial changes' => [static function () {
            return HydrationTest::create(new class {
                /**
                 * @var \Symfony\UX\LiveComponent\Tests\Fixtures\Dto\HoldsArrayOfDtos[] $dtos
                 */
                #[LiveProp(writable: true)]
                public array $dtos = [];
            })
                ->mountWith(['dtos' => [
                    object(HoldsArrayOfDtos::class, ['addresses' => [
                        object(Address::class, ['address' => '742 Evergreen Terrace', 'city' => 'Boston']),
                        object(Address::class, ['address' => 'Apartment 5A, 129 West 81st Street', 'city' => 'New York']),
                        object(Address::class, ['address' => '52 Festive Road', 'city' => 'London']),
                    ]]),
                    object(HoldsArrayOfDtos::class, ['addresses' => [
                        object(Address::class, ['address' => '698 Sycamore Road', 'city' => 'San Pueblo']),
                        object(Address::class, ['address' => 'Madison Square Garden', 'city' => 'Chicago']),
                    ]]),
                ]])
                ->assertDehydratesTo(['dtos' => [
                    [
                        'addresses' => [
                            ['address' => '742 Evergreen Terrace', 'city' => 'Boston'],
                            ['address' => 'Apartment 5A, 129 West 81st Street', 'city' => 'New York'],
                            ['address' => '52 Festive Road', 'city' => 'London'],
                        ],
                    ],
                    [
                        'addresses' => [
                            ['address' => '698 Sycamore Road', 'city' => 'San Pueblo'],
                            ['address' => 'Madison Square Garden', 'city' => 'Chicago'],
                        ],
                    ],
                ]])
                ->userUpdatesProps([
                    'dtos.0.addresses.0.city' => 'Springfield',
                    'dtos.1.addresses.1.address' => '1060 West Addison Street',
                    'dtos.1.addresses.1' => object(Address::class, ['address' => '10 Downing Street', 'city' => 'London']),
                ])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertEquals(
                        [
                            object(HoldsArrayOfDtos::class, ['addresses' => [
                                object(Address::class, ['address' => '742 Evergreen Terrace', 'city' => 'Springfield']),
                                object(Address::class, ['address' => 'Apartment 5A, 129 West 81st Street', 'city' => 'New York']),
                                object(Address::class, ['address' => '52 Festive Road', 'city' => 'London']),
                            ]]),
                            object(HoldsArrayOfDtos::class, ['addresses' => [
                                object(Address::class, ['address' => '698 Sycamore Road', 'city' => 'San Pueblo']),
                                object(Address::class, ['address' => '10 Downing Street', 'city' => 'London']),
                            ]]),
                        ],
                        $object->dtos
                    );
                });
        }];

        yield 'Array with DTOs: using serializer, fully writable allows deep partial changes' => [static function () {
            return HydrationTest::create(new class {
                /**
                 * @var \Symfony\UX\LiveComponent\Tests\Fixtures\Dto\HoldsArrayOfDtos[] $dtos
                 */
                #[LiveProp(writable: true, useSerializerForHydration: true)]
                public array $dtos = [];
            })
                ->mountWith(['dtos' => [
                    object(HoldsArrayOfDtos::class, ['addresses' => [
                        object(Address::class, ['address' => '742 Evergreen Terrace', 'city' => 'Boston']),
                        object(Address::class, ['address' => 'Apartment 5A, 129 West 81st Street', 'city' => 'New York']),
                        object(Address::class, ['address' => '52 Festive Road', 'city' => 'London']),
                    ]]),
                    object(HoldsArrayOfDtos::class, ['addresses' => [
                        object(Address::class, ['address' => '698 Sycamore Road', 'city' => 'San Pueblo']),
                        object(Address::class, ['address' => 'Madison Square Garden', 'city' => 'Chicago']),
                    ]]),
                ]])
                ->assertDehydratesTo(['dtos' => [
                    [
                        'addresses' => [
                            ['address' => '742 Evergreen Terrace', 'c' => 'Boston'],
                            ['address' => 'Apartment 5A, 129 West 81st Street', 'c' => 'New York'],
                            ['address' => '52 Festive Road', 'c' => 'London'],
                        ],
                    ],
                    [
                        'addresses' => [
                            ['address' => '698 Sycamore Road', 'c' => 'San Pueblo'],
                            ['address' => 'Madison Square Garden', 'c' => 'Chicago'],
                        ],
                    ],
                ]])
                ->userUpdatesProps([
                    'dtos.0.addresses.0.city' => 'Springfield',
                    'dtos.1.addresses.1.address' => '1060 West Addison Street',
                    'dtos.1.addresses.1' => object(Address::class, ['address' => '10 Downing Street', 'city' => 'London']),
                ])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertEquals(
                        [
                            object(HoldsArrayOfDtos::class, ['addresses' => [
                                object(Address::class, ['address' => '742 Evergreen Terrace', 'city' => 'Springfield']),
                                object(Address::class, ['address' => 'Apartment 5A, 129 West 81st Street', 'city' => 'New York']),
                                object(Address::class, ['address' => '52 Festive Road', 'city' => 'London']),
                            ]]),
                            object(HoldsArrayOfDtos::class, ['addresses' => [
                                object(Address::class, ['address' => '698 Sycamore Road', 'city' => 'San Pueblo']),
                                object(Address::class, ['address' => '10 Downing Street', 'city' => 'London']),
                            ]]),
                        ],
                        $object->dtos
                    );
                });
        }];

        yield 'Array of entities: fully writable allows changing the entities' => [static function () {
            $product1 = persist(ProductFixtureEntity::class, ['name' => 'product1']);
            $product2 = persist(ProductFixtureEntity::class, ['name' => 'product2']);

            return HydrationTest::create(new class {
                /**
                 * @var ProductFixtureEntity[]
                 */
                #[LiveProp(writable: true)]
                public array $products = [];
            })
                ->mountWith(['products' => [$product1]])
                ->assertDehydratesTo(['products' => [$product1->id]])
                ->userUpdatesProps(['products' => [(string) $product2->id, (string) $product1->id]])
                ->assertObjectAfterHydration(static function (object $object) use ($product1, $product2) {
                    self::assertSame([$product2, $product1], $object->products);
                })
            ;
        }];

        yield 'Array of entities: fully writable does not allow changing the properties of the entities' => [static function () {
            $product = persist(ProductFixtureEntity::class, ['name' => 'original name']);

            return HydrationTest::create(new class {
                /**
                 * @var ProductFixtureEntity[]
                 */
                #[LiveProp(writable: true)]
                public array $products = [];
            })
                ->mountWith(['products' => [$product]])
                ->userUpdatesProps(['products' => [(string) $product->id], 'products.0.name' => 'changed name'])
                ->expectsExceptionDuringHydration(HydrationException::class, '/The model "products\.0\.name" was sent for update, but it is not writable/')
            ;
        }];

        yield 'Array of entities: fully writable does not allow changing the properties of the entities through a nullsafe index' => [static function () {
            $product = persist(ProductFixtureEntity::class, ['name' => 'original name']);

            return HydrationTest::create(new class {
                /**
                 * @var \Symfony\UX\LiveComponent\Tests\Fixtures\Entity\ProductFixtureEntity[]
                 */
                #[LiveProp(writable: true)]
                public array $products = [];
            })
                ->mountWith(['products' => [$product]])
                ->userUpdatesProps(['products' => [(string) $product->id], 'products.0?.name' => 'changed name'])
                ->expectsExceptionDuringHydration(HydrationException::class, '/The model "products\.0\?\.name" was sent for update, but it is not writable/')
            ;
        }];

        yield 'Array with DTOs: fully writable does not allow changing the properties of the entities they hold through a nullsafe index' => [static function () {
            $line = new ProductLine();
            $line->product = persist(ProductFixtureEntity::class, ['name' => 'original name']);
            $line->quantity = 1;

            return HydrationTest::create(new class {
                /**
                 * @var \Symfony\UX\LiveComponent\Tests\Fixtures\Dto\ProductLine[]
                 */
                #[LiveProp(writable: true)]
                public array $lines = [];
            })
                ->mountWith(['lines' => [$line]])
                ->userUpdatesProps(['lines.0?.product.name' => 'changed name'])
                ->expectsExceptionDuringHydration(HydrationException::class, '/The model "lines\.0\?\.product\.name" was sent for update, but it is not writable/')
            ;
        }];

        yield 'Array with DTOs: fully writable does not allow changing the properties of the entities they hold' => [static function () {
            $line = new ProductLine();
            $line->product = persist(ProductFixtureEntity::class, ['name' => 'original name']);
            $line->quantity = 1;

            return HydrationTest::create(new class {
                /**
                 * @var ProductLine[]
                 */
                #[LiveProp(writable: true)]
                public array $lines = [];
            })
                ->mountWith(['lines' => [$line]])
                ->assertDehydratesTo(['lines' => [['product' => $line->product->id, 'quantity' => 1]]])
                ->userUpdatesProps(['lines.0.quantity' => 2, 'lines.0.product.name' => 'changed name'])
                ->expectsExceptionDuringHydration(HydrationException::class, '/The model "lines\.0\.product\.name" was sent for update, but it is not writable/')
            ;
        }];

        yield 'Object: (de)hydrates nested objects with phpdoc typehints' => [function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: true)]
                public ?ParentDTO $parent = null;

                public function mount(): void
                {
                    $this->parent = new ParentDTO();
                    $this->parent->name = 'Mozart';
                }
            })
                ->mountWith([])
                ->assertDehydratesTo([
                    'parent' => [
                        'name' => 'Mozart',
                        'child' => null,
                    ],
                ])
                ->userUpdatesProps(['parent' => ['name' => 'Wolfgang', 'child' => ['age' => 2]]])
                ->assertObjectAfterHydration(function (object $object) {
                    self::assertSame($object->parent->name, 'Wolfgang');
                    self::assertSame($object->parent->child->age, 2);
                })
                ->userUpdatesProps(['parent' => ['name' => 'Wolfgang', 'child' => null]])
                ->assertObjectAfterHydration(function (object $object) {
                    self::assertNull($object->parent->child);
                });
        }];

        yield 'Object: using serializer, using custom normalizer (de)hydrates correctly' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(useSerializerForHydration: true)]
                public Money $money;
            })
                ->mountWith(['money' => new Money(500, 'CAD')])
                ->assertDehydratesTo([
                    'money' => '500|CAD',
                ])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame(500, $object->money->amount);
                    self::assertSame('CAD', $object->money->currency);
                })
            ;
        }];

        yield 'Object: using serializer dehydrates to array works correctly' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(useSerializerForHydration: true)]
                public Temperature $temperature;
            })
                ->mountWith(['temperature' => new Temperature(30, 'C')])
                ->assertDehydratesTo([
                    'temperature' => [
                        'degrees' => 30,
                        'uom' => 'C',
                    ],
                ])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame(30, $object->temperature->degrees);
                    self::assertSame('C', $object->temperature->uom);
                })
            ;
        }];

        yield 'Collection: using serializer (de)hydrates correctly' => [static function () {
            return HydrationTest::create(new class {
                /** @var \Symfony\UX\LiveComponent\Tests\Fixtures\Dto\Temperature[] */
                #[LiveProp(useSerializerForHydration: true)]
                public array $temperatures = [];

                /**
                 * @var string[]
                 */
                #[LiveProp(useSerializerForHydration: true)]
                public array $tags = [];
            })
                ->mountWith([
                    'temperatures' => [
                        new Temperature(10, 'C'),
                        new Temperature(20, 'C'),
                    ],
                    'tags' => ['foo', 'bar'],
                ])
                ->assertDehydratesTo([
                    'temperatures' => [
                        ['degrees' => 10, 'uom' => 'C'],
                        ['degrees' => 20, 'uom' => 'C'],
                    ],
                    'tags' => ['foo', 'bar'],
                ])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame(10, $object->temperatures[0]->degrees);
                    self::assertSame('C', $object->temperatures[0]->uom);
                    self::assertSame(20, $object->temperatures[1]->degrees);
                    self::assertSame('C', $object->temperatures[1]->uom);
                    self::assertSame(['foo', 'bar'], $object->tags);
                })
            ;
        }];

        yield 'Nullable collection: using serializer (de)hydrates correctly' => [static function () {
            return HydrationTest::create(new class {
                /** @var \Symfony\UX\LiveComponent\Tests\Fixtures\Dto\Temperature[]|null */
                #[LiveProp(useSerializerForHydration: true)]
                public ?array $temperatures = [];

                /**
                 * @var string[]|null
                 */
                #[LiveProp(useSerializerForHydration: true)]
                public ?array $tags = null;
            })
                ->mountWith([
                    'temperatures' => [
                        new Temperature(10, 'C'),
                    ],
                    'tags' => null,
                ])
                ->assertDehydratesTo([
                    'temperatures' => [
                        ['degrees' => 10, 'uom' => 'C'],
                    ],
                    'tags' => null,
                ])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame(10, $object->temperatures[0]->degrees);
                    self::assertSame('C', $object->temperatures[0]->uom);
                    self::assertNull($object->tags);
                })
            ;
        }];

        yield 'Updating non-writable path is rejected' => [static function () {
            $product = new ProductFixtureEntity();
            $product->name = 'original name';
            $product->price = 333;

            return HydrationTest::create(new class {
                #[LiveProp(writable: ['price'])]
                public ProductFixtureEntity $product;
            })
                ->mountWith(['product' => $product])
                ->userUpdatesProps([
                    'product.name' => 'will cause an explosion',
                ])
                ->expectsExceptionDuringHydration(HydrationException::class, '/The model "product\.name" was sent for update, but it is not writable\. Try adding "writable\: \[\'name\'\]" to the \$product property in/')
            ;
        }];

        yield 'Updating non-writable property is rejected' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp]
                public string $name;
            })
                ->mountWith(['name' => 'Ryan'])
                ->userUpdatesProps([
                    'name' => 'will cause an explosion',
                ])
                ->expectsExceptionDuringHydration(HydrationException::class, '/The model "name" was sent for update, but it is not writable\. Try adding "writable\: true" to the \$name property in/')
            ;
        }];

        yield 'Context: using serializer, pass (de)normalization context' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(serializationContext: ['groups' => 'foo'])]
                public string $name;

                #[LiveProp(useSerializerForHydration: true, serializationContext: ['groups' => 'foo'])]
                public \DateTimeInterface $createdAt;

                #[LiveProp(useSerializerForHydration: true, serializationContext: ['groups' => 'the_serialization_group'])]
                public BlogPostWithSerializationContext $blogPost;
            })
                ->mountWith([
                    'name' => 'Ryan',
                    'createdAt' => new \DateTime('2023-03-05 9:23', new \DateTimeZone('America/New_York')),
                    'blogPost' => new BlogPostWithSerializationContext('the_title', 'the_body', 2500),
                ])
                ->assertDehydratesTo([
                    'name' => 'Ryan',
                    'createdAt' => '2023-03-05T09:23:00-05:00',
                    'blogPost' => [
                        // price is not in the normalization groups
                        'title' => 'the_title',
                        'body' => 'the_body',
                    ],
                ])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame('Ryan', $object->name);
                    self::assertSame('2023-03-05 09:23:00', $object->createdAt->format('Y-m-d H:i:s'));
                    self::assertSame('the_title', $object->blogPost->title);
                    self::assertSame('the_body', $object->blogPost->body);
                    // price wasn't even sent, so it's null
                    self::assertSame(0, $object->blogPost->price);
                })
            ;
        }];

        yield 'Format-less date prop accepts RFC3339 round-trip' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: true)]
                public \DateTime $createdAt;

                public function __construct()
                {
                    $this->createdAt = new \DateTime();
                }
            })
                ->mountWith([
                    'createdAt' => new \DateTime('2024-04-05 10:00:00', new \DateTimeZone('UTC')),
                ])
                ->assertDehydratesTo([
                    'createdAt' => '2024-04-05T10:00:00+00:00',
                ])
                ->userUpdatesProps([
                    'createdAt' => '2025-06-15T14:30:00+00:00',
                ])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame('2025-06-15T14:30:00+00:00', $object->createdAt->format(\DateTimeInterface::RFC3339));
                })
            ;
        }];

        yield 'Format-less date prop rejects permissive relative date input' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: true)]
                public \DateTime $createdAt;

                public function __construct()
                {
                    $this->createdAt = new \DateTime('2024-04-05 10:00:00', new \DateTimeZone('UTC'));
                }
            })
                ->mountWith([
                    'createdAt' => new \DateTime('2024-04-05 10:00:00', new \DateTimeZone('UTC')),
                ])
                ->userUpdatesProps([
                    'createdAt' => '+10 years',
                ])
                ->expectsExceptionDuringHydration(BadRequestHttpException::class, '/invalid date data/i')
            ;
        }];

        yield 'Format-less date prop rejects "tomorrow" relative keyword' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: true)]
                public \DateTime $createdAt;

                public function __construct()
                {
                    $this->createdAt = new \DateTime('2024-04-05 10:00:00', new \DateTimeZone('UTC'));
                }
            })
                ->mountWith([
                    'createdAt' => new \DateTime('2024-04-05 10:00:00', new \DateTimeZone('UTC')),
                ])
                ->userUpdatesProps([
                    'createdAt' => 'tomorrow',
                ])
                ->expectsExceptionDuringHydration(BadRequestHttpException::class, '/invalid date data/i')
            ;
        }];

        yield 'Format-less date prop rejects overflown day' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: true)]
                public \DateTime $createdAt;

                public function __construct()
                {
                    $this->createdAt = new \DateTime('2024-04-05 10:00:00', new \DateTimeZone('UTC'));
                }
            })
                ->mountWith([
                    'createdAt' => new \DateTime('2024-04-05 10:00:00', new \DateTimeZone('UTC')),
                ])
                ->userUpdatesProps([
                    'createdAt' => '2026-02-31T12:00:00+00:00',
                ])
                ->expectsExceptionDuringHydration(BadRequestHttpException::class, '/invalid date data/i')
            ;
        }];

        yield 'Format-less date prop rejects overflown time' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: true)]
                public \DateTime $createdAt;

                public function __construct()
                {
                    $this->createdAt = new \DateTime('2024-04-05 10:00:00', new \DateTimeZone('UTC'));
                }
            })
                ->mountWith([
                    'createdAt' => new \DateTime('2024-04-05 10:00:00', new \DateTimeZone('UTC')),
                ])
                ->userUpdatesProps([
                    'createdAt' => '2026-01-01T25:61:00+00:00',
                ])
                ->expectsExceptionDuringHydration(BadRequestHttpException::class, '/invalid date data/i')
            ;
        }];

        yield 'Date prop with custom format rejects overflown day' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: true, format: 'Y-m-d')]
                public \DateTime $createdAt;

                public function __construct()
                {
                    $this->createdAt = new \DateTime('2024-04-05 10:00:00', new \DateTimeZone('UTC'));
                }
            })
                ->mountWith([
                    'createdAt' => new \DateTime('2024-04-05 10:00:00', new \DateTimeZone('UTC')),
                ])
                ->userUpdatesProps([
                    'createdAt' => '2026-02-31',
                ])
                ->expectsExceptionDuringHydration(BadRequestHttpException::class, '/invalid date data/i')
            ;
        }];

        yield 'Format-less DateTimeImmutable prop accepts RFC3339 round-trip' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: true)]
                public \DateTimeImmutable $createdAt;

                public function __construct()
                {
                    $this->createdAt = new \DateTimeImmutable();
                }
            })
                ->mountWith([
                    'createdAt' => new \DateTimeImmutable('2024-04-05 10:00:00', new \DateTimeZone('UTC')),
                ])
                ->assertDehydratesTo([
                    'createdAt' => '2024-04-05T10:00:00+00:00',
                ])
                ->userUpdatesProps([
                    'createdAt' => '2025-06-15T14:30:00+00:00',
                ])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertInstanceOf(\DateTimeImmutable::class, $object->createdAt);
                    self::assertSame('2025-06-15T14:30:00+00:00', $object->createdAt->format(\DateTimeInterface::RFC3339));
                })
            ;
        }];

        yield 'Format-less date prop preserves non-UTC offset on round-trip' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: true)]
                public \DateTime $createdAt;

                public function __construct()
                {
                    $this->createdAt = new \DateTime();
                }
            })
                ->mountWith([
                    'createdAt' => new \DateTime('2024-04-05 12:00:00', new \DateTimeZone('+02:00')),
                ])
                ->assertDehydratesTo([
                    'createdAt' => '2024-04-05T12:00:00+02:00',
                ])
                ->userUpdatesProps([
                    'createdAt' => '2025-06-15T09:30:00-05:00',
                ])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame('2025-06-15T09:30:00-05:00', $object->createdAt->format(\DateTimeInterface::RFC3339));
                })
            ;
        }];

        yield 'It is valid to dehydrate to a fully-writable array' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: true, hydrateWith: 'hydrateDate', dehydrateWith: 'dehydrateDate')]
                public \DateTime $createdAt;

                public function __construct()
                {
                    $this->createdAt = new \DateTime();
                }

                public function dehydrateDate()
                {
                    return [
                        'year' => $this->createdAt->format('Y'),
                        'month' => $this->createdAt->format('m'),
                        'day' => $this->createdAt->format('d'),
                    ];
                }

                public function hydrateDate($data)
                {
                    return \DateTime::createFromFormat(
                        '!Y-m-d',
                        \sprintf('%s-%s-%s', $data['year'], $data['month'], $data['day'])
                    );
                }
            })
                ->mountWith([
                    'createdAt' => new \DateTime('2023-03-05 9:23', new \DateTimeZone('America/New_York')),
                ])
                ->assertDehydratesTo([
                    'createdAt' => ['year' => 2023, 'month' => 3, 'day' => 5],
                ])
                ->userUpdatesProps([
                    'createdAt' => ['year' => 2024, 'month' => 4, 'day' => 5],
                ])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame('2024-04-05', $object->createdAt->format('Y-m-d'));
                })
            ;
        }];

        yield 'Use the format option to control the date format' => [static function () {
            return HydrationTest::create(
                new class {
                    #[LiveProp(writable: true, format: 'Y. m. d.')]
                    public \DateTime $createdAt;

                    public function __construct()
                    {
                        $this->createdAt = new \DateTime();
                    }
                })
                 ->mountWith([
                     'createdAt' => new \DateTime('2023-03-05 9:23', new \DateTimeZone('America/New_York')),
                 ])
                 ->assertDehydratesTo([
                     'createdAt' => '2023. 03. 05.',
                 ])
                 ->userUpdatesProps([
                     'createdAt' => '2024. 04. 06.',
                 ])
                 ->assertObjectAfterHydration(static function (object $object) {
                     self::assertSame('2024. 04. 06.', $object->createdAt->format('Y. m. d.'));
                 })
            ;
        }];

        yield 'Uses LiveProp modifiers on component dehydration' => [static function () {
            return HydrationTest::create(
                new class {
                    #[LiveProp(writable: true, modifier: 'modifySearchProp')]
                    public ?string $search = null;

                    #[LiveProp]
                    public ?string $fieldName = null;

                    #[LiveProp(writable: true, modifier: 'modifyDateProp')]
                    public ?\DateTimeImmutable $date = null;

                    #[LiveProp]
                    public string $dateFormat = 'Y-m-d';

                    public function modifySearchProp(LiveProp $prop): LiveProp
                    {
                        return $prop->withFieldName($this->fieldName);
                    }

                    public function modifyDateProp(LiveProp $prop): LiveProp
                    {
                        return $prop->withFormat($this->dateFormat);
                    }
                })
                ->mountWith([
                    'search' => 'foo',
                    'fieldName' => 'query',
                    'date' => null,
                    'dateFormat' => 'd/m/Y',
                ])
                ->assertDehydratesTo([
                    'query' => 'foo',
                    'fieldName' => 'query',
                    'date' => null,
                    'dateFormat' => 'd/m/Y',
                ])
                ->userUpdatesProps([
                    'query' => 'bar',
                    'date' => '25/02/2024',
                ])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertEquals('bar', $object->search);
                    self::assertEquals('2024-02-25', $object->date->format('Y-m-d'));
                })
            ;
        }];

        yield 'Uuid: (de)hydrates correctly' => [static function () {
            $uuid = new UuidV4('ffdb229c-13e6-4bc4-939e-c8e73958104c');

            return HydrationTest::create(new class {
                #[LiveProp]
                public Uuid $id;
            })
                ->mountWith(['id' => $uuid])
                ->assertDehydratesTo(['id' => 'ffdb229c-13e6-4bc4-939e-c8e73958104c'])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertEquals(new UuidV4('ffdb229c-13e6-4bc4-939e-c8e73958104c'), $object->id);
                })
            ;
        }];

        yield 'Ulid: (de)hydrates correctly' => [static function () {
            $uuid = new Ulid('01AN4Z07BY79KA1307SR9X4MV3');

            return HydrationTest::create(new class {
                #[LiveProp]
                public Ulid $id;
            })
                ->mountWith(['id' => $uuid])
                ->assertDehydratesTo(['id' => '01AN4Z07BY79KA1307SR9X4MV3'])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertEquals(new Ulid('01AN4Z07BY79KA1307SR9X4MV3'), $object->id);
                })
            ;
        }];

        yield 'Dehydrates correctly with phpdoc typehint' => [static function () {
            $input = new DummyUsingPhpDoc();
            $input->color = ColorEnum::Green;

            return HydrationTest::create(new class {
                #[LiveProp]
                public DummyUsingPhpDoc $input;
            })
                ->mountWith(['input' => $input])
                ->assertDehydratesTo(['input' => ['color' => 'green']])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertEquals(ColorEnum::Green, $object->input->color);
                })
            ;
        }];
    }

    public function testHydrationWithInvalidDate(): void
    {
        $this->expectException(BadRequestHttpException::class);
        $this->expectExceptionMessage('The model path "createdAt" was sent invalid date data "0" or in an invalid format. Make sure it\'s a valid date and it matches the expected format "Y. m. d.".');

        $this->executeHydrationTestCase(static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: true, format: 'Y. m. d.')]
                public \DateTime $createdAt;

                public function __construct()
                {
                    $this->createdAt = new \DateTime();
                }
            })
                ->mountWith([
                    'createdAt' => new \DateTime('2023-03-05 9:23', new \DateTimeZone('America/New_York')),
                ])
                ->assertDehydratesTo([
                    'createdAt' => '2023. 03. 05.',
                ])
                ->userUpdatesProps([
                    'createdAt' => '0', // <-- invalid date
                ])
            ;
        });
    }

    public function testHydrationResetsTheTimeMissingFromTheDateFormat(): void
    {
        $this->executeHydrationTestCase(static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: true, format: 'Y-m-d')]
                public \DateTimeImmutable $createdAt;

                public function __construct()
                {
                    $this->createdAt = new \DateTimeImmutable();
                }
            })
                ->mountWith([
                    'createdAt' => new \DateTimeImmutable('2023-03-05 09:23'),
                ])
                ->assertDehydratesTo([
                    'createdAt' => '2023-03-05',
                ])
                ->userUpdatesProps([
                    'createdAt' => '2024-04-06',
                ])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame('2024-04-06 00:00:00', $object->createdAt->format('Y-m-d H:i:s'));
                })
            ;
        });
    }

    public function testPassingArrayToWritablePropForHydrationIsNotAllowed(): void
    {
        $component = new class {
            #[LiveProp(writable: true)]
            public \DateTime $createdAt;

            public function __construct()
            {
                $this->createdAt = new \DateTime();
            }
        };

        $dehydratedProps = $this->hydrator()->dehydrate(
            $component,
            $this->createComponentAttributes(),
            $this->createLiveMetadata($component)
        );

        $this->expectException(BadRequestHttpException::class);
        $this->expectExceptionMessageMatches('/The model path "createdAt" was sent an invalid data type "array"/');

        $updatedProps = ['createdAt' => ['year' => 2023, 'month' => 2]];

        $this->hydrator()->hydrate(
            $component,
            $dehydratedProps->getProps(),
            $updatedProps,
            $this->createLiveMetadata($component),
        );
    }

    public function testNestedPathIsReadPartByPart(): void
    {
        $component = new class {
            #[LiveProp(writable: true)]
            public array $options = [];
        };

        $propertyAccessor = new class(self::getContainer()->get('property_accessor')) implements PropertyAccessorInterface {
            public int $readElements = 0;

            public function __construct(private PropertyAccessorInterface $propertyAccessor)
            {
            }

            public function getValue(object|array $objectOrArray, string|PropertyPathInterface $propertyPath): mixed
            {
                $this->readElements += (new PropertyPath($propertyPath))->getLength();

                return $this->propertyAccessor->getValue($objectOrArray, $propertyPath);
            }

            public function setValue(object|array &$objectOrArray, string|PropertyPathInterface $propertyPath, mixed $value): void
            {
                $this->propertyAccessor->setValue($objectOrArray, $propertyPath, $value);
            }

            public function isReadable(object|array $objectOrArray, string|PropertyPathInterface $propertyPath): bool
            {
                return $this->propertyAccessor->isReadable($objectOrArray, $propertyPath);
            }

            public function isWritable(object|array $objectOrArray, string|PropertyPathInterface $propertyPath): bool
            {
                return $this->propertyAccessor->isWritable($objectOrArray, $propertyPath);
            }
        };

        $hydrator = $this->hydrator();
        (fn () => $this->propertyAccessor = $propertyAccessor)->call($hydrator);

        $options = [];
        for ($i = 0; $i < 100; ++$i) {
            $options = ['a' => $options];
        }
        $props = $hydrator->addChecksumToData(['options' => []], $this->createLiveMetadata($component), LiveComponentHydrator::CHECKSUM_SLOT_PROPS);

        $hydrator->hydrate($component, $props, ['options' => $options, 'options'.str_repeat('.a', 100) => 'foo'], $this->createLiveMetadata($component));

        $this->assertLessThan(300, $propertyAccessor->readElements);
        $this->assertSame('foo', $propertyAccessor->getValue($component->options, str_repeat('[a]', 100)));
    }

    #[DataProvider('provideMalformedPayloads')]
    public function testMalformedPayloadIsRejectedAsBadRequest(string $property, mixed $value, string $slot): void
    {
        $component = new class {
            #[LiveProp(writable: true)]
            public IntEnum $level = IntEnum::LOW;

            #[LiveProp(writable: true)]
            public ?Uuid $uuid = null;
        };
        $hydrator = $this->hydrator();
        $metadata = $this->createLiveMetadata($component);
        $props = $hydrator->addChecksumToData(['level' => 1, 'uuid' => null], $metadata, LiveComponentHydrator::CHECKSUM_SLOT_PROPS);
        $updatedProps = [];
        $propsFromParent = [];

        match ($slot) {
            'props' => $props[$property] = $value,
            'updated' => $updatedProps[$property] = $value,
            'propsFromParent' => $propsFromParent = [$property => $value],
        };

        $this->expectException(BadRequestHttpException::class);

        $hydrator->hydrate($component, $props, $updatedProps, $metadata, $propsFromParent);
    }

    public static function provideMalformedPayloads(): iterable
    {
        yield 'props checksum is an array' => ['@checksum', ['foo'], 'props'];
        yield 'props checksum is an integer' => ['@checksum', 1, 'props'];
        yield 'props checksum is null' => ['@checksum', null, 'props'];
        yield 'propsFromParent checksum is an array' => ['@checksum', ['foo'], 'propsFromParent'];
        yield 'int enum updated with a non numeric string' => ['level', 'abc', 'updated'];
        yield 'uuid updated with an invalid string' => ['uuid', 'zzz', 'updated'];
    }

    #[DataProvider('provideTooManyUpdatedObjects')]
    public function testTooManyUpdatedObjectsAreRejected(array $updatedProps): void
    {
        $component = new class {
            /**
             * @var ProductFixtureEntity[]
             */
            #[LiveProp(writable: true)]
            public array $products = [];

            /**
             * @var HoldsArrayOfEntities[]
             */
            #[LiveProp(writable: true)]
            public array $holders = [];
        };
        $hydrator = $this->hydrator();
        $props = $hydrator->addChecksumToData(['products' => [], 'holders' => []], $this->createLiveMetadata($component), LiveComponentHydrator::CHECKSUM_SLOT_PROPS);

        $this->expectException(BadRequestHttpException::class);
        $this->expectExceptionMessage('was sent too many objects to load');

        $hydrator->hydrate($component, $props, $updatedProps, $this->createLiveMetadata($component));
    }

    public static function provideTooManyUpdatedObjects(): iterable
    {
        yield 'one collection' => [['products' => range(1, 1001)]];
        yield 'collections in objects' => [['holders' => array_fill(0, 11, ['products' => range(1, 100)])]];
        yield 'two props' => [['products' => range(1, 600), 'holders' => array_fill(0, 5, ['products' => range(1, 100)])]];
    }

    public function testUpdatedObjectsAreLoadedUpToTheLimit(): void
    {
        $component = new class {
            /**
             * @var ProductFixtureEntity[]
             */
            #[LiveProp(writable: true)]
            public array $products = [];
        };
        $hydrator = $this->hydrator();
        $props = $hydrator->addChecksumToData(['products' => []], $this->createLiveMetadata($component), LiveComponentHydrator::CHECKSUM_SLOT_PROPS);

        $hydrator->hydrate($component, $props, ['products' => range(1, 1000)], $this->createLiveMetadata($component));

        $this->assertCount(1000, $component->products);
    }

    public function testObjectsOfSignedPropsAreNotLimited(): void
    {
        $component = new class {
            /**
             * @var ProductFixtureEntity[]
             */
            #[LiveProp(writable: true)]
            public array $products = [];
        };
        $hydrator = $this->hydrator();
        $props = $hydrator->addChecksumToData(['products' => range(1, 1001)], $this->createLiveMetadata($component), LiveComponentHydrator::CHECKSUM_SLOT_PROPS);

        $hydrator->hydrate($component, $props, [], $this->createLiveMetadata($component));

        $this->assertCount(1001, $component->products);
    }

    public function testInterfaceTypedLivePropCannotBeHydrated(): void
    {
        $componentClass = new class {
            #[LiveProp(writable: true)]
            public ?SimpleDtoInterface $prop = null;
        };

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessageMatches('/Unable to hydrate value of type "Symfony\UX\LiveComponent\Tests\Fixtures\Dto\SimpleDto" for property "prop" typed as "Symfony\UX\LiveComponent\Tests\Fixtures\Dto\SimpleDtoInterface" on component/');
        $this->expectExceptionMessageMatches('/ Change this to a concrete type that can be hydrate/');

        $this->hydrator()->hydrate(
            component: new $componentClass(),
            props: $this->hydrator()->addChecksumToData(['prop' => 'foo'], $this->createLiveMetadata($componentClass), LiveComponentHydrator::CHECKSUM_SLOT_PROPS),
            updatedProps: ['prop' => 'bar'],
            componentMetadata: $this->createLiveMetadata($componentClass),
        );
    }

    public function testInterfaceTypedLivePropCannotBeDehydrated(): void
    {
        $componentClass = new class {
            #[LiveProp(writable: true)]
            public ?SimpleDtoInterface $prop = null;
        };
        $component = new $componentClass();
        $component->prop = new SimpleDto();

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessageMatches('/Cannot dehydrate value typed as interface "Symfony\UX\LiveComponent\Tests\Fixtures\Dto\SimpleDtoInterface" on component ');
        $this->expectExceptionMessageMatches('/ Change this to a concrete type that can be dehydrated/');

        $this->hydrator()->dehydrate($component, $this->createComponentAttributes(), $this->createLiveMetadata($component));
    }

    #[DataProvider('provideInvalidHydrationTests')]
    public function testInvalidTypeHydration(callable $testFactory, ?int $minPhpVersion = null): void
    {
        $this->executeHydrationTestCase($testFactory, $minPhpVersion);
    }

    public static function provideInvalidHydrationTests(): iterable
    {
        yield 'invalid_types_string_to_number_uses_coerced' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: true)]
                public int $count;
            })
                ->mountWith(['count' => 1])
                ->userUpdatesProps(['count' => 'pretzels'])
                ->assertObjectAfterHydration(static function (object $object) {
                    // pretzels is coerced to 0
                    self::assertSame(0, $object->count);
                });
        }];

        yield 'invalid_types_array_to_string_is_rejected' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: true)]
                public string $name;
            })
                ->mountWith(['name' => 'Ryan'])
                ->userUpdatesProps(['name' => ['pretzels', 'nonsense']])
                ->assertObjectAfterHydration(static function (object $object) {
                    self::assertSame('Ryan', $object->name);
                });
        }];

        yield 'invalid_types_writable_path_values_not_accepted' => [static function () {
            $product = persist(ProductFixtureEntity::class, [
                'name' => 'oranges',
                'price' => 199,
            ]);

            return HydrationTest::create(new class {
                #[LiveProp(writable: ['name', 'price'])]
                public ProductFixtureEntity $product;
            })
                ->mountWith(['product' => $product])
                ->userUpdatesProps([
                    'product.name' => ['pretzels', 'nonsense'],
                    'product.price' => 'bananas',
                ])
                ->assertObjectAfterHydration(static function (object $object) {
                    // changes rejected
                    self::assertSame('oranges', $object->product->name);
                    self::assertSame(199, $object->product->price);
                });
        }];

        yield 'invalid_types_enum_with_an_invalid_value' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: true)]
                public ?IntEnum $nullableInt = null;

                #[LiveProp(writable: true)]
                public IntEnum $nonNullableInt;
            })
                ->mountWith([
                    'nullableInt' => IntEnum::LOW,
                    'nonNullableInt' => IntEnum::LOW,
                ])
                ->assertDehydratesTo([
                    'nullableInt' => 1,
                    'nonNullableInt' => 1,
                ])
                ->userUpdatesProps([
                    // not a real option
                    'nullableInt' => 500,
                    'nonNullableInt' => 500,
                ])
                ->assertObjectAfterHydration(static function (object $object) {
                    // nullable int becomes null
                    self::assertNull($object->nullableInt);
                    // non-nullable change is rejected (1=LOW)
                    self::assertSame(1, $object->nonNullableInt->value);
                });
        }];

        yield 'writable_path_with_type_problem_ignored' => [static function () {
            return HydrationTest::create(new class {
                #[LiveProp(writable: ['name'])]
                public CategoryFixtureEntity $category;
            })
                ->mountWith(['category' => new CategoryFixtureEntity()])
                ->assertObjectAfterHydration(static function (object $object) {
                    // dehydrating category.name=null does not cause issues
                    // even though setName() does not allow null
                    self::assertNull($object->category->getName());
                });
        }];
    }

    public function testHydrationFailsIfChecksumMissing(): void
    {
        $component = $this->getComponent('component1');

        $this->expectException(BadRequestHttpException::class);

        $this->hydrateComponent($component, 'component1', []);
    }

    public function testHydrationFailsOnChecksumMismatch(): void
    {
        $component = $this->getComponent('component1');

        $this->expectException(BadRequestHttpException::class);

        $this->hydrateComponent($component, 'component1', ['@checksum' => 'invalid']);
    }

    public function testWritablePathsOfThePreviousEntityAreNotSetWhenItsIdentityChanges(): void
    {
        $product1 = persist(ProductFixtureEntity::class, ['name' => 'product1', 'price' => 100]);
        $product2 = persist(ProductFixtureEntity::class, ['name' => 'product2', 'price' => 200]);

        $component = new class {
            #[LiveProp(writable: [LiveProp::IDENTITY, 'price'])]
            public ProductFixtureEntity $product;
        };
        $component->product = $product2;
        $component->product->price = 1;

        $liveMetadata = $this->createLiveMetadata($component);
        $props = $this->hydrator()->dehydrate($component, $this->createComponentAttributes(), $liveMetadata)->getProps();
        $entityManager = self::getContainer()->get('doctrine')->getManager();
        $entityManager->clear();

        $freshComponent = new ($component::class)();
        $this->hydrator()->hydrate($freshComponent, $props, ['product' => (string) $product1->id], $liveMetadata);

        $this->assertSame($product1->id, $freshComponent->product->id);
        $this->assertSame(100, $freshComponent->product->price);
        $this->assertSame(200, $entityManager->find(ProductFixtureEntity::class, $product2->id)->price);

        $entityManager->clear();
        $freshComponent = new ($component::class)();
        $this->hydrator()->hydrate($freshComponent, $props, ['product' => true], $liveMetadata);

        $this->assertSame($product1->id, $freshComponent->product->id);
        $this->assertSame(100, $freshComponent->product->price);
        $this->assertSame(200, $entityManager->find(ProductFixtureEntity::class, $product2->id)->price);

        $entityManager->clear();
        $freshComponent = new ($component::class)();
        $this->hydrator()->hydrate($freshComponent, $props, ['product' => (string) $product2->id], $liveMetadata);

        $this->assertSame($product2->id, $freshComponent->product->id);
        $this->assertSame(1, $freshComponent->product->price);
    }

    public function testHydrationTakeUpdatedParentPropsIntoAccount(): void
    {
        $component = new class {
            #[LiveProp(writable: true)]
            public string $name = 'Ryan';

            #[LiveProp(updateFromParent: true)]
            public bool $shouldUppercase = false;
        };

        $freshComponent = clone $component;

        $liveMetadata = $this->createLiveMetadata($component);
        $dehydrated = $this->hydrator()->dehydrate(
            $component,
            $this->createComponentAttributes(),
            $liveMetadata
        );
        $updatedFromParentData = ['shouldUppercase' => true];
        $updatedFromParentData = $this->hydrator()->addChecksumToData($updatedFromParentData, $liveMetadata, LiveComponentHydrator::CHECKSUM_SLOT_PROPS_FROM_PARENT);

        $this->hydrator()->hydrate(
            $freshComponent,
            $dehydrated->getProps(),
            [], // updated data
            $liveMetadata,
            $updatedFromParentData
        );
        // keeps original, dehydrated value
        $this->assertSame('Ryan', $freshComponent->name);
        // updated from parent
        $this->assertTrue($freshComponent->shouldUppercase);
    }

    public function testHydrationWithUpdatesParentPropsAndBadChecksumFails(): void
    {
        $component = new class {
            #[LiveProp(updateFromParent: true)]
            public string $name = 'Ryan';
        };

        $freshComponent = clone $component;

        $liveMetadata = $this->createLiveMetadata($component);
        $dehydrated = $this->hydrator()->dehydrate(
            $component,
            $this->createComponentAttributes(),
            $liveMetadata
        );
        $updatedFromParentData = ['name' => 'Kevin'];
        $updatedFromParentData = $this->hydrator()->addChecksumToData($updatedFromParentData, $liveMetadata, LiveComponentHydrator::CHECKSUM_SLOT_PROPS_FROM_PARENT);
        // change the data again: now the checksum is wrong!
        $updatedFromParentData['name'] = 'Fabien';

        $this->expectException(BadRequestHttpException::class);
        $this->hydrator()->hydrate(
            $freshComponent,
            $dehydrated->getProps(),
            [], // updated data
            $liveMetadata,
            $updatedFromParentData
        );
    }

    public function testCrossComponentChecksumReplayIsRejected(): void
    {
        // Two components sharing a prop name. The MAC must be bound to the
        // component identity so a blob minted for "componentA" cannot be
        // replayed as "componentB".
        $componentClass = new class {
            #[LiveProp]
            public int $userId = 1;
        };

        $metadataFactory = self::getContainer()->get('ux.live_component.metadata_factory');
        \assert($metadataFactory instanceof LiveComponentMetadataFactory);
        $livePropsMetadata = $metadataFactory->createPropMetadatas(new \ReflectionClass($componentClass));

        $metaA = new LiveComponentMetadata(new ComponentMetadata(['key' => 'componentA']), $livePropsMetadata);
        $metaB = new LiveComponentMetadata(new ComponentMetadata(['key' => 'componentB']), $livePropsMetadata);

        $dehydrated = $this->hydrator()->dehydrate(
            new $componentClass(),
            $this->createComponentAttributes(),
            $metaA,
        );

        $this->expectException(HydrationException::class);
        $this->expectExceptionMessage('Invalid checksum sent when updating the live component.');
        $this->hydrator()->hydrate(
            new $componentClass(),
            $dehydrated->getProps(),
            [],
            $metaB,
        );
    }

    public function testCrossSlotChecksumReplayIsRejected(): void
    {
        // A blob signed for the regular `props` slot must not be accepted
        // when replayed in the `propsFromParent` slot.
        $componentClass = new class {
            #[LiveProp(updateFromParent: true)]
            public int $userId = 1;
        };

        $liveMetadata = $this->createLiveMetadata($componentClass);
        $dehydrated = $this->hydrator()->dehydrate(
            new $componentClass(),
            $this->createComponentAttributes(),
            $liveMetadata,
        );

        // Mint a fresh, valid `props`-slot envelope for the same component so
        // the first checksum check passes; the replay attempt happens on the
        // second (propsFromParent) check.
        $validPropsEnvelope = $dehydrated->getProps();

        $this->expectException(HydrationException::class);
        $this->expectExceptionMessage('Invalid checksum for the data sent from the parent component.');
        $this->hydrator()->hydrate(
            new $componentClass(),
            $validPropsEnvelope,
            [],
            $liveMetadata,
            // Replay the `props`-slot blob (valid for `props`) into the
            // `propsFromParent` slot. The MAC must reject it.
            $validPropsEnvelope,
        );
    }

    public function testChecksumOfDataThatCannotBeEncodedFails(): void
    {
        $this->expectException(\JsonException::class);

        $this->hydrator()->addChecksumToData(['value' => \INF], $this->createLiveMetadata(new \stdClass()), LiveComponentHydrator::CHECKSUM_SLOT_PROPS);
    }

    public function testHydrationFailsWhenPropsCannotBeEncoded(): void
    {
        $component = new class {
            #[LiveProp]
            public float $value = 1.0;
        };

        // the checksum that every payload got when json_encode() failed on it, as for INF (sent as 1e400)
        $checksum = base64_encode(hash_hmac('sha256', "__testing\0props\0", self::getContainer()->getParameter('kernel.secret'), true));

        $this->expectException(HydrationException::class);
        $this->expectExceptionMessage('Invalid checksum sent when updating the live component.');

        $this->hydrator()->hydrate(
            $component,
            ['value' => \INF, '@checksum' => $checksum],
            [],
            $this->createLiveMetadata($component),
        );
    }

    public function testPropsFromParentIssuedForAnotherChildAreRejected(): void
    {
        $componentClass = new class {
            #[LiveProp(updateFromParent: true)]
            public bool $editable = false;
        };

        $liveMetadata = $this->createLiveMetadata($componentClass);
        $props = $this->hydrator()->dehydrate(
            new $componentClass(),
            $this->createComponentAttributes(['id' => 'live-1-2']),
            $liveMetadata,
        )->getProps();

        $propsFromParent = $this->hydrator()->addChecksumToData(['editable' => true], $liveMetadata, LiveComponentHydrator::CHECKSUM_SLOT_PROPS_FROM_PARENT, 'live-1-2');
        $component = new $componentClass();
        $this->hydrator()->hydrate($component, $props, [], $liveMetadata, $propsFromParent);
        $this->assertTrue($component->editable);

        $propsFromParent = $this->hydrator()->addChecksumToData(['editable' => true], $liveMetadata, LiveComponentHydrator::CHECKSUM_SLOT_PROPS_FROM_PARENT, 'live-1-1');

        $this->expectException(HydrationException::class);
        $this->expectExceptionMessage('Invalid checksum for the data sent from the parent component.');
        $this->hydrator()->hydrate(new $componentClass(), $props, [], $liveMetadata, $propsFromParent);
    }

    public function testPropsExpireAfterTheirLifetime(): void
    {
        $component = new class {
            #[LiveProp]
            public int $count = 1;
        };

        $props = $this->hydrator()->dehydrate($component, $this->createComponentAttributes(), $this->createLiveMetadata($component))->getProps();
        $this->assertEqualsWithDelta(time() + 86400, $props['@expires'], 5);

        $props = $this->hydrator()->dehydrate($component, $this->createComponentAttributes(), $this->createLiveMetadata($component, ['props_lifetime' => 60]))->getProps();
        $this->assertEqualsWithDelta(time() + 60, $props['@expires'], 5);

        $props = $this->hydrator()->dehydrate($component, $this->createComponentAttributes(), $this->createLiveMetadata($component, ['props_lifetime' => false]))->getProps();
        $this->assertArrayNotHasKey('@expires', $props);
    }

    #[DataProvider('provideExpiredProps')]
    public function testExpiredPropsAreRejected(\Closure $createProps, \Closure $createPropsFromParent, string $message): void
    {
        $props = $createProps();
        $propsFromParent = $createPropsFromParent();
        $component = new class {
            #[LiveProp(updateFromParent: true)]
            public int $count = 1;
        };
        // signs the data as given, also when it expired
        $metadataWithoutLifetime = $this->createLiveMetadata($component, ['props_lifetime' => false]);
        $props = $this->hydrator()->addChecksumToData($props, $metadataWithoutLifetime, LiveComponentHydrator::CHECKSUM_SLOT_PROPS);
        if ($propsFromParent) {
            $propsFromParent = $this->hydrator()->addChecksumToData($propsFromParent, $metadataWithoutLifetime, LiveComponentHydrator::CHECKSUM_SLOT_PROPS_FROM_PARENT);
        }

        $this->hydrator()->hydrate($component, $props, [], $metadataWithoutLifetime, $propsFromParent);
        $this->assertSame(2, $component->count);

        try {
            $this->hydrator()->hydrate(clone $component, $props, [], $this->createLiveMetadata($component), $propsFromParent);
            $this->fail('Expired props must be rejected.');
        } catch (HydrationException $e) {
            $this->assertSame($message, $e->getMessage());
            $this->assertSame(['X-Live-Props-Expired' => '1'], $e->getHeaders());
        }
    }

    public static function provideExpiredProps(): iterable
    {
        yield 'props that expired' => [static fn () => ['count' => 2, '@expires' => time() - 1], static fn () => [], 'The props sent when updating the live component expired.'];
        yield 'props signed without a lifetime' => [static fn () => ['count' => 2], static fn () => [], 'The props sent when updating the live component expired.'];
        yield 'props from the parent that expired' => [static fn () => ['count' => 1, '@expires' => time() + 60], static fn () => ['count' => 2, '@expires' => time() - 1], 'The data sent from the parent component expired.'];
        yield 'props from the parent signed without a lifetime' => [static fn () => ['count' => 1, '@expires' => time() + 60], static fn () => ['count' => 2], 'The data sent from the parent component expired.'];
    }

    public function testPreDehydrateAndPostHydrateHooksCalled(): void
    {
        $mounted = $this->mountComponent('component2');

        /** @var Component2 $component */
        $component = $mounted->getComponent();

        $this->assertFalse($component->preDehydrateCalled);
        $this->assertFalse($component->postHydrateCalled);

        $dehydrated = $this->dehydrateComponent($mounted);

        $this->assertTrue($component->preDehydrateCalled);
        $this->assertFalse($component->postHydrateCalled);

        /** @var Component2 $component */
        $component = $this->getComponent('component2');

        $this->assertFalse($component->preDehydrateCalled);
        $this->assertFalse($component->postHydrateCalled);

        $this->hydrateComponent($component, $mounted->getName(), $dehydrated->getProps());

        $this->assertFalse($component->preDehydrateCalled);
        $this->assertTrue($component->postHydrateCalled);
    }

    public function testModifierSeesTheValueOfItsOwnProp(): void
    {
        $componentClass = new class {
            #[LiveProp(writable: true, modifier: 'lockWhenPublished')]
            public string $status = 'draft';

            #[LiveProp(writable: ['city'], modifier: 'lockAddressWhenPublished')]
            public ?Address $address = null;

            public function lockWhenPublished(LiveProp $prop): LiveProp
            {
                return 'published' === $this->status ? $prop->withWritable(false) : $prop;
            }

            public function lockAddressWhenPublished(LiveProp $prop): LiveProp
            {
                return 'published' === $this->address?->address ? $prop->withWritable(false) : $prop;
            }
        };

        $component = new $componentClass();
        $component->status = 'published';
        $component->address = new Address();
        $component->address->address = 'published';
        $component->address->city = 'Paris';
        $liveMetadata = $this->createLiveMetadata($component);
        $props = $this->hydrator()->dehydrate($component, $this->createComponentAttributes(), $liveMetadata)->getProps();

        try {
            $this->hydrator()->hydrate(new $componentClass(), $props, ['status' => 'draft'], $liveMetadata);
            $this->fail('A prop that its modifier makes read-only should not be updated.');
        } catch (HydrationException $e) {
            $this->assertStringContainsString('The model "status" was sent for update, but it is not writable.', $e->getMessage());
        }

        $this->expectException(HydrationException::class);
        $this->expectExceptionMessage('The model "address.city" was sent for update, but it is not writable.');
        $this->hydrator()->hydrate(new $componentClass(), $props, ['address.city' => 'London'], $liveMetadata);
    }

    public function testCorrectlyUsesCustomFrontendNameInDehydrateAndHydrate(): void
    {
        $mounted = $this->mountComponent('component3', ['prop1' => 'value1', 'prop2' => 'value2']);
        $dehydratedProps = $this->dehydrateComponent($mounted)->getProps();

        $this->assertArrayNotHasKey('prop1', $dehydratedProps);
        $this->assertArrayNotHasKey('prop2', $dehydratedProps);
        $this->assertArrayHasKey('myProp1', $dehydratedProps);
        $this->assertArrayHasKey('myProp2', $dehydratedProps);
        $this->assertSame('value1', $dehydratedProps['myProp1']);
        $this->assertSame('value2', $dehydratedProps['myProp2']);

        /** @var Component3 $component */
        $component = $this->getComponent('component3');

        $this->hydrateComponent($component, $mounted->getName(), $dehydratedProps);

        $this->assertSame('value1', $component->prop1);
        $this->assertSame('value2', $component->prop2);
    }

    public function testPropsAreHydratedInTheFormTheyAreSigned(): void
    {
        $componentClass = new class {
            #[LiveProp]
            public array $seats = [3, 7];

            #[LiveProp]
            public array $priorities = [2 => 'low', 0 => 'high', 1 => 'medium'];

            #[LiveProp]
            public array $steps = ['review' => 1, 'approve' => 2];
        };

        $liveMetadata = $this->createLiveMetadata($componentClass);
        $props = json_decode(json_encode($this->hydrator()->dehydrate(new $componentClass(), $this->createComponentAttributes(), $liveMetadata)->getProps()), true);

        $component = new $componentClass();
        $this->hydrator()->hydrate($component, $props, [], $liveMetadata);
        $this->assertSame([3, 7], $component->seats);
        $this->assertSame(['high', 'medium', 'low'], $component->priorities);
        $this->assertSame(['review' => 1, 'approve' => 2], $component->steps);

        $component = new $componentClass();
        $this->hydrator()->hydrate($component, ['seats' => [3, 7.0], 'priorities' => [1 => 'medium', 0 => 'high', 2 => 'low']] + $props, [], $liveMetadata);
        $this->assertSame([3, 7], $component->seats);
        $this->assertSame(['high', 'medium', 'low'], $component->priorities);

        $this->expectException(HydrationException::class);
        $this->expectExceptionMessage('Invalid checksum sent when updating the live component.');
        $this->hydrator()->hydrate(new $componentClass(), ['steps' => ['approve' => 2, 'review' => 1]] + $props, [], $liveMetadata);
    }

    public function testCanDehydrateAndHydrateComponentsWithAttributes(): void
    {
        $mounted = $this->mountComponent('with_attributes', $attributes = ['class' => 'foo', 'value' => null], false);

        $this->assertSame($attributes, $mounted->getAttributes()->all());

        $dehydratedProps = $this->dehydrateComponent($mounted)->getProps();

        $this->assertArrayHasKey('@attributes', $dehydratedProps);
        $this->assertSame($attributes, $dehydratedProps['@attributes']);

        $actualAttributes = $this->hydrateComponent($this->getComponent('with_attributes'), $mounted->getName(), $dehydratedProps);

        $this->assertSame($attributes, $actualAttributes->all());
    }

    public function testStringableAttributesAreDehydratedAsStrings(): void
    {
        if (!interface_exists(MergeableInterface::class)) {
            $this->markTestSkipped('Test requires Twig HTML extra >= 3.24.');
        }

        $mergeable = new class implements \Stringable, MergeableInterface {
            public function __toString(): string
            {
                return 'foo';
            }

            public function mergeInto(mixed $previous): mixed
            {
                return $this;
            }

            public function appendFrom(mixed $newValue): mixed
            {
                return $this;
            }
        };

        $mounted = $this->mountComponent('with_attributes', ['class' => $mergeable], false);

        $dehydratedProps = $this->dehydrateComponent($mounted)->getProps();

        $this->assertSame(['class' => 'foo'], $dehydratedProps['@attributes']);

        $actualAttributes = $this->hydrateComponent($this->getComponent('with_attributes'), $mounted->getName(), $dehydratedProps);

        $this->assertSame(['class' => 'foo'], $actualAttributes->all());
    }

    public function testCanDehydrateAndHydrateComponentsWithEmptyAttributes(): void
    {
        $mounted = $this->mountComponent('with_attributes', [], false);

        $this->assertSame([], $mounted->getAttributes()->all());

        $dehydratedProps = $this->dehydrateComponent($mounted)->getProps();

        $this->assertArrayNotHasKey('_attributes', $dehydratedProps);

        $actualAttributes = $this->hydrateComponent($this->getComponent('with_attributes'), $mounted->getName(), $dehydratedProps);

        $this->assertSame([], $actualAttributes->all());
    }

    #[DataProvider('truthyValueProvider')]
    public function testCoerceTruthyValuesForScalarTypes($prop, $value, $expected): void
    {
        $dehydratedProps = $this->dehydrateComponent($this->mountComponent('scalar_types'))->getProps();

        $updatedProps = [$prop => $value];
        $hydratedComponent = $this->getComponent('scalar_types');
        $this->hydrateComponent($hydratedComponent, 'scalar_types', $dehydratedProps, $updatedProps);

        $this->assertSame($expected, $hydratedComponent->$prop);
    }

    #[DataProvider('falseyValueProvider')]
    public function testCoerceFalseyValuesForScalarTypes($prop, $value, $expected): void
    {
        $dehydratedProps = $this->dehydrateComponent($this->mountComponent('scalar_types'))->getProps();

        $updatedProps = [$prop => $value];
        $hydratedComponent = $this->getComponent('scalar_types');
        $this->hydrateComponent($hydratedComponent, 'scalar_types', $dehydratedProps, $updatedProps);

        $this->assertSame($expected, $hydratedComponent->$prop);
    }

    public static function truthyValueProvider(): iterable
    {
        yield ['int', '1', 1];
        yield ['float', '1', 1.0];
        yield ['float', 'true', 0.0];
        yield ['bool', 'true', true];
        yield ['bool', '1', true];
    }

    public static function falseyValueProvider(): iterable
    {
        yield ['int', '', 0];
        yield ['int', '   ', 0];
        yield ['int', 'apple', 0];
        yield ['float', '', 0.0];
        yield ['float', '   ', 0.0];
        yield ['float', 'apple', 0.0];
        yield ['bool', '', false];
        yield ['bool', '   ', false];
        yield ['bool', 'false', false];

        yield ['nullableInt', '', null];
        yield ['nullableInt', '   ', null];
        yield ['nullableInt', 'apple', 0];
        yield ['nullableFloat', '', null];
        yield ['nullableFloat', '   ', null];
        yield ['nullableFloat', 'apple', 0.0];
        yield ['nullableBool', '', null];
        yield 'fooey-o-booey-todo' => ['nullableBool', '   ', null];
    }

    private function createComponentAttributes(array $attributes = []): ComponentAttributes
    {
        $twig = self::getContainer()->get('twig');
        \assert($twig instanceof Environment);

        return new ComponentAttributes($attributes, $twig->getRuntime(EscaperRuntime::class));
    }

    private function createLiveMetadata(object $component, array $config = []): LiveComponentMetadata
    {
        $reflectionClass = new \ReflectionClass($component);
        $metadataFactory = self::getContainer()->get('ux.live_component.metadata_factory');
        \assert($metadataFactory instanceof LiveComponentMetadataFactory);
        $livePropsMetadata = $metadataFactory->createPropMetadatas($reflectionClass);

        return new LiveComponentMetadata(
            new ComponentMetadata(['key' => '__testing', ...$config]),
            $livePropsMetadata,
        );
    }
}

class HydrationTest
{
    private array $inputProps;
    private ?array $expectedDehydratedProps = null;
    private array $updatedProps = [];
    private ?\Closure $assertObjectAfterHydrationCallable = null;
    private ?\Closure $beforeHydrationCallable = null;
    private ?array $changedOriginalProps = null;
    private ?string $expectedHydrationException = null;
    private ?string $expectHydrationExceptionMessage = null;

    private function __construct(
        private object $component,
    ) {
    }

    public static function create(object $component): self
    {
        return new self($component);
    }

    public function mountWith(array $props): self
    {
        $this->inputProps = $props;

        return $this;
    }

    public function assertDehydratesTo(array $expectDehydratedProps): self
    {
        $this->expectedDehydratedProps = $expectDehydratedProps;

        return $this;
    }

    public function userUpdatesProps(array $updatedProps): self
    {
        $this->updatedProps = $updatedProps;

        return $this;
    }

    public function userChangesOriginalPropsTo(array $newProps): self
    {
        $this->changedOriginalProps = $newProps;

        return $this;
    }

    public function assertObjectAfterHydration(callable $assertCallable): self
    {
        $this->assertObjectAfterHydrationCallable = $assertCallable;

        return $this;
    }

    public function beforeHydration(callable $beforeHydrationCallable): self
    {
        $this->beforeHydrationCallable = $beforeHydrationCallable;

        return $this;
    }

    public function getTest(LiveComponentMetadataFactory $metadataFactory): HydrationTestCase
    {
        $reflectionClass = new \ReflectionClass($this->component);

        return new HydrationTestCase(
            $this->component,
            new LiveComponentMetadata(
                new ComponentMetadata([
                    'key' => '__testing',
                    'mount' => $reflectionClass->hasMethod('mount') ? ['mount'] : [],
                    'service_id' => '__testing_id',
                ]),
                $metadataFactory->createPropMetadatas($reflectionClass),
            ),
            $this->inputProps,
            $this->expectedDehydratedProps,
            $this->updatedProps,
            $this->changedOriginalProps,
            $this->assertObjectAfterHydrationCallable,
            $this->beforeHydrationCallable,
            $this->expectedHydrationException,
            $this->expectHydrationExceptionMessage
        );
    }

    public function expectsExceptionDuringHydration(string $exceptionClass, ?string $exceptionMessage = null): self
    {
        $this->expectedHydrationException = $exceptionClass;
        $this->expectHydrationExceptionMessage = $exceptionMessage;

        return $this;
    }
}

class HydrationTestCase
{
    public function __construct(
        public object $component,
        public LiveComponentMetadata $liveMetadata,
        public array $inputProps,
        public ?array $expectedDehydratedProps,
        public array $updatedProps,
        public ?array $changedOriginalProps,
        public ?\Closure $assertObjectAfterHydrationCallable,
        public ?\Closure $beforeHydrationCallable,
        public ?string $expectHydrationException,
        public ?string $expectHydrationExceptionMessage,
    ) {
    }
}

class DummyObjectWithObjects
{
    /**
     * @var ProductFixtureEntity[]
     */
    #[LiveProp]
    public array $products = [];
}
