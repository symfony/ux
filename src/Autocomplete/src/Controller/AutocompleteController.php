<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Autocomplete\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\UX\Autocomplete\AutocompleteResultsExecutor;
use Symfony\UX\Autocomplete\AutocompleterRegistry;
use Symfony\UX\Autocomplete\Checksum\ChecksumCalculator;
use Symfony\UX\Autocomplete\ExcludedValuesAwareAutocompleterInterface;
use Symfony\UX\Autocomplete\Form\AutocompleteChoiceTypeExtension;
use Symfony\UX\Autocomplete\OptionsAwareAutocompleterInterface;
use Symfony\UX\Autocomplete\OptionsAwareEntityAutocompleterInterface;

/**
 * @author Ryan Weaver <ryan@symfonycasts.com>
 */
class AutocompleteController
{
    public const EXTRA_OPTIONS = 'extra_options';
    public const EXCLUDED_VALUES = 'excluded';

    /**
     * Keeps the excluded values below the bound parameters limit of the databases.
     */
    private const MAX_EXCLUDED_VALUES = 500;

    public function __construct(
        private AutocompleterRegistry $autocompleteFieldRegistry,
        private AutocompleteResultsExecutor $autocompleteResultsExecutor,
        private UrlGeneratorInterface $urlGenerator,
        private ChecksumCalculator $checksumCalculator,
    ) {
    }

    public function __invoke(string $alias, Request $request): Response
    {
        $autocompleter = $this->autocompleteFieldRegistry->getAutocompleter($alias);
        if (null === $autocompleter) {
            throw new NotFoundHttpException(\sprintf('No autocompleter found for "%s". Available autocompleters are: (%s)', $alias, implode(', ', $this->autocompleteFieldRegistry->getAutocompleterNames())));
        }

        $route = $this->autocompleteFieldRegistry->getAutocompleterRoute($alias);
        if (null !== $route && $route !== ($request->attributes->get('_canonical_route') ?? $request->attributes->get('_route'))) {
            throw new NotFoundHttpException(\sprintf('Autocompleter "%s" is only served by route "%s".', $alias, $route));
        }

        if ($autocompleter instanceof OptionsAwareAutocompleterInterface || $autocompleter instanceof OptionsAwareEntityAutocompleterInterface) {
            $extraOptions = $this->getExtraOptionsFromRequest($request);
            $autocompleter->setOptions([self::EXTRA_OPTIONS => $extraOptions]);
        }

        if ($autocompleter instanceof ExcludedValuesAwareAutocompleterInterface) {
            $autocompleter->setExcludedValues($this->getExcludedValuesFromRequest($request));
        }

        $page = $request->query->getInt('page', 1);
        $nextPage = null;

        $data = $this->autocompleteResultsExecutor->fetchResults($autocompleter, $request->query->get('query', ''), $page);

        if ($data->hasNextPage) {
            $parameters = array_merge($request->attributes->all('_route_params'), $request->query->all(), ['page' => $page + 1]);

            $nextPage = $this->urlGenerator->generate($request->attributes->get('_route'), $parameters);
        }

        return new JsonResponse([
            'results' => ($data->optgroups) ? ['options' => $data->results, 'optgroups' => $data->optgroups] : $data->results,
            'next_page' => $nextPage,
        ]);
    }

    /**
     * @return array<string, scalar|array|null>
     */
    private function getExtraOptionsFromRequest(Request $request): array
    {
        if (!$request->query->has(self::EXTRA_OPTIONS)) {
            return [];
        }

        try {
            $extraOptions = $this->decodeExtraOptions($request->query->getString(self::EXTRA_OPTIONS));
        } catch (\JsonException $e) {
            throw new BadRequestHttpException('The extra options cannot be parsed.', $e);
        }

        if (!\is_array($extraOptions)) {
            throw new BadRequestHttpException('The extra options cannot be parsed.');
        }

        if (!\array_key_exists(AutocompleteChoiceTypeExtension::CHECKSUM_KEY, $extraOptions)) {
            throw new BadRequestHttpException('The extra options are missing the checksum.');
        }

        if (!\is_string($extraOptions[AutocompleteChoiceTypeExtension::CHECKSUM_KEY])) {
            throw new BadRequestHttpException('The extra options checksum is invalid.');
        }

        $this->validateExtraOptionsChecksum($extraOptions[AutocompleteChoiceTypeExtension::CHECKSUM_KEY], $extraOptions, rawurldecode($request->getBaseUrl().$request->getPathInfo()));

        return $extraOptions;
    }

    /**
     * The excluded values are neither signed nor validated: they can only
     * restrict the results, never widen them. The values beyond the limit
     * are ignored, so they may be returned again.
     *
     * @return list<string>
     */
    private function getExcludedValuesFromRequest(Request $request): array
    {
        $excludedValues = $request->query->all()[self::EXCLUDED_VALUES] ?? [];

        if (!\is_array($excludedValues)) {
            return [];
        }

        $excludedValues = array_values(array_unique(array_filter($excludedValues, static fn (mixed $value) => \is_string($value) && '' !== $value)));

        return \array_slice($excludedValues, 0, self::MAX_EXCLUDED_VALUES);
    }

    private function decodeExtraOptions(string $extraOptions): mixed
    {
        return json_decode(base64_decode($extraOptions), true, flags: \JSON_THROW_ON_ERROR);
    }

    /**
     * @param array<string, scalar> $extraOptions
     */
    private function validateExtraOptionsChecksum(string $checksum, array $extraOptions, string $path): void
    {
        $extraOptionsWithoutChecksum = array_filter(
            $extraOptions,
            static fn (string $key) => AutocompleteChoiceTypeExtension::CHECKSUM_KEY !== $key,
            \ARRAY_FILTER_USE_KEY,
        );

        if (!hash_equals($this->checksumCalculator->calculateForArray($extraOptionsWithoutChecksum, $path), $checksum)) {
            throw new BadRequestHttpException('The extra options have been tampered with.');
        }
    }
}
