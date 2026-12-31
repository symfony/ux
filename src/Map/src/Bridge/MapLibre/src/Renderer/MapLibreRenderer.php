<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Map\Bridge\MapLibre\Renderer;

use Symfony\UX\Map\Bridge\MapLibre\MapLibreOptions;
use Symfony\UX\Map\Exception\LogicException;
use Symfony\UX\Map\Icon\UxIconRenderer;
use Symfony\UX\Map\MapOptionsInterface;
use Symfony\UX\Map\Renderer\AbstractRenderer;
use Symfony\UX\StimulusBundle\Helper\StimulusHelper;

/**
 * @author Hugo Alliaume <hugo@alliau.me>
 *
 * @internal
 */
final class MapLibreRenderer extends AbstractRenderer
{
    public function __construct(
        StimulusHelper $stimulusHelper,
        UxIconRenderer $uxIconRenderer,
        private readonly ?string $defaultStyle = null,
    ) {
        parent::__construct($stimulusHelper, $uxIconRenderer);
    }

    protected function getName(): string
    {
        return 'maplibre';
    }

    protected function getProviderOptions(): array
    {
        return [];
    }

    protected function getDefaultMapOptions(): MapOptionsInterface
    {
        return new MapLibreOptions();
    }

    protected function tapOptions(MapOptionsInterface $options): MapOptionsInterface
    {
        if (!$options instanceof MapLibreOptions) {
            throw new \InvalidArgumentException(\sprintf('The options must be an instance of "%s", got "%s" instead.', MapLibreOptions::class, get_debug_type($options)));
        }

        if ($options->hasStyle()) {
            return $options;
        }

        if (null === $this->defaultStyle) {
            throw new LogicException(\sprintf('The MapLibre renderer requires a style. Set it in the DSN (e.g. "maplibre://default?style=https://example.com/style.json") or with "%s::style()".', MapLibreOptions::class));
        }

        return $options->style($this->defaultStyle);
    }

    public function __toString(): string
    {
        $query = http_build_query(array_filter(['style' => $this->defaultStyle]));

        return \sprintf('maplibre://default%s', $query ? '?'.$query : '');
    }
}
