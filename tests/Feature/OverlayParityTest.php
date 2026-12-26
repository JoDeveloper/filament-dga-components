<?php

declare(strict_types=1);

namespace FilamentDga\Tests\Feature;

use Dom\HTMLDocument;
use Filament\Schemas\Schema;
use FilamentDga\Components\DgaDrawer;
use FilamentDga\Components\DgaDropdownMenu;
use FilamentDga\Components\DgaModal;
use FilamentDga\Components\DgaPopover;
use FilamentDga\Components\DgaSlideoutMenu;
use FilamentDga\Tests\TestCase;
use Illuminate\Support\Facades\Blade;
use PHPUnit\Framework\Attributes\DataProvider;

class OverlayParityTest extends TestCase
{
    public static function defaults(): iterable
    {
        yield 'modal' => [DgaModal::class, true];
        yield 'drawer' => [DgaDrawer::class, true];
        yield 'slideout-menu' => [DgaSlideoutMenu::class, true];
        yield 'dropdown-menu' => [DgaDropdownMenu::class, true];
        yield 'popover' => [DgaPopover::class, false];
    }

    #[DataProvider('defaults')]
    public function test_fluent_api_evaluates_modal_lazily_and_open_overrides_default_open(string $class, bool $default): void
    {
        $component = $class::make('review')->container(Schema::make())->trigger('Review')->dga(['id' => 'review']);
        $this->assertOverlay($component->getDgaView()->render(), $default);
        $setting = ! $default;
        $component->modal(function () use (&$setting) {
            return $setting;
        })->defaultOpen()->open(false);
        $this->assertOverlay($component->getDgaView()->render(), ! $default);
        $setting = $default;
        self::assertSame($default, $component->getDgaProperty('modal'));
        self::assertTrue($component->getDgaProperty('defaultOpen'));
        self::assertFalse($component->getDgaProperty('open'));
        $this->assertOverlay($component->modal()->getDgaView()->render(), true);
    }

    #[DataProvider('defaults')]
    public function test_blade_binds_livewire_once_and_preserves_trigger_relationships(string $class, bool $default): void
    {
        $tag = $class::make()->getDgaName();
        $render = fn (string $props) => Blade::render(
            '<x-dga::'.$tag.' trigger="Review" wire:model.live="reviewing" '.$props.' />'
        );
        $this->assertOverlay($render(''), $default);
        $html = $render(':modal="'.($default ? 'false' : 'true').'"');
        $this->assertOverlay($html, ! $default);
        self::assertSame(1, substr_count($html, 'wire:model.live="reviewing"'));
        self::assertStringContainsString('x-modelable="expanded"', $html);
        self::assertStringContainsString('wire:key="dga-', $html);
    }

    public function test_standalone_defaults_and_nested_accessible_dialog_labels(): void
    {
        $html = Blade::render(<<<'BLADE'
            <x-dga::modal id="review" title="Review" description="Review your request" default-open>
                <x-dga::slideout-menu title="Services" />
                <x-dga::dropdown-menu label="Actions" />
                <x-dga::popover title="Help" modal />
            </x-dga::modal>
            BLADE);
        self::assertStringContainsString('aria-labelledby="review-title"', $html);
        self::assertStringContainsString('aria-describedby="review-description"', $html);
        self::assertStringContainsString('dgaDialog(true, true)', $html);
        self::assertStringContainsString('ddga-slideout-menu--gray', $html);
        self::assertStringContainsString('data-offset="6"', $html);
        self::assertSame(4, substr_count($html, 'data-dga-modal="true"'));
    }

    private function assertOverlay(string $html, bool $modal): void
    {
        $document = HTMLDocument::createFromString($html, LIBXML_NOERROR);
        $layer = $document->querySelector('[data-dga-modal]');
        $trigger = $document->querySelector('[aria-haspopup]');
        self::assertNotNull($layer);
        self::assertNotNull($trigger);
        self::assertSame($layer->id, $trigger->getAttribute('aria-controls'));
        self::assertNotEmpty($layer->id);
        self::assertSame($modal ? 'true' : 'false', $layer->getAttribute('data-dga-modal'));
        if ($layer->getAttribute('role') === 'menu') {
            self::assertFalse($layer->hasAttribute('aria-modal'));
        } else {
            self::assertSame($modal ? 'true' : 'false', $layer->getAttribute('aria-modal'));
        }
    }
}
