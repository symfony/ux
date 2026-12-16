<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\LiveComponent\Hydration;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping\ClassMetadata;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\Mapping\MappingException;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\Uid\AbstractUid;
use Symfony\UX\LiveComponent\Exception\HydrationException;

/**
 * Handles hydration of Doctrine entities.
 *
 * @internal
 */
class DoctrineEntityHydrationExtension implements HydrationExtensionInterface
{
    /**
     * Doctrine does not cache getManagerForClass(), which every (de)hydration needs.
     *
     * @var array<string, ObjectManager|null>
     */
    private array $objectManagers = [];

    /**
     * @param ManagerRegistry[] $managerRegistries
     */
    public function __construct(
        private iterable $managerRegistries,
    ) {
    }

    public function supports(string $className): bool
    {
        return null !== $this->objectManagerFor($className);
    }

    public function hydrate(mixed $value, string $className): ?object
    {
        // an empty array means a non-persisted entity
        // we support instantiating with no constructor args
        if (\is_array($value) && 0 === \count($value)) {
            $class = $this->objectManagerFor($className)->getClassMetadata($className)->getName();

            return new $class();
        }

        // e.g. an empty string
        if (!$value) {
            return null;
        }

        // Doctrine turns a list into an "IN ()" condition, which would load every matching entity
        if (\is_array($value) && array_filter($value, \is_array(...))) {
            throw new HydrationException(\sprintf('Invalid identifier sent for entity "%s".', $className));
        }

        // $data is a single identifier or array of identifiers
        if (\is_scalar($value) || \is_array($value)) {
            return $this->objectManagerFor($className)->find($className, $value);
        }

        throw new \InvalidArgumentException(\sprintf('Cannot hydrate Doctrine entity "%s". Value of type "%s" is not supported.', $className, get_debug_type($value)));
    }

    public function dehydrate(object $object): mixed
    {
        $id = $this
            ->objectManagerFor($class = $object::class)
            ->getClassMetadata($class)
            ->getIdentifierValues($object)
        ;

        // Dehydrate ID values in case they are other entities or UIDs
        $id = array_map(fn ($id) => match (true) {
            $id instanceof AbstractUid => (string) $id,
            \is_object($id) && $this->supports($id::class) => $this->dehydrate($id),
            default => $id,
        }, $id);

        switch (\count($id)) {
            case 0:
                // a non-persisted entity
                return [];
            case 1:
                return array_values($id)[0];
        }

        // composite id
        return $id;
    }

    /**
     * Returns the fields of an entity and the identifier of its to-one associations, which don't depend on what the entity manager has loaded.
     *
     * @return array{0: class-string, 1: mixed}
     */
    public function dehydrateForFingerprint(object $object): array
    {
        $om = $this->objectManagerFor($object::class);
        $metadata = $om->getClassMetadata($object::class);

        if (!$metadata instanceof ClassMetadata) {
            return [$metadata->getName(), $this->dehydrate($object)];
        }

        // reading the fields of a lazy object doesn't initialize it
        $om->initializeObject($object);

        $data = [];
        foreach ($metadata->getFieldNames() as $field) {
            $data[$field] = $metadata->getFieldValue($object, $field);
        }

        foreach ($metadata->getAssociationNames() as $association) {
            if ($metadata->isSingleValuedAssociation($association) && !$metadata->isAssociationInverseSide($association)) {
                $target = $metadata->getFieldValue($object, $association);
                $data[$association] = null !== $target ? $this->dehydrate($target) : null;
            }
        }

        return [$metadata->getName(), $data];
    }

    private function objectManagerFor(string $class): ?ObjectManager
    {
        if (\array_key_exists($class, $this->objectManagers)) {
            return $this->objectManagers[$class];
        }

        return $this->objectManagers[$class] = $this->lookUpObjectManager($class);
    }

    private function lookUpObjectManager(string $class): ?ObjectManager
    {
        if (!class_exists($class) && !interface_exists($class)) {
            return null;
        }

        foreach ($this->managerRegistries as $registry) {
            if ($om = $registry->getManagerForClass($class)) {
                return self::ensureManagedObject($om, $class);
            }

            // an interface mapped with "resolve_target_entities" belongs to the manager that resolves its metadata
            if (interface_exists($class)) {
                foreach ($registry->getManagers() as $om) {
                    try {
                        $om->getClassMetadata($class);
                    } catch (MappingException) {
                        continue;
                    }

                    return self::ensureManagedObject($om, $class);
                }
            }
        }

        return null;
    }

    /**
     * Ensure the $class is not embedded or a mapped superclass.
     */
    private static function ensureManagedObject(ObjectManager $om, string $class): ?ObjectManager
    {
        if (!$om instanceof EntityManagerInterface) {
            // todo might need to add some checks once ODM support is added
            return $om;
        }

        $metadata = $om->getClassMetadata($class);

        if ($metadata->isEmbeddedClass || $metadata->isMappedSuperclass) {
            return null;
        }

        return $om;
    }
}
