<div dir="rtl" lang="ar">

# مكوّنات Filament DGA

**العربية** · [English](README.md)

أنشئ في Laravel واجهات مستوحاة من كود المنصات. تدعم الحزمة العربية والإنجليزية، واتجاه الكتابة من اليمين إلى اليسار، والوضعين الفاتح والداكن.

- نسّق لوحة Filament 5 كاملة مع الاحتفاظ بمواردك الحالية. [فعّل سمة DGA للوحة](#dga-panel-theme)
- أضف حقولًا أو إجراءات أو أدوات منفردة إلى Filament أو Blade أو Livewire. [استكشف المكوّنات السبعين](#individual-components)

[![أحدث إصدار مستقر على Packagist](https://img.shields.io/packagist/v/filament-dga/filament-dga-components)](https://packagist.org/packages/filament-dga/filament-dga-components)
[![إجمالي التنزيلات على Packagist](https://img.shields.io/packagist/dt/filament-dga/filament-dga-components)](https://packagist.org/packages/filament-dga/filament-dga-components/stats)
[![ترخيص MIT](https://img.shields.io/packagist/l/filament-dga/filament-dga-components)](https://github.com/JoDeveloper/filament-dga-components/blob/main/LICENSE)
[![حالة فحوص الحزمة على فرع main في GitHub Actions](https://github.com/JoDeveloper/filament-dga-components/actions/workflows/tests.yml/badge.svg?branch=main)](https://github.com/JoDeveloper/filament-dga-components/actions/workflows/tests.yml)

> **حزمة مجتمعية مستقلة وغير رسمية.** لا تتبع هذه الحزمة هيئة الحكومة الرقمية السعودية، ولم تصدرها الهيئة أو تتولَّ صيانتها أو تعتمدها.

<a id="official-sources"></a>

## المصادر الرسمية

| الموضوع | مرجع هيئة الحكومة الرقمية |
| --- | --- |
| مبادئ تصميم الخدمات الحكومية | [دليل كود المنصات، الصفحتان 7 و10](https://dga.gov.sa/sites/default/files/2024-11/دليل%20كود%20المنصات%20نظام%20التصميم%20الموحد%20للمملكة%20العربية%20السعودية-V1.0%20.pdf#page=7) |
| متطلبات المستوى AA من إرشادات WCAG 2.2 وأمثلة تطبيقية | [سياسة الإتاحة الرقمية](https://dga.gov.sa/en/digital-accessibility-policy) · [دليل التطبيق](https://dga.gov.sa/sites/default/files/2024-05/Guideline%20For%20Web%20Accessibility%20of%20Digital%20Channels%20Content%20to%20Serve%20People%20with%20Disabilities%20and%20the%20Elderly-V2.0_0.pdf#page=6) |
| المواقع الرسمية وتصريح عرض الختم الرقمي | [هيئة الحكومة الرقمية](https://dga.gov.sa/en) · [طلب إصدار ختم رقمي](https://dga.gov.sa/en/listing-services/issue-digital-stamp) |

<a id="online-demo"></a>

## المعاينة عبر الإنترنت

| ما يمكنك تجربته | العربية | English |
| --- | --- | --- |
| استعرض عناصر Filament الأصلية في 14 قسمًا. فعّل سمة DGA أو عطّلها لمقارنة المظهر. | [معاينة اللوحة](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar) | [Panel demo](https://jodeveloper.github.io/filament-dga-components/panel-theme.html) |
| جرّب 676 نمطًا وحالة. غيّر اللغة واتجاه الكتابة كلًّا على حدة. | [معرض المكوّنات](https://jodeveloper.github.io/filament-dga-components/#ar/button) | [Component explorer](https://jodeveloper.github.io/filament-dga-components/) |

<a id="quick-start"></a>

## البداية السريعة

[![إصدارات PHP المدعومة (^8.3)](https://img.shields.io/badge/dynamic/json?url=https%3A%2F%2Fraw.githubusercontent.com%2FJoDeveloper%2Ffilament-dga-components%2Fmain%2Fcomposer.json&query=%24.require%5B%22php%22%5D&label=PHP&color=535A96)](docs/installation.ar.md#requirements)
[![إصدارات Laravel المدعومة (^12.0 أو ^13.0)](https://img.shields.io/badge/dynamic/json?url=https%3A%2F%2Fraw.githubusercontent.com%2FJoDeveloper%2Ffilament-dga-components%2Fmain%2Fcomposer.json&query=%24.require%5B%22illuminate%2Fsupport%22%5D&label=Laravel&color=C63226)](docs/installation.ar.md#requirements)
[![إصدارات Filament المدعومة (^5.12.7)](https://img.shields.io/badge/dynamic/json?url=https%3A%2F%2Fraw.githubusercontent.com%2FJoDeveloper%2Ffilament-dga-components%2Fmain%2Fcomposer.json&query=%24.require%5B%22filament%2Ffilament%22%5D&label=Filament&color=995700)](docs/installation.ar.md#requirements)
[![إصدارات Livewire المدعومة (^4.4.9)](https://img.shields.io/badge/dynamic/json?url=https%3A%2F%2Fraw.githubusercontent.com%2FJoDeveloper%2Ffilament-dga-components%2Fmain%2Fcomposer.json&query=%24.require%5B%22livewire%2Flivewire%22%5D&label=Livewire&color=A8285C)](docs/installation.ar.md#requirements)

<a id="install-in-an-existing-filament-application"></a>

### التثبيت

نفّذ الأمرين التاليين من مجلّد مشروع Laravel. ينشر المثبّت ملفات التنسيق والبرامج النصية والخطوط المحلية الجاهزة للاستخدام. لا تحتاج إلى تشغيل npm.

<div dir="ltr">

```sh
composer require "filament-dga/filament-dga-components:^0.1.9"
php artisan filament-dga:install
```

</div>

اضغط مفتاح Enter لتخطّي دعوة وضع نجمة للمشروع على GitHub. عند النشر الآلي، أضف <span dir="ltr">`--no-interaction`</span> إلى أمر التثبيت.

<a id="upgrade-to-v019"></a>

### التحديث إلى الإصدار v0.1.9

ينقل هذا الإصدار تحسينات الاستجابة والتباين ومؤشر التركيز واتجاه RTL إلى سمة لوحة Filament الفعلية. تحافظ الجداول وعوامل التصفية والإجراءات والأدوات والنماذج والتقويمات والتبويبات والإشعارات الأصلية على سلوك Filament، مع استخدام تنسيقات اللوحة المصحّحة.

إذا كانت الحزمة مثبّتة لديك، حدّثها ثم أعد نشر ملفات الواجهة. يمكنك الإبقاء على تسجيل الإضافة الحالي.

<div dir="ltr">

```sh
composer require "filament-dga/filament-dga-components:^0.1.9"
php artisan filament:assets
```

</div>

[دليل التثبيت والتحديث](docs/installation.ar.md) · [ملاحظات الإصدار](CHANGELOG.ar.md#019-2026-12-27)

<a id="dga-panel-theme"></a>

## سمة DGA للوحة Filament

احتفظ بموارد Filament الحالية. تشمل السمة التنقّل وتسجيل الدخول والنماذج متعددة الخطوات والمحررات وحقول رفع الملفات. وتنسّق أيضًا الجداول وقوائم المعلومات والأدوات ونوافذ الحوار والإشعارات. يظلّ Filament مسؤولًا عن التحقّق من البيانات والتفاعل بلوحة المفاتيح وإدارة حالة Livewire.

<a id="enable-the-theme"></a>
<a id="register-the-panel-plugin"></a>

استورد الإضافة في مزوّد اللوحة وسجّلها مرة واحدة داخل دالة <span dir="ltr">`panel()`</span> قبل إرجاع <span dir="ltr">`$panel`</span>. إذا سبق لك تسجيل الإضافة، فعدّل الاستدعاء الحالي.

<div dir="ltr">

```php
use FilamentDga\FilamentDgaPlugin;

// داخل دالة panel()
$panel->plugin(FilamentDgaPlugin::make()->panelTheme());
```

</div>

تحمّل اللوحة التي تسجّل فيها السمة فقط ملف التنسيق والخطوط المحلية ومساعدًا صغيرًا للرسوم البيانية. يعرض المساعد القيم أسفل الرسم لقراءة البيانات دون الاعتماد على اللون. يمكنك [ضبط عرض القيم](docs/panel-theme.ar.md#chart-value-helper) لكل أداة على حدة.

تحتفظ اللوحات الأخرى بمظهرها. تعمل السمة دون تحميل شيفرة مكوّنات DGA.

[![لوحة طلبات الخدمات بالعربية مع سمة DGA في الوضع الداكن، وتضم مرشّحات للحالة وإحصاءات وجدولًا يدعم البحث](docs/panel-theme-ar.png)](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar)

[إعداد سمة اللوحة](docs/panel-theme.ar.md)

### اختيار وضع الإضافة

اختر وضعًا واحدًا لكل لوحة. أضف الدالة المناسبة بعد <span dir="ltr">`FilamentDgaPlugin::make()`</span>.

| ما تريد تنسيقه | الدالة |
| --- | --- |
| اللوحة كاملة باستخدام عناصر Filament الأصلية | <span dir="ltr">`->panelTheme()`</span> |
| مكوّنات DGA التي تضيفها فقط | <span dir="ltr">`->componentsOnly()`</span> (الافتراضي) |
| مكوّنات DGA وعناصر Filament الأصلية | <span dir="ltr">`->theme()`</span> |
| مكوّنات DGA والعناصر الأصلية وقوائم التنقّل وهيكل اللوحة | <span dir="ltr">`->full()`</span> |

<a id="individual-components"></a>

## استخدام المكوّنات منفردة

أضف حقلًا أو إجراءً أو عنصر عرض من DGA إلى جانب عناصر Filament الحالية. لكل مكوّن صنف PHP يمكنك ضبطه بسلسلة من الدوال، ووسم Blade مقابل له.

[المكوّنات السبعون مع أمثلة](docs/components.ar.md) · [دليل الأنماط والحالات](docs/variants.ar.md) · [دوال PHP](docs/php-api.ar.md)

<details>
<summary>تصفّح المكوّنات السبعين حسب الفئة</summary>

| الفئة | المكوّنات |
| --- | --- |
| حقول النماذج | [مربع اختيار](docs/components.ar.md#checkbox) · [شريحة](docs/components.ar.md#chip) · [منتقي التاريخ](docs/components.ar.md#date-picker) · [منتقي نطاق التاريخ](docs/components.ar.md#date-range-picker) · [قائمة منسدلة](docs/components.ar.md#dropdown) · [مجموعة الحقل](docs/components.ar.md#field) · [رفع الملفات](docs/components.ar.md#file-upload) · [رمز تحقق](docs/components.ar.md#input-otp) · [حقل رقمي](docs/components.ar.md#number-input) · [زر اختيار](docs/components.ar.md#radio) · [تقييم](docs/components.ar.md#rating) · [مربع بحث](docs/components.ar.md#search-box) · [قائمة اختيار](docs/components.ar.md#select) · [شريط تمرير](docs/components.ar.md#slider) · [مفتاح تبديل](docs/components.ar.md#switch) · [حقل الوسوم](docs/components.ar.md#tag-input) · [حقل نصي](docs/components.ar.md#text-input) · [منطقة نصية](docs/components.ar.md#textarea) |
| الأزرار والإجراءات | [زر](docs/components.ar.md#button) · [مبدل المحتوى](docs/components.ar.md#content-switcher) · [زر عائم](docs/components.ar.md#floating-button) · [رابط](docs/components.ar.md#link) · [زر تبديل](docs/components.ar.md#toggle) |
| التنقّل | [أكورديون](docs/components.ar.md#accordion) · [مسار تنقل](docs/components.ar.md#breadcrumb) · [معرض متحرك](docs/components.ar.md#carousel) · [عنصر قابل للطي](docs/components.ar.md#collapsible) · [ترقيم صفحات](docs/components.ar.md#pagination) · [مؤشر خطوات](docs/components.ar.md#progress-indicator) · [منطقة تمرير](docs/components.ar.md#scroll-area) · [تبويبات](docs/components.ar.md#tabs) |
| النوافذ والقوائم | [لوحة أوامر](docs/components.ar.md#command) · [لوح جانبي](docs/components.ar.md#drawer) · [قائمة إجراءات](docs/components.ar.md#dropdown-menu) · [لوح تصفية](docs/components.ar.md#filtration) · [شريط قوائم](docs/components.ar.md#menubar) · [نافذة حوار](docs/components.ar.md#modal) · [لوح منبثق](docs/components.ar.md#popover) · [قائمة منزلقة](docs/components.ar.md#slideout-menu) |
| التنبيهات وحالات الانتظار | [حالة فارغة](docs/components.ar.md#empty-state) · [تنبيه مضمن](docs/components.ar.md#inline-alert) · [إشعار](docs/components.ar.md#notification) · [إشعار منبثق](docs/components.ar.md#notification-toast) · [مؤشر تقدم](docs/components.ar.md#progress) · [هيكل تحميل](docs/components.ar.md#skeleton) · [مؤشر تحميل](docs/components.ar.md#spinner) · [تلميح](docs/components.ar.md#tooltip) |
| عرض البيانات | [نسبة الأبعاد](docs/components.ar.md#aspect-ratio) · [صورة رمزية](docs/components.ar.md#avatar) · [بطاقة](docs/components.ar.md#card) · [مقتطف كود](docs/components.ar.md#code-snippet) · [قائمة وصف](docs/components.ar.md#description-list) · [ختم رقمي](docs/components.ar.md#digital-stamp) · [فاصل](docs/components.ar.md#divider) · [قائمة](docs/components.ar.md#list) · [مؤشر أداء](docs/components.ar.md#metric) · [اقتباس](docs/components.ar.md#quote) · [الريال السعودي](docs/components.ar.md#saudi-riyal) · [وسم الحالة](docs/components.ar.md#status-tag) · [قائمة منظمة](docs/components.ar.md#structured-list) · [جدول](docs/components.ar.md#table) · [وسم](docs/components.ar.md#tag) · [مخطط زمني](docs/components.ar.md#timeline) |
| الرسوم البيانية | [مخططات](docs/components.ar.md#charts) |
| هيكل الصفحة | [التذييل](docs/components.ar.md#footer) · [الترويسة](docs/components.ar.md#header) · [موضع الشعار](docs/components.ar.md#logo-placeholder) · [شريط التنقل الثانوي](docs/components.ar.md#second-nav-header) · [شريط جانبي](docs/components.ar.md#sidebar) |
| اللغة والمظهر | [المزود](docs/components.ar.md#dga-provider) |

</details>

<a id="add-a-field"></a>

### إنشاء نموذج في Filament

لاستخدام المكوّنات وحدها، سجّل الإضافة في مزوّد اللوحة بهذه الطريقة.

<div dir="ltr">

```php
use FilamentDga\FilamentDgaPlugin;

$panel->plugin(FilamentDgaPlugin::make());
```

</div>

أضف أسطر الاستيراد إلى أعلى ملف المورد في Filament، ثم عرّف دالة <span dir="ltr">`form()`</span> داخل صنف المورد.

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

يعرض الحقل التاريخ بالهجري ويرسل قيمته بالميلادي بصيغة <span dir="ltr">`Y-m-d`</span>. لتغيير طريقة العرض، استخدم <span dir="ltr">`->calendar('gregorian')`</span>.

[إنشاء نموذج تفاعلي](docs/examples.ar.md#reactive-preview)

<a id="blade-and-livewire"></a>

### استخدام Blade وLivewire

خارج لوحة Filament، أضف <span dir="ltr">`@dgaStyles`</span> إلى <span dir="ltr">`<head>`</span> في القالب، ثم ضع <span dir="ltr">`@dgaScripts`</span> قبل <span dir="ltr">`@livewireScripts`</span>. يحمّل Livewire مكتبة Alpine تلقائيًا.

لمعاينة الاسم عند مغادرة الحقل، عرّف الخاصية <span dir="ltr">`public string $name = '';`</span> في صنف مكوّن Livewire، ثم استخدم القالب التالي.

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

اضغط مفتاح Tab لتحديث الاسم. يظهر الوسم داخل المكوّن الأب دون طلب مستقل إلى الخادم. في نموذج HTML عادي، استبدل <span dir="ltr">`wire:model.blur`</span> بالسمة <span dir="ltr">`name="name"`</span> وتحقّق من القيمة على الخادم.

[إعداد قالب Blade](docs/installation.ar.md#blade) · [أمثلة Livewire](docs/examples.ar.md#livewire)

<a id="features"></a>

## المزايا

| المهمة | الدليل |
| --- | --- |
| إدخال رموز التحقّق لمرة واحدة ورفع الملفات والتحقّق من الوسوم | [حقول النماذج](docs/components.ar.md#index) · [التحقّق من الوسوم](docs/notifications-and-tags.ar.md#validate-tags-in-filament) |
| عرض التاريخ بالهجري أو الميلادي وتنسيق المبالغ بأرقام عربية أو لاتينية | [نطاق التاريخ](docs/components.ar.md#date-range-picker) · [الريال السعودي](docs/components.ar.md#saudi-riyal) |
| ترتيب نتائج البحث وتحديد نطاق باللمس أو بلوحة المفاتيح | [الأوامر وأشرطة التمرير](docs/commands-and-sliders.ar.md) |
| تأكيد الإجراءات وعرض تقدّم العمليات وتنظيم الإشعارات في قوائم انتظار | [الإجراءات](docs/examples.ar.md#confirm-an-action) · [الإشعارات](docs/notifications-and-tags.ar.md) |
| التنقّل بين القوائم واللوحات الجانبية ونوافذ الحوار وإعادة التركيز إلى العنصر الذي فتحها | [القوائم والنوافذ](docs/overlays.ar.md) |
| الجمع بين أعمدة الحالة والمؤشرات والمخططات الزمنية والرسوم البيانية | [الجداول](docs/components.ar.md#table) · [الرسوم البيانية](docs/components.ar.md#charts) |

<a id="language-and-appearance"></a>

## اللغة والمظهر

تتبع الحزمة لغة Laravel ووضع الألوان في Filament. استخدم <span dir="ltr">`lang="ar" dir="rtl"`</span> للعربية أو <span dir="ltr">`lang="en" dir="ltr"`</span> للإنجليزية. خصّص ألوان اللوحة عبر <span dir="ltr">`->brand()`</span> أو استخدم مزوّد DGA لتغيير الاتجاه أو الألوان أو وضع العرض في جزء من الصفحة.

![نموذج طلب ترخيص بالحقول نفسها، بالعربية في الوضع الفاتح على اليمين وبالإنجليزية في الوضع الداكن على اليسار](docs/preview.png)

[ألوان اللوحة](docs/architecture.ar.md#panel-scope-and-themes) · [مزوّد DGA](docs/components.ar.md#dga-provider) · [الخطوط وقيم التصميم](docs/design-token-mapping.ar.md)

<a id="accessibility-and-verification"></a>

## إمكانية الوصول والتحقّق

نختبر التنقّل بلوحة المفاتيح ومؤشر التركيز والأسماء المتاحة لقارئات الشاشة والتباين والعرض على الشاشات الضيقة باللغتين. لا يزال نطق VoiceOver في Safari بحاجة إلى تحقّق يدوي. اختبر محتوى تطبيقك وألوانه وما تعلنه قارئات الشاشة قبل الإطلاق. لا تمنح الحزمة اعتماد الهيئة أو شهادة مطابقة لمعايير WCAG.

[فحوص إمكانية الوصول](docs/accessibility.ar.md) · [قائمة فحص Safari](docs/safari.ar.md) · [المقارنات المرئية](docs/migration-progress.ar.md#visual-comparison)

<a id="updates-and-support"></a>

## التحديث والدعم

| المهمة | المرجع |
| --- | --- |
| العثور على أمثلة أو حل مشكلة في الإعداد | [التوثيق](docs/README.ar.md) · [استكشاف الأخطاء](docs/README.ar.md#troubleshooting) |
| تشغيل المعاينات محليًا أو المساهمة في التطوير | [المعاينات دون اتصال](CONTRIBUTING.ar.md#offline-demo) · [دليل المساهمة](CONTRIBUTING.ar.md) |
| الإبلاغ عن مشكلة أمنية بسرية | [سياسة الأمان](SECURITY.ar.md) |
| مراجعة شروط الاستخدام وإعادة التوزيع | [ترخيص MIT](LICENSE) · [إشعارات الأطراف الأخرى](docs/installation.ar.md#licenses) |

</div>
