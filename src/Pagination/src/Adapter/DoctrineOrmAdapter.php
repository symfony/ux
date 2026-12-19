<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Pagination\Adapter;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Platforms\DB2Platform;
use Doctrine\DBAL\Platforms\OraclePlatform;
use Doctrine\DBAL\Platforms\PostgreSQLPlatform;
use Doctrine\DBAL\Types\BigIntType;
use Doctrine\DBAL\Types\BooleanType;
use Doctrine\DBAL\Types\DateImmutableType;
use Doctrine\DBAL\Types\DateTimeImmutableType;
use Doctrine\DBAL\Types\DateTimeType;
use Doctrine\DBAL\Types\DateTimeTzImmutableType;
use Doctrine\DBAL\Types\DateTimeTzType;
use Doctrine\DBAL\Types\DateType;
use Doctrine\DBAL\Types\DecimalType;
use Doctrine\DBAL\Types\FloatType;
use Doctrine\DBAL\Types\GuidType;
use Doctrine\DBAL\Types\IntegerType;
use Doctrine\DBAL\Types\SmallIntType;
use Doctrine\DBAL\Types\StringType;
use Doctrine\DBAL\Types\Type;
use Doctrine\DBAL\Types\TypeProvider;
use Doctrine\DBAL\Types\TypeRegistry;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping\ClassMetadata;
use Doctrine\ORM\Mapping\ToOneOwningSideMapping;
use Doctrine\ORM\Query\Expr\Join;
use Doctrine\ORM\Query\Parameter;
use Doctrine\ORM\Query\Parser;
use Doctrine\ORM\QueryBuilder;
use Doctrine\ORM\Tools\Pagination\Paginator as DoctrinePaginator;
use Symfony\Bridge\Doctrine\Types\AbstractUidType;
use Symfony\Component\Uid\AbstractUid;
use Symfony\UX\Pagination\Cursor\CursorBoundary;
use Symfony\UX\Pagination\Cursor\CursorOrder;
use Symfony\UX\Pagination\Cursor\CursorSlice;
use Symfony\UX\Pagination\Exception\InvalidArgumentException;
use Symfony\UX\Pagination\Exception\RuntimeException;
use Symfony\UX\Pagination\Exception\UnsupportedDoctrineQueryException;

/**
 * @internal Built-in adapter. Implement PaginationAdapterInterface for custom sources.
 *
 * @author Simon André <smn.andre@gmail.com>
 */
final class DoctrineOrmAdapter implements OffsetAdapterInterface, LookaheadAdapterInterface, CursorAdapterInterface
{
    use CursorValuesTrait;

    /**
     * The types a cursor field may have, each with its DBAL class. A type extending another comes
     * first, so a subclass of DateTimeImmutableType is not taken for DateTimeType.
     */
    private const SUPPORTED_CURSOR_TYPES = [
        Types::INTEGER => IntegerType::class,
        Types::BIGINT => BigIntType::class,
        Types::SMALLINT => SmallIntType::class,
        Types::GUID => GuidType::class,
        Types::STRING => StringType::class,
        Types::FLOAT => FloatType::class,
        Types::DECIMAL => DecimalType::class,
        Types::BOOLEAN => BooleanType::class,
        Types::DATE_IMMUTABLE => DateImmutableType::class,
        Types::DATE_MUTABLE => DateType::class,
        Types::DATETIMETZ_IMMUTABLE => DateTimeTzImmutableType::class,
        Types::DATETIMETZ_MUTABLE => DateTimeTzType::class,
        Types::DATETIME_IMMUTABLE => DateTimeImmutableType::class,
        Types::DATETIME_MUTABLE => DateTimeType::class,
    ];

    private static ?bool $acceptsSortDirection = null;

    public function supports(mixed $source): bool
    {
        return $source instanceof QueryBuilder;
    }

    public function slice(mixed $source, int $offset, int $limit): array
    {
        if (!$source instanceof QueryBuilder) {
            throw new InvalidArgumentException('Source must be a Doctrine ORM QueryBuilder.');
        }

        $qb = clone $source;

        $qb
            ->setFirstResult($offset)
            ->setMaxResults($limit);

        return $this->getPaginatedResults($qb);
    }

