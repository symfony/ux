<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Map\Bridge\MapLibre\Option;

/**
 * @see https://maplibre.org/maplibre-gl-js/docs/API/type-aliases/NavigationControlOptions/
 *
 * @author Hugo Alliaume <hugo@alliau.me>
 */
final class NavigationControlOptions
{
    public function __construct(
        private readonly ControlPosition $position = ControlPosition::TOP_RIGHT,
        private readonly bool $showZoom = true,
        private readonly bool $showCompass = true,
    ) {
    }

    /**
     * @internal
     */
    public static function fromArray(array $array): self
    {
        $array['position'] = ControlPosition::from($array['position']);

        return new self(...$array);
    }

    /**
     * @internal
     */
    public function toArray(): array
    {
        return [
            'position' => $this->position->value,
            'showZoom' => $this->showZoom,
            'showCompass' => $this->showCompass,
        ];
    }
}
