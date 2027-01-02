<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use Symfony\UX\Translator\CacheWarmer\DumpDirectoryCacheWarmer;
use Symfony\UX\Translator\CacheWarmer\TranslationsCacheWarmer;
use Symfony\UX\Translator\Command\WarmCacheCommand;
use Symfony\UX\Translator\MessageParameters\Extractor\IntlMessageParametersExtractor;
use Symfony\UX\Translator\MessageParameters\Extractor\MessageParametersExtractor;
use Symfony\UX\Translator\MessageParameters\Printer\TypeScriptMessageParametersPrinter;
use Symfony\UX\Translator\TranslationsDumper;

/*
 * @author Hugo Alliaume <hugo@alliau.me>
 */
return static function (ContainerConfigurator $container): void {
    $container->services()
        ->set('ux.translator.cache_warmer.translations_cache_warmer', TranslationsCacheWarmer::class)
            ->args([
                service('translator'),
                service('ux.translator.translations_dumper'),
                abstract_arg('dump_directory'),
                abstract_arg('dump_typescript'),
                abstract_arg('included_domains'),
                abstract_arg('excluded_domains'),
                abstract_arg('keys_patterns'),
                param('kernel.default_locale'),
                [],
            ])
            ->tag('kernel.cache_warmer')

        ->set('ux.translator.cache_warmer.dump_directory_cache_warmer', DumpDirectoryCacheWarmer::class)
            ->args([
                service('filesystem'),
                abstract_arg('dump_directory'),
            ])
            ->tag('kernel.cache_warmer')

        ->set('ux.translator.translations_dumper', TranslationsDumper::class)
            ->args([
                service('ux.translator.message_parameters.extractor.message_parameters_extractor'),
                service('ux.translator.message_parameters.extractor.intl_message_parameters_extractor'),
                service('ux.translator.message_parameters.printer.typescript_message_parameters_printer'),
                service('filesystem'),
            ])

        ->set('ux.translator.message_parameters.extractor.message_parameters_extractor', MessageParametersExtractor::class)

        ->set('ux.translator.message_parameters.extractor.intl_message_parameters_extractor', IntlMessageParametersExtractor::class)

        ->set('ux.translator.message_parameters.printer.typescript_message_parameters_printer', TypeScriptMessageParametersPrinter::class)

        ->set('.ux_translator.command.warm_cache', WarmCacheCommand::class)
            ->args([
                service('ux.translator.cache_warmer.translations_cache_warmer'),
                param('kernel.cache_dir'),
            ])
            ->tag('console.command')
    ;
};
