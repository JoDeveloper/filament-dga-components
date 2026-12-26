<div dir="rtl" lang="ar">

<a id="commands-and-sliders"></a>

# الأوامر وأشرطة التمرير

[التوثيق](README.ar.md) / [دليل المكوّنات](components.ar.md) / [English](commands-and-sliders.md)

استخدم هذه المكوّنات لإنشاء قوائم أوامر قابلة للبحث ونطاقات رقمية يتم التحقق منها في Filament وBlade وLivewire.

<a id="start-with-a-command"></a>

## ابدأ بلوحة أوامر

<div dir="ltr">

```blade
<x-dga::command
    label="الخدمات"
    trigger="بحث"
    placeholder="ابحث عن خدمة"
    :items="[
        ['label' => 'تجديد رخصة', 'value' => 'renew'],
        ['label' => 'متابعة الطلب', 'value' => 'track'],
    ]"
    dialog
    shortcut="m"
    wire:model.live="selected"
/>
```

</div>

حمّل [إضافة اللوحة أو أصول الصفحة المستقلة](architecture.ar.md) مرة واحدة. يستخدم المكوّن مثيل Alpine الموجود في الصفحة. تعرض [صفحة عناصر التحكم المحلية](http://127.0.0.1:8731/controls) و[مثال Livewire](https://github.com/JoDeveloper/filament-dga-components/blob/main/workbench/ControlForm.php) الإعداد الكامل.

<a id="filter-commands"></a>

## تصفية الأوامر

سجّل دالة تصنيف واحدة بعد <span dir="ltr">`@dgaScripts`</span> وقبل بدء Livewire. تستقبل الدالة القيمة الثابتة والبحث بعد حذف المسافات ومصفوفة الكلمات المفتاحية. أعد درجة محدودة بين 0 و1. تخفي الدرجة صفر العنصر، وتضع الدرجات الأعلى في المقدمة. تحدد أعلى نتيجة ظاهرة ترتيب المجموعة. يحافظ التعادل على ترتيب المصدر، ويعيد مسح البحث الترتيب الأصلي.

<div dir="ltr">

```blade
<x-dga::command
    label="الخدمات"
    filter="license"
    :items="[
        ['label' => 'تجديد رخصة', 'value' => 'renew', 'keywords' => ['رخصة']],
        ['label' => 'متابعة الطلب', 'value' => 'track', 'keywords' => ['طلب']],
    ]"
/>

@dgaScripts
<script>
    const unregister = window.DgaCommand.registerFilter(
        'license',
        (value, search, keywords) => {
            if (value.startsWith(search)) return 1

            return keywords.some(word => word.startsWith(search)) ? 0.8 : 0
        },
    )
</script>
@livewireScripts
```

</div>

استدعِ <span dir="ltr">`unregister()`</span> عند إزالة التسجيل الخاص بالصفحة. يطلق المصنّف المفقود أو الذي يفشل الحدث `dga-filter-error` ويعرض رسالة مترجمة. يبحث المصنّف الافتراضي في التسميات والقيم والكلمات المفتاحية دون إرسال طلب إلى الخادم. اضبط <span dir="ltr">`shouldFilter(false)`</span> للحفاظ على الترتيب الذي مررته. سجّل شيفرة موثوقة من التطبيق فقط.

في لوحة الأوامر المضمنة، اربط القيمة المظللة باستخدام `x-model` أو `wire:model`. يعرض الحدثان `dga-value-change` و`dga-select` القيمة في `event.detail.value`. استخدم `dga-open-change` مع نافذة الحوار. اضبط <span dir="ltr">`:shortcut="false"`</span> عندما لا يلائم الاختصار الصفحة.

تنقل مفاتيح الأسهم بين العناصر المفعلة، وينقل Home وEnd التركيز إلى أول عنصر وآخره. يفعّل Enter الأمر، ويغلق Escape نافذة الحوار. يتيح <span dir="ltr">`loop()`</span> الالتفاف عند طرفي القائمة.

<a id="filter-in-a-filament-schema"></a>

## التصفية في Filament وLivewire

استخدم دالة PHP عندما يعتمد الترتيب على بيانات التطبيق. يرسل مخطط Livewire نص البحث إلى الخادم، ويؤخر عمليات البحث غير الفارغة 150 ميلي ثانية، ويتجاهل النتائج القديمة. تحقّق من صلاحية تنفيذ العملية المختارة بشكل مستقل.

<div dir="ltr">

```php
use FilamentDga\Components\DgaCommand;

DgaCommand::make('requests')
    ->label('ابحث عن خدمة')
    ->items([
        [
            'label' => 'تجديد رخصة',
            'value' => 'renew',
            'keywords' => ['رخصة'],
        ],
        [
            'label' => 'متابعة الطلب',
            'value' => 'track',
            'keywords' => ['طلب'],
        ],
    ])
    ->filter(static function (string $value, string $search, array $keywords): float {
        if (str_starts_with($value, $search)) {
            return 1;
        }

        return in_array($search, $keywords, true) ? 0.75 : 0;
    });
```

</div>

<a id="start-with-a-range"></a>

## ابدأ بشريط تمرير

<div dir="ltr">

```php
use FilamentDga\Components\DgaSlider;

DgaSlider::make('weight')
    ->label('الوزن')
    ->range(0, 10)
    ->step(0.25)
    ->default([2.25, 8.5])
    ->minStepsBetweenThumbs(2)
    ->preserveThumbOrder()
    ->thumbAlignment('edge')
    ->thumbLabels(['الحد الأدنى', 'الحد الأعلى'])
    ->showValue()
    ->formatValue(':value كجم')
    ->live();
```

```blade
<x-dga::slider
    name="weight"
    label="الوزن"
    dir="rtl"
    :value="[2.25, 8.5]"
    :min="0"
    :max="10"
    :step="0.25"
    :min-steps-between-thumbs="2"
    preserve-thumb-order
    thumb-alignment="edge"
    :thumb-labels="['الحد الأدنى', 'الحد الأعلى']"
    show-value
    format-value=":value كجم"
/>
```

</div>

في Livewire، ابدأ الحالة برقم أو قائمة أرقام، ومرّرها إلى <span dir="ltr">`:value`</span>، ثم أضف `wire:model="weight"`. ينشئ الرقم حقلًا واحدًا، بينما تنشئ القائمة حقل نطاق لكل مقبض، مع أسماء حقول على صورة مصفوفة.

ترسل التغييرات المستمرة الحدث `dga-change`. وترسل تغييرات لوحة المفاتيح أو انتهاء السحب الحدث `dga-commit`. يعرض الحدثان رقمًا أو قائمة في `detail.value`. تطبق <span dir="ltr">`formatValue()`</span> العنصر النائب <span dir="ltr">`:value`</span> على النص المرئي ونص القيمة المتاح لقارئ الشاشة.

<a id="tune-thumb-movement"></a>

## اضبط حركة المقبض

| `thumbAlignment` | حركة المقبض المرئية | حركة المؤشر |
| --- | --- | --- |
| `edge-proportional` (الافتراضي) | يبقى داخل المسار | المسار كاملًا |
| `edge` | يبقى داخل المسار | يبدأ بنصف عرض المقبض من كل طرف |
| `center` | يصل مركز المقبض إلى كل طرف | المسار كاملًا |

يسمح الإعداد الافتراضي بتجاوز المقابض. يتبع المقبض النشط التغيير، وتبقى القيم مرتبة. يقيّد <span dir="ltr">`preserveThumbOrder()`</span> الحركة بالقيم المجاورة، بما في ذلك الفاصل الأدنى. يساوي الفاصل حاصل ضرب `step` في `minStepsBetweenThumbs`، ولذلك يستخدم المثال فاصلًا مقداره 0.5 كجم.

يحدد Home وEnd الحدين، وتحرك الأسهم خطوة واحدة. تحرك Page Up وPage Down وShift مع سهم عشر خطوات. يغيّر RTL والعكس والاتجاه الرأسي اتجاه الحركة.

<a id="choose-the-rendering-path"></a>

## اختر مسار العرض

يبقى شريط Filament الأصلي هو الخيار الافتراضي للنقاط التدريجية والقيم غير الخطية ومرسّمات التلميحات. تستخدم محاذاة DGA وترتيب المقابض والتسميات وعرض القيمة ووضع القراءة فقط والحجم والمسافات وخيارات النموذج الخارجي حقول نطاق أصلية داخل غلاف Filament. اختر مسار عرض واحد لكل حقل.

يتحقق مسار DGA من الحدود والخطوات وعدد عناصر المصفوفة والترتيب والفاصل عند الإرسال. تفرض السكة وLivewire الخطوة الافتراضية، وهي واحد. حدّد خطوة عشرية عندما تقبل القيم الكسور. تحقّق من الحدود والخطوة على الخادم في نماذج الإرسال المستقلة. يتحقق [SliderRangeRule](../src/Support/SliderRangeRule.php) من العلاقات داخل قائمة رقمية.

<a id="verification"></a>

## التحقق

[اختبارات PHP](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Feature/CommandSliderTest.php) · [فحوص المتصفح](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/control-parity.mjs) · [مقارنة تفاعل React](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/slider-reference.mjs)

> مشروع مجتمعي مستقل وغير رسمي. لا تتبع هذه الحزمة هيئة الحكومة الرقمية السعودية، ولم تصدرها الهيئة أو تعتمدها ولا تتولى صيانتها.

</div>
