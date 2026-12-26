# Architecture and integration · بنية الحزمة وتكاملها

[Documentation home](README.md) · [PHP API](php-api.md) · [Design tokens](design-token-mapping.md)

> **Unofficial community project.** This package is independent of Saudi Arabia’s
> Digital Government Authority (DGA). It is not issued, maintained, endorsed or
> certified by DGA.
>
> **مشروع مستقل غير رسمي.** لا تتبع هذه الحزمة هيئة الحكومة الرقمية السعودية،
> ولم تصدرها الهيئة أو تعتمدها ولا تتولى صيانتها.

This package exposes 70 source families as dedicated Filament PHP factories and
standalone `x-dga::` Blade components. It requires PHP 8.3+, Laravel 12 or 13,
Filament 5.12.7+ in the 5.x series, Livewire 4.4.9+ in the 4.x series and
Symfony Mime for extension-based upload restrictions.

## Choose an integration path

| You are building | Use | State owner |
| --- | --- | --- |
| A Filament form or resource | A `Dga*` field in `Schema` | Filament |
| A panel action or notification | A `Dga*` action or notification | Filament and the host |
| A display schema | A `Dga*` schema component | The host schema |
| A page outside a panel | An `x-dga::` component | Blade and optional Livewire |
| A data table | Native Filament tables with DGA columns or filters | Filament and the query |

The package does not register routes, middleware, database objects, global colors,
component defaults or workbench pages. The development-only `Workbench\\` namespace,
gallery and React comparison packages stay outside the service provider.

## Register a panel

Laravel package discovery loads `FilamentDga\\FilamentDgaServiceProvider`. The
provider registers the `dga::` view and translation namespaces, merges
`config/filament-dga.php`, and adds versioned CSS and JavaScript as on-demand
Filament assets. Publish assets after installation or an update.

```sh
php artisan filament:assets
```

Register one plugin instance in each panel that uses the package.

```php
use Filament\\Panel;
use FilamentDga\\FilamentDgaPlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        ->id('services')
        ->path('services')
        ->plugin(FilamentDgaPlugin::make());
}
```

The plugin defaults to component scope. `theme()` adds native Filament control
styles. `full()` adds the panel shell and navigation. `componentsOnly()` returns
to component scope during configuration. Omitting `darkMode()` follows Filament’s
own preference. Passing `true` or `false` delegates explicitly to that preference.

| Configuration | Result |
| --- | --- |
| No plugin | Assets stay dormant unless a layout requests them. |
| `make()` | Component styles and scripts load once on the active panel. |
| `make()->theme()` | Adds `dga-theme` for native controls and surfaces. |
| `make()->full()` | Adds `dga-full` alongside `dga-theme` for the shell. |

The plugin adds styles after the host theme, a body-start opt-in script and the
component JavaScript before Filament scripts. Hooks check the active panel and
use the configured Vite CSP nonce. The bundle uses `data-navigate-once`. Test
custom CSP rules and SPA navigation in the host application.

## Render outside a panel

Use one style directive and one script directive. Load the DGA script before
Alpine starts. Livewire already supplies Alpine in a normal Livewire application.

<a id="standalone-layout"></a>

### Standalone layout

```blade
<head>
    @livewireStyles
    @dgaStyles
</head>
<body>
    <x-dga::dga-provider locale="ar" dir="rtl">
        <x-dga::tag variant="success-subtle">معتمد</x-dga::tag>
        <x-dga::text-input
            id="applicant"
            label="اسم المستفيد"
            wire:model.live="name"
            required
        />
    </x-dga::dga-provider>

    @dgaScripts
    @livewireScripts
</body>
```

In the Livewire class, declare `public string $name = '';`. In an ordinary HTML
form, replace the binding with `name="name"` and use the host submit handler.
Set the request locale and document `lang` and `dir` to match the content. A
provider scopes `locale`, `dir`, `mode` and `theme` to its descendants.

## Rendering and state

