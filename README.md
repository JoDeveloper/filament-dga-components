# Filament DGA Components

**English** · [العربية](README.ar.md)

Build Laravel interfaces inspired by the Saudi DGA design system. The package supports English, Arabic, right-to-left layouts and light and dark modes.

- Keep your existing Filament 5 resources and style the entire panel. [Set up the DGA panel theme](#dga-panel-theme)
- Add individual fields, actions or widgets to Filament, Blade or Livewire. [Explore the 70 components](#individual-components)

[![Latest stable version on Packagist](https://img.shields.io/packagist/v/filament-dga/filament-dga-components)](https://packagist.org/packages/filament-dga/filament-dga-components)
[![Total downloads on Packagist](https://img.shields.io/packagist/dt/filament-dga/filament-dga-components)](https://packagist.org/packages/filament-dga/filament-dga-components/stats)
[![MIT license](https://img.shields.io/packagist/l/filament-dga/filament-dga-components)](https://github.com/JoDeveloper/filament-dga-components/blob/main/LICENSE)
[![GitHub Actions package checks on main](https://github.com/JoDeveloper/filament-dga-components/actions/workflows/tests.yml/badge.svg?branch=main)](https://github.com/JoDeveloper/filament-dga-components/actions/workflows/tests.yml)

> **Unofficial community package.** Saudi Arabia’s Digital Government Authority (DGA) does not publish, maintain or endorse this project.

## Official sources

| Topic | DGA reference |
| --- | --- |
| Design principles for government services | [Platforms Code guide, pages 7 and 10](https://dga.gov.sa/sites/default/files/2024-11/دليل%20كود%20المنصات%20نظام%20التصميم%20الموحد%20للمملكة%20العربية%20السعودية-V1.0%20.pdf#page=7) |
| WCAG 2.2 AA requirements and examples | [Accessibility policy](https://dga.gov.sa/en/digital-accessibility-policy) · [Implementation guide](https://dga.gov.sa/sites/default/files/2024-05/Guideline%20For%20Web%20Accessibility%20of%20Digital%20Channels%20Content%20to%20Serve%20People%20with%20Disabilities%20and%20the%20Elderly-V2.0_0.pdf#page=6) |
| Official websites and authorization to display a stamp | [Digital Government Authority](https://dga.gov.sa/en) · [Request a digital stamp](https://dga.gov.sa/en/listing-services/issue-digital-stamp) |

## Online demo

| What to try | English | العربية |
| --- | --- | --- |
| Explore native Filament controls across 14 sections. Switch the DGA theme on or off. | [Panel demo](https://jodeveloper.github.io/filament-dga-components/panel-theme.html) | [معاينة اللوحة](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar) |
| Try 676 variants. Switch language and direction independently. | [Component explorer](https://jodeveloper.github.io/filament-dga-components/) | [معرض المكوّنات](https://jodeveloper.github.io/filament-dga-components/#ar/button) |

## Quick start

[![Supported PHP versions (^8.3)](https://img.shields.io/badge/dynamic/json?url=https%3A%2F%2Fraw.githubusercontent.com%2FJoDeveloper%2Ffilament-dga-components%2Fmain%2Fcomposer.json&query=%24.require%5B%22php%22%5D&label=PHP&color=535A96)](docs/installation.md#requirements)
[![Supported Laravel versions (^12.0 or ^13.0)](https://img.shields.io/badge/dynamic/json?url=https%3A%2F%2Fraw.githubusercontent.com%2FJoDeveloper%2Ffilament-dga-components%2Fmain%2Fcomposer.json&query=%24.require%5B%22illuminate%2Fsupport%22%5D&label=Laravel&color=C63226)](docs/installation.md#requirements)
[![Supported Filament versions (^5.12.7)](https://img.shields.io/badge/dynamic/json?url=https%3A%2F%2Fraw.githubusercontent.com%2FJoDeveloper%2Ffilament-dga-components%2Fmain%2Fcomposer.json&query=%24.require%5B%22filament%2Ffilament%22%5D&label=Filament&color=995700)](docs/installation.md#requirements)
[![Supported Livewire versions (^4.4.9)](https://img.shields.io/badge/dynamic/json?url=https%3A%2F%2Fraw.githubusercontent.com%2FJoDeveloper%2Ffilament-dga-components%2Fmain%2Fcomposer.json&query=%24.require%5B%22livewire%2Flivewire%22%5D&label=Livewire&color=A8285C)](docs/installation.md#requirements)

<a id="install-in-an-existing-filament-application"></a>

### Install

Run these commands in your Laravel project. The installer publishes the compiled styles, scripts and local fonts. No npm build is required.

```sh
composer require "filament-dga/filament-dga-components:^0.1.9"
php artisan filament-dga:install
```

Press Enter to skip the optional GitHub star prompt. For automated deployments, add `--no-interaction` to the installer command.

### Upgrade to v0.1.9

This release carries the responsive, contrast, focus and RTL fixes into the actual Filament panel theme. Native tables, filters, actions, widgets, forms, calendars, tabs and notifications keep their Filament behavior while using the corrected panel styles.

If you already use the package, update it and republish the assets. Keep your current plugin registration.

```sh
composer require "filament-dga/filament-dga-components:^0.1.9"
php artisan filament:assets
```

[Installation and upgrade guide](docs/installation.md) · [Release notes](CHANGELOG.md#019-2026-12-27)

## DGA panel theme

Keep your existing Filament resources. The theme covers navigation and login, forms with editors and uploads, multi-step wizards, tables, infolists, widgets, dialogs and notifications. Filament continues to handle validation, keyboard interaction and Livewire state.

<a id="enable-the-theme"></a>
<a id="register-the-panel-plugin"></a>

Import the plugin in your panel provider. Inside `panel()`, register it once before returning `$panel`. If the plugin is already registered, edit that call.

```php
use FilamentDga\FilamentDgaPlugin;

// Inside panel()
$panel->plugin(FilamentDgaPlugin::make()->panelTheme());
```

Only the registered panel loads the theme stylesheet, local fonts and a small chart helper. The helper displays values below the chart so users can read the data without relying on color. [Configure chart values](docs/panel-theme.md#chart-value-helper) for individual widgets.

Other panels keep their own appearance. The theme works without the DGA component runtime.

[![English service requests panel with the DGA theme, status filters, statistics and a searchable table](docs/panel-theme-en.png)](https://jodeveloper.github.io/filament-dga-components/panel-theme.html)

[Configure the panel theme](docs/panel-theme.md)

### Choose a plugin mode

Choose one mode per panel. Call the method on `FilamentDgaPlugin::make()`.

| What you want to style | Method |
| --- | --- |
| The entire native panel, using existing Filament controls | `->panelTheme()` |
| Only the DGA components you add | `->componentsOnly()` (default) |
| DGA components and native controls | `->theme()` |
| DGA components, native controls, navigation and the panel shell | `->full()` |

## Individual components

Use a DGA field, action or display component alongside your existing Filament controls. Each component has a PHP class with a fluent API and a corresponding Blade tag.

[All 70 components with examples](docs/components.md) · [Variant guide](docs/variants.md) · [PHP methods](docs/php-api.md)

<details>
<summary>Browse all 70 components by category</summary>

| Category | Components |
| --- | --- |
| Form inputs | [Checkbox](docs/components.md#checkbox) · [Chip](docs/components.md#chip) · [Date picker](docs/components.md#date-picker) · [Date range picker](docs/components.md#date-range-picker) · [Dropdown](docs/components.md#dropdown) · [Field](docs/components.md#field) · [File upload](docs/components.md#file-upload) · [One-time password (OTP)](docs/components.md#input-otp) · [Number input](docs/components.md#number-input) · [Radio](docs/components.md#radio) · [Rating](docs/components.md#rating) · [Search box](docs/components.md#search-box) · [Select](docs/components.md#select) · [Slider](docs/components.md#slider) · [Switch](docs/components.md#switch) · [Tag input](docs/components.md#tag-input) · [Text input](docs/components.md#text-input) · [Text area](docs/components.md#textarea) |
| Actions & buttons | [Button](docs/components.md#button) · [Content switcher](docs/components.md#content-switcher) · [Floating button](docs/components.md#floating-button) · [Link](docs/components.md#link) · [Toggle](docs/components.md#toggle) |
| Navigation | [Accordion](docs/components.md#accordion) · [Breadcrumb](docs/components.md#breadcrumb) · [Carousel](docs/components.md#carousel) · [Collapsible](docs/components.md#collapsible) · [Pagination](docs/components.md#pagination) · [Progress indicator](docs/components.md#progress-indicator) · [Scroll area](docs/components.md#scroll-area) · [Tabs](docs/components.md#tabs) |
| Overlays | [Command](docs/components.md#command) · [Drawer](docs/components.md#drawer) · [Dropdown menu](docs/components.md#dropdown-menu) · [Filtration](docs/components.md#filtration) · [Menubar](docs/components.md#menubar) · [Modal](docs/components.md#modal) · [Popover](docs/components.md#popover) · [Slideout menu](docs/components.md#slideout-menu) |
| Feedback | [Empty state](docs/components.md#empty-state) · [Inline alert](docs/components.md#inline-alert) · [Notification](docs/components.md#notification) · [Notification toast](docs/components.md#notification-toast) · [Progress](docs/components.md#progress) · [Skeleton](docs/components.md#skeleton) · [Spinner](docs/components.md#spinner) · [Tooltip](docs/components.md#tooltip) |
| Data display | [Aspect ratio](docs/components.md#aspect-ratio) · [Avatar](docs/components.md#avatar) · [Card](docs/components.md#card) · [Code snippet](docs/components.md#code-snippet) · [Description list](docs/components.md#description-list) · [Digital stamp](docs/components.md#digital-stamp) · [Divider](docs/components.md#divider) · [List](docs/components.md#list) · [Metric](docs/components.md#metric) · [Quote](docs/components.md#quote) · [Saudi riyal](docs/components.md#saudi-riyal) · [Status tag](docs/components.md#status-tag) · [Structured list](docs/components.md#structured-list) · [Table](docs/components.md#table) · [Tag](docs/components.md#tag) · [Timeline](docs/components.md#timeline) |
| Data visualization | [Charts](docs/components.md#charts) |
| App shell | [Footer](docs/components.md#footer) · [Header](docs/components.md#header) · [Logo placeholder](docs/components.md#logo-placeholder) · [Secondary navigation](docs/components.md#second-nav-header) · [Sidebar](docs/components.md#sidebar) |
| Provider & utilities | [DGA provider](docs/components.md#dga-provider) |

</details>

<a id="add-a-field"></a>

### Build a Filament form

For components only, use this registration in your panel provider.

```php
use FilamentDga\FilamentDgaPlugin;

$panel->plugin(FilamentDgaPlugin::make());
```

In a Filament resource, add the imports at the top of the file and the `form()` method inside the resource class.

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

The date picker displays a Hijri date and submits a Gregorian `Y-m-d` value. Use `->calendar('gregorian')` to change the display.

[Build a reactive form](docs/examples.md#reactive-preview)

### Blade and Livewire

Outside Filament, add `@dgaStyles` to the layout’s `<head>` and `@dgaScripts` before `@livewireScripts`. Livewire supplies Alpine.

To preview a name as the user leaves the field, declare `public string $name = '';` on the Livewire component and use this view.

```blade
<x-dga::dga-provider locale="en" dir="ltr">
    <x-dga::text-input
        label="Applicant name"
        wire:model.blur="name"
    />

    <x-dga::tag>{{ $name ?: 'No name yet' }}</x-dga::tag>
</x-dga::dga-provider>
```

Press Tab to update the name. The tag renders inside its parent without a separate request. For a regular HTML form, replace `wire:model.blur` with `name="name"` and validate the submission on the server.

[Set up a Blade layout](docs/installation.md#blade) · [Livewire examples](docs/examples.md#livewire)

## Features

| Task | Guide |
| --- | --- |
| Collect one-time codes, upload files and validate tags | [Form fields](docs/components.md#index) · [Tag validation](docs/notifications-and-tags.md#validate-tags-in-filament) |
| Display Hijri or Gregorian dates and format amounts with Arabic or Latin digits | [Date ranges](docs/components.md#date-range-picker) · [Saudi riyals](docs/components.md#saudi-riyal) |
| Rank search results and set a range with a keyboard or touch | [Commands and sliders](docs/commands-and-sliders.md) |
| Confirm actions, show progress and queue notifications | [Actions](docs/examples.md#confirm-an-action) · [Notifications](docs/notifications-and-tags.md) |
| Navigate menus, drawers and dialogs with focus returning to the trigger | [Menus and overlays](docs/overlays.md) |
| Combine status columns, metrics, timelines and charts | [Tables](docs/components.md#table) · [Charts](docs/components.md#charts) |

## Language and appearance

The package follows Laravel’s locale and Filament’s color mode. Match the page to its language with `lang="en" dir="ltr"` or `lang="ar" dir="rtl"`. Use `->brand()` for panel colors or a DGA provider to change the direction, palette or mode of one section.

![License application with the same fields in English dark mode on the left and Arabic light mode on the right](docs/preview.png)

[Panel colors](docs/architecture.md#panel-scope-and-themes) · [DGA provider](docs/components.md#dga-provider) · [Typography and design tokens](docs/design-token-mapping.md)

## Accessibility and verification

We test keyboard navigation, focus, accessible names, contrast and narrow layouts in both languages. VoiceOver speech in Safari still needs manual verification. Check your own content, color choices and screen reader announcements before launch. This package does not confer DGA approval or WCAG certification.

[Accessibility checks](docs/accessibility.md) · [Safari checklist](docs/safari.md) · [Visual comparisons](docs/migration-progress.md#visual-comparison)

## Updates and support

| I want to… | Where to go |
| --- | --- |
| Find examples or fix a setup problem | [Documentation](docs/README.md) · [Troubleshooting](docs/README.md#troubleshooting) |
| Run the demos locally or contribute changes | [Offline demos](CONTRIBUTING.md#offline-demo) · [Contributing](CONTRIBUTING.md) |
| Report a security issue privately | [Security policy](SECURITY.md) |
| Check usage and redistribution terms | [MIT license](LICENSE) · [Third-party notices](docs/installation.md#licenses) |