    private function assertCountableQuery(QueryBuilder $queryBuilder): void
    {
        if (1 !== \count($queryBuilder->getRootAliases())) {
            throw new UnsupportedDoctrineQueryException('Cannot infer a correct count for a QueryBuilder with multiple root aliases. Use total() to provide the total explicitly.');
        }

        if ([] !== $queryBuilder->getDQLPart('groupBy') || null !== $queryBuilder->getDQLPart('having')) {
            throw new UnsupportedDoctrineQueryException('Cannot infer a correct count for a QueryBuilder using GROUP BY or HAVING. Use total(), lookahead(), or a custom pagination adapter.');
        }
    }

    public function count(mixed $source): int
    {
        if (!$source instanceof QueryBuilder) {
            throw new InvalidArgumentException('Source must be a Doctrine ORM QueryBuilder.');
        }

        $this->assertCountableQuery($source);

        $qb = clone $source;
        $alias = $this->getMainAlias($qb);

        // Reset pagination limits and ordering (ORDER BY is unnecessary for COUNT)
        $qb->setMaxResults(null)
            ->setFirstResult(null)
            ->resetDQLPart('orderBy');

        // Collection-valued and arbitrary joins can duplicate root rows.
        // To-one association joins preserve one row per root entity.
        $countExpr = $this->hasCollectionValuedOrUnknownJoin($qb)
            ? \sprintf('COUNT(DISTINCT %s)', $alias)
            : \sprintf('COUNT(%s)', $alias);

        $qb->select($countExpr);

        $this->unbindUnusedParameters($qb);

        return (int) $qb->getQuery()->getSingleScalarResult();
    }

    public function getCursorContext(mixed $source, ?string $context): string
    {
        if (!$source instanceof QueryBuilder) {
            throw new InvalidArgumentException('Source must be a Doctrine ORM QueryBuilder.');
        }

        $entities = $source->getRootEntities();
        if (1 !== \count($entities)) {
            throw new RuntimeException('Cursor pagination requires exactly one Doctrine root entity.');
        }

        $parameters = [];
        foreach ($source->getParameters() as $parameter) {
            $type = $parameter->getType();
            $parameters[(string) $parameter->getName()] = [
                'type' => $type instanceof \BackedEnum ? $type->value : ($type instanceof \UnitEnum ? $type->name : $type),
                'value' => $this->normalizeCursorContextValue($source, $parameter->getValue()),
            ];
        }
        ksort($parameters);

        return json_encode([
            'adapter' => self::class,
            'entity' => $entities[0],
            'dql' => $source->getDQL(),
            'parameters' => $parameters,
            'context' => $context,
        ], \JSON_THROW_ON_ERROR);
    }

    /**
     * @param string|list<string> $cursorField
     *
     * @return non-empty-list<string>
     */
    public function resolveCursorFields(mixed $source, string|array $cursorField): array
    {
        if (!$source instanceof QueryBuilder) {
            throw new InvalidArgumentException('Source must be a Doctrine ORM QueryBuilder.');
        }
        $this->getMainAlias($source);

        $fields = \is_array($cursorField) ? array_values($cursorField) : [$cursorField];
        if ([] === $fields || array_any($fields, static fn (mixed $field): bool => !\is_string($field) || '' === $field)) {
            throw new InvalidArgumentException('Cursor fields must be non-empty strings.');
        }

        $this->validateFieldNames($source, $fields);

        return $this->ensureDeterministicCursorFields($source, $fields);
    }

    public function resolveCursorOrder(mixed $source, ?array $fields, ?string $direction): CursorOrder
    {
        if (null === $fields || null === $direction) {
            throw new InvalidArgumentException('Doctrine ORM cursor pagination requires an explicit orderBy().');
        }

        return CursorOrder::byFields($this->resolveCursorFields($source, $fields), $direction);
    }

    public function sliceWithLookahead(mixed $source, int $offset, int $limit): array
    {
        if (!$source instanceof QueryBuilder) {
            throw new InvalidArgumentException('Source must be a Doctrine ORM QueryBuilder.');
        }

        $qb = clone $source;

        $qb
            ->setFirstResult($offset)
            ->setMaxResults($limit + 1);

        $items = $this->getPaginatedResults($qb);

        $hasMore = \count($items) > $limit;

        if ($hasMore) {
            array_pop($items);
        }

        return [$items, $hasMore];
    }

