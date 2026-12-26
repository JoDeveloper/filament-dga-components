<?php

declare(strict_types=1);

namespace Workbench;

use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use FilamentDga\FilamentDgaPlugin;

class GalleryPanel extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel->default()->id('dga')->path('dga')
            ->brandName('دليل المكونات')
            ->navigation(false)->topbar(false)
            ->pages([Gallery::class, Services::class, Benchmark::class])
            ->middleware(['web', DispatchServingFilamentEvent::class])
            ->plugin(FilamentDgaPlugin::make()->full()->darkMode());
    }
}
