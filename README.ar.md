<div dir="rtl" lang="ar">

# مكوّنات Filament DGA

[![أحدث إصدار مستقر على Packagist](https://img.shields.io/packagist/v/filament-dga/filament-dga-components)](https://packagist.org/packages/filament-dga/filament-dga-components)
[![إجمالي التنزيلات على Packagist](https://img.shields.io/packagist/dt/filament-dga/filament-dga-components)](https://packagist.org/packages/filament-dga/filament-dga-components/stats)
[![ترخيص MIT](https://img.shields.io/packagist/l/filament-dga/filament-dga-components)](https://github.com/JoDeveloper/filament-dga-components/blob/main/LICENSE)
[![حالة فحوص الحزمة على فرع main في GitHub Actions](https://github.com/JoDeveloper/filament-dga-components/actions/workflows/tests.yml/badge.svg?branch=main)](https://github.com/JoDeveloper/filament-dga-components/actions/workflows/tests.yml)

[![إصدارات PHP المدعومة (^8.3)](https://img.shields.io/badge/dynamic/json?url=https%3A%2F%2Fraw.githubusercontent.com%2FJoDeveloper%2Ffilament-dga-components%2Fmain%2Fcomposer.json&query=%24.require%5B%22php%22%5D&label=PHP&color=535A96)](docs/installation.ar.md#requirements)
[![إصدارات Laravel المدعومة (^12.0 أو ^13.0)](https://img.shields.io/badge/dynamic/json?url=https%3A%2F%2Fraw.githubusercontent.com%2FJoDeveloper%2Ffilament-dga-components%2Fmain%2Fcomposer.json&query=%24.require%5B%22illuminate%2Fsupport%22%5D&label=Laravel&color=C63226)](docs/installation.ar.md#requirements)
[![إصدارات Filament المدعومة (^5.12.7)](https://img.shields.io/badge/dynamic/json?url=https%3A%2F%2Fraw.githubusercontent.com%2FJoDeveloper%2Ffilament-dga-components%2Fmain%2Fcomposer.json&query=%24.require%5B%22filament%2Ffilament%22%5D&label=Filament&color=995700)](docs/installation.ar.md#requirements)
[![إصدارات Livewire المدعومة (^4.4.9)](https://img.shields.io/badge/dynamic/json?url=https%3A%2F%2Fraw.githubusercontent.com%2FJoDeveloper%2Ffilament-dga-components%2Fmain%2Fcomposer.json&query=%24.require%5B%22livewire%2Flivewire%22%5D&label=Livewire&color=A8285C)](docs/installation.ar.md#requirements)

طبّق **[سمة DGA للوحة Filament](#dga-panel-theme)** على لوحتك الحالية أو أنشئ صفحاتك باستخدام **[70 مكوّنًا](docs/components.ar.md)** تدعم Filament وBlade وLivewire. يدعم الخياران العربية والإنجليزية والكتابة من اليمين إلى اليسار والوضع الداكن.

| المعاينة عبر الإنترنت | العربية | English |
| --- | --- | --- |
| استكشف 70 مكوّنًا و[676 نمطًا وحالة](docs/variants.ar.md) | [معرض المكوّنات](https://jodeveloper.github.io/filament-dga-components/#ar/button) | [Component explorer](https://jodeveloper.github.io/filament-dga-components/) |
| قارن سمة DGA بمظهر لوحة Filament الافتراضي | [سمة اللوحة](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar) | [Panel theme](https://jodeveloper.github.io/filament-dga-components/panel-theme.html) |

في **المعاينة التفاعلية**، يمكنك تغيير لغة المثال واتجاه الكتابة كلًّا على حدة. [شغّل المعرضين دون اتصال](CONTRIBUTING.ar.md#offline-demo).

[تفعيل سمة اللوحة](#dga-panel-theme) · [البدء بالمكوّنات](#quick-start) · [جميع المكوّنات](docs/components.ar.md) · [التوثيق](docs/README.ar.md) · [المصادر الرسمية](#official-sources) · [English](README.md)

**مشروع مجتمعي مستقل وغير رسمي.** لا تتبع هذه الحزمة هيئة الحكومة الرقمية السعودية، ولم تصدرها الهيئة أو تعتمدها.

<a id="official-sources"></a>

## المصادر الرسمية

1. يتناول [دليل كود المنصات، الإصدار 1.0](https://dga.gov.sa/sites/default/files/2024-11/دليل%20كود%20المنصات%20نظام%20التصميم%20الموحد%20للمملكة%20العربية%20السعودية-V1.0%20.pdf#page=7) في الصفحتين 7 و10 اتساق الواجهات الحكومية وشمولها لجميع المستخدمين.
2. تتبنّى [سياسة الإتاحة الرقمية لهيئة الحكومة الرقمية](https://dga.gov.sa/en/digital-accessibility-policy) المستوى AA من إرشادات WCAG 2.2. ويشرح [دليل إتاحة محتوى القنوات الرقمية](https://dga.gov.sa/sites/default/files/2024-05/Guideline%20For%20Web%20Accessibility%20of%20Digital%20Channels%20Content%20to%20Serve%20People%20with%20Disabilities%20and%20the%20Elderly-V2.0_0.pdf#page=6) كيفية تطبيق المعايير.
3. يوضّح [موقع هيئة الحكومة الرقمية](https://dga.gov.sa/en) كيفية التعرّف على المواقع الحكومية الرسمية. لطلب ختم، استخدم [خدمة إصدار الختم الرقمي](https://dga.gov.sa/en/listing-services/issue-digital-stamp).

<a id="dga-panel-theme"></a>

## سمة DGA للوحة Filament

احتفظ بموارد Filament ونماذجها وجداولها وإجراءاتها الحالية. سجّل السمة مرة واحدة في مزوّد اللوحة لتنسيق قوائم التنقّل والإحصاءات والحقول والأزرار ونوافذ الحوار والإشعارات. تحمّل اللوحة ملف تنسيق مستقلًا وخطوطًا محلية دون تحميل برمجيات مكوّنات DGA.

[جرّب اللوحة بالعربية](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar) · [Try the panel in English](https://jodeveloper.github.io/filament-dga-components/panel-theme.html) · [الألوان والإعدادات](docs/panel-theme.ar.md)

[![لوحة طلبات الخدمات بالعربية مع سمة DGA في الوضع الداكن، وتضم مرشّحات للحالة وإحصاءات وجدولًا يدعم البحث](docs/panel-theme-ar.png)](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar)

عطّل **سمة DGA** وأعد تفعيلها لمقارنة الشاشة نفسها بمظهر Filament الافتراضي. اختر الوضع **الفاتح** أو **الداكن** أو إعداد **النظام**. تبقى الطلبات التجريبية داخل متصفّحك.

<a id="enable-the-theme"></a>

### تفعيل السمة

**متاحة منذ [الإصدار v0.1.7](https://packagist.org/packages/filament-dga/filament-dga-components#v0.1.7).** نفّذ الأمرين التاليين من مجلّد مشروع Laravel لتثبيت الحزمة أو الانتقال من النسخة التجريبية إلى الإصدار المستقر.

<div dir="ltr">

```sh
composer require "filament-dga/filament-dga-components:^0.1.7"
php artisan filament-dga:install
```

</div>

في مزوّد اللوحة، استورد الإضافة ثم سجّلها داخل دالة <span dir="ltr">`panel()`</span> قبل إرجاع <span dir="ltr">`$panel`</span>. إذا كانت الإضافة مسجّلة مسبقًا، فعدّل الاستدعاء الحالي.

<div dir="ltr">

```php
use FilamentDga\FilamentDgaPlugin;

// داخل دالة panel()
$panel->plugin(FilamentDgaPlugin::make()->panelTheme());
```

</div>

تتبع السمة إعدادات Filament للغة واتجاه الكتابة والوضع الداكن. تحتفظ اللوحات الأخرى بمظهرها، ولا تحتاج إلى تشغيل npm.

## المزايا

| المجال | ما يمكنك فعله |
| --- | --- |
| النماذج | تحقّق من قيم الحقول، وابحث في السجلات، وارفع الملفات، وأضف حقولًا لرموز التحقّق لمرة واحدة والتقييمات و[الوسوم](docs/notifications-and-tags.ar.md#validate-tags-in-filament). |
| التواريخ والعملات | اعرض التواريخ بالهجري أو الميلادي، وتحقّق من نطاقاتها، ونسّق المبالغ [بالريال السعودي](docs/components.ar.md#saudi-riyal) بأرقام عربية أو لاتينية. |
| البحث والتصفية | رتّب [الأوامر](docs/commands-and-sliders.ar.md#filter-commands) حسب صلتها بالبحث، وصفِّ النتائج، واضبط [أشرطة اختيار النطاق](docs/commands-and-sliders.ar.md#start-with-a-range) لدعم اللمس ولوحة المفاتيح. |
| الإجراءات والتنبيهات | اطلب [تأكيد الإجراء](docs/examples.ar.md#confirm-an-action)، واعرض تقدّم العملية أو تنبيهًا ضمن الصفحة، ونظّم [الإشعارات المنبثقة في قوائم انتظار منفصلة](docs/notifications-and-tags.ar.md). |
| التنقّل | أنشئ ترويسات وأشرطة جانبية ومسارات تنقّل وتبويبات. افتح [القوائم واللوحات الجانبية ونوافذ الحوار](docs/overlays.ar.md) بلوحة المفاتيح. عند الإغلاق، يعود التركيز إلى العنصر الذي فتحها. |
| التقارير | اجمع مؤشرات الأداء والمخططات الزمنية و[الرسوم البيانية](docs/components.ar.md#charts). أضف أعمدة الحالة والمرشّحات وعناصر قوائم المعلومات إلى [موارد Filament](docs/php-api.ar.md#confirm-an-action). |

<details>
<summary>تصفّح المكوّنات السبعين حسب الفئة</summary>

**حقول النماذج**

[مربع اختيار](docs/components.ar.md#checkbox) ·
[شريحة](docs/components.ar.md#chip) ·
[منتقي التاريخ](docs/components.ar.md#date-picker) ·
[منتقي نطاق التاريخ](docs/components.ar.md#date-range-picker) ·
[قائمة منسدلة](docs/components.ar.md#dropdown) ·
[مجموعة الحقل](docs/components.ar.md#field) ·
[رفع الملفات](docs/components.ar.md#file-upload) ·
[رمز تحقق](docs/components.ar.md#input-otp) ·
[حقل رقمي](docs/components.ar.md#number-input) ·
[زر اختيار](docs/components.ar.md#radio) ·
[تقييم](docs/components.ar.md#rating) ·
[مربع بحث](docs/components.ar.md#search-box) ·
[قائمة اختيار](docs/components.ar.md#select) ·
[شريط تمرير](docs/components.ar.md#slider) ·
[مفتاح تبديل](docs/components.ar.md#switch) ·
[حقل الوسوم](docs/components.ar.md#tag-input) ·
[حقل نصي](docs/components.ar.md#text-input) ·
[منطقة نصية](docs/components.ar.md#textarea)

**الأزرار والإجراءات**

[زر](docs/components.ar.md#button) ·
[مبدل المحتوى](docs/components.ar.md#content-switcher) ·
[زر عائم](docs/components.ar.md#floating-button) ·
[رابط](docs/components.ar.md#link) ·
[زر تبديل](docs/components.ar.md#toggle)

**التنقّل**

[أكورديون](docs/components.ar.md#accordion) ·
[مسار تنقل](docs/components.ar.md#breadcrumb) ·
[معرض متحرك](docs/components.ar.md#carousel) ·
[عنصر قابل للطي](docs/components.ar.md#collapsible) ·
[ترقيم صفحات](docs/components.ar.md#pagination) ·
[مؤشر خطوات](docs/components.ar.md#progress-indicator) ·
[منطقة تمرير](docs/components.ar.md#scroll-area) ·
[تبويبات](docs/components.ar.md#tabs)

**النوافذ والقوائم**

[لوحة أوامر](docs/components.ar.md#command) ·
[لوح جانبي](docs/components.ar.md#drawer) ·
[قائمة إجراءات](docs/components.ar.md#dropdown-menu) ·
[لوح تصفية](docs/components.ar.md#filtration) ·
[شريط قوائم](docs/components.ar.md#menubar) ·
[نافذة حوار](docs/components.ar.md#modal) ·
[لوح منبثق](docs/components.ar.md#popover) ·
[قائمة منزلقة](docs/components.ar.md#slideout-menu)

**التنبيهات وحالات الانتظار**

[حالة فارغة](docs/components.ar.md#empty-state) ·
[تنبيه مضمن](docs/components.ar.md#inline-alert) ·
[إشعار](docs/components.ar.md#notification) ·
[إشعار منبثق](docs/components.ar.md#notification-toast) ·
[مؤشر تقدم](docs/components.ar.md#progress) ·
[هيكل تحميل](docs/components.ar.md#skeleton) ·
[مؤشر تحميل](docs/components.ar.md#spinner) ·
[تلميح](docs/components.ar.md#tooltip)

**عرض البيانات**

[نسبة الأبعاد](docs/components.ar.md#aspect-ratio) ·
[صورة رمزية](docs/components.ar.md#avatar) ·
[بطاقة](docs/components.ar.md#card) ·
[مقتطف كود](docs/components.ar.md#code-snippet) ·
[قائمة وصف](docs/components.ar.md#description-list) ·
[ختم رقمي](docs/components.ar.md#digital-stamp) ·
[فاصل](docs/components.ar.md#divider) ·
[قائمة](docs/components.ar.md#list) ·
[مؤشر أداء](docs/components.ar.md#metric) ·
[اقتباس](docs/components.ar.md#quote) ·
[الريال السعودي](docs/components.ar.md#saudi-riyal) ·
[وسم الحالة](docs/components.ar.md#status-tag) ·
[قائمة منظمة](docs/components.ar.md#structured-list) ·
[جدول](docs/components.ar.md#table) ·
[وسم](docs/components.ar.md#tag) ·
[مخطط زمني](docs/components.ar.md#timeline)

**الرسوم البيانية**

[مخططات](docs/components.ar.md#charts)

**هيكل الصفحة**

[التذييل](docs/components.ar.md#footer) ·
[الترويسة](docs/components.ar.md#header) ·
[موضع الشعار](docs/components.ar.md#logo-placeholder) ·
[شريط التنقل الثانوي](docs/components.ar.md#second-nav-header) ·
[شريط جانبي](docs/components.ar.md#sidebar)

**اللغة والمظهر**

[المزود](docs/components.ar.md#dga-provider)

</details>

<a id="quick-start"></a>

## البداية السريعة

<a id="install-in-an-existing-filament-application"></a>

### التثبيت

استخدم PHP 8.3 أو أحدث مع Laravel 12 أو 13 وFilament 5.12.7 فأحدث وLivewire 4.4.9 فأحدث. راجع [المتطلبات الكاملة](docs/installation.ar.md#requirements).

من مجلد تطبيق Laravel، ثبّت الحزمة من [Packagist](https://packagist.org/packages/filament-dga/filament-dga-components) وانشر ملفات الواجهة.

<div dir="ltr">

```sh
composer require filament-dga/filament-dga-components
php artisan filament-dga:install
```

</div>

يكتشف Laravel الحزمة تلقائيًا. ينشر أمر التثبيت ملفات CSS وJavaScript الجاهزة والخطوط، فلا تحتاج إلى تشغيل npm.

إذا أفادتك الحزمة، يمكنك [إضافة نجمة إلى المشروع على GitHub](https://github.com/JoDeveloper/filament-dga-components). عند ظهور السؤال، اضغط Enter لتخطّيه أو اختر Yes لفتح المستودع.

<a id="register-the-panel-plugin"></a>

### تسجيل الإضافة

استورد صنف الإضافة في مزوّد اللوحة، ثم استدعِ <span dir="ltr">`plugin()`</span> على اللوحة الحالية قبل إرجاعها من دالة <span dir="ltr">`panel()`</span>.

<div dir="ltr">

```php
use FilamentDga\FilamentDgaPlugin;

$panel->plugin(FilamentDgaPlugin::make());
```

</div>

لتنسيق اللوحة بالكامل مع الاحتفاظ بعناصر Filament الأصلية، اتبع [خطوات تفعيل سمة اللوحة](#dga-panel-theme).

إذا كانت الصفحة خارج لوحة Filament، فتجاوز خطوة التسجيل واستخدم [قالب Blade المستقل](docs/installation.ar.md#blade).

<a id="add-a-field"></a>

### إنشاء نموذج

أضف أسطر الاستيراد إلى أعلى ملف المورد في Filament، ثم عرّف الحقول داخل دالة <span dir="ltr">`form()`</span>.

<div dir="ltr">

```php
use Filament\Schemas\Schema;
use FilamentDga\Components\DgaDatePicker;
use FilamentDga\Components\DgaTextInput;

public static function form(Schema $schema): Schema
{
    return $schema->components([
        DgaTextInput::make('name')
            ->label('اسم المستفيد')
            ->required()
            ->maxLength(255),

        DgaDatePicker::make('requested_on')
            ->label('التاريخ المطلوب')
            ->calendar('hijri')
            ->required(),
    ]);
}
```

</div>

يعرض الحقل التاريخ بالهجري ويُرجع قيمته بالميلادي بصيغة `Y-m-d`. استخدم <span dir="ltr">`->calendar('gregorian')`</span> لعرض التاريخ الميلادي مع بقاء صيغة التخزين كما هي.

استخدم الدوال المجهولة لتغيير تسميات الحقول والتحكّم في ظهورها أثناء تعبئة النموذج، أو [لمعاينة قيمة حقل](docs/examples.ar.md#reactive-preview). يوضّح [فهرس دوال PHP](docs/php-api.ar.md#methods) الصنف الأساسي في Filament وطرق إعداد كل مكوّن.

## استخدام Blade وLivewire

في [قالب Blade مستقل](docs/installation.ar.md#blade)، ضع <span dir="ltr">`@dgaStyles`</span> داخل <span dir="ltr">`<head>`</span> وأضف <span dir="ltr">`@dgaScripts`</span> قبل <span dir="ltr">`@livewireScripts`</span>. يحمّل Livewire مكتبة Alpine تلقائيًا.

لمعاينة الاسم أثناء تعبئة النموذج، عرّف الخاصية <span dir="ltr">`public string $name = '';`</span> في صنف مكوّن Livewire، ثم استخدم القالب التالي.

<div dir="ltr">

```blade
<x-dga::dga-provider locale="ar" dir="rtl">
    <x-dga::text-input
        label="اسم المستفيد"
        wire:model.blur="name"
    />

    <x-dga::tag>{{ $name ?: 'لم تُدخل اسمًا بعد' }}</x-dga::tag>
</x-dga::dga-provider>
```

</div>

أدخل اسمًا واضغط مفتاح `Tab`. يرسل الحقل التحديث عند انتقال التركيز إلى عنصر آخر. يعرض الوسم الاسم داخل المكوّن الأب دون إرسال طلب إضافي إلى الخادم.

عند استخدام [نموذج HTML عادي](docs/examples.ar.md#blade)، ضع `name="name"` بدلًا من `wire:model.blur` وتحقّق من القيمة المرسلة على الخادم.

<a id="language-and-appearance"></a>

## اللغة والمظهر

تفتح صفحات التوثيق و[معرض المكوّنات](CONTRIBUTING.ar.md#set-up-the-workbench) بالإنجليزية افتراضيًا. تتبع الحزمة اللغة المحددة في Laravel. اضبط `lang` و`dir` في الصفحة بما يناسب المحتوى. استخدم `ar` مع `rtl` للعربية، و`en` مع `ltr` للإنجليزية.

![نموذج طلب ترخيص بالحقول نفسها، بالعربية في الوضع الفاتح على اليمين وبالإنجليزية في الوضع الداكن على اليسار](docs/preview.png)

### تحديد نطاق التنسيق في اللوحة

- **المكوّنات فقط**. يطبّق <span dir="ltr">`FilamentDgaPlugin::make()->componentsOnly()`</span> التنسيق افتراضيًا على مكوّنات الحزمة وحدها في اللوحة التي سجّلت فيها الإضافة.
- **السمة**. استخدم <span dir="ltr">`FilamentDgaPlugin::make()->theme()`</span> لتطبيق التنسيق أيضًا على عناصر التحكّم الأصلية في Filament.
- **اللوحة بالكامل**. استخدم <span dir="ltr">`FilamentDgaPlugin::make()->full()`</span> ليشمل التنسيق عناصر التنقّل وهيكل اللوحة.
- **[سمة اللوحة الأصلية](docs/panel-theme.ar.md)** تنسّق موارد Filament الحالية وهيكل اللوحة بملف تنسيق مستقل. استخدم <span dir="ltr">`FilamentDgaPlugin::make()->panelTheme()`</span>.

تُحمّل [ملفات الحزمة وخطوطها المحلية](docs/performance.ar.md) في اللوحات التي تسجّل فيها الإضافة فقط. لا تضيف الحزمة مسارات إلى التطبيق أو جداول إلى قاعدة البيانات، ولا تعيد ضبط تنسيقات الموقع بأكمله.

تتبع اللوحات إعداد الوضع الداكن في Filament. استخدم <span dir="ltr">[`->brand()`](docs/architecture.ar.md#panel-scope-and-themes)</span> لتخصيص ألوان اللوحة. يمكنك أيضًا ضبط اتجاه الكتابة والألوان والوضع الفاتح أو الداكن داخل قسم واحد باستخدام [المزوّد](docs/components.ar.md#dga-provider). راجع [خصائص التصميم والخطوط](docs/design-token-mapping.ar.md) لمعرفة الإعدادات المتاحة.

## إمكانية الوصول والتحقّق

تغطّي [مراجعة إمكانية الوصول](docs/accessibility.ar.md) استخدام لوحة المفاتيح وانتقال التركيز والتسميات التي يقرأها قارئ الشاشة وتقليل الحركة والتباين والعرض على الشاشات الضيقة باللغتين. يشرح [تقرير التحقّق](docs/migration-progress.ar.md#visual-comparison) التعديلات الستة التي أُجريت لتحسين التباين مقارنةً بمرجع Dev-DGA.

ما زال [نطق VoiceOver في Safari](docs/safari.ar.md) بحاجة إلى تحقّق يدوي. قبل الإطلاق، اختبر محتوى تطبيقك والتنقّل بلوحة المفاتيح وما يعلنه قارئ الشاشة.

استخدام الحزمة لا يمنح تطبيقك اعتماد هيئة الحكومة الرقمية أو شهادة مطابقة لمعايير WCAG. استخدم [الختم الرقمي](docs/components.ar.md#digital-stamp) فقط مع عناصر الهوية وبيانات التسجيل المصرّح لك باستخدامها.

## التحديث والدعم

بعد كل تحديث، شغّل `php artisan filament:assets`. يشرح [دليل التحديث](docs/installation.ar.md#updates) قيود الإصدارات وكيفية تحديث ذاكرة التخزين المؤقت.

[أمثلة عملية](docs/examples.ar.md) · [حل المشكلات](docs/README.ar.md#troubleshooting) · [سجل التغييرات](CHANGELOG.ar.md) · [المساهمة](CONTRIBUTING.ar.md) · [الأمان](SECURITY.ar.md) · [ترخيص MIT](LICENSE) · [إشعارات الأطراف الثالثة](docs/installation.ar.md#licenses)

</div>
