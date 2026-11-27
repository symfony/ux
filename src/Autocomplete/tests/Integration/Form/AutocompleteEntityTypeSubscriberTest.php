<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Autocomplete\Tests\Integration\Form;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\UX\Autocomplete\Tests\Fixtures\Factory\CategoryFactory;
use Symfony\UX\Autocomplete\Tests\Fixtures\Form\LegacyCategoriesAutocompleteType;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

class AutocompleteEntityTypeSubscriberTest extends KernelTestCase
{
    use Factories;
    use ResetDatabase;

    /**
     * @group legacy
     */
    public function testMultipleFieldSubmittedWithStringLoadsNoChoices()
    {
        CategoryFactory::createMany(3);
        $form = self::getContainer()->get('form.factory')->create(LegacyCategoriesAutocompleteType::class, null, ['csrf_protection' => false]);

        $form->submit(['autocomplete' => 'abc']);

        $this->assertSame([], $form->get('autocomplete')->getConfig()->getOption('choices'));
    }

    /**
     * @group legacy
     */
    public function testMultipleFieldSubmittedWithIdsLoadsTheirChoices()
    {
        $categories = CategoryFactory::createMany(3);
        $form = self::getContainer()->get('form.factory')->create(LegacyCategoriesAutocompleteType::class, null, ['csrf_protection' => false]);

        $form->submit(['autocomplete' => [(string) $categories[0]->getId()]]);

        $this->assertCount(1, $form->get('autocomplete')->getConfig()->getOption('choices'));
    }
}
