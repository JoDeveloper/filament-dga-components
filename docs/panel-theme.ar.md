<div dir="rtl" lang="ar">

# سمة لوحة Filament الأصلية

[التوثيق](README.ar.md) · [التثبيت](installation.ar.md) · [المعاينة عبر الإنترنت](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar) · [English](panel-theme.md)

يمكنك تطبيق سمة مستوحاة من نظام تصميم هيئة الحكومة الرقمية على لوحة Filament الحالية باستدعاء واحد. استخدم `full()` للتنسيق الكامل وتحميل مكوّنات DGA. وتبقى أسماء عناصر Filament وقواعد التحقق كما هي.

اختر `panelTheme()` إذا كنت تحتاج إلى سمة اللوحة وحدها. يطبّق هذا الوضع السمة كاملة دون تحميل أصول مكوّنات DGA.

> **ميزة مجتمعية غير رسمية.** هذه الحزمة مستقلة عن هيئة الحكومة الرقمية السعودية، ولم تصدر عنها ولا تديرها أو تعتمدها أو تصادق عليها.

## تفعيل السمة

[ثبّت الحزمة](installation.ar.md#install-with-composer) أو [حدّثها](installation.ar.md#updates)، ثم انشر الأصول.

في مزوّد اللوحة الحالي، استورد الإضافة وسجّلها على <span dir="ltr">`$panel`</span> قبل إرجاع اللوحة. إذا كانت الإضافة مسجّلة مسبقًا، فعدّل وضعها في الاستدعاء الحالي.

<div dir="ltr">

```php
use FilamentDga\FilamentDgaPlugin;

$panel->plugin(FilamentDgaPlugin::make()->full());
```

</div>

يحمّل `full()` ملفات تنسيق وبرمجيات مكوّنات DGA مع سمة اللوحة الأصلية الكاملة وخطوط IBM Plex المحلية ومساعد الرسوم البيانية الخفيف. واصل استخدام أصناف Filament المعتادة في الموارد. تظل `TextInput` و`Select` و`DatePicker` و`Section` مثلًا عناصر Filament أصلية. يبقى Filament مسؤولًا عن الحالة والتحقق والطلبات. تنطبق تنسيقات الاستجابة واتجاه RTL والتباين والتركيز والجداول والنماذج والإجراءات والأدوات والتقويمات والتبويبات على بنية Filament الأصلية في اللوحة المسجّلة.

## خيارات السمة

| الإعداد | متى تستخدمه | الأصول والنطاق |
| --- | --- | --- |
| <span dir="ltr">`FilamentDgaPlugin::make()->componentsOnly()`</span> (الافتراضي) | عند استخدام مكوّنات DGA المنفصلة | CSS وJavaScript للمكوّنات والخطوط |
| <span dir="ltr">`FilamentDgaPlugin::make()->theme()`</span> | عند استخدام مكوّنات DGA وتنسيق عناصر Filament الأصلية أيضًا | CSS وJavaScript للمكوّنات وتنسيق اللوحة والخطوط |
| <span dir="ltr">`FilamentDgaPlugin::make()->full()`</span> | عند الحاجة إلى مكوّنات DGA وسمة اللوحة كاملة | CSS وJavaScript للمكوّنات وCSS اللوحة ومساعد الرسوم البيانية والخطوط |
| <span dir="ltr">`FilamentDgaPlugin::make()->panelTheme()`</span> | عند الحاجة إلى سمة اللوحة كاملة مع عناصر Filament الأصلية فقط | CSS اللوحة ومساعد الرسوم البيانية الخفيف والخطوط |

تُحصر السمة في اللوحة التي تسجّلها. تحتفظ أي لوحة Filament أخرى في التطبيق نفسه بتنسيقاتها الخاصة. بعد كل تحديث للحزمة، أعد نشر الأصول بالأمر `php artisan filament:assets`.

<a id="chart-value-helper"></a>

### مساعد قيم الرسوم البيانية

يعرض مساعد اللوحة قيمًا نصية محلية أسفل الرسوم البيانية الأصلية المدعومة عندما تتوفر بيانات الرسم. يستخدم المساعد لغة اللوحة لتنسيق الأرقام ولا يغيّر حالة Filament أو طلباته. عطّله لرسم محدد عندما يوفر تطبيقك تسميات القيم الخاصة به.

إذا تجاوز عدد نقاط البيانات ٢٤ نقطة، اختر **عرض قيم الرسم البياني**. ينشئ المساعد القائمة عند فتحها فقط لتقليل وقت تحميل الرسوم الكبيرة.

<div dir="ltr">

```php
protected function getOptions(): array
{
    return [
        'plugins' => [
            'filament-dga-values' => false,
        ],
    ];
}
```

</div>

## اللغة والاتجاه والوضع الداكن

استخدم إعدادات اللغة والوضع الداكن المعتادة في Filament. تتبع السمة قيم `lang` و`dir` ووضع الألوان في اللوحة. اضبط العربية على مستوى التطبيق أو اللوحة، وحافظ على اتجاه المستند متسقًا.

<div dir="ltr">

```php
return $panel
    ->plugin(FilamentDgaPlugin::make()
        ->full()
        ->darkMode()
        ->brand([
            600 => '#0B7A53',
            700 => '#096344',
            800 => '#074C35',
        ]));
```

</div>

تقبل `brand()` قيمًا سداسية عشرية مرتبطة بدرجات الهوية. تستخدم السمة المسافات والمحاذاة المنطقية، لذلك تستمر تخطيطات Filament الأصلية في العمل مع الواجهتين LTR وRTL. يتبع الوضع الداكن تفضيل Filament أو إعداد `darkMode()` الصريح.

## استخدام مكوّنات Filament الحالية

تنّسق السمة هيكل اللوحة والشريط الجانبي والشريط العلوي والعناوين ومسارات التنقّل والنماذج ورسائل التحقق والإجراءات والقوائم والنوافذ والجداول وعوامل التصفية والترقيم وقوائم المعلومات وبطاقات الإحصاءات وعناصر الرسوم البيانية. يظل Filament مسؤولًا عن طلبات Livewire والتحقق والحالة.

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

<a id="existing-form-controls"></a>

### حقول النموذج الحالية

مع <span dir="ltr">`->full()`</span>، احتفظ بأسطر الاستيراد وأسماء الحقول أعلاه. تسري الإعدادات نفسها على الحقول المتكررة ومنشئ النماذج وخطوات المعالج والإجراءات.

- تستخدم حقول `Select` و`MorphToSelect` وأعمدة `SelectColumn` ومرشّحات الاختيار وخيارات منشئ الاستعلامات قائمة Filament المنسدلة بسمة DGA. أضف <span dir="ltr">`->native(true)`</span> إلى حقل الاختيار لاستخدام قائمة المتصفح. تحتفظ قوائم البحث والاختيار المتعدد بإعدادات Filament، بما فيها حد الخيارات المحدد باستخدام <span dir="ltr">`->optionsLimit()`</span>.
- تعرض القوائم التي لا تدعم البحث كل الخيارات افتراضيًا. للقوائم الكبيرة، فعّل <span dir="ltr">`->searchable()`</span> وحدّد عدد النتائج باستخدام <span dir="ltr">`->optionsLimit()`</span> عند الحاجة. تبقى إعدادات البحث والخيارات التي يحددها Filament سارية.
- يعرض `FileUpload` منطقة رفع من DGA مترجمة وزرًا لاختيار الملفات. يتولى Filament رفع الملفات والتحقق منها وتخزينها. تحتفظ الصور الشخصية والمناطق ذات الأبعاد الثابتة والنصوص الإرشادية والعروض المخصصة بتنسيقها المحدد.
- يبلغ مقاس مربعات الاختيار وأزرار الخيارات 24 × 24 بكسل، ومفاتيح التبديل 48 × 24 بكسل، وسماكة مسار شريط التمرير 8 بكسلات مع مقبض 16 بكسل، وخلايا رمز التحقق 44 × 44 بكسل. يحافظ Filament على التحكم عبر لوحة المفاتيح والتحقق والحالة وربط بيانات النموذج. وتبقى العروض المخصصة والإعدادات الصريحة الأخرى سارية.

بعد تشغيل الخادم المحلي، افتح [معاينة الوضع الكامل](http://127.0.0.1:8731/full/components?lang=ar).

### منتقيات التاريخ والوقت في وضع `full()`

في وضع `full()`، تستخدم منتقيات Filament الأصلية `DatePicker` و`DateTimePicker` و`TimePicker` عناصر تحكم DGA بدلًا من منتقي المتصفح. تعرض حقول التاريخ التقويمين الميلادي والهجري، وتستخدم حقول الوقت عناصر تحكم DGA للوقت. تبقى أسماء مكوّنات Filament وصيغ الحالة في PHP والتحقق وسلوك Livewire كما هي.

يحافظ `->native(true)` على عناصر DGA الافتراضية. استخدم `->native(false)` للاحتفاظ بمنتقي Filament المعتمد على JavaScript. تحتفظ الحقول ذات العروض المخصّصة أو اقتراحات المتصفح `->datalist([...])` بطريقة عرضها، ويظل `DgaDatePicker` متاحًا بخياراته الخاصة.

<div dir="ltr">

```php
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TimePicker;

// داخل مخطط النموذج الحالي
DateTimePicker::make('published_at'),
DatePicker::make('date_of_birth'),
TimePicker::make('alarm_at'),
DatePicker::make('reviewed_at')->native(false), // منتقي Filament المعتمد على JavaScript
```

</div>

بعد التحديث إلى v0.1.13، شغّل `php artisan filament:assets` لنشر الأصول المحدّثة. [جرّب أمثلة القائمة والرفع](https://jodeveloper.github.io/filament-dga-components/#ar/examples). أضيفت إعدادات منتقيات التاريخ والوقت الافتراضية في v0.1.12.

## كيف نختبر السمة؟

نختبر عناصر Filament في المتصفح بالعربية والإنجليزية، في الوضعين الفاتح والداكن، بعرض 320 و1360 بكسل. تشمل الفحوص التنقّل بلوحة المفاتيح والتباين وظهور مؤشر التركيز وملاءمة المحتوى للشاشات الضيقة. وتعرض فحوص الإصدار أصول سمة اللوحة الفعلية مع بنية Filament المثبّتة، كما تشغّل اختبارات PHP على PHP 8.3 و8.4 مع Laravel 12 و13.

يفحص التدقيق الآلي محددات CSS ومتغيرات الألوان وحدود تطبيق السمة بمقارنتها بإصدار Filament المثبّت. نُبقي سلوك الشبكات وترتيب الأعمدة والسحب والتحميل كما هو في Filament.

**مراجع هيئة الحكومة الرقمية**

[سياسة الإتاحة الرقمية لهيئة الحكومة الرقمية](https://dga.gov.sa/en/digital-accessibility-policy) · [دليل إتاحة محتوى القنوات الرقمية](https://dga.gov.sa/sites/default/files/2024-05/Guideline%20For%20Web%20Accessibility%20of%20Digital%20Channels%20Content%20to%20Serve%20People%20with%20Disabilities%20and%20the%20Elderly-V2.0_0.pdf#page=6) · [دليل كود المنصات، الإصدار 1.0](https://dga.gov.sa/sites/default/files/2024-11/دليل%20كود%20المنصات%20نظام%20التصميم%20الموحد%20للمملكة%20العربية%20السعودية-V1.0%20.pdf#page=7)

## المعاينة عبر الإنترنت

[افتح المعاينة بالعربية](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar) · [Open in English](https://jodeveloper.github.io/filament-dga-components/panel-theme.html)

تضم المعاينة 14 قسمًا. اختر قسمًا من الشريط الجانبي أو من القائمة أعلى الصفحة على الهاتف. للانتقال مباشرةً إلى مكوّن، اضغط `Ctrl+K` أو `⌘K` وابحث باسمه مثل `DatePicker` أو بكلمة عربية مثل «التاريخ». يمكنك مشاركة رابط النتيجة.

| جرّب | أمثلة |
| --- | --- |
| تصفية الطلبات وتغيير نوع الرسم البياني | [الطلبات](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar/requests) · [الجداول](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar/tables) · [الأدوات](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar/widgets) |
| التحقّق من المدخلات والتنقّل بين الخيارات بلوحة المفاتيح | [الحقول](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar/fields) · [القوائم والخيارات](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar/choices) · [التاريخ والوقت](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar/dates) |
| معاينة ملف أو ترتيب عناصر متكرّرة | [الملفات والمحرّرات](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar/editors) · [المجموعات والقواعد](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar/collections) |
| التنقّل بين التبويبات وخطوات النموذج وعرض تفاصيل السجل | [التخطيطات](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar/layouts) · [قوائم المعلومات](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar/infolists) |
| فتح نافذة تأكيد أو تعليم إشعار كمقروء | [الإجراءات](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar/actions) · [الإشعارات](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar/notifications) |
| تبديل مساحة العمل ومعاينة شاشة الدخول | [التنقّل](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar/navigation) · [تسجيل الدخول](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar/login) |

بدّل اللغة من الشريط العلوي للبقاء في القسم نفسه. اختر المظهر الفاتح أو الداكن أو إعداد النظام، ثم عطّل **سمة DGA** لمقارنة النتيجة بمظهر Filament الافتراضي. افتح **تفعيل السمة** لنسخ كود الإعداد.

تستخدم المعاينة على GitHub Pages أصول سمة اللوحة المضمّنة في الحزمة. تُحاكى العمليات داخل المتصفح ببيانات تجريبية. لا تُرفع الملفات ولا تُرسل بيانات الدخول، وتُمسح التغييرات عند إعادة التحميل. لاختبار Livewire والتحقّق على الخادم، استخدم بيئة التطوير المحلية أو لوحة تطبيقك.

## المعاينة المحلية

لتجربة Livewire والتحقق من البيانات على الخادم، شغّل الأوامر التالية من جذر المستودع بعد تثبيت اعتماديات التطوير.

<div dir="ltr">

```sh
php workbench/artisan filament:assets
php workbench/artisan serve --host=127.0.0.1 --port=8731 --no-reload --tries=1
```

</div>

افتح [نموذج طلب الخدمة](http://127.0.0.1:8731/theme/showcase?lang=ar). أضف `?lang=ar` أو `?lang=en` إلى أي مسار لاختيار اللغة.

| المسار | ما يمكنك تجربته |
| --- | --- |
| `/full/components` | قوائم Filament وحقول التاريخ والوقت ورفع الملفات بجانب مكوّنات DGA |
| `/full/fields`، `/full/layouts`، `/full/records` | مقارنة النماذج والتخطيطات والجداول نفسها في الوضع الكامل |
| `/theme/showcase` | إرسال طلب والبحث عنه ومعاينة الإشعارات |
| `/theme/fields` | حقول الإدخال والاختيارات والتقويم ورفع الملفات والمحررات والحقول المتكررة |
| `/theme/layouts` | الأقسام والتبويبات والنماذج متعددة الخطوات وقوائم المعلومات |
| `/theme/records` | الأعمدة القابلة للتحرير والفلاتر وإجراءات السجلات والرسوم البيانية |
| `/theme/login` | نموذج تسجيل الدخول وزر إظهار كلمة المرور |

أبقِ الخادم قيد التشغيل ونفّذ الفحوص في نافذة طرفية أخرى. إذا غيّرت عنوان الخادم، اضبط المتغير `DGA_URL`.

<div dir="ltr">

```sh
npm run panel:audit
npm run panel:test
```

</div>

## التحديثات والحدود

بعد تحديث الحزمة أو تبديل الفرع، أعد نشر الملفات بالأمر التالي وضمّن ملفات CSS والخطوط المحلية في ملفات النشر.

<div dir="ltr">

```sh
php artisan filament:assets
```

</div>

تحتفظ السمة بألوان الحالات التي يخصّصها تطبيقك. اختبر تباين تلك الألوان ووضوح التسميات والتنقّل بلوحة المفاتيح وإعلانات قارئ الشاشة في صفحات تطبيقك. تستخدم بيئة التطوير مكتبة Phiki لعرض `CodeEntry`، ولا يتطلب تفعيل السمة تثبيتها.

</div>
