<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\LiveComponent\Tests\Unit\Util;

use PHPUnit\Framework\TestCase;
use Symfony\Component\PropertyAccess\Exception\NoSuchPropertyException;
use Symfony\Component\PropertyAccess\PropertyAccess;
use Symfony\UX\LiveComponent\Attribute\LiveAction;
use Symfony\UX\LiveComponent\Util\LivePropWriter;

final class LivePropWriterTest extends TestCase
{
    public function testReadPrivatePropertyOfParentWithLiveActionGetter(): void
    {
        $writer = new LivePropWriter(PropertyAccess::createPropertyAccessor());

        $this->expectException(NoSuchPropertyException::class);
        $this->expectExceptionMessage('Cannot read property "rate" of "'.LivePropWriterChild::class.'": its accessor is a LiveAction.');

        $writer->read(new LivePropWriterChild(), 'rate');
    }

    public function testWritePrivatePropertyOfParentWithLiveActionSetter(): void
    {
        $writer = new LivePropWriter(PropertyAccess::createPropertyAccessor());

        $this->expectException(NoSuchPropertyException::class);
        $this->expectExceptionMessage('Cannot write property "rate" of "'.LivePropWriterChild::class.'": its mutator is a LiveAction.');

        $writer->write(new LivePropWriterChild(), 'rate', 5);
    }
}

class LivePropWriterParent
{
    private int $rate = 3;
}

class LivePropWriterChild extends LivePropWriterParent
{
    #[LiveAction]
    public function getRate(): int
    {
        return 0;
    }

    #[LiveAction]
    public function setRate(int $rate): void
    {
    }
}
