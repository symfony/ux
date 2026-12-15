<?php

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
use Symfony\UX\Toolkit\File;
use Symfony\UX\Toolkit\Kit\Kit;
use Symfony\UX\Toolkit\Recipe\Recipe;

/**
 * @internal
 */
final class Installer
{
    private PoolResolver $poolResolver;

    /**
     * @param \Closure(string $question, string $existingFile, string $newContents):bool $askConfirmation
     */
    public function __construct(
        private readonly Filesystem $filesystem,
        private readonly \Closure $askConfirmation,
        private readonly InstallationDirectories $directories = new InstallationDirectories(),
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

        foreach ($pool->getFiles() as $sourceAbsolutePath => $files) {
            foreach ($files as $file) {
                $installedFile = new File($file->sourceRelativePathName, $this->directories->resolve($file->destinationRelativePathName));
                $sourceAbsolutePathName = Path::join($sourceAbsolutePath, $installedFile->sourceRelativePathName);
                $destinationAbsolutePathName = Path::join($destinationPath, $installedFile->destinationRelativePathName);

                // Last-line defense: even though the manifests and File already reject paths
                // escaping their directory, re-check the fully resolved paths of every file
                // before the first filesystem read/write, so that a refused file leaves the project untouched.
                if (!Path::isBasePath($sourceAbsolutePath, $sourceAbsolutePathName)) {
                    throw new \RuntimeException(\sprintf('Refusing to read "%s": source escapes the kit or recipe directory.', $installedFile->sourceRelativePathName));
                }
                if (!Path::isBasePath($destinationPath, $destinationAbsolutePathName)) {
                    throw new \RuntimeException(\sprintf('Refusing to write "%s": destination escapes the target directory.', $installedFile->destinationRelativePathName));
                }
                if (!$this->isWrittenInside($destinationPath, $destinationAbsolutePathName)) {
                    throw new \RuntimeException(\sprintf('Refusing to write "%s": a symbolic link leads it out of the target directory.', $installedFile->destinationRelativePathName));
                }

                $copies[] = [$installedFile, $sourceAbsolutePathName, $destinationAbsolutePathName];
            }
        }

        $installedFiles = [];
        $componentNameRewriter = ComponentNameRewriter::forKit($kit, $this->directories->getComponentNamePrefix());
        $stimulusIdentifierRewriter = StimulusIdentifierRewriter::forKit($kit, $this->directories->getStimulusIdentifierPrefix());

        foreach ($copies as [$installedFile, $sourceAbsolutePathName, $destinationAbsolutePathName]) {
            $contents = $this->filesystem->readFile($sourceAbsolutePathName);
            if (str_ends_with($sourceAbsolutePathName, '.twig')) {
                $contents = $stimulusIdentifierRewriter->rewrite($componentNameRewriter->rewrite($contents));
            } elseif (str_ends_with($sourceAbsolutePathName, '.js')) {
                $contents = $stimulusIdentifierRewriter->rewrite($contents);
            }

            if ($this->writeFile($contents, $destinationAbsolutePathName, $force)) {
                $installedFiles[] = $installedFile;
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

    private function writeFile(string $contents, string $destinationAbsolutePathName, bool $force): bool
    {
        if ($this->filesystem->exists($destinationAbsolutePathName) && !$force) {
            if ($this->filesystem->readFile($destinationAbsolutePathName) === $contents) {
                return true;
            }

            $question = \sprintf('File "%s" already exists. Do you want to overwrite it?', $destinationAbsolutePathName);
            if (!($this->askConfirmation)($question, $destinationAbsolutePathName, $contents)) {
                return false;
            }
        }

        $this->filesystem->dumpFile($destinationAbsolutePathName, $contents);

        return true;
    }
}
