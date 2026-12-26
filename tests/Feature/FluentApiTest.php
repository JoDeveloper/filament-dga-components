<?php

declare(strict_types=1);

namespace FilamentDga\Tests\Feature;

use FilamentDga\Components\DgaAccordion;
use FilamentDga\Components\DgaBarChart;
use FilamentDga\Components\DgaCarousel;
use FilamentDga\Components\DgaComponent;
use FilamentDga\Components\DgaLineChart;
use FilamentDga\Components\DgaModal;
use FilamentDga\Components\DgaPieChart;
use FilamentDga\Components\DgaProgress;
use FilamentDga\Components\DgaTable;
use FilamentDga\Components\DgaTag;
use FilamentDga\Tests\TestCase;
use InvalidArgumentException;

class FluentApiTest extends TestCase
{
    public function test_display_closures_are_lazy_and_receive_the_component(): void
    {
        $name = 'Before';
        $tag = DgaTag::make('status')->outlined()->shape('squared')->success()
            ->content(function (DgaTag $component) use (&$name) {
                return $name.' '.$component->getDgaName();
            });
        self::assertInstanceOf(DgaComponent::class, $tag);
        self::assertSame('Before tag', $tag->getDgaProperty('slot'));
        $name = 'After';
        self::assertSame([
            'outlined' => true,
            'shape' => 'squared',
            'variant' => 'success-subtle',
            'slot' => 'After tag',
        ], $tag->getDgaProps());
        self::assertSame('single', DgaAccordion::make()->multiple(fn () => false)->getDgaProperty('type'));
        self::assertFalse(DgaModal::make()->trigger(false)->getDgaProperty('trigger'));
    }

    public function test_table_carousel_and_progress_leave_native_layout_configuration_intact(): void
    {
        $table = DgaTable::make('permits')->columns(2)->tableColumns(['id' => 'Request'])->rows(fn () => [['id' => 77]]);
        self::assertSame(2, $table->getColumns('lg'));
        self::assertSame(['id' => 'Request'], $table->getDgaProperty('columns'));
        self::assertSame([['id' => 77]], $table->getDgaProperty('rows'));
        $slides = DgaCarousel::make('slides')->slideGap('1rem')->items(fn () => ['One', 'Two']);
        self::assertSame('1rem', $slides->getDgaProperty('gap'));
        self::assertCount(2, $slides->getDgaProperty('items'));
        $progress = DgaProgress::make('stage')->progressState('success')->value(100)->showValue(false);
        self::assertSame('success', $progress->getDgaProperty('state'));
        self::assertFalse($progress->getDgaProperty('showValue'));
    }

    public function test_each_chart_type_has_its_own_factory_and_can_use_closures(): void
    {
        foreach (['bar' => DgaBarChart::class, 'line' => DgaLineChart::class, 'pie' => DgaPieChart::class] as $type => $class) {
            $chart = $class::make('applications')->title('Applications')->data(fn () => [['label' => 'Open', 'value' => 5]]);
            self::assertSame($type, $chart->getDgaProperty('type'));
            self::assertSame(5, $chart->getDgaProperty('data')[0]['value']);
        }
    }

    public function test_properties_cannot_replace_blade_internal_variables(): void
    {
        $this->expectException(InvalidArgumentException::class);
        DgaTag::make()->dga(['attributes' => ['onclick' => 'untrusted']]);
    }
}
