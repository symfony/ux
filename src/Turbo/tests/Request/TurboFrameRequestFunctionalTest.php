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

use PHPUnit\Framework\Attributes\TestWith;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\UX\Turbo\TurboFrame;

/**
 * @author Sébastien JEAN <sebastien.jean76@gmail.com>
 */
class TurboFrameRequestFunctionalTest extends WebTestCase
{
    public function testIsNotTurboFrameRequestWithoutHeader(): void
    {
        $client = static::createClient();
        $client->request('GET', '/turboFrameRequest');

        $this->assertResponseIsSuccessful();
        $response = $client->getResponse();
        $this->assertInstanceOf(Response::class, $response);
        $this->assertJsonStringEqualsJsonString(
            (string) json_encode(['turbo_is_frame_request' => false, 'turbo_frame_request_id' => null]),
            (string) $response->getContent()
        );
    }

    public function testIsTurboFrameRequestWithHeader(): void
    {
        $client = static::createClient();
        $client->request('GET', '/turboFrameRequest', [], [], ['HTTP_Turbo-Frame' => 'my_frame']);

        $this->assertResponseIsSuccessful();
        $response = $client->getResponse();
        $this->assertInstanceOf(Response::class, $response);
        $this->assertJsonStringEqualsJsonString(
            (string) json_encode(['turbo_is_frame_request' => true, 'turbo_frame_request_id' => 'my_frame']),
            (string) $response->getContent()
        );
    }

    /**
     * @param list<string> $expectedVary
     */
    #[TestWith(['/turboRequest', []])]
    #[TestWith(['/turboFrameRequest', ['Turbo-Frame']])]
    #[TestWith(['/turboFrameSubRequest', ['Accept-Language', 'Turbo-Frame']])]
    public function testResponseVariesWhenTheAppReadsTheFrame(string $uri, array $expectedVary): void
    {
        $client = static::createClient();
        $client->request('GET', $uri);

        $this->assertResponseIsSuccessful();
        $this->assertSame($expectedVary, $client->getResponse()->getVary());
    }

    public function testResponseVariesWhenAResponseListenerReadsTheFrame(): void
    {
        $client = static::createClient();
        /** @var EventDispatcherInterface $dispatcher */
        $dispatcher = static::getContainer()->get('event_dispatcher');
        /** @var TurboFrame $turboFrame */
        $turboFrame = static::getContainer()->get(TurboFrame::class);
        $dispatcher->addListener(KernelEvents::RESPONSE, static fn (): bool => $turboFrame->isFrameRequest(), -128);
        $client->request('GET', '/turboRequest');

        $this->assertSame(['Turbo-Frame'], $client->getResponse()->getVary());
    }
}
