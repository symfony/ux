<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Map\Bridge\MapLibre;

use Symfony\UX\Map\Bridge\MapLibre\Option\NavigationControlOptions;
use Symfony\UX\Map\MapOptionsInterface;

/**
 * @author Hugo Alliaume <hugo@alliau.me>
 */
final class MapLibreOptions implements MapOptionsInterface
{
    /**
     * @param string|null $style   URL of the style, defaults to the one of the DSN
     * @param float       $bearing Initial rotation of the map, in degrees counter-clockwise from north
     * @param float       $pitch   Initial tilt of the map, in degrees
     */
    public function __construct(
        private ?string $style = null,
        private float $bearing = 0.0,
        private float $pitch = 0.0,
        private bool $navigationControl = true,
        private NavigationControlOptions $navigationControlOptions = new NavigationControlOptions(),
    ) {
    }

    public function style(?string $style): self
    {
        $this->style = $style;

        return $this;
    }

    /**
     * @internal
     */
    public function hasStyle(): bool
    {
        return null !== $this->style;
    }

    public function bearing(float $bearing): self
    {
        $this->bearing = $bearing;

        return $this;
    }

    public function pitch(float $pitch): self
    {
        $this->pitch = $pitch;

        return $this;
    }

    public function navigationControl(bool $enable = true): self
    {
        $this->navigationControl = $enable;

        return $this;
    }

    public function navigationControlOptions(NavigationControlOptions $navigationControlOptions): self
    {
        $this->navigationControl = true;
        $this->navigationControlOptions = $navigationControlOptions;

        return $this;
    }

    /**
     * @internal
     */
    public static function fromArray(array $array): MapOptionsInterface
    {
        $array += ['navigationControl' => false];

        if (isset($array['navigationControlOptions'])) {
            $array['navigationControl'] = true;
            $array['navigationControlOptions'] = NavigationControlOptions::fromArray($array['navigationControlOptions']);
        }

        return new self(...$array);
    }

    /**
     * @internal
     */
    public function toArray(): array
    {
        $array = [
            'style' => $this->style,
            'bearing' => $this->bearing,
            'pitch' => $this->pitch,
        ];

        if ($this->navigationControl) {
            $array['navigationControlOptions'] = $this->navigationControlOptions->toArray();
        }

        return $array;
    }
}
