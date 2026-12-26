<div dir="rtl" lang="ar">

<a id="notifications-and-tag-validation"></a>

# الإشعارات والتحقّق من الوسوم

[التوثيق](README.ar.md) / [دليل المكوّنات](components.ar.md) · [English](notifications-and-tags.md)

استخدم هذين المكوّنين لتنظيم الإشعارات المنبثقة في قوائم انتظار، وعرض تحديثات الحالة عبر Livewire، والتحقّق من الوسوم.

<a id="start-with-a-toast"></a>

## عرض إشعار منبثق

<div dir="ltr">

```blade
<x-dga::notification-toast />

<div style="position: relative; min-height: 16rem">
    <x-dga::notification-toast
        store="requests"
        position="top-end"
        containerized
        :duration="6000"
        close-label="إغلاق"
    />
</div>
```

</div>

حمّل [إضافة اللوحة أو ملفات التنسيق والبرمجة المستقلة](architecture.ar.md) مرة واحدة. في صفحات Livewire المستقلة، ضع <span dir="ltr">`@dgaScripts`</span> قبل <span dir="ltr">`@livewireScripts`</span>. يستخدم المكوّنان نسخة Alpine المحمّلة في الصفحة.

<a id="configure-a-toast-viewport"></a>

## إعداد منطقة عرض الإشعارات

اختر أحد المواضع الستة بالجمع بين `top` أو `bottom` وإحدى القيم `start` أو `center` أو `end`. الموضع الافتراضي هو `bottom-end`. استخدم <span dir="ltr">`:close-button="false"`</span> لإخفاء زر الإغلاق، أو `hide-icon` لإخفاء أيقونة الحالة. لتغيير اتجاه السحب عند إغلاق الإشعار من الاتجاه الرأسي إلى اليسار، استخدم <span dir="ltr">`swipe-direction="left"`</span>.

مدة العرض الافتراضية ٤٬٠٠٠ ملّي ثانية. يمكنك تحديد مدة خاصة لكل إشعار تُطبَّق بدلًا من مدة العرض الافتراضية. لإبقاء الإشعار ظاهرًا، استخدم `0` أو القيمة `Infinity` في JavaScript. يتوقّف العدّ التنازلي مؤقتًا عند مرور المؤشر فوق منطقة العرض، أو انتقال تركيز لوحة المفاتيح إليها، أو فقدان النافذة للتركيز، أو إخفاء الصفحة. يستأنف العدّ بعد زوال جميع هذه الحالات. يغلِق مفتاح `Escape` الإشعار الذي يحظى بتركيز لوحة المفاتيح. تُعلَن الإشعارات من نوع `destructive` فورًا عبر قارئات الشاشة بالأولوية `assertive`.

لعرض رسالة واحدة ضمن الصفحة، حدّد عنوانًا أو ضع المحتوى بين وسمَي المكوّن، واترك الخاصية `store` دون تحديد. يدعم هذا الأسلوب الخاصية `open` والأيقونات المخصّصة ومواضع الإجراءات في Blade. استخدم <span dir="ltr">`:toasts="[$notification]"`</span> لتهيئة القائمة بكائنات PHP أو بمصفوفات بيانات الإشعارات.

<a id="send-from-php"></a>

## إرسال الإشعارات من PHP

<div dir="ltr">

```php
use FilamentDga\Components\DgaNotificationToast;

DgaNotificationToast::make()
    ->title('تم الحفظ')
    ->success()
    ->send();

DgaNotificationToast::make('request-42')
    ->store('requests')
    ->title('تم إرسال الطلب')
    ->body('الطلب رقم ٤٢')
    ->success()
    ->toastAction('عرض الطلب', 'view')
    ->secondaryToastAction('تراجع', 'undo', 'التراجع عن الإرسال')
    ->send();

return redirect()->route('requests.index');
```

</div>

