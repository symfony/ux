<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Autocomplete\Tests\Integration\Doctrine;

use Doctrine\ORM\EntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\UX\Autocomplete\Doctrine\EntitySearchUtil;
use Symfony\UX\Autocomplete\Tests\Fixtures\Entity\Product;
use Symfony\UX\Autocomplete\Tests\Fixtures\Factory\CategoryFactory;
use Symfony\UX\Autocomplete\Tests\Fixtures\Factory\CategoryTagFactory;
use Symfony\UX\Autocomplete\Tests\Fixtures\Factory\ProductFactory;
use Symfony\UX\Autocomplete\Tests\Fixtures\Factory\ProductTagFactory;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

class EntitySearchUtilTest extends KernelTestCase
{
    use Factories;
    use ResetDatabase;

    public function testItCreatesBasicStringSearchQuery(): void
    {
        $prod1 = ProductFactory::createOne(['name' => 'bar prod1']);
        $prod2 = ProductFactory::createOne(['name' => 'foo prod2']);
        ProductFactory::createOne(['name' => 'baz thing3']);
        $prod4 = ProductFactory::createOne(['description' => 'all about prod 4']);

        $results = $this->callAddSearchClass('prod');
        $this->assertSame([$prod1, $prod2, $prod4], $results);
    }

    public function testItSearchesOnCorrectFields(): void
    {
        $prod1 = ProductFactory::createOne(['name' => 'bar prod1']);
        ProductFactory::createOne(['description' => 'foo prod2']);

        $results = $this->callAddSearchClass('prod', ['name']);
        $this->assertSame([$prod1], $results);
    }

    public function testItCanSearchOnRelationFields(): void
    {
        $category1 = CategoryFactory::createOne(['name' => 'foods']);
        $category2 = CategoryFactory::createOne(['name' => 'toys']);
        $prod1 = ProductFactory::createOne(['name' => 'pizza', 'category' => $category1]);
        $prod2 = ProductFactory::createOne(['name' => 'toy food', 'category' => $category2]);
        ProductFactory::createOne(['name' => 'puzzle', 'category' => $category2]);

        $results = $this->callAddSearchClass('food', ['name', 'category.name']);
        $this->assertSame([$prod1, $prod2], $results);
    }

    public function testItCanSearchOnDeeplyNestedRelationFields(): void
    {
        $foods = CategoryFactory::createOne(['name' => 'foods']);
        $toys = CategoryFactory::createOne(['name' => 'toys']);
        $pizza = ProductFactory::createOne(['name' => 'pizza', 'category' => $foods]);
        $pasta = ProductFactory::createOne(['name' => 'pasta', 'category' => $foods]);
        $puzzle = ProductFactory::createOne(['name' => 'puzzle', 'category' => $toys]);
        ProductTagFactory::createOne(['name' => 'italian', 'products' => [$pizza]]);
        ProductTagFactory::createOne(['name' => 'wood', 'products' => [$puzzle]]);

        $this->assertSame([$pizza, $pasta], $this->callAddSearchClass('italian', ['category.products.tags.name']));
    }

    public function testItJoinsNestedRelationsFromTheirParentPath(): void
    {
        $foods = CategoryFactory::createOne(['name' => 'foods']);
        ProductFactory::createOne(['name' => 'pizza', 'category' => $foods]);
        CategoryTagFactory::createOne(['name' => 'secret', 'categories' => [$foods]]);

        /** @var EntityRepository $repository */
        $repository = self::getContainer()->get('doctrine')->getRepository(Product::class);
        // an alias that has the name of an intermediate association of the searchable field
        $queryBuilder = $repository->createQueryBuilder('prod')->leftJoin('prod.category', 'products');

        self::getContainer()->get('ux.autocomplete.entity_search_util')->addSearchClause($queryBuilder, 'secret', Product::class, ['category.products.tags.name']);

        $this->assertSame([], $queryBuilder->getQuery()->execute());
    }

    public function testItEscapesLikeWildcardsInTheQuery(): void
    {
        $percent = ProductFactory::createOne(['name' => '100% legit']);
        $underscore = ProductFactory::createOne(['name' => 'foo_bar']);
        $backslash = ProductFactory::createOne(['name' => 'a\\b literal']);
        $bang = ProductFactory::createOne(['name' => 'wow! deal']);
        ProductFactory::createOne(['name' => 'unrelated thing']);

        // a literal "%" must match only the row that actually contains "%",
        // not every row (which is what an unescaped LIKE wildcard would do)
        $this->assertSame([$percent], $this->callAddSearchClass('%'));

        // same for "_"
        $this->assertSame([$underscore], $this->callAddSearchClass('_'));

        // a literal "\" must be treated as data, not as the LIKE escape char
        $this->assertSame([$backslash], $this->callAddSearchClass('a\\b'));

        // the LIKE escape char itself ("!") must be treated as data
        $this->assertSame([$bang], $this->callAddSearchClass('wow!'));

        // a normal substring search still works
        $this->assertSame([$percent], $this->callAddSearchClass('legit'));
    }

    /**
     * @return array<Product>
     */
    private function callAddSearchClass(string $search, ?array $searchableProperties = null): array
    {
        /** @var ManagerRegistry $registry */
        $registry = self::getContainer()->get('doctrine');
        /** @var EntityRepository $repository */
        $repository = $registry->getRepository(Product::class);
        $queryBuilder = $repository->createQueryBuilder('prod');

        /** @var EntitySearchUtil $searchUtil */
        $searchUtil = self::getContainer()->get('ux.autocomplete.entity_search_util');
        $searchUtil->addSearchClause(
            $queryBuilder,
            $search,
            Product::class,
            $searchableProperties
        );

        return $queryBuilder->getQuery()->execute();
    }
}
