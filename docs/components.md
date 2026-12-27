# Component guide

[Documentation](README.md) · [Installation](installation.md) · [Examples](examples.md) · [Variants](variants.md) · [العربية](components.ar.md)

Choose a component to see its Filament and Blade examples. Open **API and defaults** for methods and configuration.

**Unofficial community project.** Independent of the Saudi Digital Government Authority.

<a id="index"></a>

## Find a component

**Form inputs**

[Checkbox](#checkbox) ·
[Chip](#chip) ·
[Date picker](#date-picker) ·
[Date range picker](#date-range-picker) ·
[Dropdown](#dropdown) ·
[Field](#field) ·
[File upload](#file-upload) ·
[One-time password (OTP)](#input-otp) ·
[Number input](#number-input) ·
[Radio](#radio) ·
[Rating](#rating) ·
[Search box](#search-box) ·
[Select](#select) ·
[Slider](#slider) ·
[Switch](#switch) ·
[Tag input](#tag-input) ·
[Text input](#text-input) ·
[Text area](#textarea)

**Actions & buttons**

[Button](#button) ·
[Content switcher](#content-switcher) ·
[Floating button](#floating-button) ·
[Link](#link) ·
[Toggle](#toggle)

**Navigation**

[Accordion](#accordion) ·
[Breadcrumb](#breadcrumb) ·
[Carousel](#carousel) ·
[Collapsible](#collapsible) ·
[Pagination](#pagination) ·
[Progress indicator](#progress-indicator) ·
[Scroll area](#scroll-area) ·
[Tabs](#tabs)

**Overlays**

[Command](#command) ·
[Drawer](#drawer) ·
[Dropdown menu](#dropdown-menu) ·
[Filtration](#filtration) ·
[Menubar](#menubar) ·
[Modal](#modal) ·
[Popover](#popover) ·
[Slideout menu](#slideout-menu)

**Feedback**

[Empty state](#empty-state) ·
[Inline alert](#inline-alert) ·
[Notification](#notification) ·
[Notification toast](#notification-toast) ·
[Progress](#progress) ·
[Skeleton](#skeleton) ·
[Spinner](#spinner) ·
[Tooltip](#tooltip)

**Data display**

[Aspect ratio](#aspect-ratio) ·
[Avatar](#avatar) ·
[Card](#card) ·
[Code snippet](#code-snippet) ·
[Description list](#description-list) ·
[Digital stamp](#digital-stamp) ·
[Divider](#divider) ·
[List](#list) ·
[Metric](#metric) ·
[Quote](#quote) ·
[Saudi riyal](#saudi-riyal) ·
[Status tag](#status-tag) ·
[Structured list](#structured-list) ·
[Table](#table) ·
[Tag](#tag) ·
[Timeline](#timeline)

**Data visualization**

[Charts](#charts)

**App shell**

[Footer](#footer) ·
[Header](#header) ·
[Logo placeholder](#logo-placeholder) ·
[Secondary navigation](#second-nav-header) ·
[Sidebar](#sidebar)

**Provider & utilities**

[DGA provider](#dga-provider)

<details>
<summary>Where do I put the code?</summary>

- Move `use` to the file header. Put fields and display components in `$schema->components([...])`. Give each a unique name in place of `example`.
- Add buttons to an action list and implement `save()` on the host. Send toasts from an action handler.
- Bind compatible fields with `wire:model` or use `name` for plain HTML forms. Verify the value and permissions on the server.
- Use camelCase in PHP and kebab-case in Blade. A `null` default may resolve to a translation or generated ID.

</details>

<details>
<summary>About the Arabic examples</summary>

**مشروع مستقل غير رسمي.** لم تصدر هيئة الحكومة الرقمية السعودية هذه الحزمة ولم تعتمدها.

[دليل المكوّنات بالعربية](components.ar.md)

</details>

<a id="checkbox"></a>

## Checkbox

Record an independent yes or no choice. Use `indeterminate` to represent a partially selected group.

**Filament**

```php
use FilamentDga\Components\DgaCheckbox;

DgaCheckbox::make('example')
    ->dga(['label' => 'Receive notifications']);
```

**Blade** · `wire:model`, `dga-change`

```blade
<x-dga::checkbox label="Receive notifications" />
```

[Explore variants and states](variants.md#checkbox)

> **Accessibility check** · Toggle Receive notifications with Space. Test checked and mixed states.

<details>
<summary>API and defaults</summary>

[`DgaCheckbox`](../src/Components/DgaCheckbox.php) · [`x-dga::checkbox`](../resources/views/components/checkbox.blade.php)

**Filament base** · `Filament\Forms\Components\Checkbox`

**PHP methods**

`make()`, `dga()`, `label()`, `required()`, `accepted()`, `default()`, `size()`, `variant()`

**Blade defaults by value**

- `null` → `id`, `name`, `label`, `helperText`, `errorMessage`, `value`, `checked`
- `false` → `error`, `disabled`, `required`, `readOnly`, `defaultChecked`, `indeterminate`
- `'md'` → `size`
- `'primary'` → `variant`

</details>

<details>
<summary>Arabic example</summary>

**مربع اختيار**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#checkbox) · [English](components.en.md#checkbox) · [Arabic](components.ar.md#checkbox)

<a id="chip"></a>

## Chip

Offer a compact toggle for a filter or preference. Use `defaultSelected` for the initial state.

**Filament**

```php
use FilamentDga\Components\DgaChip;

DgaChip::make('example')
    ->dga(['label' => 'Under review']);
```

**Blade** · `dga-change`

```blade
<x-dga::chip label="Under review" />
```

[Explore variants and states](variants.md#chip)

> **Accessibility check** · Press Under review and verify the pressed state changes without replacing its name.

<details>
<summary>API and defaults</summary>

[`DgaChip`](../src/Components/DgaChip.php) · [`x-dga::chip`](../resources/views/components/chip.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `selected()`, `rounded()`, `onColor()`, `leadingIcon()`, `trailingIcon()`, `label()`, `variant()`, `size()`

**Blade defaults by value**

- `'primary'` → `variant`
- `'md'` → `size`
- `false` → `rounded`, `onColor`, `defaultSelected`, `disabled`
- `null` → `selected`, `leadingIcon`, `trailingIcon`, `label`
- `'button'` → `type`

</details>

<details>
<summary>Arabic example</summary>

**شريحة**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#chip) · [English](components.en.md#chip) · [Arabic](components.ar.md#chip)

<a id="date-picker"></a>

## Date picker

Store a civil date in `YYYY-MM-DD` form. Set `calendar` to lock the display to Gregorian or Hijri.

**Filament**

```php
use FilamentDga\Components\DgaDatePicker;

DgaDatePicker::make('example')
    ->dga(['label' => 'Application date', 'value' => '2026-12-20']);
```

**Blade** · `dga-change`, `dga-calendar-change`

```blade
<x-dga::date-picker label="Application date" value="2026-12-20" />
```

[Explore variants and states](variants.md#date-picker)

> **Accessibility check** · Inspect Application date and the selected calendar. Open with Alt+Down, change the calendar, then Escape back to the trigger.

<details>
<summary>API and defaults</summary>

[`DgaDatePicker`](../src/Components/DgaDatePicker.php) · [`x-dga::date-picker`](../resources/views/components/date-picker.blade.php)

**Filament base** · `Filament\Forms\Components\DatePicker`

**PHP methods**

`make()`, `dga()`, `label()`, `minDate()`, `maxDate()`, `native()`, `calendar()`, `size()`, `variant()`

**Blade defaults by value**

- `null` → `id`, `name`, `value`, `defaultValue`, `label`, `helperText`, `errorMessage`, `form`, `calendar`, `minValue`, `maxValue`
- `false` → `error`, `disabled`, `required`, `readOnly`, `showSecondaryCalendar`
- `'lg'` → `size`
- `'default'` → `variant`
- `'gregorian'` → `defaultCalendar`
- `true` → `showCalendarToggle`
- `[]` → `calendarLabels`

</details>

<details>
<summary>Arabic example</summary>

**منتقي التاريخ**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#date-picker) · [English](components.en.md#date-picker) · [Arabic](components.ar.md#date-picker)

<a id="date-range-picker"></a>

## Date range picker

Store both endpoints in an array with `from` and `to`. Validate their order and allowed range on submission.

**Filament**

```php
use FilamentDga\Components\DgaDateRangePicker;

DgaDateRangePicker::make('example')
    ->dga([
        'label' => 'Application period',
        'value' => ['from' => '2026-12-01', 'to' => '2026-12-20'],
    ]);
```

**Blade** · `wire:model` with `from` and `to`

```blade
<x-dga::date-range-picker
    label="Application period"
    :value="['from' => '2026-12-01', 'to' => '2026-12-20']"
/>
```

[Explore variants and states](variants.md#date-range-picker)

> **Accessibility check** · Distinguish Start date from End date for Application period. Verify each full date separately.

<details>
<summary>API and defaults</summary>

[`DgaDateRangePicker`](../src/Components/DgaDateRangePicker.php) · [`x-dga::date-range-picker`](../resources/views/components/date-range-picker.blade.php)

**Filament base** · `Filament\Forms\Components\Field`

**PHP methods**

`make()`, `dga()`, `minDate()`, `maxDate()`, `readOnly()`, `readOnlyOn()`, `size()`, `extraInputAttributes()`, `variant()`, `calendar()`

**Blade defaults by value**

- `null` → `id`, `name`, `value`, `defaultValue`, `label`, `helperText`, `errorMessage`, `form`, `calendar`, `minValue`, `maxValue`, `startName`, `endName`
- `false` → `error`, `disabled`, `required`, `readOnly`, `showSecondaryCalendar`
- `'lg'` → `size`
- `'default'` → `variant`
- `'gregorian'` → `defaultCalendar`
- `true` → `showCalendarToggle`
- `[]` → `calendarLabels`

</details>

<details>
<summary>Arabic example</summary>

**منتقي نطاق التاريخ**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#date-range-picker) · [English](components.en.md#date-range-picker) · [Arabic](components.ar.md#date-range-picker)

<a id="dropdown"></a>

## Dropdown

Offer a compact list of choices. Use `options` for keyed labels and `searchable` for longer lists.

**Filament**

```php
use FilamentDga\Components\DgaDropdown;

DgaDropdown::make('example')
    ->dga([
        'label' => 'City',
        'options' => ['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah'],
        'required' => true,
    ]);
```

**Blade** · `wire:model`, `dga-change`

```blade
<x-dga::dropdown
    label="City"
    :options="['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah']"
    required
/>
```

[Explore variants and states](variants.md#dropdown)

> **Accessibility check** · Open the City combobox, select a city by keyboard and confirm its value.

<details>
<summary>API and defaults</summary>

[`DgaDropdown`](../src/Components/DgaDropdown.php) · [`x-dga::dropdown`](../resources/views/components/dropdown.blade.php)

**Filament base** · `Filament\Forms\Components\Select`

**PHP methods**

`make()`, `dga()`, `label()`, `options()`, `multiple()`, `searchable()`, `preload()`, `relationship()`, `items()`, `variant()`, `size()`

**Blade defaults by value**

- `null` → `id`, `name`, `label`, `helperText`, `helperIcon`, `leadingIcon`, `errorMessage`, `value`, `defaultValue`, `open`, `emptyOption`, `placeholder`, `emptyMessage`, `searchPlaceholder`, `form`, `autoComplete`, `getLabel`
- `false` → `error`, `required`, `disabled`, `readOnly`, `multiple`, `defaultOpen`, `searchable`
- `'lg'` → `size`
- `'default'` → `variant`
- `[]` → `options`

</details>

<details>
<summary>Arabic example</summary>

**قائمة منسدلة**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#dropdown) · [English](components.en.md#dropdown) · [Arabic](components.ar.md#dropdown)

<a id="field"></a>

## Field

Wrap one custom input so the label, hint and validation message share its identifier. Supply the control in the slot.

**Filament**

```php
use FilamentDga\Components\DgaField;

DgaField::make('example')
    ->dga([
        'label' => 'Applicant name',
        'helperText' => 'As shown on your national ID',
        'required' => true,
    ])
    ->content(new \Illuminate\Support\HtmlString(
        '<input type="text" name="applicant">'
    ));
```

**Blade** · Bind the slotted control

```blade
<x-dga::field
    label="Applicant name"
    helper-text="As shown on your national ID"
    required
>
    <input type="text" name="applicant">
</x-dga::field>
```

[Explore variants and states](variants.md#field)

> **Accessibility check** · Focus Applicant name. Check that its label, required state and ID guidance belong to the supplied control.

<details>
<summary>API and defaults</summary>

[`DgaField`](../src/Components/DgaField.php) · [`x-dga::field`](../resources/views/components/field.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `required()`, `helperText()`, `errorMessage()`, `error()`, `helperIcon()`, `label()`

**Blade defaults by value**

- `null` → `id`, `name`, `label`, `helperText`, `helperIcon`, `errorMessage`
- `false` → `error`, `required`

</details>

<details>
<summary>Arabic example</summary>

**مجموعة الحقل**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#field) · [English](components.en.md#field) · [Arabic](components.ar.md#field)

<a id="file-upload"></a>

## File upload

Choose a drop zone or button. Blade `maxSize` is in bytes. In PHP use `maxBytes()` and enforce file limits on the server.

**Filament**

```php
use FilamentDga\Components\DgaFileUpload;

DgaFileUpload::make('example')
    ->dga(['label' => 'Attachments', 'multiple' => true]);
```

**Blade** · `wire:model`, `dga-files-added`, `dga-files-rejected`, `dga-file-remove`

```blade
<x-dga::file-upload label="Attachments" multiple />
```

[Explore variants and states](variants.md#file-upload)

> **Accessibility check** · Activate Browse files for Attachments. Check rejection and removal feedback and focus after the last removal.

<details>
<summary>API and defaults</summary>

[`DgaFileUpload`](../src/Components/DgaFileUpload.php) · [`x-dga::file-upload`](../resources/views/components/file-upload.blade.php)

**Filament base** · `Filament\Forms\Components\FileUpload`

**PHP methods**

`make()`, `dga()`, `label()`, `multiple()`, `acceptedFileTypes()`, `maxSize()`, `maxFiles()`, `accept()`, `maxBytes()`, `variant()`

**Blade defaults by value**

- `null` → `id`, `name`, `accept`, `maxSize`, `maxFiles`, `label`, `title`, `description`, `buttonLabel`, `errorMessage`, `removeLabel`
- `'dropzone'` → `variant`
- `[]` → `files`
- `true` → `multiple`
- `false` → `disabled`, `required`, `error`

</details>

<details>
<summary>Arabic example</summary>

**رفع الملفات**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#file-upload) · [English](components.en.md#file-upload) · [Arabic](components.ar.md#file-upload)

<a id="input-otp"></a>

## One-time password (OTP)

Collect one code as a string to preserve leading zeros. Match `length` to the server challenge and allow paste.

**Filament**

```php
use FilamentDga\Components\DgaInputOTP;

DgaInputOTP::make('example')
    ->dga(['label' => 'Verification code', 'length' => 6]);
```

**Blade** · `wire:model`, `dga-complete`

```blade
<x-dga::input-otp label="Verification code" :length="6" />
```

[Explore variants and states](variants.md#input-otp)

> **Accessibility check** · Paste a complete Verification code into the single field. Check the completion event once.

<details>
<summary>API and defaults</summary>

[`DgaInputOTP`](../src/Components/DgaInputOTP.php) · [`x-dga::input-otp`](../resources/views/components/input-otp.blade.php)

**Filament base** · `Filament\Forms\Components\OneTimeCodeInput`

**PHP methods**

`make()`, `dga()`, `label()`, `length()`, `submitOnCompletion()`, `size()`

**Blade defaults by value**

- `null` → `id`, `name`, `label`, `helperText`, `errorMessage`, `separator`, `value`, `form`
- `false` → `error`, `mask`, `disabled`, `readOnly`, `autoFocus`, `required`
- `6` → `length`
- `[]` → `groupSizes`
- `'md'` → `size`
- `''` → `defaultValue`
- `'[0-9]*'` → `pattern`

</details>

<details>
<summary>Arabic example</summary>

**رمز تحقق**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#input-otp) · [English](components.en.md#input-otp) · [Arabic](components.ar.md#input-otp)

<a id="number-input"></a>

## Number input

Collect a quantity with a lower bound, upper bound and step. Use a text field for identifiers containing leading zeros.

**Filament**

```php
use FilamentDga\Components\DgaNumberInput;

DgaNumberInput::make('example')
    ->dga(['label' => 'Branches', 'min' => 1, 'value' => 3]);
```

**Blade** · `wire:model`, `dga-change`

```blade
<x-dga::number-input label="Branches" :min="1" :value="3" />
```

[Explore variants and states](variants.md#number-input)

> **Accessibility check** · Start at 3 branches, use arrows and both step buttons, then test the minimum.

<details>
<summary>API and defaults</summary>

[`DgaNumberInput`](../src/Components/DgaNumberInput.php) · [`x-dga::number-input`](../resources/views/components/number-input.blade.php)

**Filament base** · `Filament\Forms\Components\TextInput`

**PHP methods**

`make()`, `dga()`, `label()`, `placeholder()`, `required()`, `maxLength()`, `readOnly()`, `prefix()`, `suffix()`, `size()`, `variant()`

**Blade defaults by value**

- `null` → `id`, `name`, `label`, `helperText`, `helperIcon`, `placeholder`, `errorMessage`, `min`, `max`, `value`, `defaultValue`, `incrementLabel`, `decrementLabel`
- `false` → `error`, `hideControls`, `required`, `disabled`, `readOnly`
- `'lg'` → `size`
- `'default'` → `variant`
- `'solid'` → `stepperVariant`
- `1` → `step`

</details>

<details>
<summary>Arabic example</summary>

**حقل رقمي**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#number-input) · [English](components.en.md#number-input) · [Arabic](components.ar.md#number-input)

<a id="radio"></a>

## Radio

Offer mutually exclusive choices with visible labels. Use one shared group name and distinct values.

**Filament**

```php
use FilamentDga\Components\DgaRadio;

DgaRadio::make('example')
    ->dga([
        'label' => 'City',
        'options' => ['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah'],
        'required' => true,
    ]);
```

**Blade** · `wire:model`

```blade
<x-dga::radio
    label="City"
    :options="['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah']"
    required
/>
```

[Explore variants and states](variants.md#radio)

> **Accessibility check** · Move from Riyadh to Jeddah in the City group using arrows. Only one choice can be checked.

<details>
<summary>API and defaults</summary>

[`DgaRadio`](../src/Components/DgaRadio.php) · [`x-dga::radio`](../resources/views/components/radio.blade.php)

**Filament base** · `Filament\Forms\Components\Radio`

**PHP methods**

`make()`, `dga()`, `label()`, `options()`, `inline()`, `items()`, `variant()`

**Blade defaults by value**

- `null` → `id`, `name`, `label`, `helperText`, `errorMessage`, `value`, `checked`, `defaultValue`
- `false` → `error`, `disabled`, `required`, `readOnly`
- `[]` → `options`
- `'primary'` → `variant`
- `'vertical'` → `orientation`

</details>

<details>
<summary>Arabic example</summary>

**زر اختيار**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#radio) · [English](components.en.md#radio) · [Arabic](components.ar.md#radio)

<a id="rating"></a>

## Rating

Collect a score out of `max`. Enable `allowHalf` for half steps or use `readOnly` to display an existing score.

**Filament**

```php
use FilamentDga\Components\DgaRating;

DgaRating::make('example')
    ->dga([
        'label' => 'Rate the service',
        'value' => 3.5,
        'allowHalf' => true,
    ]);
```

**Blade** · `wire:model`, `dga-change`

```blade
<x-dga::rating label="Rate the service" :value="3.5" allow-half />
```

[Explore variants and states](variants.md#rating)

> **Accessibility check** · Check Rate the service at 3.5 of 5 stars. Use arrows to change by half a star.

<details>
<summary>API and defaults</summary>

[`DgaRating`](../src/Components/DgaRating.php) · [`x-dga::rating`](../resources/views/components/rating.blade.php)

**Filament base** · `Filament\Forms\Components\Field`

**PHP methods**

`make()`, `dga()`, `max()`, `allowHalf()`, `tone()`, `readOnly()`, `readOnlyOn()`, `size()`, `extraInputAttributes()`, `formatValueText()`

**Blade defaults by value**

- `null` → `id`, `name`, `label`, `helperText`, `errorMessage`, `value`, `form`, `icon`, `formatValueText`
- `false` → `error`, `allowHalf`, `disabled`, `readOnly`, `required`
- `'md'` → `size`
- `'default'` → `tone`
- `5` → `max`
- `0` → `defaultValue`

</details>

<details>
<summary>Arabic example</summary>

**تقييم**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#rating) · [English](components.en.md#rating) · [Arabic](components.ar.md#rating)

<a id="search-box"></a>

## Search box

Collect a search term. Use the search event for explicit submission or debounce live updates in the host.

**Filament**

```php
use FilamentDga\Components\DgaSearchBox;

DgaSearchBox::make('example')
    ->dga([
        'label' => 'License applications',
        'placeholder' => 'Review request',
    ]);
```

**Blade** · `wire:model`, `dga-search`, `dga-clear`

```blade
<x-dga::search-box
    label="License applications"
    placeholder="Review request"
/>
```

[Explore variants and states](variants.md#search-box)

> **Accessibility check** · Enter a query in License applications. Test search and clearing with the keyboard.

<details>
<summary>API and defaults</summary>

[`DgaSearchBox`](../src/Components/DgaSearchBox.php) · [`x-dga::search-box`](../resources/views/components/search-box.blade.php)

**Filament base** · `Filament\Forms\Components\TextInput`

**PHP methods**

`make()`, `dga()`, `label()`, `placeholder()`, `required()`, `maxLength()`, `readOnly()`, `prefix()`, `suffix()`, `size()`, `variant()`

**Blade defaults by value**

- `null` → `id`, `name`, `label`, `helperText`, `helperIcon`, `placeholder`, `value`, `defaultValue`, `errorMessage`, `clearLabel`, `voiceLabel`
- `false` → `error`, `required`, `disabled`, `readOnly`, `voiceSearch`
- `'lg'` → `size`
- `'default'` → `variant`
- `true` → `clearable`

</details>

<details>
<summary>Arabic example</summary>

**مربع بحث**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#search-box) · [English](components.en.md#search-box) · [Arabic](components.ar.md#search-box)

<a id="select"></a>

## Select

Map stored option keys to translated labels. Use Filament relationships when the options come from a model.

**Filament**

```php
use FilamentDga\Components\DgaSelect;

DgaSelect::make('example')
    ->dga([
        'label' => 'City',
        'options' => ['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah'],
        'required' => true,
    ]);
```

**Blade** · `wire:model`, `dga-change`

```blade
<x-dga::select
    label="City"
    :options="['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah']"
    required
/>
```

[Explore variants and states](variants.md#select)

> **Accessibility check** · Expand City and confirm Choose an option gives way to the selected value.

<details>
<summary>API and defaults</summary>

[`DgaSelect`](../src/Components/DgaSelect.php) · [`x-dga::select`](../resources/views/components/select.blade.php)

**Filament base** · `Filament\Forms\Components\Select`

**PHP methods**

`make()`, `dga()`, `label()`, `options()`, `multiple()`, `searchable()`, `preload()`, `relationship()`, `items()`, `variant()`, `size()`

**Blade defaults by value**

- `null` → `id`, `name`, `label`, `helperText`, `helperIcon`, `leadingIcon`, `errorMessage`, `value`, `defaultValue`, `open`, `emptyOption`, `placeholder`, `emptyMessage`, `searchPlaceholder`, `form`, `autoComplete`
- `false` → `error`, `required`, `disabled`, `readOnly`, `multiple`, `defaultOpen`, `searchable`
- `'md'` → `size`
- `'default'` → `variant`
- `[]` → `options`

</details>

<details>
<summary>Arabic example</summary>

**قائمة اختيار**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#select) · [English](components.en.md#select) · [Arabic](components.ar.md#select)

<a id="slider"></a>

## Slider

Use a scalar or ordered values for a range. Label each thumb and configure bounds, step and minimum spacing.

**Filament**

```php
use FilamentDga\Components\DgaSlider;

DgaSlider::make('example')
    ->dga([
        'label' => 'License applications',
        'value' => 40,
        'showValue' => true,
    ]);
```

**Blade** · `dga-change`, `dga-commit`

```blade
<x-dga::slider label="License applications" :value="40" show-value />
```

[Explore variants and states](variants.md#slider)

> **Accessibility check** · Adjust the value 40 with arrows. Check the minimum and maximum with Home and End.

<details>
<summary>API and defaults</summary>

[`DgaSlider`](../src/Components/DgaSlider.php) · [`x-dga::slider`](../resources/views/components/slider.blade.php)

**Filament base** · `Filament\Forms\Components\Slider`

**PHP methods**

`make()`, `dga()`, `range()`, `step()`, `tooltips()`, `size()`, `orientation()`, `inverted()`, `minStepsBetweenThumbs()`, `thumbAlignment()`, `preserveThumbOrder()`, `thumbLabels()`, `formatValue()`, `showValue()`, `readOnly()`

**Blade defaults by value**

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

<details>
<summary>Arabic example</summary>

**شريط تمرير**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#slider) · [English](components.en.md#slider) · [Arabic](components.ar.md#slider)

<a id="switch"></a>

## Switch

Offer an on or off preference. Bind it to a boolean and explain when the change takes effect.

**Filament**

```php
use FilamentDga\Components\DgaSwitch;

DgaSwitch::make('example')
    ->dga(['label' => 'Receive notifications']);
```

**Blade** · `wire:model`, `dga-change`

```blade
<x-dga::switch label="Receive notifications" />
```

[Explore variants and states](variants.md#switch)

> **Accessibility check** · Toggle Receive notifications with Space and verify its on or off state.

<details>
<summary>API and defaults</summary>

[`DgaSwitch`](../src/Components/DgaSwitch.php) · [`x-dga::switch`](../resources/views/components/switch.blade.php)

**Filament base** · `Filament\Forms\Components\Toggle`

**PHP methods**

`make()`, `dga()`, `label()`, `default()`, `onColor()`, `offColor()`

**Blade defaults by value**

- `null` → `id`, `name`, `label`, `helperText`, `errorMessage`, `value`, `checked`
- `false` → `error`, `disabled`, `required`, `readOnly`, `defaultChecked`, `checkIcon`
- `'end'` → `labelPosition`

</details>

<details>
<summary>Arabic example</summary>

**مفتاح تبديل**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#switch) · [English](components.en.md#switch) · [Arabic](components.ar.md#switch)

<a id="tag-input"></a>

## Tag input

Collect an array of tags. Define delimiters, duplicate handling and maximum count, and validate submitted tags.

**Filament**

```php
use FilamentDga\Components\DgaTagInput;

DgaTagInput::make('example')
    ->dga(['label' => 'City', 'value' => ['Riyadh', 'Jeddah']]);
```

**Blade** · `wire:model`, `dga-change`

```blade
<x-dga::tag-input label="City" :value="['Riyadh', 'Jeddah']" />
```

[Explore variants and states](variants.md#tag-input)

> **Accessibility check** · Inspect Riyadh and Jeddah. Add and remove a city, then check feedback and focus.

<details>
<summary>API and defaults</summary>

[`DgaTagInput`](../src/Components/DgaTagInput.php) · [`x-dga::tag-input`](../resources/views/components/tag-input.blade.php)

**Filament base** · `Filament\Forms\Components\TagsInput`

**PHP methods**

`make()`, `dga()`, `label()`, `splitKeys()`, `suggestions()`, `maxTags()`, `size()`, `validate()`, `clientValidator()`, `allowDuplicates()`, `caseSensitive()`, `readOnly()`

**Blade defaults by value**

- `null` → `id`, `name`, `label`, `helperText`, `errorMessage`, `value`, `max`, `validate`, `validationKey`, `placeholder`, `removeLabel`
- `false` → `error`, `disabled`, `required`, `readOnly`, `allowDuplicates`, `caseSensitive`
- `[]` → `defaultValue`, `formatAnnouncement`
- `[',']` → `delimiters`
- `'secondary'` → `chipVariant`
- `'md'` → `size`

</details>

<details>
<summary>Arabic example</summary>

**حقل الوسوم**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#tag-input) · [English](components.en.md#tag-input) · [Arabic](components.ar.md#tag-input)

<a id="text-input"></a>

## Text input

Collect a single line of text with a visible label. Keep formatting instructions in helper text.

**Filament**

```php
use FilamentDga\Components\DgaTextInput;

DgaTextInput::make('example')
    ->dga([
        'label' => 'Applicant name',
        'helperText' => 'As shown on your national ID',
        'required' => true,
    ]);
```

**Blade** · `wire:model`

```blade
<x-dga::text-input
    label="Applicant name"
    helper-text="As shown on your national ID"
    required
/>
```

[Explore variants and states](variants.md#text-input)

> **Accessibility check** · Confirm Applicant name, required state and national ID guidance. Check a server validation message.

<details>
<summary>API and defaults</summary>

[`DgaTextInput`](../src/Components/DgaTextInput.php) · [`x-dga::text-input`](../resources/views/components/text-input.blade.php)

**Filament base** · `Filament\Forms\Components\TextInput`

**PHP methods**

`make()`, `dga()`, `label()`, `placeholder()`, `required()`, `maxLength()`, `readOnly()`, `prefix()`, `suffix()`, `size()`, `variant()`

**Blade defaults by value**

- `null` → `id`, `name`, `label`, `helperText`, `helperIcon`, `errorMessage`, `startAdornment`, `endAdornment`, `value`, `placeholder`
- `false` → `error`, `required`, `disabled`, `readOnly`
- `'lg'` → `size`
- `'default'` → `variant`
- `'text'` → `type`

</details>

<details>
<summary>Arabic example</summary>

**حقل نصي**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#text-input) · [English](components.en.md#text-input) · [Arabic](components.ar.md#text-input)

<a id="textarea"></a>

## Text area

Collect a longer response and set an appropriate number of rows. Explain length limits before entry.

**Filament**

```php
use FilamentDga\Components\DgaTextarea;

DgaTextarea::make('example')
    ->dga(['label' => 'Request details', 'required' => true]);
```

**Blade** · `wire:model`

```blade
<x-dga::textarea label="Request details" required />
```

[Explore variants and states](variants.md#textarea)

> **Accessibility check** · Verify Request details is a required multiline control and accepts line breaks.

<details>
<summary>API and defaults</summary>

[`DgaTextarea`](../src/Components/DgaTextarea.php) · [`x-dga::textarea`](../resources/views/components/textarea.blade.php)

**Filament base** · `Filament\Forms\Components\Textarea`

**PHP methods**

`make()`, `dga()`, `label()`, `placeholder()`, `rows()`, `maxLength()`, `required()`, `readOnly()`, `variant()`

**Blade defaults by value**

- `null` → `id`, `name`, `label`, `helperText`, `helperIcon`, `placeholder`, `errorMessage`, `value`
- `false` → `error`, `required`, `disabled`, `readOnly`
- `'default'` → `variant`
- `'vertical'` → `resize`
- `3` → `rows`

</details>

<details>
<summary>Arabic example</summary>

**منطقة نصية**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#textarea) · [English](components.en.md#textarea) · [Arabic](components.ar.md#textarea)

<a id="button"></a>

## Button

Use a named Filament action for a server operation. In a standalone form, set `type="submit"` to submit it.

**Filament**

```php
use FilamentDga\Components\DgaButton;

DgaButton::make('example')
    ->dga(['label' => 'Submit request', 'variant' => 'primary'])
    ->action(fn () => $this->save());
```

**Blade** · `wire:click`

```blade
<x-dga::button label="Submit request" variant="primary" wire:click="save" />
```

[Explore variants and states](variants.md#button)

> **Accessibility check** · Activate Submit request once with Enter or Space. Loading must prevent a second submission.

<details>
<summary>API and defaults</summary>

[`DgaButton`](../src/Components/DgaButton.php) · [`x-dga::button`](../resources/views/components/button.blade.php)

**Filament base** · `Filament\Actions\Action`

**PHP methods**

`make()`, `dga()`, `label()`, `icon()`, `action()`, `requiresConfirmation()`, `authorize()`, `href()`, `loading()`, `fullWidth()`, `variant()`

**Blade defaults by value**

- `'primary'` → `variant`
- `'md'` → `size`
- `false` → `fullWidth`, `onColor`, `iconFlip`, `disabled`, `loading`
- `null` → `startIcon`, `endIcon`, `href`, `label`
- `'button'` → `type`

</details>

<details>
<summary>Arabic example</summary>

**زر**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#button) · [English](components.en.md#button) · [Arabic](components.ar.md#button)

<a id="content-switcher"></a>

## Content switcher

Choose one view of the same data. Keep option values stable across languages and translate only the labels.

**Filament**

```php
use FilamentDga\Components\DgaContentSwitcher;

DgaContentSwitcher::make('example')
    ->dga([
        'label' => 'City',
        'options' => ['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah'],
        'items' => [
            ['value' => 'riyadh', 'label' => 'Riyadh'],
            ['value' => 'jeddah', 'label' => 'Jeddah'],
        ],
        'defaultValue' => 'riyadh',
    ]);
```

**Blade** · `dga-change`

```blade
<x-dga::content-switcher
    label="City"
    :options="['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah']"
    :items="[
        ['value' => 'riyadh', 'label' => 'Riyadh'],
        ['value' => 'jeddah', 'label' => 'Jeddah'],
    ]"
    default-value="riyadh"
/>
```

[Explore variants and states](variants.md#content-switcher)

> **Accessibility check** · Change City from Riyadh to Jeddah with the directional arrow. Only the selected choice is pressed.

<details>
<summary>API and defaults</summary>

[`DgaContentSwitcher`](../src/Components/DgaContentSwitcher.php) · [`x-dga::content-switcher`](../resources/views/components/content-switcher.blade.php)

**Filament base** · `Filament\Forms\Components\ToggleButtons`

**PHP methods**

`make()`, `dga()`, `label()`, `options()`, `grouped()`, `multiple()`, `items()`

**Blade defaults by value**

- `[]` → `items`, `options`
- `null` → `name`, `value`, `defaultValue`, `label`
- `'horizontal'` → `orientation`
- `'md'` → `size`
- `false` → `disabled`, `onColor`
- `true` → `loop`, `rovingFocus`

</details>

<details>
<summary>Arabic example</summary>

**مبدل المحتوى**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#content-switcher) · [English](components.en.md#content-switcher) · [Arabic](components.ar.md#content-switcher)

<a id="floating-button"></a>

## Floating button

Keep the most frequent page action within reach. Give an icon-only trigger an accessible name.

**Filament**

```php
use FilamentDga\Components\DgaFloatingButton;

DgaFloatingButton::make('example')
    ->dga(['label' => 'New request'])
    ->action(fn () => $this->save());
```

**Blade** · `wire:click`

```blade
<x-dga::floating-button label="New request" wire:click="save" />
```

[Explore variants and states](variants.md#floating-button)

> **Accessibility check** · Reach New request by keyboard. Check that the floating control does not obscure focused content.

<details>
<summary>API and defaults</summary>

[`DgaFloatingButton`](../src/Components/DgaFloatingButton.php) · [`x-dga::floating-button`](../resources/views/components/floating-button.blade.php)

**Filament base** · `Filament\Actions\Action`

**PHP methods**

`make()`, `dga()`, `label()`, `icon()`, `action()`, `requiresConfirmation()`, `authorize()`, `href()`, `loading()`, `fullWidth()`, `variant()`

**Blade defaults by value**

- `'primary'` → `variant`
- `'lg'` → `size`
- `false` → `onColor`, `iconFlip`, `disabled`
- `null` → `icon`, `label`
- `'button'` → `type`

</details>

<details>
<summary>Arabic example</summary>

**زر عائم**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#floating-button) · [English](components.en.md#floating-button) · [Arabic](components.ar.md#floating-button)

<a id="link"></a>

## Link

Navigate to a real destination with `href`. Choose link text that identifies the destination without surrounding context.

**Filament**

```php
use FilamentDga\Components\DgaLink;

DgaLink::make('example')
    ->dga(['href' => '#records', 'label' => 'License applications']);
```

**Blade** · `href`

```blade
<x-dga::link href="#records" label="License applications" />
```

[Explore variants and states](variants.md#link)

> **Accessibility check** · Follow License applications with Enter. Keep the destination clear in the link text.

<details>
<summary>API and defaults</summary>

[`DgaLink`](../src/Components/DgaLink.php) · [`x-dga::link`](../resources/views/components/link.blade.php)

**Filament base** · `Filament\Actions\Action`

**PHP methods**

`make()`, `dga()`, `label()`, `icon()`, `action()`, `requiresConfirmation()`, `authorize()`, `tone()`, `inline()`, `href()`, `loading()`, `fullWidth()`

**Blade defaults by value**

- `null` → `href`, `rel`, `startIcon`, `endIcon`, `label`
- `'primary'` → `tone`
- `'md'` → `size`
- `false` → `inline`, `disabled`, `external`, `iconFlip`
- `true` → `externalIcon`

</details>

<details>
<summary>Arabic example</summary>

**رابط**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#link) · [English](components.en.md#link) · [Arabic](components.ar.md#link)

<a id="toggle"></a>

## Toggle

Toggle a persistent pressed state on a button. Use `pressed` or `defaultPressed` for the initial state in Blade.

**Filament**

```php
use FilamentDga\Components\DgaToggle;

DgaToggle::make('example')
    ->dga(['label' => 'Receive notifications']);
```

**Blade** · `dga-change`

```blade
<x-dga::toggle label="Receive notifications" />
```

[Explore variants and states](variants.md#toggle)

> **Accessibility check** · Press Receive notifications and verify the new pressed state. Keep the label stable.

<details>
<summary>API and defaults</summary>

[`DgaToggle`](../src/Components/DgaToggle.php) · [`x-dga::toggle`](../resources/views/components/toggle.blade.php)

**Filament base** · `Filament\Forms\Components\Toggle`

**PHP methods**

`make()`, `dga()`, `label()`, `default()`, `onColor()`, `offColor()`, `size()`, `variant()`

**Blade defaults by value**

- `'default'` → `variant`
- `'md'` → `size`
- `null` → `pressed`, `label`
- `false` → `defaultPressed`, `disabled`

</details>

<details>
<summary>Arabic example</summary>

**زر تبديل**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#toggle) · [English](components.en.md#toggle) · [Arabic](components.ar.md#toggle)

<a id="accordion"></a>

## Accordion

Group related answers in `items`. Give each item a stable `value` and use `type="multiple"` to keep several sections open.

**Filament**

```php
use FilamentDga\Components\DgaAccordion;

DgaAccordion::make('example')
    ->dga([
        'items' => [
            [
                'label' => 'New request',
                'content' => 'Renew a business license for small and medium enterprises',
                'value' => 'new',
            ],
            [
                'label' => 'Review request',
                'content' => 'Under review',
                'value' => 'review',
            ],
        ],
    ]);
```

**Blade** · `dga-change`

```blade
<x-dga::accordion
    :items="[
        [
            'label' => 'New request',
            'content' => 'Renew a business license for small and medium enterprises',
            'value' => 'new',
        ],
        [
            'label' => 'Review request',
            'content' => 'Under review',
            'value' => 'review',
        ],
    ]"
/>
```

[Explore variants and states](variants.md#accordion)

> **Accessibility check** · Expand New request with Space. Move between section headers with arrows and verify the open state.

<details>
<summary>API and defaults</summary>

[`DgaAccordion`](../src/Components/DgaAccordion.php) · [`x-dga::accordion`](../resources/views/components/accordion.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `multiple()`, `collapsible()`, `defaultValue()`, `flush()`, `iconAlign()`, `label()`, `size()`, `items()`, `orientation()`

**Blade defaults by value**

- `'vertical'` → `orientation`
- `null` → `id`, `value`, `defaultValue`, `label`, `title`
- `[]` → `items`
- `'single'` → `type`
- `true` → `collapsible`
- `false` → `disabled`, `flush`
- `'lg'` → `size`
- `'trailing'` → `iconAlign`

</details>

<details>
<summary>Arabic example</summary>

**أكورديون**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#accordion) · [English](components.en.md#accordion) · [Arabic](components.ar.md#accordion)

<a id="breadcrumb"></a>

## Breadcrumb

Order `items` from the parent section to the current page. Supply real URLs for ancestors.

**Filament**

```php
use FilamentDga\Components\DgaBreadcrumb;

DgaBreadcrumb::make('example')
    ->dga([
        'items' => [
            [
                'label' => 'License applications',
                'href' => '#records',
                'active' => true,
            ],
            ['label' => 'New request', 'href' => '#create'],
        ],
    ]);
```

**Blade** · `href`

```blade
<x-dga::breadcrumb
    :items="[
        [
            'label' => 'License applications',
            'href' => '#records',
            'active' => true,
        ],
        ['label' => 'New request', 'href' => '#create'],
    ]"
/>
```

[Explore variants and states](variants.md#breadcrumb)

> **Accessibility check** · Follow License applications. New request identifies the current page.

<details>
<summary>API and defaults</summary>

[`DgaBreadcrumb`](../src/Components/DgaBreadcrumb.php) · [`x-dga::breadcrumb`](../resources/views/components/breadcrumb.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `breadcrumbSeparator()`, `label()`, `size()`, `items()`

**Blade defaults by value**

- `[]` → `items`
- `'md'` → `size`
- `null` → `separator`, `label`

</details>

<details>
<summary>Arabic example</summary>

**مسار تنقل**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#breadcrumb) · [English](components.en.md#breadcrumb) · [Arabic](components.ar.md#breadcrumb)

<a id="carousel"></a>

## Carousel

Present a sequence of slides. `defaultIndex` starts at zero. Leave autoplay off unless the user can pause it.

**Filament**

```php
use FilamentDga\Components\DgaCarousel;

DgaCarousel::make('example')
    ->dga([
        'items' => [
            'License applications',
            'Renew a business license for small and medium enterprises',
            'Review request',
        ],
        'controls' => 'both',
    ]);
```

**Blade** · `dga-index-change`

```blade
<x-dga::carousel
    :items="[
        'License applications',
        'Renew a business license for small and medium enterprises',
        'Review request',
    ]"
    controls="both"
/>
```

[Explore variants and states](variants.md#carousel)

> **Accessibility check** · Move from slide 1 of 3 to the next slide. Verify that hidden slides are skipped and autoplay can pause.

<details>
<summary>API and defaults</summary>

[`DgaCarousel`](../src/Components/DgaCarousel.php) · [`x-dga::carousel`](../resources/views/components/carousel.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `index()`, `loop()`, `autoplay()`, `autoplayInterval()`, `controls()`, `swipe()`, `slideGap()`, `slideSize()`, `arrowPlacement()`, `label()`, `items()`, `announce()`

**Blade defaults by value**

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

<details>
<summary>Arabic example</summary>

**معرض متحرك**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#carousel) · [English](components.en.md#carousel) · [Arabic](components.ar.md#carousel)

<a id="collapsible"></a>

## Collapsible

Reveal one block of optional detail from its trigger. Use `defaultOpen` when the details should start visible.

**Filament**

```php
use FilamentDga\Components\DgaCollapsible;

DgaCollapsible::make('example')
    ->dga([
        'trigger' => 'Review request',
        'slot' => 'Renew a business license for small and medium enterprises',
    ]);
```

**Blade** · `dga-open-change`

```blade
<x-dga::collapsible
    trigger="Review request"
>
    Renew a business license for small and medium enterprises
</x-dga::collapsible>
```

[Explore variants and states](variants.md#collapsible)

> **Accessibility check** · Expand Review request and collapse it again. Hidden content must leave the tab order.

<details>
<summary>API and defaults</summary>

[`DgaCollapsible`](../src/Components/DgaCollapsible.php) · [`x-dga::collapsible`](../resources/views/components/collapsible.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `trigger()`, `open()`, `defaultOpen()`, `label()`

**Blade defaults by value**

- `null` → `open`, `trigger`, `label`
- `false` → `defaultOpen`, `disabled`

</details>

<details>
<summary>Arabic example</summary>

**عنصر قابل للطي**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#collapsible) · [English](components.en.md#collapsible) · [Arabic](components.ar.md#collapsible)

<a id="pagination"></a>

## Pagination

Set `page` and `totalPages`. Pass an `href` template such as `/requests?page={page}` or a closure that returns it. To handle navigation yourself, listen for `dga-page`, call `event.preventDefault()` and read `event.detail.page`.

**Filament**

```php
use FilamentDga\Components\DgaPagination;

DgaPagination::make('example')
    ->dga(['page' => 3, 'totalPages' => 8]);
```

**Blade** · `page` and `href`

```blade
<x-dga::pagination :page="3" :total-pages="8" />
```

[Explore variants and states](variants.md#pagination)

> **Accessibility check** · Find page 3 and use Previous and Next. Confirm the new current page after navigation.

<details>
<summary>API and defaults</summary>

[`DgaPagination`](../src/Components/DgaPagination.php) · [`x-dga::pagination`](../resources/views/components/pagination.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `page()`, `totalPages()`, `siblings()`, `href()`, `label()`, `size()`

**Blade defaults by value**

- `1` → `page`, `totalPages`, `siblings`
- `'md'` → `size`
- `null` → `href`, `label`
- `false` → `disabled`

</details>

<details>
<summary>Arabic example</summary>

**ترقيم صفحات**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#pagination) · [English](components.en.md#pagination) · [Arabic](components.ar.md#pagination)

<a id="progress-indicator"></a>

## Progress indicator

Describe the stages of a process. Number `current` from one or supply the state of each item explicitly.

**Filament**

```php
use FilamentDga\Components\DgaProgressIndicator;

DgaProgressIndicator::make('example')
    ->dga([
        'items' => ['New request', 'Review request', 'Approved'],
        'current' => 2,
    ]);
```

**Blade** · One-based `current`

```blade
<x-dga::progress-indicator
    :items="['New request', 'Review request', 'Approved']"
    :current="2"
/>
```

[Explore variants and states](variants.md#progress-indicator)

> **Accessibility check** · Read all three steps. Distinguish completed, current and upcoming steps independently of color.

<details>
<summary>API and defaults</summary>

[`DgaProgressIndicator`](../src/Components/DgaProgressIndicator.php) · [`x-dga::progress-indicator`](../resources/views/components/progress-indicator.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `current()`, `appearance()`, `orientation()`, `items()`

**Blade defaults by value**

- `[]` → `items`
- `'horizontal'` → `orientation`
- `'circles'` → `appearance`
- `null` → `current`

</details>

<details>
<summary>Arabic example</summary>

**مؤشر خطوات**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#progress-indicator) · [English](components.en.md#progress-indicator) · [Arabic](components.ar.md#progress-indicator)

<a id="scroll-area"></a>

## Scroll area

Constrain a long region with `height`. Name the viewport and keep all its contents keyboard reachable.

**Filament**

```php
use FilamentDga\Components\DgaScrollArea;

DgaScrollArea::make('example')
    ->dga([
        'height' => 96,
        'label' => 'License applications',
        'slot' => str_repeat(
            'Renew a business license for small and medium enterprises ', 18
        ),
    ]);
```

**Blade** · Viewport content

```blade
<x-dga::scroll-area
    :height="96"
    label="License applications"
>
    {{ str_repeat(
        'Renew a business license for small and medium enterprises ', 18
    ) }}
</x-dga::scroll-area>
```

[Explore variants and states](variants.md#scroll-area)

> **Accessibility check** · Focus the License applications region and scroll it by keyboard. Tab must leave the region.

<details>
<summary>API and defaults</summary>

[`DgaScrollArea`](../src/Components/DgaScrollArea.php) · [`x-dga::scroll-area`](../resources/views/components/scroll-area.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `orientation()`, `height()`, `type()`, `scrollHideDelay()`, `label()`, `viewportProps()`

**Blade defaults by value**

- `'vertical'` → `orientation`
- `null` → `label`, `height`
- `'hover'` → `type`
- `600` → `scrollHideDelay`
- `[]` → `viewportProps`

</details>

<details>
<summary>Arabic example</summary>

**منطقة تمرير**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#scroll-area) · [English](components.en.md#scroll-area) · [Arabic](components.ar.md#scroll-area)

<a id="tabs"></a>

## Tabs

Switch between related panels. Each item needs a stable value, a short label and panel content.

**Filament**

```php
use FilamentDga\Components\DgaTabs;

DgaTabs::make('example')
    ->items([
        [
            'label' => 'New request',
            'content' => 'Renew a business license for small and medium enterprises',
            'value' => 'new',
        ],
        [
            'label' => 'Review request',
            'content' => 'Under review',
            'value' => 'review',
        ],
    ]);
```

**Blade** · `dga-change`

```blade
<x-dga::tabs
    :items="[
        [
            'label' => 'New request',
            'content' => 'Renew a business license for small and medium enterprises',
            'value' => 'new',
        ],
        [
            'label' => 'Review request',
            'content' => 'Under review',
            'value' => 'review',
        ],
    ]"
/>
```

[Explore variants and states](variants.md#tabs)

**[Vertical tabs](https://jodeveloper.github.io/filament-dga-components/#tabs/vertical)**

Use `->vertical()` in Filament or `orientation="vertical"` in Blade. Press ↑ or ↓ to move between tabs. Home and End jump to the first and last tabs.

```php
use FilamentDga\Components\DgaTabs;

DgaTabs::make('example')
    ->vertical()
    ->items([
        [
            'label' => 'Overview',
            'content' => 'A short service summary.',
            'value' => 'overview',
        ],
        [
            'label' => 'Requirements',
            'content' => 'Documents and eligibility details.',
            'value' => 'requirements',
        ],
        [
            'label' => 'History',
            'content' => 'Recent updates for this request.',
            'value' => 'history',
        ],
    ]);
```

```blade
<x-dga::tabs
    :items="[
        [
            'label' => 'Overview',
            'content' => 'A short service summary.',
            'value' => 'overview',
        ],
        [
            'label' => 'Requirements',
            'content' => 'Documents and eligibility details.',
            'value' => 'requirements',
        ],
        [
            'label' => 'History',
            'content' => 'Recent updates for this request.',
            'value' => 'history',
        ],
    ]"
    orientation="vertical"
/>
```

> **Accessibility check** · Start on New request. Switch to Review request with arrows and verify the associated panel.

<details>
<summary>API and defaults</summary>

[`DgaTabs`](../src/Components/DgaTabs.php) · [`x-dga::tabs`](../resources/views/components/tabs.blade.php)

**Filament base** · `Filament\Schemas\Components\Tabs`

**PHP methods**

`make()`, `dga()`, `tabs()`, `activeTab()`, `vertical()`, `items()`, `size()`

**Blade defaults by value**

- `null` → `id`, `value`, `defaultValue`, `moreLabel`, `label`
- `[]` → `items`
- `'horizontal'` → `orientation`
- `'md'` → `size`
- `false` → `fullWidth`, `flush`, `overflow`, `disabled`
- `'automatic'` → `activationMode`

</details>

<details>
<summary>Arabic example</summary>

**تبويبات**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#tabs) · [English](components.en.md#tabs) · [Arabic](components.ar.md#tabs)

<a id="command"></a>

## Command

Search a list of commands by label and keywords. Use the selection event to execute an action after authorization.

**Filament**

```php
use FilamentDga\Components\DgaCommand;

DgaCommand::make('example')
    ->dga([
        'items' => [
            ['label' => 'Review request', 'value' => 'review'],
            ['label' => 'Attachments', 'value' => 'files'],
            [
                'label' => 'More',
                'items' => [
                    ['label' => 'Submit request', 'value' => 'send'],
                ],
            ],
        ],
        'trigger' => 'Review request',
    ]);
```

**Blade** · `dga-value-change`, `dga-select`

```blade
<x-dga::command
    :items="[
        ['label' => 'Review request', 'value' => 'review'],
        ['label' => 'Attachments', 'value' => 'files'],
        [
            'label' => 'More',
            'items' => [['label' => 'Submit request', 'value' => 'send']],
        ],
    ]"
    trigger="Review request"
/>
```

[Explore variants and states](variants.md#command)

> **Accessibility check** · Type in Search, move among results with arrows and commit with Enter. Check the active option.

<details>
<summary>API and defaults</summary>

[`DgaCommand`](../src/Components/DgaCommand.php) · [`x-dga::command`](../resources/views/components/command.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `trigger()`, `placeholder()`, `loop()`, `dialog()`, `shortcut()`, `shouldFilter()`, `emptyMessage()`, `label()`, `items()`, `defaultValue()`, `filter()`, `value()`, `disablePointerSelection()`, `vimBindings()`, `open()`, `defaultOpen()`, `description()`

**Blade defaults by value**

- `null` → `id`, `value`, `defaultValue`, `label`, `placeholder`, `emptyMessage`, `description`, `filter`, `filterComponentKey`, `shortcut`, `trigger`, `open`
- `[]` → `items`
- `false` → `loop`, `dialog`, `defaultOpen`, `disabled`, `disablePointerSelection`
- `true` → `shouldFilter`, `vimBindings`

</details>

<details>
<summary>Arabic example</summary>

**لوحة أوامر**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#command) · [English](components.en.md#command) · [Arabic](components.ar.md#command)

<a id="drawer"></a>

## Drawer

Display a secondary task beside the main content. Give the drawer a title and choose the opening side with `side`.

**Filament**

```php
use FilamentDga\Components\DgaDrawer;

DgaDrawer::make('example')
    ->dga([
        'trigger' => 'Review request',
        'title' => 'License applications',
        'slot' => 'Renew a business license for small and medium enterprises',
    ]);
```

**Blade** · `dga-open-change`

```blade
<x-dga::drawer
    trigger="Review request"
    title="License applications"
>
    Renew a business license for small and medium enterprises
</x-dga::drawer>
```

[Explore variants and states](variants.md#drawer)

> **Accessibility check** · Open Review request. Check the drawer title, focus containment in modal mode and return on Escape.

<details>
<summary>API and defaults</summary>

[`DgaDrawer`](../src/Components/DgaDrawer.php) · [`x-dga::drawer`](../resources/views/components/drawer.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `side()`, `trigger()`, `footer()`, `open()`, `dismissible()`, `showCloseButton()`, `icon()`, `size()`, `title()`, `description()`, `modal()`, `defaultOpen()`

**Blade defaults by value**

- `null` → `id`, `trigger`, `title`, `description`, `footer`, `icon`, `closeLabel`, `open`
- `true` → `showCloseButton`, `dismissible`, `modal`
- `false` → `defaultOpen`, `disabled`
- `'md'` → `size`
- `'end'` → `side`

</details>

<details>
<summary>Arabic example</summary>

**لوح جانبي**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#drawer) · [English](components.en.md#drawer) · [Arabic](components.ar.md#drawer)

<a id="dropdown-menu"></a>

## Dropdown menu

Group actions under one trigger. Nested `items` create submenus. Use stable values to distinguish actions.

**Filament**

```php
use FilamentDga\Components\DgaDropdownMenu;

DgaDropdownMenu::make('example')
    ->dga([
        'items' => [
            ['label' => 'Review request', 'value' => 'review'],
            ['label' => 'Attachments', 'value' => 'files'],
            [
                'label' => 'More',
                'items' => [
                    ['label' => 'Submit request', 'value' => 'send'],
                ],
            ],
        ],
        'trigger' => 'Review request',
    ]);
```

**Blade** · `dga-select`, `dga-open-change`

```blade
<x-dga::dropdown-menu
    :items="[
        ['label' => 'Review request', 'value' => 'review'],
        ['label' => 'Attachments', 'value' => 'files'],
        [
            'label' => 'More',
            'items' => [['label' => 'Submit request', 'value' => 'send']],
        ],
    ]"
    trigger="Review request"
/>
```

[Explore variants and states](variants.md#dropdown-menu)

> **Accessibility check** · Open Review request and use arrows to reach a submenu. Escape should return to the parent.

<details>
<summary>API and defaults</summary>

[`DgaDropdownMenu`](../src/Components/DgaDropdownMenu.php) · [`x-dga::dropdown-menu`](../resources/views/components/dropdown-menu.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `trigger()`, `open()`, `align()`, `side()`, `sideOffset()`, `loop()`, `label()`, `items()`, `modal()`, `defaultOpen()`

**Blade defaults by value**

- `[]` → `items`
- `null` → `trigger`, `label`, `open`
- `false` → `disabled`, `defaultOpen`, `loop`
- `true` → `modal`
- `'start'` → `align`
- `'bottom'` → `side`
- `6` → `sideOffset`

</details>

<details>
<summary>Arabic example</summary>

**قائمة إجراءات**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#dropdown-menu) · [English](components.en.md#dropdown-menu) · [Arabic](components.ar.md#dropdown-menu)

<a id="filtration"></a>

## Filtration

Collect one or several filter values. Apply the selection to your query in the host and reset pagination after changes.

**Filament**

```php
use FilamentDga\Components\DgaFiltration;

DgaFiltration::make('example')
    ->dga([
        'label' => 'City',
        'options' => ['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah'],
        'searchable' => true,
    ]);
```

**Blade** · `dga-apply`, `dga-clear`

```blade
<x-dga::filtration
    label="City"
    :options="['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah']"
    searchable
/>
```

[Explore variants and states](variants.md#filtration)

> **Accessibility check** · Open Filter, select a status, apply it and verify focus returns. Test clearing separately.

<details>
<summary>API and defaults</summary>

[`DgaFiltration`](../src/Components/DgaFiltration.php) · [`x-dga::filtration`](../resources/views/components/filtration.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `trigger()`, `overlay()`, `open()`, `options()`, `multiple()`, `searchable()`, `closeOnApply()`, `label()`, `size()`, `items()`

**Blade defaults by value**

- `[]` → `items`, `options`, `defaultValue`
- `null` → `trigger`, `label`, `name`, `open`, `value`, `searchPlaceholder`, `collapseAfter`, `applyLabel`, `clearLabel`
- `false` → `defaultOpen`, `searchable`, `disabled`
- `true` → `overlay`, `closeOnApply`, `multiple`
- `'lg'` → `size`
- `'bottom'` → `side`
- `'start'` → `align`
- `4` → `sideOffset`

</details>

<details>
<summary>Arabic example</summary>

**لوح تصفية**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#filtration) · [English](components.en.md#filtration) · [Arabic](components.ar.md#filtration)

<a id="menubar"></a>

## Menubar

Organize several command menus in a horizontal bar. Each top-level item owns its own list of actions.

**Filament**

```php
use FilamentDga\Components\DgaMenubar;

DgaMenubar::make('example')
    ->dga([
        'items' => [
            [
                'label' => 'License applications',
                'items' => [
                    ['label' => 'Review request', 'value' => 'review'],
                    ['label' => 'Attachments', 'value' => 'files'],
                    [
                        'label' => 'More',
                        'items' => [
                            [
                                'label' => 'Submit request',
                                'value' => 'send',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'label' => 'New request',
                'items' => [['label' => 'Submit request']],
            ],
        ],
    ]);
```

**Blade** · `dga-change`, `dga-select`

```blade
<x-dga::menubar
    :items="[
        [
            'label' => 'License applications',
            'items' => [
                ['label' => 'Review request', 'value' => 'review'],
                ['label' => 'Attachments', 'value' => 'files'],
                [
                    'label' => 'More',
                    'items' => [
                        ['label' => 'Submit request', 'value' => 'send'],
                    ],
                ],
            ],
        ],
        [
            'label' => 'New request',
            'items' => [['label' => 'Submit request']],
        ],
    ]"
/>
```

[Explore variants and states](variants.md#menubar)

> **Accessibility check** · Move between License applications and New request with arrows. Check submenu dismissal.

<details>
<summary>API and defaults</summary>

[`DgaMenubar`](../src/Components/DgaMenubar.php) · [`x-dga::menubar`](../resources/views/components/menubar.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `loop()`, `label()`, `variant()`, `size()`, `items()`

**Blade defaults by value**

- `[]` → `items`
- `null` → `label`, `value`, `defaultValue`
- `'md'` → `size`
- `'default'` → `variant`
- `false` → `disabled`
- `true` → `loop`

</details>

<details>
<summary>Arabic example</summary>

**شريط قوائم**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#menubar) · [English](components.en.md#menubar) · [Arabic](components.ar.md#menubar)

<a id="modal"></a>

## Modal

Present a focused task with a clear title, an explicit way to close and a deliberate confirmation action when needed.

**Filament**

```php
use FilamentDga\Components\DgaModal;

DgaModal::make('example')
    ->dga([
        'trigger' => 'Review request',
        'title' => 'License applications',
        'slot' => 'Renew a business license for small and medium enterprises',
    ]);
```

**Blade** · `dga-open-change`

```blade
<x-dga::modal
    trigger="Review request"
    title="License applications"
>
    Renew a business license for small and medium enterprises
</x-dga::modal>
```

[Explore variants and states](variants.md#modal)

> **Accessibility check** · Open Review request and confirm the dialog title. Escape should close it and return to the opener.

<details>
<summary>API and defaults</summary>

[`DgaModal`](../src/Components/DgaModal.php) · [`x-dga::modal`](../resources/views/components/modal.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `trigger()`, `footer()`, `open()`, `dismissible()`, `showCloseButton()`, `icon()`, `size()`, `title()`, `description()`, `modal()`, `defaultOpen()`

**Blade defaults by value**

- `null` → `id`, `trigger`, `title`, `description`, `footer`, `icon`, `closeLabel`, `open`
- `true` → `showCloseButton`, `dismissible`, `modal`
- `false` → `defaultOpen`, `centered`, `disabled`
- `'default'` → `size`

</details>

<details>
<summary>Arabic example</summary>

**نافذة حوار**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#modal) · [English](components.en.md#modal) · [Arabic](components.ar.md#modal)

<a id="popover"></a>

## Popover

Show a small panel anchored to a trigger. Choose its side and alignment and keep important actions reachable.

**Filament**

```php
use FilamentDga\Components\DgaPopover;

DgaPopover::make('example')
    ->dga([
        'trigger' => 'Review request',
        'title' => 'License applications',
        'slot' => 'Renew a business license for small and medium enterprises',
    ]);
```

**Blade** · `dga-open-change`

```blade
<x-dga::popover
    trigger="Review request"
    title="License applications"
>
    Renew a business license for small and medium enterprises
</x-dga::popover>
```

[Explore variants and states](variants.md#popover)

> **Accessibility check** · Open Review request. Check that Escape dismisses the panel and returns to the trigger.

<details>
<summary>API and defaults</summary>

[`DgaPopover`](../src/Components/DgaPopover.php) · [`x-dga::popover`](../resources/views/components/popover.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `trigger()`, `open()`, `side()`, `text()`, `title()`, `align()`, `arrow()`, `label()`, `size()`, `modal()`, `defaultOpen()`

**Blade defaults by value**

- `null` → `id`, `trigger`, `label`, `title`, `text`, `open`, `closeLabel`
- `'bottom'` → `side`
- `'center'` → `align`
- `6` → `sideOffset`
- `false` → `modal`, `arrow`, `defaultOpen`, `disabled`, `inverted`, `icon`
- `700` → `delayDuration`
- `'md'` → `size`
- `true` → `showCloseButton`

</details>

<details>
<summary>Arabic example</summary>

**لوح منبثق**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#popover) · [English](components.en.md#popover) · [Arabic](components.ar.md#popover)

<a id="slideout-menu"></a>

## Slideout menu

Move navigation into a side panel on small screens. Preserve group headings and the current destination.

**Filament**

```php
use FilamentDga\Components\DgaSlideoutMenu;

DgaSlideoutMenu::make('example')
    ->dga([
        'items' => [
            [
                'label' => 'License applications',
                'href' => '#records',
                'active' => true,
            ],
            ['label' => 'New request', 'href' => '#create'],
        ],
    ]);
```

**Blade** · `dga-open-change`

```blade
<x-dga::slideout-menu
    :items="[
        [
            'label' => 'License applications',
            'href' => '#records',
            'active' => true,
        ],
        ['label' => 'New request', 'href' => '#create'],
    ]"
/>
```

[Explore variants and states](variants.md#slideout-menu)

> **Accessibility check** · Activate Menu and follow a link. Verify dismissal and focus return with Escape.

<details>
<summary>API and defaults</summary>

[`DgaSlideoutMenu`](../src/Components/DgaSlideoutMenu.php) · [`x-dga::slideout-menu`](../resources/views/components/slideout-menu.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `trigger()`, `open()`, `footer()`, `side()`, `background()`, `title()`, `description()`, `items()`, `modal()`, `defaultOpen()`

**Blade defaults by value**

- `[]` → `items`
- `'start'` → `side`
- `'gray'` → `background`
- `true` → `modal`, `showCloseButton`
- `null` → `trigger`, `title`, `description`, `icon`, `footer`, `closeLabel`, `open`, `id`
- `false` → `defaultOpen`, `sidebarButton`, `headerButton`, `disabled`

</details>

<details>
<summary>Arabic example</summary>

**قائمة منزلقة**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#slideout-menu) · [English](components.en.md#slideout-menu) · [Arabic](components.ar.md#slideout-menu)

<a id="empty-state"></a>

## Empty state

Explain why a collection is empty and offer a relevant next step. Use a separate message for a failed request.

**Filament**

```php
use FilamentDga\Components\DgaEmptyState;

DgaEmptyState::make('example')
    ->dga(['title' => 'No requests', 'description' => 'New request']);
```

**Blade** · Title and description

```blade
<x-dga::empty-state title="No requests" description="New request" />
```

[Explore variants and states](variants.md#empty-state)

> **Accessibility check** · Read No requests and the next action in order. Keep the empty message visible.

<details>
<summary>API and defaults</summary>

[`DgaEmptyState`](../src/Components/DgaEmptyState.php) · [`x-dga::empty-state`](../resources/views/components/empty-state.blade.php)

**Filament base** · `Filament\Schemas\Components\EmptyState`

**PHP methods**

`make()`, `dga()`, `heading()`, `description()`, `footer()`, `title()`, `content()`, `size()`, `variant()`

**Blade defaults by value**

- `'default'` → `variant`
- `'md'` → `size`
- `null` → `icon`, `title`, `description`, `action`, `secondaryAction`

</details>

<details>
<summary>Arabic example</summary>

**حالة فارغة**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#empty-state) · [English](components.en.md#empty-state) · [Arabic](components.ar.md#empty-state)

<a id="inline-alert"></a>

## Inline alert

Place feedback beside the relevant task. Use a descriptive title and specify `live` for dynamic updates.

**Filament**

```php
use FilamentDga\Components\DgaInlineAlert;

DgaInlineAlert::make('example')
    ->dga([
        'title' => 'Application saved',
        'type' => 'success',
        'slot' => 'Renew a business license for small and medium enterprises',
    ]);
```

**Blade** · `live`, optional `dga-dismiss`

```blade
<x-dga::inline-alert
    title="Application saved"
    type="success"
>
    Renew a business license for small and medium enterprises
</x-dga::inline-alert>
```

[Explore variants and states](variants.md#inline-alert)

> **Accessibility check** · Read Application saved and its description. Choose live behavior for messages inserted after an action.

<details>
<summary>API and defaults</summary>

[`DgaInlineAlert`](../src/Components/DgaInlineAlert.php) · [`x-dga::inline-alert`](../resources/views/components/inline-alert.blade.php)

**Filament base** · `Filament\Schemas\Components\Callout`

**PHP methods**

`make()`, `dga()`, `success()`, `warning()`, `danger()`, `actions()`, `type()`, `title()`, `content()`

**Blade defaults by value**

- `null` → `title`, `description`, `icon`, `actions`, `closeLabel`, `live`
- `false` → `dismissible`
- `true` → `open`
- `'neutral'` → `type`
- `'white'` → `appearance`

</details>

<details>
<summary>Arabic example</summary>

**تنبيه مضمن**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#inline-alert) · [English](components.en.md#inline-alert) · [Arabic](components.ar.md#inline-alert)

<a id="notification"></a>

## Notification

Show a message in the page. Supply `lead` or `title` and include recovery instructions when something fails.

**Filament**

```php
use FilamentDga\Components\DgaNotification;

DgaNotification::make('example')
    ->dga([
        'title' => 'Application saved',
        'type' => 'success',
        'slot' => 'Renew a business license for small and medium enterprises',
    ]);
```

**Blade** · `live`, optional `dga-dismiss`

```blade
<x-dga::notification
    title="Application saved"
    type="success"
>
    Renew a business license for small and medium enterprises
</x-dga::notification>
```

[Explore variants and states](variants.md#notification)

> **Accessibility check** · Read Application saved with the message. Reserve interruptive announcements for urgent changes.

<details>
<summary>API and defaults</summary>

[`DgaNotification`](../src/Components/DgaNotification.php) · [`x-dga::notification`](../resources/views/components/notification.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `type()`, `lead()`, `icon()`, `open()`, `success()`, `dismissible()`, `title()`, `description()`

**Blade defaults by value**

- `null` → `title`, `description`, `icon`, `actions`, `closeLabel`, `live`, `lead`
- `false` → `dismissible`
- `true` → `open`
- `'neutral'` → `type`

</details>

<details>
<summary>Arabic example</summary>

**إشعار**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#notification) · [English](components.en.md#notification) · [Arabic](components.ar.md#notification)

<a id="notification-toast"></a>

## Notification toast

Send short feedback after an action. Use a named store for independent queues and keep important instructions available elsewhere.

**Filament**

```php
use FilamentDga\Components\DgaNotificationToast;

DgaNotificationToast::make()
    ->dga([
        'title' => 'Application saved',
        'variant' => 'success',
        'slot' => 'Renew a business license for small and medium enterprises',
    ])
    ->send();
```

**Blade** · `send()` or `dispatchTo()`

```blade
<x-dga::notification-toast
    title="Application saved"
    variant="success"
>
    Renew a business license for small and medium enterprises
</x-dga::notification-toast>
```

[Explore variants and states](variants.md#notification-toast)

> **Accessibility check** · Find the saved message and Close button. Check timing with focus inside the toast.

<details>
<summary>API and defaults</summary>

[`DgaNotificationToast`](../src/Components/DgaNotificationToast.php) · [`x-dga::notification-toast`](../resources/views/components/notification-toast.blade.php)

**Filament base** · `Filament\Notifications\Notification`

**PHP methods**

`make()`, `dga()`, `title()`, `body()`, `success()`, `danger()`, `duration()`, `send()`, `variant()`, `store()`, `toastAction()`, `secondaryToastAction()`, `dispatchTo()`, `dismissFrom()`, `toToast()`

**Blade defaults by value**

- `null` → `title`, `description`, `icon`, `actions`, `closeLabel`, `live`, `swipeDirection`, `store`
- `true` → `open`, `closeButton`
- `'default'` → `variant`
- `4000` → `duration`
- `'bottom-end'` → `position`
- `false` → `containerized`, `hideIcon`
- `[]` → `toasts`

</details>

<details>
<summary>Arabic example</summary>

**إشعار منبثق**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#notification-toast) · [English](components.en.md#notification-toast) · [Arabic](components.ar.md#notification-toast)

<a id="progress"></a>

## Progress

Represent work completed against `max`. Pass a null value for indeterminate progress and supply a label.

**Filament**

```php
use FilamentDga\Components\DgaProgress;

DgaProgress::make('example')
    ->dga(['label' => 'License applications', 'value' => 65]);
```

**Blade** · `value`, `max`

```blade
<x-dga::progress label="License applications" :value="65" />
```

[Explore variants and states](variants.md#progress)

> **Accessibility check** · Check that License applications has a progress value of 65 out of 100. Omit the value for unknown progress.

<details>
<summary>API and defaults</summary>

[`DgaProgress`](../src/Components/DgaProgress.php) · [`x-dga::progress`](../resources/views/components/progress.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `value()`, `max()`, `progressState()`, `helperText()`, `showValue()`, `description()`, `segments()`, `circular()`, `label()`, `variant()`, `size()`, `valueLabel()`

**Blade defaults by value**

- `null` → `id`, `value`, `getValueLabel`, `label`, `helperText`, `segments`, `thickness`, `description`
- `'md'` → `size`
- `'normal'` → `state`
- `'primary'` → `variant`
- `100` → `max`
- `true` → `showValue`
- `false` → `required`, `circular`

</details>

<details>
<summary>Arabic example</summary>

**مؤشر تقدم**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#progress) · [English](components.en.md#progress) · [Arabic](components.ar.md#progress)

<a id="skeleton"></a>

## Skeleton

Reserve the final content's dimensions during loading. Remove the placeholder when the real content arrives.

**Filament**

```php
use FilamentDga\Components\DgaSkeleton;

DgaSkeleton::make('example')
    ->dga(['shape' => 'text', 'width' => '75%']);
```

**Blade** · Conditional rendering

```blade
<x-dga::skeleton shape="text" width="75%" />
```

[Explore variants and states](variants.md#skeleton)

> **Accessibility check** · The placeholder is hidden from assistive technology. Put a loading status in the surrounding region when needed.

<details>
<summary>API and defaults</summary>

[`DgaSkeleton`](../src/Components/DgaSkeleton.php) · [`x-dga::skeleton`](../resources/views/components/skeleton.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `shape()`, `animation()`, `width()`, `height()`

**Blade defaults by value**

- `'text'` → `shape`
- `'shimmer'` → `animation`
- `null` → `width`, `height`

</details>

<details>
<summary>Arabic example</summary>

**هيكل تحميل**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#skeleton) · [English](components.en.md#skeleton) · [Arabic](components.ar.md#skeleton)

<a id="spinner"></a>

## Spinner

Indicate a short wait with an accurate status label. Use a progress bar when a percentage is known.

**Filament**

```php
use FilamentDga\Components\DgaSpinner;

DgaSpinner::make('example')
    ->dga(['label' => 'Under review', 'size' => 'md']);
```

**Blade** · `label`

```blade
<x-dga::spinner label="Under review" size="md" />
```

[Explore variants and states](variants.md#spinner)

> **Accessibility check** · Confirm a single Under review status. Hide a redundant spinner inside an already labeled busy button.

<details>
<summary>API and defaults</summary>

[`DgaSpinner`](../src/Components/DgaSpinner.php) · [`x-dga::spinner`](../resources/views/components/spinner.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `tone()`, `accessibleLabel()`, `label()`, `size()`

**Blade defaults by value**

- `null` → `size`, `tone`, `label`

</details>

<details>
<summary>Arabic example</summary>

**مؤشر تحميل**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#spinner) · [English](components.en.md#spinner) · [Arabic](components.ar.md#spinner)

<a id="tooltip"></a>

## Tooltip

Provide brief supporting text for a focusable control. Use a popover if the content requires interaction.

**Filament**

```php
use FilamentDga\Components\DgaTooltip;

DgaTooltip::make('example')
    ->dga([
        'trigger' => 'Review request',
        'title' => 'License applications',
        'slot' => 'Renew a business license for small and medium enterprises',
    ]);
```

**Blade** · Trigger and slot

```blade
<x-dga::tooltip
    trigger="Review request"
    title="License applications"
>
    Renew a business license for small and medium enterprises
</x-dga::tooltip>
```

[Explore variants and states](variants.md#tooltip)

> **Accessibility check** · Focus Review request, check the description and dismiss it with Escape. Keep essential information visible.

<details>
<summary>API and defaults</summary>

[`DgaTooltip`](../src/Components/DgaTooltip.php) · [`x-dga::tooltip`](../resources/views/components/tooltip.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `trigger()`, `text()`, `side()`, `open()`, `delayDuration()`, `title()`, `align()`, `arrow()`, `label()`, `disableHoverableContent()`

**Blade defaults by value**

- `null` → `id`, `trigger`, `label`, `title`, `text`, `open`
- `'top'` → `side`
- `'center'` → `align`
- `6` → `sideOffset`
- `true` → `arrow`
- `false` → `defaultOpen`, `disableHoverableContent`, `disabled`, `inverted`, `icon`
- `700` → `delayDuration`

</details>

<details>
<summary>Arabic example</summary>

**تلميح**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#tooltip) · [English](components.en.md#tooltip) · [Arabic](components.ar.md#tooltip)

<a id="aspect-ratio"></a>

## Aspect ratio

Reserve space for an image or video before it loads. Pass width divided by height as `ratio` and put the media in the slot.

**Filament**

```php
use FilamentDga\Components\DgaAspectRatio;

DgaAspectRatio::make('example')
    ->dga([
        'ratio' => 1.7777777777777777,
        'slot' => 'Renew a business license for small and medium enterprises',
    ]);
```

**Blade** · Slot

```blade
<x-dga::aspect-ratio
    :ratio="1.7777777777777777"
>
    Renew a business license for small and medium enterprises
</x-dga::aspect-ratio>
```

[Explore variants and states](variants.md#aspect-ratio)

> **Accessibility check** · Keep the license description in reading order when the container changes width. Supply alternatives for media.

<details>
<summary>API and defaults</summary>

[`DgaAspectRatio`](../src/Components/DgaAspectRatio.php) · [`x-dga::aspect-ratio`](../resources/views/components/aspect-ratio.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `ratio()`

**Blade defaults by value**

- `1` → `ratio`

</details>

<details>
<summary>Arabic example</summary>

**نسبة الأبعاد**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#aspect-ratio) · [English](components.en.md#aspect-ratio) · [Arabic](components.ar.md#aspect-ratio)

<a id="avatar"></a>

## Avatar

Identify a person with `src` and `alt`. Use `fallback` for initials and `statusLabel` to describe availability.

**Filament**

```php
use FilamentDga\Components\DgaAvatar;

DgaAvatar::make('example')
    ->dga([
        'fallback' => 'SM',
        'status' => 'online',
        'statusLabel' => 'Online',
    ]);
```

**Blade** · Image and fallback

```blade
<x-dga::avatar fallback="SM" status="online" status-label="Online" />
```

[Explore variants and states](variants.md#avatar)

> **Accessibility check** · Read the initials SM and the Online image label. Supply alt text for a meaningful portrait.

<details>
<summary>API and defaults</summary>

[`DgaAvatar`](../src/Components/DgaAvatar.php) · [`x-dga::avatar`](../resources/views/components/avatar.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `src()`, `alt()`, `fallback()`, `shape()`, `status()`, `statusLabel()`, `border()`, `colorScheme()`, `label()`, `size()`

**Blade defaults by value**

- `'md'` → `size`
- `'circle'` → `shape`
- `null` → `status`, `statusLabel`, `src`, `alt`, `fallback`, `label`
- `'default'` → `colorScheme`
- `false` → `border`

</details>

<details>
<summary>Arabic example</summary>

**صورة رمزية**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#avatar) · [English](components.en.md#avatar) · [Arabic](components.ar.md#avatar)

<a id="card"></a>

## Card

Group a heading, description and related actions. Use the body slot for content and `footer` for secondary actions.

**Filament**

```php
use FilamentDga\Components\DgaCard;

DgaCard::make('example')
    ->dga([
        'heading' => 'License applications',
        'slot' => 'Renew a business license for small and medium enterprises',
    ]);
```

**Blade** · Heading and slot

```blade
<x-dga::card
    heading="License applications"
>
    Renew a business license for small and medium enterprises
</x-dga::card>
```

[Explore variants and states](variants.md#card)

> **Accessibility check** · Read the License applications heading before its body. Keep actions independently focusable.

<details>
<summary>API and defaults</summary>

[`DgaCard`](../src/Components/DgaCard.php) · [`x-dga::card`](../resources/views/components/card.blade.php)

**Filament base** · `Filament\Schemas\Components\Section`

**PHP methods**

`make()`, `dga()`, `heading()`, `description()`, `collapsible()`, `footerActions()`, `title()`, `content()`, `size()`, `variant()`

**Blade defaults by value**

- `'default'` → `variant`
- `'md'` → `padding`, `size`
- `'vertical'` → `orientation`
- `'start'` → `align`
- `false` → `interactive`, `disabled`, `selectable`, `defaultSelected`, `expandable`, `defaultExpanded`, `featured`
- `null` → `selected`, `expanded`, `expandLabel`, `heading`, `title`, `description`, `icon`, `header`, `footer`, `image`, `details`, `minLines`, `clamp`

</details>

<details>
<summary>Arabic example</summary>

**بطاقة**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#card) · [English](components.en.md#card) · [Arabic](components.ar.md#card)

<a id="code-snippet"></a>

## Code snippet

Pass the source as `code`. Limit long examples with `maxLines` and give the copy action a clear label.

**Filament**

```php
use FilamentDga\Components\DgaCodeSnippet;

DgaCodeSnippet::make('example')
    ->dga([
        'code' => 'DgaButton::make(\'submit\')->label(\'Submit request\');',
    ]);
```

**Blade** · `dga-copy`

```blade
<x-dga::code-snippet
    :code="'DgaButton::make(\'submit\')->label(\'Submit request\');'"
/>
```

[Explore variants and states](variants.md#code-snippet)

> **Accessibility check** · Read code in its source order. Activate Copy code and verify feedback.

<details>
<summary>API and defaults</summary>

[`DgaCodeSnippet`](../src/Components/DgaCodeSnippet.php) · [`x-dga::code-snippet`](../resources/views/components/code-snippet.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `languages()`, `code()`, `value()`, `lineNumbers()`, `maxLines()`, `copyLabel()`, `inline()`, `showMoreLabel()`, `showLessLabel()`, `label()`, `renderCode()`

**Blade defaults by value**

- `null` → `code`, `renderCode`, `prefix`, `value`, `defaultValue`, `maxLines`, `copyLabel`, `copiedLabel`, `showMoreLabel`, `showLessLabel`, `label`
- `[]` → `languages`
- `false` → `inline`
- `true` → `lineNumbers`

</details>

<details>
<summary>Arabic example</summary>

**مقتطف كود**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#code-snippet) · [English](components.en.md#code-snippet) · [Arabic](components.ar.md#code-snippet)

<a id="description-list"></a>

## Description list

Pair each term with its value for a read-only summary. A keyed array works for simple values.

**Filament**

```php
use FilamentDga\Components\DgaDescriptionList;

DgaDescriptionList::make('example')
    ->dga([
        'items' => [
            'License applications' => 'DGA-2048',
            'City' => 'Riyadh',
        ],
    ]);
```

**Blade** · `items`

```blade
<x-dga::description-list
    :items="['License applications' => 'DGA-2048', 'City' => 'Riyadh']"
/>
```

[Explore variants and states](variants.md#description-list)

> **Accessibility check** · Read each term with its value, including City and Riyadh.

<details>
<summary>API and defaults</summary>

[`DgaDescriptionList`](../src/Components/DgaDescriptionList.php) · [`x-dga::description-list`](../resources/views/components/description-list.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `orientation()`, `divided()`, `items()`

**Blade defaults by value**

- `[]` → `items`
- `'horizontal'` → `orientation`
- `false` → `divided`

</details>

<details>
<summary>Arabic example</summary>

**قائمة وصف**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#description-list) · [English](components.en.md#description-list) · [Arabic](components.ar.md#description-list)

<a id="digital-stamp"></a>

## Digital stamp

Explain how to verify a government domain and secure connection. Only the issuing authority can supply valid registration details.

**Filament**

```php
use FilamentDga\Components\DgaDigitalStamp;

DgaDigitalStamp::make('example')
    ->dga(['statement' => 'Digital services demonstration']);
```

**Blade** · `dga-open-change`

```blade
<x-dga::digital-stamp statement="Digital services demonstration" />
```

[Explore variants and states](variants.md#digital-stamp)

> **Accessibility check** · Expand the government website verification guidance. Replace demonstration content only with valid issuer details.

<details>
<summary>API and defaults</summary>

[`DgaDigitalStamp`](../src/Components/DgaDigitalStamp.php) · [`x-dga::digital-stamp`](../resources/views/components/digital-stamp.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `extension()`, `registrationNumber()`, `registrationHref()`, `statement()`, `triggerLabel()`, `open()`

**Blade defaults by value**

- `'gov.sa'` → `extension`
- `null` → `statement`, `triggerLabel`, `domainTitle`, `domainDescription`, `securityTitle`, `securityDescription`, `registrationLabel`, `registrationNumber`, `registrationHref`, `logo`, `open`
- `false` → `defaultOpen`

</details>

<details>
<summary>Arabic example</summary>

**ختم رقمي**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#digital-stamp) · [English](components.en.md#digital-stamp) · [Arabic](components.ar.md#digital-stamp)

<a id="divider"></a>

## Divider

Separate related sections with an optional horizontal label. Set `decorative` for a purely visual line.

**Filament**

```php
use FilamentDga\Components\DgaDivider;

DgaDivider::make('example')
    ->dga(['slot' => 'License applications']);
```

**Blade** · Label or slot

```blade
<x-dga::divider>License applications</x-dga::divider>
```

[Explore variants and states](variants.md#divider)

> **Accessibility check** · Read License applications as the separator name. Omit names for decorative lines.

<details>
<summary>API and defaults</summary>

[`DgaDivider`](../src/Components/DgaDivider.php) · [`x-dga::divider`](../resources/views/components/divider.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `orientation()`, `tone()`, `decorative()`, `labelPosition()`, `label()`, `variant()`

**Blade defaults by value**

- `'horizontal'` → `orientation`
- `'solid'` → `variant`
- `'neutral'` → `tone`
- `'center'` → `labelPosition`
- `false` → `decorative`
- `null` → `label`

</details>

<details>
<summary>Arabic example</summary>

**فاصل**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#divider) · [English](components.en.md#divider) · [Arabic](components.ar.md#divider)

<a id="list"></a>

## List

Use `ordered` for a sequence and `unordered` for a collection. Include the meaning of any icon in the item text.

**Filament**

```php
use FilamentDga\Components\DgaList;

DgaList::make('example')
    ->dga(['items' => ['New request', 'Under review', 'Approved']]);
```

**Blade** · `items`

```blade
<x-dga::list :items="['New request', 'Under review', 'Approved']" />
```

[Explore variants and states](variants.md#list)

> **Accessibility check** · Navigate the list of three request states and verify item boundaries.

<details>
<summary>API and defaults</summary>

[`DgaList`](../src/Components/DgaList.php) · [`x-dga::list`](../resources/views/components/list.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `tone()`, `variant()`, `items()`

**Blade defaults by value**

- `[]` → `items`
- `'unordered'` → `variant`
- `'neutral'` → `tone`
- `null` → `icon`
- `1` → `level`

</details>

<details>
<summary>Arabic example</summary>

**قائمة**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#list) · [English](components.en.md#list) · [Arabic](components.ar.md#list)

<a id="metric"></a>

## Metric

Show a value and its change. Use `trend` for direction and `changeLabel` for the comparison period.

**Filament**

```php
use FilamentDga\Components\DgaMetric;

DgaMetric::make('example')
    ->dga([
        'label' => 'License applications',
        'value' => '1,280',
        'change' => '12%',
        'trend' => 'up',
    ]);
```

**Blade** · `value`, `trend`, `data`

```blade
<x-dga::metric
    label="License applications"
    value="1,280"
    change="12%"
    trend="up"
/>
```

[Explore variants and states](variants.md#metric)

> **Accessibility check** · Read 1,280 and Increase 12%. Direction must remain clear without the arrow.

<details>
<summary>API and defaults</summary>

[`DgaMetric`](../src/Components/DgaMetric.php) · [`x-dga::metric`](../resources/views/components/metric.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `value()`, `change()`, `trend()`, `layout()`, `changeLabel()`, `footer()`, `data()`, `changeType()`, `icon()`, `label()`

**Blade defaults by value**

- `'large'` → `layout`
- `null` → `icon`, `label`, `action`, `value`, `change`, `trend`, `changeLabel`, `chart`, `markers`, `footer`
- `'01'` → `changeType`
- `[]` → `data`

</details>

<details>
<summary>Arabic example</summary>

**مؤشر أداء**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#metric) · [English](components.en.md#metric) · [Arabic](components.ar.md#metric)

<a id="quote"></a>

## Quote

Use the slot for quoted text and `author` for attribution. Include an accurate source reference.

**Filament**

```php
use FilamentDga\Components\DgaQuote;

DgaQuote::make('example')
    ->dga([
        'slot' => 'Renew a business license for small and medium enterprises',
        'author' => 'License applications',
    ]);
```

**Blade** · Slot and `author`

```blade
<x-dga::quote
    author="License applications"
>
    Renew a business license for small and medium enterprises
</x-dga::quote>
```

[Explore variants and states](variants.md#quote)

> **Accessibility check** · Read the quotation before the attribution. Include the source when available.

<details>
<summary>API and defaults</summary>

[`DgaQuote`](../src/Components/DgaQuote.php) · [`x-dga::quote`](../resources/views/components/quote.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `quoteTitle()`, `author()`, `authorTitle()`, `cite()`, `whiteBackground()`, `size()`

**Blade defaults by value**

- `'lg'` → `size`
- `true` → `whiteBackground`
- `null` → `quoteTitle`, `author`, `authorTitle`, `avatar`, `cite`

</details>

<details>
<summary>Arabic example</summary>

**اقتباس**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#quote) · [English](components.en.md#quote) · [Arabic](components.ar.md#quote)

<a id="saudi-riyal"></a>

## Saudi riyal

Pass a numeric amount and set `decimals` for display precision. Use `currencyLabel` for the accessible currency name.

**Filament**

```php
use FilamentDga\Components\DgaSaudiRiyal;

DgaSaudiRiyal::make('example')
    ->dga(['value' => 1250.5, 'decimals' => 2]);
```

**Blade** · `value` and `decimals`

```blade
<x-dga::saudi-riyal :value="1250.5" :decimals="2" />
```

[Explore variants and states](variants.md#saudi-riyal)

> **Accessibility check** · Read 1,250.50 with the Saudi Riyal currency name, including decimals in both directions.

<details>
<summary>API and defaults</summary>

[`DgaSaudiRiyal`](../src/Components/DgaSaudiRiyal.php) · [`x-dga::saudi-riyal`](../resources/views/components/saudi-riyal.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `value()`, `decimals()`, `numerals()`, `tone()`, `currencyLabel()`, `symbolOnly()`, `appearance()`, `locale()`, `size()`

**Blade defaults by value**

- `null` → `value`, `size`, `decimals`, `currencyLabel`, `locale`
- `'default'` → `tone`
- `'latn'` → `numerals`
- `false` → `symbolOnly`
- `'plain'` → `appearance`

</details>

<details>
<summary>Arabic example</summary>

**الريال السعودي**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#saudi-riyal) · [English](components.en.md#saudi-riyal) · [Arabic](components.ar.md#saudi-riyal)

<a id="status-tag"></a>

## Status tag

Pair a short status with an appropriate tone. Keep the status word meaningful without surrounding text.

**Filament**

```php
use FilamentDga\Components\DgaStatusTag;

DgaStatusTag::make('example')
    ->dga(['tone' => 'success', 'slot' => 'Approved']);
```

**Blade** · Tone and slot

```blade
<x-dga::status-tag tone="success">Approved</x-dga::status-tag>
```

[Explore variants and states](variants.md#status-tag)

> **Accessibility check** · Read Approved without depending on the green background.

<details>
<summary>API and defaults</summary>

[`DgaStatusTag`](../src/Components/DgaStatusTag.php) · [`x-dga::status-tag`](../resources/views/components/status-tag.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `tone()`, `status()`, `success()`, `label()`, `size()`

**Blade defaults by value**

- `'neutral'` → `tone`
- `'subtle'` → `status`
- `'md'` → `size`
- `null` → `label`

</details>

<details>
<summary>Arabic example</summary>

**وسم الحالة**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#status-tag) · [English](components.en.md#status-tag) · [Arabic](components.ar.md#status-tag)

<a id="structured-list"></a>

## Structured list

Present consistent rows under named columns. Use `compact` to reduce spacing and provide an empty message.

**Filament**

```php
use FilamentDga\Components\DgaStructuredList;

DgaStructuredList::make('example')
    ->dga([
        'caption' => 'License applications',
        'columns' => [
            'id' => ['label' => '#', 'sortable' => true],
            'city' => 'City',
            'status' => 'Status',
        ],
        'rows' => [
            ['id' => 2048, 'city' => 'Riyadh', 'status' => 'Under review'],
            ['id' => 1024, 'city' => 'Jeddah', 'status' => 'Approved'],
        ],
        'selectable' => true,
    ]);
```

**Blade** · `rows` and `columns`

```blade
<x-dga::structured-list
    caption="License applications"
    :columns="[
        'id' => ['label' => '#', 'sortable' => true],
        'city' => 'City',
        'status' => 'Status',
    ]"
    :rows="[
        ['id' => 2048, 'city' => 'Riyadh', 'status' => 'Under review'],
        ['id' => 1024, 'city' => 'Jeddah', 'status' => 'Approved'],
    ]"
    selectable
/>
```

[Explore variants and states](variants.md#structured-list)

> **Accessibility check** · Inspect the caption, row values and column associations for License applications.

<details>
<summary>API and defaults</summary>

[`DgaStructuredList`](../src/Components/DgaStructuredList.php) · [`x-dga::structured-list`](../resources/views/components/structured-list.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `compact()`, `rowDivider()`, `colDivider()`, `tableColumns()`, `rows()`, `caption()`, `contained()`, `selectable()`, `selected()`, `emptyMessage()`

**Blade defaults by value**

- `[]` → `columns`, `rows`, `selected`
- `null` → `caption`, `footer`, `emptyMessage`
- `false` → `selectable`, `compact`, `contained`
- `true` → `rowDivider`, `colDivider`

</details>

<details>
<summary>Arabic example</summary>

**قائمة منظمة**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#structured-list) · [English](components.en.md#structured-list) · [Arabic](components.ar.md#structured-list)

<a id="table"></a>

## Table

Map `columns` to row keys. Use `tableColumns()` for data columns in PHP and `columns()` for the schema layout.

**Filament**

```php
use FilamentDga\Components\DgaTable;

DgaTable::make('example')
    ->dga([
        'caption' => 'License applications',
        'columns' => [
            'id' => ['label' => '#', 'sortable' => true],
            'city' => 'City',
            'status' => 'Status',
        ],
        'rows' => [
            ['id' => 2048, 'city' => 'Riyadh', 'status' => 'Under review'],
            ['id' => 1024, 'city' => 'Jeddah', 'status' => 'Approved'],
        ],
        'selectable' => true,
    ]);
```

**Blade** · `dga-sort`, `dga-select`

```blade
<x-dga::table
    caption="License applications"
    :columns="[
        'id' => ['label' => '#', 'sortable' => true],
        'city' => 'City',
        'status' => 'Status',
    ]"
    :rows="[
        ['id' => 2048, 'city' => 'Riyadh', 'status' => 'Under review'],
        ['id' => 1024, 'city' => 'Jeddah', 'status' => 'Approved'],
    ]"
    selectable
/>
```

[Explore variants and states](variants.md#table)

> **Accessibility check** · Navigate License applications by column. Test sort direction and selection using the keyboard.

<details>
<summary>API and defaults</summary>

[`DgaTable`](../src/Components/DgaTable.php) · [`x-dga::table`](../resources/views/components/table.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `tableColumns()`, `rows()`, `caption()`, `striped()`, `contained()`, `stickyHeader()`, `selectable()`, `selected()`, `maxHeight()`, `emptyMessage()`, `size()`

**Blade defaults by value**

- `[]` → `columns`, `rows`, `selected`
- `null` → `caption`, `maxHeight`, `footer`, `emptyMessage`
- `'md'` → `size`
- `false` → `striped`, `contained`, `stickyHeader`, `selectable`, `structured`, `compact`
- `true` → `rowDivider`, `colDivider`

</details>

<details>
<summary>Arabic example</summary>

**جدول**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#table) · [English](components.en.md#table) · [Arabic](components.ar.md#table)

<a id="tag"></a>

## Tag

Label an item with a category or selection. Enable dismissal only when removal has a clear effect.

**Filament**

```php
use FilamentDga\Components\DgaTag;

DgaTag::make('example')
    ->dga(['label' => 'Under review']);
```

**Blade** · Optional `dga-dismiss`

```blade
<x-dga::tag label="Under review" />
```

[Explore variants and states](variants.md#tag)

> **Accessibility check** · Read Under review. For a dismissible tag, name the close button for the specific tag.

<details>
<summary>API and defaults</summary>

[`DgaTag`](../src/Components/DgaTag.php) · [`x-dga::tag`](../resources/views/components/tag.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `success()`, `shape()`, `outlined()`, `dismissible()`, `color()`, `startIcon()`, `endIcon()`, `label()`, `variant()`, `size()`

**Blade defaults by value**

- `null` → `variant`, `closeLabel`, `startIcon`, `endIcon`, `label`
- `'default'` → `color`
- `'md'` → `size`
- `'pill'` → `shape`
- `false` → `iconOnly`, `outlined`, `dismissible`
- `true` → `open`

</details>

<details>
<summary>Arabic example</summary>

**وسم**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#tag) · [English](components.en.md#tag) · [Arabic](components.ar.md#tag)

<a id="timeline"></a>

## Timeline

Order events by time. Supply `time` for display and `dateTime` for the machine-readable value.

**Filament**

```php
use FilamentDga\Components\DgaTimeline;

DgaTimeline::make('example')
    ->dga([
        'items' => [
            [
                'label' => 'New request',
                'time' => '09:15',
                'status' => 'success',
            ],
            [
                'label' => 'Review request',
                'time' => '10:00',
                'status' => 'info',
            ],
        ],
    ]);
```

**Blade** · `items`, optional `statusLabel`

```blade
<x-dga::timeline
    :items="[
        [
            'label' => 'New request',
            'time' => '09:15',
            'status' => 'success',
        ],
        [
            'label' => 'Review request',
            'time' => '10:00',
            'status' => 'info',
        ],
    ]"
/>
```

[Explore variants and states](variants.md#timeline)

> **Accessibility check** · Read each time with its event and status, including success at 09:15.

<details>
<summary>API and defaults</summary>

[`DgaTimeline`](../src/Components/DgaTimeline.php) · [`x-dga::timeline`](../resources/views/components/timeline.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `orientation()`, `size()`, `items()`

**Blade defaults by value**

- `[]` → `items`
- `'vertical'` → `orientation`
- `'md'` → `size`

</details>

<details>
<summary>Arabic example</summary>

**مخطط زمني**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#timeline) · [English](components.en.md#timeline) · [Arabic](components.ar.md#timeline)

<a id="charts"></a>

## Charts

Choose bar, line or pie with `type`. Supply labeled `data` points or use `series` and `categories` for comparisons.

**Filament**

```php
use FilamentDga\Components\DgaCharts;

DgaCharts::make('example')
    ->dga([
        'title' => 'License applications',
        'data' => [
            ['label' => 'New request', 'value' => 12],
            ['label' => 'Under review', 'value' => 8],
            ['label' => 'Approved', 'value' => 18],
        ],
    ]);
```

**Blade** · `data` or `series`

```blade
<x-dga::charts
    title="License applications"
    :data="[
        ['label' => 'New request', 'value' => 12],
        ['label' => 'Under review', 'value' => 8],
        ['label' => 'Approved', 'value' => 18],
    ]"
/>
```

[Explore variants and states](variants.md#charts)

> **Accessibility check** · Reach the License applications data table and compare 12, 8 and 18 with the plotted values.

<details>
<summary>API and defaults</summary>

[`DgaCharts`](../src/Components/DgaCharts.php) · [`x-dga::charts`](../resources/views/components/charts.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `data()`, `chartType()`, `palette()`, `title()`, `legend()`, `stacked()`, `series()`, `categories()`, `donut()`, `area()`, `yMax()`, `width()`, `height()`, `xAxisLabel()`, `yAxisLabel()`, `size()`

**Blade defaults by value**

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

<details>
<summary>Arabic example</summary>

**مخططات**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#charts) · [English](components.en.md#charts) · [Arabic](components.ar.md#charts)

<a id="footer"></a>

## Footer

Group destination links under descriptive headings and add the service caption beneath them.

**Filament**

```php
use FilamentDga\Components\DgaFooter;

DgaFooter::make('example')
    ->dga([
        'items' => [
            [
                'label' => 'License applications',
                'items' => [
                    [
                        'label' => 'License applications',
                        'href' => '#records',
                        'active' => true,
                    ],
                    ['label' => 'New request', 'href' => '#create'],
                ],
            ],
        ],
        'caption' => 'Renew a business license for small and medium enterprises',
    ]);
```

**Blade** · Grouped links

```blade
<x-dga::footer
    :items="[
        [
            'label' => 'License applications',
            'items' => [
                [
                    'label' => 'License applications',
                    'href' => '#records',
                    'active' => true,
                ],
                ['label' => 'New request', 'href' => '#create'],
            ],
        ],
    ]"
    caption="Renew a business license for small and medium enterprises"
/>
```

[Explore variants and states](variants.md#footer)

> **Accessibility check** · Navigate to Footer links and follow the links under License applications.

<details>
<summary>API and defaults</summary>

[`DgaFooter`](../src/Components/DgaFooter.php) · [`x-dga::footer`](../resources/views/components/footer.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `caption()`, `background()`, `items()`

**Blade defaults by value**

- `[]` → `items`
- `'default'` → `background`
- `null` → `caption`, `logos`, `meta`, `legal`, `icons`

</details>

<details>
<summary>Arabic example</summary>

**التذييل**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#footer) · [English](components.en.md#footer) · [Arabic](components.ar.md#footer)

<a id="header"></a>

## Header

Provide a brand link and primary navigation. Mark the active item and keep mobile destinations consistent.

**Filament**

```php
use FilamentDga\Components\DgaHeader;

DgaHeader::make('example')
    ->dga([
        'items' => [
            [
                'label' => 'License applications',
                'href' => '#records',
                'active' => true,
            ],
            ['label' => 'New request', 'href' => '#create'],
        ],
        'title' => 'License applications',
    ]);
```

**Blade** · Links and mobile menu

```blade
<x-dga::header
    :items="[
        [
            'label' => 'License applications',
            'href' => '#records',
            'active' => true,
        ],
        ['label' => 'New request', 'href' => '#create'],
    ]"
    title="License applications"
/>
```

[Explore variants and states](variants.md#header)

> **Accessibility check** · Locate Main navigation and the current item. Repeat with the compact menu at narrow widths.

<details>
<summary>API and defaults</summary>

[`DgaHeader`](../src/Components/DgaHeader.php) · [`x-dga::header`](../resources/views/components/header.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `title()`, `fullWidth()`, `brand()`, `href()`, `background()`, `label()`, `items()`

**Blade defaults by value**

- `[]` → `items`
- `false` → `fullWidth`
- `null` → `brand`, `title`, `actions`, `label`
- `'/'` → `href`
- `'default'` → `background`

</details>

<details>
<summary>Arabic example</summary>

**الترويسة**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#header) · [English](components.en.md#header) · [Arabic](components.ar.md#header)

<a id="logo-placeholder"></a>

## Logo placeholder

Reserve the brand area while prototyping. Set `label` to the name users should encounter.

**Filament**

```php
use FilamentDga\Components\DgaLogoPlaceholder;

DgaLogoPlaceholder::make('example')
    ->dga(['label' => 'License applications']);
```

**Blade** · `label`

```blade
<x-dga::logo-placeholder label="License applications" />
```

[Explore variants and states](variants.md#logo-placeholder)

> **Accessibility check** · Confirm the temporary brand label. Replace it with an authorized logo and suitable alternative.

<details>
<summary>API and defaults</summary>

[`DgaLogoPlaceholder`](../src/Components/DgaLogoPlaceholder.php) · [`x-dga::logo-placeholder`](../resources/views/components/logo-placeholder.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `layout()`, `mark()`, `label()`, `size()`

**Blade defaults by value**

- `'sm'` → `size`
- `'side'` → `layout`
- `null` → `label`, `mark`

</details>

<details>
<summary>Arabic example</summary>

**موضع الشعار**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#logo-placeholder) · [English](components.en.md#logo-placeholder) · [Arabic](components.ar.md#logo-placeholder)

<a id="second-nav-header"></a>

## Secondary navigation

Offer a second level of navigation within the active service section. Preserve a distinct landmark name.

**Filament**

```php
use FilamentDga\Components\DgaSecondNavHeader;

DgaSecondNavHeader::make('example')
    ->dga([
        'items' => [
            [
                'label' => 'License applications',
                'href' => '#records',
                'active' => true,
            ],
            ['label' => 'New request', 'href' => '#create'],
        ],
    ]);
```

**Blade** · `items`

```blade
<x-dga::second-nav-header
    :items="[
        [
            'label' => 'License applications',
            'href' => '#records',
            'active' => true,
        ],
        ['label' => 'New request', 'href' => '#create'],
    ]"
/>
```

[Explore variants and states](variants.md#second-nav-header)

> **Accessibility check** · Find Secondary navigation separately from the main header and check its links.

<details>
<summary>API and defaults</summary>

[`DgaSecondNavHeader`](../src/Components/DgaSecondNavHeader.php) · [`x-dga::second-nav-header`](../resources/views/components/second-nav-header.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `fullWidth()`, `background()`, `divider()`, `items()`

**Blade defaults by value**

- `[]` → `items`
- `null` → `actions`
- `false` → `fullWidth`
- `true` → `divider`
- `'default'` → `background`

</details>

<details>
<summary>Arabic example</summary>

**شريط التنقل الثانوي**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#second-nav-header) · [English](components.en.md#second-nav-header) · [Arabic](components.ar.md#second-nav-header)

<a id="sidebar"></a>

## Sidebar

Organize section links and actions alongside the content. Set `mobileBreakpoint` to fit the surrounding layout.

**Filament**

```php
use FilamentDga\Components\DgaSidebar;

DgaSidebar::make('example')
    ->dga([
        'items' => [
            [
                'label' => 'License applications',
                'href' => '#records',
                'active' => true,
            ],
            ['label' => 'New request', 'href' => '#create'],
        ],
        'title' => 'License applications',
    ]);
```

**Blade** · `items` and `open`

```blade
<x-dga::sidebar
    :items="[
        [
            'label' => 'License applications',
            'href' => '#records',
            'active' => true,
        ],
        ['label' => 'New request', 'href' => '#create'],
    ]"
    title="License applications"
/>
```

[Explore variants and states](variants.md#sidebar)

> **Accessibility check** · Locate the License applications navigation and verify its selected destination in the compact view.

<details>
<summary>API and defaults</summary>

[`DgaSidebar`](../src/Components/DgaSidebar.php) · [`x-dga::sidebar`](../resources/views/components/sidebar.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `title()`, `side()`, `collapsible()`, `footer()`, `open()`, `mobileBreakpoint()`, `variant()`, `size()`, `items()`

**Blade defaults by value**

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

<details>
<summary>Arabic example</summary>

**شريط جانبي**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#sidebar) · [English](components.en.md#sidebar) · [Arabic](components.ar.md#sidebar)

<a id="dga-provider"></a>

## DGA provider

Scope language, direction, theme and palette to a subtree. Set the Laravel locale separately for translated messages.

**Filament**

```php
use FilamentDga\Components\DgaProvider;

DgaProvider::make('example')
    ->dga([
        'dir' => 'ltr',
        'locale' => 'en',
        'slot' => 'Renew a business license for small and medium enterprises',
    ]);
```

**Blade** · `locale`, `dir`, `mode`

```blade
<x-dga::dga-provider
    dir="ltr"
    locale="en"
>
    Renew a business license for small and medium enterprises
</x-dga::dga-provider>
```

[Explore variants and states](variants.md#dga-provider)

> **Accessibility check** · Check that the license description inherits the chosen language, direction and theme.

<details>
<summary>API and defaults</summary>

[`DgaProvider`](../src/Components/DgaProvider.php) · [`x-dga::dga-provider`](../resources/views/components/dga-provider.blade.php)

**Filament base** · `Filament\Schemas\Components\Component`

**PHP methods**

`make()`, `dga()`, `dir()`, `locale()`, `mode()`, `theme()`

**Blade defaults by value**

- `null` → `dir`, `locale`, `mode`, `theme`
- `'div'` → `as`

</details>

<details>
<summary>Arabic example</summary>

**المزود**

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

</details>

[Back to index](#index) · [Properties](component-inventory.md#dga-provider) · [English](components.en.md#dga-provider) · [Arabic](components.ar.md#dga-provider)
