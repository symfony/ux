<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Toolkit;

use Symfony\Component\Filesystem\Path;
use Symfony\UX\Toolkit\Installer\InstallationDirectories;

/**
 * @internal
 */
final class Assert
{
    /**
     * C0 and C1 controls, DEL, and the Unicode controls that change the direction of the text.
     */
    private const CONTROL_CHARACTERS = '/[\x00-\x1F\x7F]|\xC2[\x80-\x9F]|\xD8\x9C|\xE2\x80[\x8E\x8F\xAA-\xAE]|\xE2\x81[\xA6-\xA9]/';

    /**
     * Assert that the kit name is valid (ex: "Shadcn", "Tailwind", "Bootstrap", etc.).
     *
     * @param non-empty-string $name
     *
     * @throws \InvalidArgumentException if the kit name is invalid
     */
    public static function kitName(string $name): void
    {
        if (1 !== preg_match('/^[a-zA-Z0-9](?:[a-zA-Z0-9-_ ]{0,61}[a-zA-Z0-9])?$/', $name)) {
            throw new \InvalidArgumentException(\sprintf('Invalid kit name "%s".', $name));
        }
    }

    /**
     * Assert that the component name is valid (ex: "Button", "Input", "Card", "Card:Header", etc.).
     *
     * @param non-empty-string $name
     *
     * @throws \InvalidArgumentException if the component name is invalid
     */
    public static function componentName(string $name): void
    {
        if (1 !== preg_match('/^[A-Z][a-zA-Z0-9]*(?::[A-Z][a-zA-Z0-9]*)*$/', $name)) {
            throw new \InvalidArgumentException(\sprintf('Invalid component name "%s".', $name));
        }
    }

    /**
     * Assert that the PHP package name is valid (ex: "twig/html-extra", "symfony/framework-bundle", etc.).
     *
     * @param non-empty-string $name
     *
     * @throws \InvalidArgumentException if the PHP package name is invalid
     */
    public static function phpPackageName(string $name): void
    {
        // Taken from https://github.com/composer/composer/blob/main/res/composer-schema.json
        if (1 !== preg_match('/^[a-z0-9]([_.-]?[a-z0-9]+)*\/[a-z0-9](([_.]|-{1,2})?[a-z0-9]+)*$/', $name)) {
            throw new \InvalidArgumentException(\sprintf('Invalid PHP package name "%s".', $name));
        }
    }

    /**
     * Assert that the NPM package name is valid (ex: "react", "@hotwired/stimulus", etc.).
     *
     * @param non-empty-string $name
     *
     * @throws \InvalidArgumentException if the NPM package name is invalid
     */
    public static function npmPackageName(string $name): void
    {
        // Taken from https://github.com/dword-design/package-name-regex/blob/master/src/index.ts
        if (1 !== preg_match('/^(@[a-z0-9~][a-z0-9-._~]*\/)?[a-z0-9~][a-z0-9-._~]*$/D', $name)) {
            throw new \InvalidArgumentException(\sprintf('Invalid NPM package name "%s".', $name));
        }
    }

    /**
     * Assert that a component prop name is valid (a camelCase Twig variable, ex: "id", "openOnLoad").
     *
     * @throws \InvalidArgumentException if the prop name is invalid
     */
    public static function propName(string $name): void
    {
        if (1 !== preg_match('/^[a-z][a-zA-Z0-9]*$/', $name)) {
            throw new \InvalidArgumentException(\sprintf('Invalid prop name "%s".', $name));
        }
    }

