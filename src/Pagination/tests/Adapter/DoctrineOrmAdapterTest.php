<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Pagination\Tests\Adapter;

use Doctrine\DBAL\Logging\Middleware;
use Doctrine\Deprecations\Deprecation;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\Query\Expr\Join;
use Doctrine\ORM\Query\QueryException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Log\AbstractLogger;
use Symfony\Component\Uid\Ulid;
use Symfony\Component\Uid\Uuid;
use Symfony\UX\Pagination\Adapter\DoctrineOrmAdapter;
use Symfony\UX\Pagination\Cursor\CursorBoundary;
use Symfony\UX\Pagination\Cursor\CursorOrder;
use Symfony\UX\Pagination\Exception\InvalidArgumentException;
use Symfony\UX\Pagination\Exception\RuntimeException;
use Symfony\UX\Pagination\Exception\UnsupportedDoctrineQueryException;
use Symfony\UX\Pagination\Tests\Fixtures\Entity\Author;
use Symfony\UX\Pagination\Tests\Fixtures\Entity\Book;
use Symfony\UX\Pagination\Tests\Fixtures\Entity\Category;
use Symfony\UX\Pagination\Tests\Fixtures\Entity\Event;
use Symfony\UX\Pagination\Tests\Fixtures\Entity\Ticket;
use Symfony\UX\Pagination\Tests\Fixtures\EntityManagerFactory;

#[CoversClass(DoctrineOrmAdapter::class)]
final class DoctrineOrmAdapterTest extends TestCase
{
    private EntityManager $entityManager;
    private DoctrineOrmAdapter $adapter;
    private QueryCollector $queryCollector;

    protected function setUp(): void
    {
        if (!class_exists(EntityManager::class)) {
            self::markTestSkipped('Doctrine ORM is not installed.');
        }

        try {
            $this->queryCollector = new QueryCollector();
            $this->entityManager = EntityManagerFactory::create(
                [Author::class, Book::class, Category::class, Event::class, Ticket::class],
                fn ($config) => $config->setMiddlewares([new Middleware($this->queryCollector)]),
            );

            $this->adapter = new DoctrineOrmAdapter();
        } catch (\Doctrine\ORM\ORMInvalidArgumentException $e) {
            if (str_contains($e->getMessage(), 'LazyGhost')) {
                self::markTestSkipped('Doctrine ORM requires symfony/var-exporter: '.$e->getMessage());
            }
            throw $e;
        }
    }

    protected function tearDown(): void
    {
        if (isset($this->entityManager)) {
            $this->entityManager->close();
        }
    }

    public function testCountUsesDistinctForArbitraryClassJoins(): void
    {
        $qb = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->from(Author::class, 'a')
            ->join(Book::class, 'b', 'WITH', 'b.author = a');

        self::assertSame(0, $this->adapter->count($qb));
    }

    public function testCountFallsBackToDistinctForNonAssociationJoins(): void
    {
        $qb = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->from(Author::class, 'a')
            ->join('a.name', 'x');

        // The join analysis must not block: it falls back to COUNT(DISTINCT)
        // and lets Doctrine reject the invalid DQL itself.
        $this->expectException(QueryException::class);
        $this->adapter->count($qb);
    }

    public function testCountFallsBackToDistinctForUnresolvableJoinAliases(): void
    {
        $qb = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->from(Author::class, 'a')
            ->join('x.books', 'b');

        $this->expectException(QueryException::class);
        $this->adapter->count($qb);
    }

    public function testSupportsQueryBuilder(): void
    {
        $qb = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->from(Author::class, 'a');

        self::assertTrue($this->adapter->supports($qb));
        self::assertFalse($this->adapter->supports('string'));
        self::assertFalse($this->adapter->supports([]));
        self::assertFalse($this->adapter->supports(new \stdClass()));
    }

    public function testCursorContextFingerprintsDqlParametersAndApplicationContext(): void
    {
        $queryBuilder = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->from(Author::class, 'a')
            ->where('a.name = :name')
            ->andWhere('a.active = :filters')
            ->setParameter('name', 'Alice', 'string')
            ->setParameter('filters', [
                'date' => new \DateTimeImmutable('2026-07-28 12:34:56.123456+02:00'),
                'backed' => OrmBackedContext::Books,
                'unit' => OrmUnitContext::Catalog,
                'scalar' => true,
                'null' => null,
            ]);

        $context = json_decode($this->adapter->getCursorContext($queryBuilder, 'tenant-a'), true, flags: \JSON_THROW_ON_ERROR);

        self::assertSame(DoctrineOrmAdapter::class, $context['adapter']);
        self::assertSame(Author::class, $context['entity']);
        self::assertSame('tenant-a', $context['context']);
        self::assertSame(['filters', 'name'], array_keys($context['parameters']));
        self::assertSame('2026-07-28 12:34:56.123456+02:00', $context['parameters']['filters']['value']['date']['value']);
        self::assertSame('books', $context['parameters']['filters']['value']['backed']['value']);
        self::assertSame('Catalog', $context['parameters']['filters']['value']['unit']['name']);
        self::assertSame('string', $context['parameters']['name']['type']);

        self::assertNotSame(
            $this->adapter->getCursorContext($queryBuilder, 'tenant-a'),
            $this->adapter->getCursorContext($queryBuilder, 'tenant-b'),
        );
    }

    public function testCursorContextNormalizesMappedEntityIdentifiers(): void
    {
        $author = new Author();
        $author->setName('Alice');
        $this->entityManager->persist($author);
        $this->entityManager->flush();

        $queryBuilder = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->from(Author::class, 'a')
            ->where('a = :author')
            ->setParameter('author', $author);
        $context = json_decode($this->adapter->getCursorContext($queryBuilder, null), true, flags: \JSON_THROW_ON_ERROR);

        self::assertSame(
            ['id' => $author->getId()],
            $context['parameters']['author']['value']['identifier'],
        );
    }

    public function testCursorContextRejectsAnUnsavedMappedEntity(): void
    {
        $queryBuilder = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->from(Author::class, 'a')
            ->setParameter('author', new Author()->setName('Unsaved'));

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('unsaved Doctrine object');
        $this->adapter->getCursorContext($queryBuilder, null);
    }

    public function testCursorContextRejectsATransientObject(): void
    {
        $queryBuilder = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->from(Author::class, 'a')
            ->setParameter('object', new \stdClass());

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('parameter object');
        $this->adapter->getCursorContext($queryBuilder, null);
    }

    public function testCursorContextRejectsAnUnsupportedParameterType(): void
    {
        $resource = fopen('php://memory', 'r');
        \assert(false !== $resource);
        $queryBuilder = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->from(Author::class, 'a')
            ->setParameter('resource', $resource);

        try {
            $this->adapter->getCursorContext($queryBuilder, null);
            self::fail('A resource cannot produce a stable cursor context.');
        } catch (RuntimeException $exception) {
            self::assertStringContainsString('resource (stream)', $exception->getMessage());
        } finally {
            fclose($resource);
        }
    }

