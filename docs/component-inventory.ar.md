<div dir="rtl" lang="ar">

# جرد المكوّنات

[التوثيق](README.ar.md) / [دليل المكوّنات](components.ar.md) / [English](component-inventory.md)

يعرض هذا الجرد مواصفات المكوّنات السبعين في المصدر الأصلي. اختر مكوّنًا للوصول إلى صنف PHP وقالب Blade والأمثلة العملية. افتح التفاصيل لمراجعة الخصائص وطريقة ربطها في Laravel.

> **مشروع مستقل غير رسمي.** لا تتبع هذه الحزمة هيئة الحكومة الرقمية السعودية، ولم تصدرها الهيئة أو تعتمدها أو تصادق عليها.

<details>
<summary>نطاق الجرد والمراجع</summary>

يوثق المصدر المرجعي 65 عائلة. تضيف حزمة npm عائلات Field وFooter وHeader وSecondNavHeader وLogoPlaceholder ليصبح عدد عائلات هذه الحزمة 70. تبقى الأجزاء المركبة مثل TableCell وأنواع المخططات وأداة HelpIcon خصائص أو أدوات مساعدة داخل عائلتها. Calendar داخلي وDataTable وصفة Storybook، لذلك لا ينشئ أي منهما عائلة إضافية.

يسجل هذا الجرد الخصائص الخاصة بالمكوّن والخصائص الموروثة والقيم الافتراضية ومتطلبات إتاحة الوصول وقواعد الوسائط والحركة ورموز التصميم وطرق الربط مع Laravel. تعني القيمة غير المحددة أنها موروثة أو محسوبة أو غير موجودة في التصريح المصدر. تعني عبارة خاصية Blade أن قالب Blade الجذر يعلن المدخل، ولا تثبت تكافؤ أنواع React أو قيمها أو سلوكها في Filament. تستخدم الأجزاء المركبة مصفوفات أو محتوى داخليًا أو مخططات متداخلة. يحتاج الاستدعاء إلى حدث DOM أو معالج خادم. لا تنشئ مكوّنات العرض مثيل Livewire مستقلاً.

راجع [المستودع المصدر](https://github.com/DevDhaif/dev-dga-hub/tree/5d598dc8ef3e77cbca5cf2326d6a96646943de66)، و[الفهرس القابل للقراءة آليًا](https://github.com/JoDeveloper/filament-dga-components/blob/main/resources/catalog.json)، و[لقطة المصدر](upstream.json)، و[مصفوفة الترحيل](component-migration-matrix.ar.md)، و[مرجع PHP](php-api.ar.md)، و[تقرير التحقق](migration-progress.ar.md).

</details>

## التصفح حسب الفئة

**التنقّل** · [أكورديون](#accordion) · [مسار تنقل](#breadcrumb) · [معرض متحرك](#carousel) · [عنصر قابل للطي](#collapsible) · [ترقيم صفحات](#pagination) · [مؤشر خطوات](#progress-indicator) · [منطقة تمرير](#scroll-area) · [تبويبات](#tabs)

**عرض البيانات** · [نسبة الأبعاد](#aspect-ratio) · [صورة رمزية](#avatar) · [بطاقة](#card) · [مقتطف كود](#code-snippet) · [قائمة وصف](#description-list) · [ختم رقمي](#digital-stamp) · [فاصل](#divider) · [قائمة](#list) · [مؤشر أداء](#metric) · [اقتباس](#quote) · [الريال السعودي](#saudi-riyal) · [وسم الحالة](#status-tag) · [قائمة منظمة](#structured-list) · [جدول](#table) · [وسم](#tag) · [مخطط زمني](#timeline)

**الأزرار والإجراءات** · [زر](#button) · [مبدل المحتوى](#content-switcher) · [زر عائم](#floating-button) · [رابط](#link) · [زر تبديل](#toggle)

**الرسوم البيانية** · [مخططات](#charts)

**حقول النماذج** · [مربع اختيار](#checkbox) · [شريحة](#chip) · [منتقي التاريخ](#date-picker) · [منتقي نطاق التاريخ](#date-range-picker) · [قائمة منسدلة](#dropdown) · [مجموعة الحقل](#field) · [رفع الملفات](#file-upload) · [رمز تحقق](#input-otp) · [حقل رقمي](#number-input) · [زر اختيار](#radio) · [تقييم](#rating) · [مربع بحث](#search-box) · [قائمة اختيار](#select) · [شريط تمرير](#slider) · [مفتاح تبديل](#switch) · [حقل الوسوم](#tag-input) · [حقل نصي](#text-input) · [منطقة نصية](#textarea)

**النوافذ المنبثقة** · [لوحة أوامر](#command) · [لوح جانبي](#drawer) · [قائمة إجراءات](#dropdown-menu) · [لوح تصفية](#filtration) · [شريط قوائم](#menubar) · [نافذة حوار](#modal) · [لوح منبثق](#popover) · [قائمة منزلقة](#slideout-menu)

**التنبيهات وحالات الانتظار** · [حالة فارغة](#empty-state) · [تنبيه مضمن](#inline-alert) · [إشعار](#notification) · [إشعار منبثق](#notification-toast) · [مؤشر تقدم](#progress) · [هيكل تحميل](#skeleton) · [مؤشر تحميل](#spinner) · [تلميح](#tooltip)

**هيكل التطبيق والأدوات** · [المزود](#dga-provider) · [التذييل](#footer) · [الترويسة](#header) · [موضع الشعار](#logo-placeholder) · [شريط التنقل الثانوي](#second-nav-header) · [شريط جانبي](#sidebar)


<a id="accordion"></a>

## أكورديون

**التنقّل** · `DgaAccordion` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

أكورديون متاح الوصول في React مبني على Radix، يفتح قسماً واحداً أو عدة أقسام، ويوفر الوضع القابل للطي، الأحجام، محاذاة الأيقونة، والنمط المسطح. جاهز للاتجاه العربي.

### إمكانية الوصول والسلوك

يعمل كل مشغل كزر يحمل `aria-expanded` و`aria-controls`، وتعمل كل لوحة كمنطقة يسميها مشغلها. تنقل مفاتيح الأسهم التركيز بين المشغلات، وينقله Home وEnd إلى المشغل الأول والأخير.

تحافظ العناوين داخل المشغلات على مخطط المستند صالحاً للاستخدام. يؤدي السهم دوراً زخرفياً فقط، وينقلب مع حالة الفتح.

[أمثلة PHP وBlade](examples.ar.md#accordion) · [القالب](../resources/views/components/accordion.blade.php) · [الصنف](../src/Components/DgaAccordion.php)

**مدخلات Blade المعلنة** · `orientation`, `id`, `items`, `type`, `value`, `defaultValue`, `collapsible`, `disabled`, `size`, `iconAlign`, `flush`, `label`, `title`

<details>
<summary>تفاصيل المصدر وخصائص API (17)</summary>

- الاعتماديات
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `background-color .15s`
  - `transform .2s`
  - `.2s ease-out ddga-accordion-down`
  - `.2s ease-out ddga-accordion-up`
  - `none`
- رموز التصميم
  - `--ddga-color-focus-ring`
  - `--ddga-color-input`
  - `--ddga-color-secondary`
  - `--ddga-color-secondary-hover`
  - `--ddga-font-size-base`
  - `--ddga-font-weight-semibold`
  - `--ddga-gray-300`
  - `--ddga-gray-400`
  - `--ddga-gray-700`
  - `--ddga-space-12`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-space-6`
  - `--ddga-text-primary`

#### Accordion

- `size` · `"sm" | "md" | "lg"` · الافتراضي `'lg'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `iconAlign` · `"trailing" | "leading"` · الافتراضي `'trailing'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `flush` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `type *` · `"single"` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `value` · `string` · الافتراضي غير محدد
  القيمة المُتحكَّم بها لحالة عنصر الأكورديون الذي يظهر محتواه موسعًا.
  ربط Laravel · خاصية Blade

- `defaultValue` · `string` · الافتراضي غير محدد
  قيمة العنصر الذي يظهر محتواه موسعًا عند عرض الأكورديون لأول مرة. استخدم `defaultValue` إذا لم تكن بحاجة
  إلى التحكم في حالة الأكورديون.
  ربط Laravel · خاصية Blade

- `onValueChange` · `(value: string) => void` · الافتراضي غير محدد
  دالة الاستدعاء التي تُشغَّل عند تغيّر حالة الأكورديون.
  ربط Laravel · حدث DOM `dga-change`

- `collapsible` · `boolean` · الافتراضي `false`
  ما إذا كان يمكن طي عنصر الأكورديون بعد فتحه.
  ربط Laravel · خاصية Blade

- `disabled` · `boolean` · الافتراضي `false`
  ما إذا كان الأكورديون معطلًا عن تفاعل المستخدم.
  ربط Laravel · خاصية Blade

- `orientation` · `Orientation` · الافتراضي `vertical`
  التخطيط الذي يعمل ضمنه Accordion.
  ربط Laravel · خاصية Blade

- `dir` · `Direction` · الافتراضي غير محدد
  اتجاه القراءة للغة.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### AccordionContent

- `forceMount` · `true` · الافتراضي غير محدد
  يُستخدم لفرض الإبقاء على التركيب عند الحاجة إلى تحكم أكبر. يفيد عند التحكم في الحركة باستخدام مكتبات
  الحركة في React.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### AccordionItem

- `disabled` · `boolean` · الافتراضي `false`
  ما إذا كان عنصر الأكورديون معطلًا عن تفاعل المستخدم.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `value *` · `string` · الافتراضي غير محدد
  قيمة نصية لعنصر الأكورديون. ينبغي أن تستخدم جميع العناصر داخل الأكورديون قيمة فريدة.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### AccordionTrigger

سمات العنصر والمحتوى الداخلي.

</details>

<a id="aspect-ratio"></a>

## نسبة الأبعاد

**عرض البيانات** · `DgaAspectRatio` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

حاوية نسبة أبعاد في React تثبت المحتوى على نسبة مثل 16/9، مما يمنع الصور، الخرائط، والتضمينات من إزاحة التخطيط أثناء التحميل.

### إمكانية الوصول والسلوك

لا يضيف AspectRatio دلالات خاصة به. تحتاج الوسائط داخله إلى نص `alt` أو عنوان.

يمنع حجز المساحة إزاحة التخطيط التي تربك ذوي ضعف البصر أو الحساسية للحركة.

[أمثلة PHP وBlade](examples.ar.md#aspect-ratio) · [القالب](../resources/views/components/aspect-ratio.blade.php) · [الصنف](../src/Components/DgaAspectRatio.php)

**مدخلات Blade المعلنة** · `ratio`

<details>
<summary>تفاصيل المصدر وخصائص API (2)</summary>

- الاعتماديات
  - `../../utils/cn`
  - `radix-ui`
- قواعد الوسائط
  - `موروثة`
- الحركة
  - `لا توجد`
- رموز التصميم
  - `--ddga-aspect-ratio`

#### AspectRatio

- `ratio` · `string | number` · الافتراضي `1`
  نسبة العرض إلى الارتفاع، تُمرَّر إلى خاصية CSS الأصلية `aspect-ratio`. فضّل صيغة السلسلة المقروءة
  (`ratio="16/9"`) — فهي تبقى واضحة في DOM المعروض وتمثل CSS `<ratio>` حقيقيًا. تعمل الصيغة الرقمية
  (`ratio={16 / 9}`) أيضًا، لكن JavaScript يحسبها إلى عدد عشري (`1.777…`)، فتضيع النية الأصلية في أدوات
  المطور. القيمة الافتراضية `1` (مربع).
  ربط Laravel · خاصية Blade

- `asChild` · `boolean` · الافتراضي غير محدد
  اعرض النسبة على عنصر الابن الوحيد (مثل `<img>` / `<video>`) عبر Radix `Slot` بدلًا من تغليفه داخل
  `<div>`. يتجنب ذلك إضافة غلاف حول الوسائط.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

</details>

<a id="avatar"></a>

## صورة رمزية

**عرض البيانات** · `DgaAvatar` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

صورة رمزية في React تدعم الصورة، بديل الأحرف الأولى، الأحجام، الأشكال، نقطة الحالة، والمجموعات المتراصة مع عداد فائض +N. الاسم المتاح الوصول مدمج.

### إمكانية الوصول والسلوك

يعرض Avatar الدور `role="img"` مع اسم متاح الوصول يأتي من `alt` أو نص البديل. نقطة الحالة زخرفية، لذا اذكر الحالة نصاً بالقرب منها حين تهم.

تعلن المجموعات عدد الفائض نصاً إلى جانب عرض "+N" بصرياً.

[أمثلة PHP وBlade](examples.ar.md#avatar) · [القالب](../resources/views/components/avatar.blade.php) · [الصنف](../src/Components/DgaAvatar.php)

**مدخلات Blade المعلنة** · `size`, `shape`, `status`, `statusLabel`, `colorScheme`, `border`, `src`, `alt`, `fallback`, `label`

<details>
<summary>تفاصيل المصدر وخصائص API (15)</summary>

- الاعتماديات
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(forced-colors:active)`
- الحركة
  - `لا توجد`
- رموز التصميم
  - `--ddga-alpha-black-20`
  - `--ddga-alpha-white-20`
  - `--ddga-avatar-font-size`
  - `--ddga-avatar-font-weight`
  - `--ddga-avatar-size`
  - `--ddga-color-background`
  - `--ddga-color-destructive`
  - `--ddga-color-muted`
  - `--ddga-color-success`
  - `--ddga-color-warning`
  - `--ddga-error-100`
  - `--ddga-error-200`
  - `--ddga-error-700`
  - `--ddga-error-900`
  - `--ddga-font-size-2xs`
  - `--ddga-font-size-base`
  - `--ddga-font-size-display-md`
  - `--ddga-font-size-display-sm`
  - `--ddga-font-size-sm`
  - `--ddga-font-size-xl`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-bold`
  - `--ddga-font-weight-medium`
  - `--ddga-font-weight-regular`
  - `--ddga-font-weight-semibold`
  - `--ddga-gray-100`
  - `--ddga-gray-200`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-gray-700`
  - `--ddga-gray-800`
  - `--ddga-info-100`
  - `--ddga-info-200`
  - `--ddga-info-700`
  - `--ddga-info-900`
  - `--ddga-radius-full`
  - `--ddga-radius-md`
  - `--ddga-radius-sm`
  - `--ddga-sa-100`
  - `--ddga-sa-200`
  - `--ddga-sa-800`
  - `--ddga-sa-900`
  - `--ddga-success-100`
  - `--ddga-success-200`
  - `--ddga-success-700`
  - `--ddga-success-900`
  - `--ddga-warning-100`
  - `--ddga-warning-200`
  - `--ddga-warning-700`
  - `--ddga-warning-900`

#### Avatar

- `size` · `"sm" | "md" | "lg" | "xs" | "xl" | "2xl" | "3xl"` · الافتراضي `'md'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `shape` · `"circle" | "square"` · الافتراضي `'circle'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `status` · `AvatarStatus` · الافتراضي غير محدد
  مؤشر الحضور المعروض في الزاوية السفلية-{end}. يتبع اللون الحالة (online → success، busy → destructive،
  away → warning، offline → muted). ينقلب الموضع تلقائيًا في RTL عبر الخصائص المنطقية.
  ربط Laravel · خاصية Blade

- `statusLabel` · `string` · الافتراضي غير محدد
  تسمية قابلة للوصول لمؤشر الحالة. القيمة الافتراضية هي قيمة الحالة (مثل "online"). مرّر سلسلة مترجمة
  لواجهات المستخدم غير الإنجليزية.
  ربط Laravel · خاصية Blade

- `border` · `boolean` · الافتراضي غير محدد
  حالة SDGA "Border": حلقة بلون الحبر بنسبة 20% داخل الحافة (1px؛ و2px عند `3xl`).
  ربط Laravel · خاصية Blade

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### AvatarFallback

- `colorScheme` · `"primary" | "secondary" | "destructive" | "default" | "success" | "warning" | "info"` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `delayMs` · `number` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### AvatarGroup

- `max` · `number` · الافتراضي غير محدد
  حدّد عدد مكوّنات Avatars الظاهرة. تُدمج العناصر الزائدة في شريحة لاحقة تحمل "+N". عند عدم ضبط القيمة،
  يُعرض كل عنصر ابن.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `size` · `"sm" | "md" | "lg" | "xs" | "xl" | "2xl" | "3xl"` · الافتراضي `'md'`
  تُورَّث قيمة size إلى كل عنصر Avatar ابن لا يحدد size خاصًا به.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `shape` · `"circle" | "square"` · الافتراضي `'circle'`
  تُورَّث قيمة shape إلى كل عنصر Avatar ابن لا يحدد shape خاصًا به.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `overflowLabel` · `(count: number) => string` · الافتراضي غير محدد
  تسمية قابلة للوصول لشريحة الفائض "+N". القيمة الافتراضية هي `"N more"` — مرّر دالة بناء مترجمة لواجهات
  المستخدم غير الإنجليزية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### AvatarImage

- `onLoadingStatusChange` · `(status: ImageLoadingStatus) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

</details>

<a id="breadcrumb"></a>

## مسار تنقل

**التنقّل** · `DgaBreadcrumb` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

مسار تنقل متاح الوصول في React يدعم الروابط، الصفحة الحالية، الفواصل المخصصة، وطي العناصر الوسطى. يستخدم معلم nav وaria-current.

### إمكانية الوصول والسلوك

يعرض Breadcrumb عنصر `<nav>` يحمل `aria-label` ويحتوي على قائمة مرتبة، مما يجعله معلماً للتقنيات المساعدة. تحمل الصفحة الحالية `aria-current="page"`، وتبقى الفواصل مخفية عن التقنيات المساعدة.

تعمل علامة الحذف للعناصر المطوية كزر يكشف الروابط المخفية.

[أمثلة PHP وBlade](examples.ar.md#breadcrumb) · [القالب](../resources/views/components/breadcrumb.blade.php) · [الصنف](../src/Components/DgaBreadcrumb.php)

**مدخلات Blade المعلنة** · `items`, `size`, `separator`, `label`

<details>
<summary>تفاصيل المصدر وخصائص API (4)</summary>

- الاعتماديات
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `color .15s`
  - `none`
- رموز التصميم
  - `--ddga-alpha-white-50`
  - `--ddga-color-ring`
  - `--ddga-font-size-sm`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-regular`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-radius-sm`
  - `--ddga-space-1`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`
  - `--ddga-text-tertiary`

#### Breadcrumb

- `size` · `"sm" | "md"` · الافتراضي `'md'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

#### BreadcrumbEllipsis

سمات العنصر والمحتوى الداخلي.

#### BreadcrumbEllipsisTrigger

سمات العنصر والمحتوى الداخلي.

#### BreadcrumbItem

سمات العنصر والمحتوى الداخلي.

#### BreadcrumbLink

- `asChild` · `boolean` · الافتراضي غير محدد
  اعرض المكوّن كعنصر المستهلك (مثل router Link) عبر Radix Slot.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### BreadcrumbList

سمات العنصر والمحتوى الداخلي.

#### BreadcrumbPage

- `asChild` · `boolean` · الافتراضي غير محدد
  اعرض المكوّن كعنصر المستهلك (مثل heading) عبر Radix Slot.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### BreadcrumbSeparator

- `children` · `react.ReactNode` · الافتراضي غير محدد
  استبدل أيقونة ChevronRight الافتراضية بمحتوى مخصص (مثل `/` أو `·` أو SVG الخاص بك). يبقى الغلاف نفسه
  `aria-hidden` لأن الفواصل زخرفية؛ ويُعبَّر عن بنية حالة الزيارة عبر دلالات `<ol>` و`aria-current`، وليس
  عبر رسم الفاصل.
  ربط Laravel · محتوى داخلي أو مخطط

</details>

<a id="button"></a>

## زر

**الأزرار والإجراءات** · `DgaButton` · الصنف الأساسي `DgaAction` · امتداد لصنف أصلي

زر React متاح الوصول للمنصات الحكومية السعودية: تسعة أنماط، أحجام، أيقونات، حالة تحميل، وخاصية asChild لروابط التوجيه. جاهز للعربية والوضع الداكن.

### إمكانية الوصول والسلوك

يعرض Button عنصر `<button>` أصلياً، لذا يعمل التركيز ومفتاحا Enter وSpace دون إعداد إضافي. أثناء تفعيل `loading`، يضبط الزر `aria-busy` ويتجاهل النقر.

تحتاج الأزرار التي تعرض أيقونة فقط إلى `aria-label`، لأن الأيقونة وحدها لا تعطي قارئ الشاشة شيئاً يعلنه. في وضع `asChild`، تظهر حالة التعطيل عبر `aria-disabled`، ويخرج العنصر من ترتيب التنقل. ومع ذلك، يجب عليك منع الإجراء الأصلي بنفسك. تظهر حلقة تركيز واضحة في الوضعين الفاتح والداكن.

[أمثلة PHP وBlade](examples.ar.md#button) · [القالب](../resources/views/components/button.blade.php) · [الصنف](../src/Components/DgaButton.php)

**مدخلات Blade المعلنة** · `variant`, `size`, `fullWidth`, `onColor`, `iconFlip`, `startIcon`, `endIcon`, `disabled`, `loading`, `type`, `href`, `label`

<details>
<summary>تفاصيل المصدر وخصائص API (9)</summary>

- الاعتماديات
  - `../../utils/cn`
  - `../Spinner`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `background-color .15s,border-color .15s,color .15s,opacity .15s`
  - `none`
- رموز التصميم
  - `--ddga-alpha-white-20`
  - `--ddga-alpha-white-30`
  - `--ddga-alpha-white-40`
  - `--ddga-alpha-white-60`
  - `--ddga-alpha-white-70`
  - `--ddga-alpha-white-80`
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-destructive`
  - `--ddga-color-destructive-foreground`
  - `--ddga-color-destructive-hover`
  - `--ddga-color-focus-ring`
  - `--ddga-color-foreground`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-color-primary`
  - `--ddga-color-primary-active`
  - `--ddga-color-primary-foreground`
  - `--ddga-color-primary-hover`
  - `--ddga-color-secondary`
  - `--ddga-color-secondary-foreground`
  - `--ddga-color-secondary-hover`
  - `--ddga-error-100`
  - `--ddga-error-200`
  - `--ddga-error-50`
  - `--ddga-error-800`
  - `--ddga-error-900`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-medium`
  - `--ddga-gray-200`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-gray-600`
  - `--ddga-gray-700`
  - `--ddga-gray-800`
  - `--ddga-gray-950`
  - `--ddga-radius-sm`
  - `--ddga-sa-800`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-text-error`

#### Button

- `variant` · `"primary" | "secondary" | "black" | "outline" | "ghost" | "destructive" | "destructive-outline" | "destructive-subtle" | "destructive-ghost"` · الافتراضي `'primary'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `size` · `"sm" | "md" | "lg" | "icon" | "icon-md" | "icon-sm" | "icon-xs"` · الافتراضي `'md'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `fullWidth` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `onColor` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `loading` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `startIcon` · `react.ReactNode` · الافتراضي غير محدد
  الأيقونة الأمامية. للزر الذي يقتصر على أيقونة، مرّر الرمز كـ `children` مع حجم الأيقونة و`aria-label`.
  ربط Laravel · خاصية Blade

- `endIcon` · `react.ReactNode` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `iconFlip` · `boolean` · الافتراضي غير محدد
  اقلب الأيقونات في موضعي البداية والنهاية أفقيًا في RTL (مثل chevrons والأسهم وغيرها).
  ربط Laravel · خاصية Blade

- `asChild` · `boolean` · الافتراضي غير محدد
  اعرض المكوّن كعنصر الابن الوحيد بدلًا من `<button>`. يتيح ذلك للمستهلكين تركيب Button مع روابط router
  (`<Button asChild><Link href="…">…</Link></Button>`) من دون تداخل غير صالح من الشكل `<button><a>`. في
  هذا الوضع تُحذف سماتا `type` و`disabled` الأصليتان (فهما بلا معنى على العناصر غير الزرية)، مع بقاء
  المظهر وحالة إمكانية الوصول للعنصر المعطل عبر `aria-disabled` و`tabIndex={-1}`. يطابق button.css المحدد
  `[aria-disabled='true']` إلى جانب `:disabled` كي ينطبق التنسيق على أي عنصر. أثناء `disabled` أو
  `loading` تُحجب النقرات (وكذلك Enter الذي يطلق نقرة على الروابط) قبل تشغيل معالج الابن نفسه، ولذلك لا
  ينتقل رابط router.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

</details>

<a id="card"></a>

## بطاقة

**عرض البيانات** · `DgaCard` · الصنف الأساسي `Section` · امتداد لصنف أصلي

سطح بطاقة مركب في React يضم الصورة، الأيقونة، الرأس، المحتوى، التذييل، والأقسام القابلة للتوسيع. يوفر نمطاً قابلاً للاختيار وآخر تفاعلياً للوحات التحكم والبوابات.

### إمكانية الوصول والسلوك

تعمل البطاقة العادية كحاوية عامة بلا دور. تعرض البطاقات التفاعلية `role="button"` وتستجيب لمفتاح Enter، وتعرض البطاقات القابلة للاختيار `role="checkbox"` مع `aria-checked`. يربط المحتوى القابل للتوسيع مشغله بـ `aria-expanded` و`aria-controls`.

أعط البطاقة عنواناً عبر `CardTitle` ليتنقل مستخدمو قارئات الشاشة بين العناوين.

[أمثلة PHP وBlade](examples.ar.md#card) · [القالب](../resources/views/components/card.blade.php) · [الصنف](../src/Components/DgaCard.php)

**مدخلات Blade المعلنة** · `variant`, `padding`, `orientation`, `align`, `interactive`, `disabled`, `selectable`, `selected`, `defaultSelected`, `expandable`, `expanded`, `defaultExpanded`, `expandLabel`, `heading`, `title`, `description`, `icon`, `featured`, `size`, `header`, `footer`, `image`, `details`, `minLines`, `clamp`

<details>
<summary>تفاصيل المصدر وخصائص API (25)</summary>

- الاعتماديات
  - `../../internal/icons`
  - `../../utils/cn`
  - `../Button`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `background-color .15s,box-shadow .15s,border-color .15s`
  - `transform .15s`
  - `none`
- رموز التصميم
  - `--ddga-card-description-clamp`
  - `--ddga-card-description-min-lines`
  - `--ddga-card-gap`
  - `--ddga-card-image-aspect`
  - `--ddga-card-image-block-size`
  - `--ddga-card-padding`
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-card`
  - `--ddga-color-card-foreground`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-color-muted-foreground`
  - `--ddga-color-primary`
  - `--ddga-color-primary-foreground`
  - `--ddga-font-size-base`
  - `--ddga-font-size-lg`
  - `--ddga-font-weight-bold`
  - `--ddga-font-weight-regular`
  - `--ddga-gray-100`
  - `--ddga-gray-200`
  - `--ddga-gray-400`
  - `--ddga-gray-50`
  - `--ddga-gray-500`
  - `--ddga-gray-800`
  - `--ddga-radius-full`
  - `--ddga-radius-lg`
  - `--ddga-radius-md`
  - `--ddga-radius-xs`
  - `--ddga-sa-50`
  - `--ddga-sa-500`
  - `--ddga-sa-600`
  - `--ddga-sa-700`
  - `--ddga-shadow-lg`
  - `--ddga-shadow-md`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-space-6`
  - `--ddga-success-700`
  - `--ddga-text-brand`
  - `--ddga-text-primary`
  - `--ddga-text-success`

#### Card

- `variant` · `"outline" | "ghost" | "default" | "elevated" | "plain" | "filled" | "gradient"` · الافتراضي `'default'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `padding` · `"sm" | "md" | "lg"` · الافتراضي `'md'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `orientation` · `"vertical" | "horizontal"` · الافتراضي `'vertical'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `interactive` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `align` · `"center" | "start"` · الافتراضي `'start'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `asChild` · `boolean` · الافتراضي غير محدد
  اعرض المكوّن كعنصر الابن الوحيد بدلًا من `<div>` (راجع Button).
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `disabled` · `boolean` · الافتراضي غير محدد
  حالة DGA Disabled — تخفّف لون السطح (خلفية gray-200 ونص وأيقونة gray-400) وتضع `aria-disabled` على
  البطاقة. تمنع تبديل حالة Selectable.
  ربط Laravel · خاصية Blade

- `selectable` · `boolean` · الافتراضي غير محدد
  نوع DGA Type=Selectable — تتحول البطاقة كاملة إلى مربع اختيار (`role="checkbox"`، ويبدّل Space الحالة)
  مع مؤشر مربع الاختيار في أعلى inline-end. تُدار عبر `selected` أو دون تحكم عبر `defaultSelected`. تتجاهل
  `asChild`.
  ربط Laravel · خاصية Blade

- `selected` · `boolean` · الافتراضي غير محدد
  حالة selected المتحكَّم بها (Selectable).
  ربط Laravel · خاصية Blade

- `defaultSelected` · `boolean` · الافتراضي غير محدد
  حالة selected الأولية غير المتحكَّم بها (Selectable).
  ربط Laravel · خاصية Blade

- `onSelectedChange` · `(selected: boolean) => void` · الافتراضي غير محدد
  تُشغَّل بالقيمة التالية لـ selected عند تبديل بطاقة Selectable.
  ربط Laravel · حدث DOM `dga-change`

- `expandable` · `boolean` · الافتراضي غير محدد
  نوع DGA Type=Expandable — يعرض مفتاح تبديل على شكل سهم (زر Subtle يقتصر على أيقونة) في أسفل inline-end،
  لإظهار منطقة `<CardExpandableContent>` أو إخفائها. تُدار عبر `expanded` أو دون تحكم عبر
  `defaultExpanded`.
  ربط Laravel · خاصية Blade

- `expanded` · `boolean` · الافتراضي غير محدد
  حالة expanded المتحكَّم بها (Expandable).
  ربط Laravel · خاصية Blade

- `defaultExpanded` · `boolean` · الافتراضي غير محدد
  حالة expanded الأولية غير المتحكَّم بها (Expandable).
  ربط Laravel · خاصية Blade

- `onExpandedChange` · `(expanded: boolean) => void` · الافتراضي غير محدد
  تُشغَّل بالقيمة التالية لـ expanded عند تبديل بطاقة Expandable.
  ربط Laravel · حدث DOM `dga-expanded`

- `expandLabel` · `string` · الافتراضي `'Toggle details'`
  تسمية قابلة للوصول لمفتاح التوسيع والطي. القيمة الافتراضية `'Toggle details'`.
  ربط Laravel · خاصية Blade

#### CardContent

سمات العنصر والمحتوى الداخلي.

#### CardDescription

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `minLines` · `number` · الافتراضي غير محدد
  احجز مساحة لما لا يقل عن هذا العدد من الأسطر ذات الارتفاع 24px، حتى تحافظ البطاقات في الصف على ارتفاع
  واحد (تعرض بطاقة الأخبار في SDGA للهواتف أربعة أسطر).
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `clamp` · `number` · الافتراضي غير محدد
  اختصر المحتوى بعد هذا العدد من الأسطر مع إضافة علامة الحذف.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### CardExpandableContent

سمات العنصر والمحتوى الداخلي.

#### CardFooter

سمات العنصر والمحتوى الداخلي.

#### CardHeader

سمات العنصر والمحتوى الداخلي.

#### CardIcon

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `featured` · `boolean` · الافتراضي غير محدد
  اعرض معالجة DGA Platforms Code المسماة "Featured Icon" — دائرة بحجم 48px بلون brand-light حول الرمز
  (مقابل inline icon العاري). استخدمها مع نمط بطاقة SDGA (الرمز المميز ← العنوان ← المحتوى ← التذييل).
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `size` · `"md" | "lg"` · الافتراضي غير محدد
  حجم دائرة Featured: `md` بحجم 48px ورمز 24px (الافتراضي) · `lg` بحجم 56px ورمز 28px (لبطاقات الإحصاءات).
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### CardImage

- `aspectRatio` · `string` · الافتراضي غير محدد
  نسبة عرض الصورة إلى ارتفاعها في الاتجاه الرأسي (مثل `'16/9'` و`'4/3'` و`'1/1'`). القيمة الافتراضية
  `'16/9'`، أو `'auto'` عند ضبط `blockSize`. تُتجاهل في الاتجاه الأفقي، حيث تملأ الصورة ارتفاع البطاقة
  بالكامل.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `blockSize` · `string | number` · الافتراضي غير محدد
  ارتفاع ثابت بوحدة px أو بأي طول CSS (فتحة الصورة في SDGA ارتفاعها 250).
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### CardTitle

- `asChild` · `boolean` · الافتراضي غير محدد
  استبدل عنصر heading (مثل عرض `<h2>` أو `<a>`).
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

</details>

<a id="carousel"></a>

## معرض متحرك

**التنقّل** · `DgaCarousel` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

عرض شرائح متاح الوصول في React يدعم الأسهم، النقاط، لوحة المفاتيح، السحب، والتكرار، ويتبع نموذج الدور carousel مع إعلانات حية. تنقل يراعي الاتجاه من اليمين إلى اليسار.

### إمكانية الوصول والسلوك

يعرض Carousel `role="region"` مع `aria-roledescription="carousel"`، وتحمل كل شريحة `role="group"` مع وصف شريحة. ينتقل مفتاحا السهم الأيسر والأيمن بين الشرائح، وينتقل Home وEnd إلى الشريحة الأولى والأخيرة. تحمل الشرائح غير النشطة السمة inert، لذا لا يمكن التركيز على المحتوى المخفي.

يعلن Carousel تغييرات الشرائح بهدوء، وتحمل النقطة الحالية `aria-current`. ولزري السابق والتالي أسماء متاحة الوصول.

[أمثلة PHP وBlade](examples.ar.md#carousel) · [القالب](../resources/views/components/carousel.blade.php) · [الصنف](../src/Components/DgaCarousel.php)

**مدخلات Blade المعلنة** · `items`, `announce`, `index`, `defaultIndex`, `loop`, `controls`, `dotSize`, `arrowStyle`, `arrowSize`, `autoplay`, `autoplayInterval`, `swipe`, `slideSize`, `gap`, `arrowGap`, `arrowPlacement`, `align`, `flush`, `label`, `bare`

<details>
<summary>تفاصيل المصدر وخصائص API (21)</summary>

- الاعتماديات
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `transform .3s`
  - `background-color .15s`
  - `background-color .15s,color .15s`
  - `none`
- رموز التصميم
  - `--ddga-carousel-arrow-gap`
  - `--ddga-carousel-index`
  - `--ddga-carousel-page-size`
  - `--ddga-carousel-per-view`
  - `--ddga-carousel-slide-gap`
  - `--ddga-carousel-slide-size`
  - `--ddga-color-border`
  - `--ddga-color-muted`
  - `--ddga-color-primary`
  - `--ddga-color-primary-active`
  - `--ddga-color-primary-foreground`
  - `--ddga-color-primary-hover`
  - `--ddga-color-secondary`
  - `--ddga-color-secondary-hover`
  - `--ddga-gray-100`
  - `--ddga-gray-200`
  - `--ddga-gray-400`
  - `--ddga-radius-full`
  - `--ddga-radius-sm`
  - `--ddga-space-3`
  - `--ddga-space-6`
  - `--ddga-space-8`
  - `--ddga-text-primary`

#### Carousel

- `index` · `number` · الافتراضي `0`
  الفهرس النشط المتحكَّم به (شريحة، أو صفحة عند ضبط `slideSize`).
  ربط Laravel · خاصية Blade

- `defaultIndex` · `number` · الافتراضي غير محدد
  الفهرس الأولي غير المتحكَّم به. القيمة الافتراضية 0.
  ربط Laravel · خاصية Blade

- `onIndexChange` · `(index: number) => void` · الافتراضي غير محدد
  تُشغَّل بالفهرس الجديد عند أي عملية تنقّل.
  ربط Laravel · حدث DOM `dga-index-change`

- `controls` · `"both" | "dots" | "arrows"` · الافتراضي `'dots'`
  حدّد عناصر التحكم التي سيُرتّبها التخطيط: نقاط أسفل المحتوى، أو أسهم على الجانبين، أو كلاهما.
  ربط Laravel · خاصية Blade

- `loop` · `boolean` · الافتراضي `false`
  التفاف التنقّل بعد الطرفين بدلًا من التوقف.
  ربط Laravel · خاصية Blade

- `dotSize` · `DotSize` · الافتراضي `'md'`
  قطر مؤشر النقطة: `sm` بحجم 8 · `md` بحجم 12 · `lg` بحجم 16 px.
  ربط Laravel · خاصية Blade

- `arrowStyle` · `ArrowStyle` · الافتراضي `'primary'`
  نمط زر السهم: أخضر ممتلئ `primary`، أو شفاف `subtle`، أو مربع رمادي `neutral` (زر SDGA Button Neutral).
  ربط Laravel · خاصية Blade

- `arrowSize` · `ArrowSize` · الافتراضي `'lg'`
  قطر زر السهم: `sm` بحجم 32 · `md` بحجم 40 · `lg` بحجم 48 px.
  ربط Laravel · خاصية Blade

- `swipe` · `boolean` · الافتراضي `true`
  فعّل السحب بالإشارة أو اللمس للتنقّل. القيمة الافتراضية true.
  ربط Laravel · خاصية Blade

- `autoplay` · `boolean` · الافتراضي `false`
  التقدّم التلقائي (إضافة خاصة بالحزمة؛ يتوقف عند التحويم أو التركيز، ومع reduced-motion).
  ربط Laravel · خاصية Blade

- `autoplayInterval` · `number` · الافتراضي `5000`
  الفاصل الزمني للتقدّم التلقائي بالمللي ثانية. القيمة الافتراضية 5000.
  ربط Laravel · خاصية Blade

- `slideSize` · `string` · الافتراضي غير محدد
  الحجم inline الثابت لكل شريحة (أي طول CSS). يتحول إلى تنقّل قائم على الصفحات: تعرض نافذة العرض أكبر عدد
  ممكن من الشرائح الكاملة، وتحرك الأسهم والنقاط صفحة واحدة في كل مرة. من دونه تملأ كل شريحة نافذة العرض.
  ربط Laravel · خاصية Blade

- `gap` · `string` · الافتراضي غير محدد
  المسافة Space بين الشرائح (أي طول CSS). القيمة الافتراضية 0.
  ربط Laravel · خاصية Blade

- `align` · `"center" | "start"` · الافتراضي `'start'`
  موضع الصفحة النشطة عندما لا تملأ الشرائح نافذة العرض؛ يتيح `center` ظهور أجزاء من الشرائح المجاورة عند
  الطرفين.
  ربط Laravel · خاصية Blade

- `flush` · `boolean` · الافتراضي غير محدد
  أزل حشو غلاف SDGA (inline 24 / block 32) حتى يجلس المعرض بمحاذاة حاويته.
  ربط Laravel · خاصية Blade

- `arrowGap` · `string` · الافتراضي غير محدد
  المسافة Space بين الأسهم ونافذة العرض (`flank`، وهي 44px في SDGA) أو إزاحتها الداخلية عن الحواف
  (`overlay`، وهي 0).
  ربط Laravel · خاصية Blade

- `arrowPlacement` · `"overlay" | "flank"` · الافتراضي `'flank'`
  يضع `flank` (الافتراضي) الأسهم بجانب نافذة العرض؛ ويجعل `overlay` الأسهم عائمة فوق حوافها.
  ربط Laravel · خاصية Blade

- `announce` · `(index: number, count: number) => string` · الافتراضي غير محدد
  أنشئ إعلان قارئ الشاشة بعد التنقّل (حالة مخفية بصريًا). القيمة الافتراضية `Slide {n} of {m}`.
  ربط Laravel · خاصية Blade

#### CarouselDots

- `bare` · `boolean` · الافتراضي غير محدد
  أزل حشو الشريط ذي الشكل الحبيبي (SDGA "Dots Only").
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `dotLabel` · `(index: number, count: number) => string` · الافتراضي غير محدد
  أنشئ التسمية القابلة للوصول لكل نقطة. القيمة الافتراضية `Go to slide {n}`.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### CarouselNext

سمات العنصر والمحتوى الداخلي.

#### CarouselPrevious

سمات العنصر والمحتوى الداخلي.

#### CarouselSlide

- `index` · `number` · الافتراضي `0`
  موضع يبدأ من الصفر — يُحقن بواسطة `CarouselViewport`.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### CarouselViewport

سمات العنصر والمحتوى الداخلي.

</details>

<a id="charts"></a>

## مخططات

**الرسوم البيانية** · `DgaCharts` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

مخططات بيانية SVG في React بلا اعتماديات، تستخدم لوحة ألوان الهيئة الفئوية: BarChart، LineChart، وPieChart. لكل مخطط جدول بديل متاح الوصول ودعم للاتجاه العربي.

### إمكانية الوصول والسلوك

يعرض كل مخطط `role="img"` مع اسم متاح الوصول وجدول بيانات مخفي بصرياً، مما يتيح لمستخدمي قارئات الشاشة الوصول إلى القيم الفعلية.

تأتي الألوان من مقياس الهيئة الفئوي، وتستخدم مفاتيح المخطط تسميات نصية إلى جانب اللون. تتبع المحاور والتسميات اتجاه الصفحة في العربية.

[أمثلة PHP وBlade](examples.ar.md#charts) · [القالب](../resources/views/components/charts.blade.php) · [الصنف](../src/Components/DgaCharts.php)

**مدخلات Blade المعلنة** · `title`, `type`, `series`, `categories`, `data`, `donut`, `legend`, `size`, `palette`, `area`, `stacked`, `curve`, `yMax`, `width`, `height`, `xAxisLabel`, `yAxisLabel`, `dir`

<details>
<summary>تفاصيل المصدر وخصائص API (29)</summary>

- الاعتماديات
  - `../../providers/DgaContext`
  - `../../utils/cn`
  - `react`
- قواعد الوسائط
  - `(forced-colors:active)`
- الحركة
  - `لا توجد`
- رموز التصميم
  - `--ddga-charts-axis`
  - `--ddga-charts-grid`
  - `--ddga-font-size-sm`
  - `--ddga-gray-100`
  - `--ddga-gray-300`
  - `--ddga-gray-700`
  - `--ddga-gray-800`
  - `--ddga-radius-full`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-6`

#### BarChart

- `palette` · `Palette` · الافتراضي `'categorical'`
  مجموعة الألوان: تسلسل DGA الفئوي (الافتراضي)، أو التسلسل أحادي اللون باللون الأخضر للهوية.
  ربط Laravel · خاصية Blade

- `legend` · `boolean` · الافتراضي `true`
  اعرض وسيلة الإيضاح.
  ربط Laravel · خاصية Blade

- `title` · `string` · الافتراضي `'Pie chart'`
  الاسم القابل للوصول للمخطط (وهو أيضًا تسمية جدول البيانات).
  ربط Laravel · خاصية Blade

- `series *` · `ChartSeries[]` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `categories *` · `string[]` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `xAxisLabel` · `string` · الافتراضي غير محدد
  عنوان X-axis.
  ربط Laravel · خاصية Blade

- `yAxisLabel` · `string` · الافتراضي غير محدد
  عنوان Y-axis (مدوّر).
  ربط Laravel · خاصية Blade

- `yMax` · `number` · الافتراضي غير محدد
  افرض الحد الأقصى لـ Y-axis (الافتراضي: تلقائي، ويُقرَّب إلى قيمة مناسبة).
  ربط Laravel · خاصية Blade

- `width` · `number` · الافتراضي `520`
  عرض وارتفاع viewBox. تتكيف المخططات مع حاويتها بشكل استجابي.
  ربط Laravel · خاصية Blade

- `height` · `number` · الافتراضي `280`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `stacked` · `boolean` · الافتراضي `true`
  كدّس السلاسل في عمود واحد لكل فئة (الافتراضي). القيمة `false` تجمعها جنبًا إلى جنب.
  ربط Laravel · خاصية Blade

#### LineChart

- `palette` · `Palette` · الافتراضي `'categorical'`
  مجموعة الألوان: تسلسل DGA الفئوي (الافتراضي)، أو التسلسل أحادي اللون باللون الأخضر للهوية.
  ربط Laravel · خاصية Blade

- `legend` · `boolean` · الافتراضي `true`
  اعرض وسيلة الإيضاح.
  ربط Laravel · خاصية Blade

- `title` · `string` · الافتراضي `'Pie chart'`
  الاسم القابل للوصول للمخطط (وهو أيضًا تسمية جدول البيانات).
  ربط Laravel · خاصية Blade

- `series *` · `ChartSeries[]` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `categories *` · `string[]` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `xAxisLabel` · `string` · الافتراضي غير محدد
  عنوان X-axis.
  ربط Laravel · خاصية Blade

- `yAxisLabel` · `string` · الافتراضي غير محدد
  عنوان Y-axis (مدوّر).
  ربط Laravel · خاصية Blade

- `yMax` · `number` · الافتراضي غير محدد
  افرض الحد الأقصى لـ Y-axis (الافتراضي: تلقائي، ويُقرَّب إلى قيمة مناسبة).
  ربط Laravel · خاصية Blade

- `width` · `number` · الافتراضي `520`
  عرض وارتفاع viewBox. تتكيف المخططات مع حاويتها بشكل استجابي.
  ربط Laravel · خاصية Blade

- `height` · `number` · الافتراضي `280`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `area` · `boolean` · الافتراضي `true`
  ارسم تدرجًا ناعمًا للمساحة تحت كل خط.
  ربط Laravel · خاصية Blade

- `curve` · `"linear" | "smooth"` · الافتراضي `'smooth'`
  منحنى Catmull-Rom ناعم (الافتراضي SDGA "Gradual") أو مقاطع مستقيمة.
  ربط Laravel · خاصية Blade

#### PieChart

- `palette` · `Palette` · الافتراضي `'categorical'`
  مجموعة الألوان: تسلسل DGA الفئوي (الافتراضي)، أو التسلسل أحادي اللون باللون الأخضر للهوية.
  ربط Laravel · خاصية Blade

- `legend` · `boolean` · الافتراضي `true`
  اعرض وسيلة الإيضاح.
  ربط Laravel · خاصية Blade

- `title` · `string` · الافتراضي `'Pie chart'`
  الاسم القابل للوصول للمخطط (وهو أيضًا تسمية جدول البيانات).
  ربط Laravel · خاصية Blade

- `data *` · `ChartSlice[]` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `donut` · `boolean` · الافتراضي `false`
  اعرض مخططًا حلقيًا (فتحة بنسبة 50%) بدلًا من مخطط دائري كامل.
  ربط Laravel · خاصية Blade

- `size` · `number` · الافتراضي `240`
  قطر القرص بوحدة px.
  ربط Laravel · خاصية Blade

</details>

<a id="checkbox"></a>

## مربع اختيار

**حقول النماذج** · `DgaCheckbox` · الصنف الأساسي `Checkbox` · امتداد لصنف أصلي

مربع اختيار متاح الوصول في React يدعم التسمية، النص المساعد، حالة الخطأ، الحالة غير المحددة، وثلاثة أحجام. مبني على Radix، مربوط بالنماذج، وجاهز للاتجاه العربي.

### إمكانية الوصول والسلوك

يعتمد Checkbox على Radix، ويعرض دور مربع الاختيار بثلاث حالات: محدد، فارغ، ومختلط. ترتبط التسمية بالمربع، لذا يبدل النقر عليها حالته. ويعلن قارئ الشاشة النص المساعد ورسالة الخطأ. يبدل مفتاح Space الحالة.

اجعل نص الموافقة قصيراً، وضع الشروط الكاملة خلف Link لتبقى التسمية مقروءة.

[أمثلة PHP وBlade](examples.ar.md#checkbox) · [القالب](../resources/views/components/checkbox.blade.php) · [الصنف](../src/Components/DgaCheckbox.php)

**مدخلات Blade المعلنة** · `id`, `name`, `label`, `helperText`, `error`, `errorMessage`, `disabled`, `required`, `readOnly`, `value`, `defaultChecked`, `checked`, `indeterminate`, `size`, `variant`

<details>
<summary>تفاصيل المصدر وخصائص API (12)</summary>

- الاعتماديات
  - `../../field`
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `background-color .15s,border-color .15s,box-shadow .15s`
  - `opacity .15s`
  - `none`
- رموز التصميم
  - `--ddga-color-error`
  - `--ddga-color-focus-ring`
  - `--ddga-color-primary`
  - `--ddga-color-primary-active`
  - `--ddga-color-primary-foreground`
  - `--ddga-color-primary-hover`
  - `--ddga-font-size-base`
  - `--ddga-gray-100`
  - `--ddga-gray-200`
  - `--ddga-gray-300`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-gray-600`
  - `--ddga-gray-700`
  - `--ddga-gray-950`
  - `--ddga-radius-full`
  - `--ddga-radius-xs`
  - `--ddga-space-2`
  - `--ddga-text-error`
  - `--ddga-text-primary`
  - `--ddga-text-tertiary`

#### Checkbox

- `size` · `"sm" | "md" | "xs"` · الافتراضي `'md'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `variant` · `"primary" | "neutral"` · الافتراضي `'primary'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `label` · `react.ReactNode` · الافتراضي غير محدد
  تسمية ظاهرة تجلس بجانب الصندوق، وترتبط به عبر `htmlFor`/`id`.
  ربط Laravel · خاصية Blade

- `helperText` · `react.ReactNode` · الافتراضي غير محدد
  تلميح يظهر أسفل الصف. يُخفى أثناء عرض رسالة خطأ.
  ربط Laravel · خاصية Blade

- `errorMessage` · `react.ReactNode` · الافتراضي غير محدد
  رسالة تظهر أسفل الصف عندما تكون `error` بقيمة true.
  ربط Laravel · خاصية Blade

- `error` · `boolean` · الافتراضي غير محدد
  علّم الحقل على أنه غير صالح: يضبط `aria-invalid` ويطبق تنسيق الخطأ.
  ربط Laravel · خاصية Blade

- `readOnly` · `boolean` · الافتراضي غير محدد
  يقفل القيمة: يعرض الحالة لكنه لا يسمح بتبديلها؛ ويبقى قابلًا للتركيز، ويضبط `aria-readonly`.
  ربط Laravel · خاصية Blade

- `checked` · `CheckedState` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `defaultChecked` · `CheckedState` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `required` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `onCheckedChange` · `(checked: CheckedState) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · حدث DOM `dga-change`

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

</details>

<a id="chip"></a>

## شريحة

**حقول النماذج** · `DgaChip` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

شريحة قابلة للاختيار في React لأشرطة التصفية، قوائم الاختيار المتعدد، والرموز القابلة للإزالة. تدعم الأنماط، الأيقونات، والشكل الدائري، وتعرض aria-pressed.

### إمكانية الوصول والسلوك

يعمل Chip كزر تبديل يحمل `aria-pressed`، مما يتيح لقارئ الشاشة إعلان حالة اختياره. يبدل مفتاحا Space وEnter حالته، وتستخدم الشرائح المعطلة `aria-disabled` لتبقى في ترتيب القراءة.

تغير حالة الاختيار التعبئة والحدود إلى جانب اللون. ولزر الإغلاق في الشريحة القابلة للإزالة اسم متاح الوصول خاص به.

[أمثلة PHP وBlade](examples.ar.md#chip) · [القالب](../resources/views/components/chip.blade.php) · [الصنف](../src/Components/DgaChip.php)

**مدخلات Blade المعلنة** · `variant`, `size`, `rounded`, `onColor`, `selected`, `defaultSelected`, `leadingIcon`, `trailingIcon`, `type`, `disabled`, `label`

<details>
<summary>تفاصيل المصدر وخصائص API (10)</summary>

- الاعتماديات
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(forced-colors:active)`
- الحركة
  - `background-color .15s,color .15s`
- رموز التصميم
  - `--ddga-alpha-white-20`
  - `--ddga-alpha-white-40`
  - `--ddga-alpha-white-60`
  - `--ddga-alpha-white-70`
  - `--ddga-alpha-white-80`
  - `--ddga-chip-bg`
  - `--ddga-chip-fg`
  - `--ddga-color-focus-ring`
  - `--ddga-font-size-2xs`
  - `--ddga-font-size-base`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-medium`
  - `--ddga-font-weight-semibold`
  - `--ddga-gray-100`
  - `--ddga-gray-200`
  - `--ddga-gray-300`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-gray-600`
  - `--ddga-gray-700`
  - `--ddga-gray-800`
  - `--ddga-gray-950`
  - `--ddga-radius-full`
  - `--ddga-radius-sm`
  - `--ddga-sa-200`
  - `--ddga-sa-400`
  - `--ddga-sa-50`
  - `--ddga-sa-600`
  - `--ddga-sa-700`
  - `--ddga-sa-800`
  - `--ddga-sa-900`
  - `--ddga-space-1`
  - `--ddga-space-3`
  - `--ddga-text-primary`

#### Chip

- `variant` · `"primary" | "neutral"` · الافتراضي `'primary'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `size` · `"sm" | "md" | "lg"` · الافتراضي `'md'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `rounded` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `onColor` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `selected` · `boolean` · الافتراضي غير محدد
  حالة selected المتحكَّم بها — تقود `aria-pressed` والمظهر الممتلئ.
  ربط Laravel · خاصية Blade

- `defaultSelected` · `boolean` · الافتراضي `false`
  حالة selected الأولية غير المتحكَّم بها.
  ربط Laravel · خاصية Blade

- `onSelectedChange` · `(selected: boolean) => void` · الافتراضي غير محدد
  تُستدعى بالقيمة التالية لـ selected عند تبديل الشريحة.
  ربط Laravel · حدث DOM `dga-change`

- `leadingIcon` · `react.ReactNode` · الافتراضي غير محدد
  الأيقونة الأمامية (ترث لون نص الشريحة؛ حجمها 14px، أو 18px عند `lg`).
  ربط Laravel · خاصية Blade

- `trailingIcon` · `react.ReactNode` · الافتراضي غير محدد
  الأيقونة الخلفية.
  ربط Laravel · خاصية Blade

- `asChild` · `boolean` · الافتراضي غير محدد
  اعرض كعنصر الابن (Radix `Slot`) — مثل تغليف router link.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

</details>

<a id="code-snippet"></a>

## مقتطف كود

**عرض البيانات** · `DgaCodeSnippet` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

كتلة كود في React تدعم تبويبات اللغات، أرقام الأسطر، زر النسخ، طي "عرض المزيد"، والنمط المضمن. يبقى الكود من اليسار إلى اليمين في الصفحات العربية.

### إمكانية الوصول والسلوك

لزر النسخ اسم متاح الوصول، ويعلن الزر نجاح النسخ عبر منطقة حية. يعرض زر "عرض المزيد" `aria-expanded`.

يظهر الكود داخل `<pre>` و`<code>` باتجاه إجباري من اليسار إلى اليمين، مما يحافظ على قراءته الصحيحة داخل المحتوى العربي. تعمل التبويبات بلوحة المفاتيح.

[أمثلة PHP وBlade](examples.ar.md#code-snippet) · [القالب](../resources/views/components/code-snippet.blade.php) · [الصنف](../src/Components/DgaCodeSnippet.php)

**مدخلات Blade المعلنة** · `code`, `renderCode`, `languages`, `inline`, `prefix`, `value`, `defaultValue`, `lineNumbers`, `maxLines`, `copyLabel`, `copiedLabel`, `showMoreLabel`, `showLessLabel`, `label`

<details>
<summary>تفاصيل المصدر وخصائص API (17)</summary>

- الاعتماديات
  - `../../internal/icons`
  - `../../utils/cn`
  - `../Tabs/Tabs`
  - `react`
- قواعد الوسائط
  - `(forced-colors:active)`
- الحركة
  - `background-color .15s`
  - `transform .15s`
- رموز التصميم
  - `--ddga-code-snippet-line-height`
  - `--ddga-code-snippet-max-lines`
  - `--ddga-color-border`
  - `--ddga-color-card`
  - `--ddga-color-muted`
  - `--ddga-font-mono`
  - `--ddga-font-size-sm`
  - `--ddga-gold-600`
  - `--ddga-gray-50`
  - `--ddga-gray-500`
  - `--ddga-radius-lg`
  - `--ddga-radius-sm`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-space-6`
  - `--ddga-space-8`
  - `--ddga-text-brand`
  - `--ddga-text-placeholder`
  - `--ddga-text-primary`
  - `--ddga-text-tertiary`

#### CodeSnippet

- `languages *` · `CodeSnippetLanguage[]` · الافتراضي غير محدد
  إدخال واحد لكل لغة. يؤدي وجود إدخال واحد إلى إخفاء شريط علامات التبويب (علامة SDGA المفردة).
  ربط Laravel · خاصية Blade

- `value` · `string` · الافتراضي غير محدد
  اللغة النشطة المتحكَّم بها.
  ربط Laravel · خاصية Blade

- `defaultValue` · `string` · الافتراضي غير محدد
  اللغة النشطة الأولية غير المتحكَّم بها (تكون افتراضيًا اللغة الأولى).
  ربط Laravel · خاصية Blade

- `onValueChange` · `(value: string) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · حدث DOM `dga-change`

- `lineNumbers` · `boolean` · الافتراضي `true`
  يعرض هامش أرقام الأسطر.
  ربط Laravel · خاصية Blade

- `maxLines` · `number` · الافتراضي غير محدد
  يختصر العرض إلى هذا العدد من الأسطر مع مفتاح تبديل «إظهار المزيد» عند تجاوزه.
  ربط Laravel · خاصية Blade

- `renderCode` · `(ctx: { code: string; language: string; }) => ReactNode` · الافتراضي غير محدد
  نقطة تجاوز اختيارية: ارسم الشيفرة المميّزة بنفسك؛ تظل `code` الحالية هي التي تقود النسخ وعدّ الأسطر.
  ربط Laravel · خاصية Blade

- `onCopy` · `(text: string) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · حدث DOM `dga-copy`

- `copyLabel` · `string` · الافتراضي `'Copy code'`
  الاسم المتاح الوصول لزر النسخ.
  ربط Laravel · خاصية Blade

- `copiedLabel` · `string` · الافتراضي `'Copied'`
  النص الذي تعلنه المنطقة الحية بعد نجاح النسخ.
  ربط Laravel · خاصية Blade

- `showMoreLabel` · `string` · الافتراضي `'Show More'`
  تسمية مفتاح التبديل للطي عندما يكون مطويًا.
  ربط Laravel · خاصية Blade

- `showLessLabel` · `string` · الافتراضي `'Show Less'`
  تسمية مفتاح التبديل للطي عندما يكون موسعًا.
  ربط Laravel · خاصية Blade

#### CodeSnippetInline

- `children *` · `string` · الافتراضي غير محدد
  نص الأمر — يُنسخ حرفيًا.
  ربط Laravel · محتوى داخلي أو مخطط

- `prefix` · `react.ReactNode` · الافتراضي غير محدد
  التسمية البادئة (مثل `npm`) — تُعرض باللون الذهبي.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onCopy` · `(text: string) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `copyLabel` · `string` · الافتراضي `'Copy code'`
  الاسم المتاح الوصول لزر النسخ.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `copiedLabel` · `string` · الافتراضي `'Copied'`
  النص الذي تعلنه المنطقة الحية بعد نجاح النسخ.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

</details>

<a id="collapsible"></a>

## عنصر قابل للطي

**التنقّل** · `DgaCollapsible` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

منطقة إظهار وإخفاء واحدة في React مبنية على Radix، تدعم زر مشغل تختاره بنفسك، خيار الفتح افتراضياً، وشكلاً بسهم.

### إمكانية الوصول والسلوك

يعرض المشغل `aria-expanded` و`aria-controls`، مما يتيح لقارئ الشاشة إعلان حالته وهدفه. يبدل مفتاحا Space وEnter حالته.

استخدم زراً حقيقياً كمشغل. إذا أضفت سهماً، أبقه زخرفياً واترك المعنى للتسمية.

[أمثلة PHP وBlade](examples.ar.md#collapsible) · [القالب](../resources/views/components/collapsible.blade.php) · [الصنف](../src/Components/DgaCollapsible.php)

**مدخلات Blade المعلنة** · `open`, `defaultOpen`, `disabled`, `trigger`, `label`

<details>
<summary>تفاصيل المصدر وخصائص API (8)</summary>

- الاعتماديات
  - `../../utils/cn`
  - `radix-ui`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `.2s ease-out ddga-collapsible-down`
  - `.2s ease-out ddga-collapsible-up`
  - `none`
- رموز التصميم
  - `--ddga-color-ring`
  - `--ddga-radius-sm`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`

#### Collapsible

- `defaultOpen` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `open` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `disabled` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `onOpenChange` · `(open: boolean) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · حدث DOM `dga-open-change`

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### CollapsibleContent

- `forceMount` · `true` · الافتراضي غير محدد
  يُستخدم لفرض الإبقاء على التركيب عند الحاجة إلى تحكم أكبر. يفيد عند التحكم في الحركة باستخدام مكتبات
  الحركة في React.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### CollapsibleTrigger

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

</details>

<a id="command"></a>

## لوحة أوامر

**النوافذ المنبثقة** · `DgaCommand` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

لوحة أوامر في React مبنية على cmdk، تدعم البحث التقريبي، المجموعات، الاختصارات، وCommandDialog الذي يربط Cmd+K وCtrl+K. تعمل مضمنة أو منبثقة.

### إمكانية الوصول والسلوك

يحمل الحقل `role="combobox"`، ويرتبط بقائمة نتائج تحمل `role="listbox"`. تتنقل مفاتيح الأسهم بين المطابقات، ويشغل Enter العنصر المظلل. ويغلق Escape اللوحة. أعط الحقل `aria-label`.

يحصر نمط الحوار التركيز ويعيده عند الإغلاق. تعمل الاختصارات المعروضة بجانب العناصر كتلميحات فقط، ويعمل كل عنصر بالفأرة ولوحة المفاتيح أيضاً.

[أمثلة PHP وBlade](examples.ar.md#command) · [القالب](../resources/views/components/command.blade.php) · [الصنف](../src/Components/DgaCommand.php)

**مدخلات Blade المعلنة** · `id`, `value`, `defaultValue`, `items`, `label`, `placeholder`, `emptyMessage`, `description`, `loop`, `shouldFilter`, `filter`, `filterComponentKey`, `dialog`, `shortcut`, `trigger`, `defaultOpen`, `open`, `disabled`, `disablePointerSelection`, `vimBindings`

<details>
<summary>تفاصيل المصدر وخصائص API (46)</summary>

- الاعتماديات
  - `../../internal/icons`
  - `../../providers/DgaContext`
  - `../../utils/cn`
  - `class-variance-authority`
  - `cmdk`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `لا توجد`
- رموز التصميم
  - `--ddga-color-border`
  - `--ddga-color-card`
  - `--ddga-color-card-foreground`
  - `--ddga-color-muted`
  - `--ddga-command-dialog-width`
  - `--ddga-font-size-sm`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-semibold`
  - `--ddga-radius-md`
  - `--ddga-radius-sm`
  - `--ddga-shadow-lg`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-5`
  - `--ddga-text-placeholder`
  - `--ddga-text-secondary`
  - `--ddga-text-tertiary`
  - `--ddga-z-modal`
  - `--ddga-z-overlay`

#### Command

- `children` · `ReactNode` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · محتوى داخلي أو مخطط

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `label` · `string` · الافتراضي `'Command palette'`
  تسمية الوصول لقائمة الأوامر هذه. لا تظهر مرئيًا.
  ربط Laravel · خاصية Blade

- `shouldFilter` · `boolean` · الافتراضي غير محدد
  اضبطها اختياريًا على `false` لإيقاف التصفية والفرز التلقائيين. عند استخدام `false`، يجب عليك عرض العناصر
  الصالحة شرطيًا وفق استعلام البحث بنفسك.
  ربط Laravel · خاصية Blade

- `filter` · `CommandFilter` · الافتراضي غير محدد
  دالة تصفية مخصصة لتحديد ما إذا كان ينبغي لعنصر قائمة الأوامر أن يطابق استعلام البحث المعطى. يجب أن تعيد
  رقمًا بين 0 و1، حيث تمثل 1 أفضل تطابق ويخفي 0 العنصر بالكامل. تستخدم افتراضيًا مكتبة `command-score`.
  ربط Laravel · [مصنّف الأوامر](commands-and-sliders.ar.md) · `filter()`

- `defaultValue` · `string | (readonly string[] & string)` · الافتراضي غير محدد
  قيمة العنصر الافتراضية الاختيارية عند عرضه أول مرة.
  ربط Laravel · خاصية Blade

- `value` · `string` · الافتراضي غير محدد
  الحالة المتحكَّم بها الاختيارية لعنصر قائمة الأوامر المحدد.
  ربط Laravel · خاصية Blade

- `onValueChange` · `(value: string) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند تغيّر العنصر المحدد في القائمة.
  ربط Laravel · حدث DOM `dga-value-change`

- `loop` · `boolean` · الافتراضي غير محدد
  اضبطها اختياريًا على `true` لتفعيل الالتفاف عند استخدام مفاتيح الأسهم.
  ربط Laravel · خاصية Blade

- `disablePointerSelection` · `boolean` · الافتراضي غير محدد
  اضبطها اختياريًا على `true` لتعطيل التحديد عبر أحداث المؤشر.
  ربط Laravel · خاصية Blade

- `vimBindings` · `boolean` · الافتراضي غير محدد
  اضبطها على `false` لتعطيل اختصارات `ctrl+n/j/p/k`. القيمة الافتراضية `true`.
  ربط Laravel · خاصية Blade

#### CommandDialog

- `open` · `boolean` · الافتراضي غير محدد
  حالة الفتح المتحكَّم بها.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `defaultOpen` · `boolean` · الافتراضي غير محدد
  حالة الفتح الأولية عند عدم التحكم بها.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onOpenChange` · `(open: boolean) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `shortcut` · `string | false` · الافتراضي `'k'`
  مفتاح اختصار المستند المدمج (مع Cmd في macOS / Ctrl في بقية الأنظمة). القيمة الافتراضية هي `'k'` (⌘K /
  Ctrl+K). مرّر `false` لعدم ربط أي مستمع وتوصيل مستمعك الخاص. المعدِّل ثابت، ولا يمكن تهيئة سوى المفتاح.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `label` · `react.ReactNode` · الافتراضي `'Command palette'`
  الاسم الذي يقرأه قارئ الشاشة من `DialogTitle` المخفي بصريًا. القيمة الافتراضية هي `"Command palette"`.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `description` · `react.ReactNode` · الافتراضي غير محدد
  الوصف الاختياري لـ `DialogDescription` المخفي مرئيًا.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `className` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `children *` · `react.ReactNode` · الافتراضي غير محدد
  `CommandInput` + `CommandList` + المجموعات / العناصر.
  ربط Laravel · محتوى داخلي أو مخطط

- `shouldFilter` · `boolean` · الافتراضي غير محدد
  اضبطها اختياريًا على `false` لإيقاف التصفية والفرز التلقائيين. عند استخدام `false`، يجب عليك عرض العناصر
  الصالحة شرطيًا وفق استعلام البحث بنفسك.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `filter` · `CommandFilter` · الافتراضي غير محدد
  دالة تصفية مخصصة لتحديد ما إذا كان ينبغي لعنصر قائمة الأوامر أن يطابق استعلام البحث المعطى. يجب أن تعيد
  رقمًا بين 0 و1، حيث تمثل 1 أفضل تطابق ويخفي 0 العنصر بالكامل. تستخدم افتراضيًا مكتبة `command-score`.
  ربط Laravel · [مصنّف الأوامر](commands-and-sliders.ar.md) · `filter()`

- `loop` · `boolean` · الافتراضي غير محدد
  اضبطها اختياريًا على `true` لتفعيل الالتفاف عند استخدام مفاتيح الأسهم.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### CommandEmpty

- `children` · `ReactNode` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · محتوى داخلي أو مخطط

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### CommandGroup

- `children` · `ReactNode` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · محتوى داخلي أو مخطط

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `heading` · `ReactNode` · الافتراضي غير محدد
  عنوان اختياري لعرضه لهذه المجموعة.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `value` · `string` · الافتراضي غير محدد
  إذا لم يُقدَّم عنوان، فيجب تقديم قيمة فريدة لهذه المجموعة.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `forceMount` · `boolean` · الافتراضي غير محدد
  ما إذا كان ينبغي عرض هذه المجموعة قسرًا بغض النظر عن التصفية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### CommandInput

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `value` · `string` · الافتراضي غير محدد
  الحالة المتحكَّم بها الاختيارية لقيمة إدخال البحث.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onValueChange` · `(search: string) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند تغيّر قيمة البحث.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### CommandItem

- `value *` · `string` · الافتراضي غير محدد
  قيمة ثابتة للتصفية + حمولة `onSelect`. مطلوب: وإلا فستستنتجها cmdk من النص المعروض، لذلك سيؤدي تغيير
  التسمية / الترجمة / الأيقونة إلى تغيير ما تتلقاه `onSelect` بصمت.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `startIcon` · `react.ReactNode` · الافتراضي غير محدد
  أيقونة بادئة — تحاكي أيقونات عناصر Menubar / DropdownMenu.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `shortcut` · `react.ReactNode` · الافتراضي `'k'`
  تلميح لاختصار لوحة المفاتيح بمحاذاة اليمين، مثل `"⌘P"`، كما في Menubar وDropdownMenu.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onSelect` · `(value: string) => void` · الافتراضي غير محدد
  يُطلق عند اختيار العنصر (النقر / Enter). يستقبل `value` الخاص بالعنصر (تجعل cmdk القيمة افتراضيًا مساوية
  لمحتوى النص عند حذف `value`). يتجه إلى تنفيذ إجراء: تشغّل العناصر أمرًا ولا تتتبع التحديد. داخل
  `CommandDialog` يغلق المستهلك مربع الحوار هنا، مثلًا `onSelect={() => { setOpen(false); run(); }}`.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `children` · `ReactNode` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · محتوى داخلي أو مخطط

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `disabled` · `boolean` · الافتراضي غير محدد
  ما إذا كان هذا العنصر معطّلًا حاليًا.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `keywords` · `string[]` · الافتراضي غير محدد
  كلمات مفتاحية اختيارية للمطابقة أثناء التصفية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `forceMount` · `boolean` · الافتراضي غير محدد
  ما إذا كان ينبغي عرض هذا العنصر قسرًا بغض النظر عن التصفية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### CommandList

- `children` · `ReactNode` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · محتوى داخلي أو مخطط

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `label` · `string` · الافتراضي `'Command palette'`
  تسمية الوصول لقائمة الاقتراحات هذه. لا تظهر مرئيًا.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### CommandSeparator

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `alwaysRender` · `boolean` · الافتراضي غير محدد
  ما إذا كان ينبغي عرض هذا الفاصل دائمًا. مفيد عند تعطيل التصفية التلقائية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

</details>

<a id="content-switcher"></a>

## مبدل المحتوى

**الأزرار والإجراءات** · `DgaContentSwitcher` · الصنف الأساسي `ToggleButtons` · امتداد لصنف أصلي

أداة تحكم مقسمة في React للتبديل بين عروض لا يظهر منها إلا واحد، وتدعم الأحجام ونمطاً للأسطح الداكنة. تعمل بلوحة المفاتيح وفي الاتجاه من اليمين إلى اليسار.

### إمكانية الوصول والسلوك

تحتاج المجموعة إلى `aria-label` أو `aria-labelledby` ليعلن قارئ الشاشة غرضها. يصل مفتاح Tab إلى المجموعة، وتتنقل مفاتيح الأسهم بين المقاطع تبعاً لاتجاه القراءة في العربية.

يعرض ContentSwitcher المقطع المحدد للتقنيات المساعدة، ويظهر التحديد بتغيير التعبئة إلى جانب اللون.

[أمثلة PHP وBlade](examples.ar.md#content-switcher) · [القالب](../resources/views/components/content-switcher.blade.php) · [الصنف](../src/Components/DgaContentSwitcher.php)

**مدخلات Blade المعلنة** · `items`, `options`, `name`, `value`, `defaultValue`, `orientation`, `size`, `disabled`, `label`, `onColor`, `loop`, `rovingFocus`

<details>
<summary>تفاصيل المصدر وخصائص API (13)</summary>

- الاعتماديات
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `background-color .15s,color .15s`
  - `none`
- رموز التصميم
  - `--ddga-alpha-white-10`
  - `--ddga-alpha-white-20`
  - `--ddga-color-background`
  - `--ddga-color-foreground`
  - `--ddga-color-input`
  - `--ddga-color-primary`
  - `--ddga-color-primary-foreground`
  - `--ddga-color-secondary`
  - `--ddga-font-size-base`
  - `--ddga-font-size-lg`
  - `--ddga-font-size-xl`
  - `--ddga-font-weight-regular`
  - `--ddga-radius-md`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-text-primary`

#### ContentSwitcher

- `size` · `"sm" | "md" | "lg"` · الافتراضي `'md'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `onColor` · `boolean` · الافتراضي `false`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `value` · `string` · الافتراضي غير محدد
  قيمة الحالة المتحكَّم بها للعنصر المضغوط.
  ربط Laravel · خاصية Blade

- `defaultValue` · `string` · الافتراضي غير محدد
  قيمة العنصر المضغوط عند عرضه أول مرة. استخدم `defaultValue` إذا لم تكن بحاجة إلى التحكم في حالة مجموعة
  التبديل.
  ربط Laravel · خاصية Blade

- `onValueChange` · `(value: string) => void` · الافتراضي غير محدد
  الاستدعاء الذي يُطلق عند تغيّر قيمة مجموعة التبديل.
  ربط Laravel · حدث DOM `dga-change`

- `disabled` · `boolean` · الافتراضي `false`
  ما إذا كانت المجموعة معطّلة عن تفاعل المستخدم.
  ربط Laravel · خاصية Blade

- `rovingFocus` · `boolean` · الافتراضي `true`
  ما إذا كان ينبغي للمجموعة الحفاظ على التركيز المتنقل بين أزرارها.
  ربط Laravel · خاصية Blade

- `loop` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `orientation` · `Orientation` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `dir` · `Direction` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

#### ContentSwitcherItem

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `value *` · `string` · الافتراضي غير محدد
  قيمة نصية لعنصر مجموعة التبديل. يجب أن تستخدم جميع العناصر داخل مجموعة التبديل قيمة فريدة.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

</details>

<a id="date-picker"></a>

## منتقي التاريخ

**حقول النماذج** · `DgaDatePicker` · الصنف الأساسي `DatePicker` · امتداد لصنف أصلي

منتقي تاريخ متاح الوصول في React يدعم التبديل داخل التقويم بين الهجري (أم القرى) والميلادي، الحدين الأدنى والأقصى، والعربية. القيمة دائماً Date.

### إمكانية الوصول والسلوك

يتبع التقويم نموذج الشبكة من React Aria. تتنقل مفاتيح الأسهم بين الأيام، ويغير Page Up وPage Down الشهر. ويغلق Escape اللوحة المنبثقة. ترتبط تسمية الحقل، النص المساعد، ورسالة الخطأ بالحقل كما في TextInput. ولزر تبديل التقويم اسم متاح الوصول.

يعلن قارئ الشاشة التواريخ بنظام التقويم النشط، لذا يسمع مستخدمو التقويم الهجري تواريخ هجرية.

[أمثلة PHP وBlade](examples.ar.md#date-picker) · [القالب](../resources/views/components/date-picker.blade.php) · [الصنف](../src/Components/DgaDatePicker.php)

**مدخلات Blade المعلنة** · `id`, `name`, `value`, `defaultValue`, `label`, `helperText`, `error`, `errorMessage`, `size`, `variant`, `disabled`, `required`, `readOnly`, `form`, `calendar`, `minValue`, `maxValue`, `defaultCalendar`, `showCalendarToggle`, `calendarLabels`, `showSecondaryCalendar`

<details>
<summary>تفاصيل المصدر وخصائص API (26)</summary>

- الاعتماديات
  - `../../internal/calendar`
  - `../../internal/nested-layer`
  - `../../utils/cn`
  - `@internationalized/date`
  - `class-variance-authority`
  - `react`
  - `react-aria-components`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `border-color .15s,box-shadow .15s,background-color .15s`
  - `clip-path .4s ease-out`
  - `none`
- رموز التصميم
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-color-primary`
  - `--ddga-color-primary-foreground`
  - `--ddga-error-700`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-regular`
  - `--ddga-gray-100`
  - `--ddga-gray-25`
  - `--ddga-gray-300`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-gray-700`
  - `--ddga-gray-950`
  - `--ddga-radius-sm`
  - `--ddga-shadow-md`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-4`
  - `--ddga-text-error`
  - `--ddga-text-placeholder`
  - `--ddga-text-primary`
  - `--ddga-text-tertiary`

#### DatePicker

- `size` · `"md" | "lg"` · الافتراضي `'lg'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `variant` · `"default" | "filled-lighter" | "filled-darker"` · الافتراضي `'default'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `value` · `Date` · الافتراضي غير محدد
  التاريخ المحدد حاليًا (متحكَّم به). السنة/الشهر/اليوم المحلية.
  ربط Laravel · خاصية Blade

- `defaultValue` · `Date` · الافتراضي غير محدد
  القيمة الأولية عند عدم التحكم بها.
  ربط Laravel · خاصية Blade

- `onChange` · `(value: Date | null) => void` · الافتراضي غير محدد
  يُطلق كلما اختار المستخدم يومًا. تكون `null` عند المسح.
  ربط Laravel · حدث DOM `dga-change`

- `minValue` · `Date` · الافتراضي غير محدد
  أقدم تاريخ يمكن اختياره (شامل).
  ربط Laravel · خاصية Blade

- `maxValue` · `Date` · الافتراضي غير محدد
  أحدث تاريخ يمكن اختياره (شامل).
  ربط Laravel · خاصية Blade

- `label` · `react.ReactNode` · الافتراضي غير محدد
  تسمية مرئية فوق المشغل.
  ربط Laravel · خاصية Blade

- `helperText` · `react.ReactNode` · الافتراضي غير محدد
  تلميح يظهر أسفل المشغل. يُخفى أثناء عرض رسالة خطأ.
  ربط Laravel · خاصية Blade

- `errorMessage` · `react.ReactNode` · الافتراضي غير محدد
  رسالة تظهر أسفل المشغل عندما تكون `error` مساوية لـ `true`.
  ربط Laravel · خاصية Blade

- `error` · `boolean` · الافتراضي غير محدد
  يعلّم الحقل بأنه غير صالح — يضبط `aria-invalid` وأنماط الخطأ.
  ربط Laravel · خاصية Blade

- `required` · `boolean` · الافتراضي غير محدد
  يعلّم الحقل بأنه مطلوب: يضيف النجمة و`aria-required`، ويمنع إرسال النموذج الأصلي عندما يكون فارغًا.
  ربط Laravel · خاصية Blade

- `name` · `string` · الافتراضي غير محدد
  يرسل القيمة بهذا الاسم في النماذج الأصلية (`FormData`)، كسلسلة ميلادية `YYYY-MM-DD` حتى عندما يعرض
  التقويم الهجري. تُرسل القيمة الفارغة `""`؛ ولا تُرسل القيمة المعطّلة.
  ربط Laravel · خاصية Blade

- `form` · `string` · الافتراضي غير محدد
  يربط الإدخال المخفي بـ`<form>` عبر المعرّف، مثل السمة الأصلية `form`.
  ربط Laravel · خاصية Blade

- `disabled` · `boolean` · الافتراضي غير محدد
  يعطّل المشغل بالكامل.
  ربط Laravel · خاصية Blade

- `readOnly` · `boolean` · الافتراضي غير محدد
  للقراءة فقط: تظهر القيمة لكنها غير قابلة للتحرير (الأجزاء + التقويم مقفلة).
  ربط Laravel · خاصية Blade

- `id` · `string` · الافتراضي غير محدد
  المعرّف الذي يزوّده المستهلك للحقل.
  ربط Laravel · خاصية Blade

- `className` · `string` · الافتراضي غير محدد
  يُمرَّر إلى Group (صف المشغل)، بما يطابق Input/Select.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

- `aria-label` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

- `aria-labelledby` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

- `calendar` · `CalendarSystem` · الافتراضي غير محدد
  نظام التقويم (متحكَّم به). اتركه محذوفًا للسماح للمستخدم بالتبديل بحرية باستخدام مفتاح التبديل داخل
  النافذة المنبثقة.
  ربط Laravel · خاصية Blade

- `defaultCalendar` · `CalendarSystem` · الافتراضي `'gregorian'`
  نظام التقويم الأولي عند عدم التحكم به. القيمة الافتراضية هي `'gregorian'`.
  ربط Laravel · خاصية Blade

- `onCalendarChange` · `(calendar: CalendarSystem) => void` · الافتراضي غير محدد
  يُطلق كلما تبدّل نظام التقويم.
  ربط Laravel · حدث DOM `dga-calendar-change`

- `showCalendarToggle` · `boolean` · الافتراضي `true`
  يعرض مفتاح تبديل Gregorian↔Hijri داخل النافذة المنبثقة. القيمة الافتراضية `true`، لكن يُفرض إيقافه عندما
  تكون `calendar` متحكَّمًا بها — مفتاح يتجاهل نقرته أخطر من غياب المفتاح.
  ربط Laravel · خاصية Blade

- `calendarLabels` · `CalendarLabels` · الافتراضي غير محدد
  تجاوز تسميات مفتاح التبديل. القيم الافتراضية تراعي اللغة (الإنجليزية / العربية).
  ربط Laravel · خاصية Blade

- `showSecondaryCalendar` · `boolean` · الافتراضي `false`
  عندما تكون `true`، تعرض كل خلية يوم أيضًا رقم يوم التقويم *الآخر* كنص ثانوي صغير (مثلًا: عند تفعيل
  الهجري → يُعرض اليوم الميلادي صغيرًا أسفله). يساعد المستخدمين على مطابقة التواريخ بين نظامي التقويم دون
  التبديل ذهابًا وإيابًا. القيمة الافتراضية `false`.
  ربط Laravel · خاصية Blade

</details>

<a id="date-range-picker"></a>

## منتقي نطاق التاريخ

**حقول النماذج** · `DgaDateRangePicker` · الصنف الأساسي `DgaControl` · واجهة مخصّصة

منتقي نطاق تاريخ متاح الوصول في React لتاريخي البداية والنهاية على تقويم واحد. يدعم الإعدادات الجاهزة، العرضين الهجري والميلادي، والحدود، ويشارك DatePicker نواته.

### إمكانية الوصول والسلوك

يستخدم تقويم النطاق نموذج لوحة المفاتيح نفسه في DatePicker. تتنقل مفاتيح الأسهم بين الأيام، ويغير Page Up وPage Down الشهر. ويختار Enter البداية ثم النهاية. يعلن قارئ الشاشة النطاق المحدد.

ترتبط تسمية الحقل، النص المساعد، ورسالة الخطأ بالحقل كما في TextInput. تعمل الإعدادات الجاهزة كأزرار عادية، لذا يصل إليها مستخدم لوحة المفاتيح.

[أمثلة PHP وBlade](examples.ar.md#date-range-picker) · [القالب](../resources/views/components/date-range-picker.blade.php) · [الصنف](../src/Components/DgaDateRangePicker.php)

**مدخلات Blade المعلنة** · `id`, `name`, `value`, `defaultValue`, `label`, `helperText`, `error`, `errorMessage`, `size`, `variant`, `disabled`, `required`, `readOnly`, `form`, `calendar`, `minValue`, `maxValue`, `defaultCalendar`, `showCalendarToggle`, `calendarLabels`, `showSecondaryCalendar`, `startName`, `endName`

<details>
<summary>تفاصيل المصدر وخصائص API (27)</summary>

- الاعتماديات
  - `../../internal/calendar`
  - `../../internal/nested-layer`
  - `../../utils/cn`
  - `@internationalized/date`
  - `class-variance-authority`
  - `react`
  - `react-aria-components`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `border-color .15s,box-shadow .15s,background-color .15s`
  - `clip-path .4s ease-out`
  - `none`
- رموز التصميم
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-foreground`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-color-primary`
  - `--ddga-color-primary-foreground`
  - `--ddga-error-700`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-regular`
  - `--ddga-gray-100`
  - `--ddga-gray-25`
  - `--ddga-gray-300`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-gray-700`
  - `--ddga-gray-950`
  - `--ddga-radius-full`
  - `--ddga-radius-sm`
  - `--ddga-sa-100`
  - `--ddga-shadow-md`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-4`
  - `--ddga-text-error`
  - `--ddga-text-placeholder`
  - `--ddga-text-primary`
  - `--ddga-text-tertiary`

#### DateRangePicker

- `size` · `"md" | "lg"` · الافتراضي `'lg'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `variant` · `"default" | "filled-lighter" | "filled-darker"` · الافتراضي `'default'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `value` · `DateRange` · الافتراضي غير محدد
  النطاق المحدد حاليًا (متحكَّم به). تمسحه `null`.
  ربط Laravel · خاصية Blade

- `defaultValue` · `DateRange` · الافتراضي غير محدد
  النطاق الأولي عند عدم التحكم به.
  ربط Laravel · خاصية Blade

- `onChange` · `(value: DateRange | null) => void` · الافتراضي غير محدد
  يُطلق عند اختيار نطاق مكتمل، أو `null` عند المسح.
  ربط Laravel · حدث DOM `dga-change`

- `minValue` · `Date` · الافتراضي غير محدد
  أقدم تاريخ يمكن اختياره (شامل).
  ربط Laravel · خاصية Blade

- `maxValue` · `Date` · الافتراضي غير محدد
  أحدث تاريخ يمكن اختياره (شامل).
  ربط Laravel · خاصية Blade

- `label` · `react.ReactNode` · الافتراضي غير محدد
  تسمية مرئية فوق المشغل.
  ربط Laravel · خاصية Blade

- `helperText` · `react.ReactNode` · الافتراضي غير محدد
  تلميح يظهر أسفل المشغل. يُخفى أثناء عرض رسالة خطأ.
  ربط Laravel · خاصية Blade

- `errorMessage` · `react.ReactNode` · الافتراضي غير محدد
  رسالة تظهر أسفل المشغل عندما تكون `error` مساوية لـ `true`.
  ربط Laravel · خاصية Blade

- `error` · `boolean` · الافتراضي غير محدد
  يعلّم الحقل بأنه غير صالح — يضبط `aria-invalid` وأنماط الخطأ.
  ربط Laravel · خاصية Blade

- `required` · `boolean` · الافتراضي غير محدد
  يعلّم الحقل بأنه مطلوب: يضيف النجمة و`aria-required`، ويمنع إرسال النموذج الأصلي عندما يكون أي طرف
  فارغًا.
  ربط Laravel · خاصية Blade

- `startName` · `string` · الافتراضي غير محدد
  يرسل تاريخ البداية بهذا الاسم في النماذج الأصلية (`FormData`)، كسلسلة ميلادية `YYYY-MM-DD` حتى عندما
  يعرض التقويم الهجري. تُرسل القيمة الفارغة `""`.
  ربط Laravel · خاصية Blade

- `endName` · `string` · الافتراضي غير محدد
  يرسل تاريخ النهاية بهذا الاسم. التنسيق نفسه مثل `startName`.
  ربط Laravel · خاصية Blade

- `form` · `string` · الافتراضي غير محدد
  يربط كلا الإدخالين المخفيين بـ`<form>` عبر المعرّف، مثل السمة الأصلية `form`.
  ربط Laravel · خاصية Blade

- `disabled` · `boolean` · الافتراضي غير محدد
  يعطّل المشغل بالكامل.
  ربط Laravel · خاصية Blade

- `readOnly` · `boolean` · الافتراضي غير محدد
  للقراءة فقط: تظهر القيمة لكنها غير قابلة للتحرير (الأجزاء + التقويم مقفلة).
  ربط Laravel · خاصية Blade

- `id` · `string` · الافتراضي غير محدد
  المعرّف الذي يزوّده المستهلك للحقل.
  ربط Laravel · خاصية Blade

- `className` · `string` · الافتراضي غير محدد
  يُمرَّر إلى Group (صف المشغل)، بما يطابق Input/Select.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

- `aria-label` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

- `aria-labelledby` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

- `calendar` · `CalendarSystem` · الافتراضي غير محدد
  نظام التقويم (متحكَّم به). اتركه محذوفًا للسماح للمستخدم بالتبديل بحرية.
  ربط Laravel · خاصية Blade

- `defaultCalendar` · `CalendarSystem` · الافتراضي `'gregorian'`
  نظام التقويم الأولي عند عدم التحكم به. القيمة الافتراضية هي `'gregorian'`.
  ربط Laravel · خاصية Blade

- `onCalendarChange` · `(calendar: CalendarSystem) => void` · الافتراضي غير محدد
  يُطلق كلما تبدّل نظام التقويم.
  ربط Laravel · حدث DOM `dga-calendar-change`

- `showCalendarToggle` · `boolean` · الافتراضي `true`
  يعرض مفتاح تبديل Gregorian↔Hijri داخل النافذة المنبثقة. القيمة الافتراضية `true`، لكن يُفرض إيقافه عندما
  تكون `calendar` متحكَّمًا بها.
  ربط Laravel · خاصية Blade

- `calendarLabels` · `CalendarLabels` · الافتراضي غير محدد
  تجاوز تسميات مفتاح التبديل. القيم الافتراضية تراعي اللغة (الإنجليزية / العربية).
  ربط Laravel · خاصية Blade

- `showSecondaryCalendar` · `boolean` · الافتراضي `false`
  عندما تكون `true`، تعرض كل خلية يوم أيضًا رقم يوم التقويم *الآخر* كنص ثانوي صغير. يساعد على مطابقة
  الهجري↔الميلادي. القيمة الافتراضية `false`.
  ربط Laravel · خاصية Blade

</details>

<a id="description-list"></a>

## قائمة وصف

**عرض البيانات** · `DgaDescriptionList` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

قائمة مفتاح وقيمة في React تعرض عناصر dl، dt، وdd الحقيقية لشاشات المراجعة والملخص. تأتي أفقية أو عمودية، وتدعم القيم الغنية والعربية.

### إمكانية الوصول والسلوك

تعرض القائمة عناصر `<dl>`، `<dt>`، و`<dd>` الأصلية، مما يتيح لقارئ الشاشة إعلان كل مصطلح مع قيمته.

أبق المصطلحات قصيرة وفريدة، وضع المحتوى الغني مثل StatusTag داخل القيمة بدلاً من المصطلح.

[أمثلة PHP وBlade](examples.ar.md#description-list) · [القالب](../resources/views/components/description-list.blade.php) · [الصنف](../src/Components/DgaDescriptionList.php)

**مدخلات Blade المعلنة** · `items`, `orientation`, `divided`

<details>
<summary>تفاصيل المصدر وخصائص API (2)</summary>

- الاعتماديات
  - `../../utils/cn`
  - `class-variance-authority`
- قواعد الوسائط
  - `(max-width:480px)`
  - `(forced-colors:active)`
- الحركة
  - `لا توجد`
- رموز التصميم
  - `--ddga-color-border`
  - `--ddga-dl-term-width`
  - `--ddga-font-size-base`
  - `--ddga-font-weight-medium`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-4`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`

#### DescriptionDetails

سمات العنصر والمحتوى الداخلي.

#### DescriptionItem

سمات العنصر والمحتوى الداخلي.

#### DescriptionList

- `orientation` · `"vertical" | "horizontal"` · الافتراضي `'horizontal'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `divided` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

#### DescriptionTerm

سمات العنصر والمحتوى الداخلي.

</details>

<a id="dga-provider"></a>

## المزود

**اللغة والمظهر** · `DgaProvider` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

يمثل DgaProvider جذر كل تطبيق @dev-dga: يضبط الاتجاه، الوضع الداكن، وسمة العلامة، ويستضيف البوابة لترث الطبقات المنبثقة هذه الإعدادات. غلف به تطبيقك مرة واحدة.

### إمكانية الوصول والسلوك

يضبط المزود قيمة `dir`، لتتبع خوارزمية الاتجاه الثنائي في المتصفح والتقنيات المساعدة اتجاه القراءة. اضبط `lang` على المستند بنفسك ليبدل قارئ الشاشة صوته إلى العربية.

تظهر الطبقات المنبثقة داخل بوابة المزود، مما يجعلها ترث منه الاتجاه، السمة، وإعدادات التباين بدل إعدادات المستند الافتراضية.

[أمثلة PHP وBlade](examples.ar.md#dga-provider) · [القالب](../resources/views/components/dga-provider.blade.php) · [الصنف](../src/Components/DgaProvider.php)

**مدخلات Blade المعلنة** · `dir`, `locale`, `mode`, `theme`, `as`

<details>
<summary>تفاصيل المصدر وخصائص API (8)</summary>

- الاعتماديات
  - `./DgaContext`
  - `./theme-contrast`
  - `@dev-dga/tokens`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `موروثة`
- الحركة
  - `لا توجد`
- رموز التصميم
  - `موروثة`

#### DgaProvider

- `dir` · `"ltr" | "rtl"` · الافتراضي `'ltr'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `locale` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `mode` · `"dark" | "light"` · الافتراضي `'light'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `theme` · `DgaTheme` · الافتراضي غير محدد
  سمة العلامة التجارية. تقبل `theme.primary` اسم لوحة (`'lavender'`)، أو أي سلسلة لون CSS (`'#7C3AED'`،
  درجة العلامة التجارية 600؛ وتُشتق الدرجات الأخرى عبر `color-mix()`)، أو ثلاثية صريحة بالشكل `{ base,
  hover, active, foreground? }`. في التطوير، يُصدر اللون الذي تجعل أزراره الأساسية أقل من 4.5:1 تحذيرًا
  مرة واحدة. يظل نمط كائن التجاوز (`style={{ '--ddga-color-primary': '...' }}`) يعمل، وتفوز `style` على
  `theme`.
  ربط Laravel · خاصية Blade

- `as` · `DgaRootElement` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `className` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

- `style` · `react.CSSProperties` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

- `children *` · `react.ReactNode` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · محتوى داخلي أو مخطط

</details>

<a id="digital-stamp"></a>

## ختم رقمي

**عرض البيانات** · `DgaDigitalStamp` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

مكون DigitalStamp للمواقع الحكومية السعودية في React: شريط العلم والعبارة، ولوحة شرح نطاق .gov.sa، ورقم تسجيل الهيئة، بالعربية والإنجليزية.

### إمكانية الوصول والسلوك

يعرض زر الشرح `aria-expanded` و`aria-controls`، مما يتيح للتقنيات المساعدة إعلان حالة اللوحة. العلم والعلامات زخرفية، بينما العبارة نص.

يعرض المكون نص SDGA الإنجليزي افتراضياً. مرر العبارة العربية ونصوص اللوحة عبر الخصائص كما في المثال العربي. ويتبع الشريط نفسه اتجاه الصفحة.

[أمثلة PHP وBlade](examples.ar.md#digital-stamp) · [القالب](../resources/views/components/digital-stamp.blade.php) · [الصنف](../src/Components/DgaDigitalStamp.php)

**مدخلات Blade المعلنة** · `extension`, `statement`, `triggerLabel`, `domainTitle`, `domainDescription`, `securityTitle`, `securityDescription`, `registrationLabel`, `registrationNumber`, `registrationHref`, `logo`, `open`, `defaultOpen`

<details>
<summary>تفاصيل المصدر وخصائص API (14)</summary>

- الاعتماديات
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `react`
- قواعد الوسائط
  - `(forced-colors:active)`
- الحركة
  - `transform .15s`
- رموز التصميم
  - `--ddga-color-background`
  - `--ddga-color-muted`
  - `--ddga-font-size-base`
  - `--ddga-font-size-lg`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-medium`
  - `--ddga-font-weight-regular`
  - `--ddga-font-weight-semibold`
  - `--ddga-gray-300`
  - `--ddga-gray-700`
  - `--ddga-radius-full`
  - `--ddga-radius-md`
  - `--ddga-radius-sm`
  - `--ddga-sa-700`
  - `--ddga-shadow-xs`
  - `--ddga-space-1`
  - `--ddga-space-1-5`
  - `--ddga-space-10`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-space-6`
  - `--ddga-space-8`
  - `--ddga-success-700`
  - `--ddga-text-brand`
  - `--ddga-text-primary`

#### DigitalStamp

- `extension` · `DigitalStampExtension` · الافتراضي `'gov.sa'`
  امتداد النطاق — يختار نص التحقق الافتراضي + النطاق المميز.
  ربط Laravel · خاصية Blade

- `statement` · `react.ReactNode` · الافتراضي `'A government website registered with the Digital Government Authority.'`
  العبارة الظاهرة بجانب العلم.
  ربط Laravel · خاصية Blade

- `triggerLabel` · `react.ReactNode` · الافتراضي `'How you know?'`
  تسمية مشغل الإفصاح.
  ربط Laravel · خاصية Blade

- `domainTitle` · `react.ReactNode` · الافتراضي غير محدد
  عنوان عمود التحقق من النطاق. القيمة الافتراضية هي نص SDGA الخاص بـ`extension` (النطاق داخل `<strong>`).
  ربط Laravel · خاصية Blade

- `domainDescription` · `react.ReactNode` · الافتراضي غير محدد
  محتوى عمود التحقق من النطاق.
  ربط Laravel · خاصية Blade

- `securityTitle` · `react.ReactNode` · الافتراضي غير محدد
  عنوان عمود الأمان/HTTPS. القيمة الافتراضية هي نص SDGA (`HTTPS` داخل `<strong>`).
  ربط Laravel · خاصية Blade

- `securityDescription` · `react.ReactNode` · الافتراضي غير محدد
  محتوى عمود الأمان/HTTPS.
  ربط Laravel · خاصية Blade

- `registrationLabel` · `react.ReactNode` · الافتراضي `'Registered on Digital Government Authority:'`
  تسمية المقدمة في لوحة التسجيل.
  ربط Laravel · خاصية Blade

- `registrationNumber` · `react.ReactNode` · الافتراضي غير محدد
  رقم تسجيل DGA المعروض (والمرتبط) في اللوحة. تُحذف اللوحة عندما تكون هذه القيمة فارغة.
  ربط Laravel · خاصية Blade

- `registrationHref` · `string` · الافتراضي غير محدد
  href لرابط رقم التسجيل. يعود إلى نص عادي عند حذفه.
  ربط Laravel · خاصية Blade

- `logo` · `react.ReactNode` · الافتراضي غير محدد
  عقدة شعار DGA الرسمي المعروضة في لوحة التسجيل (أصل يزوّده المستهلك؛ وهي علامة تجارية).
  ربط Laravel · خاصية Blade

- `open` · `boolean` · الافتراضي غير محدد
  حالة الفتح المتحكَّم بها للوحة الإفصاح.
  ربط Laravel · خاصية Blade

- `defaultOpen` · `boolean` · الافتراضي `false`
  حالة الفتح الأولية غير المتحكَّم بها.
  ربط Laravel · خاصية Blade

- `onOpenChange` · `(open: boolean) => void` · الافتراضي غير محدد
  يُستدعى مع حالة الفتح التالية عندما يبدّل المستخدم اللوحة.
  ربط Laravel · حدث DOM `dga-open-change`

</details>

<a id="divider"></a>

## فاصل

**عرض البيانات** · `DgaDivider` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

فاصل في React للفصل الأفقي أو العمودي، مع تسمية مضمنة اختيارية، درجات، ووضع زخرفي. يستخدم الدور separator.

### إمكانية الوصول والسلوك

يعرض Divider الدور `role="separator"` مع `aria-orientation` لتعرف التقنيات المساعدة اتجاهه. مرر `decorative` للفواصل البصرية فقط، ليعرض الفاصل `role="none"` ويبقى خارج شجرة الوصول.

يقرأ الفاصل ذو التسمية تسميته نصاً.

[أمثلة PHP وBlade](examples.ar.md#divider) · [القالب](../resources/views/components/divider.blade.php) · [الصنف](../src/Components/DgaDivider.php)

**مدخلات Blade المعلنة** · `orientation`, `variant`, `tone`, `labelPosition`, `decorative`, `label`

<details>
<summary>تفاصيل المصدر وخصائص API (6)</summary>

- الاعتماديات
  - `../../utils/cn`
  - `class-variance-authority`
- قواعد الوسائط
  - `(forced-colors:active)`
- الحركة
  - `لا توجد`
- رموز التصميم
  - `--ddga-alpha-white-30`
  - `--ddga-color-input`
  - `--ddga-color-primary`
  - `--ddga-divider-color`
  - `--ddga-font-size-sm`
  - `--ddga-space-3`
  - `--ddga-space-6`
  - `--ddga-text-secondary`

#### Divider

- `orientation` · `"vertical" | "horizontal"` · الافتراضي `'horizontal'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `variant` · `"solid" | "dashed"` · الافتراضي `'solid'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `tone` · `"primary" | "neutral" | "white" | "alpha-white"` · الافتراضي `'neutral'`
  محور لون SDGA. القيمة `neutral` (gray-300، افتراضية) · `primary` (أخضر SA) · `alpha-white` (أبيض بنسبة
  30٪) · `white`. الألوان البيضاء ثابتة للاستخدام على الأسطح الملوّنة أو الداكنة. يمكن تجاوزها لكل نسخة
  عبر `--ddga-divider-color`.
  ربط Laravel · خاصية Blade

- `children` · `react.ReactNode` · الافتراضي غير محدد
  تسمية اختيارية تُعرض داخل فاصل أفقي. تُتجاهل عند `orientation="vertical"`. عند ضبطها، يُرسم الفاصل كعنصر
  مرن من ثلاثة أجزاء (خط - تسمية - خط) بدل شريط واحد.
  ربط Laravel · محتوى داخلي أو مخطط

- `labelPosition` · `"center" | "start" | "end"` · الافتراضي `'center'`
  موضع التسمية على الفاصل. القيمة الافتراضية `center`. تُتجاهل عند عدم وجود تسمية. القيمتان `start` و`end`
  منطقيتان وتراعيان اتجاه LTR أو RTL.
  ربط Laravel · خاصية Blade

- `decorative` · `boolean` · الافتراضي `false`
  عند ضبط القيمة `true`، يُعامل الفاصل كعنصر زخرفي فقط ويُزال من شجرة إمكانية الوصول (`role="none"`).
  القيمة الافتراضية `false`.
  ربط Laravel · خاصية Blade

</details>

<a id="drawer"></a>

## لوح جانبي

**النوافذ المنبثقة** · `DgaDrawer` · الصنف الأساسي `DgaModal` · واجهة مخصّصة

لوح في React ينزلق من بداية السطر أو نهايته أو من الأسفل، للإعدادات، لوحات التفاصيل، ونماذج التصفية. يدير التركيز كما يديره Modal، وتراعي جوانبه الاتجاه من اليمين إلى اليسار.

### إمكانية الوصول والسلوك

يعتمد Drawer على أساس الحوار نفسه الذي يعتمد عليه Modal: يبقى التركيز محصوراً داخله، ويغلقه Escape، ثم يعود التركيز إلى المشغل. تمنح أجزاء العنوان والوصف اللوح اسمه المتاح.

لزر الإغلاق اسم متاح. ويتبع اللوح اتجاه الصفحة، مما يجعله ينزلق من الحافة المتوقعة.

[أمثلة PHP وBlade](examples.ar.md#drawer) · [القالب](../resources/views/components/drawer.blade.php) · [الصنف](../src/Components/DgaDrawer.php)

**مدخلات Blade المعلنة** · `id`, `trigger`, `title`, `description`, `footer`, `icon`, `showCloseButton`, `closeLabel`, `open`, `defaultOpen`, `dismissible`, `modal`, `size`, `side`, `disabled`

<details>
<summary>تفاصيل المصدر وخصائص API (22)</summary>

- الاعتماديات
  - `../../internal/default-labels`
  - `../../internal/icons`
  - `../../internal/nested-layer`
  - `../../providers/DgaContext`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `none`
- رموز التصميم
  - `--ddga-color-border`
  - `--ddga-color-card`
  - `--ddga-color-card-foreground`
  - `--ddga-color-foreground`
  - `--ddga-color-muted`
  - `--ddga-color-ring`
  - `--ddga-font-size-lg`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-semibold`
  - `--ddga-radius-md`
  - `--ddga-shadow-lg`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-text-secondary`
  - `--ddga-z-modal`
  - `--ddga-z-overlay`

#### Drawer

- `children` · `ReactNode` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · محتوى داخلي أو مخطط

- `open` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `defaultOpen` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `onOpenChange` · `(open: boolean) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · حدث DOM `dga-open-change`

- `modal` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · [سلوك النافذة](overlays.ar.md) · `modal()`

#### DrawerBody

سمات العنصر والمحتوى الداخلي.

#### DrawerClose

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### DrawerContent

- `side` · `"start" | "end" | "top" | "bottom"` · الافتراضي `'end'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `size` · `"sm" | "md" | "lg" | "full"` · الافتراضي `'md'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `showCloseButton` · `boolean` · الافتراضي `true`
  إظهار زر الإغلاق X في الزاوية. القيمة الافتراضية `true`.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `closeLabel` · `string` · الافتراضي غير محدد
  تسمية aria مترجمة لزر الإغلاق. القيمة الافتراضية `"Close"`، أو `"إغلاق"` عندما تكون لغة DgaProvider
  عربية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `forceMount` · `true` · الافتراضي غير محدد
  يُستخدم لفرض الإبقاء على التركيب عند الحاجة إلى تحكم أكبر. يفيد عند التحكم في الحركة باستخدام مكتبات
  الحركة في React.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onOpenAutoFocus` · `(event: Event) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند ضبط التركيز تلقائيًا أثناء الفتح. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onCloseAutoFocus` · `(event: Event) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند ضبط التركيز تلقائيًا أثناء الإغلاق. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `deferPointerDownOutside` · `boolean` · الافتراضي غير محدد
  عند ضبط القيمة `true`، ينتظر حدث `'pointerdown'` خارج العنصر ذي الطبقات حدث النقر قبل الإرسال، مما يتيح
  لكود خارجي إيقاف انتشار الأحداث اللاحقة وإلغاء الإغلاق.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onEscapeKeyDown` · `(event: KeyboardEvent) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند ضغط مفتاح Escape. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onPointerDownOutside` · `(event: PointerDownOutsideEvent) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند وقوع حدث `pointerdown` خارج `DismissableLayer`. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onFocusOutside` · `(event: FocusOutsideEvent) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند انتقال التركيز خارج `DismissableLayer`. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onInteractOutside` · `(event: PointerDownOutsideEvent | FocusOutsideEvent) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند وقوع تفاعل خارج `DismissableLayer`. يحدث ذلك تحديدًا عند وقوع `pointerdown` خارجها
  أو انتقال التركيز خارجها. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### DrawerDescription

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### DrawerFooter

سمات العنصر والمحتوى الداخلي.

#### DrawerHeader

سمات العنصر والمحتوى الداخلي.

#### DrawerTitle

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### DrawerTrigger

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

</details>

<a id="dropdown"></a>

## قائمة منسدلة

**حقول النماذج** · `DgaDropdown` · الصنف الأساسي `Select` · امتداد لصنف أصلي

حقل قائمة منسدلة في React باختيار مفرد ومتعدد، بحث داخل اللوحة، خيارات مجمعة، وربط كامل للحقل. مبني على cmdk للتصفية السريعة بالعربية والإنجليزية.

### إمكانية الوصول والسلوك

يعرض المشغل `aria-haspopup`، وتستخدم تسمية الحقل، النص المساعد، ورسالة الخطأ الربط نفسه المستخدم في TextInput. داخل اللوحة، يتبع حقل البحث وقائمة الخيارات نمط combobox من cmdk، ويدعمان هذه المفاتيح: الأسهم للتنقل بين الخيارات، Enter لتبديل الخيار المظلل، وEscape للإغلاق.

تعلن التقنيات المساعدة القيم المختارة. وفي وضع الاختيار المتعدد، يبقى كل اختيار ظاهراً في المشغل.

[أمثلة PHP وBlade](examples.ar.md#dropdown) · [القالب](../resources/views/components/dropdown.blade.php) · [الصنف](../src/Components/DgaDropdown.php)

**مدخلات Blade المعلنة** · `id`, `name`, `label`, `helperText`, `helperIcon`, `leadingIcon`, `error`, `errorMessage`, `required`, `disabled`, `readOnly`, `size`, `variant`, `options`, `multiple`, `value`, `defaultValue`, `open`, `defaultOpen`, `emptyOption`, `placeholder`, `searchable`, `emptyMessage`, `searchPlaceholder`, `form`, `autoComplete`, `getLabel`

<details>
<summary>تفاصيل المصدر وخصائص API (44)</summary>

- الاعتماديات
  - `../../field`
  - `../../hooks/useFormReset`
  - `../../internal/icons`
  - `../../providers/DgaContext`
  - `../../utils/cn`
  - `class-variance-authority`
  - `cmdk`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `border-color .15s,box-shadow .15s,background-color .15s`
  - `clip-path .4s ease-out`
  - `.12s cubic-bezier(.16,1,.3,1) ddga-dropdown-in`
  - `80ms ease-in ddga-dropdown-out`
  - `none`
- رموز التصميم
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-error-700`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-regular`
  - `--ddga-font-weight-semibold`
  - `--ddga-gray-100`
  - `--ddga-gray-200`
  - `--ddga-gray-25`
  - `--ddga-gray-300`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-gray-700`
  - `--ddga-gray-950`
  - `--ddga-radius-md`
  - `--ddga-radius-sm`
  - `--ddga-radius-xs`
  - `--ddga-shadow-2xl`
  - `--ddga-shadow-md`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-text-error`
  - `--ddga-text-placeholder`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`
  - `--ddga-text-tertiary`
  - `--ddga-z-popover`

#### Dropdown

- `size` · `"md" | "lg"` · الافتراضي `'lg'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `variant` · `"default" | "filled-lighter" | "filled-darker"` · الافتراضي `'default'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `open` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `defaultOpen` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `onOpenChange` · `(open: boolean) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · حدث DOM `dga-open-change`

- `label` · `react.ReactNode` · الافتراضي غير محدد
  تسمية مرئية فوق المشغل.
  ربط Laravel · خاصية Blade

- `helperText` · `react.ReactNode` · الافتراضي غير محدد
  تلميح يظهر أسفل المُشغّل عندما لا يوجد خطأ.
  ربط Laravel · خاصية Blade

- `helperIcon` · `react.ReactNode` · الافتراضي غير محدد
  أيقونة بحجم 16px قبل `helperText` (أيقونة SDGA «Swap Icon»). القيمة الافتراضية دائرة المعلومات في SDGA.
  ربط Laravel · خاصية Blade

- `leadingIcon` · `react.ReactNode` · الافتراضي غير محدد
  أيقونة زخرفية بحجم 20px قبل القيمة (أيقونة SDGA «Leading icon»).
  ربط Laravel · خاصية Blade

- `errorMessage` · `react.ReactNode` · الافتراضي غير محدد
  رسالة تظهر أسفل المشغل عندما تكون `error` مساوية لـ `true`.
  ربط Laravel · خاصية Blade

- `error` · `boolean` · الافتراضي غير محدد
  تحديد أن الحقل غير صالح، مع ضبط `aria-invalid` وحدّ الخطأ.
  ربط Laravel · خاصية Blade

- `required` · `boolean` · الافتراضي غير محدد
  إضافة النجمة الخاصة بالحقل المطلوب و`aria-required`. عند وجود `name`، تمنع الإرسال الأصلي للنموذج عندما
  تكون القيمة فارغة.
  ربط Laravel · خاصية Blade

- `name` · `string` · الافتراضي غير محدد
  إرسال الاختيار بهذا الاسم في النماذج الأصلية (`FormData`). عند الاختيار المفرد تُرسل القيمة أو `""` عند
  الفراغ. عند `multiple` تُرسل قيمة مستقلة لكل خيار بهذا الاسم نفسه. اقرأها عبر `getAll(name)`، واستخدم
  `name="cities[]"` في PHP وLaravel. لا تُرسل شيئًا عند الفراغ.
  ربط Laravel · خاصية Blade

- `form` · `string` · الافتراضي غير محدد
  ربط الحقول المخفية بعنصر `<form>` عبر معرّفه، مثل السمة الأصلية `form`.
  ربط Laravel · خاصية Blade

- `disabled` · `boolean` · الافتراضي غير محدد
  يعطّل المشغل بالكامل.
  ربط Laravel · خاصية Blade

- `readOnly` · `boolean` · الافتراضي غير محدد
  عرض القيمة مع منع الفتح (للقراءة فقط وفق SDGA).
  ربط Laravel · خاصية Blade

- `placeholder` · `react.ReactNode` · الافتراضي غير محدد
  نص بديل يظهر عند عدم اختيار أي قيمة.
  ربط Laravel · خاصية Blade

- `searchable` · `boolean` · الافتراضي `false`
  عرض حقل التصفية داخل اللوحة (سلوك combobox). يكون متوقفًا افتراضيًا، وهو القائمة المنسدلة البسيطة في
  SDGA. يبقى حقل مخفي قابل للتركيز في كلتا الحالتين ليتوافق مع نموذج لوحة مفاتيح cmdk.
  ربط Laravel · خاصية Blade

- `searchPlaceholder` · `string` · الافتراضي `'Search…'`
  نص بديل لحقل التصفية عند ضبط `searchable`.
  ربط Laravel · خاصية Blade

- `emptyMessage` · `react.ReactNode` · الافتراضي `'No results.'`
  النص الذي يظهر عندما لا تطابق التصفية أي نتيجة.
  ربط Laravel · خاصية Blade

- `getLabel` · `(value: string) => ReactNode` · الافتراضي غير محدد
  تجاوز دالة تحديد تسمية المُشغّل، مثل الخيارات المحمّلة بطريقة غير متزامنة.
  ربط Laravel · خاصية Blade

- `id` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `className` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

- `aria-label` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

- `aria-labelledby` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

- `children *` · `react.ReactNode` · الافتراضي غير محدد
  عنصر `<DropdownItem>`، مع إمكانية إضافة `DropdownGroup` أو `DropdownSeparator`.
  ربط Laravel · محتوى داخلي أو مخطط

- `multiple` · `false` · الافتراضي `false`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `value` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `defaultValue` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `onValueChange` · `(value: string) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · حدث DOM `dga-change`

#### DropdownGroup

- `heading` · `react.ReactNode` · الافتراضي غير محدد
  عنوان اختياري لعرضه لهذه المجموعة.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `children` · `ReactNode` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · محتوى داخلي أو مخطط

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `value` · `string` · الافتراضي غير محدد
  إذا لم يُقدَّم عنوان، فيجب تقديم قيمة فريدة لهذه المجموعة.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `forceMount` · `boolean` · الافتراضي غير محدد
  ما إذا كان ينبغي عرض هذه المجموعة قسرًا بغض النظر عن التصفية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### DropdownItem

- `value *` · `string` · الافتراضي غير محدد
  قيمة ثابتة تُستخدم للتصفية والاختيار.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `keywords` · `string[]` · الافتراضي غير محدد
  مصطلحات بحث إضافية يطابقها cmdk مع حقل التصفية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `disabled` · `boolean` · الافتراضي غير محدد
  ما إذا كان هذا العنصر معطّلًا حاليًا.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onSelect` · `(value: string) => void` · الافتراضي غير محدد
  يُطلق بالتزامن مع `onValueChange` في الجذر.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `children` · `ReactNode` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · محتوى داخلي أو مخطط

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `forceMount` · `boolean` · الافتراضي غير محدد
  ما إذا كان ينبغي عرض هذا العنصر قسرًا بغض النظر عن التصفية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### DropdownSeparator

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `alwaysRender` · `boolean` · الافتراضي غير محدد
  ما إذا كان ينبغي عرض هذا الفاصل دائمًا. مفيد عند تعطيل التصفية التلقائية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

</details>

<a id="dropdown-menu"></a>

## قائمة إجراءات

**النوافذ المنبثقة** · `DgaDropdownMenu` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

قائمة إجراءات منسدلة في React مبنية على Radix، مع عناصر، مربعات اختيار، أزرار اختيار، تسميات، فواصل، قوائم فرعية، وفتحات نهائية. تدعم لوحة المفاتيح والاتجاه من اليمين إلى اليسار بالكامل.

### إمكانية الوصول والسلوك

يوفر Radix نمط القائمة. يفتح المشغل قائمة `role="menu"` تدعم هذه المفاتيح: الأسهم للتنقل بين العناصر، الكتابة للقفز إلى العنصر المطابق، Enter للتفعيل، وEscape للإغلاق وإعادة التركيز. تعرض عناصر مربعات الاختيار وأزرار الاختيار `aria-checked`.

تفتح القوائم الفرعية بمفتاح السهم الذي يشير إلى اتجاه القراءة، مما يجعلها تعمل في الاتجاه من اليمين إلى اليسار.

[أمثلة PHP وBlade](examples.ar.md#dropdown-menu) · [القالب](../resources/views/components/dropdown-menu.blade.php) · [الصنف](../src/Components/DgaDropdownMenu.php)

**مدخلات Blade المعلنة** · `items`, `trigger`, `label`, `disabled`, `open`, `defaultOpen`, `modal`, `loop`, `align`, `side`, `sideOffset`

<details>
<summary>تفاصيل المصدر وخصائص API (77)</summary>

- الاعتماديات
  - `../../internal/icons`
  - `../../providers/DgaContext`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(forced-colors:active)`
  - `(prefers-reduced-motion:reduce)`
- الحركة
  - `.12s cubic-bezier(.16,1,.3,1) ddga-dropdown-menu-in`
  - `80ms ease-in ddga-dropdown-menu-out`
  - `none`
- رموز التصميم
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-error-200`
  - `--ddga-error-50`
  - `--ddga-font-size-base`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-bold`
  - `--ddga-font-weight-regular`
  - `--ddga-gray-100`
  - `--ddga-gray-200`
  - `--ddga-gray-400`
  - `--ddga-gray-800`
  - `--ddga-radius-md`
  - `--ddga-radius-sm`
  - `--ddga-sa-400`
  - `--ddga-sa-50`
  - `--ddga-shadow-2xl`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-text-brand`
  - `--ddga-text-error`
  - `--ddga-text-primary`
  - `--ddga-z-popover`

#### DropdownMenu

- `children` · `ReactNode` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · محتوى داخلي أو مخطط

- `dir` · `Direction` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

- `open` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `defaultOpen` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `onOpenChange` · `(open: boolean) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · حدث DOM `dga-open-change`

- `modal` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · [سلوك النافذة](overlays.ar.md) · `modal()`

#### DropdownMenuCheckboxItem

- `onSelect` · `(event: Event) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `disabled` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `textValue` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `checked` · `CheckedState` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onCheckedChange` · `(checked: boolean) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### DropdownMenuContent

- `forceMount` · `true` · الافتراضي غير محدد
  يُستخدم لفرض الإبقاء على التركيب عند الحاجة إلى تحكم أكبر. يفيد عند التحكم في الحركة باستخدام مكتبات
  الحركة في React.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onCloseAutoFocus` · `(event: Event) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند ضبط التركيز تلقائيًا أثناء الإغلاق. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `loop` · `boolean` · الافتراضي `false`
  تحديد ما إذا كان يجب أن تعود الملاحة بلوحة المفاتيح إلى البداية بعد الوصول إلى النهاية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onEscapeKeyDown` · `(event: KeyboardEvent) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onPointerDownOutside` · `(event: PointerDownOutsideEvent) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onFocusOutside` · `(event: FocusOutsideEvent) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onInteractOutside` · `(event: PointerDownOutsideEvent | FocusOutsideEvent) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `side` · `"top" | "right" | "bottom" | "left"` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `sideOffset` · `number` · الافتراضي `6`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `align` · `"center" | "start" | "end"` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `alignOffset` · `number` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `arrowPadding` · `number` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `avoidCollisions` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `collisionBoundary` · `Element | Element[]` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `collisionPadding` · `number | Partial<Record<"top" | "right" | "bottom" | "left", number>>` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `collisionStrategy` · `CollisionStrategy` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `sticky` · `Sticky` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `hideWhenDetached` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `updatePositionStrategy` · `UpdatePositionStrategy` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### DropdownMenuGroup

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### DropdownMenuItem

- `destructive` · `boolean` · الافتراضي غير محدد
  تنسيق العنصر كإجراء هدّام (نص أحمر وتمرير أحمر). امتداد خاص بالحزمة وليس جزءًا من قائمة SDGA.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `startIcon` · `react.ReactNode` · الافتراضي غير محدد
  أيقونة تُرسم قبل التسمية، بحجم SDGA البالغ 24px.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `trailing` · `react.ReactNode` · الافتراضي غير محدد
  عنصر لاحق (SDGA «trail»)، مثل عدّاد أو أيقونة أو `<Tag>` أو `<Switch>` أو `<Button>`. يجب أن يستدعي
  المحتوى التفاعلي اللاحق `stopPropagation()` عند نقره، أو يضبط `onSelect={(e) => e.preventDefault()}`
  لهذا العنصر، وإلا سينتشر النقر إلى الصف ويغلق القائمة.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `asChild` · `boolean` · الافتراضي غير محدد
  رسم العنصر الابن الوحيد (وهو `<Link>` للموجّه) باعتباره العنصر، مع وضع `startIcon` و`trailing` بداخله.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `onSelect` · `(event: Event) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `disabled` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `textValue` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### DropdownMenuLabel

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### DropdownMenuRadioGroup

- `value` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onValueChange` · `(value: string) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### DropdownMenuRadioItem

- `onSelect` · `(event: Event) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `disabled` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `textValue` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `value *` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### DropdownMenuSeparator

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### DropdownMenuSub

- `children` · `ReactNode` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · محتوى داخلي أو مخطط

- `open` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `defaultOpen` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onOpenChange` · `(open: boolean) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### DropdownMenuSubContent

- `loop` · `boolean` · الافتراضي `false`
  تحديد ما إذا كان يجب أن تعود الملاحة بلوحة المفاتيح إلى البداية بعد الوصول إلى النهاية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onEscapeKeyDown` · `(event: KeyboardEvent) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onPointerDownOutside` · `(event: PointerDownOutsideEvent) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onFocusOutside` · `(event: FocusOutsideEvent) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onInteractOutside` · `(event: PointerDownOutsideEvent | FocusOutsideEvent) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `forceMount` · `true` · الافتراضي غير محدد
  يُستخدم لفرض الإبقاء على التركيب عند الحاجة إلى تحكم أكبر. يفيد عند التحكم في الحركة باستخدام مكتبات
  الحركة في React.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `align` · `AlignSubContent` · الافتراضي غير محدد
  التحكم في الاتجاه الذي يظهر منه المحتوى الفرعي انطلاقًا من عنصر القائمة المرتبط به. القيمة الافتراضية:
  start.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `sideOffset` · `number` · الافتراضي `6`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `alignOffset` · `number` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `arrowPadding` · `number` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `avoidCollisions` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `collisionBoundary` · `Element | Element[]` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `collisionPadding` · `number | Partial<Record<"top" | "right" | "bottom" | "left", number>>` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `collisionStrategy` · `CollisionStrategy` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `sticky` · `Sticky` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `hideWhenDetached` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `updatePositionStrategy` · `UpdatePositionStrategy` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### DropdownMenuSubTrigger

- `startIcon` · `react.ReactNode` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `disabled` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `textValue` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### DropdownMenuTrigger

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

</details>

<a id="empty-state"></a>

## حالة فارغة

**التنبيهات وحالات الانتظار** · `DgaEmptyState` · الصنف الأساسي `EmptyState` · امتداد لصنف أصلي

مكون حالة فارغة في React لشاشات بلا بيانات أو بلا نتائج ولشاشات الخطأ، مع وسائط، عنوان، وصف، وإجراءات، أو أجزاء قابلة للتركيب. جاهز للاتجاه العربي.

### إمكانية الوصول والسلوك

العنوان عنصر عنوان حقيقي والوصف نص، مما يتيح للتقنيات المساعدة إعلان الحالة بالترتيب. الوسائط زخرفية ومخفية عن التقنيات المساعدة.

الإجراءات أزرار أو روابط حقيقية، مما يتيح لمستخدم لوحة المفاتيح متابعة العمل دون مغادرة الصفحة.

[أمثلة PHP وBlade](examples.ar.md#empty-state) · [القالب](../resources/views/components/empty-state.blade.php) · [الصنف](../src/Components/DgaEmptyState.php)

**مدخلات Blade المعلنة** · `variant`, `size`, `icon`, `title`, `description`, `action`, `secondaryAction`

<details>
<summary>تفاصيل المصدر وخصائص API (11)</summary>

- الاعتماديات
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(forced-colors:active)`
- الحركة
  - `لا توجد`
- رموز التصميم
  - `--ddga-empty-state-icon-size`
  - `--ddga-empty-state-media-size`
  - `--ddga-empty-state-tint-bg`
  - `--ddga-empty-state-tint-fg`
  - `--ddga-error-200`
  - `--ddga-error-50`
  - `--ddga-error-600`
  - `--ddga-font-size-base`
  - `--ddga-font-size-lg`
  - `--ddga-font-size-sm`
  - `--ddga-font-size-xl`
  - `--ddga-font-weight-semibold`
  - `--ddga-gray-100`
  - `--ddga-gray-300`
  - `--ddga-gray-600`
  - `--ddga-radius-full`
  - `--ddga-space-12`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-space-5`
  - `--ddga-space-6`
  - `--ddga-space-8`
  - `--ddga-success-200`
  - `--ddga-success-50`
  - `--ddga-success-600`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`

#### EmptyState

- `variant` · `"search" | "default" | "error" | "success"` · الافتراضي `'default'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `size` · `"sm" | "md" | "lg"` · الافتراضي `'md'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `icon` · `react.ReactNode` · الافتراضي غير محدد
  وسائط بادئة، مثل أيقونة أو رسم توضيحي. مرّر `false` لإخفاء الوسائط. تظهر أيقونة مناسبة للمتغير
  افتراضيًا. تُتجاهل عند ضبط `children`.
  ربط Laravel · خاصية Blade

- `title` · `react.ReactNode` · الافتراضي غير محدد
  العنوان. يُتجاهل عند ضبط `children`.
  ربط Laravel · خاصية Blade

- `description` · `react.ReactNode` · الافتراضي غير محدد
  وصف مساعد أسفل العنوان. يُتجاهل عند ضبط `children`.
  ربط Laravel · خاصية Blade

- `action` · `react.ReactNode` · الافتراضي غير محدد
  الإجراء الأساسي، مثل `<Button>`. يُتجاهل عند ضبط `children`.
  ربط Laravel · خاصية Blade

- `secondaryAction` · `react.ReactNode` · الافتراضي غير محدد
  إجراء ثانوي بجانب الإجراء الأساسي. يُتجاهل عند ضبط `children`.
  ربط Laravel · خاصية Blade

- `asChild` · `boolean` · الافتراضي غير محدد
  رسم عنصر المستهلك نفسه كجذر (باستخدام Radix `Slot`) بدل `<div>`، حتى يمكن تركيب سطح الحالة الفارغة مع
  حاوية مخصّصة. كما في الأجزاء القابلة للتركيب الأخرى، يجب توفير عنصر ابن واحد.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### EmptyStateActions

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### EmptyStateDescription

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### EmptyStateMedia

سمات العنصر والمحتوى الداخلي.

#### EmptyStateTitle

- `asChild` · `boolean` · الافتراضي غير محدد
  تجاوز عنصر العنوان، مثل رسم `<h2>` في حالات الصفحة الكاملة.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

</details>

<a id="field"></a>

## مجموعة الحقل

**حقول النماذج** · `DgaField` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

يربط التسمية والتعليمات ورسالة الخطأ بالحقل.

### إمكانية الوصول والسلوك

يربط الحقل التسمية والنص المساعد ورسالة الخطأ بعنصر الإدخال، ويعلن الحالة المطلوبة والأخطاء للتقنيات المساعدة. استخدم عنصر إدخال أصليًا داخل المحتوى الداخلي.

[أمثلة PHP وBlade](examples.ar.md#field) · [القالب](../resources/views/components/field.blade.php) · [الصنف](../src/Components/DgaField.php)

**مدخلات Blade المعلنة** · `id`, `name`, `label`, `helperText`, `helperIcon`, `error`, `errorMessage`, `required`

<details>
<summary>تفاصيل المصدر وخصائص API (11)</summary>

- الاعتماديات
  - `../internal/icons`
  - `../utils/cn`
  - `./FieldMessage`
  - `./use-field-a11y`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `موروثة`
- الحركة
  - `لا توجد`
- رموز التصميم
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-regular`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-text-error`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`

#### Field

- `id` · `string` · الافتراضي غير محدد
  معرّف عنصر التحكّم (ابن `FieldControl`). يُنشأ معرّف تلقائي عند عدم توفيره.
  ربط Laravel · خاصية Blade

- `required` · `boolean` · الافتراضي غير محدد
  ضبط `required` على عنصر التحكّم وإظهار `*` في `FieldLabel`.
  ربط Laravel · خاصية Blade

- `error` · `boolean` · الافتراضي غير محدد
  وضع علامة على عنصر التحكّم بأنه غير صالح دون رسالة خطأ. تكفي `FieldError` غير الفارغة لهذا الغرض.
  ربط Laravel · خاصية Blade

#### FieldControl

- `children *` · `react.ReactElement<unknown, string | react.JSXElementConstructor<any>>` · الافتراضي غير محدد
  عنصر واحد (`<input type="file">` أو `<select>`) يتلقى المعرّف وربط ARIA.
  ربط Laravel · محتوى داخلي أو مخطط

#### FieldError

- `children` · `react.ReactNode` · الافتراضي غير محدد
  الرسالة. تؤدي القيمة الفارغة (`undefined` أو `null` أو `''`) إلى عدم الرسم وترك عنصر التحكّم صالحًا.
  ربط Laravel · محتوى داخلي أو مخطط

#### FieldHelper

- `children` · `react.ReactNode` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · محتوى داخلي أو مخطط

- `icon` · `react.ReactNode` · الافتراضي غير محدد
  أيقونة بادئة بحجم 16px. القيمة الافتراضية هي رمز المعلومات في SDGA.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### FieldLabel

سمات العنصر والمحتوى الداخلي.

#### FieldMessage

- `id` · `string` · الافتراضي غير محدد
  هدف `aria-describedby` لعنصر التحكّم. احذفه عند استخدام رسالة على مستوى النموذج بلا عنصر تحكّم مرتبط.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `variant *` · `"error" | "helper"` · الافتراضي غير محدد
  `error` يُعلن الرسالة بأدب، بينما `helper` ثابت.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `icon` · `react.ReactNode` · الافتراضي غير محدد
  أيقونة تغذية راجعة بادئة اختيارية بحجم 16px، وهي أيقونة المساعدة أو الخطأ في SDGA.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `children` · `react.ReactNode` · الافتراضي غير محدد
  الرسالة. تؤدي القيمة الفارغة (`undefined` أو `null` أو `''`) إلى عدم الرسم.
  ربط Laravel · محتوى داخلي أو مخطط

</details>

<a id="file-upload"></a>

## رفع الملفات

**حقول النماذج** · `DgaFileUpload` · الصنف الأساسي `FileUpload` · امتداد لصنف أصلي

مكون رفع ملفات في React بالسحب والإفلات، مع التحقق من النوع والحجم، حالة وتقدم لكل ملف، ونمط زر مضغوط. يعمل خاضعاً للتحكم أو دونه، وجاهز للاتجاه العربي.

### إمكانية الوصول والسلوك

تعمل منطقة الإفلات زراً أيضاً، مما يتيح لمستخدم لوحة المفاتيح فتح منتقي الملفات بمفتاح Enter أو Space. تعلن التقنيات المساعدة الملفات المرفوضة عبر قائمة `role="alert"` تذكر سبب رفض كل ملف.

يعرض كل صف ملف حالته وزر إزالة له تسمية. ويربط المكون تسمية الحقل، النص المساعد، ورسالة الخطأ كما يربطها TextInput.

[أمثلة PHP وBlade](examples.ar.md#file-upload) · [القالب](../resources/views/components/file-upload.blade.php) · [الصنف](../src/Components/DgaFileUpload.php)

**مدخلات Blade المعلنة** · `id`, `name`, `variant`, `files`, `accept`, `maxSize`, `maxFiles`, `multiple`, `disabled`, `required`, `label`, `title`, `description`, `buttonLabel`, `error`, `errorMessage`, `removeLabel`

<details>
<summary>تفاصيل المصدر وخصائص API (22)</summary>

- الاعتماديات
  - `../../field`
  - `../../hooks/useFormReset`
  - `../../internal/icons`
  - `../../utils/cn`
  - `../Button`
  - `../Spinner`
  - `react`
- قواعد الوسائط
  - `(forced-colors:active)`
- الحركة
  - `background-color .15s,color .15s`
  - `color .15s`
- رموز التصميم
  - `--ddga-color-error`
  - `--ddga-color-error-foreground`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-color-ring`
  - `--ddga-color-secondary-hover`
  - `--ddga-color-success`
  - `--ddga-color-success-foreground`
  - `--ddga-error-700`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-medium`
  - `--ddga-font-weight-regular`
  - `--ddga-gray-200`
  - `--ddga-gray-400`
  - `--ddga-radius-full`
  - `--ddga-radius-sm`
  - `--ddga-space-2`
  - `--ddga-space-4`
  - `--ddga-space-6`
  - `--ddga-success-25`
  - `--ddga-success-700`
  - `--ddga-text-error`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`

#### FileUpload

- `variant` · `"button" | "dropzone"` · الافتراضي `'dropzone'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `files` · `UploadFile[]` · الافتراضي غير محدد
  قائمة ملفات مُتحكَّم بها للرسم. التطبيق المستهلك هو مصدر الحقيقة. عند وجود `name`، يعكس الحقل الأصلي هذه
  القائمة، فتُرسل الملفات عبر `FormData` بصيغة multipart، ويمر شرط `required` بمجرد ألا تكون القائمة
  فارغة. لا يمسح `form.reset()` القائمة، لذا امسح `files` في معالج إعادة الضبط الخاص بك. احذف هذه الخاصية
  للحقل غير المتحكَّم به، حيث يحتفظ المكوّن بالملفات المحددة ويعرض زر إزالة لكل ملف، ويمسح `form.reset()`
  الملفات.
  ربط Laravel · خاصية Blade

- `onFilesAdded` · `(accepted: File[]) => void` · الافتراضي غير محدد
  يُستدعى بالملفات التي اجتازت التحقق. عندما تكون `files` مُتحكَّمًا بها، غلّف كل ملف في {@link
  UploadFile} (مع تعيين `id`) وابدأ الرفع.
  ربط Laravel · حدث DOM `dga-files-added`

- `onFilesRejected` · `(rejections: FileRejection[]) => void` · الافتراضي غير محدد
  يُستدعى بالملفات التي فشلت في التحقق. لا تدخل هذه الملفات أبدًا إلى `files`.
  ربط Laravel · حدث DOM `dga-files-rejected`

- `onRemove` · `(id: string) => void` · الافتراضي غير محدد
  معالج إزالة لكل صف. احذفه لإخفاء زر الإزالة، مع أن الحقول غير المتحكَّم بها تعرضه دائمًا.
  ربط Laravel · حدث DOM `dga-file-remove`

- `accept` · `string` · الافتراضي غير محدد
  سلسلة `accept` الأصلية، مثل `'image/*,.pdf'`. تُستخدم أيضًا في التحقق.
  ربط Laravel · خاصية Blade

- `maxSize` · `number` · الافتراضي غير محدد
  الحجم الأقصى لكل ملف، بالبايت.
  ربط Laravel · خاصية Blade

- `maxFiles` · `number` · الافتراضي غير محدد
  العدد الأقصى الإجمالي للملفات (الحالية والواردة). عند `multiple` تساوي `false` تُجبر القيمة على 1.
  ربط Laravel · خاصية Blade

- `multiple` · `boolean` · الافتراضي `true`
  السماح باختيار أو إسقاط أكثر من ملف. القيمة الافتراضية `true`.
  ربط Laravel · خاصية Blade

- `disabled` · `boolean` · الافتراضي `false`
  تعطيل منطقة الإسقاط أو الزر ومنتقي الملفات.
  ربط Laravel · خاصية Blade

- `required` · `boolean` · الافتراضي غير محدد
  وضع علامة على أن الحقل مطلوب، مع رسم النجمة وضبط السمة `required` على الحقل.
  ربط Laravel · خاصية Blade

- `label` · `react.ReactNode` · الافتراضي غير محدد
  تسمية الحقل المرئية، المرتبطة بالحقل تلقائيًا.
  ربط Laravel · خاصية Blade

- `title` · `react.ReactNode` · الافتراضي `'Drag and drop files here to upload'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `description` · `react.ReactNode` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `buttonLabel` · `react.ReactNode` · الافتراضي `'Browse Files'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `errorMessage` · `react.ReactNode` · الافتراضي غير محدد
  الرسالة التي تظهر أسفل الحقل عند ضبط `error` على `true`.
  ربط Laravel · خاصية Blade

- `error` · `boolean` · الافتراضي غير محدد
  علّم الحقل على أنه غير صالح: يضبط `aria-invalid` ويطبق تنسيق الخطأ.
  ربط Laravel · خاصية Blade

- `removeLabel` · `string` · الافتراضي `'Remove'`
  تسمية وصول لزر إزالة كل صف. القيمة الافتراضية `'Remove'`.
  ربط Laravel · خاصية Blade

- `id` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `className` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

- `aria-label` · `string` · الافتراضي غير محدد
  تعريف قيمة نصية تسمّي العنصر الحالي.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

- `aria-labelledby` · `string` · الافتراضي غير محدد
  تحديد العنصر أو العناصر التي تسمّي العنصر الحالي.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

</details>

<a id="filtration"></a>

## لوح تصفية

**النوافذ المنبثقة** · `DgaFiltration` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

لوحة مرشحات متعددة الأوجه في React، منبثقة أو مضمنة، مع أقسام، مرشحات بمربعات اختيار، عداد نتائج، وزري التطبيق والمسح. تبقى الحالة في كودك.

### إمكانية الوصول والسلوك

يحمل كل قسم `role="group"` ويأخذ اسمه من عنوانه. ويعرض مشغل اللوحة المنبثقة `aria-expanded` و`aria-controls`. المرشحات داخل اللوحة مربعات اختيار وحقول حقيقية لها تسميات.

زرا التطبيق والمسح زران حقيقيان. ويظهر عداد النتائج نصاً، مما يتيح لقارئ الشاشة قراءة عدد النتائج المطابقة المتبقية.

[أمثلة PHP وBlade](examples.ar.md#filtration) · [القالب](../resources/views/components/filtration.blade.php) · [الصنف](../src/Components/DgaFiltration.php)

**مدخلات Blade المعلنة** · `items`, `options`, `trigger`, `label`, `name`, `open`, `defaultOpen`, `overlay`, `size`, `value`, `defaultValue`, `searchable`, `searchPlaceholder`, `collapseAfter`, `applyLabel`, `clearLabel`, `closeOnApply`, `multiple`, `disabled`, `side`, `align`, `sideOffset`

<details>
<summary>تفاصيل المصدر وخصائص API (71)</summary>

- الاعتماديات
  - `../../internal/icons`
  - `../../utils/cn`
  - `../Button`
  - `../Checkbox`
  - `../Popover`
  - `../SearchBox`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `transform .15s`
- رموز التصميم
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-foreground`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-color-ring`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-medium`
  - `--ddga-font-weight-regular`
  - `--ddga-font-weight-semibold`
  - `--ddga-radius-sm`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-space-5`
  - `--ddga-text-brand`
  - `--ddga-text-primary`
  - `--ddga-text-tertiary`

#### Filtration

- `overlay` · `boolean` · الافتراضي `true`
  تراكب عائم مرتبط بالمُشغّل (افتراضيًا) أو لوحة مضمّنة داخل الصفحة.
  ربط Laravel · خاصية Blade

- `open` · `boolean` · الافتراضي غير محدد
  حالة فتح مُتحكَّم بها (للتراكب فقط).
  ربط Laravel · خاصية Blade

- `defaultOpen` · `boolean` · الافتراضي غير محدد
  حالة الفتح الأولية غير المتحكَّم بها (للتراكب فقط).
  ربط Laravel · خاصية Blade

- `onOpenChange` · `(open: boolean) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · حدث DOM `dga-open-change`

- `children` · `react.ReactNode` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · محتوى داخلي أو مخطط

#### FiltrationCheckboxFilter

- `options *` · `FiltrationCheckboxOption[]` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `value` · `string[]` · الافتراضي غير محدد
  القيم المحددة المُتحكَّم بها.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `defaultValue` · `string[]` · الافتراضي غير محدد
  القيم المحددة الأولية غير المُتحكَّم بها.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onValueChange` · `(next: string[]) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `searchable` · `boolean` · الافتراضي `false`
  إظهار حقل بحث يصفي الخيارات حسب التسمية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `searchPlaceholder` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `searchLabel` · `string` · الافتراضي `'Search options'`
  تسمية وصول لحقل البحث (لا يملك تسمية مرئية).
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `collapseAfter` · `number` · الافتراضي غير محدد
  طي الخيارات إلى أول N خيارًا خلف مفتاح «إظهار المزيد».
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `showMoreLabel` · `(remaining: number) => ReactNode` · الافتراضي غير محدد
  تحويل عدد العناصر المخفية إلى تسمية زر التوسيع. القيمة الافتراضية `Show {n} more`.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `showLessLabel` · `react.ReactNode` · الافتراضي `'Show less'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `aria-label` · `string` · الافتراضي غير محدد
  تعريف قيمة نصية تسمّي العنصر الحالي.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `aria-labelledby` · `string` · الافتراضي غير محدد
  تحديد العنصر أو العناصر التي تسمّي العنصر الحالي.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `className` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### FiltrationFooter

- `applyLabel` · `react.ReactNode` · الافتراضي `'Apply Filters'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `clearLabel` · `react.ReactNode` · الافتراضي `'Clear Filter'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `appliedCount` · `number` · الافتراضي غير محدد
  إضافة هذه القيمة إلى تسمية التطبيق بصيغة `(n)`.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onApply` · `() => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onClear` · `() => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `closeOnApply` · `boolean` · الافتراضي `true`
  إغلاق التراكب عند الضغط على «تطبيق» (للتراكب فقط). القيمة الافتراضية `true`.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### FiltrationOption

- `children *` · `react.ReactNode` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · محتوى داخلي أو مخطط

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `value *` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `checked` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `required` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### FiltrationOptionList

- `name` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `form` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `required` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `disabled` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `dir` · `Direction` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `orientation` · `Orientation` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `loop` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `defaultValue` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `value` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onValueChange` · `(value: string) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### FiltrationPanel

- `deferPointerDownOutside` · `boolean` · الافتراضي غير محدد
  عند ضبط القيمة `true`، ينتظر حدث `'pointerdown'` خارج العنصر ذي الطبقات حدث النقر قبل الإرسال، مما يتيح
  لكود خارجي إيقاف انتشار الأحداث اللاحقة وإلغاء الإغلاق.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onEscapeKeyDown` · `(event: KeyboardEvent) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند ضغط مفتاح Escape. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onPointerDownOutside` · `(event: PointerDownOutsideEvent) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند وقوع حدث `pointerdown` خارج `DismissableLayer`. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onFocusOutside` · `(event: FocusOutsideEvent) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند انتقال التركيز خارج `DismissableLayer`. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onInteractOutside` · `(event: PointerDownOutsideEvent | FocusOutsideEvent) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند وقوع تفاعل خارج `DismissableLayer`. يحدث ذلك تحديدًا عند وقوع `pointerdown` خارجها
  أو انتقال التركيز خارجها. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `forceMount` · `true` · الافتراضي غير محدد
  يُستخدم لفرض الإبقاء على التركيب عند الحاجة إلى تحكم أكبر. يفيد عند التحكم في الحركة باستخدام مكتبات
  الحركة في React.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onOpenAutoFocus` · `(event: Event) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند ضبط التركيز تلقائيًا أثناء الفتح. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onCloseAutoFocus` · `(event: Event) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند ضبط التركيز تلقائيًا أثناء الإغلاق. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `loopFocus` · `boolean` · الافتراضي `true`
  عند ضبط القيمة `true`، يؤدي الانتقال بعلامة التبويب من آخر عنصر إلى تركيز أول عنصر قابل للتركيز، وينقل
  Shift+Tab من أول عنصر إلى آخر عنصر قابل للتركيز. عند `false`، يتبع الانتقال خارج المحتوى موضع المُشغّل
  في ترتيب التبويب: ينتقل Tab من آخر عنصر إلى العنصر التالي القابل للتركيز بعد المُشغّل، وينقل Shift+Tab
  من أول عنصر إلى المُشغّل. ينطبق ذلك على النوافذ المنبثقة غير المشروطة فقط، أما النوافذ المنبثقة المشروطة
  فتُبقي التركيز في حلقة دائمًا.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `side` · `"top" | "right" | "bottom" | "left"` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `sideOffset` · `number` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `align` · `"center" | "start" | "end"` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `alignOffset` · `number` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `arrowPadding` · `number` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `avoidCollisions` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `collisionBoundary` · `Element | Element[]` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `collisionPadding` · `number | Partial<Record<"top" | "right" | "bottom" | "left", number>>` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `collisionStrategy` · `CollisionStrategy` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `sticky` · `Sticky` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `hideWhenDetached` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `updatePositionStrategy` · `UpdatePositionStrategy` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### FiltrationResults

- `aria-label` · `string` · الافتراضي غير محدد
  تسمية مجموعة شرائح التصفية المطبقة لتقنيات المساعدة، مثل «Applied filters».
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### FiltrationSection

- `label *` · `react.ReactNode` · الافتراضي غير محدد
  عنوان القسم (Text sm/Semibold).
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `count` · `number` · الافتراضي غير محدد
  شارة عدد العناصر المحددة، وتُرسم عبر `formatCount`.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `formatCount` · `(count: number) => ReactNode` · الافتراضي غير محدد
  تحويل `count` إلى النص اللاحق. القيمة الافتراضية `(n selections)`. يمكن تجاوزها لدعم الترجمة.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### FiltrationTrigger

- `size` · `"sm" | "md" | "lg" | "icon" | "icon-md" | "icon-sm" | "icon-xs"` · الافتراضي `'lg'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `fullWidth` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onColor` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `loading` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `startIcon` · `react.ReactNode` · الافتراضي غير محدد
  الأيقونة الأمامية. للزر الذي يقتصر على أيقونة، مرّر الرمز كـ `children` مع حجم الأيقونة و`aria-label`.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `endIcon` · `react.ReactNode` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `iconFlip` · `boolean` · الافتراضي غير محدد
  اقلب الأيقونات في موضعي البداية والنهاية أفقيًا في RTL (مثل chevrons والأسهم وغيرها).
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

</details>

<a id="floating-button"></a>

## زر عائم

**الأزرار والإجراءات** · `DgaFloatingButton` · الصنف الأساسي `DgaButton` · امتداد لصنف أصلي

زر إجراء عائم (FAB) في React للإجراء الرئيسي الوحيد في الشاشة: أيقونة فقط أو حبة ممتدة، على سطح عادي أو ملون، مع asChild للروابط. يراعي الاتجاه من اليمين إلى اليسار.

### إمكانية الوصول والسلوك

الأيقونة `icon` زخرفية، لذا يجب أن يحمل الزر العائم ذو الأيقونة فقط `aria-label` يسمي الإجراء. تستخدم الحبة الممتدة نصها الظاهر اسماً متاحاً. يعرض الزر حالة التعطيل عبر `aria-disabled` ليبقى قابلاً للاكتشاف.

ولأن الزر عائم، تأكد من أنه لا يغطي محتوى قابلاً للتركيز، ومن أن تباينه كاف مع السطح الذي خلفه.

[أمثلة PHP وBlade](examples.ar.md#floating-button) · [القالب](../resources/views/components/floating-button.blade.php) · [الصنف](../src/Components/DgaFloatingButton.php)

**مدخلات Blade المعلنة** · `variant`, `size`, `onColor`, `iconFlip`, `icon`, `disabled`, `type`, `label`

<details>
<summary>تفاصيل المصدر وخصائص API (7)</summary>

- الاعتماديات
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `background-color .15s,color .15s`
  - `none`
- رموز التصميم
  - `--ddga-alpha-white-20`
  - `--ddga-alpha-white-30`
  - `--ddga-alpha-white-40`
  - `--ddga-alpha-white-60`
  - `--ddga-alpha-white-70`
  - `--ddga-alpha-white-80`
  - `--ddga-color-primary`
  - `--ddga-color-primary-active`
  - `--ddga-color-primary-foreground`
  - `--ddga-color-primary-hover`
  - `--ddga-color-secondary`
  - `--ddga-color-secondary-hover`
  - `--ddga-font-size-base`
  - `--ddga-font-weight-medium`
  - `--ddga-gray-200`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-gray-600`
  - `--ddga-gray-700`
  - `--ddga-gray-800`
  - `--ddga-gray-950`
  - `--ddga-radius-full`
  - `--ddga-sa-800`
  - `--ddga-space-2`
  - `--ddga-space-4`
  - `--ddga-space-5`
  - `--ddga-text-primary`

#### FloatingButton

- `variant` · `"primary" | "secondary" | "black"` · الافتراضي `'primary'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `size` · `"sm" | "lg"` · الافتراضي `'lg'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `onColor` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `icon *` · `react.ReactNode` · الافتراضي غير محدد
  رمز الإجراء البادئ، ويُرسم بحجم 24px، مثل علامة الجمع لإنشاء عنصر.
  ربط Laravel · خاصية Blade

- `children` · `react.ReactNode` · الافتراضي غير محدد
  تسمية اختيارية. وجودها ينشئ كبسولة ممتدة (أيقونة وتسمية مع فجوة 8)، وحذفها ينشئ زرًا عائمًا دائريًا
  بأيقونة فقط، وعندها يجب توفير `aria-label`.
  ربط Laravel · محتوى داخلي أو مخطط

- `iconFlip` · `boolean` · الافتراضي غير محدد
  قلب الأيقونة أفقيًا في RTL للأيقونات الاتجاهية.
  ربط Laravel · خاصية Blade

- `asChild` · `boolean` · الافتراضي غير محدد
  الرسم كعنصر ابن وحيد بدل `<button>`، لتركبيبه مع روابط الموجّه: `<FloatingButton asChild icon={…}><a
  href="…" /></FloatingButton>`. تُحذف `type` و`disabled` الأصليتان، ويعتمد التعطيل حينها على
  `aria-disabled` و`tabIndex={-1}`. يجب على التطبيق المستهلك حراسة الإجراء أيضًا.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

</details>

<a id="footer"></a>

## التذييل

**هيكل التطبيق** · `DgaFooter` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

مجموعات الروابط والمعلومات القانونية وهوية المنصة.

### إمكانية الوصول والسلوك

يستخدم التذييل معلماً دلالياً وروابط قابلة للتركيز. اجعل تسمية التنقل واضحة، وضع معلومات حقوق النشر خارج قائمة الروابط.

[أمثلة PHP وBlade](examples.ar.md#footer) · [القالب](../resources/views/components/footer.blade.php) · [الصنف](../src/Components/DgaFooter.php)

**مدخلات Blade المعلنة** · `items`, `background`, `caption`, `logos`, `meta`, `legal`, `icons`

<details>
<summary>تفاصيل المصدر وخصائص API (4)</summary>

- الاعتماديات
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(forced-colors:active)`
- الحركة
  - `لا توجد`
- رموز التصميم
  - `--ddga-alpha-white-30`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-medium`
  - `--ddga-font-weight-semibold`
  - `--ddga-footer-legal-gap`
  - `--ddga-footer-logo-opacity`
  - `--ddga-layout-container-max`
  - `--ddga-layout-container-padding`
  - `--ddga-radius-xs`
  - `--ddga-sa-flag`
  - `--ddga-space-10`
  - `--ddga-space-12`
  - `--ddga-space-2`
  - `--ddga-space-4`
  - `--ddga-space-6`
  - `--ddga-space-8`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`

#### Footer

- `background` · `"default" | "dark"` · الافتراضي `'default'`
  لون الخلفية في SDGA هو gray-100 عند اختيار `default` أو الأخضر الداكن عند اختيار `dark`. استخدم نصًا
  أبيض في الوضع الداكن ومرّر `onColor` إلى أزرار الأيقونات.
  ربط Laravel · خاصية Blade

#### FooterCaption

سمات العنصر والمحتوى الداخلي.

#### FooterColumn

سمات العنصر والمحتوى الداخلي.

#### FooterGroup

- `label *` · `react.ReactNode` · الافتراضي غير محدد
  تسمية المجموعة وفق SDGA: خط متوسط بحجم 16px مع فاصل 1px أسفلها.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### FooterIcons

سمات العنصر والمحتوى الداخلي.

#### FooterLegal

سمات العنصر والمحتوى الداخلي.

#### FooterLegalInfo

سمات العنصر والمحتوى الداخلي.

#### FooterLegalLinks

سمات العنصر والمحتوى الداخلي.

#### FooterLink

- `asChild` · `boolean` · الافتراضي غير محدد
  اعرضه كعنصر ابن، مثل موجّه `<Link>`.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `underline` · `boolean` · الافتراضي غير محدد
  ضع خطًا تحت النص دائمًا، كما في الروابط القانونية لدى SDGA مثل خريطة الموقع وRSS وتطبيق الجوال.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### FooterLinks

سمات العنصر والمحتوى الداخلي.

#### FooterLogos

سمات العنصر والمحتوى الداخلي.

#### FooterMeta

سمات العنصر والمحتوى الداخلي.

#### FooterNav

سمات العنصر والمحتوى الداخلي.

</details>

<a id="header"></a>

## الترويسة

**هيكل التطبيق** · `DgaHeader` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

هوية المنصة وروابط التنقل وإجراءات المستخدم.

### إمكانية الوصول والسلوك

يستخدم الرأس معلماً دلالياً واسمًا متاحًا للوصول. حافظ على ترتيب التنقل واربط زر القائمة بحالته المفتوحة.

[أمثلة PHP وBlade](examples.ar.md#header) · [القالب](../resources/views/components/header.blade.php) · [الصنف](../src/Components/DgaHeader.php)

**مدخلات Blade المعلنة** · `items`, `fullWidth`, `brand`, `title`, `actions`, `href`, `label`, `background`

<details>
<summary>تفاصيل المصدر وخصائص API (20)</summary>

- الاعتماديات
  - `../../internal/default-labels`
  - `../../internal/icons`
  - `../../utils/cn`
  - `../Button`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `background-color .15s,color .15s`
  - `transform .15s`
  - `background-color .15s`
  - `none`
- رموز التصميم
  - `--ddga-alpha-white-10`
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-foreground`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-color-muted-foreground`
  - `--ddga-color-primary`
  - `--ddga-color-primary-active`
  - `--ddga-color-primary-foreground`
  - `--ddga-color-primary-hover`
  - `--ddga-font-size-base`
  - `--ddga-font-size-lg`
  - `--ddga-font-size-sm`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-bold`
  - `--ddga-font-weight-medium`
  - `--ddga-font-weight-semibold`
  - `--ddga-gray-100`
  - `--ddga-gray-200`
  - `--ddga-gray-400`
  - `--ddga-gray-50`
  - `--ddga-gray-800`
  - `--ddga-layout-container-max`
  - `--ddga-layout-container-padding`
  - `--ddga-layout-container-padding-mobile`
  - `--ddga-radius-full`
  - `--ddga-radius-lg`
  - `--ddga-radius-md`
  - `--ddga-radius-sm`
  - `--ddga-sa-400`
  - `--ddga-sa-50`
  - `--ddga-sa-flag`
  - `--ddga-shadow-lg`
  - `--ddga-space-1`
  - `--ddga-space-10`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-space-6`
  - `--ddga-space-8`
  - `--ddga-text-brand`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`

#### Header

- `fullWidth` · `boolean` · الافتراضي غير محدد
  العرض الكامل وفق SDGA: اجعل محتوى الشريط يمتد من الحافة إلى الحافة بدلًا من حصره داخل حاوية بعرض 1280px.
  ربط Laravel · خاصية Blade

#### HeaderAction

- `asChild` · `boolean` · الافتراضي غير محدد
  اعرضه كعنصر ابن، مثل موجّه `<Link>`.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `icon` · `react.ReactNode` · الافتراضي غير محدد
  أيقونة في البداية بعرض 24px.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `selected` · `boolean` · الافتراضي غير محدد
  تحدد القسم الحالي: تعبئة أساسية، تسمية بيضاء، وشريط تحديد SA-400 وفق SDGA Selected.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `iconOnly` · `boolean` · الافتراضي غير محدد
  أخفِ التسمية بصريًا مع بقائها اسمًا للعنصر. عند استخدام `asChild`، لفّ تسميتك داخل عنصر مخفي بصريًا.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `iconPosition` · `"top" | "inline"` · الافتراضي `'inline'`
  تضع `inline` (الافتراضية) الأيقونة بجوار التسمية، بينما تضع `top` الأيقونة فوق تسمية بعرض 12px.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### HeaderActions

سمات العنصر والمحتوى الداخلي.

#### HeaderBrand

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### HeaderMenuButton

سمات العنصر والمحتوى الداخلي.

#### HeaderMenuItem

- `asChild` · `boolean` · الافتراضي غير محدد
  اعرضه كعنصر ابن، مثل موجّه `<Link>`.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `icon` · `react.ReactNode` · الافتراضي غير محدد
  أيقونة في البداية بعرض 24px.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `selected` · `boolean` · الافتراضي غير محدد
  تحدد القسم الحالي: تعبئة أساسية، تسمية بيضاء، وشريط تحديد SA-400 وفق SDGA Selected.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `expandable` · `boolean` · الافتراضي غير محدد
  اعرض سهم chevron بعرض 20px للعنصر الذي يفتح قائمة فرعية، واربطه مع `aria-expanded`.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### HeaderNav

سمات العنصر والمحتوى الداخلي.

#### HeaderSubMenu

- `open` · `boolean` · الافتراضي `false`
  اعرض اللوحة.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onClose` · `() => void` · الافتراضي غير محدد
  يُستدعى عند الضغط على Escape ومن زر الإغلاق، ولا يُعرض الزر إلا عند توفيره.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `closeLabel` · `string` · الافتراضي غير محدد
  تسمية زر الإغلاق المترجمة. القيمة الافتراضية هي `"Close"` أو `"إغلاق"` عندما تكون لغة DgaProvider عربية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `background` · `"default" | "dark"` · الافتراضي غير محدد
  خلفية SDGA: بيضاء `default` أو خضراء `dark`.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### HeaderSubMenuGroup

- `label` · `react.ReactNode` · الافتراضي غير محدد
  عنوان المجموعة، وهو Group label في SDGA، بخط أساسي عريض بحجم 18px.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### HeaderSubMenuItem

- `asChild` · `boolean` · الافتراضي غير محدد
  اعرضه كعنصر ابن، مثل موجّه `<Link>`.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `icon` · `react.ReactNode` · الافتراضي غير محدد
  أيقونة في البداية بعرض 24px.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `iconStyle` · `"simple" | "boxed"` · الافتراضي `'simple'`
  نمط أيقونة SDGA Link: `simple` بلا إطار، أو بلاطة `boxed` بإضاءة العلامة وعرض 48px.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `description` · `react.ReactNode` · الافتراضي غير محدد
  نص مساعد أسفل التسمية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### HeaderUtilityButton

سمات العنصر والمحتوى الداخلي.

</details>

<a id="inline-alert"></a>

## تنبيه مضمن

**التنبيهات وحالات الانتظار** · `DgaInlineAlert` · الصنف الأساسي `Callout` · امتداد لصنف أصلي

تنبيه مضمن في React للرسائل داخل الصفحة: أنواع المعلومة، النجاح، التحذير، والخطأ، مع عنوان، إجراءات، وزر إغلاق. تعلنه التقنيات المساعدة عبر المناطق الحية.

### إمكانية الوصول والسلوك

تعرض تنبيهات الخطأ والتحذير `role="alert"`، مما يجعلها تقاطع ما يقرؤه قارئ الشاشة. وتعرض تنبيهات المعلومة والنجاح `role="status"`، مما يجعل قارئ الشاشة يعلنها دون مقاطعة. الأيقونة زخرفية، ويظهر النوع أيضاً في العنوان والنص.

لزر الإغلاق اسم متاح. ضع التنبيه قرب المحتوى الذي يصفه ليبقى ترتيب القراءة منطقياً.

[أمثلة PHP وBlade](examples.ar.md#inline-alert) · [القالب](../resources/views/components/inline-alert.blade.php) · [الصنف](../src/Components/DgaInlineAlert.php)

**مدخلات Blade المعلنة** · `title`, `description`, `icon`, `actions`, `dismissible`, `open`, `closeLabel`, `live`, `type`, `appearance`

<details>
<summary>تفاصيل المصدر وخصائص API (10)</summary>

- الاعتماديات
  - `../../internal/default-labels`
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(forced-colors:active)`
- الحركة
  - `background-color .15s`
- رموز التصميم
  - `--ddga-color-input`
  - `--ddga-error-200`
  - `--ddga-error-25`
  - `--ddga-error-50`
  - `--ddga-error-600`
  - `--ddga-error-700`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-medium`
  - `--ddga-font-weight-semibold`
  - `--ddga-gray-100`
  - `--ddga-gray-200`
  - `--ddga-gray-25`
  - `--ddga-gray-300`
  - `--ddga-gray-50`
  - `--ddga-gray-700`
  - `--ddga-gray-800`
  - `--ddga-gray-900`
  - `--ddga-info-200`
  - `--ddga-info-25`
  - `--ddga-info-50`
  - `--ddga-info-600`
  - `--ddga-info-700`
  - `--ddga-inline-alert-icon-bg`
  - `--ddga-inline-alert-icon-fg`
  - `--ddga-inline-alert-stripe`
  - `--ddga-inline-alert-tint-bg`
  - `--ddga-inline-alert-tint-border`
  - `--ddga-inline-alert-tint-title`
  - `--ddga-radius-full`
  - `--ddga-radius-md`
  - `--ddga-radius-sm`
  - `--ddga-space-1`
  - `--ddga-space-10`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-space-6`
  - `--ddga-success-200`
  - `--ddga-success-25`
  - `--ddga-success-50`
  - `--ddga-success-600`
  - `--ddga-success-700`
  - `--ddga-text-primary`
  - `--ddga-warning-200`
  - `--ddga-warning-25`
  - `--ddga-warning-50`
  - `--ddga-warning-600`
  - `--ddga-warning-700`

#### InlineAlert

- `type` · `"destructive" | "neutral" | "success" | "warning" | "info"` · الافتراضي `'neutral'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `appearance` · `"color" | "white"` · الافتراضي `'white'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `title *` · `react.ReactNode` · الافتراضي غير محدد
  النص الرئيسي الذي يظهر بخط شبه عريض، وهو عنوان التنبيه.
  ربط Laravel · خاصية Blade

- `icon` · `react.ReactNode` · الافتراضي غير محدد
  أيقونة البداية المميزة. مرّر `false` لإخفائها. الافتراضي هو رمز SDGA المناسب للنوع، مثل help-circle
  للمحايد والمعلومات والمدمّر، وtriangle للتحذير، وcheck للنجاح.
  ربط Laravel · خاصية Blade

- `actions` · `react.ReactNode` · الافتراضي غير محدد
  صف أزرار الإجراءات، مرّر عناصر `InlineAlertAction`. تتراص الأزرار بعرض كامل في الشاشات الضيقة، ويُعرض
  الأول بتعبئة اللون الأساسي.
  ربط Laravel · خاصية Blade

- `onClose` · `() => void` · الافتراضي غير محدد
  وفّر هذه القيمة لعرض زر الإغلاق في النهاية وجعل التنبيه قابلًا للإخفاء.
  ربط Laravel · حدث DOM `dga-dismiss`

- `open` · `boolean` · الافتراضي غير محدد
  رؤية مُتحكَّم بها. استخدمها مع `onClose` لإدارة الحالة بنفسك.
  ربط Laravel · خاصية Blade

- `closeLabel` · `string` · الافتراضي غير محدد
  تسمية زر الإغلاق المترجمة. القيمة الافتراضية هي `"Dismiss"` أو `"إغلاق"` عندما تكون لغة DgaProvider
  عربية.
  ربط Laravel · خاصية Blade

- `live` · `"polite" | "assertive"` · الافتراضي غير محدد
  اربط التنبيه بشجرة إمكانية الوصول كمنطقة حية. تعلن `polite` (الدور=status) بهدوء، بينما تقاطع
  `assertive` (الدور=alert) القراءة. احذفها من اللافتات الثابتة.
  ربط Laravel · خاصية Blade

#### InlineAlertAction

- `asChild` · `boolean` · الافتراضي غير محدد
  اعرضه كابن وحيد، مثل موجّه `<Link>`، بدلًا من `<button>`.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

</details>

<a id="input-otp"></a>

## رمز تحقق

**حقول النماذج** · `DgaInputOTP` · الصنف الأساسي `OneTimeCodeInput` · امتداد لصنف أصلي

حقل رمز تحقق لمرة واحدة في React لتسجيل الدخول والتحقق: رموز رسائل نصية من 6 خانات، تجميع الخانات، رقم سري مقنّع، لصق، تعبئة تلقائية، وonComplete.

### إمكانية الوصول والسلوك

تمثل كل خانة حقلاً له تسمية، وتحمل المجموعة تسمية الحقل، النص المساعد، ورسالة الخطأ بالربط نفسه المستخدم في TextInput. ينتقل التركيز إلى الخانة التالية تلقائياً أثناء الكتابة، ويعيده Backspace خانة واحدة. ويملأ لصق الرمز كاملاً كل الخانات.

يملأ اللصق والتعبئة التلقائية من الرسائل النصية الخانات كلها. تبقى الأرقام مرتبة من اليسار إلى اليمين داخل الصفحات العربية.

[أمثلة PHP وBlade](examples.ar.md#input-otp) · [القالب](../resources/views/components/input-otp.blade.php) · [الصنف](../src/Components/DgaInputOTP.php)

**مدخلات Blade المعلنة** · `id`, `name`, `label`, `helperText`, `error`, `errorMessage`, `length`, `groupSizes`, `size`, `mask`, `separator`, `value`, `defaultValue`, `pattern`, `disabled`, `readOnly`, `autoFocus`, `required`, `form`

<details>
<summary>تفاصيل المصدر وخصائص API (19)</summary>

- الاعتماديات
  - `../../field`
  - `../../hooks/useFormReset`
  - `../../utils/cn`
  - `class-variance-authority`
  - `react`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `border-color .15s,box-shadow .15s`
  - `1s step-end infinite ddga-input-otp-caret`
  - `none`
- رموز التصميم
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-error`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-color-ring`
  - `--ddga-font-size-base`
  - `--ddga-font-size-lg`
  - `--ddga-font-size-sm`
  - `--ddga-font-size-xl`
  - `--ddga-font-weight-medium`
  - `--ddga-radius-full`
  - `--ddga-radius-md`
  - `--ddga-text-error`
  - `--ddga-text-primary`
  - `--ddga-text-tertiary`

#### InputOTP

- `size` · `"sm" | "md" | "lg"` · الافتراضي `'md'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `length` · `number` · الافتراضي `6`
  عدد الخانات. القيمة الافتراضية 6، وهو طول رمز OTP في رسائل SMS السعودية.
  ربط Laravel · خاصية Blade

- `groupSizes` · `number[]` · الافتراضي غير محدد
  تجميع بصري اختياري، ويجب أن يساوي مجموع الخانات `length`. الافتراضي مجموعة واحدة.
  ربط Laravel · خاصية Blade

- `value` · `string` · الافتراضي غير محدد
  القيمة المُتحكَّم بها، أي الأحرف التي أُدخلت.
  ربط Laravel · خاصية Blade

- `defaultValue` · `string` · الافتراضي غير محدد
  القيمة الأولية غير المُتحكَّم بها.
  ربط Laravel · خاصية Blade

- `onChange` · `(value: string) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · حدث DOM `dga-change`

- `onComplete` · `(value: string) => void` · الافتراضي غير محدد
  يُطلق الحدث عند امتلاء جميع الخانات وعددها `length`.
  ربط Laravel · حدث DOM `dga-complete`

- `pattern` · `string` · الافتراضي غير محدد
  تعبير regex للقيمة الكاملة يجب أن تطابقه القيمة المُدخلة. الافتراضي أرقام فقط.
  ربط Laravel · خاصية Blade

- `mask` · `boolean` · الافتراضي `false`
  اعرض نقاطًا بدلًا من الأحرف لإدخال PIN.
  ربط Laravel · خاصية Blade

- `separator` · `react.ReactNode` · الافتراضي غير محدد
  استبدل الفاصل المعروض بين المجموعات.
  ربط Laravel · خاصية Blade

- `disabled` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `autoFocus` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `name` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `form` · `string` · الافتراضي غير محدد
  اربط الإدخال بعنصر `<form>` عبر المعرّف، مثل السمة الأصلية `form`.
  ربط Laravel · خاصية Blade

- `required` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `label` · `react.ReactNode` · الافتراضي غير محدد
  تسمية الحقل المرئية، وتُربط بالإدخال تلقائيًا عبر `htmlFor`/`id`.
  ربط Laravel · خاصية Blade

- `helperText` · `react.ReactNode` · الافتراضي غير محدد
  تلميح يظهر أسفل الحقل ويُخفى أثناء عرض رسالة خطأ.
  ربط Laravel · خاصية Blade

- `errorMessage` · `react.ReactNode` · الافتراضي غير محدد
  رسالة تظهر أسفل الحقل عندما تكون قيمته غير صالحة.
  ربط Laravel · خاصية Blade

- `error` · `boolean` · الافتراضي غير محدد
  علّم الحقل على أنه غير صالح: يضبط `aria-invalid` ويطبق تنسيق الخطأ.
  ربط Laravel · خاصية Blade

</details>

<a id="link"></a>

## رابط

**الأزرار والإجراءات** · `DgaLink` · الصنف الأساسي `DgaAction` · امتداد لصنف أصلي

رابط نصي متاح الوصول في React، بـ 3 درجات وحجمين، مع وضع مضمن ووضع خارجي للمواقع الحكومية السعودية. تنعكس أيقونته النهائية في الاتجاه من اليمين إلى اليسار.

### إمكانية الوصول والسلوك

يعرض Link عنصر `<a>` أصلياً، لذا يمكن الوصول إليه بلوحة المفاتيح وتعلنه التقنيات المساعدة رابطاً. تظهر الروابط الخارجية مؤشراً بصرياً، وأيقونته `aria-hidden`. لذلك أضف السياق في نص الرابط حين تكون الوجهة غير واضحة.

تنعكس الأيقونات الاتجاهية في الاتجاه من اليمين إلى اليسار ليبقى السهم مشيراً إلى اتجاه القراءة. اكتب نص رابط يصف الوجهة، وتجنب عبارة "اضغط هنا".

[أمثلة PHP وBlade](examples.ar.md#link) · [القالب](../resources/views/components/link.blade.php) · [الصنف](../src/Components/DgaLink.php)

**مدخلات Blade المعلنة** · `href`, `tone`, `size`, `inline`, `disabled`, `external`, `externalIcon`, `rel`, `startIcon`, `endIcon`, `iconFlip`, `label`

<details>
<summary>تفاصيل المصدر وخصائص API (10)</summary>

- الاعتماديات
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `color .15s,text-decoration-color .15s`
  - `none`
- رموز التصميم
  - `--ddga-alpha-white-30`
  - `--ddga-alpha-white-60`
  - `--ddga-alpha-white-80`
  - `--ddga-alpha-white-90`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-gray-100`
  - `--ddga-gray-200`
  - `--ddga-gray-300`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-gray-700`
  - `--ddga-link-color`
  - `--ddga-link-color-disabled`
  - `--ddga-link-color-hover`
  - `--ddga-link-color-pressed`
  - `--ddga-link-color-visited`
  - `--ddga-link-focus-ring`
  - `--ddga-sa-200`
  - `--ddga-sa-300`
  - `--ddga-sa-400`
  - `--ddga-sa-500`
  - `--ddga-sa-800`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-text-brand`
  - `--ddga-text-primary`

#### Link

- `tone` · `"primary" | "onColor" | "neutral"` · الافتراضي `'primary'`
  عائلة الألوان وفق محور Style في SDGA. `primary` أخضر SA، و`neutral` رمادي-700، و`onColor` أبيض للأسطح
  الداكنة أو الملونة.
  ربط Laravel · خاصية Blade

- `size` · `"sm" | "md"` · الافتراضي `'md'`
  `md` = 16/24 مع أيقونات 20px، و`sm` = 14/20 مع أيقونات 16px.
  ربط Laravel · خاصية Blade

- `inline` · `boolean` · الافتراضي `false`
  ضع خطًا تحت الرابط دائمًا في النصوص المتصلة وفق WCAG 1.4.1. عند `false` لا يظهر الخط إلا عند التحويم أو
  الضغط. فعّل ذلك لأي رابط داخل النص.
  ربط Laravel · خاصية Blade

- `disabled` · `boolean` · الافتراضي غير محدد
  اعرض الرابط بحالة التعطيل (`aria-disabled`، غير قابل للتركيز أو النقر).
  ربط Laravel · خاصية Blade

- `external` · `boolean` · الافتراضي غير محدد
  رابط خارجي: يضيف أيقونة زخرفية ↗ ويضبط `rel="noopener noreferrer"` مع دمج أي قيمة `rel` من المستهلك.
  يحدد المستهلك `target`، وفرض `_blank` قرار متعلق بإمكانية الوصول يملكه المستدعي.
  ربط Laravel · خاصية Blade

- `externalIcon` · `boolean` · الافتراضي `true`
  اعرض أيقونة ↗ على رابط `external`. اضبطها على `false` للإبقاء على حماية `rel` دون الأيقونة، كما في روابط
  التذييل والروابط القانونية.
  ربط Laravel · خاصية Blade

- `startIcon` · `react.ReactNode` · الافتراضي غير محدد
  أيقونة البداية. زخرفية وتُعرض مع `aria-hidden`.
  ربط Laravel · خاصية Blade

- `endIcon` · `react.ReactNode` · الافتراضي غير محدد
  أيقونة النهاية. زخرفية. عند ضبط `external` و`endIcon` معًا، تفوز `endIcon` التي يحددها المستهلك وتُخفى
  أيقونة ↗ التلقائية.
  ربط Laravel · خاصية Blade

- `iconFlip` · `boolean` · الافتراضي غير محدد
  اعكس أيقونتي البداية والنهاية أفقيًا في RTL، لاستخدام الأسهم أو أسهم chevron الاتجاهية.
  ربط Laravel · خاصية Blade

- `asChild` · `boolean` · الافتراضي غير محدد
  اعرضه كعنصر ابن وحيد بدلًا من `<a>`. يتيح ذلك دمج موجّهات الأطر مثل `<Link asChild><RouterLink
  to="…">…</RouterLink></Link>`.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

</details>

<a id="list"></a>

## قائمة

**عرض البيانات** · `DgaList` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

مكون قائمة في React للقوائم النقطية، المرقمة، والأيقونية، مع إيقاع متسق، تداخل، درجات، وترقيم أبجدي عربي في الاتجاه من اليمين إلى اليسار.

### إمكانية الوصول والسلوك

يعرض List عنصر `<ul>` أو `<ol>` الأصلي، مما يتيح للتقنيات المساعدة إعلان عدد العناصر ومواضعها. الأيقونات `aria-hidden`، ويحمل نص العنصر المعنى.

تحافظ القوائم المتداخلة على بنية صحيحة ليبلغ قارئ الشاشة المستويات بدقة. في العربية، ترقم القوائم المرتبة عناصرها بالحروف الأبجدية.

[أمثلة PHP وBlade](examples.ar.md#list) · [القالب](../resources/views/components/list.blade.php) · [الصنف](../src/Components/DgaList.php)

**مدخلات Blade المعلنة** · `items`, `variant`, `tone`, `icon`, `level`

<details>
<summary>تفاصيل المصدر وخصائص API (4)</summary>

- الاعتماديات
  - `../../utils/cn`
  - `class-variance-authority`
  - `react`
- قواعد الوسائط
  - `موروثة`
- الحركة
  - `لا توجد`
- رموز التصميم
  - `--ddga-font-size-base`
  - `--ddga-font-weight-regular`
  - `--ddga-space-2`
  - `--ddga-space-6`
  - `--ddga-text-brand`
  - `--ddga-text-primary`

#### List

- `variant` · `"ordered" | "unordered" | "with-icon"` · الافتراضي `'unordered'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `tone` · `"primary" | "neutral" | "on-color"` · الافتراضي `'neutral'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

#### ListItem

- `level` · `1 | 2` · الافتراضي `1`
  عمق التداخل: القيمة `2` تزيح المحتوى 24px وتغيّر العلامة، من أرقام إلى حروف في القوائم المرتبة ومن نقطة
  إلى علامة في غير المرتبة.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `icon` · `react.ReactNode` · الافتراضي غير محدد
  قوائم `with-icon` فقط، وتستبدل check-circle الافتراضية لهذا العنصر.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

</details>

<a id="logo-placeholder"></a>

## موضع الشعار

**هيكل التطبيق** · `DgaLogoPlaceholder` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

شعار تعريفي مع اسم المنصة.

### إمكانية الوصول والسلوك

يعرض العنصر علامة بديلة تحمل اسمًا واضحًا. لا تستخدمه كشعار حكومي أو علامة تسجيل دون إذن الجهة المصدرة.

[أمثلة PHP وBlade](examples.ar.md#logo-placeholder) · [القالب](../resources/views/components/logo-placeholder.blade.php) · [الصنف](../src/Components/DgaLogoPlaceholder.php)

**مدخلات Blade المعلنة** · `size`, `layout`, `label`, `mark`

<details>
<summary>تفاصيل المصدر وخصائص API (5)</summary>

- الاعتماديات
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(forced-colors:active)`
- الحركة
  - `لا توجد`
- رموز التصميم
  - `--ddga-color-background`
  - `--ddga-color-muted-foreground`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-medium`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-radius-xs`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-text-primary`

#### LogoPlaceholder

- `label *` · `react.ReactNode` · الافتراضي غير محدد
  التسمية بجوار العلامة أو أسفلها، وهي Platform Logo في SDGA. تسمّي الموضع للعون التقني.
  ربط Laravel · خاصية Blade

- `size` · `"sm" | "md" | "lg"` · الافتراضي `'sm'`
  حجم العلامة: `sm` = 32 مع تسمية 12/18، و`md` = 48 مع 14/20، و`lg` = 64 مع 16/24.
  ربط Laravel · خاصية Blade

- `layout` · `"side" | "top"` · الافتراضي `'side'`
  تضع `side` (الافتراضية) التسمية بجوار العلامة، بينما تضع `top` التسمية أسفلها.
  ربط Laravel · خاصية Blade

- `mark` · `react.ReactNode` · الافتراضي غير محدد
  استبدل علامة النخلة والسيفين، مثلًا بشعار حقيقي `<img alt="">`. العنصر زخرفي.
  ربط Laravel · خاصية Blade

- `asChild` · `boolean` · الافتراضي غير محدد
  اعرضه كعنصر ابن وحيد، مثل موجّه `<Link>` أو `<a>` للانتقال إلى الصفحة الرئيسية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

</details>

<a id="menubar"></a>

## شريط قوائم

**النوافذ المنبثقة** · `DgaMenubar` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

شريط قوائم أفقي بأسلوب سطح المكتب في React مبني على Radix، مع قوائم متداخلة، عناصر مربعات اختيار وأزرار اختيار، ومشغلات محددة. تتنقل مفاتيح الأسهم بين القوائم وداخلها.

### إمكانية الوصول والسلوك

يعرض الشريط `role="menubar"` مع مشغلات القوائم، ويدعم هذه المفاتيح: السهمان الأيسر والأيمن للتنقل بين القوائم، السهمان العلوي والسفلي للتنقل داخل القائمة، الكتابة للقفز إلى العنصر المطابق، وEscape لإغلاق القائمة المفتوحة.

تعرض عناصر مربعات الاختيار وأزرار الاختيار `aria-checked`. تتبع مفاتيح الأسهم اتجاه القراءة في العربية.

[أمثلة PHP وBlade](examples.ar.md#menubar) · [القالب](../resources/views/components/menubar.blade.php) · [الصنف](../src/Components/DgaMenubar.php)

**مدخلات Blade المعلنة** · `items`, `label`, `size`, `variant`, `disabled`, `loop`, `value`, `defaultValue`

<details>
<summary>تفاصيل المصدر وخصائص API (83)</summary>

- الاعتماديات
  - `../../internal/icons`
  - `../../providers/DgaContext`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(forced-colors:active)`
  - `(prefers-reduced-motion:reduce)`
- الحركة
  - `background-color .12s,border-color .12s,color .12s`
  - `background-color .12s`
  - `.12s cubic-bezier(.16,1,.3,1) ddga-menubar-menu-in`
  - `80ms ease-in ddga-menubar-menu-out`
  - `none`
- رموز التصميم
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-foreground`
  - `--ddga-color-muted`
  - `--ddga-color-primary`
  - `--ddga-color-ring`
  - `--ddga-error-200`
  - `--ddga-error-50`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-medium`
  - `--ddga-font-weight-semibold`
  - `--ddga-radius-full`
  - `--ddga-radius-md`
  - `--ddga-radius-sm`
  - `--ddga-shadow-md`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-text-brand`
  - `--ddga-text-error`
  - `--ddga-text-secondary`
  - `--ddga-text-tertiary`
  - `--ddga-z-popover`

#### Menubar

- `value` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `defaultValue` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `onValueChange` · `(value: string) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · حدث DOM `dga-change`

- `loop` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `dir` · `Direction` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### MenubarCheckboxItem

- `onSelect` · `(event: Event) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `disabled` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `textValue` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `checked` · `CheckedState` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onCheckedChange` · `(checked: boolean) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### MenubarContent

- `size` · `"sm" | "md"` · الافتراضي `'md'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `forceMount` · `true` · الافتراضي غير محدد
  يُستخدم لفرض الإبقاء على التركيب عند الحاجة إلى تحكم أكبر. يفيد عند التحكم في الحركة باستخدام مكتبات
  الحركة في React.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onCloseAutoFocus` · `(event: Event) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند ضبط التركيز تلقائيًا أثناء الإغلاق. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `loop` · `boolean` · الافتراضي `false`
  تحديد ما إذا كان يجب أن تعود الملاحة بلوحة المفاتيح إلى البداية بعد الوصول إلى النهاية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onEscapeKeyDown` · `(event: KeyboardEvent) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onPointerDownOutside` · `(event: PointerDownOutsideEvent) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onFocusOutside` · `(event: FocusOutsideEvent) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onInteractOutside` · `(event: PointerDownOutsideEvent | FocusOutsideEvent) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `side` · `"top" | "right" | "bottom" | "left"` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `sideOffset` · `number` · الافتراضي `6`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `align` · `"center" | "start" | "end"` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `alignOffset` · `number` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `arrowPadding` · `number` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `avoidCollisions` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `collisionBoundary` · `Element | Element[]` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `collisionPadding` · `number | Partial<Record<"top" | "right" | "bottom" | "left", number>>` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `collisionStrategy` · `CollisionStrategy` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `sticky` · `Sticky` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `hideWhenDetached` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `updatePositionStrategy` · `UpdatePositionStrategy` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### MenubarGroup

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### MenubarItem

- `destructive` · `boolean` · الافتراضي غير محدد
  نسّقه كإجراء مدمّر، بنص أحمر وتحويم أحمر.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `startIcon` · `react.ReactNode` · الافتراضي غير محدد
  تُعرض الأيقونة قبل التسمية بحجم 1em.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `shortcut` · `react.ReactNode` · الافتراضي غير محدد
  نص نهائي بلون خافت، مثل تلميح اختصار لوحة المفاتيح ("⌘K").
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onSelect` · `(event: Event) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `disabled` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `textValue` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### MenubarLabel

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### MenubarMenu

- `__scopeMenubar` · `Scope` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `value` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `children` · `ReactNode` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · محتوى داخلي أو مخطط

#### MenubarRadioGroup

- `value` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onValueChange` · `(value: string) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### MenubarRadioItem

- `onSelect` · `(event: Event) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `disabled` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `textValue` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `value *` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### MenubarSeparator

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### MenubarSub

- `children` · `ReactNode` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · محتوى داخلي أو مخطط

- `open` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `defaultOpen` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onOpenChange` · `(open: boolean) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### MenubarSubContent

- `size` · `"sm" | "md"` · الافتراضي `'md'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `loop` · `boolean` · الافتراضي `false`
  تحديد ما إذا كان يجب أن تعود الملاحة بلوحة المفاتيح إلى البداية بعد الوصول إلى النهاية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onEscapeKeyDown` · `(event: KeyboardEvent) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onPointerDownOutside` · `(event: PointerDownOutsideEvent) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onFocusOutside` · `(event: FocusOutsideEvent) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onInteractOutside` · `(event: PointerDownOutsideEvent | FocusOutsideEvent) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `forceMount` · `true` · الافتراضي غير محدد
  يُستخدم لفرض الإبقاء على التركيب عند الحاجة إلى تحكم أكبر. يفيد عند التحكم في الحركة باستخدام مكتبات
  الحركة في React.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `align` · `AlignSubContent` · الافتراضي غير محدد
  التحكم في الاتجاه الذي يظهر منه المحتوى الفرعي انطلاقًا من عنصر القائمة المرتبط به. القيمة الافتراضية:
  start.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `sideOffset` · `number` · الافتراضي `6`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `alignOffset` · `number` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `arrowPadding` · `number` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `avoidCollisions` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `collisionBoundary` · `Element | Element[]` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `collisionPadding` · `number | Partial<Record<"top" | "right" | "bottom" | "left", number>>` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `collisionStrategy` · `CollisionStrategy` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `sticky` · `Sticky` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `hideWhenDetached` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `updatePositionStrategy` · `UpdatePositionStrategy` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### MenubarSubTrigger

- `startIcon` · `react.ReactNode` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `disabled` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `textValue` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### MenubarTrigger

- `variant` · `"outline" | "default"` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

</details>

<a id="metric"></a>

## مؤشر أداء

**عرض البيانات** · `DgaMetric` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

بطاقة مؤشر أداء في React فيها تسمية، قيمة، مقدار تغير، اتجاه، مخطط مصغر اختياري، أيقونة، وفتحات إجراء. اجمع البطاقات في MetricGroup للوحات التحكم.

### إمكانية الوصول والسلوك

تبقى التسمية والقيمة نصاً تقرؤه التقنيات المساعدة بالترتيب. أيقونة الاتجاه زخرفية، لذلك يجب أن يتضمن نص `change` الاتجاه، مثل "+12%"، حتى لا يعتمد المعنى على اللون أو الأيقونة وحدهما.

المخطط المصغر مخفي عن التقنيات المساعدة، والقيمة تحمل المعنى. تستخدم الفواصل بين البطاقات `role="separator"`.

[أمثلة PHP وBlade](examples.ar.md#metric) · [القالب](../resources/views/components/metric.blade.php) · [الصنف](../src/Components/DgaMetric.php)

**مدخلات Blade المعلنة** · `layout`, `icon`, `label`, `action`, `value`, `change`, `trend`, `changeType`, `changeLabel`, `chart`, `data`, `markers`, `footer`

<details>
<summary>تفاصيل المصدر وخصائص API (20)</summary>

- الاعتماديات
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(forced-colors:active)`
- الحركة
  - `لا توجد`
- رموز التصميم
  - `--ddga-color-card`
  - `--ddga-color-card-foreground`
  - `--ddga-color-input`
  - `--ddga-error-400`
  - `--ddga-error-600`
  - `--ddga-error-700`
  - `--ddga-font-line-height-display-md`
  - `--ddga-font-size-display-md`
  - `--ddga-font-size-sm`
  - `--ddga-font-tracking-display`
  - `--ddga-font-weight-bold`
  - `--ddga-font-weight-medium`
  - `--ddga-gray-100`
  - `--ddga-gray-800`
  - `--ddga-metric-change-color`
  - `--ddga-metric-chart-area`
  - `--ddga-metric-chart-line`
  - `--ddga-metric-group-columns`
  - `--ddga-metric-group-gap`
  - `--ddga-metric-ink`
  - `--ddga-radius-full`
  - `--ddga-radius-lg`
  - `--ddga-sa-50`
  - `--ddga-shadow-md`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-space-6`
  - `--ddga-success-400`
  - `--ddga-success-600`
  - `--ddga-success-700`
  - `--ddga-text-error`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`
  - `--ddga-text-success`
  - `--ddga-text-tertiary`

#### Metric

- `layout` · `"small" | "large"` · الافتراضي `'large'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `icon` · `react.ReactNode` · الافتراضي غير محدد
  أيقونة مميزة تظهر داخل دائرة بلون العلامة وحجم 32px في بداية الترويسة.
  ربط Laravel · خاصية Blade

- `label` · `react.ReactNode` · الافتراضي غير محدد
  تسمية قصيرة بجوار الأيقونة، مثل "24h Views".
  ربط Laravel · خاصية Blade

- `action` · `react.ReactNode` · الافتراضي غير محدد
  موضع للترويسة في نهاية السطر، مثل زر فتح قائمة "more".
  ربط Laravel · خاصية Blade

- `value` · `react.ReactNode` · الافتراضي غير محدد
  القيمة التي ينسّقها المستهلك مسبقًا، مثل "50%" أو "SAR 1.2M".
  ربط Laravel · خاصية Blade

- `change` · `react.ReactNode` · الافتراضي غير محدد
  نص التغيير. أدرج الإشارة، مثل "+100%"، حتى ينقل قارئ الشاشة الاتجاه، بينما يأتي اللون من `trend`.
  ربط Laravel · خاصية Blade

- `trend` · `Trend` · الافتراضي غير محدد
  الاتجاه: `up` سهم نجاح، و`down` سهم خطأ. يحدد الرمز واللون.
  ربط Laravel · خاصية Blade

- `changeType` · `ChangeType` · الافتراضي غير محدد
  نمط رمز التغيير: سهم اتجاهي `01` (الافتراضي)، أو رمز اتجاه `02`.
  ربط Laravel · خاصية Blade

- `changeLabel` · `react.ReactNode` · الافتراضي غير محدد
  نص مقارنة خافت بجوار التغيير، مثل "vs last month".
  ربط Laravel · خاصية Blade

- `chart` · `react.ReactNode` · الافتراضي غير محدد
  مخطط الاتجاه، مرّر `<MetricChart>`. يمتد بعرض كامل في `large` ويظهر بجوار القيمة في `small`.
  ربط Laravel · خاصية Blade

- `footer` · `react.ReactNode` · الافتراضي غير محدد
  إجراءات التذييل. عند وجودها يظهر فاصل ممتد بعرض كامل فوق صف إجراءات موزع بمسافة بينية.
  ربط Laravel · خاصية Blade

- `asChild` · `boolean` · الافتراضي غير محدد
  اعرض البطاقة كابنها الوحيد، مثل موجّه `<Link>`، ليصبح كاملها قابلًا للانتقال. تُعرض عناصر الابن بعد
  الأرقام. لا تجمعها مع عناصر تحكم `action` أو `footer`، لأن المحتوى التفاعلي داخل الرابط غير صالح.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### MetricChange

- `trend` · `Trend` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `type` · `ChangeType` · الافتراضي غير محدد
  سهم اتجاهي `01` (الافتراضي)، أو رمز اتجاه `02`.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### MetricChart

- `data *` · `number[]` · الافتراضي غير محدد
  السلسلة المراد رسمها، ويمكن أن تستخدم أي مقياس رقمي.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `trend` · `Trend` · الافتراضي غير محدد
  لون الخط والمساحة والعلامة: `up` للنجاح، و`down` للخطأ. الافتراضي `up`.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `markers` · `number[]` · الافتراضي غير محدد
  فهرس العناصر في `data` التي ستُعلّم بنقطة. الافتراضي أعلى نقطة.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### MetricGroup

- `orientation` · `"vertical" | "horizontal"` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `gap` · `"sm" | "md" | "lg"` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `columns` · `number` · الافتراضي غير محدد
  عدد ثابت لأعمدة الشبكة الأفقية، وينكمش إلى عمود واحد في الشاشات الضيقة. احذفه لاستخدام شبكة متجاوبة
  تلقائية الملاءمة.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

</details>

<a id="modal"></a>

## نافذة حوار

**النوافذ المنبثقة** · `DgaModal` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

حوار منبثق متاح الوصول في React مبني على Radix: أيقونة رأس، عنوان، وصف، جسم، إجراءات تذييل، أحجام، حصر للتركيز، وEscape للإغلاق. يرث السمة والاتجاه.

### إمكانية الوصول والسلوك

يعتمد Modal على حوار Radix، ويعرض `role="dialog"` مع `aria-modal`. يحصر الحوار التركيز ما دام مفتوحاً، ويغلق بمفتاح Escape. عند الإغلاق، يعيد التركيز إلى المشغل. يربط Modal الحوار بـ `ModalTitle` و`ModalDescription`، ليعلن قارئ الشاشة اسمه وغرضه.

يستخدم زر الإغلاق `closeLabel` اسماً متاحاً، وترث الطبقة الاتجاه والسمة من المزود.

[أمثلة PHP وBlade](examples.ar.md#modal) · [القالب](../resources/views/components/modal.blade.php) · [الصنف](../src/Components/DgaModal.php)

**مدخلات Blade المعلنة** · `id`, `trigger`, `title`, `description`, `footer`, `icon`, `showCloseButton`, `closeLabel`, `open`, `defaultOpen`, `dismissible`, `modal`, `size`, `centered`, `disabled`

<details>
<summary>تفاصيل المصدر وخصائص API (27)</summary>

- الاعتماديات
  - `../../internal/default-labels`
  - `../../internal/icons`
  - `../../internal/nested-layer`
  - `../../providers/DgaContext`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(max-width:480px)`
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `background-color .15s,color .15s`
- رموز التصميم
  - `--ddga-alpha-white-10`
  - `--ddga-color-card`
  - `--ddga-color-card-foreground`
  - `--ddga-color-muted`
  - `--ddga-color-ring`
  - `--ddga-font-size-lg`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-regular`
  - `--ddga-font-weight-semibold`
  - `--ddga-gray-50`
  - `--ddga-gray-700`
  - `--ddga-gray-800`
  - `--ddga-radius-full`
  - `--ddga-radius-md`
  - `--ddga-radius-sm`
  - `--ddga-shadow-3xl`
  - `--ddga-space-2`
  - `--ddga-space-4`
  - `--ddga-space-6`
  - `--ddga-space-8`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`
  - `--ddga-z-modal`
  - `--ddga-z-overlay`

#### Modal

- `children` · `ReactNode` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · محتوى داخلي أو مخطط

- `open` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `defaultOpen` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `onOpenChange` · `(open: boolean) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · حدث DOM `dga-open-change`

- `modal` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · [سلوك النافذة](overlays.ar.md) · `modal()`

#### ModalBody

سمات العنصر والمحتوى الداخلي.

#### ModalClose

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### ModalContent

- `size` · `"default" | "full"` · الافتراضي `'default'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `centered` · `boolean` · الافتراضي `false`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `title *` · `react.ReactNode` · الافتراضي غير محدد
  اختصار يعرض `ModalHeader` ثم `ModalTitle`، ويلف `children` داخل `ModalBody`.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `description` · `react.ReactNode` · الافتراضي غير محدد
  اختصار يضيف `ModalDescription` في أعلى الجسم كنص مساند وفق SDGA.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `footer` · `react.ReactNode` · الافتراضي غير محدد
  اختصار للإجراءات، وتُعرض داخل `ModalFooter`.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `showCloseButton` · `boolean` · الافتراضي `true`
  اعرض زر الإغلاق X في الزاوية. الافتراضي `true`. اضبطه على `false` في نوافذ الحوار التي تفرض إجراءً، حيث
  يجب على المستخدم اختيار إجراء في التذييل.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `closeLabel` · `string` · الافتراضي غير محدد
  تسمية زر الإغلاق المترجمة. القيمة الافتراضية هي `"Close"` أو `"إغلاق"` عندما تكون لغة DgaProvider عربية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `forceMount` · `true` · الافتراضي غير محدد
  يُستخدم لفرض الإبقاء على التركيب عند الحاجة إلى تحكم أكبر. يفيد عند التحكم في الحركة باستخدام مكتبات
  الحركة في React.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onOpenAutoFocus` · `(event: Event) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند ضبط التركيز تلقائيًا أثناء الفتح. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onCloseAutoFocus` · `(event: Event) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند ضبط التركيز تلقائيًا أثناء الإغلاق. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `deferPointerDownOutside` · `boolean` · الافتراضي غير محدد
  عند ضبط القيمة `true`، ينتظر حدث `'pointerdown'` خارج العنصر ذي الطبقات حدث النقر قبل الإرسال، مما يتيح
  لكود خارجي إيقاف انتشار الأحداث اللاحقة وإلغاء الإغلاق.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onEscapeKeyDown` · `(event: KeyboardEvent) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند ضغط مفتاح Escape. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onPointerDownOutside` · `(event: PointerDownOutsideEvent) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند وقوع حدث `pointerdown` خارج `DismissableLayer`. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onFocusOutside` · `(event: FocusOutsideEvent) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند انتقال التركيز خارج `DismissableLayer`. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onInteractOutside` · `(event: PointerDownOutsideEvent | FocusOutsideEvent) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند وقوع تفاعل خارج `DismissableLayer`. يحدث ذلك تحديدًا عند وقوع `pointerdown` خارجها
  أو انتقال التركيز خارجها. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### ModalDescription

- `asChild` · `boolean` · الافتراضي غير محدد
  استبدل العنصر، مثل عرض `<div>` للسماح بترميز أغنى.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### ModalFooter

سمات العنصر والمحتوى الداخلي.

#### ModalHeader

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `icon` · `react.ReactNode` · الافتراضي غير محدد
  أيقونة مميزة اختيارية تظهر فوق العنوان داخل قرص SDGA بحجم 40px.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### ModalTitle

- `asChild` · `boolean` · الافتراضي غير محدد
  استبدل عنصر العنوان، مثل عرض `<h3>` بدلًا من `<h2>` الافتراضي.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### ModalTrigger

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

</details>

<a id="notification"></a>

## إشعار

**التنبيهات وحالات الانتظار** · `DgaNotification` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

شريط إشعار بعرض كامل في React لرسائل النظام في أعلى الصفحة: أنواع دلالية، عبارة افتتاحية بارزة، إجراءات، وزر إغلاق. جاهز للاتجاه العربي.

### إمكانية الوصول والسلوك

يستخدم الشريط `role="alert"` لنوعي الخطأ والتحذير، و`role="status"` لبقية الأنواع. لذلك يعلنه قارئ الشاشة عند ظهوره. الإجراءات أزرار أو روابط حقيقية، ولزر الإغلاق اسم متاح.

أبق الشريط في تدفق المستند ليصادفه مستخدم لوحة المفاتيح قبل المحتوى الذي يؤثر فيه.

[أمثلة PHP وBlade](examples.ar.md#notification) · [القالب](../resources/views/components/notification.blade.php) · [الصنف](../src/Components/DgaNotification.php)

**مدخلات Blade المعلنة** · `title`, `description`, `icon`, `actions`, `dismissible`, `open`, `closeLabel`, `live`, `lead`, `type`

<details>
<summary>تفاصيل المصدر وخصائص API (9)</summary>

- الاعتماديات
  - `../../internal/default-labels`
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `react`
- قواعد الوسائط
  - `(forced-colors:active)`
- الحركة
  - `background-color .15s`
- رموز التصميم
  - `--ddga-error-300`
  - `--ddga-error-400`
  - `--ddga-error-50`
  - `--ddga-error-600`
  - `--ddga-error-700`
  - `--ddga-font-size-base`
  - `--ddga-font-weight-bold`
  - `--ddga-gray-100`
  - `--ddga-gray-400`
  - `--ddga-gray-50`
  - `--ddga-gray-700`
  - `--ddga-gray-800`
  - `--ddga-gray-900`
  - `--ddga-info-300`
  - `--ddga-info-400`
  - `--ddga-info-50`
  - `--ddga-info-600`
  - `--ddga-info-700`
  - `--ddga-notification-accent`
  - `--ddga-notification-fill`
  - `--ddga-notification-line-opacity`
  - `--ddga-notification-text`
  - `--ddga-radius-sm`
  - `--ddga-radius-xs`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-space-6`
  - `--ddga-success-300`
  - `--ddga-success-400`
  - `--ddga-success-50`
  - `--ddga-success-600`
  - `--ddga-success-700`
  - `--ddga-text-primary`
  - `--ddga-warning-300`
  - `--ddga-warning-400`
  - `--ddga-warning-50`
  - `--ddga-warning-600`
  - `--ddga-warning-700`

#### Notification

- `type` · `"neutral" | "success" | "warning" | "info" | "critical"` · الافتراضي `'neutral'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `children *` · `react.ReactNode` · الافتراضي غير محدد
  نص الرسالة، وهو موجود دائمًا وفق SDGA لأنه المحتوى المطلوب الوحيد.
  ربط Laravel · محتوى داخلي أو مخطط

- `lead` · `react.ReactNode` · الافتراضي غير محدد
  مقدمة عريضة تظهر قبل الرسالة، مثل `"Important:"`.
  ربط Laravel · خاصية Blade

- `icon` · `react.ReactNode` · الافتراضي غير محدد
  أيقونة البداية المميزة. مرّر `false` لإخفائها، والقيمة الافتراضية رمز النوع.
  ربط Laravel · خاصية Blade

- `actions` · `react.ReactNode` · الافتراضي غير محدد
  صف إجراءات في النهاية، يركب `<Link tone="neutral">` و/أو `<Button variant="black" size="md">`، وهي أنواع
  إجراءات SDGA المحددة.
  ربط Laravel · خاصية Blade

- `onClose` · `() => void` · الافتراضي غير محدد
  وفّر هذه القيمة لعرض ✕ في النهاية وجعل الشريط قابلًا للإخفاء.
  ربط Laravel · حدث DOM `dga-dismiss`

- `open` · `boolean` · الافتراضي غير محدد
  رؤية مُتحكَّم بها. استخدمها مع `onClose` لإدارة الحالة بنفسك.
  ربط Laravel · خاصية Blade

- `closeLabel` · `string` · الافتراضي غير محدد
  تسمية زر الإغلاق المترجمة. القيمة الافتراضية هي `"Dismiss"` أو `"إغلاق"` عندما تكون لغة DgaProvider
  عربية.
  ربط Laravel · خاصية Blade

- `live` · `"polite" | "assertive"` · الافتراضي غير محدد
  اربط الشريط بشجرة إمكانية الوصول كمنطقة حية. تعلن `polite` (الدور=status) بهدوء، بينما تقاطع `assertive`
  (الدور=alert) القراءة. احذفها من اللافتات الثابتة.
  ربط Laravel · خاصية Blade

</details>

<a id="notification-toast"></a>

## إشعار منبثق

**التنبيهات وحالات الانتظار** · `DgaNotificationToast` · الصنف الأساسي `Notification` · امتداد لصنف أصلي

إشعارات منبثقة في React تظهر عند استدعاء دالة toast(): أنماط، إجراءات مثل التراجع، تحديث في المكان، ومنفذ عرض واحد قرب جذر التطبيق.

### إمكانية الوصول والسلوك

يعلن قارئ الشاشة كل إشعار منبثق عبر المنطقة الحية لمنفذ العرض، ويبقى التركيز في مكانه. لزر إغلاق كل إشعار اسم متاح، والإجراءات أزرار حقيقية.

لأن الإشعارات المنبثقة عابرة، لا تضع معلومة مطلوبة في إشعار منبثق وحده. كرر النتائج في محتوى الصفحة حيث يجدها المستخدم لاحقاً.

[أمثلة PHP وBlade](examples.ar.md#notification-toast) · [القالب](../resources/views/components/notification-toast.blade.php) · [الصنف](../src/Components/DgaNotificationToast.php)

**مدخلات Blade المعلنة** · `title`, `description`, `icon`, `actions`, `open`, `closeLabel`, `live`, `variant`, `duration`, `position`, `containerized`, `closeButton`, `hideIcon`, `swipeDirection`, `store`, `toasts`

<details>
<summary>تفاصيل المصدر وخصائص API (9)</summary>

- الاعتماديات
  - `../../internal/default-labels`
  - `../../internal/icons`
  - `../../utils/cn`
  - `./toast-store`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `background-color .15s`
  - `.22s cubic-bezier(.16,1,.3,1) ddga-notification-toast-in`
  - `.18s forwards ddga-notification-toast-out`
  - `transform .2s ease-out`
- رموز التصميم
  - `--ddga-error-50`
  - `--ddga-error-600`
  - `--ddga-error-700`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-medium`
  - `--ddga-font-weight-semibold`
  - `--ddga-gray-100`
  - `--ddga-gray-200`
  - `--ddga-gray-300`
  - `--ddga-gray-50`
  - `--ddga-gray-700`
  - `--ddga-gray-800`
  - `--ddga-gray-900`
  - `--ddga-info-50`
  - `--ddga-info-600`
  - `--ddga-info-700`
  - `--ddga-notification-toast-icon-bg`
  - `--ddga-notification-toast-icon-fg`
  - `--ddga-notification-toast-stripe`
  - `--ddga-radius-full`
  - `--ddga-radius-md`
  - `--ddga-radius-sm`
  - `--ddga-shadow-3xl`
  - `--ddga-space-1`
  - `--ddga-space-10`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-space-6`
  - `--ddga-success-50`
  - `--ddga-success-600`
  - `--ddga-success-700`
  - `--ddga-text-primary`
  - `--ddga-warning-50`
  - `--ddga-warning-600`
  - `--ddga-warning-700`
  - `--ddga-z-toast`

#### NotificationToast

- `position` · `ToastPosition` · الافتراضي `'bottom-end'`
  موضع تراكم الإشعارات المنبثقة. تنعكس start/end منطقيًا في RTL. الافتراضي `bottom-end`.
  ربط Laravel · خاصية Blade

- `containerized` · `boolean` · الافتراضي `false`
  ثبّت منطقة العرض داخل سلف ذي موضع، عبر `position: absolute` بدل نافذة المتصفح عبر `position: fixed`.
  استخدم ذلك في قصص Storybook والوحدات المضمنة وأي تخطيط يجب أن تبقى فيه NotificationToast داخل صندوق أب.
  تقع مسؤولية وضع NotificationToast داخل عنصر ذي `position: relative` أو سياق احتواء آخر ذي موضع على
  المستدعي.
  ربط Laravel · خاصية Blade

- `duration` · `number` · الافتراضي `4000`
  بالمللي ثانية، والافتراضي 4000. اضبطها على 0 أو Infinity لتعطيل الإخفاء التلقائي عالميًا.
  ربط Laravel · خاصية Blade

- `closeButton` · `boolean` · الافتراضي `true`
  اعرض زر إغلاق (X) في كل إشعار منبثق. الافتراضي true.
  ربط Laravel · خاصية Blade

- `closeLabel` · `string` · الافتراضي غير محدد
  تسمية مترجمة لزر الإغلاق. القيمة الافتراضية هي `"Dismiss"`، أو `"إغلاق"` عندما تكون لغة DgaProvider هي
  العربية.
  ربط Laravel · خاصية Blade

- `hideIcon` · `boolean` · الافتراضي `false`
  إخفاء الأيقونة الافتراضية السابقة بحسب النمط.
  ربط Laravel · خاصية Blade

- `className` · `string` · الافتراضي غير محدد
  صنف إضافي لعنصر Radix Viewport.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

- `swipeDirection` · `"right" | "left" | "up" | "down"` · الافتراضي غير محدد
  تجاوز اتجاه السحب. يُحدَّد افتراضيًا بحسب `position`.
  ربط Laravel · خاصية Blade

- `store` · `ToastStore` · الافتراضي غير محدد
  مخزن الإشعارات الذي يشترك فيه NotificationToast. يستخدم افتراضيًا النسخة المفردة على مستوى الوحدة، لذلك
  تعمل واجهة `toast()` المختصرة دون إعداد. مرّر مخزنًا معزولًا (يُنشأ عبر `createToastStore()` ثم
  `createToast(store)`) عندما تحتاج إلى عدة NotificationToasts مستقلة في الصفحة نفسها، كما يحدث عادةً في
  Storybook ومواقع التوثيق والويدجتات المضمّنة.
  ربط Laravel · [مخزن الإشعارات المسمى](notifications-and-tags.ar.md) · `store()`

</details>

<a id="number-input"></a>

## حقل رقمي

**حقول النماذج** · `DgaNumberInput` · الصنف الأساسي `TextInput` · امتداد لصنف أصلي

حقل رقمي في React بأزرار زيادة ونقصان، مع min، max، step، ودعم الكسور. يحمل رقماً أو null، ويربط التسمية وحالات الخطأ. يبقى من اليسار إلى اليمين في العربية.

### إمكانية الوصول والسلوك

يربط NumberInput التسمية، النص المساعد، ورسالة الخطأ بالحقل كما يفعل TextInput. يغير مفتاحا ArrowUp وArrowDown القيمة بمقدار `step`، ولأزرار الزيادة والنقصان أسماء متاحة.

يقيد NumberInput القيمة ضمن الحدود بدل رفضها، حتى لا يفقد المستخدم ما كتبه. تبقى الأرقام من اليسار إلى اليمين داخل التخطيطات العربية لتظهر بترتيبها الصحيح.

[أمثلة PHP وBlade](examples.ar.md#number-input) · [القالب](../resources/views/components/number-input.blade.php) · [الصنف](../src/Components/DgaNumberInput.php)

**مدخلات Blade المعلنة** · `id`, `name`, `label`, `helperText`, `helperIcon`, `placeholder`, `error`, `errorMessage`, `size`, `variant`, `stepperVariant`, `min`, `max`, `step`, `value`, `defaultValue`, `hideControls`, `incrementLabel`, `decrementLabel`, `required`, `disabled`, `readOnly`

<details>
<summary>تفاصيل المصدر وخصائص API (17)</summary>

- الاعتماديات
  - `../../field`
  - `../../hooks/useFormReset`
  - `../../internal/icons`
  - `../../utils/cn`
  - `../../utils/compose-refs`
  - `class-variance-authority`
  - `react`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `border-color .15s,box-shadow .15s,background-color .15s`
  - `background-color .15s`
  - `clip-path .4s ease-out`
  - `none`
- رموز التصميم
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-error-700`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-regular`
  - `--ddga-gray-100`
  - `--ddga-gray-200`
  - `--ddga-gray-25`
  - `--ddga-gray-300`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-gray-700`
  - `--ddga-gray-950`
  - `--ddga-radius-sm`
  - `--ddga-shadow-md`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-text-error`
  - `--ddga-text-placeholder`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`
  - `--ddga-text-tertiary`

#### NumberInput

- `size` · `"md" | "lg"` · الافتراضي `'lg'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `variant` · `"default" | "filled-lighter" | "filled-darker"` · الافتراضي `'default'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `stepperVariant` · `"solid" | "subtle"` · الافتراضي `'solid'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `value` · `number` · الافتراضي غير محدد
  القيمة المتحكَّم بها. تمثل `null` حقلًا فارغًا.
  ربط Laravel · خاصية Blade

- `defaultValue` · `number` · الافتراضي غير محدد
  القيمة الأولية غير المُتحكَّم بها.
  ربط Laravel · خاصية Blade

- `onValueChange` · `(value: number | null) => void` · الافتراضي غير محدد
  يُطلَق مع القيمة المحللة، أو مع `null` عند مسح الحقل.
  ربط Laravel · حدث DOM `dga-change`

- `min` · `number` · الافتراضي غير محدد
  الحد الأدنى. تُحصر القيمة عند فقدان التركيز وعند الضغط على أزرار الزيادة والنقصان.
  ربط Laravel · خاصية Blade

- `max` · `number` · الافتراضي غير محدد
  الحد الأقصى. تُحصر القيمة عند فقدان التركيز وعند الضغط على أزرار الزيادة والنقصان.
  ربط Laravel · خاصية Blade

- `step` · `number` · الافتراضي `1`
  زيادة أزرار الزيادة/النقصان أو السهمين Up وDown. القيمة الافتراضية هي 1.
  ربط Laravel · خاصية Blade

- `hideControls` · `boolean` · الافتراضي `false`
  إخفاء زري ＋ و− (يبقى الإدخال عبر لوحة المفاتيح والكتابة فقط).
  ربط Laravel · خاصية Blade

- `decrementLabel` · `string` · الافتراضي `'Decrease'`
  تسمية قابلة للوصول لزر النقصان. القيمة الافتراضية هي `'Decrease'`.
  ربط Laravel · خاصية Blade

- `incrementLabel` · `string` · الافتراضي `'Increase'`
  تسمية قابلة للوصول لزر الزيادة. القيمة الافتراضية هي `'Increase'`.
  ربط Laravel · خاصية Blade

- `label` · `react.ReactNode` · الافتراضي غير محدد
  تسمية الحقل المرئية، وتُربط بالإدخال تلقائيًا عبر `htmlFor`/`id`.
  ربط Laravel · خاصية Blade

- `helperText` · `react.ReactNode` · الافتراضي غير محدد
  تلميح يظهر أسفل الحقل ويُخفى أثناء عرض رسالة خطأ.
  ربط Laravel · خاصية Blade

- `helperIcon` · `react.ReactNode` · الافتراضي غير محدد
  أيقونة بحجم 16px قبل `helperText` (‏SDGA «Swap Helper Icon»). القيمة الافتراضية هي دائرة المساعدة من
  SDGA.
  ربط Laravel · خاصية Blade

- `errorMessage` · `react.ReactNode` · الافتراضي غير محدد
  الرسالة التي تظهر أسفل الحقل عند ضبط `error` على `true`.
  ربط Laravel · خاصية Blade

- `error` · `boolean` · الافتراضي غير محدد
  علّم الحقل على أنه غير صالح: يضبط `aria-invalid` ويطبق تنسيق الخطأ.
  ربط Laravel · خاصية Blade

</details>

<a id="pagination"></a>

## ترقيم صفحات

**التنقّل** · `DgaPagination` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

ترقيم صفحات متاح الوصول في React: زرا السابق والتالي، روابط الصفحات، صفحة حالية بشريط سفلي، علامات حذف، ودالة paginationRange المساعدة لعرض ثابت.

### إمكانية الوصول والسلوك

يعرض Pagination عنصر `<nav>` بـ `aria-label` وقائمة روابط. تحمل الصفحة الحالية `aria-current="page"`، ويحمل زرا السابق والتالي `aria-disabled` عند تعطيلهما.

لزري السابق والتالي أسماء متاحة، وتنعكس أيقوناتهما في الاتجاه من اليمين إلى اليسار لتشير إلى الجهة الصحيحة.

[أمثلة PHP وBlade](examples.ar.md#pagination) · [القالب](../resources/views/components/pagination.blade.php) · [الصنف](../src/Components/DgaPagination.php)

**مدخلات Blade المعلنة** · `page`, `totalPages`, `size`, `href`, `siblings`, `label`, `disabled`

<details>
<summary>تفاصيل المصدر وخصائص API (7)</summary>

- الاعتماديات
  - `../../internal/icons`
  - `../../providers/DgaContext`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(forced-colors:active)`
  - `(prefers-reduced-motion:reduce)`
- الحركة
  - `background-color .15s,border-color .15s`
  - `none`
- رموز التصميم
  - `--ddga-color-background`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-color-primary`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-gray-400`
  - `--ddga-radius-full`
  - `--ddga-radius-sm`
  - `--ddga-shadow-xl`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-text-primary`
  - `--ddga-z-popover`

#### Pagination

- `size` · `"sm" | "md" | "lg"` · الافتراضي `'md'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

#### PaginationContent

سمات العنصر والمحتوى الداخلي.

#### PaginationEllipsis

سمات العنصر والمحتوى الداخلي.

#### PaginationItem

سمات العنصر والمحتوى الداخلي.

#### PaginationLink

- `isActive` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `asChild` · `boolean` · الافتراضي غير محدد
  العرض باستخدام عنصر المستهلك (مثل router Link) عبر Radix Slot.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### PaginationNext

سمات العنصر والمحتوى الداخلي.

#### PaginationOverflow

- `pages *` · `number[]` · الافتراضي غير محدد
  أرقام الصفحات المطوية التي ستظهر في قائمة الانتقال إلى صفحة.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `current` · `number` · الافتراضي غير محدد
  الصفحة الحالية، وتُعلَّم بـ `aria-current` مع علامة صح في نهايتها.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onSelect *` · `(page: number) => void` · الافتراضي غير محدد
  تُستدعى مع رقم الصفحة المختارة.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `label` · `string` · الافتراضي `'Previous'`
  تسمية قابلة للوصول للمشغّل. القيمة الافتراضية هي `"More pages"`.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### PaginationPrevious

سمات العنصر والمحتوى الداخلي.

</details>

<a id="popover"></a>

## لوح منبثق

**النوافذ المنبثقة** · `DgaPopover` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

لوحة منبثقة في React مبنية على Radix لمحتوى غني مثبت على مشغل: نماذج تحرير مضمنة، مرشحات، ومعاينات، مع سهم اختياري وحصر للتركيز في وضع modal.

### إمكانية الوصول والسلوك

تحمل اللوحة `role="dialog"`، لذلك أعطها `aria-label` أو `aria-labelledby`. يغلق مفتاح Escape اللوحة، ويعود التركيز إلى المشغل. عند تمرير `modal`، يبقى التركيز محصوراً داخل اللوحة.

اربط اللوحة بمشغل قابل للتركيز ليفتحها مستخدم لوحة المفاتيح.

[أمثلة PHP وBlade](examples.ar.md#popover) · [القالب](../resources/views/components/popover.blade.php) · [الصنف](../src/Components/DgaPopover.php)

**مدخلات Blade المعلنة** · `id`, `trigger`, `label`, `title`, `text`, `side`, `align`, `sideOffset`, `modal`, `arrow`, `open`, `defaultOpen`, `delayDuration`, `disabled`, `inverted`, `icon`, `size`, `closeLabel`, `showCloseButton`

<details>
<summary>تفاصيل المصدر وخصائص API (33)</summary>

- الاعتماديات
  - `../../internal/default-labels`
  - `../../internal/icons`
  - `../../providers/DgaContext`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `background-color .15s,color .15s`
  - `.12s cubic-bezier(.16,1,.3,1) ddga-popover-in`
  - `80ms ease-in ddga-popover-out`
- رموز التصميم
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-foreground`
  - `--ddga-color-muted`
  - `--ddga-color-ring`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-radius-md`
  - `--ddga-radius-sm`
  - `--ddga-shadow-md`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`
  - `--ddga-z-popover`

#### Popover

- `children` · `ReactNode` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · محتوى داخلي أو مخطط

- `open` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `defaultOpen` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `onOpenChange` · `(open: boolean) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · حدث DOM `dga-open-change`

- `modal` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · [سلوك النافذة](overlays.ar.md) · `modal()`

#### PopoverAnchor

- `virtualRef` · `React.RefObject<Measurable>` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### PopoverClose

- `closeLabel` · `string` · الافتراضي غير محدد
  تسمية مترجمة لزر X الافتراضي في الزاوية. تُستخدم فقط عند عدم تمرير `children` (وعدم استخدام `asChild`).
  القيمة الافتراضية هي `"Close"`، أو `"إغلاق"` عندما تكون لغة DgaProvider هي العربية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### PopoverContent

- `size` · `"sm" | "md"` · الافتراضي `'md'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `arrow` · `boolean` · الافتراضي `false`
  إظهار سهم صغير يشير إلى المشغّل. القيمة الافتراضية هي false.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `deferPointerDownOutside` · `boolean` · الافتراضي غير محدد
  عند ضبط القيمة `true`، ينتظر حدث `'pointerdown'` خارج العنصر ذي الطبقات حدث النقر قبل الإرسال، مما يتيح
  لكود خارجي إيقاف انتشار الأحداث اللاحقة وإلغاء الإغلاق.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onEscapeKeyDown` · `(event: KeyboardEvent) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند ضغط مفتاح Escape. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onPointerDownOutside` · `(event: PointerDownOutsideEvent) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند وقوع حدث `pointerdown` خارج `DismissableLayer`. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onFocusOutside` · `(event: FocusOutsideEvent) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند انتقال التركيز خارج `DismissableLayer`. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onInteractOutside` · `(event: PointerDownOutsideEvent | FocusOutsideEvent) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند وقوع تفاعل خارج `DismissableLayer`. يحدث ذلك تحديدًا عند وقوع `pointerdown` خارجها
  أو انتقال التركيز خارجها. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `forceMount` · `true` · الافتراضي غير محدد
  يُستخدم لفرض الإبقاء على التركيب عند الحاجة إلى تحكم أكبر. يفيد عند التحكم في الحركة باستخدام مكتبات
  الحركة في React.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onOpenAutoFocus` · `(event: Event) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند ضبط التركيز تلقائيًا أثناء الفتح. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onCloseAutoFocus` · `(event: Event) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند ضبط التركيز تلقائيًا أثناء الإغلاق. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `loopFocus` · `boolean` · الافتراضي `true`
  عند ضبط القيمة `true`، يؤدي الانتقال بعلامة التبويب من آخر عنصر إلى تركيز أول عنصر قابل للتركيز، وينقل
  Shift+Tab من أول عنصر إلى آخر عنصر قابل للتركيز. عند `false`، يتبع الانتقال خارج المحتوى موضع المُشغّل
  في ترتيب التبويب: ينتقل Tab من آخر عنصر إلى العنصر التالي القابل للتركيز بعد المُشغّل، وينقل Shift+Tab
  من أول عنصر إلى المُشغّل. ينطبق ذلك على النوافذ المنبثقة غير المشروطة فقط، أما النوافذ المنبثقة المشروطة
  فتُبقي التركيز في حلقة دائمًا.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `side` · `"top" | "right" | "bottom" | "left"` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `sideOffset` · `number` · الافتراضي `6`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `align` · `"center" | "start" | "end"` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `alignOffset` · `number` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `arrowPadding` · `number` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `avoidCollisions` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `collisionBoundary` · `Element | Element[]` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `collisionPadding` · `number | Partial<Record<"top" | "right" | "bottom" | "left", number>>` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `collisionStrategy` · `CollisionStrategy` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `sticky` · `Sticky` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `hideWhenDetached` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `updatePositionStrategy` · `UpdatePositionStrategy` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### PopoverTrigger

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

</details>

<a id="progress"></a>

## مؤشر تقدم

**التنبيهات وحالات الانتظار** · `DgaProgress` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

شريط تقدم خطي وحلقة تقدم دائرية في React: حالة محددة وغير محددة، حالات تغذية راجعة، تسمية، نص مساعد، وعرض للقيمة.

### إمكانية الوصول والسلوك

يعرض Progress `role="progressbar"` مع `aria-valuenow`، `aria-valuemin`، و`aria-valuemax`. في الحالة غير المحددة، يحذف Progress القيمة الحالية. تسمي `label` الظاهرة الشريط، بينما لا تسمية ظاهرة للحلقة. لذلك مرر للحلقة `aria-label` أو `aria-labelledby`.

استخدم `getValueLabel` لإعلان قيمة أوضح مثل "3 من 5 ملفات".

[أمثلة PHP وBlade](examples.ar.md#progress) · [القالب](../resources/views/components/progress.blade.php) · [الصنف](../src/Components/DgaProgress.php)

**مدخلات Blade المعلنة** · `id`, `size`, `state`, `variant`, `value`, `max`, `getValueLabel`, `label`, `helperText`, `showValue`, `required`, `circular`, `segments`, `thickness`, `description`

<details>
<summary>تفاصيل المصدر وخصائص API (23)</summary>

- الاعتماديات
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `inline-size .2s ease-out`
  - `none`
  - `1.4s cubic-bezier(.65,.05,.36,1) infinite ddga-progress-slide`
  - `stroke-dashoffset .2s ease-out`
  - `stroke .2s`
  - `1.4s linear infinite ddga-circular-progress-spin`
- رموز التصميم
  - `--ddga-color-border`
  - `--ddga-color-destructive`
  - `--ddga-color-primary`
  - `--ddga-color-success`
  - `--ddga-error-700`
  - `--ddga-font-size-2xl`
  - `--ddga-font-size-base`
  - `--ddga-font-size-lg`
  - `--ddga-font-size-sm`
  - `--ddga-font-size-xl`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-bold`
  - `--ddga-font-weight-regular`
  - `--ddga-gray-100`
  - `--ddga-gray-300`
  - `--ddga-gray-700`
  - `--ddga-progress-fill`
  - `--ddga-radius-full`
  - `--ddga-radius-md`
  - `--ddga-radius-sm`
  - `--ddga-space-0-5`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-success-700`
  - `--ddga-text-error`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`
  - `--ddga-text-success`

#### CircularProgress

- `size` · `"sm" | "md" | "lg" | "xl" | "2xl"` · الافتراضي `'md'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `variant` · `"primary" | "neutral"` · الافتراضي `'primary'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `state` · `"error" | "success" | "normal"` · الافتراضي `'normal'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `value` · `number` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `max` · `number` · الافتراضي `100`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `thickness` · `number` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `segments` · `number` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `showValue` · `boolean` · الافتراضي `true`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `description` · `react.ReactNode` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `aria-label` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `aria-labelledby` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### Progress

- `size` · `"sm" | "md" | "lg"` · الافتراضي `'md'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `variant` · `"primary" | "neutral"` · الافتراضي `'primary'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `state` · `"error" | "success" | "normal"` · الافتراضي `'normal'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `value` · `number` · الافتراضي غير محدد
  قيمة التقدم الحالية. يؤدي تركها `null` أو حذفها إلى عرض شريط التقدم غير المحدد المتحرك. احصرها يدويًا
  ضمن `[0, max]`.
  ربط Laravel · خاصية Blade

- `max` · `number` · الافتراضي `100`
  القيمة القصوى. القيمة الافتراضية هي 100.
  ربط Laravel · خاصية Blade

- `label` · `react.ReactNode` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `required` · `boolean` · الافتراضي `false`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `helperText` · `react.ReactNode` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `showValue` · `boolean` · الافتراضي `true`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `aria-label` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

- `aria-labelledby` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

- `getValueLabel` · `(value: number, max: number) => string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

</details>

<a id="progress-indicator"></a>

## مؤشر خطوات

**التنقّل** · `DgaProgressIndicator` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

مؤشر خطوات في React للتدفقات متعددة الخطوات: حالات الخطوة (مكتملة، حالية، قادمة)، تخطيط أفقي أو عمودي، ومظهر نقطي. يحدد الخطوة الحالية لقارئ الشاشة.

### إمكانية الوصول والسلوك

يعرض ProgressIndicator الخطوات في قائمة مرتبة، وتحمل الخطوة الحالية `aria-current="step"`. يصف المكون الحالتين المكتملة والقادمة بالنص أيضاً، حتى لا يعتمد المعنى على اللون أو الأيقونة وحدهما.

أبق عناوين الخطوات قصيرة وفريدة، ليسهل تمييزها عند قراءة القائمة.

[أمثلة PHP وBlade](examples.ar.md#progress-indicator) · [القالب](../resources/views/components/progress-indicator.blade.php) · [الصنف](../src/Components/DgaProgressIndicator.php)

**مدخلات Blade المعلنة** · `items`, `orientation`, `appearance`, `current`

<details>
<summary>تفاصيل المصدر وخصائص API (4)</summary>

- الاعتماديات
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `background-color .15s,border-color .15s,color .15s,box-shadow .15s`
  - `none`
- رموز التصميم
  - `--ddga-color-background`
  - `--ddga-color-input`
  - `--ddga-color-primary`
  - `--ddga-color-primary-foreground`
  - `--ddga-color-primary-hover`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-gray-700`
  - `--ddga-gray-800`
  - `--ddga-radius-full`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-4`
  - `--ddga-space-8`
  - `--ddga-text-brand`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`
  - `--ddga-text-tertiary`

#### ProgressIndicator

- `orientation` · `"vertical" | "horizontal"` · الافتراضي `'horizontal'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `appearance` · `"dot" | "circles"` · الافتراضي `'circles'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

#### Step

- `state` · `"current" | "completed" | "upcoming"` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### StepContent

سمات العنصر والمحتوى الداخلي.

#### StepDescription

سمات العنصر والمحتوى الداخلي.

#### StepIndicator

- `step` · `string | number` · الافتراضي غير محدد
  رقم الخطوة الذي يبدأ من 1 لعرضه. يظهر للخطوات `current` و`upcoming`، وللخطوات `completed` عند استخدام
  مظهر `dot`. يُتجاهل للخطوة `completed` في مظهر `circles`، إذ تُعرض علامة صح بدلًا منه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### StepTitle

سمات العنصر والمحتوى الداخلي.

</details>

<a id="quote"></a>

## اقتباس

**عرض البيانات** · `DgaQuote` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

اقتباس بارز في React: عنوان اختياري، مؤلف، صفة المؤلف، صورة رمزية، أحجام، وتلوينات. يعرض عنصر blockquote الدلالي.

### إمكانية الوصول والسلوك

يعرض Quote عنصر `<blockquote>` الأصلي، لذلك يعلنه قارئ الشاشة اقتباساً. يظهر المؤلف وصفته نصاً، والصورة الرمزية زخرفية.

تحمل علامات الاقتباس الزخرفية `aria-hidden`.

[أمثلة PHP وBlade](examples.ar.md#quote) · [القالب](../resources/views/components/quote.blade.php) · [الصنف](../src/Components/DgaQuote.php)

**مدخلات Blade المعلنة** · `size`, `whiteBackground`, `quoteTitle`, `author`, `authorTitle`, `avatar`, `cite`

<details>
<summary>تفاصيل المصدر وخصائص API (8)</summary>

- الاعتماديات
  - `../../utils/cn`
  - `class-variance-authority`
  - `react`
- قواعد الوسائط
  - `(forced-colors:active)`
- الحركة
  - `لا توجد`
- رموز التصميم
  - `--ddga-color-background`
  - `--ddga-color-muted`
  - `--ddga-font-size-2xl`
  - `--ddga-font-size-lg`
  - `--ddga-font-size-xl`
  - `--ddga-font-weight-medium`
  - `--ddga-font-weight-regular`
  - `--ddga-gray-50`
  - `--ddga-gray-700`
  - `--ddga-quote-mark`
  - `--ddga-quote-paragraph`
  - `--ddga-quote-tint`
  - `--ddga-radius-full`
  - `--ddga-radius-lg`
  - `--ddga-sa-800`
  - `--ddga-space-12`
  - `--ddga-space-16`
  - `--ddga-space-2`
  - `--ddga-space-4`
  - `--ddga-space-5`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`

#### Quote

- `size` · `"sm" | "lg"` · الافتراضي `'lg'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `whiteBackground` · `boolean` · الافتراضي `true`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `children` · `react.ReactNode` · الافتراضي غير محدد
  نص الاقتباس، أي الجملة المستشهد بها. يُعرض داخل `<blockquote>`.
  ربط Laravel · محتوى داخلي أو مخطط

- `quoteTitle` · `react.ReactNode` · الافتراضي غير محدد
  مقدمة اختيارية بخط عريض أعلى الاقتباس (‏SDGA «Title of quote» بحجم Display xs).
  ربط Laravel · خاصية Blade

- `author` · `react.ReactNode` · الافتراضي غير محدد
  اسم صاحب الاقتباس (‏SDGA «Author's name» بحجم Text xl ووزن medium).
  ربط Laravel · خاصية Blade

- `authorTitle` · `react.ReactNode` · الافتراضي غير محدد
  سطر ثانوي لصاحب الاقتباس، يوضح الدور أو النبذة (‏SDGA author title بحجم Text lg).
  ربط Laravel · خاصية Blade

- `avatar` · `react.ReactNode` · الافتراضي غير محدد
  وسيط الصورة الرمزية (مثل `<Avatar />`) ويُعرض بعرض 80px عند بداية صف صاحب الاقتباس. هو للزينة
  (`aria-hidden`) ولا يُعرض إلا مع الإسناد النصي.
  ربط Laravel · خاصية Blade

- `cite` · `string` · الافتراضي غير محدد
  عنوان URL للمصدر، ويُعيَّن في السمة القابلة للقراءة آليًا `cite=` على `<blockquote>`.
  ربط Laravel · خاصية Blade

</details>

<a id="radio"></a>

## زر اختيار

**حقول النماذج** · `DgaRadio` · الصنف الأساسي `Radio` · امتداد لصنف أصلي

مجموعة أزرار اختيار متاحة الوصول في React: تسمية مشتركة، نص مساعد، حالة خطأ، تخطيط أفقي، ودعم عربي. لاختيار خيار واحد من مجموعة صغيرة ظاهرة.

### إمكانية الوصول والسلوك

تملك RadioGroup تسمية المجموعة، النص المساعد، ورسالة الخطأ، لذلك يعلن قارئ الشاشة المجموعة كلها سؤالاً واحداً. ينقل مفتاح Tab التركيز إلى داخل المجموعة، وتنقله مفاتيح الأسهم بين الخيارات تبعاً لاتجاه القراءة في العربية.

يختار مفتاح Space أو Enter الخيار الذي عليه التركيز. عند وجود خطأ، تحمل المجموعة `aria-invalid`.

[أمثلة PHP وBlade](examples.ar.md#radio) · [القالب](../resources/views/components/radio.blade.php) · [الصنف](../src/Components/DgaRadio.php)

**مدخلات Blade المعلنة** · `id`, `name`, `label`, `helperText`, `error`, `errorMessage`, `disabled`, `required`, `readOnly`, `value`, `checked`, `options`, `defaultValue`, `variant`, `orientation`

<details>
<summary>تفاصيل المصدر وخصائص API (23)</summary>

- الاعتماديات
  - `../../field`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `border-color .15s,color .15s,background-color .15s`
  - `opacity .15s`
  - `none`
- رموز التصميم
  - `--ddga-color-background`
  - `--ddga-color-error`
  - `--ddga-color-focus-ring`
  - `--ddga-color-primary`
  - `--ddga-color-primary-active`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-medium`
  - `--ddga-gray-100`
  - `--ddga-gray-300`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-gray-600`
  - `--ddga-gray-700`
  - `--ddga-gray-950`
  - `--ddga-radius-full`
  - `--ddga-sa-800`
  - `--ddga-space-1`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-text-error`
  - `--ddga-text-primary`
  - `--ddga-text-tertiary`

#### Radio

- `label` · `react.ReactNode` · الافتراضي غير محدد
  التسمية الظاهرة لخيار radio، وتظهر بجانب الدائرة وترتبط بها عبر htmlFor/id.
  ربط Laravel · خاصية Blade

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `value *` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `checked` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `required` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

#### RadioGroup

- `variant` · `"primary" | "neutral"` · الافتراضي `'primary'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `orientation` · `"vertical" | "horizontal"` · الافتراضي `'vertical'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `label` · `react.ReactNode` · الافتراضي غير محدد
  تسمية المجموعة، وتظهر أعلى الصفوف وترتبط بالمجموعة عبر aria-labelledby.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `helperText` · `react.ReactNode` · الافتراضي غير محدد
  تلميح يظهر أسفل المجموعة ويُخفى عند عرض رسالة خطأ.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `errorMessage` · `react.ReactNode` · الافتراضي غير محدد
  رسالة تظهر أسفل المجموعة عندما تكون `error` صحيحة (أو عند تمرير `errorMessage` وحدها).
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `error` · `boolean` · الافتراضي غير محدد
  تعلّم المجموعة على أنها غير صالحة، فتضبط aria-invalid وتطبّق نمط الخطأ.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `readOnly` · `boolean` · الافتراضي غير محدد
  تقفل المجموعة، فتُظهر القيمة من دون السماح بتغييرها. تبقى قابلة للتركيز وتضبط aria-readonly.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `children *` · `react.ReactNode` · الافتراضي غير محدد
  عناصر `<Radio>` الأبناء.
  ربط Laravel · محتوى داخلي أو مخطط

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `name` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `form` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `required` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `disabled` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `dir` · `Direction` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `loop` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `defaultValue` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `value` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onValueChange` · `(value: string) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

</details>

<a id="rating"></a>

## تقييم

**حقول النماذج** · `DgaRating` · الصنف الأساسي `DgaControl` · واجهة مخصّصة

تقييم بالنجوم متاح الوصول في React، يصلح حقلاً للإدخال أو عرضاً للقراءة فقط: دقة نصف نجمة، أحجام، درجة العلامة، ودعم كامل للوحة المفاتيح.

### إمكانية الوصول والسلوك

يحمل التقييم التفاعلي الدور `slider`. تغير مفاتيح الأسهم الدرجة، وينقلها مفتاحا Home وEnd إلى الطرفين. يعلن `aria-valuetext` القيمة مع تسميتها. يعرض التقييم للقراءة فقط صورةً باسم متاح، ليعلنه قارئ الشاشة دون أن يقبل التركيز.

أعط الأداة اسماً عبر `label` أو `aria-label`، واستخدم رسالة الخطأ لشرح التقييم الناقص.

[أمثلة PHP وBlade](examples.ar.md#rating) · [القالب](../resources/views/components/rating.blade.php) · [الصنف](../src/Components/DgaRating.php)

**مدخلات Blade المعلنة** · `id`, `name`, `label`, `helperText`, `error`, `errorMessage`, `size`, `tone`, `max`, `value`, `defaultValue`, `allowHalf`, `disabled`, `readOnly`, `form`, `icon`, `formatValueText`, `required`

<details>
<summary>تفاصيل المصدر وخصائص API (21)</summary>

- الاعتماديات
  - `../../field`
  - `../../hooks/useFormReset`
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `react`
- قواعد الوسائط
  - `(forced-colors:active)`
- الحركة
  - `لا توجد`
- رموز التصميم
  - `--ddga-color-border`
  - `--ddga-color-error`
  - `--ddga-color-muted`
  - `--ddga-color-primary`
  - `--ddga-color-ring`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-medium`
  - `--ddga-gold-600`
  - `--ddga-radius-full`
  - `--ddga-radius-sm`
  - `--ddga-rating-color`
  - `--ddga-rating-disc`
  - `--ddga-rating-empty`
  - `--ddga-space-1`
  - `--ddga-text-primary`

#### Rating

- `size` · `"sm" | "md" | "lg"` · الافتراضي `'md'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `value` · `number` · الافتراضي غير محدد
  القيمة المتحكَّم بها (من 0 إلى max). يُسمح بزيادات قدرها `.5` عند تفعيل `allowHalf`.
  ربط Laravel · خاصية Blade

- `defaultValue` · `number` · الافتراضي غير محدد
  القيمة الأولية غير المتحكَّم بها. القيمة الافتراضية هي 0.
  ربط Laravel · خاصية Blade

- `onValueChange` · `(value: number) => void` · الافتراضي غير محدد
  يُطلَق مع التقييم المختار.
  ربط Laravel · حدث DOM `dga-change`

- `max` · `number` · الافتراضي `5`
  عدد النجوم. القيمة الافتراضية هي 5.
  ربط Laravel · خاصية Blade

- `allowHalf` · `boolean` · الافتراضي `false`
  السماح بدقة نصف نجمة (`.5`).
  ربط Laravel · خاصية Blade

- `readOnly` · `boolean` · الافتراضي `false`
  للعرض فقط، دون تفاعل، ويُكشف لقارئ الشاشة باعتباره `role="img"`.
  ربط Laravel · خاصية Blade

- `disabled` · `boolean` · الافتراضي `false`
  غير تفاعلي وبمظهر باهت.
  ربط Laravel · خاصية Blade

- `name` · `string` · الافتراضي غير محدد
  يرسل القيمة بهذا الاسم في النماذج الأصلية (`FormData`) كسلسلة رقمية مثل `"4"` أو `"3.5"`. يرسل التقييم
  غير المحدد `"0"`، ولا يرسل الحقل المعطّل أي قيمة.
  ربط Laravel · خاصية Blade

- `form` · `string` · الافتراضي غير محدد
  يربط الإدخال المخفي بـ`<form>` عبر المعرّف، مثل السمة الأصلية `form`.
  ربط Laravel · خاصية Blade

- `label` · `react.ReactNode` · الافتراضي غير محدد
  تسمية الحقل الظاهرة.
  ربط Laravel · خاصية Blade

- `helperText` · `react.ReactNode` · الافتراضي غير محدد
  تلميح يظهر أسفل الحقل ويُخفى أثناء عرض رسالة خطأ.
  ربط Laravel · خاصية Blade

- `errorMessage` · `react.ReactNode` · الافتراضي غير محدد
  الرسالة التي تظهر أسفل الحقل عند ضبط `error` على `true`.
  ربط Laravel · خاصية Blade

- `error` · `boolean` · الافتراضي غير محدد
  علّم الحقل على أنه غير صالح: يضبط `aria-invalid` ويطبق تنسيق الخطأ.
  ربط Laravel · خاصية Blade

- `tone` · `"default" | "brand"` · الافتراضي `'default'`
  محور النمط في SDGA. القيمة `default` بالذهبي، والقيمة `brand` بالأخضر السعودي. أعد تلوينه لكل مثيل عبر
  متغير CSS `--ddga-rating-color`.
  ربط Laravel · خاصية Blade

- `icon` · `react.ReactNode` · الافتراضي غير محدد
  الرمز المعروض بدل النجمة الافتراضية (مثل القلب). يُستخدم في طبقتي الفارغ والممتلئ، وتأتي ألوان التعبئة
  والفراغ من CSS، لذلك مرّر أيقونة تستخدم `currentColor`. الافتراضي هو نجمة SDGA.
  ربط Laravel · خاصية Blade

- `formatValueText` · `(value: number, max: number) => string` · الافتراضي غير محدد
  يبني نص القيمة القابل للوصول أو التسمية للقراءة فقط. القيمة الافتراضية هي `"{value} out of {max}
  stars"`. تجاوزها للتعريب.
  ربط Laravel · خاصية Blade

- `id` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `className` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

- `aria-label` · `string` · الافتراضي غير محدد
  تعريف قيمة نصية تسمّي العنصر الحالي.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

- `aria-labelledby` · `string` · الافتراضي غير محدد
  تحديد العنصر أو العناصر التي تسمّي العنصر الحالي.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

</details>

<a id="saudi-riyal"></a>

## الريال السعودي

**عرض البيانات** · `DgaSaudiRiyal` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

مكون SaudiRiyal في React يعرض رمز الريال الرسمي بتنسيق مبالغ متوافق مع SDGA: موضع ثابت للرمز، إشارة سالب صحيحة في الاتجاه من اليمين إلى اليسار، أرقام، ودرجات.

### إمكانية الوصول والسلوك

يقرأ قارئ الشاشة المبلغ من نص مخفي بصرياً يذكر القيمة والعملة، ويحمل رمز الريال `aria-hidden`. تبقى الأرقام من اليسار إلى اليمين في التخطيطات العربية، وتبقى إشارة السالب في الجهة الصحيحة.

يرث المكون حجم الخط من النص المحيط، لذلك يتناسب معه.

[أمثلة PHP وBlade](examples.ar.md#saudi-riyal) · [القالب](../resources/views/components/saudi-riyal.blade.php) · [الصنف](../src/Components/DgaSaudiRiyal.php)

**مدخلات Blade المعلنة** · `value`, `size`, `tone`, `decimals`, `numerals`, `currencyLabel`, `locale`, `symbolOnly`, `appearance`

<details>
<summary>تفاصيل المصدر وخصائص API (11)</summary>

- الاعتماديات
  - `../../providers/DgaContext`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(forced-colors:active)`
- الحركة
  - `لا توجد`
- رموز التصميم
  - `--ddga-alpha-white-90`
  - `--ddga-color-background`
  - `--ddga-color-error`
  - `--ddga-color-error-foreground`
  - `--ddga-color-primary`
  - `--ddga-color-primary-foreground`
  - `--ddga-color-success-foreground`
  - `--ddga-font-size-2xl`
  - `--ddga-font-size-2xs`
  - `--ddga-font-size-base`
  - `--ddga-font-size-display-sm`
  - `--ddga-font-size-lg`
  - `--ddga-font-size-sm`
  - `--ddga-font-size-xl`
  - `--ddga-font-size-xs`
  - `--ddga-radius-full`
  - `--ddga-success-700`
  - `--ddga-text-brand`
  - `--ddga-text-error`
  - `--ddga-text-secondary`
  - `--ddga-text-success`

#### SaudiRiyal

- `size` · `"sm" | "lg" | "base" | "xs" | "xl" | "2xl" | "3xl" | "2xs"` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `tone` · `"default" | "error" | "success" | "inverted" | "brand" | "muted"` · الافتراضي `'default'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `value` · `string | number` · الافتراضي غير محدد
  المبلغ. إذا كان من النوع `number` فيُنسَّق باستخدام فواصل التجميع و`decimals` و`numerals`. تُعرَض القيمة
  النصية كما هي، مثل "123 million".
  ربط Laravel · خاصية Blade

- `decimals` · `number` · الافتراضي غير محدد
  عدد الأرقام العشرية الثابتة (مثل `2` → هللات). احذفها لاستخدام افتراضي اللغة المحلية. ينطبق على الأرقام
  فقط.
  ربط Laravel · خاصية Blade

- `numerals` · `Numerals` · الافتراضي `'latn' (matches SDGA examples); \`'auto'\` follows the locale.`
  نظام الأرقام المستخدم عند عرض قيمة رقمية في `value`.
  ربط Laravel · خاصية Blade

- `currencyLabel` · `react.ReactNode` · الافتراضي غير محدد
  اسم العملة الذي يقرأه قارئ الشاشة بعد المبلغ. القيمة الافتراضية هي «Saudi Riyal» مترجمة حسب اللغة.
  ربط Laravel · خاصية Blade

- `asChild` · `boolean` · الافتراضي `false`
  دمج الخصائص في عنصر ابن واحد (مثل `<a>`) بدلًا من `<span>`. يبقى المحتوى صادرًا من `value`.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `children` · `react.ReactNode` · الافتراضي غير محدد
  المحتوى الممرَّر عندما لا تكون `value` موجودة (يُتجاهل في نمط `asChild` حيث يكون الابن هو العنصر
  الحاوي).
  ربط Laravel · محتوى داخلي أو مخطط

#### SaudiRiyalSymbol

- `size` · `"sm" | "lg" | "base" | "xs" | "xl" | "2xl" | "3xl" | "2xs"` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `tone` · `"default" | "error" | "success" | "inverted" | "brand" | "muted"` · الافتراضي `'default'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `appearance` · `"plain" | "coin"` · الافتراضي `'plain'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

</details>

<a id="scroll-area"></a>

## منطقة تمرير

**التنقّل** · `DgaScrollArea` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

منطقة تمرير في React بأشرطة تمرير منسقة في كل المتصفحات، للمحور العمودي أو الأفقي أو كليهما. تحتاج إلى أبعاد محددة كما في overflow الأصلي، وتقبل التمرير بلوحة المفاتيح حين تحمل اسماً.

### إمكانية الوصول والسلوك

مرر `aria-label` أو `aria-labelledby` لتسمية المنطقة. عندها يقبل منفذ العرض التركيز، ويمرره مستخدم لوحة المفاتيح بمفاتيح الأسهم.

أشرطة التمرير المخصصة بصرية فقط. يبقى محتوى المنطقة في ترتيب القراءة الطبيعي.

[أمثلة PHP وBlade](examples.ar.md#scroll-area) · [القالب](../resources/views/components/scroll-area.blade.php) · [الصنف](../src/Components/DgaScrollArea.php)

**مدخلات Blade المعلنة** · `orientation`, `label`, `height`, `type`, `scrollHideDelay`, `viewportProps`

<details>
<summary>تفاصيل المصدر وخصائص API (8)</summary>

- الاعتماديات
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
- قواعد الوسائط
  - `(forced-colors:active)`
  - `(prefers-reduced-motion:reduce)`
- الحركة
  - `opacity .16s`
  - `none`
- رموز التصميم
  - `--ddga-color-ring`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-radius-full`
  - `--ddga-scroll-area-size`
  - `--ddga-scroll-area-thumb`
  - `--ddga-scroll-area-thumb-hover`
  - `--ddga-space-0-5`

#### ScrollArea

- `orientation` · `ScrollAreaOrientation` · الافتراضي `'vertical'`
  أشرطة التمرير التي ستُعرض. القيمة الافتراضية هي `'vertical'`.
  ربط Laravel · خاصية Blade

- `viewportRef` · `react.Ref<HTMLDivElement>` · الافتراضي غير محدد
  مرجع إلى نافذة العرض القابلة للتمرير، ويُستخدم للتمرير البرمجي.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `viewportProps` · `Omit<react.DetailedHTMLProps<react.HTMLAttributes<HTMLDivElement>, HTMLDivElement>, "ref">` · الافتراضي غير محدد
  خصائص إضافية تُمرَّر إلى عنصر نافذة العرض (استخدم `viewportRef` للمرجع). لإزالة نقطة التوقف الإضافية عند
  كون المحتوى الممرَّر قابلًا للتركيز بالكامل (مثل قائمة روابط)، مرّر `viewportProps={{ tabIndex: -1 }}`.
  ربط Laravel · خاصية Blade

- `aria-label` · `string` · الافتراضي غير محدد
  تسمية منطقة التمرير. يظهر تحذير (في وضع التطوير فقط) إذا لم تُضبط هذه التسمية ولا `aria-labelledby`.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

- `aria-labelledby` · `string` · الافتراضي غير محدد
  تحديد العنصر أو العناصر التي تسمّي العنصر الحالي.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

- `type` · `ScrollAreaType` · الافتراضي `'hover'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `dir` · `Direction` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

- `scrollHideDelay` · `number` · الافتراضي `600`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

</details>

<a id="search-box"></a>

## مربع بحث

**حقول النماذج** · `DgaSearchBox` · الصنف الأساسي `TextInput` · امتداد لصنف أصلي

حقل بحث في React مبني على TextInput: عدسة، بحث صوتي، زر مسح، وEnter للبحث. يناسب التصفية الحية وصفحات البحث الكاملة.

### إمكانية الوصول والسلوك

يحتفظ الحقل بتسمية ظاهرة أو `aria-label`، وأيقونة العدسة زخرفية. ينفذ مفتاح Enter البحث، ويمسح مفتاح Escape الحقل. زرا المسح والبحث الصوتي زران حقيقيان بأسماء متاحة.

عند التصفية الحية، أعلن عدد النتائج في منطقة حية ليحصل مستخدم قارئ الشاشة على تغذية راجعة.

[أمثلة PHP وBlade](examples.ar.md#search-box) · [القالب](../resources/views/components/search-box.blade.php) · [الصنف](../src/Components/DgaSearchBox.php)

**مدخلات Blade المعلنة** · `id`, `name`, `label`, `helperText`, `helperIcon`, `placeholder`, `value`, `defaultValue`, `error`, `errorMessage`, `size`, `variant`, `required`, `disabled`, `readOnly`, `clearLabel`, `clearable`, `voiceSearch`, `voiceLabel`

<details>
<summary>تفاصيل المصدر وخصائص API (14)</summary>

- الاعتماديات
  - `../../internal/icons`
  - `../../utils/cn`
  - `../Button`
  - `../TextInput`
  - `react`
- قواعد الوسائط
  - `موروثة`
- الحركة
  - `لا توجد`
- رموز التصميم
  - `--ddga-font-size-base`
  - `--ddga-gray-700`
  - `--ddga-text-tertiary`

#### SearchBox

- `size` · `"md" | "lg"` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `variant` · `"default" | "filled-lighter" | "filled-darker"` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `label` · `react.ReactNode` · الافتراضي غير محدد
  تسمية الحقل المرئية، وتُربط بالإدخال تلقائيًا عبر `htmlFor`/`id`.
  ربط Laravel · خاصية Blade

- `helperText` · `react.ReactNode` · الافتراضي غير محدد
  تلميح يظهر أسفل الحقل ويُخفى أثناء عرض رسالة خطأ.
  ربط Laravel · خاصية Blade

- `helperIcon` · `react.ReactNode` · الافتراضي غير محدد
  أيقونة بحجم 16px قبل `helperText` (‏SDGA «Swap Helper Icon»). القيمة الافتراضية هي دائرة المساعدة من
  SDGA.
  ربط Laravel · خاصية Blade

- `errorMessage` · `react.ReactNode` · الافتراضي غير محدد
  الرسالة التي تظهر أسفل الحقل عند ضبط `error` على `true`.
  ربط Laravel · خاصية Blade

- `error` · `boolean` · الافتراضي غير محدد
  علّم الحقل على أنه غير صالح: يضبط `aria-invalid` ويطبق تنسيق الخطأ.
  ربط Laravel · خاصية Blade

- `onSearch` · `(value: string) => void` · الافتراضي غير محدد
  يُطلَق عند الضغط على Enter مع سلسلة الاستعلام الحالية.
  ربط Laravel · حدث DOM `dga-search`

- `voiceSearch` · `boolean` · الافتراضي `true`
  إظهار ميكروفون البحث الصوتي من SDGA عندما يكون الحقل فارغًا. القيمة الافتراضية هي `true`.
  ربط Laravel · خاصية Blade

- `onVoiceSearch` · `(value: string) => void` · الافتراضي غير محدد
  يُطلَق عند تفعيل ميكروفون البحث الصوتي، مع الاستعلام الحالي.
  ربط Laravel · حدث DOM `dga-voice-search`

- `onClear` · `() => void` · الافتراضي غير محدد
  يُطلَق عند مسح الحقل (بزر المسح أو Escape).
  ربط Laravel · حدث DOM `dga-clear`

- `clearable` · `boolean` · الافتراضي `true`
  إظهار زر المسح (×) عندما تكون للقيمة قيمة. القيمة الافتراضية هي `true`.
  ربط Laravel · خاصية Blade

- `clearLabel` · `string` · الافتراضي `'Clear search'`
  تسمية قابلة للوصول لزر مسح البحث. القيمة الافتراضية هي `'Clear search'`.
  ربط Laravel · خاصية Blade

- `voiceLabel` · `string` · الافتراضي `'Search by voice'`
  تسمية قابلة للوصول لميكروفون البحث الصوتي. القيمة الافتراضية هي `'Search by voice'`.
  ربط Laravel · خاصية Blade

</details>

<a id="second-nav-header"></a>

## شريط التنقل الثانوي

**هيكل التطبيق** · `DgaSecondNavHeader` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

روابط فرعية خاصة بالخدمة.

### إمكانية الوصول والسلوك

يستخدم شريط التنقل الثانوي معلماً دلالياً وروابط قابلة للتركيز. حدّد الرابط الحالي عبر `aria-current` وحافظ على ترتيب القراءة.

[أمثلة PHP وBlade](examples.ar.md#second-nav-header) · [القالب](../resources/views/components/second-nav-header.blade.php) · [الصنف](../src/Components/DgaSecondNavHeader.php)

**مدخلات Blade المعلنة** · `items`, `actions`, `fullWidth`, `divider`, `background`

<details>
<summary>تفاصيل المصدر وخصائص API (4)</summary>

- الاعتماديات
  - `../../utils/cn`
  - `class-variance-authority`
  - `react`
- قواعد الوسائط
  - `(forced-colors:active)`
- الحركة
  - `لا توجد`
- رموز التصميم
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-color-primary`
  - `--ddga-color-primary-foreground`
  - `--ddga-font-size-base`
  - `--ddga-font-weight-regular`
  - `--ddga-layout-container-max`
  - `--ddga-layout-container-padding`
  - `--ddga-space-1`
  - `--ddga-space-1-5`
  - `--ddga-space-4`
  - `--ddga-text-secondary`

#### SecondNavHeader

- `background` · `"primary" | "default"` · الافتراضي `'default'`
  نمط SDGA: `gray-100` هو `default`، و`primary` أخضر بنص أبيض (مرّر `onColor` إلى أزرار الإجراء).
  ربط Laravel · خاصية Blade

- `fullWidth` · `boolean` · الافتراضي غير محدد
  السماح للمحتوى بالامتداد من الحافة إلى الحافة بدل حاوية مركزية بعرض 1280px، كما يحدث في `Header`.
  ربط Laravel · خاصية Blade

- `divider` · `boolean` · الافتراضي `true`
  رسم فاصل سفلي بسماكة 1px (‏SDGA «Show divider»). القيمة الافتراضية هي `true`.
  ربط Laravel · خاصية Blade

#### SecondNavHeaderActions

سمات العنصر والمحتوى الداخلي.

#### SecondNavHeaderItem

- `icon` · `react.ReactNode` · الافتراضي غير محدد
  أيقونة أمامية بحجم 24px (‏SDGA «sub-header-Item»). للزينة.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### SecondNavHeaderItems

سمات العنصر والمحتوى الداخلي.

</details>

<a id="select"></a>

## قائمة اختيار

**حقول النماذج** · `DgaSelect` · الصنف الأساسي `Select` · امتداد لصنف أصلي

حقل اختيار مفرد متاح الوصول في React مبني على Radix، مع تسمية، نص مساعد، حالة خطأ، نص نائب، وخيارات معطلة. يرث الوضع الداكن والاتجاه من اليمين إلى اليسار.

### إمكانية الوصول والسلوك

المشغل زر مرتبط بالتسمية `label` الظاهرة، ويفتح قائمة listbox بتنقل لوحة المفاتيح من Radix. تنقل مفاتيح الأسهم التركيز بين الخيارات، وتنقله الكتابة إلى الخيار المطابق. يختار مفتاح Enter الخيار، ويغلق مفتاح Escape القائمة.

يعلن قارئ الشاشة النص المساعد والخطأ عبر `aria-describedby` و`aria-invalid`. تظهر القائمة المفتوحة داخل بوابة المزود، لذلك ترث الاتجاه والوضع الداكن.

[أمثلة PHP وBlade](examples.ar.md#select) · [القالب](../resources/views/components/select.blade.php) · [الصنف](../src/Components/DgaSelect.php)

**مدخلات Blade المعلنة** · `id`, `name`, `label`, `helperText`, `helperIcon`, `leadingIcon`, `error`, `errorMessage`, `required`, `disabled`, `readOnly`, `size`, `variant`, `options`, `multiple`, `value`, `defaultValue`, `open`, `defaultOpen`, `emptyOption`, `placeholder`, `searchable`, `emptyMessage`, `searchPlaceholder`, `form`, `autoComplete`

<details>
<summary>تفاصيل المصدر وخصائص API (28)</summary>

- الاعتماديات
  - `../../field`
  - `../../internal/icons`
  - `../../providers/DgaContext`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `border-color .15s,box-shadow .15s`
  - `rotate .15s`
  - `none`
- رموز التصميم
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-error`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-color-ring`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-medium`
  - `--ddga-radius-md`
  - `--ddga-radius-sm`
  - `--ddga-shadow-md`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-space-8`
  - `--ddga-text-brand`
  - `--ddga-text-error`
  - `--ddga-text-placeholder`
  - `--ddga-text-primary`
  - `--ddga-text-tertiary`
  - `--ddga-z-popover`

#### Select

- `size` · `"sm" | "md"` · الافتراضي `'md'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `label` · `react.ReactNode` · الافتراضي غير محدد
  التسمية الظاهرة أعلى المشغّل، وترتبط به عبر `htmlFor`/`id`.
  ربط Laravel · خاصية Blade

- `helperText` · `react.ReactNode` · الافتراضي غير محدد
  تلميح يظهر أسفل المشغل. يُخفى أثناء عرض رسالة خطأ.
  ربط Laravel · خاصية Blade

- `errorMessage` · `react.ReactNode` · الافتراضي غير محدد
  رسالة تظهر أسفل المشغل عندما تكون `error` مساوية لـ `true`.
  ربط Laravel · خاصية Blade

- `error` · `boolean` · الافتراضي غير محدد
  علّم الحقل على أنه غير صالح: يضبط `aria-invalid` ويطبق تنسيق الخطأ.
  ربط Laravel · خاصية Blade

- `placeholder` · `react.ReactNode` · الافتراضي غير محدد
  نص بديل يظهر في المشغّل عند عدم اختيار قيمة.
  ربط Laravel · خاصية Blade

- `emptyOption` · `react.ReactNode` · الافتراضي غير محدد
  تسمية خيار أول تعني «لا قيمة» (`None` أو `All`). تُحوّل إلى `""` في `value` و`defaultValue`
  و`onValueChange` وقيمة النموذج المُرسلة، وتكون محددة افتراضيًا.
  ربط Laravel · خاصية Blade

- `children *` · `react.ReactNode` · الافتراضي غير محدد
  عناصر `<SelectItem>` الأبناء التي تُعرض داخل لوحة القائمة المنسدلة.
  ربط Laravel · محتوى داخلي أو مخطط

- `id` · `string` · الافتراضي غير محدد
  معرّف يمرّره المستهلك للمشغّل، مع استخدام معرّف مُولَّد عند عدم تمريره.
  ربط Laravel · خاصية Blade

- `className` · `string` · الافتراضي غير محدد
  تُمرَّر إلى المشغّل (وهو عنصر التحكّم القابل للتركيز).
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

- `aria-label` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

- `aria-labelledby` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

- `open` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `defaultOpen` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `onOpenChange` · `(open: boolean) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · حدث DOM `dga-open-change`

- `name` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `autoComplete` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `disabled` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `required` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `form` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `value` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `defaultValue` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `onValueChange` · `(value: string) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · حدث DOM `dga-change`

#### SelectItem

- `children *` · `react.ReactNode` · الافتراضي غير محدد
  التسمية الظاهرة لهذا العنصر.
  ربط Laravel · محتوى داخلي أو مخطط

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `value *` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `disabled` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `textValue` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

</details>

<a id="sidebar"></a>

## شريط جانبي

**هيكل التطبيق** · `DgaSidebar` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

شريط جانبي للتطبيقات في React: مجموعات، قوائم، قوائم فرعية، شارات، وشريط أيقونات قابلة للطي على سطح المكتب. يتحول الشريط إلى درج في الجوال، وينعكس جانبه في الاتجاه من اليمين إلى اليسار.

### إمكانية الوصول والسلوك

تعرض القوائم عناصرها في قوائم HTML من الأزرار والروابط، ويحمل العنصر النشط `aria-current`. تحمل المجموعات القابلة للطي `aria-expanded`. عند الطي إلى شريط الأيقونات، يعرض كل عنصر تلميحاً لتبقى التسمية متاحة.

للمشغل اسم متاح. يوفر `SidebarProvider` اختصار لوحة مفاتيح تضبطه بـ `keyboardShortcut`. في الجوال، يفتح الشريط درجاً يحصر التركيز.

[أمثلة PHP وBlade](examples.ar.md#sidebar) · [القالب](../resources/views/components/sidebar.blade.php) · [الصنف](../src/Components/DgaSidebar.php)

**مدخلات Blade المعلنة** · `items`, `title`, `footer`, `side`, `collapsible`, `variant`, `defaultOpen`, `open`, `mobileBreakpoint`, `keyboardShortcut`, `size`

<details>
<summary>تفاصيل المصدر وخصائص API (22)</summary>

- الاعتماديات
  - `../../hooks/useDir`
  - `../../internal/default-labels`
  - `../../internal/icons`
  - `../../utils/cn`
  - `../Drawer`
  - `../Skeleton`
  - `../Tooltip`
  - `./SidebarContext`
  - `./useIsMobile`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(forced-colors:active)`
  - `(prefers-reduced-motion:reduce)`
- الحركة
  - `inline-size .25s cubic-bezier(.4,0,.2,1)`
  - `padding-inline .25s cubic-bezier(.4,0,.2,1)`
  - `block-size .25s cubic-bezier(.4,0,.2,1),opacity .15s`
  - `opacity .15s`
  - `background-color .12s,color .12s,padding-inline .25s cubic-bezier(.4,0,.2,1)`
  - `color .12s`
  - `background-color .12s,color .12s`
  - `none`
- رموز التصميم
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-muted`
  - `--ddga-color-ring`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-medium`
  - `--ddga-font-weight-semibold`
  - `--ddga-radius-full`
  - `--ddga-radius-md`
  - `--ddga-radius-sm`
  - `--ddga-shadow-md`
  - `--ddga-shadow-sm`
  - `--ddga-sidebar-width`
  - `--ddga-sidebar-width-icon`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-text-brand`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`
  - `--ddga-text-tertiary`

#### Sidebar

- `variant` · `"sidebar" | "floating" | "inset"` · الافتراضي `'sidebar'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `collapsible` · `"icon" | "none" | "offcanvas"` · الافتراضي `'icon'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `side` · `"start" | "end"` · الافتراضي `'start'`
  الجانب المنطقي، وينعكس مع dir. القيمة الافتراضية هي `start`.
  ربط Laravel · خاصية Blade

#### SidebarContent

سمات العنصر والمحتوى الداخلي.

#### SidebarFooter

سمات العنصر والمحتوى الداخلي.

#### SidebarGroup

سمات العنصر والمحتوى الداخلي.

#### SidebarGroupAction

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### SidebarGroupContent

سمات العنصر والمحتوى الداخلي.

#### SidebarGroupLabel

سمات العنصر والمحتوى الداخلي.

#### SidebarHeader

سمات العنصر والمحتوى الداخلي.

#### SidebarInset

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `scrollable` · `boolean` · الافتراضي غير محدد
  موجود للتوافق. منذ الإصدار 1.5.0 أصبحت قيمة inset دائمًا منطقة التمرير الرأسية للهيكل، لذلك لا يؤثر هذا
  الخيار. عند وجود ترويسة ثابتة لا يمرر فيها إلا الجسم، ضع منطقة تمرير داخل inset (راجع قصة App shell).
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### SidebarMenu

سمات العنصر والمحتوى الداخلي.

#### SidebarMenuAction

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `showOnHover` · `boolean` · الافتراضي غير محدد
  إظهار الإجراء عند تمرير المؤشر أو التركيز على الصف فقط (يقوده CSS).
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### SidebarMenuBadge

سمات العنصر والمحتوى الداخلي.

#### SidebarMenuButton

- `size` · `"sm" | "md" | "lg"` · الافتراضي `'md'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `isActive` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `tooltip` · `react.ReactNode` · الافتراضي غير محدد
  محتوى التلميح الذي يظهر فقط عند طي السكة (على سطح المكتب).
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### SidebarMenuItem

سمات العنصر والمحتوى الداخلي.

#### SidebarMenuSkeleton

- `showIcon` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### SidebarMenuSub

سمات العنصر والمحتوى الداخلي.

#### SidebarMenuSubButton

- `size` · `"sm" | "md"` · الافتراضي `'md'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `isActive` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### SidebarMenuSubItem

سمات العنصر والمحتوى الداخلي.

#### SidebarProvider

- `defaultOpen` · `boolean` · الافتراضي `true`
  الحالة الأولية غير المتحكَّم بها على سطح المكتب. القيمة الافتراضية هي true (موسعة).
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `open` · `boolean` · الافتراضي غير محدد
  حالة الفتح المتحكَّم بها على سطح المكتب.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onOpenChange` · `(open: boolean) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `mobileBreakpoint` · `number` · الافتراضي `768`
  عرض نافذة العرض (بالبكسل) الذي تبدأ تحته Drawer الخاصة بالهاتف المحمول. القيمة الافتراضية هي 768.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `keyboardShortcut` · `boolean` · الافتراضي `true`
  تسجيل Cmd/Ctrl+B للتبديل. القيمة الافتراضية هي true.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### SidebarRail

سمات العنصر والمحتوى الداخلي.

#### SidebarSeparator

سمات العنصر والمحتوى الداخلي.

#### SidebarTrigger

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

</details>

<a id="skeleton"></a>

## هيكل تحميل

**التنبيهات وحالات الانتظار** · `DgaSkeleton` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

عنصر نائب في React يحاكي شكل المحتوى أثناء التحميل: أسطر نص ودوائر وبطاقات وأشكال مضمنة، بلمعان يحترم تفضيل تقليل الحركة.

### إمكانية الوصول والسلوك

يخفي `aria-hidden` مكون Skeleton عن قارئ الشاشة. علّم سطح التحميل بـ `aria-busy="true"`، وأعلن الاكتمال عبر منطقة حية عند وصول المحتوى.

تتعطل حركة اللمعان حين يفضل المستخدم تقليل الحركة.

[أمثلة PHP وBlade](examples.ar.md#skeleton) · [القالب](../resources/views/components/skeleton.blade.php) · [الصنف](../src/Components/DgaSkeleton.php)

**مدخلات Blade المعلنة** · `shape`, `animation`, `width`, `height`

<details>
<summary>تفاصيل المصدر وخصائص API (4)</summary>

- الاعتماديات
  - `../../utils/cn`
  - `class-variance-authority`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `1.6s ease-in-out infinite alternate ddga-skeleton-shimmer`
  - `none`
- رموز التصميم
  - `--ddga-gray-200`
  - `--ddga-gray-300`
  - `--ddga-gray-400`
  - `--ddga-radius-full`
  - `--ddga-radius-lg`
  - `--ddga-radius-md`
  - `--ddga-radius-sm`

#### Skeleton

- `shape` · `"circle" | "text" | "square" | "rectangle"` · الافتراضي `'text'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `animation` · `"none" | "shimmer"` · الافتراضي `'shimmer'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `width` · `string | number` · الافتراضي غير محدد
  تجاوز عرض مضمّن (أي طول CSS صالح، مثل `"60%"` أو `200` أو `"4rem"`). القيم الافتراضية: `text` → `100%`،
  و`rectangle` → `100%`، و`circle`/`square` → `40px`.
  ربط Laravel · خاصية Blade

- `height` · `string | number` · الافتراضي غير محدد
  تجاوز ارتفاع مضمّن. القيم الافتراضية: `text` → `1em` (يتبع line-height، نحو SDGA Line 22/14)،
  و`rectangle` → `40px` (= SDGA Large)، و`circle`/`square` → يطابق `width` (نسبة أبعاد 1).
  ربط Laravel · خاصية Blade

</details>

<a id="slideout-menu"></a>

## قائمة منزلقة

**النوافذ المنبثقة** · `DgaSlideoutMenu` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

لوحة تنقل منزلقة في React برأس وعناصر مجمعة وروابط الصفحة الحالية وتذييل، بدلالات nav وقوائم حقيقية. ينعكس الجانب في الاتجاه من اليمين إلى اليسار.

### إمكانية الوصول والسلوك

تعرض اللوحة عنصر `<nav>` بقائمة روابط حقيقية، لذا يعرضها قارئ الشاشة معلماً للتنقل. يحمل عنصر الصفحة الحالية `aria-current="page"`، وتستخدم الفواصل `role="separator"`.

لزر الإغلاق والمشغل أسماء متاحة. تفتح اللوحة من بداية السطر لتطابق اتجاه القراءة.

[أمثلة PHP وBlade](examples.ar.md#slideout-menu) · [القالب](../resources/views/components/slideout-menu.blade.php) · [الصنف](../src/Components/DgaSlideoutMenu.php)

**مدخلات Blade المعلنة** · `items`, `side`, `background`, `modal`, `trigger`, `title`, `description`, `icon`, `footer`, `showCloseButton`, `closeLabel`, `open`, `defaultOpen`, `sidebarButton`, `headerButton`, `disabled`, `id`

<details>
<summary>تفاصيل المصدر وخصائص API (30)</summary>

- الاعتماديات
  - `../../internal/default-labels`
  - `../../internal/icons`
  - `../../internal/nested-layer`
  - `../../providers/DgaContext`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `transform .15s`
  - `none`
- رموز التصميم
  - `--ddga-alpha-white-10`
  - `--ddga-color-background`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-font-size-base`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-bold`
  - `--ddga-font-weight-regular`
  - `--ddga-font-weight-semibold`
  - `--ddga-gray-100`
  - `--ddga-gray-200`
  - `--ddga-gray-300`
  - `--ddga-gray-50`
  - `--ddga-gray-700`
  - `--ddga-gray-800`
  - `--ddga-radius-full`
  - `--ddga-radius-sm`
  - `--ddga-sa-400`
  - `--ddga-sa-50`
  - `--ddga-space-1`
  - `--ddga-space-10`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-text-brand`
  - `--ddga-text-primary`
  - `--ddga-text-tertiary`
  - `--ddga-z-modal`
  - `--ddga-z-overlay`

#### SlideoutMenu

- `children` · `ReactNode` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · محتوى داخلي أو مخطط

- `open` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `defaultOpen` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `onOpenChange` · `(open: boolean) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · حدث DOM `dga-open-change`

- `modal` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · [سلوك النافذة](overlays.ar.md) · `modal()`

#### SlideoutMenuBody

سمات العنصر والمحتوى الداخلي.

#### SlideoutMenuClose

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### SlideoutMenuContent

- `side` · `"start" | "end"` · الافتراضي `'start'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `background` · `"white" | "gray"` · الافتراضي `'gray'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `forceMount` · `true` · الافتراضي غير محدد
  يُستخدم لفرض الإبقاء على التركيب عند الحاجة إلى تحكم أكبر. يفيد عند التحكم في الحركة باستخدام مكتبات
  الحركة في React.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onOpenAutoFocus` · `(event: Event) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند ضبط التركيز تلقائيًا أثناء الفتح. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onCloseAutoFocus` · `(event: Event) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند ضبط التركيز تلقائيًا أثناء الإغلاق. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `deferPointerDownOutside` · `boolean` · الافتراضي غير محدد
  عند ضبط القيمة `true`، ينتظر حدث `'pointerdown'` خارج العنصر ذي الطبقات حدث النقر قبل الإرسال، مما يتيح
  لكود خارجي إيقاف انتشار الأحداث اللاحقة وإلغاء الإغلاق.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onEscapeKeyDown` · `(event: KeyboardEvent) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند ضغط مفتاح Escape. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onPointerDownOutside` · `(event: PointerDownOutsideEvent) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند وقوع حدث `pointerdown` خارج `DismissableLayer`. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onFocusOutside` · `(event: FocusOutsideEvent) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند انتقال التركيز خارج `DismissableLayer`. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onInteractOutside` · `(event: PointerDownOutsideEvent | FocusOutsideEvent) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند وقوع تفاعل خارج `DismissableLayer`. يحدث ذلك تحديدًا عند وقوع `pointerdown` خارجها
  أو انتقال التركيز خارجها. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### SlideoutMenuDescription

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### SlideoutMenuFooter

سمات العنصر والمحتوى الداخلي.

#### SlideoutMenuGroup

- `label` · `react.ReactNode` · الافتراضي غير محدد
  عنوان القسم المعروض أعلى القائمة (‏SDGA «Group Label»).
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### SlideoutMenuHeader

- `icon` · `react.ReactNode` · الافتراضي غير محدد
  أيقونة مميزة اختيارية، تظهر داخل دائرة ملوّنة بلون العلامة التجارية بحجم 32px قبل العنوان.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `showCloseButton` · `boolean` · الافتراضي `true`
  إظهار زر الإغلاق (X). القيمة الافتراضية هي `true`.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `closeLabel` · `string` · الافتراضي غير محدد
  تسمية aria مترجمة لزر الإغلاق. القيمة الافتراضية `"Close"`، أو `"إغلاق"` عندما تكون لغة DgaProvider
  عربية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### SlideoutMenuItem

- `asChild` · `boolean` · الافتراضي غير محدد
  اعرض العنصر كعنصر ابن، مثل عنصر `<a>` أو `<Link>` الخاص بالموجّه.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `icon` · `react.ReactNode` · الافتراضي غير محدد
  أيقونة في البداية بعرض 24px.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `trailing` · `react.ReactNode` · الافتراضي غير محدد
  فتحة لاحقة، مثل نص العدّاد أو زر أيقونة أو علامة اختيار أو `Tag` وغير ذلك.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `active` · `boolean` · الافتراضي غير محدد
  يحدّد الصفحة الحالية، فيضبط `aria-current="page"` ويطبّق النمط النشط.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `level` · `1 | 2` · الافتراضي `1`
  مستوى SDGA في درج التنقّل. تجعل القيمة `2` الصف متداخلًا أسفل العنصر الأب بمقدار 40px. القيمة الافتراضية
  هي `1`.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `expanded` · `boolean` · الافتراضي غير محدد
  العنصر الأب في درج التنقّل لدى SDGA. يعرض سهمًا دوّارًا في الفتحة اللاحقة ويضبط `aria-expanded`. اعرض
  صفوف المستوى 2 بعد هذا العنصر عندما يكون موسّعًا.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### SlideoutMenuSeparator

سمات العنصر والمحتوى الداخلي.

#### SlideoutMenuTitle

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

#### SlideoutMenuTrigger

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

</details>

<a id="slider"></a>

## شريط تمرير

**حقول النماذج** · `DgaSlider` · الصنف الأساسي `Slider` · امتداد لصنف أصلي

شريط تمرير متاح الوصول في React لقيمة واحدة أو نطاق بمقبضين، مع عرض حي للقيمة وتنسيق مخصص وأحجام وربط للحقل. يعمل بلوحة المفاتيح وفي الاتجاه من اليمين إلى اليسار.

### إمكانية الوصول والسلوك

يحمل كل مقبض الدور `slider` مع قيمته الحالية، ويأخذ `aria-valuetext` من `formatValue`. لذا يسمع مستخدم قارئ الشاشة "25 بالمئة" بدل رقم خام. تحرك مفاتيح الأسهم المقبض بمقدار `step`، ويحركه Page Up وPage Down أسرع. ينقله Home وEnd إلى الحدين.

سمّ المقابض المتعددة بـ `thumbLabels`. ينعكس المسار في الاتجاه من اليمين إلى اليسار لتبقى حركة مفاتيح الأسهم طبيعية.

[أمثلة PHP وBlade](examples.ar.md#slider) · [القالب](../resources/views/components/slider.blade.php) · [الصنف](../src/Components/DgaSlider.php)

**مدخلات Blade المعلنة** · `id`, `name`, `label`, `helperText`, `error`, `errorMessage`, `disabled`, `required`, `readOnly`, `value`, `defaultValue`, `min`, `max`, `step`, `size`, `showValue`, `thumbLabels`, `form`, `labelledBy`, `minDifference`, `maxDifference`, `minStepsBetweenThumbs`, `preserveThumbOrder`, `thumbAlignment`, `formatValue`, `orientation`, `inverted`, `dir`

<details>
<summary>تفاصيل المصدر وخصائص API (24)</summary>

- الاعتماديات
  - `../../field`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `box-shadow .15s`
  - `none`
- رموز التصميم
  - `--ddga-color-background`
  - `--ddga-color-error`
  - `--ddga-color-muted`
  - `--ddga-color-primary`
  - `--ddga-color-ring`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-regular`
  - `--ddga-gray-700`
  - `--ddga-radius-full`
  - `--ddga-radius-sm`
  - `--ddga-slider-rail`
  - `--ddga-slider-thumb`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-success-700`
  - `--ddga-text-primary`

#### Slider

- `value` · `SliderValue` · الافتراضي غير محدد
  القيمة المتحكَّم بها. تعني `number` مقبضًا واحدًا، بينما تنشئ `number[]` مقبضًا لكل قيمة.
  ربط Laravel · خاصية Blade

- `defaultValue` · `SliderValue` · الافتراضي غير محدد
  القيمة الابتدائية غير المتحكَّم بها. القيمة الافتراضية مقبض واحد عند `min`.
  ربط Laravel · خاصية Blade

- `onValueChange` · `(value: SliderValue) => void` · الافتراضي غير محدد
  يُطلَق باستمرار أثناء السحب. يحاكي شكله `value` أو `defaultValue`.
  ربط Laravel · حدث DOM `dga-change`

- `onValueCommit` · `(value: SliderValue) => void` · الافتراضي غير محدد
  يُطلَق مرة واحدة عند الإفلات، سواء بعد رفع المؤشر أو اعتماد القيمة من لوحة المفاتيح.
  ربط Laravel · حدث DOM `dga-commit`

- `label` · `react.ReactNode` · الافتراضي غير محدد
  تسمية الحقل الظاهرة، وتُربط بالمقبض أو المقبضين عبر `aria-labelledby`.
  ربط Laravel · خاصية Blade

- `helperText` · `react.ReactNode` · الافتراضي غير محدد
  تلميح يظهر أسفل الحقل ويُخفى أثناء عرض رسالة خطأ.
  ربط Laravel · خاصية Blade

- `errorMessage` · `react.ReactNode` · الافتراضي غير محدد
  الرسالة التي تظهر أسفل الحقل عند ضبط `error` على `true`.
  ربط Laravel · خاصية Blade

- `error` · `boolean` · الافتراضي غير محدد
  علّم الحقل على أنه غير صالح: يضبط `aria-invalid` ويطبق تنسيق الخطأ.
  ربط Laravel · خاصية Blade

- `size` · `"sm" | "md"` · الافتراضي غير محدد
  حجم عنصر التحكّم. يغيّر مقياس المسار والمقبض والتسمية والنص المساعد. القيمة الافتراضية هي `md`.
  ربط Laravel · خاصية Blade

- `showValue` · `boolean` · الافتراضي `false`
  يعرض القيمة أو القيم الحالية كنص بجوار التسمية.
  ربط Laravel · خاصية Blade

- `formatValue` · `(value: number) => string` · الافتراضي غير محدد
  ينسّق كل قيمة لعرضها في `showValue` ولنص `aria-valuetext` الخاص بالمقبض، مثل النسب المئوية أو العملات.
  ربط Laravel · خاصية Blade

- `thumbLabels` · `[string, string]` · الافتراضي غير محدد
  الأسماء التي يمكن لقارئ الشاشة الوصول إليها لمقبضي النطاق. تُتجاهل عند استخدام مقبض واحد. القيمة
  الافتراضية هي `['Minimum', 'Maximum']`.
  ربط Laravel · خاصية Blade

- `name` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `disabled` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `orientation` · `Orientation` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `dir` · `Direction` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `min` · `number` · الافتراضي `0`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `max` · `number` · الافتراضي `100`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `step` · `number` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `minStepsBetweenThumbs` · `number` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `preserveThumbOrder` · `boolean` · الافتراضي `false`
  عند ضبط الخاصية على `true`، تحافظ مقابض شريط التمرير على ترتيبها أثناء السحب. يتوقف كل مقبض عند حدود قيم
  المقابض المجاورة فلا يتجاوزها أو يتبادل المواضع معها.
  ربط Laravel · [ترتيب المقابض](commands-and-sliders.ar.md) · `preserveThumbOrder()`

- `inverted` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `thumbAlignment` · `ThumbAlignment` · الافتراضي `'edge-proportional'`
  تحدّد موضع المقبضين عند حافتي شريط التمرير وكيفية تبعيتهما للمؤشر أثناء السحب. - `'edge-proportional'`:
  يتوقف المقبضان عند حافتي الشريط ويبقيان داخل حدوده. تتناسب القيمة مع موضع المؤشر على الشريط كله، لذلك
  يؤدي الضغط عند 25% من المسافة إلى ضبط 25% من النطاق مهما كان حجم المقبض أو موضع الإمساك به. وللبقاء داخل
  الحدود يتحرك المقبض المسحوب أقل قليلًا من المؤشر. - `'edge'`: يتوقف المقبضان عند حافتي الشريط ويبقيان
  داخل حدوده. ينقل الضغط على المسار مركز المقبض إلى المؤشر، ويحافظ المقبض المسحوب على النقطة التي أمسكته
  منها تحت المؤشر. - `'center'`: يتمركز المقبضان على حافتي الشريط عند قيمتي الحد الأدنى والأقصى، ويمتدان
  إلى ما بعدهما.
  ربط Laravel · [محاذاة المقبض](commands-and-sliders.ar.md) · `thumbAlignment()`

- `form` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

</details>

<a id="spinner"></a>

## مؤشر تحميل

**التنبيهات وحالات الانتظار** · `DgaSpinner` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

مؤشر تحميل غير محدد في React يتبع حجم النص ولونه الحاليين، بأحجام ودرجات وتسمية متاحة افتراضياً.

### إمكانية الوصول والسلوك

يعلن Spinner "جار التحميل" افتراضياً عبر `aria-label`. مرر تسميتك لتذكر ما الذي يجري تحميله. داخل أداة لها تسمية أصلاً، مرر `aria-hidden="true"` لتجنب الإعلان المزدوج.

اقرن المؤشر بـ `aria-busy="true"` على المنطقة الجاري تحميلها، لتصل حالتها إلى التقنيات المساعدة.

[أمثلة PHP وBlade](examples.ar.md#spinner) · [القالب](../resources/views/components/spinner.blade.php) · [الصنف](../src/Components/DgaSpinner.php)

**مدخلات Blade المعلنة** · `size`, `tone`, `label`

<details>
<summary>تفاصيل المصدر وخصائص API (3)</summary>

- الاعتماديات
  - `../../internal/default-labels`
  - `../../utils/cn`
  - `class-variance-authority`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `.6s linear infinite ddga-spin`
- رموز التصميم
  - `--ddga-alpha-white-30`
  - `--ddga-color-muted`
  - `--ddga-color-primary`
  - `--ddga-text-primary`

#### Spinner

- `size` · `"sm" | "md" | "lg" | "xl"` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `tone` · `"primary" | "onColor" | "neutral"` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `aria-label` · `string` · الافتراضي غير محدد
  تعرّف قيمة نصية تصف العنصر الحالي. يعلن قارئ الشاشة التسمية المتاحة. القيمة الافتراضية هي "Loading".
  مرّر `aria-hidden="true"`، مثل وضع العنصر داخل Button له تسمية خاصة، لكتم الإعلان.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

</details>

<a id="status-tag"></a>

## وسم الحالة

**عرض البيانات** · `DgaStatusTag` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

حبة حالة في React بنقطة ملونة وتسمية لحالات الطلبات والإجراءات: نجاح وتحذير وخطأ ومعلومة ومحايد، بأنماط معبأة أو خفيفة.

### إمكانية الوصول والسلوك

يحمل النص الحالة. النقطة الملونة زخرفية وتحمل `aria-hidden`، لذا لا يعتمد المعنى على اللون وحده.

تحقق الدرجات متطلبات التباين في التعبئتين وفي الوضعين الفاتح والداكن. أبق التسميات قصيرة ومتطابقة في كل جدول وبطاقة تعرض الحالة نفسها.

[أمثلة PHP وBlade](examples.ar.md#status-tag) · [القالب](../resources/views/components/status-tag.blade.php) · [الصنف](../src/Components/DgaStatusTag.php)

**مدخلات Blade المعلنة** · `tone`, `status`, `size`, `label`

<details>
<summary>تفاصيل المصدر وخصائص API (3)</summary>

- الاعتماديات
  - `../../utils/cn`
  - `class-variance-authority`
- قواعد الوسائط
  - `(forced-colors:active)`
- الحركة
  - `لا توجد`
- رموز التصميم
  - `--ddga-alpha-white-10`
  - `--ddga-alpha-white-60`
  - `--ddga-error-200`
  - `--ddga-error-50`
  - `--ddga-error-600`
  - `--ddga-error-800`
  - `--ddga-font-size-2xs`
  - `--ddga-font-size-base`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-medium`
  - `--ddga-font-weight-semibold`
  - `--ddga-gray-200`
  - `--ddga-gray-50`
  - `--ddga-gray-600`
  - `--ddga-gray-800`
  - `--ddga-info-200`
  - `--ddga-info-50`
  - `--ddga-info-600`
  - `--ddga-info-800`
  - `--ddga-radius-full`
  - `--ddga-space-2`
  - `--ddga-space-4`
  - `--ddga-status-tag-dot`
  - `--ddga-success-200`
  - `--ddga-success-50`
  - `--ddga-success-700`
  - `--ddga-success-800`
  - `--ddga-warning-200`
  - `--ddga-warning-50`
  - `--ddga-warning-700`
  - `--ddga-warning-800`

#### StatusTag

- `tone` · `"error" | "neutral" | "success" | "warning" | "info"` · الافتراضي `'neutral'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `status` · `"ghost" | "subtle" | "inverted"` · الافتراضي `'subtle'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `size` · `"sm" | "md" | "lg"` · الافتراضي `'md'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

</details>

<a id="structured-list"></a>

## قائمة منظمة

**عرض البيانات** · `DgaStructuredList` · الصنف الأساسي `DgaTable` · واجهة مخصّصة

قائمة منظمة خفيفة في React لصفوف الترويسة والنص، مع صفوف قابلة للاختيار وكثافة مضغوطة ودون عبء الفرز. تعرض جدولاً حقيقياً.

### إمكانية الوصول والسلوك

تعرض القائمة عنصر `<table>` أصلياً بخلايا ترويسة، لذا يعلن قارئ الشاشة العمود مع كل قيمة. تعرض الصفوف القابلة للاختيار `role="checkbox"` بحالة التحديد، وتتبدل بالنقر أو بمفتاح Space.

أعط الجدول `aria-label` يسمي مجموعة البيانات.

[أمثلة PHP وBlade](examples.ar.md#structured-list) · [القالب](../resources/views/components/structured-list.blade.php) · [الصنف](../src/Components/DgaStructuredList.php)

**مدخلات Blade المعلنة** · `columns`, `rows`, `caption`, `selectable`, `selected`, `footer`, `emptyMessage`, `compact`, `contained`, `rowDivider`, `colDivider`

<details>
<summary>تفاصيل المصدر وخصائص API (12)</summary>

- الاعتماديات
  - `../../utils/cn`
  - `../Checkbox`
  - `class-variance-authority`
  - `react`
- قواعد الوسائط
  - `(forced-colors:active)`
- الحركة
  - `background-color .12s`
- رموز التصميم
  - `--ddga-color-background`
  - `--ddga-color-card`
  - `--ddga-color-input`
  - `--ddga-color-muted-foreground`
  - `--ddga-font-size-base`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-medium`
  - `--ddga-font-weight-regular`
  - `--ddga-gray-200`
  - `--ddga-gray-400`
  - `--ddga-gray-50`
  - `--ddga-gray-700`
  - `--ddga-radius-md`
  - `--ddga-sl-divider`
  - `--ddga-space-2`
  - `--ddga-space-4`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`

#### StructuredList

- `compact` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `contained` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `rowDivider` · `boolean` · الافتراضي `true`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `colDivider` · `boolean` · الافتراضي `true`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `selectable` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

#### StructuredListBody

سمات العنصر والمحتوى الداخلي.

#### StructuredListCell

- `align` · `Align` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `__control` · `react.ReactNode` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### StructuredListHead

- `align` · `Align` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### StructuredListHeader

سمات العنصر والمحتوى الداخلي.

#### StructuredListRow

- `selected` · `boolean` · الافتراضي غير محدد
  حالة تحديد الصف عند تفعيل `selectable` والتحكّم فيه من الخارج. تحدّد القيمة حالة مربع الاختيار الذي يظهر
  تلقائيًا والسمة `data-state="selected"`.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onSelectedChange` · `(selected: boolean) => void` · الافتراضي غير محدد
  يُطلَق الحدث عند تغيير حالة تحديد صف يدعم `selectable`، سواء بالنقر على مربع الاختيار أو في أي مكان
  بالصف أو باستخدام لوحة المفاتيح على مربع الاختيار.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `disabled` · `boolean` · الافتراضي غير محدد
  يكتم الصف ومربع الاختيار بصريًا وتفاعليًا.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `selectionLabel` · `string` · الافتراضي غير محدد
  الاسم الذي يقرأه قارئ الشاشة لمربع الاختيار المضاف تلقائيًا إلى صف يدعم `selectable`.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

</details>

<a id="switch"></a>

## مفتاح تبديل

**حقول النماذج** · `DgaSwitch` · الصنف الأساسي `Toggle` · امتداد لصنف أصلي

مفتاح تبديل متاح الوصول في React لإعداد ثنائي واحد يسري فوراً، مع تسمية ونص مساعد وحالات. مبني على Radix ومعكوس في الاتجاه من اليمين إلى اليسار.

### إمكانية الوصول والسلوك

يعرض Switch الدور `role="switch"` مع `aria-checked`، لذا يعلنه قارئ الشاشة مفتاح تبديل ويقرأ حالته. يبدله مفتاح Space. ترتبط التسمية بالمفتاح، لذا يعمل النقر عليها أيضاً.

يتحرك المقبض مع اتجاه القراءة، لذا يقع موضع التشغيل في نهاية السطر في الاتجاه من اليمين إلى اليسار. يحمل موضع المقبض الحالة إلى جانب اللون.

[أمثلة PHP وBlade](examples.ar.md#switch) · [القالب](../resources/views/components/switch.blade.php) · [الصنف](../src/Components/DgaSwitch.php)

**مدخلات Blade المعلنة** · `id`, `name`, `label`, `helperText`, `error`, `errorMessage`, `disabled`, `required`, `readOnly`, `value`, `defaultChecked`, `checked`, `checkIcon`, `labelPosition`

<details>
<summary>تفاصيل المصدر وخصائص API (11)</summary>

- الاعتماديات
  - `../../field`
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `background-color .15s,box-shadow .15s`
  - `opacity .15s`
  - `translate .15s,background-color .15s`
  - `none`
- رموز التصميم
  - `--ddga-color-background`
  - `--ddga-color-error`
  - `--ddga-color-foreground`
  - `--ddga-color-muted`
  - `--ddga-color-primary`
  - `--ddga-color-primary-active`
  - `--ddga-font-size-base`
  - `--ddga-font-weight-medium`
  - `--ddga-gray-100`
  - `--ddga-gray-200`
  - `--ddga-gray-300`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-gray-600`
  - `--ddga-gray-700`
  - `--ddga-gray-800`
  - `--ddga-gray-950`
  - `--ddga-radius-full`
  - `--ddga-radius-xs`
  - `--ddga-sa-800`
  - `--ddga-shadow-sm`
  - `--ddga-space-2`
  - `--ddga-space-4`
  - `--ddga-switch-off`
  - `--ddga-switch-on`
  - `--ddga-switch-ring`
  - `--ddga-text-error`
  - `--ddga-text-primary`
  - `--ddga-text-tertiary`

#### Switch

- `label` · `react.ReactNode` · الافتراضي غير محدد
  التسمية الظاهرة بجوار المسار، وتُربط به عبر `htmlFor` و`id`.
  ربط Laravel · خاصية Blade

- `helperText` · `react.ReactNode` · الافتراضي غير محدد
  تلميح يظهر أسفل الصف. يُخفى أثناء عرض رسالة خطأ.
  ربط Laravel · خاصية Blade

- `errorMessage` · `react.ReactNode` · الافتراضي غير محدد
  رسالة تظهر أسفل الصف عندما تكون `error` بقيمة true.
  ربط Laravel · خاصية Blade

- `error` · `boolean` · الافتراضي غير محدد
  علّم الحقل على أنه غير صالح: يضبط `aria-invalid` ويطبق تنسيق الخطأ.
  ربط Laravel · خاصية Blade

- `checkIcon` · `boolean` · الافتراضي غير محدد
  يُخرج علامة SDGA من المقبض عندما يكون المفتاح مفعّلًا، وهي أيقونة SDGA.
  ربط Laravel · خاصية Blade

- `labelPosition` · `"start" | "end"` · الافتراضي `'end'`
  تضع `start` التسمية أولًا والمفتاح في نهاية الصف، وهو نمط مفتاح المسار لدى SDGA.
  ربط Laravel · خاصية Blade

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `checked` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `defaultChecked` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `required` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `onCheckedChange` · `(checked: boolean) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · حدث DOM `dga-change`

</details>

<a id="table"></a>

## جدول

**عرض البيانات** · `DgaTable` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

جدول بيانات مركب في React برأس وجسم وتذييل وتعليق وترويسات قابلة للفرز والتصفية وصفوف قابلة للاختيار وأحجام وتلوين متناوب للصفوف وترويسة ثابتة.

### إمكانية الوصول والسلوك

يعرض Table عنصر `<table>` أصلياً. أضف `TableCaption` لتسميته. حين تحدد `aria-label`، يصبح غلاف التمرير منطقة `role="region"` قابلة للتركيز. بهذا يستطيع مستخدم لوحة المفاتيح تمرير الجداول العريضة.

تعرض الترويسات القابلة للفرز `aria-sort`، وتعلن أزرار التبديل حالتها. تستخدم الصفوف القابلة للاختيار مربعات اختيار حقيقية بتسميات.

[أمثلة PHP وBlade](examples.ar.md#table) · [القالب](../resources/views/components/table.blade.php) · [الصنف](../src/Components/DgaTable.php)

**مدخلات Blade المعلنة** · `columns`, `rows`, `caption`, `size`, `striped`, `contained`, `stickyHeader`, `maxHeight`, `selectable`, `selected`, `footer`, `emptyMessage`, `structured`, `compact`, `rowDivider`, `colDivider`

<details>
<summary>تفاصيل المصدر وخصائص API (19)</summary>

- الاعتماديات
  - `../../internal/icons`
  - `../../utils/cn`
  - `../../utils/compose-refs`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(forced-colors:active)`
- الحركة
  - `background-color .12s`
  - `background-color .12s,color .12s`
- رموز التصميم
  - `--ddga-color-card`
  - `--ddga-color-focus-ring`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-color-primary`
  - `--ddga-color-ring`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-medium`
  - `--ddga-gray-200`
  - `--ddga-gray-400`
  - `--ddga-gray-50`
  - `--ddga-gray-600`
  - `--ddga-gray-700`
  - `--ddga-gray-800`
  - `--ddga-gray-950`
  - `--ddga-radius-sm`
  - `--ddga-sa-50`
  - `--ddga-space-2`
  - `--ddga-space-4`
  - `--ddga-table-pad-block`
  - `--ddga-table-pad-inline`
  - `--ddga-table-row-h`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`
  - `--ddga-text-tertiary`

#### Table

- `size` · `"sm" | "md" | "lg"` · الافتراضي `'md'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `striped` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `contained` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `stickyHeader` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `aria-label` · `string` · الافتراضي غير محدد
  الاسم المتاح لمنطقة التمرير التي تغلّف الجدول. يُنصح به بشدة لأن الجدول العريض يتمرر أفقيًا، وتتيح
  المنطقة المسماة والقابلة للتركيز لمستخدمي لوحة المفاتيح وقارئ الشاشة العثور عليها وتمريرها. عند تمرير
  هذه القيمة تصبح الحاوية `role="region"` و`tabindex="0"`. وعند حذفها تتحول إلى حاوية تمرير عادية ويظهر
  تحذير للمطوّر. ملاحظة: تسمّي هذه القيمة المنطقة، لا عنصر `<table>`. استخدم `<TableCaption>` لتسمية
  الجدول نفسه.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

- `aria-labelledby` · `string` · الافتراضي غير محدد
  الاسم المتاح لمنطقة التمرير عبر مرجع معرّف. راجع `aria-label`.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

- `maxHeight` · `string | number` · الافتراضي غير محدد
  يحدّد أقصى حجم كتلي لمنطقة التمرير بالبكسل عند تمرير رقم، بحيث يتم التمرير الرأسي داخلها. هذا مطلوب
  لتفعيل `stickyHeader`، إذ يحتاج التثبيت إلى سلف قابل للتمرير ومقيّد الارتفاع. بدونه تتمدد المنطقة مع
  المحتوى ولا يجد الرأس ما يلتصق به.
  ربط Laravel · خاصية Blade

#### TableBody

سمات العنصر والمحتوى الداخلي.

#### TableCaption

سمات العنصر والمحتوى الداخلي.

#### TableCell

- `align` · `"center" | "start" | "end"` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### TableFooter

سمات العنصر والمحتوى الداخلي.

#### TableHead

- `align` · `"center" | "start" | "end"` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `sortable` · `boolean` · الافتراضي غير محدد
  يعرض العمود كعمود قابل للفرز، فيغلف المحتوى داخل زر ويضبط `aria-sort`. منطق الفرز مسؤولية التطبيق، لذا
  اربطه عبر `onClick`.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `sortDirection` · `false | "desc" | "asc"` · الافتراضي `false`
  اتجاه الفرز الحالي، أو `false` عندما لا يكون العمود مفرزًا.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `sortLabel` · `string` · الافتراضي غير محدد
  تلميح مخفي بصريًا، **يترجمه التطبيق** ويضيفه إلى الاسم الذي يقرأه قارئ الشاشة لزر الفرز، مثل «اضغط للفرز
  تصاعديًا». تصف `aria-sort` الحالة، لكن قارئ الشاشة قد يعلن اسم العمود فقط عند التركيز على الزر. يوضّح
  التلميح ما سيحدث عند تفعيله. مرّر نصًا عربيًا للواجهات العربية. يُستخدم التلميح مع `sortable` فقط، ويقبل
  `string` دون `ReactNode` حتى لا تختبئ عناصر تفاعلية قد تحجز التركيز عند التنقّل بلوحة المفاتيح.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `filterable` · `boolean` · الافتراضي غير محدد
  يعرض مفتاح تصفية العمود كزر قمع لا يحتوي إلا على أيقونة، مع معاملة صندوق الأيقونة نفسها المستخدمة في
  الفرز و`aria-pressed`. منطق التصفية مسؤولية التطبيق، لذا اربطه عبر `onClick`. له الأولوية على
  `sortable`.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `filterActive` · `boolean` · الافتراضي `false`
  هل التصفية مطبّقة حاليًا. تقود `aria-pressed` وصندوق الأيقونة النشط والممتلئ.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `filterLabel` · `string` · الافتراضي غير محدد
  اسم مخفي بصريًا ومترجم من التطبيق لزر التصفية الذي يحتوي على أيقونة فقط، مثل "Filter". يكون مطلوبًا مع
  `filterable` حتى يملك المفتاح اسمًا متاحًا، ويظهر تحذير للمطوّر عند غيابه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onClick` · `react.MouseEventHandler<HTMLButtonElement>` · الافتراضي غير محدد
  معالج النقر المرتبط بزر الفرز أو التصفية، ولا يُعرض إلا عند `sortable` أو `filterable`.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `disabled` · `boolean` · الافتراضي غير محدد
  يعطّل زر الفرز أو التصفية، ويعرض حالة صندوق الأيقونة المعطلة لدى SDGA.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### TableHeader

سمات العنصر والمحتوى الداخلي.

#### TableRow

- `selected` · `boolean` · الافتراضي غير محدد
  يبرز الصف بصريًا ويضبط `data-state="selected"`. تأتي دلالات التحديد للتقنيات المساعدة من مربع اختيار
  داخل الخلية، كما في وصفة DataTable، لا من الصف نفسه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### TableRowLink

- `asChild` · `boolean` · الافتراضي غير محدد
  اعرض رابط الموجّه `<Link href>` كرابط الصف عبر Radix Slot.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

</details>

<a id="tabs"></a>

## تبويبات

**التنقّل** · `DgaTabs` · الصنف الأساسي `Tabs` · امتداد لصنف أصلي

تبويبات متاحة الوصول في React مبنية على Radix بقائمة تبويب متنقلة وأيقونات وأنماط بعرض كامل ومسطحة ومعالجة للفائض وتسميات عربية. تنقل مفاتيح الأسهم التركيز بين التبويبات.

### إمكانية الوصول والسلوك

تتبع Tabs بنية التبويبات القياسية: `role="tablist"` و`role="tab"` و`role="tabpanel"`، مع إعلان التبويب المحدد. تنقل مفاتيح الأسهم التركيز بين التبويبات، ويقفز Home وEnd إلى الطرفين. تتبع مفاتيح الأسهم اتجاه القراءة عند استخدام الاتجاه من اليمين إلى اليسار.

أعط قائمة التبويب `aria-label`. تنتقل التبويبات الفائضة إلى قائمة "المزيد" التي تتحكم في تسميتها بـ `moreLabel`.

[أمثلة PHP وBlade](examples.ar.md#tabs) · [القالب](../resources/views/components/tabs.blade.php) · [الصنف](../src/Components/DgaTabs.php)

**مدخلات Blade المعلنة** · `id`, `items`, `value`, `defaultValue`, `orientation`, `size`, `fullWidth`, `flush`, `overflow`, `moreLabel`, `disabled`, `label`, `activationMode`

<details>
<summary>تفاصيل المصدر وخصائص API (21)</summary>

- الاعتماديات
  - `../../internal/icons`
  - `../../utils/cn`
  - `../DropdownMenu/DropdownMenu`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `color .15s,background-color .15s,box-shadow .15s`
  - `color .15s,background-color .15s`
  - `none`
- رموز التصميم
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-color-primary`
  - `--ddga-color-ring`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-gray-400`
  - `--ddga-gray-700`
  - `--ddga-radius-full`
  - `--ddga-radius-sm`
  - `--ddga-radius-xs`
  - `--ddga-space-0-5`
  - `--ddga-space-1`
  - `--ddga-space-1-5`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-tabs-indicator-thickness`
  - `--ddga-tabs-pad-inline`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`

#### Tabs

- `size` · `"sm" | "md" | "lg"` · الافتراضي `'md'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `value` · `string` · الافتراضي غير محدد
  قيمة التبويب المحدد عندما تكون الحالة متحكَّمًا بها.
  ربط Laravel · خاصية Blade

- `defaultValue` · `string` · الافتراضي غير محدد
  قيمة التبويب الذي سيُحدد افتراضيًا عندما تكون الحالة غير متحكَّم بها.
  ربط Laravel · خاصية Blade

- `onValueChange` · `(value: string) => void` · الافتراضي غير محدد
  دالة تُستدعى عند تحديد تبويب جديد.
  ربط Laravel · حدث DOM `dga-change`

- `orientation` · `Orientation` · الافتراضي `horizontal`
  اتجاه ترتيب التبويبات. يحدد ذلك اتجاه التنقل بالأسهم، أفقيًا لليسار واليمين أو رأسيًا للأعلى والأسفل.
  ربط Laravel · خاصية Blade

- `dir` · `Direction` · الافتراضي غير محدد
  اتجاه التنقل بين عناصر شريط الأدوات.
  ربط Laravel · سمة HTML. راجع العنصر المستهدف.

- `activationMode` · `ActivationMode` · الافتراضي `automatic`
  هل يُفعّل التبويب تلقائيًا أم يدويًا.
  ربط Laravel · خاصية Blade

#### TabsContent

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `value *` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `forceMount` · `true` · الافتراضي غير محدد
  يُستخدم لفرض الإبقاء على التركيب عند الحاجة إلى تحكم أكبر. يفيد عند التحكم في الحركة باستخدام مكتبات
  الحركة في React.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### TabsList

- `fullWidth` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `flush` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `overflow` · `boolean` · الافتراضي غير محدد
  يطوي التبويبات التي لا تتسع داخل قائمة فائض لاحقة باسم "More Tab" لدى SDGA. يقتصر على القوائم الأفقية،
  إذ تملأ القائمة الحجم الداخلي للحاوية وتدفع مفتاح الفائض إلى الحافة اللاحقة.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `moreLabel` · `string` · الافتراضي `'More tabs'`
  الاسم المتاح لمفتاح الفائض عند تفعيل `overflow`.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `loop` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### TabsTrigger

- `startIcon` · `react.ReactNode` · الافتراضي غير محدد
  أيقونة بادئة تُعرض قبل التسمية داخل غلاف زخرفي (`aria-hidden`). تُتجاهل عند ضبط `asChild`، لذا ركّب
  الأيقونات داخل عنصرك في تلك الحالة.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `endIcon` · `react.ReactNode` · الافتراضي غير محدد
  أيقونة لاحقة، مثل رمز عدّاد أو شارة. تنطبق عليها قواعد `startIcon` نفسها.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `value *` · `string` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

</details>

<a id="tag"></a>

## وسم

**عرض البيانات** · `DgaTag` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

وسم مضغوط في React للفئات والكلمات المفتاحية، بمجموعة درجات SDGA وثلاثة أحجام وأيقونات ووضع قابل للإزالة. جاهز للاتجاه العربي.

### إمكانية الوصول والسلوك

يعرض Tag نصاً عادياً، لذا يقرؤه قارئ الشاشة ضمن المحتوى. تحمل الأيقونات `aria-hidden`، لذا يجب أن تحمل التسمية المعنى.

لزر الإزالة اسم متاح يتضمن نص الوسم. تحقق ألوان الدرجات متطلبات التباين في الوضعين الفاتح والداكن.

[أمثلة PHP وBlade](examples.ar.md#tag) · [القالب](../resources/views/components/tag.blade.php) · [الصنف](../src/Components/DgaTag.php)

**مدخلات Blade المعلنة** · `variant`, `color`, `size`, `shape`, `iconOnly`, `outlined`, `dismissible`, `open`, `closeLabel`, `startIcon`, `endIcon`, `label`

<details>
<summary>تفاصيل المصدر وخصائص API (12)</summary>

- الاعتماديات
  - `../../internal/default-labels`
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(forced-colors:active)`
- الحركة
  - `لا توجد`
- رموز التصميم
  - `--ddga-alpha-white-10`
  - `--ddga-alpha-white-20`
  - `--ddga-alpha-white-60`
  - `--ddga-color-border`
  - `--ddga-color-destructive`
  - `--ddga-color-destructive-foreground`
  - `--ddga-color-foreground`
  - `--ddga-color-info`
  - `--ddga-color-info-foreground`
  - `--ddga-color-primary`
  - `--ddga-color-primary-foreground`
  - `--ddga-color-ring`
  - `--ddga-color-secondary`
  - `--ddga-color-secondary-foreground`
  - `--ddga-color-success-foreground`
  - `--ddga-color-warning-foreground`
  - `--ddga-error-200`
  - `--ddga-error-50`
  - `--ddga-error-700`
  - `--ddga-error-800`
  - `--ddga-font-size-2xs`
  - `--ddga-font-size-base`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-medium`
  - `--ddga-font-weight-semibold`
  - `--ddga-gray-100`
  - `--ddga-gray-200`
  - `--ddga-gray-50`
  - `--ddga-gray-600`
  - `--ddga-gray-700`
  - `--ddga-gray-800`
  - `--ddga-info-200`
  - `--ddga-info-50`
  - `--ddga-info-700`
  - `--ddga-info-800`
  - `--ddga-radius-full`
  - `--ddga-radius-sm`
  - `--ddga-sa-200`
  - `--ddga-sa-50`
  - `--ddga-sa-700`
  - `--ddga-sa-800`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-success-200`
  - `--ddga-success-50`
  - `--ddga-success-700`
  - `--ddga-success-800`
  - `--ddga-warning-200`
  - `--ddga-warning-50`
  - `--ddga-warning-700`
  - `--ddga-warning-800`

#### Tag

- `variant` · `"primary" | "secondary" | "outline" | "destructive" | "destructive-subtle" | "default" | "success" | "warning" | "info" | "primary-subtle" | "secondary-subtle" | "success-subtle" | "warning-subtle" | "info-subtle" | "on-color"` · الافتراضي `'default'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `size` · `"sm" | "md" | "lg"` · الافتراضي `'md'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `shape` · `"pill" | "squared"` · الافتراضي `'pill'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `iconOnly` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `outlined` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `asChild` · `boolean` · الافتراضي غير محدد
  اعرض العنصر كعنصر الابن الوحيد بدلًا من `<span>`، راجع Button.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `startIcon` · `react.ReactNode` · الافتراضي غير محدد
  أيقونة تُعرض قبل نص الوسم، ويُضبط حجمها وفق خط الوسم (`0.875em`).
  ربط Laravel · خاصية Blade

- `endIcon` · `react.ReactNode` · الافتراضي غير محدد
  أيقونة تُعرض بعد نص الوسم، ويُضبط حجمها وفق خط الوسم (`0.875em`).
  ربط Laravel · خاصية Blade

- `dismissible` · `boolean` · الافتراضي غير محدد
  يضيف زر إغلاق في نهاية الوسم لعرضه بنمط الشريحة في تصميم DGA. يختفي الوسم تلقائيًا عند إغلاقه ما لم
  تمرّر `open` للتحكّم في ظهوره. لا تجمع هذه الخاصية مع `asChild` لأن إدراج `<button>` داخل عنصر تفاعلي
  مثل `<a>` يخالف قواعد HTML. عند الجمع بينهما يُحجَب زر الإغلاق ويظهر تحذير في بيئة التطوير.
  ربط Laravel · خاصية Blade

- `open` · `boolean` · الافتراضي غير محدد
  الظهور المتحكَّم به. عند توفيره تصبح `onDismiss` الإشارة الوحيدة المستخدمة.
  ربط Laravel · خاصية Blade

- `onDismiss` · `() => void` · الافتراضي غير محدد
  يُطلَق عند النقر على زر الإغلاق، في الحالتين المتحكَّم بها وغير المتحكَّم بها.
  ربط Laravel · حدث DOM `dga-dismiss`

- `closeLabel` · `string` · الافتراضي غير محدد
  تسمية زر الإغلاق التي يقرأها قارئ الشاشة. القيمة الافتراضية هي `"Dismiss"` أو `"إزالة"` عندما تكون لغة
  DgaProvider هي العربية.
  ربط Laravel · خاصية Blade

</details>

<a id="tag-input"></a>

## حقل الوسوم

**حقول النماذج** · `DgaTagInput` · الصنف الأساسي `TagsInput` · امتداد لصنف أصلي

حقل وسوم في React يحول النص المكتوب إلى شرائح قابلة للإزالة، مع تحقق وحد أقصى ومنع التكرار وربط للحقل. يعمل بلوحة المفاتيح وبالعربية.

### إمكانية الوصول والسلوك

تظهر الشرائح في قائمة، لذا يسمع مستخدم قارئ الشاشة عدد القيم ويستطيع التنقل بينها. يحول Enter أو الفاصلة القيمة إلى شريحة، ويحذف Backspace آخر شريحة. تعلن منطقة حية الإضافات والحذف.

ترتبط تسمية الحقل والنص المساعد ورسالة الخطأ بالحقل كما في TextInput. يحمل كل زر إزالة اسم الوسم في تسميته المتاحة.

[أمثلة PHP وBlade](examples.ar.md#tag-input) · [القالب](../resources/views/components/tag-input.blade.php) · [الصنف](../src/Components/DgaTagInput.php)

**مدخلات Blade المعلنة** · `id`, `name`, `label`, `helperText`, `error`, `errorMessage`, `disabled`, `required`, `readOnly`, `value`, `defaultValue`, `max`, `allowDuplicates`, `caseSensitive`, `delimiters`, `validate`, `validationKey`, `chipVariant`, `size`, `placeholder`, `removeLabel`, `formatAnnouncement`

<details>
<summary>تفاصيل المصدر وخصائص API (17)</summary>

- الاعتماديات
  - `../../field`
  - `../../hooks/useFormReset`
  - `../../utils/cn`
  - `../Tag`
  - `class-variance-authority`
  - `react`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `border-color .15s,box-shadow .15s`
  - `none`
- رموز التصميم
  - `--ddga-color-background`
  - `--ddga-color-error`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-color-ring`
  - `--ddga-font-size-base`
  - `--ddga-font-size-lg`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-medium`
  - `--ddga-radius-sm`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-text-error`
  - `--ddga-text-placeholder`
  - `--ddga-text-primary`

#### TagInput

- `size` · `"sm" | "md" | "lg"` · الافتراضي `'md'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `name` · `string` · الافتراضي غير محدد
  يرسل كل وسم كمدخل `FormData` مستقل تحت هذا الاسم المحدد وبالترتيب، مثل `<select multiple>` الأصلي. اقرأ
  القيم باستخدام `getAll(name)`. في PHP وLaravel مرّر `name="tags[]"`. لا يرسل أي شيء عند عدم وجود وسوم،
  ولا يُرسل نص المسودة غير المعتمد.
  ربط Laravel · خاصية Blade

- `value` · `string[]` · الافتراضي غير محدد
  قائمة الوسوم المتحكَّم بها.
  ربط Laravel · خاصية Blade

- `defaultValue` · `string[]` · الافتراضي غير محدد
  قائمة الوسوم الابتدائية غير المتحكَّم بها.
  ربط Laravel · خاصية Blade

- `onChange` · `(tags: string[]) => void` · الافتراضي غير محدد
  يُطلَق بعد كل إضافة أو إزالة مع مجموعة الوسوم المقبولة كاملة.
  ربط Laravel · حدث DOM `dga-change`

- `label` · `react.ReactNode` · الافتراضي غير محدد
  التسمية الظاهرة للحقل، وتُربط بحقل النص تلقائيًا.
  ربط Laravel · خاصية Blade

- `helperText` · `react.ReactNode` · الافتراضي غير محدد
  تلميح يظهر أسفل الحقل ويُخفى أثناء عرض رسالة خطأ.
  ربط Laravel · خاصية Blade

- `errorMessage` · `react.ReactNode` · الافتراضي غير محدد
  رسالة تظهر أسفل الحقل عندما تكون قيمته غير صالحة.
  ربط Laravel · خاصية Blade

- `error` · `boolean` · الافتراضي غير محدد
  علّم الحقل على أنه غير صالح: يضبط `aria-invalid` ويطبق تنسيق الخطأ.
  ربط Laravel · خاصية Blade

- `max` · `number` · الافتراضي غير محدد
  يضع حدًا لعدد الوسوم. الإضافات بعد الحد لا تفعل شيئًا.
  ربط Laravel · خاصية Blade

- `allowDuplicates` · `boolean` · الافتراضي `false`
  يسمح بتكرار الوسم نفسه أكثر من مرة. عند الإيقاف تُرفض التكرارات.
  ربط Laravel · خاصية Blade

- `caseSensitive` · `boolean` · الافتراضي `false`
  يجعل اكتشاف التكرارات حساسًا لحالة الأحرف. القيمة الافتراضية غير حساسة لحالة الأحرف.
  ربط Laravel · خاصية Blade

- `validate` · `(tag: string, tags: string[]) => boolean` · الافتراضي غير محدد
  بوابة يحددها التطبيق وتُشغَّل لكل وسم مرشح. أعد `false` لرفضه مع إبقاء المسودة.
  ربط Laravel · [مدقق العناصر المرشحة](notifications-and-tags.ar.md) · `validate()`

- `delimiters` · `string[]` · الافتراضي غير محدد
  الأحرف التي تعتمد المسودة وتقسم النص الملصق. يقسم السطر الجديد النص الملصق دائمًا.
  ربط Laravel · خاصية Blade

- `chipVariant` · `"primary" | "secondary" | "outline" | "destructive" | "destructive-subtle" | "default" | "success" | "warning" | "info" | "primary-subtle" | "secondary-subtle" | "success-subtle" | "warning-subtle" | "info-subtle" | "on-color"` · الافتراضي `'secondary'`
  نوع الوسم المستخدم للشرائح.
  ربط Laravel · خاصية Blade

- `removeLabel` · `(tag: string) => string` · الافتراضي غير محدد
  الاسم المتاح لزر إزالة كل شريحة.
  ربط Laravel · خاصية Blade

- `formatAnnouncement` · `(tag: string, action: "add" | "remove") => string` · الافتراضي غير محدد
  نص منطقة حية يُعلن عند إضافة وسم أو إزالته لمستخدمي قارئ الشاشة.
  ربط Laravel · خاصية Blade

</details>

<a id="text-input"></a>

## حقل نصي

**حقول النماذج** · `DgaTextInput` · الصنف الأساسي `TextInput` · امتداد لصنف أصلي

حقل نصي أحادي السطر متاح الوصول في React مع تسمية مدمجة ونص مساعد ورسالة خطأ وبادئات ولاحقات وأنماط تعبئة. جاهز للعربية والاتجاه من اليمين إلى اليسار.

### إمكانية الوصول والسلوك

ترتبط التسمية `label` بالحقل عبر `htmlFor` و`id`. لذا يركز النقر عليها الحقل، ويعلنها قارئ الشاشة. يرتبط `helperText` و`errorMessage` بالحقل عبر `aria-describedby`، ويضبط `error` السمة `aria-invalid`. يعلن قارئ الشاشة الحقول الإلزامية بأنها إلزامية.

لا تجعل النص النائب التسمية الوحيدة. يختفي النص النائب عند الكتابة، ولا يحقق متطلبات التباين.

[أمثلة PHP وBlade](examples.ar.md#text-input) · [القالب](../resources/views/components/text-input.blade.php) · [الصنف](../src/Components/DgaTextInput.php)

**مدخلات Blade المعلنة** · `id`, `name`, `label`, `helperText`, `helperIcon`, `error`, `errorMessage`, `size`, `variant`, `startAdornment`, `endAdornment`, `type`, `value`, `required`, `disabled`, `readOnly`, `placeholder`

<details>
<summary>تفاصيل المصدر وخصائص API (13)</summary>

- الاعتماديات
  - `../../field`
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `react`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `border-color .15s,box-shadow .15s,background-color .15s`
  - `background-color .15s`
  - `clip-path .4s ease-out`
  - `none`
- رموز التصميم
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-error-700`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-regular`
  - `--ddga-gray-100`
  - `--ddga-gray-200`
  - `--ddga-gray-25`
  - `--ddga-gray-300`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-gray-600`
  - `--ddga-gray-700`
  - `--ddga-gray-950`
  - `--ddga-radius-sm`
  - `--ddga-shadow-md`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-text-error`
  - `--ddga-text-placeholder`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`
  - `--ddga-text-tertiary`

#### TextInput

- `size` · `"md" | "lg"` · الافتراضي `'lg'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `variant` · `"default" | "filled-lighter" | "filled-darker"` · الافتراضي `'default'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `label` · `react.ReactNode` · الافتراضي غير محدد
  تسمية الحقل المرئية، وتُربط بالإدخال تلقائيًا عبر `htmlFor`/`id`.
  ربط Laravel · خاصية Blade

- `helperText` · `react.ReactNode` · الافتراضي غير محدد
  تلميح يظهر أسفل الحقل ويُخفى أثناء عرض رسالة خطأ.
  ربط Laravel · خاصية Blade

- `helperIcon` · `react.ReactNode` · الافتراضي غير محدد
  أيقونة بحجم 16px قبل `helperText` (‏SDGA «Swap Helper Icon»). القيمة الافتراضية هي دائرة المساعدة من
  SDGA.
  ربط Laravel · خاصية Blade

- `errorMessage` · `react.ReactNode` · الافتراضي غير محدد
  الرسالة التي تظهر أسفل الحقل عند ضبط `error` على `true`.
  ربط Laravel · خاصية Blade

- `error` · `boolean` · الافتراضي غير محدد
  علّم الحقل على أنه غير صالح: يضبط `aria-invalid` ويطبق تنسيق الخطأ.
  ربط Laravel · خاصية Blade

- `startAdornment` · `react.ReactNode` · الافتراضي غير محدد
  محتوى يُعرض داخل الحقل قبل حقل الإدخال، مثل أيقونة أو `TextInputAffix` أو نص قصير. لا يُوسم
  `aria-hidden` لأنه قد يكون تفاعليًا. وسِم الأيقونات الزخرفية البحتة يدويًا بـ `aria-hidden`.
  ربط Laravel · خاصية Blade

- `endAdornment` · `react.ReactNode` · الافتراضي غير محدد
  محتوى يُعرض داخل الحقل بعد حقل الإدخال. ركّب هنا زر مسح أو مفتاح إظهار كلمة المرور باستخدام `<Button
  size="icon-sm">`، وهو حجم الأيقونة الداخلي 28px الملائم دون تجاوز.
  ربط Laravel · خاصية Blade

#### TextInputAffix

- `variant` · `"solid" | "subtle"` · الافتراضي `'default'`
  `solid` هي شريحة البادئة أو اللاحقة الرمادية لدى SDGA، و`subtle` نص بلا حدود.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### TextInputDropdown

- `variant` · `"solid" | "subtle"` · الافتراضي `'default'`
  `solid` هي شريحة القائمة المنسدلة الرمادية لدى SDGA، و`subtle` شفافة.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `icon` · `react.ReactNode` · الافتراضي غير محدد
  أيقونة شارة بادئة، مثل `<BadgeCheck />`، بحجم 24 أو 20 بما يناسب الحقل.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `selected` · `boolean` · الافتراضي غير محدد
  مفتوح أو محدد، فيطبّق شريحة SDGA الداكنة `#384250` مع نص أبيض.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

</details>

<a id="textarea"></a>

## منطقة نصية

**حقول النماذج** · `DgaTextarea` · الصنف الأساسي `Textarea` · امتداد لصنف أصلي

حقل نصي متعدد الأسطر متاح الوصول في React يشارك TextInput عقد التسمية والنص المساعد والخطأ، مع rows والتحكم في تغيير الحجم وأنماط التعبئة.

### إمكانية الوصول والسلوك

تستخدم التسمية والنص المساعد ورسالة الخطأ الربط نفسه المستخدم في TextInput: `htmlFor` للتسمية و`aria-describedby` للرسائل، مع `aria-invalid` عند الخطأ.

اجعل الارتفاع الافتراضي سخياً، لأن مستخدم لوحة المفاتيح لا يستطيع سحب مقبض تغيير الحجم. أعلن حدود الأحرف بنص مكتوب بدلاً من الاعتماد على اللون.

[أمثلة PHP وBlade](examples.ar.md#textarea) · [القالب](../resources/views/components/textarea.blade.php) · [الصنف](../src/Components/DgaTextarea.php)

**مدخلات Blade المعلنة** · `id`, `name`, `label`, `helperText`, `helperIcon`, `placeholder`, `error`, `errorMessage`, `variant`, `resize`, `value`, `required`, `disabled`, `readOnly`, `rows`

<details>
<summary>تفاصيل المصدر وخصائص API (7)</summary>

- الاعتماديات
  - `../../field`
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `react`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `border-color .15s,box-shadow .15s,background-color .15s`
  - `clip-path .4s ease-out`
  - `none`
- رموز التصميم
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-error-700`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-regular`
  - `--ddga-gray-100`
  - `--ddga-gray-25`
  - `--ddga-gray-300`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-gray-700`
  - `--ddga-gray-950`
  - `--ddga-radius-sm`
  - `--ddga-shadow-md`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-text-error`
  - `--ddga-text-placeholder`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`
  - `--ddga-text-tertiary`

#### Textarea

- `variant` · `"default" | "filled-lighter" | "filled-darker"` · الافتراضي `'default'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `label` · `react.ReactNode` · الافتراضي غير محدد
  التسمية الظاهرة للحقل، وتُربط بمنطقة النص تلقائيًا عبر `htmlFor` و`id`.
  ربط Laravel · خاصية Blade

- `helperText` · `react.ReactNode` · الافتراضي غير محدد
  تلميح يظهر أسفل الحقل ويُخفى أثناء عرض رسالة خطأ.
  ربط Laravel · خاصية Blade

- `helperIcon` · `react.ReactNode` · الافتراضي غير محدد
  أيقونة بحجم 16px قبل `helperText`، وهي "Swap Icon" لدى SDGA. القيمة الافتراضية دائرة المساعدة لدى SDGA.
  ربط Laravel · خاصية Blade

- `errorMessage` · `react.ReactNode` · الافتراضي غير محدد
  الرسالة التي تظهر أسفل الحقل عند ضبط `error` على `true`.
  ربط Laravel · خاصية Blade

- `error` · `boolean` · الافتراضي غير محدد
  علّم الحقل على أنه غير صالح: يضبط `aria-invalid` ويطبق تنسيق الخطأ.
  ربط Laravel · خاصية Blade

- `resize` · `"vertical" | "none"` · الافتراضي `'vertical'`
  مقبض تغيير الحجم الرأسي. تمنع `none` تغييره لتخطيط ثابت. تُحذف الإمكانات الأفقية أو الثنائية لأنها تفسد
  تخطيط النموذج.
  ربط Laravel · خاصية Blade

</details>

<a id="timeline"></a>

## مخطط زمني

**عرض البيانات** · `DgaTimeline` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

مخطط زمني عمودي في React لسجل الطلبات وتتبع المعاملات وموجز النشاط، بعلامات حالة وأيقونات وصور رمزية. يستخدم دلالات القائمة المرتبة.

### إمكانية الوصول والسلوك

يعرض Timeline قائمة مرتبة، لذا يعلن قارئ الشاشة عدد الأحداث وترتيبها. يجب أن يذكر نص كل عنصر ما حدث ومتى، لأن حالة العلامة والأيقونات زخرفية.

ثبّت ترتيباً واحداً في المنتج كله: الأحدث أولاً أو الأقدم أولاً.

[أمثلة PHP وBlade](examples.ar.md#timeline) · [القالب](../resources/views/components/timeline.blade.php) · [الصنف](../src/Components/DgaTimeline.php)

**مدخلات Blade المعلنة** · `items`, `orientation`, `size`

<details>
<summary>تفاصيل المصدر وخصائص API (3)</summary>

- الاعتماديات
  - `../../utils/cn`
  - `class-variance-authority`
- قواعد الوسائط
  - `(forced-colors:active)`
- الحركة
  - `لا توجد`
- رموز التصميم
  - `--ddga-color-border`
  - `--ddga-color-error`
  - `--ddga-color-info`
  - `--ddga-color-success`
  - `--ddga-color-warning`
  - `--ddga-font-size-sm`
  - `--ddga-font-size-xs`
  - `--ddga-radius-full`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-space-5`
  - `--ddga-text-primary`
  - `--ddga-text-tertiary`
  - `--ddga-timeline-dot-size`
  - `--ddga-timeline-gap`
  - `--ddga-timeline-node-color`
  - `--ddga-timeline-node-size`
  - `--ddga-timeline-rail-gap`

#### Timeline

- `size` · `"sm" | "md"` · الافتراضي `'md'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `orientation` · `"vertical" | "horizontal"` · الافتراضي `'vertical'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

#### TimelineContent

سمات العنصر والمحتوى الداخلي.

#### TimelineDescription

سمات العنصر والمحتوى الداخلي.

#### TimelineItem

سمات العنصر والمحتوى الداخلي.

#### TimelineMarker

- `status` · `"default" | "error" | "success" | "warning" | "info"` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### TimelineTime

سمات العنصر والمحتوى الداخلي.

#### TimelineTitle

سمات العنصر والمحتوى الداخلي.

</details>

<a id="toggle"></a>

## زر تبديل

**الأزرار والإجراءات** · `DgaToggle` · الصنف الأساسي `Toggle` · امتداد لصنف أصلي

زر تبديل ثنائي الحالة في React لأشرطة الأدوات وأدوات التنسيق، بأنماط وأحجام. يعرض aria-pressed ويدعم الاستخدام بأيقونة فقط مع تسمية.

### إمكانية الوصول والسلوك

يستخدم Toggle زراً أصلياً يعرض حالته عبر `aria-pressed`، لذا يعلن قارئ الشاشة "مضغوط" أو "غير مضغوط". يقلب مفتاحا Space وEnter الحالة.

تحتاج أزرار التبديل ذات الأيقونة فقط إلى `aria-label` يسمي الأداة نفسها، لأن `aria-pressed` يعلن الحالة. تغير حالة الضغط التعبئة إلى جانب اللون، لذا لا تعتمد على اللون وحده.

[أمثلة PHP وBlade](examples.ar.md#toggle) · [القالب](../resources/views/components/toggle.blade.php) · [الصنف](../src/Components/DgaToggle.php)

**مدخلات Blade المعلنة** · `variant`, `size`, `pressed`, `defaultPressed`, `disabled`, `label`

<details>
<summary>تفاصيل المصدر وخصائص API (6)</summary>

- الاعتماديات
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `background-color .15s,border-color .15s,color .15s`
  - `none`
- رموز التصميم
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-color-primary`
  - `--ddga-color-primary-foreground`
  - `--ddga-color-primary-hover`
  - `--ddga-color-ring`
  - `--ddga-font-size-base`
  - `--ddga-font-size-lg`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-medium`
  - `--ddga-radius-sm`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-text-primary`

#### Toggle

- `variant` · `"outline" | "default"` · الافتراضي `'default'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `size` · `"sm" | "md" | "lg"` · الافتراضي `'md'`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

- `pressed` · `boolean` · الافتراضي غير محدد
  الحالة المتحكَّم بها للمفتاح.
  ربط Laravel · خاصية Blade

- `defaultPressed` · `boolean` · الافتراضي `false`
  حالة المفتاح عند عرضه أول مرة. استخدم `defaultPressed` إذا لم تكن بحاجة إلى التحكم في الحالة.
  ربط Laravel · خاصية Blade

- `onPressedChange` · `(pressed: boolean) => void` · الافتراضي غير محدد
  الاستدعاء الذي يُطلَق عند تغير حالة المفتاح.
  ربط Laravel · حدث DOM `dga-change`

</details>

<a id="tooltip"></a>

## تلميح

**التنبيهات وحالات الانتظار** · `DgaTooltip` · الصنف الأساسي `DgaComponent` · واجهة مخصّصة

تلميح متاح الوصول في React مبني على Radix يظهر عند مرور المؤشر والتركيز، مع مشغل HelpIcon ونمط بعنوان وأيقونة وسطح معكوس. جاهز للاتجاه العربي.

### إمكانية الوصول والسلوك

يظهر التلميح عند مرور المؤشر وعند التركيز بلوحة المفاتيح، ويغلقه مفتاح Escape. يربط Radix المحتوى بالمشغل، لذا يقرأ قارئ الشاشة التلميح عند التركيز على المشغل.

يجب أن يكون المشغل نفسه قابلاً للتركيز، لذا غلف زراً أو رابطاً بـ `TooltipTrigger asChild`. أبق النص قصيراً، لأن التلميحات لا تناسب الفقرات.

[أمثلة PHP وBlade](examples.ar.md#tooltip) · [القالب](../resources/views/components/tooltip.blade.php) · [الصنف](../src/Components/DgaTooltip.php)

**مدخلات Blade المعلنة** · `id`, `trigger`, `label`, `title`, `text`, `side`, `align`, `sideOffset`, `arrow`, `open`, `defaultOpen`, `disableHoverableContent`, `delayDuration`, `disabled`, `inverted`, `icon`

<details>
<summary>تفاصيل المصدر وخصائص API (40)</summary>

- الاعتماديات
  - `../../providers/DgaContext`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- قواعد الوسائط
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- الحركة
  - `لا توجد`
- رموز التصميم
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-regular`
  - `--ddga-font-weight-semibold`
  - `--ddga-gray-100`
  - `--ddga-gray-50`
  - `--ddga-gray-700`
  - `--ddga-gray-800`
  - `--ddga-radius-full`
  - `--ddga-radius-sm`
  - `--ddga-shadow-lg`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-text-primary`
  - `--ddga-tooltip-heading`
  - `--ddga-tooltip-paragraph`
  - `--ddga-tooltip-surface`
  - `--ddga-z-popover`

#### HelpIcon

- `inverted` · `boolean` · الافتراضي `false`
  استخدم خلفية داكنة (gray-800) عوضًا عن البطاقة الفاتحة الافتراضية. يطابق ذلك نمط `Inverted` في SDGA.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `title` · `react.ReactNode` · الافتراضي غير محدد
  عنوان غامق يظهر أعلى نص المتن.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `arrow` · `boolean` · الافتراضي `true`
  إظهار المنقار المتجه إلى العنصر المشغّل. القيمة الافتراضية true.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `label *` · `string` · الافتراضي غير محدد
  الاسم المتاح لمفتاح المساعدة، إذ لا يحتوي الرمز على نص.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `children *` · `react.ReactNode` · الافتراضي غير محدد
  نص جسم التلميح.
  ربط Laravel · محتوى داخلي أو مخطط

- `className` · `string` · الافتراضي غير محدد
  صنف زر العنصر المشغّل.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `side` · `"top" | "right" | "bottom" | "left"` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `sideOffset` · `number` · الافتراضي `6`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `align` · `"center" | "start" | "end"` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `open` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `defaultOpen` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onOpenChange` · `(open: boolean) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `delayDuration` · `number` · الافتراضي `700`
  المدة من دخول المؤشر إلى العنصر المشغّل حتى فتح التلميح. تتجاوز الخاصية التي تحمل الاسم نفسه والممررة
  إلى Provider.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### Tooltip

- `children` · `ReactNode` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · محتوى داخلي أو مخطط

- `open` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `defaultOpen` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · خاصية Blade

- `onOpenChange` · `(open: boolean) => void` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · حدث DOM `dga-open-change`

- `delayDuration` · `number` · الافتراضي `700`
  المدة من دخول المؤشر إلى العنصر المشغّل حتى فتح التلميح. تتجاوز الخاصية التي تحمل الاسم نفسه والممررة
  إلى Provider.
  ربط Laravel · خاصية Blade

- `disableHoverableContent` · `boolean` · الافتراضي `false`
  عند ضبط الخاصية على `true`، يُغلق التلميح بمجرد مغادرة المؤشّر للعنصر الذي أظهره، حتى عند محاولة تحريك
  المؤشّر إلى محتوى التلميح.
  ربط Laravel · خاصية Blade

#### TooltipContent

- `inverted` · `boolean` · الافتراضي `false`
  استخدم خلفية داكنة (gray-800) عوضًا عن البطاقة الفاتحة الافتراضية. يطابق ذلك نمط `Inverted` في SDGA.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `title` · `react.ReactNode` · الافتراضي غير محدد
  عنوان غامق يظهر أعلى نص المتن.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `icon` · `react.ReactNode` · الافتراضي غير محدد
  شارة مساعدة بادئة. تعرِض `true` دائرة المساعدة بعلامة استفهام لدى SDGA، أو مرّر عقدة خاصة بك.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `arrow` · `boolean` · الافتراضي `true`
  إظهار المنقار المتجه إلى العنصر المشغّل. القيمة الافتراضية true.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `side` · `"top" | "right" | "bottom" | "left"` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `sideOffset` · `number` · الافتراضي `6`
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `align` · `"center" | "start" | "end"` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `alignOffset` · `number` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `arrowPadding` · `number` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `avoidCollisions` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `collisionBoundary` · `Element | Element[]` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `collisionPadding` · `number | Partial<Record<"top" | "right" | "bottom" | "left", number>>` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `collisionStrategy` · `CollisionStrategy` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `sticky` · `Sticky` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `hideWhenDetached` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `updatePositionStrategy` · `UpdatePositionStrategy` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `forceMount` · `true` · الافتراضي غير محدد
  يُستخدم لفرض الإبقاء على التركيب عند الحاجة إلى تحكم أكبر. يفيد عند التحكم في الحركة باستخدام مكتبات
  الحركة في React.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `aria-label` · `string` · الافتراضي غير محدد
  تسمية أكثر وصفًا لغرض الوصول.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onEscapeKeyDown` · `(event: KeyboardEvent) => void` · الافتراضي غير محدد
  معالج حدث يُستدعى عند ضغط مفتاح Escape. يمكن منعه.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

- `onPointerDownOutside` · `(event: PointerDownOutsideEvent) => void` · الافتراضي غير محدد
  معالج يُستدعى عند وقوع حدث `pointerdown` خارج `Tooltip`. يمكن منع السلوك الافتراضي.
  ربط Laravel · عنصر فرعي مركب. راجع إعدادات الأب أو المحتوى الداخلي.

#### TooltipTrigger

- `asChild` · `boolean` · الافتراضي غير محدد
  لم يوضّح المصدر سلوكًا إضافيًا لهذه الخاصية.
  ربط Laravel · تركيب React أو ref. استخدم slot أو مرجع القالب.

</details>

</div>
