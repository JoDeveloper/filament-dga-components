<?php

declare(strict_types=1);

namespace Workbench;

use Filament\Widgets\StatsOverviewWidget;

final class ThemeStats extends StatsOverviewWidget
{
    protected static ?bool $isLazyLoaded = false;

    protected ?string $pollingInterval = null;

    protected function getStats(): array
    {
        return ThemeSamples::stats(app()->isLocale('ar'));
    }
}
