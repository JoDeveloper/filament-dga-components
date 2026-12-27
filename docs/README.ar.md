<div dir="rtl" lang="ar">

# دليل الاستخدام

[البداية السريعة](../README.ar.md) · [المكوّنات السبعون](components.ar.md) · [English](README.md)

أنشئ نماذج وإجراءات وصفحات باستخدام Filament أو Blade أو Livewire. هذه حزمة مجتمعية غير رسمية، مستقلة عن هيئة الحكومة الرقمية السعودية.

<a id="start-here"></a>

## من أين أبدأ؟

1. <a id="install"></a>[ثبّت الحزمة](installation.ar.md) وسجّل الإضافة في لوحة Filament أو أضف ملفات الحزمة إلى قالب Blade.
2. <a id="examples"></a>أنشئ [نموذجًا في Filament](examples.ar.md#form)، أو <a id="blade"></a>أرسل [نموذج Blade](examples.ar.md#blade)، أو <a id="livewire"></a>اربط [حقلًا بخاصية في Livewire](examples.ar.md#livewire).
3. جرّب أمثلة [حقل النص](components.ar.md#text-input) و[قائمة الاختيار](components.ar.md#select) و[زر الإرسال](components.ar.md#button).

افتح [دليل الأنماط والحالات](variants.ar.md) لمقارنة الإعدادات ونسخ الأمثلة.

استخدم [سمة اللوحة الأصلية](panel-theme.ar.md) لتنسيق اللوحة كاملة مع الاحتفاظ بنماذج Filament وجداولها الحالية. يطبّق الإصدار v0.1.9 إصلاحات الاستجابة والتباين ومؤشر التركيز واتجاه RTL داخل أصول سمة اللوحة المنشورة، بما في ذلك مساعد قيم الرسوم البيانية الخفيف. جرّب [المعاينة العربية عبر الإنترنت](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar) أو [المعاينة الإنجليزية](https://jodeveloper.github.io/filament-dga-components/panel-theme.html).

<a id="find-a-component"></a>

## البحث عن مكوّن

يرتّب [دليل المكوّنات](components.ar.md) العناصر حسب الاستخدام. لكل مكوّن مثالان بلغة PHP وفي قالب Blade، وشرح لربط الحالة أو الأحداث، وقائمة بالقيم الافتراضية، وخطوة للتحقّق من إمكانية الوصول.

يمكنك أيضًا قراءة [النسخة الإنجليزية](components.en.md) أو [الدليل باللغتين](components.md). يعرض الدليل باللغتين المثال الإنجليزي أولًا. افتح **Arabic example** لعرض المثال العربي.

<a id="how-to-guides"></a>

## أدلة عملية

| أريد أن… | الدليل |
| --- | --- |
| أختار صنفًا أو أبحث عن دالة | [مرجع PHP](php-api.ar.md) |
| أحدّث المعاينة عند تغيّر قيمة الحقل | [النماذج التفاعلية](examples.ar.md#reactive-preview) |
| أطلب تأكيد إجراء وأعيد التركيز إلى الزر | [نوافذ الحوار والقوائم](overlays.ar.md) |
| أضيف إشعارًا إلى قائمة الانتظار أو أتحقّق من الوسوم | [الإشعارات والوسوم](notifications-and-tags.ar.md) |
| أضبط البحث أو اختيار نطاق من القيم | [الأوامر وأشرطة التمرير](commands-and-sliders.ar.md) |
| أغيّر الألوان أو الخطوط أو الوضع الداكن | [خصائص التصميم](design-token-mapping.ar.md) |
| أنسّق لوحة Filament الأصلية | [سمة اللوحة الأصلية](panel-theme.ar.md) |
| أفهم إدارة الحالة وتحميل الملفات ونطاق تنسيق اللوحة | [بنية الحزمة وتكاملها](architecture.ar.md) |
| أختبر لوحة المفاتيح وقارئ الشاشة | [إمكانية الوصول](accessibility.ar.md) |

<a id="troubleshooting"></a>

## حل المشكلات

**لا تظهر التنسيقات أو الخطوط.** شغّل `php artisan filament:assets` وتحقّق من أن المتصفح يستطيع تحميل ملفات CSS وWOFF2 المنشورة.

**القائمة لا تفتح.** في [قالب Blade](installation.ar.md#blade)، ضع `@dgaScripts` قبل تشغيل Alpine. يحمّل Livewire مكتبة Alpine تلقائيًا.

**يختفي الاختيار بعد التحديث.** طابق القيمة المحفوظة مع مفتاح أحد الخيارات، ثم راجع مسار حالة الحقل وأخطاء التحقّق.

**اتجاه الكتابة معكوس.** راجع [لغة الطلب واتجاه الصفحة وإعدادات المزوّد](installation.ar.md#language-and-direction) معًا.

<a id="verification-and-maintenance"></a>

## التحقّق والصيانة

<details>
<summary>نتائج الترحيل وتقارير الاختبارات والفحوص اليدوية</summary>

- قارن [جرد المكوّنات الأصلية](component-inventory.ar.md) مع [مصفوفة الترحيل](component-migration-matrix.ar.md) و[التغييرات في واجهة Laravel](migration-progress.ar.md#changes-in-the-laravel-api).
- راجع [فحوص الخصائص العشر](migration-progress.ar.md#property-verification) و[تعديلات التباين الستة](migration-progress.ar.md#visual-comparison).
- اطّلع على [قياسات الأداء](performance.ar.md) و[قائمة فحص Safari](safari.ar.md). ما زال نطق VoiceOver يحتاج إلى تحقّق يدوي.

</details>

<a id="updates"></a>

[تحديث الحزمة](installation.ar.md#updates) · [تشغيل الاختبارات](../CONTRIBUTING.ar.md) · [الأمان](../SECURITY.ar.md) · [سجل التغييرات](../CHANGELOG.ar.md) · [قائمة الإصدار](release.ar.md) · [التراخيص](installation.ar.md#licenses)

</div>
