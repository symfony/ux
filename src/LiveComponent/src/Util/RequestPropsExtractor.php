<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\LiveComponent\Util;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\TypeInfo\Type;
use Symfony\Component\TypeInfo\Type\ArrayShapeType;
use Symfony\Component\TypeInfo\Type\BuiltinType;
use Symfony\Component\TypeInfo\Type\CollectionType;
use Symfony\Component\TypeInfo\TypeIdentifier;
use Symfony\UX\LiveComponent\Exception\HydrationException;
use Symfony\UX\LiveComponent\LiveComponentHydrator;
use Symfony\UX\LiveComponent\Metadata\LiveComponentMetadata;
use Symfony\UX\LiveComponent\Metadata\LivePropMetadata;

/**
 * @author Nicolas Rigaud <squrious@protonmail.com>
 *
 * @internal
 */
final class RequestPropsExtractor
{
    public function __construct(private readonly LiveComponentHydrator $hydrator)
    {
    }

    /**
     * Extracts relevant props parameters from the current URL and hydrates them.
     */
    public function extract(Request $request, LiveComponentMetadata $metadata, object $component): array
    {
        $parameters = array_merge($request->attributes->all(), $request->query->all());

        if (empty($parameters)) {
            return [];
        }

        // props mapped to the path read the route parameter when there is one
        $pathParameters = array_merge($request->query->all(), $request->attributes->all());

        $data = [];

        foreach ($metadata->getAllLivePropsMetadata($component) as $livePropMetadata) {
            if ($queryMapping = $livePropMetadata->urlMapping()) {
                $frontendName = $livePropMetadata->calculateFieldName($component, $livePropMetadata->getName());
                if (null !== ($value = ($queryMapping->mapPath ? $pathParameters : $parameters)[$queryMapping->as ?? $frontendName] ?? null)) {
                    if ('' === $value) {
                        $type = $livePropMetadata->getType();
                        if (null !== $type && (!$type->isSatisfiedBy(static fn (Type $t): bool => $t instanceof BuiltinType) || $type->isIdentifiedBy(TypeIdentifier::ARRAY))) {
                            // Cast empty string to empty array for objects and arrays
                            $value = [];
                        }
                    }

                    try {
                        $hydratedValue = $this->hydrator->hydrateValue($value, $livePropMetadata, $component);

                        if ($this->isValueTypeConsistent($hydratedValue, $livePropMetadata)) {
                            // Only set data if hydrated value type is consistent with prop metadata type
                            $data[$livePropMetadata->getName()] = $hydratedValue;
                        }
                    } catch (HydrationException) {
                        // Skip hydration errors (e.g. with objects)
                    }
                }
            }
        }

        return $data;
    }

    private function isValueTypeConsistent(mixed $value, LivePropMetadata $livePropMetadata): bool
    {
        $type = $livePropMetadata->getType();

        return null === $type || $this->accepts($type, $value);
    }

    /**
     * Checks the documented type of an array against what a URL can carry.
     *
     * Its items are strings, even for an "int[]", and it has no key for an empty array or a null.
     */
    private function accepts(Type $type, mixed $value): bool
    {
        return $type->accepts($value) || $type->isSatisfiedBy(fn (Type $t): bool => match (true) {
            \is_string($value) => $t instanceof BuiltinType && $t->getTypeIdentifier()->isScalar(),
            \is_array($value) => $t instanceof CollectionType && $this->acceptsItems($t, $value),
            default => false,
        });
    }

    private function acceptsItems(CollectionType $type, array $value): bool
    {
        if ($type->isList() && !array_is_list($value)) {
            return false;
        }

        foreach ($value as $key => $item) {
            $itemType = match (true) {
                $type instanceof ArrayShapeType => $type->getShape()[$key]['type'] ?? $type->getExtraValueType(),
                // PHP turns numeric string keys into integers
                \is_int($key), $type->getCollectionKeyType()->accepts($key) => $type->getCollectionValueType(),
                default => null,
            };

            if (null === $itemType || !$this->accepts($itemType, $item)) {
                return false;
            }
        }

        return true;
    }
}
