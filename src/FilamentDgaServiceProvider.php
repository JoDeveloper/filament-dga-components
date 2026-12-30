<?php

declare(strict_types=1);

namespace FilamentDga;

use Filament\Support\Assets\Css;
use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;
use FilamentDga\Commands\InstallCommand;
use FilamentDga\Support\Dga;
use FilamentDga\Support\DgaFont;
use FilamentDga\Support\FullMode;
use FilamentDga\Support\Laravel12SessionHandlers;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

final class FilamentDgaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/filament-dga.php', 'filament-dga');

        if (str_starts_with(PHP_VERSION, '8.6.') && str_starts_with($this->app->version(), '12.')) {
            $this->callAfterResolving('session', Laravel12SessionHandlers::load(...));
        }
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'dga');
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'dga');

        FullMode::register();

        Blade::directive('dgaStyles', static fn (): string => "<?php echo view('dga::filament.styles')->render(); ?>");
        Blade::directive('dgaScripts', static fn (): string => "<?php echo view('dga::filament.scripts')->render(); ?>");

        FilamentAsset::register([
            DgaFont::make('dga', __DIR__.'/../dist/fonts')->loadedOnRequest(),
            Css::make('filament-dga', __DIR__.'/../dist/filament-dga.css')->loadedOnRequest(),
            Css::make('filament-dga-panel', __DIR__.'/../dist/filament-dga-panel.css')->loadedOnRequest(),
            Js::make('filament-dga-panel', __DIR__.'/../dist/filament-dga-panel.js')->loadedOnRequest(),
            Js::make('filament-dga', __DIR__.'/../dist/filament-dga.js')->loadedOnRequest(),
        ], Dga::PACKAGE);

        if ($this->app->runningInConsole()) {
            $this->commands([InstallCommand::class]);
            $this->publishes([__DIR__.'/../config/filament-dga.php' => config_path('filament-dga.php')], 'filament-dga-config');
            $this->publishes([__DIR__.'/../resources/lang' => lang_path('vendor/dga')], 'filament-dga-lang');
        }
    }
}
