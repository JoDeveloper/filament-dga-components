<?php

declare(strict_types=1);

namespace FilamentDga\Tests\Fixtures;

use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use FilamentDga\Components\DgaAccordion;
use FilamentDga\Components\DgaModal;
use FilamentDga\Components\DgaSelect;
use FilamentDga\Components\DgaTable;
use FilamentDga\Components\DgaTag;
use FilamentDga\Components\DgaTextInput;
use Livewire\Component;

class ApplicationForm extends Component implements HasSchemas
{
    use InteractsWithSchemas;

    public array $data = [];

    public array $submitted = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            DgaTag::make('status')->success()->content(fn (Get $get) => $get('name') ?: 'جديد'),
            DgaTextInput::make('name')->label('الاسم الكامل')->required()->live()->maxLength(20)
                ->variant(fn (Get $get) => $get('department') ? 'filled-lighter' : 'default')
                ->extraFieldWrapperAttributes(['class' => 'custom-extra']),
            DgaSelect::make('department')->label('الإدارة')->required()->options(['permits' => 'التراخيص'])->searchable()->preload(),
            DgaAccordion::make('help')->multiple()->items([['label' => 'المساعدة', 'content' => 'مراجعة الطلب']]),
            DgaModal::make('review')->title('تأكيد الطلب')->trigger('مراجعة')
                ->schema([DgaTag::make('nested')->content('طلب تجريبي')]),
            DgaTable::make('applications')->tableColumns(['name' => 'المستفيد'])
                ->rows(fn (Get $get) => [['name' => $get('name') ?? '—']]),
            DgaTag::make('conditional')->content('قسم التراخيص')->visible(fn (Get $get) => $get('department') === 'permits'),
        ]);
    }

    public function save(): void
    {
        $this->submitted = $this->form->getState();
    }

    public function render(): string
    {
        return '<form wire:submit="save">{{ $this->form }}</form>';
    }
}
