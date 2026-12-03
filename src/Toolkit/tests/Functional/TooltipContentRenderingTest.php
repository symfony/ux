<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Toolkit\Tests\Functional;

use PHPUnit\Framework\Attributes\Group;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\UX\Toolkit\Kit\KitContextRunner;
use Symfony\UX\Toolkit\Kit\KitFactory;
use Symfony\UX\Toolkit\Tests\TestHelperTrait;

class TooltipContentRenderingTest extends WebTestCase
{
    use TestHelperTrait;

    #[Group('skip-on-lowest')]
    public function testTheArrowIsPositionedWithoutAnInlineStyle(): void
    {
        $renderedCode = $this->render('<twig:Tooltip id="demo"><twig:Tooltip:Content>Content</twig:Tooltip:Content></twig:Tooltip>');

        $this->assertStringNotContainsString('style=', $renderedCode, 'An inline style is dropped by a Content-Security-Policy such as "style-src \'self\'".');
        $this->assertMatchesRegularExpression('/data-tooltip-target="arrow"[^>]* class="absolute /', $renderedCode);
    }

    private function render(string $code): string
    {
        $container = self::getContainer();

        /** @var KitFactory $kitFactory */
        $kitFactory = $container->get('ux_toolkit.kit.kit_factory');
        $kit = $kitFactory->createKitFromAbsolutePath(self::getLocalKitPath('shadcn'));

        /** @var KitContextRunner $kitContextRunner */
        $kitContextRunner = $container->get('ux_toolkit.kit.kit_context_runner');
        $template = $container->get('twig')->createTemplate($code);

        return $kitContextRunner->runForKit($kit, static fn () => $template->render());
    }
}
