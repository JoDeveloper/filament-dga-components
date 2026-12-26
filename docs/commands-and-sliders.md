# Commands and sliders · الأوامر وشرائط التمرير

See the [live controls](http://127.0.0.1:8731/controls) and [Livewire form](../workbench/ControlForm.php). Load the [package assets](architecture.md) once on standalone pages. The component uses the host's Alpine runtime.

## Score commands in the browser

Register a scorer once, after `@dgaScripts` and before Livewire starts. Pass its name to Blade or call `->filter('license')` on a Filament command. The three parameters are the stable command value, the trimmed search and the item's keyword array. Return a finite number from 0 to 1. Zero hides the item. Larger scores rank first. The highest visible item determines a group's rank. Ties keep source order. Clearing the query restores the original order.

```blade
<x-dga::command label="الخدمات" filter="license" dialog shortcut="m"
    description="البحث عن خدمة" trigger="بحث"
    :items="[
        ['label'=>'تجديد رخصة', 'value'=>'renew', 'keywords'=>['تجديد','رخصة']],
        ['label'=>'متابعة الطلب', 'value'=>'track', 'keywords'=>['متابعة']],
    ]" />

@dgaScripts
<script>
    const unregister = window.DgaCommand.registerFilter('license', (value, search, keywords) => {
        if (value.startsWith(search)) return 1
        return keywords.some(word => word.startsWith(search)) ? .8 : 0
    })
</script>
@livewireScripts
```

Use `unregister()` when removing a page-specific registration. A missing or failed scorer raises `dga-filter-error` and presents a localized error. The default scorer matches terms in labels, values and keywords without a server request. `shouldFilter(false)` leaves the supplied results in their original order. Only register trusted application code.

For an inline command, bind the highlighted value with `x-model` or `wire:model`. Listen for `dga-value-change` when the highlight changes and `dga-select` on activation. Both carry `event.detail.value`. Use `dga-open-change` for the dialog. Supply a unique shortcut or use `:shortcut="false"`. Arrows, Home and End move through enabled items. Enter activates a command. Escape closes a dialog. Enable `loop()` to wrap at either end.

## Score commands in a Filament schema

Use a PHP scorer for application-dependent ranking. Give the command a unique key and render it in a Livewire schema. The server loads the configured items itself and receives only a search string. Nonempty searches are debounced by 150 ms. Stale results are discarded. A filter controls the list's presentation. Authorize the actual operation separately.

```php
use FilamentDga\Components\DgaCommand;

DgaCommand::make('requests')
    ->label('Find a service')
    ->items([
        ['label' => 'Renew a license', 'value' => 'renew', 'keywords' => ['license', 'تجديد']],
        ['label' => 'Track a request', 'value' => 'track', 'keywords' => ['request', 'متابعة']],
    ])
    ->filter(static function (string $value, string $search, array $keywords): float {
        if (str_starts_with($value, $search)) {
            return 1;
        }

        return in_array($search, $keywords, true) ? 0.75 : 0;
    });
```

## Configure a range

```php
use FilamentDga\Components\DgaSlider;

DgaSlider::make('weight')
    ->label('Weight')
    ->range(0, 10)->step(0.25)->default([2.25, 8.5])
    ->minStepsBetweenThumbs(2)->preserveThumbOrder()
    ->thumbAlignment('edge')->thumbLabels(['Minimum weight', 'Maximum weight'])
    ->showValue()->formatValue(':value kg')->live();
```

```blade
<x-dga::slider name="weight" label="الوزن" dir="rtl"
    :value="[2.25, 8.5]" :min="0" :max="10" :step="0.25"
    :min-steps-between-thumbs="2" preserve-thumb-order
    thumb-alignment="edge" :thumb-labels="['الحد الأدنى','الحد الأعلى']"
    show-value format-value=":value كجم" />
```

For Livewire, set the initial state to a number or a list of numbers, pass it as `:value` and add `wire:model="weight"`. A scalar uses a single input. A list produces one range input per thumb with array form names. Continuous changes emit `dga-change`. A keyboard change or release after dragging emits `dga-commit`. Both expose a number or list as `detail.value`. `formatValue()` formats visible and accessible value text using the `:value` placeholder.

| `thumbAlignment` | Visible thumb travel | Pointer travel |
|---|---|---|
| `edge-proportional` (default) | Stays inside the track | Entire track |
| `edge` | Stays inside the track | Inset by half the thumb on each end |
| `center` | Thumb center reaches each endpoint | Entire track |

With crossing enabled by default, the active handle follows the change and values remain sorted. `preserveThumbOrder()` clamps movement to the neighboring values, including the minimum gap. The gap is the step size multiplied by `minStepsBetweenThumbs`. In the example it is 0.5 kg. Home and End select bounds, arrow keys adjust one step and Page Up, Page Down or Shift plus an arrow adjust ten steps. RTL, inversion and vertical orientation change the direction of travel.

Filament's native slider remains the default for native features such as pips, nonlinear points and tooltip renderers. DGA-specific alignment, thumb order, labels, value display, read-only, size, spacing or external form options use native range inputs inside the Filament wrapper. Choose one rendering path per field. State casts, validation, errors, hydration and Livewire modifiers stay with Filament. The DGA path checks bounds, steps, count for an array default, ordering and gap on submission. The default step of one is enforced by both the rail and Livewire. Set a decimal step explicitly when fractions are valid. For standalone form posts validate scalar bounds and step server-side. [SliderRangeRule](../src/Support/SliderRangeRule.php) checks relationships within a numeric list.

## التحقق

يمكن تنفيذ فرز الأوامر في المتصفح بمفتاح مسجّل أو في الخادم بدالة PHP مع اسم فريد للمكوّن. تعني الدرجة صفر إخفاء العنصر وتظهر الدرجات الأعلى أولاً. لا يُرسل البحث المحلي طلباً للخادم. لتثبيت ترتيب مقابض شريط التمرير فعّل `preserveThumbOrder()` واختر طريقة المحاذاة عبر `thumbAlignment()`. اضبط اسماً واضحاً لكل مقبض، واحفظ القيم بعد التحقق منها في الخادم.

[PHP assertions](../tests/Feature/CommandSliderTest.php) · [Browser checks](../tests/Browser/control-parity.mjs) · [React interaction comparison](../tests/Browser/slider-reference.mjs)
