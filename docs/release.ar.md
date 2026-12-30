<div dir="rtl" lang="ar">

<a id="release-checklist"></a>

# قائمة إصدار الحزمة

[التوثيق](README.ar.md) / [المساهمة](../CONTRIBUTING.ar.md) / [سجل التغييرات](../CHANGELOG.ar.md) / [English](release.md)

استخدم هذه القائمة لإصدار تصحيح من مستودع المصدر. يجعل وسم Git الإصدار قابلًا للتثبيت من GitHub لمن يملك صلاحية القراءة. ويظل فتح المستودع للعامة وإدراجه في Packagist قرارين منفصلين.

<a id="1-verify-the-candidate"></a>

## 1. تحقّق من الإصدار المرشّح

- [ ] حدّث [سجل التغييرات](../CHANGELOG.ar.md) وأمثلة التثبيت بالعربية والإنجليزية وملاحظات التوافق وإشعارات الجهات الخارجية.
- [ ] نفّذ [تسلسل التحقق الكامل](../CONTRIBUTING.ar.md#verify-changes) على الإصدار المرشّح. راجع أي لقطة شاشة تغيّرت و[حدود مراجعة إمكانية الوصول](accessibility.ar.md).
- [ ] راجع الفروقات وافحص جميع مراجع Git بحثًا عن بيانات الاعتماد والبيانات الشخصية وبيانات العملاء الحقيقية. راجع مؤلفي الالتزامات والوسوم على حدة.
- [ ] تأكّد من بقاء مشروع npm خاصًا. فهو يبني الأصول لهذه الحزمة عبر Composer.

<a id="2-inspect-the-distribution"></a>

## 2. افحص التوزيعة

نفّذ فحص الأرشيف على نسخة نظيفة ملتزم بها. يقارن الفحص أسماء الملفات ومحتواها بملفات التشغيل والتوثيق والخطوط والتراخيص المتتبعة.

<div dir="ltr">

```sh
composer validate --strict
composer dga:package
```

</div>

استخدم `php scripts/check-archive.php path/to/package.zip` لفحص ملف ZIP تم تنزيله مقارنة بالمستودع نفسه. تستبعد التوزيعة الاختبارات وخادم التطوير والملفات المحلية ومصادر البناء وملفات قفل مديري الحزم. تبقى الروابط إلى هذه الملفات متاحة على GitHub.

<a id="3-verify-a-release-tag"></a>

## 3. تحقّق من وسم الإصدار

1. تأكّد من تطابق الفرع البعيد مع الالتزام الذي اجتاز الاختبارات ومن عدم استخدام الوسم المقترح. أنشئ الوسم لذلك الالتزام وادفعه بعد المراجعة فقط.
2. ثبّت الوسم باستخدام Composer في تطبيقين نظيفين على Laravel 12 و13 عبر [دليل التثبيت باستخدام Composer](installation.ar.md#install-with-composer). أضف الخيار `--prefer-dist`.
3. انشر الأصول، وخزّن الإعدادات والقوالب مؤقتًا، ثم نفّذ [فحوصات التطبيق المستهلك](../CONTRIBUTING.ar.md#consumer-checks). تأكّد من عمل المكوّنات السبعين واللغتين مع استبعاد اعتماديات التطوير.

أبقِ الإصدار خارج `composer.json`. يقرأ Composer الإصدار من [وسوم نظام التحكم في الإصدارات](https://getcomposer.org/doc/04-schema.md#version).

<a id="4-prepare-for-public-access"></a>

## 4. جهّز الإتاحة العامة

- راجع [تغييرات مستوى ظهور GitHub](https://docs.github.com/en/repositories/managing-your-repositorys-settings-and-features/managing-repository-settings/setting-repository-visibility) مع المالك. افحص الملفات التاريخية وعناوين بريد المؤلفين ومحتوى المشكلات وسجلات سير العمل والملفات الناتجة.
- تأكّد من حقوق إعادة التوزيع وأبقِ إشعار المشروع المستقل ظاهرًا. تحقّق من [قناة الإبلاغ الخاصة](../SECURITY.ar.md) المتاحة للقرّاء.
- بعد موافقة المالك على الإتاحة العامة، تحقّق من إمكانية الاستنساخ دون مصادقة ومن تثبيت Composer جديد. اتبع [إرشادات الإرسال إلى Packagist](https://packagist.org/about) للمستودع واسم حزمة Composer.
- تحقّق من التثبيت النظيف **من دون مصدر VCS مخصص** قبل تبسيط أوامر التثبيت في README.

<a id="online-demo"></a>

## المعرض التفاعلي عبر الإنترنت

بعد كل دفعة تغييرات إلى فرع `main`، تتحدّث [الأدلة ومعرض المكوّنات](https://jodeveloper.github.io/filament-dga-components/#ar/installation) و[معاينة سمة اللوحة](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar) عند نجاح مهام الاختبار الأربع. تنشر GitHub Pages ملفّي `index.html` و`panel-theme.html` اللذين اجتازا الاختبارات فقط. تدعم الصفحتان العربية والإنجليزية. يتخطّى سير العمل النشر في طلبات السحب والمستودعات الخاصة.

افتح الرابطين في متصفّح دون تسجيل الدخول. إذا لم تظهر آخر التغييرات، فتأكّد من اختيار **GitHub Actions** مصدرًا للنشر في [إعدادات Pages](https://github.com/JoDeveloper/filament-dga-components/settings/pages)، ثم شغّل [فحوص الحزمة](https://github.com/JoDeveloper/filament-dga-components/actions/workflows/tests.yml) على فرع `main`. يمكنك أيضًا [إنشاء نسخة تعمل دون اتصال](../CONTRIBUTING.ar.md#offline-demo).

<a id="recover-from-a-regression"></a>

## استعادة الإصدار بعد تراجع

استعد ملف `composer.lock` الأخير العامل في التطبيق المستهلك، ثم نفّذ `composer install` وأعد نشر الأصول. حدّث ذاكرة الإعدادات والقوالب المؤقتة في التطبيق. أصدِر تصحيحًا جديدًا بوسم جديد واترك الوسوم السابقة كما هي.

</div>
