<?php

declare(strict_types=1);

namespace FilamentDga\Tests\Feature;

use Filament\Panel;
use Filament\Support\Colors\Color;
use Filament\Support\Facades\FilamentAsset;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use FilamentDga\Enums\IntegrationMode;
use FilamentDga\FilamentDgaPlugin;
use FilamentDga\FilamentDgaServiceProvider;
use FilamentDga\Support\Dga;
use FilamentDga\Tests\TestCase;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Vite;

class IntegrationTest extends TestCase
{
    public function test_provider_registers_on_demand_assets_and_duplicate_directives_collapse(): void
    {
        self::assertTrue(app()->providerIsLoaded(FilamentDgaServiceProvider::class));
        self::assertSame([], config('filament-dga.brand'));
        self::assertStringNotContainsString('filament-dga', FilamentAsset::renderStyles());
        self::assertStringNotContainsString('filament-dga', FilamentAsset::renderScripts());
        $assets = [...FilamentAsset::getStyles([Dga::PACKAGE]), ...FilamentAsset::getScripts([Dga::PACKAGE])];
        self::assertEqualsCanonicalizing(
            ['filament-dga.css', 'filament-dga.js', 'filament-dga-panel.css', 'filament-dga-panel.js'],
            array_map(static fn ($asset): string => basename($asset->getPath()), $assets),
        );
        foreach ($assets as $asset) {
            self::assertTrue($asset->isLoadedOnRequest());
            self::assertFileExists($asset->getPath());
        }

        $fonts = FilamentAsset::getFonts([Dga::PACKAGE]);
        self::assertCount(1, $fonts);
        self::assertTrue($fonts[0]->getStyle()->isLoadedOnRequest());
        $webFonts = glob($fonts[0]->getPath().'/*.woff2');
        self::assertNotEmpty($webFonts);
        $sheet = file_get_contents($assets[0]->getPath());
        foreach ($webFonts as $font) {
            self::assertStringContainsString('../../../'.$fonts[0]->getRelativePublicPath().'/'.basename($font), $sheet);
        }

        Vite::useCspNonce('test-nonce');
        $html = Blade::render('@dgaStyles @dgaStyles @dgaScripts @dgaScripts');
        self::assertSame(1, substr_count($html, 'filament-dga.css'));
        self::assertSame(1, substr_count($html, 'filament-dga.js'));
        self::assertStringContainsString('nonce="test-nonce"', $html);
        self::assertStringNotContainsString('filament-dga-panel.', $html);
    }

    public function test_registered_panels_have_separate_themes_and_unrelated_panels_load_nothing(): void
    {
        $originalLocale = app()->getLocale();
        $package = FilamentDgaPlugin::make();
        self::assertSame(IntegrationMode::Components, $package->getMode());
        $components = Panel::make()->id('components')->darkMode(false)->plugin($package);
        $brand = Panel::make()->id('brand')->plugin(FilamentDgaPlugin::make()->theme()->brand([600 => '#123456']));
        $full = Panel::make()->id('full')->darkMode(false)->plugin(FilamentDgaPlugin::make()->full()->darkMode());
        $plain = Panel::make()->id('plain');
        foreach ([$components, $brand, $full, $plain] as $panel) {
            filament()->setCurrentPanel($panel);
            $panel->boot();
        }
        self::assertFalse($components->hasDarkMode());
        self::assertTrue($full->hasDarkMode());
        self::assertFalse($plain->hasPlugin('filament-dga'));

        foreach ([$components, $brand, $full, $plain] as $panel) {
            filament()->setCurrentPanel($panel);
            $styles = FilamentView::renderHook(PanelsRenderHook::STYLES_AFTER)->toHtml();
            $scripts = FilamentView::renderHook(PanelsRenderHook::SCRIPTS_BEFORE)->toHtml();
            $body = FilamentView::renderHook(PanelsRenderHook::BODY_START)->toHtml();
            self::assertSame($panel === $plain ? 0 : 1, substr_count($styles, 'filament-dga.css'));
            self::assertSame($panel === $plain ? 0 : 1, substr_count($scripts, 'filament-dga.js'));
            self::assertSame($panel === $full ? 1 : 0, substr_count($styles, 'filament-dga-panel.css'));
            self::assertSame($panel === $full ? 1 : 0, substr_count($scripts, 'filament-dga-panel.js'));
            self::assertSame($panel === $full ? 1 : 0, substr_count($body, 'data-dga-panel'));
            self::assertSame($panel === $brand, str_contains($styles, '--dga-brand-600:#123456;'));
            self::assertSame($panel === $full || $panel === $brand, str_contains($body, 'dga-theme'));
            self::assertSame($panel === $full, str_contains($body, 'dga-full'));
        }
        self::assertSame($originalLocale, app()->getLocale());
    }

