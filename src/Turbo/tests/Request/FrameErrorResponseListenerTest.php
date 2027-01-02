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
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\HttpKernelInterface;
use Symfony\UX\Turbo\Request\FrameErrorResponseListener;

/**
 * @author Oskar Stark <oskarstark@googlemail.com>
 */
class FrameErrorResponseListenerTest extends TestCase
{
    private const META = '<meta name="turbo-visit-control" content="reload">';
    private const PAGE = '<!DOCTYPE html><html><head><title>Error</title></head><body><h1>Error</h1></body></html>';
    private const PAGE_WITH_META = '<!DOCTYPE html><html><head>'.self::META.'<title>Error</title></head><body><h1>Error</h1></body></html>';

    #[DataProvider('provideErrorStatusCodes')]
    public function testAddsMetaToErrorResponse(int $statusCode): void
    {
        $response = $this->handle(new Response(self::PAGE, $statusCode, ['Content-Type' => 'text/html; charset=UTF-8']));

        $this->assertSame(self::PAGE_WITH_META, $response->getContent());
        $this->assertSame($statusCode, $response->getStatusCode());
    }

    /**
     * @return iterable<array{int}>
     */
    public static function provideErrorStatusCodes(): iterable
    {
        yield [400];
        yield [401];
        yield [403];
        yield [404];
        yield [500];
        yield [503];
    }

