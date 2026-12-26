<?php

declare(strict_types=1);

namespace FilamentDga\Tests\Feature;

use FilamentDga\Components\DgaAccordion;
use FilamentDga\Components\DgaCarousel;
use FilamentDga\Components\DgaCommand;
use FilamentDga\Components\DgaRating;
use FilamentDga\Components\DgaSlider;
use FilamentDga\Components\DgaTooltip;
use FilamentDga\Tests\TestCase;
use Illuminate\Support\Facades\Blade;

class AccessibilityTest extends TestCase
{
    public function test_disabled_pagination_cannot_open_a_jump_menu_or_emit_page_changes(): void
    {
        $html = Blade::render('<x-dga::pagination :total-pages="250" disabled />');
        self::assertStringContainsString('aria-disabled="true"', $html);
        self::assertStringNotContainsString('href=', $html);
        self::assertStringNotContainsString('<details', $html);
        self::assertStringNotContainsString('x-on:click', $html);

        $first = Blade::render('<x-dga::pagination :total-pages="3" />');
        self::assertSame(1, substr_count($first, 'aria-disabled="true"'));
        self::assertSame(4, substr_count($first, 'x-on:click='));
    }

    public function test_pagination_resolves_a_lazy_url_template_without_replacing_existing_numbers(): void
    {
        $html = Blade::render('<x-dga::pagination :total-pages="250" :href="$url" />', [
            'url' => fn () => '/requests/999999991?page={page}',
        ]);
        self::assertStringContainsString('href="/requests/999999991?page=2"', $html);
        self::assertMatchesRegularExpression('~data-url="/requests/999999991\\?page=[a-zA-Z0-9_-]+"~', $html);
        self::assertStringNotContainsString("replace('999999991'", $html);
    }

    public function test_native_slider_uses_dynamic_orientation_and_minimum_spacing(): void
    {
        $slider = DgaSlider::make('cost')->orientation(fn () => 'vertical')
            ->inverted()->minStepsBetweenThumbs(3)->step(5);
        self::assertTrue($slider->isVertical());
        self::assertFalse($slider->isRtl());
        self::assertSame(15, $slider->getMinDifference());
        $slider->orientation('horizontal')->dga(['dir' => 'rtl'])->inverted(false);
        self::assertTrue($slider->isRtl());
    }

    public function test_accessible_localized_configuration(): void
    {
        self::assertSame('horizontal', DgaAccordion::make()->orientation('horizontal')->getDgaProperty('orientation'));
        self::assertSame('عنصر :index', DgaCarousel::make()->announce('عنصر :index')->getDgaProperty('announce'));
        self::assertSame('open', DgaCommand::make()->defaultValue('open')->getDgaProperty('defaultValue'));
        self::assertSame(':value / :max', DgaRating::make('score')->formatValueText(':value / :max')->getDgaProperty('formatValueText'));
        self::assertTrue(DgaTooltip::make()->disableHoverableContent()->getDgaProperty('disableHoverableContent'));
    }

    public function test_standalone_inputs_keep_names_and_validation_relationships(): void
    {
        $html = Blade::render(<<<'BLADE'
            <x-dga::file-upload label="Documents" error />
            <x-dga::select label="Region" auto-complete="address-level1" />
            <x-dga::radio name="city" label="Riyadh" value="riyadh" checked />
            <x-dga::slider :value="[20, 50]" orientation="vertical" :min-steps-between-thumbs="2" form="filter" :thumb-labels="['Low','High']" />
            <x-dga::date-range-picker label="Period" error-message="Invalid period" />
            BLADE);
        self::assertStringContainsString('autocomplete="address-level1"', $html);
        self::assertStringContainsString('value="riyadh"', $html);
        self::assertStringContainsString('checked', $html);
        self::assertSame(3, substr_count($html, 'aria-orientation="vertical"'));
        self::assertSame(2, substr_count($html, 'form="filter"'));
        self::assertSame(3, substr_count($html, 'aria-invalid="true"'));
    }

    public function test_custom_renderers_and_accessible_descriptions_remain_escaped(): void
    {
        $html = Blade::render(<<<'BLADE'
            <x-dga::scroll-area :viewport-props="['aria-label'=>'Service details', 'title'=>'&quot;']">Information</x-dga::scroll-area>
            <x-dga::progress :value="30" get-value-label=":value of :max tasks" />
            <x-dga::dropdown label="Office" :options="['a'=>'City']" :get-label="['a'=>'Capital']" />
            <x-dga::code-snippet code="example" :render-code="$render" />
            BLADE, ['render' => static fn (string $code): string => "<strong>{$code}</strong>"]);
        self::assertStringContainsString('aria-label="Service details"', $html);
        self::assertStringContainsString('aria-valuetext="30 of 100 tasks"', $html);
        self::assertStringContainsString('>Capital</option>', $html);
        self::assertStringContainsString('&lt;strong&gt;example&lt;/strong&gt;', $html);
    }
}
