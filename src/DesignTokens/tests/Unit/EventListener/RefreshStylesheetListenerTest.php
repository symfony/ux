<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\DesignTokens\Tests\Unit\EventListener;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\HttpKernelInterface;
use Symfony\UX\DesignTokens\CacheWarmer\StylesheetCache;
use Symfony\UX\DesignTokens\Dumper\CssDumper;
use Symfony\UX\DesignTokens\EventListener\RefreshStylesheetListener;
use Symfony\UX\DesignTokens\Resolver\ConfiguredTokenResolver;
use Symfony\UX\DesignTokens\Tests\Fixtures\TemporaryDirectory;

#[CoversClass(RefreshStylesheetListener::class)]
final class RefreshStylesheetListenerTest extends TestCase
{
    private TemporaryDirectory $directory;

    protected function setUp(): void
    {
        $this->directory = new TemporaryDirectory();
    }

    protected function tearDown(): void
    {
        $this->directory->remove();
    }

    public function testWritesTheStylesheetOnTheMainRequest(): void
    {
        $this->listener()($this->event(HttpKernelInterface::MAIN_REQUEST));

        self::assertStringContainsString('--dt-color-action-primary:', (string) file_get_contents($this->directory->path('dump/tokens.css')));
    }

    public function testLeavesASubRequestAlone(): void
    {
        $this->listener()($this->event(HttpKernelInterface::SUB_REQUEST));

        self::assertFileDoesNotExist($this->directory->path('dump/tokens.css'));
    }

    private function event(int $type): RequestEvent
    {
        return new RequestEvent(self::createStub(HttpKernelInterface::class), new Request(), $type);
    }

    private function listener(): RefreshStylesheetListener
    {
        return new RefreshStylesheetListener(new StylesheetCache(
            new ConfiguredTokenResolver(resolverPath: \dirname(__DIR__, 2).'/Fixtures/color-scheme/theme.resolver.json'),
            new CssDumper('dt'),
            $this->directory->path('dump'),
            $this->directory->path('build'),
            debug: true,
        ));
    }
}
