<div dir="rtl" lang="ar">

# رموز التصميم والخطوط

[English](design-token-mapping.md) / [التوثيق](README.ar.md) / [دليل المكوّنات](components.ar.md)

استخدم رموز DGA الدلالية للوحة الألوان والخطوط والمسافات والاستجابة والوضع الداكن دون تغيير بنية المكوّنات.

<a id="apply-a-theme-to-one-section"></a>

## تطبيق مظهر على قسم واحد

استخدم المزوّد لتحديد لوحة محلية واتجاه ووضع.

<div dir="ltr">

```blade
<x-dga::dga-provider
    locale="ar"
    dir="rtl"
    mode="dark"
    :theme="['primary' => 'lavender']"
>
    <x-dga::button>إرسال الطلب</x-dga::button>
</x-dga::dga-provider>
```

</div>

في مظهر `Tailwind 4`، اربط فقط الأدوار الدلالية التي يستخدمها التطبيق المضيف.

<div dir="ltr">

```css
@theme inline {
    --color-service-brand: var(--ddga-color-primary);
    --color-service-ink: var(--ddga-text-primary);
    --radius-service: var(--ddga-radius-md);
}
```

</div>

<a id="published-token-groups"></a>

## مجموعات الرموز المنشورة

تحافظ الحزمة على أسماء الخصائص العامة من <span dir="ltr">`@dev-dga/css`</span> و<span dir="ltr">`@dev-dga/tokens`</span>
بالإصدار 1.9.0. يتحقق البناء من جميع الأسماء وعددها 318 قبل إصدار `CSS`.
يثبت هذا العدد تغطية الرموز، ولا يثبت التكافؤ البصري على مستوى المكوّن.

| مجموعة المصدر | الخصائص المنشورة | الاستخدام |
| --- | --- | --- |
| `colors` و`text` | <span dir="ltr">`--ddga-color-*`</span> و<span dir="ltr">`--ddga-text-*`</span> | الأسطح والنصوص والمدخلات والحدود والحالات والتركيز |
| `saGreen` و`brand` و`gray` | <span dir="ltr">`--ddga-sa-*`</span> و<span dir="ltr">`--ddga-brand-*`</span> و<span dir="ltr">`--ddga-gray-*`</span> | الدرجات من 25 إلى 950 ولون العلم السعودي |
| `error` و`warning` و`success` و`info` و`gold` و`lavender` | <span dir="ltr">`--ddga-{group}-{step}`</span> | لوحات الحالات والألوان المساعدة |
| `alphaWhite` و`alphaBlack` و`alphaBrand` و`alphaStatus` | <span dir="ltr">`--ddga-alpha-{family}-{step}`</span> | شفافية الأبيض والحبر والهوية والحالات |
| `chart` | <span dir="ltr">`--ddga-chart-1`</span> إلى <span dir="ltr">`--ddga-chart-6`</span> | ألوان سلاسل البيانات |
| `typography` | <span dir="ltr">`--ddga-font-*`</span> | العائلات والأوزان والأحجام وارتفاع السطر والتباعد |
| `typeRoles` | <span dir="ltr">`--ddga-type-{role}-*`</span> | 12 دورًا للنصوص والعناوين |
| `spacing` و`spaceRoles` | <span dir="ltr">`--ddga-space-*`</span> | المقياس وفجوات الأقسام والمحتوى والأيقونات |
| `radius` و`shadows` و`blur` | <span dir="ltr">`--ddga-radius-*`</span> و<span dir="ltr">`--ddga-shadow-*`</span> و<span dir="ltr">`--ddga-blur-*`</span> | الزوايا والارتفاع والضبابية |
| `layout` | <span dir="ltr">`--ddga-layout-*`</span> | عرض الحاوية والفقرة والعروض المسماة |
| `zIndex` | <span dir="ltr">`--ddga-z-overlay`</span> و<span dir="ltr">`--ddga-z-modal`</span> و<span dir="ltr">`--ddga-z-popover`</span> و<span dir="ltr">`--ddga-z-toast`</span> | القيم 60 و61 و62 و70 |

يبدأ الدور الأساسي من `brand 600` بالقيمة `#1B8354`. يستخدم التحويم والنشاط
`brand 700` و`900`. يعتمد التركيز على <span dir="ltr">`--ddga-color-focus-ring`</span> الذي يشير إلى النص
الأساسي. يضيف الوضع الداكن 28 تجاوزًا دلاليًا للأسطح والحبر ونصوص الحالات
والظلال. تبقى رموز الحالات والأحجام داخل قواعد المكوّنات المنشورة.

<a id="scope-and-override-tokens"></a>

## نطاق الرموز وتجاوزاتها