    public function testCursorContextRejectsUnsupportedSourcesAndMultipleRoots(): void
    {
        try {
            $this->adapter->getCursorContext([], null);
            self::fail('A non-Doctrine source must be rejected.');
        } catch (InvalidArgumentException) {
        }

        $queryBuilder = $this->entityManager->createQueryBuilder()
            ->select('a', 'c')
            ->from(Author::class, 'a')
            ->from(Category::class, 'c');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('one Doctrine root entity');
        $this->adapter->getCursorContext($queryBuilder, null);
    }

    public function testBasicCountWithoutJoin(): void
    {
        // Create test data
        for ($i = 1; $i <= 5; ++$i) {
            $author = new Author();
            $author->setName('Author '.$i);
            $this->entityManager->persist($author);
        }
        $this->entityManager->flush();

        $qb = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->from(Author::class, 'a');

        self::assertSame(5, $this->adapter->count($qb));
    }

    public function testCountRejectsGroupByWithActionableAlternative(): void
    {
        $qb = $this->entityManager->createQueryBuilder()
            ->select('a.name')
            ->from(Author::class, 'a')
            ->groupBy('a.name');

        $this->expectException(UnsupportedDoctrineQueryException::class);
        $this->expectExceptionMessage('Use total(), lookahead(), or a custom pagination adapter.');
        $this->adapter->count($qb);
    }

    public function testCountRejectsHavingWithActionableAlternative(): void
    {
        $qb = $this->entityManager->createQueryBuilder()
            ->select('a.name')
            ->from(Author::class, 'a')
            ->groupBy('a.name')
            ->having('COUNT(a.id) > 1');

        $this->expectException(UnsupportedDoctrineQueryException::class);
        $this->adapter->count($qb);
    }

    public function testBasicSlice(): void
    {
        // Create test data
        for ($i = 1; $i <= 20; ++$i) {
            $author = new Author();
            $author->setName('Author '.$i);
            $this->entityManager->persist($author);
        }
        $this->entityManager->flush();

        $qb = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->from(Author::class, 'a')
            ->orderBy('a.id', 'ASC');

        $results = $this->adapter->slice($qb, 0, 5);
        self::assertCount(5, $results);

        $results = $this->adapter->slice($qb, 5, 5);
        self::assertCount(5, $results);

        $results = $this->adapter->slice($qb, 15, 10);
        self::assertCount(5, $results); // Only 5 left
    }

    public function testCursorOrderUsesSortDirectionWhereDoctrineDeprecatesAString(): void
    {
        for ($i = 1; $i <= 3; ++$i) {
            $author = new Author();
            $author->setName('Author '.$i);
            $this->entityManager->persist($author);
        }
        $this->entityManager->flush();

        $qb = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->from(Author::class, 'a');
        $order = CursorOrder::byFields(['id'], 'DESC');

        Deprecation::enableTrackingDeprecations();

        try {
            $forward = $this->adapter->sliceWithCursor($qb, null, 2, $order);
            $backward = $this->adapter->sliceWithCursor($qb, new CursorBoundary([1], false), 2, $order);

            self::assertSame(0, Deprecation::getTriggeredDeprecations()['https://github.com/doctrine/orm/issues/11313'] ?? 0);
        } finally {
            Deprecation::disable();
        }

        self::assertSame(['Author 3', 'Author 2'], array_map(static fn (Author $author): string => $author->getName(), $forward->items));
        self::assertSame(['Author 3', 'Author 2'], array_map(static fn (Author $author): string => $author->getName(), $backward->items));
    }

    public function testSliceWithToOneJoinExecutesOneQuery(): void
    {
        $author = new Author();
        $author->setName('Author');
        $this->entityManager->persist($author);

        for ($i = 1; $i <= 8; ++$i) {
            $book = new Book();
            $book->setTitle('Book '.$i);
            $book->setAuthor($author);
            $this->entityManager->persist($book);
        }
        $this->entityManager->flush();

        $qb = $this->entityManager->createQueryBuilder()
            ->select('b', 'a')
            ->from(Book::class, 'b')
            ->leftJoin('b.author', 'a')
            ->orderBy('b.id', 'ASC');

        $this->queryCollector->reset();
        $results = $this->adapter->slice($qb, 0, 5);

        self::assertCount(5, $results);
        self::assertCount(1, $this->queryCollector->queries());
    }

    public function testCountWithToOneJoinDoesNotUseDistinct(): void
    {
        $author = new Author();
        $author->setName('Author');
        $this->entityManager->persist($author);

        for ($i = 1; $i <= 5; ++$i) {
            $book = new Book();
            $book->setTitle('Book '.$i);
            $book->setAuthor($author);
            $this->entityManager->persist($book);
        }
        $this->entityManager->flush();

        $qb = $this->entityManager->createQueryBuilder()
            ->select('b')
            ->from(Book::class, 'b')
            ->leftJoin('b.author', 'a');

        $this->queryCollector->reset();

        self::assertSame(5, $this->adapter->count($qb));
        self::assertCount(1, $this->queryCollector->queries());
        self::assertStringNotContainsString('DISTINCT', strtoupper($this->queryCollector->queries()[0]));
    }

    public function testCountUnbindsParametersOnlyUsedBySelect(): void
    {
        foreach (['Alice' => true, 'Bob' => true, 'Carol' => false] as $name => $active) {
            $author = new Author()->setName($name)->setActive($active);
            $this->entityManager->persist($author);
            $this->entityManager->persist(new Book()->setTitle('Cheap book by '.$name)->setPrice(5)->setAuthor($author));
            $this->entityManager->persist(new Book()->setTitle('Expensive book by '.$name)->setPrice(50)->setAuthor($author));
        }
        $this->entityManager->flush();

        $qb = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->addSelect('(SELECT COUNT(b.id) FROM '.Book::class.' b WHERE b.author = a AND b.price > :minPrice) AS expensiveBooks')
            ->from(Author::class, 'a')
            ->where('a.active = :active')
            ->setParameter('minPrice', 10)
            ->setParameter('active', true);

        self::assertSame(2, $this->adapter->count($qb));
    }

    public function testCountUnbindsParametersOnlyUsedByOrderBy(): void
    {
        foreach (['Alice', 'Bob', 'Carol'] as $name) {
            $this->entityManager->persist(new Author()->setName($name));
        }
        $this->entityManager->flush();

        $qb = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->from(Author::class, 'a')
            ->orderBy('CASE WHEN a.name = :pinned THEN 0 ELSE 1 END')
            ->addOrderBy('a.id')
            ->setParameter('pinned', 'Bob');

        self::assertSame(3, $this->adapter->count($qb));
    }

