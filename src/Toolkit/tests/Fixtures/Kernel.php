<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Toolkit\Tests\Fixtures;

use Symfony\Bridge\Twig\Extension\FormExtension;
use Symfony\Bridge\Twig\Form\TwigRendererEngine;
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Bundle\TwigBundle\TwigBundle;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\Form\FormRenderer;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;
use Symfony\UX\Icons\UXIconsBundle;
use Symfony\UX\Toolkit\UXToolkitBundle;
use Symfony\UX\TwigComponent\TwigComponentBundle;
use TalesFromADev\Twig\Extra\Tailwind\Bridge\Symfony\Bundle\TalesFromADevTwigExtraTailwindBundle;
use Twig\Extra\TwigExtraBundle\TwigExtraBundle;

use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

final class Kernel extends BaseKernel
{
    use MicroKernelTrait;

    public function registerBundles(): iterable
    {
        return [
            new FrameworkBundle(),
            new TwigBundle(),
            new TwigComponentBundle(),
            new TwigExtraBundle(),
            new UXIconsBundle(),
            new TalesFromADevTwigExtraTailwindBundle(),
            new UXToolkitBundle(),
        ];
    }

    protected function configureContainer(ContainerConfigurator $container): void
    {
        $container->extension('framework', [
            'secret' => 'S3CRET',
            'test' => true,
            'router' => ['utf8' => true],
            'secrets' => false,
            'http_method_override' => false,
            'php_errors' => ['log' => true],
            'property_access' => true,
            'http_client' => true,
            ...(self::VERSION_ID >= 60200 ? [
                'handle_all_throwables' => true,
            ] : []),
            ...(self::VERSION_ID >= 70300 ? [
                'property_info' => ['with_constructor_extractor' => false],
            ] : []),
        ]);

        $container->extension('twig', [
            'default_path' => __DIR__.'/../../kits',
            'paths' => [
                \dirname(new \ReflectionClass(FormExtension::class)->getFileName(), 2).'/Resources/views/Form' => null,
            ],
        ]);

        $container->extension('twig_component', [
            'anonymous_template_directory' => 'components/',
            'defaults' => [],
        ]);

        // Kit icons are vendored under tests/Fixtures/icons to render offline.
        // To re-import: flip `on_demand`/`auto_lock` on, run the suite once, revert.
        $container->extension('ux_icons', [
            'icon_dir' => __DIR__.'/icons',
            'iconify' => [
                'on_demand' => false,
            ],
        ]);

        $container->services()
            ->set(SecurityTwigStubExtension::class)
                ->tag('twig.extension')

            // TwigBundle only registers these when symfony/form is not a dev dependency
            ->set(FormExtension::class)
                ->tag('twig.extension')
            ->set(TwigRendererEngine::class)
                ->args([['form_div_layout.html.twig'], service('twig')])
            ->set(FormRenderer::class)
                ->args([service(TwigRendererEngine::class)])
                ->tag('twig.runtime')

            ->alias('ux_toolkit.kit.kit_factory', '.ux_toolkit.kit.kit_factory')
                ->public()

            ->alias('ux_toolkit.kit.kit_synchronizer', '.ux_toolkit.kit.kit_synchronizer')
                ->public()

            ->alias('ux_toolkit.registry.registry_factory', '.ux_toolkit.registry.registry_factory')
                ->public()

            ->alias('ux_toolkit.registry.local', '.ux_toolkit.registry.local')
                ->public()
        ;
    }
}
