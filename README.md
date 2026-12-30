# Filament DGA Components

**English** · [العربية](README.ar.md)

Give your existing Filament 5 panel the Saudi DGA look with `->full()`. Keep your Filament imports, resource schemas and validation. The theme supports English, Arabic, RTL layouts and light and dark modes.

<a id="online-demo"></a>

[Installation guide](https://jodeveloper.github.io/filament-dga-components/#installation) · [Preview the panel](https://jodeveloper.github.io/filament-dga-components/panel-theme.html) · [Try the components](https://jodeveloper.github.io/filament-dga-components/#button) · [Documentation](docs/README.md)

[![Latest stable version on Packagist](https://img.shields.io/packagist/v/filament-dga/filament-dga-components)](https://packagist.org/packages/filament-dga/filament-dga-components)
[![Total downloads on Packagist](https://img.shields.io/packagist/dt/filament-dga/filament-dga-components)](https://packagist.org/packages/filament-dga/filament-dga-components/stats)
[![MIT license](https://img.shields.io/packagist/l/filament-dga/filament-dga-components)](https://github.com/JoDeveloper/filament-dga-components/blob/main/LICENSE)
[![GitHub Actions package checks on main](https://github.com/JoDeveloper/filament-dga-components/actions/workflows/tests.yml/badge.svg?branch=main)](https://github.com/JoDeveloper/filament-dga-components/actions/workflows/tests.yml)

## Quick start

Start with an existing panel on PHP 8.3+, Laravel 12 or 13, Filament 5.12.7+ and Livewire 4.4.9+. [Check compatibility](docs/installation.md#requirements)

<a id="install-in-an-existing-filament-application"></a>

### 1. Install the package

Run these commands in your Laravel project.

```sh
composer require filament-dga/filament-dga-components
php artisan filament-dga:install --no-interaction
```

The installer publishes the styles, scripts and fonts. You can skip npm.

<a id="dga-panel-theme"></a>
<a id="enable-the-theme"></a>
<a id="register-the-panel-plugin"></a>

### 2. Register the plugin once

Open your panel provider in `app/Providers/Filament/`, usually `AdminPanelProvider.php`. Add this import at the top.

```php
use FilamentDga\FilamentDgaPlugin;
```

Inside `panel()`, add this line **before** `return $panel`. If you already registered the plugin, update that call.

```php
$panel->plugin(FilamentDgaPlugin::make()->full());
```

### 3. Open an existing resource

Refresh the panel. Check the sidebar, table headers, form fields and Save button. They should all use the DGA theme. Other panels keep their own styles.

Keep your existing Filament classes. For example, this form already uses the DGA theme.

```php
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;

// In your existing form schema
TextInput::make('name')->required(),
Select::make('status')->options(['draft' => 'Draft', 'live' => 'Live']),
Toggle::make('published'),
FileUpload::make('attachment'),
```

`Select` opens a DGA dropdown. `FileUpload` shows a drop zone and a Browse files button. Table filters and editable columns use the same dropdown. [See the dropdown and upload examples](https://jodeveloper.github.io/filament-dga-components/#examples), or [keep a browser select](docs/panel-theme.md#existing-form-controls).

Checkboxes, switches, sliders and one-time codes also get DGA styling. Filament keeps your search settings, validation and saved values. Avatars and custom upload layouts keep their configured appearance.

Keep your existing `DatePicker`, `DateTimePicker` and `TimePicker` fields too. In `->full()`, dates open a DGA calendar with **Gregorian and Hijri** tabs. Date and time fields include a clock. Time-only fields show just the clock. Filament still handles validation and saved values.

[Try the three pickers](https://jodeveloper.github.io/filament-dga-components/#examples)

[![English service requests panel with DGA styling, filters and a searchable table](docs/panel-theme-en.png)](https://jodeveloper.github.io/filament-dga-components/panel-theme.html)

### Choose a plugin mode

Use **one** mode per panel. Choose `->full()` for the complete setup. Calling `make()` alone selects `->componentsOnly()`.

| Mode | Native Filament controls | Navigation and layout | Optional DGA components |
| --- | --- | --- | --- |
| **`->full()`** | DGA theme, dropdowns, file uploads and date and time pickers | Full theme | Yes |
| `->panelTheme()` | Full theme | Full theme | No |
| `->theme()` | Basic styling | Unchanged | Yes |
| `->componentsOnly()` | Unchanged | Unchanged | Yes |

<a id="individual-components"></a>

## When to use a DGA component

Use a `Dga*` class for extra features. For example, [`DgaDatePicker`](docs/components.md#date-picker) can display a Hijri calendar while storing the date as `Y-m-d`.

```php
use FilamentDga\Components\DgaDatePicker;

// In your form schema
DgaDatePicker::make('start_date')->calendar('hijri'),
```

[All 70 components](docs/components.md) · [Panel theme and colors](docs/panel-theme.md) · [Blade setup](docs/installation.md#blade) · [Livewire examples](docs/examples.md#livewire)

## Updates and support

Using Laravel 12 with PHP 8.6? [Upgrade to v0.1.15 or later](docs/installation.md#updates) to fix session startup errors and repeated `spl_object_hash()` notices from the container. Keep your current session driver.

If you’re upgrading from before v0.1.13, run `php artisan filament:assets` to publish the latest full-mode controls. If the panel still looks unchanged, check the [troubleshooting guide](docs/README.md#troubleshooting).

[Upgrade instructions](docs/installation.md#updates) · [Changelog](CHANGELOG.md) · [Accessibility](docs/accessibility.md) · [Contributing](CONTRIBUTING.md) · [Security](SECURITY.md) · [MIT license](LICENSE)

This is an independent community package. It has no affiliation with Saudi Arabia’s Digital Government Authority and does not confer DGA approval or WCAG certification.

<a id="official-sources"></a>

<details>
<summary>Official DGA references</summary>

| Topic | DGA reference |
| --- | --- |
| Design principles for government services | [Platforms Code guide, pages 7 and 10](https://dga.gov.sa/sites/default/files/2024-11/دليل%20كود%20المنصات%20نظام%20التصميم%20الموحد%20للمملكة%20العربية%20السعودية-V1.0%20.pdf#page=7) |
| WCAG 2.2 AA requirements and examples | [Accessibility policy](https://dga.gov.sa/en/digital-accessibility-policy) · [Implementation guide](https://dga.gov.sa/sites/default/files/2024-05/Guideline%20For%20Web%20Accessibility%20of%20Digital%20Channels%20Content%20to%20Serve%20People%20with%20Disabilities%20and%20the%20Elderly-V2.0_0.pdf#page=6) |
| Official websites and authorization to display a stamp | [Digital Government Authority](https://dga.gov.sa/en) · [Request a digital stamp](https://dga.gov.sa/en/listing-services/issue-digital-stamp) |

</details>
