# Filament DGA Components

[![Latest stable version on Packagist](https://img.shields.io/packagist/v/filament-dga/filament-dga-components)](https://packagist.org/packages/filament-dga/filament-dga-components)
[![Total downloads on Packagist](https://img.shields.io/packagist/dt/filament-dga/filament-dga-components)](https://packagist.org/packages/filament-dga/filament-dga-components/stats)
[![MIT license](https://img.shields.io/packagist/l/filament-dga/filament-dga-components)](https://github.com/JoDeveloper/filament-dga-components/blob/main/LICENSE)
[![GitHub Actions package checks on main](https://github.com/JoDeveloper/filament-dga-components/actions/workflows/tests.yml/badge.svg?branch=main)](https://github.com/JoDeveloper/filament-dga-components/actions/workflows/tests.yml)

[![Supported PHP versions (^8.3)](https://img.shields.io/badge/dynamic/json?url=https%3A%2F%2Fraw.githubusercontent.com%2FJoDeveloper%2Ffilament-dga-components%2Fmain%2Fcomposer.json&query=%24.require%5B%22php%22%5D&label=PHP&color=535A96)](docs/installation.md#requirements)
[![Supported Laravel versions (^12.0 or ^13.0)](https://img.shields.io/badge/dynamic/json?url=https%3A%2F%2Fraw.githubusercontent.com%2FJoDeveloper%2Ffilament-dga-components%2Fmain%2Fcomposer.json&query=%24.require%5B%22illuminate%2Fsupport%22%5D&label=Laravel&color=C63226)](docs/installation.md#requirements)
[![Supported Filament versions (^5.12.7)](https://img.shields.io/badge/dynamic/json?url=https%3A%2F%2Fraw.githubusercontent.com%2FJoDeveloper%2Ffilament-dga-components%2Fmain%2Fcomposer.json&query=%24.require%5B%22filament%2Ffilament%22%5D&label=Filament&color=995700)](docs/installation.md#requirements)
[![Supported Livewire versions (^4.4.9)](https://img.shields.io/badge/dynamic/json?url=https%3A%2F%2Fraw.githubusercontent.com%2FJoDeveloper%2Ffilament-dga-components%2Fmain%2Fcomposer.json&query=%24.require%5B%22livewire%2Flivewire%22%5D&label=Livewire&color=A8285C)](docs/installation.md#requirements)

Apply the **[DGA panel theme](#dga-panel-theme)** to an existing Filament panel or build individual screens with **[70 components](docs/components.md)** for Filament, Blade and Livewire. Both options support English, Arabic, right-to-left layouts and dark mode.

| Online demo | English | العربية |
| --- | --- | --- |
| Explore 70 components and [676 variants](docs/variants.md) | [Component explorer](https://jodeveloper.github.io/filament-dga-components/) | [معرض المكوّنات](https://jodeveloper.github.io/filament-dga-components/#ar/button) |
| Compare the DGA panel theme with default Filament | [Panel theme](https://jodeveloper.github.io/filament-dga-components/panel-theme.html) | [سمة اللوحة](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar) |

In **Live preview**, switch the sample language and writing direction independently. [Run both demos offline](CONTRIBUTING.md#offline-demo).

[Panel theme setup](#dga-panel-theme) · [Component quick start](#quick-start) · [All 70 components](docs/components.md) · [Documentation](docs/README.md) · [Official sources](#official-sources) · [العربية](README.ar.md)

**Unofficial community package.** Independent of Saudi Arabia’s Digital Government Authority (DGA).

## Official sources

1. [DGA Platforms Code guide, version 1.0](https://dga.gov.sa/sites/default/files/2024-11/دليل%20كود%20المنصات%20نظام%20التصميم%20الموحد%20للمملكة%20العربية%20السعودية-V1.0%20.pdf#page=7) covers consistent, inclusive government interfaces on pages 7 and 10.
2. The [DGA digital accessibility policy](https://dga.gov.sa/en/digital-accessibility-policy) sets the WCAG 2.2 AA target. The [digital channels accessibility guide](https://dga.gov.sa/sites/default/files/2024-05/Guideline%20For%20Web%20Accessibility%20of%20Digital%20Channels%20Content%20to%20Serve%20People%20with%20Disabilities%20and%20the%20Elderly-V2.0_0.pdf#page=6) explains how to apply the criteria.
3. The [Digital Government Authority](https://dga.gov.sa/en) explains how to recognize official government websites. Use its [digital stamp service](https://dga.gov.sa/en/listing-services/issue-digital-stamp) to request a stamp.

## DGA panel theme

Keep your existing Filament resources, forms, tables and actions. Register the theme once in a panel provider to style its navigation, widgets, fields, buttons, dialogs and notifications. The panel loads a dedicated stylesheet and local fonts without the DGA component scripts.

[Try the panel in English](https://jodeveloper.github.io/filament-dga-components/panel-theme.html) · [جرّب اللوحة بالعربية](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar) · [Colors and configuration](docs/panel-theme.md)

[![English service requests panel with the DGA theme, status filters, statistics and a searchable table](docs/panel-theme-en.png)](https://jodeveloper.github.io/filament-dga-components/panel-theme.html)

Switch **DGA theme** off and on to compare the same screen with default Filament. Choose **Light**, **Dark** or **System**. Sample requests stay in your browser.

### Enable the theme

**Available since [v0.1.7](https://packagist.org/packages/filament-dga/filament-dga-components#v0.1.7).** Run these commands from your Laravel project to install the package or switch from the development preview to the stable release.

```sh
composer require "filament-dga/filament-dga-components:^0.1.7"
php artisan filament-dga:install
```

In your panel provider, import the plugin and register it inside `panel()` before returning `$panel`. If the provider already registers this plugin, update the existing call.

```php
use FilamentDga\FilamentDgaPlugin;

// Inside panel()
$panel->plugin(FilamentDgaPlugin::make()->panelTheme());
```

The theme follows Filament’s locale, direction and dark mode. Other panels keep their own styles. No npm build is required.

## Features

| Area | What you can do |
| --- | --- |
| Forms | Validate fields, search records, upload files and collect one-time codes, ratings and [tags](docs/notifications-and-tags.md#validate-tags-in-filament). |
| Dates and currency | Show Hijri or Gregorian dates, validate ranges and format [Saudi riyal amounts](docs/components.md#saudi-riyal) with Arabic or Latin digits. |
| Search and filters | Rank [commands](docs/commands-and-sliders.md#filter-commands), filter results and configure [range sliders](docs/commands-and-sliders.md#start-with-a-range) with keyboard and touch controls. |
| Actions and feedback | [Confirm an action](docs/examples.md#confirm-an-action), show progress or inline alerts, and send notifications to [separate toast queues](docs/notifications-and-tags.md). |
| Navigation | Compose headers, sidebars, breadcrumbs and tabs. Open [menus, drawers and dialogs](docs/overlays.md) with keyboard navigation and focus return. |
| Reporting | Combine metrics, timelines and [charts](docs/components.md#charts). Add status columns, filters and infolist entries to [native Filament resources](docs/php-api.md#confirm-an-action). |

<details>
<summary>Browse all 70 components by category</summary>

**Form inputs**

[Checkbox](docs/components.md#checkbox) ·
[Chip](docs/components.md#chip) ·
[Date picker](docs/components.md#date-picker) ·
[Date range picker](docs/components.md#date-range-picker) ·
[Dropdown](docs/components.md#dropdown) ·
[Field](docs/components.md#field) ·
[File upload](docs/components.md#file-upload) ·
[One-time password (OTP)](docs/components.md#input-otp) ·
[Number input](docs/components.md#number-input) ·
[Radio](docs/components.md#radio) ·
[Rating](docs/components.md#rating) ·
[Search box](docs/components.md#search-box) ·
[Select](docs/components.md#select) ·
[Slider](docs/components.md#slider) ·
[Switch](docs/components.md#switch) ·
[Tag input](docs/components.md#tag-input) ·
[Text input](docs/components.md#text-input) ·
[Text area](docs/components.md#textarea)

**Actions & buttons**

[Button](docs/components.md#button) ·
[Content switcher](docs/components.md#content-switcher) ·
[Floating button](docs/components.md#floating-button) ·
[Link](docs/components.md#link) ·
[Toggle](docs/components.md#toggle)

**Navigation**

[Accordion](docs/components.md#accordion) ·
[Breadcrumb](docs/components.md#breadcrumb) ·
[Carousel](docs/components.md#carousel) ·
[Collapsible](docs/components.md#collapsible) ·
[Pagination](docs/components.md#pagination) ·
[Progress indicator](docs/components.md#progress-indicator) ·
[Scroll area](docs/components.md#scroll-area) ·
[Tabs](docs/components.md#tabs)

**Overlays**

[Command](docs/components.md#command) ·
[Drawer](docs/components.md#drawer) ·
[Dropdown menu](docs/components.md#dropdown-menu) ·
[Filtration](docs/components.md#filtration) ·
[Menubar](docs/components.md#menubar) ·
[Modal](docs/components.md#modal) ·
[Popover](docs/components.md#popover) ·
[Slideout menu](docs/components.md#slideout-menu)

**Feedback**

[Empty state](docs/components.md#empty-state) ·
[Inline alert](docs/components.md#inline-alert) ·
[Notification](docs/components.md#notification) ·
[Notification toast](docs/components.md#notification-toast) ·
[Progress](docs/components.md#progress) ·
[Skeleton](docs/components.md#skeleton) ·
[Spinner](docs/components.md#spinner) ·
[Tooltip](docs/components.md#tooltip)

**Data display**

[Aspect ratio](docs/components.md#aspect-ratio) ·
[Avatar](docs/components.md#avatar) ·
[Card](docs/components.md#card) ·
[Code snippet](docs/components.md#code-snippet) ·
[Description list](docs/components.md#description-list) ·
[Digital stamp](docs/components.md#digital-stamp) ·
[Divider](docs/components.md#divider) ·
[List](docs/components.md#list) ·
[Metric](docs/components.md#metric) ·
[Quote](docs/components.md#quote) ·
[Saudi riyal](docs/components.md#saudi-riyal) ·
[Status tag](docs/components.md#status-tag) ·
[Structured list](docs/components.md#structured-list) ·
[Table](docs/components.md#table) ·
[Tag](docs/components.md#tag) ·
[Timeline](docs/components.md#timeline)

**Data visualization**

[Charts](docs/components.md#charts)

**App shell**

[Footer](docs/components.md#footer) ·
[Header](docs/components.md#header) ·
[Logo placeholder](docs/components.md#logo-placeholder) ·
[Secondary navigation](docs/components.md#second-nav-header) ·
[Sidebar](docs/components.md#sidebar)

**Provider & utilities**

[DGA provider](docs/components.md#dga-provider)

</details>

## Quick start

<a id="install-in-an-existing-filament-application"></a>

### Install

Use PHP 8.3 or later with Laravel 12 or 13, Filament 5.12.7+ and Livewire 4.4.9+. See the [full requirements](docs/installation.md#requirements).

From your Laravel application directory, install the package from [Packagist](https://packagist.org/packages/filament-dga/filament-dga-components) and publish its assets.

```sh
composer require filament-dga/filament-dga-components
php artisan filament-dga:install
```

Laravel discovers the package automatically. The installer publishes the compiled CSS, JavaScript and fonts. No npm build is required.

If the package helps you, consider [starring it on GitHub](https://github.com/JoDeveloper/filament-dga-components). When prompted, press Enter to skip or choose Yes to open the repository.

<a id="register-the-panel-plugin"></a>

### Register the plugin

Import the plugin in your panel provider. Call `plugin()` on the existing panel before returning it from `panel()`.

```php
use FilamentDga\FilamentDgaPlugin;

$panel->plugin(FilamentDgaPlugin::make());
```

For a complete panel using native Filament controls, use the [panel theme setup](#dga-panel-theme).

For pages outside a panel, skip registration and use the [Blade layout](docs/installation.md#blade).

<a id="add-a-field"></a>

### Build a form

Add these imports to a Filament resource and use the fields in its `form()` method.

```php
use Filament\Schemas\Schema;
use FilamentDga\Components\DgaDatePicker;
use FilamentDga\Components\DgaTextInput;

public static function form(Schema $schema): Schema
{
    return $schema->components([
        DgaTextInput::make('name')
            ->label('Applicant name')
            ->required()
            ->maxLength(255),

        DgaDatePicker::make('requested_on')
            ->label('Requested date')
            ->calendar('hijri')
            ->required(),
    ]);
}
```

The picker displays a Hijri date and returns a Gregorian `Y-m-d` value. Use `->calendar('gregorian')` to change the display while keeping the same storage format.

Use closures to change labels and visibility as you edit a form, or [preview a field value](docs/examples.md#reactive-preview). The [PHP method index](docs/php-api.md#methods) lists the native Filament base and configuration methods for each component.

## Blade and Livewire

In a standalone [Blade layout](docs/installation.md#blade), include `@dgaStyles` in the head and `@dgaScripts` before `@livewireScripts`. Livewire supplies Alpine.

For a live preview, declare `public string $name = '';` on the Livewire component and use this view.

```blade
<x-dga::dga-provider locale="en" dir="ltr">
    <x-dga::text-input
        label="Applicant name"
        wire:model.blur="name"
    />

    <x-dga::tag>{{ $name ?: 'No name yet' }}</x-dga::tag>
</x-dga::dga-provider>
```

Type a name and press Tab. The field sends the update when it loses focus. The tag renders inside its parent without a separate Livewire request.

For a [regular HTML form](docs/examples.md#blade), use `name="name"` in place of `wire:model.blur` and validate the submitted value on the server.

## Language and appearance

The documentation and [component gallery](CONTRIBUTING.md#set-up-the-workbench) open in English. The package follows your Laravel locale. Match the page’s `lang` and `dir` to the content, using `en` with `ltr` for English or `ar` with `rtl` for Arabic.

![License application with the same fields in English dark mode on the left and Arabic light mode on the right](docs/preview.png)

### Choose how much of a panel to style

- **Components only** is the default. `FilamentDgaPlugin::make()->componentsOnly()` styles DGA components on the registered panel.
- **Theme** adds DGA styling to native Filament controls. Use `FilamentDgaPlugin::make()->theme()`.
- **Full** extends the theme to navigation and the panel shell. Use `FilamentDgaPlugin::make()->full()`.
- **[Native panel theme](docs/panel-theme.md)** styles existing Filament resources and the panel shell with a dedicated stylesheet. Use `FilamentDgaPlugin::make()->panelTheme()`.

Only panels where you register the plugin load its [assets and local fonts](docs/performance.md). The plugin adds no routes, database tables or global style reset.

Panels follow Filament’s dark mode preference. Use [`->brand()`](docs/architecture.md#panel-scope-and-themes) to customize a panel’s colors. A [provider](docs/components.md#dga-provider) can override direction, palette or color mode for one section. See [design tokens and typography](docs/design-token-mapping.md) for the available settings.

## Accessibility and verification

The [accessibility review](docs/accessibility.md) covers keyboard use, focus, accessible names, reduced motion, contrast and narrow screens in both languages. The [verification report](docs/migration-progress.md#visual-comparison) explains the six contrast adjustments to the Dev-DGA reference.

[VoiceOver speech in Safari](docs/safari.md) still needs manual verification. Test your own content, keyboard interactions and screen reader announcements before launch.

The package does not confer DGA approval or WCAG certification. Use the [digital stamp](docs/components.md#digital-stamp) only with authorized branding and registration details.

## Updates and support

Run `php artisan filament:assets` after each update. The [upgrade guide](docs/installation.md#updates) covers version constraints and cache refreshes.

[Examples](docs/examples.md) · [Troubleshooting](docs/README.md#troubleshooting) · [Changelog](CHANGELOG.md) · [Contributing](CONTRIBUTING.md) · [Security](SECURITY.md) · [MIT license](LICENSE) · [Third-party notices](docs/installation.md#licenses)