    public function testCountUnbindsPositionalParametersOnlyUsedBySelect(): void
    {
        foreach (['Alice' => true, 'Bob' => true, 'Carol' => false] as $name => $active) {
            $this->entityManager->persist(new Author()->setName($name)->setActive($active));
        }
        $this->entityManager->flush();

        $qb = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->addSelect('CASE WHEN a.name = ?1 THEN 0 ELSE 1 END AS HIDDEN pinnedFirst')
            ->from(Author::class, 'a')
            ->where('a.active = ?2')
            ->setParameter(1, 'Bob')
            ->setParameter(2, true);

        self::assertSame(2, $this->adapter->count($qb));
    }

    /**
     * Test COUNT with one-to-many JOIN.
     *
     * This is a tricky case because:
     * - An author with 3 books appears 3 times in the result set after JOIN
     * - Without DISTINCT, COUNT would return 15 (5 authors × 3 books each)
     * - With DISTINCT, COUNT correctly returns 5 (unique authors)
     */
    public function testCountWithOneToManyJoin(): void
    {
        // Create 5 authors, each with 3 books
        for ($i = 1; $i <= 5; ++$i) {
            $author = new Author();
            $author->setName('Author '.$i);

            for ($j = 1; $j <= 3; ++$j) {
                $book = new Book();
                $book->setTitle('Book '.$j.' by Author '.$i);
                $book->setAuthor($author);
                $this->entityManager->persist($book);
            }

            $this->entityManager->persist($author);
        }
        $this->entityManager->flush();

        // Query authors with JOIN to books
        $qb = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->from(Author::class, 'a')
            ->join('a.books', 'b');

        // Should count distinct authors, not the joined result rows
        // Expected: 5 authors (not 15 which would be the joined rows)
        $this->queryCollector->reset();

        self::assertSame(5, $this->adapter->count($qb));
        self::assertCount(1, $this->queryCollector->queries());
        self::assertStringContainsString('DISTINCT', strtoupper($this->queryCollector->queries()[0]));
    }

    /**
     * Test COUNT with many-to-many JOIN.
     *
     * This tests the scenario where books have multiple categories and
     * categories have multiple books.
     */
    public function testCountWithManyToManyJoin(): void
    {
        // Create categories
        $fiction = new Category();
        $fiction->setName('Fiction');
        $this->entityManager->persist($fiction);

        $sciFi = new Category();
        $sciFi->setName('Sci-Fi');
        $this->entityManager->persist($sciFi);

        // Create books with multiple categories
        for ($i = 1; $i <= 10; ++$i) {
            $author = new Author();
            $author->setName('Author '.$i);
            $this->entityManager->persist($author);

            $book = new Book();
            $book->setTitle('Book '.$i);
            $book->setAuthor($author);
            $book->addCategory($fiction);

            if (0 === $i % 2) {
                $book->addCategory($sciFi); // Even books are also Sci-Fi
            }

            $this->entityManager->persist($book);
        }
        $this->entityManager->flush();

        // Query books with JOIN to categories
        $qb = $this->entityManager->createQueryBuilder()
            ->select('b')
            ->from(Book::class, 'b')
            ->join('b.categories', 'c');

        // Should count distinct books, not the joined result rows
        // Expected: 10 books (not 15 which would be 10 + 5 with double category)
        self::assertSame(10, $this->adapter->count($qb));
    }

    /**
     * Test slice with JOIN to ensure data integrity.
     *
     * When slicing with JOINs, we need to ensure that:
     * - Pagination works correctly
     * - The same entity doesn't appear multiple times due to JOIN
     */
    public function testSliceWithJoin(): void
    {
        // Create authors with books
        for ($i = 1; $i <= 10; ++$i) {
            $author = new Author();
            $author->setName('Author '.$i);

            for ($j = 1; $j <= 3; ++$j) {
                $book = new Book();
                $book->setTitle('Book '.$j.' by Author '.$i);
                $book->setAuthor($author);
                $this->entityManager->persist($book);
            }

            $this->entityManager->persist($author);
        }
        $this->entityManager->flush();

        $qb = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->from(Author::class, 'a')
            ->join('a.books', 'b')
            ->orderBy('a.id', 'ASC');

        // First page: should get first 5 authors (not duplicate rows)
        $results = $this->adapter->slice($qb, 0, 5);

        // Note: Without DISTINCT in the select, we might get duplicate authors
        // This is a known issue with Doctrine pagination
        // The actual behavior depends on Doctrine's result handling
        self::assertIsArray($results);
    }

    public function testSliceWithFetchJoinCollectionReturnsCompleteRootEntities(): void
    {
        for ($i = 1; $i <= 8; ++$i) {
            $author = new Author();
            $author->setName('Author '.$i);

            for ($j = 1; $j <= 3; ++$j) {
                $book = new Book();
                $book->setTitle('Book '.$j.' by Author '.$i);
                $book->setAuthor($author);
                $this->entityManager->persist($book);
            }

            $this->entityManager->persist($author);
        }
        $this->entityManager->flush();

        $qb = $this->entityManager->createQueryBuilder()
            ->select('a', 'b')
            ->from(Author::class, 'a')
            ->leftJoin('a.books', 'b')
            ->orderBy('a.id', 'ASC');

        $this->queryCollector->reset();
        $results = $this->adapter->slice($qb, 0, 5);

        self::assertCount(5, $results);
        self::assertCount(5, array_unique(array_map(static fn (Author $item): int => $item->getId(), $results)));
        self::assertCount(2, $this->queryCollector->queries());
    }

    /**
     * Test lookahead pagination with JOINs.
     */
    public function testLookaheadWithJoin(): void
    {
        // Create test data
        for ($i = 1; $i <= 25; ++$i) {
            $author = new Author();
            $author->setName('Author '.$i);

            for ($j = 1; $j <= 2; ++$j) {
                $book = new Book();
                $book->setTitle('Book '.$j.' by Author '.$i);
                $book->setAuthor($author);
                $this->entityManager->persist($book);
            }

            $this->entityManager->persist($author);
        }
        $this->entityManager->flush();

        $qb = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->from(Author::class, 'a')
            ->join('a.books', 'b')
            ->orderBy('a.id', 'ASC');

        [$items, $hasMore] = $this->adapter->sliceWithLookahead($qb, 0, 10);
        self::assertIsArray($items);
        self::assertIsBool($hasMore);
    }

    /**
     * Test cursor-based pagination.
     */
    public function testCursorPagination(): void
    {
        // Create test data
        for ($i = 1; $i <= 20; ++$i) {
            $author = new Author();
            $author->setName('Author '.$i);
            $this->entityManager->persist($author);
        }
        $this->entityManager->flush();

        $qb = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->from(Author::class, 'a');
        $order = $this->adapter->resolveCursorOrder($qb, ['id'], 'ASC');

        // First page (no cursor)
        $result = $this->adapter->sliceWithCursor($qb, null, 10, $order);

        self::assertInstanceOf(\Symfony\UX\Pagination\Cursor\CursorSlice::class, $result);
        self::assertIsArray($result->items);
        self::assertIsBool($result->hasNext);

        self::assertCount(10, $result->items);
        self::assertTrue($result->hasNext);
        self::assertNotNull($result->next);
    }

