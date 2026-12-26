<div dir="rtl" lang="ar">

# فحص المكوّنات في Safari باستخدام VoiceOver

[التوثيق](README.ar.md) / [دليل المكوّنات](components.ar.md) / [English](safari.md)

> **مشروع مجتمعي غير رسمي.** هذه الحزمة مستقلة عن هيئة الحكومة الرقمية السعودية. لم تصدرها الهيئة، ولا تتولّى صيانتها، ولم تؤيّدها أو تعتمدها.

<a id="what-this-checklist-covers"></a>

## نطاق الفحص

في 26 ديسمبر 2026، فحصنا شجرة إمكانية الوصول في Safari على macOS لعينات Blade السبعين بالعربية والإنجليزية، في الوضعين الفاتح والداكن. يوضّح كل بند الاسم أو الحالة المتوقعة، والتفاعل المطلوب، والحدث أو طريقة الربط التي ينبغي مراجعتها. يتيح الدليل تكرار الفحص، ولا يعني أن جميع التفاعلات اجتازت الاختبار في Safari.

هيكل التحميل عنصر بصري للزينة فقط. يوفّر حقل رفع الملفات إجراءً واحدًا له تسمية واضحة. تعرض مكوّنات `Chip` و`ContentSwitcher` و`Toggle` حالة الضغط الأولية قبل تشغيل JavaScript. قد يعلن Safari تقويم نظام macOS حتى عند عرض تقويم مختلف. يشير كل حقل تاريخ إلى التقويم المختار والتاريخ الكامل.

> **لم يكتمل التحقّق من النطق.** بدأ تشغيل VoiceOver، لكن الجلسة انقطعت قبل الحصول على تسجيل موثوق لنطق المكوّنات. لم نغيّر أذونات الجهاز. فحص شجرة Safari ولقطات إمكانية الوصول وتتبّع التركيز لا تكفي للتحقّق من النطق والتوقيت وترتيب عناصر دوّار VoiceOver أو نجاح الفحص بالكامل. تخصّ نتائج WebKit محرّك Playwright. لا تمنح هذه المراجعة شهادة مطابقة لمعايير WCAG أو اعتمادًا من هيئة الحكومة الرقمية.

<a id="reproduce-in-the-workbench"></a>

## إعادة الفحص محليًا

