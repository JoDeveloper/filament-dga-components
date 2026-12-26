# Dialogs and menus

[Documentation](README.md) / [Component guide](components.md) / [العربية](overlays.ar.md)

Use these components for dialogs, drawers, menus and popovers with Filament, Blade and Livewire.

## Start with a schema

```php
use FilamentDga\Components\DgaDrawer;
use FilamentDga\Components\DgaDropdownMenu;
use FilamentDga\Components\DgaModal;
use FilamentDga\Components\DgaPopover;
use FilamentDga\Components\DgaSlideoutMenu;

$links = [['label' => 'Requests', 'href' => '/requests']];

$schema->components([
    DgaModal::make('review')
        ->title('Review request')
        ->trigger('Review')
        ->modal(),
    DgaDrawer::make('details')
        ->title('Request details')
        ->modal(false),
    DgaSlideoutMenu::make('services')
        ->title('Services')
        ->items($links)
        ->modal(false),
    DgaDropdownMenu::make('actions')
        ->trigger('Actions')
        ->items($links)
        ->modal(false),
    DgaPopover::make('help')
        ->trigger('Help')
        ->text('Enter the request number.')
        ->modal(),
]);
```

## Choose an overlay

Each overlay accepts `modal`, `open` and `defaultOpen` in PHP. Each method accepts a boolean or a Filament closure. Blade uses `:modal`, `:open` and `:default-open`. An explicit `open` value wins over `defaultOpen` at initialization.

| Filament component | Blade component | Default `modal` |
| --- | --- | --- |
| `DgaModal` | `x-dga::modal` | `true` |
| `DgaDrawer` | `x-dga::drawer` | `true` |
| `DgaSlideoutMenu` | `x-dga::slideout-menu` | `true` |
| `DgaDropdownMenu` | `x-dga::dropdown-menu` | `true` |
| `DgaPopover` | `x-dga::popover` | `false` |

These defaults follow the Dialog, DropdownMenu and Popover roots used by Dev-DGA React 1.9.0. The slideout uses a gray surface on the logical start side. Dropdown menus use a six-pixel offset by default. Arrow keys stop at the ends unless `loop` is enabled.

## Connect Blade and Livewire

Bind a public boolean property for two-way updates. This example uses `public bool $reviewing = false;` on the Livewire component.

```blade
<x-dga::modal
    id="review"
    title="Review request"
    trigger="Review"
    wire:model.live="reviewing"
>
    <x-dga::popover trigger="Help" modal>
        Check the request details before sending.
    </x-dga::popover>

    <x-slot:footer>
        <x-dga::button x-on:click="$dispatch('dga-close')">
            Close
        </x-dga::button>
    </x-slot:footer>
</x-dga::modal>

<x-dga::drawer title="Request details" :modal="false">
    Request information
</x-dga::drawer>
```

Use `x-model` for local Alpine state. A `dga-close` event from a child closes the nearest overlay. Dispatch `dga-open` or `dga-close` with `{id: 'review'}` to target an instance. `dga-open-change` reports `open` and the panel ID.

A dropdown menu has a separate panel ID available on its trigger as `aria-controls`. Supply stable IDs for imperative events. In a Livewire loop, key each repeated outer container with the record ID.

## Understand focus and dismissal

### Modal overlays

- A modal traps keyboard focus, locks document scrolling and blocks background controls. Clicking outside dismisses the active layer. Modal popovers and dropdown menus temporarily make surrounding elements inert.
- Tab and Shift+Tab loop through dialog and popover controls. Escape closes the innermost active layer and returns focus to its opener.
- `dismissible(false)` prevents Escape and outside dismissal for Modal and Drawer. Keep an accessible close action available. Give every dialog a title or accessible label.

### Nonmodal overlays

- With `modal(false)`, the document remains interactive and scrollable. An outside click or focus transfer dismisses the panel and preserves the outside target. Backdrop shading is removed.
- Menus use arrow-key navigation, Home, End and typeahead. Submenu direction follows RTL or LTR. `loop` enables wrapping at either end.

### Tooltips

A tooltip describes its trigger with `aria-describedby`. Only the trigger participates in the tab order. The tooltip remains open while the trigger has keyboard focus or the pointer is over the trigger or hoverable content. This supports [DGA criterion 1.4.13](https://dga.gov.sa/sites/default/files/2024-05/Guideline%20For%20Web%20Accessibility%20of%20Digital%20Channels%20Content%20to%20Serve%20People%20with%20Disabilities%20and%20the%20Elderly-V2.0_0.pdf#page=57) when input methods overlap. The first Escape dismisses focused help inside a dialog and leaves the dialog open. Use a popover for interactive content.

The panel stays inside its component DOM tree during Livewire updates. Internal surface keys are scoped to each wrapper's children. Closing or unmounting restores previous inert states and disconnects observers.

<details>
<summary>Additional Arabic examples</summary>

تمنع النوافذ المشروطة التفاعل مع الصفحة الخلفية وتوقف تمريرها مؤقتًا. استخدم `:modal="false"` للسماح بالتفاعل مع الصفحة. عند الضغط خارج نافذة غير مشروطة ينتقل التركيز إلى العنصر الذي اختاره المستخدم.

```php
$links = [['label' => 'الطلبات', 'href' => '/requests']];

$schema->components([
    DgaModal::make('review')
        ->title('مراجعة الطلب')
        ->trigger('مراجعة')
        ->modal(),
    DgaDrawer::make('details')
        ->title('التفاصيل')
        ->modal(false),
    DgaSlideoutMenu::make('services')
        ->title('الخدمات')
        ->items($links)
        ->modal(false),
]);
```

يغلق مفتاح Escape الطبقة الأقرب ويعيد التركيز إلى زر الفتح. تتبع أسهم القوائم الفرعية اتجاه الصفحة. اربط حالة الفتح بخاصية منطقية في Livewire عبر `wire:model.live`.

</details>

## Verification

Run `vendor/bin/phpunit --filter OverlayParityTest` for the server-side contract. With the workbench running, run [the browser check](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/overlays.mjs). It checks both modes, open-state axe scans, keyboard focus, nested dismissal, Livewire rerenders and cleanup. Set `DGA_URL` to override the workbench URL.

> Unofficial community project. This package is not issued, maintained, endorsed or certified by Saudi Arabia’s Digital Government Authority.
