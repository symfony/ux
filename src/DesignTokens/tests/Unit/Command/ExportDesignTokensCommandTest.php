<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\DesignTokens\Tests\Unit\Command;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandCompletionTester;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\DependencyInjection\ServiceLocator;
use Symfony\UX\DesignTokens\Command\ExportDesignTokensCommand;
use Symfony\UX\DesignTokens\Dumper\ColorScheme;
use Symfony\UX\DesignTokens\Dumper\CssDumper;
use Symfony\UX\DesignTokens\Dumper\DtcgDumper;
use Symfony\UX\DesignTokens\Dumper\DumperInterface;
use Symfony\UX\DesignTokens\Dumper\JavaScriptDumper;
use Symfony\UX\DesignTokens\ResolvedTokens;
use Symfony\UX\DesignTokens\Tests\Fixtures\Registries;
use Symfony\UX\DesignTokens\Tests\Fixtures\TemporaryDirectory;
use Symfony\UX\DesignTokens\Tests\Fixtures\TokenValues;
use Symfony\UX\DesignTokens\TokenRegistry;

#[CoversClass(ExportDesignTokensCommand::class)]
final class ExportDesignTokensCommandTest extends TestCase
{
    private TokenRegistry $tokenRegistry;
    private CommandTester $tester;
    private TemporaryDirectory $directory;

    protected function setUp(): void
    {
        $this->tokenRegistry = Registries::fromJson(json_encode([
            'color' => [
                'brand' => [
                    '$type' => 'color',
                    '$value' => TokenValues::color(),
                ],
            ],
            'spacing' => [
                '$type' => 'dimension',
                'md' => ['$value' => TokenValues::dimension(16)],
            ],
        ], \JSON_THROW_ON_ERROR));

        $this->tester = new CommandTester(self::command($this->tokenRegistry));
        $this->directory = new TemporaryDirectory();
    }

    protected function tearDown(): void
    {
        $this->directory->remove();
    }

    /**
     * @param array<string, mixed> $input
     * @param list<string>         $expected
     */
    #[DataProvider('stdoutExports')]
    public function testExportsToStdout(array $input, array $expected): void
    {
        $this->tester->execute($input);

        self::assertSame(Command::SUCCESS, $this->tester->getStatusCode());
        foreach ($expected as $fragment) {
            self::assertStringContainsString($fragment, $this->tester->getDisplay());
        }
    }

    /** @return iterable<string, array{array<string, mixed>, list<string>}> */
    public static function stdoutExports(): iterable
    {
        yield 'css' => [['format' => 'css'], [':root {', '--dt-color-brand']];
        yield 'css with an explicit application prefix' => [['format' => 'css', '--css-prefix' => 'my'], ['--my-color-brand']];
        yield 'javascript' => [['format' => 'javascript'], [
            'export const tokens = Object.freeze(JSON.parse(',
            '\\"color.brand\\":\\"color(srgb 0.2 0.4 0.8)\\"',
            'export function token(path)',
        ]];
    }

    /** @param array<string, mixed> $input */
    #[DataProvider('rejectedExports')]
    public function testRejectsAnExportItCannotRun(array $input, int $status, string $message): void
    {
        $this->tester->execute($input);

        self::assertSame($status, $this->tester->getStatusCode());
        self::assertStringContainsString($message, $this->tester->getDisplay());
    }

    /** @return iterable<string, array{array<string, mixed>, int, string}> */
    public static function rejectedExports(): iterable
    {
        yield 'invalid css prefix' => [['format' => 'css', '--css-prefix' => '--my'], Command::FAILURE, 'CSS prefix'];
        yield 'unknown format' => [['format' => 'xml'], Command::INVALID, 'Unknown format'];
        yield 'malformed input' => [['format' => 'dtcg', '--input' => ['scheme']], Command::FAILURE, 'name=value'];
    }

    public function testExportCssWritesTheDarkColorScheme(): void
    {
        $tester = new CommandTester(self::command(Registries::colorScheme()));
        $tester->execute(['format' => 'css', '--css-prefix' => 'my']);

        self::assertSame(Command::SUCCESS, $tester->getStatusCode());
        [$root, $dark] = explode('@media (prefers-color-scheme: dark)', $tester->getDisplay(), 2);
        self::assertStringContainsString('--my-color-action-primary: color(srgb 0.2 0.4 0.8);', $root);
        self::assertStringContainsString('--my-color-action-primary: color(srgb 0.5 0.6 0.9);', $dark);
        self::assertStringContainsString(':root[data-theme="dark"]', $dark);
        self::assertStringNotContainsString('--my-dimension-spacing-md', $dark);
    }

    public function testExportCssOfASelectedSchemeHasNoDarkBlock(): void
    {
        $tester = new CommandTester(self::command(Registries::colorScheme()));
        $tester->execute(['format' => 'css', '--input' => ['scheme=dark']]);

        self::assertSame(Command::SUCCESS, $tester->getStatusCode());
        self::assertStringContainsString('--dt-color-action-primary: color(srgb 0.5 0.6 0.9);', $tester->getDisplay());
        self::assertStringNotContainsString('prefers-color-scheme', $tester->getDisplay());
    }

