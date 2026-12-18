<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Css\Dumper;

use Symfony\UX\Css\Engine\TokenPruner;

/**
 * Finds the CSS variables that the assets of the application name.
 *
 * @author Hugo Alliaume <hugo@alliau.me>
 *
 * @internal
 */
final class TokenUsageScanner
{
    private const EXTENSIONS = ['css', 'js', 'mjs', 'jsx', 'ts', 'tsx'];

    /**
     * @param list<string> $paths files, and directories read for their CSS, JavaScript and TypeScript files
     */
    public function __construct(
        private readonly array $paths,
    ) {
    }

    /**
     * @return list<string> CSS variables, like `--colors-primary`
     */
    public function scan(): array
    {
        $variables = [];
        foreach ($this->files() as $file) {
            array_push($variables, ...TokenPruner::findVariables(file_get_contents($file)));
        }

        return $variables;
    }

    /**
     * @return iterable<string>
     */
    private function files(): iterable
    {
        foreach ($this->paths as $path) {
            if (is_file($path)) {
                yield $path;
            }
            if (!is_dir($path)) {
                continue;
            }

            $flags = \FilesystemIterator::SKIP_DOTS | \FilesystemIterator::CURRENT_AS_PATHNAME;
            foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($path, $flags)) as $file) {
                if (\in_array(pathinfo($file, \PATHINFO_EXTENSION), self::EXTENSIONS, true)) {
                    yield $file;
                }
            }
        }
    }
}
