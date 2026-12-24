<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Toolkit\Tests\Command;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\DependencyInjection\ServiceLocator;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Filesystem\Path;
use Symfony\Component\Process\Process;
use Symfony\UX\Toolkit\Command\InstallCommand;
use Symfony\UX\Toolkit\Installer\InstallationDirectories;
use Symfony\UX\Toolkit\Kit\Kit;
use Symfony\UX\Toolkit\Registry\RegistryFactory;
use Symfony\UX\Toolkit\Registry\RegistryInterface;
use Symfony\UX\Toolkit\Registry\Type;
use Symfony\UX\Toolkit\Tests\TestHelperTrait;
use Zenstruck\Console\Test\InteractsWithConsole;

class InstallCommandTest extends KernelTestCase
{
    use InteractsWithConsole;
    use TestHelperTrait;

    private Filesystem $filesystem;
    private string $tmpDir;

    protected function setUp(): void
    {
        parent::setUp();

        $this->bootKernel();
        $this->filesystem = self::getContainer()->get('filesystem');
        $this->tmpDir = $this->filesystem->tempnam(sys_get_temp_dir(), 'ux_toolkit_test_');
        $this->filesystem->remove($this->tmpDir);
        $this->filesystem->mkdir($this->tmpDir);
    }

    public function testShouldAbleToInstallComponentTableAndItsDependencies(): void
    {
        $expectedFiles = [
            'table/templates/components/Table.html.twig' => Path::normalize($this->tmpDir.'/templates/components/Table.html.twig'),
            'table/templates/components/Table/Body.html.twig' => Path::normalize($this->tmpDir.'/templates/components/Table/Body.html.twig'),
            'table/templates/components/Table/Caption.html.twig' => Path::normalize($this->tmpDir.'/templates/components/Table/Caption.html.twig'),
            'table/templates/components/Table/Cell.html.twig' => Path::normalize($this->tmpDir.'/templates/components/Table/Cell.html.twig'),
            'table/templates/components/Table/Footer.html.twig' => Path::normalize($this->tmpDir.'/templates/components/Table/Footer.html.twig'),
            'table/templates/components/Table/Head.html.twig' => Path::normalize($this->tmpDir.'/templates/components/Table/Head.html.twig'),
            'table/templates/components/Table/Header.html.twig' => Path::normalize($this->tmpDir.'/templates/components/Table/Header.html.twig'),
            'table/templates/components/Table/Row.html.twig' => Path::normalize($this->tmpDir.'/templates/components/Table/Row.html.twig'),
        ];

        foreach ($expectedFiles as $expectedFile) {
            $this->assertFileDoesNotExist($expectedFile);
        }

        $testCommand = $this->consoleCommand(\sprintf('ux:install table --destination="%s"', str_replace('\\', '\\\\', $this->tmpDir)))
            ->execute()
            ->assertSuccessful()
            ->assertOutputContains('Installing recipe "table" from the Shadcn UI kit...')
            ->assertOutputContains('[OK] The recipe has been installed.')
        ;

        // Files should be created
        foreach ($expectedFiles as $fileName => $expectedFile) {
            $testCommand->assertOutputContains($expectedFile);
            $this->assertFileExists($expectedFile);
            $this->assertEquals(file_get_contents(__DIR__.'/../../kits/shadcn/'.$fileName), file_get_contents($expectedFile));
        }
    }

    /**
     * A recipe is free to copy its files to a directory that is not named after the source one,
     * so the report must name where each file landed, not where it came from.
     */
    public function testShouldReportWhereTheInstalledFilesLanded(): void
    {
        $kit = self::getContainer()->get('ux_toolkit.kit.kit_factory')->createKitFromAbsolutePath(self::getFixtureKitPath('with-renamed-copy-files'));

        $tester = new CommandTester($this->createInstallCommand($kit));
        $tester->execute(['recipe' => 'notice', '--kit' => 'with-renamed-copy-files', '--destination' => $this->tmpDir], ['interactive' => false]);

        $tester->assertCommandIsSuccessful();
        $this->assertFileExists($this->tmpDir.'/templates/components/Notice.html.twig');

        $display = $tester->getDisplay();
        $this->assertStringContainsString(Path::normalize($this->tmpDir.'/templates/components/Notice.html.twig'), $display);
        $this->assertStringNotContainsString(Path::normalize($this->tmpDir.'/ui/Notice.html.twig'), $display);
    }

