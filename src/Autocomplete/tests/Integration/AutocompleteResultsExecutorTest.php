<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Autocomplete\Tests\Integration;

use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\UX\Autocomplete\AutocompleteResultsExecutor;
use Symfony\UX\Autocomplete\Form\WrappedEntityTypeAutocompleter;
use Symfony\UX\Autocomplete\Tests\Fixtures\Autocompleter\CustomAttributesProductAutocompleter;
use Symfony\UX\Autocomplete\Tests\Fixtures\Entity\Category;
use Symfony\UX\Autocomplete\Tests\Fixtures\Factory\CategoryFactory;
use Symfony\UX\Autocomplete\Tests\Fixtures\Factory\ProductFactory;
use Symfony\UX\Autocomplete\Tests\Fixtures\Form\CategoryNoChoiceLabelAutocompleteType;
use Symfony\UX\Autocomplete\Tests\Fixtures\Kernel;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

class AutocompleteResultsExecutorTest extends KernelTestCase
{
    use Factories;
    use ResetDatabase;

    public function testItReturnsExtraAttributes(): void
    {
        $kernel = new Kernel('test', true);
        $kernel->disableForms();
        $kernel->boot();

        $product = ProductFactory::createOne(['name' => 'Foo']);

        /** @var AutocompleteResultsExecutor $executor */
        $executor = $kernel->getContainer()->get('public.results_executor');
        $autocompleter = $kernel->getContainer()->get(CustomAttributesProductAutocompleter::class);
        $data = $executor->fetchResults($autocompleter, '', 1);
        $this->assertCount(1, $data->results);
        $this->assertSame(['disabled' => true, 'value' => $product->getId(), 'text' => 'Foo'], $data->results[0]);
    }

    public function testItQueriesTheEntityManagerOfTheField(): void
    {
        CategoryFactory::createOne(['name' => 'default category']);

        $configuration = self::getContainer()->get('doctrine')->getManager()->getConfiguration();
        $entityManager = new EntityManager(DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true], $configuration), $configuration);
        new SchemaTool($entityManager)->createSchema([$entityManager->getClassMetadata(Category::class)]);
        $entityManager->persist(new Category()->setName('other category')->setCode('other'));
        $entityManager->flush();

        $autocompleter = new WrappedEntityTypeAutocompleter(
            CategoryNoChoiceLabelAutocompleteType::class,
            self::getContainer()->get('form.factory'),
            self::getContainer()->get('ux.autocomplete.entity_metadata_factory'),
            self::getContainer()->get('property_accessor'),
            self::getContainer()->get('ux.autocomplete.entity_search_util'),
        );
        $autocompleter->setOptions(['em' => $entityManager]);

        $results = self::getContainer()->get('public.results_executor')->fetchResults($autocompleter, '', 1);
        $this->assertSame(['other category'], array_column($results->results, 'text'));
    }
}
