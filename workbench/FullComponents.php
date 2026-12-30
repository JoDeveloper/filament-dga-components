<?php

declare(strict_types=1);

namespace Workbench;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use FilamentDga\Components\DgaButton;
use FilamentDga\Components\DgaDatePicker;
use FilamentDga\Components\DgaTextInput;
use Livewire\Attributes\Locked;

/** Shows the package field beside the original Filament field in full mode. */
final class FullComponents extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected string $view = 'full-components';

    protected static ?string $slug = 'components';

    protected static bool $shouldRegisterNavigation = false;

    public array $data = [];

    #[Locked]
    public string $lang = 'en';

    public function hydrate(): void
    {
        app()->setLocale($this->lang);
    }

    public function mount(): void
    {
        $this->lang = request('lang') === 'ar' ? 'ar' : 'en';
        app()->setLocale($this->lang);

        $name = ThemeSamples::accountName($this->lang === 'ar');
        $this->form->fill([
            'native' => $name,
            'dga' => $name,
            'date_of_birth' => '2026-12-20',
            'published_at' => '2026-12-20 09:30:00',
            'alarm_at' => '09:30:00',
        ]);
    }

    public function form(Schema $schema): Schema
    {
        $ar = $this->lang === 'ar';

        return $schema
            ->statePath('data')
            ->components([
                Section::make($ar ? 'حقول الوضع الكامل' : 'Full mode fields')
                    ->schema([
                        TextInput::make('native')->label($ar ? 'حقل Filament' : 'Filament field'),
                        DgaTextInput::make('dga')->label($ar ? 'حقل DGA' : 'DGA field')->size('sm'),
                        Select::make('office')
                            ->label($ar ? 'المكتب' : 'Office')
                            ->options(collect(range(1, 60))->mapWithKeys(fn (int $id): array => [
                                $id => ($ar ? 'مكتب ' : 'Office ').$id,
                            ])->all())
                            ->disableOptionWhen(fn (string $value): bool => $value === '2')
                            ->required(),
                        DatePicker::make('date_of_birth')
                            ->label($ar ? 'تاريخ Filament' : 'Filament date'),
                        DateTimePicker::make('published_at')
                            ->label($ar ? 'موعد Filament' : 'Filament date and time'),
                        TimePicker::make('alarm_at')
                            ->label($ar ? 'وقت Filament' : 'Filament time'),
                        DgaDatePicker::make('date')->label($ar ? 'التاريخ' : 'Date')->calendar('hijri'),
                        FileUpload::make('document')->label($ar ? 'المستند' : 'Document'),
                        DgaButton::make('clearFields')
                            ->label($ar ? 'مسح الحقول' : 'Clear fields')
                            ->size('md')
                            ->variant('primary')
                            ->action(function (): void {
                                $this->form->fill();
                            }),
                    ]),
            ]);
    }
}
