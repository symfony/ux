<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Turbo\Tests\Fixtures;

use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\Configuration;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\Mapping\Driver\AttributeDriver;
use Doctrine\ORM\Tools\SchemaTool;

/**
 * Creates an in-memory sqlite EntityManager holding every entity under Fixtures/Entity.
 *
 * @internal
 */
final class EntityManagerFactory
{
    public static function create(): EntityManager
    {
        $config = new Configuration();
        $config->setMetadataDriverImpl(new AttributeDriver([__DIR__.'/Entity']));

        // @phpstan-ignore function.alreadyNarrowedType, function.impossibleType (native lazy objects need ORM 3.4)
        if (\PHP_VERSION_ID >= 80400 && method_exists($config, 'enableNativeLazyObjects')) {
            $config->enableNativeLazyObjects(true);
        } else {
            $config->setProxyDir(sys_get_temp_dir());
            $config->setProxyNamespace('Proxies');
            $config->setAutoGenerateProxyClasses(true);
        }

        $connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true], $config);

        // ORM < 2.13 has a protected constructor
        if ((new \ReflectionMethod(EntityManager::class, '__construct'))->isPublic()) {
            // @phpstan-ignore new.protectedConstructor, arguments.count
            $entityManager = new EntityManager($connection, $config);
        } else {
            // @phpstan-ignore staticMethod.notFound
            $entityManager = EntityManager::create($connection, $config);
        }

        // @phpstan-ignore argument.type (ORM 2.9 doesn't type the metadata as a list)
        (new SchemaTool($entityManager))->createSchema($entityManager->getMetadataFactory()->getAllMetadata());

        return $entityManager;
    }
}
