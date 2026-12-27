<?php

declare(strict_types=1);

namespace Workbench;

use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\View\PanelsRenderHook;
use FilamentDga\FilamentDgaPlugin;

/** A native Filament panel used to exercise the optional DGA panel theme. */
final class ThemePanel extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('theme')
            ->path('theme')
            ->login(ThemeLogin::class)
            ->topNavigation(fn (): bool => request()->boolean('top'))
            ->brandName(fn (): string => app()->isLocale('ar') ? 'بوابة الخدمات' : 'Service portal')
            ->pages([ThemeShowcase::class, ThemeFields::class, ThemeLayouts::class, ThemeRecords::class])
            ->renderHook(PanelsRenderHook::GLOBAL_SEARCH_AFTER, fn () => view('theme-switcher'))
            ->middleware(['web', DispatchServingFilamentEvent::class])
            ->plugin(FilamentDgaPlugin::make()->panelTheme());
    }
}
