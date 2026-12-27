<div dir="rtl" lang="ar">

# أنماط المكوّنات وحالاتها

[التوثيق](README.ar.md) · [دليل المكوّنات](components.ar.md) · [English](variants.md)

اختر نمطًا لفتح مثال تفاعلي بالعربية ونسخ شيفرة Filament أو Blade. جرّب [التبويبات الرأسية](https://jodeveloper.github.io/filament-dga-components/#ar/tabs/vertical)، ثم بدّل لغة المثال والشيفرة فقط من **EN / عربي** في المعاينة التفاعلية. اختر **RTL / LTR** لضبط اتجاه الكتابة بشكل مستقل. يحتفظ الرابط بالإعدادين، ويعيد زر الضبط المثال الافتراضي ولغة الصفحة.

توضّح الجداول ما يتغيّر في كل مثال. للخصائص التي تحتوي على قوائم أو نصوص طويلة، يظهر اسم الخاصية فقط. افتح المثال للاطّلاع على القيم كاملة. تستخدم المعاينة Blade، وقد تختلف عناصر Filament الأصلية في الشكل وطريقة التفاعل. تتطلّب إجراءات الخادم تشغيل [المعرض المحلي](../CONTRIBUTING.ar.md#offline-demo).

**مشروع مجتمعي غير رسمي ومستقل عن هيئة الحكومة الرقمية السعودية.**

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

<a id="checkbox"></a>

## مربع اختيار

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/checkbox) · [طريقة الاستخدام](components.ar.md#checkbox) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/checkbox) | `size = 'md'` · `variant = 'primary'` |
| [محايد](https://jodeveloper.github.io/filament-dga-components/#ar/checkbox/neutral) | `variant = 'neutral'` |
| [صغير](https://jodeveloper.github.io/filament-dga-components/#ar/checkbox/small) | `size = 'sm'` |
| [صغير جدًا](https://jodeveloper.github.io/filament-dga-components/#ar/checkbox/extra-small) | `size = 'xs'` |
| [محدد](https://jodeveloper.github.io/filament-dga-components/#ar/checkbox/checked) | `checked = true` |
| [غير محدد بالكامل](https://jodeveloper.github.io/filament-dga-components/#ar/checkbox/indeterminate) | `indeterminate = true` |
| [معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/checkbox/disabled) | `disabled = true` · `checked = true` |
| [للقراءة فقط](https://jodeveloper.github.io/filament-dga-components/#ar/checkbox/readonly) | `readOnly = true` · `checked = true` |
| [خطأ](https://jodeveloper.github.io/filament-dga-components/#ar/checkbox/error) | `error = true` · `errorMessage = 'يحتاج هذا الحقل إلى المراجعة.'` |
| [مطلوب](https://jodeveloper.github.io/filament-dga-components/#ar/checkbox/required) | `required = true` |
| [نص مساعد](https://jodeveloper.github.io/filament-dga-components/#ar/checkbox/helper) | `helperText` |

<a id="chip"></a>

## شريحة

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/chip) · [طريقة الاستخدام](components.ar.md#chip) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/chip) | `variant = 'primary'` · `size = 'md'` · `type = 'button'` |
| [محايد](https://jodeveloper.github.io/filament-dga-components/#ar/chip/neutral) | `variant = 'neutral'` |
| [صغير](https://jodeveloper.github.io/filament-dga-components/#ar/chip/small) | `size = 'sm'` |
| [كبير](https://jodeveloper.github.io/filament-dga-components/#ar/chip/large) | `size = 'lg'` |
| [مستدير](https://jodeveloper.github.io/filament-dga-components/#ar/chip/rounded) | `rounded = true` |
| [فوق اللون](https://jodeveloper.github.io/filament-dga-components/#ar/chip/on-color) | `onColor = true` |
| [محدد](https://jodeveloper.github.io/filament-dga-components/#ar/chip/selected) | `selected = true` |
| [محدد ومستدير](https://jodeveloper.github.io/filament-dga-components/#ar/chip/selected-rounded) | `selected = true` · `rounded = true` |
| [معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/chip/disabled) | `disabled = true` |

<a id="date-picker"></a>

## منتقي التاريخ

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/date-picker) · [طريقة الاستخدام](components.ar.md#date-picker) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/date-picker) | `size = 'lg'` · `variant = 'default'` |
| [متوسط](https://jodeveloper.github.io/filament-dga-components/#ar/date-picker/medium) | `size = 'md'` |
| [ممتلئ فاتح](https://jodeveloper.github.io/filament-dga-components/#ar/date-picker/filled-lighter) | `variant = 'filled-lighter'` |
| [ممتلئ داكن](https://jodeveloper.github.io/filament-dga-components/#ar/date-picker/filled-darker) | `variant = 'filled-darker'` |
| [التقويم الهجري](https://jodeveloper.github.io/filament-dga-components/#ar/date-picker/hijri) | `defaultCalendar = 'hijri'` |
| [تقويم ثانوي](https://jodeveloper.github.io/filament-dga-components/#ar/date-picker/secondary-calendar) | `showSecondaryCalendar = true` |
| [ميلادي ثابت](https://jodeveloper.github.io/filament-dga-components/#ar/date-picker/fixed-gregorian) | `calendar = 'gregorian'` · `showCalendarToggle = false` |
| [تسميات تقويم مخصصة](https://jodeveloper.github.io/filament-dga-components/#ar/date-picker/custom-calendar-labels) | `calendarLabels` |
| [نطاق تواريخ](https://jodeveloper.github.io/filament-dga-components/#ar/date-picker/bounded) | `value = '2026-06-15'` · `minValue = '2026-01-01'` · `maxValue = '2026-12-31'` |
| [معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/date-picker/disabled) | `disabled = true` |
| [للقراءة فقط](https://jodeveloper.github.io/filament-dga-components/#ar/date-picker/readonly) | `readOnly = true` · `value = '2026-06-15'` |
| [خطأ](https://jodeveloper.github.io/filament-dga-components/#ar/date-picker/error) | `error = true` · `errorMessage = 'يحتاج هذا الحقل إلى المراجعة.'` |
| [مطلوب](https://jodeveloper.github.io/filament-dga-components/#ar/date-picker/required) | `required = true` |

<a id="date-range-picker"></a>

## منتقي نطاق التاريخ

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/date-range-picker) · [طريقة الاستخدام](components.ar.md#date-range-picker) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/date-range-picker) | `size = 'lg'` · `variant = 'default'` |
| [متوسط](https://jodeveloper.github.io/filament-dga-components/#ar/date-range-picker/medium) | `size = 'md'` |
| [ممتلئ فاتح](https://jodeveloper.github.io/filament-dga-components/#ar/date-range-picker/filled-lighter) | `variant = 'filled-lighter'` |
| [ممتلئ داكن](https://jodeveloper.github.io/filament-dga-components/#ar/date-range-picker/filled-darker) | `variant = 'filled-darker'` |
| [التقويم الهجري](https://jodeveloper.github.io/filament-dga-components/#ar/date-range-picker/hijri) | `defaultCalendar = 'hijri'` |
| [تقويم ثانوي](https://jodeveloper.github.io/filament-dga-components/#ar/date-range-picker/secondary-calendar) | `showSecondaryCalendar = true` |
| [ميلادي ثابت](https://jodeveloper.github.io/filament-dga-components/#ar/date-range-picker/fixed-gregorian) | `calendar = 'gregorian'` · `showCalendarToggle = false` |
| [تسميات تقويم مخصصة](https://jodeveloper.github.io/filament-dga-components/#ar/date-range-picker/custom-calendar-labels) | `calendarLabels` |
| [نطاق تواريخ](https://jodeveloper.github.io/filament-dga-components/#ar/date-range-picker/bounded) | `value` · `minValue = '2026-01-01'` · `maxValue = '2026-12-31'` |
| [معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/date-range-picker/disabled) | `disabled = true` |
| [للقراءة فقط](https://jodeveloper.github.io/filament-dga-components/#ar/date-range-picker/readonly) | `readOnly = true` · `value` |
| [خطأ](https://jodeveloper.github.io/filament-dga-components/#ar/date-range-picker/error) | `error = true` · `errorMessage = 'يحتاج هذا الحقل إلى المراجعة.'` |
| [مطلوب](https://jodeveloper.github.io/filament-dga-components/#ar/date-range-picker/required) | `required = true` |

<a id="dropdown"></a>

## قائمة منسدلة

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/dropdown) · [طريقة الاستخدام](components.ar.md#dropdown) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/dropdown) | `size = 'lg'` · `variant = 'default'` |
| [متوسط](https://jodeveloper.github.io/filament-dga-components/#ar/dropdown/medium) | `size = 'md'` |
| [ممتلئ فاتح](https://jodeveloper.github.io/filament-dga-components/#ar/dropdown/filled-lighter) | `variant = 'filled-lighter'` |
| [ممتلئ داكن](https://jodeveloper.github.io/filament-dga-components/#ar/dropdown/filled-darker) | `variant = 'filled-darker'` |
| [قابل للبحث](https://jodeveloper.github.io/filament-dga-components/#ar/dropdown/searchable) | `searchable = true` · `searchPlaceholder = 'ابحث عن المدن'` |
| [اختيار متعدد](https://jodeveloper.github.io/filament-dga-components/#ar/dropdown/multiple) | `multiple = true` · `value` |
| [خيار معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/dropdown/disabled-option) | `options` |
| [نتائج فارغة](https://jodeveloper.github.io/filament-dga-components/#ar/dropdown/empty-results) | `searchable = true` · `options` · `emptyMessage = 'لم تُعثر على مدن.'` |
| [معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/dropdown/disabled) | `disabled = true` |
| [للقراءة فقط](https://jodeveloper.github.io/filament-dga-components/#ar/dropdown/readonly) | `readOnly = true` · `value = 'riyadh'` |
| [خطأ](https://jodeveloper.github.io/filament-dga-components/#ar/dropdown/error) | `error = true` · `errorMessage = 'يحتاج هذا الحقل إلى المراجعة.'` |
| [اختياري](https://jodeveloper.github.io/filament-dga-components/#ar/dropdown/optional) | `required = false` |

<a id="field"></a>

## مجموعة الحقل

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/field) · [طريقة الاستخدام](components.ar.md#field) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [نص إرشادي](https://jodeveloper.github.io/filament-dga-components/#ar/field/helper-message) | `DgaFieldMessage` · `message = 'اكتب اسمك كما يظهر في الهوية.'` |
| [رسالة خطأ](https://jodeveloper.github.io/filament-dga-components/#ar/field/error-message) | `DgaFieldMessage` · `variant = 'error'` · `message = 'يحتاج هذا الحقل إلى المراجعة.'` · `icon = '!'` |
| [اختياري](https://jodeveloper.github.io/filament-dga-components/#ar/field/optional) | `required = false` |
| [نص مساعد](https://jodeveloper.github.io/filament-dga-components/#ar/field/helper) | `helperText` |
| [خطأ](https://jodeveloper.github.io/filament-dga-components/#ar/field/error) | `error = true` · `errorMessage = 'يحتاج هذا الحقل إلى المراجعة.'` |
| [خطأ بلا رسالة](https://jodeveloper.github.io/filament-dga-components/#ar/field/error-without-message) | `error = true` · احذف `errorMessage` |

<a id="file-upload"></a>

## رفع الملفات

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/file-upload) · [طريقة الاستخدام](components.ar.md#file-upload) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/file-upload) | `variant = 'dropzone'` |
| [رفع بزر](https://jodeveloper.github.io/filament-dga-components/#ar/file-upload/button) | `variant = 'button'` |
| [ملف واحد](https://jodeveloper.github.io/filament-dga-components/#ar/file-upload/single-file) | `multiple = false` |
| [ملفات PDF فقط](https://jodeveloper.github.io/filament-dga-components/#ar/file-upload/pdf-only) | `accept = 'application/pdf'` |
| [صور فقط](https://jodeveloper.github.io/filament-dga-components/#ar/file-upload/image-types) | `accept = 'image/*'` · `multiple = true` |
| [حد الحجم](https://jodeveloper.github.io/filament-dga-components/#ar/file-upload/size-limit) | `maxSize = 2097152` |
| [حد عدد الملفات](https://jodeveloper.github.io/filament-dga-components/#ar/file-upload/file-limit) | `maxFiles = 3` |
| [جارٍ الرفع](https://jodeveloper.github.io/filament-dga-components/#ar/file-upload/uploading) | `files` |
| [تم الرفع بنجاح](https://jodeveloper.github.io/filament-dga-components/#ar/file-upload/uploaded-success) | `files` |
| [خطأ في الرفع](https://jodeveloper.github.io/filament-dga-components/#ar/file-upload/uploaded-error) | `files` |
| [معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/file-upload/disabled) | `disabled = true` |
| [خطأ](https://jodeveloper.github.io/filament-dga-components/#ar/file-upload/error) | `error = true` · `errorMessage = 'يحتاج هذا الحقل إلى المراجعة.'` |
| [مطلوب](https://jodeveloper.github.io/filament-dga-components/#ar/file-upload/required) | `required = true` |

<a id="input-otp"></a>

## رمز تحقق

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/input-otp) · [طريقة الاستخدام](components.ar.md#input-otp) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/input-otp) | `size = 'md'` |
| [صغير](https://jodeveloper.github.io/filament-dga-components/#ar/input-otp/small) | `size = 'sm'` |
| [كبير](https://jodeveloper.github.io/filament-dga-components/#ar/input-otp/large) | `size = 'lg'` |
| [رمز من أربعة أرقام](https://jodeveloper.github.io/filament-dga-components/#ar/input-otp/short-code) | `length = 4` |
| [رمز مقسّم](https://jodeveloper.github.io/filament-dga-components/#ar/input-otp/grouped) | `length = 6` · `groupSizes` · `separator = '-'` |
| [مخفي](https://jodeveloper.github.io/filament-dga-components/#ar/input-otp/masked) | `mask = true` |
| [أحرف وأرقام](https://jodeveloper.github.io/filament-dga-components/#ar/input-otp/alphanumeric) | `pattern = '[A-Za-z0-9]*'` · `defaultValue = 'A7K2'` |
| [معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/input-otp/disabled) | `disabled = true` |
| [للقراءة فقط](https://jodeveloper.github.io/filament-dga-components/#ar/input-otp/readonly) | `readOnly = true` · `defaultValue = '123456'` |
| [خطأ](https://jodeveloper.github.io/filament-dga-components/#ar/input-otp/error) | `error = true` · `errorMessage = 'يحتاج هذا الحقل إلى المراجعة.'` |
| [مطلوب](https://jodeveloper.github.io/filament-dga-components/#ar/input-otp/required) | `required = true` |

<a id="number-input"></a>

## حقل رقمي

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/number-input) · [طريقة الاستخدام](components.ar.md#number-input) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/number-input) | `size = 'lg'` · `variant = 'default'` |
| [متوسط](https://jodeveloper.github.io/filament-dga-components/#ar/number-input/medium) | `size = 'md'` |
| [ممتلئ فاتح](https://jodeveloper.github.io/filament-dga-components/#ar/number-input/filled-lighter) | `variant = 'filled-lighter'` |
| [ممتلئ داكن](https://jodeveloper.github.io/filament-dga-components/#ar/number-input/filled-darker) | `variant = 'filled-darker'` |
| [أزرار زيادة خافتة](https://jodeveloper.github.io/filament-dga-components/#ar/number-input/subtle-steppers) | `stepperVariant = 'subtle'` |
| [عناصر تحكم مخفية](https://jodeveloper.github.io/filament-dga-components/#ar/number-input/hide-controls) | `hideControls = true` |
| [قيمة ضمن نطاق](https://jodeveloper.github.io/filament-dga-components/#ar/number-input/bounded) | `min = 1` · `max = 10` · `value = 4` |
| [خطوة عشرية](https://jodeveloper.github.io/filament-dga-components/#ar/number-input/decimal-step) | `min = 0` · `max = 10` · `step = 0.5` · `value = 2.5` |
| [معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/number-input/disabled) | `disabled = true` · `value = 3` |
| [للقراءة فقط](https://jodeveloper.github.io/filament-dga-components/#ar/number-input/readonly) | `readOnly = true` · `value = 3` |
| [خطأ](https://jodeveloper.github.io/filament-dga-components/#ar/number-input/error) | `error = true` · `errorMessage = 'يحتاج هذا الحقل إلى المراجعة.'` |
| [مطلوب](https://jodeveloper.github.io/filament-dga-components/#ar/number-input/required) | `required = true` |

<a id="radio"></a>

## زر اختيار

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/radio) · [طريقة الاستخدام](components.ar.md#radio) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/radio) | `variant = 'primary'` · `orientation = 'vertical'` |
| [أفقي](https://jodeveloper.github.io/filament-dga-components/#ar/radio/horizontal) | `orientation = 'horizontal'` |
| [محايد](https://jodeveloper.github.io/filament-dga-components/#ar/radio/neutral) | `variant = 'neutral'` |
| [محدد](https://jodeveloper.github.io/filament-dga-components/#ar/radio/selected) | `value = 'riyadh'` · `defaultValue = 'riyadh'` · `checked = true` |
| [خيار معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/radio/disabled-option) | `options` |
| [معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/radio/disabled) | `disabled = true` |
| [للقراءة فقط](https://jodeveloper.github.io/filament-dga-components/#ar/radio/readonly) | `readOnly = true` · `value = 'riyadh'` |
| [خطأ](https://jodeveloper.github.io/filament-dga-components/#ar/radio/error) | `error = true` · `errorMessage = 'يحتاج هذا الحقل إلى المراجعة.'` |
| [اختياري](https://jodeveloper.github.io/filament-dga-components/#ar/radio/optional) | `required = false` |

<a id="rating"></a>

## تقييم

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/rating) · [طريقة الاستخدام](components.ar.md#rating) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/rating) | `size = 'md'` · `tone = 'default'` |
| [صغير](https://jodeveloper.github.io/filament-dga-components/#ar/rating/small) | `size = 'sm'` |
| [كبير](https://jodeveloper.github.io/filament-dga-components/#ar/rating/large) | `size = 'lg'` |
| [نجوم كاملة](https://jodeveloper.github.io/filament-dga-components/#ar/rating/whole-stars) | `allowHalf = false` · `value = 4` |
| [لون الهوية](https://jodeveloper.github.io/filament-dga-components/#ar/rating/brand-tone) | `tone = 'brand'` |
| [عشر نجوم](https://jodeveloper.github.io/filament-dga-components/#ar/rating/ten-stars) | `max = 10` · `value = 7` · `size = 'sm'` |
| [نص قيمة مخصص](https://jodeveloper.github.io/filament-dga-components/#ar/rating/custom-value-text) | `formatValueText = ':value من :max'` · `value = 4` |
| [معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/rating/disabled) | `disabled = true` · `value = 3` |
| [للقراءة فقط](https://jodeveloper.github.io/filament-dga-components/#ar/rating/readonly) | `readOnly = true` · `value = 4` |
| [خطأ](https://jodeveloper.github.io/filament-dga-components/#ar/rating/error) | `error = true` · `errorMessage = 'يحتاج هذا الحقل إلى المراجعة.'` |
| [مطلوب](https://jodeveloper.github.io/filament-dga-components/#ar/rating/required) | `required = true` |

<a id="search-box"></a>

## مربع بحث

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/search-box) · [طريقة الاستخدام](components.ar.md#search-box) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/search-box) | `size = 'lg'` · `variant = 'default'` |
| [متوسط](https://jodeveloper.github.io/filament-dga-components/#ar/search-box/medium) | `size = 'md'` |
| [ممتلئ فاتح](https://jodeveloper.github.io/filament-dga-components/#ar/search-box/filled-lighter) | `variant = 'filled-lighter'` |
| [ممتلئ داكن](https://jodeveloper.github.io/filament-dga-components/#ar/search-box/filled-darker) | `variant = 'filled-darker'` |
| [بقيمة](https://jodeveloper.github.io/filament-dga-components/#ar/search-box/with-value) | `value = 'تجديد الرخصة'` |
| [دون زر مسح](https://jodeveloper.github.io/filament-dga-components/#ar/search-box/without-clear) | `clearable = false` |
| [بحث صوتي](https://jodeveloper.github.io/filament-dga-components/#ar/search-box/voice-search) | `voiceSearch = true` |
| [مطلوب](https://jodeveloper.github.io/filament-dga-components/#ar/search-box/required) | `required = true` |
| [معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/search-box/disabled) | `disabled = true` |
| [للقراءة فقط](https://jodeveloper.github.io/filament-dga-components/#ar/search-box/readonly) | `readOnly = true` · `value = 'تجديد الرخصة'` |
| [خطأ](https://jodeveloper.github.io/filament-dga-components/#ar/search-box/error) | `error = true` · `errorMessage = 'يحتاج هذا الحقل إلى المراجعة.'` |

<a id="select"></a>

## قائمة اختيار

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/select) · [طريقة الاستخدام](components.ar.md#select) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/select) | `size = 'md'` · `variant = 'default'` |
| [صغير](https://jodeveloper.github.io/filament-dga-components/#ar/select/small) | `size = 'sm'` |
| [قابل للبحث](https://jodeveloper.github.io/filament-dga-components/#ar/select/searchable) | `searchable = true` · `searchPlaceholder = 'ابحث عن المدن'` |
| [اختيار متعدد](https://jodeveloper.github.io/filament-dga-components/#ar/select/multiple) | `multiple = true` · `value` |
| [محدد](https://jodeveloper.github.io/filament-dga-components/#ar/select/selected) | `value = 'riyadh'` |
| [خيار فارغ](https://jodeveloper.github.io/filament-dga-components/#ar/select/empty-option) | `emptyOption = 'كل المدن'` · `value = ''` |
| [خيار معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/select/disabled-option) | `options` |
| [معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/select/disabled) | `disabled = true` |
| [للقراءة فقط](https://jodeveloper.github.io/filament-dga-components/#ar/select/readonly) | `readOnly = true` · `value = 'riyadh'` |
| [خطأ](https://jodeveloper.github.io/filament-dga-components/#ar/select/error) | `error = true` · `errorMessage = 'يحتاج هذا الحقل إلى المراجعة.'` |
| [اختياري](https://jodeveloper.github.io/filament-dga-components/#ar/select/optional) | `required = false` |

<a id="slider"></a>

## شريط تمرير

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/slider) · [طريقة الاستخدام](components.ar.md#slider) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/slider) | `size = 'md'` · `thumbAlignment = 'edge-proportional'` · `orientation = 'horizontal'` |
| [خطوات من عشر وحدات](https://jodeveloper.github.io/filament-dga-components/#ar/slider/stepped) | `step = 10` · `value = 60` |
| [من اليسار إلى اليمين](https://jodeveloper.github.io/filament-dga-components/#ar/slider/ltr) | `dir = 'ltr'` |
| [صغير](https://jodeveloper.github.io/filament-dga-components/#ar/slider/small) | `size = 'sm'` |
| [إخفاء القيمة](https://jodeveloper.github.io/filament-dga-components/#ar/slider/hide-value) | `showValue = false` |
| [نطاق](https://jodeveloper.github.io/filament-dga-components/#ar/slider/range) | `value` · `thumbLabels` |
| [عمودي](https://jodeveloper.github.io/filament-dga-components/#ar/slider/vertical) | `orientation = 'vertical'` |
| [اتجاه من اليمين إلى اليسار](https://jodeveloper.github.io/filament-dga-components/#ar/slider/rtl) | `dir = 'rtl'` |
| [معكوس](https://jodeveloper.github.io/filament-dga-components/#ar/slider/inverted) | `inverted = true` |
| [الحفاظ على ترتيب المقابض](https://jodeveloper.github.io/filament-dga-components/#ar/slider/preserve-order) | `value` · `preserveThumbOrder = true` |
| [مسافة دنيا](https://jodeveloper.github.io/filament-dga-components/#ar/slider/minimum-spacing) | `value` · `minStepsBetweenThumbs = 10` |
| [مقابض متمركزة](https://jodeveloper.github.io/filament-dga-components/#ar/slider/center-alignment) | `thumbAlignment = 'center'` |
| [مقابض على الحافة](https://jodeveloper.github.io/filament-dga-components/#ar/slider/edge-alignment) | `thumbAlignment = 'edge'` |
| [قيمة منسقة](https://jodeveloper.github.io/filament-dga-components/#ar/slider/formatted-value) | `showValue = true` · `formatValue = ':value%'` |
| [معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/slider/disabled) | `disabled = true` · `value = 40` |
| [للقراءة فقط](https://jodeveloper.github.io/filament-dga-components/#ar/slider/readonly) | `readOnly = true` · `value = 40` |
| [خطأ](https://jodeveloper.github.io/filament-dga-components/#ar/slider/error) | `error = true` · `errorMessage = 'يحتاج هذا الحقل إلى المراجعة.'` |

<a id="switch"></a>

## مفتاح تبديل

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/switch) · [طريقة الاستخدام](components.ar.md#switch) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [محدد](https://jodeveloper.github.io/filament-dga-components/#ar/switch/checked) | `checked = true` |
| [التسمية في البداية](https://jodeveloper.github.io/filament-dga-components/#ar/switch/label-start) | `labelPosition = 'start'` |
| [أيقونة تحقق](https://jodeveloper.github.io/filament-dga-components/#ar/switch/check-icon) | `checkIcon = true` · `checked = true` |
| [معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/switch/disabled) | `disabled = true` |
| [للقراءة فقط](https://jodeveloper.github.io/filament-dga-components/#ar/switch/readonly) | `readOnly = true` · `checked = true` |
| [خطأ](https://jodeveloper.github.io/filament-dga-components/#ar/switch/error) | `error = true` · `errorMessage = 'يحتاج هذا الحقل إلى المراجعة.'` |
| [مطلوب](https://jodeveloper.github.io/filament-dga-components/#ar/switch/required) | `required = true` |
| [نص مساعد](https://jodeveloper.github.io/filament-dga-components/#ar/switch/helper) | `helperText` |

<a id="tag-input"></a>

## حقل الوسوم

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/tag-input) · [طريقة الاستخدام](components.ar.md#tag-input) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/tag-input) | `chipVariant = 'secondary'` · `size = 'md'` |
| [وسوم بلون أساسي](https://jodeveloper.github.io/filament-dga-components/#ar/tag-input/primary-chips) | `chipVariant = 'primary'` |
| [وسوم بلون افتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/tag-input/default-chips) | `chipVariant = 'default'` |
| [وسوم بلون نجاح](https://jodeveloper.github.io/filament-dga-components/#ar/tag-input/success-chips) | `chipVariant = 'success'` |
| [وسوم بلون تحذير](https://jodeveloper.github.io/filament-dga-components/#ar/tag-input/warning-chips) | `chipVariant = 'warning'` |
| [وسوم بلون معلومات](https://jodeveloper.github.io/filament-dga-components/#ar/tag-input/info-chips) | `chipVariant = 'info'` |
| [وسوم بلون على خلفية داكنة](https://jodeveloper.github.io/filament-dga-components/#ar/tag-input/on-color-chips) | `chipVariant = 'on-color'` |
| [وسوم بلون أساسي خافت](https://jodeveloper.github.io/filament-dga-components/#ar/tag-input/primary-subtle-chips) | `chipVariant = 'primary-subtle'` |
| [وسوم بلون نجاح خافت](https://jodeveloper.github.io/filament-dga-components/#ar/tag-input/success-subtle-chips) | `chipVariant = 'success-subtle'` |
| [وسوم بلون تحذير خافت](https://jodeveloper.github.io/filament-dga-components/#ar/tag-input/warning-subtle-chips) | `chipVariant = 'warning-subtle'` |
| [وسوم بلون معلومات خافت](https://jodeveloper.github.io/filament-dga-components/#ar/tag-input/info-subtle-chips) | `chipVariant = 'info-subtle'` |
| [وسوم بلون ثانوي خافت](https://jodeveloper.github.io/filament-dga-components/#ar/tag-input/secondary-subtle-chips) | `chipVariant = 'secondary-subtle'` |
| [وسوم بلون تحذيري خافت](https://jodeveloper.github.io/filament-dga-components/#ar/tag-input/destructive-subtle-chips) | `chipVariant = 'destructive-subtle'` |
| [صغير](https://jodeveloper.github.io/filament-dga-components/#ar/tag-input/small) | `size = 'sm'` |
| [كبير](https://jodeveloper.github.io/filament-dga-components/#ar/tag-input/large) | `size = 'lg'` |
| [وسوم موجودة](https://jodeveloper.github.io/filament-dga-components/#ar/tag-input/existing-tags) | `value` |
| [الحد الأقصى للوسوم](https://jodeveloper.github.io/filament-dga-components/#ar/tag-input/max-tags) | `max = 3` · `value` |
| [السماح بالتكرار](https://jodeveloper.github.io/filament-dga-components/#ar/tag-input/allow-duplicates) | `allowDuplicates = true` · `value` |
| [حساس لحالة الأحرف](https://jodeveloper.github.io/filament-dga-components/#ar/tag-input/case-sensitive) | `caseSensitive = true` |
| [وسوم بإطار](https://jodeveloper.github.io/filament-dga-components/#ar/tag-input/outline-chips) | `chipVariant = 'outline'` |
| [وسوم تحذيرية](https://jodeveloper.github.io/filament-dga-components/#ar/tag-input/destructive-chips) | `chipVariant = 'destructive'` |
| [فواصل مخصصة](https://jodeveloper.github.io/filament-dga-components/#ar/tag-input/custom-delimiters) | `delimiters` |
| [معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/tag-input/disabled) | `disabled = true` · `value` |
| [للقراءة فقط](https://jodeveloper.github.io/filament-dga-components/#ar/tag-input/readonly) | `readOnly = true` · `value` |
| [خطأ](https://jodeveloper.github.io/filament-dga-components/#ar/tag-input/error) | `error = true` · `errorMessage = 'يحتاج هذا الحقل إلى المراجعة.'` |
| [مطلوب](https://jodeveloper.github.io/filament-dga-components/#ar/tag-input/required) | `required = true` |

<a id="text-input"></a>

## حقل نصي

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/text-input) · [طريقة الاستخدام](components.ar.md#text-input) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/text-input) | `size = 'lg'` · `variant = 'default'` · `type = 'text'` |
| [متوسط](https://jodeveloper.github.io/filament-dga-components/#ar/text-input/medium) | `size = 'md'` |
| [ممتلئ فاتح](https://jodeveloper.github.io/filament-dga-components/#ar/text-input/filled-lighter) | `variant = 'filled-lighter'` |
| [ممتلئ داكن](https://jodeveloper.github.io/filament-dga-components/#ar/text-input/filled-darker) | `variant = 'filled-darker'` |
| [بقيمة](https://jodeveloper.github.io/filament-dga-components/#ar/text-input/with-value) | `value = 'اسم المستفيد'` |
| [كلمة مرور](https://jodeveloper.github.io/filament-dga-components/#ar/text-input/password) | `type = 'password'` · `value = 'sample-password'` |
| [بادئة](https://jodeveloper.github.io/filament-dga-components/#ar/text-input/prefix) | `startAdornment = 'ID'` |
| [لاحقة](https://jodeveloper.github.io/filament-dga-components/#ar/text-input/suffix) | `endAdornment = 'ر.س'` |
| [معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/text-input/disabled) | `disabled = true` · `value = 'اسم المستفيد'` |
| [للقراءة فقط](https://jodeveloper.github.io/filament-dga-components/#ar/text-input/readonly) | `readOnly = true` · `value = 'اسم المستفيد'` |
| [خطأ](https://jodeveloper.github.io/filament-dga-components/#ar/text-input/error) | `error = true` · `errorMessage = 'يحتاج هذا الحقل إلى المراجعة.'` |
| [اختياري](https://jodeveloper.github.io/filament-dga-components/#ar/text-input/optional) | `required = false` |

<a id="textarea"></a>

## منطقة نصية

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/textarea) · [طريقة الاستخدام](components.ar.md#textarea) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/textarea) | `variant = 'default'` |
| [ممتلئ فاتح](https://jodeveloper.github.io/filament-dga-components/#ar/textarea/filled-lighter) | `variant = 'filled-lighter'` |
| [ممتلئ داكن](https://jodeveloper.github.io/filament-dga-components/#ar/textarea/filled-darker) | `variant = 'filled-darker'` |
| [ارتفاع ثابت](https://jodeveloper.github.io/filament-dga-components/#ar/textarea/resize-none) | `resize = 'none'` |
| [صفوف أكثر](https://jodeveloper.github.io/filament-dga-components/#ar/textarea/more-rows) | `rows = 6` |
| [معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/textarea/disabled) | `disabled = true` |
| [للقراءة فقط](https://jodeveloper.github.io/filament-dga-components/#ar/textarea/readonly) | `readOnly = true` · `value = 'تفاصيل الطلب'` |
| [خطأ](https://jodeveloper.github.io/filament-dga-components/#ar/textarea/error) | `error = true` · `errorMessage = 'يحتاج هذا الحقل إلى المراجعة.'` |
| [اختياري](https://jodeveloper.github.io/filament-dga-components/#ar/textarea/optional) | `required = false` |
| [نص مساعد](https://jodeveloper.github.io/filament-dga-components/#ar/textarea/helper) | `helperText` |

<a id="button"></a>

## زر

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/button) · [طريقة الاستخدام](components.ar.md#button) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/button) | `variant = 'primary'` · `size = 'md'` · `type = 'button'` |
| [أيقونة في البداية](https://jodeveloper.github.io/filament-dga-components/#ar/button/leading-icon) | `startIcon = '+'` |
| [أيقونة في النهاية](https://jodeveloper.github.io/filament-dga-components/#ar/button/trailing-icon) | `endIcon = '✓'` |
| [أيقونة حسب الاتجاه](https://jodeveloper.github.io/filament-dga-components/#ar/button/directional-icon) | `endIcon = '→'` · `iconFlip = true` · `label = 'التالي'` |
| [أساسي](https://jodeveloper.github.io/filament-dga-components/#ar/button/primary) | `variant = 'primary'` · `label = 'تقديم الطلب'` |
| [ثانوي](https://jodeveloper.github.io/filament-dga-components/#ar/button/secondary) | `variant = 'secondary'` |
| [بإطار](https://jodeveloper.github.io/filament-dga-components/#ar/button/outline) | `variant = 'outline'` |
| [حذف](https://jodeveloper.github.io/filament-dga-components/#ar/button/destructive) | `variant = 'destructive'` · `label = 'حذف'` |
| [بعرض الحاوية](https://jodeveloper.github.io/filament-dga-components/#ar/button/full-width) | `fullWidth = true` |
| [أسود](https://jodeveloper.github.io/filament-dga-components/#ar/button/black) | `variant = 'black'` |
| [شفاف](https://jodeveloper.github.io/filament-dga-components/#ar/button/ghost) | `variant = 'ghost'` |
| [مخطط تحذيري](https://jodeveloper.github.io/filament-dga-components/#ar/button/destructive-outline) | `variant = 'destructive-outline'` |
| [تحذيري خفيف](https://jodeveloper.github.io/filament-dga-components/#ar/button/destructive-subtle) | `variant = 'destructive-subtle'` |
| [تحذيري شفاف](https://jodeveloper.github.io/filament-dga-components/#ar/button/destructive-ghost) | `variant = 'destructive-ghost'` |
| [زر صغير](https://jodeveloper.github.io/filament-dga-components/#ar/button/small) | `size = 'sm'` |
| [زر كبير](https://jodeveloper.github.io/filament-dga-components/#ar/button/large) | `size = 'lg'` |
| [إضافة بأيقونة فقط](https://jodeveloper.github.io/filament-dga-components/#ar/button/icon-add) | `size = 'icon'` · احذف `label` · `startIcon = '+'` · `aria-label = 'إضافة طلب'` |
| [إضافة بأيقونة متوسطة](https://jodeveloper.github.io/filament-dga-components/#ar/button/icon-add-md) | `size = 'icon-md'` · احذف `label` · `startIcon = '+'` · `aria-label = 'إضافة طلب'` |
| [إضافة بأيقونة صغيرة](https://jodeveloper.github.io/filament-dga-components/#ar/button/icon-add-sm) | `size = 'icon-sm'` · احذف `label` · `startIcon = '+'` · `aria-label = 'إضافة طلب'` |
| [إضافة بأيقونة صغيرة جداً](https://jodeveloper.github.io/filament-dga-components/#ar/button/icon-add-xs) | `size = 'icon-xs'` · احذف `label` · `startIcon = '+'` · `aria-label = 'إضافة طلب'` |
| [جارٍ التحميل](https://jodeveloper.github.io/filament-dga-components/#ar/button/loading) | `loading = true` · `label = 'جارٍ الحفظ'` |
| [معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/button/disabled) | `disabled = true` |
| [على خلفية داكنة](https://jodeveloper.github.io/filament-dga-components/#ar/button/on-color-dark-surface) | `onColor = true` · `variant = 'primary'` · `label = 'إرسال الطلب'` |

<a id="content-switcher"></a>

## مبدل المحتوى

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/content-switcher) · [طريقة الاستخدام](components.ar.md#content-switcher) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/content-switcher) | `orientation = 'horizontal'` · `size = 'md'` |
| [صغير](https://jodeveloper.github.io/filament-dga-components/#ar/content-switcher/small) | `size = 'sm'` |
| [كبير](https://jodeveloper.github.io/filament-dga-components/#ar/content-switcher/large) | `size = 'lg'` |
| [على خلفية داكنة](https://jodeveloper.github.io/filament-dga-components/#ar/content-switcher/on-color-dark-surface) | `onColor = true` |
| [اتجاه رأسي](https://jodeveloper.github.io/filament-dga-components/#ar/content-switcher/vertical) | `orientation = 'vertical'` |
| [معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/content-switcher/disabled) | `disabled = true` |
| [ترتيب تركيز ثابت](https://jodeveloper.github.io/filament-dga-components/#ar/content-switcher/no-roving-focus) | `rovingFocus = false` |
| [تنقل بلا التفاف](https://jodeveloper.github.io/filament-dga-components/#ar/content-switcher/no-loop) | `loop = false` |
| [تحديد جدة](https://jodeveloper.github.io/filament-dga-components/#ar/content-switcher/selected-jeddah) | `defaultValue = 'jeddah'` |

<a id="floating-button"></a>

## زر عائم

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/floating-button) · [طريقة الاستخدام](components.ar.md#floating-button) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/floating-button) | `variant = 'primary'` · `size = 'lg'` · `type = 'button'` |
| [أيقونة حسب الاتجاه](https://jodeveloper.github.io/filament-dga-components/#ar/floating-button/directional-icon) | `icon = '→'` · `iconFlip = true` · `label = 'التالي'` |
| [ثانوي](https://jodeveloper.github.io/filament-dga-components/#ar/floating-button/secondary) | `variant = 'secondary'` |
| [أسود](https://jodeveloper.github.io/filament-dga-components/#ar/floating-button/black) | `variant = 'black'` |
| [صغير](https://jodeveloper.github.io/filament-dga-components/#ar/floating-button/small) | `size = 'sm'` |
| [أيقونة فقط](https://jodeveloper.github.io/filament-dga-components/#ar/floating-button/icon-only) | احذف `label` · `icon = '+'` · `aria-label = 'إضافة طلب'` |
| [على خلفية داكنة](https://jodeveloper.github.io/filament-dga-components/#ar/floating-button/on-color-dark-surface) | `onColor = true` · احذف `label` · `icon = '+'` · `aria-label = 'إضافة طلب'` |
| [معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/floating-button/disabled) | `disabled = true` |

<a id="link"></a>

## رابط

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/link) · [طريقة الاستخدام](components.ar.md#link) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/link) | `tone = 'primary'` · `size = 'md'` |
| [أيقونة في البداية](https://jodeveloper.github.io/filament-dga-components/#ar/link/leading-icon) | `startIcon = '+'` |
| [أيقونة في النهاية حسب الاتجاه](https://jodeveloper.github.io/filament-dga-components/#ar/link/trailing-icon) | `endIcon = '→'` · `iconFlip = true` |
| [محايد](https://jodeveloper.github.io/filament-dga-components/#ar/link/neutral) | `tone = 'neutral'` |
| [على خلفية داكنة](https://jodeveloper.github.io/filament-dga-components/#ar/link/on-color-dark-surface) | `tone = 'onColor'` |
| [صغير](https://jodeveloper.github.io/filament-dga-components/#ar/link/small) | `size = 'sm'` |
| [ضمن النص](https://jodeveloper.github.io/filament-dga-components/#ar/link/inline) | `inline = true` |
| [خارجي](https://jodeveloper.github.io/filament-dga-components/#ar/link/external) | `external = true` · `href = '#external-service'` · `label = 'فتح الخدمة الخارجية'` |
| [خارجي بدون أيقونة](https://jodeveloper.github.io/filament-dga-components/#ar/link/external-without-icon) | `external = true` · `externalIcon = false` · `href = '#external-service'` · `label = 'فتح الخدمة الخارجية'` |
| [معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/link/disabled) | `disabled = true` |

<a id="toggle"></a>

## زر تبديل

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/toggle) · [طريقة الاستخدام](components.ar.md#toggle) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/toggle) | `variant = 'default'` · `size = 'md'` |
| [مخطط](https://jodeveloper.github.io/filament-dga-components/#ar/toggle/outline) | `variant = 'outline'` |
| [صغير](https://jodeveloper.github.io/filament-dga-components/#ar/toggle/small) | `size = 'sm'` |
| [كبير](https://jodeveloper.github.io/filament-dga-components/#ar/toggle/large) | `size = 'lg'` |
| [مفعّل](https://jodeveloper.github.io/filament-dga-components/#ar/toggle/pressed) | `defaultPressed = true` |
| [معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/toggle/disabled) | `disabled = true` |

<a id="accordion"></a>

## أكورديون

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/accordion) · [طريقة الاستخدام](components.ar.md#accordion) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/accordion) | `orientation = 'vertical'` · `type = 'single'` · `size = 'lg'` |
| [متوسط](https://jodeveloper.github.io/filament-dga-components/#ar/accordion/medium) | `size = 'md'` |
| [إبقاء قسم مفتوحًا](https://jodeveloper.github.io/filament-dga-components/#ar/accordion/non-collapsible) | `collapsible = false` · `defaultValue = 'new'` |
| [فتح أقسام متعددة](https://jodeveloper.github.io/filament-dga-components/#ar/accordion/multiple) | `type = 'multiple'` · `defaultValue` · `items` |
| [نمط مسطح](https://jodeveloper.github.io/filament-dga-components/#ar/accordion/flush) | `flush = true` |
| [سهم بادئ](https://jodeveloper.github.io/filament-dga-components/#ar/accordion/leading-icon) | `iconAlign = 'leading'` |
| [تنقل أفقي بلوحة المفاتيح](https://jodeveloper.github.io/filament-dga-components/#ar/accordion/horizontal) | `orientation = 'horizontal'` |
| [معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/accordion/disabled) | `disabled = true` |
| [قسم موسّع](https://jodeveloper.github.io/filament-dga-components/#ar/accordion/expanded) | `defaultValue = 'new'` |
| [صغير](https://jodeveloper.github.io/filament-dga-components/#ar/accordion/small) | `size = 'sm'` |

<a id="breadcrumb"></a>

## مسار تنقل

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/breadcrumb) · [طريقة الاستخدام](components.ar.md#breadcrumb) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/breadcrumb) | `size = 'md'` |
| [مسار مضغوط](https://jodeveloper.github.io/filament-dga-components/#ar/breadcrumb/small) | `size = 'sm'` |
| [فاصل مائل](https://jodeveloper.github.io/filament-dga-components/#ar/breadcrumb/custom-separator) | `separator = '/'` |
| [وسط مطوي](https://jodeveloper.github.io/filament-dga-components/#ar/breadcrumb/collapsed) | `items` |

<a id="carousel"></a>

## معرض متحرك

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/carousel) · [طريقة الاستخدام](components.ar.md#carousel) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/carousel) | `align = 'start'` |
| [أزرار متوسطة](https://jodeveloper.github.io/filament-dga-components/#ar/carousel/medium) | `items` · `controls = 'both'` · `arrowSize = 'md'` · `dotSize = 'md'` |
| [محاذاة الشرائح في النهاية](https://jodeveloper.github.io/filament-dga-components/#ar/carousel/end) | `items` · `align = 'end'` · `slideSize = '200px'` |
| [تشغيل تلقائي مع زر إيقاف](https://jodeveloper.github.io/filament-dga-components/#ar/carousel/autoplay) | `autoplay = true` · `autoplayInterval = 8000` · `loop = true` |
| [نقاط فقط](https://jodeveloper.github.io/filament-dga-components/#ar/carousel/dots) | `controls = 'dots'` |
| [أسهم ونقاط وتكرار](https://jodeveloper.github.io/filament-dga-components/#ar/carousel/both-loop) | `items` · `controls = 'both'` · `loop = true` |
| [أسهم أساسية](https://jodeveloper.github.io/filament-dga-components/#ar/carousel/primary-arrows) | `items` · `controls = 'arrows'` · `arrowStyle = 'primary'` |
| [أسهم هادئة](https://jodeveloper.github.io/filament-dga-components/#ar/carousel/subtle-arrows) | `items` · `controls = 'arrows'` · `arrowStyle = 'subtle'` |
| [أسهم محايدة](https://jodeveloper.github.io/filament-dga-components/#ar/carousel/neutral-arrows) | `items` · `controls = 'arrows'` · `arrowStyle = 'neutral'` |
| [أسهم فوق المحتوى](https://jodeveloper.github.io/filament-dga-components/#ar/carousel/overlay) | `items` · `controls = 'both'` · `arrowPlacement = 'overlay'` |
| [شرائح في الوسط](https://jodeveloper.github.io/filament-dga-components/#ar/carousel/centered) | `items` · `align = 'center'` |
| [شرائح مقسّمة إلى صفحات](https://jodeveloper.github.io/filament-dga-components/#ar/carousel/paged) | `items` · `controls = 'both'` · `slideSize = '180px'` · `gap = '12px'` |
| [إطار مسطح](https://jodeveloper.github.io/filament-dga-components/#ar/carousel/flush) | `items` · `flush = true` |
| [نقاط من دون حشوة](https://jodeveloper.github.io/filament-dga-components/#ar/carousel/bare-dots) | `items` · `controls = 'dots'` · `bare = true` |
| [عناصر تحكم بلوحة المفاتيح والأزرار](https://jodeveloper.github.io/filament-dga-components/#ar/carousel/no-swipe) | `items` · `controls = 'both'` · `swipe = false` |
| [تباعد واسع بين الأسهم](https://jodeveloper.github.io/filament-dga-components/#ar/carousel/wide-arrow-gap) | `items` · `controls = 'arrows'` · `arrowGap = '48px'` |
| [أزرار صغيرة](https://jodeveloper.github.io/filament-dga-components/#ar/carousel/small) | `items` · `controls = 'both'` · `arrowSize = 'sm'` · `dotSize = 'sm'` |
| [أزرار كبيرة](https://jodeveloper.github.io/filament-dga-components/#ar/carousel/large) | `items` · `controls = 'both'` · `arrowSize = 'lg'` · `dotSize = 'lg'` |

<a id="collapsible"></a>

## عنصر قابل للطي

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/collapsible) · [طريقة الاستخدام](components.ar.md#collapsible) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [مفتوح افتراضياً](https://jodeveloper.github.io/filament-dga-components/#ar/collapsible/expanded) | `defaultOpen = true` |
| [معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/collapsible/disabled) | `disabled = true` |

<a id="pagination"></a>

## ترقيم صفحات

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/pagination) · [طريقة الاستخدام](components.ar.md#pagination) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/pagination) | `size = 'md'` |
| [صغير](https://jodeveloper.github.io/filament-dga-components/#ar/pagination/small) | `size = 'sm'` |
| [كبير](https://jodeveloper.github.io/filament-dga-components/#ar/pagination/large) | `size = 'lg'` |
| [معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/pagination/disabled) | `disabled = true` |
| [نطاق صفحات واسع](https://jodeveloper.github.io/filament-dga-components/#ar/pagination/wide-range) | `page = 7` · `totalPages = 24` · `siblings = 2` |
| [نطاق صفحات مضغوط](https://jodeveloper.github.io/filament-dga-components/#ar/pagination/compact-range) | `page = 7` · `totalPages = 24` · `siblings = 0` |
| [الصفحة الأولى](https://jodeveloper.github.io/filament-dga-components/#ar/pagination/first-page) | `page = 1` · `totalPages = 8` |
| [الصفحة الأخيرة](https://jodeveloper.github.io/filament-dga-components/#ar/pagination/last-page) | `page = 8` · `totalPages = 8` |

<a id="progress-indicator"></a>

## مؤشر خطوات

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/progress-indicator) · [طريقة الاستخدام](components.ar.md#progress-indicator) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/progress-indicator) | `orientation = 'horizontal'` · `appearance = 'circles'` |
| [خطوات عمودية](https://jodeveloper.github.io/filament-dga-components/#ar/progress-indicator/vertical) | `orientation = 'vertical'` · `items` · `current = 2` |
| [مظهر النقاط](https://jodeveloper.github.io/filament-dga-components/#ar/progress-indicator/dots) | `appearance = 'dot'` · `items` · `current = 2` |
| [حالات خطوات مكتملة](https://jodeveloper.github.io/filament-dga-components/#ar/progress-indicator/completed) | `items` |

<a id="scroll-area"></a>

## منطقة تمرير

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/scroll-area) · [طريقة الاستخدام](components.ar.md#scroll-area) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/scroll-area) | `orientation = 'vertical'` · `type = 'hover'` |
| [تمرير أفقي](https://jodeveloper.github.io/filament-dga-components/#ar/scroll-area/horizontal) | `orientation = 'horizontal'` · `type = 'always'` · `label = 'وسوم الخدمات'` · `slot` · `viewportProps` |
| [محورا التمرير](https://jodeveloper.github.io/filament-dga-components/#ar/scroll-area/both-axes) | `orientation = 'both'` · `type = 'always'` · `height = 96` · `label = 'شبكة البيانات'` · `slot` · `viewportProps` |
| [أشرطة تمرير تلقائية](https://jodeveloper.github.io/filament-dga-components/#ar/scroll-area/auto) | `type = 'auto'` |
| [شريط تمرير عند التمرير](https://jodeveloper.github.io/filament-dga-components/#ar/scroll-area/scroll) | `type = 'scroll'` |
| [شريط تمرير دائم الظهور](https://jodeveloper.github.io/filament-dga-components/#ar/scroll-area/always-visible) | `type = 'always'` |
| [إخفاء متأخر لشريط التمرير](https://jodeveloper.github.io/filament-dga-components/#ar/scroll-area/delayed-hide) | `scrollHideDelay = 1200` |

<a id="tabs"></a>

## تبويبات

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/tabs) · [طريقة الاستخدام](components.ar.md#tabs) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/tabs) | `orientation = 'horizontal'` · `size = 'md'` · `activationMode = 'automatic'` |
| [تبويبات رأسية](https://jodeveloper.github.io/filament-dga-components/#ar/tabs/vertical) | `orientation = 'vertical'` · `items` |
| [تفعيل يدوي](https://jodeveloper.github.io/filament-dga-components/#ar/tabs/manual) | `activationMode = 'manual'` · `items` · `defaultValue = 'overview'` |
| [تبويبات بعرض كامل](https://jodeveloper.github.io/filament-dga-components/#ar/tabs/full-width) | `fullWidth = true` · `items` · `defaultValue = 'overview'` |
| [تبويبات مسطحة](https://jodeveloper.github.io/filament-dga-components/#ar/tabs/flush) | `flush = true` · `items` · `defaultValue = 'overview'` |
| [قائمة التبويبات الفائضة](https://jodeveloper.github.io/filament-dga-components/#ar/tabs/overflow) | `overflow = true` · `items` · `defaultValue = 'overview'` · `moreLabel = 'المزيد من التبويبات'` |
| [معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/tabs/disabled) | `disabled = true` · `items` · `defaultValue = 'overview'` |
| [صغير](https://jodeveloper.github.io/filament-dga-components/#ar/tabs/small) | `size = 'sm'` · `items` · `defaultValue = 'overview'` |
| [كبير](https://jodeveloper.github.io/filament-dga-components/#ar/tabs/large) | `size = 'lg'` · `items` · `defaultValue = 'overview'` |

<a id="command"></a>

## لوحة أوامر

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/command) · [طريقة الاستخدام](components.ar.md#command) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [حوار الأوامر](https://jodeveloper.github.io/filament-dga-components/#ar/command/dialog) | `dialog = true` · `items` · `trigger = 'افتح لوحة الأوامر'` |
| [اختصار لوحة مفاتيح مخصص](https://jodeveloper.github.io/filament-dga-components/#ar/command/custom-shortcut) | `dialog = true` · `shortcut = 'j'` · `items` · `trigger = 'افتح التبديل السريع'` |
| [من دون تصفية نصية](https://jodeveloper.github.io/filament-dga-components/#ar/command/no-filter) | `shouldFilter = false` · `items` |
| [تنقل متكرر بلوحة المفاتيح](https://jodeveloper.github.io/filament-dga-components/#ar/command/looping) | `loop = true` · `items` |
| [تمييز بلوحة المفاتيح فقط](https://jodeveloper.github.io/filament-dga-components/#ar/command/pointer-selection-off) | `disablePointerSelection = true` · `items` |
| [إيقاف اختصارات Vim](https://jodeveloper.github.io/filament-dga-components/#ar/command/vim-off) | `vimBindings = false` · `items` |
| [الاختصار معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/command/shortcut-off) | `dialog = true` · `shortcut = false` · `items` · `trigger = 'افتح لوحة الأوامر'` |
| [معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/command/disabled) | `disabled = true` · `items` |
| [أوامر مجمعة](https://jodeveloper.github.io/filament-dga-components/#ar/command/grouped) | `items` |

<a id="drawer"></a>

## لوح جانبي

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/drawer) · [طريقة الاستخدام](components.ar.md#drawer) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/drawer) | `size = 'md'` · `side = 'end'` |
| [لوحة سفلية](https://jodeveloper.github.io/filament-dga-components/#ar/drawer/bottom-sheet) | `side = 'bottom'` · `size = 'lg'` |
| [لوحة علوية](https://jodeveloper.github.io/filament-dga-components/#ar/drawer/top-sheet) | `side = 'top'` · `size = 'lg'` |
| [لوحة من بداية السطر](https://jodeveloper.github.io/filament-dga-components/#ar/drawer/start-side) | `side = 'start'` |
| [لوحة بالحجم الكامل](https://jodeveloper.github.io/filament-dga-components/#ar/drawer/full-screen) | `size = 'full'` |
| [لوحة غير حاجبة](https://jodeveloper.github.io/filament-dga-components/#ar/drawer/non-modal) | `modal = false` |
| [مشغل معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/drawer/disabled) | `disabled = true` |
| [لوحة ثابتة](https://jodeveloper.github.io/filament-dga-components/#ar/drawer/persistent) | `dismissible = false` |
| [لوحة صغيرة](https://jodeveloper.github.io/filament-dga-components/#ar/drawer/small) | `size = 'sm'` |
| [لوحة كبيرة](https://jodeveloper.github.io/filament-dga-components/#ar/drawer/large) | `size = 'lg'` |
| [من دون زر إغلاق](https://jodeveloper.github.io/filament-dga-components/#ar/drawer/no-close-button) | `showCloseButton = false` |

<a id="dropdown-menu"></a>

## قائمة إجراءات

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/dropdown-menu) · [طريقة الاستخدام](components.ar.md#dropdown-menu) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/dropdown-menu) | `align = 'start'` · `side = 'bottom'` |
| [قائمة متداخلة](https://jodeveloper.github.io/filament-dga-components/#ar/dropdown-menu/sub-menu) | `items` |
| [عناصر مربعات اختيار](https://jodeveloper.github.io/filament-dga-components/#ar/dropdown-menu/checkboxes) | `items` |
| [مجموعة أزرار اختيار](https://jodeveloper.github.io/filament-dga-components/#ar/dropdown-menu/radio-group) | `items` |
| [إجراء حرج](https://jodeveloper.github.io/filament-dga-components/#ar/dropdown-menu/destructive) | `items` |
| [موضع علوي بادئ](https://jodeveloper.github.io/filament-dga-components/#ar/dropdown-menu/top-start) | `side = 'top'` · `align = 'start'` |
| [موضع علوي مركزي](https://jodeveloper.github.io/filament-dga-components/#ar/dropdown-menu/top-center) | `side = 'top'` · `align = 'center'` |
| [موضع علوي نهائي](https://jodeveloper.github.io/filament-dga-components/#ar/dropdown-menu/top-end) | `side = 'top'` · `align = 'end'` |
| [موضع سفلي مركزي](https://jodeveloper.github.io/filament-dga-components/#ar/dropdown-menu/bottom-center) | `side = 'bottom'` · `align = 'center'` |
| [موضع سفلي نهائي](https://jodeveloper.github.io/filament-dga-components/#ar/dropdown-menu/bottom-end) | `side = 'bottom'` · `align = 'end'` |
| [موضع جانبي أيمن](https://jodeveloper.github.io/filament-dga-components/#ar/dropdown-menu/right-side) | `side = 'right'` |
| [موضع جانبي أيسر](https://jodeveloper.github.io/filament-dga-components/#ar/dropdown-menu/left-side) | `side = 'left'` |
| [تنقل متكرر بلوحة المفاتيح](https://jodeveloper.github.io/filament-dga-components/#ar/dropdown-menu/looping) | `loop = true` |
| [قائمة غير حاجبة](https://jodeveloper.github.io/filament-dga-components/#ar/dropdown-menu/non-modal) | `modal = false` |
| [مشغل معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/dropdown-menu/disabled) | `disabled = true` |

<a id="filtration"></a>

## لوح تصفية

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/filtration) · [طريقة الاستخدام](components.ar.md#filtration) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/filtration) | `size = 'lg'` · `side = 'bottom'` · `align = 'start'` |
| [دون بحث](https://jodeveloper.github.io/filament-dga-components/#ar/filtration/no-search) | `searchable = false` |
| [لوحة تصفية مضمّنة](https://jodeveloper.github.io/filament-dga-components/#ar/filtration/inline) | `overlay = false` · `options` |
| [تصفية بخيار واحد](https://jodeveloper.github.io/filament-dga-components/#ar/filtration/single) | `multiple = false` · `options` · `value = 'datasets'` |
| [عوامل تصفية قابلة للبحث](https://jodeveloper.github.io/filament-dga-components/#ar/filtration/searchable) | `searchable = true` · `collapseAfter = 3` · `options` |
| [خيارات مطوية](https://jodeveloper.github.io/filament-dga-components/#ar/filtration/collapsed) | `collapseAfter = 2` · `options` |
| [موضع علوي بادئ](https://jodeveloper.github.io/filament-dga-components/#ar/filtration/top-start) | `side = 'top'` · `align = 'start'` · `options` |
| [موضع علوي مركزي](https://jodeveloper.github.io/filament-dga-components/#ar/filtration/top-center) | `side = 'top'` · `align = 'center'` · `options` |
| [موضع علوي نهائي](https://jodeveloper.github.io/filament-dga-components/#ar/filtration/top-end) | `side = 'top'` · `align = 'end'` · `options` |
| [موضع سفلي مركزي](https://jodeveloper.github.io/filament-dga-components/#ar/filtration/bottom-center) | `side = 'bottom'` · `align = 'center'` · `options` |
| [موضع سفلي نهائي](https://jodeveloper.github.io/filament-dga-components/#ar/filtration/bottom-end) | `side = 'bottom'` · `align = 'end'` · `options` |
| [موضع جانبي أيمن](https://jodeveloper.github.io/filament-dga-components/#ar/filtration/right-side) | `side = 'right'` · `options` |
| [موضع جانبي أيسر](https://jodeveloper.github.io/filament-dga-components/#ar/filtration/left-side) | `side = 'left'` · `options` |
| [الإبقاء مفتوحة بعد التطبيق](https://jodeveloper.github.io/filament-dga-components/#ar/filtration/stay-open) | `closeOnApply = false` · `options` |
| [تصفية معطّلة](https://jodeveloper.github.io/filament-dga-components/#ar/filtration/disabled) | `disabled = true` · `options` |
| [مشغل صغير](https://jodeveloper.github.io/filament-dga-components/#ar/filtration/small) | `size = 'sm'` · `options` |
| [مشغل كبير](https://jodeveloper.github.io/filament-dga-components/#ar/filtration/large) | `size = 'lg'` · `options` |

<a id="menubar"></a>

## شريط قوائم

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/menubar) · [طريقة الاستخدام](components.ar.md#menubar) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/menubar) | `size = 'md'` · `variant = 'default'` |
| [مشغلات بإطار](https://jodeveloper.github.io/filament-dga-components/#ar/menubar/outline) | `items` |
| [شريط قوائم صغير](https://jodeveloper.github.io/filament-dga-components/#ar/menubar/small) | `size = 'sm'` · `items` |
| [تنقل بلوحة مفاتيح من دون تكرار](https://jodeveloper.github.io/filament-dga-components/#ar/menubar/non-looping) | `loop = false` · `items` |
| [شريط قوائم معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/menubar/disabled) | `disabled = true` · `items` |
| [إجراءات مجمعة](https://jodeveloper.github.io/filament-dga-components/#ar/menubar/grouped-actions) | `items` |

<a id="modal"></a>

## نافذة حوار

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/modal) · [طريقة الاستخدام](components.ar.md#modal) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/modal) | `size = 'default'` |
| [حوار بالحجم الكامل](https://jodeveloper.github.io/filament-dga-components/#ar/modal/full-screen) | `size = 'full'` |
| [حوار في الوسط](https://jodeveloper.github.io/filament-dga-components/#ar/modal/centered) | `centered = true` |
| [حوار غير حاجب](https://jodeveloper.github.io/filament-dga-components/#ar/modal/non-modal) | `modal = false` |
| [حوار ثابت](https://jodeveloper.github.io/filament-dga-components/#ar/modal/persistent) | `dismissible = false` |
| [مشغل معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/modal/disabled) | `disabled = true` |
| [من دون زر إغلاق](https://jodeveloper.github.io/filament-dga-components/#ar/modal/no-close-button) | `showCloseButton = false` |

<a id="popover"></a>

## لوح منبثق

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/popover) · [طريقة الاستخدام](components.ar.md#popover) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/popover) | `side = 'bottom'` · `align = 'center'` · `size = 'md'` |
| [مع سهم](https://jodeveloper.github.io/filament-dga-components/#ar/popover/with-arrow) | `arrow = true` |
| [نافذة حاجبة](https://jodeveloper.github.io/filament-dga-components/#ar/popover/modal) | `modal = true` |
| [موضع علوي مركزي](https://jodeveloper.github.io/filament-dga-components/#ar/popover/top-center) | `side = 'top'` · `align = 'center'` |
| [موضع علوي نهائي](https://jodeveloper.github.io/filament-dga-components/#ar/popover/top-end) | `side = 'top'` · `align = 'end'` |
| [موضع علوي بادئ](https://jodeveloper.github.io/filament-dga-components/#ar/popover/top-start) | `side = 'top'` · `align = 'start'` |
| [موضع سفلي بادئ](https://jodeveloper.github.io/filament-dga-components/#ar/popover/bottom-start) | `side = 'bottom'` · `align = 'start'` |
| [موضع سفلي نهائي](https://jodeveloper.github.io/filament-dga-components/#ar/popover/bottom-end) | `side = 'bottom'` · `align = 'end'` |
| [موضع جانبي أيمن](https://jodeveloper.github.io/filament-dga-components/#ar/popover/right-side) | `side = 'right'` |
| [موضع جانبي أيسر](https://jodeveloper.github.io/filament-dga-components/#ar/popover/left-side) | `side = 'left'` |
| [من دون زر إغلاق](https://jodeveloper.github.io/filament-dga-components/#ar/popover/no-close-button) | `showCloseButton = false` |
| [نافذة صغيرة](https://jodeveloper.github.io/filament-dga-components/#ar/popover/small) | `size = 'sm'` |
| [مشغل معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/popover/disabled) | `disabled = true` |

<a id="slideout-menu"></a>

## قائمة منزلقة

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/slideout-menu) · [طريقة الاستخدام](components.ar.md#slideout-menu) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/slideout-menu) | `side = 'start'` |
| [سطح أبيض](https://jodeveloper.github.io/filament-dga-components/#ar/slideout-menu/white-surface) | `background = 'white'` |
| [لوحة من نهاية السطر](https://jodeveloper.github.io/filament-dga-components/#ar/slideout-menu/end-side) | `side = 'end'` |
| [قائمة غير حاجبة](https://jodeveloper.github.io/filament-dga-components/#ar/slideout-menu/non-modal) | `modal = false` |
| [تنقل متداخل موسّع](https://jodeveloper.github.io/filament-dga-components/#ar/slideout-menu/nested-navigation) | `items` |
| [مشغل قائمة في الرأس](https://jodeveloper.github.io/filament-dga-components/#ar/slideout-menu/compact-header) | `headerButton = true` |
| [مشغل الشريط الجانبي](https://jodeveloper.github.io/filament-dga-components/#ar/slideout-menu/sidebar-trigger) | `sidebarButton = true` |
| [من دون زر إغلاق](https://jodeveloper.github.io/filament-dga-components/#ar/slideout-menu/no-close-button) | `showCloseButton = false` |
| [مشغل معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/slideout-menu/disabled) | `disabled = true` |

<a id="empty-state"></a>

## حالة فارغة

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/empty-state) · [طريقة الاستخدام](components.ar.md#empty-state) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/empty-state) | `variant = 'default'` · `size = 'md'` |
| [لا توجد نتائج بحث](https://jodeveloper.github.io/filament-dga-components/#ar/empty-state/search) | `variant = 'search'` · `title = 'لا توجد نتائج'` · `description` |
| [حالة خطأ](https://jodeveloper.github.io/filament-dga-components/#ar/empty-state/error) | `variant = 'error'` · `title = 'تعذر تحميل الطلبات'` · `description` |
| [حالة نجاح](https://jodeveloper.github.io/filament-dga-components/#ar/empty-state/success) | `variant = 'success'` · `title = 'اكتملت جميع المهام'` · `description = 'لا توجد مهام معلقة حالياً.'` |
| [صغير](https://jodeveloper.github.io/filament-dga-components/#ar/empty-state/small) | `size = 'sm'` |
| [كبير](https://jodeveloper.github.io/filament-dga-components/#ar/empty-state/large) | `size = 'lg'` |
| [بدون صورة](https://jodeveloper.github.io/filament-dga-components/#ar/empty-state/without-media) | `icon = false` |

<a id="inline-alert"></a>

## تنبيه مضمن

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/inline-alert) · [طريقة الاستخدام](components.ar.md#inline-alert) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/inline-alert) | `type = 'success'` · `appearance = 'white'` |
| [إعلان غير مقاطع](https://jodeveloper.github.io/filament-dga-components/#ar/inline-alert/polite) | `live = 'polite'` |
| [محايد](https://jodeveloper.github.io/filament-dga-components/#ar/inline-alert/neutral) | `type = 'neutral'` |
| [معلومات](https://jodeveloper.github.io/filament-dga-components/#ar/inline-alert/info) | `type = 'info'` |
| [تحذير](https://jodeveloper.github.io/filament-dga-components/#ar/inline-alert/warning) | `type = 'warning'` |
| [تحذيري](https://jodeveloper.github.io/filament-dga-components/#ar/inline-alert/destructive) | `type = 'destructive'` |
| [مظهر ملوّن](https://jodeveloper.github.io/filament-dga-components/#ar/inline-alert/color-appearance) | `appearance = 'color'` |
| [قابل للإغلاق](https://jodeveloper.github.io/filament-dga-components/#ar/inline-alert/dismissible) | `dismissible = true` · `closeLabel = 'إغلاق التنبيه'` |
| [إعلان عاجل](https://jodeveloper.github.io/filament-dga-components/#ar/inline-alert/assertive) | `live = 'assertive'` · `type = 'warning'` |

<a id="notification"></a>

## إشعار

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/notification) · [طريقة الاستخدام](components.ar.md#notification) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/notification) | `type = 'success'` |
| [محايد](https://jodeveloper.github.io/filament-dga-components/#ar/notification/neutral) | `type = 'neutral'` |
| [إعلان غير مقاطع](https://jodeveloper.github.io/filament-dga-components/#ar/notification/polite) | `live = 'polite'` |
| [معلومات](https://jodeveloper.github.io/filament-dga-components/#ar/notification/info) | `type = 'info'` |
| [تحذير](https://jodeveloper.github.io/filament-dga-components/#ar/notification/warning) | `type = 'warning'` |
| [حرج](https://jodeveloper.github.io/filament-dga-components/#ar/notification/critical) | `type = 'critical'` |
| [قابل للإغلاق](https://jodeveloper.github.io/filament-dga-components/#ar/notification/dismissible) | `dismissible = true` · `closeLabel = 'إغلاق الإشعار'` |
| [إعلان عاجل](https://jodeveloper.github.io/filament-dga-components/#ar/notification/assertive) | `live = 'assertive'` · `type = 'warning'` |

<a id="notification-toast"></a>

## إشعار منبثق

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/notification-toast) · [طريقة الاستخدام](components.ar.md#notification-toast) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/notification-toast) | `variant = 'success'` · `position = 'bottom-end'` |
| [أعلى المنتصف](https://jodeveloper.github.io/filament-dga-components/#ar/notification-toast/top-center) | `position = 'top-center'` |
| [أسفل المنتصف](https://jodeveloper.github.io/filament-dga-components/#ar/notification-toast/bottom-center) | `position = 'bottom-center'` |
| [إغلاق بعد ٨ ثوانٍ](https://jodeveloper.github.io/filament-dga-components/#ar/notification-toast/timed) | `duration = 8000` |
| [اللون الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/notification-toast/default-tone) | `variant = 'default'` |
| [أعلى جهة البداية](https://jodeveloper.github.io/filament-dga-components/#ar/notification-toast/top-start) | `position = 'top-start'` |
| [من دون أيقونة](https://jodeveloper.github.io/filament-dga-components/#ar/notification-toast/no-icon) | `hideIcon = true` |
| [من دون زر الإغلاق](https://jodeveloper.github.io/filament-dga-components/#ar/notification-toast/no-close) | `closeButton = false` |
| [السحب لليسار](https://jodeveloper.github.io/filament-dga-components/#ar/notification-toast/swipe-left) | `swipeDirection = 'left'` |
| [السحب لليمين](https://jodeveloper.github.io/filament-dga-components/#ar/notification-toast/swipe-right) | `swipeDirection = 'right'` |
| [السحب للأعلى](https://jodeveloper.github.io/filament-dga-components/#ar/notification-toast/swipe-up) | `swipeDirection = 'up'` |
| [السحب للأسفل](https://jodeveloper.github.io/filament-dga-components/#ar/notification-toast/swipe-down) | `swipeDirection = 'down'` · `position = 'top-start'` |
| [إشعار معلومات ثابت](https://jodeveloper.github.io/filament-dga-components/#ar/notification-toast/info-persistent) | `variant = 'info'` · `containerized = true` · `duration = 0` |
| [إشعار نجاح ثابت](https://jodeveloper.github.io/filament-dga-components/#ar/notification-toast/success-persistent) | `variant = 'success'` · `title = 'تم إرسال الطلب'` · `containerized = true` · `duration = 0` |
| [إشعار تحذير ثابت](https://jodeveloper.github.io/filament-dga-components/#ar/notification-toast/warning-persistent) | `variant = 'warning'` · `containerized = true` · `duration = 0` |
| [إشعار تحذيري ثابت](https://jodeveloper.github.io/filament-dga-components/#ar/notification-toast/destructive-persistent) | `variant = 'destructive'` · `containerized = true` · `duration = 0` |
| [إشعار ثابت أعلى جهة النهاية](https://jodeveloper.github.io/filament-dga-components/#ar/notification-toast/top-end-persistent) | `position = 'top-end'` · `containerized = true` · `duration = 0` |
| [إشعار ثابت أسفل جهة البداية](https://jodeveloper.github.io/filament-dga-components/#ar/notification-toast/bottom-start-persistent) | `position = 'bottom-start'` · `containerized = true` · `duration = 0` |

<a id="progress"></a>

## مؤشر تقدم

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/progress) · [طريقة الاستخدام](components.ar.md#progress) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/progress) | `size = 'md'` · `variant = 'primary'` |
| [إخفاء النسبة](https://jodeveloper.github.io/filament-dga-components/#ar/progress/unlabeled-value) | `size = 'lg'` · `showValue = false` |
| [مطلوب](https://jodeveloper.github.io/filament-dga-components/#ar/progress/required) | `required = true` |
| [دائرة مجزّأة](https://jodeveloper.github.io/filament-dga-components/#ar/progress/segmented) | `circular = true` · `segments = 10` · `size = 'lg'` · `value = 70` |
| [صغير](https://jodeveloper.github.io/filament-dga-components/#ar/progress/small) | `size = 'sm'` |
| [كبير](https://jodeveloper.github.io/filament-dga-components/#ar/progress/large) | `size = 'lg'` |
| [كبير جداً](https://jodeveloper.github.io/filament-dga-components/#ar/progress/extra-large) | `size = 'xl'` |
| [كبير جداً جداً](https://jodeveloper.github.io/filament-dga-components/#ar/progress/two-extra-large) | `size = '2xl'` |
| [محايد](https://jodeveloper.github.io/filament-dga-components/#ar/progress/neutral) | `variant = 'neutral'` |
| [نجاح](https://jodeveloper.github.io/filament-dga-components/#ar/progress/success) | `state = 'success'` · `value = 100` |
| [خطأ](https://jodeveloper.github.io/filament-dga-components/#ar/progress/error) | `state = 'error'` · `value = 0` |
| [غير محدد](https://jodeveloper.github.io/filament-dga-components/#ar/progress/indeterminate) | احذف `value` |
| [دائري](https://jodeveloper.github.io/filament-dga-components/#ar/progress/circular) | `DgaCircularProgress` · `value = 72` · `description = 'مكتمل'` · `label = 'نسبة الإنجاز'` |

<a id="skeleton"></a>

## هيكل تحميل

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/skeleton) · [طريقة الاستخدام](components.ar.md#skeleton) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/skeleton) | `shape = 'text'` |
| [دائرة](https://jodeveloper.github.io/filament-dga-components/#ar/skeleton/circle) | `shape = 'circle'` · `width = 48` · `height = 48` |
| [مربع](https://jodeveloper.github.io/filament-dga-components/#ar/skeleton/square) | `shape = 'square'` · `width = 96` · `height = 96` |
| [مستطيل](https://jodeveloper.github.io/filament-dga-components/#ar/skeleton/rectangle) | `shape = 'rectangle'` · `width = 240` · `height = 96` |
| [بدون حركة](https://jodeveloper.github.io/filament-dga-components/#ar/skeleton/no-animation) | `animation = 'none'` |
| [بعرض كامل](https://jodeveloper.github.io/filament-dga-components/#ar/skeleton/full-width) | `width = '100%'` |

<a id="spinner"></a>

## مؤشر تحميل

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/spinner) · [طريقة الاستخدام](components.ar.md#spinner) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/spinner) | `size = 'md'` |
| [صغير](https://jodeveloper.github.io/filament-dga-components/#ar/spinner/small) | `size = 'sm'` |
| [كبير](https://jodeveloper.github.io/filament-dga-components/#ar/spinner/large) | `size = 'lg'` |
| [كبير جداً](https://jodeveloper.github.io/filament-dga-components/#ar/spinner/extra-large) | `size = 'xl'` |
| [لون أساسي](https://jodeveloper.github.io/filament-dga-components/#ar/spinner/primary) | `tone = 'primary'` |
| [لون محايد](https://jodeveloper.github.io/filament-dga-components/#ar/spinner/neutral) | `tone = 'neutral'` |
| [على خلفية داكنة](https://jodeveloper.github.io/filament-dga-components/#ar/spinner/on-color-dark-surface) | `tone = 'onColor'` |

<a id="tooltip"></a>

## تلميح

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/tooltip) · [طريقة الاستخدام](components.ar.md#tooltip) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/tooltip) | `side = 'top'` · `align = 'center'` |
| [أيقونة المساعدة](https://jodeveloper.github.io/filament-dga-components/#ar/tooltip/help-icon) | `DgaHelpIcon` · `label = 'المساعدة'` · `text` |
| [معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/tooltip/disabled) | `disabled = true` |
| [التمرير على المشغّل فقط](https://jodeveloper.github.io/filament-dga-components/#ar/tooltip/trigger-only) | `disableHoverableContent = true` |
| [دون تأخير](https://jodeveloper.github.io/filament-dga-components/#ar/tooltip/instant) | `delayDuration = 0` |
| [معكوس](https://jodeveloper.github.io/filament-dga-components/#ar/tooltip/inverted) | `inverted = true` |
| [بدون سهم](https://jodeveloper.github.io/filament-dga-components/#ar/tooltip/without-arrow) | `arrow = false` |
| [الجانب الأيمن](https://jodeveloper.github.io/filament-dga-components/#ar/tooltip/side-right) | `side = 'right'` |
| [الجانب السفلي](https://jodeveloper.github.io/filament-dga-components/#ar/tooltip/side-bottom) | `side = 'bottom'` |
| [الجانب الأيسر](https://jodeveloper.github.io/filament-dga-components/#ar/tooltip/side-left) | `side = 'left'` |
| [محاذاة البداية](https://jodeveloper.github.io/filament-dga-components/#ar/tooltip/align-start) | `align = 'start'` |
| [محاذاة النهاية](https://jodeveloper.github.io/filament-dga-components/#ar/tooltip/align-end) | `align = 'end'` |
| [مع أيقونة](https://jodeveloper.github.io/filament-dga-components/#ar/tooltip/with-icon) | `icon = true` · `title = 'رقم الهوية الوطنية'` |

<a id="aspect-ratio"></a>

## نسبة الأبعاد

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/aspect-ratio) · [طريقة الاستخدام](components.ar.md#aspect-ratio) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [مربع (1:1)](https://jodeveloper.github.io/filament-dga-components/#ar/aspect-ratio/square) | `ratio = 1` |
| [عمودي (3:4)](https://jodeveloper.github.io/filament-dga-components/#ar/aspect-ratio/portrait) | `ratio = 0.75` |
| [لافتة (3:1)](https://jodeveloper.github.io/filament-dga-components/#ar/aspect-ratio/banner) | `ratio = 3` |

<a id="avatar"></a>

## صورة رمزية

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/avatar) · [طريقة الاستخدام](components.ar.md#avatar) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/avatar) | `status = 'online'` · `size = 'md'` · `shape = 'circle'` |
| [مجموعة صور رمزية](https://jodeveloper.github.io/filament-dga-components/#ar/avatar/group) | `DgaAvatarGroup` · `items` |
| [مجموعة مع عدّاد](https://jodeveloper.github.io/filament-dga-components/#ar/avatar/group-overflow) | `DgaAvatarGroup` · `items` · `max = 3` |
| [الأحرف الأولى دون حالة](https://jodeveloper.github.io/filament-dga-components/#ar/avatar/initials) | احذف `status` · احذف `statusLabel` |
| [صغير جدًا](https://jodeveloper.github.io/filament-dga-components/#ar/avatar/extra-small) | `size = 'xs'` |
| [كبير 2XL](https://jodeveloper.github.io/filament-dga-components/#ar/avatar/2xl) | `size = '2xl'` |
| [كبير 3XL](https://jodeveloper.github.io/filament-dga-components/#ar/avatar/3xl) | `size = '3xl'` |
| [صغير](https://jodeveloper.github.io/filament-dga-components/#ar/avatar/small) | `size = 'sm'` |
| [كبير](https://jodeveloper.github.io/filament-dga-components/#ar/avatar/large) | `size = 'lg'` |
| [كبير جدًا](https://jodeveloper.github.io/filament-dga-components/#ar/avatar/extra-large) | `size = 'xl'` |
| [مربع](https://jodeveloper.github.io/filament-dga-components/#ar/avatar/square) | `shape = 'square'` |
| [بديل أساسي](https://jodeveloper.github.io/filament-dga-components/#ar/avatar/primary-fallback) | `colorScheme = 'primary'` |
| [بديل ثانوي](https://jodeveloper.github.io/filament-dga-components/#ar/avatar/secondary-fallback) | `colorScheme = 'secondary'` |
| [بديل تحذيري](https://jodeveloper.github.io/filament-dga-components/#ar/avatar/destructive-fallback) | `colorScheme = 'destructive'` |
| [بديل نجاح](https://jodeveloper.github.io/filament-dga-components/#ar/avatar/success-fallback) | `colorScheme = 'success'` |
| [بديل تحذير](https://jodeveloper.github.io/filament-dga-components/#ar/avatar/warning-fallback) | `colorScheme = 'warning'` |
| [بديل معلومات](https://jodeveloper.github.io/filament-dga-components/#ar/avatar/info-fallback) | `colorScheme = 'info'` |
| [مشغول](https://jodeveloper.github.io/filament-dga-components/#ar/avatar/busy) | `status = 'busy'` · `statusLabel = 'مشغول'` |
| [بعيد](https://jodeveloper.github.io/filament-dga-components/#ar/avatar/away) | `status = 'away'` · `statusLabel = 'بعيد'` |
| [غير متصل](https://jodeveloper.github.io/filament-dga-components/#ar/avatar/offline) | `status = 'offline'` · `statusLabel = 'غير متصل'` |
| [بحدود](https://jodeveloper.github.io/filament-dga-components/#ar/avatar/bordered) | `border = true` |

<a id="card"></a>

## بطاقة

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/card) · [طريقة الاستخدام](components.ar.md#card) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/card) | `variant = 'default'` · `orientation = 'vertical'` · `align = 'start'` · `size = 'md'` |
| [مخطط](https://jodeveloper.github.io/filament-dga-components/#ar/card/outline) | `variant = 'outline'` |
| [بارز](https://jodeveloper.github.io/filament-dga-components/#ar/card/elevated) | `variant = 'elevated'` |
| [ممتلئ](https://jodeveloper.github.io/filament-dga-components/#ar/card/filled) | `variant = 'filled'` |
| [متدرج](https://jodeveloper.github.io/filament-dga-components/#ar/card/gradient) | `variant = 'gradient'` |
| [شفاف](https://jodeveloper.github.io/filament-dga-components/#ar/card/ghost) | `variant = 'ghost'` |
| [بسيط](https://jodeveloper.github.io/filament-dga-components/#ar/card/plain) | `variant = 'plain'` |
| [أفقي](https://jodeveloper.github.io/filament-dga-components/#ar/card/horizontal) | `orientation = 'horizontal'` |
| [متمركز](https://jodeveloper.github.io/filament-dga-components/#ar/card/centered) | `align = 'center'` |
| [مضغوط](https://jodeveloper.github.io/filament-dga-components/#ar/card/compact) | `padding = 'sm'` |
| [واسع](https://jodeveloper.github.io/filament-dga-components/#ar/card/spacious) | `padding = 'lg'` |
| [تفاعلي](https://jodeveloper.github.io/filament-dga-components/#ar/card/interactive) | `interactive = true` |
| [أيقونة مميزة](https://jodeveloper.github.io/filament-dga-components/#ar/card/featured-icon) | `icon = '★'` · `featured = true` · `size = 'lg'` |
| [معطّل](https://jodeveloper.github.io/filament-dga-components/#ar/card/disabled) | `disabled = true` |
| [قابل للتحديد](https://jodeveloper.github.io/filament-dga-components/#ar/card/selectable) | `selectable = true` |
| [محدد](https://jodeveloper.github.io/filament-dga-components/#ar/card/selected) | `selectable = true` · `selected = true` |
| [قابل للتوسيع](https://jodeveloper.github.io/filament-dga-components/#ar/card/expandable) | `expandable = true` · `defaultExpanded = false` · `details = 'تفاصيل الطلب الإضافية'` · `expandLabel = 'إظهار تفاصيل الطلب'` |

<a id="code-snippet"></a>

## مقتطف كود

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/code-snippet) · [طريقة الاستخدام](components.ar.md#code-snippet) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [من دون أرقام الأسطر](https://jodeveloper.github.io/filament-dga-components/#ar/code-snippet/without-line-numbers) | `lineNumbers = false` |
| [مطوي](https://jodeveloper.github.io/filament-dga-components/#ar/code-snippet/collapsed) | `maxLines = 2` · `code` |
| [لغات متعددة](https://jodeveloper.github.io/filament-dga-components/#ar/code-snippet/multi-language) | `languages` |
| [شفرة مضمنة](https://jodeveloper.github.io/filament-dga-components/#ar/code-snippet/inline) | `inline = true` · `code = 'DgaButton::make(\'submit\')'` |

<a id="description-list"></a>

## قائمة وصف

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/description-list) · [طريقة الاستخدام](components.ar.md#description-list) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/description-list) | `orientation = 'horizontal'` |
| [عمودي](https://jodeveloper.github.io/filament-dga-components/#ar/description-list/vertical) | `orientation = 'vertical'` |
| [مقسّم](https://jodeveloper.github.io/filament-dga-components/#ar/description-list/divided) | `divided = true` |
| [عمودي ومقسّم](https://jodeveloper.github.io/filament-dga-components/#ar/description-list/vertical-divided) | `orientation = 'vertical'` · `divided = true` |
| [قيم غنية](https://jodeveloper.github.io/filament-dga-components/#ar/description-list/rich-values) | `items` |

<a id="digital-stamp"></a>

## ختم رقمي

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/digital-stamp) · [طريقة الاستخدام](components.ar.md#digital-stamp) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [نطاق التعليم](https://jodeveloper.github.io/filament-dga-components/#ar/digital-stamp/education) | `extension = 'edu.sa'` |
| [نطاق الصحة](https://jodeveloper.github.io/filament-dga-components/#ar/digital-stamp/health) | `extension = 'med.sa'` |
| [نطاق الجهات](https://jodeveloper.github.io/filament-dga-components/#ar/digital-stamp/organization) | `extension = 'org.sa'` |
| [نطاق المدرسة](https://jodeveloper.github.io/filament-dga-components/#ar/digital-stamp/school) | `extension = 'sch.sa'` |
| [النطاق السعودي](https://jodeveloper.github.io/filament-dga-components/#ar/digital-stamp/saudi) | `extension = 'sa'` |

<a id="divider"></a>

## فاصل

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/divider) · [طريقة الاستخدام](components.ar.md#divider) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/divider) | `orientation = 'horizontal'` · `variant = 'solid'` · `tone = 'neutral'` |
| [من دون عنوان](https://jodeveloper.github.io/filament-dga-components/#ar/divider/unlabeled) | احذف `slot` |
| [زخرفي](https://jodeveloper.github.io/filament-dga-components/#ar/divider/decorative) | `decorative = true` |
| [العنوان في البداية](https://jodeveloper.github.io/filament-dga-components/#ar/divider/labeled-start) | `labelPosition = 'start'` |
| [أبيض](https://jodeveloper.github.io/filament-dga-components/#ar/divider/white) | `tone = 'white'` |
| [أبيض شبه شفاف](https://jodeveloper.github.io/filament-dga-components/#ar/divider/alpha-white) | `tone = 'alpha-white'` |
| [متقطع](https://jodeveloper.github.io/filament-dga-components/#ar/divider/dashed) | `variant = 'dashed'` |
| [النغمة الأساسية](https://jodeveloper.github.io/filament-dga-components/#ar/divider/primary) | `tone = 'primary'` |
| [عمودي](https://jodeveloper.github.io/filament-dga-components/#ar/divider/vertical) | `orientation = 'vertical'` |
| [بعنوان](https://jodeveloper.github.io/filament-dga-components/#ar/divider/labeled) | `label = 'تفاصيل الطلب'` |
| [العنوان في النهاية](https://jodeveloper.github.io/filament-dga-components/#ar/divider/labeled-end) | `label = 'تفاصيل الطلب'` · `labelPosition = 'end'` |

<a id="list"></a>

## قائمة

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/list) · [طريقة الاستخدام](components.ar.md#list) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/list) | `variant = 'unordered'` · `tone = 'neutral'` |
| [مرتب](https://jodeveloper.github.io/filament-dga-components/#ar/list/ordered) | `variant = 'ordered'` |
| [مع أيقونة](https://jodeveloper.github.io/filament-dga-components/#ar/list/with-icon) | `variant = 'with-icon'` |
| [أيقونة مخصصة](https://jodeveloper.github.io/filament-dga-components/#ar/list/custom-icon) | `variant = 'with-icon'` · `icon = '✓'` |
| [النغمة الأساسية](https://jodeveloper.github.io/filament-dga-components/#ar/list/primary) | `tone = 'primary'` |
| [على لون](https://jodeveloper.github.io/filament-dga-components/#ar/list/on-color) | `tone = 'on-color'` |
| [عناصر متداخلة](https://jodeveloper.github.io/filament-dga-components/#ar/list/nested) | `variant = 'unordered'` · `items` |

<a id="metric"></a>

## مؤشر أداء

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/metric) · [طريقة الاستخدام](components.ar.md#metric) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/metric) | `layout = 'large'` |
| [صغير](https://jodeveloper.github.io/filament-dga-components/#ar/metric/small) | `layout = 'small'` |
| [مع مخطط](https://jodeveloper.github.io/filament-dga-components/#ar/metric/with-chart) | `data` · `trend = 'up'` · `change = '+14%'` · `changeLabel = 'مقارنة بالشهر الماضي'` |
| [اتجاه هابط](https://jodeveloper.github.io/filament-dga-components/#ar/metric/down) | `trend = 'down'` · `change = '-8%'` · `changeLabel = 'مقارنة بالشهر الماضي'` |
| [رمز الاتجاه](https://jodeveloper.github.io/filament-dga-components/#ar/metric/trend-glyph) | `trend = 'up'` · `changeType = '02'` · `change = '+12%'` |
| [رمز الاتجاه الهابط](https://jodeveloper.github.io/filament-dga-components/#ar/metric/down-trend-glyph) | `trend = 'down'` · `changeType = '02'` · `change = '-8%'` |
| [مخطط مضغوط](https://jodeveloper.github.io/filament-dga-components/#ar/metric/compact-chart) | `layout = 'small'` · `data` · `trend = 'up'` |
| [بطاقة كاملة](https://jodeveloper.github.io/filament-dga-components/#ar/metric/full-card) | `icon = '↗'` · `action = '⋯'` · `footer = 'حُدّث الآن'` · `change = '+12%'` · `trend = 'up'` · `changeType = '01'` |

<a id="quote"></a>

## اقتباس

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/quote) · [طريقة الاستخدام](components.ar.md#quote) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/quote) | `size = 'lg'` |
| [صغير](https://jodeveloper.github.io/filament-dga-components/#ar/quote/small) | `size = 'sm'` |
| [خلفية بسيطة](https://jodeveloper.github.io/filament-dga-components/#ar/quote/plain) | `whiteBackground = false` |
| [مع إسناد](https://jodeveloper.github.io/filament-dga-components/#ar/quote/attributed) | `quoteTitle = 'وعد الخدمة'` · `author = 'فريق الخدمات الرقمية'` · `authorTitle = 'تجربة المستفيد'` · `avatar = 'خد'` · `cite = '#service-promise'` |

<a id="saudi-riyal"></a>

## الريال السعودي

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/saudi-riyal) · [طريقة الاستخدام](components.ar.md#saudi-riyal) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/saudi-riyal) | `tone = 'default'` · `appearance = 'plain'` |
| [صغير جدًا](https://jodeveloper.github.io/filament-dga-components/#ar/saudi-riyal/extra-small) | `size = 'xs'` |
| [كبير 2XL](https://jodeveloper.github.io/filament-dga-components/#ar/saudi-riyal/2xl) | `size = '2xl'` |
| [كبير 3XL](https://jodeveloper.github.io/filament-dga-components/#ar/saudi-riyal/3xl) | `size = '3xl'` |
| [صغير 2XS](https://jodeveloper.github.io/filament-dga-components/#ar/saudi-riyal/2xs) | `size = '2xs'` |
| [الحجم الأساسي](https://jodeveloper.github.io/filament-dga-components/#ar/saudi-riyal/base) | `size = 'base'` |
| [لون معكوس](https://jodeveloper.github.io/filament-dga-components/#ar/saudi-riyal/inverted) | `tone = 'inverted'` |
| [صغير](https://jodeveloper.github.io/filament-dga-components/#ar/saudi-riyal/small) | `size = 'sm'` |
| [كبير](https://jodeveloper.github.io/filament-dga-components/#ar/saudi-riyal/large) | `size = 'lg'` |
| [كبير جدًا](https://jodeveloper.github.io/filament-dga-components/#ar/saudi-riyal/extra-large) | `size = 'xl'` |
| [نغمة النجاح](https://jodeveloper.github.io/filament-dga-components/#ar/saudi-riyal/success) | `tone = 'success'` |
| [نغمة الخطأ](https://jodeveloper.github.io/filament-dga-components/#ar/saudi-riyal/error) | `tone = 'error'` |
| [نغمة العلامة](https://jodeveloper.github.io/filament-dga-components/#ar/saudi-riyal/brand) | `tone = 'brand'` |
| [نغمة خافتة](https://jodeveloper.github.io/filament-dga-components/#ar/saudi-riyal/muted) | `tone = 'muted'` |
| [أرقام عربية](https://jodeveloper.github.io/filament-dga-components/#ar/saudi-riyal/arabic-numerals) | `numerals = 'arab'` |
| [أرقام تلقائية](https://jodeveloper.github.io/filament-dga-components/#ar/saudi-riyal/automatic-numerals) | `numerals = 'auto'` · `value = 12345.67` |
| [مبلغ سالب](https://jodeveloper.github.io/filament-dga-components/#ar/saudi-riyal/negative) | `value = -1250.5` |
| [قيمة مكتوبة](https://jodeveloper.github.io/filament-dga-components/#ar/saudi-riyal/written-value) | `value = '1.2 مليون'` |
| [الرمز فقط](https://jodeveloper.github.io/filament-dga-components/#ar/saudi-riyal/symbol-only) | `symbolOnly = true` |
| [رمز عملة](https://jodeveloper.github.io/filament-dga-components/#ar/saudi-riyal/coin-symbol) | `symbolOnly = true` · `appearance = 'coin'` |

<a id="status-tag"></a>

## وسم الحالة

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/status-tag) · [طريقة الاستخدام](components.ar.md#status-tag) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/status-tag) | `tone = 'success'` · `status = 'subtle'` · `size = 'md'` |
| [محايد](https://jodeveloper.github.io/filament-dga-components/#ar/status-tag/neutral) | `tone = 'neutral'` |
| [خطأ](https://jodeveloper.github.io/filament-dga-components/#ar/status-tag/error) | `tone = 'error'` |
| [تحذير](https://jodeveloper.github.io/filament-dga-components/#ar/status-tag/warning) | `tone = 'warning'` |
| [معلومات](https://jodeveloper.github.io/filament-dga-components/#ar/status-tag/info) | `tone = 'info'` |
| [شفاف](https://jodeveloper.github.io/filament-dga-components/#ar/status-tag/ghost) | `status = 'ghost'` |
| [معكوس](https://jodeveloper.github.io/filament-dga-components/#ar/status-tag/inverted) | `status = 'inverted'` |
| [صغير](https://jodeveloper.github.io/filament-dga-components/#ar/status-tag/small) | `size = 'sm'` |
| [كبير](https://jodeveloper.github.io/filament-dga-components/#ar/status-tag/large) | `size = 'lg'` |

<a id="structured-list"></a>

## قائمة منظمة

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/structured-list) · [طريقة الاستخدام](components.ar.md#structured-list) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [دون تحديد الصفوف](https://jodeveloper.github.io/filament-dga-components/#ar/structured-list/no-selection) | `selectable = false` |
| [مضغوط](https://jodeveloper.github.io/filament-dga-components/#ar/structured-list/compact) | `compact = true` |
| [محتوى](https://jodeveloper.github.io/filament-dga-components/#ar/structured-list/contained) | `contained = true` |
| [من دون فواصل الصفوف](https://jodeveloper.github.io/filament-dga-components/#ar/structured-list/without-row-dividers) | `rowDivider = false` |
| [من دون فواصل الأعمدة](https://jodeveloper.github.io/filament-dga-components/#ar/structured-list/without-column-dividers) | `colDivider = false` |
| [خلايا بمحاذاة النهاية](https://jodeveloper.github.io/filament-dga-components/#ar/structured-list/end-aligned) | `columns` |
| [صف محدد](https://jodeveloper.github.io/filament-dga-components/#ar/structured-list/selected-row) | `selectable = true` · `rows` |
| [فارغ](https://jodeveloper.github.io/filament-dga-components/#ar/structured-list/empty) | `rows` · `emptyMessage = 'لم تُعثر على سجلات'` |

<a id="table"></a>

## جدول

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/table) · [طريقة الاستخدام](components.ar.md#table) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/table) | `size = 'md'` |
| [دون تحديد الصفوف](https://jodeveloper.github.io/filament-dga-components/#ar/table/no-selection) | `selectable = false` |
| [صغير](https://jodeveloper.github.io/filament-dga-components/#ar/table/small) | `size = 'sm'` |
| [كبير](https://jodeveloper.github.io/filament-dga-components/#ar/table/large) | `size = 'lg'` |
| [مخطط](https://jodeveloper.github.io/filament-dga-components/#ar/table/striped) | `striped = true` |
| [محتوى](https://jodeveloper.github.io/filament-dga-components/#ar/table/contained) | `contained = true` |
| [مضغوط](https://jodeveloper.github.io/filament-dga-components/#ar/table/compact) | `structured = true` · `compact = true` |
| [من دون فواصل الصفوف](https://jodeveloper.github.io/filament-dga-components/#ar/table/without-row-dividers) | `structured = true` · `rowDivider = false` |
| [من دون فواصل الأعمدة](https://jodeveloper.github.io/filament-dga-components/#ar/table/without-column-dividers) | `structured = true` · `colDivider = false` |
| [وضع القائمة المنظمة](https://jodeveloper.github.io/filament-dga-components/#ar/table/structured) | `structured = true` · `compact = true` · `rowDivider = false` · `colDivider = false` |
| [رأس ثابت](https://jodeveloper.github.io/filament-dga-components/#ar/table/sticky-header) | `stickyHeader = true` · `maxHeight = '240px'` |
| [قابل للتمرير](https://jodeveloper.github.io/filament-dga-components/#ar/table/scrollable) | `maxHeight = '160px'` |
| [قابل للتصفية](https://jodeveloper.github.io/filament-dga-components/#ar/table/filterable) | `columns` |
| [صف محدد](https://jodeveloper.github.io/filament-dga-components/#ar/table/selected) | `selectable = true` · `selected` |
| [أعمدة متمركزة](https://jodeveloper.github.io/filament-dga-components/#ar/table/center-aligned) | `columns` |
| [أعمدة بمحاذاة النهاية](https://jodeveloper.github.io/filament-dga-components/#ar/table/end-aligned) | `columns` |
| [فرز تصاعدي](https://jodeveloper.github.io/filament-dga-components/#ar/table/sort-ascending) | `columns` |
| [فرز تنازلي](https://jodeveloper.github.io/filament-dga-components/#ar/table/sort-descending) | `columns` |
| [مرشح نشط](https://jodeveloper.github.io/filament-dga-components/#ar/table/filter-active) | `columns` |
| [فارغ](https://jodeveloper.github.io/filament-dga-components/#ar/table/empty) | `rows` · `emptyMessage = 'لم تُعثر على طلبات'` |

<a id="tag"></a>

## وسم

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/tag) · [طريقة الاستخدام](components.ar.md#tag) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/tag) | `size = 'md'` · `shape = 'pill'` |
| [اللون الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/tag/default-tone) | `variant = 'default'` · `dismissible = true` |
| [تسمية بأيقونة فقط](https://jodeveloper.github.io/filament-dga-components/#ar/tag/icon-only) | `iconOnly = true` · `label = 'معتمد'` · `startIcon = '✓'` |
| [أساسي](https://jodeveloper.github.io/filament-dga-components/#ar/tag/primary) | `variant = 'primary'` |
| [ثانوي](https://jodeveloper.github.io/filament-dga-components/#ar/tag/secondary) | `variant = 'secondary'` |
| [مخطط](https://jodeveloper.github.io/filament-dga-components/#ar/tag/outline) | `variant = 'outline'` |
| [تحذيري](https://jodeveloper.github.io/filament-dga-components/#ar/tag/destructive) | `variant = 'destructive'` |
| [تحذيري خافت](https://jodeveloper.github.io/filament-dga-components/#ar/tag/destructive-subtle) | `variant = 'destructive-subtle'` |
| [نجاح](https://jodeveloper.github.io/filament-dga-components/#ar/tag/success) | `variant = 'success'` |
| [تحذير](https://jodeveloper.github.io/filament-dga-components/#ar/tag/warning) | `variant = 'warning'` |
| [معلومات](https://jodeveloper.github.io/filament-dga-components/#ar/tag/info) | `variant = 'info'` |
| [أساسي خافت](https://jodeveloper.github.io/filament-dga-components/#ar/tag/primary-subtle) | `variant = 'primary-subtle'` |
| [ثانوي خافت](https://jodeveloper.github.io/filament-dga-components/#ar/tag/secondary-subtle) | `variant = 'secondary-subtle'` |
| [نجاح خافت](https://jodeveloper.github.io/filament-dga-components/#ar/tag/success-subtle) | `variant = 'success-subtle'` |
| [تحذير خافت](https://jodeveloper.github.io/filament-dga-components/#ar/tag/warning-subtle) | `variant = 'warning-subtle'` |
| [معلومات خافتة](https://jodeveloper.github.io/filament-dga-components/#ar/tag/info-subtle) | `variant = 'info-subtle'` |
| [على لون](https://jodeveloper.github.io/filament-dga-components/#ar/tag/on-color) | `variant = 'on-color'` |
| [مربع](https://jodeveloper.github.io/filament-dga-components/#ar/tag/squared) | `shape = 'squared'` |
| [محدّد](https://jodeveloper.github.io/filament-dga-components/#ar/tag/outlined) | `outlined = true` |
| [قابل للإغلاق](https://jodeveloper.github.io/filament-dga-components/#ar/tag/dismissible) | `dismissible = true` · `closeLabel = 'إزالة الحالة'` |
| [صغير](https://jodeveloper.github.io/filament-dga-components/#ar/tag/small) | `size = 'sm'` |
| [كبير](https://jodeveloper.github.io/filament-dga-components/#ar/tag/large) | `size = 'lg'` |

<a id="timeline"></a>

## مخطط زمني

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/timeline) · [طريقة الاستخدام](components.ar.md#timeline) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/timeline) | `orientation = 'vertical'` · `size = 'md'` |
| [أفقي](https://jodeveloper.github.io/filament-dga-components/#ar/timeline/horizontal) | `orientation = 'horizontal'` |
| [صغير](https://jodeveloper.github.io/filament-dga-components/#ar/timeline/small) | `size = 'sm'` |
| [الحالة الافتراضية](https://jodeveloper.github.io/filament-dga-components/#ar/timeline/default-status) | `items` |
| [حالة معلومات](https://jodeveloper.github.io/filament-dga-components/#ar/timeline/info-status) | `items` |
| [خطوة تحذيرية](https://jodeveloper.github.io/filament-dga-components/#ar/timeline/warning) | `items` |
| [خطوة خطأ](https://jodeveloper.github.io/filament-dga-components/#ar/timeline/error) | `items` |
| [خطوات مكتملة](https://jodeveloper.github.io/filament-dga-components/#ar/timeline/completed) | `items` |
| [كل الحالات](https://jodeveloper.github.io/filament-dga-components/#ar/timeline/all-statuses) | `items` |

<a id="charts"></a>

## مخططات

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/charts) · [طريقة الاستخدام](components.ar.md#charts) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/charts) | `type = 'bar'` |
| [أعمدة مجمعة](https://jodeveloper.github.io/filament-dga-components/#ar/charts/grouped-bars) | `type = 'bar'` · `stacked = false` · `title = 'الطلبات حسب القناة'` · `categories` · `series` |
| [أعمدة مكدسة](https://jodeveloper.github.io/filament-dga-components/#ar/charts/stacked-bars) | `type = 'bar'` · `stacked = true` · `title = 'الطلبات حسب الحالة'` · `categories` · `series` |
| [خطّي](https://jodeveloper.github.io/filament-dga-components/#ar/charts/line) | `type = 'line'` · `area = false` · `curve = 'linear'` · `title = 'الطلبات الشهرية'` · `categories` · `series` |
| [مساحة ناعمة](https://jodeveloper.github.io/filament-dga-components/#ar/charts/smooth-area) | `type = 'line'` · `area = true` · `curve = 'smooth'` · `title = 'الطلب على الخدمة'` · `categories` · `series` |
| [دائري](https://jodeveloper.github.io/filament-dga-components/#ar/charts/pie) | `type = 'pie'` · `donut = false` · `title = 'الطلبات حسب القناة'` · `data` |
| [حلقي](https://jodeveloper.github.io/filament-dga-components/#ar/charts/donut) | `type = 'pie'` · `donut = true` · `title = 'الطلبات حسب الحالة'` · `data` |
| [لوحة العلامة](https://jodeveloper.github.io/filament-dga-components/#ar/charts/brand-palette) | `type = 'bar'` · `palette = 'brand'` · `title = 'ألوان العلامة'` · `categories` · `series` |
| [من دون وسيلة إيضاح](https://jodeveloper.github.io/filament-dga-components/#ar/charts/without-legend) | `type = 'line'` · `legend = false` · `area = false` · `title = 'اتجاه موجز'` · `categories` · `series` |

<a id="footer"></a>

## التذييل

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/footer) · [طريقة الاستخدام](components.ar.md#footer) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [تذييل داكن](https://jodeveloper.github.io/filament-dga-components/#ar/footer/dark-background) | `background = 'dark'` |
| [روابط قانونية مسطّرة](https://jodeveloper.github.io/filament-dga-components/#ar/footer/underlined-legal-links) | `items` · `legal = 'روابط قانونية'` · `meta = 'آخر تحديث: 2026'` |
| [تذييل قانوني فقط](https://jodeveloper.github.io/filament-dga-components/#ar/footer/legal-only) | احذف `items` · `legal` · `caption = 'منصة الخدمات الحكومية الرقمية'` · `meta = 'حقوق النشر محفوظة'` · `logos = 'شعار الجهة الحكومية'` |

<a id="header"></a>

## الترويسة

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/header) · [طريقة الاستخدام](components.ar.md#header) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [أيقونة بجانب النص](https://jodeveloper.github.io/filament-dga-components/#ar/header/inline-action) | `actions` |
| [أيقونة فوق النص](https://jodeveloper.github.io/filament-dga-components/#ar/header/top-action) | `actions` |
| [إجراء بأيقونة فقط](https://jodeveloper.github.io/filament-dga-components/#ar/header/icon-only) | `actions` |
| [أيقونات بسيطة ومؤطّرة](https://jodeveloper.github.io/filament-dga-components/#ar/header/submenu-icons) | `items` |
| [ترويسة بعرض كامل](https://jodeveloper.github.io/filament-dga-components/#ar/header/full-width) | `fullWidth = true` |
| [تنقل متداخل](https://jodeveloper.github.io/filament-dga-components/#ar/header/nested-navigation) | `items` |
| [قائمة تنقل فرعية داكنة](https://jodeveloper.github.io/filament-dga-components/#ar/header/dark-submenu) | `background = 'dark'` · `items` |

<a id="logo-placeholder"></a>

## موضع الشعار

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/logo-placeholder) · [طريقة الاستخدام](components.ar.md#logo-placeholder) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/logo-placeholder) | `size = 'sm'` · `layout = 'side'` |
| [شعار متوسط](https://jodeveloper.github.io/filament-dga-components/#ar/logo-placeholder/medium) | `size = 'md'` · `label = 'منصة الخدمات'` |
| [شعار كبير](https://jodeveloper.github.io/filament-dga-components/#ar/logo-placeholder/large) | `size = 'lg'` · `label = 'منصة الخدمات الرقمية'` |
| [شعار رأسي](https://jodeveloper.github.io/filament-dga-components/#ar/logo-placeholder/stacked) | `layout = 'top'` · `label = 'بوابة الخدمات'` |
| [علامة مخصصة](https://jodeveloper.github.io/filament-dga-components/#ar/logo-placeholder/custom-mark) | `mark = 'DGA'` · `label = 'بوابة حكومية'` |
| [شعار رأسي كبير](https://jodeveloper.github.io/filament-dga-components/#ar/logo-placeholder/large-stacked) | `size = 'lg'` · `layout = 'top'` · `label = 'منصة الخدمات الوطنية'` |

<a id="second-nav-header"></a>

## شريط التنقل الثانوي

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/second-nav-header) · [طريقة الاستخدام](components.ar.md#second-nav-header) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [خلفية أساسية](https://jodeveloper.github.io/filament-dga-components/#ar/second-nav-header/primary-background) | `background = 'primary'` |
| [تنقل ثانوي بعرض كامل](https://jodeveloper.github.io/filament-dga-components/#ar/second-nav-header/full-width) | `fullWidth = true` |
| [بدون فاصل](https://jodeveloper.github.io/filament-dga-components/#ar/second-nav-header/without-divider) | `divider = false` |
| [روابط مع أيقونات](https://jodeveloper.github.io/filament-dga-components/#ar/second-nav-header/icon-links) | `items` |
| [تنقل أساسي بعرض كامل](https://jodeveloper.github.io/filament-dga-components/#ar/second-nav-header/primary-full-width) | `background = 'primary'` · `fullWidth = true` · `divider = false` |

<a id="sidebar"></a>

## شريط جانبي

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/sidebar) · [طريقة الاستخدام](components.ar.md#sidebar) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/sidebar) | `side = 'start'` · `variant = 'sidebar'` · `size = 'md'` |
| [شريط جانبي عائم](https://jodeveloper.github.io/filament-dga-components/#ar/sidebar/floating) | `variant = 'floating'` |
| [شريط جانبي داخلي](https://jodeveloper.github.io/filament-dga-components/#ar/sidebar/inset) | `variant = 'inset'` |
| [شريط جانبي ثابت](https://jodeveloper.github.io/filament-dga-components/#ar/sidebar/no-collapse) | `collapsible = 'none'` |
| [شريط جانبي خارج اللوحة](https://jodeveloper.github.io/filament-dga-components/#ar/sidebar/offcanvas) | `collapsible = 'offcanvas'` |
| [شريط جانبي في الجهة النهائية](https://jodeveloper.github.io/filament-dga-components/#ar/sidebar/end-side) | `side = 'end'` |
| [عناصر قائمة مدمجة](https://jodeveloper.github.io/filament-dga-components/#ar/sidebar/compact) | `size = 'sm'` |
| [عناصر قائمة كبيرة](https://jodeveloper.github.io/filament-dga-components/#ar/sidebar/spacious) | `size = 'lg'` |
| [قائمة متداخلة](https://jodeveloper.github.io/filament-dga-components/#ar/sidebar/nested-menu) | `items` |
| [شريط مطوي مبدئيًا](https://jodeveloper.github.io/filament-dga-components/#ar/sidebar/collapsed) | `defaultOpen = false` |
| [نقطة توقف متجاوبة](https://jodeveloper.github.io/filament-dga-components/#ar/sidebar/responsive) | `mobileBreakpoint = 1024` |
| [اختصار لوحة مفاتيح مخصص](https://jodeveloper.github.io/filament-dga-components/#ar/sidebar/custom-shortcut) | `keyboardShortcut = 'm'` |

<a id="dga-provider"></a>

## المزود

[المثال الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/dga-provider) · [طريقة الاستخدام](components.ar.md#dga-provider) · [الفهرس](#index)

| جرّب النمط | الإعدادات |
| --- | --- |
| [الإعداد الافتراضي](https://jodeveloper.github.io/filament-dga-components/#ar/dga-provider) | `dir = 'rtl'` |
| [الأخضر السعودي](https://jodeveloper.github.io/filament-dga-components/#ar/dga-provider/sa-green-theme) | `theme = 'sa-green'` |
| [عنصر article](https://jodeveloper.github.io/filament-dga-components/#ar/dga-provider/article-root) | `as = 'article'` |
| [عنصر aside](https://jodeveloper.github.io/filament-dga-components/#ar/dga-provider/aside-root) | `as = 'aside'` |
| [عنصر nav](https://jodeveloper.github.io/filament-dga-components/#ar/dga-provider/nav-root) | `as = 'nav'` |
| [عنصر header](https://jodeveloper.github.io/filament-dga-components/#ar/dga-provider/header-root) | `as = 'header'` |
| [عنصر footer](https://jodeveloper.github.io/filament-dga-components/#ar/dga-provider/footer-root) | `as = 'footer'` |
| [عنصر span](https://jodeveloper.github.io/filament-dga-components/#ar/dga-provider/span-root) | `as = 'span'` |
| [المظهر الفاتح](https://jodeveloper.github.io/filament-dga-components/#ar/dga-provider/light-mode) | `mode = 'light'` |
| [الوضع الداكن](https://jodeveloper.github.io/filament-dga-components/#ar/dga-provider/dark-mode) | `mode = 'dark'` |
| [سمة العلامة البنفسجية](https://jodeveloper.github.io/filament-dga-components/#ar/dga-provider/lavender-theme) | `theme = 'lavender'` |
| [سمة العلامة الرمادية](https://jodeveloper.github.io/filament-dga-components/#ar/dga-provider/gray-theme) | `theme = 'gray'` |
| [سمة العلامة الذهبية](https://jodeveloper.github.io/filament-dga-components/#ar/dga-provider/gold-theme) | `theme = 'gold'` |
| [سمة العلامة الخضراء](https://jodeveloper.github.io/filament-dga-components/#ar/dga-provider/success-theme) | `theme = 'success'` |
| [سمة العلامة المعلوماتية](https://jodeveloper.github.io/filament-dga-components/#ar/dga-provider/info-theme) | `theme = 'info'` |
| [سمة العلامة التحذيرية](https://jodeveloper.github.io/filament-dga-components/#ar/dga-provider/warning-theme) | `theme = 'warning'` |
| [سمة العلامة التحذيرية الحمراء](https://jodeveloper.github.io/filament-dga-components/#ar/dga-provider/error-theme) | `theme = 'error'` |
| [عنصر جذر من نوع قسم](https://jodeveloper.github.io/filament-dga-components/#ar/dga-provider/section-root) | `as = 'section'` |
| [مزود بنفسجي داكن](https://jodeveloper.github.io/filament-dga-components/#ar/dga-provider/dark-lavender) | `mode = 'dark'` · `theme = 'lavender'` |

</div>
