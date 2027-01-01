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

use Symfony\Component\ExpressionLanguage\ExpressionLanguage;
use Symfony\UX\Breadcrumb\BreadcrumbResolver;
use Symfony\UX\Breadcrumb\BreadcrumbTrailProvider;
use Symfony\UX\Breadcrumb\EventListener\BreadcrumbListener;
use Symfony\UX\Breadcrumb\ParentCrumbArgumentResolver;
use Symfony\UX\Breadcrumb\ParentCrumbCollector;

return static function (ContainerConfigurator $container): void {
    $services = $container->services()
        ->defaults()
            ->private()
    ;

    $services->set('ux_breadcrumb.listener', BreadcrumbListener::class)
        ->arg('$rootCrumbProviders', tagged_iterator('ux_breadcrumb.root_crumb_provider'))
        ->arg('$parentCrumbCollector', service('ux_breadcrumb.parent_crumb_collector'))
        ->arg('$parentCrumbArgumentResolver', service('ux_breadcrumb.parent_crumb_argument_resolver'))
        ->tag('kernel.event_subscriber')
    ;

    $services->set('ux_breadcrumb.parent_crumb_argument_resolver', ParentCrumbArgumentResolver::class)
        ->arg('$collector', service('ux_breadcrumb.parent_crumb_collector'))
        ->arg('$argumentResolver', service('argument_resolver'))
    ;

    $services->set('ux_breadcrumb.parent_crumb_collector', ParentCrumbCollector::class)
        ->arg('$router', service('router'))
        ->arg('$cache', service('.ux_breadcrumb.cache'))
        ->arg('$checker', service('ux_breadcrumb.parent_crumb_checker')->nullOnInvalid())
    ;

    // Crumb expressions are static strings parsed once, so a node-local, deploy-scoped pool beats a shared cache round-trip.
    $services->set('.ux_breadcrumb.cache')
        ->parent('cache.system')
        ->private()
        ->tag('cache.pool')
    ;

    // Not autoconfigured on purpose: that would pull in the providers written for other expression languages, such as security or routing.
    $services->set('ux_breadcrumb.expression_language', ExpressionLanguage::class)
        ->args([
            service('.ux_breadcrumb.cache'),
            tagged_iterator('ux_breadcrumb.expression_function_provider'),
        ])
    ;

    $services->set('ux_breadcrumb.resolver', BreadcrumbResolver::class)
        ->arg('$urlGenerator', service('router'))
        ->arg('$expressionLanguage', service('ux_breadcrumb.expression_language'))
        ->arg('$translator', service('translator')->nullOnInvalid())
        ->arg('$defaultTranslationDomain', abstract_arg('default translation domain'))
        ->arg('$propertyAccessor', service('property_accessor'))
    ;

    $services->set('ux_breadcrumb.trail_provider', BreadcrumbTrailProvider::class)
        ->arg('$requestStack', service('request_stack'))
    ;

    $services->alias(BreadcrumbTrailProvider::class, 'ux_breadcrumb.trail_provider');
};
