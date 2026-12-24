<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\LiveComponent\Tests\Unit\EventListener;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;
use Symfony\Component\HttpFoundation\Exception\JsonException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\UX\LiveComponent\EventListener\LiveComponentSubscriber;

class LiveComponentSubscriberTest extends TestCase
{
    public function testDefaultConstructedSubscriberRejectsRequestWithoutAcceptHeader(): void
    {
        $subscriber = new LiveComponentSubscriber($this->createStub(ContainerInterface::class));

        $request = new Request();
        $request->attributes->set('_live_component', 'some_component');

        $this->assertFalse(
            $this->callIsLiveComponentRequest($subscriber, $request),
            'Default-constructed subscriber must enforce the Accept-header CSRF check (testMode must default to false).'
        );
    }

    public function testDefaultConstructedSubscriberAcceptsRequestWithProperAcceptHeader(): void
    {
        $subscriber = new LiveComponentSubscriber($this->createStub(ContainerInterface::class));

        $request = new Request();
        $request->attributes->set('_live_component', 'some_component');
        $request->headers->set('Accept', 'application/vnd.live-component+html');
        $request->headers->set('X-Requested-With', 'XMLHttpRequest');

        $this->assertTrue($this->callIsLiveComponentRequest($subscriber, $request));
    }

    public function testTestModeBypassesAcceptHeaderCheck(): void
    {
        $subscriber = new LiveComponentSubscriber($this->createStub(ContainerInterface::class), true);

        $request = new Request();
        $request->attributes->set('_live_component', 'some_component');

        $this->assertTrue(
            $this->callIsLiveComponentRequest($subscriber, $request),
            'When testMode is explicitly true the Accept-header check is bypassed.'
        );
    }

    private function callIsLiveComponentRequest(LiveComponentSubscriber $subscriber, Request $request): bool
    {
        $method = new \ReflectionMethod($subscriber, 'isLiveComponentRequest');

        return $method->invoke($subscriber, $request);
    }

    #[DataProvider('provideProductionGateScenarios')]
    public function testProductionGateRequiresNonSafelistedHeader(array $headers, bool $expected): void
    {
        $subscriber = new LiveComponentSubscriber($this->createStub(ContainerInterface::class), testMode: false);

        $request = new Request();
        $request->attributes->set('_live_component', 'some-component');
        foreach ($headers as $name => $value) {
            $request->headers->set($name, $value);
        }

        $isLiveRequest = new \ReflectionMethod($subscriber, 'isLiveComponentRequest')->invoke($subscriber, $request);

        $this->assertSame($expected, $isLiveRequest);
    }

    public static function provideProductionGateScenarios(): iterable
    {
        yield 'accept header only is not enough (CSRF bypass closed)' => [
            ['Accept' => 'application/vnd.live-component+html'],
            false,
        ];

        yield 'X-Requested-With only without correct Accept is rejected' => [
            ['X-Requested-With' => 'XMLHttpRequest'],
            false,
        ];

        yield 'both headers present accepts the request' => [
            [
                'Accept' => 'application/vnd.live-component+html',
                'X-Requested-With' => 'XMLHttpRequest',
            ],
            true,
        ];

        yield 'wrong X-Requested-With value is rejected' => [
            [
                'Accept' => 'application/vnd.live-component+html',
                'X-Requested-With' => 'something-else',
            ],
            false,
        ];
    }

    public function testRequestWithoutLiveComponentAttributeIsRejected(): void
    {
        $subscriber = new LiveComponentSubscriber($this->createStub(ContainerInterface::class), testMode: false);

        $request = new Request();
        $request->headers->set('Accept', 'application/vnd.live-component+html');
        $request->headers->set('X-Requested-With', 'XMLHttpRequest');

        $isLiveRequest = new \ReflectionMethod($subscriber, 'isLiveComponentRequest')->invoke($subscriber, $request);

        $this->assertFalse($isLiveRequest);
    }

    public function testMissingRequestDataIsRejectedWithoutDeprecation(): void
    {
        $deprecations = [];
        set_error_handler(static function (int $type, string $message) use (&$deprecations): bool {
            $deprecations[] = $message;

            return true;
        }, \E_DEPRECATED);

        try {
            new \ReflectionMethod(LiveComponentSubscriber::class, 'parseDataFor')->invoke(null, Request::create('/', 'POST'));
            $this->fail('A request without data must be rejected.');
        } catch (JsonException $e) {
            $this->assertSame('Could not decode request body.', $e->getMessage());
        } finally {
            restore_error_handler();
        }

        $this->assertSame([], $deprecations);
    }
}
