<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Toolkit\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\UX\Toolkit\Assert;

class AssertTest extends TestCase
{
    #[DataProvider('provideValidKitNames')]
    public function testValidKitName(string $name): void
    {
        $this->expectNotToPerformAssertions();

        Assert::kitName($name);
    }

    public static function provideValidKitNames(): \Generator
    {
        yield ['my-kit'];
        yield ['my-kit-with-dashes'];
        yield ['1-my-kit'];
        yield ['my-kit-1'];
        yield ['my-kit-1-with-dashes'];
        yield ['Shadcn UI'];
        yield ['Shadcn UI-1'];
        // Single character
        yield ['a'];
        yield ['1'];
        // Maximum length (63 chars)
        yield ['a'.str_repeat('-', 61).'a'];
        // Various valid patterns
        yield ['abc123'];
        yield ['123abc'];
        yield ['a1b2c3'];
        yield ['a-b-c'];
        yield ['a1-b2-c3'];
        yield ['A1-B2-C3'];
        yield ['my_kit'];
    }

    #[DataProvider('provideInvalidKitNames')]
    public function testInvalidKitName(string $name): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(\sprintf('Invalid kit name "%s".', $name));

        Assert::kitName($name);
    }

    public static function provideInvalidKitNames(): \Generator
    {
        yield ['my-kit-'];
        yield ['my-kit/qsd'];
        // Empty string
        yield [''];
        // Starting with hyphen
        yield ['-my-kit'];
        // Ending with hyphen
        yield ['my-kit-'];
        // Invalid characters
        yield ['my.kit'];
        yield ['my@kit'];
        // Too long (64 chars)
        yield ['a'.str_repeat('-', 62).'a'];
        // Starting with invalid character
        yield ['-abc'];
        yield ['@abc'];
        yield ['.abc'];
    }

    #[DataProvider('provideValidComponentNames')]
    public function testValidComponentName(string $name): void
    {
        $this->expectNotToPerformAssertions();

        Assert::componentName($name);
    }

    public static function provideValidComponentNames(): iterable
    {
        yield ['Table'];
        yield ['TableBody'];
        yield ['Table:Body'];
        yield ['Table:Body:Header'];
        yield ['MyComponent'];
        yield ['MyComponent:SubComponent'];
        yield ['A'];
        yield ['A:B'];
        yield ['Component123'];
        yield ['Component123:Sub456'];
    }

    #[DataProvider('provideInvalidComponentNames')]
    public function testInvalidComponentName(string $name): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(\sprintf('Invalid component name "%s".', $name));

        Assert::componentName($name);
    }

    public static function provideInvalidComponentNames(): iterable
    {
        // Empty string
        yield [''];
        // Invalid characters
        yield ['table-body'];
        yield ['table_body'];
        yield ['table.body'];
        yield ['table@body'];
        yield ['table/body'];
        // Starting with invalid characters
        yield [':Table'];
        yield ['123Table'];
        yield ['@Table'];
        // Invalid colon usage
        yield ['Table:'];
        yield ['Table::Body'];
        yield [':Table:Body'];
        // Lowercase start
        yield ['table'];
        yield ['table:Body'];
        // Numbers only
        yield ['123'];
        yield ['123:456'];
    }

    #[DataProvider('provideValidPhpPackageNames')]
    public function testValidPhpPackageName(string $name): void
    {
        $this->expectNotToPerformAssertions();

        Assert::phpPackageName($name);
    }

    public static function provideValidPhpPackageNames(): iterable
    {
        yield ['twig/html-extra'];
        yield ['tales-from-a-dev/twig-tailwind-extra'];
    }

    #[DataProvider('provideInvalidPhpPackageNames')]
    public function testInvalidPhpPackageName(string $name): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(\sprintf('Invalid PHP package name "%s".', $name));

        Assert::phpPackageName($name);
    }

    public static function provideInvalidPhpPackageNames(): iterable
    {
        yield [''];
        yield ['twig'];
        yield ['twig/html-extra/'];
        yield ['twig/html-extra/twig'];
    }

    #[DataProvider('provideValidNpmPackageNames')]
    public function testValidNpmPackageName(string $name): void
    {
        $this->expectNotToPerformAssertions();

        Assert::npmPackageName($name);
    }

    public static function provideValidNpmPackageNames(): iterable
    {
        yield ['react'];
        yield ['@babel/core'];
        yield ['lodash'];
        yield ['@types/node'];
        yield ['my-package'];
        yield ['my_package'];
        yield ['my.package'];
        yield ['my-package123'];
        yield ['@scope/my-package'];
        yield ['~foo'];
    }

    #[DataProvider('provideInvalidNpmPackageNames')]
    public function testInvalidNpmPackageName(string $name): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(\sprintf('Invalid NPM package name "%s".', $name));

        Assert::npmPackageName($name);
    }

    public static function provideInvalidNpmPackageNames(): iterable
    {
        yield [''];
        yield ['@'];
        yield ['@scope/'];
        yield ['my package'];
        yield ['my/package'];
        yield ['my@package'];
        yield ['my/package/name'];
        yield ['@scope//my-package'];
        yield [';id'];
        yield ['--save'];
        yield ['-force'];
        yield ['<fg=black>x'];
        yield ['@;id/pkg'];
        yield ["react\n"];
    }

    #[DataProvider('provideNonEscapingPaths')]
    public function testPathDoesNotEscapeDirectoryWithValidPath(string $path): void
    {
        $this->expectNotToPerformAssertions();

        Assert::pathDoesNotEscapeDirectory($path);
    }

    public static function provideNonEscapingPaths(): iterable
    {
        yield ['templates/'];
        yield ['templates/components/Button.html.twig'];
        yield ['templates/components/Table/Body.html.twig'];
        // A leading ".." in a segment name is fine as long as it is not a ".." segment.
        yield ['..foo'];
        yield ['templates/..foo.twig'];
    }

    #[DataProvider('provideEscapingPaths')]
    public function testPathDoesNotEscapeDirectoryWithTraversingPath(string $path): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(\sprintf('The path "%s" must not escape its target directory.', $path));

        Assert::pathDoesNotEscapeDirectory($path);
    }

    public static function provideEscapingPaths(): iterable
    {
        yield ['..'];
        yield ['../templates'];
        yield ['../../../../tmp/PWNED'];
        yield ['templates/../../etc/passwd'];
        // Backslash separator (Windows-style) must be rejected too.
        yield ['..\\..\\tmp\\PWNED'];
        yield ['templates\\..\\..\\etc'];
    }

    #[DataProvider('providePathsNotReservedByGit')]
    public function testPathIsNotReservedByGitWithValidPath(string $path): void
    {
        $this->expectNotToPerformAssertions();

        Assert::pathIsNotReservedByGit($path);
    }

    public static function providePathsNotReservedByGit(): iterable
    {
        yield ['templates/components/Button.html.twig'];
        yield ['templates/components/Table/Head.html.twig'];
        yield ['templates/components/Head/Title.html.twig'];
        yield ['templates/components/Head/'];
        yield ['assets/head'];
        yield ['HEAD'];
        yield ['.gitignore'];
        yield ['.gitattributes'];
        yield ['.github/workflows/ci.yaml'];
        yield ['assets/.gitkeep'];
        yield ['docs/git/config'];
        yield ['docs/x.git/config'];
    }

    #[DataProvider('providePathsReservedByGit')]
    public function testPathIsNotReservedByGitWithGitPath(string $path): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(\sprintf('The path "%s" is reserved by Git.', $path));

        Assert::pathIsNotReservedByGit($path);
    }

    public static function providePathsReservedByGit(): iterable
    {
        yield ['.git'];
        yield ['.git/'];
        yield ['.git/commondir'];
        yield ['./.git/config'];
        yield ['vendor/acme/package/.git/config'];
        yield ['.git\\config'];
        // Other names of this directory on case-insensitive filesystems, on NTFS and on HFS+
        yield ['.GIT/config'];
        yield ['.git./config'];
        yield ['.git . /config'];
        yield ['.git::$INDEX_ALLOCATION/config'];
        yield ['GIT~1/config'];
        yield [".g\u{200C}it/config"];
    }

    #[DataProvider('provideValidPropNames')]
    public function testValidPropName(string $name): void
    {
        $this->expectNotToPerformAssertions();

        Assert::propName($name);
    }

    public static function provideValidPropNames(): iterable
    {
        yield ['id'];
        yield ['variant'];
        yield ['openOnLoad'];
        yield ['asIcon'];
        yield ['defaultValue'];
        yield ['as'];
        yield ['a'];
        yield ['value123'];
    }

    #[DataProvider('provideInvalidPropNames')]
    public function testInvalidPropName(string $name): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(\sprintf('Invalid prop name "%s".', $name));

        Assert::propName($name);
    }

    public static function provideInvalidPropNames(): iterable
    {
        yield [''];
        // Uppercase start
        yield ['Variant'];
        // Underscore
        yield ['bad_name'];
        // Digit start
        yield ['1prop'];
        // Hyphen
        yield ['my-prop'];
        // Space
        yield ['foo bar'];
    }

    #[DataProvider('provideValidBlockNames')]
    public function testValidBlockName(string $name): void
    {
        $this->expectNotToPerformAssertions();

        Assert::blockName($name);
    }

    public static function provideValidBlockNames(): iterable
    {
        yield ['content'];
        yield ['icon'];
        yield ['Content'];
        yield ['myBlock'];
        yield ['block_1'];
        yield ['_private'];
    }

    #[DataProvider('provideInvalidBlockNames')]
    public function testInvalidBlockName(string $name): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(\sprintf('Invalid block name "%s".', $name));

        Assert::blockName($name);
    }

    public static function provideInvalidBlockNames(): iterable
    {
        yield [''];
        // Digit start
        yield ['1bad'];
        // Hyphen
        yield ['bad-name'];
        // Space
        yield ['a b'];
        // Dot
        yield ['has.dot'];
    }

    public function testCommonMarkAvailableDoesNotThrowWhenInstalled(): void
    {
        $this->expectNotToPerformAssertions();

        Assert::commonMarkAvailable();
    }

    #[DataProvider('provideGlobFreePaths')]
    public function testPathHasNoGlobCharactersWithValidPath(string $path): void
    {
        $this->expectNotToPerformAssertions();

        Assert::pathHasNoGlobCharacters($path);
    }

    public static function provideGlobFreePaths(): iterable
    {
        yield ['templates/'];
        yield ['templates/components/Button.html.twig'];
        yield ['templates/my-dir_1/file.name.twig'];
    }

    #[DataProvider('provideGlobPaths')]
    public function testPathHasNoGlobCharactersWithGlobPath(string $path): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(\sprintf('The path "%s" must not contain glob characters.', $path));

        Assert::pathHasNoGlobCharacters($path);
    }

    public static function provideGlobPaths(): iterable
    {
        yield ['.{.,x}/'];
        yield ['templates/*'];
        yield ['templates/?'];
        yield ['templates/[a-z]'];
        yield ['templates/{a,b}'];
        yield ['templates/a]'];
        yield ['templates/a}'];
    }

    #[DataProvider('provideValidConstraintVersions')]
    public function testConstraintVersionWithValidVersion(string $version): void
    {
        $this->expectNotToPerformAssertions();

        Assert::constraintVersion($version);
    }

    public static function provideValidConstraintVersions(): iterable
    {
        yield ['1'];
        yield ['1.2.3'];
        yield ['^1.0'];
        yield ['^1.0.0'];
        yield ['~2.3.4'];
        yield ['>=1.2 <2.0'];
        yield ['>= 1.2, < 2.0'];
        yield ['>=1.2,<2.0'];
        yield ['!=1.5'];
        yield ['^1.0 || ^2.0'];
        yield ['^1.0|^2.0'];
        yield ['1.0 - 2.0'];
        yield ['1.x'];
        yield ['1.*'];
        yield ['*'];
        yield ['v1.2.3'];
        yield ['1.0.0-beta.1+build.5'];
        yield ['1.0@dev'];
        yield ['dev-main'];
        yield ['dev-main as 1.0'];
        yield ['latest'];
        yield ['next'];
        yield ['^5.0.0'];
    }

    #[DataProvider('provideInvalidConstraintVersions')]
    public function testConstraintVersionWithInvalidVersion(string $version): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(\sprintf('Invalid constraint version "%s".', $version));

        Assert::constraintVersion($version);
    }

    public static function provideInvalidConstraintVersions(): iterable
    {
        yield [''];
        yield [' '];
        yield ['^1 --no-plugins'];
        yield ['--no-plugins'];
        yield ['-1'];
        yield ['1; id'];
        yield ['1 && id'];
        yield ['$(id)'];
        yield ['`id`'];
        yield ['"1"'];
        yield ["'1'"];
        yield ["1\r2"];
        yield ["1\n2"];
        yield ["1\n"];
        yield ["1\t2"];
        yield ["1\0"];
        yield ['1  2'];
        yield [' 1'];
        yield ['1 '];
        yield ['<fg=black>1'];
        yield ['</><fg=black>1'];
        yield ['</>'];
        yield ['<info>1</info>'];
        yield ['>=1.2<2.0'];
        yield ['1 | | 2'];
    }

    #[DataProvider('provideValidImportmapPackageNames')]
    public function testImportmapPackageNameWithValidName(string $name): void
    {
        $this->expectNotToPerformAssertions();

        Assert::importmapPackageName($name);
    }

    public static function provideValidImportmapPackageNames(): iterable
    {
        yield ['react'];
        yield ['@hotwired/stimulus'];
        yield ['bootstrap/dist/css/bootstrap.min.css'];
        yield ['@scope/package/dist/Index.js'];
    }

    #[DataProvider('provideInvalidImportmapPackageNames')]
    public function testImportmapPackageNameWithInvalidName(string $name): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(\sprintf('Invalid importmap package name "%s".', $name));

        Assert::importmapPackageName($name);
    }

    public static function provideInvalidImportmapPackageNames(): iterable
    {
        yield [''];
        yield ['react; id'];
        yield ['react --force'];
        yield ['--force'];
        yield ['<fg=black>react</>'];
        yield ["react\r"];
        yield ["react\n"];
        yield ['react/../../etc'];
        yield ['react/.hidden'];
        yield ['react/'];
        yield ['/react'];
        yield ['React'];
    }

    #[DataProvider('providePathsWithoutControlCharacters')]
    public function testPathHasNoControlCharactersWithValidPath(string $path): void
    {
        $this->expectNotToPerformAssertions();

        Assert::pathHasNoControlCharacters($path);
    }

    public static function providePathsWithoutControlCharacters(): iterable
    {
        yield ['templates/components/Button.html.twig'];
        yield ['templates/<info>/my dir/file.name.twig'];
        yield ['templates/Été/Ā/ě.twig'];
        yield ['templates/عربي/file.twig'];
    }

    #[DataProvider('providePathsWithControlCharacters')]
    public function testPathHasNoControlCharactersWithControlCharacter(string $path, string $shownPath): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(\sprintf('The path "%s" must not contain control characters.', $shownPath));

        Assert::pathHasNoControlCharacters($path);
    }

    public static function providePathsWithControlCharacters(): iterable
    {
        yield 'escape' => ["notes/\e[2J\e[H/", 'notes/\x1B[2J\x1B[H/'];
        yield 'line feed' => ["styles/app.css\n\nNext steps", 'styles/app.css\x0A\x0ANext steps'];
        yield 'carriage return' => ["styles/\rapp.css", 'styles/\x0Dapp.css'];
        yield 'tab' => ["styles/\tapp.css", 'styles/\x09app.css'];
        yield 'NUL' => ["styles/\0app.css", 'styles/\x00app.css'];
        yield 'delete' => ["styles/\x7Fapp.css", 'styles/\x7Fapp.css'];
        yield 'C1 control' => ["styles/\u{9B}2Japp.css", 'styles/\x9B2Japp.css'];
        yield 'right-to-left override' => ["templates/\u{202E}gnp.twig", 'templates/\u{202E}gnp.twig'];
        yield 'right-to-left isolate' => ["templates/\u{2067}a\u{2069}.twig", 'templates/\u{2067}a\u{2069}.twig'];
        yield 'right-to-left mark' => ["templates/\u{200F}a.twig", 'templates/\u{200F}a.twig'];
        yield 'Arabic letter mark' => ["templates/\u{61C}a.twig", 'templates/\u{061C}a.twig'];
    }

    #[DataProvider('provideRecipeNamesWithControlCharacters')]
    public function testRecipeNameWithControlCharacter(string $name, string $shownName): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(\sprintf('Invalid recipe name "%s".', $shownName));

        Assert::recipeName($name);
    }

    public static function provideRecipeNamesWithControlCharacters(): iterable
    {
        yield 'escape' => ["button\e[8m", 'button\x1B[8m'];
        yield 'line feed' => ["Button\nInstalled", 'Button\x0AInstalled'];
        yield 'right-to-left override' => ["\u{202E}nottub", '\u{202E}nottub'];
    }

    public function testRecipeNameWithValidName(): void
    {
        $this->expectNotToPerformAssertions();

        Assert::recipeName('alert-dialog');
        Assert::recipeName('Alert Dialog');
        Assert::recipeName('<info>Button</info>');
    }
}
