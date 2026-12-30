<?php

declare(strict_types=1);

namespace FilamentDga;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\View\PanelsRenderHook;
use FilamentDga\Enums\IntegrationMode;
use Illuminate\Contracts\View\View;

final class FilamentDgaPlugin implements Plugin
{
    private IntegrationMode $mode = IntegrationMode::Components;

    private ?bool $dark = null;

    /** @var array<int|string,string> */
    private array $brand = [];

    public static function make(): self
    {
        return app(self::class);
    }

    public function getId(): string
    {
        return 'filament-dga';
    }

    public function getMode(): IntegrationMode
    {
        return $this->mode;
    }

    public function componentsOnly(): self
    {
        $this->mode = IntegrationMode::Components;

        return $this;
    }

    public function theme(): self
    {
        $this->mode = IntegrationMode::Theme;

        return $this;
    }

    /** Style a whole native panel without loading the DGA component runtime. */
    public function panelTheme(): self
    {
        $this->mode = IntegrationMode::PanelTheme;

        return $this;
    }

    /** Apply the complete native panel theme and enable DGA components. */
    public function full(): self
    {
        $this->mode = IntegrationMode::Full;

        return $this;
    }

    public function darkMode(bool $enabled = true): self
    {
        $this->dark = $enabled;

        return $this;
    }

    /** @param array<int|string,string> $palette */
    public function brand(array $palette): self
    {
        $this->brand = $palette;

        return $this;
    }

    public function register(Panel $panel): void
    {
        if ($this->dark !== null) {
            $panel->darkMode($this->dark);
        }

        if ($this->mode !== IntegrationMode::PanelTheme) {
            $panel
                ->renderHook(PanelsRenderHook::STYLES_AFTER, fn (): View|string => filament()->getCurrentPanel() === $panel
                    ? view('dga::filament.styles', ['brand' => $this->brand]) : '')
                ->renderHook(PanelsRenderHook::SCRIPTS_BEFORE, fn (): View|string => filament()->getCurrentPanel() === $panel
                    ? view('dga::filament.scripts') : '');
        }

        if ($this->mode === IntegrationMode::PanelTheme || $this->mode === IntegrationMode::Full) {
            $panel
                ->renderHook(PanelsRenderHook::STYLES_AFTER, fn (): View|string => filament()->getCurrentPanel() === $panel
                    ? view('dga::filament.panel-styles', ['brand' => $this->brand]) : '')
                ->renderHook(PanelsRenderHook::SCRIPTS_BEFORE, fn (): View|string => filament()->getCurrentPanel() === $panel
                    ? view('dga::filament.panel-scripts') : '')
                ->renderHook(PanelsRenderHook::BODY_START, fn (): View|string => filament()->getCurrentPanel() === $panel
                    ? view('dga::filament.panel-marker') : '');
        }

        if ($this->mode->classes() !== '') {
            $panel->renderHook(PanelsRenderHook::BODY_START, fn (): View|string => filament()->getCurrentPanel() === $panel
                ? view('dga::filament.theme', ['classes' => $this->mode->classes()]) : '');
        }
    }

    public function boot(Panel $panel): void
    {
        // No global Filament state changes when this panel boots.
    }
}
