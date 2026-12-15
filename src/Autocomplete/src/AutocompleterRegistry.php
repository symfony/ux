<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Autocomplete;

use Symfony\Component\DependencyInjection\ServiceLocator;

/**
 * @author Ryan Weaver <ryan@symfonycasts.com>
 */
final class AutocompleterRegistry
{
    /**
     * @param array<string, string> $routes The route that serves each autocompleter, by alias
     */
    public function __construct(
        private ServiceLocator $autocompletersLocator,
        private array $routes = [],
    ) {
    }

    public function getAutocompleter(string $alias): AutocompleterInterface|EntityAutocompleterInterface|null
    {
        return $this->autocompletersLocator->has($alias) ? $this->autocompletersLocator->get($alias) : null;
    }

    /**
     * Returns the only route that serves the autocompleter, or null when any route can serve it.
     */
    public function getAutocompleterRoute(string $alias): ?string
    {
        return $this->routes[$alias] ?? null;
    }

    /**
     * @return list<string>
     */
    public function getAutocompleterNames(): array
    {
        return array_keys($this->autocompletersLocator->getProvidedServices());
    }
}
