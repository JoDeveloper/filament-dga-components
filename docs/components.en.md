# Filament DGA component guide

[العربية](components.ar.md) · [English](components.en.md) · [العربية والإنجليزية / Both](components.md) · [Index](#index)

**Unofficial community project. This package is not issued, maintained, endorsed or certified by Saudi Arabia’s Digital Government Authority (DGA).**

## Installation and setup

Each of the 70 sections covers purpose, the PHP class, Blade defaults, Livewire integration, a working example and an accessibility check. The [source inventory](component-inventory.md) lists upstream types, variants, tokens and dependencies. Review [implementation differences](migration-progress.md), the [accessibility matrix](accessibility.md) and the [Safari checklist](safari.md) before deployment. VoiceOver speech verification remains open.

Use PHP 8.4+ within version 8, Laravel 12 or 13, Filament 5.12.7+ within version 5 and Livewire 4.4.9+ within version 4. Configure Composer credentials outside the repository. Run these commands from the host application's root with read access to the private GitHub repository.

```sh
composer config repositories.filament-dga vcs https://github.com/JoDeveloper/filament-dga-components.git
composer require 'filament-dga/filament-dga-components:0.1.1'
php artisan filament:assets
```

Register `->plugin(\FilamentDga\FilamentDgaPlugin::make())` on your panel. The default styles only package components. Append `->theme()` to the plugin to style native controls or `->full()` to include the panel shell and navigation. Use the [standalone layout](architecture.md#standalone-layout) outside a panel. Load each asset once. The DGA script must precede Alpine startup.

```blade
<head>
    @livewireStyles
    @dgaStyles
</head>
<body>
    <x-dga::dga-provider locale="en" dir="ltr" mode="light">
        <x-dga::text-input label="Applicant name" wire:model.blur="name" required />
        <x-dga::tag>{{ $name }}</x-dga::tag>
    </x-dga::dga-provider>
    @dgaScripts
    @livewireScripts
</body>
```

Declare `public string $name = '';` in the parent Livewire component. The provider scopes direction and theme. Server translations come from Laravel's locale. Set the request locale to match the page. Use `locale="ar" dir="rtl"` for Arabic and `mode="dark"` for a dark region.

### Using the examples

- Move imports to the top of your PHP file. Put fields and display components in `$schema->components([...])`, actions in the appropriate action list, and toast delivery inside a handler. Replace the trailing semicolon with a comma in arrays. Give each field and action a unique name. The button examples use your host's `save()` method.
- PHP uses camelCase configuration. Blade accepts kebab-case attributes. Prefix dynamic values with `:`. The defaults below come from each view's `@props` declaration. A `null` can resolve to a translated label, inferred identifier or another runtime value. Native fields retain Filament's state, validation and rendering contracts. See the [PHP method index](php-api.md) and [installation guide](../README.md).
- Request an update only when dependent content needs it. For example, `DgaTextInput::make('name')->live(onBlur: true)` can feed `DgaTag::make('preview')->content(fn (\Filament\Schemas\Components\Utilities\Get $get) => $get('name') ?: '—')`. Static components render inside the parent without a separate Livewire instance.
- Bind compatible fields with `wire:model` or listen on a containing element. For example, `<div x-on:dga-select="$wire.choose($event.detail.value)">…</div>` delegates selection to the host's `choose()` handler. For uploads use Livewire's `WithFileUploads` trait. See [commands and sliders](commands-and-sliders.md), [overlay focus](overlays.md) and [notifications and validation](notifications-and-tags.md).
- When using Blade without Livewire, supply Alpine once, use native form names and regular submit handlers, and replace `wire:click` with the relevant action. The Field example uses trusted static HTML. Escape untrusted text, validate values and authorize actions on the server. Replace fragment links with valid destinations. Never present a demonstration stamp as evidence of government registration.

<a id="index"></a>

## Index

| # | Component | PHP | Blade |
|---:|---|---|---|
| 1 | [Accordion](#accordion) | [`DgaAccordion`](../src/Components/DgaAccordion.php) | [`x-dga::accordion`](../resources/views/components/accordion.blade.php) |
| 2 | [AspectRatio](#aspect-ratio) | [`DgaAspectRatio`](../src/Components/DgaAspectRatio.php) | [`x-dga::aspect-ratio`](../resources/views/components/aspect-ratio.blade.php) |
| 3 | [Avatar](#avatar) | [`DgaAvatar`](../src/Components/DgaAvatar.php) | [`x-dga::avatar`](../resources/views/components/avatar.blade.php) |
| 4 | [Breadcrumb](#breadcrumb) | [`DgaBreadcrumb`](../src/Components/DgaBreadcrumb.php) | [`x-dga::breadcrumb`](../resources/views/components/breadcrumb.blade.php) |
| 5 | [Button](#button) | [`DgaButton`](../src/Components/DgaButton.php) | [`x-dga::button`](../resources/views/components/button.blade.php) |
| 6 | [Card](#card) | [`DgaCard`](../src/Components/DgaCard.php) | [`x-dga::card`](../resources/views/components/card.blade.php) |
| 7 | [Carousel](#carousel) | [`DgaCarousel`](../src/Components/DgaCarousel.php) | [`x-dga::carousel`](../resources/views/components/carousel.blade.php) |
| 8 | [Charts](#charts) | [`DgaCharts`](../src/Components/DgaCharts.php) | [`x-dga::charts`](../resources/views/components/charts.blade.php) |
| 9 | [Checkbox](#checkbox) | [`DgaCheckbox`](../src/Components/DgaCheckbox.php) | [`x-dga::checkbox`](../resources/views/components/checkbox.blade.php) |
| 10 | [Chip](#chip) | [`DgaChip`](../src/Components/DgaChip.php) | [`x-dga::chip`](../resources/views/components/chip.blade.php) |
| 11 | [CodeSnippet](#code-snippet) | [`DgaCodeSnippet`](../src/Components/DgaCodeSnippet.php) | [`x-dga::code-snippet`](../resources/views/components/code-snippet.blade.php) |
| 12 | [Collapsible](#collapsible) | [`DgaCollapsible`](../src/Components/DgaCollapsible.php) | [`x-dga::collapsible`](../resources/views/components/collapsible.blade.php) |
| 13 | [Command](#command) | [`DgaCommand`](../src/Components/DgaCommand.php) | [`x-dga::command`](../resources/views/components/command.blade.php) |
| 14 | [ContentSwitcher](#content-switcher) | [`DgaContentSwitcher`](../src/Components/DgaContentSwitcher.php) | [`x-dga::content-switcher`](../resources/views/components/content-switcher.blade.php) |
| 15 | [DatePicker](#date-picker) | [`DgaDatePicker`](../src/Components/DgaDatePicker.php) | [`x-dga::date-picker`](../resources/views/components/date-picker.blade.php) |
| 16 | [DateRangePicker](#date-range-picker) | [`DgaDateRangePicker`](../src/Components/DgaDateRangePicker.php) | [`x-dga::date-range-picker`](../resources/views/components/date-range-picker.blade.php) |
| 17 | [DescriptionList](#description-list) | [`DgaDescriptionList`](../src/Components/DgaDescriptionList.php) | [`x-dga::description-list`](../resources/views/components/description-list.blade.php) |
| 18 | [DgaProvider](#dga-provider) | [`DgaProvider`](../src/Components/DgaProvider.php) | [`x-dga::dga-provider`](../resources/views/components/dga-provider.blade.php) |
| 19 | [DigitalStamp](#digital-stamp) | [`DgaDigitalStamp`](../src/Components/DgaDigitalStamp.php) | [`x-dga::digital-stamp`](../resources/views/components/digital-stamp.blade.php) |
| 20 | [Divider](#divider) | [`DgaDivider`](../src/Components/DgaDivider.php) | [`x-dga::divider`](../resources/views/components/divider.blade.php) |
| 21 | [Drawer](#drawer) | [`DgaDrawer`](../src/Components/DgaDrawer.php) | [`x-dga::drawer`](../resources/views/components/drawer.blade.php) |
| 22 | [Dropdown](#dropdown) | [`DgaDropdown`](../src/Components/DgaDropdown.php) | [`x-dga::dropdown`](../resources/views/components/dropdown.blade.php) |
| 23 | [DropdownMenu](#dropdown-menu) | [`DgaDropdownMenu`](../src/Components/DgaDropdownMenu.php) | [`x-dga::dropdown-menu`](../resources/views/components/dropdown-menu.blade.php) |
| 24 | [EmptyState](#empty-state) | [`DgaEmptyState`](../src/Components/DgaEmptyState.php) | [`x-dga::empty-state`](../resources/views/components/empty-state.blade.php) |
| 25 | [Field](#field) | [`DgaField`](../src/Components/DgaField.php) | [`x-dga::field`](../resources/views/components/field.blade.php) |
| 26 | [FileUpload](#file-upload) | [`DgaFileUpload`](../src/Components/DgaFileUpload.php) | [`x-dga::file-upload`](../resources/views/components/file-upload.blade.php) |
| 27 | [Filtration](#filtration) | [`DgaFiltration`](../src/Components/DgaFiltration.php) | [`x-dga::filtration`](../resources/views/components/filtration.blade.php) |
| 28 | [FloatingButton](#floating-button) | [`DgaFloatingButton`](../src/Components/DgaFloatingButton.php) | [`x-dga::floating-button`](../resources/views/components/floating-button.blade.php) |
| 29 | [Footer](#footer) | [`DgaFooter`](../src/Components/DgaFooter.php) | [`x-dga::footer`](../resources/views/components/footer.blade.php) |
| 30 | [Header](#header) | [`DgaHeader`](../src/Components/DgaHeader.php) | [`x-dga::header`](../resources/views/components/header.blade.php) |
| 31 | [InlineAlert](#inline-alert) | [`DgaInlineAlert`](../src/Components/DgaInlineAlert.php) | [`x-dga::inline-alert`](../resources/views/components/inline-alert.blade.php) |
| 32 | [InputOTP](#input-otp) | [`DgaInputOTP`](../src/Components/DgaInputOTP.php) | [`x-dga::input-otp`](../resources/views/components/input-otp.blade.php) |
| 33 | [Link](#link) | [`DgaLink`](../src/Components/DgaLink.php) | [`x-dga::link`](../resources/views/components/link.blade.php) |
| 34 | [List](#list) | [`DgaList`](../src/Components/DgaList.php) | [`x-dga::list`](../resources/views/components/list.blade.php) |
| 35 | [LogoPlaceholder](#logo-placeholder) | [`DgaLogoPlaceholder`](../src/Components/DgaLogoPlaceholder.php) | [`x-dga::logo-placeholder`](../resources/views/components/logo-placeholder.blade.php) |
| 36 | [Menubar](#menubar) | [`DgaMenubar`](../src/Components/DgaMenubar.php) | [`x-dga::menubar`](../resources/views/components/menubar.blade.php) |
| 37 | [Metric](#metric) | [`DgaMetric`](../src/Components/DgaMetric.php) | [`x-dga::metric`](../resources/views/components/metric.blade.php) |
| 38 | [Modal](#modal) | [`DgaModal`](../src/Components/DgaModal.php) | [`x-dga::modal`](../resources/views/components/modal.blade.php) |
| 39 | [Notification](#notification) | [`DgaNotification`](../src/Components/DgaNotification.php) | [`x-dga::notification`](../resources/views/components/notification.blade.php) |
| 40 | [NotificationToast](#notification-toast) | [`DgaNotificationToast`](../src/Components/DgaNotificationToast.php) | [`x-dga::notification-toast`](../resources/views/components/notification-toast.blade.php) |
| 41 | [NumberInput](#number-input) | [`DgaNumberInput`](../src/Components/DgaNumberInput.php) | [`x-dga::number-input`](../resources/views/components/number-input.blade.php) |
| 42 | [Pagination](#pagination) | [`DgaPagination`](../src/Components/DgaPagination.php) | [`x-dga::pagination`](../resources/views/components/pagination.blade.php) |
| 43 | [Popover](#popover) | [`DgaPopover`](../src/Components/DgaPopover.php) | [`x-dga::popover`](../resources/views/components/popover.blade.php) |
| 44 | [Progress](#progress) | [`DgaProgress`](../src/Components/DgaProgress.php) | [`x-dga::progress`](../resources/views/components/progress.blade.php) |
| 45 | [ProgressIndicator](#progress-indicator) | [`DgaProgressIndicator`](../src/Components/DgaProgressIndicator.php) | [`x-dga::progress-indicator`](../resources/views/components/progress-indicator.blade.php) |
| 46 | [Quote](#quote) | [`DgaQuote`](../src/Components/DgaQuote.php) | [`x-dga::quote`](../resources/views/components/quote.blade.php) |
| 47 | [Radio](#radio) | [`DgaRadio`](../src/Components/DgaRadio.php) | [`x-dga::radio`](../resources/views/components/radio.blade.php) |
| 48 | [Rating](#rating) | [`DgaRating`](../src/Components/DgaRating.php) | [`x-dga::rating`](../resources/views/components/rating.blade.php) |
| 49 | [SaudiRiyal](#saudi-riyal) | [`DgaSaudiRiyal`](../src/Components/DgaSaudiRiyal.php) | [`x-dga::saudi-riyal`](../resources/views/components/saudi-riyal.blade.php) |
| 50 | [ScrollArea](#scroll-area) | [`DgaScrollArea`](../src/Components/DgaScrollArea.php) | [`x-dga::scroll-area`](../resources/views/components/scroll-area.blade.php) |
| 51 | [SearchBox](#search-box) | [`DgaSearchBox`](../src/Components/DgaSearchBox.php) | [`x-dga::search-box`](../resources/views/components/search-box.blade.php) |
| 52 | [SecondNavHeader](#second-nav-header) | [`DgaSecondNavHeader`](../src/Components/DgaSecondNavHeader.php) | [`x-dga::second-nav-header`](../resources/views/components/second-nav-header.blade.php) |
| 53 | [Select](#select) | [`DgaSelect`](../src/Components/DgaSelect.php) | [`x-dga::select`](../resources/views/components/select.blade.php) |
| 54 | [Sidebar](#sidebar) | [`DgaSidebar`](../src/Components/DgaSidebar.php) | [`x-dga::sidebar`](../resources/views/components/sidebar.blade.php) |
| 55 | [Skeleton](#skeleton) | [`DgaSkeleton`](../src/Components/DgaSkeleton.php) | [`x-dga::skeleton`](../resources/views/components/skeleton.blade.php) |
| 56 | [SlideoutMenu](#slideout-menu) | [`DgaSlideoutMenu`](../src/Components/DgaSlideoutMenu.php) | [`x-dga::slideout-menu`](../resources/views/components/slideout-menu.blade.php) |
| 57 | [Slider](#slider) | [`DgaSlider`](../src/Components/DgaSlider.php) | [`x-dga::slider`](../resources/views/components/slider.blade.php) |
| 58 | [Spinner](#spinner) | [`DgaSpinner`](../src/Components/DgaSpinner.php) | [`x-dga::spinner`](../resources/views/components/spinner.blade.php) |
| 59 | [StatusTag](#status-tag) | [`DgaStatusTag`](../src/Components/DgaStatusTag.php) | [`x-dga::status-tag`](../resources/views/components/status-tag.blade.php) |
| 60 | [StructuredList](#structured-list) | [`DgaStructuredList`](../src/Components/DgaStructuredList.php) | [`x-dga::structured-list`](../resources/views/components/structured-list.blade.php) |
| 61 | [Switch](#switch) | [`DgaSwitch`](../src/Components/DgaSwitch.php) | [`x-dga::switch`](../resources/views/components/switch.blade.php) |
| 62 | [Table](#table) | [`DgaTable`](../src/Components/DgaTable.php) | [`x-dga::table`](../resources/views/components/table.blade.php) |
| 63 | [Tabs](#tabs) | [`DgaTabs`](../src/Components/DgaTabs.php) | [`x-dga::tabs`](../resources/views/components/tabs.blade.php) |
| 64 | [Tag](#tag) | [`DgaTag`](../src/Components/DgaTag.php) | [`x-dga::tag`](../resources/views/components/tag.blade.php) |
| 65 | [TagInput](#tag-input) | [`DgaTagInput`](../src/Components/DgaTagInput.php) | [`x-dga::tag-input`](../resources/views/components/tag-input.blade.php) |
| 66 | [TextInput](#text-input) | [`DgaTextInput`](../src/Components/DgaTextInput.php) | [`x-dga::text-input`](../resources/views/components/text-input.blade.php) |
| 67 | [Textarea](#textarea) | [`DgaTextarea`](../src/Components/DgaTextarea.php) | [`x-dga::textarea`](../resources/views/components/textarea.blade.php) |
| 68 | [Timeline](#timeline) | [`DgaTimeline`](../src/Components/DgaTimeline.php) | [`x-dga::timeline`](../resources/views/components/timeline.blade.php) |
| 69 | [Toggle](#toggle) | [`DgaToggle`](../src/Components/DgaToggle.php) | [`x-dga::toggle`](../resources/views/components/toggle.blade.php) |
| 70 | [Tooltip](#tooltip) | [`DgaTooltip`](../src/Components/DgaTooltip.php) | [`x-dga::tooltip`](../resources/views/components/tooltip.blade.php) |

<a id="accordion"></a>

## 1. Accordion

[Index](#index) · [العربية](components.ar.md#accordion) · [English](components.en.md#accordion) · [Source types and variants](component-inventory.md#accordion)

[`DgaAccordion`](../src/Components/DgaAccordion.php) · [`x-dga::accordion`](../resources/views/components/accordion.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `multiple()`, `collapsible()`, `defaultValue()`, `flush()`, `iconAlign()`, `label()`, `size()`, `items()`, `orientation()`

**Blade defaults**

```text
orientation = 'vertical', id = null, items = [], type = 'single', value = null, defaultValue =
null, collapsible = true, disabled = false, size = 'lg', iconAlign = 'trailing', flush = false,
label = null, title = null
```

### English example

Group related answers in `items`. Give each item a stable `value` and use `type="multiple"` to keep several sections open.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `dga-change`

```php
use FilamentDga\Components\DgaAccordion;

DgaAccordion::make('example')
    ->dga(['items' => [['label' => 'New request', 'content' => 'Renew a business license for small and medium enterprises', 'value' => 'new'], ['label' => 'Review request', 'content' => 'Under review', 'value' => 'review']]]);
```

```blade
<x-dga::accordion :items="[['label' => 'New request', 'content' => 'Renew a business license for small and medium enterprises', 'value' => 'new'], ['label' => 'Review request', 'content' => 'Under review', 'value' => 'review']]" />
```

**Accessibility check** · Expand New request with Space. Move between section headers with arrows and verify the open state.

<a id="aspect-ratio"></a>

## 2. AspectRatio

[Index](#index) · [العربية](components.ar.md#aspect-ratio) · [English](components.en.md#aspect-ratio) · [Source types and variants](component-inventory.md#aspect-ratio)

[`DgaAspectRatio`](../src/Components/DgaAspectRatio.php) · [`x-dga::aspect-ratio`](../resources/views/components/aspect-ratio.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `ratio()`

**Blade defaults**

```text
ratio = 1
```

### English example

Reserve space for an image or video before it loads. Pass width divided by height as `ratio` and put the media in the slot.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · Slot

```php
use FilamentDga\Components\DgaAspectRatio;

DgaAspectRatio::make('example')
    ->dga(['ratio' => 1.7777777777777777, 'slot' => 'Renew a business license for small and medium enterprises']);
```

```blade
<x-dga::aspect-ratio :ratio="1.7777777777777777">Renew a business license for small and medium enterprises</x-dga::aspect-ratio>
```

**Accessibility check** · Keep the license description in reading order when the container changes width. Supply alternatives for media.

<a id="avatar"></a>

## 3. Avatar

[Index](#index) · [العربية](components.ar.md#avatar) · [English](components.en.md#avatar) · [Source types and variants](component-inventory.md#avatar)

[`DgaAvatar`](../src/Components/DgaAvatar.php) · [`x-dga::avatar`](../resources/views/components/avatar.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `src()`, `alt()`, `fallback()`, `shape()`, `status()`, `statusLabel()`, `border()`, `colorScheme()`, `label()`, `size()`

**Blade defaults**

```text
size = 'md', shape = 'circle', status = null, statusLabel = null, colorScheme = 'default',
border = false, src = null, alt = null, fallback = null, label = null
```

### English example

Identify a person with `src` and `alt`. Use `fallback` for initials and `statusLabel` to describe availability.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · Image and fallback

```php
use FilamentDga\Components\DgaAvatar;

DgaAvatar::make('example')
    ->dga(['fallback' => 'SM', 'status' => 'online', 'statusLabel' => 'Online']);
```

```blade
<x-dga::avatar :fallback="'SM'" :status="'online'" :status-label="'Online'" />
```

**Accessibility check** · Read the initials SM and the Online image label. Supply alt text for a meaningful portrait.

<a id="breadcrumb"></a>

## 4. Breadcrumb

[Index](#index) · [العربية](components.ar.md#breadcrumb) · [English](components.en.md#breadcrumb) · [Source types and variants](component-inventory.md#breadcrumb)

[`DgaBreadcrumb`](../src/Components/DgaBreadcrumb.php) · [`x-dga::breadcrumb`](../resources/views/components/breadcrumb.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `breadcrumbSeparator()`, `label()`, `size()`, `items()`

**Blade defaults**

```text
items = [], size = 'md', separator = null, label = null
```

### English example

Order `items` from the parent section to the current page. Supply real URLs for ancestors.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `href`

```php
use FilamentDga\Components\DgaBreadcrumb;

DgaBreadcrumb::make('example')
    ->dga(['items' => [['label' => 'License applications', 'href' => '#records', 'active' => true], ['label' => 'New request', 'href' => '#create']]]);
```

```blade
<x-dga::breadcrumb :items="[['label' => 'License applications', 'href' => '#records', 'active' => true], ['label' => 'New request', 'href' => '#create']]" />
```

**Accessibility check** · Follow License applications. New request identifies the current page.

<a id="button"></a>

## 5. Button

[Index](#index) · [العربية](components.ar.md#button) · [English](components.en.md#button) · [Source types and variants](component-inventory.md#button)

[`DgaButton`](../src/Components/DgaButton.php) · [`x-dga::button`](../resources/views/components/button.blade.php) · Base class `Filament\Actions\Action`

**PHP** · `make()`, `dga()`, `label()`, `icon()`, `action()`, `requiresConfirmation()`, `authorize()`, `href()`, `loading()`, `fullWidth()`, `variant()`

**Blade defaults**

```text
variant = 'primary', size = 'md', fullWidth = false, onColor = false, iconFlip = false,
startIcon = null, endIcon = null, disabled = false, loading = false, type = 'button', href =
null, label = null
```

### English example

Use a named Filament action for a server operation. In a standalone form, set `type="submit"` to submit it.

**Livewire** · Register the action with the host. Authorize its handler or provide a safe destination.

**Blade** · `wire:click`

```php
use FilamentDga\Components\DgaButton;

DgaButton::make('example')
    ->dga(['label' => 'Submit request', 'variant' => 'primary'])
    ->action(fn () => $this->save());
```

```blade
<x-dga::button :label="'Submit request'" :variant="'primary'" wire:click="save" />
```

**Accessibility check** · Activate Submit request once with Enter or Space. Loading must prevent a second submission.

<a id="card"></a>

## 6. Card

[Index](#index) · [العربية](components.ar.md#card) · [English](components.en.md#card) · [Source types and variants](component-inventory.md#card)

[`DgaCard`](../src/Components/DgaCard.php) · [`x-dga::card`](../resources/views/components/card.blade.php) · Base class `Filament\Schemas\Components\Section`

**PHP** · `make()`, `dga()`, `heading()`, `description()`, `collapsible()`, `footerActions()`, `title()`, `content()`, `size()`, `variant()`

**Blade defaults**

```text
variant = 'default', padding = 'md', orientation = 'vertical', align = 'start', interactive =
false, disabled = false, selectable = false, selected = null, defaultSelected = false,
expandable = false, expanded = null, defaultExpanded = false, expandLabel = null, heading =
null, title = null, description = null, icon = null, featured = false, size = 'md', header =
null, footer = null, image = null, details = null, minLines = null, clamp = null
```

### English example

Group a heading, description and related actions. Use the body slot for content and `footer` for secondary actions.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · Heading and slot

```php
use FilamentDga\Components\DgaCard;

DgaCard::make('example')
    ->dga(['heading' => 'License applications', 'slot' => 'Renew a business license for small and medium enterprises']);
```

```blade
<x-dga::card :heading="'License applications'">Renew a business license for small and medium enterprises</x-dga::card>
```

**Accessibility check** · Read the License applications heading before its body. Keep actions independently focusable.

<a id="carousel"></a>

## 7. Carousel

[Index](#index) · [العربية](components.ar.md#carousel) · [English](components.en.md#carousel) · [Source types and variants](component-inventory.md#carousel)

[`DgaCarousel`](../src/Components/DgaCarousel.php) · [`x-dga::carousel`](../resources/views/components/carousel.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `index()`, `loop()`, `autoplay()`, `autoplayInterval()`, `controls()`, `swipe()`, `slideGap()`, `slideSize()`, `arrowPlacement()`, `label()`, `items()`, `announce()`

**Blade defaults**

```text
items = [], announce = null, index = null, defaultIndex = 0, loop = false, controls = 'dots',
dotSize = 'md', arrowStyle = 'primary', arrowSize = 'lg', autoplay = false, autoplayInterval =
5000, swipe = true, slideSize = null, gap = null, arrowGap = null, arrowPlacement = 'flank',
align = 'start', flush = false, label = null, bare = false
```

### English example

Present a sequence of slides. `defaultIndex` starts at zero. Leave autoplay off unless the user can pause it.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `dga-index-change`

```php
use FilamentDga\Components\DgaCarousel;

DgaCarousel::make('example')
    ->dga(['items' => ['License applications', 'Renew a business license for small and medium enterprises', 'Review request'], 'controls' => 'both']);
```

```blade
<x-dga::carousel :items="['License applications', 'Renew a business license for small and medium enterprises', 'Review request']" :controls="'both'" />
```

**Accessibility check** · Move from slide 1 of 3 to the next slide. Verify that hidden slides are skipped and autoplay can pause.

<a id="charts"></a>

## 8. Charts

[Index](#index) · [العربية](components.ar.md#charts) · [English](components.en.md#charts) · [Source types and variants](component-inventory.md#charts)

[`DgaCharts`](../src/Components/DgaCharts.php) · [`x-dga::charts`](../resources/views/components/charts.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `data()`, `chartType()`, `palette()`, `title()`, `legend()`, `stacked()`, `series()`, `categories()`, `donut()`, `area()`, `yMax()`, `width()`, `height()`, `xAxisLabel()`, `yAxisLabel()`, `size()`

**Blade defaults**

```text
title = null, type = 'bar', series = [], categories = [], data = [], donut = false, legend =
true, size = 240, palette = null, area = true, stacked = true, curve = 'smooth', yMax = null,
width = 520, height = 280, xAxisLabel = null, yAxisLabel = null, dir = null
```

### English example

Choose bar, line or pie with `type`. Supply labeled `data` points or use `series` and `categories` for comparisons.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `data` or `series`

```php
use FilamentDga\Components\DgaCharts;

DgaCharts::make('example')
    ->dga(['title' => 'License applications', 'data' => [['label' => 'New request', 'value' => 12], ['label' => 'Under review', 'value' => 8], ['label' => 'Approved', 'value' => 18]]]);
```

```blade
<x-dga::charts :title="'License applications'" :data="[['label' => 'New request', 'value' => 12], ['label' => 'Under review', 'value' => 8], ['label' => 'Approved', 'value' => 18]]" />
```

**Accessibility check** · Reach the License applications data table and compare 12, 8 and 18 with the plotted values.

<a id="checkbox"></a>

## 9. Checkbox

[Index](#index) · [العربية](components.ar.md#checkbox) · [English](components.en.md#checkbox) · [Source types and variants](component-inventory.md#checkbox)

[`DgaCheckbox`](../src/Components/DgaCheckbox.php) · [`x-dga::checkbox`](../resources/views/components/checkbox.blade.php) · Base class `Filament\Forms\Components\Checkbox`

**PHP** · `make()`, `dga()`, `label()`, `required()`, `accepted()`, `default()`, `size()`, `variant()`

**Blade defaults**

```text
id = null, name = null, label = null, helperText = null, error = false, errorMessage = null,
disabled = false, required = false, readOnly = false, value = null, defaultChecked = false,
checked = null, indeterminate = false, size = 'md', variant = 'primary'
```

### English example

Record an independent yes or no choice. Use `indeterminate` to represent a partially selected group.

**Livewire** · Use the field name as the Filament form state path. Validate the value on the server.

**Blade** · `wire:model`, `dga-change`

```php
use FilamentDga\Components\DgaCheckbox;

DgaCheckbox::make('example')
    ->dga(['label' => 'Receive notifications']);
```

```blade
<x-dga::checkbox :label="'Receive notifications'" />
```

**Accessibility check** · Toggle Receive notifications with Space. Test checked and mixed states.

<a id="chip"></a>

## 10. Chip

[Index](#index) · [العربية](components.ar.md#chip) · [English](components.en.md#chip) · [Source types and variants](component-inventory.md#chip)

[`DgaChip`](../src/Components/DgaChip.php) · [`x-dga::chip`](../resources/views/components/chip.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `selected()`, `rounded()`, `onColor()`, `leadingIcon()`, `trailingIcon()`, `label()`, `variant()`, `size()`

**Blade defaults**

```text
variant = 'primary', size = 'md', rounded = false, onColor = false, selected = null,
defaultSelected = false, leadingIcon = null, trailingIcon = null, type = 'button', disabled =
false, label = null
```

### English example

Offer a compact toggle for a filter or preference. Use `defaultSelected` for the initial state.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `dga-change`

```php
use FilamentDga\Components\DgaChip;

DgaChip::make('example')
    ->dga(['label' => 'Under review']);
```

```blade
<x-dga::chip :label="'Under review'" />
```

**Accessibility check** · Press Under review and verify the pressed state changes without replacing its name.

<a id="code-snippet"></a>

## 11. CodeSnippet

[Index](#index) · [العربية](components.ar.md#code-snippet) · [English](components.en.md#code-snippet) · [Source types and variants](component-inventory.md#code-snippet)

[`DgaCodeSnippet`](../src/Components/DgaCodeSnippet.php) · [`x-dga::code-snippet`](../resources/views/components/code-snippet.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `languages()`, `code()`, `value()`, `lineNumbers()`, `maxLines()`, `copyLabel()`, `inline()`, `showMoreLabel()`, `showLessLabel()`, `label()`, `renderCode()`

**Blade defaults**

```text
code = null, renderCode = null, languages = [], inline = false, prefix = null, value = null,
defaultValue = null, lineNumbers = true, maxLines = null, copyLabel = null, copiedLabel = null,
showMoreLabel = null, showLessLabel = null, label = null
```

### English example

Pass the source as `code`. Limit long examples with `maxLines` and give the copy action a clear label.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `dga-copy`

```php
use FilamentDga\Components\DgaCodeSnippet;

DgaCodeSnippet::make('example')
    ->dga(['code' => 'DgaButton::make(\'submit\')->label(\'Submit request\');']);
```

```blade
<x-dga::code-snippet :code="'DgaButton::make(\'submit\')->label(\'Submit request\');'" />
```

**Accessibility check** · Read code in its source order. Activate Copy code and verify feedback.

<a id="collapsible"></a>

## 12. Collapsible

[Index](#index) · [العربية](components.ar.md#collapsible) · [English](components.en.md#collapsible) · [Source types and variants](component-inventory.md#collapsible)

[`DgaCollapsible`](../src/Components/DgaCollapsible.php) · [`x-dga::collapsible`](../resources/views/components/collapsible.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `trigger()`, `open()`, `defaultOpen()`, `label()`

**Blade defaults**

```text
open = null, defaultOpen = false, disabled = false, trigger = null, label = null
```

### English example

Reveal one block of optional detail from its trigger. Use `defaultOpen` when the details should start visible.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `dga-open-change`

```php
use FilamentDga\Components\DgaCollapsible;

DgaCollapsible::make('example')
    ->dga(['trigger' => 'Review request', 'title' => 'License applications', 'slot' => 'Renew a business license for small and medium enterprises']);
```

```blade
<x-dga::collapsible :trigger="'Review request'" :title="'License applications'">Renew a business license for small and medium enterprises</x-dga::collapsible>
```

**Accessibility check** · Expand Review request and collapse it again. Hidden content must leave the tab order.

<a id="command"></a>

## 13. Command

[Index](#index) · [العربية](components.ar.md#command) · [English](components.en.md#command) · [Source types and variants](component-inventory.md#command)

[`DgaCommand`](../src/Components/DgaCommand.php) · [`x-dga::command`](../resources/views/components/command.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `trigger()`, `placeholder()`, `loop()`, `dialog()`, `shortcut()`, `shouldFilter()`, `emptyMessage()`, `label()`, `items()`, `defaultValue()`, `filter()`, `value()`, `disablePointerSelection()`, `vimBindings()`, `open()`, `defaultOpen()`, `description()`

**Blade defaults**

```text
id = null, value = null, defaultValue = null, items = [], label = null, placeholder = null,
emptyMessage = null, description = null, loop = false, shouldFilter = true, filter = null,
filterComponentKey = null, dialog = false, shortcut = null, trigger = null, defaultOpen = false,
open = null, disabled = false, disablePointerSelection = false, vimBindings = true
```

### English example

Search a list of commands by label and keywords. Use the selection event to execute an action after authorization.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `dga-value-change`, `dga-select`

```php
use FilamentDga\Components\DgaCommand;

DgaCommand::make('example')
    ->dga(['items' => [['label' => 'Review request', 'value' => 'review'], ['label' => 'Attachments', 'value' => 'files'], ['label' => 'More', 'items' => [['label' => 'Submit request', 'value' => 'send']]]], 'trigger' => 'Review request']);
```

```blade
<x-dga::command :items="[['label' => 'Review request', 'value' => 'review'], ['label' => 'Attachments', 'value' => 'files'], ['label' => 'More', 'items' => [['label' => 'Submit request', 'value' => 'send']]]]" :trigger="'Review request'" />
```

**Accessibility check** · Type in Search, move among results with arrows and commit with Enter. Check the active option.

<a id="content-switcher"></a>

## 14. ContentSwitcher

[Index](#index) · [العربية](components.ar.md#content-switcher) · [English](components.en.md#content-switcher) · [Source types and variants](component-inventory.md#content-switcher)

[`DgaContentSwitcher`](../src/Components/DgaContentSwitcher.php) · [`x-dga::content-switcher`](../resources/views/components/content-switcher.blade.php) · Base class `Filament\Forms\Components\ToggleButtons`

**PHP** · `make()`, `dga()`, `label()`, `options()`, `grouped()`, `multiple()`, `items()`

**Blade defaults**

```text
items = [], options = [], name = null, value = null, defaultValue = null, orientation =
'horizontal', size = 'md', disabled = false, label = null, onColor = false, loop = true,
rovingFocus = true
```

### English example

Choose one view of the same data. Keep option values stable across languages and translate only the labels.

**Livewire** · Use the field name as the Filament form state path. Validate the value on the server.

**Blade** · `dga-change`

```php
use FilamentDga\Components\DgaContentSwitcher;

DgaContentSwitcher::make('example')
    ->dga(['label' => 'City', 'options' => ['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah'], 'items' => [['value' => 'riyadh', 'label' => 'Riyadh'], ['value' => 'jeddah', 'label' => 'Jeddah']], 'defaultValue' => 'riyadh']);
```

```blade
<x-dga::content-switcher :label="'City'" :options="['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah']" :items="[['value' => 'riyadh', 'label' => 'Riyadh'], ['value' => 'jeddah', 'label' => 'Jeddah']]" :default-value="'riyadh'" />
```

**Accessibility check** · Change City from Riyadh to Jeddah with the directional arrow. Only the selected choice is pressed.

<a id="date-picker"></a>

## 15. DatePicker

[Index](#index) · [العربية](components.ar.md#date-picker) · [English](components.en.md#date-picker) · [Source types and variants](component-inventory.md#date-picker)

[`DgaDatePicker`](../src/Components/DgaDatePicker.php) · [`x-dga::date-picker`](../resources/views/components/date-picker.blade.php) · Base class `Filament\Forms\Components\DatePicker`

**PHP** · `make()`, `dga()`, `label()`, `minDate()`, `maxDate()`, `native()`, `calendar()`, `size()`, `variant()`

**Blade defaults**

```text
id = null, name = null, value = null, defaultValue = null, label = null, helperText = null,
error = false, errorMessage = null, size = 'lg', variant = 'default', disabled = false, required
= false, readOnly = false, form = null, calendar = null, minValue = null, maxValue = null,
defaultCalendar = 'gregorian', showCalendarToggle = true, calendarLabels = [],
showSecondaryCalendar = false
```

### English example

Store a civil date in `YYYY-MM-DD` form. Set `calendar` to lock the display to Gregorian or Hijri.

**Livewire** · Use the field name as the Filament form state path. Validate the value on the server.

**Blade** · `dga-change`, `dga-calendar-change`

```php
use FilamentDga\Components\DgaDatePicker;

DgaDatePicker::make('example')
    ->dga(['label' => 'Application date', 'value' => '2026-12-20']);
```

```blade
<x-dga::date-picker :label="'Application date'" :value="'2026-12-20'" />
```

**Accessibility check** · Inspect Application date and the selected calendar. Open with Alt+Down, change the calendar, then Escape back to the trigger.

<a id="date-range-picker"></a>

## 16. DateRangePicker

[Index](#index) · [العربية](components.ar.md#date-range-picker) · [English](components.en.md#date-range-picker) · [Source types and variants](component-inventory.md#date-range-picker)

[`DgaDateRangePicker`](../src/Components/DgaDateRangePicker.php) · [`x-dga::date-range-picker`](../resources/views/components/date-range-picker.blade.php) · Base class `Filament\Forms\Components\Field`

**PHP** · `make()`, `dga()`, `minDate()`, `maxDate()`, `readOnly()`, `readOnlyOn()`, `size()`, `extraInputAttributes()`, `variant()`, `calendar()`

**Blade defaults**

```text
id = null, name = null, value = null, defaultValue = null, label = null, helperText = null,
error = false, errorMessage = null, size = 'lg', variant = 'default', disabled = false, required
= false, readOnly = false, form = null, calendar = null, minValue = null, maxValue = null,
defaultCalendar = 'gregorian', showCalendarToggle = true, calendarLabels = [],
showSecondaryCalendar = false, startName = null, endName = null
```

### English example

Store both endpoints in an array with `from` and `to`. Validate their order and allowed range on submission.

**Livewire** · Use the field name as the Filament form state path. Validate the value on the server.

**Blade** · `wire:model` with `from` and `to`

```php
use FilamentDga\Components\DgaDateRangePicker;

DgaDateRangePicker::make('example')
    ->dga(['label' => 'Application period', 'value' => ['from' => '2026-12-01', 'to' => '2026-12-20']]);
```

```blade
<x-dga::date-range-picker :label="'Application period'" :value="['from' => '2026-12-01', 'to' => '2026-12-20']" />
```

**Accessibility check** · Distinguish Start date from End date for Application period. Verify each full date separately.

<a id="description-list"></a>

## 17. DescriptionList

[Index](#index) · [العربية](components.ar.md#description-list) · [English](components.en.md#description-list) · [Source types and variants](component-inventory.md#description-list)

[`DgaDescriptionList`](../src/Components/DgaDescriptionList.php) · [`x-dga::description-list`](../resources/views/components/description-list.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `orientation()`, `divided()`, `items()`

**Blade defaults**

```text
items = [], orientation = 'horizontal', divided = false
```

### English example

Pair each term with its value for a read-only summary. A keyed array works for simple values.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `items`

```php
use FilamentDga\Components\DgaDescriptionList;

DgaDescriptionList::make('example')
    ->dga(['items' => ['License applications' => 'DGA-2048', 'City' => 'Riyadh']]);
```

```blade
<x-dga::description-list :items="['License applications' => 'DGA-2048', 'City' => 'Riyadh']" />
```

**Accessibility check** · Read each term with its value, including City and Riyadh.

<a id="dga-provider"></a>

## 18. DgaProvider

[Index](#index) · [العربية](components.ar.md#dga-provider) · [English](components.en.md#dga-provider) · [Source types and variants](component-inventory.md#dga-provider)

[`DgaProvider`](../src/Components/DgaProvider.php) · [`x-dga::dga-provider`](../resources/views/components/dga-provider.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `dir()`, `locale()`, `mode()`, `theme()`

**Blade defaults**

```text
dir = null, locale = null, mode = null, theme = null, as = 'div'
```

### English example

Scope language, direction, theme and palette to a subtree. Set the Laravel locale separately for translated messages.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `locale`, `dir`, `mode`

```php
use FilamentDga\Components\DgaProvider;

DgaProvider::make('example')
    ->dga(['dir' => 'ltr', 'locale' => 'en', 'slot' => 'Renew a business license for small and medium enterprises']);
```

```blade
<x-dga::dga-provider :dir="'ltr'" :locale="'en'">Renew a business license for small and medium enterprises</x-dga::dga-provider>
```

**Accessibility check** · Check that the license description inherits the chosen language, direction and theme.

<a id="digital-stamp"></a>

## 19. DigitalStamp

[Index](#index) · [العربية](components.ar.md#digital-stamp) · [English](components.en.md#digital-stamp) · [Source types and variants](component-inventory.md#digital-stamp)

[`DgaDigitalStamp`](../src/Components/DgaDigitalStamp.php) · [`x-dga::digital-stamp`](../resources/views/components/digital-stamp.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `extension()`, `registrationNumber()`, `registrationHref()`, `statement()`, `triggerLabel()`, `open()`

**Blade defaults**

```text
extension = 'gov.sa', statement = null, triggerLabel = null, domainTitle = null,
domainDescription = null, securityTitle = null, securityDescription = null, registrationLabel =
null, registrationNumber = null, registrationHref = null, logo = null, open = null, defaultOpen
= false
```

### English example

Explain how to verify a government domain and secure connection. Only the issuing authority can supply valid registration details.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `dga-open-change`

```php
use FilamentDga\Components\DgaDigitalStamp;

DgaDigitalStamp::make('example')
    ->dga(['statement' => 'Digital services demonstration']);
```

```blade
<x-dga::digital-stamp :statement="'Digital services demonstration'" />
```

**Accessibility check** · Expand the government website verification guidance. Replace demonstration content only with valid issuer details.

<a id="divider"></a>

## 20. Divider

[Index](#index) · [العربية](components.ar.md#divider) · [English](components.en.md#divider) · [Source types and variants](component-inventory.md#divider)

[`DgaDivider`](../src/Components/DgaDivider.php) · [`x-dga::divider`](../resources/views/components/divider.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `orientation()`, `tone()`, `decorative()`, `labelPosition()`, `label()`, `variant()`

**Blade defaults**

```text
orientation = 'horizontal', variant = 'solid', tone = 'neutral', labelPosition = 'center',
decorative = false, label = null
```

### English example

Separate related sections with an optional horizontal label. Set `decorative` for a purely visual line.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · Label or slot

```php
use FilamentDga\Components\DgaDivider;

DgaDivider::make('example')
    ->dga(['slot' => 'License applications']);
```

```blade
<x-dga::divider>License applications</x-dga::divider>
```

**Accessibility check** · Read License applications as the separator name. Omit names for decorative lines.

<a id="drawer"></a>

## 21. Drawer

[Index](#index) · [العربية](components.ar.md#drawer) · [English](components.en.md#drawer) · [Source types and variants](component-inventory.md#drawer)

[`DgaDrawer`](../src/Components/DgaDrawer.php) · [`x-dga::drawer`](../resources/views/components/drawer.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `side()`, `trigger()`, `footer()`, `open()`, `dismissible()`, `showCloseButton()`, `icon()`, `size()`, `title()`, `description()`, `modal()`, `defaultOpen()`

**Blade defaults**

```text
id = null, trigger = null, title = null, description = null, footer = null, icon = null,
showCloseButton = true, closeLabel = null, open = null, defaultOpen = false, dismissible = true,
modal = true, size = 'md', side = 'end', disabled = false
```

### English example

Display a secondary task beside the main content. Give the drawer a title and choose the opening side with `side`.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `dga-open-change`

```php
use FilamentDga\Components\DgaDrawer;

DgaDrawer::make('example')
    ->dga(['trigger' => 'Review request', 'title' => 'License applications', 'slot' => 'Renew a business license for small and medium enterprises']);
```

```blade
<x-dga::drawer :trigger="'Review request'" :title="'License applications'">Renew a business license for small and medium enterprises</x-dga::drawer>
```

**Accessibility check** · Open Review request. Check the drawer title, focus containment in modal mode and return on Escape.

<a id="dropdown"></a>

## 22. Dropdown

[Index](#index) · [العربية](components.ar.md#dropdown) · [English](components.en.md#dropdown) · [Source types and variants](component-inventory.md#dropdown)

[`DgaDropdown`](../src/Components/DgaDropdown.php) · [`x-dga::dropdown`](../resources/views/components/dropdown.blade.php) · Base class `Filament\Forms\Components\Select`

**PHP** · `make()`, `dga()`, `label()`, `options()`, `multiple()`, `searchable()`, `preload()`, `relationship()`, `items()`, `variant()`, `size()`

**Blade defaults**

```text
id = null, name = null, label = null, helperText = null, helperIcon = null, leadingIcon = null,
error = false, errorMessage = null, required = false, disabled = false, readOnly = false, size =
'lg', variant = 'default', options = [], multiple = false, value = null, defaultValue = null,
open = null, defaultOpen = false, emptyOption = null, placeholder = null, searchable = false,
emptyMessage = null, searchPlaceholder = null, form = null, autoComplete = null, getLabel = null
```

### English example

Offer a compact list of choices. Use `options` for keyed labels and `searchable` for longer lists.

**Livewire** · Use the field name as the Filament form state path. Validate the value on the server.

**Blade** · `wire:model`, `dga-change`

```php
use FilamentDga\Components\DgaDropdown;

DgaDropdown::make('example')
    ->dga(['label' => 'City', 'options' => ['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah'], 'required' => true]);
```

```blade
<x-dga::dropdown :label="'City'" :options="['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah']" :required="true" />
```

**Accessibility check** · Open the City combobox, select a city by keyboard and confirm its value.

<a id="dropdown-menu"></a>

## 23. DropdownMenu

[Index](#index) · [العربية](components.ar.md#dropdown-menu) · [English](components.en.md#dropdown-menu) · [Source types and variants](component-inventory.md#dropdown-menu)

[`DgaDropdownMenu`](../src/Components/DgaDropdownMenu.php) · [`x-dga::dropdown-menu`](../resources/views/components/dropdown-menu.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `trigger()`, `open()`, `align()`, `side()`, `sideOffset()`, `loop()`, `label()`, `items()`, `modal()`, `defaultOpen()`

**Blade defaults**

```text
items = [], trigger = null, label = null, disabled = false, open = null, defaultOpen = false,
modal = true, loop = false, align = 'start', side = 'bottom', sideOffset = 6
```

### English example

Group actions under one trigger. Nested `items` create submenus. Use stable values to distinguish actions.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `dga-select`, `dga-open-change`

```php
use FilamentDga\Components\DgaDropdownMenu;

DgaDropdownMenu::make('example')
    ->dga(['items' => [['label' => 'Review request', 'value' => 'review'], ['label' => 'Attachments', 'value' => 'files'], ['label' => 'More', 'items' => [['label' => 'Submit request', 'value' => 'send']]]], 'trigger' => 'Review request']);
```

```blade
<x-dga::dropdown-menu :items="[['label' => 'Review request', 'value' => 'review'], ['label' => 'Attachments', 'value' => 'files'], ['label' => 'More', 'items' => [['label' => 'Submit request', 'value' => 'send']]]]" :trigger="'Review request'" />
```

**Accessibility check** · Open Review request and use arrows to reach a submenu. Escape should return to the parent.

<a id="empty-state"></a>

## 24. EmptyState

[Index](#index) · [العربية](components.ar.md#empty-state) · [English](components.en.md#empty-state) · [Source types and variants](component-inventory.md#empty-state)

[`DgaEmptyState`](../src/Components/DgaEmptyState.php) · [`x-dga::empty-state`](../resources/views/components/empty-state.blade.php) · Base class `Filament\Schemas\Components\EmptyState`

**PHP** · `make()`, `dga()`, `heading()`, `description()`, `footer()`, `title()`, `content()`, `size()`, `variant()`

**Blade defaults**

```text
variant = 'default', size = 'md', icon = null, title = null, description = null, action = null,
secondaryAction = null
```

### English example

Explain why a collection is empty and offer a relevant next step. Use a separate message for a failed request.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · Title and description

```php
use FilamentDga\Components\DgaEmptyState;

DgaEmptyState::make('example')
    ->dga(['title' => 'No requests', 'description' => 'New request']);
```

```blade
<x-dga::empty-state :title="'No requests'" :description="'New request'" />
```

**Accessibility check** · Read No requests and the next action in order. Keep the empty message visible.

<a id="field"></a>

## 25. Field

[Index](#index) · [العربية](components.ar.md#field) · [English](components.en.md#field) · [Source types and variants](component-inventory.md#field)

[`DgaField`](../src/Components/DgaField.php) · [`x-dga::field`](../resources/views/components/field.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `required()`, `helperText()`, `errorMessage()`, `error()`, `helperIcon()`, `label()`

**Blade defaults**

```text
id = null, name = null, label = null, helperText = null, helperIcon = null, error = false,
errorMessage = null, required = false
```

### English example

Wrap one custom input so the label, hint and validation message share its identifier. Supply the control in the slot.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · Bind the slotted control

```php
use FilamentDga\Components\DgaField;

DgaField::make('example')
    ->dga(['label' => 'Applicant name', 'helperText' => 'As shown on your national ID', 'required' => true])
    ->content(new \Illuminate\Support\HtmlString('<input type="text" name="applicant">'));
```

```blade
<x-dga::field :label="'Applicant name'" :helper-text="'As shown on your national ID'" :required="true"><input type="text" name="applicant"></x-dga::field>
```

**Accessibility check** · Focus Applicant name. Check that its label, required state and ID guidance belong to the supplied control.

<a id="file-upload"></a>

## 26. FileUpload

[Index](#index) · [العربية](components.ar.md#file-upload) · [English](components.en.md#file-upload) · [Source types and variants](component-inventory.md#file-upload)

[`DgaFileUpload`](../src/Components/DgaFileUpload.php) · [`x-dga::file-upload`](../resources/views/components/file-upload.blade.php) · Base class `Filament\Forms\Components\FileUpload`

**PHP** · `make()`, `dga()`, `label()`, `multiple()`, `acceptedFileTypes()`, `maxSize()`, `maxFiles()`, `accept()`, `maxBytes()`, `variant()`

**Blade defaults**

```text
id = null, name = null, variant = 'dropzone', files = [], accept = null, maxSize = null,
maxFiles = null, multiple = true, disabled = false, required = false, label = null, title =
null, description = null, buttonLabel = null, error = false, errorMessage = null, removeLabel =
null
```

### English example

Choose a drop zone or button. Blade `maxSize` is in bytes. In PHP use `maxBytes()` and enforce file limits on the server.

**Livewire** · Use the field name as the Filament form state path. Validate the value on the server.

**Blade** · `wire:model`, `dga-files-added`, `dga-files-rejected`, `dga-file-remove`

```php
use FilamentDga\Components\DgaFileUpload;

DgaFileUpload::make('example')
    ->dga(['label' => 'Attachments', 'multiple' => true]);
```

```blade
<x-dga::file-upload :label="'Attachments'" :multiple="true" />
```

**Accessibility check** · Activate Browse files for Attachments. Check rejection and removal feedback and focus after the last removal.

<a id="filtration"></a>

## 27. Filtration

[Index](#index) · [العربية](components.ar.md#filtration) · [English](components.en.md#filtration) · [Source types and variants](component-inventory.md#filtration)

[`DgaFiltration`](../src/Components/DgaFiltration.php) · [`x-dga::filtration`](../resources/views/components/filtration.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `trigger()`, `overlay()`, `open()`, `options()`, `multiple()`, `searchable()`, `closeOnApply()`, `label()`, `size()`, `items()`

**Blade defaults**

```text
items = [], options = [], trigger = null, label = null, name = null, open = null, defaultOpen =
false, overlay = true, size = 'lg', value = null, defaultValue = [], searchable = false,
searchPlaceholder = null, collapseAfter = null, applyLabel = null, clearLabel = null,
closeOnApply = true, multiple = true, disabled = false, side = 'bottom', align = 'start',
sideOffset = 4
```

### English example

Collect one or several filter values. Apply the selection to your query in the host and reset pagination after changes.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `dga-apply`, `dga-clear`

```php
use FilamentDga\Components\DgaFiltration;

DgaFiltration::make('example')
    ->dga(['label' => 'City', 'options' => ['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah'], 'searchable' => true]);
```

```blade
<x-dga::filtration :label="'City'" :options="['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah']" :searchable="true" />
```

**Accessibility check** · Open Filter, select a status, apply it and verify focus returns. Test clearing separately.

<a id="floating-button"></a>

## 28. FloatingButton

[Index](#index) · [العربية](components.ar.md#floating-button) · [English](components.en.md#floating-button) · [Source types and variants](component-inventory.md#floating-button)

[`DgaFloatingButton`](../src/Components/DgaFloatingButton.php) · [`x-dga::floating-button`](../resources/views/components/floating-button.blade.php) · Base class `Filament\Actions\Action`

**PHP** · `make()`, `dga()`, `label()`, `icon()`, `action()`, `requiresConfirmation()`, `authorize()`, `href()`, `loading()`, `fullWidth()`, `variant()`

**Blade defaults**

```text
variant = 'primary', size = 'lg', onColor = false, iconFlip = false, icon = null, disabled =
false, type = 'button', label = null
```

### English example

Keep the most frequent page action within reach. Give an icon-only trigger an accessible name.

**Livewire** · Register the action with the host. Authorize its handler or provide a safe destination.

**Blade** · `wire:click`

```php
use FilamentDga\Components\DgaFloatingButton;

DgaFloatingButton::make('example')
    ->dga(['label' => 'New request']);
```

```blade
<x-dga::floating-button :label="'New request'" />
```

**Accessibility check** · Reach New request by keyboard. Check that the floating control does not obscure focused content.

<a id="footer"></a>

## 29. Footer

[Index](#index) · [العربية](components.ar.md#footer) · [English](components.en.md#footer) · [Source types and variants](component-inventory.md#footer)

[`DgaFooter`](../src/Components/DgaFooter.php) · [`x-dga::footer`](../resources/views/components/footer.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `caption()`, `background()`, `items()`

**Blade defaults**

```text
items = [], background = 'default', caption = null, logos = null, meta = null, legal = null,
icons = null
```

### English example

Group destination links under descriptive headings and add the service caption beneath them.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · Grouped links

```php
use FilamentDga\Components\DgaFooter;

DgaFooter::make('example')
    ->dga(['items' => [['label' => 'License applications', 'items' => [['label' => 'License applications', 'href' => '#records', 'active' => true], ['label' => 'New request', 'href' => '#create']]]], 'caption' => 'Renew a business license for small and medium enterprises']);
```

```blade
<x-dga::footer :items="[['label' => 'License applications', 'items' => [['label' => 'License applications', 'href' => '#records', 'active' => true], ['label' => 'New request', 'href' => '#create']]]]" :caption="'Renew a business license for small and medium enterprises'" />
```

**Accessibility check** · Navigate to Footer links and follow the links under License applications.

<a id="header"></a>

## 30. Header

[Index](#index) · [العربية](components.ar.md#header) · [English](components.en.md#header) · [Source types and variants](component-inventory.md#header)

[`DgaHeader`](../src/Components/DgaHeader.php) · [`x-dga::header`](../resources/views/components/header.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `title()`, `fullWidth()`, `brand()`, `href()`, `background()`, `label()`, `items()`

**Blade defaults**

```text
items = [], fullWidth = false, brand = null, title = null, actions = null, href = '/', label =
null, background = 'default'
```

### English example

Provide a brand link and primary navigation. Mark the active item and keep mobile destinations consistent.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · Links and mobile menu

```php
use FilamentDga\Components\DgaHeader;

DgaHeader::make('example')
    ->dga(['items' => [['label' => 'License applications', 'href' => '#records', 'active' => true], ['label' => 'New request', 'href' => '#create']], 'title' => 'License applications']);
```

```blade
<x-dga::header :items="[['label' => 'License applications', 'href' => '#records', 'active' => true], ['label' => 'New request', 'href' => '#create']]" :title="'License applications'" />
```

**Accessibility check** · Locate Main navigation and the current item. Repeat with the compact menu at narrow widths.

<a id="inline-alert"></a>

## 31. InlineAlert

[Index](#index) · [العربية](components.ar.md#inline-alert) · [English](components.en.md#inline-alert) · [Source types and variants](component-inventory.md#inline-alert)

[`DgaInlineAlert`](../src/Components/DgaInlineAlert.php) · [`x-dga::inline-alert`](../resources/views/components/inline-alert.blade.php) · Base class `Filament\Schemas\Components\Callout`

**PHP** · `make()`, `dga()`, `success()`, `warning()`, `danger()`, `actions()`, `type()`, `title()`, `content()`

**Blade defaults**

```text
title = null, description = null, icon = null, actions = null, dismissible = false, open = true,
closeLabel = null, live = null, type = 'neutral', appearance = 'white'
```

### English example

Place feedback beside the relevant task. Use a descriptive title and specify `live` for dynamic updates.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `live`, optional `dga-dismiss`

```php
use FilamentDga\Components\DgaInlineAlert;

DgaInlineAlert::make('example')
    ->dga(['title' => 'Application saved', 'type' => 'success', 'slot' => 'Renew a business license for small and medium enterprises']);
```

```blade
<x-dga::inline-alert :title="'Application saved'" :type="'success'">Renew a business license for small and medium enterprises</x-dga::inline-alert>
```

**Accessibility check** · Read Application saved and its description. Choose live behavior for messages inserted after an action.

<a id="input-otp"></a>

## 32. InputOTP

[Index](#index) · [العربية](components.ar.md#input-otp) · [English](components.en.md#input-otp) · [Source types and variants](component-inventory.md#input-otp)

[`DgaInputOTP`](../src/Components/DgaInputOTP.php) · [`x-dga::input-otp`](../resources/views/components/input-otp.blade.php) · Base class `Filament\Forms\Components\OneTimeCodeInput`

**PHP** · `make()`, `dga()`, `label()`, `length()`, `submitOnCompletion()`, `size()`

**Blade defaults**

```text
id = null, name = null, label = null, helperText = null, error = false, errorMessage = null,
length = 6, groupSizes = [], size = 'md', mask = false, separator = null, value = null,
defaultValue = '', pattern = '[0-9]*', disabled = false, readOnly = false, autoFocus = false,
required = false, form = null
```

### English example

Collect one code as a string to preserve leading zeros. Match `length` to the server challenge and allow paste.

**Livewire** · Use the field name as the Filament form state path. Validate the value on the server.

**Blade** · `wire:model`, `dga-complete`

```php
use FilamentDga\Components\DgaInputOTP;

DgaInputOTP::make('example')
    ->dga(['label' => 'Verification code', 'length' => 6]);
```

```blade
<x-dga::input-otp :label="'Verification code'" :length="6" />
```

**Accessibility check** · Paste a complete Verification code into the single field. Check the completion event once.

<a id="link"></a>

## 33. Link

[Index](#index) · [العربية](components.ar.md#link) · [English](components.en.md#link) · [Source types and variants](component-inventory.md#link)

[`DgaLink`](../src/Components/DgaLink.php) · [`x-dga::link`](../resources/views/components/link.blade.php) · Base class `Filament\Actions\Action`

**PHP** · `make()`, `dga()`, `label()`, `icon()`, `action()`, `requiresConfirmation()`, `authorize()`, `tone()`, `inline()`, `href()`, `loading()`, `fullWidth()`

**Blade defaults**

```text
href = null, tone = 'primary', size = 'md', inline = false, disabled = false, external = false,
externalIcon = true, rel = null, startIcon = null, endIcon = null, iconFlip = false, label =
null
```

### English example

Navigate to a real destination with `href`. Choose link text that identifies the destination without surrounding context.

**Livewire** · Register the action with the host. Authorize its handler or provide a safe destination.

**Blade** · `href`

```php
use FilamentDga\Components\DgaLink;

DgaLink::make('example')
    ->dga(['href' => '#records', 'label' => 'License applications']);
```

```blade
<x-dga::link :href="'#records'" :label="'License applications'" />
```

**Accessibility check** · Follow License applications with Enter. Keep the destination clear in the link text.

<a id="list"></a>

## 34. List

[Index](#index) · [العربية](components.ar.md#list) · [English](components.en.md#list) · [Source types and variants](component-inventory.md#list)

[`DgaList`](../src/Components/DgaList.php) · [`x-dga::list`](../resources/views/components/list.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `tone()`, `variant()`, `items()`

**Blade defaults**

```text
items = [], variant = 'unordered', tone = 'neutral', icon = null, level = 1
```

### English example

Use `ordered` for a sequence and `unordered` for a collection. Include the meaning of any icon in the item text.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `items`

```php
use FilamentDga\Components\DgaList;

DgaList::make('example')
    ->dga(['items' => ['New request', 'Under review', 'Approved']]);
```

```blade
<x-dga::list :items="['New request', 'Under review', 'Approved']" />
```

**Accessibility check** · Navigate the list of three request states and verify item boundaries.

<a id="logo-placeholder"></a>

## 35. LogoPlaceholder

[Index](#index) · [العربية](components.ar.md#logo-placeholder) · [English](components.en.md#logo-placeholder) · [Source types and variants](component-inventory.md#logo-placeholder)

[`DgaLogoPlaceholder`](../src/Components/DgaLogoPlaceholder.php) · [`x-dga::logo-placeholder`](../resources/views/components/logo-placeholder.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `layout()`, `mark()`, `label()`, `size()`

**Blade defaults**

```text
size = 'sm', layout = 'side', label = null, mark = null
```

### English example

Reserve the brand area while prototyping. Set `label` to the name users should encounter.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `label`

```php
use FilamentDga\Components\DgaLogoPlaceholder;

DgaLogoPlaceholder::make('example')
    ->dga(['label' => 'License applications']);
```

```blade
<x-dga::logo-placeholder :label="'License applications'" />
```

**Accessibility check** · Confirm the temporary brand label. Replace it with an authorized logo and suitable alternative.

<a id="menubar"></a>

## 36. Menubar

[Index](#index) · [العربية](components.ar.md#menubar) · [English](components.en.md#menubar) · [Source types and variants](component-inventory.md#menubar)

[`DgaMenubar`](../src/Components/DgaMenubar.php) · [`x-dga::menubar`](../resources/views/components/menubar.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `loop()`, `label()`, `variant()`, `size()`, `items()`

**Blade defaults**

```text
items = [], label = null, size = 'md', variant = 'default', disabled = false, loop = true, value
= null, defaultValue = null
```

### English example

Organize several command menus in a horizontal bar. Each top-level item owns its own list of actions.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `dga-change`, `dga-select`

```php
use FilamentDga\Components\DgaMenubar;

DgaMenubar::make('example')
    ->dga(['items' => [['label' => 'License applications', 'items' => [['label' => 'Review request', 'value' => 'review'], ['label' => 'Attachments', 'value' => 'files'], ['label' => 'More', 'items' => [['label' => 'Submit request', 'value' => 'send']]]]], ['label' => 'New request', 'items' => [['label' => 'Submit request']]]]]);
```

```blade
<x-dga::menubar :items="[['label' => 'License applications', 'items' => [['label' => 'Review request', 'value' => 'review'], ['label' => 'Attachments', 'value' => 'files'], ['label' => 'More', 'items' => [['label' => 'Submit request', 'value' => 'send']]]]], ['label' => 'New request', 'items' => [['label' => 'Submit request']]]]" />
```

**Accessibility check** · Move between License applications and New request with arrows. Check submenu dismissal.

<a id="metric"></a>

## 37. Metric

[Index](#index) · [العربية](components.ar.md#metric) · [English](components.en.md#metric) · [Source types and variants](component-inventory.md#metric)

[`DgaMetric`](../src/Components/DgaMetric.php) · [`x-dga::metric`](../resources/views/components/metric.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `value()`, `change()`, `trend()`, `layout()`, `changeLabel()`, `footer()`, `data()`, `changeType()`, `icon()`, `label()`

**Blade defaults**

```text
layout = 'large', icon = null, label = null, action = null, value = null, change = null, trend =
null, changeType = '01', changeLabel = null, chart = null, data = [], markers = null, footer =
null
```

### English example

Show a value and its change. Use `trend` for direction and `changeLabel` for the comparison period.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `value`, `trend`, `data`

```php
use FilamentDga\Components\DgaMetric;

DgaMetric::make('example')
    ->dga(['label' => 'License applications', 'value' => '1,280', 'change' => '12%', 'trend' => 'up']);
```

```blade
<x-dga::metric :label="'License applications'" :value="'1,280'" :change="'12%'" :trend="'up'" />
```

**Accessibility check** · Read 1,280 and Increase 12%. Direction must remain clear without the arrow.

<a id="modal"></a>

## 38. Modal

[Index](#index) · [العربية](components.ar.md#modal) · [English](components.en.md#modal) · [Source types and variants](component-inventory.md#modal)

[`DgaModal`](../src/Components/DgaModal.php) · [`x-dga::modal`](../resources/views/components/modal.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `trigger()`, `footer()`, `open()`, `dismissible()`, `showCloseButton()`, `icon()`, `size()`, `title()`, `description()`, `modal()`, `defaultOpen()`

**Blade defaults**

```text
id = null, trigger = null, title = null, description = null, footer = null, icon = null,
showCloseButton = true, closeLabel = null, open = null, defaultOpen = false, dismissible = true,
modal = true, size = 'default', centered = false, disabled = false
```

### English example

Present a focused task with a clear title, an explicit way to close and a deliberate confirmation action when needed.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `dga-open-change`

```php
use FilamentDga\Components\DgaModal;

DgaModal::make('example')
    ->dga(['trigger' => 'Review request', 'title' => 'License applications', 'slot' => 'Renew a business license for small and medium enterprises']);
```

```blade
<x-dga::modal :trigger="'Review request'" :title="'License applications'">Renew a business license for small and medium enterprises</x-dga::modal>
```

**Accessibility check** · Open Review request and confirm the dialog title. Escape should close it and return to the opener.

<a id="notification"></a>

## 39. Notification

[Index](#index) · [العربية](components.ar.md#notification) · [English](components.en.md#notification) · [Source types and variants](component-inventory.md#notification)

[`DgaNotification`](../src/Components/DgaNotification.php) · [`x-dga::notification`](../resources/views/components/notification.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `type()`, `lead()`, `icon()`, `open()`, `success()`, `dismissible()`, `title()`, `description()`

**Blade defaults**

```text
title = null, description = null, icon = null, actions = null, dismissible = false, open = true,
closeLabel = null, live = null, lead = null, type = 'neutral'
```

### English example

Show a message in the page. Supply `lead` or `title` and include recovery instructions when something fails.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `live`, optional `dga-dismiss`

```php
use FilamentDga\Components\DgaNotification;

DgaNotification::make('example')
    ->dga(['title' => 'Application saved', 'type' => 'success', 'slot' => 'Renew a business license for small and medium enterprises']);
```

```blade
<x-dga::notification :title="'Application saved'" :type="'success'">Renew a business license for small and medium enterprises</x-dga::notification>
```

**Accessibility check** · Read Application saved with the message. Reserve interruptive announcements for urgent changes.

<a id="notification-toast"></a>

## 40. NotificationToast

[Index](#index) · [العربية](components.ar.md#notification-toast) · [English](components.en.md#notification-toast) · [Source types and variants](component-inventory.md#notification-toast)

[`DgaNotificationToast`](../src/Components/DgaNotificationToast.php) · [`x-dga::notification-toast`](../resources/views/components/notification-toast.blade.php) · Base class `Filament\Notifications\Notification`

**PHP** · `make()`, `dga()`, `title()`, `body()`, `success()`, `danger()`, `duration()`, `send()`, `variant()`, `store()`, `toastAction()`, `secondaryToastAction()`, `dispatchTo()`, `dismissFrom()`, `toToast()`

**Blade defaults**

```text
title = null, description = null, icon = null, actions = null, open = true, closeLabel = null,
live = null, variant = 'default', duration = 4000, position = 'bottom-end', containerized =
false, closeButton = true, hideIcon = false, swipeDirection = null, store = null, toasts = []
```

### English example

Send short feedback after an action. Use a named store for independent queues and keep important instructions available elsewhere.

**Livewire** · Send from a Livewire action. Mount the matching toast store when using named queues.

**Blade** · `send()` or `dispatchTo()`

```php
use FilamentDga\Components\DgaNotificationToast;

DgaNotificationToast::make()
    ->dga(['title' => 'Application saved', 'variant' => 'success', 'slot' => 'Renew a business license for small and medium enterprises'])
    ->send();
```

```blade
<x-dga::notification-toast :title="'Application saved'" :variant="'success'">Renew a business license for small and medium enterprises</x-dga::notification-toast>
```

**Accessibility check** · Find the saved message and Close button. Check timing with focus inside the toast.

<a id="number-input"></a>

## 41. NumberInput

[Index](#index) · [العربية](components.ar.md#number-input) · [English](components.en.md#number-input) · [Source types and variants](component-inventory.md#number-input)

[`DgaNumberInput`](../src/Components/DgaNumberInput.php) · [`x-dga::number-input`](../resources/views/components/number-input.blade.php) · Base class `Filament\Forms\Components\TextInput`

**PHP** · `make()`, `dga()`, `label()`, `placeholder()`, `required()`, `maxLength()`, `readOnly()`, `prefix()`, `suffix()`, `size()`, `variant()`

**Blade defaults**

```text
id = null, name = null, label = null, helperText = null, helperIcon = null, placeholder = null,
error = false, errorMessage = null, size = 'lg', variant = 'default', stepperVariant = 'solid',
min = null, max = null, step = 1, value = null, defaultValue = null, hideControls = false,
incrementLabel = null, decrementLabel = null, required = false, disabled = false, readOnly =
false
```

### English example

Collect a quantity with a lower bound, upper bound and step. Use a text field for identifiers containing leading zeros.

**Livewire** · Use the field name as the Filament form state path. Validate the value on the server.

**Blade** · `wire:model`, `dga-change`

```php
use FilamentDga\Components\DgaNumberInput;

DgaNumberInput::make('example')
    ->dga(['label' => 'Branches', 'min' => 1, 'value' => 3]);
```

```blade
<x-dga::number-input :label="'Branches'" :min="1" :value="3" />
```

**Accessibility check** · Start at 3 branches, use arrows and both step buttons, then test the minimum.

<a id="pagination"></a>

## 42. Pagination

[Index](#index) · [العربية](components.ar.md#pagination) · [English](components.en.md#pagination) · [Source types and variants](component-inventory.md#pagination)

[`DgaPagination`](../src/Components/DgaPagination.php) · [`x-dga::pagination`](../resources/views/components/pagination.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `page()`, `totalPages()`, `siblings()`, `href()`, `label()`, `size()`

**Blade defaults**

```text
page = 1, totalPages = 1, size = 'md', href = null, siblings = 1, label = null, disabled = false
```

### English example

Set `page` and `totalPages`. An optional `href` template can contain `{page}` for the destination number.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `page` and `href`

```php
use FilamentDga\Components\DgaPagination;

DgaPagination::make('example')
    ->dga(['page' => 3, 'totalPages' => 8]);
```

```blade
<x-dga::pagination :page="3" :total-pages="8" />
```

**Accessibility check** · Find page 3 and use Previous and Next. Confirm the new current page after navigation.

<a id="popover"></a>

## 43. Popover

[Index](#index) · [العربية](components.ar.md#popover) · [English](components.en.md#popover) · [Source types and variants](component-inventory.md#popover)

[`DgaPopover`](../src/Components/DgaPopover.php) · [`x-dga::popover`](../resources/views/components/popover.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `trigger()`, `open()`, `side()`, `text()`, `title()`, `align()`, `arrow()`, `label()`, `size()`, `modal()`, `defaultOpen()`

**Blade defaults**

```text
id = null, trigger = null, label = null, title = null, text = null, side = 'bottom', align =
'center', sideOffset = 6, modal = false, arrow = false, open = null, defaultOpen = false,
delayDuration = 700, disabled = false, inverted = false, icon = false, size = 'md', closeLabel =
null, showCloseButton = true
```

### English example

Show a small panel anchored to a trigger. Choose its side and alignment and keep important actions reachable.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `dga-open-change`

```php
use FilamentDga\Components\DgaPopover;

DgaPopover::make('example')
    ->dga(['trigger' => 'Review request', 'title' => 'License applications', 'slot' => 'Renew a business license for small and medium enterprises']);
```

```blade
<x-dga::popover :trigger="'Review request'" :title="'License applications'">Renew a business license for small and medium enterprises</x-dga::popover>
```

**Accessibility check** · Open Review request. Check that Escape dismisses the panel and returns to the trigger.

<a id="progress"></a>

## 44. Progress

[Index](#index) · [العربية](components.ar.md#progress) · [English](components.en.md#progress) · [Source types and variants](component-inventory.md#progress)

[`DgaProgress`](../src/Components/DgaProgress.php) · [`x-dga::progress`](../resources/views/components/progress.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `value()`, `max()`, `progressState()`, `helperText()`, `showValue()`, `description()`, `segments()`, `circular()`, `label()`, `variant()`, `size()`, `valueLabel()`

**Blade defaults**

```text
id = null, size = 'md', state = 'normal', variant = 'primary', value = null, max = 100,
getValueLabel = null, label = null, helperText = null, showValue = true, required = false,
circular = false, segments = null, thickness = null, description = null
```

### English example

Represent work completed against `max`. Pass a null value for indeterminate progress and supply a label.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `value`, `max`

```php
use FilamentDga\Components\DgaProgress;

DgaProgress::make('example')
    ->dga(['label' => 'License applications', 'value' => 65]);
```

```blade
<x-dga::progress :label="'License applications'" :value="65" />
```

**Accessibility check** · Check that License applications has a progress value of 65 out of 100. Omit the value for unknown progress.

<a id="progress-indicator"></a>

## 45. ProgressIndicator

[Index](#index) · [العربية](components.ar.md#progress-indicator) · [English](components.en.md#progress-indicator) · [Source types and variants](component-inventory.md#progress-indicator)

[`DgaProgressIndicator`](../src/Components/DgaProgressIndicator.php) · [`x-dga::progress-indicator`](../resources/views/components/progress-indicator.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `current()`, `appearance()`, `orientation()`, `items()`

**Blade defaults**

```text
items = [], orientation = 'horizontal', appearance = 'circles', current = null
```

### English example

Describe the stages of a process. Number `current` from one or supply the state of each item explicitly.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · One-based `current`

```php
use FilamentDga\Components\DgaProgressIndicator;

DgaProgressIndicator::make('example')
    ->dga(['items' => ['New request', 'Review request', 'Approved'], 'current' => 2]);
```

```blade
<x-dga::progress-indicator :items="['New request', 'Review request', 'Approved']" :current="2" />
```

**Accessibility check** · Read all three steps. Distinguish completed, current and upcoming steps independently of color.

<a id="quote"></a>

## 46. Quote

[Index](#index) · [العربية](components.ar.md#quote) · [English](components.en.md#quote) · [Source types and variants](component-inventory.md#quote)

[`DgaQuote`](../src/Components/DgaQuote.php) · [`x-dga::quote`](../resources/views/components/quote.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `quoteTitle()`, `author()`, `authorTitle()`, `cite()`, `whiteBackground()`, `size()`

**Blade defaults**

```text
size = 'lg', whiteBackground = true, quoteTitle = null, author = null, authorTitle = null,
avatar = null, cite = null
```

### English example

Use the slot for quoted text and `author` for attribution. Include an accurate source reference.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · Slot and `author`

```php
use FilamentDga\Components\DgaQuote;

DgaQuote::make('example')
    ->dga(['slot' => 'Renew a business license for small and medium enterprises', 'author' => 'License applications']);
```

```blade
<x-dga::quote :author="'License applications'">Renew a business license for small and medium enterprises</x-dga::quote>
```

**Accessibility check** · Read the quotation before the attribution. Include the source when available.

<a id="radio"></a>

## 47. Radio

[Index](#index) · [العربية](components.ar.md#radio) · [English](components.en.md#radio) · [Source types and variants](component-inventory.md#radio)

[`DgaRadio`](../src/Components/DgaRadio.php) · [`x-dga::radio`](../resources/views/components/radio.blade.php) · Base class `Filament\Forms\Components\Radio`

**PHP** · `make()`, `dga()`, `label()`, `options()`, `inline()`, `items()`, `variant()`

**Blade defaults**

```text
id = null, name = null, label = null, helperText = null, error = false, errorMessage = null,
disabled = false, required = false, readOnly = false, value = null, checked = null, options =
[], defaultValue = null, variant = 'primary', orientation = 'vertical'
```

### English example

Offer mutually exclusive choices with visible labels. Use one shared group name and distinct values.

**Livewire** · Use the field name as the Filament form state path. Validate the value on the server.

**Blade** · `wire:model`

```php
use FilamentDga\Components\DgaRadio;

DgaRadio::make('example')
    ->dga(['label' => 'City', 'options' => ['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah'], 'required' => true]);
```

```blade
<x-dga::radio :label="'City'" :options="['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah']" :required="true" />
```

**Accessibility check** · Move from Riyadh to Jeddah in the City group using arrows. Only one choice can be checked.

<a id="rating"></a>

## 48. Rating

[Index](#index) · [العربية](components.ar.md#rating) · [English](components.en.md#rating) · [Source types and variants](component-inventory.md#rating)

[`DgaRating`](../src/Components/DgaRating.php) · [`x-dga::rating`](../resources/views/components/rating.blade.php) · Base class `Filament\Forms\Components\Field`

**PHP** · `make()`, `dga()`, `max()`, `allowHalf()`, `tone()`, `readOnly()`, `readOnlyOn()`, `size()`, `extraInputAttributes()`, `formatValueText()`

**Blade defaults**

```text
id = null, name = null, label = null, helperText = null, error = false, errorMessage = null,
size = 'md', tone = 'default', max = 5, value = null, defaultValue = 0, allowHalf = false,
disabled = false, readOnly = false, form = null, icon = null, formatValueText = null, required =
false
```

### English example

Collect a score out of `max`. Enable `allowHalf` for half steps or use `readOnly` to display an existing score.

**Livewire** · Use the field name as the Filament form state path. Validate the value on the server.

**Blade** · `wire:model`, `dga-change`

```php
use FilamentDga\Components\DgaRating;

DgaRating::make('example')
    ->dga(['label' => 'Rate the service', 'value' => 3.5, 'allowHalf' => true]);
```

```blade
<x-dga::rating :label="'Rate the service'" :value="3.5" :allow-half="true" />
```

**Accessibility check** · Check Rate the service at 3.5 of 5 stars. Use arrows to change by half a star.

<a id="saudi-riyal"></a>

## 49. SaudiRiyal

[Index](#index) · [العربية](components.ar.md#saudi-riyal) · [English](components.en.md#saudi-riyal) · [Source types and variants](component-inventory.md#saudi-riyal)

[`DgaSaudiRiyal`](../src/Components/DgaSaudiRiyal.php) · [`x-dga::saudi-riyal`](../resources/views/components/saudi-riyal.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `value()`, `decimals()`, `numerals()`, `tone()`, `currencyLabel()`, `symbolOnly()`, `appearance()`, `locale()`, `size()`

**Blade defaults**

```text
value = null, size = null, tone = 'default', decimals = null, numerals = 'latn', currencyLabel =
null, locale = null, symbolOnly = false, appearance = 'plain'
```

### English example

Pass a numeric amount and set `decimals` for display precision. Use `currencyLabel` for the accessible currency name.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `value` and `decimals`

```php
use FilamentDga\Components\DgaSaudiRiyal;

DgaSaudiRiyal::make('example')
    ->dga(['value' => 1250.5, 'decimals' => 2]);
```

```blade
<x-dga::saudi-riyal :value="1250.5" :decimals="2" />
```

**Accessibility check** · Read 1,250.50 with the Saudi Riyal currency name, including decimals in both directions.

<a id="scroll-area"></a>

## 50. ScrollArea

[Index](#index) · [العربية](components.ar.md#scroll-area) · [English](components.en.md#scroll-area) · [Source types and variants](component-inventory.md#scroll-area)

[`DgaScrollArea`](../src/Components/DgaScrollArea.php) · [`x-dga::scroll-area`](../resources/views/components/scroll-area.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `orientation()`, `height()`, `type()`, `scrollHideDelay()`, `label()`, `viewportProps()`

**Blade defaults**

```text
orientation = 'vertical', label = null, height = null, type = 'hover', scrollHideDelay = 600,
viewportProps = []
```

### English example

Constrain a long region with `height`. Name the viewport and keep all its contents keyboard reachable.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · Viewport content

```php
use FilamentDga\Components\DgaScrollArea;

DgaScrollArea::make('example')
    ->dga(['height' => 96, 'label' => 'License applications', 'slot' => 'Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises ']);
```

```blade
<x-dga::scroll-area :height="96" :label="'License applications'">Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises </x-dga::scroll-area>
```

**Accessibility check** · Focus the License applications region and scroll it by keyboard. Tab must leave the region.

<a id="search-box"></a>

## 51. SearchBox

[Index](#index) · [العربية](components.ar.md#search-box) · [English](components.en.md#search-box) · [Source types and variants](component-inventory.md#search-box)

[`DgaSearchBox`](../src/Components/DgaSearchBox.php) · [`x-dga::search-box`](../resources/views/components/search-box.blade.php) · Base class `Filament\Forms\Components\TextInput`

**PHP** · `make()`, `dga()`, `label()`, `placeholder()`, `required()`, `maxLength()`, `readOnly()`, `prefix()`, `suffix()`, `size()`, `variant()`

**Blade defaults**

```text
id = null, name = null, label = null, helperText = null, helperIcon = null, placeholder = null,
value = null, defaultValue = null, error = false, errorMessage = null, size = 'lg', variant =
'default', required = false, disabled = false, readOnly = false, clearLabel = null, clearable =
true, voiceSearch = false, voiceLabel = null
```

### English example

Collect a search term. Use the search event for explicit submission or debounce live updates in the host.

**Livewire** · Use the field name as the Filament form state path. Validate the value on the server.

**Blade** · `wire:model`, `dga-search`, `dga-clear`

```php
use FilamentDga\Components\DgaSearchBox;

DgaSearchBox::make('example')
    ->dga(['label' => 'License applications', 'placeholder' => 'Review request']);
```

```blade
<x-dga::search-box :label="'License applications'" :placeholder="'Review request'" />
```

**Accessibility check** · Enter a query in License applications. Test search and clearing with the keyboard.

<a id="second-nav-header"></a>

## 52. SecondNavHeader

[Index](#index) · [العربية](components.ar.md#second-nav-header) · [English](components.en.md#second-nav-header) · [Source types and variants](component-inventory.md#second-nav-header)

[`DgaSecondNavHeader`](../src/Components/DgaSecondNavHeader.php) · [`x-dga::second-nav-header`](../resources/views/components/second-nav-header.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `fullWidth()`, `background()`, `divider()`, `items()`

**Blade defaults**

```text
items = [], actions = null, fullWidth = false, divider = true, background = 'default'
```

### English example

Offer a second level of navigation within the active service section. Preserve a distinct landmark name.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `items`

```php
use FilamentDga\Components\DgaSecondNavHeader;

DgaSecondNavHeader::make('example')
    ->dga(['items' => [['label' => 'License applications', 'href' => '#records', 'active' => true], ['label' => 'New request', 'href' => '#create']]]);
```

```blade
<x-dga::second-nav-header :items="[['label' => 'License applications', 'href' => '#records', 'active' => true], ['label' => 'New request', 'href' => '#create']]" />
```

**Accessibility check** · Find Secondary navigation separately from the main header and check its links.

<a id="select"></a>

## 53. Select

[Index](#index) · [العربية](components.ar.md#select) · [English](components.en.md#select) · [Source types and variants](component-inventory.md#select)

[`DgaSelect`](../src/Components/DgaSelect.php) · [`x-dga::select`](../resources/views/components/select.blade.php) · Base class `Filament\Forms\Components\Select`

**PHP** · `make()`, `dga()`, `label()`, `options()`, `multiple()`, `searchable()`, `preload()`, `relationship()`, `items()`, `variant()`, `size()`

**Blade defaults**

```text
id = null, name = null, label = null, helperText = null, helperIcon = null, leadingIcon = null,
error = false, errorMessage = null, required = false, disabled = false, readOnly = false, size =
'md', variant = 'default', options = [], multiple = false, value = null, defaultValue = null,
open = null, defaultOpen = false, emptyOption = null, placeholder = null, searchable = false,
emptyMessage = null, searchPlaceholder = null, form = null, autoComplete = null
```

### English example

Map stored option keys to translated labels. Use Filament relationships when the options come from a model.

**Livewire** · Use the field name as the Filament form state path. Validate the value on the server.

**Blade** · `wire:model`, `dga-change`

```php
use FilamentDga\Components\DgaSelect;

DgaSelect::make('example')
    ->dga(['label' => 'City', 'options' => ['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah'], 'required' => true]);
```

```blade
<x-dga::select :label="'City'" :options="['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah']" :required="true" />
```

**Accessibility check** · Expand City and confirm Choose an option gives way to the selected value.

<a id="sidebar"></a>

## 54. Sidebar

[Index](#index) · [العربية](components.ar.md#sidebar) · [English](components.en.md#sidebar) · [Source types and variants](component-inventory.md#sidebar)

[`DgaSidebar`](../src/Components/DgaSidebar.php) · [`x-dga::sidebar`](../resources/views/components/sidebar.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `title()`, `side()`, `collapsible()`, `footer()`, `open()`, `mobileBreakpoint()`, `variant()`, `size()`, `items()`

**Blade defaults**

```text
items = [], title = null, footer = null, side = 'start', collapsible = 'icon', variant =
'sidebar', defaultOpen = true, open = null, mobileBreakpoint = 768, keyboardShortcut = 'b', size
= 'md'
```

### English example

Organize section links and actions alongside the content. Set `mobileBreakpoint` to fit the surrounding layout.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `items` and `open`

```php
use FilamentDga\Components\DgaSidebar;

DgaSidebar::make('example')
    ->dga(['items' => [['label' => 'License applications', 'href' => '#records', 'active' => true], ['label' => 'New request', 'href' => '#create']], 'title' => 'License applications']);
```

```blade
<x-dga::sidebar :items="[['label' => 'License applications', 'href' => '#records', 'active' => true], ['label' => 'New request', 'href' => '#create']]" :title="'License applications'" />
```

**Accessibility check** · Locate the License applications navigation and verify its selected destination in the compact view.

<a id="skeleton"></a>

## 55. Skeleton

[Index](#index) · [العربية](components.ar.md#skeleton) · [English](components.en.md#skeleton) · [Source types and variants](component-inventory.md#skeleton)

[`DgaSkeleton`](../src/Components/DgaSkeleton.php) · [`x-dga::skeleton`](../resources/views/components/skeleton.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `shape()`, `animation()`, `width()`, `height()`

**Blade defaults**

```text
shape = 'text', animation = 'shimmer', width = null, height = null
```

### English example

Reserve the final content's dimensions during loading. Remove the placeholder when the real content arrives.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · Conditional rendering

```php
use FilamentDga\Components\DgaSkeleton;

DgaSkeleton::make('example')
    ->dga(['shape' => 'text', 'width' => '75%']);
```

```blade
<x-dga::skeleton :shape="'text'" :width="'75%'" />
```

**Accessibility check** · The placeholder is hidden from assistive technology. Put a loading status in the surrounding region when needed.

<a id="slideout-menu"></a>

## 56. SlideoutMenu

[Index](#index) · [العربية](components.ar.md#slideout-menu) · [English](components.en.md#slideout-menu) · [Source types and variants](component-inventory.md#slideout-menu)

[`DgaSlideoutMenu`](../src/Components/DgaSlideoutMenu.php) · [`x-dga::slideout-menu`](../resources/views/components/slideout-menu.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `trigger()`, `open()`, `footer()`, `side()`, `background()`, `title()`, `description()`, `items()`, `modal()`, `defaultOpen()`

**Blade defaults**

```text
items = [], side = 'start', background = 'gray', modal = true, trigger = null, title = null,
description = null, icon = null, footer = null, showCloseButton = true, closeLabel = null, open
= null, defaultOpen = false, sidebarButton = false, headerButton = false, disabled = false, id =
null
```

### English example

Move navigation into a side panel on small screens. Preserve group headings and the current destination.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `dga-open-change`

```php
use FilamentDga\Components\DgaSlideoutMenu;

DgaSlideoutMenu::make('example')
    ->dga(['items' => [['label' => 'License applications', 'href' => '#records', 'active' => true], ['label' => 'New request', 'href' => '#create']]]);
```

```blade
<x-dga::slideout-menu :items="[['label' => 'License applications', 'href' => '#records', 'active' => true], ['label' => 'New request', 'href' => '#create']]" />
```

**Accessibility check** · Activate Menu and follow a link. Verify dismissal and focus return with Escape.

<a id="slider"></a>

## 57. Slider

[Index](#index) · [العربية](components.ar.md#slider) · [English](components.en.md#slider) · [Source types and variants](component-inventory.md#slider)

[`DgaSlider`](../src/Components/DgaSlider.php) · [`x-dga::slider`](../resources/views/components/slider.blade.php) · Base class `Filament\Forms\Components\Slider`

**PHP** · `make()`, `dga()`, `range()`, `step()`, `tooltips()`, `size()`, `orientation()`, `inverted()`, `minStepsBetweenThumbs()`, `thumbAlignment()`, `preserveThumbOrder()`, `thumbLabels()`, `formatValue()`, `showValue()`, `readOnly()`

**Blade defaults**

```text
id = null, name = null, label = null, helperText = null, error = false, errorMessage = null,
disabled = false, required = false, readOnly = false, value = null, defaultValue = null, min =
0, max = 100, step = 1, size = 'md', showValue = false, thumbLabels = [], form = null,
labelledBy = null, minDifference = null, maxDifference = null, minStepsBetweenThumbs = 0,
preserveThumbOrder = false, thumbAlignment = 'edge-proportional', formatValue = null,
orientation = 'horizontal', inverted = false, dir = null
```

### English example

Use a scalar or ordered values for a range. Label each thumb and configure bounds, step and minimum spacing.

**Livewire** · Use the field name as the Filament form state path. Validate the value on the server.

**Blade** · `dga-change`, `dga-commit`

```php
use FilamentDga\Components\DgaSlider;

DgaSlider::make('example')
    ->dga(['label' => 'License applications', 'value' => 40, 'showValue' => true]);
```

```blade
<x-dga::slider :label="'License applications'" :value="40" :show-value="true" />
```

**Accessibility check** · Adjust the value 40 with arrows. Check the minimum and maximum with Home and End.

<a id="spinner"></a>

## 58. Spinner

[Index](#index) · [العربية](components.ar.md#spinner) · [English](components.en.md#spinner) · [Source types and variants](component-inventory.md#spinner)

[`DgaSpinner`](../src/Components/DgaSpinner.php) · [`x-dga::spinner`](../resources/views/components/spinner.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `tone()`, `accessibleLabel()`, `label()`, `size()`

**Blade defaults**

```text
size = null, tone = null, label = null
```

### English example

Indicate a short wait with an accurate status label. Use a progress bar when a percentage is known.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `label`

```php
use FilamentDga\Components\DgaSpinner;

DgaSpinner::make('example')
    ->dga(['label' => 'Under review', 'size' => 'md']);
```

```blade
<x-dga::spinner :label="'Under review'" :size="'md'" />
```

**Accessibility check** · Confirm a single Under review status. Hide a redundant spinner inside an already labeled busy button.

<a id="status-tag"></a>

## 59. StatusTag

[Index](#index) · [العربية](components.ar.md#status-tag) · [English](components.en.md#status-tag) · [Source types and variants](component-inventory.md#status-tag)

[`DgaStatusTag`](../src/Components/DgaStatusTag.php) · [`x-dga::status-tag`](../resources/views/components/status-tag.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `tone()`, `status()`, `success()`, `label()`, `size()`

**Blade defaults**

```text
tone = 'neutral', status = 'subtle', size = 'md', label = null
```

### English example

Pair a short status with an appropriate tone. Keep the status word meaningful without surrounding text.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · Tone and slot

```php
use FilamentDga\Components\DgaStatusTag;

DgaStatusTag::make('example')
    ->dga(['tone' => 'success', 'slot' => 'Approved']);
```

```blade
<x-dga::status-tag :tone="'success'">Approved</x-dga::status-tag>
```

**Accessibility check** · Read Approved without depending on the green background.

<a id="structured-list"></a>

## 60. StructuredList

[Index](#index) · [العربية](components.ar.md#structured-list) · [English](components.en.md#structured-list) · [Source types and variants](component-inventory.md#structured-list)

[`DgaStructuredList`](../src/Components/DgaStructuredList.php) · [`x-dga::structured-list`](../resources/views/components/structured-list.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `compact()`, `rowDivider()`, `colDivider()`, `tableColumns()`, `rows()`, `caption()`, `contained()`, `selectable()`, `selected()`, `emptyMessage()`

**Blade defaults**

```text
columns = [], rows = [], caption = null, selectable = false, selected = [], footer = null,
emptyMessage = null, compact = false, contained = false, rowDivider = true, colDivider = true
```

### English example

Present consistent rows under named columns. Use `compact` to reduce spacing and provide an empty message.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `rows` and `columns`

```php
use FilamentDga\Components\DgaStructuredList;

DgaStructuredList::make('example')
    ->dga(['caption' => 'License applications', 'columns' => ['id' => ['label' => '#', 'sortable' => true], 'city' => 'City', 'status' => 'Status'], 'rows' => [['id' => 2048, 'city' => 'Riyadh', 'status' => 'Under review'], ['id' => 1024, 'city' => 'Jeddah', 'status' => 'Approved']], 'selectable' => true]);
```

```blade
<x-dga::structured-list :caption="'License applications'" :columns="['id' => ['label' => '#', 'sortable' => true], 'city' => 'City', 'status' => 'Status']" :rows="[['id' => 2048, 'city' => 'Riyadh', 'status' => 'Under review'], ['id' => 1024, 'city' => 'Jeddah', 'status' => 'Approved']]" :selectable="true" />
```

**Accessibility check** · Inspect the caption, row values and column associations for License applications.

<a id="switch"></a>

## 61. Switch

[Index](#index) · [العربية](components.ar.md#switch) · [English](components.en.md#switch) · [Source types and variants](component-inventory.md#switch)

[`DgaSwitch`](../src/Components/DgaSwitch.php) · [`x-dga::switch`](../resources/views/components/switch.blade.php) · Base class `Filament\Forms\Components\Toggle`

**PHP** · `make()`, `dga()`, `label()`, `default()`, `onColor()`, `offColor()`

**Blade defaults**

```text
id = null, name = null, label = null, helperText = null, error = false, errorMessage = null,
disabled = false, required = false, readOnly = false, value = null, defaultChecked = false,
checked = null, checkIcon = false, labelPosition = 'end'
```

### English example

Offer an on or off preference. Bind it to a boolean and explain when the change takes effect.

**Livewire** · Use the field name as the Filament form state path. Validate the value on the server.

**Blade** · `wire:model`, `dga-change`

```php
use FilamentDga\Components\DgaSwitch;

DgaSwitch::make('example')
    ->dga(['label' => 'Receive notifications']);
```

```blade
<x-dga::switch :label="'Receive notifications'" />
```

**Accessibility check** · Toggle Receive notifications with Space and verify its on or off state.

<a id="table"></a>

## 62. Table

[Index](#index) · [العربية](components.ar.md#table) · [English](components.en.md#table) · [Source types and variants](component-inventory.md#table)

[`DgaTable`](../src/Components/DgaTable.php) · [`x-dga::table`](../resources/views/components/table.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `tableColumns()`, `rows()`, `caption()`, `striped()`, `contained()`, `stickyHeader()`, `selectable()`, `selected()`, `maxHeight()`, `emptyMessage()`, `size()`

**Blade defaults**

```text
columns = [], rows = [], caption = null, size = 'md', striped = false, contained = false,
stickyHeader = false, maxHeight = null, selectable = false, selected = [], footer = null,
emptyMessage = null, structured = false, compact = false, rowDivider = true, colDivider = true
```

### English example

Map `columns` to row keys. Use `tableColumns()` for data columns in PHP and `columns()` for the schema layout.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `dga-sort`, `dga-select`

```php
use FilamentDga\Components\DgaTable;

DgaTable::make('example')
    ->dga(['caption' => 'License applications', 'columns' => ['id' => ['label' => '#', 'sortable' => true], 'city' => 'City', 'status' => 'Status'], 'rows' => [['id' => 2048, 'city' => 'Riyadh', 'status' => 'Under review'], ['id' => 1024, 'city' => 'Jeddah', 'status' => 'Approved']], 'selectable' => true]);
```

```blade
<x-dga::table :caption="'License applications'" :columns="['id' => ['label' => '#', 'sortable' => true], 'city' => 'City', 'status' => 'Status']" :rows="[['id' => 2048, 'city' => 'Riyadh', 'status' => 'Under review'], ['id' => 1024, 'city' => 'Jeddah', 'status' => 'Approved']]" :selectable="true" />
```

**Accessibility check** · Navigate License applications by column. Test sort direction and selection using the keyboard.

<a id="tabs"></a>

## 63. Tabs

[Index](#index) · [العربية](components.ar.md#tabs) · [English](components.en.md#tabs) · [Source types and variants](component-inventory.md#tabs)

[`DgaTabs`](../src/Components/DgaTabs.php) · [`x-dga::tabs`](../resources/views/components/tabs.blade.php) · Base class `Filament\Schemas\Components\Tabs`

**PHP** · `make()`, `dga()`, `tabs()`, `activeTab()`, `vertical()`, `items()`, `size()`

**Blade defaults**

```text
id = null, items = [], value = null, defaultValue = null, orientation = 'horizontal', size =
'md', fullWidth = false, flush = false, overflow = false, moreLabel = null, disabled = false,
label = null, activationMode = 'automatic'
```

### English example

Switch between related panels. Each item needs a stable value, a short label and panel content.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `dga-change`

```php
use FilamentDga\Components\DgaTabs;

DgaTabs::make('example')
    ->dga(['items' => [['label' => 'New request', 'content' => 'Renew a business license for small and medium enterprises', 'value' => 'new'], ['label' => 'Review request', 'content' => 'Under review', 'value' => 'review']]]);
```

```blade
<x-dga::tabs :items="[['label' => 'New request', 'content' => 'Renew a business license for small and medium enterprises', 'value' => 'new'], ['label' => 'Review request', 'content' => 'Under review', 'value' => 'review']]" />
```

**Accessibility check** · Start on New request. Switch to Review request with arrows and verify the associated panel.

<a id="tag"></a>

## 64. Tag

[Index](#index) · [العربية](components.ar.md#tag) · [English](components.en.md#tag) · [Source types and variants](component-inventory.md#tag)

[`DgaTag`](../src/Components/DgaTag.php) · [`x-dga::tag`](../resources/views/components/tag.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `success()`, `shape()`, `outlined()`, `dismissible()`, `color()`, `startIcon()`, `endIcon()`, `label()`, `variant()`, `size()`

**Blade defaults**

```text
variant = null, color = 'default', size = 'md', shape = 'pill', iconOnly = false, outlined =
false, dismissible = false, open = true, closeLabel = null, startIcon = null, endIcon = null,
label = null
```

### English example

Label an item with a category or selection. Enable dismissal only when removal has a clear effect.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · Optional `dga-dismiss`

```php
use FilamentDga\Components\DgaTag;

DgaTag::make('example')
    ->dga(['label' => 'Under review']);
```

```blade
<x-dga::tag :label="'Under review'" />
```

**Accessibility check** · Read Under review. For a dismissible tag, name the close button for the specific tag.

<a id="tag-input"></a>

## 65. TagInput

[Index](#index) · [العربية](components.ar.md#tag-input) · [English](components.en.md#tag-input) · [Source types and variants](component-inventory.md#tag-input)

[`DgaTagInput`](../src/Components/DgaTagInput.php) · [`x-dga::tag-input`](../resources/views/components/tag-input.blade.php) · Base class `Filament\Forms\Components\TagsInput`

**PHP** · `make()`, `dga()`, `label()`, `splitKeys()`, `suggestions()`, `maxTags()`, `size()`, `validate()`, `clientValidator()`, `allowDuplicates()`, `caseSensitive()`, `readOnly()`

**Blade defaults**

```text
id = null, name = null, label = null, helperText = null, error = false, errorMessage = null,
disabled = false, required = false, readOnly = false, value = null, defaultValue = [], max =
null, allowDuplicates = false, caseSensitive = false, delimiters = [','], validate = null,
validationKey = null, chipVariant = 'secondary', size = 'md', placeholder = null, removeLabel =
null, formatAnnouncement = []
```

### English example

Collect an array of tags. Define delimiters, duplicate handling and maximum count, and validate submitted tags.

**Livewire** · Use the field name as the Filament form state path. Validate the value on the server.

**Blade** · `wire:model`, `dga-change`

```php
use FilamentDga\Components\DgaTagInput;

DgaTagInput::make('example')
    ->dga(['label' => 'City', 'value' => ['Riyadh', 'Jeddah']]);
```

```blade
<x-dga::tag-input :label="'City'" :value="['Riyadh', 'Jeddah']" />
```

**Accessibility check** · Inspect Riyadh and Jeddah. Add and remove a city, then check feedback and focus.

<a id="text-input"></a>

## 66. TextInput

[Index](#index) · [العربية](components.ar.md#text-input) · [English](components.en.md#text-input) · [Source types and variants](component-inventory.md#text-input)

[`DgaTextInput`](../src/Components/DgaTextInput.php) · [`x-dga::text-input`](../resources/views/components/text-input.blade.php) · Base class `Filament\Forms\Components\TextInput`

**PHP** · `make()`, `dga()`, `label()`, `placeholder()`, `required()`, `maxLength()`, `readOnly()`, `prefix()`, `suffix()`, `size()`, `variant()`

**Blade defaults**

```text
id = null, name = null, label = null, helperText = null, helperIcon = null, error = false,
errorMessage = null, size = 'lg', variant = 'default', startAdornment = null, endAdornment =
null, type = 'text', value = null, required = false, disabled = false, readOnly = false,
placeholder = null
```

### English example

Collect a single line of text with a visible label. Keep formatting instructions in helper text.

**Livewire** · Use the field name as the Filament form state path. Validate the value on the server.

**Blade** · `wire:model`

```php
use FilamentDga\Components\DgaTextInput;

DgaTextInput::make('example')
    ->dga(['label' => 'Applicant name', 'helperText' => 'As shown on your national ID', 'required' => true]);
```

```blade
<x-dga::text-input :label="'Applicant name'" :helper-text="'As shown on your national ID'" :required="true" />
```

**Accessibility check** · Confirm Applicant name, required state and national ID guidance. Check a server validation message.

<a id="textarea"></a>

## 67. Textarea

[Index](#index) · [العربية](components.ar.md#textarea) · [English](components.en.md#textarea) · [Source types and variants](component-inventory.md#textarea)

[`DgaTextarea`](../src/Components/DgaTextarea.php) · [`x-dga::textarea`](../resources/views/components/textarea.blade.php) · Base class `Filament\Forms\Components\Textarea`

**PHP** · `make()`, `dga()`, `label()`, `placeholder()`, `rows()`, `maxLength()`, `required()`, `readOnly()`, `variant()`

**Blade defaults**

```text
id = null, name = null, label = null, helperText = null, helperIcon = null, placeholder = null,
error = false, errorMessage = null, variant = 'default', resize = 'vertical', value = null,
required = false, disabled = false, readOnly = false, rows = 3
```

### English example

Collect a longer response and set an appropriate number of rows. Explain length limits before entry.

**Livewire** · Use the field name as the Filament form state path. Validate the value on the server.

**Blade** · `wire:model`

```php
use FilamentDga\Components\DgaTextarea;

DgaTextarea::make('example')
    ->dga(['label' => 'Request details', 'required' => true]);
```

```blade
<x-dga::textarea :label="'Request details'" :required="true" />
```

**Accessibility check** · Verify Request details is a required multiline control and accepts line breaks.

<a id="timeline"></a>

## 68. Timeline

[Index](#index) · [العربية](components.ar.md#timeline) · [English](components.en.md#timeline) · [Source types and variants](component-inventory.md#timeline)

[`DgaTimeline`](../src/Components/DgaTimeline.php) · [`x-dga::timeline`](../resources/views/components/timeline.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `orientation()`, `size()`, `items()`

**Blade defaults**

```text
items = [], orientation = 'vertical', size = 'md'
```

### English example

Order events by time. Supply `time` for display and `dateTime` for the machine-readable value.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · `items`, optional `statusLabel`

```php
use FilamentDga\Components\DgaTimeline;

DgaTimeline::make('example')
    ->dga(['items' => [['label' => 'New request', 'time' => '09:15', 'status' => 'success'], ['label' => 'Review request', 'time' => '10:00', 'status' => 'info']]]);
```

```blade
<x-dga::timeline :items="[['label' => 'New request', 'time' => '09:15', 'status' => 'success'], ['label' => 'Review request', 'time' => '10:00', 'status' => 'info']]" />
```

**Accessibility check** · Read each time with its event and status, including success at 09:15.

<a id="toggle"></a>

## 69. Toggle

[Index](#index) · [العربية](components.ar.md#toggle) · [English](components.en.md#toggle) · [Source types and variants](component-inventory.md#toggle)

[`DgaToggle`](../src/Components/DgaToggle.php) · [`x-dga::toggle`](../resources/views/components/toggle.blade.php) · Base class `Filament\Forms\Components\Toggle`

**PHP** · `make()`, `dga()`, `label()`, `default()`, `onColor()`, `offColor()`, `size()`, `variant()`

**Blade defaults**

```text
variant = 'default', size = 'md', pressed = null, defaultPressed = false, disabled = false,
label = null
```

### English example

Toggle a persistent pressed state on a button. Use `pressed` or `defaultPressed` for the initial state in Blade.

**Livewire** · Use the field name as the Filament form state path. Validate the value on the server.

**Blade** · `dga-change`

```php
use FilamentDga\Components\DgaToggle;

DgaToggle::make('example')
    ->dga(['label' => 'Receive notifications']);
```

```blade
<x-dga::toggle :label="'Receive notifications'" />
```

**Accessibility check** · Press Receive notifications and verify the new pressed state. Keep the label stable.

<a id="tooltip"></a>

## 70. Tooltip

[Index](#index) · [العربية](components.ar.md#tooltip) · [English](components.en.md#tooltip) · [Source types and variants](component-inventory.md#tooltip)

[`DgaTooltip`](../src/Components/DgaTooltip.php) · [`x-dga::tooltip`](../resources/views/components/tooltip.blade.php) · Base class `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `trigger()`, `text()`, `side()`, `open()`, `delayDuration()`, `title()`, `align()`, `arrow()`, `label()`, `disableHoverableContent()`

**Blade defaults**

```text
id = null, trigger = null, label = null, title = null, text = null, side = 'top', align =
'center', sideOffset = 6, arrow = true, open = null, defaultOpen = false,
disableHoverableContent = false, delayDuration = 700, disabled = false, inverted = false, icon =
false
```

### English example

Provide brief supporting text for a focusable control. Use a popover if the content requires interaction.

**Livewire** · Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.

**Blade** · Trigger and slot

```php
use FilamentDga\Components\DgaTooltip;

DgaTooltip::make('example')
    ->dga(['trigger' => 'Review request', 'title' => 'License applications', 'slot' => 'Renew a business license for small and medium enterprises']);
```

```blade
<x-dga::tooltip :trigger="'Review request'" :title="'License applications'">Renew a business license for small and medium enterprises</x-dga::tooltip>
```

**Accessibility check** · Focus Review request, check the description and dismiss it with Escape. Keep essential information visible.
