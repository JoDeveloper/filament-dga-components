<?php

declare(strict_types=1);

namespace Workbench;

use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Locked;

final class ThemeShowcase extends Page implements HasSchemas, HasTable
{
    use InteractsWithSchemas;
    use InteractsWithTable;

    protected string $view = 'theme-showcase';

    protected static ?string $slug = 'showcase';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?int $navigationSort = 1;

    public array $data = [];

    #[Locked]
    public string $lang = 'en';

    #[Locked]
    public ?string $savedService = null;

    public function hydrate(): void
    {
        app()->setLocale($this->lang);
    }

    public function mount(): void
    {
        $this->lang = request('lang') === 'ar' ? 'ar' : 'en';
        app()->setLocale($this->lang);
        $this->form->fill([
            'applicant' => $this->lang === 'ar' ? 'سارة محمد القحطاني' : 'Sara Al-Qahtani',
            'service' => 'licence',
            'submitted_at' => today()->toDateString(),
            'notes' => $this->lang === 'ar' ? 'مراجعة المستندات المرفقة قبل الاعتماد.' : 'Review the attached documents before approval.',
            'notify' => true,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        $ar = $this->lang === 'ar';

        return $schema
            ->statePath('data')
            ->components([
                Section::make($ar ? 'طلب خدمة جديد' : 'New service request')
                    ->icon('heroicon-o-document-plus')
                    ->footerActions([
                        Action::make('save')->label($ar ? 'حفظ الطلب' : 'Save request')->submit('saveRequest'),
                        Action::make('help')->label($ar ? 'تعليمات' : 'Help')->color('gray')
                            ->modalHeading($ar ? 'عن هذه المعاينة' : 'About this preview')
                            ->modalDescription($ar ? 'هذه بيانات تجريبية. يبقى الطلب في هذه الصفحة فقط حتى إعادة تحميلها.' : 'This preview uses sample data. The request stays on this page until you reload it.')
                            ->modalSubmitAction(false)
                            ->modalCancelActionLabel($ar ? 'إغلاق' : 'Close'),
                    ])
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('applicant')
                                ->label($ar ? 'اسم المستفيد' : 'Applicant name')
                                ->required(),
                            Select::make('service')
                                ->label($ar ? 'الخدمة' : 'Service')
                                ->options($this->services())
                                ->required(),
                            DatePicker::make('submitted_at')
                                ->label($ar ? 'تاريخ التقديم' : 'Submission date')
                                ->required(),
                            Toggle::make('notify')
                                ->label($ar ? 'إرسال تحديثات الحالة' : 'Send status updates'),
                        ]),
                        Textarea::make('notes')
                            ->label($ar ? 'ملاحظات' : 'Notes')
                            ->rows(2)
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    /** @return array<string, string> */
    private function services(): array
    {
        return $this->lang === 'ar' ? [
            'licence' => 'تجديد الرخصة التجارية',
            'permit' => 'إصدار تصريح نشاط',
            'address' => 'تحديث العنوان الوطني',
        ] : [
            'licence' => 'Renew a business licence',
            'permit' => 'Issue an activity permit',
            'address' => 'Update the national address',
        ];
    }

    public function saveRequest(): void
    {
        $this->savedService = $this->services()[$this->form->getState()['service']];
        $this->resetTable();
        Notification::make()
            ->title($this->lang === 'ar' ? 'تم حفظ الطلب التجريبي 2049' : 'Sample request 2049 saved')
            ->success()
            ->send();
    }

    /** @return array<int, array<string, string>> */
    private function requestRecords(): array
    {
        $ar = $this->lang === 'ar';

        return $ar ? [
            ['id' => '2048', 'service' => 'تجديد الرخصة التجارية', 'status' => 'قيد المراجعة', 'updated' => 'منذ ١٠ دقائق'],
            ['id' => '2047', 'service' => 'إصدار تصريح نشاط', 'status' => 'معتمد', 'updated' => 'منذ ساعة'],
            ['id' => '2046', 'service' => 'تحديث العنوان الوطني', 'status' => 'بانتظار المرفقات', 'updated' => 'أمس'],
            ['id' => '2045', 'service' => 'تجديد شهادة المنشأة', 'status' => 'معتمد', 'updated' => 'أمس'],
            ['id' => '2044', 'service' => 'حجز موعد خدمة', 'status' => 'قيد المراجعة', 'updated' => 'قبل يومين'],
        ] : [
            ['id' => '2048', 'service' => 'Renew a business licence', 'status' => 'In review', 'updated' => '10 minutes ago'],
            ['id' => '2047', 'service' => 'Issue an activity permit', 'status' => 'Approved', 'updated' => '1 hour ago'],
            ['id' => '2046', 'service' => 'Update the national address', 'status' => 'Awaiting documents', 'updated' => 'Yesterday'],
            ['id' => '2045', 'service' => 'Renew an establishment certificate', 'status' => 'Approved', 'updated' => 'Yesterday'],
            ['id' => '2044', 'service' => 'Book a service appointment', 'status' => 'In review', 'updated' => 'Two days ago'],
        ];
    }

    public function table(Table $table): Table
    {
        $ar = $this->lang === 'ar';

        return $table
            ->heading($ar ? 'آخر الطلبات' : 'Recent requests')
            ->records(function (?string $sortColumn, ?string $sortDirection, ?string $search, int $page, int $recordsPerPage) use ($ar): LengthAwarePaginator {
                $rows = collect($this->requestRecords());
                if ($this->savedService !== null) {
                    $rows->prepend(['id' => '2049', 'service' => $this->savedService, 'status' => $ar ? 'قيد المراجعة' : 'In review', 'updated' => $ar ? 'الآن' : 'Just now']);
                }
                if (filled($search)) {
                    $rows = $rows->filter(fn (array $row): bool => mb_stripos($row['id'].' '.$row['service'], trim($search)) !== false);
                }
                if ($sortColumn === 'id') {
                    $rows = $rows->sortBy('id', descending: $sortDirection === 'desc');
                }

                return new LengthAwarePaginator($rows->forPage($page, $recordsPerPage), $rows->count(), $recordsPerPage, $page);
            })
            ->columns([
                TextColumn::make('id')->label($ar ? 'رقم الطلب' : 'Request')->sortable()->searchable(),
                TextColumn::make('service')->label($ar ? 'الخدمة' : 'Service')->searchable()->wrap(),
                TextColumn::make('status')->label($ar ? 'الحالة' : 'Status')->badge()->color(fn (string $state): string => str_contains($state, $ar ? 'معتمد' : 'Approved') ? 'success' : 'warning'),
                TextColumn::make('updated')->label($ar ? 'آخر تحديث' : 'Updated'),
            ])
            ->paginated([3, 5])
            ->defaultPaginationPageOption(3)
            ->striped();
    }

    /** @return array<int, class-string> */
    protected function getHeaderWidgets(): array
    {
        return [ThemeStats::class];
    }

    protected function getHeaderActions(): array
    {
        $ar = $this->lang === 'ar';

        return [
            Action::make('language')
                ->label($ar ? 'English' : 'العربية')
                ->icon('heroicon-o-language')
                ->color('gray')
                ->url(self::getUrl(['lang' => $ar ? 'en' : 'ar'])),
        ];
    }

    public static function getNavigationUrl(): string
    {
        return self::getUrl(['lang' => app()->getLocale()]);
    }

    public static function getNavigationLabel(): string
    {
        return app()->isLocale('ar') ? 'طلبات الخدمات' : 'Service requests';
    }

    public function getTitle(): string
    {
        return self::getNavigationLabel();
    }
}