    public function sliceWithCursor(
        mixed $source,
        ?CursorBoundary $boundary,
        int $limit,
        CursorOrder $order,
    ): CursorSlice {
        if (!$source instanceof QueryBuilder) {
            throw new InvalidArgumentException('Source must be a Doctrine ORM QueryBuilder.');
        }

        $cursorFields = $order->getFields();
        $direction = $order->getDirection();
        if (null === $cursorFields || null === $direction) {
            throw new InvalidArgumentException('Doctrine ORM cursor pagination requires a field-based cursor order.');
        }

        $qb = clone $source;
        $alias = $this->getMainAlias($qb);

        $this->assertNoExistingCursorOrder($qb);
        $fields = array_map(fn (string $field): string => $this->cursorFieldExpression($qb, $alias, $field), $cursorFields);
        $forward = $boundary->forward ?? true;
        $nullableFields = $this->getNullableFieldNames($qb, $cursorFields);

        if (null !== $boundary) {
            $values = $boundary->values;

            if (\count($values) !== \count($cursorFields)) {
                throw new InvalidArgumentException('Cursor values count does not match cursor fields count.');
            }

            // Forward keeps items after the cursor, backward keeps items before it.
            $after = 'ASC' === $direction ? '>' : '<';
            $operator = $forward ? $after : ('>' === $after ? '<' : '>');
            $parameterPrefix = $this->cursorParameterPrefix(
                $qb,
                \count($fields),
            );
            $nullsSortLargest = self::nullsSortLargest($qb->getEntityManager()->getConnection()->getDatabasePlatform());

            // Build tuple comparison: (A > x) OR (A = x AND B > y) OR (A = x AND B = y AND C > z)
            $conditions = [];
            for ($i = 0; $i < \count($fields); ++$i) {
                $condition = [];

                for ($j = 0; $j < $i; ++$j) {
                    $condition[] = null === $values[$j]
                        ? \sprintf('%s IS NULL', $fields[$j])
                        : \sprintf('%s = :%s_%d', $fields[$j], $parameterPrefix, $j);
                }

                $comparison = $this->cursorComparison($fields[$i], $operator, $parameterPrefix.'_'.$i, $values[$i], \in_array($cursorFields[$i], $nullableFields, true), $nullsSortLargest);
                if (null === $comparison) {
                    // No value lies beyond a NULL that sorts last
                    continue;
                }
                $condition[] = $comparison;

                $conditions[] = '('.implode(' AND ', $condition).')';
            }

            $qb->andWhere([] === $conditions ? '1 = 0' : implode(' OR ', $conditions));

            foreach ($values as $index => $value) {
                if (null === $value) {
                    continue;
                }
                [$value, $type] = $this->normalizeDoctrineCursorParameter($qb, $cursorFields[$index], $value);
                $qb->setParameter($parameterPrefix.'_'.$index, $value, $type);
            }
        }

        // Backward navigation queries in reverse order, then restores display order
        $queryDirection = $forward ? $direction : ('ASC' === $direction ? 'DESC' : 'ASC');
        $qb->resetDQLPart('orderBy');
        $sortDirection = self::sortDirection($queryDirection);
        foreach ($fields as $field) {
            $qb->addOrderBy($field, $sortDirection);
        }

        // Fetch limit + 1 to detect an adjacent page
        $qb->setMaxResults($limit + 1);
        $items = $this->getPaginatedResults($qb);

        $hasExtra = \count($items) > $limit;
        if ($hasExtra) {
            array_pop($items);
        }

        if (!$forward) {
            $items = array_reverse($items);
        }

        $firstCursor = [] !== $items ? $this->extractOrmCursorValues($qb, $items[0], $cursorFields, $nullableFields) : null;
        $lastCursor = [] !== $items ? $this->extractOrmCursorValues($qb, end($items), $cursorFields, $nullableFields) : null;

        if ($forward) {
            // Coming forward: a previous page exists whenever a cursor was used
            $hasNext = $hasExtra;
            $previousCursor = null !== $boundary && null !== $firstCursor ? new CursorBoundary($firstCursor, false) : null;
            $nextCursor = $hasNext && null !== $lastCursor ? new CursorBoundary($lastCursor) : null;
        } else {
            // Coming backward: the page we came from is the next page
            $hasNext = [] !== $items;
            $nextCursor = null !== $lastCursor ? new CursorBoundary($lastCursor) : null;
            $previousCursor = $hasExtra && null !== $firstCursor ? new CursorBoundary($firstCursor, false) : null;
        }

        return new CursorSlice($items, $nextCursor, $previousCursor, $hasNext);
    }

