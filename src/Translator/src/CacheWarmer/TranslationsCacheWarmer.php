<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Translator\CacheWarmer;

use Symfony\Component\HttpKernel\CacheWarmer\CacheWarmerInterface;
use Symfony\Component\HttpKernel\CacheWarmer\WarmableInterface;
use Symfony\Component\Translation\TranslatorBagInterface;
use Symfony\UX\Translator\TranslationsDumper;

/**
 * @author Hugo Alliaume <hugo@alliau.me>
 *
 * @internal
 */
class TranslationsCacheWarmer implements CacheWarmerInterface
{
    /**
     * @param list<string> $includedDomains
     * @param list<string> $excludedDomains
     * @param list<string> $keysPatterns
     * @param list<string> $locales
     */
    public function __construct(
        private TranslatorBagInterface $translatorBag,
        private TranslationsDumper $translationsDumper,
        private string $dumpDir,
        private bool $dumpTypeScript,
        private array $includedDomains,
        private array $excludedDomains,
        private array $keysPatterns,
        private string $defaultLocale,
        private array $locales,
    ) {
    }

    public function isOptional(): bool
    {
        return true;
    }

    public function warmUp(string $cacheDir, ?string $buildDir = null): array
    {
        if ($this->translatorBag instanceof WarmableInterface) {
            $this->translatorBag->warmUp($cacheDir, $buildDir);
        }

        // getCatalogues() only returns the loaded catalogues, and the warmup of the translator can unload them
        foreach ($this->locales as $locale) {
            $catalogue = $this->translatorBag->getCatalogue($locale);
            while (null !== $catalogue = $catalogue->getFallbackCatalogue()) {
                $this->translatorBag->getCatalogue($catalogue->getLocale());
            }
        }

        $this->translationsDumper->dump(
            $this->translatorBag->getCatalogues(),
            $this->dumpDir,
            $this->dumpTypeScript,
            $this->includedDomains,
            $this->excludedDomains,
            $this->keysPatterns,
            $this->defaultLocale,
        );

        // No need to preload anything
        return [];
    }
}
