<?php

declare(strict_types=1);

/*
 * This file is part of the Thelia package.
 * http://www.thelia.net
 *
 * (c) OpenStudio <info@thelia.net>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Option\Command;

use Option\Service\File\OptionFilePurger;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'option:files:purge', description: 'Removes the files sent for an option that no cart and no order holds')]
final class PurgeOptionFilesCommand extends Command
{
    public function __construct(
        private readonly OptionFilePurger $purger,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addOption('hours', null, InputOption::VALUE_REQUIRED, 'Age from which a file is removed, in hours', (string) OptionFilePurger::DEFAULT_HOURS)
            ->addOption('unused-hours', null, InputOption::VALUE_REQUIRED, 'The same for a file never put in a cart', (string) OptionFilePurger::DEFAULT_UNUSED_HOURS)
            ->addOption('dry-run', null, InputOption::VALUE_NONE, 'Counts the files without removing them');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $hours = self::hoursOf($input, 'hours');
        $unusedHours = self::hoursOf($input, 'unused-hours');

        if (false === $hours || false === $unusedHours) {
            $io->error('--hours and --unused-hours take a whole number, 1 at least.');

            return Command::INVALID;
        }

        $dryRun = (bool) $input->getOption('dry-run');
        $purged = $this->purger->purge($hours, $dryRun, $unusedHours);

        $io->success(\sprintf($dryRun ? '%d file(s) would be removed.' : '%d file(s) removed.', $purged));

        return Command::SUCCESS;
    }

    private static function hoursOf(InputInterface $input, string $option): int|false
    {
        return filter_var($input->getOption($option), \FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    }
}
