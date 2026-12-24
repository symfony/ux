<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Toolkit\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Formatter\OutputFormatter;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Filesystem\Path;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;
use Symfony\UX\Toolkit\File;
use Symfony\UX\Toolkit\Installer\DiffHighlighter;
use Symfony\UX\Toolkit\Installer\InstallationDirectories;
use Symfony\UX\Toolkit\Installer\Installer;
use Symfony\UX\Toolkit\Kit\Kit;
use Symfony\UX\Toolkit\Recipe\Recipe;
use Symfony\UX\Toolkit\Registry\LocalRegistry;
use Symfony\UX\Toolkit\Registry\RegistryFactory;

/**
 * @author Jean-François Lépine
 * @author Hugo Alliaume <hugo@alliau.me>
 *
 * @internal
 */
#[AsCommand(
    name: 'ux:install',
    description: 'Install a new UX Toolkit recipe in your project',
)]
class InstallCommand extends Command
{
    private SymfonyStyle $io;

    public function __construct(
        private readonly RegistryFactory $registryFactory,
        private readonly Filesystem $filesystem,
        private readonly InstallationDirectories $directories = new InstallationDirectories(),
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('recipe', InputArgument::OPTIONAL, 'The recipe name (ex: "button")')
            ->addOption('kit', 'k', InputOption::VALUE_OPTIONAL, 'The kit name (ex: "shadcn", or "github.com/user/my-ux-toolkit-kit")')
            ->addOption(
                'destination',
                'd',
                InputOption::VALUE_OPTIONAL,
                'The destination directory',
                getcwd(),
            )
            ->addOption('force', 'f', InputOption::VALUE_NONE, 'Force the recipe installation, even if the files already exists')
            ->setHelp(
                <<<EOF
                    The <info>%command.name%</info> command will install a new UX Recipe in your project.

                    To install a recipe, use:

                    <info>php %command.full_name% button</info>

                    To install a recipe from a specific Kit (either official or external), use the <info>--kit</info> option:

                    <info>php %command.full_name% button --kit=shadcn</info>
                    <info>php %command.full_name% button --kit=https://github.com/user/my-kit</info>
                    <info>php %command.full_name% button --kit=https://github.com/user/my-kit:branch</info>
                    EOF
            );
    }

