# Installation

[Documentation](README.md) / [Examples](examples.md) / [العربية](installation.ar.md)

Install the package once, then choose the setup for a [Filament panel](#filament-panel) or a [standalone Blade layout](#blade).

## Requirements

| Dependency | Composer constraint | Tested versions |
| --- | --- | --- |
| PHP | `^8.3` | 8.3.38, 8.4.29 |
| Laravel | `^12.0` or `^13.0` | 12.78.0, 13.49.0 |
| Filament | `^5.12.7` | 5.12.7 |
| Livewire | `^4.4.9` | 4.4.13 |

Deploying on PHP 8.3? Resolve your application’s lockfile on PHP 8.3 or set Composer’s `config.platform.php` to the deployment version. Run `composer check-platform-reqs` on the target host.

## Install with Composer

From your Laravel application directory, install [Filament DGA Components from Packagist](https://packagist.org/packages/filament-dga/filament-dga-components) and publish its assets.

```sh
composer require filament-dga/filament-dga-components
php artisan filament-dga:install
```

Laravel discovers the service provider automatically. The installer publishes the compiled CSS, JavaScript and local fonts. For versions before 0.1.4, use `php artisan filament:assets` instead.

After a successful interactive install, you can choose to open [the repository on GitHub](https://github.com/JoDeveloper/filament-dga-components). Press Enter to decline. If you choose Yes, you can click **Star** on GitHub yourself.

For automated deployments, run `php artisan filament-dga:install --no-interaction` to skip the question.

<a id="github-access"></a>

### Switching from GitHub to Packagist

If you added this package’s GitHub URL as `repositories.filament-dga` in your application’s `composer.json`, remove that entry and refresh the lock file. These commands keep your installed versions.

```sh
composer config --unset repositories.filament-dga
composer update --lock --no-install
```

## Filament panel

Add the import at the top of your panel provider. In `panel()`, call `plugin()` on the existing panel before returning it.

```php
use FilamentDga\FilamentDgaPlugin;

$panel->plugin(FilamentDgaPlugin::make());
```

The plugin loads assets for this panel. Choose how much of the panel to style.

| Plugin configuration | Applies to |
| --- | --- |
| `FilamentDgaPlugin::make()` | DGA components only |
| `FilamentDgaPlugin::make()->componentsOnly()` | DGA components only (explicit mode) |
| `FilamentDgaPlugin::make()->theme()` | DGA components and native controls |
| `FilamentDgaPlugin::make()->full()` | Controls, navigation and the panel shell |
| `FilamentDgaPlugin::make()->panelTheme()` | Native controls and the complete panel shell, with the dedicated panel theme asset |

The [native panel theme](panel-theme.md) is available from v0.1.7. Use v0.1.9 or later for the responsive, contrast, focus and RTL fixes in the actual panel theme. After installing or upgrading, run `php artisan filament:assets` to publish the new `filament-dga-panel.css` stylesheet, lightweight chart helper and local fonts.

Try the [two-field resource form](examples.md#form). The panel already includes the assets it needs.

## Blade

Outside a Filament panel, include the directives once in the page layout. Livewire supplies Alpine, so load the DGA scripts first.

```blade
<!doctype html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <title>Applications</title>
    @livewireStyles
    @dgaStyles
</head>
<body>
    <x-dga::dga-provider locale="en" dir="ltr">
        <x-dga::tag variant="success-subtle">Approved</x-dga::tag>
    </x-dga::dga-provider>

    @dgaScripts
    @livewireScripts
</body>
</html>
```

You should see a green **Approved** tag. Next, [submit a form](examples.md#blade) or [connect a Livewire property](examples.md#livewire).

## Language and direction

The package follows the host application’s locale. Set Laravel’s request locale and the document’s `lang` and `dir` together. Use `locale="en" dir="ltr"` for English or `locale="ar" dir="rtl"` for Arabic on the provider.

Panels follow Filament’s light or dark preference. Set `mode="dark"` or `mode="light"` on a provider to change one region.

<details>
<summary>Preview English in dark mode and Arabic in light mode</summary>

![A license application in English and Arabic with a name field, city selector, notification switch and submit button](preview.png)

</details>

To customize defaults or translations, publish the files you want to edit.

```sh
php artisan vendor:publish --tag=filament-dga-config
php artisan vendor:publish --tag=filament-dga-lang
```

## Updates

Review the [changelog](../CHANGELOG.md), then update and test in development. If you installed the theme preview or pinned an older version, run `composer require "filament-dga/filament-dga-components:^0.1.9"` in place of the update command below.

```sh
composer update filament-dga/filament-dga-components
php artisan filament:assets
```

Commit the application’s `composer.lock`. On deployment, run `composer install`, republish assets and rebuild any configuration or view caches your application uses. The panel theme is loaded by the plugin registered on that panel, so republishing assets alone does not enable it. See [troubleshooting](README.md#troubleshooting) if a page still uses old styles.

## Licenses

This unofficial community package is independent of Saudi Arabia’s Digital Government Authority. The package uses the [MIT license](../LICENSE). Retain the notices for the [Dev-DGA packages](../licenses/dev-dga-packages.txt), [documentation hub](../licenses/dev-dga-hub.txt), [IBM Plex Sans Arabic](../licenses/ibm-plex-sans-arabic.txt) and [IBM Plex Mono](../licenses/ibm-plex-mono.txt). Use government marks and registration details only with the issuing entity’s authorization.
