<?php

declare(strict_types=1);

namespace FilamentDga\Tests\Feature;

use Filament\Forms\Components\MorphToSelect;
use Filament\Forms\Components\MultiSelect;
use Filament\Forms\Components\Select;
use Filament\Panel;
use Filament\QueryBuilder\Constraints\RelationshipConstraint\Operators\IsRelatedToOperator;
use Filament\QueryBuilder\Constraints\SelectConstraint;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Filters\MultiSelectFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use FilamentDga\Components\DgaSelect;
use FilamentDga\FilamentDgaPlugin;
use FilamentDga\Tests\TestCase;

final class FullModeSelectTest extends TestCase
{
    public function test_stock_selects_and_controls_that_create_them_follow_the_current_panel(): void
    {
        $full = Panel::make()->id('full')->plugin(FilamentDgaPlugin::make()->full());
        filament()->setCurrentPanel($full);
        $controls = [
            Select::make('service'),
            MultiSelect::make('services')->searchable(false),
            MorphToSelect::make('owner'),
            SelectColumn::make('channel'),
            SelectFilter::make('status'),
            MultiSelectFilter::make('statuses')->searchable(false),
            TernaryFilter::make('enabled'),
            TrashedFilter::make(),
            SelectConstraint::make('category'),
            IsRelatedToOperator::make(),
        ];

        foreach ($controls as $control) {
            self::assertFalse($control->isNative(), $control::class);
            self::assertSame(0, $control->getOptionsLimit(), $control::class);
        }

        foreach (['theme', 'componentsOnly', 'panelTheme', null] as $mode) {
            $panel = Panel::make()->id($mode ?? 'plain');
            if ($mode) {
                $panel->plugin(FilamentDgaPlugin::make()->{$mode}());
            }
            filament()->setCurrentPanel($panel);
            foreach ($controls as $control) {
                self::assertTrue($control->isNative(), $control::class);
                self::assertSame(50, $control->getOptionsLimit());
                self::assertTrue($control::make('other')->isNative());
            }
        }
        filament()->setCurrentPanel($full);
        self::assertFalse($controls[0]->isNative());
    }

    public function test_explicit_renderers_and_search_limits_take_precedence(): void
    {
        filament()->setCurrentPanel(Panel::make()->id('full')->plugin(FilamentDgaPlugin::make()->full()));
        self::assertTrue(Select::make('browser')->native()->isNative());
        self::assertSame(50, Select::make('browser')->native()->getOptionsLimit());
        self::assertTrue(Select::make('custom')->view('app.select')->isNative());
        self::assertTrue(SelectColumn::make('custom')->native(fn () => true)->isNative());
        self::assertTrue(SelectFilter::make('custom')->native(true)->isNative());
        self::assertTrue(DgaSelect::make('package')->isNative());
        self::assertTrue((new class('custom') extends Select {})->configure()->isNative());

        $field = Select::make('service');
        self::assertSame(0, $field->getOptionsLimit());
        self::assertSame(50, (clone $field)->searchable()->getOptionsLimit());
        self::assertSame(50, (clone $field)->multiple()->getOptionsLimit());
        self::assertSame(50, SelectFilter::make('filter')->searchable()->getOptionsLimit());
        self::assertSame(50, SelectColumn::make('channel')->searchableOptions()->getOptionsLimit());
        self::assertSame(50, SelectConstraint::make('category')->searchable()->getOptionsLimit());
        self::assertSame(12, $field->optionsLimit(fn () => 12)->getOptionsLimit());
    }

    public function test_select_filter_forwards_settings_to_its_form_field(): void
    {
        filament()->setCurrentPanel(Panel::make()->id('full')->plugin(FilamentDgaPlugin::make()->full()));
        $filter = SelectFilter::make('status')->options(['active' => 'Active']);
        $field = $filter->getFormField();
        self::assertFalse($field->isNative());
        self::assertSame(0, $field->getOptionsLimit());
        self::assertSame(['active' => 'Active'], $field->getOptions());
        $field = $filter->native()->optionsLimit(9)->getFormField();
        self::assertTrue($field->isNative());
        self::assertSame(9, $field->getOptionsLimit());
    }
}