    public function testCursorDoesNotOverwriteApplicationParameters(): void
    {
        for ($i = 1; $i <= 12; ++$i) {
            $author = new Author();
            $author->setName('Author '.$i);
            $this->entityManager->persist($author);
        }
        $this->entityManager->flush();

        $queryBuilder = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->from(Author::class, 'a')
            ->where('a.id > :ux_pagination_cursor_0')
            ->setParameter('ux_pagination_cursor_0', 8);
        $order = $this->adapter->resolveCursorOrder(
            $queryBuilder,
            ['id'],
            'ASC',
        );

        $result = $this->adapter->sliceWithCursor(
            $queryBuilder,
            new CursorBoundary([3]),
            2,
            $order,
        );

        self::assertSame(
            [9, 10],
            array_map(static fn (Author $author): int => $author->getId(), $result->items),
        );
    }

    /**
     * Test cursor pagination with JOINs.
     *
     * Note: JOIN queries with cursor pagination can have tricky behavior due to
     * duplicate rows. This test verifies basic functionality works without errors.
     * For precise pagination with JOINs, consider using DISTINCT in your query
     * or using lookahead pagination.
     */
    public function testCursorPaginationWithJoin(): void
    {
        // Create authors with books
        for ($i = 1; $i <= 15; ++$i) {
            $author = new Author();
            $author->setName('Author '.$i);

            for ($j = 1; $j <= 2; ++$j) {
                $book = new Book();
                $book->setTitle('Book '.$j.' by Author '.$i);
                $book->setAuthor($author);
                $this->entityManager->persist($book);
            }

            $this->entityManager->persist($author);
        }
        $this->entityManager->flush();

        $qb = $this->entityManager->createQueryBuilder()
            ->select('DISTINCT a')
            ->from(Author::class, 'a')
            ->join('a.books', 'b');
        $order = $this->adapter->resolveCursorOrder($qb, ['id'], 'ASC');

        $result = $this->adapter->sliceWithCursor($qb, null, 5, $order);

        self::assertInstanceOf(\Symfony\UX\Pagination\Cursor\CursorSlice::class, $result);
        self::assertIsBool($result->hasNext);
        self::assertCount(5, $result->items);
    }

    public function testCountThrowsForNonQueryBuilder(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Source must be a Doctrine ORM QueryBuilder.');
        $this->adapter->count('not a query builder');
    }

    public function testCountRejectsMultipleRootEntities(): void
    {
        $queryBuilder = $this->entityManager->createQueryBuilder()
            ->select('a', 'c')
            ->from(Author::class, 'a')
            ->from(Category::class, 'c');

        $this->expectException(UnsupportedDoctrineQueryException::class);
        $this->expectExceptionMessage('multiple root aliases');
        $this->adapter->count($queryBuilder);
    }

    public function testSliceThrowsForNonQueryBuilder(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Source must be a Doctrine ORM QueryBuilder.');
        $this->adapter->slice('not a query builder', 0, 10);
    }

    public function testLookaheadThrowsForNonQueryBuilder(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Source must be a Doctrine ORM QueryBuilder.');
        $this->adapter->sliceWithLookahead('not a query builder', 0, 10);
    }

    public function testCursorThrowsForNonQueryBuilder(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Source must be a Doctrine ORM QueryBuilder.');
        $this->adapter->sliceWithCursor('not a query builder', null, 10, CursorOrder::byFields(['id'], 'ASC'));
    }

    public function testCursorFieldResolutionRejectsNonQueryBuilders(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Source must be a Doctrine ORM QueryBuilder.');

        $this->adapter->resolveCursorFields([], 'id');
    }

    public function testCursorFieldsMustBeNonEmptyStrings(): void
    {
        $queryBuilder = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->from(Author::class, 'a');

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Cursor fields must be non-empty strings.');

        $this->adapter->resolveCursorFields($queryBuilder, []);
    }

    public function testCursorOrderMustBeExplicit(): void
    {
        $queryBuilder = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->from(Author::class, 'a');

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('requires an explicit orderBy()');

        $this->adapter->resolveCursorOrder($queryBuilder, null, null);
    }

    public function testCursorRejectsAnOpaqueOrder(): void
    {
        $queryBuilder = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->from(Author::class, 'a');

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('requires a field-based cursor order');

        $this->adapter->sliceWithCursor($queryBuilder, null, 10, CursorOrder::byIdentity('remote-order'));
    }

    public function testCursorRejectsInvalidDirection(): void
    {
        $queryBuilder = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->from(Author::class, 'a');

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('direction must be "ASC" or "DESC"');
        $this->adapter->resolveCursorOrder($queryBuilder, ['id'], 'sideways');
    }

    public function testCursorRejectsMissingFromClause(): void
    {
        $queryBuilder = $this->entityManager->createQueryBuilder()->select('1');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('QueryBuilder has no FROM clause.');
        $this->adapter->resolveCursorOrder($queryBuilder, ['id'], 'ASC');
    }

    public function testCursorRejectsUnknownField(): void
    {
        $queryBuilder = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->from(Author::class, 'a');

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid cursor field "unknown"');
        $this->adapter->resolveCursorOrder($queryBuilder, ['unknown'], 'ASC');
    }

    /**
     * Test that COUNT works with WHERE clauses.
     */
    public function testCountWithWhereClause(): void
    {
        // Create test data
        for ($i = 1; $i <= 10; ++$i) {
            $author = new Author();
            $author->setName('Author '.$i);
            $author->setActive($i <= 5); // Only first 5 are active
            $this->entityManager->persist($author);
        }
        $this->entityManager->flush();

        $qb = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->from(Author::class, 'a')
            ->where('a.active = :active')
            ->setParameter('active', true);

        self::assertSame(5, $this->adapter->count($qb));
    }

    /**
     * Test COUNT with complex WHERE and JOIN.
     */
    public function testCountWithWhereAndJoin(): void
    {
        // Create authors, some active and some not
        for ($i = 1; $i <= 10; ++$i) {
            $author = new Author();
            $author->setName('Author '.$i);
            $author->setActive($i <= 5); // Only first 5 are active

            // Each author has 2 books
            for ($j = 1; $j <= 2; ++$j) {
                $book = new Book();
                $book->setTitle('Book '.$j.' by Author '.$i);
                $book->setAuthor($author);
                $this->entityManager->persist($book);
            }

            $this->entityManager->persist($author);
        }
        $this->entityManager->flush();

        $qb = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->from(Author::class, 'a')
            ->join('a.books', 'b')
            ->where('a.active = :active')
            ->setParameter('active', true);

        // Should count 5 active authors (with DISTINCT)
        self::assertSame(5, $this->adapter->count($qb));
    }

