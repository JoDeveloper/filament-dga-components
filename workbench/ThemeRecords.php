<?php

declare(strict_types=1);

namespace Workbench;

use Filament\Actions\Action;
use Filament\Infolists\Components\TextEntry;
use Filament\Pages\Page;
use Filament\Tables\Columns\CheckboxColumn;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\TextInputColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Livewire\Attributes\Locked;

final class ThemeRecords extends Page implements HasTable
{
    use InteractsWithTable;

    protected static bool $shouldRegisterNavigation = false;

    protected string $view = 'theme-records';

    protected static ?string $slug = 'records';

    #[Locked]
    public string $lang = 'en';

    public function mount(): void
    {
        $this->lang = request('lang') === 'ar' ? 'ar' : 'en';
        app()->setLocale($this->lang);
    }

    public function hydrate(): void
    {
        app()->setLocale($this->lang);
    }

    public function getTitle(): string
    {
        return $this->lang === 'ar' ? 'سجل الخدمات' : 'Service register';
    }

    protected function getHeaderWidgets(): array
    {
        return [ThemeStats::class, ThemeChart::class];
    }

    public function table(Table $table): Table
    {
        $ar = $this->lang === 'ar';
        $options = $ar ? ['online' => 'رقمية', 'office' => 'حضورية'] : ['online' => 'Online', 'office' => 'In person'];

        return $table
            ->records(function (?array $filters, ?string $search) use ($ar): array {
                $rows = collect(ThemeSamples::requestRecords($ar))->take(3)
                    ->map(fn (array $row, int $i): array => $row + [
                        'channel' => $i === 1 ? 'office' : 'online',
                        'verified' => $i === 1,
                        'enabled' => $i !== 2,
                        'reviewed' => $i !== 0,
                        'color' => ['#1b8354', '#1570ef', '#b54708'][$i],
                    ]);
                if (filled($channel = $filters['channel']['value'] ?? null)) {
                    $rows = $rows->where('channel', $channel);
                }

                return $rows->filter(fn (array $row): bool => blank($search) || str_contains($row['id'], $search))->all();
            })
            ->recordTitleAttribute('service')
            ->columns([
                TextColumn::make('id')->label($ar ? 'الطلب' : 'Request')->searchable(),
                ImageColumn::make('symbol')->label($ar ? 'الرمز' : 'Symbol')->circular()
                    ->state('data:image/svg+xml,'.rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><rect width="32" height="32" fill="#1b8354"/><path d="M9 10h14M9 16h14M9 22h8" stroke="white" stroke-width="2"/></svg>'))
                    ->extraImgAttributes(['alt' => ''])->toggleable(),
                TextInputColumn::make('service')->label($ar ? 'الخدمة' : 'Service')->updateStateUsing(fn ($state) => $state),
                SelectColumn::make('channel')->label($ar ? 'القناة' : 'Channel')->options($options)->updateStateUsing(fn ($state) => $state),
                CheckboxColumn::make('verified')->label($ar ? 'موثّق' : 'Verified')->updateStateUsing(fn ($state) => $state),
                ToggleColumn::make('enabled')->label($ar ? 'نشط' : 'Active')->updateStateUsing(fn ($state) => $state),
                IconColumn::make('reviewed')->label($ar ? 'تمت المراجعة' : 'Reviewed')->boolean(),
                ColorColumn::make('color')->label($ar ? 'اللون' : 'Color')->toggleable(),
            ])
            ->filters([SelectFilter::make('channel')->label($ar ? 'القناة' : 'Channel')->options($options)])
            ->filtersTriggerAction(fn (Action $action) => $action->button()->label($ar ? 'تصفية' : 'Filter'))
            ->recordActions([
                Action::make('details')->label($ar ? 'التفاصيل' : 'Details')->slideOver()
                    ->modalHeading(fn (array $record): string => $record['service'])
                    ->infolist([
                        TextEntry::make('id')->label($ar ? 'الطلب' : 'Request'),
                        TextEntry::make('service')->label($ar ? 'الخدمة' : 'Service'),
                        TextEntry::make('status')->label($ar ? 'الحالة' : 'Status'),
                        TextEntry::make('updated')->label($ar ? 'آخر تحديث' : 'Last updated'),
                    ])
                    ->modalSubmitAction(false),
            ])
            ->selectable()
            ->stackedOnMobile()
            ->striped()
            ->paginated(false);
    }
}
