# مكونات كود المنصات لـ Filament

**مشروع مستقل غير رسمي.** لا تتبع الحزمة هيئة الحكومة الرقمية السعودية، ولم تصدرها الهيئة أو تعتمدها ولا تتولى صيانتها.

[الدليل العربي](docs/components.ar.md) · [English guide](docs/components.en.md) · [المكونات السبعون باللغتين](docs/components.md) · [نتائج سفاري وفحص قارئ الشاشة](docs/safari.md)

[English](README.md) · [أمثلة المكونات السبعين](docs/examples.md) · [مرجع PHP](docs/php-api.md) · [جدول التحقق](docs/component-migration-matrix.md)

توفر الحزمة لكل مكوّن صنف PHP مستقلاً وقالب Blade. تتولى نماذج Filament وLivewire إدارة الحالة والتحقق من المدخلات. تُحمّل الخطوط والأنماط محلياً. يقتصر استخدام React على مقارنة النسخة المرجعية في بيئة التطوير.

**الإصدار الخاص 0.1.1.** راجع [نتائج الاختبارات والقيود](docs/migration-progress.md) و[مصفوفة إتاحة الوصول](docs/accessibility.md) قبل الإطلاق. لا تحمل الحزمة اعتماداً رسمياً من هيئة الحكومة الرقمية.

## التثبيت والتوافق

تتطلب الحزمة PHP من الإصدار 8.4 ضمن السلسلة الثامنة وLaravel 12 أو 13 وFilament بدءاً من 5.12.7 ضمن السلسلة الخامسة وLivewire بدءاً من 4.4.9 ضمن السلسلة الرابعة. جُرّب التثبيت على Laravel 12.78.0 و13.49.0 مع PHP 8.4.29 وFilament 5.12.7 وLivewire 4.4.13.

ثبّت الحزمة من [مستودع GitHub الخاص](https://github.com/JoDeveloper/filament-dga-components) في مجلد التطبيق المستفيد. اضبط [المصادقة في Composer](https://getcomposer.org/doc/articles/authentication-for-private-packages.md#github-oauth) بصلاحية قراءة المستودع في بيئة التطوير والنشر. احتفظ ببيانات الدخول خارج ملفات المشروع ومستودع Git.

```sh
composer config repositories.filament-dga vcs https://github.com/JoDeveloper/filament-dga-components.git
composer require 'filament-dga/filament-dga-components:0.1.1'
php artisan filament:assets
```

تشير الأوامر إلى الوسم الخاص `v0.1.1`. احفظ ملف `composer.lock` ضمن مستودع التطبيق لتثبيت النسخة نفسها عند النشر. للتطوير المحلي راجع [إعداد مسار الحزمة](CONTRIBUTING.md#test-a-local-checkout).

## إعداد اللوحة

استورد `FilamentDga\FilamentDgaPlugin` في مزوّد اللوحة واختر إعداداً واحداً.

| الإعداد | الأثر |
|---|---|
| `$panel->plugin(FilamentDgaPlugin::make());` | تفعيل المكونات في اللوحة المختارة |
| `$panel->plugin(FilamentDgaPlugin::make()->theme()->darkMode());` | تنسيق عناصر Filament وتفعيل الوضع الداكن |
| `$panel->plugin(FilamentDgaPlugin::make()->full());` | إضافة تنسيق هيكل اللوحة والتنقل |

أضف الحقول التالية إلى مصفوفة مكونات النموذج. يستخدم المثال أسماء الأصناف الكاملة.

```php
\FilamentDga\Components\DgaTextInput::make('name')
    ->label('الاسم الكامل')->required()->maxLength(255)->live(onBlur: true),
\FilamentDga\Components\DgaSelect::make('city')
    ->label('المدينة')->options(['riyadh' => 'الرياض', 'jeddah' => 'جدة'])
    ->searchable()->required(),
```

## استخدام Blade وLivewire

ضع `@dgaStyles` في رأس الصفحة و`@dgaScripts` قبل `@livewireScripts` مرة واحدة خارج اللوحات المسجّلة. عرّف `public string $name = '';` في صنف Livewire ثم استخدم القالب التالي.

```blade
<x-dga::dga-provider locale="ar" dir="rtl">
    <x-dga::text-input label="اسم المستفيد" wire:model.live.blur="name" required />
    <x-dga::tag variant="success-subtle">{{ $name }}</x-dga::tag>
</x-dga::dga-provider>
```

للنماذج التقليدية استبدل ربط Livewire بخاصية `name="name"`. يحدد التطبيق اللغة واتجاه الصفحة. استخدم `locale="en" dir="ltr"` للمحتوى الإنجليزي و`mode="dark"` للنطاق الداكن. غيّر ألوان الهوية بواسطة `brand()` وتحقق من التباين بعد التعديل. راجع [دليل الرموز](docs/design-token-mapping.md) و[بنية الحزمة](docs/architecture.md).

## الترحيل والتحديث

ابدأ من [حصر الخصائص الأصلية](docs/component-inventory.md) ثم راجع أمثلة الصنف والقالب. استخدم مخططاً متداخلاً أو مصفوفة للعناصر الفرعية وأحداث المتصفح أو إجراءات Filament للدوال التفاعلية. استخدم جداول Filament ذات الاستعلامات والتقسيم إلى صفحات للقوائم الكبيرة. اضبط الصلاحيات والتحقق من البيانات على الخادم.

راجع أمثلة [ترتيب الأوامر وضبط شريط التمرير](docs/commands-and-sliders.md) و[التحكم في التركيز داخل القوائم والنوافذ](docs/overlays.md) و[إدارة الإشعارات والتحقق من الوسوم](docs/notifications-and-tags.md). يربط [جدول الخصائص](docs/migration-progress.md#property-verification) كل خاصية باختباراتها.

لنشر الإعدادات شغّل `php artisan vendor:publish --tag=filament-dga-config`. بعد التحديث انشر الأصول مجدداً وحدّث ملفات الإعداد والعرض المخزنة مؤقتاً. عند غياب التنسيق افحص مسار الأصول المنشورة. عند تعطل التفاعل افحص ترتيب السكربتات وتأكد من تشغيل نسخة واحدة من Alpine.

راجع [دليل المساهمة](CONTRIBUTING.md) لتشغيل [المعرض](http://127.0.0.1:8731/dga/gallery) و[أمثلة الخدمات](http://127.0.0.1:8731/dga/services) محلياً. افتح «المقارنة البصرية مع المصدر» تحت المعاينة لعرض النتائج. شغّل `npm run catalog` لتوليد كل اللقطات باللغتين. استخدم بيانات تجريبية فقط. الحزمة مرخصة وفق [MIT](LICENSE). احتفظ [بإشعارات المصادر والخطوط](licenses) ولا تستخدم شعار جهة أو رقم تسجيل دون تفويض.
