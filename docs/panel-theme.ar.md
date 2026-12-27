<div dir="rtl" lang="ar">

# سمة لوحة Filament الأصلية

[التوثيق](README.ar.md) · [التثبيت](installation.ar.md) · [المعاينة عبر الإنترنت](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar) · [English](panel-theme.md)

يمكنك تطبيق سمة مستوحاة من نظام تصميم هيئة الحكومة الرقمية على لوحة Filament الحالية باستدعاء واحد. احتفظ بالنماذج والإجراءات والجداول وقوائم التنقّل والإحصاءات كما هي، دون الحاجة إلى إضافة أي مكوّن من مكوّنات `Dga*`.

> **ميزة مجتمعية غير رسمية.** هذه الحزمة مستقلة عن هيئة الحكومة الرقمية السعودية، ولم تصدر عنها ولا تديرها أو تعتمدها أو تصادق عليها.

## الحالة

**قيد التطوير.** تتوفر السمة في فرع <span dir="ltr">`main`</span> للمراجعة ولا يشملها الإصدار v0.1.6 المنشور على Packagist.

## تفعيل السمة

في مزوّد اللوحة الحالي، استورد الإضافة وسجّلها على <span dir="ltr">`$panel`</span> قبل إرجاع اللوحة. إذا كانت الإضافة مسجّلة مسبقًا، فعدّل وضعها في الاستدعاء الحالي.

<div dir="ltr">

```php
use FilamentDga\FilamentDgaPlugin;

$panel->plugin(FilamentDgaPlugin::make()->panelTheme());
```

</div>

نفّذ أمر التثبيت مرة واحدة لنشر الملفات المطلوبة.

<div dir="ltr">

```sh
php artisan filament-dga:install
```

</div>

ينشر أمر التثبيت ملفات الحزمة. في هذا الوضع تحمّل اللوحة من الحزمة ملف `filament-dga-panel.css` وخطوط IBM Plex المحلية فقط. يستمر Filament في تحميل ملفات CSS وJavaScript الخاصة به.

## خيارات السمة

| الإعداد | متى تستخدمه | الأصول والنطاق |
| --- | --- | --- |
| <span dir="ltr">`FilamentDgaPlugin::make()->componentsOnly()`</span> (الافتراضي) | عند استخدام مكوّنات DGA المنفصلة | CSS وJavaScript للمكوّنات والخطوط |
| <span dir="ltr">`FilamentDgaPlugin::make()->panelTheme()`</span> | عند تنسيق اللوحة كاملة مع إبقاء عناصر Filament الأصلية | CSS الخاص باللوحة والخطوط فقط |
| <span dir="ltr">`FilamentDgaPlugin::make()->theme()`</span> | عند استخدام مكوّنات DGA وتنسيق عناصر Filament الأصلية أيضًا | CSS وJavaScript للمكوّنات وتنسيق اللوحة والخطوط |
| <span dir="ltr">`FilamentDgaPlugin::make()->full()`</span> | عند الحاجة إلى تنسيق المكوّنات والتنقّل وهيكل اللوحة | تكامل المكوّنات والهيكل بالكامل |

تُحصر السمة في اللوحة التي تسجّلها. تحتفظ أي لوحة Filament أخرى في التطبيق نفسه بتنسيقاتها الخاصة.

## اللغة والاتجاه والوضع الداكن

استخدم إعدادات اللغة والوضع الداكن المعتادة في Filament. تتبع السمة قيم `lang` و`dir` ووضع الألوان في اللوحة. اضبط العربية على مستوى التطبيق أو اللوحة، وحافظ على اتجاه المستند متسقًا.

<div dir="ltr">

```php
return $panel
    ->plugin(FilamentDgaPlugin::make()
        ->panelTheme()
        ->darkMode()
        ->brand([
            600 => '#0B7A53',
            700 => '#096344',
            800 => '#074C35',
        ]));
```

</div>

