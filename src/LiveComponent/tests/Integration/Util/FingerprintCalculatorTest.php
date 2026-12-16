<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\LiveComponent\Tests\Integration\Util;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\UX\LiveComponent\Metadata\LiveComponentMetadata;
use Symfony\UX\LiveComponent\Tests\Fixtures\Dto\BlogPost;
use Symfony\UX\LiveComponent\Tests\Fixtures\Dto\Embeddable2;
use Symfony\UX\LiveComponent\Tests\Fixtures\Dto\Money;
use Symfony\UX\LiveComponent\Tests\Fixtures\Entity\Embeddable1;
use Symfony\UX\LiveComponent\Tests\Fixtures\Entity\Entity1;
use Symfony\UX\LiveComponent\Tests\Fixtures\Entity\Entity2;
use Symfony\UX\LiveComponent\Tests\Fixtures\Entity\TodoItemFixtureEntity;
use Symfony\UX\LiveComponent\Tests\Fixtures\Entity\TodoListFixtureEntity;
use Symfony\UX\LiveComponent\Util\FingerprintCalculator;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

use function Zenstruck\Foundry\Persistence\persist;

final class FingerprintCalculatorTest extends KernelTestCase
{
    use Factories;
    use ResetDatabase;

    public function testFingerprintEqual(): void
    {
        $fingerprintCalculator = $this->getFingerprintCalculator();
        $entityOne = persist(Entity1::class);

        $entityTwo = clone $entityOne;

        self::assertNotSame(
            spl_object_id($entityOne),
            spl_object_id($entityTwo)
        );

        $metadata1 = $this->createMock(LiveComponentMetadata::class);
        $metadata1
            ->expects($this->once())
            ->method('getOnlyPropsThatAcceptUpdatesFromParent')
            ->with([$entityOne])
            ->willReturn([$entityOne]);

        $metadata2 = $this->createMock(LiveComponentMetadata::class);
        $metadata2
            ->expects($this->once())
            ->method('getOnlyPropsThatAcceptUpdatesFromParent')
            ->with([$entityTwo])
            ->willReturn([$entityTwo]);

        self::assertSame(
            $fingerprintCalculator->calculateFingerprint([$entityOne], $metadata1),
            $fingerprintCalculator->calculateFingerprint([$entityTwo], $metadata2)
        );
    }

    public function testFingerprintNotEqual(): void
    {
        $fingerprintCalculator = $this->getFingerprintCalculator();

        $entityOne = persist(Entity1::class);

        $entityTwo = persist(Entity1::class);

        $metadata1 = $this->createMock(LiveComponentMetadata::class);
        $metadata1
            ->expects($this->once())
            ->method('getOnlyPropsThatAcceptUpdatesFromParent')
            ->with([$entityOne])
            ->willReturn([$entityOne]);

        $metadata2 = $this->createMock(LiveComponentMetadata::class);
        $metadata2
            ->expects($this->once())
            ->method('getOnlyPropsThatAcceptUpdatesFromParent')
            ->with([$entityTwo])
            ->willReturn([$entityTwo]);

        self::assertNotSame(
            $fingerprintCalculator->calculateFingerprint([$entityOne], $metadata1),
            $fingerprintCalculator->calculateFingerprint([$entityTwo], $metadata2)
        );
    }

    public function testFingerprintOnlyUsesPropsThatAcceptUpdates(): void
    {
        $fingerprintCalculator = $this->getFingerprintCalculator();

        $inputProps = ['foo' => 'fooValue', 'bar' => 'barValue'];

        $metadata = $this->createMock(LiveComponentMetadata::class);
        $metadata
            ->expects($this->once())
            ->method('getOnlyPropsThatAcceptUpdatesFromParent')
            ->with($inputProps)
            ->willReturn(['foo' => 'fooValue']);

        self::assertSame(
            'SRfLHaj7eA9qpiz5/qR32jTsdsmbDit4ejkMigdisGY=',
            $fingerprintCalculator->calculateFingerprint($inputProps, $metadata),
        );
    }

    public function testFingerprintDoesNotDependOnTheAssociationsOfEntities(): void
    {
        $entityManager = self::getContainer()->get('doctrine')->getManager();
        $item = new TodoItemFixtureEntity('Milk');
        $item->setTodoList($list = new TodoListFixtureEntity('Groceries'));
        $entityManager->persist($list);
        $entityManager->persist($item);
        $entityManager->flush();
        $entityManager->clear();

        $item = $entityManager->find(TodoItemFixtureEntity::class, $item->id);
        $post = new BlogPost();
        $post->title = $post;
        $post->content = $item;
        $post->comments->add($item);
        $inputProps = [
            'entity' => $item,
            'array' => [$item],
            'object' => $post,
            'serializable object' => new \ArrayObject([$item]),
        ];

        $fingerprints = array_map(fn ($value) => $this->calculateFingerprint(['prop' => $value]), $inputProps);

        // loads the list of the item
        $this->assertSame('Groceries', $item->getTodoList()->listTitle);

        $this->assertSame($fingerprints, array_map(fn ($value) => $this->calculateFingerprint(['prop' => $value]), $inputProps));
    }