    protected function initialize(InputInterface $input, OutputInterface $output): void
    {
        $this->io = new SymfonyStyle($input, $output);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $kitName = $input->getOption('kit');
        $recipeName = $input->getArgument('recipe');

        // If the kit name is not explicitly provided, we need to suggest one
        if (null === $kitName) {
            /** @var list<Kit> $kits */
            $kits = [];
            foreach (LocalRegistry::getAvailableKitsName() as $availableKitName) {
                $kits[] = $this->registryFactory->getForKit($availableKitName)->getKit($availableKitName);
            }

            /** @var list<Kit> $availableKits */
            $availableKits = [];
            if (null === $recipeName) {
                $availableKits = $kits;
            } else {
                // Recipe names are stored in lower-case, so we match them case-insensitively
                // (e.g. "Alert" resolves to the "alert" recipe) and keep the canonical name.
                foreach ($kits as $kit) {
                    if (null !== $recipe = $this->findRecipeIgnoringCase($kit, $recipeName)) {
                        $availableKits[] = $kit;
                        $recipeName = $recipe->name;
                    }
                }
            }
            // If more than one kit is available, we ask the user which one to use
            if (($availableKitsCount = \count($availableKits)) > 1) {
                $kitName = $io->choice(null === $recipeName ? 'Which Kit do you want to use?' : \sprintf('The recipe "%s" exists in multiple Kits. Which one do you want to use?', OutputFormatter::escape($recipeName)), array_map(static fn (Kit $kit) => OutputFormatter::escape($kit->manifest->name), $availableKits));

                foreach ($availableKits as $availableKit) {
                    if (OutputFormatter::escape($availableKit->manifest->name) === $kitName) {
                        $kit = $availableKit;
                        break;
                    }
                }
            } elseif (1 === $availableKitsCount) {
                $kit = $availableKits[0];
            } else {
                if (null === $recipeName) {
                    $io->error('It seems that no official kits are available and it should not happens. Please open an issue on https://github.com/symfony/ux to report this.');

                    return Command::FAILURE;
                }

                // Suggest close recipes found across all official kits.
                $alternativeRecipes = [];
                foreach ($kits as $kit) {
                    foreach ($this->getAlternativeRecipes($kit, $recipeName) as $alternativeRecipe) {
                        $alternativeRecipes[$alternativeRecipe->name] = $alternativeRecipe;
                    }
                }
                ksort($alternativeRecipes);

                $message = \sprintf('The recipe "%s" does not exist in any official kit.', $recipeName);
                if ([] !== $alternativeRecipes) {
                    $io->warning(\sprintf('%s'."\n".'Possible alternatives: "%s". You can install one of them with: %s <recipe>', $message, implode('", "', array_keys($alternativeRecipes)), $this->getName()));
                } else {
                    $io->error($message);
                }

                return Command::FAILURE;
            }
        } else {
            $registry = $this->registryFactory->getForKit($kitName);
            $kit = $registry->getKit($kitName);
        }

        if (null === $recipeName) {
            // Ask for the recipe name if not provided
            $recipes = [];
            foreach ($kit->getRecipes() as $recipe) {
                $recipes[OutputFormatter::escape($recipe->name)] = $recipe;
            }
            $recipe = $recipes[$io->choice('Which recipe do you want to install?', array_map(static fn (Recipe $recipe) => OutputFormatter::escape($recipe->manifest->name), $recipes))];
        } elseif (null === $recipe = $this->findRecipeIgnoringCase($kit, $recipeName)) {
            // Suggest alternatives if recipe does not exist
            $message = \sprintf('The recipe "%s" does not exist.', $recipeName);

            $alternativeRecipes = $this->getAlternativeRecipes($kit, $recipeName);
            $alternativeRecipesCount = \count($alternativeRecipes);

            if (1 === $alternativeRecipesCount && $input->isInteractive()) {
                $io->warning($message);
                if ($io->confirm(\sprintf('Do you want to install the recipe "%s" instead?', OutputFormatter::escape($alternativeRecipes[0]->name)))) {
                    $recipe = $alternativeRecipes[0];
                } else {
                    return Command::FAILURE;
                }
            } elseif ($alternativeRecipesCount > 0) {
                $io->warning(\sprintf('%s'."\n".'Possible alternatives: "%s"', $message, implode('", "', array_map(static fn (Recipe $r) => $r->name, $alternativeRecipes))));

                return Command::FAILURE;
            } else {
                $io->error($message);

                return Command::FAILURE;
            }
        }

        $io->writeln(\sprintf('Installing recipe "<info>%s</>" from the <info>%s</> kit...', OutputFormatter::escape($recipe->name), OutputFormatter::escape($kit->manifest->name)));

        $installer = new Installer($this->filesystem, function (string $question, string $existingFile, string $newContents) use ($input): bool {
            if ($input->isInteractive()) {
                $this->displayDiff($existingFile, $newContents);
            }

            return $this->io->confirm(OutputFormatter::escape($question), $input->isInteractive());
        }, $this->directories);
        $installationReport = $installer->installRecipe($kit, $recipe, $destinationPath = $input->getOption('destination'), $input->getOption('force'));

        if ([] === $installationReport->newFiles) {
            $this->io->warning('The recipe has not been installed.');

            return Command::SUCCESS;
        }

        $this->io->success('The recipe has been installed.');

        $this->io->section('Installed files');
        $this->io->listing(array_map(static fn (File $file) => OutputFormatter::escape(Path::join($destinationPath, $file->destinationRelativePathName)), $installationReport->newFiles));

        if ([] !== $installationReport->suggestedPhpPackages || [] !== $installationReport->suggestedNpmPackages || [] !== $installationReport->suggestedImportmapPackages) {
            $this->io->section('Next steps');
        }

        $stepIndex = 0;
        if ([] !== $installationReport->suggestedPhpPackages) {
            $this->io->writeln(++$stepIndex.'. Install suggested PHP package(s) with the command:');
            $this->io->newLine();
            $this->io->writeln(\sprintf(' $ <info>composer require %s</>', $this->formatPackages($installationReport->suggestedPhpPackages)));
            $this->io->newLine();
        }

        if ([] !== $installationReport->suggestedNpmPackages && [] !== $installationReport->suggestedImportmapPackages) {
            $this->io->writeln(++$stepIndex.'. Install suggested front-end packages with one of the following commands:');
            $this->io->newLine();
            $this->io->writeln(' # with npm/pnpm/yarn');
            $this->io->writeln(\sprintf(' $ <info>npm install --save %s</>', $this->formatPackages($installationReport->suggestedNpmPackages)));
            $this->io->newLine();
            $this->io->writeln(' # or with Importmap');
            $this->io->writeln(\sprintf(' $ <info>php bin/console importmap:require %s</>', $this->formatPackages($installationReport->suggestedImportmapPackages)));
            $this->io->newLine();
        } elseif ([] !== $installationReport->suggestedNpmPackages) {
            $this->io->writeln(++$stepIndex.'. Install suggested front-end package(s) with the command:');
            $this->io->newLine();
            $this->io->writeln(\sprintf(' $ <info>npm install --save %s</>', $this->formatPackages($installationReport->suggestedNpmPackages)));
            $this->io->newLine();
        } elseif ([] !== $installationReport->suggestedImportmapPackages) {
            $this->io->writeln(++$stepIndex.'. Install suggested front-end package(s) with the command:');
            $this->io->newLine();
            $this->io->writeln(\sprintf(' $ <info>php bin/console importmap:require %s</>', $this->formatPackages($installationReport->suggestedImportmapPackages)));
            $this->io->newLine();
        }

        return Command::SUCCESS;
    }

