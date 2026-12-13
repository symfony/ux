<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Pagination\Tests\Fixtures\Type;

use Doctrine\DBAL\Types\DateTimeImmutableType;

/**
 * A custom type extending a built-in date type.
 */
final class ScheduledAtType extends DateTimeImmutableType
{
    public const NAME = 'scheduled_at';
}
