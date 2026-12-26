<?php

declare(strict_types=1);

namespace FilamentDga\Tests\Fixtures;

use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use FilamentDga\Tables\Columns\DgaStatusColumn;
use FilamentDga\Tables\Filters\DgaStatusFilter;
use Livewire\Component;

class PermitTable extends Component implements HasActions, HasSchemas, HasTable
{
    use InteractsWithActions;
    use InteractsWithSchemas;
    use InteractsWithTable;

    public function table(Table $table): Table
    {
        return $table->query(Permit::query())->columns([
            TextColumn::make('title')->searchable()->sortable(),
            DgaStatusColumn::make('status')->tone(fn ($state) => $state === 'approved' ? 'success' : 'warning')->sortable(),
        ])->filters([
            DgaStatusFilter::make('status')->options(['approved' => 'Approved', 'pending' => 'Pending']),
        ])->deferFilters(false)->paginated([2, 5]);
    }

    public function render(): string
    {
        return '<div>{{ $this->table }}</div>';
    }
}
