# Architecture and integration

[Documentation](README.md) / [Component guide](components.md) / [العربية](architecture.ar.md)

Use the package as native Filament components, standalone Blade tags, or Livewire controls while the host application owns state, validation and authorization.

See [installation and requirements](installation.md) for PHP 8.3+, Laravel 12 or 13, Filament 5 and Livewire 4.

## Register a panel

```sh
php artisan filament:assets
```

Register the plugin in each panel that uses DGA components.

```php
use Filament\Panel;
use FilamentDga\FilamentDgaPlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        ->id('services')
        ->path('services')
        ->plugin(FilamentDgaPlugin::make());
}
```

`make()->componentsOnly()` loads the component styles and scripts. Add `theme()`
to style native Filament controls. `full()` loads those component assets and the
complete native panel theme, including navigation and the panel shell.
`panelTheme()` applies the complete native theme without DGA component assets.

## Integration paths

| Build | Use | State owner |
| --- | --- | --- |
| Filament form or resource | A `Dga*` field in `Schema` | Filament |
| Panel action or notification | A `Dga*` action or notification | Filament and the host |
| Display schema | A `Dga*` schema component | The host schema |
| Page outside a panel | An `x-dga::` Blade tag | Blade and optional Livewire |
| Data table | Native Filament tables with DGA columns or filters | Filament and the query |

The package exposes 70 families through dedicated PHP factories and
`x-dga::` components. Package discovery registers views, translations and
on-demand assets. It adds no routes, middleware, database objects, global reset,
component defaults or workbench pages. The development-only `Workbench` namespace,
gallery and React comparison packages stay outside the service provider.