    public function testExportCssUsesTheConfiguredColorScheme(): void
    {
        $dumpers = new ServiceLocator(['css' => static fn (): DumperInterface => new CssDumper()]);
        $configured = new CommandTester(new ExportDesignTokensCommand(Registries::colorScheme('named-theme.resolver.json'), $dumpers, colorScheme: new ColorScheme('mode', 'day', 'night')));
        $default = new CommandTester(new ExportDesignTokensCommand(Registries::colorScheme('named-theme.resolver.json'), $dumpers));

        $configured->execute(['format' => 'css']);
        $default->execute(['format' => 'css']);

        self::assertStringContainsString('prefers-color-scheme', $configured->getDisplay());
        self::assertStringNotContainsString('prefers-color-scheme', $default->getDisplay());
    }

    public function testExportDtcgToStdout(): void
    {
        $this->tester->execute(['format' => 'dtcg']);

        self::assertSame(Command::SUCCESS, $this->tester->getStatusCode());

        $data = json_decode($this->tester->getDisplay(), true, 512, \JSON_THROW_ON_ERROR);
        self::assertSame('color', $data['color']['brand']['$type']);
        self::assertSame(TokenValues::color(), $data['color']['brand']['$value']);
        self::assertSame('dimension', $data['spacing']['md']['$type']);
    }

    public function testExportToFile(): void
    {
        $outputPath = $this->directory->path('tokens.css');

        $this->tester->execute(['format' => 'css', 'output' => $outputPath]);

        self::assertSame(Command::SUCCESS, $this->tester->getStatusCode());
        self::assertFileExists($outputPath);
        self::assertStringContainsString(':root {', file_get_contents($outputPath));
    }

    public function testExportCreatesTheOutputDirectory(): void
    {
        $outputPath = $this->directory->path('export/nested/tokens.css');

        $this->tester->execute(['format' => 'css', 'output' => $outputPath]);

        self::assertSame(Command::SUCCESS, $this->tester->getStatusCode());
        self::assertFileExists($outputPath);
    }

    public function testExportReportsAnUnwritableOutputPath(): void
    {
        $blocker = $this->directory->write('blocker', '');

        $this->tester->execute(['format' => 'css', 'output' => $blocker.'/tokens.css']);

        self::assertSame(Command::FAILURE, $this->tester->getStatusCode());
        self::assertStringContainsString('Could not write export', $this->tester->getDisplay());
    }

    public function testExportSelectsAResolverContextWithInput(): void
    {
        $tester = $this->resolverTester();

        $tester->execute(['format' => 'dtcg', '--input' => ['scheme=dark']]);

        self::assertSame(Command::SUCCESS, $tester->getStatusCode());
        self::assertStringContainsString('"$value": 2', $tester->getDisplay());
    }

    public function testADumperReceivesTheTokensOfTheSelectedInputs(): void
    {
        $dumper = new class implements DumperInterface {
            public ?ResolvedTokens $tokens = null;

            /** @var array<string, mixed> */
            public array $options = [];

            public function dump(ResolvedTokens $tokens, array $options = []): string
            {
                $this->tokens = $tokens;
                $this->options = $options;

                return 'custom';
            }
        };

        $tester = new CommandTester(new ExportDesignTokensCommand(Registries::fromFiles(resolverPath: $this->writeSchemeResolver()), new ServiceLocator(['custom' => static fn (): DumperInterface => $dumper])));
        $tester->execute(['format' => 'custom', '--input' => ['scheme=dark']]);

        self::assertSame('custom', $tester->getDisplay());
        self::assertSame(['scheme' => 'dark'], $dumper->tokens?->getInputs());
        self::assertSame(2, $dumper->tokens?->all()['theme']->getValue());
        self::assertSame([], $dumper->options);
    }

    public function testRejectsAServiceThatIsNotADumper(): void
    {
        $tester = new CommandTester(new ExportDesignTokensCommand($this->tokenRegistry, new ServiceLocator(['custom' => static fn (): object => new \stdClass()])));

        self::assertSame(Command::FAILURE, $tester->execute(['format' => 'custom']));
        self::assertStringContainsString('must implement', $tester->getDisplay());
    }

    public function testCompletesFormats(): void
    {
        $tester = new CommandCompletionTester(self::command($this->tokenRegistry));

        self::assertContains('css', $tester->complete(['']));
        self::assertContains('dtcg', $tester->complete(['']));
    }

    private function resolverTester(): CommandTester
    {
        return new CommandTester(self::command(Registries::fromFiles(resolverPath: $this->writeSchemeResolver())));
    }

    private function writeSchemeResolver(): string
    {
        return $this->directory->write('theme.resolver.json', [
            'version' => '2025.10',
            'modifiers' => [
                'scheme' => [
                    'contexts' => [
                        'light' => [['theme' => ['$type' => 'number', '$value' => 1]]],
                        'dark' => [['theme' => ['$type' => 'number', '$value' => 2]]],
                    ],
                    'default' => 'light',
                ],
            ],
            'resolutionOrder' => [['$ref' => '#/modifiers/scheme']],
        ]);
    }

    private static function command(TokenRegistry $registry): ExportDesignTokensCommand
    {
        $dumpers = new ServiceLocator([
            'dtcg' => static fn (): DumperInterface => new DtcgDumper(),
            'css' => static fn (): DumperInterface => new CssDumper(),
            'javascript' => static fn (): DumperInterface => new JavaScriptDumper(),
        ]);

        return new ExportDesignTokensCommand($registry, $dumpers);
    }
}
