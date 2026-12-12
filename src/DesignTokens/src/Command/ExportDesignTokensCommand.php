<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\DesignTokens\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Completion\CompletionInput;
use Symfony\Component\Console\Completion\CompletionSuggestions;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Filesystem\Exception\IOExceptionInterface;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Contracts\Service\ServiceProviderInterface;
use Symfony\UX\DesignTokens\Dumper\ColorScheme;
use Symfony\UX\DesignTokens\Dumper\CssDumper;
use Symfony\UX\DesignTokens\Dumper\DumperInterface;
use Symfony\UX\DesignTokens\Exception\InvalidArgumentException;
use Symfony\UX\DesignTokens\TokenPath;
use Symfony\UX\DesignTokens\TokenRegistryInterface;

/**
 * @author Simon André <smn.andre@gmail.com>
 *
 * @internal
 */
#[AsCommand(
    name: 'ux:design-tokens:export',
    description: 'Export design tokens to a file (DTCG, CSS, JavaScript)',
)]
final class ExportDesignTokensCommand extends Command
{
    /**
     * @param ServiceProviderInterface<mixed> $dumpers keyed by the "format" tag attribute
     */
    public function __construct(
        private readonly TokenRegistryInterface $tokenRegistry,
        private readonly ServiceProviderInterface $dumpers,
        private readonly string $cssPrefix = 'dt',
        private readonly ColorScheme $colorScheme = new ColorScheme(),
        private readonly Filesystem $filesystem = new Filesystem(),
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('format', InputArgument::REQUIRED, \sprintf('Output format (%s)', implode(', ', $this->formats())))
            ->addArgument('output', InputArgument::OPTIONAL, 'Output file path (stdout if omitted)')
            ->addOption('input', null, InputOption::VALUE_REQUIRED | InputOption::VALUE_IS_ARRAY, 'Resolver input as name=value, repeatable')
            ->addOption('css-prefix', null, InputOption::VALUE_REQUIRED, 'Application prefix for CSS variables', $this->cssPrefix)
            ->setHelp(<<<'HELP'
                Export the configured design tokens:

                  <info>php bin/console ux:design-tokens:export dtcg build/tokens.tokens.json</info>
                  <info>php bin/console ux:design-tokens:export css assets/styles/theme.css</info>

                When the Resolver declares the color scheme modifier, the CSS holds
                the light context and, for the dark one, only what changes.

                Select another Resolver context with <info>--input</info>:

                  <info>php bin/console ux:design-tokens:export dtcg build/ocean.tokens.json --input=brand=ocean</info>
                HELP)
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        /** @var string $format */
        $format = $input->getArgument('format');

        if (!$this->dumpers->has($format)) {
            $io->error(\sprintf('Unknown format "%s". Available: %s', $format, implode(', ', $this->formats())));

            return Command::INVALID;
        }

        $dumper = $this->dumpers->get($format);
        if (!$dumper instanceof DumperInterface) {
            $io->error(\sprintf('The service registered for the "%s" export format must implement %s.', $format, DumperInterface::class));

            return Command::FAILURE;
        }

        $cssPrefix = $input->getOption('css-prefix');
        if (!\is_string($cssPrefix)) {
            $io->error('The --css-prefix option must be a string.');

            return Command::INVALID;
        }

        /** @var string|null $outputPath */
        $outputPath = $input->getArgument('output');

        try {
            TokenPath::validateCssPrefix($cssPrefix);
            $inputs = $this->parseInputs($input);

            $result = $this->render($dumper, $cssPrefix, $inputs);
        } catch (\InvalidArgumentException|\LogicException|\RuntimeException|\JsonException $e) {
            $io->error($e->getMessage());

            return Command::FAILURE;
        }

        if (null === $outputPath) {
            $output->write($result);

            return Command::SUCCESS;
        }

        try {
            $this->filesystem->dumpFile($outputPath, $result);
        } catch (IOExceptionInterface $e) {
            $io->error(\sprintf('Could not write export to "%s": %s', $outputPath, $e->getMessage()));

            return Command::FAILURE;
        }

        $io->success(\sprintf('Exported %s to %s', $format, $outputPath));

        return Command::SUCCESS;
    }

    /**
     * @param array<string, string|int|float> $inputs
     */
    private function render(
        DumperInterface $dumper,
        string $cssPrefix,
        array $inputs,
    ): string {
        if (!$dumper instanceof CssDumper) {
            return $dumper->dump($this->tokenRegistry->resolve($inputs));
        }

        $options = [CssDumper::PREFIX => $cssPrefix];
        $contexts = $this->colorScheme->contexts($this->tokenRegistry->getModifiers(), $inputs);
        if (null === $contexts) {
            return $dumper->dump($this->tokenRegistry->resolve($inputs), $options);
        }

        return $dumper->dumpColorSchemes($this->tokenRegistry->resolve($contexts[0]), $this->tokenRegistry->resolve($contexts[1]), $options);
    }

    /** @return array<string, string|int|float> */
    private function parseInputs(InputInterface $input): array
    {
        $raw = $input->getOption('input');
        if (!\is_array($raw)) {
            throw new InvalidArgumentException('The --input option must be a list of name=value pairs.');
        }

        $inputs = [];
        foreach ($raw as $pair) {
            if (!\is_string($pair) || !str_contains($pair, '=')) {
                throw new InvalidArgumentException(\sprintf('The --input option expects "name=value", got "%s".', \is_string($pair) ? $pair : get_debug_type($pair)));
            }
            [$name, $value] = explode('=', $pair, 2);
            if ('' === $name) {
                throw new InvalidArgumentException(\sprintf('The --input option expects a non-empty name, got "%s".', $pair));
            }
            $inputs[$name] = $value;
        }

        return $inputs;
    }

    public function complete(CompletionInput $input, CompletionSuggestions $suggestions): void
    {
        if ($input->mustSuggestArgumentValuesFor('format')) {
            $suggestions->suggestValues($this->formats());
        }
        if ($input->mustSuggestOptionValuesFor('input')) {
            $pairs = [];
            foreach ($this->tokenRegistry->getPermutations() as $permutation) {
                foreach ($permutation as $name => $context) {
                    $pairs[$name.'='.$context] = true;
                }
            }
            $suggestions->suggestValues(array_keys($pairs));
        }
    }

    /** @return list<string> */
    private function formats(): array
    {
        return array_map(strval(...), array_keys($this->dumpers->getProvidedServices()));
    }
}
