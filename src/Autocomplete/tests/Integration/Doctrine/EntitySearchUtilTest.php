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
use Symfony\UX\Autocomplete\Tests\Fixtures\Factory\ProductFactory;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

class EntitySearchUtilTest extends KernelTestCase
{
    use Factories;
    use ResetDatabase;

    public function testItCreatesBasicStringSearchQuery()
    {
        $prod1 = ProductFactory::createOne(['name' => 'bar prod1']);
        $prod2 = ProductFactory::createOne(['name' => 'foo prod2']);
        ProductFactory::createOne(['name' => 'baz thing3']);
        $prod4 = ProductFactory::createOne(['description' => 'all about prod 4']);

        $results = $this->callAddSearchClass('prod');
        $this->assertSame([$prod1, $prod2, $prod4], $results);
    }

    public function testItSearchesOnCorrectFields()
    {
        $prod1 = ProductFactory::createOne(['name' => 'bar prod1']);
        ProductFactory::createOne(['description' => 'foo prod2']);

        $results = $this->callAddSearchClass('prod', ['name']);
        $this->assertSame([$prod1], $results);
    }

    public function testItCanSearchOnRelationFields()
    {
        $category1 = CategoryFactory::createOne(['name' => 'foods']);
        $category2 = CategoryFactory::createOne(['name' => 'toys']);
        $prod1 = ProductFactory::createOne(['name' => 'pizza', 'category' => $category1]);
        $prod2 = ProductFactory::createOne(['name' => 'toy food', 'category' => $category2]);
        ProductFactory::createOne(['name' => 'puzzle', 'category' => $category2]);

        $results = $this->callAddSearchClass('food', ['name', 'category.name']);
        $this->assertSame([$prod1, $prod2], $results);
    }

    public function testItEscapesLikeWildcardsInTheQuery()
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
     * @dataProvider provideSignedIntegerSearches
     */
    public function testItSearchesSignedIntegerFields(string $query, string $field, array $expected): void
    {
        ProductFactory::createOne(['name' => 'Credit', 'price' => -12, 'category' => CategoryFactory::new(['sortOrder' => -32768])]);
        ProductFactory::createOne(['name' => 'Debit', 'price' => 12, 'category' => CategoryFactory::new(['sortOrder' => 32767])]);

        $results = $this->callAddSearchClass($query, [$field, 'name']);
        $this->assertSame($expected, array_map(static fn (Product $product) => $product->getName(), $results));
    }

    public static function provideSignedIntegerSearches(): iterable
    {
        yield 'negative integer' => ['-12', 'price', ['Credit']];
        yield 'smallint minimum' => ['-32768', 'category.sortOrder', ['Credit']];
        yield 'positive integer' => ['12', 'price', ['Debit']];
        yield 'smallint maximum' => ['32767', 'category.sortOrder', ['Debit']];
        yield 'decimal' => ['-12.0', 'price', []];
        yield 'plus sign' => ['+12', 'price', []];
        yield 'repeated minus' => ['--12', 'price', []];
        yield 'smallint underflow' => ['-32769', 'category.sortOrder', []];
        yield 'integer underflow' => ['-2147483649', 'price', []];
        yield 'text' => ['credit', 'price', ['Credit']];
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
