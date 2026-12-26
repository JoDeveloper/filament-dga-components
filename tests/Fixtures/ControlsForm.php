<?php

declare(strict_types=1);

namespace FilamentDga\Tests\Fixtures;

use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use FilamentDga\Components\DgaDatePicker;
use FilamentDga\Components\DgaDateRangePicker;
use FilamentDga\Components\DgaFileUpload;
use FilamentDga\Components\DgaRating;
use Livewire\Component;

class ControlsForm extends Component implements HasSchemas
{
    use InteractsWithSchemas;

    public array $data = [];

    public array $submitted = [];

    public bool $upload = false;

    public function mount(bool $upload = false): void
    {
        $this->upload = $upload;
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components($this->upload ? [
            DgaFileUpload::make('document')->required()->disk('local')->directory('requests')
                ->dga(['accept' => '.txt', 'maxSize' => 1500])->preventFilePathTampering(),
        ] : [
            DgaDatePicker::make('requested_on')->label('Request date')->required()
                ->calendar(static fn () => 'hijri')->live()->default('2026-03-20')
                ->minDate('2026-01-01')->maxDate('2026-12-31'),
            DgaRating::make('rating')->required()->label('Service rating')->allowHalf()->max(fn () => 5)->live(),
            DgaDateRangePicker::make('range')->required()->label('Application period')
                ->minDate('2026-01-01')->maxDate('2026-12-31')->live(onBlur: true),
            DgaDateRangePicker::make('optional')->label('Optional period'),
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