تختار الدالة `store()` قائمة انتظار DGA الافتراضية، وتختار <span dir="ltr">`store('requests')`</span> قائمة باسم `requests`. عند اختيار قائمة، تحفظ الدالة `send()` الرسائل في جلسة Laravel. تعرض منطقة العرض المرتبطة بالقائمة كل رسالة مرة واحدة.

<a id="update-a-queue-from-livewire"></a>

## تحديث قائمة الانتظار عبر Livewire

<div dir="ltr">

```php
$toast = DgaNotificationToast::make('request-42')->store('requests');
$toast
    ->title('جارٍ معالجة الطلب')
    ->info()
    ->persistent()
    ->dispatchTo($this);

// تحديث الإشعار نفسه في طلب لاحق.
DgaNotificationToast::make('request-42')
    ->store('requests')
    ->title('الطلب جاهز')
    ->success()
    ->seconds(5)
    ->dispatchTo($this);

// إغلاق الإشعار من الخادم.
DgaNotificationToast::make('request-42')
    ->store('requests')
    ->dismissFrom($this);
```

</div>

يستخدم Livewire الحدثين `dga-toast` و`dga-toast-dismiss`. تُرجع الدالة <span dir="ltr">`toToast()`</span> بيانات الإشعار التي تُرسل إلى القائمة. تظهر العناوين والأوصاف وتسميات الإجراءات كنصوص. يمكنك استخدام <span dir="ltr">`actions()`</span> مع إشعارات Filament الأصلية.

تُطلق إجراءات القائمة حدث المتصفّح `dga-toast-action`، وينتقل الحدث إلى العناصر الأب حاملًا البيانات <span dir="ltr">`{store, id, key}`</span>. حدّد دالة معالجة الحدث صراحةً، وتحقّق من الصلاحيات عند تنفيذ الإجراء على الخادم.

<div dir="ltr">

```blade
<div
    x-data
    x-on:dga-toast-action="
        if ($event.detail.key === 'view') {
            $wire.viewRequest($event.detail.id)
        }
    "
>
    <x-dga::notification-toast store="requests" />
</div>
```

</div>

<a id="use-the-javascript-store"></a>

## استخدام مخزن الإشعارات في JavaScript

استخدم `window.DgaToasts` بعد تحميل ملف JavaScript الخاص بالحزمة. يشير `toast` إلى دالة الإشعارات الافتراضية و`toastStore` إلى مخزنها. تُرجع <span dir="ltr">`store(name)`</span> مثيل المخزن نفسه في كل مرة تستخدم فيها الاسم ذاته.

<div dir="ltr">

```js
const { toast, store, createToast } = window.DgaToasts

toast.success('تم حفظ التغييرات')

const requests = store('requests')
const notify = createToast(requests)
const unsubscribe = requests.subscribe(() => {
    console.log(requests.getSnapshot().map(item => item.id))
})

const id = notify.info('جارٍ الإرسال', { duration: 0 })

notify.success('تم الإرسال', {
    id,
    description: 'الطلب رقم ٤٢',
    action: {
        label: 'عرض',
        onClick: () => location.assign('/requests/42'),
    },
    secondaryAction: {
        label: 'تراجع',
        altText: 'التراجع عن الإرسال',
        onClick: () => console.log('تراجع'),
    },
    onDismiss: () => console.log('أُزيل الإشعار', id),
})

unsubscribe()
```

</div>

تُرجع دالة الإشعارات والدوال المساعدة التابعة لها <span dir="ltr">`.default`</span> و<span dir="ltr">`.info`</span> و<span dir="ltr">`.success`</span> و<span dir="ltr">`.warning`</span> و<span dir="ltr">`.error`</span> و<span dir="ltr">`.destructive`</span> معرّف الإشعار. الدالة <span dir="ltr">`.error`</span> اسم بديل للدالة <span dir="ltr">`.destructive`</span>. يمكن استخدام المعرّف نفسه في قائمتين مختلفتين. عند إعادة إرسال المعرّف داخل القائمة نفسها، يحلّ الإشعار الجديد محلّ السابق بالكامل، ويحتفظ بموضعه، ويبدأ العدّ التنازلي من جديد.

