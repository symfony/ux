<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Breadcrumb\EventListener;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Event\ControllerArgumentsEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\UX\Breadcrumb\Attribute\Breadcrumb;
use Symfony\UX\Breadcrumb\BreadcrumbTrail;
use Symfony\UX\Breadcrumb\ParentCrumbArgumentResolver;
use Symfony\UX\Breadcrumb\ParentCrumbCollector;
use Symfony\UX\Breadcrumb\ReferencedArguments;
use Symfony\UX\Breadcrumb\RootCrumbProviderInterface;

/**
 * Collects the #[Breadcrumb] attributes of the matched controller into a trail on the request.
 *
 * Nothing is translated or turned into a URL here. See BreadcrumbResolver.
 *
 * @internal
 *
 * @author Romain Monteil <monteil.romain@gmail.com>
 */
final class BreadcrumbListener implements EventSubscriberInterface
{
    /**
     * @param iterable<RootCrumbProviderInterface> $rootCrumbProviders
     */
    public function __construct(
        private readonly iterable $rootCrumbProviders = [],
        private readonly ?ParentCrumbCollector $parentCrumbCollector = null,
        private readonly ?ParentCrumbArgumentResolver $parentCrumbArgumentResolver = null,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            // Must run after RequestPayloadValueResolver, at -10100 on Symfony 8.x and at 0 on 7.4, so the #[Map*] arguments a crumb expression reads are already mapped into their DTOs.
            KernelEvents::CONTROLLER_ARGUMENTS => [
                ['buildTrail', -10200],
            ],
        ];
    }

    public function buildTrail(ControllerArgumentsEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $request = $event->getRequest();

        $route = $request->attributes->getString('_route');

        $routeParameters = $request->attributes->get('_route_params', []);
        if (!\is_array($routeParameters)) {
            $routeParameters = [];
        }
        // Route parameters are always named, but the attribute bag cannot promise it.
        $routeParameters = array_filter($routeParameters, \is_string(...), \ARRAY_FILTER_USE_KEY);

        /** @var list<Breadcrumb> $crumbs */
        $crumbs = array_values($event->getAttributes(Breadcrumb::class));

        $own = $crumbs;
        $ancestorContext = null;
        $collector = $this->parentCrumbCollector;
        if (null !== $collector && array_any($crumbs, static fn (Breadcrumb $crumb): bool => null !== $crumb->parent)) {
            $crumbs = $collector->collect($event->getController(), $crumbs, $routeParameters);
            $own = array_values(array_filter($crumbs, static fn (Breadcrumb $crumb): bool => null === $collector->actionOf($crumb)));
            $ancestorContext = $this->parentCrumbArgumentResolver?->contextProvider($request, $route, $routeParameters);
        }

        $roots = $this->roots($route, $request);

        $trail = new BreadcrumbTrail(
            $route,
            $routeParameters,
            ReferencedArguments::select([...$roots, ...$own], $event->getNamedArguments()),
            $ancestorContext,
        );

        $trail->append(...$crumbs);

        if ([] !== $roots) {
            $trail->prepend(...$roots);
        }

        $request->attributes->set(BreadcrumbTrail::ATTRIBUTE, $trail);
    }

    /**
     * @return list<Breadcrumb>
     */
    private function roots(string $route, Request $request): array
    {
        $roots = [];
        foreach ($this->rootCrumbProviders as $provider) {
            foreach ($provider($route, $request) as $crumb) {
                $roots[] = $crumb;
            }
        }

        return $roots;
    }
}