    public function testShouldInstallInTheConfiguredDirectories(): void
    {
        $kit = self::getContainer()->get('ux_toolkit.kit.kit_factory')->createKitFromAbsolutePath(self::getLocalKitPath('shadcn'));
        $input = ['recipe' => 'alert-dialog', '--kit' => 'shadcn', '--destination' => $this->tmpDir];

        $directories = new InstallationDirectories('templates/components', 'ui', 'assets/controllers', 'ui');
        $tester = new CommandTester($this->createInstallCommand($kit, $directories));
        $tester->execute($input, ['interactive' => false]);

        $tester->assertCommandIsSuccessful();
        $display = $tester->getDisplay();
        $this->assertStringContainsString(Path::normalize($this->tmpDir.'/templates/components/ui/AlertDialog.html.twig'), $display);
        $this->assertStringContainsString(Path::normalize($this->tmpDir.'/assets/controllers/ui/alert_dialog_controller.js'), $display);
        $installedAction = $this->filesystem->readFile($this->tmpDir.'/templates/components/ui/AlertDialog/Action.html.twig');
        $this->assertStringContainsString('<twig:ui:Button', $installedAction);
    }

    public function testShouldShowTheDiffWithTheRewrittenFileBeforeAskingToOverwriteIt(): void
    {
        $kit = self::getContainer()->get('ux_toolkit.kit.kit_factory')->createKitFromAbsolutePath(self::getLocalKitPath('shadcn'));
        $input = ['recipe' => 'alert-dialog', '--kit' => 'shadcn', '--destination' => $this->tmpDir];
        $installedFile = $this->tmpDir.'/templates/components/ui/AlertDialog/Action.html.twig';

        $directories = new InstallationDirectories('templates/components', 'ui', 'assets/controllers', 'ui');
        $tester = new CommandTester($this->createInstallCommand($kit, $directories));
        $tester->execute($input, ['interactive' => false]);
        $localContent = str_replace('twig:ui:Button', 'twig:Button', $this->filesystem->readFile($installedFile));
        $this->filesystem->dumpFile($installedFile, $localContent);

        $tester->setInputs(['no']);
        $tester->execute($input, ['interactive' => true]);

        $tester->assertCommandIsSuccessful();
        $display = $tester->getDisplay();
        $this->assertMatchesRegularExpression('/^-<twig:Button /m', $display);
        $this->assertMatchesRegularExpression('/^\+<twig:ui:Button /m', $display);
        $this->assertStringContainsString('already exists. Do you want to overwrite it?', $display);
        $this->assertStringEqualsFile($installedFile, $localContent);
    }

    public function testShouldSuggestFrontendInstallationCommands(): void
    {
        $destination = sys_get_temp_dir().\DIRECTORY_SEPARATOR.uniqid();
        mkdir($destination);

        $this->bootKernel();
        $this->consoleCommand('ux:install button --kit=flowbite-4 --destination='.$destination)
            ->execute()
            ->assertSuccessful()
            ->assertOutputContains('npm install --save flowbite@^4')
            ->assertOutputContains('php bin/console importmap:require flowbite@^4 flowbite/dist/flowbite.min.css@^4')
        ;
    }

    public function testShouldSuggestBootstrapDependencies(): void
    {
        $this->consoleCommand(\sprintf('ux:install button --kit=bootstrap --destination="%s"', str_replace('\\', '\\\\', $this->tmpDir)))
            ->execute()
            ->assertSuccessful()
            ->assertOutputContains('npm install --save bootstrap@^5.3.9')
            ->assertOutputContains('php bin/console importmap:require bootstrap bootstrap/dist/css/bootstrap.min.css')
        ;
    }

    public function testShouldFailAndSuggestAlternativeRecipesWhenKitIsExplicit(): void
    {
        $destination = sys_get_temp_dir().\DIRECTORY_SEPARATOR.uniqid();
        mkdir($destination);

        $this->bootKernel();
        $this->consoleCommand('ux:install a --kit=shadcn --destination='.$destination)
            ->execute()
            ->assertFaulty()
            ->assertOutputContains('[WARNING] The recipe "a" does not exist')
            ->assertOutputContains('Possible alternatives: "accordion", "alert", "alert-dialog"')
        ;
    }

    public function testShouldResolveRecipeNameCaseInsensitively(): void
    {
        $destination = sys_get_temp_dir().\DIRECTORY_SEPARATOR.uniqid();
        mkdir($destination);

        $this->bootKernel();
        $this->consoleCommand('ux:install Alert --destination='.$destination)
            ->addInput('Shadcn UI')
            ->execute()
            ->assertSuccessful()
            ->assertOutputContains('The recipe "alert" exists in multiple Kits. Which one do you want to use?')
            ->assertOutputContains('Installing recipe "alert" from the Shadcn UI kit...')
            ->assertOutputContains('[OK] The recipe has been installed.')
        ;
    }

