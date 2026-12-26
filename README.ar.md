# مكوّنات Filament DGA

تضم الحزمة 70 مكوّنًا لتطبيقات Filament وBlade وLivewire. تدعم العربية والإنجليزية، واتجاه الكتابة من اليمين إلى اليسار، والوضع الداكن.

[التوثيق](docs/README.ar.md) · [تصفّح المكوّنات](docs/components.ar.md) · [أمثلة عملية](docs/README.ar.md#examples) · [English](README.md)

**مشروع مستقل غير رسمي.** لا تتبع هذه الحزمة هيئة الحكومة الرقمية السعودية ولم تصدرها الهيئة أو تعتمدها.

## التثبيت

ابدأ من مجلد تطبيقك. تحتاج إلى PHP من الإصدار 8.3 وLaravel 12 أو 13 وFilament من الإصدار 5.12.7 وLivewire من الإصدار 4.4.9.

```sh
composer config repositories.filament-dga vcs \
  https://github.com/JoDeveloper/filament-dga-components.git
composer require 'filament-dga/filament-dga-components:^0.1.3'
php artisan filament:assets
```

تتضمن الحزمة ملفات التنسيق والبرمجة والخطوط الجاهزة. إذا تعذّر التثبيت، تحقّق من [صلاحية القراءة في GitHub](docs/README.ar.md#install).

## تسجيل الإضافة

استورد صنف الإضافة في مزوّد اللوحة وأضفها إلى إعدادات اللوحة الحالية.

```php
use FilamentDga\FilamentDgaPlugin;

$panel->plugin(FilamentDgaPlugin::make());
```

## إضافة حقل

استورد الصنف في ملف المورد، ثم أضف الحقل إلى مخطط النموذج.

```php
use FilamentDga\Components\DgaTextInput;

DgaTextInput::make('name')
    ->label('اسم المستفيد')
    ->required()
    ->maxLength(255);
```

[إنشاء نموذج كامل](docs/README.ar.md#examples) · [استخدام Blade](docs/README.ar.md#blade) · [ربط Livewire](docs/README.ar.md#livewire)

## التحديث والدعم

بعد كل تحديث شغّل `php artisan filament:assets` وراجع [خطوات التحديث](docs/README.ar.md#updates).

[سجل التغييرات](CHANGELOG.md) · [حل المشكلات](docs/README.ar.md#troubleshooting) · [المساهمة](CONTRIBUTING.md) · [الأمان](SECURITY.md) · [ترخيص MIT](LICENSE)
