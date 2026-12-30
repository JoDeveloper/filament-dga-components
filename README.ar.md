<div dir="rtl" lang="ar">

# مكوّنات Filament DGA

**العربية** · [English](README.md)

طبّق مظهر كود المنصات على لوحة Filament 5 الحالية باستخدام <span dir="ltr">`->full()`</span>. احتفظ بأسماء مكوّنات Filament وأسطر الاستيراد وقواعد التحقّق كما هي. تدعم الحزمة العربية والإنجليزية والكتابة من اليمين إلى اليسار والوضعين الفاتح والداكن.

<a id="online-demo"></a>

[دليل التثبيت](https://jodeveloper.github.io/filament-dga-components/#ar/installation) · [معاينة اللوحة](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar) · [تجربة المكوّنات](https://jodeveloper.github.io/filament-dga-components/#ar/button) · [التوثيق](docs/README.ar.md)

[![أحدث إصدار مستقر على Packagist](https://img.shields.io/packagist/v/filament-dga/filament-dga-components)](https://packagist.org/packages/filament-dga/filament-dga-components)
[![إجمالي التنزيلات على Packagist](https://img.shields.io/packagist/dt/filament-dga/filament-dga-components)](https://packagist.org/packages/filament-dga/filament-dga-components/stats)
[![ترخيص MIT](https://img.shields.io/packagist/l/filament-dga/filament-dga-components)](https://github.com/JoDeveloper/filament-dga-components/blob/main/LICENSE)
[![حالة فحوص الحزمة على فرع main في GitHub Actions](https://github.com/JoDeveloper/filament-dga-components/actions/workflows/tests.yml/badge.svg?branch=main)](https://github.com/JoDeveloper/filament-dga-components/actions/workflows/tests.yml)

<a id="quick-start"></a>

## البداية السريعة

تحتاج إلى لوحة Filament تعمل على <span dir="ltr">PHP 8.3</span> أو أحدث، وLaravel بإصدار 12 أو 13، و<span dir="ltr">Filament 5.12.7</span> أو أحدث، و<span dir="ltr">Livewire 4.4.9</span> أو أحدث. [الإصدارات المدعومة](docs/installation.ar.md#requirements)

<a id="install-in-an-existing-filament-application"></a>

### ١. ثبّت الحزمة

شغّل الأمرين التاليين من مجلّد مشروع Laravel.

<div dir="ltr">

```sh
composer require filament-dga/filament-dga-components
php artisan filament-dga:install --no-interaction
```

</div>

ينشر أمر التثبيت ملفات التنسيق والبرامج النصية والخطوط. لن تحتاج إلى تشغيل npm.

<a id="dga-panel-theme"></a>
<a id="enable-the-theme"></a>
<a id="register-the-panel-plugin"></a>

### ٢. سجّل الإضافة مرة واحدة

افتح ملف مزوّد اللوحة في مجلّد <span dir="ltr">`app/Providers/Filament/`</span>. اسمه عادةً <span dir="ltr">`AdminPanelProvider.php`</span>. أضف سطر الاستيراد التالي في أعلى الملف.

<div dir="ltr">

```php
use FilamentDga\FilamentDgaPlugin;
```

</div>

داخل دالة <span dir="ltr">`panel()`</span>، أضف السطر التالي **قبل** <span dir="ltr">`return $panel`</span>. إذا سبق أن سجّلت الإضافة، عدّل السطر الموجود.

<div dir="ltr">

```php
$panel->plugin(FilamentDgaPlugin::make()->full());
```

</div>

### ٣. افتح أحد الموارد الموجودة في لوحتك

حدّث الصفحة وتحقّق من مظهر القائمة الجانبية وعناوين الجدول وحقول النموذج وزر الحفظ. ستظهر جميعها بسمة DGA، وتحتفظ اللوحات الأخرى بمظهرها.

احتفظ بأسماء مكوّنات Filament المعتادة. مثلًا، تظهر الحقول التالية بسمة DGA تلقائيًا.

<div dir="ltr">

```php
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;

// داخل مخطط النموذج الحالي
TextInput::make('name')->required(),
Select::make('status')->options(['draft' => 'مسودة', 'live' => 'منشور']),
Toggle::make('published'),
FileUpload::make('attachment'),
```

</div>

يعرض `Select` قائمة منسدلة بسمة DGA، ويعرض `FileUpload` منطقة لسحب الملفات وزرًا لاختيارها. وتستخدم مرشّحات الجداول والأعمدة القابلة للتعديل القائمة نفسها. [أمثلة القائمة المنسدلة ورفع الملفات](https://jodeveloper.github.io/filament-dga-components/#ar/examples)، أو [استخدام قائمة المتصفح](docs/panel-theme.ar.md#existing-form-controls).

تظهر مربعات الاختيار ومفاتيح التبديل وأشرطة التمرير وحقول رمز التحقق بتنسيق DGA أيضًا. يحتفظ Filament بإعدادات البحث والتحقق والقيم المحفوظة. وتحتفظ حقول الصور الشخصية وتخطيطات الرفع المخصصة بمظهرها.

اترك حقول `DatePicker` و`DateTimePicker` و`TimePicker` كما هي. في وضع `->full()`، يمكنك التبديل بين **التقويم الميلادي والهجري**. يتيح حقل التاريخ والوقت ضبط الساعة أيضًا، ويعرض حقل الوقت الساعة وحدها. يظلّ Filament مسؤولًا عن التحقق من البيانات وحفظها.

[جرّب الحقول الثلاثة](https://jodeveloper.github.io/filament-dga-components/#ar/examples)

[![لوحة طلبات الخدمات بالعربية مع سمة DGA ومرشّحات للحالة وجدول يدعم البحث](docs/panel-theme-ar.png)](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar)

<a id="choose-a-plugin-mode"></a>

### اختيار وضع الإضافة

اختر **وضعًا واحدًا** لكل لوحة. استخدم <span dir="ltr">`->full()`</span> لتفعيل السمة والمكوّنات معًا. عند استدعاء <span dir="ltr">`make()`</span> وحدها، تعمل الإضافة بوضع <span dir="ltr">`->componentsOnly()`</span>.

| الوضع | مكوّنات Filament الأصلية | التنقّل وتخطيط اللوحة | مكوّنات DGA الإضافية |
| --- | --- | --- | --- |
| **<span dir="ltr">`->full()`</span>** | سمة DGA والقوائم المنسدلة ورفع الملفات وحقول التاريخ والوقت | السمة الكاملة | نعم |
| <span dir="ltr">`->panelTheme()`</span> | السمة الكاملة | السمة الكاملة | لا |
| <span dir="ltr">`->theme()`</span> | تنسيق أساسي | دون تغيير | نعم |
| <span dir="ltr">`->componentsOnly()`</span> | دون تغيير | دون تغيير | نعم |

<a id="individual-components"></a>

## متى تحتاج إلى مكوّن من الحزمة؟

استخدم مكوّنًا من الحزمة عندما تحتاج إلى ميزة إضافية. مثلًا، يتيح لك [`DgaDatePicker`](docs/components.ar.md#date-picker) عرض التقويم الهجري مع حفظ التاريخ بصيغة <span dir="ltr">`Y-m-d`</span>.

<div dir="ltr">

```php
use FilamentDga\Components\DgaDatePicker;

// داخل مخطط النموذج
DgaDatePicker::make('start_date')->calendar('hijri'),
```

</div>

[المكوّنات السبعون](docs/components.ar.md) · [سمة اللوحة وألوانها](docs/panel-theme.ar.md) · [إعداد Blade](docs/installation.ar.md#blade) · [أمثلة Livewire](docs/examples.ar.md#livewire)

<a id="updates-and-support"></a>

## التحديث والدعم

إذا كنت تستخدم Laravel 12 مع PHP 8.6، [فحدّث الحزمة إلى الإصدار v0.1.15 أو أحدث](docs/installation.ar.md#updates) لمعالجة أخطاء بدء الجلسة وتنبيهات `spl_object_hash()` المتكررة من حاوية الخدمات. يمكنك الإبقاء على مشغّل الجلسات الحالي.

إذا كنت تحدّث الحزمة من إصدار أقدم من <span dir="ltr">`v0.1.13`</span>، فشغّل <span dir="ltr">`php artisan filament:assets`</span> لنشر أحدث عناصر التحكم في الوضع الكامل. إذا بقي مظهر اللوحة كما هو، راجع [دليل حلّ المشكلات](docs/README.ar.md#troubleshooting).

[خطوات التحديث](docs/installation.ar.md#updates) · [سجلّ التغييرات](CHANGELOG.ar.md) · [إمكانية الوصول](docs/accessibility.ar.md) · [المساهمة](CONTRIBUTING.ar.md) · [الأمان](SECURITY.ar.md) · [ترخيص MIT](LICENSE)

هذه حزمة مجتمعية مستقلة لا تتبع هيئة الحكومة الرقمية السعودية. استخدام الحزمة لا يمنحك اعتماد الهيئة أو شهادة امتثال لمعايير WCAG.

<a id="official-sources"></a>

<details>
<summary>المراجع الرسمية لهيئة الحكومة الرقمية</summary>

| الموضوع | مرجع هيئة الحكومة الرقمية |
| --- | --- |
| مبادئ تصميم الخدمات الحكومية | [دليل كود المنصات، الصفحتان 7 و10](https://dga.gov.sa/sites/default/files/2024-11/دليل%20كود%20المنصات%20نظام%20التصميم%20الموحد%20للمملكة%20العربية%20السعودية-V1.0%20.pdf#page=7) |
| متطلبات المستوى AA من إرشادات WCAG 2.2 وأمثلة تطبيقية | [سياسة الإتاحة الرقمية](https://dga.gov.sa/en/digital-accessibility-policy) · [دليل التطبيق](https://dga.gov.sa/sites/default/files/2024-05/Guideline%20For%20Web%20Accessibility%20of%20Digital%20Channels%20Content%20to%20Serve%20People%20with%20Disabilities%20and%20the%20Elderly-V2.0_0.pdf#page=6) |
| المواقع الرسمية وتصريح عرض الختم الرقمي | [هيئة الحكومة الرقمية](https://dga.gov.sa/en) · [طلب إصدار ختم رقمي](https://dga.gov.sa/en/listing-services/issue-digital-stamp) |

</details>

</div>
