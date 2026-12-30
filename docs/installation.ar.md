<div dir="rtl" lang="ar">

<a id="installation"></a>

# التثبيت

[التوثيق](README.ar.md) / [الأمثلة](examples.ar.md) / [English](installation.md)

ثبّت الحزمة مرة واحدة، ثم اختر إعدادها داخل [لوحة Filament](#filament-panel) أو [قالب Blade مستقل](#blade).

<a id="requirements"></a>

## المتطلبات

| الاعتمادية | قيد Composer | الإصدارات المختبرة |
| --- | --- | --- |
| PHP | `^8.3` | 8.3.38 و8.4.29 و8.6.1 |
| Laravel | `^12.0` أو `^13.0` | 12.78.0 و13.49.0 و13.50.0 |
| Filament | `^5.12.7` | 5.12.7 |
| Livewire | `^4.4.9` | 4.4.14 |

إذا كنت تستخدم Laravel 12 مع PHP 8.6، فثبّت الإصدار v0.1.15 أو أحدث. يتضمّن هذا الإصدار إصلاح خطأ بدء الجلسة الذي أضفناه في v0.1.14. يمكنك الإبقاء على مشغّل الجلسات الحالي. [يدعم Laravel 12 رسميًا إصدارات PHP حتى 8.5](https://laravel.com/docs/12.x/releases#support-policy).

عند استخدام Laravel 12 مع PHP 8.6، يحمّل Composer دالة توافق قبل بدء التطبيق. تستخدم الدالة `spl_object_id()` للحفاظ على مفاتيح ربط الدوال المجهولة في حاوية الخدمات وتجنّب تكرار تنبيهات إهمال `spl_object_hash()`. تبقى تنبيهات الإهمال الأخرى ظاهرة.

عند النشر على PHP 8.3، أنشئ ملف القفل الخاص بالتطبيق باستخدام PHP 8.3 أو اضبط `config.platform.php` في Composer على إصدار بيئة النشر. نفّذ `composer check-platform-reqs` على الخادم المستهدف.

<a id="install-with-composer"></a>

## التثبيت باستخدام Composer

من مجلد تطبيق Laravel، ثبّت حزمة [Filament DGA Components من Packagist](https://packagist.org/packages/filament-dga/filament-dga-components) وانشر ملفات الواجهة.

<div dir="ltr">

```sh
composer require filament-dga/filament-dga-components
php artisan filament-dga:install
```

</div>

يكتشف Laravel مزوّد الخدمة تلقائيًا. ينشر أمر التثبيت ملفات CSS وJavaScript المجمّعة والخطوط المحلية. للإصدارات السابقة للإصدار 0.1.4، استخدم `php artisan filament:assets` بدلًا منه.

بعد نجاح التثبيت في الطرفية التفاعلية، يمكنك اختيار فتح [المستودع على GitHub](https://github.com/JoDeveloper/filament-dga-components). اضغط Enter للتخطّي. إذا اخترت Yes، يمكنك النقر على **Star** بنفسك في GitHub.

عند النشر الآلي، شغّل `php artisan filament-dga:install --no-interaction` لتخطّي السؤال.

<a id="github-access"></a>

### الانتقال من GitHub إلى Packagist

إذا أضفت رابط مستودع الحزمة على GitHub إلى ملف `composer.json` في تطبيقك تحت المفتاح `repositories.filament-dga`، فاحذف هذا الإدخال وحدّث ملف القفل. يُبقي الأمران التاليان على الإصدارات المثبّتة.

<div dir="ltr">

```sh
composer config --unset repositories.filament-dga
composer update --lock --no-install
```

</div>

<a id="filament-panel"></a>

## لوحة Filament

أضف الاستيراد إلى مزوّد اللوحة وسجّل الإضافة قبل إرجاع اللوحة. يطبّق `full()` سمة اللوحة كاملة ويفعّل مكوّنات DGA.

<div dir="ltr">

```php
use FilamentDga\FilamentDgaPlugin;

$panel->plugin(FilamentDgaPlugin::make()->full());
```

</div>

تُحمّل الإضافة الأصول لهذه اللوحة. اختر نطاق التنسيق المطلوب.

| إعداد الإضافة | النطاق الذي ينسّقه |
| --- | --- |
| <span dir="ltr">`FilamentDgaPlugin::make()`</span> | مكوّنات DGA فقط |
| <span dir="ltr">`FilamentDgaPlugin::make()->componentsOnly()`</span> | مكوّنات DGA فقط (إعداد صريح) |
| <span dir="ltr">`FilamentDgaPlugin::make()->theme()`</span> | مكوّنات DGA وعناصر Filament الأصلية |
| <span dir="ltr">`FilamentDgaPlugin::make()->full()`</span> | مكوّنات DGA مع السمة الكاملة لعناصر Filament الأصلية والتنقّل وهيكل اللوحة |
| <span dir="ltr">`FilamentDgaPlugin::make()->panelTheme()`</span> | عناصر Filament الأصلية والتنقّل وهيكل اللوحة، دون تحميل مكوّنات DGA |

استخدم أصناف Filament المعتادة. في وضع `->full()`، تظهر القوائم المنسدلة ومنطقة رفع الملفات بتنسيق DGA، وتتيح حقول التاريخ الاختيار بين التقويمين الميلادي والهجري. يدير Filament التحقق والقيم المحفوظة. [جرّب الحقول](https://jodeveloper.github.io/filament-dga-components/#ar/examples) أو [راجع إعداداتها](panel-theme.ar.md#existing-form-controls).

ينشر أمر التثبيت الأصول عند التثبيت الأول. بعد التحديث، نفّذ `php artisan filament:assets`. تتوفّر السمة الكاملة منذ الإصدار v0.1.10 وإعدادات منتقيات التاريخ والوقت الافتراضية منذ الإصدار v0.1.12، بينما تتطلب تنسيقات القوائم المنسدلة والرفع وعناصر التحكم المذكورة أعلاه الإصدار v0.1.13 أو أحدث.

جرّب [نموذجًا بحقلين في المورد](examples.ar.md#form). تتضمن اللوحة الأصول المطلوبة بعد تسجيل الإضافة.

<a id="blade"></a>

## قالب Blade

خارج لوحة Filament، أضف التعليمات مرة واحدة في قالب الصفحة. يوفّر Livewire مكتبة Alpine، لذا حمّل سكربتات DGA قبلها.

<div dir="ltr">

```blade
<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>الطلبات</title>
    @livewireStyles
    @dgaStyles
</head>
<body>
    <x-dga::dga-provider locale="ar" dir="rtl">
        <x-dga::tag variant="success-subtle">تم الاعتماد</x-dga::tag>
    </x-dga::dga-provider>

    @dgaScripts
    @livewireScripts
</body>
</html>
```

</div>

يظهر وسم أخضر بعنوان **تم الاعتماد**. بعد ذلك، جرّب [إرسال نموذج](examples.ar.md#blade) أو [ربط خاصية Livewire](examples.ar.md#livewire).

<a id="language-and-direction"></a>

## اللغة والاتجاه

تتبع الحزمة لغة التطبيق المضيف. اضبط لغة طلب Laravel وسمتي `lang` و`dir` في المستند معًا. استخدم `locale="en" dir="ltr"` للإنجليزية أو `locale="ar" dir="rtl"` للعربية في المزوّد.

تتبع اللوحات تفضيل Filament للوضع الفاتح أو الداكن. أضف `mode="dark"` أو `mode="light"` إلى المزوّد لتغيير منطقة واحدة.

<details>
<summary>معاينة الإنجليزية في الوضع الداكن والعربية في الوضع الفاتح</summary>

![طلب ترخيص باللغتين الإنجليزية والعربية يتضمن حقل الاسم وقائمة المدينة ومفتاح التنبيهات وزر الإرسال](preview.png)

</details>

لتخصيص القيم الافتراضية أو الترجمات، انشر الملفات التي تريد تعديلها.

<div dir="ltr">

```sh
php artisan vendor:publish --tag=filament-dga-config
php artisan vendor:publish --tag=filament-dga-lang
```

</div>

<a id="updates"></a>

## تحديث الحزمة

راجع [سجل التغييرات](../CHANGELOG.ar.md)، ثم حدّث الحزمة واختبرها في بيئة التطوير. إذا كنت تستخدم النسخة التجريبية للسمة أو قيّدت الحزمة بإصدار أقدم، فنفّذ <span dir="ltr">`composer require "filament-dga/filament-dga-components:^0.1.15"`</span> بدلًا من أمر التحديث أدناه.

<div dir="ltr">

```sh
composer update filament-dga/filament-dga-components
php artisan filament:assets
```

</div>

عند التحديث من v0.1.13 أو v0.1.14 إلى v0.1.15، يمكنك تجاوز أمر `php artisan filament:assets` لأن الأصول لم تتغيّر.

احفظ ملف `composer.lock` الخاص بالتطبيق. عند النشر، نفّذ `composer install` وأعد نشر الأصول وأعد بناء ذاكرة الإعدادات أو القوالب المؤقتة التي يستخدمها التطبيق. تُحمّل سمة اللوحة عبر الإضافة المسجّلة في تلك اللوحة، لذلك لا يؤدي نشر الأصول وحده إلى تفعيلها. راجع [حل المشكلات](README.ar.md#troubleshooting) إذا بقيت الصفحة تستخدم تنسيقًا قديمًا.

<a id="licenses"></a>

## التراخيص

هذه الحزمة المجتمعية المستقلة غير رسمية ولا تتبع هيئة الحكومة الرقمية السعودية. تستخدم الحزمة [ترخيص MIT](../LICENSE). احتفظ بإشعارات [حزم Dev-DGA](../licenses/dev-dga-packages.txt) و[مركز التوثيق](../licenses/dev-dga-hub.txt) و[خط IBM Plex Sans Arabic](../licenses/ibm-plex-sans-arabic.txt) و[خط IBM Plex Mono](../licenses/ibm-plex-mono.txt). لا تستخدم شعارات الجهات الحكومية أو بيانات التسجيل إلا بتفويض من الجهة المصدرة.

</div>