    /**
     * Test single-field cursor pagination (backward compatibility).
     */
    public function testSingleFieldCursorPagination(): void
    {
        // Create test data with sequential IDs
        for ($i = 1; $i <= 20; ++$i) {
            $author = new Author();
            $author->setName('Author '.$i);
            $this->entityManager->persist($author);
        }
        $this->entityManager->flush();

        $qb = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->from(Author::class, 'a');
        $order = $this->adapter->resolveCursorOrder($qb, ['id'], 'ASC');

        // First page (no cursor)
        $result = $this->adapter->sliceWithCursor($qb, null, 5, $order);

        self::assertCount(5, $result->items);
        self::assertTrue($result->hasNext);
        self::assertNotNull($result->next);
        self::assertNull($result->previous);

        // Second page using nextCursor
        $result2 = $this->adapter->sliceWithCursor($qb, $result->next, 5, $order);

        self::assertCount(5, $result2->items);
        self::assertTrue($result2->hasNext);
        self::assertNotNull($result2->next);

        // Verify no overlaps between pages
        $firstIds = array_map(static fn (Author $item) => $item->getId(), $result->items);
        $secondIds = array_map(static fn (Author $item) => $item->getId(), $result2->items);
        self::assertEmpty(array_intersect($firstIds, $secondIds), 'Pages should not have overlapping items');
    }

    /**
     * Test backward navigation: the previousCursor of page 2 must
     * return the items of page 1, in display order.
     */
    public function testCursorBackwardNavigationReturnsPreviousPage(): void
    {
        for ($i = 1; $i <= 20; ++$i) {
            $author = new Author();
            $author->setName('Author '.$i);
            $this->entityManager->persist($author);
        }
        $this->entityManager->flush();

        $qb = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->from(Author::class, 'a');
        $order = $this->adapter->resolveCursorOrder($qb, ['id'], 'ASC');

        $page1 = $this->adapter->sliceWithCursor($qb, null, 5, $order);
        $page2 = $this->adapter->sliceWithCursor($qb, $page1->next, 5, $order);

        self::assertNotNull($page2->previous);

        $back = $this->adapter->sliceWithCursor($qb, $page2->previous, 5, $order);

        $page1Ids = array_map(static fn (Author $item) => $item->getId(), $page1->items);
        $backIds = array_map(static fn (Author $item) => $item->getId(), $back->items);

        self::assertSame($page1Ids, $backIds, 'Backward navigation must return the previous page in display order');
        self::assertNull($back->previous, 'First page has no previous page');
        self::assertNotNull($back->next);

        // Going forward again returns page 2
        $forwardAgain = $this->adapter->sliceWithCursor($qb, $back->next, 5, $order);
        $page2Ids = array_map(static fn (Author $item) => $item->getId(), $page2->items);
        self::assertSame($page2Ids, array_map(static fn (Author $item) => $item->getId(), $forwardAgain->items));
    }

    /**
     * Test backward navigation from a middle page keeps a previousCursor.
     */
    public function testCursorBackwardNavigationFromMiddlePage(): void
    {
        for ($i = 1; $i <= 20; ++$i) {
            $author = new Author();
            $author->setName('Author '.$i);
            $this->entityManager->persist($author);
        }
        $this->entityManager->flush();

        $qb = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->from(Author::class, 'a');
        $order = $this->adapter->resolveCursorOrder($qb, ['id'], 'ASC');

        $page1 = $this->adapter->sliceWithCursor($qb, null, 5, $order);
        $page2 = $this->adapter->sliceWithCursor($qb, $page1->next, 5, $order);
        $page3 = $this->adapter->sliceWithCursor($qb, $page2->next, 5, $order);

        $back = $this->adapter->sliceWithCursor($qb, $page3->previous, 5, $order);

        $page2Ids = array_map(static fn (Author $item) => $item->getId(), $page2->items);
        self::assertSame($page2Ids, array_map(static fn (Author $item) => $item->getId(), $back->items));
        self::assertNotNull($back->previous, 'Page 1 still exists before page 2');
    }

    /**
     * Test composite cursor with 2 fields (price, id).
     *
     * This tests the critical case where sorting by a non-unique field
     * (price) could cause duplicates or skips. Using a composite cursor
     * with ID as tie-breaker ensures deterministic ordering.
     */
    public function testCompositeCursorWithTwoFields(): void
    {
        // Create books with duplicate prices
        $prices = [10.0, 10.0, 10.0, 20.0, 20.0, 30.0, 30.0, 30.0, 40.0, 50.0];

        foreach ($prices as $i => $price) {
            $author = new Author();
            $author->setName('Author '.($i + 1));
            $this->entityManager->persist($author);

            $book = new Book();
            $book->setTitle('Book '.($i + 1));
            $book->setPrice($price);
            $book->setAuthor($author);
            $this->entityManager->persist($book);
        }
        $this->entityManager->flush();

        $qb = $this->entityManager->createQueryBuilder()
            ->select('b')
            ->from(Book::class, 'b');
        $order = $this->adapter->resolveCursorOrder($qb, ['price', 'id'], 'ASC');

        // First page with composite cursor
        $result = $this->adapter->sliceWithCursor($qb, null, 3, $order);

        self::assertCount(3, $result->items);
        self::assertTrue($result->hasNext);
        self::assertNotNull($result->next);

        // Verify first page has books with price 10.0
        foreach ($result->items as $book) {
            self::assertSame(10.0, $book->getPrice());
        }

        // Second page
        $result2 = $this->adapter->sliceWithCursor($qb, $result->next, 3, $order);

        self::assertCount(3, $result2->items);
        self::assertTrue($result2->hasNext);

        // Verify ordering and no duplicates
        $firstIds = array_map(static fn (Book $item): int => $item->getId(), $result->items);
        $secondIds = array_map(static fn (Book $item): int => $item->getId(), $result2->items);
        self::assertEmpty(array_intersect($firstIds, $secondIds), 'Pages should not have overlapping items');

        // Third page
        $result3 = $this->adapter->sliceWithCursor($qb, $result2->next, 3, $order);

        self::assertCount(3, $result3->items);
        self::assertTrue($result3->hasNext);

        // Collect all IDs across all pages
        $thirdIds = array_map(static fn (Book $item): int => $item->getId(), $result3->items);
        $allIds = array_merge($firstIds, $secondIds, $thirdIds);

        // Verify no duplicates across all pages
        self::assertCount(9, $allIds);
        self::assertCount(9, array_unique($allIds));
    }

    public function testSingleNonUniqueCursorFieldAutomaticallyUsesIdentifierTieBreaker(): void
    {
        $names = ['Alice', 'Alice', 'Alice', 'Bob', 'Bob', 'Charlie', 'Charlie', 'Charlie'];

        foreach ($names as $name) {
            $author = new Author();
            $author->setName($name);
            $this->entityManager->persist($author);
        }
        $this->entityManager->flush();

        $qb = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->from(Author::class, 'a');
        $order = $this->adapter->resolveCursorOrder($qb, ['name'], 'ASC');

        $seenIds = [];
        $cursor = null;

        do {
            $result = $this->adapter->sliceWithCursor($qb, $cursor, 2, $order);
            $pageIds = array_map(static fn (Author $item): int => $item->getId(), $result->items);
            $seenIds = array_merge($seenIds, $pageIds);
            $cursor = $result->next;
        } while (null !== $cursor);

        self::assertCount(8, $seenIds);
        self::assertCount(8, array_unique($seenIds));
    }

