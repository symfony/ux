<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Icons\Tests\Unit\Command;

use PHPUnit\Framework\TestCase;
use Symfony\Component\Cache\Adapter\NullAdapter;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\JsonMockResponse;
use Symfony\UX\Icons\Command\LockIconsCommand;
use Symfony\UX\Icons\IconFactory;
use Symfony\UX\Icons\IconFinderInterface;
use Symfony\UX\Icons\Iconify;
use Symfony\UX\Icons\Registry\LocalSvgIconRegistry;

final class LockIconsCommandTest extends TestCase
{
    private string $tmpDir;

    protected function setUp(): void
    {
        $this->tmpDir = sys_get_temp_dir().'/ux_icons_lock_'.bin2hex(random_bytes(4));
        new Filesystem()->mkdir($this->tmpDir.'/assets/icons');
    }

    protected function tearDown(): void
    {
        new Filesystem()->remove($this->tmpDir);
    }

    public function testIgnoresTheFinderNamesThatAreNotIconNames(): void
    {
        $iconify = new Iconify(new NullAdapter(), new IconFactory(), 'https://example.com', new MockHttpClient(static function (string $method, string $url): JsonMockResponse {
            if (str_ends_with($url, '/collections')) {
                return new JsonMockResponse(['tabler' => ['name' => 'Tabler', 'license' => ['title' => 'MIT'], 'height' => 24]]);
            }

            return new JsonMockResponse(['icons' => [
                'home' => ['body' => '<path d="M5 12H3"/>'],
                '../../../templates/logo' => ['body' => '<path d="M0 0"/>'],
            ]]);
        }));
        $finder = new class implements IconFinderInterface {
            public function icons(): iterable
            {
                return ['tabler:home', 'tabler:../../../templates/logo'];
            }
        };
        $command = new LockIconsCommand($iconify, new LocalSvgIconRegistry(new IconFactory(), $this->tmpDir.'/assets/icons'), $finder);

        new CommandTester($command)->execute([]);

        $this->assertFileExists($this->tmpDir.'/assets/icons/tabler/home.svg');
        $this->assertFileDoesNotExist($this->tmpDir.'/templates/logo.svg');
    }
}