تُنشئ الدالة <span dir="ltr">`createToastStore()`</span> مخزنًا مستقلًا. سجّله قبل تهيئة منطقة العرض المرتبطة باسمه أو استخدام الاسم للمرة الأولى.

<div dir="ltr">

```js
const { createToastStore } = window.DgaToasts
const custom = createToastStore()
DgaToasts.register('requests', custom)
```

</div>

يرفض التسجيل استبدال مخزن مسجّل سابقًا بمثيل مختلف. يمكنك إضافة الإشعارات إلى القائمة قبل تركيب المكوّن في الصفحة. تسري تغييرات الاشتراك تزامنيًا، ولقطات حالة المخزن غير قابلة للتعديل.

| العملية | السلوك |
| --- | --- |
| <span dir="ltr">`store.add(variant, title, options)`</span> | تضيف إشعارًا أو تستبدل الإشعار المطابق للمعرّف، ثم تُبلغ المشتركين. |
| <span dir="ltr">`store.dismiss(id)`</span> أو <span dir="ltr">`notify.dismiss(id)`</span> | تغيّر حالة الإشعار إلى مغلق، ثم تزيله بعد انتهاء حركة الخروج التي تستغرق ٢٠٠ ملّي ثانية. |
| <span dir="ltr">`store.remove(id)`</span> | تزيل الإشعار فورًا وتستدعي `onDismiss` مرة واحدة. |
| <span dir="ltr">`store.__reset()`</span> | تمسح الإشعارات وتلغي عمليات الإزالة المعلّقة وتصفّر عدّاد توليد المعرّفات في الاختبارات أو أمثلة Storybook. |

عند النقر على أيّ من الإجراءين، تُستدعى الدالة المرتبطة به ويُغلَق الإشعار. يمكن للدالة المسجّلة تنفيذ مهام في المتصفّح. لا تفسّر الحزمة النصوص الواردة من الخادم على أنها دوال قابلة للتنفيذ أو شيفرة HTML.

<a id="validate-tags-in-filament"></a>

## التحقّق من الوسوم في Filament

<div dir="ltr">

```php
use FilamentDga\Components\DgaTagInput;

DgaTagInput::make('codes')
    ->label('رموز الخدمات')
    ->required()
    ->maxTags(5)
    ->caseSensitive(false)
    ->allowDuplicates(false)
    ->validate(fn (string $tag, array $tags): bool =>
        $tag !== 'blocked'
        && ($tag !== 'second' || in_array('first', $tags, true)))
    ->live();
```

</div>

تتلقّى دالة التحقّق في `$tag` الوسم المقترح بعد حذف المسافات من طرفيه، وفي `$tags` قائمة الوسوم المقبولة سابقًا بترتيب إضافتها. يدعم Filament حقن التبعيات في الدوال المجهولة. يمكنك أيضًا استخدام <span dir="ltr">`dga(['validate' => $callback])`</span> للحصول على النتيجة نفسها. احرص على خلوّ دالة التحقّق من الآثار الجانبية.

يرسل Livewire طلبًا لكل وسم يجتاز الفحوص المحلية إلى دالة الحقل `acceptsTag` التي تعمل دون إعادة عرض المكوّن. عند إرسال النموذج، يتحقّق Laravel مجددًا من القائمة كاملةً، بما فيها القيم المضافة من خارج واجهة المستخدم.

يعرض `DgaTagInput` حقل `TagsInput` الأصلي في Filament عند غياب الخيارات الخاصة بحزمة DGA. عند تخصيص التحقّق أو سياسة التكرار أو عدد الوسوم أو وضع القراءة فقط أو خيارات شرائح الوسوم، يستخدم الحقل مكوّن DGA المشترك داخل غلاف الحقل في Filament. يظلّ العرض الأصلي في Filament متاحًا لمن يحتاج إلى قوائم الاقتراحات وإعادة ترتيب الوسوم والبادئات واللواحق.

