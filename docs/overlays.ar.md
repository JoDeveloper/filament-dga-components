<div dir="rtl" lang="ar">

<a id="dialogs-and-menus"></a>

# النوافذ والقوائم

[التوثيق](README.ar.md) / [دليل المكوّنات](components.ar.md) / [English](overlays.md)

استخدم هذه المكوّنات لإنشاء نوافذ الحوار والألواح والقوائم والنوافذ المنبثقة في Filament وBlade وLivewire.

<a id="start-with-a-schema"></a>

## ابدأ بمخطط

<div dir="ltr">

```php
use FilamentDga\Components\DgaDrawer;
use FilamentDga\Components\DgaDropdownMenu;
use FilamentDga\Components\DgaModal;
use FilamentDga\Components\DgaPopover;
use FilamentDga\Components\DgaSlideoutMenu;

$links = [['label' => 'الطلبات', 'href' => '/requests']];

$schema->components([
    DgaModal::make('review')
        ->title('مراجعة الطلب')
        ->trigger('مراجعة')
        ->modal(),
    DgaDrawer::make('details')
        ->title('تفاصيل الطلب')
        ->modal(false),
    DgaSlideoutMenu::make('services')
        ->title('الخدمات')
        ->items($links)
        ->modal(false),
    DgaDropdownMenu::make('actions')
        ->trigger('إجراءات')
        ->items($links)
        ->modal(false),
    DgaPopover::make('help')
        ->trigger('مساعدة')
        ->text('أدخل رقم الطلب.')
        ->modal(),
]);
```

</div>

<a id="choose-an-overlay"></a>

## اختر نوع النافذة

تقبل كل نافذة `modal` و`open` و`defaultOpen` في PHP. تقبل كل دالة قيمة منطقية أو إغلاق Filament. تستخدم Blade السمات <span dir="ltr">`:modal`</span> و<span dir="ltr">`:open`</span> و<span dir="ltr">`:default-open`</span>. تتقدم قيمة `open` الصريحة على `defaultOpen` عند التهيئة.

| مكوّن Filament | مكوّن Blade | قيمة `modal` الافتراضية |
| --- | --- | --- |
| `DgaModal` | `x-dga::modal` | `true` |
| `DgaDrawer` | `x-dga::drawer` | `true` |
| `DgaSlideoutMenu` | `x-dga::slideout-menu` | `true` |
| `DgaDropdownMenu` | `x-dga::dropdown-menu` | `true` |
| `DgaPopover` | `x-dga::popover` | `false` |

تتبع هذه القيم جذور Dialog وDropdownMenu وPopover في Dev-DGA React 1.9.0. يستخدم اللوح المنزلق سطحًا رماديًا في جهة بداية النص. تستخدم القوائم المنسدلة إزاحة افتراضية مقدارها ستة بكسلات. تتوقف الأسهم عند الطرفين ما لم تفعّل `loop`.

<a id="connect-blade-and-livewire"></a>

## اربط Blade وLivewire

اربط خاصية عامة منطقية لتحديث الحالة في الاتجاهين. يستخدم المثال `public bool $reviewing = false;` في مكوّن Livewire.

<div dir="ltr">

```blade
<x-dga::modal
    id="review"
    title="مراجعة الطلب"
    trigger="مراجعة"
    wire:model.live="reviewing"
>
    <x-dga::popover trigger="مساعدة" modal>
        تحقق من تفاصيل الطلب قبل الإرسال.
    </x-dga::popover>

    <x-slot:footer>
        <x-dga::button x-on:click="$dispatch('dga-close')">
            إغلاق
        </x-dga::button>
    </x-slot:footer>
</x-dga::modal>

<x-dga::drawer title="تفاصيل الطلب" :modal="false">
    معلومات الطلب
</x-dga::drawer>
```

</div>

استخدم `x-model` للحالة المحلية في Alpine. يغلق حدث `dga-close` الصادر من عنصر فرعي أقرب نافذة. أرسل `dga-open` أو `dga-close` مع `{id: 'review'}` لاستهداف مثيل محدد. يعرض `dga-open-change` حالتي `open` ومعرّف اللوحة.