تستخدم المكوّنات المستقلة <span dir="ltr">`.dga`</span>، وتستخدم أغلفة Filament الأصلية <span dir="ltr">`.dga-theme`</span>.
يطبّق وضعا <span dir="ltr">`full()`</span> و<span dir="ltr">`panelTheme()`</span> السمة الكاملة على اللوحة التي تحمل العلامة <span dir="ltr">`template[data-dga-panel]`</span> فقط. لا تطبق الحزمة إعادة ضبط عامة غير مشروطة.
يفعّل صنف <span dir="ltr">`.dark`</span> في Filament والسمة `data-theme="dark"` قواعد الوضع الداكن. يمنع
النطاق `CSS` المزوّد الفاتح من وراثة قواعد داكنة من سلفه، ويمكن لمزوّد داكن متداخل
تفعيل الوضع مرة أخرى.

أسماء اللوحات المدعومة هي `sa-green` و`gray` و`error` و`warning` و`success` و`info` و`gold`
و`lavender`.

<div dir="ltr">

```css
.service-brand {
    --dga-brand-600: #1b8354;
    --dga-brand-700: #166a45;
    --dga-brand-foreground: #fff;
}
```

</div>

ترث الأسماء البديلة <span dir="ltr">`--dga-brand-25`</span> حتى <span dir="ltr">`--dga-brand-950`</span> و
<span dir="ltr">`--dga-brand-foreground`</span> عبر المكوّنات المتداخلة. يحتفظ الدور المحذوف بالافتراضي
الأصلي. تغيّر قيمة hex واحدة الدرجة 600 فقط. وفّر المقياس الكامل لحالات التحويم
والنشاط والتعطيل، ثم افحص تباين النص في الوضعين الفاتح والداكن بعد كل تجاوز.

تبدّل [اختبارات المزوّد](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/themes.mjs)
الأوضاع المتداخلة وتفحص الاتجاه وألوان عناصر التحكم والمحتوى خارج الحزمة. يشرح
[دليل التباين](migration-progress.ar.md#visual-comparison) تعديلات الألوان الستة
المقاسة للحقول والأوامر وشرائط التمرير والروابط النشطة.

<a id="responsive-and-motion-rules"></a>

## قواعد الاستجابة والحركة

تستبدل استعلامات الأدوار المتجاوبة 28 قيمة تحت `960px` وتحت `600px`. وتختلف هذه
القيم عن نقاط التوقف المساعدة `640` و`768` و`1024` و`1280` و`1536px`. لا تثبّت الحزمة
مظهر Tailwind أو شبكة أو `preflight` أو نقطة توقف عامة. تحترم محولات Blade تفضيل
الحركة المخفّضة بإيقاف مدة الحركة والانتقال.

<a id="typography-and-fonts"></a>

## الخطوط والطباعة

تبدأ مكدسات العربية والإنجليزية بخط `IBM Plex Sans Arabic`. تغطي الأجزاء العربية
واللاتينية المحلية الأوزان 400 و500 و600 و700. يوفر IBM Plex Mono الجزء اللاتيني
400 للكود. تظهر `Noto Sans Arabic` و`Inter` و`sans-serif` و`monospace` كبدائل من المصدر.
لا ترسل الحزمة طلبات إلى خدمات خطوط خارجية.

راجع [ترخيص الخط العربي](../licenses/ibm-plex-sans-arabic.txt) و[ترخيص الخط
أحادي المسافة](../licenses/ibm-plex-mono.txt).

<a id="rebuild-published-assets"></a>

## إعادة بناء الأصول المنشورة

نفّذ الأوامر التالية من جذر المستودع عند تغيير رمز أو تحديث حزم المصدر المثبتة.

<div dir="ltr">

```sh
npm ci
npm run build
php artisan filament:assets
```

</div>

يستخرج البناء الخطوط المحلية، ويقرأ CSS وتعريفات اللوحات المثبتة، ويحافظ على
أصناف المكوّنات وطبقات التتابع واستعلامات الوسائط والإطارات الرئيسية، ويفحص
المحددات غير المقيّدة، ويتحقق من أسماء الرموز ثم يصغّر CSS. يجمع Vite مزوّدي
Alpine في حزمة مستقلة. لا يوجد تحويل للرموز في المتصفح.

راجع اللوحات والمحددات والأدوار المتجاوبة والأصول التي تغيرت قبل تحديث الإصدارات
المثبتة. أعد البناء وقارن العينات في الاتجاهين والوضعين. لا يعيد البناء كتابة
PHP أو Blade أو الترجمات التي جرت مراجعتها.

مشروع مجتمعي مستقل وغير رسمي. لا تتبع الحزمة هيئة الحكومة الرقمية السعودية.

</div>