    public function test_full_mode_applies_the_same_brand_and_nonce_to_both_asset_sets(): void
    {
        $panel = Panel::make()->id('full')
            ->colors(['success' => Color::Emerald])
            ->plugin(FilamentDgaPlugin::make()->full()->brand([600 => '#123456']));
        filament()->setCurrentPanel($panel);
        $panel->boot();
        Vite::useCspNonce('full-nonce');

        $styles = FilamentView::renderHook(PanelsRenderHook::STYLES_AFTER)->toHtml();
        $scripts = FilamentView::renderHook(PanelsRenderHook::SCRIPTS_BEFORE)->toHtml();
        $body = FilamentView::renderHook(PanelsRenderHook::BODY_START)->toHtml();
        self::assertSame(2, substr_count($styles, '--dga-brand-600:#123456;'));
        self::assertSame(2, substr_count($styles, 'nonce="full-nonce"'));
        self::assertSame(2, substr_count($scripts, 'nonce="full-nonce"'));
        self::assertStringContainsString('data-keep-colors="success"', $body);
    }

    public function test_native_panel_theme_is_isolated_and_uses_only_the_panel_assets(): void
    {
        $plugin = FilamentDgaPlugin::make()
            ->panelTheme()
            ->darkMode(false)
            ->brand([600 => '#123456']);
        $panel = Panel::make()->id('native-theme')->plugin($plugin);
        $plain = Panel::make()->id('native-plain');

        self::assertSame(IntegrationMode::PanelTheme, $plugin->getMode());
        self::assertSame('', IntegrationMode::PanelTheme->classes());
        self::assertSame($plugin, $panel->getPlugin('filament-dga'));
        self::assertFalse($panel->hasDarkMode());

        $panel->boot();
        $plain->boot();

        // Render an unrelated panel first so the panel-theme hooks cannot leak
        // through the current-panel guard or a shared Blade @once section.
        filament()->setCurrentPanel($plain);
        self::assertSame('', trim(FilamentView::renderHook(PanelsRenderHook::STYLES_AFTER)->toHtml()));
        self::assertSame('', trim(FilamentView::renderHook(PanelsRenderHook::SCRIPTS_BEFORE)->toHtml()));
        self::assertSame('', trim(FilamentView::renderHook(PanelsRenderHook::BODY_START)->toHtml()));

        Vite::useCspNonce('panel-nonce');
        filament()->setCurrentPanel($panel);
        $styles = FilamentView::renderHook(PanelsRenderHook::STYLES_AFTER)->toHtml();
        $body = FilamentView::renderHook(PanelsRenderHook::BODY_START)->toHtml();
        $scripts = FilamentView::renderHook(PanelsRenderHook::SCRIPTS_BEFORE)->toHtml();

        self::assertSame(1, substr_count($styles, 'filament-dga-panel.css'));
        self::assertStringNotContainsString('filament-dga.css', $styles);
        self::assertStringNotContainsString('filament-dga.js', $styles);
        self::assertStringContainsString('--dga-brand-600:#123456;', $styles);
        self::assertStringContainsString('nonce="panel-nonce"', $styles);
        self::assertSame(1, substr_count($body, 'data-dga-panel'));
        self::assertStringNotContainsString('data-keep-colors', $body);
        self::assertSame(1, substr_count($scripts, 'filament-dga-panel.js'));
        self::assertStringContainsString('nonce="panel-nonce"', $scripts);
        self::assertStringContainsString('data-navigate-once', $scripts);
        self::assertStringNotContainsString('filament-dga.js', $scripts);

        // A fresh hook render emits one stylesheet and one marker, never duplicates.
        $repeatStyles = FilamentView::renderHook(PanelsRenderHook::STYLES_AFTER)->toHtml();
        $repeatBody = FilamentView::renderHook(PanelsRenderHook::BODY_START)->toHtml();
        self::assertSame(1, substr_count($repeatStyles, 'filament-dga-panel.css'));
        self::assertSame(1, substr_count($repeatBody, 'data-dga-panel'));
    }

    public function test_panel_theme_preserves_registered_status_palettes(): void
    {
        $panel = Panel::make()->id('custom-palette')
            ->colors(['success' => Color::Emerald, 'warning' => Color::Orange])
            ->plugin(FilamentDgaPlugin::make()->panelTheme());
        filament()->setCurrentPanel($panel);
        $panel->boot();

        $marker = FilamentView::renderHook(PanelsRenderHook::BODY_START)->toHtml();
        self::assertStringContainsString('data-keep-colors="success warning"', $marker);
    }

    public function test_locale_and_direction_are_scoped_and_translations_have_matching_keys(): void
    {
        app()->setLocale('ar');
        $arabic = Blade::render('<x-dga::dga-provider><x-dga::spinner/></x-dga::dga-provider>');
        self::assertStringContainsString('dir="rtl"', $arabic);
        self::assertStringContainsString('lang="ar"', $arabic);
        self::assertStringContainsString(__('dga::ui.loading'), $arabic);
        $english = Blade::render('<x-dga::dga-provider locale="en">Test</x-dga::dga-provider>');
        self::assertStringContainsString('dir="ltr"', $english);
        self::assertSame('ar', app()->getLocale());
        foreach (['ui', 'nav', 'validation', 'install'] as $file) {
            $ar = trans('dga::'.$file, [], 'ar');
            $en = trans('dga::'.$file, [], 'en');
            self::assertIsArray($ar);
            self::assertEqualsCanonicalizing(array_keys($en), array_keys($ar));
        }
    }
}
