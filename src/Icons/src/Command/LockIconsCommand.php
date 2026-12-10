<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Icons\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\UX\Icons\Exception\IconNotFoundException;
use Symfony\UX\Icons\Icon;
use Symfony\UX\Icons\IconFinderInterface;
use Symfony\UX\Icons\Iconify;
use Symfony\UX\Icons\Registry\LocalSvgIconRegistry;

/**
 * @author Kevin Bond <kevinbond@gmail.com>
 *
 * @internal
 */
#[AsCommand(
    name: 'ux:icons:lock',
    description: 'Scan project and import icon(s) from iconify.design',
)]
final class LockIconsCommand extends Command
{
    public function __construct(
        private Iconify $iconify,
        private LocalSvgIconRegistry $registry,
        private IconFinderInterface $iconFinder,
        private readonly array $iconAliases = [],
        private readonly array $iconSetAliases = [],
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addOption(
                name: 'force',
                mode: InputOption::VALUE_NONE,
                description: 'Force re-import of all found icons'
            )
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $force = $input->getOption('force');
        $count = 0;

        $io->comment('Scanning project for icons...');
        $finderIcons = $this->iconFinder->icons();

        if ($this->iconAliases) {
            $io->comment('Adding icons aliases...');
        }

        // A finder can return any string, while a name becomes a path in the icon directory
        $icons = array_filter([...array_values($this->iconAliases), ...$finderIcons], Icon::isValidName(...));
        $this->prefetch($icons, $force);

        foreach ($icons as $icon) {
            if (2 !== \count($parts = explode(':', $icon))) {
                continue;
            }

            [$prefix, $name] = $parts;
            $prefix = $this->iconSetAliases[$prefix] ?? $prefix;

            if (!$force && $this->registry->has($prefix.':'.$name)) {
                // icon already imported
                continue;
            }

            if (!$this->iconify->hasIconSet($prefix)) {
                // not an icon set? example: "og:twitter"
                if ($io->isVeryVerbose()) {
                    $io->writeln(\sprintf(' <fg=bright-yellow;options=bold>✗</> IconSet Not Found: <fg=bright-white;bg=black>%s:%s</>.', $prefix, $name));
                }
                continue;
            }

            try {
                $iconSvg = $this->iconify->fetchIcon($prefix, $name)->toHtml();
            } catch (IconNotFoundException) {
                // icon not found on iconify
                if ($io->isVerbose()) {
                    $io->writeln(\sprintf(' <fg=bright-red;options=bold>✗</> Icon Not Found: <fg=bright-white;bg=black>%s:%s</>.', $prefix, $name));
                }
                continue;
            }

            $this->registry->add(\sprintf('%s/%s', $prefix, $name), $iconSvg);

            $license = $this->iconify->metadataFor($prefix)['license'];
            ++$count;

            $io->writeln(\sprintf(
                " <fg=bright-green;options=bold>✓</> Imported <fg=bright-white;bg=black>%s:</><fg=bright-magenta;bg=black;options>%s</> (License: <href=%s>%s</>). Render with: <comment>{{ ux_icon('%s') }}</comment>",
                $prefix,
                $name,
                $license['url'] ?? '#',
                $license['title'],
                $icon,
            ));
        }

        $io->success(\sprintf('Imported %d icons.', $count));

        return Command::SUCCESS;
    }

    /**
     * @param list<string> $icons
     */
    private function prefetch(array $icons, bool $force): void
    {
        foreach ($icons as $icon) {
            if (2 !== \count($parts = explode(':', $icon))) {
                continue;
            }

            [$prefix, $name] = $parts;
            $prefix = $this->iconSetAliases[$prefix] ?? $prefix;

            if (!$force && $this->registry->has($prefix.':'.$name)) {
                continue;
            }

            $this->iconify->prefetchIcon($prefix, $name);
        }
    }
}
