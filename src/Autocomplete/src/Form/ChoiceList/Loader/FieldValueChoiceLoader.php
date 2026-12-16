<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Autocomplete\Form\ChoiceList\Loader;

use Symfony\Bridge\Doctrine\Form\ChoiceList\EntityLoaderInterface;
use Symfony\Component\Form\ChoiceList\ChoiceListInterface;
use Symfony\Component\Form\ChoiceList\Loader\ChoiceLoaderInterface;

/**
 * Loads the choices of the given values with a query on the field the values are read from.
 *
 * @internal
 */
final class FieldValueChoiceLoader implements ChoiceLoaderInterface
{
    public function __construct(
        private readonly ChoiceLoaderInterface $decorated,
        private readonly EntityLoaderInterface $entityLoader,
        private readonly string $field,
    ) {
    }

    public function loadChoiceList(?callable $value = null): ChoiceListInterface
    {
        return $this->decorated->loadChoiceList($value);
    }

    public function loadChoicesForValues(array $values, ?callable $value = null): array
    {
        if (!$values || null === $value) {
            return $this->decorated->loadChoicesForValues($values, $value);
        }

        $objectsByValue = [];
        foreach ($this->entityLoader->getEntitiesByIds($this->field, $values) as $object) {
            $objectsByValue[(string) $value($object)] = $object;
        }

        $choices = [];
        foreach ($values as $i => $givenValue) {
            if (isset($objectsByValue[$givenValue])) {
                $choices[$i] = $objectsByValue[$givenValue];
            }
        }

        return $choices;
    }

    public function loadValuesForChoices(array $choices, ?callable $value = null): array
    {
        return $this->decorated->loadValuesForChoices($choices, $value);
    }
}
