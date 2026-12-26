# Commands and sliders

[Documentation](README.md) / [Component guide](components.md) / [العربية](commands-and-sliders.ar.md)

Use these components for searchable actions and validated numeric ranges in Filament, Blade and Livewire.

## Start with a command

```blade
<x-dga::command
    label="Services"
    trigger="Search"
    placeholder="Search services"
    :items="[
        ['label' => 'Renew a license', 'value' => 'renew'],
        ['label' => 'Track a request', 'value' => 'track'],
    ]"
    dialog
    shortcut="m"
    wire:model.live="selected"
/>
```

Load the [panel plugin or standalone assets](architecture.md) once. The component uses the host Alpine runtime. The [local controls page](http://127.0.0.1:8731/controls) and [Livewire fixture](https://github.com/JoDeveloper/filament-dga-components/blob/main/workbench/ControlForm.php) show the complete setup.

## Filter commands

Register one browser scorer after `@dgaScripts` and before Livewire starts. It receives the stable value, trimmed search and keyword array. Return a finite score from 0 to 1. A score of zero hides an item. Higher scores rank first. The highest visible item determines a group rank. Ties preserve source order. Clearing the query restores the original order.

```blade
<x-dga::command
    label="Services"
    filter="license"
    :items="[
        ['label' => 'Renew a license', 'value' => 'renew', 'keywords' => ['license']],
        ['label' => 'Track a request', 'value' => 'track', 'keywords' => ['request']],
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

Call `unregister()` when a page-specific registration is removed. A missing or failed scorer raises `dga-filter-error` and presents a localized error. The default scorer matches labels, values and keywords without a server request. Set `shouldFilter(false)` to preserve supplied order. Register trusted application code only.

For an inline command, bind the highlighted value with `x-model` or `wire:model`. The `dga-value-change` and `dga-select` events expose `event.detail.value`. Use `dga-open-change` for a dialog. Set `:shortcut="false"` when a shortcut is not appropriate.

Arrow keys move through enabled items. Home and End jump to the first and last item. Enter activates a command. Escape closes a dialog. `loop()` wraps at either end.

## Filter in a Filament schema

Use a PHP scorer when ranking depends on application data. A Livewire schema sends the search string to the server, debounces non-empty searches by 150 ms and discards stale responses. Authorize the selected operation separately.

```php
use FilamentDga\Components\DgaCommand;

DgaCommand::make('requests')
    ->label('Find a service')
    ->items([
        [
            'label' => 'Renew a license',
            'value' => 'renew',
            'keywords' => ['license'],
        ],
        [
            'label' => 'Track a request',
            'value' => 'track',
            'keywords' => ['request'],
        ],
    ])
    ->filter(static function (string $value, string $search, array $keywords): float {
        if (str_starts_with($value, $search)) {
            return 1;
        }

        return in_array($search, $keywords, true) ? 0.75 : 0;
    });
```

## Start with a range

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
    label="Weight"
    :value="[2.25, 8.5]"
    :min="0"
    :max="10"
    :step="0.25"
    :min-steps-between-thumbs="2"
    preserve-thumb-order
    thumb-alignment="edge"
    :thumb-labels="['Minimum weight', 'Maximum weight']"
    show-value
    format-value=":value kg"
/>
```

For Livewire, initialize state with a number or list of numbers, pass it as `:value` and add `wire:model="weight"`. A scalar creates one input. A list creates one range input per thumb with array form names.

Continuous changes emit `dga-change`. A keyboard change or the end of a drag emits `dga-commit`. Both events expose a number or list in `detail.value`. `formatValue()` applies the `:value` placeholder to visible and accessible value text.

## Tune thumb movement

| `thumbAlignment` | Visible thumb travel | Pointer travel |
| --- | --- | --- |
| `edge-proportional` (default) | Stays inside the track | Entire track |
| `edge` | Stays inside the track | Inset by half the thumb at each end |
| `center` | The thumb center reaches each endpoint | Entire track |

Crossing is enabled by default. The active handle follows the change and values remain sorted. `preserveThumbOrder()` clamps movement to neighboring values, including the minimum gap. The gap equals `step * minStepsBetweenThumbs`. The example uses a 0.5 kg gap.

Home and End select bounds. Arrow keys move one step. Page Up, Page Down and Shift plus an arrow move ten steps. RTL, inversion and vertical orientation change the direction of travel.

## Choose the rendering path

Filament's native slider remains the default for pips, nonlinear points and tooltip renderers. DGA alignment, thumb order, labels, value display, read-only mode, size, spacing and external form options use native range inputs inside the Filament wrapper. Choose one rendering path per field.

The DGA path checks bounds, steps, array count, ordering and gap on submission. The default step of one is enforced by the rail and Livewire. Set a decimal step when fractional values are valid. Validate scalar bounds and steps on the server for standalone form posts. [SliderRangeRule](../src/Support/SliderRangeRule.php) checks relationships inside a numeric list.

<details>
<summary>Additional Arabic examples</summary>

يمكن فرز الأوامر في المتصفح عبر مسجّل باسم ثابت، أو في الخادم عبر دالة PHP. تعني الدرجة صفر إخفاء العنصر وتظهر الدرجات الأعلى أولاً. لا يرسل الفرز المحلي طلبًا إلى الخادم.

```blade
<x-dga::command
    label="الخدمات"
    filter="license"
    trigger="بحث"
    :items="[
        ['label' => 'تجديد رخصة', 'value' => 'renew', 'keywords' => ['تجديد']],
        ['label' => 'متابعة الطلب', 'value' => 'track', 'keywords' => ['متابعة']],
    ]"
/>
```

ثبّت ترتيب مقابض شريط التمرير عبر `preserveThumbOrder()`، واختر محاذاة المقبض من خلال `thumbAlignment()`. استخدم تسمية واضحة لكل مقبض، واربط الحالة عبر `wire:model`، ثم احفظ القيم بعد التحقق من الحدود والخطوة والفاصل في الخادم.

```blade
<x-dga::slider
    name="weight"
    label="الوزن"
    dir="rtl"
    :value="[2.25, 8.5]"
    :min="0"
    :max="10"
    :step="0.25"
    :thumb-labels="['الحد الأدنى', 'الحد الأعلى']"
    show-value
    format-value=":value كجم"
/>
```

</details>

## Verification

[PHP assertions](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Feature/CommandSliderTest.php) · [Browser checks](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/control-parity.mjs) · [React interaction comparison](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/slider-reference.mjs)

> Unofficial community project. This package is not issued, maintained, endorsed or certified by Saudi Arabia’s Digital Government Authority.
