<?php

declare(strict_types=1);

namespace FilamentDga\Tests\Fixtures;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Livewire\Component;

class FullPickerForm extends Component implements HasSchemas
{
    use InteractsWithSchemas;

    public array $data = [];

    public array $submitted = [];

    public function mount(): void
    {
        $this->form->fill([
            'date_of_birth' => '2026-12-20',
            'published_at' => '2026-12-20 06:30:00',
            'alarm_at' => '09:30',
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            DatePicker::make('date_of_birth')->required()->live()
                ->minDate('2026-01-01')->maxDate('2026-12-31')
                ->disabledDates(['2026-12-01'])->weekStartsOnMonday()
                ->extraInputAttributes(['data-test' => 'birthday'])->prefix('DOB'),
            DateTimePicker::make('published_at')->timezone('Asia/Riyadh')->live(onBlur: true),
            TimePicker::make('alarm_at')->seconds(false)->minutesStep(5)->format('H:i'),
            DatePicker::make('locked')->readOnly(),
            TimePicker::make('disabled')->disabled(),
            DatePicker::make('filament_js')->native(false),
            TimePicker::make('suggestions')->datalist(['09:30', '10:00']),
        ]);
    }

    public function save(): void
    {
        $this->submitted = $this->form->getState();
    }

    public function render(): string
    {
        return '<div>{{ $this->form }}</div>';
    }
}