تملك قائمة الإجراءات المنسدلة معرّف لوحة مستقلًا يظهر في مشغّلها ضمن `aria-controls`. استخدم معرّفات ثابتة للأحداث الإجرائية. في حلقة Livewire، أعطِ كل غلاف متكرر مفتاحًا يعتمد على معرّف السجل.

<a id="understand-focus-and-dismissal"></a>

## افهم التركيز والإغلاق

<a id="modal-overlays"></a>

### النوافذ المشروطة

- تحصر النافذة المشروطة تركيز لوحة المفاتيح، وتوقف تمرير المستند، وتمنع عناصر الخلفية. يغلق النقر خارجها الطبقة النشطة. تجعل النوافذ المنبثقة والقوائم المشروطة العناصر المحيطة غير فعالة مؤقتًا.
- يكرر Tab وShift مع Tab المرور بين عناصر الحوار والنافذة المنبثقة. يغلق Escape أقرب طبقة نشطة ويعيد التركيز إلى زر فتحها.
- يمنع <span dir="ltr">`dismissible(false)`</span> الإغلاق عبر Escape أو النقر خارج Modal وDrawer. أبقِ إجراء إغلاق يمكن الوصول إليه، وامنح كل حوار عنوانًا أو تسمية متاحة.

<a id="nonmodal-overlays"></a>

### النوافذ غير المشروطة

- مع <span dir="ltr">`modal(false)`</span> تبقى الصفحة قابلة للتفاعل والتمرير. يغلق النقر خارج النافذة أو نقل التركيز اللوحة ويحافظ على العنصر الخارجي الذي اختاره المستخدم. يختفي التظليل الخلفي.
- تستخدم القوائم مفاتيح الأسهم وHome وEnd والبحث بحروف البداية. يتبع اتجاه القوائم الفرعية RTL أو LTR. يتيح `loop` الالتفاف عند الطرفين.

<a id="tooltips"></a>

### التلميحات

يصف التلميح مشغّله عبر `aria-describedby`. يشارك المشغّل وحده في ترتيب التركيز. يبقى التلميح مفتوحًا أثناء تركيز لوحة المفاتيح على المشغّل أو مرور المؤشر فوق المشغّل أو المحتوى القابل للتحويم. يدعم ذلك [المعيار 1.4.13 في إرشادات DGA](https://dga.gov.sa/sites/default/files/2024-05/Guideline%20For%20Web%20Accessibility%20of%20Digital%20Channels%20Content%20to%20Serve%20People%20with%20Disabilities%20and%20the%20Elderly-V2.0_0.pdf#page=57) عند تداخل وسائل الإدخال. يغلق Escape الأول المساعدة المركّز عليها داخل الحوار ويترك الحوار مفتوحًا. استخدم نافذة منبثقة للمحتوى التفاعلي.

تبقى اللوحة داخل شجرة DOM الخاصة بالمكوّن أثناء تحديثات Livewire. تقتصر مفاتيح الأسطح الداخلية على عناصر الغلاف نفسه. يعيد الإغلاق أو إزالة المكوّن حالات `inert` السابقة ويفصل المراقبات.

<a id="verification"></a>

## التحقق

شغّل `vendor/bin/phpunit --filter OverlayParityTest` للتحقق من عقد الخادم. ومع تشغيل بيئة العمل، شغّل [فحص المتصفح](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/overlays.mjs). يتحقق الفحص من الوضعين وفحوص axe لحالة الفتح وتركيز لوحة المفاتيح والإغلاق المتداخل وإعادة عرض Livewire والتنظيف. اضبط `DGA_URL` لتغيير عنوان بيئة العمل.

> مشروع مجتمعي مستقل وغير رسمي. لا تتبع هذه الحزمة هيئة الحكومة الرقمية السعودية، ولم تصدرها الهيئة أو تعتمدها ولا تتولى صيانتها.

</div>
