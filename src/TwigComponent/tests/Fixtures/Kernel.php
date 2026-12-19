<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\TwigComponent\Tests\Fixtures;

use Psr\Log\NullLogger;
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Bundle\TwigBundle\TwigBundle;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;
use Symfony\UX\TwigComponent\Event\PostMountEvent;
use Symfony\UX\TwigComponent\Event\PostRenderEvent;
use Symfony\UX\TwigComponent\Event\PreCreateForRenderEvent;
use Symfony\UX\TwigComponent\Event\PreMountEvent;
use Symfony\UX\TwigComponent\Event\PreRenderEvent;
use Symfony\UX\TwigComponent\Tests\Fixtures\Bundle\AcmeBundle\AcmeBundle;
use Symfony\UX\TwigComponent\Tests\Fixtures\Component\ComponentB;
use Symfony\UX\TwigComponent\Tests\Fixtures\EventListener\ComponentEventRecorder;
use Symfony\UX\TwigComponent\TwigComponentBundle;
use Twig\Extra\TwigExtraBundle\TwigExtraBundle;

/**
 * @author Kevin Bond <kevinbond@gmail.com>
 */
final class Kernel extends BaseKernel
{
    use MicroKernelTrait;

    public function registerBundles(): iterable
    {
        yield new FrameworkBundle();
        yield new TwigBundle();
        yield new TwigComponentBundle();
        yield new TwigExtraBundle();
        yield new AcmeBundle();
    }

    protected function configureContainer(ContainerConfigurator $c): void
    {
        $frameworkConfig = [
            'secret' => 'S3CRET',
            'test' => 'without_test_container' !== $this->environment,
            'router' => ['utf8' => true],
            'secrets' => false,
            'http_method_override' => false,
            'php_errors' => ['log' => true],
            ...(self::VERSION_ID >= 60200 ? [
                'handle_all_throwables' => true,
            ] : []),
            ...(self::VERSION_ID >= 70300 ? [
                'property_info' => ['with_constructor_extractor' => false],
            ] : []),
        ];
        $c->extension('framework', $frameworkConfig);

        $c->extension('twig', [
            'default_path' => '%kernel.project_dir%/tests/Fixtures/templates',
        ]);

        $twigComponentConfig = [];
        $acmeDefaults = [
            'name_prefix' => 'AcmePrefix',
        ];
        if ('no_template_directory' !== $this->environment) {
            $acmeDefaults['template_directory'] = 'acme_components';
        }
        $twigComponentConfig['defaults'] = [
            'Symfony\UX\TwigComponent\Tests\Fixtures\Component\\' => 'components/',
            'Symfony\UX\TwigComponent\Tests\Fixtures\AcmeComponent\\' => $acmeDefaults,
        ];

        $twigComponentConfig['anonymous_template_directory'] = 'components';
        if ('anonymous_directory' === $this->environment) {
            $twigComponentConfig['anonymous_template_directory'] = 'anonymous';
        }

        $c->extension('twig_component', $twigComponentConfig);

        $services = $c->services()
            ->defaults()
                ->autowire()
                ->autoconfigure()
            ->load(__NAMESPACE__.'\\', __DIR__)
            ->set('logger', NullLogger::class)
            ->set('component_b', ComponentB::class)->autoconfigure()->autowire()
            ->set('component_d', ComponentB::class)->tag('twig.component', [
                'key' => 'component_d',
                'template' => 'components/custom2.html.twig',
            ])
        ;

        if ('scoped_listener' === $this->environment) {
            $services->set('scoped_component', ComponentB::class)
                ->tag('twig.component', [
                    'key' => 'scoped_component',
                    'template' => 'components/custom2.html.twig',
                    'scoped' => true,
                ])
            ;
            $scopes = [
                'scoped_listener' => ['metadata' => 'scoped'],
                'props_scoped_listener' => ['props' => ['data-scoped', 'dataScoped']],
            ];
            foreach ($scopes as $id => $scope) {
                $recorder = $services->set($id, ComponentEventRecorder::class)
                    ->tag('ux.twig_component.scoped_listener', $scope)
                ;
                foreach ([PreCreateForRenderEvent::class, PreMountEvent::class, PostMountEvent::class, PreRenderEvent::class, PostRenderEvent::class] as $eventClass) {
                    $recorder->tag('kernel.event_listener', ['event' => $eventClass]);
                }
            }
        }

        if ('without_test_container' === $this->environment) {
            $services->alias('public_component_factory', 'ux.twig_component.component_factory')->public();
        }

        if ('missing_key' === $this->environment) {
            $services->set('missing_key', ComponentB::class)
                ->tag('twig.component')
            ;
        }

        if ('missing_key_with_collision' === $this->environment) {
            $services->set('component_b_1', ComponentB::class)
                ->tag('twig.component', [
                    'key' => 'ComponentB',
                ])
            ;
            // this will try to reuse the same ComponentB name
            $services->set('component_b_2', ComponentB::class)
                ->tag('twig.component')
            ;
        }
    }
}
