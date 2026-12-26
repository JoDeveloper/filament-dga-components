# Dialogs and menus · النوافذ والقوائم

Load the [panel plugin or standalone assets](architecture.md) once. Each of the five components accepts `modal`, `open` and `defaultOpen` in PHP. All three methods accept a boolean or a Filament closure. The Blade equivalents are `:modal`, `:open` and `:default-open`. An explicit `open` value takes priority over `defaultOpen` at initialization.

| Filament component | Blade component | Default `modal` |
| --- | --- | --- |
| `DgaModal` | `x-dga::modal` | `true` |
| `DgaDrawer` | `x-dga::drawer` | `true` |
| `DgaSlideoutMenu` | `x-dga::slideout-menu` | `true` |
| `DgaDropdownMenu` | `x-dga::dropdown-menu` | `true` |
| `DgaPopover` | `x-dga::popover` | `false` |

These defaults follow the Dialog, DropdownMenu and Popover roots used by Dev-DGA React 1.9.0. The slideout defaults to a gray surface on the logical start side. Dropdown menus use a six-pixel offset by default. Arrow keys stop at the ends unless you enable `loop`.

## Filament schemas

```php
use FilamentDga\Components\DgaDrawer;
use FilamentDga\Components\DgaDropdownMenu;
use FilamentDga\Components\DgaModal;
use FilamentDga\Components\DgaPopover;
use FilamentDga\Components\DgaSlideoutMenu;

$links = [['label' => 'الطلبات', 'href' => '/requests']];

$schema->components([
    DgaModal::make('review')->title('مراجعة الطلب')->trigger('مراجعة')->modal(),
    DgaDrawer::make('details')->title('التفاصيل')->modal(false),
    DgaSlideoutMenu::make('services')->title('الخدمات')->items($links)->modal(false),
    DgaDropdownMenu::make('actions')->trigger('إجراءات')->items($links)->modal(false),
    DgaPopover::make('help')->trigger('المساعدة')->text('أدخل رقم الطلب.')->modal(),
]);
```

## Blade and Livewire

Bind a public boolean property to the component for updates in both directions. The example uses `public bool $reviewing = false;` on the Livewire component.

```blade
<x-dga::modal id="review" title="مراجعة الطلب" trigger="مراجعة" wire:model.live="reviewing">
    <x-dga::popover trigger="المساعدة" modal>تأكد من صحة البيانات.</x-dga::popover>
    <x-slot:footer>
        <x-dga::button x-on:click="$dispatch('dga-close')">إغلاق</x-dga::button>
    </x-slot:footer>
</x-dga::modal>

<x-dga::drawer title="التفاصيل" :modal="false">معلومات الطلب</x-dga::drawer>
```

Use `x-model` for local Alpine state. A `dga-close` event from a child closes the nearest overlay. Dispatch `dga-open` or `dga-close` with `{ id: 'review' }` to target a specific instance. The `dga-open-change` event reports `open` and the panel ID. A dropdown menu has a separate panel ID, available on its trigger as `aria-controls`. Supply stable IDs for imperative events and key each repeated instance's outer container using its record ID in a Livewire loop.

## Interaction and accessibility

- A modal keeps keyboard focus inside, locks document scrolling and blocks activation of background controls. Clicking outside dismisses the active layer. Native dialogs provide browser isolation. Modal popovers and dropdown menus temporarily make surrounding elements inert.
- With `modal(false)`, the document remains interactive and scrollable. An outside click or focus transfer dismisses the panel and preserves the outside target. Backdrop shading is removed.
- Tab and Shift+Tab loop through dialog and popover controls. Menus use arrow-key navigation, Home, End and typeahead. The submenu direction follows RTL or LTR. Escape closes the innermost active layer and returns focus to its opener.
- Modal and Drawer accept `dismissible(false)` to prevent Escape and outside dismissal. Keep an accessible close action available. Give each dialog a title or an accessible label.
- A tooltip describes its trigger through `aria-describedby`. Only the trigger participates in the tab order. The tooltip stays open while the trigger has keyboard focus or the pointer is over the trigger or hoverable content. This preserves [DGA criterion 1.4.13](https://dga.gov.sa/sites/default/files/2024-05/Guideline%20For%20Web%20Accessibility%20of%20Digital%20Channels%20Content%20to%20Serve%20People%20with%20Disabilities%20and%20the%20Elderly-V2.0_0.pdf#page=57) when input methods overlap. The first Escape dismisses focused help inside a dialog and leaves the dialog open. Use a popover for interactive content.
- The panel stays within its component's DOM tree for Livewire updates. Internal surface keys are scoped to each wrapper's children. Closing or unmounting restores previous inert states and disconnects observers.

## التفاعل باللغة العربية

تمنع النوافذ المشروطة التفاعل مع الصفحة الخلفية وتوقف تمريرها مؤقتًا. للسماح للمستخدم بالتفاعل مع الصفحة استخدم `:modal="false"`. عند الضغط خارج النافذة غير المشروطة ينتقل التركيز إلى العنصر الذي اختاره المستخدم. يغلق مفتاح Escape الطبقة الأقرب ويعيد التركيز إلى زر الفتح. تتبع أسهم القوائم الفرعية اتجاه الصفحة. اربط حالة الفتح بخاصية منطقية في Livewire عبر `wire:model.live`.

## Verification

Run `vendor/bin/phpunit --filter OverlayParityTest` for the server-side contract. With the workbench running, `node tests/Browser/overlays.mjs` checks both modes, open-state axe scans, keyboard focus, nested dismissal, Livewire rerenders and cleanup. Set `DGA_URL` to override the local workbench URL.
