<?php

declare(strict_types=1);

namespace FilamentDga\Tests\Feature;

use FilamentDga\Components\DgaDatePicker;
use FilamentDga\Components\DgaFileUpload;
use FilamentDga\Components\DgaSelect;
use FilamentDga\Enums\CalendarSystem;
use FilamentDga\Tests\Fixtures\ControlsForm;
use FilamentDga\Tests\TestCase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

class ControlTest extends TestCase
{
    public function test_hijri_display_is_explicit_and_preserves_iso_state_and_validation(): void
    {
        self::assertFalse(DgaDatePicker::make('ordinary')->hasView());
        $gregorian = DgaDatePicker::make('date')->calendar(CalendarSystem::Gregorian);
        self::assertSame('dga::filament.control', $gregorian->getView());
        self::assertSame('gregorian', $gregorian->getCalendar());

        Livewire::test(ControlsForm::class)
            ->assertSeeHtml('wire:model.live="data.requested_on"')
            ->assertSeeHtml("dgaCalendar('2026-03-20',false,'hijri','2026-01-01','2026-12-31'")
            ->assertSet('data.requested_on', '2026-03-20')
            ->set('data.rating', 4)
            ->set('data.range', ['from' => '2026-01-01', 'to' => '2026-01-01'])
            ->set('data.requested_on', '2025-12-31')->call('save')->assertHasErrors(['data.requested_on'])
            ->set('data.requested_on', '2026-02-29')->call('save')->assertHasErrors(['data.requested_on'])
            ->set('data.requested_on', '2026-12-31')->call('save')->assertHasNoErrors()
            ->assertSet('submitted.requested_on', '2026-12-31');
    }

    public function test_rating_and_range_preserve_binding_modifiers_errors_and_optional_values(): void
    {
        app()->setLocale('ar');
        Livewire::test(ControlsForm::class)
            ->assertSeeHtml('wire:model.live="data.rating"')
            ->assertSeeHtml('aria-label="Service rating"')
            ->call('save')->assertHasErrors(['data.rating' => 'required', 'data.range' => 'required'])
            ->assertSeeHtml('aria-invalid="true"')
            ->set('data.rating', 0)->call('save')->assertHasErrors(['data.rating' => 'min'])
            ->set('data.rating', 2.7)->call('save')->assertHasErrors(['data.rating' => 'multiple_of'])
            ->set('data.rating', 6)->call('save')->assertHasErrors(['data.rating' => 'max'])
            ->set('data.rating', 3.5)
            ->set('data.range', ['from' => '2026-02-29', 'to' => '2026-03-01'])
            ->call('save')->assertHasErrors(['data.range'])->assertSee(__('dga::validation.date_range'))
            ->set('data.range', ['from' => '2026-03-25', 'to' => '2026-03-21'])
            ->call('save')->assertHasErrors(['data.range'])
            ->set('data.range', ['from' => '2025-12-31', 'to' => '2026-03-21'])
            ->call('save')->assertHasErrors(['data.range'])
            ->set('data.range', ['from' => '2026-01-01', 'to' => '2026-03-21', 'extra' => 'invalid'])
            ->call('save')->assertHasErrors(['data.range'])
            ->set('data.range', ['from' => '2026-01-01', 'to' => '2026-03-21'])
            ->set('data.optional', ['from' => '', 'to' => ''])
            ->call('save')->assertHasNoErrors()
            ->assertSet('submitted.optional', null)
            ->assertSet('submitted.rating', 3.5)
            ->assertSet('submitted.range.to', '2026-03-21');
    }

    public function test_structured_options_and_file_size_conversion(): void
    {
        $calls = 0;
        $select = DgaSelect::make('city')->items(function () use (&$calls) {
            $calls++;

            return [
                ['value' => 'riyadh', 'label' => 'Riyadh'],
                ['value' => 'jeddah', 'label' => 'Jeddah', 'disabled' => true],
            ];
        });
        self::assertSame(['riyadh' => 'Riyadh'], $select->getEnabledOptions());
        self::assertSame(1, $calls);
        $upload = DgaFileUpload::make('document')->dga(['accept' => '.pdf,image/*', 'maxSize' => fn () => 1500]);
        self::assertSame(2, $upload->getMaxSize());
        self::assertContains('application/pdf', $upload->getAcceptedFileTypes());
        self::assertContains('image/*', $upload->getAcceptedFileTypes());
        $day = DgaDatePicker::make('day')->dga(['minValue' => '2026-01-01']);
        self::assertSame('2026-01-01 00:00:00', $day->getMinDate());
    }

    public function test_upload_rejects_oversize_content_and_persists_valid_file(): void
    {
        Storage::fake('local');
        $page = Livewire::test(ControlsForm::class, ['upload' => true])
            ->set('data.document', [UploadedFile::fake()->createWithContent('large.txt', str_repeat('a', 1501))])
            ->call('save')->assertHasErrors(['data.document'])
            ->set('data.document', [])
            ->set('data.document', [UploadedFile::fake()->createWithContent('valid.txt', str_repeat('b', 1500))])
            ->call('save')->assertHasNoErrors();
        Storage::disk('local')->assertExists($page->get('submitted.document'));
    }
}
