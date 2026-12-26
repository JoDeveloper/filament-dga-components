<?php

declare(strict_types=1);

namespace Workbench;

use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use FilamentDga\Components\DgaSelect;
use FilamentDga\Components\DgaTextInput;
use Livewire\Attributes\Locked;

class Benchmark extends Page
{
    protected string $view = 'benchmark';

    #[Locked]
    public bool $dga = false;

    public array $data = [];

    public int $clicks = 0;

    public function mount(): void
    {
        $this->dga = Filament::getCurrentPanel()->getId() === 'dga';
        $this->sample->fill();
    }

    public function sample(Schema $schema): Schema
    {
        $field = $this->dga ? DgaTextInput::class : TextInput::class;
        $select = $this->dga ? DgaSelect::class : Select::class;

        return $schema->statePath('data')->components([
            $field::make('name')->label('المستفيد')->required(),
            $select::make('city')->label('المدينة')->options(['الرياض', 'جدة']),
        ]);
    }

    public function increment(): void
    {
        $this->clicks++;
    }
}