    /**
     * The condition keeping the rows strictly beyond the boundary value on one field.
     *
     * A NULL sorts where the platform puts it by default: after every value on PostgreSQL,
     * Oracle and DB2, before every value elsewhere. A comparison with NULL is never true,
     * so the NULL side of the boundary is spelled out with IS NULL and IS NOT NULL.
     *
     * @param '>'|'<' $operator
     *
     * @return string|null null when no row can lie beyond the boundary on this field
     */
    private function cursorComparison(string $field, string $operator, string $parameter, int|string|float|null $value, bool $nullable, bool $nullsSortLargest): ?string
    {
        // Whether the rows beyond the boundary are on the side where NULLs sort
        $towardNulls = $nullsSortLargest === ('>' === $operator);

        if (null === $value) {
            return $towardNulls ? null : \sprintf('%s IS NOT NULL', $field);
        }

        if ($nullable && $towardNulls) {
            return \sprintf('(%s %s :%s OR %s IS NULL)', $field, $operator, $parameter, $field);
        }

        return \sprintf('%s %s :%s', $field, $operator, $parameter);
    }

    private static function nullsSortLargest(AbstractPlatform $platform): bool
    {
        return $platform instanceof PostgreSQLPlatform || $platform instanceof OraclePlatform || $platform instanceof DB2Platform;
    }

    /**
     * @param list<string> $fields
     *
     * @return list<string>
     */
    private function getNullableFieldNames(QueryBuilder $queryBuilder, array $fields): array
    {
        return array_values(array_filter(
            $fields,
            fn (string $field): bool => $this->resolveFieldPath($queryBuilder, $field)['nullable'],
        ));
    }

    /**
     * Resolves a cursor field: a mapped field of the root entity, or one reached through
     * single-valued associations ("author.name").
     *
     * @return array{associations: list<string>, field: string, metadata: ClassMetadata<object>, nullable: bool}
     */
    private function resolveFieldPath(QueryBuilder $queryBuilder, string $path): array
    {
        $entityClass = $queryBuilder->getRootEntities()[0];
        $metadata = $queryBuilder->getEntityManager()->getClassMetadata($entityClass);
        $steps = explode('.', $path);
        $field = array_pop($steps);
        $nullable = false;

        foreach ($steps as $association) {
            if (!$metadata->hasAssociation($association) || !$metadata->isSingleValuedAssociation($association)) {
                throw new InvalidArgumentException(\sprintf('Invalid cursor field "%s" for entity "%s". "%s" is not a single-valued association of "%s".', $path, $entityClass, $association, $metadata->getName()));
            }

            // An inverse side or a nullable join column may leave the association empty
            $mapping = $metadata->getAssociationMapping($association);
            $nullable = $nullable || !$mapping instanceof ToOneOwningSideMapping || array_any(
                $mapping->joinColumns,
                static fn ($joinColumn): bool => false !== $joinColumn->nullable,
            );

            $metadata = $queryBuilder->getEntityManager()->getClassMetadata($metadata->getAssociationTargetClass($association));
        }

        if (!\in_array($field, $metadata->getFieldNames(), true)) {
            throw new InvalidArgumentException(\sprintf('Invalid cursor field "%s" for entity "%s". Cursor fields must be mapped scalar fields, not associations.', $path, $entityClass));
        }

        return [
            'associations' => $steps,
            'field' => $field,
            'metadata' => $metadata,
            'nullable' => $nullable || $metadata->getFieldMapping($field)->nullable,
        ];
    }