The integration follows Filament’s [panel plugin contract](https://filamentphp.com/docs/5.x/plugins/panel-plugins),
[asset registration](https://filamentphp.com/docs/5.x/advanced/assets),
[custom field bindings](https://filamentphp.com/docs/5.x/forms/custom-fields) and
[schema child rendering](https://filamentphp.com/docs/5.x/schemas/custom-components).
Laravel supplies [package discovery and resources](https://laravel.com/docs/13.x/packages).

## Standalone Blade and Livewire

Include each directive once. Load DGA scripts before Alpine. Livewire normally
provides Alpine, so do not add a second Alpine runtime.

<a id="standalone-layout"></a>

### Standalone layout

```blade
<head>
    @livewireStyles
    @dgaStyles
</head>
<body>
    <x-dga::dga-provider locale="en" dir="ltr">
        <x-dga::text-input
            id="applicant"
            label="Applicant name"
            wire:model.live="name"
            required
        />
        <x-dga::tag variant="success-subtle">Approved</x-dga::tag>
    </x-dga::dga-provider>

    @dgaScripts
    @livewireScripts
</body>
```

Declare `public string $name = '';` in the parent Livewire component. For an
ordinary HTML form, replace the binding with `name="name"` and use the host
submit handler. Set the request locale and document `lang` and `dir` to match
the content. A provider scopes `locale`, `dir`, `mode` and `theme` to its
descendants.

## Panel scope and themes

| Configuration | Result |
| --- | --- |
| No plugin | Assets stay dormant unless a layout requests them. |
| `FilamentDgaPlugin::make()->componentsOnly()` | Component styles and scripts load once on the panel. |
| `make()->theme()` | Styles native controls and surfaces, and adds `dga-theme`. |
| `make()->full()` | Loads component CSS and JavaScript plus panel theme CSS and chart helper. Keeps the `dga-theme` and `dga-full` classes for compatibility. |
| `make()->panelTheme()` | Loads `filament-dga-panel.css`, the lightweight `filament-dga-panel.js` chart helper and local fonts for the native panel shell. The DGA component runtime stays unloaded. |
| `componentsOnly()` | Returns to component scope during configuration. |

See the [panel theme guide](panel-theme.md) for setup and color options.

Omitting `darkMode()` follows Filament’s preference. Passing `true` or `false`
delegates explicitly to that preference. Filament’s `.dark` state and
`data-theme="dark"` activate dark rules. Nested providers can set local light or
dark scopes without changing an ancestor.

Use `brand([600 => '#124532', 'foreground' => '#fff'])` for panel-local brand
steps. Supported keys are 25, 50, 100 through 900 in hundreds, 950 and
`foreground`. Use three- or six-digit hex values and check both modes after an
override. See the [token guide](design-token-mapping.md).

Component modes load the component stylesheet and JavaScript. `panelTheme()` and
`full()` load the separate panel stylesheet and small chart-value helper. The
helper reads native chart values when they are available, formats them using the
panel locale, and can be disabled per chart with
`options.plugins['filament-dga-values'] = false`. `theme()` and `full()` add a
script that sets classes on the document body. Both `full()` and
`panelTheme()` scope the native theme to a marker in the active panel’s body. Hooks check the active panel and use the configured
Vite CSP nonce for inline overrides. Test custom CSP rules and SPA navigation
in the host application.

## Rendering and state

<details>
<summary>How each integration stores state</summary>

- Native fields use Filament state paths, validation, relationships, visibility,
  authorization and dehydration.
- Custom fields such as rating, date ranges, the optional DGA calendar, advanced
  sliders and tag inputs retain the Filament wrapper and its `wire:model`
  modifiers.
- Layout and display components extend the schema component base. `schema()`
  children take precedence over `content()`. `make()` receives a component key.
- Native actions and notifications use Filament mounting, authorization, forms
  and delivery. A [named toast store](notifications-and-tags.md) provides an
  isolated local queue.
- DGA status columns, filters and infolist entries retain Filament query,
  pagination, filtering and state-formatting behavior.
- Standalone Blade components render from `resources/views/components`. Alpine
  behavior is local and Livewire bindings are optional.

</details>

## Validation, trust and data flow

<a id="validation-trust-and-data-flow"></a>

- Pass developer-controlled configuration arrays and attribute names. Treat
  `extraAttributes()` as trusted template code. Use model data as values, never
  as Blade, action or Alpine expressions.
- `content()` escapes ordinary strings. Only explicitly trusted `Htmlable`
  instances should contain markup. `Dga::url()` rejects unsafe and
  protocol-relative schemes. Add an application allowlist for remote targets.
- A non-empty date range must contain exactly `from` and `to`, valid `Y-m-d`
  dates and an ordered interval within its configured limits. The Hijri option
  changes display only. Persisted values remain Gregorian ISO dates.
- Native `maxSize()` uses KiB. DGA `maxSize` and `maxBytes()` use bytes. Apply
  storage permissions, authorization, path protection and host upload validation.
- Use `DgaAction::requiresConfirmation()` for authorized operations. A display
  modal does not perform a server action. Enforce ownership and permissions for
  every state change on the server.
- Use native query-backed Filament tables for large collections. `DgaTable` takes
  rows already available to the view and performs no implicit model queries.

## Assets, fonts and source links

After installing or updating, run `php artisan filament:assets`. The provider
publishes the prebuilt `dist/` files and local WOFF2 fonts. The `panelTheme()`
mode uses the `filament-dga-panel.css` and `filament-dga-panel.js` assets only.
`DgaFont` keeps the font stylesheet on demand, so unrelated panels do not load
it. Consumers need neither an npm build nor the reference packages.

The [gallery](https://github.com/JoDeveloper/filament-dga-components/blob/main/workbench/Gallery.php) reads the [verification manifest](https://github.com/JoDeveloper/filament-dga-components/blob/main/workbench/resources/verification.json)
produced by [catalog comparison](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/catalog.mjs) and checked by
[report.php](https://github.com/JoDeveloper/filament-dga-components/blob/main/scripts/report.php). Run `npm run catalog` in the workbench to
populate captures. The package service provider registers no screenshot, test
route, gallery page or React dependency.

## Verify an integration

```sh
composer validate --strict
composer dga:test
composer lint
composer analyse
```

Browser, visual and manual accessibility evidence is collected in the
[verification report](migration-progress.md). Clean Laravel 12 and 13 consumer
applications passed discovery, config and view caches, asset hash checks, all 70
localized Blade examples and the installation script. These checks cover the
tested versions and do not establish every compatible dependency version.

Unofficial community project. Independent of the Saudi Digital Government Authority.
