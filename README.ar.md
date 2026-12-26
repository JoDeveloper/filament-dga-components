# مكوّنات Filament DGA

[التوثيق](docs/README.md) · [المكوّنات السبعون](docs/components.ar.md) · [أمثلة](docs/examples.md) · [English](README.md)

أنشئ نماذج الخدمات بالعربية والإنجليزية في Filament وBlade وLivewire. لكل مكوّن صنف PHP ووسم Blade مستقل. تشمل الحزمة الخطوط المحلية، والكتابة من اليمين إلى اليسار، والوضعين الفاتح والداكن.

> **مشروع مستقل غير رسمي.** لا تتبع هذه الحزمة هيئة الحكومة الرقمية السعودية، ولم تصدرها الهيئة أو تعتمدها ولا تتولى صيانتها.

![نموذج طلب ترخيص بالعربية في الوضع الفاتح وبالإنجليزية في الوضع الداكن، مع حقلي الاسم والمدينة وخيار الإشعارات وزر الإرسال](docs/preview.png)

## التثبيت في تطبيق Filament

نفّذ الأوامر من مجلد تطبيقك. يضيف الأمر الأول مستودع GitHub إلى مصادر Composer. إذا كان المستودع خاصًا، فاضبط [صلاحية القراءة](https://getcomposer.org/doc/articles/authentication-for-private-packages.md#github-oauth) خارج ملفات المشروع.

```sh
composer config repositories.filament-dga vcs \
  https://github.com/JoDeveloper/filament-dga-components.git

composer require 'filament-dga/filament-dga-components:^0.1.3'
php artisan filament:assets
```

يكتشف Laravel مزوّد الخدمة تلقائيًا. تأتي ملفات التنسيق والبرمجة جاهزة للاستخدام، فلا تحتاج إلى تشغيل npm في تطبيقك.

| الاعتمادية | الإصدارات المدعومة | الإصدارات المختبرة |
| --- | --- | --- |
| PHP | من 8.3 ضمن السلسلة 8 | 8.3.38 و8.4.29 |
| Laravel | 12 أو 13 | 12.78.0 و13.49.0 |
| Filament | من 5.12.7 ضمن السلسلة 5 | 5.12.7 |
| Livewire | من 4.4.9 ضمن السلسلة 4 | 4.4.13 |

عند النشر على PHP 8.3، أنشئ ملف `composer.lock` للتطبيق باستخدام PHP 8.3 أو اضبط `config.platform.php` ليطابق نسخة الخادم. نفّذ `composer check-platform-reqs` في بيئة النشر.

## تسجيل الإضافة في اللوحة

استورد `FilamentDga\FilamentDgaPlugin` في مزوّد اللوحة وأضف السطر التالي إلى إعداداتها.

```php
$panel->plugin(FilamentDgaPlugin::make());
```

يقتصر التنسيق افتراضيًا على مكوّنات الحزمة. استدعِ `->theme()` على الإضافة لتنسيق عناصر Filament الأصلية، أو `->full()` لتشمل التنقّل وهيكل اللوحة. تظل اللوحات الأخرى على مظهرها الحالي.

## أنشئ أول نموذج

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

### استخدم Blade أو Livewire

خارج اللوحة، أضف [تعليمات القالب](docs/architecture.md#standalone-layout) مرة واحدة. عرّف الخاصية `public string $name = '';` في مكوّن Livewire الأب. يتحدّث الوسم عندما ينتقل التركيز من حقل الاسم.

```blade
<x-dga::dga-provider locale="ar" dir="rtl">
    <x-dga::text-input label="اسم المستفيد" wire:model.blur="name" />
    <x-dga::tag>{{ $name }}</x-dga::tag>
</x-dga::dga-provider>
```

لنموذج HTML عادي استبدل الربط بالسمة `name="name"`. اضبط لغة Laravel ولغة الصفحة لتطابقا المحتوى. استخدم `locale="en" dir="ltr"` للإنجليزية، و`mode="dark"` لتطبيق الوضع الداكن داخل المزوّد.

## اختر الدليل المناسب

- **تصفّح المكوّنات** [بالعربية](docs/components.ar.md) أو [بالإنجليزية](docs/components.en.md) أو [باللغتين](docs/components.md).
- **اربط الحقول والإجراءات** باستخدام [أمثلة Livewire](docs/examples.md) و[مرجع PHP](docs/php-api.md).
- **خصّص مظهر اللوحة** عبر [الألوان والخطوط ورموز التصميم](docs/design-token-mapping.md).
- **راجع جاهزية التطبيق** من خلال [إتاحة الوصول](docs/accessibility.md) و[اختبارات سفاري](docs/safari.md) و[فروق التنفيذ](docs/migration-progress.md).
- **شغّل المعرض المحلي** وجرّب 15 سيناريو للخدمات العربية باتباع [دليل المساهمة](CONTRIBUTING.md).

## التحديث والدعم

احفظ `composer.lock` ضمن مستودع التطبيق. أعد تشغيل `php artisan filament:assets` بعد كل تحديث وحدّث ذاكرة التخزين المؤقت للإعدادات والقوالب.

[سجل التغييرات](CHANGELOG.md) · [حل المشكلات](docs/README.md#troubleshooting) · [الإبلاغ عن خلل](https://github.com/JoDeveloper/filament-dga-components/issues) · [الإبلاغ عن مشكلة أمنية](SECURITY.md)

## الترخيص ونسب العمل

تخضع الحزمة [لترخيص MIT](LICENSE). احتفظ بإشعارات [حزم Dev-DGA](licenses/dev-dga-packages.txt) و[موقع التوثيق](licenses/dev-dga-hub.txt) وخطّي [IBM Plex Sans Arabic](licenses/ibm-plex-sans-arabic.txt) و[IBM Plex Mono](licenses/ibm-plex-mono.txt). يتطلب استخدام الشعارات الحكومية وبيانات التسجيل إذن الجهة المصدرة.