1. شغّل [بيئة التطوير المحلية](../CONTRIBUTING.ar.md#set-up-the-workbench). افتح [الصفحة العربية](http://127.0.0.1:8731/screen-reader?lang=ar) أو [الصفحة الإنجليزية](http://127.0.0.1:8731/screen-reader) في Safari، واختر المظهر ومجموعة من عشرة مكوّنات.
2. شغّل VoiceOver باستخدام `Command–F5`. تنقّل بين العناوين، ثم استخدم مفتاح تعديل VoiceOver مع السهم الأيمن. قارن الأسماء والأدوار والقيم والأوصاف وحالات التعطيل باللغتين.
3. إذا تجاوز مفتاح `Tab` الروابط بسبب إعدادات Safari، فاستخدم `Option–Tab` و`Shift–Option–Tab`. يمرّ اختبار التركيز المؤقّت بعنصر فعلي واحد في كل عيّنة لها وظيفة تفاعلية أو دلالية. لإيقافه اضغط أي مفتاح أو انقر بالمؤشّر. لا يُنشئ هذا الاختبار أي نطق اصطناعي.
4. كرّر اختبار كل عنصر. تحقّق مما يعلنه قارئ الشاشة بعد التحقّق من القيم وتحديثها وإغلاق العناصر، ثم راجع موضع التركيز بعد إغلاق كل نافذة. سجّل اللغة والمظهر والمكوّن والإجراء والنص المنطوق وأي اختلاف، ثم أعِد VoiceOver إلى حالته الأصلية.

<a id="component-checklist"></a>

## قائمة فحص المكوّنات

نفّذ التفاعل الموضّح بجوار كل مكوّن. افتح التفاصيل لعرض طريقة الربط أو الحدث ورابط المثال الإنجليزي. تتبع المجموعات ترتيب صفحة الاختبار في Safari.

<!-- catalog:start -->

<a id="group-1"></a>

### المجموعة 1

**[أكورديون](components.ar.md#accordion)** — افتح طلبًا جديدًا بالمسافة وتنقّل بين العناوين بالأسهم وتحقق من حالة التوسيع.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`dga-change`

[المثال بالإنجليزية](components.en.md#accordion)

</details>

**[نسبة الأبعاد](components.ar.md#aspect-ratio)** — تحقّق من ترتيب وصف الخدمة عند تغيير العرض وأضف بديلًا للوسائط.

<details>
<summary>الربط والمثال الإنجليزي</summary>

المحتوى الداخلي

[المثال بالإنجليزية](components.en.md#aspect-ratio)

</details>

**[صورة رمزية](components.ar.md#avatar)** — تحقّق من الحرفين س م وحالة متصل وأضف وصفًا للصورة ذات المعنى.

<details>
<summary>الربط والمثال الإنجليزي</summary>

الصورة والبديل

[المثال بالإنجليزية](components.en.md#avatar)

</details>

**[مسار تنقل](components.ar.md#breadcrumb)** — اتبع رابط طلبات التراخيص وتحقّق من تمييز الصفحة الحالية طلب جديد.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`href`

[المثال بالإنجليزية](components.en.md#breadcrumb)

</details>

**[زر](components.ar.md#button)** — فعّل إرسال الطلب مرة واحدة وتحقق من منع الإرسال المتكرر أثناء التحميل.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`wire:click`

[المثال بالإنجليزية](components.en.md#button)

</details>

**[بطاقة](components.ar.md#card)** — اقرأ عنوان طلبات التراخيص قبل المحتوى وأبقِ الإجراءات قابلة للتركيز.

<details>
<summary>الربط والمثال الإنجليزي</summary>

العنوان والمحتوى الداخلي

[المثال بالإنجليزية](components.en.md#card)

</details>

**[معرض متحرك](components.ar.md#carousel)** — انتقل من الشريحة الأولى إلى التالية وتحقق من تخطي الشرائح المخفية وإمكانية الإيقاف.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`dga-index-change`

[المثال بالإنجليزية](components.en.md#carousel)

</details>

**[مخططات](components.ar.md#charts)** — راجع جدول طلبات التراخيص وقارن القيم 12 و8 و18 بالرسم.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`data` أو `series`

[المثال بالإنجليزية](components.en.md#charts)

</details>

**[مربع اختيار](components.ar.md#checkbox)** — بدّل استلام الإشعارات بالمسافة واختبر التحديد الجزئي والكامل.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`wire:model`، `dga-change`

[المثال بالإنجليزية](components.en.md#checkbox)

</details>

**[شريحة](components.ar.md#chip)** — اضغط قيد المراجعة وتأكد من تبدّل حالة الضغط وثبات الاسم.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`dga-change`

[المثال بالإنجليزية](components.en.md#chip)

</details>

<a id="group-2"></a>

### المجموعة 2

**[مقتطف كود](components.ar.md#code-snippet)** — اقرأ الشيفرة بترتيبها وفعّل نسخ الشيفرة وتحقق من النتيجة.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`dga-copy`

[المثال بالإنجليزية](components.en.md#code-snippet)

</details>

**[عنصر قابل للطي](components.ar.md#collapsible)** — افتح مراجعة الطلب ثم اطوها وتحقق من تخطي المحتوى المخفي.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`dga-open-change`

[المثال بالإنجليزية](components.en.md#collapsible)

</details>

**[لوحة أوامر](components.ar.md#command)** — اكتب في بحث وتنقل بالأسهم ثم أكد الاختيار بمفتاح الإدخال.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`dga-value-change`، `dga-select`

[المثال بالإنجليزية](components.en.md#command)

</details>

**[مبدل المحتوى](components.ar.md#content-switcher)** — غيّر المدينة من الرياض إلى جدة بالسهم الأيسر وتحقق من تحديد خيار واحد.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`dga-change`

[المثال بالإنجليزية](components.en.md#content-switcher)

</details>

**[منتقي التاريخ](components.ar.md#date-picker)** — راجع تاريخ التقديم والتقويم المحدد وبدّل التقويم ثم عُد إلى زر الفتح بمفتاح الهروب.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`dga-change`، `dga-calendar-change`

[المثال بالإنجليزية](components.en.md#date-picker)

</details>

**[منتقي نطاق التاريخ](components.ar.md#date-range-picker)** — ميّز تاريخ البداية عن تاريخ النهاية لفترة التقديم وراجع وصف كل تاريخ.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`wire:model` مع `from` و`to`

[المثال بالإنجليزية](components.en.md#date-range-picker)

</details>

**[قائمة وصف](components.ar.md#description-list)** — اقرأ كل مصطلح مع قيمته مثل المدينة والرياض.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`items`

[المثال بالإنجليزية](components.en.md#description-list)

</details>

**[المزود](components.ar.md#dga-provider)** — تأكد من وراثة وصف الخدمة للغة والاتجاه والوضع المحدد.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`locale`، `dir`، `mode`

[المثال بالإنجليزية](components.en.md#dga-provider)

</details>

**[ختم رقمي](components.ar.md#digital-stamp)** — وسّع إرشادات التحقق من الموقع واحرص على استخدام بيانات تسجيل صحيحة عند النشر.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`dga-open-change`

[المثال بالإنجليزية](components.en.md#digital-stamp)

</details>

**[فاصل](components.ar.md#divider)** — تحقّق من اسم الفاصل طلبات التراخيص وتجاهل الخطوط الزخرفية.

<details>
<summary>الربط والمثال الإنجليزي</summary>

التسمية أو المحتوى الداخلي

[المثال بالإنجليزية](components.en.md#divider)

</details>

<a id="group-3"></a>

### المجموعة 3

**[لوح جانبي](components.ar.md#drawer)** — افتح مراجعة الطلب وتحقق من عنوان اللوحة واحتواء التركيز ثم عودته عند الإغلاق.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`dga-open-change`

[المثال بالإنجليزية](components.en.md#drawer)

</details>

**[قائمة منسدلة](components.ar.md#dropdown)** — افتح قائمة المدينة واختر مدينة بلوحة المفاتيح وراجع القيمة.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`wire:model`، `dga-change`

[المثال بالإنجليزية](components.en.md#dropdown)

</details>

**[قائمة إجراءات](components.ar.md#dropdown-menu)** — افتح مراجعة الطلب وادخل القائمة الفرعية بالأسهم وعُد إلى الأصل بمفتاح الهروب.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`dga-select`، `dga-open-change`

[المثال بالإنجليزية](components.en.md#dropdown-menu)

</details>

**[حالة فارغة](components.ar.md#empty-state)** — اقرأ لا توجد طلبات ثم الخطوة التالية وأبق الرسالة ظاهرة.

<details>
<summary>الربط والمثال الإنجليزي</summary>

العنوان والوصف

[المثال بالإنجليزية](components.en.md#empty-state)

</details>

**[مجموعة الحقل](components.ar.md#field)** — ركّز على اسم المستفيد وتأكد من ارتباط التسمية والإلزام وتوجيهات الهوية بالحقل.

<details>
<summary>الربط والمثال الإنجليزي</summary>

اربط الحقل الموجود داخل المكوّن

[المثال بالإنجليزية](components.en.md#field)

</details>

**[رفع الملفات](components.ar.md#file-upload)** — فعّل تصفح الملفات للمرفقات وراجع رسائل الرفض والإزالة وموضع التركيز بعد حذف آخر ملف.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`wire:model`، `dga-files-added`، `dga-files-rejected`، `dga-file-remove`

[المثال بالإنجليزية](components.en.md#file-upload)

</details>

**[لوح تصفية](components.ar.md#filtration)** — افتح تصفية وحدد حالة ثم طبّق التصفية وراجع عودة التركيز واختبر المسح.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`dga-apply`، `dga-clear`

[المثال بالإنجليزية](components.en.md#filtration)

</details>

**[زر عائم](components.ar.md#floating-button)** — انتقل إلى طلب جديد بلوحة المفاتيح وتأكد من عدم حجب موضع التركيز.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`wire:click`

[المثال بالإنجليزية](components.en.md#floating-button)

</details>

**[التذييل](components.ar.md#footer)** — انتقل إلى روابط التذييل وراجع روابط مجموعة طلبات التراخيص.

<details>
<summary>الربط والمثال الإنجليزي</summary>

روابط مجمّعة

[المثال بالإنجليزية](components.en.md#footer)

</details>

**[الترويسة](components.ar.md#header)** — حدّد التنقل الرئيسي والصفحة الحالية ثم اختبر القائمة المدمجة في العرض الضيق.

<details>
<summary>الربط والمثال الإنجليزي</summary>

الروابط وقائمة الجوال

[المثال بالإنجليزية](components.en.md#header)

</details>

<a id="group-4"></a>

### المجموعة 4

**[تنبيه مضمن](components.ar.md#inline-alert)** — اقرأ حُفظ الطلب بنجاح ووصفه واضبط الإعلان عند ظهور رسالة بعد إجراء.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`live`، واختياريًا `dga-dismiss`

[المثال بالإنجليزية](components.en.md#inline-alert)

</details>

**[رمز تحقق](components.ar.md#input-otp)** — الصق رمز التحقق كاملًا في حقل واحد وتأكد من إطلاق حدث الاكتمال مرة واحدة.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`wire:model`، `dga-complete`

[المثال بالإنجليزية](components.en.md#input-otp)

</details>

**[رابط](components.ar.md#link)** — افتح طلبات التراخيص بمفتاح الإدخال واستخدم نصًا يوضح الوجهة.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`href`

[المثال بالإنجليزية](components.en.md#link)

</details>

**[قائمة](components.ar.md#list)** — تنقل بين حالات الطلب الثلاث وتحقّق من حدود كل عنصر.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`items`

[المثال بالإنجليزية](components.en.md#list)

</details>

**[موضع الشعار](components.ar.md#logo-placeholder)** — تحقق من اسم الهوية المؤقتة واستبدلها بشعار مصرح به ووصف مناسب.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`label`

[المثال بالإنجليزية](components.en.md#logo-placeholder)

</details>

**[شريط قوائم](components.ar.md#menubar)** — انتقل بين طلبات التراخيص وطلب جديد بالأسهم وراجع إغلاق القائمة الفرعية.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`dga-change`، `dga-select`

[المثال بالإنجليزية](components.en.md#menubar)

</details>

**[مؤشر أداء](components.ar.md#metric)** — اقرأ القيمة 1,280 وارتفاع 12% وتأكد من وضوح الاتجاه دون السهم.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`value`، `trend`، `data`

[المثال بالإنجليزية](components.en.md#metric)

</details>

**[نافذة حوار](components.ar.md#modal)** — افتح مراجعة الطلب وراجع عنوان الحوار ثم أغلقه وتحقّق من عودة التركيز.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`dga-open-change`

[المثال بالإنجليزية](components.en.md#modal)

</details>

**[إشعار](components.ar.md#notification)** — اقرأ حُفظ الطلب بنجاح مع الرسالة واستخدم الإعلان الفوري للأحداث العاجلة فقط.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`live`، واختياريًا `dga-dismiss`

[المثال بالإنجليزية](components.en.md#notification)

</details>

**[إشعار منبثق](components.ar.md#notification-toast)** — راجع رسالة الحفظ وزر الإغلاق واختبر المؤقت عند انتقال التركيز إلى الإشعار.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`send()` أو `dispatchTo()`

[المثال بالإنجليزية](components.en.md#notification-toast)

</details>

<a id="group-5"></a>

### المجموعة 5

**[حقل رقمي](components.ar.md#number-input)** — ابدأ بثلاثة فروع وجرّب الأسهم وزري الزيادة والنقصان وحد القيمة الأدنى.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`wire:model`، `dga-change`

[المثال بالإنجليزية](components.en.md#number-input)

</details>

**[ترقيم صفحات](components.ar.md#pagination)** — حدّد الصفحة الثالثة واستخدم السابق والتالي ثم تأكد من تمييز الصفحة الجديدة.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`page` و`href`

[المثال بالإنجليزية](components.en.md#pagination)

</details>

**[لوح منبثق](components.ar.md#popover)** — افتح مراجعة الطلب وتأكد من إغلاق اللوحة وعودة التركيز إلى الزر.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`dga-open-change`

[المثال بالإنجليزية](components.en.md#popover)

</details>

**[مؤشر تقدم](components.ar.md#progress)** — راجع تقدم طلبات التراخيص بقيمة 65 من 100 واترك القيمة فارغة عند جهل النسبة.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`value`، `max`

[المثال بالإنجليزية](components.en.md#progress)

</details>

**[مؤشر خطوات](components.ar.md#progress-indicator)** — راجع الخطوات الثلاث وميّز المكتملة والحالية والقادمة دون الاعتماد على اللون.

<details>
<summary>الربط والمثال الإنجليزي</summary>

يبدأ `current` من واحد

[المثال بالإنجليزية](components.en.md#progress-indicator)

</details>

**[اقتباس](components.ar.md#quote)** — اقرأ الاقتباس قبل اسم صاحبه وأضف المصدر عند توفره.

<details>
<summary>الربط والمثال الإنجليزي</summary>

المحتوى الداخلي و`author`

[المثال بالإنجليزية](components.en.md#quote)

</details>

**[زر اختيار](components.ar.md#radio)** — انتقل من الرياض إلى جدة داخل مجموعة المدينة بالأسهم وتحقق من تحديد خيار واحد.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`wire:model`

[المثال بالإنجليزية](components.en.md#radio)

</details>

**[تقييم](components.ar.md#rating)** — راجع تقييم الخدمة بثلاث نجوم ونصف من خمس وغيّره بنصف نجمة بالأسهم.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`wire:model`، `dga-change`

[المثال بالإنجليزية](components.en.md#rating)

</details>

**[الريال السعودي](components.ar.md#saudi-riyal)** — راجع نطق المبلغ 1,250.50 مع اسم الريال السعودي والكسور في الاتجاهين.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`value` و`decimals`

[المثال بالإنجليزية](components.en.md#saudi-riyal)

</details>

**[منطقة تمرير](components.ar.md#scroll-area)** — ركّز على منطقة طلبات التراخيص ومررها بلوحة المفاتيح ثم اخرج منها بمفتاح الجدولة.

<details>
<summary>الربط والمثال الإنجليزي</summary>

محتوى منطقة التمرير

[المثال بالإنجليزية](components.en.md#scroll-area)

</details>

<a id="group-6"></a>

### المجموعة 6

**[مربع بحث](components.ar.md#search-box)** — أدخل عبارة في بحث طلبات التراخيص واختبر البحث والمسح بلوحة المفاتيح.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`wire:model`، `dga-search`، `dga-clear`

[المثال بالإنجليزية](components.en.md#search-box)

</details>

**[شريط التنقل الثانوي](components.ar.md#second-nav-header)** — ميّز شريط التنقل الثانوي عن الرئيسي وراجع الروابط.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`items`

[المثال بالإنجليزية](components.en.md#second-nav-header)

</details>

**[قائمة اختيار](components.ar.md#select)** — وسّع قائمة المدينة وتأكد من استبدال اختر خيارًا بالقيمة المحددة.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`wire:model`، `dga-change`

[المثال بالإنجليزية](components.en.md#select)

</details>

**[شريط جانبي](components.ar.md#sidebar)** — حدّد قائمة طلبات التراخيص وتحقق من الوجهة الحالية في العرض المدمج.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`items` و`open`

[المثال بالإنجليزية](components.en.md#sidebar)

</details>

**[هيكل تحميل](components.ar.md#skeleton)** — يتجاهل القارئ الهيكل الزخرفي. أضف حالة تحميل في المنطقة المحيطة عند الحاجة.

<details>
<summary>الربط والمثال الإنجليزي</summary>

عرض شرطي

[المثال بالإنجليزية](components.en.md#skeleton)

</details>

**[قائمة منزلقة](components.ar.md#slideout-menu)** — افتح القائمة وراجع الروابط ثم تحقق من الإغلاق وعودة التركيز.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`dga-open-change`

[المثال بالإنجليزية](components.en.md#slideout-menu)

</details>

**[شريط تمرير](components.ar.md#slider)** — عدّل القيمة 40 بالأسهم واختبر الحدين بمفتاحي البداية والنهاية.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`dga-change`، `dga-commit`

[المثال بالإنجليزية](components.en.md#slider)

</details>

**[مؤشر تحميل](components.ar.md#spinner)** — تحقق من حالة قيد المراجعة مرة واحدة وأخفِ المؤشر المكرر داخل زر مسمى.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`label`

[المثال بالإنجليزية](components.en.md#spinner)

</details>

**[وسم الحالة](components.ar.md#status-tag)** — تأكد من ظهور معتمد نصيًا دون الاعتماد على اللون الأخضر.

<details>
<summary>الربط والمثال الإنجليزي</summary>

اللون والمحتوى الداخلي

[المثال بالإنجليزية](components.en.md#status-tag)

</details>

**[قائمة منظمة](components.ar.md#structured-list)** — راجع عنوان جدول طلبات التراخيص وربط قيم الصفوف بالأعمدة.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`rows` و`columns`

[المثال بالإنجليزية](components.en.md#structured-list)

</details>

<a id="group-7"></a>

### المجموعة 7

**[مفتاح تبديل](components.ar.md#switch)** — بدّل استلام الإشعارات بالمسافة وتحقّق من التشغيل والإيقاف.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`wire:model`، `dga-change`

[المثال بالإنجليزية](components.en.md#switch)

</details>

**[جدول](components.ar.md#table)** — تنقّل عبر أعمدة طلبات التراخيص واختبر اتجاه الفرز والتحديد بلوحة المفاتيح.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`dga-sort`، `dga-select`

[المثال بالإنجليزية](components.en.md#table)

</details>

**[تبويبات](components.ar.md#tabs)** — ابدأ بطلب جديد وانتقل إلى مراجعة الطلب بالأسهم وتحقق من اللوحة المرتبطة.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`dga-change`

[المثال بالإنجليزية](components.en.md#tabs)

</details>

**[وسم](components.ar.md#tag)** — اقرأ قيد المراجعة وخصّص اسم زر الإزالة عندما يكون الوسم قابلًا للحذف.

<details>
<summary>الربط والمثال الإنجليزي</summary>

حدث اختياري `dga-dismiss`

[المثال بالإنجليزية](components.en.md#tag)

</details>

**[حقل الوسوم](components.ar.md#tag-input)** — راجع الرياض وجدة وأضف مدينة ثم احذفها واختبر الرسالة والتركيز.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`wire:model`، `dga-change`

[المثال بالإنجليزية](components.en.md#tag-input)

</details>

**[حقل نصي](components.ar.md#text-input)** — تحقق من اسم المستفيد والإلزام وتعليمات الهوية ثم راجع رسالة التحقق من الخادم.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`wire:model`

[المثال بالإنجليزية](components.en.md#text-input)

</details>

**[منطقة نصية](components.ar.md#textarea)** — تحقق من أن وصف الطلب حقل إلزامي متعدد الأسطر يقبل فواصل الأسطر.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`wire:model`

[المثال بالإنجليزية](components.en.md#textarea)

</details>

**[مخطط زمني](components.ar.md#timeline)** — اقرأ كل وقت مع الحدث وحالته بما في ذلك النجاح في 09:15.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`items`، واختياريًا `statusLabel`

[المثال بالإنجليزية](components.en.md#timeline)

</details>

**[زر تبديل](components.ar.md#toggle)** — اضغط استلام الإشعارات وتحقق من حالة الضغط الجديدة مع ثبات الاسم.

<details>
<summary>الربط والمثال الإنجليزي</summary>

`dga-change`

[المثال بالإنجليزية](components.en.md#toggle)

</details>

**[تلميح](components.ar.md#tooltip)** — ركّز على مراجعة الطلب وتحقق من وصف التلميح وأغلقه بمفتاح الهروب. أبقِ المعلومات الأساسية ظاهرة.

<details>
<summary>الربط والمثال الإنجليزي</summary>

زر الفتح والمحتوى الداخلي

[المثال بالإنجليزية](components.en.md#tooltip)

</details>

<!-- catalog:end -->

</div>
