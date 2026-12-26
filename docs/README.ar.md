# دليل الاستخدام

[البداية السريعة](../README.ar.md) · [دليل المكوّنات السبعين](components.ar.md) · [English](README.md)

**مشروع مستقل غير رسمي.** لم تصدر هيئة الحكومة الرقمية السعودية هذه الحزمة ولم تعتمدها.

[التثبيت](#install) · [نموذج Filament](#examples) · [قالب Blade](#blade) · [ربط Livewire](#livewire) · [التحديث](#updates) · [حل المشكلات](#troubleshooting)

<a id="install"></a>

## التثبيت

ابدأ من [أوامر التثبيت وتسجيل الإضافة](../README.ar.md). إذا كان المستودع خاصًا، تأكّد من صلاحية القراءة لحسابك وحساب النشر. احفظ [بيانات مصادقة Composer](https://getcomposer.org/doc/articles/authentication-for-private-packages.md#github-oauth) خارج المستودع.

عند النشر على PHP 8.3، أنشئ ملف `composer.lock` باستخدام إصدار الخادم ثم نفّذ `composer check-platform-reqs` على الخادم. راجع [الإصدارات المدعومة](installation.md#requirements).

تنسّق الإضافة مكوّنات الحزمة فقط بشكل افتراضي. استخدم `->theme()` لتنسيق عناصر Filament أيضًا، أو `->full()` لتشمل عناصر التنقّل وهيكل اللوحة.

<a id="examples"></a>

## إنشاء نموذج في Filament

أضف أسطر الاستيراد إلى أعلى ملف المورد، ثم ضع الحقول في دالة `form()`.

```php
use Filament\Schemas\Schema;
use FilamentDga\Components\DgaSelect;
use FilamentDga\Components\DgaTextInput;

public static function form(Schema $schema): Schema
{
    return $schema->components([
        DgaTextInput::make('name')
            ->label('اسم المستفيد')
            ->required()
            ->maxLength(255),

        DgaSelect::make('city')
            ->label('المدينة')
            ->options(['riyadh' => 'الرياض', 'jeddah' => 'جدة'])
            ->searchable()
            ->required(),
    ]);
}
```

يحفظ حقل المدينة المفتاح `riyadh` أو `jeddah`. يمكنك تغيير التسمية التي تظهر للمستخدم دون تغيير القيمة المحفوظة.

للمزيد، راجع [حقل النص](components.ar.md#text-input) و[قائمة الاختيار](components.ar.md#select) و[زر الإرسال](components.ar.md#button).

<a id="blade"></a>

## إعداد قالب Blade

اضبط لغة الطلب في Laravel على `ar` وأضف `lang="ar" dir="rtl"` إلى عنصر `html`. خارج لوحة Filament، ضَع التعليمات التالية مرة واحدة في القالب. يحمّل Livewire مكتبة Alpine، لذا ضع `@dgaScripts` قبله.

```blade
<head>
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
```

لتجربة الوضع الداكن داخل جزء من الصفحة، أضف `mode="dark"` إلى المزوّد. [شاهد معاينة اللغتين](preview.png).

<a id="livewire"></a>

## ربط الحقل ببيانات Livewire

عرّف خاصية عامة في صنف المكوّن الأب.

```php
public string $name = '';
```

ضع المثال في واجهة المكوّن. أدخل اسمًا ثم انتقل إلى الحقل التالي. سيعرض الوسم الاسم الذي أدخلته.

```blade
<x-dga::dga-provider locale="ar" dir="rtl">
    <x-dga::text-input label="اسم المستفيد" wire:model.blur="name" />
    <x-dga::tag>{{ $name ?: '—' }}</x-dga::tag>
</x-dga::dga-provider>
```

في نموذج HTML عادي استخدم `name="name"` بدلًا من الربط. تحقّق من القيم على الخادم قبل حفظها.

<a id="updates"></a>

## التحديث

راجع [سجل التغييرات](../CHANGELOG.md) واختبر التحديث محليًا.

```sh
composer update filament-dga/filament-dga-components
php artisan filament:assets
```

احفظ ملف `composer.lock` مع تغييرات التطبيق. أعد نشر الأصول عند النشر على الخادم وحدّث ذاكرة الإعدادات والقوالب المؤقتة إذا كنت تستخدمها.

<a id="troubleshooting"></a>

## حل المشكلات

- **لا تظهر الخطوط أو الألوان.** شغّل `php artisan filament:assets` وتحقّق من تحميل ملفات CSS وWOFF2 في المتصفح.
- **القائمة لا تفتح.** تأكّد من ترتيب تحميل السكربتات ومن وجود نسخة واحدة فقط من Alpine.
- **يختفي الاختيار بعد التحديث.** طابق مفاتيح الخيارات مع القيمة المخزّنة وراجع مسار الحقل.
- **اتجاه الصفحة معكوس.** طابق لغة Laravel واتجاه الصفحة وإعدادات المزوّد.

[مرجع PHP](php-api.md) · [إمكانية الوصول](accessibility.md) · [الأمان](../SECURITY.md) · [التراخيص](installation.md#licenses)
