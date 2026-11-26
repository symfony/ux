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

use Symfony\Component\ExpressionLanguage\Expression;
use Symfony\Component\ExpressionLanguage\ExpressionLanguage;
use Symfony\Component\PropertyAccess\PropertyAccessor;
use Symfony\Component\PropertyAccess\PropertyAccessorInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Contracts\Translation\TranslatableInterface;
use Symfony\Contracts\Translation\TranslatorInterface;
use Symfony\UX\Breadcrumb\Attribute\Breadcrumb;

/**
 * @phpstan-import-type Placeholder from LabelPattern
 *
 * @internal
 *
 * @author Romain Monteil <monteil.romain@gmail.com>
 */
final class BreadcrumbResolver
{
    public function __construct(
        private readonly UrlGeneratorInterface $urlGenerator,
        private readonly ExpressionLanguage $expressionLanguage,
        private readonly ?TranslatorInterface $translator = null,
        private readonly ?string $defaultTranslationDomain = null,
        private readonly PropertyAccessorInterface $propertyAccessor = new PropertyAccessor(),
    ) {
    }

    /**
     * Only a pattern label that resolves empty is dropped: a label empty as written belongs to a crumb shown through its `extra`, such as an icon.
     *
     * @return list<BreadcrumbItem>
     */
    public function resolve(BreadcrumbTrail $trail, int $referenceType = UrlGeneratorInterface::ABSOLUTE_PATH): array
    {
        $crumbs = $trail->all();
        $last = \count($crumbs) - 1;

        $items = [];
        foreach ($crumbs as $index => $crumb) {
            $label = $this->resolveLabel($crumb, $trail);
            if ($index !== $last && '' === trim($label) && false !== $crumb->translationDomain && [] !== LabelPattern::parse($crumb->label)) {
                continue;
            }

            $items[] = new BreadcrumbItem(
                label: $label,
                url: $this->resolveUrl($crumb, $trail, $index === $last, $referenceType),
                extra: $crumb->extra,
            );
        }

        return $items;
    }

    private function resolveLabel(Breadcrumb $crumb, BreadcrumbTrail $trail): string
    {
        if (false !== $crumb->translationDomain && [] !== $placeholders = LabelPattern::parse($crumb->label)) {
            return $this->patternLabel($crumb, $placeholders, $trail);
        }

        return $this->translatedLabel($crumb->label, $crumb, $trail);
    }

    /**
     * `translationDomain` is a tri-state: null translates against the default domain, a string against that domain, and false leaves the label untouched.
     */
    private function translatedLabel(string $label, Breadcrumb $crumb, BreadcrumbTrail $trail): string
    {
        if (false === $crumb->translationDomain || null === $this->translator) {
            return $label;
        }

        return $this->translator->trans(
            $label,
            $this->translationParameters($crumb, $trail),
            $crumb->translationDomain ?? $this->defaultTranslationDomain,
        );
    }

    /**
     * Each placeholder that cannot be read or turned into a string degrades to an empty string.
     *
     * @param non-empty-list<Placeholder> $placeholders
     */
    private function patternLabel(Breadcrumb $crumb, array $placeholders, BreadcrumbTrail $trail): string
    {
        $replacements = [];
        foreach ($placeholders as $placeholder) {
            $replacements[$placeholder['placeholder']] = $this->stringify($this->placeholderValue($placeholder, $crumb, $trail));
        }

        return strtr($crumb->label, $replacements);
    }

    /**
     * PropertyAccessor reads an array or an ArrayAccess only with the `[key]` syntax, so the path is walked one segment at a time.
     *
     * @param Placeholder $placeholder
     */
    private function placeholderValue(array $placeholder, Breadcrumb $crumb, BreadcrumbTrail $trail): mixed
    {
        if (null === $argument = $placeholder['argument']) {
            return $trail->contextFor($crumb)[$placeholder['variable']] ?? $trail->routeParameters[$placeholder['variable']] ?? null;
        }

        $value = $trail->contextFor($crumb)[$argument] ?? null;

        try {
            foreach (explode('.', $placeholder['path'] ?? $placeholder['variable']) as $segment) {
                if (!\is_object($value) && !\is_array($value)) {
                    return null;
                }

                $value = $this->propertyAccessor->getValue($value, \is_array($value) || $value instanceof \ArrayAccess ? '['.$segment.']' : $segment);
            }

            return $value;
        } catch (\Throwable) {
            return null;
        }
    }

    private function stringify(mixed $value): string
    {
        if ($value instanceof TranslatableInterface && null !== $this->translator) {
            return $value->trans($this->translator);
        }

        return \is_scalar($value) || $value instanceof \Stringable ? (string) $value : '';
    }

    /**
     * The current page is not a link, so it needs no URL, unless an absolute reference is asked for, where every entry must carry one (JSON-LD).
     */
    private function resolveUrl(
        Breadcrumb $crumb,
        BreadcrumbTrail $trail,
        bool $isCurrent,
        int $referenceType,
    ): ?string {
        $absolute = UrlGeneratorInterface::ABSOLUTE_URL === $referenceType;

        if ($isCurrent && !$absolute) {
            return null;
        }

        // The current page falls back to the matched route, so JSON-LD gets its absolute URL.
        $route = $crumb->route ?? ($isCurrent && '' !== $trail->route ? $trail->route : null);
        if (null === $route) {
            return null;
        }

        try {
            // Evaluation belongs inside the try: a failing expression must degrade, not throw.
            $parameters = $isCurrent && null === $crumb->route
                ? $trail->routeParameters
                : $this->urlParameters($crumb, $trail);

            return $this->urlGenerator->generate($route, $parameters, $referenceType);
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * A bare name is taken from the matched route and skipped when the route has none.
     * The keyed entries come after, so they win over a bare name.
     *
     * @return array<string, mixed>
     */
    private function urlParameters(Breadcrumb $crumb, BreadcrumbTrail $trail): array
    {
        $inherited = [];
        $keyed = [];
        foreach ($crumb->parameters as $key => $value) {
            if (!\is_int($key)) {
                $keyed[$key] = $value;
            } elseif (\is_string($value) && \array_key_exists($value, $trail->routeParameters)) {
                $inherited[$value] = $trail->routeParameters[$value];
            }
        }

        return [...$inherited, ...array_map(fn (mixed $value): mixed => $this->evaluate($value, $crumb, $trail), $keyed)];
    }

    /**
     * A parameter that cannot be evaluated, or whose value the translator cannot format, is left out, so the translator keeps its placeholder instead of failing on a value of the wrong type.
     * The other parameters are still passed.
     *
     * @return array<string, mixed>
     */
    private function translationParameters(Breadcrumb $crumb, BreadcrumbTrail $trail): array
    {
        $parameters = [];
        foreach ($crumb->translationParameters as $key => $value) {
            try {
                $value = $this->evaluate($value, $crumb, $trail);
            } catch (\Throwable) {
                continue;
            }

            if (null === $value || \is_scalar($value) || $value instanceof \Stringable || $value instanceof TranslatableInterface || $value instanceof \DateTimeInterface) {
                $parameters[$key] = $value;
            }
        }

        return $parameters;
    }

    private function evaluate(mixed $value, Breadcrumb $crumb, BreadcrumbTrail $trail): mixed
    {
        return $value instanceof Expression ? $this->expressionLanguage->evaluate($value, $trail->contextFor($crumb)) : $value;
    }
}
