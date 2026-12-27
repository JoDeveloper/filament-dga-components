<?php

declare(strict_types=1);

namespace Workbench;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

final class ThemeFieldOptionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->records(static function (Table $table, ?string $search): array {
                $services = ThemeSamples::services(($table->getArguments()['lang'] ?? 'en') === 'ar');

                return collect($services)
                    ->filter(fn (string $label) => blank($search) || mb_stripos($label, $search) !== false)
                    ->map(fn (string $label) => ['name' => $label])->all();
            })
            ->columns([
                TextColumn::make('name')->label(fn (Table $table) => ($table->getArguments()['lang'] ?? 'en') === 'ar' ? 'الخدمة' : 'Service')->searchable()->wrap(),
            ])
            ->recordTitleAttribute('name')
            ->paginated(false);
    }
}