    /**
     * The DQL path of a cursor field, joining its associations unless the query already does.
     */
    private function cursorFieldExpression(QueryBuilder $queryBuilder, string $rootAlias, string $path): string
    {
        $resolved = $this->resolveFieldPath($queryBuilder, $path);
        $alias = $rootAlias;

        foreach ($resolved['associations'] as $association) {
            $alias = $this->findJoinAlias($queryBuilder, $alias.'.'.$association) ?? $this->addCursorJoin($queryBuilder, $alias.'.'.$association);
        }

        return $alias.'.'.$resolved['field'];
    }

    /**
     * Only joins without a condition are reused, since a condition can hide the association that the cursor reads from each entity.
     */
    private function findJoinAlias(QueryBuilder $queryBuilder, string $join): ?string
    {
        /** @var array<string, list<Join>> $joinParts */
        $joinParts = $queryBuilder->getDQLPart('join');
        foreach ($joinParts as $joins) {
            foreach ($joins as $existing) {
                if ($join === $existing->getJoin() && null === $existing->getCondition() && null !== $existing->getAlias() && '' !== $existing->getAlias()) {
                    return $existing->getAlias();
                }
            }
        }

        return null;
    }

    private function addCursorJoin(QueryBuilder $queryBuilder, string $join): string
    {
        $aliases = $queryBuilder->getAllAliases();
        $index = 0;
        while (\in_array($alias = 'ux_pagination_join_'.$index, $aliases, true)) {
            ++$index;
        }

        // A LEFT JOIN keeps the rows whose association is empty; to-one joins never duplicate rows
        $queryBuilder->leftJoin($join, $alias);

        return $alias;
    }

    /**
     * @param list<string> $fields
     * @param list<string> $nullableFields
     *
     * @return list<int|string|float|null>
     */
    private function extractOrmCursorValues(QueryBuilder $queryBuilder, mixed $item, array $fields, array $nullableFields): array
    {
        $values = [];
        foreach ($fields as $field) {
            $nullable = \in_array($field, $nullableFields, true);
            if (!str_contains($field, '.')) {
                $values[] = $this->extractSingleCursorValue($item, $field, $nullable);
                continue;
            }

            $values[] = $this->normalizeCursorValue($this->readAssociationPath($queryBuilder, $item, $field), $nullable);
        }

        return $values;
    }

    private function readAssociationPath(QueryBuilder $queryBuilder, mixed $item, string $path): mixed
    {
        if (!\is_object($item)) {
            throw new RuntimeException(\sprintf('Cannot extract cursor field "%s" from item of type "%s".', $path, get_debug_type($item)));
        }

        $entityManager = $queryBuilder->getEntityManager();
        $metadata = $entityManager->getClassMetadata($queryBuilder->getRootEntities()[0]);
        $value = $item;

        foreach (explode('.', $path) as $step) {
            if (null === $value) {
                return null;
            }
            if (!\is_object($value)) {
                throw new RuntimeException(\sprintf('Cannot extract cursor field "%s" from item of type "%s".', $path, get_debug_type($item)));
            }

            $value = $metadata->getFieldValue($value, $step);
            if ($metadata->hasAssociation($step)) {
                $metadata = $entityManager->getClassMetadata($metadata->getAssociationTargetClass($step));
                // A related entity the query did not select is an uninitialized proxy
                if (\is_object($value)) {
                    $entityManager->initializeObject($value);
                }
            }
        }

        return $value;
    }

    private function cursorParameterPrefix(QueryBuilder $queryBuilder, int $count): string
    {
        $existing = [];
        foreach ($queryBuilder->getParameters() as $parameter) {
            $existing[(string) $parameter->getName()] = true;
        }
        $suffix = 0;

        do {
            $prefix = 'ux_pagination_cursor'.(0 === $suffix ? '' : '_'.$suffix);
            $available = true;
            for ($index = 0; $index < $count; ++$index) {
                if (isset($existing[$prefix.'_'.$index])) {
                    $available = false;
                    ++$suffix;

                    break;
                }
            }
        } while (!$available);

        return $prefix;
    }