    #[DataProvider('provideHeadTags')]
    public function testAddsMetaRightAfterTheHeadTag(string $content, string $expected): void
    {
        $response = $this->handle(new Response($content, 500, ['Content-Type' => 'text/html']));

        $this->assertSame($expected, $response->getContent());
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function provideHeadTags(): iterable
    {
        yield 'attributes' => [
            '<html><head data-turbo-track="reload"><title>Error</title></head><body></body></html>',
            '<html><head data-turbo-track="reload">'.self::META.'<title>Error</title></head><body></body></html>',
        ];
        yield 'uppercase' => [
            '<HTML><HEAD><TITLE>Error</TITLE></HEAD><BODY></BODY></HTML>',
            '<HTML><HEAD>'.self::META.'<TITLE>Error</TITLE></HEAD><BODY></BODY></HTML>',
        ];
        yield 'multiline' => [
            "<html>\n<head\n    lang=\"en\"\n>\n<title>Error</title>\n</head>\n<body></body>\n</html>",
            "<html>\n<head\n    lang=\"en\"\n>".self::META."\n<title>Error</title>\n</head>\n<body></body>\n</html>",
        ];
        yield 'only the first head tag' => [
            '<html><head></head><body><template><head></head></template></body></html>',
            '<html><head>'.self::META.'</head><body><template><head></head></template></body></html>',
        ];
        yield 'header element after the head' => [
            '<html><head></head><body><header>Error</header></body></html>',
            '<html><head>'.self::META.'</head><body><header>Error</header></body></html>',
        ];
    }

    public function testAddsMetaToXhtmlResponse(): void
    {
        $response = $this->handle(new Response(self::PAGE, 404, ['Content-Type' => 'application/xhtml+xml']));

        $this->assertSame(self::PAGE_WITH_META, $response->getContent());
    }

    public function testAddsMetaWhenTheResponseContainsAnotherFrame(): void
    {
        $content = '<html><head></head><body><turbo-frame id="other"></turbo-frame><div data-id="task_42" id="task_42"></div></body></html>';

        $response = $this->handle(new Response($content, 404, ['Content-Type' => 'text/html']));

        $this->assertStringContainsString('<head>'.self::META.'</head>', (string) $response->getContent());
    }

    public function testUpdatesContentLengthWhenSet(): void
    {
        $response = $this->handle(new Response(self::PAGE, 404, [
            'Content-Type' => 'text/html',
            'Content-Length' => (string) \strlen(self::PAGE),
        ]));

        $this->assertSame((string) \strlen(self::PAGE_WITH_META), $response->headers->get('Content-Length'));
    }

    public function testDoesNotAddContentLength(): void
    {
        $response = $this->handle(new Response(self::PAGE, 404, ['Content-Type' => 'text/html']));

        $this->assertFalse($response->headers->has('Content-Length'));
    }

    #[DataProvider('provideIgnoredStatusCodes')]
    public function testIgnoresStatusCode(int $statusCode): void
    {
        $response = $this->handle(new Response(self::PAGE, $statusCode, ['Content-Type' => 'text/html']));

        $this->assertSame(self::PAGE, $response->getContent());
    }

    /**
     * @return iterable<string, array{int}>
     */
    public static function provideIgnoredStatusCodes(): iterable
    {
        yield 'successful' => [200];
        yield 'redirection' => [303];
        yield 'form with validation errors' => [422];
    }

    public function testIgnoresRequestWithoutTurboFrameHeader(): void
    {
        $response = $this->handle(new Response(self::PAGE, 404, ['Content-Type' => 'text/html']), frameId: null);

        $this->assertSame(self::PAGE, $response->getContent());
    }

    public function testIgnoresRequestWithEmptyTurboFrameHeader(): void
    {
        $response = $this->handle(new Response(self::PAGE, 404, ['Content-Type' => 'text/html']), frameId: '');

        $this->assertSame(self::PAGE, $response->getContent());
    }

    public function testIgnoresSubRequest(): void
    {
        $response = $this->handle(new Response(self::PAGE, 404, ['Content-Type' => 'text/html']), requestType: HttpKernelInterface::SUB_REQUEST);

        $this->assertSame(self::PAGE, $response->getContent());
    }

    #[DataProvider('provideIgnoredContentTypes')]
    public function testIgnoresContentType(?string $contentType): void
    {
        $response = new Response(self::PAGE, 404);
        if (null !== $contentType) {
            $response->headers->set('Content-Type', $contentType);
        }

        $this->assertSame(self::PAGE, $this->handle($response)->getContent());
    }

    /**
     * @return iterable<string, array{?string}>
     */
    public static function provideIgnoredContentTypes(): iterable
    {
        yield 'none' => [null];
        yield 'JSON' => ['application/json'];
        yield 'plain text' => ['text/plain; charset=UTF-8'];
        yield 'Turbo Stream' => ['text/vnd.turbo-stream.html; charset=UTF-8'];
    }

    public function testIgnoresStreamedResponse(): void
    {
        $response = new StreamedResponse(static function (): void {
            echo self::PAGE;
        }, 500, ['Content-Type' => 'text/html']);

        $this->handle($response);

        ob_start();
        $response->sendContent();

        $this->assertSame(self::PAGE, ob_get_clean());
    }

    public function testIgnoresBinaryFileResponse(): void
    {
        $response = new BinaryFileResponse(__FILE__, 404, ['Content-Type' => 'text/html']);
        $response->headers->set('Content-Length', '123');

        $this->handle($response);

        $this->assertSame('123', $response->headers->get('Content-Length'));
        $this->assertFalse($response->getContent());
    }

    public function testIgnoresEmptyContent(): void
    {
        $response = $this->handle(new Response('', 404, ['Content-Type' => 'text/html']));

        $this->assertSame('', $response->getContent());
    }

    public function testIgnoresContentWithoutHead(): void
    {
        $content = '<header>Error</header><h1>Not Found</h1>';

        $response = $this->handle(new Response($content, 404, ['Content-Type' => 'text/html']));

        $this->assertSame($content, $response->getContent());
    }

    #[DataProvider('provideVisitControlMetas')]
    public function testIgnoresContentWithVisitControlMeta(string $meta): void
    {
        $content = '<html><head><title>Error</title>'.$meta.'</head><body></body></html>';

        $response = $this->handle(new Response($content, 404, ['Content-Type' => 'text/html']));

        $this->assertSame($content, $response->getContent());
    }

    /**
     * @return iterable<array{string}>
     */
    public static function provideVisitControlMetas(): iterable
    {
        yield [self::META];
        yield ['<META NAME="Turbo-Visit-Control" CONTENT="reload">'];
    }

    #[DataProvider('provideRequestedFrames')]
    public function testIgnoresContentWithTheRequestedFrame(string $frame): void
    {
        $content = '<html><head></head><body>'.$frame.'</body></html>';

        $response = $this->handle(new Response($content, 404, ['Content-Type' => 'text/html']));

        $this->assertSame($content, $response->getContent());
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function provideRequestedFrames(): iterable
    {
        yield 'double quotes' => ['<turbo-frame id="task_42"><p>Not Found</p></turbo-frame>'];
        yield 'single quotes' => ["<turbo-frame id='task_42'><p>Not Found</p></turbo-frame>"];
        yield 'no quotes' => ['<turbo-frame id=task_42><p>Not Found</p></turbo-frame>'];
        yield 'other attributes' => ['<turbo-frame class="frame" data-id="1" id="task_42" target="_top"><p>Not Found</p></turbo-frame>'];
        yield 'multiline' => ["<turbo-frame\n    class=\"frame\"\n    id = \"task_42\"\n><p>Not Found</p></turbo-frame>"];
        yield 'uppercase' => ['<TURBO-FRAME ID="task_42"><p>Not Found</p></TURBO-FRAME>'];
    }

    public function testFrameIdIsNotUsedAsAPattern(): void
    {
        $content = '<html><head></head><body><turbo-frame id="task_42"></turbo-frame></body></html>';

        $response = $this->handle(new Response($content, 404, ['Content-Type' => 'text/html']), frameId: 'task_.*');

        $this->assertStringContainsString('<head>'.self::META.'</head>', (string) $response->getContent());
    }

    private function handle(Response $response, ?string $frameId = 'task_42', int $requestType = HttpKernelInterface::MAIN_REQUEST): Response
    {
        $request = Request::create('/tasks/42');
        if (null !== $frameId) {
            $request->headers->set('Turbo-Frame', $frameId);
        }

        (new FrameErrorResponseListener())(new ResponseEvent($this->createStub(HttpKernelInterface::class), $request, $requestType, $response));

        return $response;
    }
}
