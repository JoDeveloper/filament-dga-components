<?php

declare(strict_types=1);

namespace Workbench;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\CodeEntry;
use Filament\Infolists\Components\ColorEntry;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Callout;
use Filament\Schemas\Components\EmptyState;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\FusedGroup;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Components\Icon;
use Filament\Schemas\Components\Image;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Components\UnorderedList;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Livewire\Attributes\Locked;

/** A non-navigation page that demonstrates native Filament schema layouts. */
final class ThemeLayouts extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected string $view = 'theme-layouts';

    protected static ?string $slug = 'layouts';

    protected static bool $shouldRegisterNavigation = false;

    #[Locked]
    public string $lang = 'en';

    /** @var array<string, mixed> */
    public array $data = [];

    public function hydrate(): void
    {
        app()->setLocale($this->lang);
    }

    public function mount(): void
    {
        $this->lang = request('lang') === 'ar' ? 'ar' : 'en';
        app()->setLocale($this->lang);
        $this->content->fill([
            'applicant' => ThemeSamples::accountName($this->lang === 'ar'),
            'service' => 'licence',
            'submitted_at' => today()->toDateString(),
            'notify' => true,
            'terms' => true,
        ]);
    }

    public function content(Schema $schema): Schema
    {
        $ar = $this->lang === 'ar';

        return $schema
            ->statePath('data')
            ->components([
                Callout::make($ar ? 'معاينة تخطيط Filament الأصلي' : 'Native Filament layout preview')
                    ->info()
                    ->description($ar
                        ? 'تستخدم هذه الصفحة واجهات PHP الأصلية في Filament مع سمة DGA الاختيارية.'
                        : 'This page uses Filament native PHP APIs with the optional DGA panel theme.')
                    ->actions([
                        Action::make('readme')
                            ->label($ar ? 'دليل التخطيطات' : 'Layout guide')
                            ->link()
                            ->url('#layout-guide'),
                        Action::make('language')
                            ->label($ar ? 'English' : 'العربية')
                            ->link()
                            ->url(self::getUrl(['lang' => $ar ? 'en' : 'ar'])),
                    ]),

                Section::make($ar ? 'مدخلات العرض' : 'Presentation primitives')
                    ->icon('heroicon-o-squares-2x2')
                    ->description($ar ? 'مكوّنات Schema قابلة لإعادة الاستخدام.' : 'Reusable Schema components rendered from PHP.')
                    ->schema([
                        Grid::make(['default' => 1, 'md' => 2])->schema([
                            Group::make([
                                Text::make($ar ? 'نص مساعد' : 'Supporting text')
                                    ->color('gray')
                                    ->icon('heroicon-o-information-circle'),
                                UnorderedList::make([
                                    Text::make($ar ? 'إثبات الهوية' : 'Proof of identity'),
                                    Text::make($ar ? 'إثبات العنوان' : 'Proof of address'),
                                ]),
                                Flex::make([
                                    Icon::make('heroicon-o-check-circle')
                                        ->color('success')
                                        ->extraAttributes(['aria-label' => $ar ? 'مكتمل' : 'Complete']),
                                    Text::make($ar ? 'تم التحقق' : 'Verified')
                                        ->color('success')
                                        ->weight('medium'),
                                ])->alignCenter(),
                            ])->extraAttributes(['class' => 'dga-layouts__primitive-group']),
                            Group::make([
                                FusedGroup::make([
                                    TextInput::make('first_name')
                                        ->label($ar ? 'الاسم الأول' : 'First name')
                                        ->placeholder($ar ? 'الاسم الأول' : 'First name'),
                                    TextInput::make('last_name')
                                        ->label($ar ? 'اسم العائلة' : 'Last name')
                                        ->placeholder($ar ? 'اسم العائلة' : 'Last name'),
                                ])->label($ar ? 'الاسم الكامل' : 'Full name')->columns(2),
                                Image::make(
                                    'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2248%22 height=%2248%22 viewBox=%220 0 48 48%22%3E%3Crect width=%2248%22 height=%2248%22 rx=%2224%22 fill=%22%231b8354%22/%3E%3Cpath d=%22M14 25.5 21 32l14-16%22 stroke=%22white%22 stroke-width=%224%22 fill=%22none%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22/%3E%3C/svg%3E',
                                    $ar ? 'صورة تحقق' : 'Verification image',
                                )->imageSize(48),
                                Html::make($ar
                                    ? '<p class="text-sm text-gray-600 dark:text-gray-300">HTML دلالي صغير ضمن Schema.</p>'
                                    : '<p class="text-sm text-gray-600 dark:text-gray-300">A small semantic HTML fragment in a Schema.</p>'),
                            ])->extraAttributes(['class' => 'dga-layouts__primitive-group']),
                        ]),
                    ]),

                Section::make($ar ? 'أنواع المعلومات' : 'Infolist entry types')
                    ->icon('heroicon-o-document-text')
                    ->description($ar ? 'أمثلة على جميع أنواع الإدخالات الأصلية المتاحة.' : 'Examples of every native infolist entry type available in this panel.')
                    ->schema([
                        Grid::make(['default' => 1, 'md' => 2])->schema([
                            TextEntry::make('reference')
                                ->label($ar ? 'رقم الطلب' : 'Request reference')
                                ->state('REQ-2049')
                                ->badge()
                                ->color('primary'),
                            IconEntry::make('verified')
                                ->label($ar ? 'التحقق' : 'Verification')
                                ->state(true)
                                ->boolean()
                                ->trueIcon('heroicon-o-check-circle')
                                ->trueColor('success')
                                ->falseIcon('heroicon-o-x-circle')
                                ->falseColor('danger'),
                            ImageEntry::make('avatar')
                                ->label($ar ? 'الصورة' : 'Image entry')
                                ->state('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2264%22 height=%2264%22 viewBox=%220 0 64 64%22%3E%3Crect width=%2264%22 height=%2264%22 rx=%2232%22 fill=%22%23d9f2e5%22/%3E%3Ccircle cx=%2232%22 cy=%2225%22 r=%2211%22 fill=%22%231b8354%22/%3E%3Cpath d=%22M14 55c2-11 9-17 18-17s16 6 18 17%22 fill=%22%231b8354%22/%3E%3C/svg%3E')
                                ->alt($ar ? 'صورة المستفيد' : 'Applicant avatar')
                                ->circular()
                                ->imageSize(64),
                            ColorEntry::make('brand_color')
                                ->label($ar ? 'لون العلامة' : 'Brand color')
                                ->state('#1b8354')
                                ->copyable(),
                            KeyValueEntry::make('metadata')
                                ->label($ar ? 'بيانات إضافية' : 'Metadata')
                                ->state($ar
                                    ? ['القناة' => 'البوابة', 'الأولوية' => 'عادية']
                                    : ['Channel' => 'Portal', 'Priority' => 'Normal']),
                            RepeatableEntry::make('contacts')
                                ->label($ar ? 'جهات الاتصال' : 'Contacts')
                                ->state([
                                    ['name' => $ar ? 'الدعم' : 'Support', 'primary' => true],
                                    ['name' => $ar ? 'الامتثال' : 'Compliance', 'primary' => false],
                                ])
                                ->schema([
                                    TextEntry::make('name')->label($ar ? 'الفريق' : 'Team'),
                                    IconEntry::make('primary')->label($ar ? 'أساسي' : 'Primary')->boolean(),
                                ])
                                ->columns(2),
                            CodeEntry::make('payload')
                                ->label($ar ? 'الحمولة' : 'Payload')
                                ->state(['status' => 'approved', 'score' => 0.98])
                                ->columnSpanFull(),
                            ViewEntry::make('view_entry')
                                ->label($ar ? 'إدخال عرض مخصص' : 'View entry')
                                ->state($ar ? 'يُعرض من قالب ViewEntry' : 'Rendered by a ViewEntry template')
                                ->view('theme-entry'),
                        ]),
                    ]),

                Section::make($ar ? 'علامات تبويب أفقية' : 'Horizontal tabs')
                    ->schema([
                        Tabs::make('horizontal_tabs')
                            ->label($ar ? 'تفاصيل الطلب' : 'Request details')
                            ->persistTabInQueryString('layout-tab')
                            ->tabs([
                                Tab::make($ar ? 'الملخص' : 'Summary')
                                    ->icon('heroicon-o-document-check')
                                    ->schema([
                                        TextEntry::make('summary')
                                            ->label($ar ? 'الحالة' : 'Status')
                                            ->state($ar ? 'جاهز للمراجعة' : 'Ready for review')
                                            ->badge()
                                            ->color('success'),
                                    ]),
                                Tab::make($ar ? 'الملاحظات' : 'Notes')
                                    ->icon('heroicon-o-chat-bubble-left-ellipsis')
                                    ->schema([
                                        TextEntry::make('notes_preview')
                                            ->label($ar ? 'ملاحظة' : 'Note')
                                            ->state($ar ? 'المستندات مكتملة.' : 'Documents are complete.')
                                            ->prose(),
                                    ]),
                            ]),
                    ]),

                Section::make($ar ? 'علامات تبويب عمودية' : 'Vertical tabs')
                    ->schema([
                        Tabs::make('vertical_tabs')
                            ->vertical()
                            ->tabs([
                                Tab::make($ar ? 'المعلومات' : 'Information')
                                    ->icon('heroicon-o-identification')
                                    ->schema([
                                        TextEntry::make('owner')
                                            ->label($ar ? 'المالك' : 'Owner')
                                            ->state(ThemeSamples::accountName($ar)),
                                    ]),
                                Tab::make($ar ? 'الإعدادات' : 'Settings')
                                    ->icon('heroicon-o-adjustments-horizontal')
                                    ->schema([
                                        IconEntry::make('alerts')
                                            ->label($ar ? 'التنبيهات' : 'Alerts')
                                            ->state(true)
                                            ->boolean(),
                                    ]),
                            ]),
                    ]),

                Section::make($ar ? 'نموذج متعدد الخطوات' : 'Wizard form')
                    ->description($ar ? 'تنقّل بلوحة المفاتيح بين الخطوات.' : 'Move through the steps with the keyboard or pointer.')
                    ->schema([
                        Wizard::make([
                            Step::make($ar ? 'البيانات' : 'Details')
                                ->icon('heroicon-o-user')
                                ->description($ar ? 'بيانات صاحب الطلب' : 'Applicant details')
                                ->schema([
                                    Fieldset::make($ar ? 'صاحب الطلب' : 'Applicant')
                                        ->schema([
                                            TextInput::make('applicant')
                                                ->label($ar ? 'الاسم' : 'Name')
                                                ->required(),
                                            Select::make('service')
                                                ->label($ar ? 'الخدمة' : 'Service')
                                                ->options(ThemeSamples::services($ar))
                                                ->required(),
                                        ]),
                                ]),
                            Step::make($ar ? 'المراجعة' : 'Review')
                                ->icon('heroicon-o-check-badge')
                                ->description($ar ? 'تحقق قبل الإرسال' : 'Check before sending')
                                ->schema([
                                    Grid::make(2)->schema([
                                        DatePicker::make('submitted_at')
                                            ->label($ar ? 'تاريخ التقديم' : 'Submission date'),
                                        Toggle::make('notify')
                                            ->label($ar ? 'إرسال تحديثات' : 'Send updates'),
                                    ]),
                                    Checkbox::make('terms')
                                        ->label($ar ? 'أوافق على شروط المعالجة' : 'I agree to the processing terms')
                                        ->required(),
                                ]),
                        ])->submitAction($ar ? 'إرسال الطلب' : 'Submit request'),
                    ]),

                Section::make($ar ? 'إجراءات وروابط' : 'Actions and links')
                    ->schema([
                        Actions::make([
                            Action::make('approve')
                                ->label($ar ? 'اعتماد' : 'Approve')
                                ->icon('heroicon-o-check')
                                ->color('success')
                                ->action('approveLayout'),
                            Action::make('details')
                                ->label($ar ? 'التفاصيل' : 'Details')
                                ->icon('heroicon-o-arrow-top-right-on-square')
                                ->link()
                                ->url('#layout-guide'),
                            Action::make('settings')
                                ->label($ar ? 'الإعدادات' : 'Settings')
                                ->icon('heroicon-o-cog-6-tooth')
                                ->iconButton()
                                ->color('gray')
                                ->tooltip($ar ? 'فتح الإعدادات' : 'Open settings')
                                ->action('showLayoutNotice'),
                            ActionGroup::make([
                                Action::make('archive')
                                    ->label($ar ? 'أرشفة' : 'Archive')
                                    ->color('warning')
                                    ->action('showLayoutNotice'),
                                Action::make('remove')
                                    ->label($ar ? 'حذف' : 'Delete')
                                    ->color('danger')
                                    ->requiresConfirmation()
                                    ->action('showLayoutNotice'),
                            ])
                                ->label($ar ? 'المزيد' : 'More')
                                ->icon('heroicon-o-ellipsis-horizontal')
                                ->button(),
                        ]),
                    ]),

                EmptyState::make($ar ? 'لا توجد مرفقات' : 'No attachments yet')
                    ->description($ar ? 'ستظهر الملفات هنا بعد رفعها.' : 'Uploaded files will appear here.')
                    ->icon('heroicon-o-paper-clip')
                    ->iconColor('gray')
                    ->footer([
                        Action::make('upload')
                            ->label($ar ? 'إضافة ملف' : 'Add a file')
                            ->icon('heroicon-o-plus')
                            ->color('primary')
                            ->action('showLayoutNotice'),
                    ]),

                Section::make($ar ? 'مجموعة حقول' : 'Field group')
                    ->id('layout-guide')
                    ->schema([
                        Group::make([
                            Textarea::make('description')
                                ->label($ar ? 'وصف مختصر' : 'Short description')
                                ->rows(2),
                            Text::make($ar ? 'يمكن استخدام Group وGrid وFlex معًا.' : 'Group, Grid and Flex can be composed together.')
                                ->color('gray')
                                ->size('sm'),
                        ]),
                    ]),
            ]);
    }

    public function approveLayout(): void
    {
        Notification::make()
            ->title($this->lang === 'ar' ? 'تم اعتماد المعاينة' : 'Preview approved')
            ->success()
            ->color('success')
            ->send();
    }

    public function showLayoutNotice(): void
    {
        Notification::make()
            ->title($this->lang === 'ar' ? 'هذا إجراء تجريبي' : 'This is a preview action')
            ->info()
            ->send();
    }

    public static function getNavigationUrl(): string
    {
        return self::getUrl(['lang' => app()->getLocale()]);
    }

    public function getTitle(): string
    {
        return $this->lang === 'ar' ? 'تخطيطات Filament الأصلية' : 'Native Filament layouts';
    }
}
