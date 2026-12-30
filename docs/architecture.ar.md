<div dir="rtl" lang="ar">

# بنية الحزمة وتكاملها

[English](architecture.md) / [التوثيق](README.ar.md) / [دليل المكوّنات](components.ar.md)

استخدم الحزمة كمكوّنات Filament أصلية أو وسوم Blade مستقلة أو عناصر Livewire، مع إبقاء الحالة والتحقق والصلاحيات لدى تطبيقك.

راجع [دليل التثبيت](installation.ar.md) لمتطلبات PHP 8.3 فأحدث وLaravel 12 أو 13 وFilament 5 وLivewire 4.

<a id="register-a-panel"></a>

## تسجيل لوحة

<div dir="ltr">

```sh
php artisan filament:assets
```

</div>

سجّل الإضافة في كل لوحة تستخدم مكوّنات DGA.

<div dir="ltr">

```php
use Filament\Panel;
use FilamentDga\FilamentDgaPlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        ->id('services')
        ->path('services')
        ->plugin(FilamentDgaPlugin::make());
}
```

</div>

يحمّل <span dir="ltr">`make()->componentsOnly()`</span> ملفات تنسيق المكوّنات وبرمجياتها. أضف <span dir="ltr">`theme()`</span> لتنسيق عناصر Filament الأصلية. يحمّل <span dir="ltr">`full()`</span> أصول المكوّنات وسمة اللوحة الأصلية كاملة، بما في ذلك التنقّل وهيكل اللوحة. يطبّق <span dir="ltr">`panelTheme()`</span> السمة الأصلية كاملة دون أصول مكوّنات DGA.

<a id="integration-paths"></a>

## مسارات التكامل

| ما تبنيه | الاستخدام | مالك الحالة |
| --- | --- | --- |
| نموذج أو مورد Filament | حقل `Dga*` داخل `Schema` | Filament |
| إجراء أو إشعار في اللوحة | إجراء أو إشعار `Dga*` | Filament والتطبيق المضيف |
| مخطط عرض | مكوّن مخطط `Dga*` | مخطط التطبيق المضيف |
| صفحة خارج لوحة | وسم Blade من نوع `x-dga::` | Blade وLivewire عند الحاجة |
| جدول بيانات | جداول Filament الأصلية مع أعمدة أو مرشحات DGA | Filament والاستعلام |

تقدم الحزمة 70 عائلة عبر أصناف PHP ووسوم `x-dga::` مستقلة. يسجل الاكتشاف التلقائي القوالب والترجمات والأصول التي تُحمّل عند الطلب. لا تضيف الحزمة مسارات أو middleware أو كائنات قاعدة بيانات أو إعادة ضبط عامة أو إعدادات افتراضية للمكوّنات أو صفحات المعرض. تبقى مساحة `Workbench` والمعرض وحزم مقارنة React خارج مزوّد الخدمة.

