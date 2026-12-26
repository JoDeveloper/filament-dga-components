# Working examples · أمثلة عملية

[Documentation](README.md) / [PHP API](php-api.md) / [Examples for all 70 components](#catalog)

Use these recipes to combine components. For a single control, choose a [component below](#catalog) and open its Arabic or English example.

تشرح الأمثلة كيفية الجمع بين المكوّنات. للاطّلاع على مكوّن واحد، انتقل إلى [الفهرس](#catalog) واختر لغة المثال.

> **Unofficial community project · مشروع مستقل غير رسمي**
>
> This package is independent of the Saudi Digital Government Authority. لم تصدر هيئة الحكومة الرقمية هذه الحزمة ولم تعتمدها.

## Preview a field value · معاينة اسم المستفيد

Place the imports at the top of a Filament resource. Put the schema expression in its `form()` method. The field sends an update when it loses focus. The tag reads the same form state.

ضع أسطر الاستيراد في بداية ملف المورد. عند مغادرة حقل الاسم يرسل Livewire القيمة، ويقرأها الوسم من حالة النموذج نفسها.

```php
use Filament\Schemas\Components\Utilities\Get;
use FilamentDga\Components\DgaTag;
use FilamentDga\Components\DgaTextInput;

return $schema->components([
    DgaTextInput::make('name')
        ->label('اسم المستفيد')
        ->required()
        ->maxLength(255)
        ->live(onBlur: true),

    DgaTag::make('preview')
        ->content(fn (Get $get) => $get('name') ?: '—'),
]);
```

Try entering a name and pressing Tab. The dash should change to the name. A display component renders inside its parent without a separate Livewire instance.

## Submit a plain form · إرسال نموذج Blade

Load the [standalone layout](architecture.md#standalone-layout) once. Replace `/applications` with the application’s POST route. Validate `city` against the allowed option keys on the server.

أضف ملفات الحزمة إلى القالب مرة واحدة. استبدل مسار الإرسال بمسار تطبيقك وتحقّق على الخادم من أن المدينة ضمن الخيارات المتاحة.

```blade
<x-dga::dga-provider locale="en" dir="ltr">
    <form method="post" action="/applications">
        @csrf
        <x-dga::select
            name="city"
            label="City"
            :options="['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah']"
            required
        />
        <x-dga::button type="submit">Submit request</x-dga::button>
    </form>
</x-dga::dga-provider>
```

## Bind a Livewire view · ربط قالب Livewire

Declare the property on the parent component. Use a single root element for its view. The preview changes after the name field loses focus.

عرّف الخاصية في مكوّن Livewire الأب وضع المثال داخل قالب المكوّن. تعرض المعاينة الاسم بعد انتقال التركيز إلى عنصر آخر.

```php
public string $name = '';
```

```blade
<x-dga::dga-provider locale="ar" dir="rtl" mode="dark">
    <x-dga::text-input label="اسم المستفيد" wire:model.blur="name" />
    <x-dga::tag>{{ $name ?: '—' }}</x-dga::tag>
</x-dga::dga-provider>
```

For uploads, add Livewire’s `WithFileUploads` trait and apply server-side validation. For controls with events, use the event name shown beside the component’s Blade sample.

## Confirm an action · تأكيد إجراء

Add the action to a Filament action list. This demo sends feedback only. Authorize the operation and save the record before sending a success notification in a real application.

أضف الإجراء إلى قائمة إجراءات Filament. يرسل المثال إشعارًا فقط. في التطبيق الفعلي تحقّق من الصلاحية واحفظ السجل قبل إعلان النجاح.

```php
use FilamentDga\Components\DgaButton;
use FilamentDga\Components\DgaNotificationToast;

DgaButton::make('review')
    ->label('Review request')
    ->requiresConfirmation()
    ->action(fn () => DgaNotificationToast::make()
        ->title('Review confirmed')
        ->success()
        ->send());
```

For queued delivery and separate regions, see [notification stores](notifications-and-tags.md). For Escape and focus return, see [dialogs and menus](overlays.md).

<a id="catalog"></a>

## Examples for all 70 components · أمثلة المكوّنات السبعين

Each link opens the corresponding PHP and Blade examples, plus the binding, defaults and keyboard check.

يفتح كل رابط مثالَي PHP وBlade مع طريقة الربط والقيم الافتراضية وفحص الوصول.

<!-- catalog:start -->

### Form inputs · حقول النماذج

- <a id="checkbox"></a> [Checkbox](components.en.md#checkbox) · [مربع اختيار](components.ar.md#checkbox)
- <a id="chip"></a> [Chip](components.en.md#chip) · [شريحة](components.ar.md#chip)
- <a id="date-picker"></a> [DatePicker](components.en.md#date-picker) · [منتقي التاريخ](components.ar.md#date-picker)
- <a id="date-range-picker"></a> [DateRangePicker](components.en.md#date-range-picker) · [منتقي نطاق التاريخ](components.ar.md#date-range-picker)
- <a id="dropdown"></a> [Dropdown](components.en.md#dropdown) · [قائمة منسدلة](components.ar.md#dropdown)
- <a id="field"></a> [Field](components.en.md#field) · [مجموعة الحقل](components.ar.md#field)
- <a id="file-upload"></a> [FileUpload](components.en.md#file-upload) · [رفع الملفات](components.ar.md#file-upload)
- <a id="input-otp"></a> [InputOTP](components.en.md#input-otp) · [رمز تحقق](components.ar.md#input-otp)
- <a id="number-input"></a> [NumberInput](components.en.md#number-input) · [حقل رقمي](components.ar.md#number-input)
- <a id="radio"></a> [Radio](components.en.md#radio) · [زر اختيار](components.ar.md#radio)
- <a id="rating"></a> [Rating](components.en.md#rating) · [تقييم](components.ar.md#rating)
- <a id="search-box"></a> [SearchBox](components.en.md#search-box) · [مربع بحث](components.ar.md#search-box)
- <a id="select"></a> [Select](components.en.md#select) · [قائمة اختيار](components.ar.md#select)
- <a id="slider"></a> [Slider](components.en.md#slider) · [شريط تمرير](components.ar.md#slider)
- <a id="switch"></a> [Switch](components.en.md#switch) · [مفتاح تبديل](components.ar.md#switch)
- <a id="tag-input"></a> [TagInput](components.en.md#tag-input) · [حقل الوسوم](components.ar.md#tag-input)
- <a id="text-input"></a> [TextInput](components.en.md#text-input) · [حقل نصي](components.ar.md#text-input)
- <a id="textarea"></a> [Textarea](components.en.md#textarea) · [منطقة نصية](components.ar.md#textarea)

### Actions & buttons · الأزرار والإجراءات

- <a id="button"></a> [Button](components.en.md#button) · [زر](components.ar.md#button)
- <a id="content-switcher"></a> [ContentSwitcher](components.en.md#content-switcher) · [مبدل المحتوى](components.ar.md#content-switcher)
- <a id="floating-button"></a> [FloatingButton](components.en.md#floating-button) · [زر عائم](components.ar.md#floating-button)
- <a id="link"></a> [Link](components.en.md#link) · [رابط](components.ar.md#link)
- <a id="toggle"></a> [Toggle](components.en.md#toggle) · [زر تبديل](components.ar.md#toggle)

### Navigation · التنقّل

- <a id="accordion"></a> [Accordion](components.en.md#accordion) · [أكورديون](components.ar.md#accordion)
- <a id="breadcrumb"></a> [Breadcrumb](components.en.md#breadcrumb) · [مسار تنقل](components.ar.md#breadcrumb)
- <a id="carousel"></a> [Carousel](components.en.md#carousel) · [معرض متحرك](components.ar.md#carousel)
- <a id="collapsible"></a> [Collapsible](components.en.md#collapsible) · [عنصر قابل للطي](components.ar.md#collapsible)
- <a id="pagination"></a> [Pagination](components.en.md#pagination) · [ترقيم صفحات](components.ar.md#pagination)
- <a id="progress-indicator"></a> [ProgressIndicator](components.en.md#progress-indicator) · [مؤشر خطوات](components.ar.md#progress-indicator)
- <a id="scroll-area"></a> [ScrollArea](components.en.md#scroll-area) · [منطقة تمرير](components.ar.md#scroll-area)
- <a id="tabs"></a> [Tabs](components.en.md#tabs) · [تبويبات](components.ar.md#tabs)

### Overlays · النوافذ والقوائم

- <a id="command"></a> [Command](components.en.md#command) · [لوحة أوامر](components.ar.md#command)
- <a id="drawer"></a> [Drawer](components.en.md#drawer) · [لوح جانبي](components.ar.md#drawer)
- <a id="dropdown-menu"></a> [DropdownMenu](components.en.md#dropdown-menu) · [قائمة إجراءات](components.ar.md#dropdown-menu)
- <a id="filtration"></a> [Filtration](components.en.md#filtration) · [لوح تصفية](components.ar.md#filtration)
- <a id="menubar"></a> [Menubar](components.en.md#menubar) · [شريط قوائم](components.ar.md#menubar)
- <a id="modal"></a> [Modal](components.en.md#modal) · [نافذة حوار](components.ar.md#modal)
- <a id="popover"></a> [Popover](components.en.md#popover) · [لوح منبثق](components.ar.md#popover)
- <a id="slideout-menu"></a> [SlideoutMenu](components.en.md#slideout-menu) · [قائمة منزلقة](components.ar.md#slideout-menu)

### Feedback · التنبيهات وحالات الانتظار

- <a id="empty-state"></a> [EmptyState](components.en.md#empty-state) · [حالة فارغة](components.ar.md#empty-state)
- <a id="inline-alert"></a> [InlineAlert](components.en.md#inline-alert) · [تنبيه مضمن](components.ar.md#inline-alert)
- <a id="notification"></a> [Notification](components.en.md#notification) · [إشعار](components.ar.md#notification)
- <a id="notification-toast"></a> [NotificationToast](components.en.md#notification-toast) · [إشعار منبثق](components.ar.md#notification-toast)
- <a id="progress"></a> [Progress](components.en.md#progress) · [مؤشر تقدم](components.ar.md#progress)
- <a id="skeleton"></a> [Skeleton](components.en.md#skeleton) · [هيكل تحميل](components.ar.md#skeleton)
- <a id="spinner"></a> [Spinner](components.en.md#spinner) · [مؤشر تحميل](components.ar.md#spinner)
- <a id="tooltip"></a> [Tooltip](components.en.md#tooltip) · [تلميح](components.ar.md#tooltip)

### Data display · عرض البيانات

- <a id="aspect-ratio"></a> [AspectRatio](components.en.md#aspect-ratio) · [نسبة الأبعاد](components.ar.md#aspect-ratio)
- <a id="avatar"></a> [Avatar](components.en.md#avatar) · [صورة رمزية](components.ar.md#avatar)
- <a id="card"></a> [Card](components.en.md#card) · [بطاقة](components.ar.md#card)
- <a id="code-snippet"></a> [CodeSnippet](components.en.md#code-snippet) · [مقتطف كود](components.ar.md#code-snippet)
- <a id="description-list"></a> [DescriptionList](components.en.md#description-list) · [قائمة وصف](components.ar.md#description-list)
- <a id="digital-stamp"></a> [DigitalStamp](components.en.md#digital-stamp) · [ختم رقمي](components.ar.md#digital-stamp)
- <a id="divider"></a> [Divider](components.en.md#divider) · [فاصل](components.ar.md#divider)
- <a id="list"></a> [List](components.en.md#list) · [قائمة](components.ar.md#list)
- <a id="metric"></a> [Metric](components.en.md#metric) · [مؤشر أداء](components.ar.md#metric)
- <a id="quote"></a> [Quote](components.en.md#quote) · [اقتباس](components.ar.md#quote)
- <a id="saudi-riyal"></a> [SaudiRiyal](components.en.md#saudi-riyal) · [الريال السعودي](components.ar.md#saudi-riyal)
- <a id="status-tag"></a> [StatusTag](components.en.md#status-tag) · [وسم الحالة](components.ar.md#status-tag)
- <a id="structured-list"></a> [StructuredList](components.en.md#structured-list) · [قائمة منظمة](components.ar.md#structured-list)
- <a id="table"></a> [Table](components.en.md#table) · [جدول](components.ar.md#table)
- <a id="tag"></a> [Tag](components.en.md#tag) · [وسم](components.ar.md#tag)
- <a id="timeline"></a> [Timeline](components.en.md#timeline) · [مخطط زمني](components.ar.md#timeline)

### Data visualization · الرسوم البيانية

- <a id="charts"></a> [Charts](components.en.md#charts) · [مخططات](components.ar.md#charts)

### App shell · هيكل الصفحة

- <a id="footer"></a> [Footer](components.en.md#footer) · [التذييل](components.ar.md#footer)
- <a id="header"></a> [Header](components.en.md#header) · [الترويسة](components.ar.md#header)
- <a id="logo-placeholder"></a> [LogoPlaceholder](components.en.md#logo-placeholder) · [موضع الشعار](components.ar.md#logo-placeholder)
- <a id="second-nav-header"></a> [SecondNavHeader](components.en.md#second-nav-header) · [شريط التنقل الثانوي](components.ar.md#second-nav-header)
- <a id="sidebar"></a> [Sidebar](components.en.md#sidebar) · [شريط جانبي](components.ar.md#sidebar)

### Provider & utilities · اللغة والمظهر

- <a id="dga-provider"></a> [DgaProvider](components.en.md#dga-provider) · [المزود](components.ar.md#dga-provider)

<!-- catalog:end -->
