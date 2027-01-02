<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Synapse\Tests\fixtures;

use Symfony\UX\StimulusBundle\Helper\StimulusHelper;

final class LegacyStimulusHelperConsumer
{
    public function __construct(
        public readonly StimulusHelper $stimulusHelper,
    ) {
    }
}