    /**
     * @return array{mixed, string}
     */
    private function normalizeDoctrineCursorParameter(QueryBuilder $queryBuilder, string $field, int|string|float $value): array
    {
        $entityManager = $queryBuilder->getEntityManager();
        $resolved = $this->resolveFieldPath($queryBuilder, $field);
        $type = $resolved['metadata']->getTypeOfField($resolved['field']);

        // Symfony UID types (uuid, ulid): the cursor carries the string form, bound back as a UID
        // so the database compares it in its own storage format.
        $connection = $entityManager->getConnection();
        $uidType = $this->findUidType($connection, $type);
        if (null !== $uidType) {
            try {
                $value = $uidType->convertToPHPValue((string) $value, $connection->getDatabasePlatform());
            } catch (\Exception $exception) {
                throw new InvalidArgumentException(\sprintf('Invalid UID cursor value for field "%s".', $field), 0, $exception);
            }

            return [$value, $type];
        }

        // A custom type extending a supported one (a StringType subclass) is read as the type it extends
        $builtInType = null === $type ? null : $this->findBuiltInType($connection, $type);
        if (null === $type || null === $builtInType) {
            throw new InvalidArgumentException(\sprintf('Doctrine type "%s" of cursor field "%s" is not supported.', $type, $field));
        }
        // Handle mutable date types (expect DateTime objects)
        if (\in_array($builtInType, [Types::DATE_MUTABLE, Types::DATETIME_MUTABLE, Types::DATETIMETZ_MUTABLE], true)) {
            try {
                $value = new \DateTime((string) $value);
            } catch (\Exception $exception) {
                throw new InvalidArgumentException(\sprintf('Invalid date cursor value for field "%s".', $field), 0, $exception);
            }
            // Cursor values are normalized to UTC, but Doctrine binds date and
            // datetime columns as wall time in PHP's default timezone.
            $value = $value->setTimezone(new \DateTimeZone(date_default_timezone_get()));
        }
        // Handle immutable date types (expect DateTimeImmutable objects)
        elseif (\in_array($builtInType, [Types::DATE_IMMUTABLE, Types::DATETIME_IMMUTABLE, Types::DATETIMETZ_IMMUTABLE], true)) {
            try {
                $value = new \DateTimeImmutable((string) $value);
            } catch (\Exception $exception) {
                throw new InvalidArgumentException(\sprintf('Invalid date cursor value for field "%s".', $field), 0, $exception);
            }
            // Cursor values are normalized to UTC, but Doctrine binds date and
            // datetime columns as wall time in PHP's default timezone.
            $value = $value->setTimezone(new \DateTimeZone(date_default_timezone_get()));
        }

        return [$value, $type];
    }

    /**
     * The supported built-in type the type is, or extends.
     */
    private function findBuiltInType(Connection $connection, string $name): ?string
    {
        if (\array_key_exists($name, self::SUPPORTED_CURSOR_TYPES)) {
            return $name;
        }

        $types = $this->getTypeRegistry($connection);
        if (!$types->has($name)) {
            return null;
        }

        $type = $types->get($name);
        foreach (self::SUPPORTED_CURSOR_TYPES as $builtInName => $class) {
            if ($type instanceof $class) {
                return $builtInName;
            }
        }

        return null;
    }

    private function findUidType(Connection $connection, ?string $name): ?Type
    {
        if (null === $name) {
            return null;
        }

        $types = $this->getTypeRegistry($connection);
        if (!$types->has($name)) {
            return null;
        }

        $type = $types->get($name);

        return $type instanceof AbstractUidType ? $type : null;
    }

    /**
     * @return TypeProvider|TypeRegistry
     */
    private function getTypeRegistry(Connection $connection): object
    {
        $configuration = $connection->getConfiguration();

        // Configuration::getTypeProvider() replaces the static type registry since DBAL 4.6
        return method_exists($configuration, 'getTypeProvider') ? $configuration->getTypeProvider() : Type::getTypeRegistry();
    }