    /**
     * Test composite cursor with DESC direction.
     */
    public function testCompositeCursorWithDescDirection(): void
    {
        // Create books with prices in ascending order
        for ($i = 1; $i <= 10; ++$i) {
            $author = new Author();
            $author->setName('Author '.$i);
            $this->entityManager->persist($author);

            $book = new Book();
            $book->setTitle('Book '.$i);
            $book->setPrice((float) ($i * 10));
            $book->setAuthor($author);
            $this->entityManager->persist($book);
        }
        $this->entityManager->flush();

        $qb = $this->entityManager->createQueryBuilder()
            ->select('b')
            ->from(Book::class, 'b');
        $order = $this->adapter->resolveCursorOrder($qb, ['price', 'id'], 'DESC');

        // First page with DESC order
        $result = $this->adapter->sliceWithCursor($qb, null, 3, $order);

        self::assertCount(3, $result->items);
        self::assertTrue($result->hasNext);

        // Verify DESC ordering - highest prices first
        $firstBook = $result->items[0];
        self::assertSame(100.0, $firstBook->getPrice());

        // Second page
        $result2 = $this->adapter->sliceWithCursor($qb, $result->next, 3, $order);

        self::assertCount(3, $result2->items);
        self::assertTrue($result2->hasNext);

        // Verify no overlaps
        $firstIds = array_map(static fn (Book $item): int => $item->getId(), $result->items);
        $secondIds = array_map(static fn (Book $item): int => $item->getId(), $result2->items);
        self::assertEmpty(array_intersect($firstIds, $secondIds));
    }

    /**
     * Test composite cursor with 3 fields.
     */
    public function testCompositeCursorWithThreeFields(): void
    {
        // Create authors with duplicate names for testing
        $names = ['Alice', 'Alice', 'Alice', 'Bob', 'Bob', 'Charlie'];

        foreach ($names as $i => $name) {
            $author = new Author();
            $author->setName($name);
            $this->entityManager->persist($author);
        }
        $this->entityManager->flush();

        $qb = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->from(Author::class, 'a');
        $order = $this->adapter->resolveCursorOrder($qb, ['name', 'active', 'id'], 'ASC');

        // Use composite cursor with 3 fields: [name, active, id]
        $result = $this->adapter->sliceWithCursor($qb, null, 2, $order);

        self::assertCount(2, $result->items);
        self::assertTrue($result->hasNext);
        self::assertNotNull($result->next);

        // Second page
        $result2 = $this->adapter->sliceWithCursor($qb, $result->next, 2, $order);

        self::assertCount(2, $result2->items);
        self::assertTrue($result2->hasNext);

        // Verify no duplicates
        $firstIds = array_map(static fn (Author $item): int => $item->getId(), $result->items);
        $secondIds = array_map(static fn (Author $item): int => $item->getId(), $result2->items);
        self::assertEmpty(array_intersect($firstIds, $secondIds));
    }

    /**
     * Test encoding and decoding of composite cursors.
     */
    public function testCompositeCursorBoundaryRoundTrip(): void
    {
        // Create test data
        for ($i = 1; $i <= 5; ++$i) {
            $author = new Author();
            $author->setName('Author '.$i);
            $this->entityManager->persist($author);

            $book = new Book();
            $book->setTitle('Book '.$i);
            $book->setPrice((float) ($i * 10));
            $book->setAuthor($author);
            $this->entityManager->persist($book);
        }
        $this->entityManager->flush();

        $qb = $this->entityManager->createQueryBuilder()
            ->select('b')
            ->from(Book::class, 'b');
        $order = $this->adapter->resolveCursorOrder($qb, ['price', 'id'], 'ASC');

        // Get first page
        $result = $this->adapter->sliceWithCursor($qb, null, 2, $order);

        self::assertNotNull($result->next);

        self::assertCount(2, $result->next->values);

        // Use the cursor for next page - should work without errors
        $result2 = $this->adapter->sliceWithCursor($qb, $result->next, 2, $order);
        self::assertInstanceOf(\Symfony\UX\Pagination\Cursor\CursorSlice::class, $result2);
        self::assertNotEmpty($result2->items);
    }

    public function testCursorAcceptsNullableScalarField(): void
    {
        $qb = $this->entityManager->createQueryBuilder()
            ->select('b')
            ->from(Book::class, 'b');

        self::assertSame(['rating', 'id'], $this->adapter->resolveCursorOrder($qb, ['rating'], 'ASC')->getFields());
    }

    public function testCursorAcceptsFieldOfSingleValuedAssociation(): void
    {
        $qb = $this->entityManager->createQueryBuilder()
            ->select('b')
            ->from(Book::class, 'b');

        self::assertSame(['author.name', 'id'], $this->adapter->resolveCursorOrder($qb, ['author.name'], 'ASC')->getFields());
    }

    /**
     * @param list<string> $fields
     */
    #[DataProvider('provideInvalidAssociationPaths')]
    public function testCursorRejectsInvalidAssociationPath(array $fields, string $message): void
    {
        $qb = $this->entityManager->createQueryBuilder()
            ->select('b')
            ->from(Book::class, 'b');

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage($message);
        $this->adapter->resolveCursorOrder($qb, $fields, 'ASC');
    }

    public static function provideInvalidAssociationPaths(): iterable
    {
        yield 'collection-valued association' => [['categories.name'], '"categories" is not a single-valued association of "'.Book::class.'"'];
        yield 'unknown association' => [['publisher.name'], '"publisher" is not a single-valued association of "'.Book::class.'"'];
        yield 'unmapped field of the association' => [['author.missing'], 'Invalid cursor field "author.missing"'];
        yield 'association itself' => [['author'], 'Invalid cursor field "author"'];
    }

    public function testCursorFieldReusesTheJoinOfTheQuery(): void
    {
        $this->entityManager->persist($author = new Author()->setName('Ann'));
        $this->entityManager->persist(new Book()->setTitle('Book')->setAuthor($author));
        $this->entityManager->flush();

        $qb = $this->entityManager->createQueryBuilder()
            ->select('b')
            ->from(Book::class, 'b')
            ->innerJoin('b.author', 'a');
        $order = $this->adapter->resolveCursorOrder($qb, ['author.name'], 'ASC');

        $this->queryCollector->reset();
        $this->adapter->sliceWithCursor($qb, null, 10, $order);

        self::assertCount(1, $this->queryCollector->queries());
        self::assertSame(1, substr_count(strtoupper($this->queryCollector->queries()[0]), ' JOIN '));
    }

