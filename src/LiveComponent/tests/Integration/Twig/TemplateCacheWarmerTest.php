<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\LiveComponent\Tests\Integration\Twig;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\UX\LiveComponent\DependencyInjection\LiveComponentExtension;
use Symfony\UX\LiveComponent\Twig\TemplateMap;

final class TemplateCacheWarmerTest extends KernelTestCase
{
    public function testTheObscuredNameOfATemplateDoesNotDependOnTheContainer(): void
    {
        $obscuredName = $this->warmUpTemplateMap('test')->obscuredName('render_todo_list.html.twig');

        $this->assertSame('render_todo_list.html.twig', $this->warmUpTemplateMap('stateless_csrf')->resolve($obscuredName));
    }

    private function warmUpTemplateMap(string $environment): TemplateMap
    {
        self::ensureKernelShutdown();
        self::bootKernel(['environment' => $environment]);

        // not the cache directory of the kernel, whose map is replaced by other tests
        $dir = self::$kernel->getCacheDir().'/template_map';
        if (!is_dir($dir)) {
            mkdir($dir);
        }
        self::getContainer()->get('ux.live_component.twig.cache_warmer')->warmUp($dir);

        return new TemplateMap($dir.'/'.LiveComponentExtension::TEMPLATES_MAP_FILENAME);
    }
}
