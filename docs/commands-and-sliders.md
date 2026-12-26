# Commands and sliders · الأوامر وشرائط التمرير

[Documentation home](README.md) · [PHP API](php-api.md) · [Livewire examples](examples.md)

> **Unofficial community project · مشروع مستقل غير رسمي**
>
> This package is independent of Saudi Arabia’s Digital Government Authority. لم تصدر هيئة الحكومة الرقمية السعودية هذه الحزمة ولم تعتمدها.

Use this guide for searchable command lists and numeric ranges. The controls use the host Alpine runtime. Load the [panel plugin or standalone assets](architecture.md) once. The [local controls page](http://127.0.0.1:8731/controls) and [Livewire fixture](https://github.com/JoDeveloper/filament-dga-components/blob/main/workbench/ControlForm.php) provide working references.

## Search a command list

### Browser filtering

Register one scorer after `@dgaScripts` and before Livewire starts. The callback receives the stable value, the trimmed search and the item's keywords. Return a finite score from 0 to 1. A zero hides an item. Higher scores appear first. Clearing the query restores source order.

```blade
<x-dga::command
    label="الخدمات"
    filter="license"
    dialog
    shortcut="m"
    description="البحث عن خدمة"
    trigger="بحث"
    :items="[
        ['label' => 'تجديد رخصة', 'value' => 'renew', 'keywords' => ['تجديد', 'رخصة']],
        ['label' => 'متابعة الطلب', 'value' => 'track', 'keywords' => ['متابعة']],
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

Call `unregister()` when a page-specific scorer is removed. A missing or failed scorer raises `dga-filter-error` and shows a localized message. The default scorer searches labels, values and keywords without a server request. Set `shouldFilter(false)` to preserve supplied order. Register trusted application code only.

For an inline command, bind the highlighted value with `x-model` or `wire:model`. Listen for `dga-value-change` when the highlight changes and `dga-select` when a value is activated. Both events expose `event.detail.value`. Use `dga-open-change` for a dialog. Give each shortcut a unique key or set `:shortcut="false"`.

Arrow keys move between enabled items. Home and End jump to the first and last item. Enter activates an item. Escape closes a dialog. `loop()` wraps movement at either end.

### Filament and Livewire filtering

Use a PHP scorer when ranking depends on application data. Give the component a unique key and render it in a Livewire schema. The server receives the search string and loads configured items. Non-empty searches are debounced by 150 ms. Stale results are discarded. Authorize the selected operation separately.

```php
use FilamentDga\Components\DgaCommand;

DgaCommand::make('requests')
    ->label('Find a service')
    ->items([
        [
            'label' => 'Renew a license',
            'value' => 'renew',
            'keywords' => ['license', 'تجديد'],
        ],
        [
            'label' => 'Track a request',
            'value' => 'track',
            'keywords' => ['request', 'متابعة'],
        ],
    ])
    ->filter(static function (string $value, string $search, array $keywords): float {
        if (str_starts_with($value, $search)) {
            return 1;
        }

        return in_array($search, $keywords, true) ? 0.75 : 0;
    });
```

## Configure a range

The Filament API keeps state, validation, hydration and Livewire modifiers. Use `preserveThumbOrder()` when the first thumb must remain the minimum value. `thumbAlignment()` controls the visual relationship between the thumb and track.

```php
use FilamentDga\Components\DgaSlider;

DgaSlider::make('weight')
    ->label('Weight')
    ->range(0, 10)
    ->step(0.25)
    ->default([2.25, 8.5])
    ->minStepsBetweenThumbs(2)
    ->preserveThumbOrder()
    ->thumbAlignment('edge')
    ->thumbLabels(['Minimum weight', 'Maximum weight'])
    ->showValue()
    ->formatValue(':value kg')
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

For Livewire, initialize the state with a number or a list of numbers, pass it as `:value`, and add `wire:model="weight"`. A scalar creates one input. A list creates one range input per thumb with array form names.

Continuous changes emit `dga-change`. A keyboard change or the end of a drag emits `dga-commit`. Both events expose a number or list in `detail.value`. `formatValue()` applies the `:value` placeholder to visible and accessible value text.

### Thumb alignment

| `thumbAlignment` | Visible thumb travel | Pointer travel |
| --- | --- | --- |
| `edge-proportional` (default) | Stays inside the track | Entire track |
| `edge` | Stays inside the track | Inset by half the thumb at each end |
| `center` | The thumb center reaches each endpoint | Entire track |

Crossing is enabled by default. The active handle follows the change and values remain sorted. `preserveThumbOrder()` clamps movement to the neighboring values, including the minimum gap. The gap is the step multiplied by `minStepsBetweenThumbs`. The example therefore uses a 0.5 kg gap.

Home and End select the bounds. Arrow keys move one step. Page Up, Page Down and Shift plus an arrow move ten steps. RTL, inversion and vertical orientation change the travel direction.

### Choose the rendering path

Filament's native slider remains the default for native features such as pips, nonlinear points and tooltip renderers. DGA alignment, thumb order, labels, value display, read-only mode, size, spacing and external form options use native range inputs inside the Filament wrapper. Choose one rendering path per field.

The DGA path checks bounds, steps, array count, ordering and gap on submission. The default step of one is enforced by the rail and Livewire. Set a decimal step when fractional values are valid. Validate scalar bounds and steps on the server for standalone form posts. [SliderRangeRule](../src/Support/SliderRangeRule.php) checks relationships inside a numeric list.

## التحقق بالعربية

يمكن فرز الأوامر في المتصفح عبر مسجّل باسم ثابت، أو في الخادم عبر دالة PHP. تعني الدرجة صفر إخفاء العنصر وتظهر الدرجات الأعلى أولاً. لا يرسل الفرز المحلي طلبًا إلى الخادم.

ثبّت ترتيب مقابض شريط التمرير عبر `preserveThumbOrder()`، واختر محاذاة المقبض من خلال `thumbAlignment()`. استخدم تسمية واضحة لكل مقبض، واربط الحالة عبر `wire:model`، ثم احفظ القيم بعد التحقق من الحدود والخطوة والفاصل في الخادم.

## Verification · التحقق

[PHP assertions](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Feature/CommandSliderTest.php) · [Browser checks](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/control-parity.mjs) · [React interaction comparison](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/slider-reference.mjs)
