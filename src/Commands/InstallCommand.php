<?php

declare(strict_types=1);

namespace FilamentDga\Commands;

use Filament\Support\Commands\Concerns\CanOpenUrlInBrowser;
use Illuminate\Console\Command;
use Illuminate\Support\Env;
use Symfony\Component\Console\Output\OutputInterface;

class InstallCommand extends Command
{
    use CanOpenUrlInBrowser;

    private const REPOSITORY = 'https://github.com/JoDeveloper/filament-dga-components';

    protected $signature = 'filament-dga:install';

    protected $description = 'Publish Filament DGA assets for the first time';

    public function handle(): int
    {
        $status = $this->call('filament:assets');

        if ($status !== self::SUCCESS || ! $this->input->isInteractive()
            || $this->output->getVerbosity() < OutputInterface::VERBOSITY_NORMAL || ! $this->hasTerminal()) {
            return $status;
        }

        if ($this->confirm(__('dga::install.star'), false)) {
            if (function_exists('exec')) {
                $this->openUrlInBrowser(self::REPOSITORY);
            } else {
                $this->line(self::REPOSITORY);
            }
        }

        return self::SUCCESS;
    }

    protected function hasTerminal(): bool
    {
        return ! Env::get('CI')
            && defined('STDIN') && stream_isatty(STDIN)
            && defined('STDOUT') && stream_isatty(STDOUT);
    }
}
