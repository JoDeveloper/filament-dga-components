<?php

declare(strict_types=1);

namespace FilamentDga\Tests\Feature;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TimePicker;
use Filament\Panel;
use FilamentDga\Components\DgaDatePicker;
use FilamentDga\FilamentDgaPlugin;
use FilamentDga\Support\FullModePicker;
use FilamentDga\Tests\Fixtures\FullPickerForm;
use FilamentDga\Tests\TestCase;
use Livewire\Livewire;

class FullModePickerTest extends TestCase
{
    public function test_only_full_panels_replace_the_three_default_renderers(): void
    {
        $full = Panel::make()->id('full')->plugin(FilamentDgaPlugin::make()->full());
        filament()->setCurrentPanel($full);
        $fields = [DatePicker::make('date_of_birth'), DateTimePicker::make('published_at'), TimePicker::make('alarm_at')];
        foreach ($fields as $field) {
            self::assertSame('dga::filament.date-time-picker', $field->getView());
        }
        self::assertSame('app.date', DatePicker::make('custom')->view('app.date')->getView());
        self::assertFalse(DateTimePicker::make('js')->native(false)->hasView());
        self::assertTrue(DatePicker::make('explicit')->native(true)->hasView());
        self::assertFalse(DgaDatePicker::make('ordinary')->hasView());
        self::assertSame('dga::filament.control', DgaDatePicker::make('hijri')->calendar('hijri')->getView());

        foreach (['theme', 'componentsOnly', 'panelTheme', null] as $mode) {
            $panel = Panel::make()->id($mode ?? 'plain');
            if ($mode) {
                $panel->plugin(FilamentDgaPlugin::make()->{$mode}());
            }
            filament()->setCurrentPanel($panel);
            foreach ($fields as $field) {
                self::assertFalse($field->hasView());
                self::assertFalse($field::make('other')->hasView());
            }
        }
        filament()->setCurrentPanel($full);
        self::assertTrue($fields[0]->hasView());
    }

    public function test_limits_focus_calendar_and_time_steps_reach_the_picker(): void
    {
        filament()->setCurrentPanel(Panel::make()->id('full')->plugin(FilamentDgaPlugin::make()->full()));
        $options = FullModePicker::options(DatePicker::make('date_of_birth')
            ->minDate('2026-01-01')->maxDate('2026-12-31')->defaultFocusedDate('2026-12-20')
            ->disabledDates(['2026-12-01', new \DateTime('2026-12-02')])->weekStartsOnMonday());
        self::assertSame('2026-01-01', $options['minimum']);
        self::assertSame('2026-12-31', $options['maximum']);
        self::assertSame(['2026-12-01', '2026-12-02'], $options['disabledDates']);
        self::assertStringStartsWith('2026-12-20', $options['focusedDate']);
        self::assertSame(1, $options['firstDay']);
        self::assertTrue($options['closeOnSelect']);

        $time = FullModePicker::options(TimePicker::make('alarm_at')->seconds(false)->minutesStep(5)->minDate('08:00')->maxDate('19:15'));
        self::assertFalse($time['hasDate']);
        self::assertFalse($time['hasSeconds']);
        self::assertSame([1, 5, 1], $time['steps']);
        self::assertSame('08:00', $time['minimum']);
        self::assertSame('19:15', $time['maximum']);
    }

    public function test_full_panel_keeps_livewire_bindings_validation_and_timezone_conversion(): void
    {
        filament()->setCurrentPanel(Panel::make()->id('full')->plugin(FilamentDgaPlugin::make()->full()));
        $form = Livewire::test(FullPickerForm::class)
            ->assertSeeHtml('wire:model.live="data.date_of_birth"')
            ->assertSeeHtml('wire:model.live.blur="data.published_at"')
            ->assertSeeHtml('data-test="birthday"')
            ->assertSee('DOB')
            ->assertSeeHtml('dateTimePickerFormComponent(')
            ->assertSeeHtml('list="form.suggestions-list"')
            ->assertSeeHtml('<option value="09:30"')
            ->assertSet('data.published_at', '2026-12-20 09:30:00')
            ->assertSet('data.alarm_at', '09:30');

        $html = $this->parseHtml($form->html());
        self::assertSame(5, $html->query('//*[@data-dga-picker]//input[@type="text" and @readonly]')->length);
        self::assertSame(0, $html->query('//*[@data-dga-picker]//input[@type="date" or @type="datetime-local" or @type="time"]')->length);
        self::assertSame(3, $html->query('//*[@data-dga-picker]//*[@role="dialog"]')->length);
        self::assertSame(2, $html->query('//*[@data-slot="calendar-toggle"]')->length);
        self::assertSame(1, $html->query('//*[@data-dga-time-part="second"]')->length);
        self::assertSame(1, $html->query('//*[@data-dga-picker]//input[@disabled]')->length);

        $form->set('data.date_of_birth', null)->call('save')->assertHasErrors(['data.date_of_birth' => 'required'])
            ->assertSeeHtml('aria-invalid="true"')
            ->set('data.date_of_birth', '2025-12-31')->call('save')->assertHasErrors(['data.date_of_birth'])
            ->set('data.date_of_birth', '2026-12-21')
            ->set('data.published_at', '2026-12-21 14:35:42')->set('data.alarm_at', '16:25')
            ->call('save')->assertHasNoErrors()
            ->assertSet('submitted.date_of_birth', '2026-12-21')
            ->assertSet('submitted.published_at', '2026-12-21 11:35:42')
            ->assertSet('submitted.alarm_at', '16:25');
    }
}