تقبل `brand()` قيمًا سداسية عشرية مرتبطة بدرجات الهوية. تستخدم السمة المسافات والمحاذاة المنطقية، لذلك تستمر تخطيطات Filament الأصلية في العمل مع الواجهتين LTR وRTL. يتبع الوضع الداكن تفضيل Filament أو إعداد `darkMode()` الصريح.

## تبقى العناصر أصلية في Filament

تنّسق السمة هيكل اللوحة والشريط الجانبي والشريط العلوي والعناوين ومسارات التنقّل والنماذج ورسائل التحقق والإجراءات والقوائم والنوافذ والجداول وعوامل التصفية والترقيم وقوائم المعلومات وبطاقات الإحصاءات وعناصر الرسوم البيانية. يظل Filament مسؤولًا عن لوحة المفاتيح وطلبات Livewire والتحقق والحالة.

<div dir="ltr">

```php
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;

Section::make('Application')
    ->schema([
        TextInput::make('applicant')->required(),
        Select::make('service')->options([
            'licence' => 'Issue a licence',
            'address' => 'Update an address',
        ]),
        DatePicker::make('submitted_at'),
    ]);
```

</div>

لا يتطلب هذا المخطط أي مكوّن DGA. يمكن للموارد الحالية في Filament اعتماد سمة اللوحة من خلال تسجيل الإضافة على مستوى اللوحة.

## المعاينة عبر الإنترنت

[افتح المعاينة بالعربية](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar) · [Open in English](https://jodeveloper.github.io/filament-dga-components/panel-theme.html)

1. عطّل **سمة DGA** وأعد تفعيلها لمقارنتها بمظهر Filament الافتراضي. من الشريط العلوي، بدّل اللغة واختر الوضع الفاتح أو الداكن أو إعداد النظام.
2. اختر **طلب خدمة جديد**، واحفظ الطلب التجريبي ثم ابحث عن الرقم `2049`. جرّب تصفية الطلبات حسب الحالة وفرزها حسب الرقم والتنقّل بين الصفحات.
3. افتح **تفعيل السمة** لنسخ كود إعداد الإضافة.

تستخدم المعاينة عناصر Blade من Filament وملف تنسيق اللوحة الخاص بالحزمة. تتم التفاعلات داخل المتصفح، وتُحذف الطلبات التجريبية عند إعادة تحميل الصفحة. استخدم بيئة التطوير المحلية لاختبار طلبات Livewire والتحقّق على الخادم.

## معاينة Workbench المحلية

يتضمن المستودع صفحة عرض تستخدم العناصر الأصلية في Filament على المسار `/theme/showcase`. شغّل Workbench ثم افتح إحدى اللغتين.

<div dir="ltr">

```sh
php workbench/artisan filament:assets
php workbench/artisan serve --host=127.0.0.1 --port=8731 --no-reload --tries=1
```

</div>

- الإنجليزية: `http://127.0.0.1:8731/theme/showcase?lang=en`
- العربية RTL: `http://127.0.0.1:8731/theme/showcase?lang=ar`

من أيقونة الألوان في الشريط العلوي، اختر الوضع الفاتح أو الداكن أو إعداد النظام. بدّل اللغة من الزر بجانب العنوان. احفظ طلبًا تجريبيًا ثم ابحث في الجدول عن الرقم `2049`. يُحذف الطلب عند إعادة تحميل الصفحة. تتوفر المعاينة في بيئة التطوير المحلية بالمستودع فقط.

## التحديثات والحدود

بعد تحديث الحزمة أو تبديل الفرع، أعد نشر الملفات بالأمر التالي وضمّن ملفات CSS والخطوط المحلية في ملفات النشر.

<div dir="ltr">

```sh
php artisan filament:assets
```

</div>

لا تضيف السمة مسارات أو جداول قاعدة بيانات أو إطار مكوّنات بديلًا. ولا تجعل المشروع معتمدًا من DGA أو حاصلًا على شهادة WCAG. اختبر مواردك وتنسيقاتك المخصصة وصلاحياتك ومحتواك وإعلانات قارئ الشاشة قبل الإطلاق.

</div>
