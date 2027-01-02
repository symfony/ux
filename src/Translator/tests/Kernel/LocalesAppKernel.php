<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Translator\Tests\Kernel;

use Symfony\Component\Config\Loader\LoaderInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;

/**
 * @author Hugo Alliaume <hugo@alliau.me>
 *
 * @internal
 */
final class LocalesAppKernel extends StableCacheDirAppKernel
{
    /**
     * @param list<string> $enabledLocales
     */
    public function __construct(
        string $tmpDir,
        private array $enabledLocales,
    ) {
        parent::__construct($tmpDir);
    }

    public function registerContainerConfiguration(LoaderInterface $loader): void
    {
        $loader->load(function (ContainerBuilder $container) {
            $container->loadFromExtension('framework', [
                'secret' => '$ecret',
                'test' => true,
                'default_locale' => 'de',
                'enabled_locales' => $this->enabledLocales,
                'translator' => [
                    'fallbacks' => ['it'],
                    'default_path' => '%kernel.project_dir%/tests/Fixtures/translations',
                ],
                'http_method_override' => false,
            ]);
            $container->loadFromExtension('ux_translator', [
                'dump_directory' => $this->getDumpDir(),
            ]);
        });
    }
}
