# Native Filament panel theme

[Documentation](README.md) · [Installation](installation.md) · [Online preview](https://jodeveloper.github.io/filament-dga-components/panel-theme.html) · [العربية](panel-theme.ar.md)

Apply a DGA-inspired theme to your existing Filament panel with one plugin call. Keep your forms, actions, tables, navigation and widgets. You can use the theme without adding any `Dga*` components.

> **Unofficial community feature.** This package is independent of Saudi Arabia’s Digital Government Authority and is not issued, maintained, endorsed or certified by it.

## Enable the theme

[Install the package](installation.md#install-with-composer) or [upgrade](installation.md#updates) to v0.1.7 or later. Publish the assets before enabling the theme.

In your existing panel provider, import the plugin and register it on `$panel` before returning the panel. If you already register this plugin, change its mode in that call.

```php
use FilamentDga\FilamentDgaPlugin;

$panel->plugin(FilamentDgaPlugin::make()->panelTheme());
```

A panel using this mode loads only `filament-dga-panel.css` and its local IBM Plex fonts from the package. Filament still loads its own CSS and JavaScript.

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

## How we test the theme

Browser tests exercise native Filament controls in English and Arabic, in light and dark modes, at widths of 320 and 1360 pixels. They check keyboard interaction, contrast, visible focus and narrow layouts.

A separate audit checks CSS selectors against the installed Filament version, verifies color tokens and checks that styles stay inside the selected panel. Filament keeps control of responsive grids, column placement, dragging and loading behavior.

**Official DGA references**

[DGA digital accessibility policy](https://dga.gov.sa/en/digital-accessibility-policy) · [digital channels accessibility guide](https://dga.gov.sa/sites/default/files/2024-05/Guideline%20For%20Web%20Accessibility%20of%20Digital%20Channels%20Content%20to%20Serve%20People%20with%20Disabilities%20and%20the%20Elderly-V2.0_0.pdf#page=6) · [DGA Platforms Code guide, version 1.0](https://dga.gov.sa/sites/default/files/2024-11/دليل%20كود%20المنصات%20نظام%20التصميم%20الموحد%20للمملكة%20العربية%20السعودية-V1.0%20.pdf#page=7)

## Online preview

[Open in English](https://jodeveloper.github.io/filament-dga-components/panel-theme.html) · [افتح المعاينة بالعربية](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar)

1. Switch **DGA theme** off and on to compare the same panel with default Filament. Choose **Light**, **Dark** or **System** and switch languages from the top bar.
2. Select **New request**, save the sample, then search for `2049`. Try filtering by status, sorting by request number and moving between pages.
3. Open **Theme setup** to copy the plugin configuration.

The preview uses Filament’s Blade controls and the package’s panel stylesheet. All interactions run in the browser. Reloading clears your sample requests. Use the workbench for Livewire requests and server validation.

## Local workbench preview

To try Livewire interactions and server validation, install the development dependencies and run these commands from the repository root.

```sh
php workbench/artisan filament:assets
php workbench/artisan serve --host=127.0.0.1 --port=8731 --no-reload --tries=1
```

Open the [service request form](http://127.0.0.1:8731/theme/showcase?lang=en). Append `?lang=en` or `?lang=ar` to any route to choose a language.

| Route | What to try |
| --- | --- |
| `/theme/showcase` | Submit a request, search for it and review notifications |
| `/theme/fields` | Inputs, choices, calendar, uploads, editors and repeaters |
| `/theme/layouts` | Sections, tabs, wizards and infolists |
| `/theme/records` | Editable columns, filters, record actions and charts |
| `/theme/login` | Login form and password visibility |

Leave the server running and run the checks in a second terminal. Set `DGA_URL` if you use another server address.

```sh
npm run panel:audit
npm run panel:test
```

## Updates and limitations

Run `php artisan filament:assets` after updating the package or switching branches. Keep the published CSS and local font files in your deployment artifact.

```sh
php artisan filament:assets
```

The theme preserves your custom status palettes. Test their contrast alongside your own labels, keyboard navigation and screen-reader announcements. The workbench uses Phiki to render `CodeEntry`. Enabling the theme alone requires no Phiki installation.
