<?php

declare(strict_types=1);

namespace Workbench;

use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;

class NativePanel extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel->id('native')->path('native')->navigation(false)->topbar(false)
            ->pages([Benchmark::class])
            ->middleware(['web', DispatchServingFilamentEvent::class]);
    }
}