    private function normalizeCursorContextValue(QueryBuilder $queryBuilder, mixed $value): mixed
    {
        if ($value instanceof \DateTimeInterface) {
            return ['class' => $value::class, 'value' => $value->format('Y-m-d H:i:s.uP')];
        }
        if ($value instanceof \BackedEnum) {
            return ['class' => $value::class, 'value' => $value->value];
        }
        if ($value instanceof \UnitEnum) {
            return ['class' => $value::class, 'name' => $value->name];
        }
        if ($value instanceof AbstractUid) {
            return ['class' => $value::class, 'value' => (string) $value];
        }
        if (\is_object($value)) {
            $metadataFactory = $queryBuilder->getEntityManager()->getMetadataFactory();
            if (!$metadataFactory->isTransient($value::class)) {
                $identifier = $queryBuilder->getEntityManager()->getClassMetadata($value::class)->getIdentifierValues($value);
                if ([] === $identifier) {
                    throw new RuntimeException(\sprintf('Cannot bind a cursor to the unsaved Doctrine object "%s".', $value::class));
                }

                return [
                    'class' => $value::class,
                    'identifier' => $this->normalizeCursorContextValue($queryBuilder, $identifier),
                ];
            }

            throw new RuntimeException(\sprintf('Cannot derive a stable cursor context from Doctrine parameter object "%s". Use a scalar, enum, date, mapped entity, or change the query parameter.', $value::class));
        }
        if (\is_array($value)) {
            $normalized = [];
            foreach ($value as $key => $item) {
                $normalized[$key] = $this->normalizeCursorContextValue($queryBuilder, $item);
            }
            if (!array_is_list($normalized)) {
                ksort($normalized);
            }

            return $normalized;
        }
        if (null === $value || \is_scalar($value)) {
            return $value;
        }

        throw new RuntimeException(\sprintf('Cannot derive a stable cursor context from Doctrine parameter of type "%s".', get_debug_type($value)));
    }

    private function assertNoExistingCursorOrder(QueryBuilder $queryBuilder): void
    {
        $orderParts = $queryBuilder->getDQLPart('orderBy');
        if ([] === $orderParts) {
            return;
        }

        throw new InvalidArgumentException('Doctrine cursor pagination owns ORDER BY. Remove the source QueryBuilder order and configure it with cursor()->orderBy().');
    }

    private function getMainAlias(QueryBuilder $queryBuilder): string
    {
        /** @var array<int, \Doctrine\ORM\Query\Expr\From> $parts */
        $parts = $queryBuilder->getDQLPart('from');

        if (empty($parts)) {
            throw new RuntimeException('QueryBuilder has no FROM clause.');
        }

        $from = reset($parts);
        \assert($from instanceof \Doctrine\ORM\Query\Expr\From);

        $alias = $from->getAlias();

        return '' !== $alias ? $alias : 'entity';
    }

    /**
     * @return list<mixed>
     */
    private function getPaginatedResults(QueryBuilder $queryBuilder): array
    {
        // Only joins that may duplicate root rows need Doctrine's collection
        // paginator. Association joins to one entity preserve the LIMIT/OFFSET
        // semantics and can execute as one plain query.
        if (!$this->hasCollectionValuedOrUnknownJoin($queryBuilder)) {
            /** @var array<mixed> $rows */
            $rows = $queryBuilder->getQuery()->getResult();

            return array_values($rows);
        }

        $paginator = new DoctrinePaginator($queryBuilder->getQuery(), fetchJoinCollection: true);

        /** @var list<mixed> $results */
        $results = array_values(iterator_to_array($paginator));

        return $results;
    }