    public function testFingerprintDependsOnTheFieldsOfEntities(): void
    {
        $entityManager = self::getContainer()->get('doctrine')->getManager();
        $item = new TodoItemFixtureEntity('Milk');
        $item->setTodoList($list = new TodoListFixtureEntity('Groceries'));
        $entityManager->persist($list);
        $entityManager->persist($item);
        $entityManager->flush();

        $post = new BlogPost();
        $post->content = $item;
        $inputProps = [
            'entity' => $item,
            'array' => [$item],
            'object' => $post,
            'serializable object' => new \ArrayObject([$item]),
        ];

        $fingerprints = array_map(fn ($value) => $this->calculateFingerprint(['prop' => $value]), $inputProps);

        $item->setName('Bread');

        foreach ($inputProps as $key => $value) {
            $this->assertNotSame($fingerprints[$key], $this->calculateFingerprint(['prop' => $value]), $key);
        }
    }

    public function testFingerprintDoesNotDependOnWhetherEntitiesAreLoaded(): void
    {
        $entityManager = self::getContainer()->get('doctrine')->getManager();
        $item = new TodoItemFixtureEntity('Milk');
        $item->setTodoList($list = new TodoListFixtureEntity('Groceries'));
        $entityManager->persist($list);
        $entityManager->persist($item);
        $entityManager->flush();
        $entityManager->clear();

        $fingerprint = $this->calculateFingerprint(['prop' => $entityManager->getReference(TodoItemFixtureEntity::class, $item->id)]);
        $entityManager->clear();

        $this->assertSame($fingerprint, $this->calculateFingerprint(['prop' => $entityManager->find(TodoItemFixtureEntity::class, $item->id)]));
    }

    public function testFingerprintDependsOnTheIdentifierOfToOneAssociations(): void
    {
        $entityManager = self::getContainer()->get('doctrine')->getManager();
        $item = new TodoItemFixtureEntity('Milk');
        $item->setTodoList($list = new TodoListFixtureEntity('Groceries'));
        $entityManager->persist($otherList = new TodoListFixtureEntity('Chores'));
        $entityManager->persist($list);
        $entityManager->persist($item);
        $entityManager->flush();
        $entityManager->clear();

        $item = $entityManager->find(TodoItemFixtureEntity::class, $item->id);
        $list = $entityManager->getReference(TodoListFixtureEntity::class, $list->id);
        $fingerprint = $this->calculateFingerprint(['prop' => $item]);
        $listFingerprint = $this->calculateFingerprint(['prop' => $list]);

        // loads the list and its items
        $this->assertSame([$item], $list->getTodoItems()->toArray());

        $this->assertSame($fingerprint, $this->calculateFingerprint(['prop' => $item]));
        $this->assertSame($listFingerprint, $this->calculateFingerprint(['prop' => $list]));

        $item->setTodoList($entityManager->find(TodoListFixtureEntity::class, $otherList->id));

        $this->assertNotSame($fingerprint, $this->calculateFingerprint(['prop' => $item]));
    }

    public function testFingerprintDependsOnTheFieldsOfEmbeddables(): void
    {
        $entityManager = self::getContainer()->get('doctrine')->getManager();
        $entity = new Entity2();
        $entity->embedded1 = new Embeddable1('foo');
        $entity->embedded2 = new Embeddable2('bar');
        $entityManager->persist($entity);
        $entityManager->flush();

        $fingerprint = $this->calculateFingerprint(['prop' => $entity]);

        $entity->embedded1->name = 'baz';
        $this->assertNotSame($fingerprint, $fingerprint = $this->calculateFingerprint(['prop' => $entity]));

        $entity->embedded2 = new Embeddable2('baz');
        $this->assertNotSame($fingerprint, $this->calculateFingerprint(['prop' => $entity]));
    }

    public function testFingerprintDependsOnThePropertiesOfObjects(): void
    {
        $fingerprint = $this->calculateFingerprint(['price' => new Money(500, 'CAD')]);

        $this->assertSame($fingerprint, $this->calculateFingerprint(['price' => new Money(500, 'CAD')]));
        $this->assertNotSame($fingerprint, $this->calculateFingerprint(['price' => new Money(500, 'USD')]));
    }

    private function calculateFingerprint(array $inputProps): string
    {
        $metadata = $this->createStub(LiveComponentMetadata::class);
        $metadata->method('getOnlyPropsThatAcceptUpdatesFromParent')->willReturnArgument(0);

        return $this->getFingerprintCalculator()->calculateFingerprint($inputProps, $metadata);
    }

    private function getFingerprintCalculator(): FingerprintCalculator
    {
        return self::getContainer()->get('ux.live_component.fingerprint_calculator');
    }
}
