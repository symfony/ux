<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\LiveComponent\Tests\Unit\DependencyInjection;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;
use Symfony\Component\Config\Definition\Processor;
use Symfony\UX\LiveComponent\DependencyInjection\LiveComponentExtension;

class LiveComponentConfigurationTest extends TestCase
{
    public function testDefaultSecret(): void
    {
        $processor = new Processor();
        $config = $processor->processConfiguration(new LiveComponentExtension(), []);

        $this->assertEquals('%kernel.secret%', $config['secret']);
    }

    public function testEmptySecretThrows(): void
    {
        $this->expectException(InvalidConfigurationException::class);
        $this->expectExceptionMessage('The path "live_component.secret" cannot contain an empty value, but got null.');

        $processor = new Processor();
        $config = $processor->processConfiguration(new LiveComponentExtension(), [
            'live_component' => [
                'secret' => null,
            ],
        ]);
    }

    public function testCustomSecret(): void
    {
        $processor = new Processor();
        $config = $processor->processConfiguration(new LiveComponentExtension(), [
            'live_component' => [
                'secret' => 'my_secret',
            ],
        ]);

        $this->assertEquals('my_secret', $config['secret']);
    }

    public function testDefaultPropsLifetime(): void
    {
        $processor = new Processor();
        $config = $processor->processConfiguration(new LiveComponentExtension(), []);

        $this->assertSame(86400, $config['props_lifetime']);
    }

    #[DataProvider('provideValidPropsLifetimes')]
    public function testValidPropsLifetime(int|false $lifetime): void
    {
        $processor = new Processor();
        $config = $processor->processConfiguration(new LiveComponentExtension(), [
            'live_component' => [
                'props_lifetime' => $lifetime,
            ],
        ]);

        $this->assertSame($lifetime, $config['props_lifetime']);
    }

    public static function provideValidPropsLifetimes(): iterable
    {
        yield [3600];
        yield [false];
    }

    #[DataProvider('provideInvalidPropsLifetimes')]
    public function testInvalidPropsLifetimeThrows(mixed $lifetime): void
    {
        $this->expectException(InvalidConfigurationException::class);
        $this->expectExceptionMessage('The "props_lifetime" option must be a positive number of seconds or false');

        $processor = new Processor();
        $processor->processConfiguration(new LiveComponentExtension(), [
            'live_component' => [
                'props_lifetime' => $lifetime,
            ],
        ]);
    }

    public static function provideInvalidPropsLifetimes(): iterable
    {
        yield [0];
        yield [-1];
        yield [true];
        yield ['3600'];
        yield [null];
    }
}