    /**
     * Detect whether a join can produce multiple SQL rows for one root entity.
     *
     * Association joins are resolved through Doctrine metadata, including
     * chained joins. Arbitrary range joins and joins that cannot be resolved
     * stay on the conservative collection-paginator path.
     */
    private function hasCollectionValuedOrUnknownJoin(QueryBuilder $queryBuilder): bool
    {
        /** @var array<string, list<Join>> $joinParts */
        $joinParts = $queryBuilder->getDQLPart('join');
        if ([] === $joinParts) {
            return false;
        }

        $aliases = [];
        foreach ($queryBuilder->getRootAliases() as $index => $alias) {
            $entity = $queryBuilder->getRootEntities()[$index] ?? null;
            if (\is_string($entity)) {
                $aliases[$alias] = $entity;
            }
        }

        $pending = [];
        foreach ($joinParts as $joins) {
            foreach ($joins as $join) {
                $pending[] = $join;
            }
        }

        while ([] !== $pending) {
            $remaining = [];
            $resolved = 0;

            foreach ($pending as $join) {
                if (!preg_match('/^([a-zA-Z_][a-zA-Z0-9_]*)\.([a-zA-Z_][a-zA-Z0-9_]*)$/D', $join->getJoin(), $matches)) {
                    return true;
                }

                [, $sourceAlias, $association] = $matches;
                if (!isset($aliases[$sourceAlias])) {
                    $remaining[] = $join;
                    continue;
                }

                $metadata = $queryBuilder->getEntityManager()->getClassMetadata($aliases[$sourceAlias]);
                if (!$metadata->hasAssociation($association)) {
                    return true;
                }
                if ($metadata->isCollectionValuedAssociation($association)) {
                    return true;
                }

                $targetAlias = $join->getAlias();
                if (null === $targetAlias || '' === $targetAlias) {
                    return true;
                }

                $aliases[$targetAlias] = $metadata->getAssociationTargetClass($association);
                ++$resolved;
            }

            if (0 === $resolved) {
                return true;
            }

            $pending = $remaining;
        }

        return false;
    }

    /**
     * Validate that all cursor field names are real entity fields
     * to prevent DQL injection via user-controlled sort parameters.
     *
     * @param list<string> $fields
     */
    private function validateFieldNames(QueryBuilder $queryBuilder, array $fields): void
    {
        foreach ($fields as $field) {
            $this->resolveFieldPath($queryBuilder, $field);
        }
    }

    /**
     * @param non-empty-list<string> $cursorFields
     *
     * @return non-empty-list<string>
     */
    private function ensureDeterministicCursorFields(QueryBuilder $queryBuilder, array $cursorFields): array
    {
        $identifiers = $this->getIdentifierFieldNames($queryBuilder);
        $lowercaseCursorFields = array_map('strtolower', $cursorFields);

        foreach ($identifiers as $identifier) {
            if (\in_array(strtolower($identifier), $lowercaseCursorFields, true)) {
                continue;
            }

            $cursorFields[] = $identifier;
        }

        return $cursorFields;
    }

    /**
     * @return list<string>
     */
    private function getIdentifierFieldNames(QueryBuilder $queryBuilder): array
    {
        $entityClass = $queryBuilder->getRootEntities()[0];

        $identifiers = $queryBuilder
            ->getEntityManager()
            ->getClassMetadata($entityClass)
            ->getIdentifierFieldNames();

        if ([] === $identifiers) {
            throw new RuntimeException(\sprintf('Entity "%s" has no identifier field.', $entityClass));
        }

        return array_values($identifiers);
    }

    /**
     * Doctrine ORM 3.7+ takes PHP 8.6's SortDirection (symfony/polyfill-php86 before 8.6) and deprecates a string direction; older versions only take the string.
     *
     * @param 'ASC'|'DESC' $direction
     */
    private static function sortDirection(string $direction): string|\SortDirection
    {
        if (!self::acceptsSortDirection()) {
            return $direction;
        }

        return 'ASC' === $direction ? \SortDirection::Ascending : \SortDirection::Descending;
    }

    private static function acceptsSortDirection(): bool
    {
        if (null !== self::$acceptsSortDirection) {
            return self::$acceptsSortDirection;
        }

        $type = new \ReflectionParameter([QueryBuilder::class, 'addOrderBy'], 'order')->getType();
        $types = $type instanceof \ReflectionUnionType ? $type->getTypes() : [$type];

        foreach ($types as $namedType) {
            if ($namedType instanceof \ReflectionNamedType && \SortDirection::class === $namedType->getName()) {
                return self::$acceptsSortDirection = true;
            }
        }

        return self::$acceptsSortDirection = false;
    }

    private function unbindUnusedParameters(QueryBuilder $queryBuilder): void
    {
        if ($queryBuilder->getParameters()->isEmpty()) {
            return;
        }

        $mappings = new Parser($queryBuilder->getQuery())->parse()->getParameterMappings();
        $queryBuilder->setParameters($queryBuilder->getParameters()->filter(
            static fn (Parameter $parameter): bool => \array_key_exists($parameter->getName(), $mappings),
        ));
    }
}