يتبع التكامل [عقد إضافة لوحة Filament](https://filamentphp.com/docs/5.x/plugins/panel-plugins)، و[تسجيل الأصول](https://filamentphp.com/docs/5.x/advanced/assets)، و[ربط الحقول المخصّصة](https://filamentphp.com/docs/5.x/forms/custom-fields)، و[عرض أبناء المخطط](https://filamentphp.com/docs/5.x/schemas/custom-components). يوفر Laravel [اكتشاف الحزم ومواردها](https://laravel.com/docs/13.x/packages).

<a id="standalone-blade-and-livewire"></a>

## استخدام Blade وLivewire خارج اللوحة

أضف كل توجيه مرة واحدة. حمّل برمجيات DGA قبل Alpine. يوفّر Livewire Alpine عادةً، لذلك لا تضف نسخة ثانية منه.

<a id="standalone-layout"></a>

### القالب المستقل

<div dir="ltr">

```blade
<head>
    @livewireStyles
    @dgaStyles
</head>
<body>
    <x-dga::dga-provider locale="ar" dir="rtl">
        <x-dga::text-input
            id="applicant"
            label="اسم المستفيد"
            wire:model.live="name"
            required
        />
        <x-dga::tag variant="success-subtle">معتمد</x-dga::tag>
    </x-dga::dga-provider>

    @dgaScripts
    @livewireScripts
</body>
```

</div>

عرّف `public string $name = '';` في مكوّن Livewire الأب. في نموذج HTML عادي، استبدل الربط
بـ `name="name"` واستخدم معالج الإرسال لدى التطبيق. اجعل لغة الطلب وسمتي `lang` و`dir` في
المستند متوافقة مع المحتوى. يحدد المزوّد `locale` و`dir` و`mode` و`theme` للعناصر التابعة.

<a id="panel-scope-and-themes"></a>

## نطاق اللوحة والمظهر

| الإعداد | النتيجة |
| --- | --- |
| لا توجد إضافة | تبقى الأصول متوقفة ما لم يطلبها قالب. |
| <span dir="ltr">`FilamentDgaPlugin::make()->componentsOnly()`</span> | تحمّل تنسيقات وبرمجيات المكوّنات مرة واحدة في اللوحة. |
| <span dir="ltr">`make()->theme()`</span> | ينسّق عناصر التحكم والأسطح الأصلية ويضيف `dga-theme`. |
| <span dir="ltr">`make()->full()`</span> | يحمّل CSS وJavaScript للمكوّنات مع CSS سمة اللوحة ومساعد الرسوم البيانية، ويحافظ على الصنفين `dga-theme` و`dga-full` للتوافق. |
| <span dir="ltr">`make()->panelTheme()`</span> | يحمّل `filament-dga-panel.css` ومساعد الرسوم البيانية الخفيف `filament-dga-panel.js` والخطوط المحلية لهيكل اللوحة الأصلي. تبقى بيئة تشغيل مكوّنات DGA غير محمّلة. |
| <span dir="ltr">`componentsOnly()`</span> | يعيد الإعداد إلى نطاق المكوّنات. |

راجع [دليل سمة اللوحة](panel-theme.ar.md) لمعرفة طريقة التفعيل وخيارات الألوان.

تتبع الحزمة تفضيل Filament عند ترك <span dir="ltr">`darkMode()`</span> دون ضبط. ويفوّض تمرير `true` أو `false` ذلك التفضيل
صراحةً. يفعّل صنف <span dir="ltr">`.dark`</span> في Filament والسمة `data-theme="dark"` قواعد الوضع الداكن.
يمكن للمزوّدات المتداخلة تحديد نطاق فاتح أو داكن محلي دون تغيير السلف.

استخدم <span dir="ltr">`brand([600 => '#124532', 'foreground' => '#fff'])`</span> لدرجات الهوية المحلية
للوحة. المفاتيح المدعومة هي 25 و50 و100 حتى 900 بالمئات و`foreground`.
استخدم قيمة hex من ثلاثة أو ستة أرقام وافحص الوضعين بعد أي تخصيص. راجع [دليل رموز
التصميم](design-token-mapping.ar.md).

تحمّل أوضاع المكوّنات ملف التنسيق وملف JavaScript. يحمّل وضعا <span dir="ltr">`panelTheme()`</span> و<span dir="ltr">`full()`</span> ملف تنسيق اللوحة المنفصل ومساعد قيم الرسوم البيانية الخفيف. يقرأ المساعد قيم الرسوم البيانية الأصلية عند توفرها، وينسقها وفق لغة اللوحة، ويمكن تعطيله لرسم محدد باستخدام <span dir="ltr">`options.plugins['filament-dga-values'] = false`</span>. يضيف وضعا <span dir="ltr">`theme()`</span> و<span dir="ltr">`full()`</span> برنامجًا يعيّن الأصناف على عنصر `body`. يقتصر تأثير السمة الكاملة في وضعَي <span dir="ltr">`full()`</span> و<span dir="ltr">`panelTheme()`</span> على اللوحة التي تحمل علامة السمة داخل `body`. تتحقق الخطافات من اللوحة النشطة وتستخدم قيمة `nonce` المهيّأة في Vite للتنسيقات المضمّنة. اختبر سياسات CSP المخصّصة والتنقّل داخل SPA في تطبيقك.

<a id="rendering-and-state"></a>

## العرض والحالة

<details>
<summary>كيف تخزّن مسارات التكامل الحالة</summary>

- تستخدم الحقول الأصلية مسارات حالة Filament والتحقق والعلاقات والظهور والصلاحيات
  وتحويل الحالة.
- تحافظ الحقول المخصّصة مثل التقييم ونطاق التاريخ والتقويم الهجري الاختياري
  وشرائط التمرير المتقدمة وحقول الوسوم على غلاف Filament ومعدّلات wire:model.
- تمتد مكوّنات التخطيط والعرض من أساس مكوّنات المخطط. تتقدم العناصر الابنة في
  <span dir="ltr">`schema()`</span> على <span dir="ltr">`content()`</span>. يستقبل <span dir="ltr">`make()`</span> مفتاح المكوّن.
- تستخدم الإجراءات والإشعارات الأصلية تركيب Filament والصلاحيات والنماذج والإرسال.
  يوفر [مخزن الإشعارات المسمى](notifications-and-tags.ar.md) قائمة محلية مستقلة.
- تحتفظ أعمدة الحالة والمرشحات وعناصر قوائم المعلومات بسلوك الاستعلام والصفحات
  والتصفية وتنسيق الحالة في Filament.
- تُعرض مكوّنات Blade المستقلة من `resources/views/components`، وتبقى سلوكيات Alpine
  محلية وربط Livewire اختياريًا.

</details>

<a id="validation-trust-and-data-flow"></a>

## التحقق والثقة وتدفق البيانات

- مرّر مصفوفات الإعداد وأسماء السمات التي يتحكم بها المطوّر. اعتبر <span dir="ltr">`extraAttributes()`</span>
  شيفرة قالب موثوقة، واستخدم بيانات النموذج كقيم فقط وليس كتعابير Blade أو
  إجراءات أو Alpine.
- يرمّز <span dir="ltr">`content()`</span> السلاسل العادية. استخدم `Htmlable` الموثوق صراحةً فقط لإضافة HTML.
  يرفض <span dir="ltr">`Dga::url()`</span> المخططات غير الآمنة والمسارات التي تبدأ بمخطط مزدوج. أضف قائمة
  سماح تطبيقية للوجهات البعيدة.
- يجب أن يحتوي نطاق التاريخ غير الفارغ على `from` و`to` فقط، وأن يكون التاريخان صالحين
  بصيغة `Y-m-d` ومرتّبين ضمن الحدود. يغيّر خيار هجري طريقة العرض فقط، وتبقى القيم
  المحفوظة بتنسيق ISO الميلادي.
- تستخدم <span dir="ltr">`maxSize()`</span> الأصلية وحدة KiB، بينما تستخدم `maxSize` الخاصة بـ DGA و<span dir="ltr">`maxBytes()`</span>
  البايتات. طبّق أذونات التخزين والصلاحية وحماية المسار والتحقق من الرفع لدى التطبيق.
- استخدم <span dir="ltr">`DgaAction::requiresConfirmation()`</span> للإجراءات المصرّح بها. لا ينفّذ مربع
  الحوار المرئي إجراءً خادميًا. تحقق من الملكية والصلاحيات على الخادم لكل تغيير حالة.
- استخدم جداول Filament المرتبطة بالاستعلام للمجموعات الكبيرة. يستقبل `DgaTable`
  الصفوف المتاحة للعرض ولا ينفّذ استعلامات ضمنية.

<a id="assets-fonts-and-source-links"></a>

## الأصول والخطوط وروابط المصدر

بعد التثبيت أو التحديث شغّل `php artisan filament:assets`. ينشر المزوّد ملفات <span dir="ltr">`dist/`</span>
الجاهزة وخطوط WOFF2 المحلية. يستخدم وضع <span dir="ltr">`panelTheme()`</span> ملفي
`filament-dga-panel.css` و`filament-dga-panel.js` فقط. يبقي `DgaFont` ورقة الخطوط
عند الطلب حتى لا تحمّل اللوحات غير المرتبطة بها. لا يحتاج التطبيق إلى npm أو حزم المقارنة.

يقرأ [المعرض](https://github.com/JoDeveloper/filament-dga-components/blob/main/workbench/Gallery.php)
[بيان التحقق](https://github.com/JoDeveloper/filament-dga-components/blob/main/workbench/resources/verification.json)
الذي ينتجه [اختبار المقارنة](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/catalog.mjs)
ويتحقق منه [report.php](https://github.com/JoDeveloper/filament-dga-components/blob/main/scripts/report.php).
شغّل `npm run catalog` في workbench لإنشاء اللقطات. لا يسجل مزوّد الخدمة مسار
لقطات أو اختبار أو معرض أو اعتماد React.

<a id="verify-an-integration"></a>

## التحقق من التكامل

<div dir="ltr">

```sh
composer validate --strict
composer dga:test
composer lint
composer analyse
```

</div>

توجد أدلة المتصفح والمقارنة البصرية وإتاحة الوصول اليدوية في
[تقرير التحقق](migration-progress.ar.md). نجحت تطبيقات Laravel 12 و13 النظيفة في اكتشاف
الحزمة وتخزين الإعدادات والقوالب مؤقتًا وفحص بصمات الأصول وعرض أمثلة Blade السبعين
باللغتين واختبار التثبيت. تغطي هذه النتائج الإصدارات المختبرة ولا تثبت توافق كل
إصدار ممكن من الاعتماديات.

مشروع مجتمعي مستقل وغير رسمي. لا تتبع الحزمة هيئة الحكومة الرقمية السعودية.

</div>
