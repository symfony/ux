<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\StimulusBundle;

// TODO Remove the "legacy/" directory for Symfony UX 4, with its "autoload" entry and the "replace" section of composer.json
class_exists(\Symfony\UX\Synapse\UXSynapseBundle::class);

if (false) {
    class StimulusBundle extends \Symfony\UX\Synapse\UXSynapseBundle
    {
    }
}
