# DGA Components

Apply a Saudi DGA-inspired theme to an existing Filament 5 panel. Keep your resource schemas, Filament imports and validation rules. The package includes 70 optional components, Arabic and English translations, right-to-left layouts and dark mode.

[Try the demo](https://jodeveloper.github.io/filament-dga-components/#installation) · [Preview a panel](https://jodeveloper.github.io/filament-dga-components/panel-theme.html) · [الدليل بالعربية](https://jodeveloper.github.io/filament-dga-components/#ar/installation)

## Installation

Start with PHP 8.3+, Laravel 12 or 13, Filament 5.12.7+ and Livewire 4.4.9+.

```sh
composer require filament-dga/filament-dga-components
php artisan filament-dga:install --no-interaction
```

The installer publishes the styles, scripts and fonts. You can skip npm.

## Enable the theme

Import the plugin in your panel provider, usually `app/Providers/Filament/AdminPanelProvider.php`.

```php
use FilamentDga\FilamentDgaPlugin;
```

In `panel()`, add the following line before `return $panel`. Update the existing registration if you already have one.

```php
$panel->plugin(FilamentDgaPlugin::make()->full());
```

Refresh a resource. The sidebar, forms, tables and actions now use the DGA theme. Other panels keep their own settings.

## Form fields and table filters

Use your existing Filament fields with `->full()`.

```php
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;

// In your schema
Select::make('status')->options(['draft' => 'Draft', 'live' => 'Live']),
Toggle::make('send_notifications'),
FileUpload::make('attachment'),
```

Selects, choice filters and editable select columns open DGA dropdowns. For a single browser dropdown, use `->native(true)` on that select. Standard uploads show a localized drop zone. Filament still handles search, validation and file storage.

[Try the form controls](https://jodeveloper.github.io/filament-dga-components/#examples)

## Date and time pickers

Keep the standard Filament classes in your form schema.

```php
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TimePicker;

// In your schema
DateTimePicker::make('published_at'),
DatePicker::make('date_of_birth'),
TimePicker::make('alarm_at'),
```

Open a date field to switch between Gregorian and Hijri calendars. The date and time field adds a clock, and the time field shows only the clock. Filament keeps its usual state formats and validation.

[Try the three pickers](https://jodeveloper.github.io/filament-dga-components/#examples)

## Choose a mode

- `->full()` applies the complete theme, enables DGA dropdowns, file uploads and date and time pickers, and loads all optional components.
- `->panelTheme()` applies the panel theme and keeps Filament’s own controls.
- `->theme()` adds basic field styling and loads the optional components.
- `->componentsOnly()` loads the optional components and leaves your panel theme unchanged. This is the default.

[Browse all 70 components](https://jodeveloper.github.io/filament-dga-components/#button) · [Read the documentation](https://github.com/JoDeveloper/filament-dga-components/blob/main/docs/README.md)

## Updates

Using Laravel 12 with PHP 8.6? [v0.1.15](https://github.com/JoDeveloper/filament-dga-components/releases/tag/v0.1.15) fixes repeated `spl_object_hash()` deprecation notices from the container. It includes the session startup fix from v0.1.14. Keep your current session driver. [Check PHP compatibility](https://github.com/JoDeveloper/filament-dga-components/blob/main/docs/installation.md#requirements).

```sh
composer update filament-dga/filament-dga-components
```

If you’re upgrading from a version earlier than v0.1.13, republish the panel assets.

```sh
php artisan filament:assets
```

This independent community package has no affiliation with Saudi Arabia’s Digital Government Authority.
