<div dir="rtl" lang="ar">

# تقرير التحقق

[التوثيق](README.ar.md) / [دليل المكوّنات](components.ar.md) / [English](migration-progress.md)

> **مشروع مجتمعي مستقل وغير رسمي.** لا تتبع هذه الحزمة هيئة الحكومة الرقمية السعودية، ولم تصدرها الهيئة أو تعتمدها أو تصادق عليها.

[مراجعة إتاحة الوصول](accessibility.ar.md) · [قائمة فحص Safari](safari.ar.md)

<a id="key-results"></a>

## النتائج الأساسية

- لكل واحدة من العائلات السبعين صنف PHP عام وواجهة <span dir="ltr">`make()`</span> متسلسلة ووسم Blade مستقل وأمثلة باللغتين.
- تملك [الخصائص العشر الإضافية](#property-verification) واجهات متسلسلة ومدخلات Blade واختبارات للسلوك.
- تطابقت النسخة الأصلية من React في ١٬٣٨٠ من أصل ١٬٤٠٠ لقطة. وبعد [تصحيحات التباين الستة](#visual-comparison)، تطابقت اللقطات الـ١٬٤٠٠ جميعها.
- روجعت شجرة الوصول الأصلية في Safari بالعربية والإنجليزية وفي الوضعين الفاتح والداكن. ما زال نطق VoiceOver بحاجة إلى تحقق يدوي.

يسجل هذا التقرير أدلة المستودع. لا يمنح اعتمادًا من هيئة الحكومة الرقمية أو شهادة WCAG أو موافقة على التطبيق المستفيد.

<a id="tested-versions"></a>

## الإصدارات المختبرة

يتطلب هذا الإصدار PHP 8.3 أو أحدث ضمن نطاق الحزمة المدعوم. اجتازت فحوص التطبيقات النظيفة PHP 8.3.38 و8.4.29 مع Laravel 12 و13 وFilament 5.12.7 وLivewire 4.4.13.

<a id="baseline-and-authority"></a>

## مصادر المشروع وحدوده

هذه مصادر مشروع مستقلة توضح أساس المراجعة، ولا تمثل اعتمادًا رسميًا من هيئة الحكومة الرقمية أو موافقة على هذه الحزمة.

استندت المراجعة إلى حزم [React](https://www.npmjs.com/package/@dev-dga/react/v/1.9.0) و[CSS](https://www.npmjs.com/package/@dev-dga/css/v/1.9.0) و[رموز التصميم](https://www.npmjs.com/package/@dev-dga/tokens/v/1.9.0) في الإصدار 1.9.0. تطابقت قيم سلامة الحزم في السجل مع ملفات القفل. راجع [بصمات المصدر](upstream.json) و[خريطة رموز التصميم](design-token-mapping.ar.md).

كان مرجع التوثيق العام هو [DevDhaif/dev-dga-hub في الالتزام 5d598dc](https://github.com/DevDhaif/dev-dga-hub/tree/5d598dc8ef3e77cbca5cf2326d6a96646943de66). وفّر [دليل المكوّنات](https://dev-dga-hub.vercel.app/components) و[Storybook](https://dev-dga.vercel.app) و[القوالب](https://dev-dga-templates.vercel.app) سياقًا عامًا للمراجعة. كان فهرس Storybook يضم 665 إدخالًا، وهذا لا يعني اختبارًا متصفحيًا لكل قصة.

تتوسع العائلات الخمس والستون الموثقة إلى سبعين عائلة عند إضافة Field وHeader وFooter وSecondNavHeader وLogoPlaceholder. أُسنِدت جميع الصادرات العامة ذات الأسماء التي تبدأ بحروف كبيرة، وعددها 282، إلى عائلة. تُمثَّل الأجزاء المركبة مثل TableCell باستخدام الفتحات وبنى البيانات. وتملك أنواع المخططات وعناصر المساعدة أصنافًا مساعدة إضافية. ويُحتسب العدد على أساس العائلات، لا الرموز أو القوالب أو القصص أو عدد عناصر الويب في الدليل الرسمي. يعرض [جدول الترحيل](component-migration-matrix.ar.md) كل عائلة واختباراتها.

تُعد [وثيقة منصات هيئة الحكومة الرقمية](https://dga.gov.sa/sites/default/files/2024-11/دليل%20كود%20المنصات%20نظام%20التصميم%20الموحد%20للمملكة%20العربية%20السعودية-V1.0%20.pdf#page=7) و[سياسة الإتاحة الرقمية للهيئة](https://dga.gov.sa/en/digital-accessibility-policy) مرجعين للمراجعة في تصميم الحكومة والشمول. توثق [مصفوفة المطابقة](accessibility.ar.md) نطاق التطبيق والعمل المتبقي. لا يثبت التقييم الذاتي للمصدر الأصلي تغطية هذا الإصدار.

<a id="delivery-at-a-glance"></a>

## ملخص التسليم

| المقياس | الدليل |
| --- | --- |
| التنفيذ الفردي | 70/70 صنف PHP عامًا مع <span dir="ltr">`make()`</span> وإعدادات متسلسلة ووسوم Blade |
| أصناف Filament الأصلية | 24 |
| عائلات Filament المخصصة | 46، منها 44 مكوّن مخطط وحقلان مخصصان |
| Blade باللغتين | 70/70 بالعربية RTL والإنجليزية LTR |
| العائلات المختبرة | 70/70 عبر PHP والمعرض والأمثلة وعينات المتصفح |
| تصنيف خصائص الجذر | 670/670، وتشمل الإعداد والمحتوى والأحداث وخصائص HTML |
| عينات تباين DGA | 70/70 عبر 20 تركيبة لكل عائلة |
| لقطات React الأصلية المتطابقة | 1,380/1,400 |
| لقطات المعرض بعد تصحيح التباين | 1,400/1,400 |
| العائلات غير المنفذة أو المحجوبة | 0 |
| أسماء رموز CSS المنشورة | 318/318 |

<a id="automated-evidence"></a>

## الأدلة الآلية

[إعادة تشغيل الفحوص](../CONTRIBUTING.ar.md#verify-changes) · [اختبارات لوحة المفاتيح](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/semantics.mjs) · [عينات قارئ الشاشة](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/screen-reader.mjs)

استخدم تشغيل المتصفح الأساسي Chromium مع Playwright 1.66.1 وaxe-core 4.14.1. اجتازت أوامر التركيز والنماذج والنوافذ المنبثقة والإشعارات وشرائط التمرير و15 سيناريو خدمة.

| الفحص | النتيجة المرصودة |
| --- | --- |
| PHPUnit وOrchestra Testbench | اجتاز 274 اختبارًا و2,977 تأكيدًا في Laravel 12 و13. وتشمل كل عائلة واللغتين والدوال المغلقة والتحقق وقيود الملفات وإرسال الإشعارات. |
| التطبيقات النظيفة | Laravel 12.78.0 و13.49.0، وPHP 8.3.38 و8.4.29، وFilament 5.12.7 وLivewire 4.4.13. تطابق اكتشاف المزوّد وذاكرة الإعدادات والقوالب وملفات CSS وJS والخطوط. |
| التفاعل | 26 فحصًا للخدمات والتفاعلات و20 فحص تحكم و19 سيناريو نافذة. تغطي [أمثلة الخدمات المحلية](http://127.0.0.1:8731/dga/services) 15 مسار خدمة بالعربية. |
| [معرض المتصفح](http://127.0.0.1:8731/dga/gallery) | 280 فحص معاينة. العربية الفاتحة عند 375 والداكنة عند 768، والإنجليزية الداكنة عند 1280 والفاتحة عند 1440. واجتاز مسارا المعاينة وفحص الاتجاه ومعرّفات العناصر المكررة. |
| التخطيطات الضيقة | 840 ملاحظة في Chromium عبر 70 × لغتين × وضعين × 3 إعدادات عرض عند 320 بكسل. لم يُرصد تجاوز للمحتوى أو حركة مخالفة. |
| تغيير الحجم والعلاقات | 840 فحصًا لكل محرك في Chromium وFirefox وWebKit عند منافذ عرض مكافئة لتكبير 200% و400% وحجم نص جذري 200%. |
| الأسماء والأهداف وترتيب Tab | سجل Chromium 644 اسمًا عبر 14 دورًا و628 هدفًا للمؤشر، منها 112 فحص تباعد و1,320 توقفًا للوحة المفاتيح. سجل Firefox عدد 1,368 توقفًا وWebKit عدد 432 وفق إعدادات لوحة المفاتيح في المنصة. |
| عينات قارئ الشاشة | روجعت أشجار Safari الأصلية للمكوّنات السبعين باللغتين والوضعين. لم يُتحقق بعد من نطق VoiceOver. واجتاز اختبار المتصفح 280 عينة لكل محرك. |
| عزل المزوّد | 90 تأكيد تباين للمزوّدات الفاتحة والداكنة المتداخلة لكل متصفح، عبر الاتجاهين والحقول والشريط الجانبي والإجراءات. |
| الجودة والبناء | اجتازت فحوص Composer وPint وPHPStan بالمستوى 6 وJavaScript lint وبناء Vite وفحوص الرموز والنطاقات. |
| مقارنة المصدر | تطابقت الحزم المثبتة مع البيان المراجع. لم تُكتشف صادرات غير مسندة أو عائلة جديدة أو عائلة محذوفة. |

<a id="visual-comparison"></a>

## المقارنة البصرية

التقط Playwright مخرجات React وBlade المستقل باستخدام Chromium، بمقياس جهاز 1 وخطوط ومحتوى محليين متطابقين وحركة مخفّضة، وبعروض 375 و768 و1280 و1440 و1920، وباللغتين والوضعين. تعني المطابقة الأولية عدم وجود بكسلات مختلفة وفق عتبة pixelmatch البالغة 0.1 وتساوي الارتفاع. تمتلك عناصر Filament الأصلية تغطية سلوكية، لكن لا توجد لها مطابقة بكسلية مع React.

<a id="raw-difference-and-contrast-resolution"></a>

### الفرق الأولي وحل التباين

يسجل اختبار المعرض الأصلي **1,380/1,400** مطابقة. والعشرون المتبقية هي عشر عينات داكنة من Command وعشر من Slider، وبحد أقصى 71 بكسلًا مختلفًا في الالتقاط الواحد. يفرض [دليل إتاحة القنوات الرقمية من الهيئة، القسم 1.4.3، الصفحة 43](https://dga.gov.sa/sites/default/files/2024-05/Guideline%20For%20Web%20Accessibility%20of%20Digital%20Channels%20Content%20to%20Serve%20People%20with%20Disabilities%20and%20the%20Elderly-V2.0_0.pdf#page=43) نسبة 4.5:1 على الأقل للنص العادي، بما في ذلك النصوص الإرشادية داخل الحقول.

- **موجّه Command** · من 3.04:1 إلى **5.78:1** · لون أمامي كاتم في الوضع الداكن

- **نص Dropdown البديل** · من 3.92:1 إلى **5.29:1** · لون أمامي معتم فوق سطح التحكم

- **نص SearchBox البديل** · من 3.92:1 إلى **5.29:1** · لون أمامي معتم عبر الحروف العربية المتصلة

- **نص Select البديل** · من 3.92:1 إلى **5.29:1** · اختيار النص الأساسي عند تفضيل التباين الأعلى

- **الرابط النشط في الشريط الجانبي** · من 4.32:1 إلى **6.00:1** · Brand 700 فوق خلفية مكتومة

- **قيمة Slider** · من 1.84:1 إلى **9.48:1** · نص ثانوي دلالي في الوضعين

يقيس [اختبار التباين](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/contrast.mjs) 116 زوجًا من النص والخلفية. اجتازت جميع الأزواج المسلّمة وعددها 116. يغيّر [اختبار مقارنة المعرض](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/catalog.mjs) اللون الأمامي الفاشل في المرجع فقط، ويتحقق من الألوان المصححة والخلفيات والهندسة دون تغيير. لا تُطبّق أي مصححات على الصفحة المسلّمة. اجتازت العينات الـ1,400 جميعها في المقارنة الثانية.

<a id="paired-screenshots"></a>

<details>
<summary>لقطات الشاشة المزدوجة</summary>

هذه لقطات أصلية غير معدلة لقصاصات المكوّنات من التشغيل العربي. يستخدم الشريط الجانبي التخطيط الفاتح بعرض 768 بكسل لأنه ينكمش عند 375 بكسل. تستخدم بقية العينات التخطيط الداكن بعرض 375 بكسل.

| الدور | React 1.9.0 | Filament DGA Blade |
| --- | --- | --- |
| موجّه Command | ![موجّه Command بنسبة 3.04 إلى 1](visual-evidence/command-reference.png) | ![موجّه Command بنسبة 5.78 إلى 1](visual-evidence/command-actual.png) |
| نص Dropdown البديل | ![Dropdown بنسبة 3.92 إلى 1](visual-evidence/dropdown-reference.png) | ![Dropdown بنسبة 5.29 إلى 1](visual-evidence/dropdown-actual.png) |
| نص SearchBox البديل | ![SearchBox بنسبة 3.92 إلى 1](visual-evidence/search-box-reference.png) | ![SearchBox بنسبة 5.29 إلى 1](visual-evidence/search-box-actual.png) |
| نص Select البديل | ![Select بنسبة 3.92 إلى 1](visual-evidence/select-reference.png) | ![Select بنسبة 5.29 إلى 1](visual-evidence/select-actual.png) |
| الرابط النشط في الشريط الجانبي | ![الرابط النشط بنسبة 4.32 إلى 1](visual-evidence/sidebar-reference.png) | ![الرابط النشط بنسبة 6.00 إلى 1](visual-evidence/sidebar-actual.png) |
| قيمة Slider | ![قيمة Slider بنسبة 1.84 إلى 1](visual-evidence/slider-reference.png) | ![قيمة Slider بنسبة 9.48 إلى 1](visual-evidence/slider-actual.png) |

</details>

يطابق [اختبار الحالات](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/visual.mjs) عدد **380/380** عبر حالات التركيز والنشاط والتحويم والاختيار والتعطيل والقراءة فقط والتحميل والخطأ والنجاح والفراغ والتوسيع. يطابق التشغيل ذو التباين المرتفع 380/380 أيضًا، ويتطلب نسبة 7:1 على الأقل لموجّه Select. وتقارن [28 عملية لشرائط التمرير](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/slider-reference.mjs) القيم وبيانات الإرسال، بما فيها السحب غير المركزي والضغط على المسار والتقاطع والخطوات والاتجاه RTL.

<a id="changes-in-the-laravel-api"></a>

## تغييرات واجهة Laravel

### الأبناء والشظايا والمراجع المحوّلة و`asChild`

تستخدم الحزمة فتحات Blade و<span dir="ltr">`content()`</span> و<span dir="ltr">`schema()`</span> والمصفوفات والمعرّفات والخصائص الموثوقة.

**مراجعة المضيف** · لا تمثيل PHP مباشرًا لأشجار React الاعتباطية والمراجع. راجع دلالات العناصر والتفاعلات المتداخلة.

### القيم المتحكم بها والاستدعاءات

تستخدم الحزمة قيم Filament الافتراضية وربط Livewire وحالة Alpine والأحداث مثل `dga-change` و`dga-open-change` و`dga-select` و`dga-commit` و`dga-index-change`.

**مراجعة المضيف** · تختلف الأحداث حسب المكوّن. راجع القالب ووحدة JavaScript المرتبطين. لا يسجل مفتاح `on…` الممرّر مستمعًا تلقائيًا.

### الحقول الأصلية

استخدم تحقق Filament والعلاقات والبحث في الاستعلامات والرفع وعناصر التاريخ. يفعّل <span dir="ltr">`calendar('hijri')`</span> التقويم الإضافي. تستخدم نطاقات التاريخ `from` و`to` مع حفظ ISO ميلادي.

**مراجعة المضيف** · يختلف سلوك combobox الأصلي وFilePond والوسوم والتقويم عن بدائيات React.

### تنسيق الإتاحة

توفر Carousel الدالة <span dir="ltr">`announce()`</span>، وتوفر Rating الدالة <span dir="ltr">`formatValueText()`</span>، ويوفر Progress الدالة <span dir="ltr">`valueLabel()`</span>، وتعرض TagInput رسائل الإضافة والإزالة.

**مراجعة المضيف** · تحقق من الإعلانات الحية بمساعدة تقنية. تحقق من الوسوم على الخادم.

### الفتحات والخيارات المتقدمة

تدعم الحزمة عرض PHP الموثوق وتهريب النصوص العادية وتقييم Command من العميل أو PHP وأنماط المحاذاة الثلاثة لـSlider.

**مراجعة المضيف** · تحقق من العرض الخاص بالمضيف وتركيبات الفتحات المركبة.

### النوافذ والقوائم وقوائم الإشعارات

تدعم النوافذ التركيز داخل الوضع المعياري وغير المعياري، والإغلاق المتداخل، وتحديثات Livewire، وقوائم الإشعارات المسماة المستقلة.

**مراجعة المضيف** · اختبر التركيز مع عناصر التطبيق المتداخلة.

### الجداول والتخطيط واللوحة

توفر الحزمة جداول عرض داخل الذاكرة وامتدادات أصلية للأعمدة والمرشحات وقوائم المعلومات.

**مراجعة المضيف** · راجع تركيبات المحرر والمستأجر والمصادقة والإجراءات الجماعية ولوحات المعلومات والتنقل.

### مسؤولية التطبيق

استخدم خصائص العرض الموثوقة وتحقق من الصلاحيات على الخادم ووفّر تسميات مترجمة ووجهات آمنة. لا يحتاج النشر إلى React أو Next.js أو خادم توثيق أو خطوط خارجية.

**مراجعة المضيف** · تحقق من السياسات والمحتوى والتخطيطات المتجاوبة ومسارات الخدمة وبيانات الختم والهوية.

<a id="property-verification"></a>

## التحقق من الخصائص

يرفض [جرد المصدر](component-inventory.ar.md) الخصائص الجذرية غير المصنفة. تغطي التأكيدات التالية الحالات العشر التي كانت ناقصة سابقًا.

**Command** · [filter](commands-and-sliders.ar.md)

ترتيب الصلة والكلمات المفتاحية والعناصر المعطلة والمسح وإلغاء النتائج المتقادمة وخيار التعطيل. [PHP](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Feature/CommandSliderTest.php) · [المتصفح](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/control-parity.mjs)

**Modal** · [modal](overlays.ar.md)

حلقة التركيز وإجراءات الخارج واستعادة التركيز. [PHP](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Feature/OverlayParityTest.php) · [المتصفح](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/overlays.mjs)

**Drawer** · [modal](overlays.ar.md)

الوضعان والإغلاق بلوحة المفاتيح. [PHP](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Feature/OverlayParityTest.php) · [المتصفح](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/overlays.mjs)

**SlideoutMenu** · [modal](overlays.ar.md)

التفاعل مع الخلفية وEscape وحلقة لوحة المفاتيح. [PHP](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Feature/OverlayParityTest.php) · [المتصفح](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/overlays.mjs)

**DropdownMenu** · [modal](overlays.ar.md)

التنقّل المتناوب والقوائم المتداخلة والعناصر الشقيقة المعطلة. [PHP](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Feature/OverlayParityTest.php) · [المتصفح](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/overlays.mjs)

**Popover** · [modal](overlays.ar.md)

العزل المعياري والإغلاق غير المعياري وتنظيف الإزالة. [PHP](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Feature/OverlayParityTest.php) · [المتصفح](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/overlays.mjs)

**NotificationToast** · [store](notifications-and-tags.ar.md)

قوائم الانتظار ودورة الحياة والإجراءات والسحب والتركيز والتحويم وتغيير الظهور والمؤقتات. [PHP](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Feature/NotificationTagTest.php) · [المتصفح](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/notifications.mjs)

**Slider** · [preserveThumbOrder](commands-and-sliders.ar.md)

التقاطع والترتيب والفواصل الكسرية وتركيز لوحة المفاتيح والحالة المرسلة. [PHP](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Feature/CommandSliderTest.php) · [المتصفح](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/slider-reference.mjs)

**Slider** · [thumbAlignment](commands-and-sliders.ar.md)

هندسة المحاذاة المركزية والحافية والمتناسبة مع السحب. [PHP](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Feature/CommandSliderTest.php) · [المتصفح](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/control-parity.mjs)

**TagInput** · [validate](notifications-and-tags.ar.md)

الدوال والوسوم السابقة والاحتفاظ بالمسودة المرفوضة واللصق والإرسال من الخادم. [PHP](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Feature/NotificationTagTest.php) · [المتصفح](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/notifications.mjs)

<a id="performance"></a>

## الأداء

راجع [القياس المحلي](performance.ar.md). تأتي عيناته الصغيرة من خادم تطوير محلي. استخدم أحمال الإنتاج لاتخاذ قرارات السعة.

</div>
