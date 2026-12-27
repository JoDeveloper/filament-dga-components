<?php

declare(strict_types=1);

namespace Workbench;

use Filament\Actions\Action;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\CodeEditor;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\ModalTableSelect;
use Filament\Forms\Components\OneTimeCodeInput;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Slider;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\QueryBuilder\Constraints\TextConstraint;
use Filament\QueryBuilder\Forms\Components\RuleBuilder;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Livewire\Attributes\Locked;

/**
 * Development-only native Filament field gallery for the optional DGA panel theme.
 *
 * This page deliberately uses Filament's own fields and schema components. It has
 * no model, database connection, external request, or persistence side effect.
 */
final class ThemeFields extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected string $view = 'theme-fields';

    protected static ?string $slug = 'fields';

    protected static bool $shouldRegisterNavigation = false;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-adjustments-horizontal';

    public array $data = [];

    public string $notice = '';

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
        $this->form->fill($this->seedState());
    }

    public function form(Schema $schema): Schema
    {
        $ar = $this->lang === 'ar';

        return $schema
            ->statePath('data')
            ->components([
                Tabs::make($ar ? 'معرض الحقول' : 'Field gallery')
                    ->id('theme-fields-tabs')
                    ->tabs([
                        Tab::make($ar ? 'الأساسية' : 'Core')
                            ->id('core-fields')
                            ->icon('heroicon-o-pencil-square')
                            ->schema([
                                Section::make($ar ? 'الهوية والطلب' : 'Identity and request')
                                    ->description($ar ? 'حقول النصوص، البريد، الأرقام، والتاريخ.' : 'Text, email, numeric, and date fields.')
                                    ->schema([
                                        Grid::make(2)->schema([
                                            TextInput::make('reference')
                                                ->label($ar ? 'رقم الطلب' : 'Request reference')
                                                ->placeholder($ar ? 'مثال: 2048' : 'Example: 2048')
                                                ->required()
                                                ->maxLength(20)
                                                ->prefixIcon('heroicon-o-hashtag'),
                                            TextInput::make('applicant')
                                                ->label($ar ? 'اسم المستفيد' : 'Applicant name')
                                                ->required()
                                                ->validationMessages(['required' => $ar ? 'أدخل اسم المستفيد.' : 'Enter the applicant name.'])
                                                ->maxLength(120)
                                                ->prefixIcon('heroicon-o-user'),
                                            TextInput::make('email')
                                                ->label($ar ? 'البريد الإلكتروني' : 'Email address')
                                                ->email()
                                                ->required()
                                                ->prefixIcon('heroicon-o-envelope'),
                                            TextInput::make('phone')
                                                ->label($ar ? 'رقم الجوال' : 'Mobile number')
                                                ->tel()
                                                ->inputMode('tel')
                                                ->prefix('+966'),
                                            TextInput::make('case_value')
                                                ->label($ar ? 'قيمة المعاملة' : 'Transaction value')
                                                ->numeric()
                                                ->prefix('SAR')
                                                ->minValue(0),
                                            TextInput::make('reference_url')
                                                ->label($ar ? 'رابط مرجعي' : 'Reference URL')
                                                ->url()
                                                ->suffixIcon('heroicon-o-arrow-top-right-on-square'),
                                        ]),
                                        Textarea::make('summary')
                                            ->label($ar ? 'ملخص الطلب' : 'Request summary')
                                            ->rows(3)
                                            ->maxLength(300)
                                            ->autosize(),
                                        Placeholder::make('field_state_hint')
                                            ->label($ar ? 'حالة المعاينة' : 'Preview state')
                                            ->content($ar ? 'بيانات تجريبية فقط — لا يتم حفظ أي شيء.' : 'Sample data only — nothing is persisted.'),
                                        Hidden::make('fixture_key')->default('theme-fields'),
                                    ]),
                            ]),
                        Tab::make($ar ? 'الاختيارات والتفاعل' : 'Choices and interaction')
                            ->id('choice-fields')
                            ->icon('heroicon-o-list-bullet')
                            ->schema([
                                Section::make($ar ? 'اختيارات متقدمة' : 'Advanced choices')
                                    ->description($ar ? 'اختيارات أصلية، قابلة للبحث، ومتعددة.' : 'Native, searchable, and multi-select controls.')
                                    ->schema([
                                        Grid::make(2)->schema([
                                            Select::make('service')
                                                ->label($ar ? 'الخدمة' : 'Service')
                                                ->options($this->services($ar))
                                                ->searchable()
                                                ->preload()
                                                ->native(false)
                                                ->required(),
                                            Select::make('related_services')
                                                ->label($ar ? 'خدمات مرتبطة' : 'Related services')
                                                ->options($this->services($ar))
                                                ->multiple()
                                                ->searchable()
                                                ->preload()
                                                ->native(false),
                                            ModalTableSelect::make('service_record')
                                                ->label($ar ? 'اختيار من جدول' : 'Choose from table')
                                                ->placeholder($ar ? 'افتح الجدول لاختيار خدمة' : 'Open the table to choose a service')
                                                ->tableConfiguration(ThemeFieldOptionsTable::class)
                                                ->tableArguments(['lang' => $this->lang])
                                                ->getOptionLabelUsing(fn ($value) => ThemeSamples::services($ar)[$value] ?? null),
                                            OneTimeCodeInput::make('verification_code')
                                                ->label($ar ? 'رمز التحقق' : 'Verification code')
                                                ->length(6)
                                                ->helperText($ar ? 'حقل رمز مؤقت للعرض فقط.' : 'One-time code field for preview only.'),
                                        ]),
                                        CheckboxList::make('channels')
                                            ->label($ar ? 'قنوات التواصل' : 'Contact channels')
                                            ->options([
                                                'email' => $ar ? 'البريد الإلكتروني' : 'Email',
                                                'sms' => $ar ? 'رسالة نصية' : 'SMS',
                                                'portal' => $ar ? 'البوابة الرقمية' : 'Digital portal',
                                            ])
                                            ->searchable()
                                            ->columns(3),
                                        Grid::make(2)->schema([
                                            Radio::make('priority')
                                                ->label($ar ? 'الأولوية' : 'Priority')
                                                ->options([
                                                    'normal' => $ar ? 'عادية' : 'Normal',
                                                    'high' => $ar ? 'عالية' : 'High',
                                                    'urgent' => $ar ? 'عاجلة' : 'Urgent',
                                                ])
                                                ->inline(),
                                            ToggleButtons::make('status')
                                                ->label($ar ? 'الحالة' : 'Status')
                                                ->options([
                                                    'draft' => $ar ? 'مسودة' : 'Draft',
                                                    'review' => $ar ? 'مراجعة' : 'Review',
                                                    'approved' => $ar ? 'معتمد' : 'Approved',
                                                ])
                                                ->inline()
                                                ->grouped(),
                                        ]),
                                        Grid::make(2)->schema([
                                            Checkbox::make('consent')
                                                ->label($ar ? 'أوافق على معالجة البيانات' : 'I agree to data processing')
                                                ->required(),
                                            Toggle::make('notify')
                                                ->label($ar ? 'إرسال تحديثات الحالة' : 'Send status updates')
                                                ->onColor('success')
                                                ->default(true),
                                        ]),
                                    ]),
                                Section::make($ar ? 'المدى واللون' : 'Range and colour')
                                    ->schema([
                                        Slider::make('priority_score')
                                            ->label($ar ? 'درجة الأولوية' : 'Priority score')
                                            ->range(0, 100)
                                            ->step(5)
                                            ->tooltips()
                                            ->pips()
                                            ->fillTrack()
                                            ->default(75),
                                        ColorPicker::make('accent_color')
                                            ->label($ar ? 'لون العلامة' : 'Accent colour')
                                            ->default('#116B46')
                                            ->format('hex'),
                                    ]),
                            ]),
                        Tab::make($ar ? 'التاريخ والوسائط' : 'Dates and media')
                            ->id('media-fields')
                            ->icon('heroicon-o-paper-clip')
                            ->schema([
                                Section::make($ar ? 'التقويم والوقت' : 'Calendar and time')
                                    ->schema([
                                        Grid::make(3)->schema([
                                            DatePicker::make('submitted_at')
                                                ->label($ar ? 'تاريخ التقديم' : 'Submission date')
                                                ->native(false)
                                                ->displayFormat('Y-m-d')
                                                ->required(),
                                            DateTimePicker::make('appointment_at')
                                                ->label($ar ? 'موعد المراجعة' : 'Review appointment')
                                                ->native(false)
                                                ->seconds(false),
                                            TimePicker::make('contact_time')
                                                ->label($ar ? 'وقت التواصل' : 'Contact time')
                                                ->native(false)
                                                ->seconds(false),
                                        ]),
                                    ]),
                                Section::make($ar ? 'الملفات والمحررات' : 'Uploads and editors')
                                    ->description($ar ? 'الملفات مؤقتة في هذه المعاينة ولا تُحفظ.' : 'Uploads are temporary in this preview and are never saved.')
                                    ->schema([
                                        FileUpload::make('attachments')
                                            ->label($ar ? 'المرفقات' : 'Attachments')
                                            ->multiple()
                                            ->maxFiles(3)
                                            ->maxSize(5120)
                                            ->acceptedFileTypes(['application/pdf', 'image/png', 'image/jpeg'])
                                            ->panelLayout('grid')
                                            ->helperText($ar ? 'PDF أو PNG أو JPG، بحد أقصى 5 ميجابايت للملف.' : 'PDF, PNG, or JPG; maximum 5 MB per file.'),
                                        Grid::make(2)->schema([
                                            MarkdownEditor::make('notes')
                                                ->label($ar ? 'ملاحظات Markdown' : 'Markdown notes')
                                                ->toolbarButtons(['bold', 'italic', 'heading', 'bulletList', 'orderedList', 'link', 'undo', 'redo'])
                                                ->columnSpanFull(),
                                            RichEditor::make('details')
                                                ->label($ar ? 'تفاصيل منسقة' : 'Rich details')
                                                ->toolbarButtons(['bold', 'italic', 'underline', 'link', 'bulletList', 'orderedList', 'blockquote', 'undo', 'redo'])
                                                ->columnSpanFull(),
                                        ]),
                                        CodeEditor::make('policy_snippet')
                                            ->label($ar ? 'مثال كود للسياسة' : 'Policy code example')
                                            ->language('php')
                                            ->helperText($ar ? 'محرر كسول التحميل لا ينفذ الكود.' : 'Lazy-loaded editor; the code is never executed.'),
                                    ]),
                            ]),
                        Tab::make($ar ? 'البيانات المركبة' : 'Complex data')
                            ->id('complex-fields')
                            ->icon('heroicon-o-rectangle-stack')
                            ->schema([
                                Section::make($ar ? 'الوسوم والبيانات الوصفية' : 'Tags and metadata')
                                    ->schema([
                                        TagsInput::make('tags')
                                            ->label($ar ? 'الوسوم' : 'Tags')
                                            ->separator(',')
                                            ->suggestions($ar ? ['عاجل', 'ترخيص', 'مراجعة'] : ['urgent', 'licence', 'review'])
                                            ->reorderable(),
                                        KeyValue::make('metadata')
                                            ->label($ar ? 'بيانات وصفية' : 'Metadata')
                                            ->keyLabel($ar ? 'المفتاح' : 'Key')
                                            ->valueLabel($ar ? 'القيمة' : 'Value')
                                            ->reorderable(),
                                    ]),
                                Fieldset::make($ar ? 'جهات الاتصال' : 'Contacts')
                                    ->schema([
                                        Repeater::make('contacts')
                                            ->label($ar ? 'جهات الاتصال' : 'Contact people')
                                            ->schema([
                                                TextInput::make('name')
                                                    ->label($ar ? 'الاسم' : 'Name')
                                                    ->required(),
                                                TextInput::make('role')
                                                    ->label($ar ? 'الدور' : 'Role'),
                                                TextInput::make('email')
                                                    ->label($ar ? 'البريد' : 'Email')
                                                    ->email(),
                                            ])
                                            ->columns(3)
                                            ->itemLabel(fn (array $state): ?string => $state['name'] ?? null)
                                            ->addActionLabel($ar ? 'إضافة جهة اتصال' : 'Add contact')
                                            ->collapsible()
                                            ->reorderableWithButtons(),
                                    ]),
                                Section::make($ar ? 'مسار المعالجة' : 'Processing workflow')
                                    ->schema([
                                        Builder::make('workflow')
                                            ->label($ar ? 'خطوات المعالجة' : 'Processing steps')
                                            ->blocks([
                                                Block::make('review')
                                                    ->label($ar ? 'مراجعة' : 'Review')
                                                    ->schema([
                                                        TextInput::make('title')
                                                            ->label($ar ? 'عنوان الخطوة' : 'Step title')
                                                            ->required(),
                                                        Textarea::make('instruction')
                                                            ->label($ar ? 'التعليمات' : 'Instruction')
                                                            ->rows(2),
                                                    ]),
                                                Block::make('approval')
                                                    ->label($ar ? 'اعتماد' : 'Approval')
                                                    ->schema([
                                                        Select::make('approver')
                                                            ->label($ar ? 'المعتمد' : 'Approver')
                                                            ->options($ar ? ['director' => 'مدير الإدارة', 'owner' => 'مالك الخدمة'] : ['director' => 'Department director', 'owner' => 'Service owner'])
                                                            ->required(),
                                                    ]),
                                            ])
                                            ->blockNumbers()
                                            ->collapsible()
                                            ->addActionLabel($ar ? 'إضافة خطوة' : 'Add step'),
                                        RuleBuilder::make('conditions')
                                            ->label($ar ? 'شروط الطلب' : 'Request conditions')
                                            ->extraAttributes(['data-testid' => 'conditions'])
                                            ->constraints([
                                                TextConstraint::make('reference')->label($ar ? 'رقم الطلب' : 'Reference'),
                                            ]),
                                    ]),
                                Section::make($ar ? 'للقراءة فقط' : 'Read-only state')
                                    ->schema([
                                        Grid::make(2)->schema([
                                            TextInput::make('system_status')
                                                ->label($ar ? 'حالة النظام' : 'System status')
                                                ->default($ar ? 'جاهز للمعاينة' : 'Ready for preview')
                                                ->disabled(),
                                            TextInput::make('last_updated')
                                                ->label($ar ? 'آخر تحديث' : 'Last updated')
                                                ->default(now()->format('Y-m-d H:i'))
                                                ->disabled(),
                                        ]),
                                    ]),
                            ]),
                    ])
                    ->persistTabInQueryString(),
            ]);
    }

    public function save(): void
    {
        $this->form->getState();
        $this->notice = $this->lang === 'ar'
            ? 'تم التحقق من النموذج التجريبي بنجاح. لم يتم حفظ أي بيانات.'
            : 'The sample form passed validation. No data was saved.';

        Notification::make()
            ->title($this->notice)
            ->success()
            ->send();
    }

    public function resetGallery(): void
    {
        $this->resetValidation();
        $this->form->fill($this->seedState());
        $this->notice = '';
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

    public function getTitle(): string
    {
        return $this->lang === 'ar' ? 'معرض حقول Filament' : 'Filament field gallery';
    }

    /** @return array<string, mixed> */
    protected function seedState(): array
    {
        $ar = $this->lang === 'ar';

        return [
            'reference' => '2048',
            'applicant' => $ar ? 'سارة محمد القحطاني' : 'Sara Al-Qahtani',
            'email' => 'sara@example.test',
            'phone' => '501234567',
            'case_value' => 12500,
            'reference_url' => 'https://example.test/requests/2048',
            'summary' => $ar ? 'طلب تجريبي لمراجعة ترخيص خدمة رقمية.' : 'Sample request for a digital service licence review.',
            'fixture_key' => 'theme-fields',
            'service' => 'licence',
            'related_services' => ['permit'],
            'service_record' => null,
            'verification_code' => '204816',
            'channels' => ['email', 'portal'],
            'priority' => 'high',
            'status' => 'review',
            'consent' => true,
            'notify' => true,
            'priority_score' => 75,
            'accent_color' => '#116B46',
            'submitted_at' => today()->toDateString(),
            'appointment_at' => now()->addDays(2)->setTime(10, 30)->format('Y-m-d H:i'),
            'contact_time' => '10:30',
            'attachments' => [],
            'notes' => $ar ? 'يرجى مراجعة **المستندات** قبل الاعتماد.' : 'Please review the **documents** before approval.',
            'details' => $ar ? '<p>تفاصيل الطلب التجريبي.</p>' : '<p>Details for the sample request.</p>',
            'policy_snippet' => "return ['status' => 'review'];",
            'tags' => $ar ? ['ترخيص', 'مراجعة'] : ['licence', 'review'],
            'metadata' => [
                $ar ? 'المالك' : 'owner' => $ar ? 'إدارة الخدمات' : 'Service operations',
                $ar ? 'القناة' : 'channel' => $ar ? 'البوابة الرقمية' : 'Digital portal',
            ],
            'contacts' => [
                ['name' => $ar ? 'محمد العتيبي' : 'Mohammed Al-Otaibi', 'role' => $ar ? 'مالك الخدمة' : 'Service owner', 'email' => 'owner@example.test'],
                ['name' => $ar ? 'نورة الحربي' : 'Noura Al-Harbi', 'role' => $ar ? 'مراجع' : 'Reviewer', 'email' => 'reviewer@example.test'],
            ],
            'workflow' => [
                ['type' => 'review', 'title' => $ar ? 'مراجعة المستندات' : 'Review documents', 'instruction' => $ar ? 'تحقق من اكتمال الملفات.' : 'Check that all files are complete.'],
                ['type' => 'approval', 'approver' => 'owner'],
            ],
            'system_status' => $ar ? 'جاهز للمعاينة' : 'Ready for preview',
            'last_updated' => now()->format('Y-m-d H:i'),
        ];
    }

    /** @return array<string, string> */
    protected function services(bool $ar): array
    {
        return $ar
            ? ['licence' => 'إصدار ترخيص', 'permit' => 'تصريح رقمي', 'consultation' => 'استشارة', 'complaint' => 'بلاغ']
            : ['licence' => 'Issue a licence', 'permit' => 'Digital permit', 'consultation' => 'Consultation', 'complaint' => 'Complaint'];
    }
}
