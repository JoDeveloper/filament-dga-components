<div dir="rtl" lang="ar">

# أمثلة عملية

[التوثيق](README.ar.md) / [دليل المكوّنات](components.ar.md) / [English](examples.md)

[نموذج Filament](#form) · [معاينة تفاعلية](#reactive-preview) · [قالب Blade](#blade) · [ربط Livewire](#livewire) · [الإجراءات](#confirm-an-action) · [جميع المكوّنات](#catalog)

<a id="form"></a>

## نموذج في Filament

أضف أسطر الاستيراد إلى بداية ملف المورد، ثم استخدم الحقلين في دالة <span dir="ltr">`form()`</span>.

<div dir="ltr">

```php
use Filament\Schemas\Schema;
use FilamentDga\Components\DgaSelect;
use FilamentDga\Components\DgaTextInput;

public static function form(Schema $schema): Schema
{
    return $schema->components([
        DgaTextInput::make('name')
            ->label('اسم المستفيد')
            ->required()
            ->maxLength(255),

        DgaSelect::make('city')
            ->label('المدينة')
            ->options(['riyadh' => 'الرياض', 'jeddah' => 'جدة'])
            ->searchable()
            ->required(),
    ]);
}
```

</div>

يتطلّب النموذج إدخال الاسم واختيار المدينة. يحفظ حقل المدينة المفتاح `riyadh` أو `jeddah`. يمكنك تغيير التسمية المعروضة دون تغيير القيمة المحفوظة.

<a id="reactive-preview"></a>

## معاينة تفاعلية

ضع أسطر الاستيراد في بداية ملف المورد، وأعد المخطّط من دالة <span dir="ltr">`form()`</span>. يرسل الحقل تحديثًا عند انتقال التركيز إلى عنصر آخر، ويقرأ الوسم القيمة من حالة النموذج نفسها.

<div dir="ltr">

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

</div>

اكتب اسمًا ثم اضغط مفتاح `Tab`. يظهر الاسم مكان الشرطة. يعرض المكوّن الأب الوسم دون إنشاء مكوّن Livewire مستقل له.

<a id="blade"></a>

## نموذج Blade

أضف [تعليمات القالب المستقل](installation.ar.md#blade) مرة واحدة. استبدل <span dir="ltr">`/applications`</span> بمسار يستقبل طلبات `POST` في تطبيقك. تحقّق على الخادم من أن قيمة `city` تطابق أحد مفاتيح الخيارات المتاحة.

<div dir="ltr">

```blade
<x-dga::dga-provider locale="ar" dir="rtl">
    <form method="post" action="/applications">
        @csrf
        <x-dga::select
            name="city"
            label="المدينة"
            :options="['riyadh' => 'الرياض', 'jeddah' => 'جدة']"
            required
        />
        <x-dga::button type="submit">إرسال الطلب</x-dga::button>
    </form>
</x-dga::dga-provider>
```

</div>

<a id="livewire"></a>

## ربط الحقل بمكوّن Livewire

استخدم [القالب المستقل](installation.ar.md#blade)، وعرّف الخاصية التالية في مكوّن Livewire الأب. ضع محتوى القالب داخل عنصر جذري واحد. تتغيّر المعاينة عند مغادرة حقل الاسم.

<div dir="ltr">

```php
public string $name = '';
```

</div>

<div dir="ltr">

```blade
<x-dga::dga-provider locale="ar" dir="rtl">
    <x-dga::text-input label="اسم المستفيد" wire:model.blur="name" />
    <x-dga::tag>{{ $name ?: '—' }}</x-dga::tag>
</x-dga::dga-provider>
```

</div>

لرفع الملفات، أضف السمة البرمجية `WithFileUploads` من Livewire وتحقّق من الملفات على الخادم. إذا كان المكوّن يطلق أحداثًا، فاستخدم اسم الحدث المبيّن بجوار مثال Blade في دليل المكوّن.

<a id="confirm-an-action"></a>

## تأكيد إجراء

أضف هذا الإجراء إلى قائمة إجراءات Filament. يكتفي المثال بإرسال إشعار. في تطبيقك، تحقّق أولًا من صلاحية المستخدم واحفظ السجل قبل إرسال إشعار النجاح.

<div dir="ltr">

```php
use FilamentDga\Components\DgaButton;
use FilamentDga\Components\DgaNotificationToast;

DgaButton::make('review')
    ->label('مراجعة الطلب')
    ->requiresConfirmation()
    ->action(fn () => DgaNotificationToast::make()
        ->title('تم تأكيد المراجعة')
        ->success()
        ->send());
```

</div>

لتنظيم قوائم الانتظار وتخصيص مناطق عرض منفصلة، راجع [مخازن الإشعارات](notifications-and-tags.ar.md). ولمعرفة سلوك مفتاح `Escape` وعودة التركيز بعد الإغلاق، راجع [نوافذ الحوار والقوائم](overlays.ar.md).

<a id="catalog"></a>

## أمثلة المكوّنات السبعين

يفتح كل رابط مثالَي PHP وBlade للمكوّن، مع طريقة الربط والقيم الافتراضية وخطوة لاختبار لوحة المفاتيح.

<!-- catalog:start -->

**حقول النماذج**

<a id="checkbox"></a>[مربع اختيار](components.ar.md#checkbox) ·
<a id="chip"></a>[شريحة](components.ar.md#chip) ·
<a id="date-picker"></a>[منتقي التاريخ](components.ar.md#date-picker) ·
<a id="date-range-picker"></a>[منتقي نطاق التاريخ](components.ar.md#date-range-picker) ·
<a id="dropdown"></a>[قائمة منسدلة](components.ar.md#dropdown) ·
<a id="field"></a>[مجموعة الحقل](components.ar.md#field) ·
<a id="file-upload"></a>[رفع الملفات](components.ar.md#file-upload) ·
<a id="input-otp"></a>[رمز تحقق](components.ar.md#input-otp) ·
<a id="number-input"></a>[حقل رقمي](components.ar.md#number-input) ·
<a id="radio"></a>[زر اختيار](components.ar.md#radio) ·
<a id="rating"></a>[تقييم](components.ar.md#rating) ·
<a id="search-box"></a>[مربع بحث](components.ar.md#search-box) ·
<a id="select"></a>[قائمة اختيار](components.ar.md#select) ·
<a id="slider"></a>[شريط تمرير](components.ar.md#slider) ·
<a id="switch"></a>[مفتاح تبديل](components.ar.md#switch) ·
<a id="tag-input"></a>[حقل الوسوم](components.ar.md#tag-input) ·
<a id="text-input"></a>[حقل نصي](components.ar.md#text-input) ·
<a id="textarea"></a>[منطقة نصية](components.ar.md#textarea)

**الأزرار والإجراءات**

<a id="button"></a>[زر](components.ar.md#button) ·
<a id="content-switcher"></a>[مبدل المحتوى](components.ar.md#content-switcher) ·
<a id="floating-button"></a>[زر عائم](components.ar.md#floating-button) ·
<a id="link"></a>[رابط](components.ar.md#link) ·
<a id="toggle"></a>[زر تبديل](components.ar.md#toggle)

**التنقّل**

<a id="accordion"></a>[أكورديون](components.ar.md#accordion) ·
<a id="breadcrumb"></a>[مسار تنقل](components.ar.md#breadcrumb) ·
<a id="carousel"></a>[معرض متحرك](components.ar.md#carousel) ·
<a id="collapsible"></a>[عنصر قابل للطي](components.ar.md#collapsible) ·
<a id="pagination"></a>[ترقيم صفحات](components.ar.md#pagination) ·
<a id="progress-indicator"></a>[مؤشر خطوات](components.ar.md#progress-indicator) ·
<a id="scroll-area"></a>[منطقة تمرير](components.ar.md#scroll-area) ·
<a id="tabs"></a>[تبويبات](components.ar.md#tabs)

**النوافذ والقوائم**

<a id="command"></a>[لوحة أوامر](components.ar.md#command) ·
<a id="drawer"></a>[لوح جانبي](components.ar.md#drawer) ·
<a id="dropdown-menu"></a>[قائمة إجراءات](components.ar.md#dropdown-menu) ·
<a id="filtration"></a>[لوح تصفية](components.ar.md#filtration) ·
<a id="menubar"></a>[شريط قوائم](components.ar.md#menubar) ·
<a id="modal"></a>[نافذة حوار](components.ar.md#modal) ·
<a id="popover"></a>[لوح منبثق](components.ar.md#popover) ·
<a id="slideout-menu"></a>[قائمة منزلقة](components.ar.md#slideout-menu)

**التنبيهات وحالات الانتظار**

<a id="empty-state"></a>[حالة فارغة](components.ar.md#empty-state) ·
<a id="inline-alert"></a>[تنبيه مضمن](components.ar.md#inline-alert) ·
<a id="notification"></a>[إشعار](components.ar.md#notification) ·
<a id="notification-toast"></a>[إشعار منبثق](components.ar.md#notification-toast) ·
<a id="progress"></a>[مؤشر تقدم](components.ar.md#progress) ·
<a id="skeleton"></a>[هيكل تحميل](components.ar.md#skeleton) ·
<a id="spinner"></a>[مؤشر تحميل](components.ar.md#spinner) ·
<a id="tooltip"></a>[تلميح](components.ar.md#tooltip)

**عرض البيانات**

<a id="aspect-ratio"></a>[نسبة الأبعاد](components.ar.md#aspect-ratio) ·
<a id="avatar"></a>[صورة رمزية](components.ar.md#avatar) ·
<a id="card"></a>[بطاقة](components.ar.md#card) ·
<a id="code-snippet"></a>[مقتطف كود](components.ar.md#code-snippet) ·
<a id="description-list"></a>[قائمة وصف](components.ar.md#description-list) ·
<a id="digital-stamp"></a>[ختم رقمي](components.ar.md#digital-stamp) ·
<a id="divider"></a>[فاصل](components.ar.md#divider) ·
<a id="list"></a>[قائمة](components.ar.md#list) ·
<a id="metric"></a>[مؤشر أداء](components.ar.md#metric) ·
<a id="quote"></a>[اقتباس](components.ar.md#quote) ·
<a id="saudi-riyal"></a>[الريال السعودي](components.ar.md#saudi-riyal) ·
<a id="status-tag"></a>[وسم الحالة](components.ar.md#status-tag) ·
<a id="structured-list"></a>[قائمة منظمة](components.ar.md#structured-list) ·
<a id="table"></a>[جدول](components.ar.md#table) ·
<a id="tag"></a>[وسم](components.ar.md#tag) ·
<a id="timeline"></a>[مخطط زمني](components.ar.md#timeline)

**الرسوم البيانية**

<a id="charts"></a>[مخططات](components.ar.md#charts)

**هيكل الصفحة**

<a id="footer"></a>[التذييل](components.ar.md#footer) ·
<a id="header"></a>[الترويسة](components.ar.md#header) ·
<a id="logo-placeholder"></a>[موضع الشعار](components.ar.md#logo-placeholder) ·
<a id="second-nav-header"></a>[شريط التنقل الثانوي](components.ar.md#second-nav-header) ·
<a id="sidebar"></a>[شريط جانبي](components.ar.md#sidebar)

**اللغة والمظهر**

<a id="dga-provider"></a>[المزود](components.ar.md#dga-provider)

<!-- catalog:end -->

</div>
