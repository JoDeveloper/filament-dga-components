# Filament DGA Components

[Documentation](docs/README.md) · [70 components](docs/components.en.md) · [Examples](docs/examples.md) · [العربية](README.ar.md)

Build Arabic and English service forms with Filament 5, Laravel Blade and Livewire. Each component has a PHP factory and a Blade tag. The package includes local fonts, right-to-left layouts and light and dark themes.

> **Unofficial community project.** Saudi Arabia’s Digital Government Authority (DGA) does not issue, maintain, endorse or certify this package.

![A license application in English dark mode and Arabic light mode, with a name field, city selector, notification switch and submit button](docs/preview.png)

## Install in an existing Filament application

Run these commands in your application directory. The first command tells Composer where to find the GitHub repository. For a private checkout, configure [Composer read access](https://getcomposer.org/doc/articles/authentication-for-private-packages.md#github-oauth) outside version control.

```sh
composer config repositories.filament-dga vcs \
  https://github.com/JoDeveloper/filament-dga-components.git

composer require 'filament-dga/filament-dga-components:^0.1.3'
php artisan filament:assets
```

Laravel discovers the service provider. The package ships compiled assets, so your application needs no npm build.

| Dependency | Supported | Tested |
| --- | --- | --- |
| PHP | 8.3+ in 8.x | 8.3.38 and 8.4.29 |
| Laravel | 12 or 13 | 12.78.0 and 13.49.0 |
| Filament | 5.12.7+ in 5.x | 5.12.7 |
| Livewire | 4.4.9+ in 4.x | 4.4.13 |

Deploying on PHP 8.3? Resolve your app’s `composer.lock` on PHP 8.3 or set `config.platform.php` to your deployment version. Run `composer check-platform-reqs` on the target host.

## Register the panel plugin

Import `FilamentDga\FilamentDgaPlugin` in your panel provider. Add the plugin to the panel’s existing configuration.

```php
$panel->plugin(FilamentDgaPlugin::make());
```

The default styles DGA components only. Use `->theme()` on the plugin for Filament controls or `->full()` for controls and navigation. Other panels keep their existing styles.

## Build your first form

Add these imports to a Filament resource and use the fields in its `form()` method.

```php
use Filament\Schemas\Schema;
use FilamentDga\Components\DgaSelect;
use FilamentDga\Components\DgaTextInput;

public static function form(Schema $schema): Schema
{
    return $schema->components([
        DgaTextInput::make('name')
            ->label('Applicant name')
            ->required()
            ->maxLength(255),

        DgaSelect::make('city')
            ->label('City')
            ->options(['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah'])
            ->searchable()
            ->required(),
    ]);
}
```

### Use Blade or Livewire

Outside a panel, include the [layout directives](docs/architecture.md#standalone-layout) once. Declare `public string $name = '';` on your Livewire component. The tag updates when the field loses focus.

```blade
<x-dga::dga-provider locale="ar" dir="rtl">
    <x-dga::text-input label="اسم المستفيد" wire:model.blur="name" />
    <x-dga::tag>{{ $name }}</x-dga::tag>
</x-dga::dga-provider>
```

For an ordinary HTML form, replace the binding with `name="name"`. Set the Laravel locale and document language to match the page. Use `locale="en" dir="ltr"` for English or `mode="dark"` for a dark region.

## Find what you need

- **Browse the catalog** in [English](docs/components.en.md), [Arabic](docs/components.ar.md) or [both languages](docs/components.md).
- **Connect state and actions** with [Livewire examples](docs/examples.md) and the [PHP API](docs/php-api.md).
- **Style a panel** with [design tokens, fonts and brand colors](docs/design-token-mapping.md).
- **Evaluate a deployment** with the [accessibility review](docs/accessibility.md), [Safari checks](docs/safari.md) and [verified differences](docs/migration-progress.md).
- **Run the local gallery** or try 15 Arabic service scenarios in the [contributor guide](CONTRIBUTING.md).

## Updates and support

Commit your application’s `composer.lock`. After updating the package, run `php artisan filament:assets` and refresh cached views and configuration.

[Changelog](CHANGELOG.md) · [Troubleshooting](docs/README.md#troubleshooting) · [Report a bug](https://github.com/JoDeveloper/filament-dga-components/issues) · [Report a security concern](SECURITY.md)

## License and attribution

Distributed under the [MIT license](LICENSE). Retain the [Dev-DGA packages](licenses/dev-dga-packages.txt), [documentation hub](licenses/dev-dga-hub.txt), [IBM Plex Sans Arabic](licenses/ibm-plex-sans-arabic.txt) and [IBM Plex Mono](licenses/ibm-plex-mono.txt) notices. Use government marks and registration details only with the issuing entity’s authorization.
