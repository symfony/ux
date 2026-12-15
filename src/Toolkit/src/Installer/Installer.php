<?php

declare(strict_types=1);

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Toolkit\Installer;

use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Filesystem\Path;
use Symfony\UX\Toolkit\Kit\Kit;
use Symfony\UX\Toolkit\Recipe\Recipe;

final class Installer
{
    private PoolResolver $poolResolver;

    /**
     * @param \Closure(string):bool $askConfirmation
     */
    public function __construct(
        private readonly Filesystem $filesystem,
        private readonly \Closure $askConfirmation,
    ) {
        $this->poolResolver = new PoolResolver();
    }

    public function installRecipe(Kit $kit, Recipe $recipe, string $destinationPath, bool $force): InstallationReport
    {
        $pool = $this->poolResolver->resolveForRecipe($kit, $recipe);
        $output = $this->handlePool($pool, $kit, $destinationPath, $force);

        return $output;
    }

    /**
     * @param non-empty-string $destinationPath
     */
    private function handlePool(Pool $pool, Kit $kit, string $destinationPath, bool $force): InstallationReport
    {
        $copies = [];

        foreach ($pool->getFiles() as $recipeAbsolutePath => $files) {
            foreach ($files as $file) {
                $sourceAbsolutePathName = Path::join($recipeAbsolutePath, $file->sourceRelativePathName);
                $destinationAbsolutePathName = Path::join($destinationPath, $file->destinationRelativePathName);

                // Last-line defense: even though RecipeManifest and File already reject paths
                // escaping their directory, re-check the fully resolved paths of every file
                // before the first filesystem read/write, so that a refused file leaves the project untouched.
                if (!Path::isBasePath($recipeAbsolutePath, $sourceAbsolutePathName)) {
                    throw new \RuntimeException(\sprintf('Refusing to read "%s": source escapes the recipe directory.', $file->sourceRelativePathName));
                }
                if (!Path::isBasePath($destinationPath, $destinationAbsolutePathName)) {
                    throw new \RuntimeException(\sprintf('Refusing to write "%s": destination escapes the target directory.', $file->destinationRelativePathName));
                }
                if (!$this->isWrittenInside($destinationPath, $destinationAbsolutePathName)) {
                    throw new \RuntimeException(\sprintf('Refusing to write "%s": a symbolic link leads it out of the target directory.', $file->destinationRelativePathName));
                }

                $copies[] = [$file, $sourceAbsolutePathName, $destinationAbsolutePathName];
            }
        }

        $installedFiles = [];

        foreach ($copies as [$file, $sourceAbsolutePathName, $destinationAbsolutePathName]) {
            if ($this->copyFile($kit, $sourceAbsolutePathName, $destinationAbsolutePathName, $force)) {
                $installedFiles[] = $file;
            }
        }

        return new InstallationReport(newFiles: $installedFiles, suggestedPhpPackages: $pool->getPhpPackageDependencies(), suggestedNpmPackages: $pool->getNpmPackageDependencies(), suggestedImportmapPackages: $pool->getImportmapPackageDependencies());
    }

    /**
     * Path::isBasePath() compares strings, while writing a file follows the symbolic links on its path.
     */
    private function isWrittenInside(string $directory, string $path): bool
    {
        if (false === $realDirectory = realpath(Path::canonicalize($directory))) {
            // The directory does not exist yet, so no link can lead out of it
            return true;
        }

        while (!file_exists($path) && !is_link($path)) {
            $path = \dirname($path);
        }

        // realpath() fails on a dangling link, whose target the write would create
        return false !== ($realPath = realpath($path)) && Path::isBasePath($realDirectory, $realPath);
    }

    private function copyFile(Kit $kit, string $sourceAbsolutePathName, string $destinationAbsolutePathName, bool $force): bool
    {
        if ($this->filesystem->exists($destinationAbsolutePathName) && !$force) {
            if (!($this->askConfirmation)(\sprintf('File "%s" already exists. Do you want to overwrite it?', $destinationAbsolutePathName))) {
                return false;
            }
        }

        // Unlike copy(), dumpFile() replaces the file instead of writing through its hard links
        if (false === $contents = @file_get_contents($sourceAbsolutePathName)) {
            throw new \RuntimeException(\sprintf('Unable to read "%s".', $sourceAbsolutePathName));
        }
        $this->filesystem->dumpFile($destinationAbsolutePathName, $contents);

        return true;
    }
}
