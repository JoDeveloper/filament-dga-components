# Native Filament panel theme

[Documentation](README.md) · [Installation](installation.md) · [Online preview](https://jodeveloper.github.io/filament-dga-components/panel-theme.html) · [العربية](panel-theme.ar.md)

Apply a DGA-inspired theme to your existing Filament panel with one plugin call. Keep your forms, actions, tables, navigation and widgets. You can use the theme without adding any `Dga*` components.

> **Unofficial community feature.** This package is independent of Saudi Arabia’s Digital Government Authority and is not issued, maintained, endorsed or certified by it.

## Status

**Unreleased.** The theme is available on `main` for review and is separate from v0.1.6 on Packagist.

## Enable the theme

In your existing panel provider, import the plugin and register it on `$panel` before returning the panel. If you already register this plugin, change its mode in that call.

```php
use FilamentDga\FilamentDgaPlugin;

$panel->plugin(FilamentDgaPlugin::make()->panelTheme());
```

Run the installer once after adding the plugin.

```sh
php artisan filament-dga:install
```

The installer publishes the package assets. A panel using this mode loads only `filament-dga-panel.css` and its local IBM Plex fonts from the package. Filament still loads its own CSS and JavaScript.

## Theme options

| Configuration | Use it when | Assets and scope |
| --- | --- | --- |
| `FilamentDgaPlugin::make()->componentsOnly()` (default) | You use individual DGA components | DGA component CSS, JavaScript and fonts |
| `FilamentDgaPlugin::make()->panelTheme()` | You want the whole panel styled while keeping native Filament controls | Panel theme CSS and fonts only |
| `FilamentDgaPlugin::make()->theme()` | You use DGA components and want native controls styled too | Component CSS, JavaScript, panel styling and fonts |
| `FilamentDgaPlugin::make()->full()` | You want component styling plus navigation and the panel shell | Full component and shell integration |

The theme is scoped to the panel that registers it. A different Filament panel in the same application keeps its own styles.

## Language, direction and dark mode

Use Filament’s normal locale and dark-mode configuration. The theme follows the panel’s `lang`, `dir` and color mode. Set Arabic at the application or panel level and keep the document direction consistent.

```php
return $panel
    ->plugin(FilamentDgaPlugin::make()
        ->panelTheme()
        ->darkMode()
        ->brand([
            600 => '#0B7A53',
            700 => '#096344',
            800 => '#074C35',
        ]));
```

`brand()` accepts hexadecimal values keyed by DGA brand steps. The theme uses logical spacing and alignment, so native Filament layouts continue to work in both LTR and RTL interfaces. Dark mode follows Filament’s preference or the explicit `darkMode()` setting.

## Native controls remain native

The theme styles the panel shell, sidebar, topbar, page headings, breadcrumbs, forms, validation messages, actions, menus, modals, tables, filters, pagination, infolists, statistics and chart widgets. Filament still owns their keyboard behavior, Livewire requests, validation and state.

```php
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;

Section::make('Application')
    ->schema([
        TextInput::make('applicant')->required(),
        Select::make('service')->options([
            'licence' => 'Issue a licence',
            'address' => 'Update an address',
        ]),
        DatePicker::make('submitted_at'),
    ]);
```

No DGA component is required in this schema. Existing Filament resources can adopt the panel theme by registering the plugin at the panel level.

## Online preview

[Open in English](https://jodeveloper.github.io/filament-dga-components/panel-theme.html) · [افتح المعاينة بالعربية](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar)

1. Switch **DGA theme** off and on to compare the same panel with default Filament. Choose **Light**, **Dark** or **System** and switch languages from the top bar.
2. Select **New request**, save the sample, then search for `2049`. Try filtering by status, sorting by request number and moving between pages.
3. Open **Theme setup** to copy the plugin configuration.

The preview uses Filament’s Blade controls and the package’s panel stylesheet. All interactions run in the browser. Reloading clears your sample requests. Use the workbench for Livewire requests and server validation.

## Local workbench preview

The repository workbench includes a native-control showcase at `/theme/showcase`. Start the workbench and open either language.

```sh
php workbench/artisan filament:assets
php workbench/artisan serve --host=127.0.0.1 --port=8731 --no-reload --tries=1
```

- English: `http://127.0.0.1:8731/theme/showcase?lang=en`
- Arabic RTL: `http://127.0.0.1:8731/theme/showcase?lang=ar`

Use the palette icon in the top bar to select light, dark or system mode. Switch languages using the button beside the heading. Save a sample request, then search for `2049` in the table. Reloading clears your sample. The preview runs only in the repository workbench.

## Updates and limitations

Run `php artisan filament:assets` after updating the package or switching branches. Keep the published CSS and local font files in your deployment artifact.

```sh
php artisan filament:assets
```

The theme does not add routes, database tables or a replacement component framework. It does not make a project DGA-approved or WCAG-certified. Test your own resources, custom CSS, permissions, content and screen-reader announcements before launch.
