<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\LiveComponent\Tests\Integration\Hydration;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\UX\LiveComponent\Exception\HydrationException;
use Symfony\UX\LiveComponent\Hydration\DoctrineEntityHydrationExtension;
use Symfony\UX\LiveComponent\Tests\Fixtures\Entity\AliasedEntity;
use Symfony\UX\LiveComponent\Tests\Fixtures\Entity\AliasedEntityInterface;
use Symfony\UX\LiveComponent\Tests\Fixtures\Entity\CompositeIdEntity;
use Symfony\UX\LiveComponent\Tests\Fixtures\Entity\Entity1;
use Symfony\UX\LiveComponent\Tests\Fixtures\Entity\ForeignKeyIdEntity;
use Symfony\UX\LiveComponent\Tests\Fixtures\Entity\UuidIdEntity;
use Symfony\UX\LiveComponent\Tests\Fixtures\Factory\CompositeIdEntityFactory;
use Symfony\UX\LiveComponent\Tests\Fixtures\Factory\ForeignKeyIdEntityFactory;
use Symfony\UX\LiveComponent\Tests\Fixtures\Factory\UuidIdEntityFactory;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

class DoctrineEntityHydrationExtensionTest extends KernelTestCase
{
    use Factories;
    use ResetDatabase;

    public function testCompositeId(): void
    {
        $compositeIdEntity = CompositeIdEntityFactory::createOne();

        /** @var DoctrineEntityHydrationExtension $extension */
        $extension = self::getContainer()->get('ux.live_component.doctrine_entity_hydration_extension');

        self::assertSame(
            $compositeIdEntity,
            $extension->hydrate($extension->dehydrate($compositeIdEntity), CompositeIdEntity::class)
        );
    }

    public function testListOfIdentifiersIsRejected(): void
    {
        $em = self::getContainer()->get(EntityManagerInterface::class);
        $em->persist($entity1 = new Entity1());
        $em->persist($entity2 = new Entity1());
        $em->flush();
        $em->clear();

        /** @var DoctrineEntityHydrationExtension $extension */
        $extension = self::getContainer()->get('ux.live_component.doctrine_entity_hydration_extension');

        try {
            $extension->hydrate(['id' => [$entity1->id, $entity2->id]], Entity1::class);
            self::fail('A list of identifiers should be rejected.');
        } catch (HydrationException $e) {
            self::assertSame(\sprintf('Invalid identifier sent for entity "%s".', Entity1::class), $e->getMessage());
        }

        self::assertSame(0, $em->getUnitOfWork()->size());
    }

    public function testListOfIdentifiersIsRejectedForCompositeId(): void
    {
        CompositeIdEntityFactory::createOne(['firstIdPart' => 1, 'secondIdPart' => 2]);

        /** @var DoctrineEntityHydrationExtension $extension */
        $extension = self::getContainer()->get('ux.live_component.doctrine_entity_hydration_extension');

        $this->expectException(HydrationException::class);

        $extension->hydrate(['firstIdPart' => 1, 'secondIdPart' => [1, 2]], CompositeIdEntity::class);
    }

    public function testForeignKeyId(): void
    {
        $foreignKeyIdEntity = ForeignKeyIdEntityFactory::createOne();

        /** @var DoctrineEntityHydrationExtension $extension */
        $extension = self::getContainer()->get('ux.live_component.doctrine_entity_hydration_extension');

        $dehydrated = $extension->dehydrate($foreignKeyIdEntity);

        self::assertSame($foreignKeyIdEntity->id->id, $dehydrated);
        self::assertSame($foreignKeyIdEntity, $extension->hydrate($dehydrated, ForeignKeyIdEntity::class));
    }

    public function testSupportsInterfaceResolvedToEntity(): void
    {
        /** @var DoctrineEntityHydrationExtension $extension */
        $extension = self::getContainer()->get('ux.live_component.doctrine_entity_hydration_extension');

        self::assertTrue($extension->supports(AliasedEntityInterface::class));
        self::assertTrue($extension->supports(AliasedEntity::class));
        self::assertFalse($extension->supports(\Countable::class));
    }

    public function testHydrateInterfaceResolvedToEntity(): void
    {
        /** @var DoctrineEntityHydrationExtension $extension */
        $extension = self::getContainer()->get('ux.live_component.doctrine_entity_hydration_extension');
        $em = self::getContainer()->get(EntityManagerInterface::class);

        $entity = new AliasedEntity();
        $entity->name = 'foo';
        $em->persist($entity);
        $em->flush();

        $dehydrated = $extension->dehydrate($entity);

        self::assertSame($entity->id, $dehydrated);
        self::assertSame($entity, $extension->hydrate($dehydrated, AliasedEntityInterface::class));
        self::assertNull($extension->hydrate(null, AliasedEntityInterface::class));
    }

    public function testHydrateNewEntityTypedWithResolvedInterface(): void
    {
        /** @var DoctrineEntityHydrationExtension $extension */
        $extension = self::getContainer()->get('ux.live_component.doctrine_entity_hydration_extension');

        $dehydrated = $extension->dehydrate(new AliasedEntity());
        $hydrated = $extension->hydrate($dehydrated, AliasedEntityInterface::class);

        self::assertSame([], $dehydrated);
        self::assertInstanceOf(AliasedEntity::class, $hydrated);
    }

    public function testUuidId(): void
    {
        $uuidIdEntity = UuidIdEntityFactory::createOne();

        /** @var DoctrineEntityHydrationExtension $extension */
        $extension = self::getContainer()->get('ux.live_component.doctrine_entity_hydration_extension');

        $dehydrated = $extension->dehydrate($uuidIdEntity);

        self::assertSame($uuidIdEntity->id->toRfc4122(), $dehydrated);
        self::assertSame($uuidIdEntity, $extension->hydrate($dehydrated, UuidIdEntity::class));
    }
}
