<div dir="rtl" lang="ar">

# دليل المكوّنات

[التوثيق](README.ar.md) · [التثبيت](installation.ar.md) · [الأمثلة](examples.ar.md) · [الأنماط](variants.ar.md) · [English](components.md)

اختر مكوّنًا للاطّلاع على مثالَي Filament وBlade. افتح «الطرق والقيم الافتراضية» لمعرفة الإعدادات المتاحة.

**مشروع مستقل غير رسمي.** لم تصدر هيئة الحكومة الرقمية السعودية هذه الحزمة ولم تعتمدها.

<a id="index"></a>

## الفهرس

**حقول النماذج**

[مربع اختيار](#checkbox) ·
[شريحة](#chip) ·
[منتقي التاريخ](#date-picker) ·
[منتقي نطاق التاريخ](#date-range-picker) ·
[قائمة منسدلة](#dropdown) ·
[مجموعة الحقل](#field) ·
[رفع الملفات](#file-upload) ·
[رمز تحقق](#input-otp) ·
[حقل رقمي](#number-input) ·
[زر اختيار](#radio) ·
[تقييم](#rating) ·
[مربع بحث](#search-box) ·
[قائمة اختيار](#select) ·
[شريط تمرير](#slider) ·
[مفتاح تبديل](#switch) ·
[حقل الوسوم](#tag-input) ·
[حقل نصي](#text-input) ·
[منطقة نصية](#textarea)

**الأزرار والإجراءات**

[زر](#button) ·
[مبدل المحتوى](#content-switcher) ·
[زر عائم](#floating-button) ·
[رابط](#link) ·
[زر تبديل](#toggle)

**التنقّل**

[أكورديون](#accordion) ·
[مسار تنقل](#breadcrumb) ·
[معرض متحرك](#carousel) ·
[عنصر قابل للطي](#collapsible) ·
[ترقيم صفحات](#pagination) ·
[مؤشر خطوات](#progress-indicator) ·
[منطقة تمرير](#scroll-area) ·
[تبويبات](#tabs)

**النوافذ والقوائم**

[لوحة أوامر](#command) ·
[لوح جانبي](#drawer) ·
[قائمة إجراءات](#dropdown-menu) ·
[لوح تصفية](#filtration) ·
[شريط قوائم](#menubar) ·
[نافذة حوار](#modal) ·
[لوح منبثق](#popover) ·
[قائمة منزلقة](#slideout-menu)

**التنبيهات وحالات الانتظار**

[حالة فارغة](#empty-state) ·
[تنبيه مضمن](#inline-alert) ·
[إشعار](#notification) ·
[إشعار منبثق](#notification-toast) ·
[مؤشر تقدم](#progress) ·
[هيكل تحميل](#skeleton) ·
[مؤشر تحميل](#spinner) ·
[تلميح](#tooltip)

**عرض البيانات**

[نسبة الأبعاد](#aspect-ratio) ·
[صورة رمزية](#avatar) ·
[بطاقة](#card) ·
[مقتطف كود](#code-snippet) ·
[قائمة وصف](#description-list) ·
[ختم رقمي](#digital-stamp) ·
[فاصل](#divider) ·
[قائمة](#list) ·
[مؤشر أداء](#metric) ·
[اقتباس](#quote) ·
[الريال السعودي](#saudi-riyal) ·
[وسم الحالة](#status-tag) ·
[قائمة منظمة](#structured-list) ·
[جدول](#table) ·
[وسم](#tag) ·
[مخطط زمني](#timeline)

**الرسوم البيانية**

[مخططات](#charts)

**هيكل الصفحة**

[التذييل](#footer) ·
[الترويسة](#header) ·
[موضع الشعار](#logo-placeholder) ·
[شريط التنقل الثانوي](#second-nav-header) ·
[شريط جانبي](#sidebar)

**اللغة والمظهر**

[المزود](#dga-provider)

<details>
<summary>أين أضع المثال؟</summary>

- انقل سطر `use` إلى بداية الملف وأضف الحقل أو مكوّن العرض إلى `$schema->components([...])`. استبدل `example` باسم فريد.
- ضع الأزرار في قائمة الإجراءات وعرّف `save()` في المكوّن الأب. أرسل الإشعارات من دالة التنفيذ.
- استخدم `wire:model` عند ربط الحقول المتوافقة، أو `name` في نموذج HTML عادي.
- استخدم `camelCase` للخصائص في PHP و`kebab-case` للسمات في Blade. قد تتحوّل `null` إلى تسمية مترجمة أو معرّف عند العرض.

</details>

<a id="checkbox"></a>

## مربع اختيار

سجّل اختيارًا مستقلًا بنعم أو لا. استخدم `indeterminate` لتمثيل التحديد الجزئي لمجموعة.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaCheckbox;

DgaCheckbox::make('example')
    ->dga(['label' => 'استلام الإشعارات']);
```

</div>

**Blade** · `wire:model`، `dga-change`

<div dir="ltr">

```blade
<x-dga::checkbox label="استلام الإشعارات" />
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#checkbox)

> **فحص الوصول** · بدّل استلام الإشعارات بالمسافة واختبر التحديد الجزئي والكامل.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaCheckbox`](../src/Components/DgaCheckbox.php) · [`x-dga::checkbox`](../resources/views/components/checkbox.blade.php)

**الصنف الأساسي** · `Filament\Forms\Components\Checkbox`

**طرق PHP**

`make()`, `dga()`, `label()`, `required()`, `accepted()`, `default()`, `size()`, `variant()`

**قيم Blade الافتراضية**

- `null` → `id`, `name`, `label`, `helperText`, `errorMessage`, `value`, `checked`
- `false` → `error`, `disabled`, `required`, `readOnly`, `defaultChecked`, `indeterminate`
- `'md'` → `size`
- `'primary'` → `variant`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#checkbox) · [المثال](components.ar.md#checkbox) · [English](components.en.md#checkbox)

<a id="chip"></a>

## شريحة

اعرض خيارًا موجزًا للتصفية أو التفضيلات وحدّد حالته الأولية عبر `defaultSelected`.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaChip;

DgaChip::make('example')
    ->dga(['label' => 'قيد المراجعة']);
```

</div>

**Blade** · `dga-change`

<div dir="ltr">

```blade
<x-dga::chip label="قيد المراجعة" />
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#chip)

> **فحص الوصول** · اضغط قيد المراجعة وتأكد من تبدّل حالة الضغط وثبات الاسم.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaChip`](../src/Components/DgaChip.php) · [`x-dga::chip`](../resources/views/components/chip.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `selected()`, `rounded()`, `onColor()`, `leadingIcon()`, `trailingIcon()`, `label()`, `variant()`, `size()`

**قيم Blade الافتراضية**

- `'primary'` → `variant`
- `'md'` → `size`
- `false` → `rounded`, `onColor`, `defaultSelected`, `disabled`
- `null` → `selected`, `leadingIcon`, `trailingIcon`, `label`
- `'button'` → `type`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#chip) · [المثال](components.ar.md#chip) · [English](components.en.md#chip)

<a id="date-picker"></a>

## منتقي التاريخ

احفظ التاريخ بصيغة `YYYY-MM-DD`. استخدم `calendar` لتثبيت العرض على التقويم الميلادي أو الهجري.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaDatePicker;

DgaDatePicker::make('example')
    ->dga(['label' => 'تاريخ التقديم', 'value' => '2026-12-20']);
```

</div>

**Blade** · `dga-change`، `dga-calendar-change`

<div dir="ltr">

```blade
<x-dga::date-picker label="تاريخ التقديم" value="2026-12-20" />
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#date-picker)

> **فحص الوصول** · راجع تاريخ التقديم والتقويم المحدد وبدّل التقويم ثم عُد إلى زر الفتح بمفتاح الهروب.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaDatePicker`](../src/Components/DgaDatePicker.php) · [`x-dga::date-picker`](../resources/views/components/date-picker.blade.php)

**الصنف الأساسي** · `Filament\Forms\Components\DatePicker`

**طرق PHP**

`make()`, `dga()`, `label()`, `minDate()`, `maxDate()`, `native()`, `calendar()`, `size()`, `variant()`

**قيم Blade الافتراضية**

- `null` → `id`, `name`, `value`, `defaultValue`, `label`, `helperText`, `errorMessage`, `form`, `calendar`, `minValue`, `maxValue`
- `false` → `error`, `disabled`, `required`, `readOnly`, `showSecondaryCalendar`
- `'lg'` → `size`
- `'default'` → `variant`
- `'gregorian'` → `defaultCalendar`
- `true` → `showCalendarToggle`
- `[]` → `calendarLabels`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#date-picker) · [المثال](components.ar.md#date-picker) · [English](components.en.md#date-picker)

<a id="date-range-picker"></a>

## منتقي نطاق التاريخ

احفظ طرفي الفترة في مصفوفة بالمفتاحين `from` و`to`. تحقّق من الترتيب والحدود عند الإرسال.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaDateRangePicker;

DgaDateRangePicker::make('example')
    ->dga([
        'label' => 'فترة التقديم',
        'value' => ['from' => '2026-12-01', 'to' => '2026-12-20'],
    ]);
```

</div>

**Blade** · `wire:model` مع `from` و`to`

<div dir="ltr">

```blade
<x-dga::date-range-picker
    label="فترة التقديم"
    :value="['from' => '2026-12-01', 'to' => '2026-12-20']"
/>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#date-range-picker)

> **فحص الوصول** · ميّز تاريخ البداية عن تاريخ النهاية لفترة التقديم وراجع وصف كل تاريخ.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaDateRangePicker`](../src/Components/DgaDateRangePicker.php) · [`x-dga::date-range-picker`](../resources/views/components/date-range-picker.blade.php)

**الصنف الأساسي** · `Filament\Forms\Components\Field`

**طرق PHP**

`make()`, `dga()`, `minDate()`, `maxDate()`, `readOnly()`, `readOnlyOn()`, `size()`, `extraInputAttributes()`, `variant()`, `calendar()`

**قيم Blade الافتراضية**

- `null` → `id`, `name`, `value`, `defaultValue`, `label`, `helperText`, `errorMessage`, `form`, `calendar`, `minValue`, `maxValue`, `startName`, `endName`
- `false` → `error`, `disabled`, `required`, `readOnly`, `showSecondaryCalendar`
- `'lg'` → `size`
- `'default'` → `variant`
- `'gregorian'` → `defaultCalendar`
- `true` → `showCalendarToggle`
- `[]` → `calendarLabels`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#date-range-picker) · [المثال](components.ar.md#date-range-picker) · [English](components.en.md#date-range-picker)

<a id="dropdown"></a>

## قائمة منسدلة

اعرض قائمة خيارات مختصرة. اربط القيم بالتسميات في `options` وفعّل `searchable` للقوائم الطويلة.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaDropdown;

DgaDropdown::make('example')
    ->dga([
        'label' => 'المدينة',
        'options' => ['riyadh' => 'الرياض', 'jeddah' => 'جدة'],
        'required' => true,
    ]);
```

</div>

**Blade** · `wire:model`، `dga-change`

<div dir="ltr">

```blade
<x-dga::dropdown
    label="المدينة"
    :options="['riyadh' => 'الرياض', 'jeddah' => 'جدة']"
    required
/>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#dropdown)

> **فحص الوصول** · افتح قائمة المدينة واختر مدينة بلوحة المفاتيح وراجع القيمة.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaDropdown`](../src/Components/DgaDropdown.php) · [`x-dga::dropdown`](../resources/views/components/dropdown.blade.php)

**الصنف الأساسي** · `Filament\Forms\Components\Select`

**طرق PHP**

`make()`, `dga()`, `label()`, `options()`, `multiple()`, `searchable()`, `preload()`, `relationship()`, `items()`, `variant()`, `size()`

**قيم Blade الافتراضية**

- `null` → `id`, `name`, `label`, `helperText`, `helperIcon`, `leadingIcon`, `errorMessage`, `value`, `defaultValue`, `open`, `emptyOption`, `placeholder`, `emptyMessage`, `searchPlaceholder`, `form`, `autoComplete`, `getLabel`
- `false` → `error`, `required`, `disabled`, `readOnly`, `multiple`, `defaultOpen`, `searchable`
- `'lg'` → `size`
- `'default'` → `variant`
- `[]` → `options`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#dropdown) · [المثال](components.ar.md#dropdown) · [English](components.en.md#dropdown)

<a id="field"></a>

## مجموعة الحقل

أحط حقلًا مخصصًا واحدًا بهذا المكوّن لربط التسمية والإرشادات ورسالة الخطأ بمعرّفه. ضع الحقل داخله.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaField;

DgaField::make('example')
    ->dga([
        'label' => 'اسم المستفيد',
        'helperText' => 'كما يظهر في الهوية الوطنية',
        'required' => true,
    ])
    ->content(new \Illuminate\Support\HtmlString(
        '<input type="text" name="applicant">'
    ));
```

</div>

**Blade** · اربط الحقل الموجود داخل المكوّن

<div dir="ltr">

```blade
<x-dga::field
    label="اسم المستفيد"
    helper-text="كما يظهر في الهوية الوطنية"
    required
>
    <input type="text" name="applicant">
</x-dga::field>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#field)

> **فحص الوصول** · ركّز على اسم المستفيد وتأكد من ارتباط التسمية والإلزام وتوجيهات الهوية بالحقل.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaField`](../src/Components/DgaField.php) · [`x-dga::field`](../resources/views/components/field.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `required()`, `helperText()`, `errorMessage()`, `error()`, `helperIcon()`, `label()`

**قيم Blade الافتراضية**

- `null` → `id`, `name`, `label`, `helperText`, `helperIcon`, `errorMessage`
- `false` → `error`, `required`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#field) · [المثال](components.ar.md#field) · [English](components.en.md#field)

<a id="file-upload"></a>

## رفع الملفات

اختر منطقة إسقاط أو زرًا. تقاس `maxSize` في Blade بالبايت. استخدم `maxBytes()` في PHP وطبّق القيود على الخادم.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaFileUpload;

DgaFileUpload::make('example')
    ->dga(['label' => 'المرفقات', 'multiple' => true]);
```

</div>

**Blade** · `wire:model`، `dga-files-added`، `dga-files-rejected`، `dga-file-remove`

<div dir="ltr">

```blade
<x-dga::file-upload label="المرفقات" multiple />
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#file-upload)

> **فحص الوصول** · فعّل تصفح الملفات للمرفقات وراجع رسائل الرفض والإزالة وموضع التركيز بعد حذف آخر ملف.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaFileUpload`](../src/Components/DgaFileUpload.php) · [`x-dga::file-upload`](../resources/views/components/file-upload.blade.php)

**الصنف الأساسي** · `Filament\Forms\Components\FileUpload`

**طرق PHP**

`make()`, `dga()`, `label()`, `multiple()`, `acceptedFileTypes()`, `maxSize()`, `maxFiles()`, `accept()`, `maxBytes()`, `variant()`

**قيم Blade الافتراضية**

- `null` → `id`, `name`, `accept`, `maxSize`, `maxFiles`, `label`, `title`, `description`, `buttonLabel`, `errorMessage`, `removeLabel`
- `'dropzone'` → `variant`
- `[]` → `files`
- `true` → `multiple`
- `false` → `disabled`, `required`, `error`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#file-upload) · [المثال](components.ar.md#file-upload) · [English](components.en.md#file-upload)

<a id="input-otp"></a>

## رمز تحقق

استقبل الرمز كنص للحفاظ على الأصفار الأولى. طابق `length` مع طول الرمز في الخادم واسمح باللصق.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaInputOTP;

DgaInputOTP::make('example')
    ->dga(['label' => 'رمز التحقق', 'length' => 6]);
```

</div>

**Blade** · `wire:model`، `dga-complete`

<div dir="ltr">

```blade
<x-dga::input-otp label="رمز التحقق" :length="6" />
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#input-otp)

> **فحص الوصول** · الصق رمز التحقق كاملًا في حقل واحد وتأكد من إطلاق حدث الاكتمال مرة واحدة.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaInputOTP`](../src/Components/DgaInputOTP.php) · [`x-dga::input-otp`](../resources/views/components/input-otp.blade.php)

**الصنف الأساسي** · `Filament\Forms\Components\OneTimeCodeInput`

**طرق PHP**

`make()`, `dga()`, `label()`, `length()`, `submitOnCompletion()`, `size()`

**قيم Blade الافتراضية**

- `null` → `id`, `name`, `label`, `helperText`, `errorMessage`, `separator`, `value`, `form`
- `false` → `error`, `mask`, `disabled`, `readOnly`, `autoFocus`, `required`
- `6` → `length`
- `[]` → `groupSizes`
- `'md'` → `size`
- `''` → `defaultValue`
- `'[0-9]*'` → `pattern`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#input-otp) · [المثال](components.ar.md#input-otp) · [English](components.en.md#input-otp)

<a id="number-input"></a>

## حقل رقمي

أدخل كمية بحدين وخطوة تغيير. استخدم حقلًا نصيًا للمعرّفات التي تبدأ بأصفار.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaNumberInput;

DgaNumberInput::make('example')
    ->dga(['label' => 'عدد الفروع', 'min' => 1, 'value' => 3]);
```

</div>

**Blade** · `wire:model`، `dga-change`

<div dir="ltr">

```blade
<x-dga::number-input label="عدد الفروع" :min="1" :value="3" />
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#number-input)

> **فحص الوصول** · ابدأ بثلاثة فروع وجرّب الأسهم وزري الزيادة والنقصان وحد القيمة الأدنى.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaNumberInput`](../src/Components/DgaNumberInput.php) · [`x-dga::number-input`](../resources/views/components/number-input.blade.php)

**الصنف الأساسي** · `Filament\Forms\Components\TextInput`

**طرق PHP**

`make()`, `dga()`, `label()`, `placeholder()`, `required()`, `maxLength()`, `readOnly()`, `prefix()`, `suffix()`, `size()`, `variant()`

**قيم Blade الافتراضية**

- `null` → `id`, `name`, `label`, `helperText`, `helperIcon`, `placeholder`, `errorMessage`, `min`, `max`, `value`, `defaultValue`, `incrementLabel`, `decrementLabel`
- `false` → `error`, `hideControls`, `required`, `disabled`, `readOnly`
- `'lg'` → `size`
- `'default'` → `variant`
- `'solid'` → `stepperVariant`
- `1` → `step`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#number-input) · [المثال](components.ar.md#number-input) · [English](components.en.md#number-input)

<a id="radio"></a>

## زر اختيار

اعرض خيارات لا يمكن الجمع بينها بتسميات ظاهرة. استخدم اسم مجموعة واحدًا وقيمًا مختلفة.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaRadio;

DgaRadio::make('example')
    ->dga([
        'label' => 'المدينة',
        'options' => ['riyadh' => 'الرياض', 'jeddah' => 'جدة'],
        'required' => true,
    ]);
```

</div>

**Blade** · `wire:model`

<div dir="ltr">

```blade
<x-dga::radio
    label="المدينة"
    :options="['riyadh' => 'الرياض', 'jeddah' => 'جدة']"
    required
/>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#radio)

> **فحص الوصول** · انتقل من الرياض إلى جدة داخل مجموعة المدينة بالأسهم وتحقق من تحديد خيار واحد.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaRadio`](../src/Components/DgaRadio.php) · [`x-dga::radio`](../resources/views/components/radio.blade.php)

**الصنف الأساسي** · `Filament\Forms\Components\Radio`

**طرق PHP**

`make()`, `dga()`, `label()`, `options()`, `inline()`, `items()`, `variant()`

**قيم Blade الافتراضية**

- `null` → `id`, `name`, `label`, `helperText`, `errorMessage`, `value`, `checked`, `defaultValue`
- `false` → `error`, `disabled`, `required`, `readOnly`
- `[]` → `options`
- `'primary'` → `variant`
- `'vertical'` → `orientation`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#radio) · [المثال](components.ar.md#radio) · [English](components.en.md#radio)

<a id="rating"></a>

## تقييم

استقبل تقييمًا من `max`. فعّل `allowHalf` لأنصاف الدرجات أو `readOnly` لعرض تقييم سابق.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaRating;

DgaRating::make('example')
    ->dga(['label' => 'تقييم الخدمة', 'value' => 3.5, 'allowHalf' => true]);
```

</div>

**Blade** · `wire:model`، `dga-change`

<div dir="ltr">

```blade
<x-dga::rating label="تقييم الخدمة" :value="3.5" allow-half />
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#rating)

> **فحص الوصول** · راجع تقييم الخدمة بثلاث نجوم ونصف من خمس وغيّره بنصف نجمة بالأسهم.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaRating`](../src/Components/DgaRating.php) · [`x-dga::rating`](../resources/views/components/rating.blade.php)

**الصنف الأساسي** · `Filament\Forms\Components\Field`

**طرق PHP**

`make()`, `dga()`, `max()`, `allowHalf()`, `tone()`, `readOnly()`, `readOnlyOn()`, `size()`, `extraInputAttributes()`, `formatValueText()`

**قيم Blade الافتراضية**

- `null` → `id`, `name`, `label`, `helperText`, `errorMessage`, `value`, `form`, `icon`, `formatValueText`
- `false` → `error`, `allowHalf`, `disabled`, `readOnly`, `required`
- `'md'` → `size`
- `'default'` → `tone`
- `5` → `max`
- `0` → `defaultValue`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#rating) · [المثال](components.ar.md#rating) · [English](components.en.md#rating)

<a id="search-box"></a>

## مربع بحث

استقبل عبارة البحث واستخدم حدث البحث للإرسال الصريح أو أخّر التحديثات المتتابعة في المكوّن الأب.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaSearchBox;

DgaSearchBox::make('example')
    ->dga(['label' => 'طلبات التراخيص', 'placeholder' => 'مراجعة الطلب']);
```

</div>

**Blade** · `wire:model`، `dga-search`، `dga-clear`

<div dir="ltr">

```blade
<x-dga::search-box label="طلبات التراخيص" placeholder="مراجعة الطلب" />
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#search-box)

> **فحص الوصول** · أدخل عبارة في بحث طلبات التراخيص واختبر البحث والمسح بلوحة المفاتيح.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaSearchBox`](../src/Components/DgaSearchBox.php) · [`x-dga::search-box`](../resources/views/components/search-box.blade.php)

**الصنف الأساسي** · `Filament\Forms\Components\TextInput`

**طرق PHP**

`make()`, `dga()`, `label()`, `placeholder()`, `required()`, `maxLength()`, `readOnly()`, `prefix()`, `suffix()`, `size()`, `variant()`

**قيم Blade الافتراضية**

- `null` → `id`, `name`, `label`, `helperText`, `helperIcon`, `placeholder`, `value`, `defaultValue`, `errorMessage`, `clearLabel`, `voiceLabel`
- `false` → `error`, `required`, `disabled`, `readOnly`, `voiceSearch`
- `'lg'` → `size`
- `'default'` → `variant`
- `true` → `clearable`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#search-box) · [المثال](components.ar.md#search-box) · [English](components.en.md#search-box)

<a id="select"></a>

## قائمة اختيار

اربط مفاتيح الخيارات المحفوظة بتسميات مترجمة. استخدم علاقات Filament للخيارات المأخوذة من نموذج بيانات.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaSelect;

DgaSelect::make('example')
    ->dga([
        'label' => 'المدينة',
        'options' => ['riyadh' => 'الرياض', 'jeddah' => 'جدة'],
        'required' => true,
    ]);
```

</div>

**Blade** · `wire:model`، `dga-change`

<div dir="ltr">

```blade
<x-dga::select
    label="المدينة"
    :options="['riyadh' => 'الرياض', 'jeddah' => 'جدة']"
    required
/>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#select)

> **فحص الوصول** · وسّع قائمة المدينة وتأكد من استبدال اختر خيارًا بالقيمة المحددة.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaSelect`](../src/Components/DgaSelect.php) · [`x-dga::select`](../resources/views/components/select.blade.php)

**الصنف الأساسي** · `Filament\Forms\Components\Select`

**طرق PHP**

`make()`, `dga()`, `label()`, `options()`, `multiple()`, `searchable()`, `preload()`, `relationship()`, `items()`, `variant()`, `size()`

**قيم Blade الافتراضية**

- `null` → `id`, `name`, `label`, `helperText`, `helperIcon`, `leadingIcon`, `errorMessage`, `value`, `defaultValue`, `open`, `emptyOption`, `placeholder`, `emptyMessage`, `searchPlaceholder`, `form`, `autoComplete`
- `false` → `error`, `required`, `disabled`, `readOnly`, `multiple`, `defaultOpen`, `searchable`
- `'md'` → `size`
- `'default'` → `variant`
- `[]` → `options`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#select) · [المثال](components.ar.md#select) · [English](components.en.md#select)

<a id="slider"></a>

## شريط تمرير

استخدم قيمة واحدة أو عدة قيم للنطاق. سمِّ كل مقبض وحدّد الحدود والخطوة وأقل مسافة بينها.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaSlider;

DgaSlider::make('example')
    ->dga([
        'label' => 'طلبات التراخيص',
        'value' => 40,
        'showValue' => true,
    ]);
```

</div>

**Blade** · `dga-change`، `dga-commit`

<div dir="ltr">

```blade
<x-dga::slider label="طلبات التراخيص" :value="40" show-value />
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#slider)

> **فحص الوصول** · عدّل القيمة 40 بالأسهم واختبر الحدين بمفتاحي البداية والنهاية.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaSlider`](../src/Components/DgaSlider.php) · [`x-dga::slider`](../resources/views/components/slider.blade.php)

**الصنف الأساسي** · `Filament\Forms\Components\Slider`

**طرق PHP**

`make()`, `dga()`, `range()`, `step()`, `tooltips()`, `size()`, `orientation()`, `inverted()`, `minStepsBetweenThumbs()`, `thumbAlignment()`, `preserveThumbOrder()`, `thumbLabels()`, `formatValue()`, `showValue()`, `readOnly()`

**قيم Blade الافتراضية**

- `null` → `id`, `name`, `label`, `helperText`, `errorMessage`, `value`, `defaultValue`, `form`, `labelledBy`, `minDifference`, `maxDifference`, `formatValue`, `dir`
- `false` → `error`, `disabled`, `required`, `readOnly`, `showValue`, `preserveThumbOrder`, `inverted`
- `0` → `min`, `minStepsBetweenThumbs`
- `100` → `max`
- `1` → `step`
- `'md'` → `size`
- `[]` → `thumbLabels`
- `'edge-proportional'` → `thumbAlignment`
- `'horizontal'` → `orientation`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#slider) · [المثال](components.ar.md#slider) · [English](components.en.md#slider)

<a id="switch"></a>

## مفتاح تبديل

اعرض تفضيلًا قابلًا للتشغيل والإيقاف واربطه بقيمة منطقية ووضّح متى يسري التغيير.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaSwitch;

DgaSwitch::make('example')
    ->dga(['label' => 'استلام الإشعارات']);
```

</div>

**Blade** · `wire:model`، `dga-change`

<div dir="ltr">

```blade
<x-dga::switch label="استلام الإشعارات" />
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#switch)

> **فحص الوصول** · بدّل استلام الإشعارات بالمسافة وتحقّق من التشغيل والإيقاف.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaSwitch`](../src/Components/DgaSwitch.php) · [`x-dga::switch`](../resources/views/components/switch.blade.php)

**الصنف الأساسي** · `Filament\Forms\Components\Toggle`

**طرق PHP**

`make()`, `dga()`, `label()`, `default()`, `onColor()`, `offColor()`

**قيم Blade الافتراضية**

- `null` → `id`, `name`, `label`, `helperText`, `errorMessage`, `value`, `checked`
- `false` → `error`, `disabled`, `required`, `readOnly`, `defaultChecked`, `checkIcon`
- `'end'` → `labelPosition`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#switch) · [المثال](components.ar.md#switch) · [English](components.en.md#switch)

<a id="tag-input"></a>

## حقل الوسوم

اجمع الوسوم في مصفوفة. حدّد الفواصل وسياسة التكرار والحد الأقصى وتحقق من الوسوم عند الإرسال.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaTagInput;

DgaTagInput::make('example')
    ->dga(['label' => 'المدينة', 'value' => ['الرياض', 'جدة']]);
```

</div>

**Blade** · `wire:model`، `dga-change`

<div dir="ltr">

```blade
<x-dga::tag-input label="المدينة" :value="['الرياض', 'جدة']" />
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#tag-input)

> **فحص الوصول** · راجع الرياض وجدة وأضف مدينة ثم احذفها واختبر الرسالة والتركيز.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaTagInput`](../src/Components/DgaTagInput.php) · [`x-dga::tag-input`](../resources/views/components/tag-input.blade.php)

**الصنف الأساسي** · `Filament\Forms\Components\TagsInput`

**طرق PHP**

`make()`, `dga()`, `label()`, `splitKeys()`, `suggestions()`, `maxTags()`, `size()`, `validate()`, `clientValidator()`, `allowDuplicates()`, `caseSensitive()`, `readOnly()`

**قيم Blade الافتراضية**

- `null` → `id`, `name`, `label`, `helperText`, `errorMessage`, `value`, `max`, `validate`, `validationKey`, `placeholder`, `removeLabel`
- `false` → `error`, `disabled`, `required`, `readOnly`, `allowDuplicates`, `caseSensitive`
- `[]` → `defaultValue`, `formatAnnouncement`
- `[',']` → `delimiters`
- `'secondary'` → `chipVariant`
- `'md'` → `size`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#tag-input) · [المثال](components.ar.md#tag-input) · [English](components.en.md#tag-input)

<a id="text-input"></a>

## حقل نصي

استقبل سطرًا واحدًا بتسمية ظاهرة. ضع تعليمات التنسيق في النص الإرشادي.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaTextInput;

DgaTextInput::make('example')
    ->dga([
        'label' => 'اسم المستفيد',
        'helperText' => 'كما يظهر في الهوية الوطنية',
        'required' => true,
    ]);
```

</div>

**Blade** · `wire:model`

<div dir="ltr">

```blade
<x-dga::text-input
    label="اسم المستفيد"
    helper-text="كما يظهر في الهوية الوطنية"
    required
/>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#text-input)

> **فحص الوصول** · تحقق من اسم المستفيد والإلزام وتعليمات الهوية ثم راجع رسالة التحقق من الخادم.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaTextInput`](../src/Components/DgaTextInput.php) · [`x-dga::text-input`](../resources/views/components/text-input.blade.php)

**الصنف الأساسي** · `Filament\Forms\Components\TextInput`

**طرق PHP**

`make()`, `dga()`, `label()`, `placeholder()`, `required()`, `maxLength()`, `readOnly()`, `prefix()`, `suffix()`, `size()`, `variant()`

**قيم Blade الافتراضية**

- `null` → `id`, `name`, `label`, `helperText`, `helperIcon`, `errorMessage`, `startAdornment`, `endAdornment`, `value`, `placeholder`
- `false` → `error`, `required`, `disabled`, `readOnly`
- `'lg'` → `size`
- `'default'` → `variant`
- `'text'` → `type`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#text-input) · [المثال](components.ar.md#text-input) · [English](components.en.md#text-input)

<a id="textarea"></a>

## منطقة نصية

استقبل إجابة مطوّلة وحدّد عددًا مناسبًا من الأسطر ووضّح حد الطول قبل الكتابة.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaTextarea;

DgaTextarea::make('example')
    ->dga(['label' => 'وصف الطلب', 'required' => true]);
```

</div>

**Blade** · `wire:model`

<div dir="ltr">

```blade
<x-dga::textarea label="وصف الطلب" required />
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#textarea)

> **فحص الوصول** · تحقق من أن وصف الطلب حقل إلزامي متعدد الأسطر يقبل فواصل الأسطر.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaTextarea`](../src/Components/DgaTextarea.php) · [`x-dga::textarea`](../resources/views/components/textarea.blade.php)

**الصنف الأساسي** · `Filament\Forms\Components\Textarea`

**طرق PHP**

`make()`, `dga()`, `label()`, `placeholder()`, `rows()`, `maxLength()`, `required()`, `readOnly()`, `variant()`

**قيم Blade الافتراضية**

- `null` → `id`, `name`, `label`, `helperText`, `helperIcon`, `placeholder`, `errorMessage`, `value`
- `false` → `error`, `required`, `disabled`, `readOnly`
- `'default'` → `variant`
- `'vertical'` → `resize`
- `3` → `rows`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#textarea) · [المثال](components.ar.md#textarea) · [English](components.en.md#textarea)

<a id="button"></a>

## زر

استخدم إجراءً مسمى في Filament لتنفيذ عملية على الخادم. عيّن `type="submit"` لإرسال نموذج مستقل.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaButton;

DgaButton::make('example')
    ->dga(['label' => 'إرسال الطلب', 'variant' => 'primary'])
    ->action(fn () => $this->save());
```

</div>

**Blade** · `wire:click`

<div dir="ltr">

```blade
<x-dga::button label="إرسال الطلب" variant="primary" wire:click="save" />
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#button)

> **فحص الوصول** · فعّل إرسال الطلب مرة واحدة وتحقق من منع الإرسال المتكرر أثناء التحميل.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaButton`](../src/Components/DgaButton.php) · [`x-dga::button`](../resources/views/components/button.blade.php)

**الصنف الأساسي** · `Filament\Actions\Action`

**طرق PHP**

`make()`, `dga()`, `label()`, `icon()`, `action()`, `requiresConfirmation()`, `authorize()`, `href()`, `loading()`, `fullWidth()`, `variant()`

**قيم Blade الافتراضية**

- `'primary'` → `variant`
- `'md'` → `size`
- `false` → `fullWidth`, `onColor`, `iconFlip`, `disabled`, `loading`
- `null` → `startIcon`, `endIcon`, `href`, `label`
- `'button'` → `type`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#button) · [المثال](components.ar.md#button) · [English](components.en.md#button)

<a id="content-switcher"></a>

## مبدل المحتوى

اختر طريقة واحدة لعرض البيانات نفسها. ثبّت قيم الخيارات بين اللغات وترجم التسميات وحدها.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaContentSwitcher;

DgaContentSwitcher::make('example')
    ->dga([
        'label' => 'المدينة',
        'options' => ['riyadh' => 'الرياض', 'jeddah' => 'جدة'],
        'items' => [
            ['value' => 'riyadh', 'label' => 'الرياض'],
            ['value' => 'jeddah', 'label' => 'جدة'],
        ],
        'defaultValue' => 'riyadh',
    ]);
```

</div>

**Blade** · `dga-change`

<div dir="ltr">

```blade
<x-dga::content-switcher
    label="المدينة"
    :options="['riyadh' => 'الرياض', 'jeddah' => 'جدة']"
    :items="[
        ['value' => 'riyadh', 'label' => 'الرياض'],
        ['value' => 'jeddah', 'label' => 'جدة'],
    ]"
    default-value="riyadh"
/>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#content-switcher)

> **فحص الوصول** · غيّر المدينة من الرياض إلى جدة بالسهم الأيسر وتحقق من تحديد خيار واحد.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaContentSwitcher`](../src/Components/DgaContentSwitcher.php) · [`x-dga::content-switcher`](../resources/views/components/content-switcher.blade.php)

**الصنف الأساسي** · `Filament\Forms\Components\ToggleButtons`

**طرق PHP**

`make()`, `dga()`, `label()`, `options()`, `grouped()`, `multiple()`, `items()`

**قيم Blade الافتراضية**

- `[]` → `items`, `options`
- `null` → `name`, `value`, `defaultValue`, `label`
- `'horizontal'` → `orientation`
- `'md'` → `size`
- `false` → `disabled`, `onColor`
- `true` → `loop`, `rovingFocus`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#content-switcher) · [المثال](components.ar.md#content-switcher) · [English](components.en.md#content-switcher)

<a id="floating-button"></a>

## زر عائم

ضع الإجراء الأكثر استخدامًا في متناول المستخدم، وسمِّ الزر الذي يقتصر على أيقونة تسميةً يمكن لقارئ الشاشة قراءتها.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaFloatingButton;

DgaFloatingButton::make('example')
    ->dga(['label' => 'طلب جديد'])
    ->action(fn () => $this->save());
```

</div>

**Blade** · `wire:click`

<div dir="ltr">

```blade
<x-dga::floating-button label="طلب جديد" wire:click="save" />
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#floating-button)

> **فحص الوصول** · انتقل إلى طلب جديد بلوحة المفاتيح وتأكد من عدم حجب موضع التركيز.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaFloatingButton`](../src/Components/DgaFloatingButton.php) · [`x-dga::floating-button`](../resources/views/components/floating-button.blade.php)

**الصنف الأساسي** · `Filament\Actions\Action`

**طرق PHP**

`make()`, `dga()`, `label()`, `icon()`, `action()`, `requiresConfirmation()`, `authorize()`, `href()`, `loading()`, `fullWidth()`, `variant()`

**قيم Blade الافتراضية**

- `'primary'` → `variant`
- `'lg'` → `size`
- `false` → `onColor`, `iconFlip`, `disabled`
- `null` → `icon`, `label`
- `'button'` → `type`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#floating-button) · [المثال](components.ar.md#floating-button) · [English](components.en.md#floating-button)

<a id="link"></a>

## رابط

انتقل إلى وجهة صالحة عبر `href`، واختر نصًا يوضح الوجهة حتى عند قراءته منفردًا.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaLink;

DgaLink::make('example')
    ->dga(['href' => '#records', 'label' => 'طلبات التراخيص']);
```

</div>

**Blade** · `href`

<div dir="ltr">

```blade
<x-dga::link href="#records" label="طلبات التراخيص" />
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#link)

> **فحص الوصول** · افتح طلبات التراخيص بمفتاح الإدخال واستخدم نصًا يوضح الوجهة.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaLink`](../src/Components/DgaLink.php) · [`x-dga::link`](../resources/views/components/link.blade.php)

**الصنف الأساسي** · `Filament\Actions\Action`

**طرق PHP**

`make()`, `dga()`, `label()`, `icon()`, `action()`, `requiresConfirmation()`, `authorize()`, `tone()`, `inline()`, `href()`, `loading()`, `fullWidth()`

**قيم Blade الافتراضية**

- `null` → `href`, `rel`, `startIcon`, `endIcon`, `label`
- `'primary'` → `tone`
- `'md'` → `size`
- `false` → `inline`, `disabled`, `external`, `iconFlip`
- `true` → `externalIcon`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#link) · [المثال](components.ar.md#link) · [English](components.en.md#link)

<a id="toggle"></a>

## زر تبديل

استخدم زرًا يحتفظ بحالة الضغط. حدّد الحالة الأولية في Blade عبر `pressed` أو `defaultPressed`.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaToggle;

DgaToggle::make('example')
    ->dga(['label' => 'استلام الإشعارات']);
```

</div>

**Blade** · `dga-change`

<div dir="ltr">

```blade
<x-dga::toggle label="استلام الإشعارات" />
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#toggle)

> **فحص الوصول** · اضغط استلام الإشعارات وتحقق من حالة الضغط الجديدة مع ثبات الاسم.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaToggle`](../src/Components/DgaToggle.php) · [`x-dga::toggle`](../resources/views/components/toggle.blade.php)

**الصنف الأساسي** · `Filament\Forms\Components\Toggle`

**طرق PHP**

`make()`, `dga()`, `label()`, `default()`, `onColor()`, `offColor()`, `size()`, `variant()`

**قيم Blade الافتراضية**

- `'default'` → `variant`
- `'md'` → `size`
- `null` → `pressed`, `label`
- `false` → `defaultPressed`, `disabled`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#toggle) · [المثال](components.ar.md#toggle) · [English](components.en.md#toggle)

<a id="accordion"></a>

## أكورديون

اجمع الإجابات المترابطة في `items`. أعطِ كل عنصر قيمة `value` ثابتة، واضبط `type="multiple"` للسماح بفتح عدة أقسام معًا.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaAccordion;

DgaAccordion::make('example')
    ->dga([
        'items' => [
            [
                'label' => 'طلب جديد',
                'content' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة',
                'value' => 'new',
            ],
            [
                'label' => 'مراجعة الطلب',
                'content' => 'قيد المراجعة',
                'value' => 'review',
            ],
        ],
    ]);
```

</div>

**Blade** · `dga-change`

<div dir="ltr">

```blade
<x-dga::accordion
    :items="[
        [
            'label' => 'طلب جديد',
            'content' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة',
            'value' => 'new',
        ],
        [
            'label' => 'مراجعة الطلب',
            'content' => 'قيد المراجعة',
            'value' => 'review',
        ],
    ]"
/>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#accordion)

> **فحص الوصول** · افتح طلبًا جديدًا بالمسافة وتنقّل بين العناوين بالأسهم وتحقق من حالة التوسيع.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaAccordion`](../src/Components/DgaAccordion.php) · [`x-dga::accordion`](../resources/views/components/accordion.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `multiple()`, `collapsible()`, `defaultValue()`, `flush()`, `iconAlign()`, `label()`, `size()`, `items()`, `orientation()`

**قيم Blade الافتراضية**

- `'vertical'` → `orientation`
- `null` → `id`, `value`, `defaultValue`, `label`, `title`
- `[]` → `items`
- `'single'` → `type`
- `true` → `collapsible`
- `false` → `disabled`, `flush`
- `'lg'` → `size`
- `'trailing'` → `iconAlign`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#accordion) · [المثال](components.ar.md#accordion) · [English](components.en.md#accordion)

<a id="breadcrumb"></a>

## مسار تنقل

رتّب عناصر `items` من القسم الأعلى إلى الصفحة الحالية، وأضف روابط صالحة للصفحات السابقة.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaBreadcrumb;

DgaBreadcrumb::make('example')
    ->dga([
        'items' => [
            [
                'label' => 'طلبات التراخيص',
                'href' => '#records',
                'active' => true,
            ],
            ['label' => 'طلب جديد', 'href' => '#create'],
        ],
    ]);
```

</div>

**Blade** · `href`

<div dir="ltr">

```blade
<x-dga::breadcrumb
    :items="[
        [
            'label' => 'طلبات التراخيص',
            'href' => '#records',
            'active' => true,
        ],
        ['label' => 'طلب جديد', 'href' => '#create'],
    ]"
/>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#breadcrumb)

> **فحص الوصول** · اتبع رابط طلبات التراخيص وتحقّق من تمييز الصفحة الحالية طلب جديد.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaBreadcrumb`](../src/Components/DgaBreadcrumb.php) · [`x-dga::breadcrumb`](../resources/views/components/breadcrumb.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `breadcrumbSeparator()`, `label()`, `size()`, `items()`

**قيم Blade الافتراضية**

- `[]` → `items`
- `'md'` → `size`
- `null` → `separator`, `label`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#breadcrumb) · [المثال](components.ar.md#breadcrumb) · [English](components.en.md#breadcrumb)

<a id="carousel"></a>

## معرض متحرك

اعرض شرائح متتابعة. تبدأ قيمة `defaultIndex` من الصفر. اترك التشغيل التلقائي معطلًا إن لم يتوفر زر للإيقاف.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaCarousel;

DgaCarousel::make('example')
    ->dga([
        'items' => [
            'طلبات التراخيص',
            'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة',
            'مراجعة الطلب',
        ],
        'controls' => 'both',
    ]);
```

</div>

**Blade** · `dga-index-change`

<div dir="ltr">

```blade
<x-dga::carousel
    :items="[
        'طلبات التراخيص',
        'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة',
        'مراجعة الطلب',
    ]"
    controls="both"
/>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#carousel)

> **فحص الوصول** · انتقل من الشريحة الأولى إلى التالية وتحقق من تخطي الشرائح المخفية وإمكانية الإيقاف.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaCarousel`](../src/Components/DgaCarousel.php) · [`x-dga::carousel`](../resources/views/components/carousel.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `index()`, `loop()`, `autoplay()`, `autoplayInterval()`, `controls()`, `swipe()`, `slideGap()`, `slideSize()`, `arrowPlacement()`, `label()`, `items()`, `announce()`

**قيم Blade الافتراضية**

- `[]` → `items`
- `null` → `announce`, `index`, `slideSize`, `gap`, `arrowGap`, `label`
- `0` → `defaultIndex`
- `false` → `loop`, `autoplay`, `flush`, `bare`
- `'dots'` → `controls`
- `'md'` → `dotSize`
- `'primary'` → `arrowStyle`
- `'lg'` → `arrowSize`
- `5000` → `autoplayInterval`
- `true` → `swipe`
- `'flank'` → `arrowPlacement`
- `'start'` → `align`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#carousel) · [المثال](components.ar.md#carousel) · [English](components.en.md#carousel)

<a id="collapsible"></a>

## عنصر قابل للطي

أظهر مجموعة واحدة من التفاصيل الاختيارية بزر. استخدم `defaultOpen` لإظهارها منذ البداية.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaCollapsible;

DgaCollapsible::make('example')
    ->dga([
        'trigger' => 'مراجعة الطلب',
        'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة',
    ]);
```

</div>

**Blade** · `dga-open-change`

<div dir="ltr">

```blade
<x-dga::collapsible
    trigger="مراجعة الطلب"
>
    تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة
</x-dga::collapsible>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#collapsible)

> **فحص الوصول** · افتح مراجعة الطلب ثم اطوها وتحقق من تخطي المحتوى المخفي.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaCollapsible`](../src/Components/DgaCollapsible.php) · [`x-dga::collapsible`](../resources/views/components/collapsible.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `trigger()`, `open()`, `defaultOpen()`, `label()`

**قيم Blade الافتراضية**

- `null` → `open`, `trigger`, `label`
- `false` → `defaultOpen`, `disabled`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#collapsible) · [المثال](components.ar.md#collapsible) · [English](components.en.md#collapsible)

<a id="pagination"></a>

## ترقيم صفحات

حدّد `page` و`totalPages`. مرّر إلى `href` قالبًا مثل `/requests?page={page}` أو دالة تعيد القالب. للتحكّم في الانتقال، استمع إلى الحدث `dga-page`، ثم استدعِ `event.preventDefault()` واقرأ رقم الصفحة من `event.detail.page`.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaPagination;

DgaPagination::make('example')
    ->dga(['page' => 3, 'totalPages' => 8]);
```

</div>

**Blade** · `page` و`href`

<div dir="ltr">

```blade
<x-dga::pagination :page="3" :total-pages="8" />
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#pagination)

> **فحص الوصول** · حدّد الصفحة الثالثة واستخدم السابق والتالي ثم تأكد من تمييز الصفحة الجديدة.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaPagination`](../src/Components/DgaPagination.php) · [`x-dga::pagination`](../resources/views/components/pagination.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `page()`, `totalPages()`, `siblings()`, `href()`, `label()`, `size()`

**قيم Blade الافتراضية**

- `1` → `page`, `totalPages`, `siblings`
- `'md'` → `size`
- `null` → `href`, `label`
- `false` → `disabled`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#pagination) · [المثال](components.ar.md#pagination) · [English](components.en.md#pagination)

<a id="progress-indicator"></a>

## مؤشر خطوات

اعرض مراحل العملية. ابدأ ترقيم `current` من واحد أو حدّد حالة كل عنصر صراحة.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaProgressIndicator;

DgaProgressIndicator::make('example')
    ->dga([
        'items' => ['طلب جديد', 'مراجعة الطلب', 'معتمد'],
        'current' => 2,
    ]);
```

</div>

**Blade** · يبدأ `current` من واحد

<div dir="ltr">

```blade
<x-dga::progress-indicator
    :items="['طلب جديد', 'مراجعة الطلب', 'معتمد']"
    :current="2"
/>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#progress-indicator)

> **فحص الوصول** · راجع الخطوات الثلاث وميّز المكتملة والحالية والقادمة دون الاعتماد على اللون.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaProgressIndicator`](../src/Components/DgaProgressIndicator.php) · [`x-dga::progress-indicator`](../resources/views/components/progress-indicator.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `current()`, `appearance()`, `orientation()`, `items()`

**قيم Blade الافتراضية**

- `[]` → `items`
- `'horizontal'` → `orientation`
- `'circles'` → `appearance`
- `null` → `current`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#progress-indicator) · [المثال](components.ar.md#progress-indicator) · [English](components.en.md#progress-indicator)

<a id="scroll-area"></a>

## منطقة تمرير

اضبط ارتفاع المنطقة الطويلة عبر `height`. سمِّ منطقة التمرير وأتح الوصول إلى محتواها بلوحة المفاتيح.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaScrollArea;

DgaScrollArea::make('example')
    ->dga([
        'height' => 96,
        'label' => 'طلبات التراخيص',
        'slot' => str_repeat(
            'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة ', 18
        ),
    ]);
```

</div>

**Blade** · محتوى منطقة التمرير

<div dir="ltr">

```blade
<x-dga::scroll-area
    :height="96"
    label="طلبات التراخيص"
>
    {{ str_repeat(
        'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة ', 18
    ) }}
</x-dga::scroll-area>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#scroll-area)

> **فحص الوصول** · ركّز على منطقة طلبات التراخيص ومررها بلوحة المفاتيح ثم اخرج منها بمفتاح الجدولة.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaScrollArea`](../src/Components/DgaScrollArea.php) · [`x-dga::scroll-area`](../resources/views/components/scroll-area.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `orientation()`, `height()`, `type()`, `scrollHideDelay()`, `label()`, `viewportProps()`

**قيم Blade الافتراضية**

- `'vertical'` → `orientation`
- `null` → `label`, `height`
- `'hover'` → `type`
- `600` → `scrollHideDelay`
- `[]` → `viewportProps`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#scroll-area) · [المثال](components.ar.md#scroll-area) · [English](components.en.md#scroll-area)

<a id="tabs"></a>

## تبويبات

تنقّل بين لوحات مترابطة. امنح كل عنصر قيمة ثابتة وتسمية قصيرة ومحتوى للوحة.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaTabs;

DgaTabs::make('example')
    ->items([
        [
            'label' => 'طلب جديد',
            'content' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة',
            'value' => 'new',
        ],
        [
            'label' => 'مراجعة الطلب',
            'content' => 'قيد المراجعة',
            'value' => 'review',
        ],
    ]);
```

</div>

**Blade** · `dga-change`

<div dir="ltr">

```blade
<x-dga::tabs
    :items="[
        [
            'label' => 'طلب جديد',
            'content' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة',
            'value' => 'new',
        ],
        [
            'label' => 'مراجعة الطلب',
            'content' => 'قيد المراجعة',
            'value' => 'review',
        ],
    ]"
/>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#tabs)

**[التبويبات الرأسية](https://jodeveloper.github.io/filament-dga-components/#ar/tabs/vertical)**

استخدم `->vertical()` في Filament أو `orientation="vertical"` في Blade. تنقّل بالسهمين ↑ و↓، وانتقل إلى التبويب الأول أو الأخير بمفتاحَي Home وEnd.

<div dir="ltr">

```php
use FilamentDga\Components\DgaTabs;

DgaTabs::make('example')
    ->vertical()
    ->items([
        [
            'label' => 'نظرة عامة',
            'content' => 'ملخص مختصر للخدمة.',
            'value' => 'overview',
        ],
        [
            'label' => 'المتطلبات',
            'content' => 'تفاصيل المستندات والأهلية.',
            'value' => 'requirements',
        ],
        [
            'label' => 'السجل',
            'content' => 'آخر تحديثات هذا الطلب.',
            'value' => 'history',
        ],
    ]);
```

```blade
<x-dga::tabs
    :items="[
        [
            'label' => 'نظرة عامة',
            'content' => 'ملخص مختصر للخدمة.',
            'value' => 'overview',
        ],
        [
            'label' => 'المتطلبات',
            'content' => 'تفاصيل المستندات والأهلية.',
            'value' => 'requirements',
        ],
        [
            'label' => 'السجل',
            'content' => 'آخر تحديثات هذا الطلب.',
            'value' => 'history',
        ],
    ]"
    orientation="vertical"
/>
```

</div>

> **فحص الوصول** · ابدأ بطلب جديد وانتقل إلى مراجعة الطلب بالأسهم وتحقق من اللوحة المرتبطة.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaTabs`](../src/Components/DgaTabs.php) · [`x-dga::tabs`](../resources/views/components/tabs.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Tabs`

**طرق PHP**

`make()`, `dga()`, `tabs()`, `activeTab()`, `vertical()`, `items()`, `size()`

**قيم Blade الافتراضية**

- `null` → `id`, `value`, `defaultValue`, `moreLabel`, `label`
- `[]` → `items`
- `'horizontal'` → `orientation`
- `'md'` → `size`
- `false` → `fullWidth`, `flush`, `overflow`, `disabled`
- `'automatic'` → `activationMode`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#tabs) · [المثال](components.ar.md#tabs) · [English](components.en.md#tabs)

<a id="command"></a>

## لوحة أوامر

ابحث في الأوامر بالتسمية والكلمات المفتاحية. نفّذ الإجراء عند تأكيد الاختيار بعد التحقق من الصلاحيات.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaCommand;

DgaCommand::make('example')
    ->dga([
        'items' => [
            ['label' => 'مراجعة الطلب', 'value' => 'review'],
            ['label' => 'عرض المرفقات', 'value' => 'files'],
            [
                'label' => 'المزيد',
                'items' => [['label' => 'إرسال الطلب', 'value' => 'send']],
            ],
        ],
        'trigger' => 'مراجعة الطلب',
    ]);
```

</div>

**Blade** · `dga-value-change`، `dga-select`

<div dir="ltr">

```blade
<x-dga::command
    :items="[
        ['label' => 'مراجعة الطلب', 'value' => 'review'],
        ['label' => 'عرض المرفقات', 'value' => 'files'],
        [
            'label' => 'المزيد',
            'items' => [['label' => 'إرسال الطلب', 'value' => 'send']],
        ],
    ]"
    trigger="مراجعة الطلب"
/>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#command)

> **فحص الوصول** · اكتب في بحث وتنقل بالأسهم ثم أكد الاختيار بمفتاح الإدخال.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaCommand`](../src/Components/DgaCommand.php) · [`x-dga::command`](../resources/views/components/command.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `trigger()`, `placeholder()`, `loop()`, `dialog()`, `shortcut()`, `shouldFilter()`, `emptyMessage()`, `label()`, `items()`, `defaultValue()`, `filter()`, `value()`, `disablePointerSelection()`, `vimBindings()`, `open()`, `defaultOpen()`, `description()`

**قيم Blade الافتراضية**

- `null` → `id`, `value`, `defaultValue`, `label`, `placeholder`, `emptyMessage`, `description`, `filter`, `filterComponentKey`, `shortcut`, `trigger`, `open`
- `[]` → `items`
- `false` → `loop`, `dialog`, `defaultOpen`, `disabled`, `disablePointerSelection`
- `true` → `shouldFilter`, `vimBindings`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#command) · [المثال](components.ar.md#command) · [English](components.en.md#command)

<a id="drawer"></a>

## لوح جانبي

اعرض مهمة فرعية بجوار المحتوى الأساسي. أضف عنوانًا وحدّد جهة الفتح عبر `side`.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaDrawer;

DgaDrawer::make('example')
    ->dga([
        'trigger' => 'مراجعة الطلب',
        'title' => 'طلبات التراخيص',
        'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة',
    ]);
```

</div>

**Blade** · `dga-open-change`

<div dir="ltr">

```blade
<x-dga::drawer
    trigger="مراجعة الطلب"
    title="طلبات التراخيص"
>
    تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة
</x-dga::drawer>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#drawer)

> **فحص الوصول** · افتح مراجعة الطلب وتحقق من عنوان اللوحة واحتواء التركيز ثم عودته عند الإغلاق.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaDrawer`](../src/Components/DgaDrawer.php) · [`x-dga::drawer`](../resources/views/components/drawer.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `side()`, `trigger()`, `footer()`, `open()`, `dismissible()`, `showCloseButton()`, `icon()`, `size()`, `title()`, `description()`, `modal()`, `defaultOpen()`

**قيم Blade الافتراضية**

- `null` → `id`, `trigger`, `title`, `description`, `footer`, `icon`, `closeLabel`, `open`
- `true` → `showCloseButton`, `dismissible`, `modal`
- `false` → `defaultOpen`, `disabled`
- `'md'` → `size`
- `'end'` → `side`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#drawer) · [المثال](components.ar.md#drawer) · [English](components.en.md#drawer)

<a id="dropdown-menu"></a>

## قائمة إجراءات

اجمع الإجراءات تحت زر واحد. أنشئ القوائم الفرعية عبر `items` المتداخلة واستخدم قيمًا ثابتة لتمييز الإجراءات.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaDropdownMenu;

DgaDropdownMenu::make('example')
    ->dga([
        'items' => [
            ['label' => 'مراجعة الطلب', 'value' => 'review'],
            ['label' => 'عرض المرفقات', 'value' => 'files'],
            [
                'label' => 'المزيد',
                'items' => [['label' => 'إرسال الطلب', 'value' => 'send']],
            ],
        ],
        'trigger' => 'مراجعة الطلب',
    ]);
```

</div>

**Blade** · `dga-select`، `dga-open-change`

<div dir="ltr">

```blade
<x-dga::dropdown-menu
    :items="[
        ['label' => 'مراجعة الطلب', 'value' => 'review'],
        ['label' => 'عرض المرفقات', 'value' => 'files'],
        [
            'label' => 'المزيد',
            'items' => [['label' => 'إرسال الطلب', 'value' => 'send']],
        ],
    ]"
    trigger="مراجعة الطلب"
/>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#dropdown-menu)

> **فحص الوصول** · افتح مراجعة الطلب وادخل القائمة الفرعية بالأسهم وعُد إلى الأصل بمفتاح الهروب.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaDropdownMenu`](../src/Components/DgaDropdownMenu.php) · [`x-dga::dropdown-menu`](../resources/views/components/dropdown-menu.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `trigger()`, `open()`, `align()`, `side()`, `sideOffset()`, `loop()`, `label()`, `items()`, `modal()`, `defaultOpen()`

**قيم Blade الافتراضية**

- `[]` → `items`
- `null` → `trigger`, `label`, `open`
- `false` → `disabled`, `defaultOpen`, `loop`
- `true` → `modal`
- `'start'` → `align`
- `'bottom'` → `side`
- `6` → `sideOffset`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#dropdown-menu) · [المثال](components.ar.md#dropdown-menu) · [English](components.en.md#dropdown-menu)

<a id="filtration"></a>

## لوح تصفية

اجمع قيمة تصفية واحدة أو عدة قيم. طبّقها في استعلام المكوّن الأب وأعِد الترقيم إلى الصفحة الأولى بعد التغيير.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaFiltration;

DgaFiltration::make('example')
    ->dga([
        'label' => 'المدينة',
        'options' => ['riyadh' => 'الرياض', 'jeddah' => 'جدة'],
        'searchable' => true,
    ]);
```

</div>

**Blade** · `dga-apply`، `dga-clear`

<div dir="ltr">

```blade
<x-dga::filtration
    label="المدينة"
    :options="['riyadh' => 'الرياض', 'jeddah' => 'جدة']"
    searchable
/>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#filtration)

> **فحص الوصول** · افتح تصفية وحدد حالة ثم طبّق التصفية وراجع عودة التركيز واختبر المسح.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaFiltration`](../src/Components/DgaFiltration.php) · [`x-dga::filtration`](../resources/views/components/filtration.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `trigger()`, `overlay()`, `open()`, `options()`, `multiple()`, `searchable()`, `closeOnApply()`, `label()`, `size()`, `items()`

**قيم Blade الافتراضية**

- `[]` → `items`, `options`, `defaultValue`
- `null` → `trigger`, `label`, `name`, `open`, `value`, `searchPlaceholder`, `collapseAfter`, `applyLabel`, `clearLabel`
- `false` → `defaultOpen`, `searchable`, `disabled`
- `true` → `overlay`, `closeOnApply`, `multiple`
- `'lg'` → `size`
- `'bottom'` → `side`
- `'start'` → `align`
- `4` → `sideOffset`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#filtration) · [المثال](components.ar.md#filtration) · [English](components.en.md#filtration)

<a id="menubar"></a>

## شريط قوائم

نظّم عدة قوائم أوامر في شريط أفقي. خصّص لكل عنصر رئيسي قائمة إجراءات مستقلة.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaMenubar;

DgaMenubar::make('example')
    ->dga([
        'items' => [
            [
                'label' => 'طلبات التراخيص',
                'items' => [
                    ['label' => 'مراجعة الطلب', 'value' => 'review'],
                    ['label' => 'عرض المرفقات', 'value' => 'files'],
                    [
                        'label' => 'المزيد',
                        'items' => [
                            ['label' => 'إرسال الطلب', 'value' => 'send'],
                        ],
                    ],
                ],
            ],
            [
                'label' => 'طلب جديد',
                'items' => [['label' => 'إرسال الطلب']],
            ],
        ],
    ]);
```

</div>

**Blade** · `dga-change`، `dga-select`

<div dir="ltr">

```blade
<x-dga::menubar
    :items="[
        [
            'label' => 'طلبات التراخيص',
            'items' => [
                ['label' => 'مراجعة الطلب', 'value' => 'review'],
                ['label' => 'عرض المرفقات', 'value' => 'files'],
                [
                    'label' => 'المزيد',
                    'items' => [
                        ['label' => 'إرسال الطلب', 'value' => 'send'],
                    ],
                ],
            ],
        ],
        ['label' => 'طلب جديد', 'items' => [['label' => 'إرسال الطلب']]],
    ]"
/>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#menubar)

> **فحص الوصول** · انتقل بين طلبات التراخيص وطلب جديد بالأسهم وراجع إغلاق القائمة الفرعية.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaMenubar`](../src/Components/DgaMenubar.php) · [`x-dga::menubar`](../resources/views/components/menubar.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `loop()`, `label()`, `variant()`, `size()`, `items()`

**قيم Blade الافتراضية**

- `[]` → `items`
- `null` → `label`, `value`, `defaultValue`
- `'md'` → `size`
- `'default'` → `variant`
- `false` → `disabled`
- `true` → `loop`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#menubar) · [المثال](components.ar.md#menubar) · [English](components.en.md#menubar)

<a id="modal"></a>

## نافذة حوار

اعرض مهمة محددة بعنوان واضح ووسيلة إغلاق صريحة وإجراء تأكيد عند الحاجة.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaModal;

DgaModal::make('example')
    ->dga([
        'trigger' => 'مراجعة الطلب',
        'title' => 'طلبات التراخيص',
        'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة',
    ]);
```

</div>

**Blade** · `dga-open-change`

<div dir="ltr">

```blade
<x-dga::modal
    trigger="مراجعة الطلب"
    title="طلبات التراخيص"
>
    تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة
</x-dga::modal>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#modal)

> **فحص الوصول** · افتح مراجعة الطلب وراجع عنوان الحوار ثم أغلقه وتحقّق من عودة التركيز.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaModal`](../src/Components/DgaModal.php) · [`x-dga::modal`](../resources/views/components/modal.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `trigger()`, `footer()`, `open()`, `dismissible()`, `showCloseButton()`, `icon()`, `size()`, `title()`, `description()`, `modal()`, `defaultOpen()`

**قيم Blade الافتراضية**

- `null` → `id`, `trigger`, `title`, `description`, `footer`, `icon`, `closeLabel`, `open`
- `true` → `showCloseButton`, `dismissible`, `modal`
- `false` → `defaultOpen`, `centered`, `disabled`
- `'default'` → `size`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#modal) · [المثال](components.ar.md#modal) · [English](components.en.md#modal)

<a id="popover"></a>

## لوح منبثق

اعرض لوحة صغيرة مرتبطة بزر وحدّد جهتها ومحاذاتها وأبقِ إجراءاتها المهمة قابلة للوصول.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaPopover;

DgaPopover::make('example')
    ->dga([
        'trigger' => 'مراجعة الطلب',
        'title' => 'طلبات التراخيص',
        'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة',
    ]);
```

</div>

**Blade** · `dga-open-change`

<div dir="ltr">

```blade
<x-dga::popover
    trigger="مراجعة الطلب"
    title="طلبات التراخيص"
>
    تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة
</x-dga::popover>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#popover)

> **فحص الوصول** · افتح مراجعة الطلب وتأكد من إغلاق اللوحة وعودة التركيز إلى الزر.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaPopover`](../src/Components/DgaPopover.php) · [`x-dga::popover`](../resources/views/components/popover.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `trigger()`, `open()`, `side()`, `text()`, `title()`, `align()`, `arrow()`, `label()`, `size()`, `modal()`, `defaultOpen()`

**قيم Blade الافتراضية**

- `null` → `id`, `trigger`, `label`, `title`, `text`, `open`, `closeLabel`
- `'bottom'` → `side`
- `'center'` → `align`
- `6` → `sideOffset`
- `false` → `modal`, `arrow`, `defaultOpen`, `disabled`, `inverted`, `icon`
- `700` → `delayDuration`
- `'md'` → `size`
- `true` → `showCloseButton`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#popover) · [المثال](components.ar.md#popover) · [English](components.en.md#popover)

<a id="slideout-menu"></a>

## قائمة منزلقة

انقل التنقل إلى لوحة جانبية في الشاشات الصغيرة وحافظ على عناوين المجموعات والوجهة الحالية.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaSlideoutMenu;

DgaSlideoutMenu::make('example')
    ->dga([
        'items' => [
            [
                'label' => 'طلبات التراخيص',
                'href' => '#records',
                'active' => true,
            ],
            ['label' => 'طلب جديد', 'href' => '#create'],
        ],
    ]);
```

</div>

**Blade** · `dga-open-change`

<div dir="ltr">

```blade
<x-dga::slideout-menu
    :items="[
        [
            'label' => 'طلبات التراخيص',
            'href' => '#records',
            'active' => true,
        ],
        ['label' => 'طلب جديد', 'href' => '#create'],
    ]"
/>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#slideout-menu)

> **فحص الوصول** · افتح القائمة وراجع الروابط ثم تحقق من الإغلاق وعودة التركيز.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaSlideoutMenu`](../src/Components/DgaSlideoutMenu.php) · [`x-dga::slideout-menu`](../resources/views/components/slideout-menu.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `trigger()`, `open()`, `footer()`, `side()`, `background()`, `title()`, `description()`, `items()`, `modal()`, `defaultOpen()`

**قيم Blade الافتراضية**

- `[]` → `items`
- `'start'` → `side`
- `'gray'` → `background`
- `true` → `modal`, `showCloseButton`
- `null` → `trigger`, `title`, `description`, `icon`, `footer`, `closeLabel`, `open`, `id`
- `false` → `defaultOpen`, `sidebarButton`, `headerButton`, `disabled`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#slideout-menu) · [المثال](components.ar.md#slideout-menu) · [English](components.en.md#slideout-menu)

<a id="empty-state"></a>

## حالة فارغة

وضّح سبب خلو القائمة واقترح خطوة تالية مناسبة. خصّص رسالة أخرى لفشل الطلب.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaEmptyState;

DgaEmptyState::make('example')
    ->dga(['title' => 'لا توجد طلبات', 'description' => 'طلب جديد']);
```

</div>

**Blade** · العنوان والوصف

<div dir="ltr">

```blade
<x-dga::empty-state title="لا توجد طلبات" description="طلب جديد" />
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#empty-state)

> **فحص الوصول** · اقرأ لا توجد طلبات ثم الخطوة التالية وأبق الرسالة ظاهرة.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaEmptyState`](../src/Components/DgaEmptyState.php) · [`x-dga::empty-state`](../resources/views/components/empty-state.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\EmptyState`

**طرق PHP**

`make()`, `dga()`, `heading()`, `description()`, `footer()`, `title()`, `content()`, `size()`, `variant()`

**قيم Blade الافتراضية**

- `'default'` → `variant`
- `'md'` → `size`
- `null` → `icon`, `title`, `description`, `action`, `secondaryAction`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#empty-state) · [المثال](components.ar.md#empty-state) · [English](components.en.md#empty-state)

<a id="inline-alert"></a>

## تنبيه مضمن

ضع التنبيه قرب المهمة المعنية بعنوان واضح وحدّد `live` للإعلانات المتغيرة.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaInlineAlert;

DgaInlineAlert::make('example')
    ->dga([
        'title' => 'حُفظ الطلب بنجاح',
        'type' => 'success',
        'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة',
    ]);
```

</div>

**Blade** · `live`، واختياريًا `dga-dismiss`

<div dir="ltr">

```blade
<x-dga::inline-alert
    title="حُفظ الطلب بنجاح"
    type="success"
>
    تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة
</x-dga::inline-alert>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#inline-alert)

> **فحص الوصول** · اقرأ حُفظ الطلب بنجاح ووصفه واضبط الإعلان عند ظهور رسالة بعد إجراء.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaInlineAlert`](../src/Components/DgaInlineAlert.php) · [`x-dga::inline-alert`](../resources/views/components/inline-alert.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Callout`

**طرق PHP**

`make()`, `dga()`, `success()`, `warning()`, `danger()`, `actions()`, `type()`, `title()`, `content()`

**قيم Blade الافتراضية**

- `null` → `title`, `description`, `icon`, `actions`, `closeLabel`, `live`
- `false` → `dismissible`
- `true` → `open`
- `'neutral'` → `type`
- `'white'` → `appearance`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#inline-alert) · [المثال](components.ar.md#inline-alert) · [English](components.en.md#inline-alert)

<a id="notification"></a>

## إشعار

اعرض رسالة داخل الصفحة. أضف مقدمة عبر `lead` أو عنوانًا عبر `title` ووضّح طريقة معالجة الخطأ.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaNotification;

DgaNotification::make('example')
    ->dga([
        'title' => 'حُفظ الطلب بنجاح',
        'type' => 'success',
        'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة',
    ]);
```

</div>

**Blade** · `live`، واختياريًا `dga-dismiss`

<div dir="ltr">

```blade
<x-dga::notification
    title="حُفظ الطلب بنجاح"
    type="success"
>
    تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة
</x-dga::notification>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#notification)

> **فحص الوصول** · اقرأ حُفظ الطلب بنجاح مع الرسالة واستخدم الإعلان الفوري للأحداث العاجلة فقط.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaNotification`](../src/Components/DgaNotification.php) · [`x-dga::notification`](../resources/views/components/notification.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `type()`, `lead()`, `icon()`, `open()`, `success()`, `dismissible()`, `title()`, `description()`

**قيم Blade الافتراضية**

- `null` → `title`, `description`, `icon`, `actions`, `closeLabel`, `live`, `lead`
- `false` → `dismissible`
- `true` → `open`
- `'neutral'` → `type`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#notification) · [المثال](components.ar.md#notification) · [English](components.en.md#notification)

<a id="notification-toast"></a>

## إشعار منبثق

أرسل إشعارًا موجزًا بعد الإجراء. استخدم مخزنًا مسمى لفصل قوائم الانتظار وأبقِ التعليمات المهمة متاحة في الصفحة.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaNotificationToast;

DgaNotificationToast::make()
    ->dga([
        'title' => 'حُفظ الطلب بنجاح',
        'variant' => 'success',
        'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة',
    ])
    ->send();
```

</div>

**Blade** · `send()` أو `dispatchTo()`

<div dir="ltr">

```blade
<x-dga::notification-toast
    title="حُفظ الطلب بنجاح"
    variant="success"
>
    تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة
</x-dga::notification-toast>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#notification-toast)

> **فحص الوصول** · راجع رسالة الحفظ وزر الإغلاق واختبر المؤقت عند انتقال التركيز إلى الإشعار.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaNotificationToast`](../src/Components/DgaNotificationToast.php) · [`x-dga::notification-toast`](../resources/views/components/notification-toast.blade.php)

**الصنف الأساسي** · `Filament\Notifications\Notification`

**طرق PHP**

`make()`, `dga()`, `title()`, `body()`, `success()`, `danger()`, `duration()`, `send()`, `variant()`, `store()`, `toastAction()`, `secondaryToastAction()`, `dispatchTo()`, `dismissFrom()`, `toToast()`

**قيم Blade الافتراضية**

- `null` → `title`, `description`, `icon`, `actions`, `closeLabel`, `live`, `swipeDirection`, `store`
- `true` → `open`, `closeButton`
- `'default'` → `variant`
- `4000` → `duration`
- `'bottom-end'` → `position`
- `false` → `containerized`, `hideIcon`
- `[]` → `toasts`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#notification-toast) · [المثال](components.ar.md#notification-toast) · [English](components.en.md#notification-toast)

<a id="progress"></a>

## مؤشر تقدم

اعرض مقدار العمل المنجز بالنسبة إلى `max`. مرّر قيمة فارغة عند عدم معرفة النسبة وأضف تسمية.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaProgress;

DgaProgress::make('example')
    ->dga(['label' => 'طلبات التراخيص', 'value' => 65]);
```

</div>

**Blade** · `value`، `max`

<div dir="ltr">

```blade
<x-dga::progress label="طلبات التراخيص" :value="65" />
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#progress)

> **فحص الوصول** · راجع تقدم طلبات التراخيص بقيمة 65 من 100 واترك القيمة فارغة عند جهل النسبة.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaProgress`](../src/Components/DgaProgress.php) · [`x-dga::progress`](../resources/views/components/progress.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `value()`, `max()`, `progressState()`, `helperText()`, `showValue()`, `description()`, `segments()`, `circular()`, `label()`, `variant()`, `size()`, `valueLabel()`

**قيم Blade الافتراضية**

- `null` → `id`, `value`, `getValueLabel`, `label`, `helperText`, `segments`, `thickness`, `description`
- `'md'` → `size`
- `'normal'` → `state`
- `'primary'` → `variant`
- `100` → `max`
- `true` → `showValue`
- `false` → `required`, `circular`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#progress) · [المثال](components.ar.md#progress) · [English](components.en.md#progress)

<a id="skeleton"></a>

## هيكل تحميل

احجز أبعاد المحتوى النهائي أثناء التحميل وأزِل الهيكل عند وصول البيانات.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaSkeleton;

DgaSkeleton::make('example')
    ->dga(['shape' => 'text', 'width' => '75%']);
```

</div>

**Blade** · عرض شرطي

<div dir="ltr">

```blade
<x-dga::skeleton shape="text" width="75%" />
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#skeleton)

> **فحص الوصول** · يتجاهل القارئ الهيكل الزخرفي. أضف حالة تحميل في المنطقة المحيطة عند الحاجة.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaSkeleton`](../src/Components/DgaSkeleton.php) · [`x-dga::skeleton`](../resources/views/components/skeleton.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `shape()`, `animation()`, `width()`, `height()`

**قيم Blade الافتراضية**

- `'text'` → `shape`
- `'shimmer'` → `animation`
- `null` → `width`, `height`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#skeleton) · [المثال](components.ar.md#skeleton) · [English](components.en.md#skeleton)

<a id="spinner"></a>

## مؤشر تحميل

وضّح الانتظار القصير بتسمية تصف الحالة واستخدم شريط تقدم عند معرفة النسبة.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaSpinner;

DgaSpinner::make('example')
    ->dga(['label' => 'قيد المراجعة', 'size' => 'md']);
```

</div>

**Blade** · `label`

<div dir="ltr">

```blade
<x-dga::spinner label="قيد المراجعة" size="md" />
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#spinner)

> **فحص الوصول** · تحقق من حالة قيد المراجعة مرة واحدة وأخفِ المؤشر المكرر داخل زر مسمى.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaSpinner`](../src/Components/DgaSpinner.php) · [`x-dga::spinner`](../resources/views/components/spinner.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `tone()`, `accessibleLabel()`, `label()`, `size()`

**قيم Blade الافتراضية**

- `null` → `size`, `tone`, `label`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#spinner) · [المثال](components.ar.md#spinner) · [English](components.en.md#spinner)

<a id="tooltip"></a>

## تلميح

أضف شرحًا مختصرًا لعنصر يقبل التركيز. استخدم لوحة منبثقة إذا كان المحتوى يتطلب تفاعلًا.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaTooltip;

DgaTooltip::make('example')
    ->dga([
        'trigger' => 'مراجعة الطلب',
        'title' => 'طلبات التراخيص',
        'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة',
    ]);
```

</div>

**Blade** · زر الفتح والمحتوى الداخلي

<div dir="ltr">

```blade
<x-dga::tooltip
    trigger="مراجعة الطلب"
    title="طلبات التراخيص"
>
    تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة
</x-dga::tooltip>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#tooltip)

> **فحص الوصول** · ركّز على مراجعة الطلب وتحقق من وصف التلميح وأغلقه بمفتاح الهروب. أبقِ المعلومات الأساسية ظاهرة.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaTooltip`](../src/Components/DgaTooltip.php) · [`x-dga::tooltip`](../resources/views/components/tooltip.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `trigger()`, `text()`, `side()`, `open()`, `delayDuration()`, `title()`, `align()`, `arrow()`, `label()`, `disableHoverableContent()`

**قيم Blade الافتراضية**

- `null` → `id`, `trigger`, `label`, `title`, `text`, `open`
- `'top'` → `side`
- `'center'` → `align`
- `6` → `sideOffset`
- `true` → `arrow`
- `false` → `defaultOpen`, `disableHoverableContent`, `disabled`, `inverted`, `icon`
- `700` → `delayDuration`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#tooltip) · [المثال](components.ar.md#tooltip) · [English](components.en.md#tooltip)

<a id="aspect-ratio"></a>

## نسبة الأبعاد

احجز مساحة للصورة أو الفيديو قبل التحميل. مرّر حاصل قسمة العرض على الارتفاع إلى `ratio` وضع الوسائط داخل المكوّن.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaAspectRatio;

DgaAspectRatio::make('example')
    ->dga([
        'ratio' => 1.7777777777777777,
        'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة',
    ]);
```

</div>

**Blade** · المحتوى الداخلي

<div dir="ltr">

```blade
<x-dga::aspect-ratio
    :ratio="1.7777777777777777"
>
    تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة
</x-dga::aspect-ratio>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#aspect-ratio)

> **فحص الوصول** · تحقّق من ترتيب وصف الخدمة عند تغيير العرض وأضف بديلًا للوسائط.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaAspectRatio`](../src/Components/DgaAspectRatio.php) · [`x-dga::aspect-ratio`](../resources/views/components/aspect-ratio.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `ratio()`

**قيم Blade الافتراضية**

- `1` → `ratio`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#aspect-ratio) · [المثال](components.ar.md#aspect-ratio) · [English](components.en.md#aspect-ratio)

<a id="avatar"></a>

## صورة رمزية

عرّف بالشخص عبر `src` و`alt`، واستخدم `fallback` للأحرف الأولى و`statusLabel` لوصف حالة الاتصال.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaAvatar;

DgaAvatar::make('example')
    ->dga([
        'fallback' => 'س م',
        'status' => 'online',
        'statusLabel' => 'متصل',
    ]);
```

</div>

**Blade** · الصورة والبديل

<div dir="ltr">

```blade
<x-dga::avatar fallback="س م" status="online" status-label="متصل" />
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#avatar)

> **فحص الوصول** · تحقّق من الحرفين س م وحالة متصل وأضف وصفًا للصورة ذات المعنى.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaAvatar`](../src/Components/DgaAvatar.php) · [`x-dga::avatar`](../resources/views/components/avatar.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `src()`, `alt()`, `fallback()`, `shape()`, `status()`, `statusLabel()`, `border()`, `colorScheme()`, `label()`, `size()`

**قيم Blade الافتراضية**

- `'md'` → `size`
- `'circle'` → `shape`
- `null` → `status`, `statusLabel`, `src`, `alt`, `fallback`, `label`
- `'default'` → `colorScheme`
- `false` → `border`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#avatar) · [المثال](components.ar.md#avatar) · [English](components.en.md#avatar)

<a id="card"></a>

## بطاقة

اجمع العنوان والوصف والإجراءات المرتبطة في بطاقة. ضع المحتوى داخلها والإجراءات الثانوية في `footer`.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaCard;

DgaCard::make('example')
    ->dga([
        'heading' => 'طلبات التراخيص',
        'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة',
    ]);
```

</div>

**Blade** · العنوان والمحتوى الداخلي

<div dir="ltr">

```blade
<x-dga::card
    heading="طلبات التراخيص"
>
    تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة
</x-dga::card>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#card)

> **فحص الوصول** · اقرأ عنوان طلبات التراخيص قبل المحتوى وأبقِ الإجراءات قابلة للتركيز.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaCard`](../src/Components/DgaCard.php) · [`x-dga::card`](../resources/views/components/card.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Section`

**طرق PHP**

`make()`, `dga()`, `heading()`, `description()`, `collapsible()`, `footerActions()`, `title()`, `content()`, `size()`, `variant()`

**قيم Blade الافتراضية**

- `'default'` → `variant`
- `'md'` → `padding`, `size`
- `'vertical'` → `orientation`
- `'start'` → `align`
- `false` → `interactive`, `disabled`, `selectable`, `defaultSelected`, `expandable`, `defaultExpanded`, `featured`
- `null` → `selected`, `expanded`, `expandLabel`, `heading`, `title`, `description`, `icon`, `header`, `footer`, `image`, `details`, `minLines`, `clamp`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#card) · [المثال](components.ar.md#card) · [English](components.en.md#card)

<a id="code-snippet"></a>

## مقتطف كود

مرّر الشيفرة إلى `code`. حدّد عدد الأسطر عبر `maxLines` وامنح إجراء النسخ تسمية واضحة.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaCodeSnippet;

DgaCodeSnippet::make('example')
    ->dga([
        'code' => 'DgaButton::make(\'submit\')->label(\'إرسال الطلب\');',
    ]);
```

</div>

**Blade** · `dga-copy`

<div dir="ltr">

```blade
<x-dga::code-snippet
    :code="'DgaButton::make(\'submit\')->label(\'إرسال الطلب\');'"
/>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#code-snippet)

> **فحص الوصول** · اقرأ الشيفرة بترتيبها وفعّل نسخ الشيفرة وتحقق من النتيجة.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaCodeSnippet`](../src/Components/DgaCodeSnippet.php) · [`x-dga::code-snippet`](../resources/views/components/code-snippet.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `languages()`, `code()`, `value()`, `lineNumbers()`, `maxLines()`, `copyLabel()`, `inline()`, `showMoreLabel()`, `showLessLabel()`, `label()`, `renderCode()`

**قيم Blade الافتراضية**

- `null` → `code`, `renderCode`, `prefix`, `value`, `defaultValue`, `maxLines`, `copyLabel`, `copiedLabel`, `showMoreLabel`, `showLessLabel`, `label`
- `[]` → `languages`
- `false` → `inline`
- `true` → `lineNumbers`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#code-snippet) · [المثال](components.ar.md#code-snippet) · [English](components.en.md#code-snippet)

<a id="description-list"></a>

## قائمة وصف

اربط كل مصطلح بقيمته في ملخص للقراءة. استخدم مصفوفة ترابطية للقيم البسيطة.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaDescriptionList;

DgaDescriptionList::make('example')
    ->dga([
        'items' => ['طلبات التراخيص' => 'DGA-2048', 'المدينة' => 'الرياض'],
    ]);
```

</div>

**Blade** · `items`

<div dir="ltr">

```blade
<x-dga::description-list
    :items="['طلبات التراخيص' => 'DGA-2048', 'المدينة' => 'الرياض']"
/>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#description-list)

> **فحص الوصول** · اقرأ كل مصطلح مع قيمته مثل المدينة والرياض.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaDescriptionList`](../src/Components/DgaDescriptionList.php) · [`x-dga::description-list`](../resources/views/components/description-list.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `orientation()`, `divided()`, `items()`

**قيم Blade الافتراضية**

- `[]` → `items`
- `'horizontal'` → `orientation`
- `false` → `divided`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#description-list) · [المثال](components.ar.md#description-list) · [English](components.en.md#description-list)

<a id="digital-stamp"></a>

## ختم رقمي

اشرح طريقة التحقق من النطاق الحكومي والاتصال الآمن. استخدم بيانات التسجيل التي تصدرها الجهة المختصة فقط.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaDigitalStamp;

DgaDigitalStamp::make('example')
    ->dga(['statement' => 'بيئة تجريبية للخدمات الرقمية']);
```

</div>

**Blade** · `dga-open-change`

<div dir="ltr">

```blade
<x-dga::digital-stamp statement="بيئة تجريبية للخدمات الرقمية" />
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#digital-stamp)

> **فحص الوصول** · وسّع إرشادات التحقق من الموقع واحرص على استخدام بيانات تسجيل صحيحة عند النشر.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaDigitalStamp`](../src/Components/DgaDigitalStamp.php) · [`x-dga::digital-stamp`](../resources/views/components/digital-stamp.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `extension()`, `registrationNumber()`, `registrationHref()`, `statement()`, `triggerLabel()`, `open()`

**قيم Blade الافتراضية**

- `'gov.sa'` → `extension`
- `null` → `statement`, `triggerLabel`, `domainTitle`, `domainDescription`, `securityTitle`, `securityDescription`, `registrationLabel`, `registrationNumber`, `registrationHref`, `logo`, `open`
- `false` → `defaultOpen`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#digital-stamp) · [المثال](components.ar.md#digital-stamp) · [English](components.en.md#digital-stamp)

<a id="divider"></a>

## فاصل

افصل الأقسام بتسمية أفقية اختيارية. فعّل `decorative` إذا كان الخط للزينة فقط.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaDivider;

DgaDivider::make('example')
    ->dga(['slot' => 'طلبات التراخيص']);
```

</div>

**Blade** · التسمية أو المحتوى الداخلي

<div dir="ltr">

```blade
<x-dga::divider>طلبات التراخيص</x-dga::divider>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#divider)

> **فحص الوصول** · تحقّق من اسم الفاصل طلبات التراخيص وتجاهل الخطوط الزخرفية.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaDivider`](../src/Components/DgaDivider.php) · [`x-dga::divider`](../resources/views/components/divider.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `orientation()`, `tone()`, `decorative()`, `labelPosition()`, `label()`, `variant()`

**قيم Blade الافتراضية**

- `'horizontal'` → `orientation`
- `'solid'` → `variant`
- `'neutral'` → `tone`
- `'center'` → `labelPosition`
- `false` → `decorative`
- `null` → `label`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#divider) · [المثال](components.ar.md#divider) · [English](components.en.md#divider)

<a id="list"></a>

## قائمة

استخدم `ordered` للتسلسل و`unordered` للمجموعات. عبّر عن معنى الأيقونة في نص العنصر.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaList;

DgaList::make('example')
    ->dga(['items' => ['طلب جديد', 'قيد المراجعة', 'معتمد']]);
```

</div>

**Blade** · `items`

<div dir="ltr">

```blade
<x-dga::list :items="['طلب جديد', 'قيد المراجعة', 'معتمد']" />
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#list)

> **فحص الوصول** · تنقل بين حالات الطلب الثلاث وتحقّق من حدود كل عنصر.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaList`](../src/Components/DgaList.php) · [`x-dga::list`](../resources/views/components/list.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `tone()`, `variant()`, `items()`

**قيم Blade الافتراضية**

- `[]` → `items`
- `'unordered'` → `variant`
- `'neutral'` → `tone`
- `null` → `icon`
- `1` → `level`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#list) · [المثال](components.ar.md#list) · [English](components.en.md#list)

<a id="metric"></a>

## مؤشر أداء

اعرض القيمة ومقدار تغيّرها. حدّد الاتجاه عبر `trend` وفترة المقارنة عبر `changeLabel`.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaMetric;

DgaMetric::make('example')
    ->dga([
        'label' => 'طلبات التراخيص',
        'value' => '1,280',
        'change' => '12%',
        'trend' => 'up',
    ]);
```

</div>

**Blade** · `value`، `trend`، `data`

<div dir="ltr">

```blade
<x-dga::metric label="طلبات التراخيص" value="1,280" change="12%" trend="up" />
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#metric)

> **فحص الوصول** · اقرأ القيمة 1,280 وارتفاع 12% وتأكد من وضوح الاتجاه دون السهم.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaMetric`](../src/Components/DgaMetric.php) · [`x-dga::metric`](../resources/views/components/metric.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `value()`, `change()`, `trend()`, `layout()`, `changeLabel()`, `footer()`, `data()`, `changeType()`, `icon()`, `label()`

**قيم Blade الافتراضية**

- `'large'` → `layout`
- `null` → `icon`, `label`, `action`, `value`, `change`, `trend`, `changeLabel`, `chart`, `markers`, `footer`
- `'01'` → `changeType`
- `[]` → `data`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#metric) · [المثال](components.ar.md#metric) · [English](components.en.md#metric)

<a id="quote"></a>

## اقتباس

ضع نص الاقتباس داخل المكوّن واسم صاحبه في `author` وأضف مرجعًا دقيقًا.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaQuote;

DgaQuote::make('example')
    ->dga([
        'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة',
        'author' => 'طلبات التراخيص',
    ]);
```

</div>

**Blade** · المحتوى الداخلي و`author`

<div dir="ltr">

```blade
<x-dga::quote
    author="طلبات التراخيص"
>
    تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة
</x-dga::quote>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#quote)

> **فحص الوصول** · اقرأ الاقتباس قبل اسم صاحبه وأضف المصدر عند توفره.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaQuote`](../src/Components/DgaQuote.php) · [`x-dga::quote`](../resources/views/components/quote.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `quoteTitle()`, `author()`, `authorTitle()`, `cite()`, `whiteBackground()`, `size()`

**قيم Blade الافتراضية**

- `'lg'` → `size`
- `true` → `whiteBackground`
- `null` → `quoteTitle`, `author`, `authorTitle`, `avatar`, `cite`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#quote) · [المثال](components.ar.md#quote) · [English](components.en.md#quote)

<a id="saudi-riyal"></a>

## الريال السعودي

مرّر مبلغًا رقميًا وحدّد منازل العرض عبر `decimals`. استخدم `currencyLabel` لاسم العملة المقروء.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaSaudiRiyal;

DgaSaudiRiyal::make('example')
    ->dga(['value' => 1250.5, 'decimals' => 2]);
```

</div>

**Blade** · `value` و`decimals`

<div dir="ltr">

```blade
<x-dga::saudi-riyal :value="1250.5" :decimals="2" />
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#saudi-riyal)

> **فحص الوصول** · راجع نطق المبلغ 1,250.50 مع اسم الريال السعودي والكسور في الاتجاهين.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaSaudiRiyal`](../src/Components/DgaSaudiRiyal.php) · [`x-dga::saudi-riyal`](../resources/views/components/saudi-riyal.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `value()`, `decimals()`, `numerals()`, `tone()`, `currencyLabel()`, `symbolOnly()`, `appearance()`, `locale()`, `size()`

**قيم Blade الافتراضية**

- `null` → `value`, `size`, `decimals`, `currencyLabel`, `locale`
- `'default'` → `tone`
- `'latn'` → `numerals`
- `false` → `symbolOnly`
- `'plain'` → `appearance`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#saudi-riyal) · [المثال](components.ar.md#saudi-riyal) · [English](components.en.md#saudi-riyal)

<a id="status-tag"></a>

## وسم الحالة

اربط الحالة المختصرة بلون مناسب واختر نصًا واضحًا عند قراءته منفردًا.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaStatusTag;

DgaStatusTag::make('example')
    ->dga(['tone' => 'success', 'slot' => 'معتمد']);
```

</div>

**Blade** · اللون والمحتوى الداخلي

<div dir="ltr">

```blade
<x-dga::status-tag tone="success">معتمد</x-dga::status-tag>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#status-tag)

> **فحص الوصول** · تأكد من ظهور معتمد نصيًا دون الاعتماد على اللون الأخضر.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaStatusTag`](../src/Components/DgaStatusTag.php) · [`x-dga::status-tag`](../resources/views/components/status-tag.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `tone()`, `status()`, `success()`, `label()`, `size()`

**قيم Blade الافتراضية**

- `'neutral'` → `tone`
- `'subtle'` → `status`
- `'md'` → `size`
- `null` → `label`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#status-tag) · [المثال](components.ar.md#status-tag) · [English](components.en.md#status-tag)

<a id="structured-list"></a>

## قائمة منظمة

اعرض صفوفًا متناسقة تحت أعمدة مسماة. فعّل `compact` لتقليل التباعد وأضف رسالة لحالة الفراغ.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaStructuredList;

DgaStructuredList::make('example')
    ->dga([
        'caption' => 'طلبات التراخيص',
        'columns' => [
            'id' => ['label' => '#', 'sortable' => true],
            'city' => 'المدينة',
            'status' => 'الحالة',
        ],
        'rows' => [
            ['id' => 2048, 'city' => 'الرياض', 'status' => 'قيد المراجعة'],
            ['id' => 1024, 'city' => 'جدة', 'status' => 'معتمد'],
        ],
        'selectable' => true,
    ]);
```

</div>

**Blade** · `rows` و`columns`

<div dir="ltr">

```blade
<x-dga::structured-list
    caption="طلبات التراخيص"
    :columns="[
        'id' => ['label' => '#', 'sortable' => true],
        'city' => 'المدينة',
        'status' => 'الحالة',
    ]"
    :rows="[
        ['id' => 2048, 'city' => 'الرياض', 'status' => 'قيد المراجعة'],
        ['id' => 1024, 'city' => 'جدة', 'status' => 'معتمد'],
    ]"
    selectable
/>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#structured-list)

> **فحص الوصول** · راجع عنوان جدول طلبات التراخيص وربط قيم الصفوف بالأعمدة.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaStructuredList`](../src/Components/DgaStructuredList.php) · [`x-dga::structured-list`](../resources/views/components/structured-list.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `compact()`, `rowDivider()`, `colDivider()`, `tableColumns()`, `rows()`, `caption()`, `contained()`, `selectable()`, `selected()`, `emptyMessage()`

**قيم Blade الافتراضية**

- `[]` → `columns`, `rows`, `selected`
- `null` → `caption`, `footer`, `emptyMessage`
- `false` → `selectable`, `compact`, `contained`
- `true` → `rowDivider`, `colDivider`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#structured-list) · [المثال](components.ar.md#structured-list) · [English](components.en.md#structured-list)

<a id="table"></a>

## جدول

طابق `columns` مع مفاتيح الصفوف. استخدم `tableColumns()` لأعمدة البيانات في PHP و`columns()` لتخطيط المخطط.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaTable;

DgaTable::make('example')
    ->dga([
        'caption' => 'طلبات التراخيص',
        'columns' => [
            'id' => ['label' => '#', 'sortable' => true],
            'city' => 'المدينة',
            'status' => 'الحالة',
        ],
        'rows' => [
            ['id' => 2048, 'city' => 'الرياض', 'status' => 'قيد المراجعة'],
            ['id' => 1024, 'city' => 'جدة', 'status' => 'معتمد'],
        ],
        'selectable' => true,
    ]);
```

</div>

**Blade** · `dga-sort`، `dga-select`

<div dir="ltr">

```blade
<x-dga::table
    caption="طلبات التراخيص"
    :columns="[
        'id' => ['label' => '#', 'sortable' => true],
        'city' => 'المدينة',
        'status' => 'الحالة',
    ]"
    :rows="[
        ['id' => 2048, 'city' => 'الرياض', 'status' => 'قيد المراجعة'],
        ['id' => 1024, 'city' => 'جدة', 'status' => 'معتمد'],
    ]"
    selectable
/>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#table)

> **فحص الوصول** · تنقّل عبر أعمدة طلبات التراخيص واختبر اتجاه الفرز والتحديد بلوحة المفاتيح.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaTable`](../src/Components/DgaTable.php) · [`x-dga::table`](../resources/views/components/table.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `tableColumns()`, `rows()`, `caption()`, `striped()`, `contained()`, `stickyHeader()`, `selectable()`, `selected()`, `maxHeight()`, `emptyMessage()`, `size()`

**قيم Blade الافتراضية**

- `[]` → `columns`, `rows`, `selected`
- `null` → `caption`, `maxHeight`, `footer`, `emptyMessage`
- `'md'` → `size`
- `false` → `striped`, `contained`, `stickyHeader`, `selectable`, `structured`, `compact`
- `true` → `rowDivider`, `colDivider`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#table) · [المثال](components.ar.md#table) · [English](components.en.md#table)

<a id="tag"></a>

## وسم

أضف وسمًا للفئة أو الاختيار. فعّل الإزالة عندما يكون أثرها واضحًا.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaTag;

DgaTag::make('example')
    ->dga(['label' => 'قيد المراجعة']);
```

</div>

**Blade** · حدث اختياري `dga-dismiss`

<div dir="ltr">

```blade
<x-dga::tag label="قيد المراجعة" />
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#tag)

> **فحص الوصول** · اقرأ قيد المراجعة وخصّص اسم زر الإزالة عندما يكون الوسم قابلًا للحذف.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaTag`](../src/Components/DgaTag.php) · [`x-dga::tag`](../resources/views/components/tag.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `success()`, `shape()`, `outlined()`, `dismissible()`, `color()`, `startIcon()`, `endIcon()`, `label()`, `variant()`, `size()`

**قيم Blade الافتراضية**

- `null` → `variant`, `closeLabel`, `startIcon`, `endIcon`, `label`
- `'default'` → `color`
- `'md'` → `size`
- `'pill'` → `shape`
- `false` → `iconOnly`, `outlined`, `dismissible`
- `true` → `open`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#tag) · [المثال](components.ar.md#tag) · [English](components.en.md#tag)

<a id="timeline"></a>

## مخطط زمني

رتّب الأحداث زمنيًا. مرّر النص الظاهر إلى `time` والقيمة القابلة للمعالجة إلى `dateTime`.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaTimeline;

DgaTimeline::make('example')
    ->dga([
        'items' => [
            [
                'label' => 'طلب جديد',
                'time' => '09:15',
                'status' => 'success',
            ],
            [
                'label' => 'مراجعة الطلب',
                'time' => '10:00',
                'status' => 'info',
            ],
        ],
    ]);
```

</div>

**Blade** · `items`، واختياريًا `statusLabel`

<div dir="ltr">

```blade
<x-dga::timeline
    :items="[
        ['label' => 'طلب جديد', 'time' => '09:15', 'status' => 'success'],
        ['label' => 'مراجعة الطلب', 'time' => '10:00', 'status' => 'info'],
    ]"
/>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#timeline)

> **فحص الوصول** · اقرأ كل وقت مع الحدث وحالته بما في ذلك النجاح في 09:15.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaTimeline`](../src/Components/DgaTimeline.php) · [`x-dga::timeline`](../resources/views/components/timeline.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `orientation()`, `size()`, `items()`

**قيم Blade الافتراضية**

- `[]` → `items`
- `'vertical'` → `orientation`
- `'md'` → `size`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#timeline) · [المثال](components.ar.md#timeline) · [English](components.en.md#timeline)

<a id="charts"></a>

## مخططات

اختر رسمًا عموديًا أو خطيًا أو دائريًا عبر `type`. مرّر القيم وتسمياتها إلى `data` أو قارن سلاسل متعددة عبر `series` و`categories`.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaCharts;

DgaCharts::make('example')
    ->dga([
        'title' => 'طلبات التراخيص',
        'data' => [
            ['label' => 'طلب جديد', 'value' => 12],
            ['label' => 'قيد المراجعة', 'value' => 8],
            ['label' => 'معتمد', 'value' => 18],
        ],
    ]);
```

</div>

**Blade** · `data` أو `series`

<div dir="ltr">

```blade
<x-dga::charts
    title="طلبات التراخيص"
    :data="[
        ['label' => 'طلب جديد', 'value' => 12],
        ['label' => 'قيد المراجعة', 'value' => 8],
        ['label' => 'معتمد', 'value' => 18],
    ]"
/>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#charts)

> **فحص الوصول** · راجع جدول طلبات التراخيص وقارن القيم 12 و8 و18 بالرسم.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaCharts`](../src/Components/DgaCharts.php) · [`x-dga::charts`](../resources/views/components/charts.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `data()`, `chartType()`, `palette()`, `title()`, `legend()`, `stacked()`, `series()`, `categories()`, `donut()`, `area()`, `yMax()`, `width()`, `height()`, `xAxisLabel()`, `yAxisLabel()`, `size()`

**قيم Blade الافتراضية**

- `null` → `title`, `palette`, `yMax`, `xAxisLabel`, `yAxisLabel`, `dir`
- `'bar'` → `type`
- `[]` → `series`, `categories`, `data`
- `false` → `donut`
- `true` → `legend`, `area`, `stacked`
- `240` → `size`
- `'smooth'` → `curve`
- `520` → `width`
- `280` → `height`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#charts) · [المثال](components.ar.md#charts) · [English](components.en.md#charts)

<a id="footer"></a>

## التذييل

اجمع روابط الوجهات تحت عناوين واضحة وأضف وصف الخدمة أسفلها.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaFooter;

DgaFooter::make('example')
    ->dga([
        'items' => [
            [
                'label' => 'طلبات التراخيص',
                'items' => [
                    [
                        'label' => 'طلبات التراخيص',
                        'href' => '#records',
                        'active' => true,
                    ],
                    ['label' => 'طلب جديد', 'href' => '#create'],
                ],
            ],
        ],
        'caption' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة',
    ]);
```

</div>

**Blade** · روابط مجمّعة

<div dir="ltr">

```blade
<x-dga::footer
    :items="[
        [
            'label' => 'طلبات التراخيص',
            'items' => [
                [
                    'label' => 'طلبات التراخيص',
                    'href' => '#records',
                    'active' => true,
                ],
                ['label' => 'طلب جديد', 'href' => '#create'],
            ],
        ],
    ]"
    caption="تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة"
/>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#footer)

> **فحص الوصول** · انتقل إلى روابط التذييل وراجع روابط مجموعة طلبات التراخيص.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaFooter`](../src/Components/DgaFooter.php) · [`x-dga::footer`](../resources/views/components/footer.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `caption()`, `background()`, `items()`

**قيم Blade الافتراضية**

- `[]` → `items`
- `'default'` → `background`
- `null` → `caption`, `logos`, `meta`, `legal`, `icons`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#footer) · [المثال](components.ar.md#footer) · [English](components.en.md#footer)

<a id="header"></a>

## الترويسة

أضف رابط الهوية والتنقل الرئيسي. ميّز العنصر النشط وحافظ على الروابط نفسها في عرض الجوال.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaHeader;

DgaHeader::make('example')
    ->dga([
        'items' => [
            [
                'label' => 'طلبات التراخيص',
                'href' => '#records',
                'active' => true,
            ],
            ['label' => 'طلب جديد', 'href' => '#create'],
        ],
        'title' => 'طلبات التراخيص',
    ]);
```

</div>

**Blade** · الروابط وقائمة الجوال

<div dir="ltr">

```blade
<x-dga::header
    :items="[
        [
            'label' => 'طلبات التراخيص',
            'href' => '#records',
            'active' => true,
        ],
        ['label' => 'طلب جديد', 'href' => '#create'],
    ]"
    title="طلبات التراخيص"
/>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#header)

> **فحص الوصول** · حدّد التنقل الرئيسي والصفحة الحالية ثم اختبر القائمة المدمجة في العرض الضيق.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaHeader`](../src/Components/DgaHeader.php) · [`x-dga::header`](../resources/views/components/header.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `title()`, `fullWidth()`, `brand()`, `href()`, `background()`, `label()`, `items()`

**قيم Blade الافتراضية**

- `[]` → `items`
- `false` → `fullWidth`
- `null` → `brand`, `title`, `actions`, `label`
- `'/'` → `href`
- `'default'` → `background`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#header) · [المثال](components.ar.md#header) · [English](components.en.md#header)

<a id="logo-placeholder"></a>

## موضع الشعار

احجز مكان الهوية أثناء إعداد النموذج الأولي. عيّن `label` إلى الاسم الذي ينبغي للمستخدم قراءته.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaLogoPlaceholder;

DgaLogoPlaceholder::make('example')
    ->dga(['label' => 'طلبات التراخيص']);
```

</div>

**Blade** · `label`

<div dir="ltr">

```blade
<x-dga::logo-placeholder label="طلبات التراخيص" />
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#logo-placeholder)

> **فحص الوصول** · تحقق من اسم الهوية المؤقتة واستبدلها بشعار مصرح به ووصف مناسب.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaLogoPlaceholder`](../src/Components/DgaLogoPlaceholder.php) · [`x-dga::logo-placeholder`](../resources/views/components/logo-placeholder.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `layout()`, `mark()`, `label()`, `size()`

**قيم Blade الافتراضية**

- `'sm'` → `size`
- `'side'` → `layout`
- `null` → `label`, `mark`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#logo-placeholder) · [المثال](components.ar.md#logo-placeholder) · [English](components.en.md#logo-placeholder)

<a id="second-nav-header"></a>

## شريط التنقل الثانوي

وفّر مستوى تنقل ثانيًا داخل قسم الخدمة الحالي وامنحه اسمًا مميزًا.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaSecondNavHeader;

DgaSecondNavHeader::make('example')
    ->dga([
        'items' => [
            [
                'label' => 'طلبات التراخيص',
                'href' => '#records',
                'active' => true,
            ],
            ['label' => 'طلب جديد', 'href' => '#create'],
        ],
    ]);
```

</div>

**Blade** · `items`

<div dir="ltr">

```blade
<x-dga::second-nav-header
    :items="[
        [
            'label' => 'طلبات التراخيص',
            'href' => '#records',
            'active' => true,
        ],
        ['label' => 'طلب جديد', 'href' => '#create'],
    ]"
/>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#second-nav-header)

> **فحص الوصول** · ميّز شريط التنقل الثانوي عن الرئيسي وراجع الروابط.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaSecondNavHeader`](../src/Components/DgaSecondNavHeader.php) · [`x-dga::second-nav-header`](../resources/views/components/second-nav-header.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `fullWidth()`, `background()`, `divider()`, `items()`

**قيم Blade الافتراضية**

- `[]` → `items`
- `null` → `actions`
- `false` → `fullWidth`
- `true` → `divider`
- `'default'` → `background`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#second-nav-header) · [المثال](components.ar.md#second-nav-header) · [English](components.en.md#second-nav-header)

<a id="sidebar"></a>

## شريط جانبي

نظّم روابط الأقسام وإجراءاتها بجانب المحتوى واضبط `mobileBreakpoint` ليتناسب مع تخطيط الصفحة.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaSidebar;

DgaSidebar::make('example')
    ->dga([
        'items' => [
            [
                'label' => 'طلبات التراخيص',
                'href' => '#records',
                'active' => true,
            ],
            ['label' => 'طلب جديد', 'href' => '#create'],
        ],
        'title' => 'طلبات التراخيص',
    ]);
```

</div>

**Blade** · `items` و`open`

<div dir="ltr">

```blade
<x-dga::sidebar
    :items="[
        [
            'label' => 'طلبات التراخيص',
            'href' => '#records',
            'active' => true,
        ],
        ['label' => 'طلب جديد', 'href' => '#create'],
    ]"
    title="طلبات التراخيص"
/>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#sidebar)

> **فحص الوصول** · حدّد قائمة طلبات التراخيص وتحقق من الوجهة الحالية في العرض المدمج.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaSidebar`](../src/Components/DgaSidebar.php) · [`x-dga::sidebar`](../resources/views/components/sidebar.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `title()`, `side()`, `collapsible()`, `footer()`, `open()`, `mobileBreakpoint()`, `variant()`, `size()`, `items()`

**قيم Blade الافتراضية**

- `[]` → `items`
- `null` → `title`, `footer`, `open`
- `'start'` → `side`
- `'icon'` → `collapsible`
- `'sidebar'` → `variant`
- `true` → `defaultOpen`
- `768` → `mobileBreakpoint`
- `'b'` → `keyboardShortcut`
- `'md'` → `size`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#sidebar) · [المثال](components.ar.md#sidebar) · [English](components.en.md#sidebar)

<a id="dga-provider"></a>

## المزود

حدّد اللغة والاتجاه والمظهر والألوان لمنطقة من الصفحة. اضبط لغة Laravel أيضًا لترجمة الرسائل.

**Filament**

<div dir="ltr">

```php
use FilamentDga\Components\DgaProvider;

DgaProvider::make('example')
    ->dga([
        'dir' => 'rtl',
        'locale' => 'ar',
        'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة',
    ]);
```

</div>

**Blade** · `locale`، `dir`، `mode`

<div dir="ltr">

```blade
<x-dga::dga-provider
    dir="rtl"
    locale="ar"
>
    تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة
</x-dga::dga-provider>
```

</div>

[تصفّح الأنماط والحالات](variants.ar.md#dga-provider)

> **فحص الوصول** · تأكد من وراثة وصف الخدمة للغة والاتجاه والوضع المحدد.

<details>
<summary>الطرق والقيم الافتراضية</summary>

[`DgaProvider`](../src/Components/DgaProvider.php) · [`x-dga::dga-provider`](../resources/views/components/dga-provider.blade.php)

**الصنف الأساسي** · `Filament\Schemas\Components\Component`

**طرق PHP**

`make()`, `dga()`, `dir()`, `locale()`, `mode()`, `theme()`

**قيم Blade الافتراضية**

- `null` → `dir`, `locale`, `mode`, `theme`
- `'div'` → `as`

</details>

[الفهرس](#index) · [خصائص المصدر](component-inventory.ar.md#dga-provider) · [المثال](components.ar.md#dga-provider) · [English](components.en.md#dga-provider)

</div>
