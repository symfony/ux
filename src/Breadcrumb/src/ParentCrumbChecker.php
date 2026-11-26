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

use Symfony\UX\Breadcrumb\Attribute\Breadcrumb;
use Symfony\UX\Breadcrumb\Exception\LogicException;

/**
 * Only registered in debug mode.
 *
 * @internal
 *
 * @author Romain Monteil <monteil.romain@gmail.com>
 */
final class ParentCrumbChecker
{
    /**
     * A bare placeholder falls back to the route parameter of the same name, so it only needs one of the two.
     *
     * @param string               $owner           the controller class or action that declares the ancestor
     * @param string               $action          the action the ancestor's arguments are read from
     * @param list<string>         $argumentNames
     * @param array<string, mixed> $routeParameters the parameters of the current route
     */
    public function check(Breadcrumb $ancestor, string $owner, string $action, array $argumentNames, array $routeParameters): void
    {
        if (false === $ancestor->translationDomain) {
            return;
        }

        foreach (LabelPattern::parse($ancestor->label) as $placeholder) {
            if (null !== $argument = $placeholder['argument']) {
                if (!\in_array($argument, $argumentNames, true)) {
                    throw new LogicException(\sprintf('The breadcrumb "%s" of "%s" reads the argument "$%s", which "%s" does not have.', $ancestor->label, $owner, $argument, $action));
                }

                continue;
            }

            $variable = $placeholder['variable'];
            if (!\in_array($variable, $argumentNames, true) && !\array_key_exists($variable, $routeParameters)) {
                throw new LogicException(\sprintf('The breadcrumb "%s" of "%s" reads "%s", which is neither an argument of "%s" nor a parameter of the current route.', $ancestor->label, $owner, $placeholder['placeholder'], $action));
            }
        }
    }

    /**
     * @param list<string> $required
     * @param array<mixed> $routeParameters the current route parameters and the request context parameters
     */
    public function checkRouteParameters(Breadcrumb $ancestor, string $owner, string $action, array $required, array $routeParameters): void
    {
        foreach ($required as $parameter) {
            if (!\array_key_exists($parameter, $routeParameters)) {
                throw new LogicException(\sprintf('The breadcrumb "%s" of "%s" links to the route "%s", which needs "%s", but the route of "%s" has no such parameter. Set its "route" and "parameters" options.', $ancestor->label, $owner, $ancestor->route, $parameter, $action));
            }
        }
    }

    /**
     * @param list<string> $routes
     */
    public function checkRoutes(Breadcrumb $crumb, string $action, array $routes): void
    {
        if (\count($routes) > 1) {
            throw new LogicException(\sprintf('The breadcrumb "%s" of "%s" has no route, and its action has several: "%s". Set its "route" option.', $crumb->label, $action, implode('", "', $routes)));
        }
    }
}