<a id="validate-tags-in-standalone-blade"></a>

## التحقّق من الوسوم في قالب Blade مستقل

سجّل دالة تحقّق باسم محدّد في JavaScript أثناء تهيئة Alpine. يمكنك اختيار الدالة نفسها في Filament عبر <span dir="ltr">`->clientValidator('city')`</span>.

<div dir="ltr">

```js
document.addEventListener('alpine:init', () => {
    Alpine.store('dgaTagValidators', {
        city: (tag, tags) => tag !== 'blocked' && tags.length < 5,
    })
})
```

</div>

<div dir="ltr">

```blade
<x-dga::tag-input
    name="cities[]"
    label="المدن"
    validate="city"
    :max="5"
    :delimiters="[',']"
    x-on:dga-before-tag-add="
        if ($event.detail.value === 'reserved') $event.preventDefault()
    "
/>
```

</div>

يجب أن يطابق اسم دالة التحقّق خاصية معرّفة مباشرةً في المخزن المسجّل. إذا كان الاسم غير معروف، يُرفَض الوسم. يمكن للدالة إرجاع قيمة منطقية مباشرةً أو كائن `Promise` يُرجع قيمة منطقية عند اكتماله. يتيح الحدث القابل للإلغاء `dga-before-tag-add` البيانات <span dir="ltr">`{value, tags}`</span> قبل التحقّق. يقدّم الحدث `dga-change` مصفوفة الوسوم المقبولة في `detail.value`. وإذا أطلقت دالة التحقّق استثناءً، يُطلَق الحدث `dga-tag-validation-error`.

طبّق سياسة التحقّق دائمًا على الخادم. في طلب Laravel عادي، تحقّق من المصفوفة بالشروط نفسها.

<div dir="ltr">

```php
use FilamentDga\Support\TagRule;

$validated = $request->validate([
    'cities' => [
        'required',
        'array',
        new TagRule(
            validate: fn (string $tag, array $tags): bool =>
                ! in_array($tag, ['blocked', 'reserved'], true),
            max: 5,
        ),
    ],
]);
```

</div>

يحاول الحقل إضافة الوسم عند الضغط على مفتاح `Enter` أو إدخال أحد الفواصل المحدّدة. إذا رُفض الوسم، يبقى النص في الحقل لتصحيحه. عند اللصق، يعالج الحقل أجزاء النص المفصولة بفواصل أو بفواصل أسطر بالترتيب، ويحتفظ بالأجزاء المقبولة. يزيل مفتاح `Backspace` آخر شريحة عندما يكون حقل الكتابة فارغًا. عند إعادة ضبط النموذج، تعود القائمة إلى حالتها الأصلية. يرسل النموذج كل وسم مقبول في حقل مخفي مستقل يحمل الاسم المحدّد، ويستبعد النص الذي لم يُضَف بعد من المصفوفة المرسلة.

<a id="verification"></a>

## التحقّق من عمل المكوّنين

شغّل <span dir="ltr">`vendor/bin/phpunit tests/Feature/NotificationTagTest.php`</span>. بعد تشغيل [صفحة الاختبار](https://github.com/JoDeveloper/filament-dga-components/blob/main/workbench/resources/views/notifications.blade.php) على العنوان <span dir="ltr">`http://127.0.0.1:8731/notifications`</span>، شغّل [اختبار المتصفّح](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/notifications.mjs). اضبط المتغيّر `DGA_URL` إذا كنت تستخدم عنوانًا أساسيًا آخر لبيئة الاختبار.

> هذا مشروع مجتمعي غير رسمي. لم تُصدر هيئة الحكومة الرقمية السعودية هذه الحزمة، ولا تتولّى صيانتها، ولم تؤيّدها أو تعتمدها.

</div>
