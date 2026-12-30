<?php

declare(strict_types=1);

namespace Workbench;

use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use FilamentDga\FilamentDgaPlugin;

/** A native Filament panel used to verify the full DGA integration mode. */
final class FullPanel extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('full')
            ->path('full')
            ->login(ThemeLogin::class)
            ->pages([ThemeShowcase::class, ThemeFields::class, ThemeLayouts::class, ThemeRecords::class, FullComponents::class])
            ->middleware(['web', DispatchServingFilamentEvent::class])
            ->plugin(FilamentDgaPlugin::make()->full());
    }
}