The PHP API follows Filament’s [panel plugin contract](https://filamentphp.com/docs/5.x/plugins/panel-plugins),
[asset registration](https://filamentphp.com/docs/5.x/advanced/assets),
[custom field bindings](https://filamentphp.com/docs/5.x/forms/custom-fields) and
[schema child rendering](https://filamentphp.com/docs/5.x/schemas/custom-components).
Laravel’s [package discovery and resources](https://laravel.com/docs/13.x/packages)
provide the application-level integration.

<details>
<summary>How each family stores state</summary>

- Native fields use Filament state paths, validation, relationships, visibility,
  authorization and dehydration.
- Custom fields such as rating, date ranges, the optional DGA calendar, advanced
  sliders and tag inputs keep the Filament wrapper and apply its `wire:model`
  modifiers to the control.
- Layout and display components extend the schema component base. `schema()`
  children take precedence over `content()`. `make()` receives a component key.
- Native actions and notifications use Filament mounting, authorization, forms and
  delivery. A [named toast store](notifications-and-tags.md) provides an isolated
  local queue.
- DGA status columns, filters and infolist entries retain Filament query,
  pagination, filtering and state-formatting behavior.
- Standalone Blade components render from `resources/views/components`. Alpine
  behavior is local and Livewire bindings are optional.

</details>

## Theme, direction and fonts

The host controls the page locale and direction. Use `locale="ar" dir="rtl"`
for Arabic and `locale="en" dir="ltr"` for English. Filament’s `.dark` state and
`data-theme="dark"` activate dark rules. Nested providers can set a local light
or dark scope without changing an ancestor. See the [token guide](design-token-mapping.md)
for palettes, typography and contrast.

Use `brand([600 => '#124532', 'foreground' => '#fff'])` for panel-local brand
steps. Supported keys are 25, 50, 100 through 900 in hundreds, 950 and
`foreground`. Use three- or six-digit hex values, provide every stop used by the
palette and verify both light and dark modes after an override.

The package ships local WOFF2 subsets. `DgaFont` and the stylesheet are on demand,
so an unrelated panel does not load another font sheet. Consumers do not need an
npm build or the reference packages.

<a id="validation-trust-and-data-flow"></a>

## Validation, trust and data flow

- Pass developer-controlled configuration arrays and attribute names. Treat
  `extraAttributes()` as trusted template code. Use model data as values, never as
  Blade, action or Alpine expressions.
- `content()` escapes ordinary strings. Only explicitly trusted `Htmlable`
  instances should contain markup. `Dga::url()` rejects unsafe and
  protocol-relative schemes. Add an application allowlist for remote destinations.
- A non-empty date range must contain exactly `from` and `to`, valid `Y-m-d`
  dates and an ordered interval within the configured limits. The Hijri option
  changes display only. Persisted values remain Gregorian ISO dates.
- Native `maxSize()` uses KiB. DGA `maxSize` and `maxBytes()` use bytes. Apply
  storage permissions, authorization, path protection and host upload validation.
- Use `DgaAction::requiresConfirmation()` for authorized operations. A display
  modal does not perform a server action. Enforce ownership and permissions for
  every state change on the server.
- Use native query-backed Filament tables for large collections. `DgaTable` takes
  rows already available to the view and performs no implicit model queries.

## Development-only comparison data

The [gallery](https://github.com/JoDeveloper/filament-dga-components/blob/main/workbench/Gallery.php) reads the small [verification manifest](https://github.com/JoDeveloper/filament-dga-components/blob/main/workbench/resources/verification.json)
produced by [catalog comparison](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/catalog.mjs) and checked by
[report.php](https://github.com/JoDeveloper/filament-dga-components/blob/main/scripts/report.php). It sends only the selected local snapshots
to the view. Run `npm run catalog` in the workbench to populate all captures.
The package service provider registers no screenshot, test route, gallery page or
React dependency.

## Verify an integration

Run the package checks before shipping:

```sh
composer validate --strict
composer dga:test
composer lint
composer analyse
```

Browser, visual and manual accessibility evidence is collected in the
[verification report](migration-progress.md). Clean Laravel 12 and 13 consumer
applications also passed package discovery, config and view caches, published
asset hash checks, all 70 localized Blade examples and the installation script.
These checks cover the tested versions and do not establish every compatible
dependency version.

## دليل البنية والتكامل

يحمّل Laravel مزوّد الخدمة تلقائيًا ويسجّل ملفات العرض والترجمة والأصول دون
إضافة مسارات أو تعديل لغة التطبيق. بعد التثبيت أو التحديث شغّل
`php artisan filament:assets`. تبقى صفحات المعرض وبيانات المقارنة ضمن بيئة
التطوير.

- أضف `FilamentDgaPlugin::make()` إلى اللوحة المطلوبة فقط. استخدم `theme()`
  لتنسيق عناصر Filament الأصلية، أو `full()` لتنسيق الهيكل والتنقل أيضًا.
- يحدد التطبيق اللغة واتجاه الصفحة. استخدم `dga-provider` لتحديد نطاق عربي أو
  إنجليزي أو وضع داكن محلي. افحص التباين بعد تخصيص `brand()`.
- تتولى حقول Filament التحقق والعلاقات وحفظ الحالة. يعرض `calendar('hijri')`
  التقويم الهجري مع حفظ التاريخ الميلادي بصيغة `Y-m-d`.
- في قالب Blade مستقل أضف `@dgaStyles` و`@dgaScripts` مرة واحدة، وحمّل
  برمجية DGA قبل Alpine. لا تشغّل نسخة Alpine إضافية.
- مرّر النصوص كنصوص عادية واستخدم HTML الموثوق فقط. تحقق من الصلاحيات في
  الخادم حتى عند تعطيل زر أو إخفاء حقل. يقيس `maxBytes()` البايتات، بينما يقيس
  `maxSize()` الأصلي KiB.

راجع [مرجع PHP](php-api.md) للأسماء والطرق، و[تقرير التحقق](migration-progress.md)
للنتائج والقيود.
