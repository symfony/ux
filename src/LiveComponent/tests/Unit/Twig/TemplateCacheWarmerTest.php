<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\LiveComponent\Tests\Unit\Twig;

use PHPUnit\Framework\TestCase;
use Symfony\Component\Cache\Adapter\NullAdapter;
use Symfony\Component\Cache\Adapter\PhpArrayAdapter;
use Symfony\UX\LiveComponent\Twig\TemplateCacheWarmer;
use Twig\Loader\ArrayLoader;

/**
 * @author Simon André <smn.andre@gmail.com>
 */
final class TemplateCacheWarmerTest extends TestCase
{
    private string $cacheDir;
    private string $cacheFile;
    private TemplateCacheWarmer $templateCacheWarmer;

    protected function setUp(): void
    {
        $this->cacheDir ??= sys_get_temp_dir();
        $this->cacheFile ??= $this->cacheDir.'/cache_file';
        if (file_exists($this->cacheFile)) {
            unlink($this->cacheFile);
        }
        $this->templateCacheWarmer ??= new TemplateCacheWarmer(
            new \ArrayObject(['template1', 'template2']),
            'cache_file',
            new ArrayLoader(['template1' => 'source1', 'template2' => 'source2'])
        );
    }

    public function testWarmUpCreatesCacheFile(): void
    {
        $this->assertFileDoesNotExist($this->cacheFile);

        $this->templateCacheWarmer->warmUp($this->cacheDir);

        $this->assertFileExists($this->cacheFile);
    }

    public function testWarmUpCreatesCorrectCacheContent(): void
    {
        $this->templateCacheWarmer->warmUp($this->cacheDir);
        $adapter = new PhpArrayAdapter($this->cacheFile, new NullAdapter());
        $item = $adapter->getItem('map');

        $this->assertSame(
            [
                hash('xxh128', "template1\0source1") => 'template1',
                hash('xxh128', "template2\0source2") => 'template2',
            ],
            $item->get()
        );
    }

    public function testWarmUpWritesTheObscuredNameOfEachTemplate(): void
    {
        $this->templateCacheWarmer->warmUp($this->cacheDir);
        $adapter = new PhpArrayAdapter($this->cacheFile, new NullAdapter());

        $obscuredNames = $adapter->getItem('obscured_names')->get();

        $this->assertSame(
            [
                'template1' => hash('xxh128', "template1\0source1"),
                'template2' => hash('xxh128', "template2\0source2"),
            ],
            $obscuredNames
        );
    }

    public function testWarmUpCreatesReproductibleTemplateMap(): void
    {
        $this->templateCacheWarmer->warmUp($this->cacheDir);
        $adapter = new PhpArrayAdapter($this->cacheFile, new NullAdapter());
        $map1 = $adapter->getItem('map')->get();

        $this->templateCacheWarmer->warmUp($this->cacheDir);
        $adapter = new PhpArrayAdapter($this->cacheFile, new NullAdapter());
        $map2 = $adapter->getItem('map')->get();

        $this->assertSame($map1, $map2);
    }

    public function testWarmUpCreatesTemplateMapIndependentOfTemplateOrder(): void
    {
        $this->templateCacheWarmer->warmUp($this->cacheDir);
        $expected = file_get_contents($this->cacheFile);

        new TemplateCacheWarmer(new \ArrayObject(['template2', 'template1']), 'cache_file', new ArrayLoader(['template1' => 'source1', 'template2' => 'source2']))->warmUp($this->cacheDir);

        $this->assertSame($expected, file_get_contents($this->cacheFile));
    }

    public function testOnlyTheObscuredNameOfAChangedTemplateChanges(): void
    {
        $this->templateCacheWarmer->warmUp($this->cacheDir);
        $before = new PhpArrayAdapter($this->cacheFile, new NullAdapter())->getItem('obscured_names')->get();

        new TemplateCacheWarmer(new \ArrayObject(['template1', 'template2']), 'changed_file', new ArrayLoader(['template1' => 'source1', 'template2' => 'changed']))->warmUp($this->cacheDir);
        $after = new PhpArrayAdapter($this->cacheDir.'/changed_file', new NullAdapter())->getItem('obscured_names')->get();

        $this->assertSame($before['template1'], $after['template1']);
        $this->assertNotSame($before['template2'], $after['template2']);
    }

    public function testWarmUpKeepsATemplateTheLoaderCannotFind(): void
    {
        new TemplateCacheWarmer(new \ArrayObject(['template1']), 'missing_file', new ArrayLoader())->warmUp($this->cacheDir);

        $this->assertSame(['template1'], array_values(new PhpArrayAdapter($this->cacheDir.'/missing_file', new NullAdapter())->getItem('map')->get()));
    }
}
