<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Translator\DependencyInjection\Compiler;

use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;

/**
 * Gives the cache warmer the locales that the translator warms up.
 *
 * @author Hugo Alliaume <hugo@alliau.me>
 *
 * @internal
 */
final class TranslatorLocalesPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container): void
    {
        if (!$container->hasDefinition('translator.default')) {
            return;
        }

        $locales = $container->getParameter('kernel.enabled_locales');
        if (!$locales) {
            $arguments = $container->getDefinition('translator.default')->getArguments();
            $locales = ['%kernel.default_locale%', ...array_keys($arguments[4]['resource_files'] ?? [])];
        }

        $container->getDefinition('ux.translator.cache_warmer.translations_cache_warmer')->setArgument(8, $locales);
    }
}
