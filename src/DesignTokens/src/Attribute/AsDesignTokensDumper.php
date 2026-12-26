<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\DesignTokens\Attribute;

/**
 * Registers a dumper as a format of the ux:design-tokens:export command.
 *
 * The class must implement {@see \Symfony\UX\DesignTokens\Dumper\DumperInterface}.
 *
 * @author Simon André <smn.andre@gmail.com>
 */
#[\Attribute(\Attribute::TARGET_CLASS)]
final class AsDesignTokensDumper
{
    /**
     * @param string $format the name passed to the export command, such as "android"
     */
    public function __construct(
        public readonly string $format,
    ) {
    }
}