    /**
     * Recipe names are stored in lower-case, so we resolve them case-insensitively
     * (e.g. "Alert" resolves to the "alert" recipe).
     */
    private function findRecipeIgnoringCase(Kit $kit, string $recipeName): ?Recipe
    {
        foreach ($kit->getRecipes() as $recipe) {
            if (0 === strcasecmp($recipe->name, $recipeName)) {
                return $recipe;
            }
        }

        return null;
    }

    /**
     * @return list<Recipe>
     */
    private function getAlternativeRecipes(Kit $kit, string $recipeName): array
    {
        $alternativeRecipes = [];

        foreach ($kit->getRecipes() as $recipe) {
            $lev = levenshtein($recipeName, $recipe->name, 2, 5, 10);
            if ($lev <= 8 || str_contains($recipe->name, $recipeName)) {
                $alternativeRecipes[] = $recipe;
            }
        }

        usort($alternativeRecipes, static fn (Recipe $recipeA, Recipe $recipeB) => strcmp($recipeA->name, $recipeB->name));

        return $alternativeRecipes;
    }

    private function displayDiff(string $existingFile, string $newContents): void
    {
        if (null === $git = new ExecutableFinder()->find('git')) {
            return;
        }

        $tmpDir = \sprintf('%s/ux_toolkit_%s', sys_get_temp_dir(), bin2hex(random_bytes(16)));
        $newFile = $tmpDir.'/new';
        try {
            $this->filesystem->mkdir($tmpDir, 0o700);
            $this->filesystem->dumpFile($newFile, $newContents);

            // The repository around the files could configure Git to run commands.
            // GIT_DIR keeps Git out of any repository, since no other user can create ".git" in a private directory.
            // Its parent must be a directory, or Git fails when the user's configuration has an "includeIf" on "gitdir".
            $process = new Process([$git, 'diff', '--no-index', '--no-ext-diff', '--color=never', '--', $existingFile, $newFile], null, ['GIT_DIR' => $tmpDir.'/.git']);
            $process->run();
        } finally {
            $this->filesystem->remove($tmpDir);
        }

        // "git diff --no-index" exits with 1 when the files differ, and above 1 on error
        if (1 !== $process->getExitCode()) {
            return;
        }

        $this->io->writeln(new DiffHighlighter()->highlight($process->getOutput()));
    }

    /**
     * @param array<\Stringable> $packages
     */
    private function formatPackages(array $packages): string
    {
        $arguments = array_map(static function (\Stringable $package): string {
            $argument = (string) $package;

            return 1 === preg_match('/^[A-Za-z0-9_.:@\/^~=+-]+$/D', $argument) ? $argument : escapeshellarg($argument);
        }, $packages);

        return OutputFormatter::escape(implode(' ', $arguments));
    }
}
