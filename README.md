# Filament DGA Components

70 components for Filament 5, Blade and Livewire, with English and Arabic translations, RTL layouts and dark mode.

[Documentation](docs/README.md) · [Browse components](docs/components.md) · [Examples](docs/examples.md) · [العربية](README.ar.md)

**Unofficial community package.** Independent of Saudi Arabia’s Digital Government Authority (DGA).

<a id="install-in-an-existing-filament-application"></a>

## Install

Start in a Laravel 12 or 13 application with PHP 8.3+, Filament 5.12.7+ and Livewire 4.4.9+.

```sh
composer config repositories.filament-dga vcs \
  https://github.com/JoDeveloper/filament-dga-components.git
composer require 'filament-dga/filament-dga-components:^0.1.3'
php artisan filament:assets
```

The package includes compiled CSS, JavaScript and fonts. If Composer cannot access the repository, check [GitHub authentication](docs/installation.md#github-access).

<a id="register-the-panel-plugin"></a>

## Register the plugin

Add the plugin to your existing panel provider.

```php
use FilamentDga\FilamentDgaPlugin;

$panel->plugin(FilamentDgaPlugin::make());
```

## Add a field

In a Filament resource, import `DgaTextInput` and add it to your form schema.

```php
use FilamentDga\Components\DgaTextInput;

DgaTextInput::make('name')
    ->label('Applicant name')
    ->required()
    ->maxLength(255);
```

[Build a complete form](docs/examples.md#form) · [Use standalone Blade](docs/installation.md#blade) · [Bind Livewire state](docs/examples.md#livewire)

<a id="updates-and-support"></a>

## Updates and support

Run `php artisan filament:assets` after each update. See the [upgrade guide](docs/installation.md#updates) for version constraints and cache refreshes.

[Changelog](CHANGELOG.md) · [Troubleshooting](docs/README.md#troubleshooting) · [Contributing](CONTRIBUTING.md) · [Security](SECURITY.md) · [MIT license](LICENSE)