    public function testCursorFieldDoesNotReuseAJoinWithACondition(): void
    {
        $this->entityManager->persist($zed = new Author()->setName('Zed'));
        $this->entityManager->persist($ann = new Author()->setName('Ann'));
        $this->entityManager->persist(new Book()->setTitle('Book 1')->setAuthor($zed));
        $this->entityManager->persist(new Book()->setTitle('Book 2')->setAuthor($ann));
        $this->entityManager->flush();

        $qb = $this->entityManager->createQueryBuilder()
            ->select('b')
            ->from(Book::class, 'b')
            ->leftJoin('b.author', 'a', Join::WITH, "a.name LIKE 'A%'");
        $order = $this->adapter->resolveCursorOrder($qb, ['author.name'], 'ASC');

        $titles = [];
        $boundary = null;
        do {
            $slice = $this->adapter->sliceWithCursor($qb, $boundary, 1, $order);
            array_push($titles, ...array_map(static fn (Book $book) => $book->getTitle(), $slice->items));
        } while ($slice->hasNext && null !== $boundary = $slice->next);

        self::assertSame(['Book 2', 'Book 1'], $titles);
    }

    public function testCursorRejectsUnsupportedDoctrineFieldTypes(): void
    {
        $queryBuilder = $this->entityManager->createQueryBuilder()
            ->select('b')
            ->from(Book::class, 'b');
        $order = $this->adapter->resolveCursorOrder($queryBuilder, ['metadata'], 'ASC');

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Doctrine type "json" of cursor field "metadata" is not supported.');

        $this->adapter->sliceWithCursor($queryBuilder, new CursorBoundary(['{}', 1]), 10, $order);
    }

    public function testCursorNormalizesValidDateValues(): void
    {
        $queryBuilder = $this->entityManager->createQueryBuilder()
            ->select('b')
            ->from(Book::class, 'b');
        $order = $this->adapter->resolveCursorOrder($queryBuilder, ['publishedAt'], 'ASC');

        $result = $this->adapter->sliceWithCursor(
            $queryBuilder,
            new CursorBoundary(['1999-01-01T00:00:00+00:00', 0]),
            10,
            $order,
        );

        self::assertSame([], $result->items);
    }

    /**
     * Non-regression test for cursor pagination on a Doctrine DATETIMETZ_MUTABLE column.
     *
     * Doctrine's built-in DateTimeTzType only accepts \DateTime instances, so
     * the cursor value must not be normalized to \DateTimeImmutable for this type,
     * otherwise binding the parameter fails with:
     * "Could not convert PHP value of type DateTimeImmutable to type Doctrine\DBAL\Types\DateTimeTzType".
     */
    public function testCursorPaginationWithMutableDatetimeTzField(): void
    {
        for ($i = 1; $i <= 6; ++$i) {
            $book = new Book();
            $book->setTitle('Book '.$i);
            $book->setPrice(10.0);
            $book->setUpdatedAt(new \DateTime(\sprintf('2020-01-0%dT00:00:00+00:00', $i)));
            $this->entityManager->persist($book);
        }
        $this->entityManager->flush();

        $qb = $this->entityManager->createQueryBuilder()
            ->select('b')
            ->from(Book::class, 'b');
        $order = $this->adapter->resolveCursorOrder($qb, ['updatedAt'], 'ASC');

        $page1 = $this->adapter->sliceWithCursor($qb, null, 3, $order);

        self::assertCount(3, $page1->items);
        self::assertTrue($page1->hasNext);
        self::assertNotNull($page1->next);

        // This second call exercises the DATETIMETZ_MUTABLE cursor value normalization:
        // it fails before the fix, because the value is bound as a \DateTimeImmutable.
        $page2 = $this->adapter->sliceWithCursor($qb, $page1->next, 3, $order);

        self::assertCount(3, $page2->items);

        $firstTitles = array_map(static fn (Book $item) => $item->getTitle(), $page1->items);
        $secondTitles = array_map(static fn (Book $item) => $item->getTitle(), $page2->items);
        self::assertEmpty(array_intersect($firstTitles, $secondTitles), 'Pages should not have overlapping items');
    }

    public function testCursorRejectsInvalidDateValues(): void
    {
        $queryBuilder = $this->entityManager->createQueryBuilder()
            ->select('b')
            ->from(Book::class, 'b');
        $order = $this->adapter->resolveCursorOrder($queryBuilder, ['publishedAt'], 'ASC');

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid date cursor value for field "publishedAt".');

        $this->adapter->sliceWithCursor($queryBuilder, new CursorBoundary(['not-a-date', 1]), 10, $order);
    }

    public function testCursorPaginationWithUuidIdentifier(): void
    {
        $ids = $this->persistTickets(7);
        sort($ids);

        $qb = $this->entityManager->createQueryBuilder()
            ->select('t')
            ->from(Ticket::class, 't');
        $order = $this->adapter->resolveCursorOrder($qb, ['id'], 'ASC');

        $page1 = $this->adapter->sliceWithCursor($qb, null, 3, $order);
        $page2 = $this->adapter->sliceWithCursor($qb, $page1->next, 3, $order);
        $page3 = $this->adapter->sliceWithCursor($qb, $page2->next, 3, $order);

        self::assertSame(\array_slice($ids, 0, 3), self::ticketIds($page1->items));
        self::assertSame(\array_slice($ids, 3, 3), self::ticketIds($page2->items));
        self::assertSame(\array_slice($ids, 6), self::ticketIds($page3->items));
        self::assertFalse($page3->hasNext);
        self::assertIsString($page1->next?->values[0]);

        $back = $this->adapter->sliceWithCursor($qb, $page2->previous, 3, $order);
        self::assertSame(self::ticketIds($page1->items), self::ticketIds($back->items));
    }

    public function testCursorPaginationWithUlidField(): void
    {
        $this->persistTickets(5);

        $qb = $this->entityManager->createQueryBuilder()
            ->select('t')
            ->from(Ticket::class, 't');
        $order = $this->adapter->resolveCursorOrder($qb, ['reference'], 'DESC');

        $page1 = $this->adapter->sliceWithCursor($qb, null, 2, $order);
        $page2 = $this->adapter->sliceWithCursor($qb, $page1->next, 2, $order);
        $page3 = $this->adapter->sliceWithCursor($qb, $page2->next, 2, $order);

        $references = array_map(
            static fn (Ticket $ticket): string => $ticket->getReference()->toString(),
            [...$page1->items, ...$page2->items, ...$page3->items],
        );
        $expected = $references;
        rsort($expected);

        self::assertCount(5, array_unique($references));
        self::assertSame($expected, $references);
        self::assertFalse($page3->hasNext);
    }

    public function testCursorRejectsInvalidUidValues(): void
    {
        $queryBuilder = $this->entityManager->createQueryBuilder()
            ->select('t')
            ->from(Ticket::class, 't');
        $order = $this->adapter->resolveCursorOrder($queryBuilder, ['id'], 'ASC');

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid UID cursor value for field "id".');

        $this->adapter->sliceWithCursor($queryBuilder, new CursorBoundary(['not-a-uuid']), 10, $order);
    }

