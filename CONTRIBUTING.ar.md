<div dir="rtl" lang="ar">

<a id="development-guide"></a>

# دليل التطوير

[التوثيق](docs/README.ar.md) / [English](CONTRIBUTING.md)

يحتوي هذا المستودع على حزمة Composer، وبيئة العمل المحلية، ومشروع مقارنة المصدر الأصلي، ومجموعة اختبارات المتصفح. الحزمة مشروع مجتمعي مستقل وغير رسمي، ولا تتبع هيئة الحكومة الرقمية السعودية.

استخدم PHP 8.3 أو 8.4، وComposer 2، وSQLite، وإصدار Node.js الذي يدعمه Vite 8. استُخدم Node 26.15.0 في التشغيل المرجعي. أبقِ بيئة العمل على loopback. فهي تستخدم مسارات تطوير وبيانات محاكاة وتخزينًا محليًا ومفتاح تطبيق يُنشأ تلقائيًا.

<a id="offline-demo"></a>

## المعارض عبر الإنترنت ودون اتصال

افتح [دليل التثبيت](https://jodeveloper.github.io/filament-dga-components/#ar/installation) أو [معرض المكوّنات](https://jodeveloper.github.io/filament-dga-components/#ar/button) أو [سمة اللوحة](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar) بالعربية والإنجليزية. يعمل الملفان بالكامل داخل المتصفّح.

أنشئ نسخًا تعمل دون اتصال بتنفيذ الأوامر التالية من جذر المستودع.

<div dir="ltr">

```sh
composer install
npm ci
npm run demo
```

</div>

افتح `test-results/demo/index.html` للأدلة ومعرض المكوّنات و`test-results/demo/panel-theme.html` لمعاينة سمة اللوحة الأصلية. أبقِ الملفين في المجلد نفسه لأن الروابط بينهما نسبية. لاختبار الملفين، ثبّت Chromium عبر Playwright ثم شغّل `npm run demo:test`. تعمل التفاعلات في المعرضين داخل المتصفّح. لتجربة التحقّق على الخادم ورفع الملفات وطلبات Livewire، استخدم [بيئة عمل Laravel](#set-up-the-workbench).

أضف الأمثلة إلى `workbench/demo/variants/`. لكل مثال تسمية بالإنجليزية وأخرى بالعربية وخصائص تعدّل المثال الافتراضي. يمكنك إضافة قيمة رابعة لاختيار مكوّن مرافق مثل `avatar-group` بخصائص مستقلة. نفّذ `php scripts/component-guide.php` لتحديث [دليل الأنماط](docs/variants.ar.md) ثم `composer dga:guides` للتحقّق من النسختين.

<a id="set-up-the-workbench"></a>

## إعداد بيئة العمل

نفّذ الأوامر التالية من جذر المستودع. استخدم خادم Artisan حتى يتمكن Laravel من تقديم مسار JavaScript الخاص بـ Livewire في PHP 8.3.

<div dir="ltr">

```sh
composer install
npm ci
npm ci --prefix tests/Visual
node_modules/.bin/playwright install chromium --only-shell
npm run build
php workbench/artisan filament:assets
php workbench/artisan serve --host=127.0.0.1 --port=8731 --no-reload --tries=1
```

</div>

افتح المعرض [بالإنجليزية](http://127.0.0.1:8731/dga/gallery) أو [بالعربية](http://127.0.0.1:8731/dga/gallery?lang=ar). تستخدم [سيناريوهات الخدمات](http://127.0.0.1:8731/dga/services?screen=wizard) اللغة العربية. اضبط `DGA_URL` عند استخدام منفذ آخر. أعد بناء الأصول ونشرها بعد تغييرات المتصفح أو القوالب وقبل بدء مجموعة اختبارات المتصفح.

<a id="test-a-local-checkout"></a>

## اختبار نسخة محلية

استخدم تطبيق Laravel منفصلًا واستبدل المسار التالي بالمسار المطلق لهذا المستودع.

<div dir="ltr">

```sh
composer config repositories.filament-dga path /absolute/path/to/filament-dga
composer require 'filament-dga/filament-dga-components:@dev' --update-no-dev
php artisan filament:assets
```

</div>

استخدم تعريف مستودع واحدًا للحزمة في كل مرة. يختبر [التثبيت من وسم الإصدار](README.ar.md#install-in-an-existing-filament-application) توزيعة GitHub. تُحفظ الأصول الإنتاجية في `dist/` لأن التطبيقات المستفيدة تحمّلها مباشرة. أبقِ تخزين بيئة العمل وبيانات الاعتماد ومجلدات الاعتماديات وملفات الالتقاط الخام خارج Git.

<a id="edit-components-and-guides"></a>

## تعديل المكوّنات والأدلة

يحتاج كل عنصر في الجرد إلى صنف PHP مستقل، وقالب Blade، ومثالين بالعربية والإنجليزية، وتغطية آلية. أضف اختبار تراجع للسلوك الذي يتغير. استخدم محتوى اصطناعيًا في الأمثلة ولقطات الشاشة. حافظ على التسميات والأحداث وملاحظات إتاحة الوصول في [component-usage.json](https://github.com/JoDeveloper/filament-dga-components/blob/main/scripts/component-usage.json) وفق ترتيب الجرد. يخزن الملف ملاحظة الاستخدام وقائمة الطرق والربط وفحص إتاحة الوصول باللغتين لكل مكوّن.

شغّل مولّد الأدلة بعد تعديل الجرد أو بيانات الاستخدام أو الأمثلة.

اكتب النسخة الإنجليزية الافتراضية في `name.md` ونسختها العربية الكاملة في `name.ar.md`. أضف رابط تبديل اللغة قرب عنوان كل صفحة. يشترك دليل المكوّنات الإنجليزي والدليل باللغتين في النسخة العربية نفسها. ضع النص العربي في حاوية من اليمين إلى اليسار وأمثلة البرمجة في حاويات من اليسار إلى اليمين.

يحتوي [قاموس الجرد العربي](https://github.com/JoDeveloper/filament-dga-components/blob/main/scripts/inventory-descriptions.ar.json) على ترجمات أوصاف الخصائص. استخدم نص الوصف الأصلي كاملًا كمفتاح، واحتفظ بمقاطع الشيفرة كما وردت في المصدر.

<div dir="ltr">

```sh
php scripts/component-guide.php
php scripts/component-guide.php --check
```

</div>

يحافظ المولّد على الأدلة [المشتركة](docs/components.md) و[الإنجليزية](docs/components.en.md) و[العربية](docs/components.ar.md). يتحقّق `composer dga:guides` من الأدلة المولّدة وروابط تبديل اللغة والروابط الداخلية. يعيد `npm run docs` إنشاء جرد المصدر، ومصفوفة الترحيل، وأدلة المكوّنات. تحتوي فهارس PHP وSafari وصفحة الأمثلة على فهارس مولّدة بين علامات `catalog`. عدّل الإرشادات المحيطة بهذه العلامات مباشرة.

تستخدم المعاينة قوالب Blade الحقيقية من بيئة العمل المحلية.

<div dir="ltr">

```sh
node scripts/preview.mjs
```

</div>

ينشئ الأمر [docs/preview.png](docs/preview.png) بعد تشغيل بيئة العمل. راجع لوحتي الوضع الفاتح بالعربية والداكن بالإنجليزية قبل تحديث صورة المعاينة في README.

<a id="screen-reader-review"></a>

## مراجعة قارئ الشاشة

استخدم [قائمة Safari باللغتين](docs/safari.ar.md) و[صفحة القارئ المحلية](http://127.0.0.1:8731/screen-reader?lang=ar) للمراجعة اليدوية. صفحة القارئ مسار تطوير، ولا تبدأ جولة التركيز فيها إلا عند طلبها. شغّل الفحوص الآلية بالأمر التالي.

<div dir="ltr">

```sh
node tests/Browser/screen-reader.mjs
```

</div>

تغطي النتيجة الآلية الأسماء والأدوار والتركيز والحالة في Chromium وFirefox وWebKit عند تثبيت هذه المحركات. لا يمكنها إثبات نطق VoiceOver أو النطق الصحيح أو ترتيب Rotor أو التوقيت. سجّل هذه الملاحظات منفصلة وأبقِ هذا القيد ظاهرًا في التوثيق.

<a id="verify-changes"></a>

## التحقق من التغييرات

يختبر سير عمل GitHub PHP 8.3 و8.4 مع Laravel 12 و13. ويشغّل الاختبارات ويجرّب التثبيت في تطبيق جديد على Laravel 12 مع PHP 8.6 لاكتشاف أي أعطال في الجلسات. يستهدف ملف القفل PHP 8.3 وLaravel 13. أعد إنشاءه على PHP 8.3 حتى يتمكن المساهمون من تشغيل `composer install` على كلا الإصدارين. يتحقق سير العمل أيضًا من الأرشيف وبناء الأصول وبعض أمثلة Chromium. شغّل فحوص المتصفح المرئية وفحوص [إتاحة الوصول](docs/accessibility.ar.md) محليًا قبل الإصدار.

شغّل الفحوص المركّزة أثناء التطوير، ثم نفّذ التسلسل الكامل قبل المراجعة.

<div dir="ltr">

```sh
composer validate --strict
composer audit --locked
npm audit
npm --prefix tests/Visual audit
composer dga:guides
composer lint
composer analyse -- --debug
composer dga:test
npm run lint
npm run panel:audit
composer dga:audit
composer dga:compare
npm run catalog
composer dga:visual
npm run regression
npm run browser
npm run benchmark
node scripts/performance.mjs
npm run docs
```

</div>

يغطي `browser` الشريحة العمودية وصفحات الخدمات وإجراءات Livewire وتشغيل لوحة المفاتيح والتخطيطات الضيقة والمعرض باللغتين. يمكن استخدام `ITEMS=button,modal GALLERY_OUTPUT=test-results/selected npm test` أثناء التطوير. لا يمكن لتشغيل جزئي إعادة إنشاء مصفوفة التغطية.

يفحص `npm run panel:audit` محددات السمة ومتغيراتها ونطاق تطبيقها. لتشغيل اختبارات [سمة اللوحة](docs/panel-theme.ar.md) وحدها، استخدم `npm run panel:test` أثناء تشغيل الخادم المحلي. يشملها أيضًا `npm run browser`.

يفحص `npm run accessibility` التخطيطات الضيقة وتكبير النص ومراجع ARIA والأسماء المتاحة وحجم الأهداف وترتيب التنقل إلى الأمام والخلف. استخدم `node tests/Browser/semantics.mjs` لعزل فحوص لوحة المفاتيح والمؤشر. اضبط `DGA_BROWSER=firefox` أو `DGA_BROWSER=webkit` عند تكرار جزء من الاختبارات في محرك آخر.

يقارن `composer dga:visual` 380 حالة بمرجع React غير المعدّل. يكرر `npm run regression` الحالات مع تصحيحات التباين المعتمدة، ويقارن 28 تفاعلًا لشريط التمرير وقيم الإرسال الخاصة بها. يقارن `npm run catalog` كل عائلة في خمسة عروض باللغتين والوضعين. يسجل المرجع الأصلي ويتحقق من تطابق الارتفاع ولا يقبل إلا تصحيحات تباين النص الستة الموثقة.

يجب تشغيل القياس على خادم خامل قبل `node scripts/performance.mjs`. يتوقع `npm run docs` تقارير كاملة للمعرض وإتاحة الوصول وتغيير الحجم والدلالات وشريط التمرير والحالات والفهرس. ويتحقق من مطابقة الخصائص، ويعيد إنشاء الجرد والمصفوفة، وينسخ ستة أزواج من لقطات الشاشة إلى `docs/visual-evidence/`. تبقى لقطات الفهرس البالغ عددها 140 محلية داخل `test-results/`.

<a id="consumer-checks"></a>

## فحوص التطبيق المستفيد

لتشغيل الفحوص نفسها التي يجريها CI، احفظ التغييرات في Git أولًا وتأكد من أن نسخة العمل نظيفة. يتحقّق كل أمر من أرشيف ZIP للمراجعة `HEAD`، ثم يثبّت الحزمة في تطبيق Laravel مؤقت من دون اعتماديات التطوير ويحذف التطبيق عند انتهاء الفحص. ستحتاج إلى Bash وComposer وGit وأداة `unzip`.

<div dir="ltr">

```sh
bash tests/Installation/consumer.sh 12
bash tests/Installation/consumer.sh 13
```

</div>

<a id="test-a-specific-checkout-or-tag"></a>

### اختبار نسخة محلية أو وسم محدّد

أنشئ تطبيقات Laravel 12 وLaravel 13 جديدة خارج هذا المستودع. ثبّت النسخة المحلية نفسها أو وسم Git باستخدام `--update-no-dev`، ثم انشر الأصول وخزّن الإعدادات والقوالب مؤقتًا.

<div dir="ltr">

```sh
php artisan package:discover
php artisan filament:assets
php artisan config:cache
php artisan view:cache
php /absolute/path/to/filament-dga/tests/Installation/check.php
```

</div>

شغّل السكربت من نسخة المصدر المطابقة للإصدار المثبّت. يتحقق من اكتشاف المزوّد، وتطابق بصمات CSS وJavaScript، وجميع الخطوط الموزعة، وروابط الخصائص العشرة المركّزة، و140 مثال Blade محليًا، و138 تركيبًا لمخططات Livewire، وإشعارين أصليين. يجب ألا يعرّض التطبيق بيئة العمل أو أصناف التطوير.

عند إصدار نسخة ملتزم بها، اتبع [قائمة الإصدار](docs/release.ar.md) وشغّل `composer dga:package` من نسخة نظيفة. يقارن فحص الأرشيف ملف ZIP مع `HEAD` الحالي، لذلك يأتي بعد commit الإصدار وقبل دفع الوسم. ويتحقق من الأصناف والقوالب والإعدادات والأصول والتوثيق وإشعارات التراخيص، ويرفض ملفات التطوير.

<a id="contribute-safely"></a>

## المساهمة بأمان

اعمل على فرع من `main`. أبقِ إشعار المشروع العام باللغتين العربية والإنجليزية. صف أثر التغيير على إتاحة الوصول في طلب السحب وأضف اختبار تراجع. لا تضف أصولًا بعيدة أو React إلى البناء الإنتاجي. أرسل البلاغات الحساسة عبر [عملية الأمان](SECURITY.ar.md).

<a id="review-a-new-dev-dga-version"></a>

## مراجعة إصدار جديد من Dev-DGA

1. أنشئ فرع مراجعة. ثبّت إصدارات CSS والرموز وReact المرشحة في الجذر و`tests/Visual`، ثم حدّث ملفي القفل. راجع التراخيص والاعتماديات النظيرة. نزّل [موقع التوثيق العام](https://github.com/DevDhaif/dev-dga-hub) المطابق إلى `.reference/hub` عند الحاجة إلى بيانات جديدة.
2. شغّل `composer dga:audit` و`composer dga:compare`. راجع `test-results/upstream-diff.json` بحثًا عن العائلات الجديدة أو المحذوفة، والتصديرات غير المصنفة، وتغييرات المصدر والرموز والاعتماديات والتصريح العام. يفشل خط الأساس المتغير حتى تتم مراجعته.
3. حدّث الترجمات وواجهات PHP وقوالب العرض والأمثلة والأصول والاختبارات صراحة. أعد مراجعة إرشادات DGA الرسمية ونسب العمل. لا يحدّث التدقيق كود التنفيذ.
4. بعد الموافقة شغّل `node scripts/audit.mjs --snapshot` لاستبدال الجرد والبصمات عمدًا. نفّذ تسلسل التحقق الكامل، وحدّث إصدار خط الأساس وcommit في التوثيق، ثم أعد فحوص التطبيق المستفيد وراجع كل لقطة شاشة تغيرت.

</div>
