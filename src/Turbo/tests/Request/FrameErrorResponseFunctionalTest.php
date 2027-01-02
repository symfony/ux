<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Turbo\Tests\Request;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * @author Oskar Stark <oskarstark@googlemail.com>
 */
class FrameErrorResponseFunctionalTest extends WebTestCase
{
    private const META = '<meta name="turbo-visit-control" content="reload">';

    #[DataProvider('provideErrorStatusCodes')]
    public function testErrorResponseToFrameRequestRequiresReload(int $statusCode): void
    {
        $client = static::createClient();
        $client->request('GET', '/turboFrameStatus/'.$statusCode, [], [], ['HTTP_Turbo-Frame' => 'my_frame']);

        $this->assertResponseStatusCodeSame($statusCode);
        $this->assertStringContainsString('<head>'.self::META.'<title>Status</title></head>', (string) $client->getResponse()->getContent());
    }

    /**
     * @return iterable<array{int}>
     */
    public static function provideErrorStatusCodes(): iterable
    {
        yield [403];
        yield [404];
        yield [500];
    }

    public function testErrorPageToFrameRequestRequiresReload(): void
    {
        $client = static::createClient();
        $client->request('GET', '/doesNotExist', [], [], ['HTTP_Turbo-Frame' => 'my_frame']);

        $this->assertResponseStatusCodeSame(404);
        $this->assertSame(1, substr_count((string) $client->getResponse()->getContent(), self::META));
    }

    public function testErrorResponseToHeadFrameRequestStaysEmpty(): void
    {
        $client = static::createClient();
        $client->request('HEAD', '/turboFrameStatus/404', [], [], ['HTTP_Turbo-Frame' => 'my_frame']);

        $this->assertResponseStatusCodeSame(404);
        $this->assertSame('', $client->getResponse()->getContent());
    }

    #[DataProvider('provideIgnoredStatusCodes')]
    public function testResponseToFrameRequestIsLeftUntouched(int $statusCode): void
    {
        $client = static::createClient();
        $client->request('GET', '/turboFrameStatus/'.$statusCode, [], [], ['HTTP_Turbo-Frame' => 'my_frame']);

        $this->assertResponseStatusCodeSame($statusCode);
        $this->assertStringNotContainsString('turbo-visit-control', (string) $client->getResponse()->getContent());
    }

    /**
     * @return iterable<array{int}>
     */
    public static function provideIgnoredStatusCodes(): iterable
    {
        yield [200];
        yield [422];
    }

    public function testErrorResponseWithoutTurboFrameHeaderIsLeftUntouched(): void
    {
        $client = static::createClient();
        $client->request('GET', '/turboFrameStatus/500');

        $this->assertResponseStatusCodeSame(500);
        $this->assertStringNotContainsString('turbo-visit-control', (string) $client->getResponse()->getContent());
    }
}