    /**
     * Assert that a component block name is valid (a Twig block name, ex: "content", "icon").
     *
     * @throws \InvalidArgumentException if the block name is invalid
     */
    public static function blockName(string $name): void
    {
        if (1 !== preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $name)) {
            throw new \InvalidArgumentException(\sprintf('Invalid block name "%s".', $name));
        }
    }

    /**
     * Assert that a version constraint is valid for Composer and NPM (ex: "^1.0", ">=1.2 <2.0", "^1.0 || ^2.0", "dev-main", "latest", etc.).
     *
     * Operators are only accepted at the start of a constraint, parts are separated by a single space, a comma or "|" / "||",
     * so the constraint cannot hold an option, a shell metacharacter, a control character or a console markup tag.
     *
     * @param non-empty-string $version
     *
     * @throws \InvalidArgumentException if the constraint version is invalid
     */
    public static function constraintVersion(string $version): void
    {
        $part = '(?:(?:[<>]=?|!=|[=^~]) ?)?[A-Za-z0-9*][A-Za-z0-9.*+@_-]*';

        if (1 !== preg_match(\sprintf('/^%1$s(?:(?: ?\|\|? ?| ?, ?| - | )%1$s)*$/D', $part), $version)) {
            throw new \InvalidArgumentException(\sprintf('Invalid constraint version "%s".', $version));
        }
    }

    /**
     * Assert that the Importmap package name is valid (ex: "react", "@hotwired/stimulus", "bootstrap/dist/css/bootstrap.min.css", etc.).
     *
     * @param non-empty-string $name
     *
     * @throws \InvalidArgumentException if the Importmap package name is invalid
     */
    public static function importmapPackageName(string $name): void
    {
        if (1 !== preg_match('/^(@[a-z0-9~][a-z0-9-._~]*\/)?[a-z0-9~][a-z0-9-._~]*(\/[A-Za-z0-9_~-][A-Za-z0-9._~-]*)*$/D', $name)) {
            throw new \InvalidArgumentException(\sprintf('Invalid importmap package name "%s".', $name));
        }
    }

    /**
     * Assert that a relative path does not escape its target directory through a ".." segment.
     *
     * This rejects any path containing a ".." segment (using either "/" or "\" as separator),
     * which would let a crafted recipe read from or write to a location outside its directory.
     *
     * @throws \InvalidArgumentException if the path escapes its target directory
     */
    public static function pathDoesNotEscapeDirectory(string $path): void
    {
        if (\in_array('..', preg_split('#[\\\\/]+#', $path), true)) {
            throw new \InvalidArgumentException(\sprintf('The path "%s" must not escape its target directory.', $path));
        }
    }

    /**
     * Assert that a relative path is not in a ".git" directory, whose configuration can make Git run commands.
     *
     * Like Git, this also refuses the other names that some filesystems give to this directory.
     *
     * @throws \InvalidArgumentException if the path is reserved by Git
     */
    public static function pathIsNotReservedByGit(string $path): void
    {
        foreach (preg_split('#[\\\\/]+#', $path, -1, \PREG_SPLIT_NO_EMPTY) as $segment) {
            // HFS+ ignores these code points, NTFS ignores trailing dots and spaces and accepts "GIT~1" and alternate data streams
            $segment = preg_replace('/[\x{200C}-\x{200F}\x{202A}-\x{202E}\x{206A}-\x{206F}\x{FEFF}]/u', '', $segment) ?? $segment;

            if (1 === preg_match('/^(?:\.git|git~\d+)[. ]*(?::.*)?$/Di', $segment)) {
                throw new \InvalidArgumentException(\sprintf('The path "%s" is reserved by Git.', $path));
            }
        }
    }

    /**
     * Assert that the "copy-files" entries of a kit or recipe manifest are valid: relative paths
     * that do not escape their directory, with only known placeholders in the destinations,
     * which are not reserved by Git.
     *
     * @param array<non-empty-string, non-empty-string> $copyFiles source => destination
     *
     * @throws \InvalidArgumentException if an entry is invalid
     */
    public static function copyFiles(array $copyFiles): void
    {
        foreach ($copyFiles as $source => $destination) {
            self::pathHasNoControlCharacters($source);
            self::pathHasNoControlCharacters($destination);

            if (!Path::isRelative($source)) {
                throw new \InvalidArgumentException(\sprintf('Copy file source "%s" must be a relative path.', $source));
            }
            if (!Path::isRelative($destination)) {
                throw new \InvalidArgumentException(\sprintf('Copy file destination "%s" must be a relative path.', $destination));
            }

            self::pathDoesNotEscapeDirectory($source);
            self::pathHasNoGlobCharacters($source);
            self::pathDoesNotEscapeDirectory($destination);
            self::pathIsNotReservedByGit($destination);
            InstallationDirectories::assertKnownPlaceholders($destination);
        }
    }

    /**
     * Assert that the "league/commonmark" library is installed.
     *
     * It is an optional (dev) dependency of the Toolkit, only required to render kit and
     * recipe documentation as HTML. Installing the Toolkit to scaffold components does not pull it in.
     *
     * @throws \RuntimeException if "league/commonmark" is not installed
     */
    public static function commonMarkAvailable(): void
    {
        if (!class_exists(\League\CommonMark\Environment\Environment::class)) {
            throw new \RuntimeException('The "league/commonmark" library is required to render Toolkit documentation as HTML. Try running "composer require league/commonmark".');
        }
    }

    /**
     * Assert that a relative path does not contain glob characters, so that it is always read literally.
     *
     * @throws \InvalidArgumentException if the path contains a glob character
     */
    public static function pathHasNoGlobCharacters(string $path): void
    {
        if (1 === preg_match('/[*?\[\]{}]/', $path)) {
            throw new \InvalidArgumentException(\sprintf('The path "%s" must not contain glob characters.', $path));
        }
    }

    /**
     * Assert that a path of a kit does not contain control characters, since the path is printed in the terminal.
     *
     * @throws \InvalidArgumentException if the path contains a control character
     */
    public static function pathHasNoControlCharacters(string $path): void
    {
        if (1 === preg_match(self::CONTROL_CHARACTERS, $path)) {
            throw new \InvalidArgumentException(\sprintf('The path "%s" must not contain control characters.', self::showControlCharacters($path)));
        }
    }

    /**
     * Assert that a recipe name does not contain control characters, since the name is printed in the terminal.
     *
     * @throws \InvalidArgumentException if the recipe name contains a control character
     */
    public static function recipeName(string $name): void
    {
        if (1 === preg_match(self::CONTROL_CHARACTERS, $name)) {
            throw new \InvalidArgumentException(\sprintf('Invalid recipe name "%s".', self::showControlCharacters($name)));
        }
    }

    private static function showControlCharacters(string $value): string
    {
        return preg_replace_callback(self::CONTROL_CHARACTERS, static function (array $matches): string {
            $codePoint = mb_ord($matches[0], 'UTF-8');

            return \sprintf($codePoint < 0x100 ? '\x%02X' : '\u{%04X}', $codePoint);
        }, $value);
    }
}
