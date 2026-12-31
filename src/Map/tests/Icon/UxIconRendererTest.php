<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Map\Tests\Icon;

use PHPUnit\Framework\TestCase;
use Symfony\UX\Icons\IconRendererInterface;
use Symfony\UX\Map\Icon\UxIconRenderer;

class UxIconRendererTest extends TestCase
{
    public function testRenderDoesNotKeepTheIcons(): void
    {
        $iconRenderer = $this->createMock(IconRendererInterface::class);
        $iconRenderer
            ->expects(self::exactly(2))
            ->method('renderIcon')
            ->with('bi:geo', ['xmlns' => 'http://www.w3.org/2000/svg', 'width' => 24, 'height' => 24])
            ->willReturnOnConsecutiveCalls('<svg>first</svg>', '<svg>second</svg>');

        $renderer = new UxIconRenderer($iconRenderer);

        self::assertSame('<svg>first</svg>', $renderer->render('bi:geo', ['width' => 24, 'height' => 24]));
        self::assertSame('<svg>second</svg>', $renderer->render('bi:geo', ['width' => 24, 'height' => 24]));
    }
}
