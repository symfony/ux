<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Breadcrumb;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Attribute\ValueResolver;
use Symfony\Component\HttpKernel\Controller\ArgumentResolverInterface;
use Symfony\UX\Breadcrumb\Attribute\Breadcrumb;

/**
 * @internal
 *
 * @author Romain Monteil <monteil.romain@gmail.com>
 */
final class ParentCrumbArgumentResolver
{
    public function __construct(
        private readonly ParentCrumbCollector $collector,
        private readonly ArgumentResolverInterface $argumentResolver,
    ) {
    }

    /**
     * The request the ancestors see only holds the route parameters, so it does not point back at the trail stored on the current request.
     *
     * @param array<string, mixed> $routeParameters
     *
     * @return \Closure(Breadcrumb): ?array<string, mixed>
     */
    public function contextProvider(Request $request, string $route, array $routeParameters): \Closure
    {
        $ancestorRequest = $request->duplicate(null, null, [...$routeParameters, '_route' => $route, '_route_params' => $routeParameters]);
        $resolved = [];

        return function (Breadcrumb $crumb) use ($ancestorRequest, &$resolved): ?array {
            if (null === $action = $this->collector->actionOf($crumb)) {
                return null;
            }

            $id = \sprintf('%s::%s', ...$action);
            $resolved[$id] ??= $this->arguments($action, $ancestorRequest);

            return ReferencedArguments::select([$crumb], $resolved[$id]);
        };
    }

    /**
     * A failure leaves the context empty: a crumb must not take the page down.
     *
     * @param array{class-string, string} $action
     *
     * @return array<string, mixed>
     */
    private function arguments(array $action, Request $request): array
    {
        try {
            $reflector = new \ReflectionMethod(...$action);
            $values = $this->argumentResolver->getArguments($request, static fn (): null => null, $reflector);
        } catch (\Throwable) {
            return [];
        }

        $arguments = [];
        foreach ($reflector->getParameters() as $index => $parameter) {
            if ($parameter->isVariadic() || !\array_key_exists($index, $values)) {
                break;
            }

            // A payload mapping is only completed by a kernel listener, so the resolver alone hands back the attribute.
            if (!$values[$index] instanceof ValueResolver) {
                $arguments[$parameter->getName()] = $values[$index];
            }
        }

        return $arguments;
    }
}
