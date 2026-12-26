<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\LiveComponent\Twig;

use Symfony\Component\Cache\Adapter\NullAdapter;
use Symfony\Component\Cache\Adapter\PhpArrayAdapter;
use Symfony\Component\HttpKernel\CacheWarmer\CacheWarmerInterface;
use Twig\Error\LoaderError;
use Twig\Loader\LoaderInterface;

/**
 * @author Bart Vanderstukken <bart.vanderstukken@gmail.com>
 *
 * @internal
 */
final class TemplateCacheWarmer implements CacheWarmerInterface
{
    public function __construct(
        private readonly \IteratorAggregate $templateIterator,
        private readonly string $cacheFilename,
        private readonly LoaderInterface $loader,
    ) {
    }

    public function warmUp(string $cacheDir, ?string $buildDir = null): array
    {
        $map = [];
        foreach ($this->templateIterator as $item) {
            $map[$this->obscureName($item)] = $item;
        }
        asort($map);

        $cacheFile = \sprintf('%s%s%s', $buildDir ?? $cacheDir, \DIRECTORY_SEPARATOR, $this->cacheFilename);
        PhpArrayAdapter::create($cacheFile, new NullAdapter())->warmUp(['map' => $map, 'obscured_names' => array_flip($map)]);

        return [];
    }

    public function isOptional(): bool
    {
        return false;
    }

    /**
     * Derives the name from the template only, because pages rendered before a deployment send it back after it.
     *
     * The source is included because an embedded component is found by its line in the template.
     */
    private function obscureName(string $templateName): string
    {
        try {
            $source = $this->loader->getSourceContext($templateName)->getCode();
        } catch (LoaderError) {
            $source = '';
        }

        return hash('xxh128', $templateName."\0".$source);
    }
}