    public function testShouldResolveRecipeNameCaseInsensitivelyWithExplicitKit(): void
    {
        $destination = sys_get_temp_dir().\DIRECTORY_SEPARATOR.uniqid();
        mkdir($destination);

        $this->bootKernel();
        $this->consoleCommand('ux:install Alert --kit=shadcn --destination='.$destination)
            ->execute()
            ->assertSuccessful()
            ->assertOutputContains('Installing recipe "alert" from the Shadcn UI kit...')
            ->assertOutputContains('[OK] The recipe has been installed.')
            ->assertOutputNotContains('does not exist')
        ;
    }

    public function testShouldFailWhenComponentDoesNotExist(): void
    {
        $destination = sys_get_temp_dir().\DIRECTORY_SEPARATOR.uniqid();
        mkdir($destination);

        $this->bootKernel();
        $this->consoleCommand('ux:install unknown --destination='.$destination)
            ->execute()
            ->assertFaulty()
            ->assertOutputContains('The recipe "unknown" does not exist');
    }

    public function testShouldSuggestAlternativesFromAllKitsWhenRecipeDoesNotExist(): void
    {
        $destination = sys_get_temp_dir().\DIRECTORY_SEPARATOR.uniqid();
        mkdir($destination);

        $this->bootKernel();
        $this->consoleCommand('ux:install but --destination='.$destination)
            ->execute()
            ->assertFaulty()
            ->assertOutputContains('The recipe "but" does not exist in any official kit')
            ->assertOutputContains('Possible alternatives:')
            ->assertOutputContains('button')
        ;
    }

    public function testShouldWarnWhenComponentFileAlreadyExistsInNonInteractiveMode(): void
    {
        $destination = sys_get_temp_dir().\DIRECTORY_SEPARATOR.uniqid();
        mkdir($destination);

        $this->bootKernel();
        $this->consoleCommand(\sprintf('ux:install badge --destination="%s"', str_replace('\\', '\\\\', $destination)))
            ->execute()
            ->assertSuccessful();
        $this->filesystem->dumpFile($destination.'/templates/components/Badge.html.twig', "Local changes\n");

        $this->consoleCommand(\sprintf('ux:install badge --destination="%s"', str_replace('\\', '\\\\', $destination)))
            ->execute()
            ->assertFaulty()
            ->assertOutputContains('[WARNING] The recipe has not been installed.')
            ->assertOutputNotContains('Local changes')
        ;
    }

    public function testShouldShowDiffBeforeAskingToOverwriteFile(): void
    {
        $installedFile = $this->tmpDir.'/templates/components/Button.html.twig';
        $command = \sprintf('ux:install button --kit=shadcn --destination="%s"', str_replace('\\', '\\\\', $this->tmpDir));
        $this->consoleCommand($command)->execute()->assertSuccessful();
        $localContent = str_replace("variant = 'default',", "variant = '<info>outline</info>',", $this->filesystem->readFile($installedFile));
        $this->filesystem->dumpFile($installedFile, $localContent);

        $result = $this->consoleCommand($command)->addInput('no')->execute();

        $result
            ->assertSuccessful()
            ->assertOutputContains(\PHP_EOL."-    variant = '<info>outline</info>',".\PHP_EOL)
            ->assertOutputContains(\PHP_EOL."+    variant = 'default',".\PHP_EOL)
            ->assertOutputNotContains('diff --git')
            ->assertOutputContains('already exists. Do you want to overwrite it?')
        ;
        $this->assertStringEqualsFile($installedFile, $localContent);
    }

    public function testShouldShowColoredDiffWhenOutputIsDecorated(): void
    {
        $installedFile = $this->tmpDir.'/templates/components/Button.html.twig';
        $command = \sprintf('ux:install button --kit=shadcn --destination="%s"', str_replace('\\', '\\\\', $this->tmpDir));
        $this->consoleCommand($command)->execute()->assertSuccessful();
        $localContent = str_replace("variant = 'default',", "variant = 'outline',", $this->filesystem->readFile($installedFile));
        $this->filesystem->dumpFile($installedFile, $localContent);

        $result = $this->consoleCommand($command.' --ansi')->addInput('no')->execute();

        $this->assertStringContainsString("\e[31;7moutline\e[39;27m", $result->output());
    }