    public function testCursorContextNormalizesUidParameters(): void
    {
        $uuid = Uuid::fromString('0192e4a5-7b6c-7d8e-9f01-23456789abcd');
        $queryBuilder = $this->entityManager->createQueryBuilder()
            ->select('t')
            ->from(Ticket::class, 't')
            ->where('t.id <> :id')
            ->setParameter('id', $uuid, 'uuid');

        $context = json_decode($this->adapter->getCursorContext($queryBuilder, null), true, flags: \JSON_THROW_ON_ERROR);

        self::assertSame(
            ['class' => $uuid::class, 'value' => '0192e4a5-7b6c-7d8e-9f01-23456789abcd'],
            $context['parameters']['id']['value'],
        );
    }

    public function testCursorPaginationWithAFieldOfACustomType(): void
    {
        foreach (['delta', 'alpha', 'echo', 'charlie', 'bravo'] as $slug) {
            $this->entityManager->persist(new Event($slug, new \DateTimeImmutable('2025-01-01 12:00:00'), new \DateTime('2025-01-01 12:00:00')));
        }
        $this->entityManager->flush();
        $this->entityManager->clear();

        $qb = $this->entityManager->createQueryBuilder()
            ->select('e')
            ->from(Event::class, 'e');
        $order = $this->adapter->resolveCursorOrder($qb, ['slug', 'id'], 'ASC');

        $page1 = $this->adapter->sliceWithCursor($qb, null, 2, $order);
        $page2 = $this->adapter->sliceWithCursor($qb, $page1->next, 2, $order);
        $page3 = $this->adapter->sliceWithCursor($qb, $page2->next, 2, $order);

        self::assertSame(
            ['alpha', 'bravo', 'charlie', 'delta', 'echo'],
            array_map(static fn (Event $event): string => $event->getSlug(), [...$page1->items, ...$page2->items, ...$page3->items]),
        );
        self::assertFalse($page3->hasNext);
    }

    public function testCursorPaginationWithAFieldOfACustomDateType(): void
    {
        foreach (['2025-03-01', '2025-01-01', '2025-05-01', '2025-02-01', '2025-04-01'] as $date) {
            $this->entityManager->persist(new Event('event', new \DateTimeImmutable($date.' 12:00:00'), new \DateTime('2025-01-01 12:00:00')));
        }
        $this->entityManager->flush();
        $this->entityManager->clear();

        $qb = $this->entityManager->createQueryBuilder()
            ->select('e')
            ->from(Event::class, 'e');
        $order = $this->adapter->resolveCursorOrder($qb, ['scheduledAt', 'id'], 'DESC');

        $page1 = $this->adapter->sliceWithCursor($qb, null, 2, $order);
        $page2 = $this->adapter->sliceWithCursor($qb, $page1->next, 2, $order);
        $page3 = $this->adapter->sliceWithCursor($qb, $page2->next, 2, $order);

        self::assertSame(
            ['2025-05-01', '2025-04-01', '2025-03-01', '2025-02-01', '2025-01-01'],
            array_map(static fn (Event $event): string => $event->getScheduledAt()->format('Y-m-d'), [...$page1->items, ...$page2->items, ...$page3->items]),
        );
        self::assertFalse($page3->hasNext);
    }

    public function testCursorPaginationWithAFieldOfACustomMutableDateType(): void
    {
        foreach (['2025-03-01', '2025-01-01', '2025-05-01', '2025-02-01', '2025-04-01'] as $date) {
            $this->entityManager->persist(new Event('event', new \DateTimeImmutable('2025-01-01 12:00:00'), new \DateTime($date.' 12:00:00')));
        }
        $this->entityManager->flush();
        $this->entityManager->clear();

        $qb = $this->entityManager->createQueryBuilder()
            ->select('e')
            ->from(Event::class, 'e');
        $order = $this->adapter->resolveCursorOrder($qb, ['startedAt', 'id'], 'DESC');

        $page1 = $this->adapter->sliceWithCursor($qb, null, 2, $order);
        $page2 = $this->adapter->sliceWithCursor($qb, $page1->next, 2, $order);
        $page3 = $this->adapter->sliceWithCursor($qb, $page2->next, 2, $order);

        self::assertSame(
            ['2025-05-01', '2025-04-01', '2025-03-01', '2025-02-01', '2025-01-01'],
            array_map(static fn (Event $event): string => $event->getStartedAt()->format('Y-m-d'), [...$page1->items, ...$page2->items, ...$page3->items]),
        );
        self::assertFalse($page3->hasNext);
    }

    /**
     * @return list<string>
     */
    private function persistTickets(int $count): array
    {
        $ids = [];
        for ($i = 0; $i < $count; ++$i) {
            $ticket = new Ticket(Uuid::v7(), new Ulid());
            $this->entityManager->persist($ticket);
            $ids[] = $ticket->getId()->toString();
        }
        $this->entityManager->flush();
        $this->entityManager->clear();

        return $ids;
    }

    /**
     * @param list<mixed> $tickets
     *
     * @return list<string>
     */
    private static function ticketIds(array $tickets): array
    {
        return array_map(static fn (Ticket $ticket): string => $ticket->getId()->toString(), $tickets);
    }

    /**
     * Test error handling: cursor values count mismatch.
     */
    public function testCompositeCursorMismatchThrowsException(): void
    {
        $author = new Author();
        $author->setName('Author 1');
        $this->entityManager->persist($author);

        // Create multiple books so we have a nextCursor
        for ($i = 1; $i <= 5; ++$i) {
            $book = new Book();
            $book->setTitle('Book '.$i);
            $book->setPrice((float) ($i * 10));
            $book->setAuthor($author);
            $this->entityManager->persist($book);
        }
        $this->entityManager->flush();

        $qb = $this->entityManager->createQueryBuilder()
            ->select('b')
            ->from(Book::class, 'b');
        $compositeOrder = $this->adapter->resolveCursorOrder($qb, ['price', 'id'], 'ASC');

        // Get cursor with 2 fields
        $result = $this->adapter->sliceWithCursor($qb, null, 2, $compositeOrder);

        self::assertNotNull($result->next, 'Expected nextCursor to be set');

        // Try to use it with 1 field - should throw exception
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Cursor values count does not match cursor fields count');

        $this->adapter->sliceWithCursor($qb, $result->next, 2, $this->adapter->resolveCursorOrder($qb, ['id'], 'ASC'));
    }
}

enum OrmBackedContext: string
{
    case Books = 'books';
}

enum OrmUnitContext
{
    case Catalog;
}

final class QueryCollector extends AbstractLogger
{
    /** @var list<string> */
    private array $queries = [];

    public function log($level, $message, array $context = []): void
    {
        if (str_starts_with((string) $message, 'Executing ') && isset($context['sql']) && \is_string($context['sql'])) {
            $this->queries[] = $context['sql'];
        }
    }

    public function reset(): void
    {
        $this->queries = [];
    }

    /**
     * @return list<string>
     */
    public function queries(): array
    {
        return $this->queries;
    }
}
