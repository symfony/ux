<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Translator\Tests\CacheWarmer;

use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpKernel\CacheWarmer\WarmableInterface;
use Symfony\Component\Translation\MessageCatalogue;
use Symfony\Component\Translation\MessageCatalogueInterface;
use Symfony\Component\Translation\TranslatorBag;
use Symfony\Component\Translation\TranslatorBagInterface;
use Symfony\UX\Translator\CacheWarmer\TranslationsCacheWarmer;
use Symfony\UX\Translator\TranslationsDumper;

final class TranslationsCacheWarmerTest extends TestCase
{
    protected static $cacheDir;

    public static function setUpBeforeClass(): void
    {
        self::$cacheDir = tempnam(sys_get_temp_dir(), 'sf_cache_warmer_dir');
    }

    public static function tearDownAfterClass(): void
    {
        @rmdir(self::$cacheDir);
    }

    public function test(): void
    {
        $translatorBag = new TranslatorBag();
        $translatorBag->addCatalogue(
            new MessageCatalogue('en', [
                'messages' => [
                    'foo' => 'bar',
                ],
            ])
        );

        $dumpDir = '/tmp/translations';
        $dumpTypeScript = true;
        $includedDomains = [];
        $excludedDomains = [];
        $keysPatterns = [];
        $defaultLocale = 'fr';

        $translationsDumperMock = $this->createMock(TranslationsDumper::class);
        $translationsDumperMock
            ->expects($this->once())
            ->method('dump')
            ->with($translatorBag->getCatalogues(), $dumpDir, $dumpTypeScript, $includedDomains, $excludedDomains, $keysPatterns, $defaultLocale);

        $translationsCacheWarmer = new TranslationsCacheWarmer(
            $translatorBag,
            $translationsDumperMock,
            $dumpDir,
            $dumpTypeScript,
            $includedDomains,
            $excludedDomains,
            $keysPatterns,
            $defaultLocale,
            ['en'],
        );

        $translationsCacheWarmer->warmUp(self::$cacheDir);
    }

    public function testDumpsTheCataloguesUnloadedByTheTranslatorWarmup(): void
    {
        $fallbackCatalogue = new MessageCatalogue('en');
        $catalogue = new MessageCatalogue('fr');
        $catalogue->addFallbackCatalogue(new MessageCatalogue('en'));
        $translator = new class(['en' => $fallbackCatalogue, 'fr' => $catalogue]) implements TranslatorBagInterface, WarmableInterface {
            private array $loadedCatalogues = [];

            public function __construct(
                private array $catalogues,
            ) {
            }

            public function warmUp(string $cacheDir, ?string $buildDir = null): array
            {
                $this->loadedCatalogues = [];

                return [];
            }

            public function getCatalogue(?string $locale = null): MessageCatalogueInterface
            {
                return $this->loadedCatalogues[$locale] ??= $this->catalogues[$locale];
            }

            public function getCatalogues(): array
            {
                return array_values($this->loadedCatalogues);
            }
        };
        $translationsDumperMock = $this->createMock(TranslationsDumper::class);
        $translationsDumperMock
            ->expects($this->once())
            ->method('dump')
            ->with([$catalogue, $fallbackCatalogue], '/tmp/translations', true, [], [], [], 'fr');
        $translationsCacheWarmer = new TranslationsCacheWarmer($translator, $translationsDumperMock, '/tmp/translations', true, [], [], [], 'fr', ['fr']);

        $translationsCacheWarmer->warmUp(self::$cacheDir);
    }
}
