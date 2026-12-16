<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Autocomplete\Tests\Unit\Calculator;

use PHPUnit\Framework\TestCase;
use Symfony\UX\Autocomplete\Checksum\ChecksumCalculator;

final class ChecksumCalculatorTest extends TestCase
{
    public function testCalculateChecksumWithAnEmptySecret(): void
    {
        $this->expectException(\LogicException::class);

        new ChecksumCalculator('')->calculateForArray(['test' => 'test'], '/autocomplete/foo');
    }

    public function testCalculateChecksumForArray(): void
    {
        $this->assertSame(
            'ExYweT4L8VQqISWjwKmJZ6+i0LZQaza2BAJ0whbN8Ck=',
            $this->createTestSubject()->calculateForArray(['test' => 'test'], '/autocomplete/foo'),
        );
    }

    public function testCalculateTheSameChecksumForTheSameArrayButInDifferentOrder(): void
    {
        $this->assertSame(
            $this->createTestSubject()->calculateForArray(['test' => 'test', 'test2' => 'test2'], '/autocomplete/foo'),
            $this->createTestSubject()->calculateForArray(['test2' => 'test2', 'test' => 'test'], '/autocomplete/foo'),
        );
    }

    public function testCalculateAnotherChecksumForAnotherPath(): void
    {
        $this->assertNotSame(
            $this->createTestSubject()->calculateForArray(['test' => 'test'], '/autocomplete/foo'),
            $this->createTestSubject()->calculateForArray(['test' => 'test'], '/autocomplete/bar'),
        );
    }

    public function testCalculateAnotherChecksumForAFloatThanForAnInteger(): void
    {
        $this->assertNotSame(
            $this->createTestSubject()->calculateForArray(['test' => 1], '/autocomplete/foo'),
            $this->createTestSubject()->calculateForArray(['test' => 1.0], '/autocomplete/foo'),
        );
    }

    private function createTestSubject(): ChecksumCalculator
    {
        return new ChecksumCalculator('s3cr3t');
    }
}
