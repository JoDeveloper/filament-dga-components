# Native Filament panel theme

[Documentation](README.md) · [Installation](installation.md) · [Online preview](https://jodeveloper.github.io/filament-dga-components/panel-theme.html) · [العربية](panel-theme.ar.md)

Apply a DGA-inspired theme to your existing Filament panel with one plugin call. For the full integration, use `full()` to style the complete panel and load DGA components. Existing Filament fields and schemas keep their familiar names and validation rules.

Choose `panelTheme()` if you only need the native panel theme. It skips the DGA component assets.

> **Unofficial community feature.** This package is independent of Saudi Arabia’s Digital Government Authority and is not issued, maintained, endorsed or certified by it.

## Enable the theme

[Install the package](installation.md#install-with-composer) or [upgrade](installation.md#updates), then publish the assets.

In your existing panel provider, import the plugin and register it on `$panel` before returning the panel. If you already register this plugin, change its mode in that call.

```php
use FilamentDga\FilamentDgaPlugin;

$panel->plugin(FilamentDgaPlugin::make()->full());
```

`full()` loads the DGA component stylesheet and scripts with the complete native panel theme, local IBM Plex fonts and lightweight chart helper. Use your existing Filament classes in resources. For example, `TextInput`, `Select`, `DatePicker` and `Section` remain ordinary Filament components. Filament owns their state, validation and requests. Responsive, RTL, contrast, focus, table, form, action, widget, calendar and tab styles apply to native Filament markup in the registered panel.

## Theme options

| Configuration | Use it when | Assets and scope |
| --- | --- | --- |
| `FilamentDgaPlugin::make()->componentsOnly()` (default) | You use individual DGA components | DGA component CSS, JavaScript and fonts |
| `FilamentDgaPlugin::make()->theme()` | You use DGA components and want native controls styled too | Component CSS, JavaScript, panel styling and fonts |
| `FilamentDgaPlugin::make()->full()` | You want DGA components and the complete panel theme | Component CSS and JavaScript, panel theme CSS, lightweight chart helper and fonts |
| `FilamentDgaPlugin::make()->panelTheme()` | You want the complete panel theme with native Filament controls only | Panel theme CSS, lightweight chart helper and fonts |

The theme is scoped to the panel that registers it. A different Filament panel in the same application keeps its own styles. After every package upgrade, republish assets with `php artisan filament:assets`. All necessary styles ship with the package.

### Chart value helper

The panel helper renders localized text values beneath supported native chart canvases when chart data is available. It uses the panel locale for number formatting and does not change Filament’s chart state or requests. Disable it for a specific chart when your application provides its own value labels.

For charts with more than 24 data points, select **Show chart values** to open the list. The panel builds it on demand so large charts can load without creating a list item for every point.

```php
protected function getOptions(): array
{
    return [
        'plugins' => [
            'filament-dga-values' => false,
        ],
    ];
}
```

## Language, direction and dark mode

Use Filament’s normal locale and dark-mode configuration. The theme follows the panel’s `lang`, `dir` and color mode. Set Arabic at the application or panel level and keep the document direction consistent.

```php
return $panel
    ->plugin(FilamentDgaPlugin::make()
        ->full()
        ->darkMode()
        ->brand([
            600 => '#0B7A53',
            700 => '#096344',
            800 => '#074C35',
        ]));
```

`brand()` accepts hexadecimal values keyed by DGA brand steps. The theme uses logical spacing and alignment, so native Filament layouts continue to work in both LTR and RTL interfaces. Dark mode follows Filament’s preference or the explicit `darkMode()` setting.

## Use existing Filament components

The theme styles the panel shell, sidebar, topbar, page headings, breadcrumbs, forms, validation messages, actions, menus, modals, tables, filters, pagination, infolists, statistics and chart widgets. Filament still owns Livewire requests, validation and state.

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

<a id="existing-form-controls"></a>

### Existing form controls

With `->full()`, keep the imports and field names above. The same defaults apply inside repeaters, builders, wizards and actions.

- `Select`, `MorphToSelect`, editable `SelectColumn` fields, select filters and query builder choices open a DGA-styled Filament dropdown. Use `->native(true)` on a select to request a browser dropdown. Searchable and multiple selects keep Filament’s interactive controls and explicit `->optionsLimit()` settings.
- Non-searchable lists show every option by default. For large lists, use `->searchable()` and set `->optionsLimit()` if needed. Filament’s configured search and option behavior remains in effect.
- `FileUpload` uses a localized DGA drop zone with a Browse files button. Filament still handles files, validation and storage. Avatars, fixed-aspect panels, custom placeholders and custom views keep their configured presentation.
- Checkboxes and radio buttons use 24 × 24 px controls, switches use 48 × 24 px controls, sliders use an 8 px track and 16 px thumb, and one-time-code inputs use 44 × 44 px cells. Filament keeps keyboard controls, validation, state and form bindings. Other custom views and explicitly configured options remain in effect.

To preview these defaults, open [the full-mode workbench](http://127.0.0.1:8731/full/components?lang=en) after [starting the server](#local-workbench-preview).

### Date and time pickers in `full()`

In `full()`, open `DatePicker` or `DateTimePicker` to switch between Gregorian and Hijri calendars. Use `DateTimePicker` or `TimePicker` to edit hours, minutes and optional seconds. Filament keeps its usual state formats, validation and Livewire bindings.

`->native(true)` keeps the default DGA controls. Use `->native(false)` to keep Filament's JavaScript picker. Fields with browser suggestions via `->datalist([...])` and fields with custom views keep their own renderers. `DgaDatePicker` remains available for its own options.

```php
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TimePicker;

// In your existing form schema
DateTimePicker::make('published_at'),
DatePicker::make('date_of_birth'),
TimePicker::make('alarm_at'),
DatePicker::make('reviewed_at')->native(false), // Filament JavaScript picker
```

After upgrading to v0.1.13, run `php artisan filament:assets` to publish the updated assets. [Try the dropdown and upload examples](https://jodeveloper.github.io/filament-dga-components/#examples). Date and time picker defaults have been available since v0.1.12.

## How we test the theme

Browser tests exercise native Filament controls in English and Arabic, in light and dark modes, at widths of 320 and 1360 pixels. They check keyboard interaction, contrast, visible focus and narrow layouts. The release checks also render the actual panel theme assets against the installed Filament markup and run the PHP test suite on PHP 8.3 and 8.4 with Laravel 12 and 13.

A separate audit checks CSS selectors against the installed Filament version, verifies color tokens and checks that styles stay inside the selected panel. Filament keeps control of responsive grids, column placement, dragging and loading behavior.

**Official DGA references**

[DGA digital accessibility policy](https://dga.gov.sa/en/digital-accessibility-policy) · [digital channels accessibility guide](https://dga.gov.sa/sites/default/files/2024-05/Guideline%20For%20Web%20Accessibility%20of%20Digital%20Channels%20Content%20to%20Serve%20People%20with%20Disabilities%20and%20the%20Elderly-V2.0_0.pdf#page=6) · [DGA Platforms Code guide, version 1.0](https://dga.gov.sa/sites/default/files/2024-11/دليل%20كود%20المنصات%20نظام%20التصميم%20الموحد%20للمملكة%20العربية%20السعودية-V1.0%20.pdf#page=7)

## Online preview

[Open in English](https://jodeveloper.github.io/filament-dga-components/panel-theme.html) · [افتح المعاينة بالعربية](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar)

Browse 14 sections from the sidebar or use the page picker on mobile. Press `Ctrl+K` or `⌘K` and search by label or PHP name, such as `DatePicker`. Copy the result URL to share a specific example.

| Try this | Examples |
| --- | --- |
| Filter requests or change the chart type | [Requests](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#requests) · [Tables](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#tables) · [Widgets](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#widgets) |
| Validate inputs and navigate grouped choices with the keyboard | [Inputs](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#fields) · [Selects and choices](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#choices) · [Date and time](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#dates) |
| Preview a file or reorder repeated items | [Files and editors](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#editors) · [Collections and rules](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#collections) |
| Switch tabs, step through a wizard and inspect record details | [Layouts](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#layouts) · [Infolists](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#infolists) |
| Open a confirmation dialog or mark a notification as read | [Actions](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#actions) · [Notifications](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#notifications) |
| Switch workspaces and preview the login screen | [Navigation](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#navigation) · [Sign in](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#login) |

Use the top bar to switch languages on the same example. Choose **Light**, **Dark** or **System**, then turn **DGA theme** off to compare the result with default Filament. Open **Theme setup** to copy the configuration.

GitHub Pages uses the package’s panel stylesheet and sample charts. The demo simulates actions in the browser with sample data. Files and sign-in details stay on your device, and reloading clears your changes. Use the local workbench or your application panel to test Livewire and server validation.

## Local workbench preview

To try Livewire interactions and server validation, install the development dependencies and run these commands from the repository root.

```sh
php workbench/artisan filament:assets
php workbench/artisan serve --host=127.0.0.1 --port=8731 --no-reload --tries=1
```

Open the [service request form](http://127.0.0.1:8731/theme/showcase?lang=en). Append `?lang=en` or `?lang=ar` to any route to choose a language.

| Route | What to try |
| --- | --- |
| `/full/components` | Stock Filament dropdown, pickers and upload beside explicit DGA components |
| `/full/fields`, `/full/layouts`, `/full/records` | Compare the same forms, schemas and tables in full mode |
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