    public function testShouldNotColorDiffWhenOutputIsNotDecorated(): void
    {
        $installedFile = $this->tmpDir.'/templates/components/Button.html.twig';
        $command = \sprintf('ux:install button --kit=shadcn --destination="%s"', str_replace('\\', '\\\\', $this->tmpDir));
        $this->consoleCommand($command)->execute()->assertSuccessful();
        $localContent = str_replace("variant = 'default',", "variant = 'outline',", $this->filesystem->readFile($installedFile));
        $this->filesystem->dumpFile($installedFile, $localContent);

        $_ENV['GIT_CONFIG_COUNT'] = '1';
        $_ENV['GIT_CONFIG_KEY_0'] = 'color.ui';
        $_ENV['GIT_CONFIG_VALUE_0'] = 'always';
        try {
            $result = $this->consoleCommand($command)->addInput('no')->execute();
        } finally {
            unset($_ENV['GIT_CONFIG_COUNT'], $_ENV['GIT_CONFIG_KEY_0'], $_ENV['GIT_CONFIG_VALUE_0']);
        }

        $result->assertOutputContains(\PHP_EOL."-    variant = 'outline',".\PHP_EOL);
        $this->assertStringNotContainsString("\e[", $result->output());
    }

    public function testShouldNotUseTheGitConfigurationOfTheProjectToShowTheDiff(): void
    {
        new Process(['git', 'init', '--quiet'], $this->tmpDir)->mustRun();
        $this->filesystem->appendToFile($this->tmpDir.'/.git/config', "[filter \"project\"]\n\tclean = \"echo ran > filter-ran.txt; cat\"\n");
        $this->filesystem->dumpFile($this->tmpDir.'/.git/info/attributes', "* filter=project\n");

        $installedFile = $this->tmpDir.'/templates/components/Button.html.twig';
        $command = \sprintf('ux:install button --kit=shadcn --destination="%s"', str_replace('\\', '\\\\', $this->tmpDir));
        $this->consoleCommand($command)->execute()->assertSuccessful();
        $localContent = str_replace("variant = 'default',", "variant = 'outline',", $this->filesystem->readFile($installedFile));
        $this->filesystem->dumpFile($installedFile, $localContent);

        $cwd = getcwd();
        chdir($this->tmpDir);
        try {
            $result = $this->consoleCommand($command)->addInput('no')->execute();
        } finally {
            chdir($cwd);
        }

        $result
            ->assertSuccessful()
            ->assertOutputContains(\PHP_EOL."-    variant = 'outline',".\PHP_EOL)
            ->assertOutputContains(\PHP_EOL."+    variant = 'default',".\PHP_EOL)
        ;
        $this->assertFileDoesNotExist($this->tmpDir.'/filter-ran.txt');
    }

    public function testShouldShowTheDiffWhenTheGlobalGitConfigurationHasAConditionalInclude(): void
    {
        $gitConfig = $this->tmpDir.'/gitconfig';
        $this->filesystem->dumpFile($gitConfig, "[includeIf \"gitdir:~/work/\"]\n\tpath = work.gitconfig\n");
        $installedFile = $this->tmpDir.'/templates/components/Button.html.twig';
        $command = \sprintf('ux:install button --kit=shadcn --destination="%s"', str_replace('\\', '\\\\', $this->tmpDir));
        $this->consoleCommand($command)->execute()->assertSuccessful();
        $localContent = str_replace("variant = 'default',", "variant = 'outline',", $this->filesystem->readFile($installedFile));
        $this->filesystem->dumpFile($installedFile, $localContent);

        $_ENV['GIT_CONFIG_GLOBAL'] = $gitConfig;
        try {
            $result = $this->consoleCommand($command)->addInput('no')->execute();
        } finally {
            unset($_ENV['GIT_CONFIG_GLOBAL']);
        }

        $result
            ->assertSuccessful()
            ->assertOutputContains(\PHP_EOL."-    variant = 'outline',".\PHP_EOL)
            ->assertOutputContains(\PHP_EOL."+    variant = 'default',".\PHP_EOL)
        ;
    }

    public function testShouldAskWithoutDiffWhenGitIsNotAvailable(): void
    {
        $command = \sprintf('ux:install button --kit=shadcn --destination="%s"', str_replace('\\', '\\\\', $this->tmpDir));
        $this->consoleCommand($command)->execute()->assertSuccessful();
        $this->filesystem->dumpFile($this->tmpDir.'/templates/components/Button.html.twig', "Local changes\n");

        $path = getenv('PATH');
        putenv('PATH='.$this->tmpDir);
        try {
            $result = $this->consoleCommand($command)->addInput('no')->execute();
        } finally {
            putenv('PATH='.$path);
        }

        $result
            ->assertSuccessful()
            ->assertOutputContains('already exists. Do you want to overwrite it?')
            ->assertOutputNotContains('Local changes')
        ;
    }

