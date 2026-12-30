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
 * @see https://maplibre.org/maplibre-gl-js/docs/API/type-aliases/ControlPosition/
 *
 * @author Hugo Alliaume <hugo@alliau.me>
 */
enum ControlPosition: string
{
    case TOP_LEFT = 'top-left';
    case TOP_RIGHT = 'top-right';
    case BOTTOM_LEFT = 'bottom-left';
    case BOTTOM_RIGHT = 'bottom-right';
}
