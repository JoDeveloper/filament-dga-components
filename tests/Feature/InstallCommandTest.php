<?php

declare(strict_types=1);

namespace FilamentDga\Tests\Feature;

use FilamentDga\Commands\InstallCommand;
use FilamentDga\Tests\TestCase;
use Illuminate\Support\Facades\Artisan;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Tester\CommandTester;

class InstallCommandTest extends TestCase
{
    public function test_laravel_discovers_the_install_command(): void
    {
        self::assertArrayHasKey('filament-dga:install', Artisan::all());
    }

    /** @return iterable<string, array{string, bool, bool, array<string, mixed>}> */
    public static function installs(): iterable
    {
        yield 'accept' => ['yes', true, true, []];
        yield 'Arabic' => ['yes', true, true, ['locale' => 'ar']];
        yield 'decline' => ['no', true, false, []];
        yield 'default' => ['', true, false, []];
        yield 'non-interactive' => ['yes', false, false, ['interactive' => false]];
        yield 'no terminal' => ['yes', false, false, ['terminal' => false]];
        yield 'quiet' => ['yes', false, false, ['verbosity' => OutputInterface::VERBOSITY_QUIET]];
        yield 'silent' => ['yes', false, false, ['verbosity' => OutputInterface::VERBOSITY_SILENT]];
        yield 'failed publish' => ['yes', false, false, ['status' => 2]];
    }

    #[DataProvider('installs')]
    public function test_only_an_explicit_yes_after_success_can_open_github(
        string $answer, bool $prompted, bool $opened, array $options,
    ): void {
        $locale = $options['locale'] ?? 'en';
        $status = $options['status'] ?? 0;
        app()->setLocale($locale);
        $command = new class extends InstallCommand
        {
            public bool $terminal;

            public int $status;

            public array $actions = [];

            public function call($command, array $arguments = []): int
            {
                $this->actions[] = $command;

                return $this->status;
            }

            protected function hasTerminal(): bool
            {
                return $this->terminal;
            }

            public function openUrlInBrowser(string $url): void
            {
                $this->actions[] = $url;
            }
        };
        $command->setLaravel($this->app);
        $command->terminal = $options['terminal'] ?? true;
        $command->status = $status;
        $tester = new CommandTester($command);
        $tester->setInputs([$answer]);
        self::assertSame($status, $tester->execute([], [
            'interactive' => $options['interactive'] ?? true,
            'verbosity' => $options['verbosity'] ?? OutputInterface::VERBOSITY_NORMAL,
        ]));
        $question = __('dga::install.star');
        self::assertStringContainsString($locale === 'ar' ? 'نجمة' : 'star', $question);
        self::assertSame($prompted, str_contains($tester->getDisplay(), $question));
        $repo = 'https://github.com/JoDeveloper/filament-dga-components';
        self::assertSame($opened ? ['filament:assets', $repo] : ['filament:assets'], $command->actions);
    }
}
