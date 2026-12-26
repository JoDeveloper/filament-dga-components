# Filament DGA Components

**Unofficial community project.** This package is not issued, maintained, endorsed or certified by Saudi Arabia’s Digital Government Authority (DGA).

[English guide](docs/components.en.md) · [الدليل العربي](docs/components.ar.md) · [All 70 components in both languages](docs/components.md) · [Safari and VoiceOver checks](docs/safari.md)

[العربية](README.ar.md) · [70 component examples](docs/examples.md) · [PHP reference](docs/php-api.md) · [Coverage by component](docs/component-migration-matrix.md)

An Arabic-first package for Laravel service portals. Each catalog family has a Filament PHP factory and a standalone Blade tag. Forms and actions run in the host Livewire component. The browser uses local CSS, fonts and Alpine extensions. The React reference stays in the development test project.

**Private release 0.1.1.** The [verification report](docs/migration-progress.md) covers tested versions, visual differences and remaining checks. Review the [DGA accessibility matrix](docs/accessibility.md) before deployment. No official approval or complete WCAG conformance is claimed.

## Install in an existing Filament application

| Dependency | Supported | Verified here |
|---|---|---|
| PHP | 8.4 and later within 8.x | 8.4.29 |
| Laravel | 12 or 13 | 12.78.0 and 13.49.0 |
| Filament | 5.12.7 and later within 5.x | 5.12.7 |
| Livewire | 4.4.9 and later within 4.x | 4.4.13 |

Install from the [private GitHub repository](https://github.com/JoDeveloper/filament-dga-components) in the **consumer application's root**. Your workstation and deployment environment need [Composer authentication](https://getcomposer.org/doc/articles/authentication-for-private-packages.md#github-oauth) with read access to this repository. Keep credentials outside `composer.json` and version control.

```sh
composer config repositories.filament-dga vcs https://github.com/JoDeveloper/filament-dga-components.git
composer require 'filament-dga/filament-dga-components:0.1.1'
php artisan filament:assets
```

This pins the private Git tag `v0.1.1`. Commit the application's `composer.lock` so deployment uses the reviewed revision. For local development, use the [path repository setup](CONTRIBUTING.md#test-a-local-checkout).

Laravel discovers the provider automatically. In the existing panel provider, import `FilamentDga\FilamentDgaPlugin` and add one plugin call to the panel configuration.

```php
$panel->plugin(FilamentDgaPlugin::make());
```

The default loads components only. Use `FilamentDgaPlugin::make()->theme()->darkMode()` for native control styles or `FilamentDgaPlugin::make()->full()` to include shell styling. Omit `darkMode()` to retain the panel's preference. Unregistered panels keep their own theme.

## Add a service field

```php
use Filament\Schemas\Schema;
use FilamentDga\Components\DgaSelect;
use FilamentDga\Components\DgaTextInput;

public function form(Schema $schema): Schema
{
    return $schema->components([
        DgaTextInput::make('name')->label('الاسم الكامل')
            ->required()->maxLength(255)->live(onBlur: true),
        DgaSelect::make('city')->label('المدينة')
            ->options(['riyadh' => 'الرياض', 'jeddah' => 'جدة'])
            ->searchable()->required(),
    ]);
}
```

## Blade and Livewire

Outside a registered panel add `@dgaStyles` in the document head and `@dgaScripts` before `@livewireScripts` once. Livewire provides Alpine. In a Livewire class declare `public string $name = '';` and use this view.

```blade
<x-dga::dga-provider locale="ar" dir="rtl">
    <x-dga::text-input label="اسم المستفيد" wire:model.live.blur="name" required />
    <x-dga::tag variant="success-subtle">{{ $name }}</x-dga::tag>
</x-dga::dga-provider>
```

For a regular HTML form replace the binding with `name="name"`. Set the host locale and document language to match the content. A provider can scope language and direction locally. Use `locale="en" dir="ltr"` for English and `mode="dark"` for a dark subtree. The plugin follows Filament's dark class. Verify mixed-direction values and nested theme overrides in your layout.

## Configure, migrate and upgrade

- Publish optional defaults with `php artisan vendor:publish --tag=filament-dga-config`. The [token map](docs/design-token-mapping.md) covers custom palettes, local fonts, Tailwind 4 and dark modes. Retest contrast after overriding colors.
- Start with the [source inventory](docs/component-inventory.md), then use the [PHP and Blade examples](docs/examples.md). Pass compound children as named content, arrays or nested schemas. Use native field methods for relationships, validation and policy checks. Bind interactive Blade views with `wire:model`, `wire:click` or the events documented in the view. Never pass a React callback as a PHP property.
- See the working examples for [command scoring and range sliders](docs/commands-and-sliders.md), [modal and nonmodal menus and dialogs](docs/overlays.md), and [notification stores and tag validation](docs/notifications-and-tags.md). The [property table](docs/migration-progress.md#property-verification) links each behavior to its tests.
- For large collections use native query-backed Filament tables with the [DGA column and filter](docs/php-api.md). The display table renders rows supplied by your code. Keep query work out of display closures.
- Review [changes](CHANGELOG.md) and the [upstream comparison procedure](CONTRIBUTING.md) before updating. Run `php artisan filament:assets` after each update. Refresh cached config and views as part of deployment.
- Missing styles or fonts usually indicate stale published files or an incorrect asset URL. For inert controls verify script order, CSP and a single Alpine installation. If a select loses its value check option keys, binding path and server validation. The [architecture guide](docs/architecture.md) describes state, escaping, security and panel hooks.

## Explore locally

Follow [development setup](CONTRIBUTING.md) to start the [component gallery](http://127.0.0.1:8731/dga/gallery) and [15 Arabic service scenarios](http://127.0.0.1:8731/dga/services). Open **Visual comparison with Dev-DGA** below a sample for its recorded scores and image pair. Run `npm run catalog` against the workbench to generate all [bilingual pairs](docs/migration-progress.md#paired-screenshots). The development routes have no production registration. Keep the workbench on loopback and use sample data.

[MIT license](LICENSE). Retain the [Dev-DGA code](licenses/dev-dga-packages.txt), [hub](licenses/dev-dga-hub.txt), [IBM Plex Sans Arabic](licenses/ibm-plex-sans-arabic.txt) and [IBM Plex Mono](licenses/ibm-plex-mono.txt) notices. Government marks and registration numbers require the issuing entity's authorization.