    public function testShouldNotAskToOverwriteIdenticalFile(): void
    {
        $command = \sprintf('ux:install button --kit=shadcn --destination="%s"', str_replace('\\', '\\\\', $this->tmpDir));
        $this->consoleCommand($command)->execute()->assertSuccessful();

        $result = $this->consoleCommand($command)->addInput('no')->execute();

        $result
            ->assertSuccessful()
            ->assertOutputNotContains('already exists')
            ->assertOutputContains('[OK] The recipe has been installed.')
        ;
    }

    public function testShouldPrintTheNamesOfTheRecipesLiterally(): void
    {
        $kit = $this->createKit('notice', '<comment>Notice</comment>', ['ui/' => 'templates/components/'], ['ui/Notice.html.twig' => "<div>Notice</div>\n"]);

        $tester = new CommandTester($this->createInstallCommand($kit));
        $tester->setInputs(['notice']);
        $tester->execute(['--kit' => 'kit', '--destination' => $this->tmpDir.'/project']);

        $tester->assertCommandIsSuccessful();
        $this->assertStringContainsString('[notice] <comment>Notice</comment>', $tester->getDisplay());
        $this->assertFileExists($this->tmpDir.'/project/templates/components/Notice.html.twig');
    }

    public function testShouldPrintThePathsOfAKitLiterally(): void
    {
        if ('\\' === \DIRECTORY_SEPARATOR) {
            $this->markTestSkipped('Windows does not allow "<" and ">" in file names.');
        }

        $kit = $this->createKit('<info>notice', 'Notice', ['ui/' => 'templates/<comment>ui/'], ['ui/Notice.html.twig' => "<div>Notice</div>\n"]);
        $installedFile = $this->tmpDir.'/project/templates/<comment>ui/Notice.html.twig';
        $input = ['recipe' => '<info>notice', '--kit' => 'kit', '--destination' => $this->tmpDir.'/project'];

        $tester = new CommandTester($this->createInstallCommand($kit));
        $tester->execute($input, ['interactive' => false]);

        $tester->assertCommandIsSuccessful();
        $this->assertStringContainsString('Installing recipe "<info>notice" from the kit kit...', $tester->getDisplay());
        $this->assertStringContainsString(' * '.$installedFile, $tester->getDisplay());

        $this->filesystem->dumpFile($installedFile, "<div>Local</div>\n");
        $tester->setInputs(['no']);
        $tester->execute($input);

        $tester->assertCommandIsSuccessful();
        $this->assertStringContainsString(\sprintf('File "%s" already exists. Do you want to overwrite it?', $installedFile), preg_replace('/\s*\n\s*/', ' ', $tester->getDisplay()));
    }

    private function createInstallCommand(Kit $kit, InstallationDirectories $directories = new InstallationDirectories()): InstallCommand
    {
        $registry = new class($kit) implements RegistryInterface {
            public function __construct(private readonly Kit $kit)
            {
            }

            public static function supports(string $kitName): bool
            {
                return true;
            }

            public function getKit(string $kitName): Kit
            {
                return $this->kit;
            }
        };

        $command = new InstallCommand(
            new RegistryFactory(new ServiceLocator([Type::Local->value => static fn () => $registry])),
            self::getContainer()->get('filesystem'),
            $directories,
        );
        $command->setName('ux:install');

        return $command;
    }

    /**
     * @param array<string, string> $copyFiles
     * @param array<string, string> $files     path in the recipe => contents
     */
    private function createKit(string $recipeDirectory, string $recipeName, array $copyFiles, array $files): Kit
    {
        $kitPath = $this->tmpDir.'/kit';
        $this->filesystem->dumpFile($kitPath.'/manifest.json', json_encode(['name' => 'kit', 'description' => 'Kit', 'license' => 'MIT', 'homepage' => 'https://ux.symfony.com/'], \JSON_THROW_ON_ERROR));
        $this->filesystem->dumpFile($kitPath.'/'.$recipeDirectory.'/manifest.json', json_encode(['type' => 'component', 'name' => $recipeName, 'copy-files' => $copyFiles], \JSON_THROW_ON_ERROR));
        foreach ($files as $path => $contents) {
            $this->filesystem->dumpFile($kitPath.'/'.$recipeDirectory.'/'.$path, $contents);
        }

        return self::getContainer()->get('ux_toolkit.kit.kit_factory')->createKitFromAbsolutePath($kitPath);
    }
}
