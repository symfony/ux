<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Toolkit\Preview;

use Symfony\Component\AssetMapper\AssetMapperInterface;
use Symfony\Component\AssetMapper\Compiler\AssetCompilerInterface;
use Symfony\Component\AssetMapper\MappedAsset;

/**
 * Makes the scripts of a previewed kit import the importmap entries that replace the packages it aliases.
 *
 * @author Hugo Alliaume <hugo@alliau.me>
 *
 * @internal
 */
final class PreviewImportAliasCompiler implements AssetCompilerInterface
{
    private const KIT_PATH_PATTERN = '{^@symfony/ux-toolkit/kits/([^/]+)/.+\.js$}';
    private const IMPORT_PATTERN = '/(\bfrom\s*|\bimport\s*\(?\s*)([\'"])([^\'"\n]+)\2/';

    /**
     * @param array<string, array<string, string>> $importMapAliases kit name => [importmap package declared by the kit => importmap entry to use instead]
     */
    public function __construct(
        private readonly array $importMapAliases,
    ) {
    }

    public function supports(MappedAsset $asset): bool
    {
        return null !== $this->getAliases($asset);
    }

    public function compile(string $content, MappedAsset $asset, AssetMapperInterface $assetMapper): string
    {
        $aliases = $this->getAliases($asset) ?? [];

        return preg_replace_callback(self::IMPORT_PATTERN, static function (array $matches) use ($aliases): string {
            [$import, $keyword, $quote, $package] = $matches;

            return isset($aliases[$package]) ? $keyword.$quote.$aliases[$package].$quote : $import;
        }, $content);
    }

    /**
     * @return array<string, string>|null
     */
    private function getAliases(MappedAsset $asset): ?array
    {
        if (!preg_match(self::KIT_PATH_PATTERN, $asset->logicalPath, $matches)) {
            return null;
        }

        return $this->importMapAliases[$matches[1]] ?? null;
    }
}
