# Laravel and Filament architecture · بنية الحزمة

This package exposes the [Dev-DGA families](component-inventory.md) through [dedicated PHP factories](php-api.md) and anonymous Blade components. The package requires PHP 8.4+, Laravel 12 or 13, Filament 5.12.7 or later within 5.x and Livewire 4.4.9 or later within 4.x. The Filament minimum matches the tested release providing the native OTP control, schema wrappers and asset APIs. Symfony Mime translates extension-based upload restrictions into the MIME list Filament expects.

## Browser support

Use an evergreen browser with native dialogs, Popover, inert, CSS scope and logical properties. [Provider tests](../tests/Browser/themes.mjs) exercise nested light and dark contexts in both directions. A light provider inside a dark panel stops the parent's dark rules. A nested dark provider starts its own scope. Alpine extensions run on the existing page runtime.

## Registration and scope

Laravel package discovery loads `FilamentDga\FilamentDgaServiceProvider`. It merges the array in `config/filament-dga.php`, registers the `dga::` view and translation namespaces and registers versioned CSS and JS with Filament. Both assets are marked `loadedOnRequest()`. The provider adds no routes, middleware, database objects, global colors or component defaults. The gallery uses the dev-only `Workbench\` autoloader.

After installing or updating the package, run `php artisan filament:assets`. Filament publishes the prebuilt files from `dist/` under its configured public assets path. The stylesheet references local WOFF2 files from `dist/fonts/`. The package registers that directory with Filament as a font asset. `DgaFont` marks the implicit font stylesheet as on-demand too, preventing unrelated panels from loading an extra stylesheet. A consumer needs neither an npm build nor the reference packages. For supported publishing options use `php artisan vendor:publish --tag=filament-dga-config` or `php artisan vendor:publish --tag=filament-dga-lang`.

Register one plugin instance per panel in its panel provider.

```php
use Filament\Panel;
use FilamentDga\FilamentDgaPlugin;

public function panel(Panel $panel): Panel
{
    return $panel->id('services')->path('services')->plugin(
        FilamentDgaPlugin::make()->theme()->darkMode()
    );
}
```

| Panel configuration | Effect |
|---|---|
| No plugin | Both assets stay dormant until a layout explicitly requests them. |
| `->plugin(FilamentDgaPlugin::make())` | Components only. CSS and JS load once. DGA components opt in locally. |
| `->theme()` | The active panel gets the `dga-theme` body class for native Filament controls and surfaces. |
| `->full()` | Adds `dga-full` for the shell and navigation alongside `dga-theme`. |

`componentsOnly()` returns to component scope during configuration. Omitting `darkMode()` preserves the panel's dark-mode settings. Passing `true` or `false` explicitly delegates to Filament's dark-mode option. The host still controls the locale and direction. The integration follows Filament's `.dark` state.

The plugin registers panel hooks for styles after the host theme, a small body-start script for opt-in classes and the component JS before Filament scripts. Each hook checks the current panel instance. Scripts use the configured Vite CSP nonce, and the bundle uses `data-navigate-once`. Body classes require script execution. Test the host's CSP and SPA navigation when integrating a custom layout.

`brand([600 => '#124532', 'foreground' => '#fff'])` overrides selected DGA brand steps only for the registered panel. The published `brand` config supplies defaults. Accepted keys are 25, 50, 100 to 900 in hundreds, 950 and `foreground`. Accepted values are three- or six-digit hex colors. Provide all steps used by your palette and verify contrast in both modes. The scoped `--dga-brand-*` overrides feed the original token variables.

## Rendering paths

| Path | Implementation | State owner |
|---|---|---|
| Native field | A Filament field subclass decorates its wrapper through `getExtraFieldWrapperAttributes()`. | Filament handles bindings, validation, authorization, relationships, visibility and dehydration. |
| Custom field | `DgaRating`, `DgaDateRangePicker`, the opt-in DGA calendar and advanced slider and tag options use `dga::filament.control` with Filament's field wrapper and a shared anonymous Blade control. | The wrapper supplies label, error messages and helper text. The control receives the current state, attributes, ARIA references and `applyStateBindingModifiers('wire:model')`. |
| Layout or display | `DgaComponent` extends the schema component base. The bridge renders a fixed Blade view using evaluated properties and a component slot. | The caller supplies data or Filament closures. Nested `schema()` children take precedence over `content()`. The `make()` argument is a component key. |
| Native actions and notifications | `DgaAction` extends Filament Action, while `DgaNotificationToast` extends Notification. | Filament mounts actions, checks authorization, processes forms and sends native notifications. A [named store](notifications-and-tags.md) enables independent local toast queues. |
| Native data views | `DgaStatusColumn`, `DgaStatusFilter` and `DgaTagEntry` extend native column, filter and infolist types. | Filament controls database queries, records, pagination, filtering and state formatting. |
| Standalone Blade | Laravel resolves `x-dga::` components from `resources/views/components`. | Blade renders markup. Local Alpine behavior and optional Livewire bindings handle interactions. |

The API follows the framework's [panel plugin contract](https://filamentphp.com/docs/5.x/plugins/panel-plugins), [asset registration](https://filamentphp.com/docs/5.x/advanced/assets), [custom field bindings](https://filamentphp.com/docs/5.x/forms/custom-fields) and [schema child rendering](https://filamentphp.com/docs/5.x/schemas/custom-components). Laravel's [package discovery and resources](https://laravel.com/docs/13.x/packages) provide the application-level integration.

### Standalone layout

Include each directive once and supply Alpine through Livewire or the host's existing installation. Load DGA scripts before Alpine starts.

```blade
<head>
    @livewireStyles
    @dgaStyles
</head>
<body>
    <x-dga::dga-provider locale="ar">
        <x-dga::tag variant="success-subtle">معتمد</x-dga::tag>
        <x-dga::text-input wire:model.live="name" id="applicant"
            label="اسم المستفيد" required />
    </x-dga::dga-provider>

    @dgaScripts
    @livewireScripts
</body>
```

In a Livewire component, declare the public state being edited. For use outside Livewire, substitute a normal input name and let the form submit normally. Avoid adding another Alpine runtime when Filament or Livewire already supplies it.

## Validation, trust and data flow

- Pass trusted configuration arrays and trusted attribute names. Use model data as values, never as arbitrary Blade, action or Alpine expressions. Native Filament `extraAttributes()` accepts developer-supplied HTML attributes. Treat these as trusted template code.
- Ordinary slot strings from `content()` are escaped. Only explicitly trusted `Htmlable` instances should contain markup. `Dga::url()` restricts link schemes and rejects protocol-relative paths. This does not validate destination ownership. Apply an application allowlist to untrusted remote links.
- Optional date ranges with both endpoints empty normalize to null. Otherwise the range must contain exactly `from` and `to`, both valid calendar dates in `Y-m-d` form and ordered within the inclusive limits. Hijri changes the display. Persisted dates remain Gregorian ISO values.
- Native `DgaFileUpload::maxSize()` uses KiB. The DGA `maxSize` property and `maxBytes()` use bytes. A whole-KiB ceiling goes to FilePond and Laravel enforces the precise byte limit. Apply storage permissions, authorization, path protection and file validation according to the host's policy.
- Use `DgaAction::requiresConfirmation()` for authorized operations. A presentation modal alone performs no server action. Enforce ownership and permissions on the server for every state change.
- For large data sets use a native Filament table with a query, pagination and the DGA column or filter. `DgaTable` accepts an already available set of rows. Presentation components make no implicit model queries. Keep closures pure and preload relationships needed during rendering.

## Development-only comparison data

The [gallery](../workbench/Gallery.php) reads a small [comparison manifest](../workbench/resources/verification.json) produced by the [catalog comparison](../tests/Browser/catalog.mjs) and cross-checked against the browser results by [report.php](../scripts/report.php). Only the selected component's two local snapshots are sent to the view. They are separate from its live previews. A checkout without local captures can show the six documented Arabic contrast comparisons. Run `npm run catalog` against the local workbench to populate all English and Arabic captures. No screenshot, test route, gallery component or React dependency is registered by the package service provider.

## Verification

`composer dga:test` exercises the catalog, Arabic and English snippets, Livewire updates, SQL-backed selection and tables, OTP, upload validation, conditional fields, repeaters, nested schemas, actions and panel isolation. `composer lint`, `composer analyse` and `composer validate --strict` check the PHP package. Browser behavior, visual comparison and manual accessibility checks have separate evidence in [migration progress](migration-progress.md).

A local Composer path repository was used to install production dependencies into clean Laravel 12.78.0 and 13.49.0 applications with PHP 8.4.29, Filament 5.12.7 and Livewire 4.4.13. Both apps passed configuration caching, Blade view caching, package auto-discovery, published asset hash comparisons and factory construction plus Blade rendering of each catalog example in both languages. The [installation test](../tests/Installation/check.php) mounted 138 Livewire schemas per application and checked native notification delivery for the other two localized examples. The Testbench feature suite ran against Laravel 13. These checks do not establish coverage of every compatible dependency version.

## دليل البنية والتكامل

يحمّل Laravel مزوّد الخدمة تلقائياً، ويُسجّل ملفات العرض والترجمة والأصول من دون إضافة مسارات للمعرض أو تعديل اللغة أو صلاحيات التطبيق. بعد التثبيت أو التحديث شغّل `php artisan filament:assets`. تبقى ملفات المعرض ضمن بيئة التطوير.

- لتفعيل المكونات في لوحة واحدة أضف `FilamentDgaPlugin::make()` إلى إعدادات تلك اللوحة. استخدم `theme()` لتنسيق عناصر Filament، أو `full()` لتنسيق هيكل اللوحة والتنقل أيضاً.
- يُحدّد التطبيق اللغة واتجاه الصفحة. يمكنك تحديد النطاق محلياً باستخدام `<x-dga::dga-provider locale="ar">` أو `locale="en"`. تتبع الألوان الداكنة إعدادات Filament. اضبط ألوان الجهة بواسطة `brand()` وتحقق من تباين الألوان في الوضعين.
- داخل النماذج، تتولى حقول Filament التحقق من المدخلات والعلاقات وحفظ الحالة. يتيح `calendar('hijri')` عرض التقويم الهجري مع حفظ التاريخ الميلادي بصيغة `Y-m-d`. يتوقع حقل الفترة مصفوفة بالمفتاحين `from` و`to`.
- لواجهة Blade مستقلة أضف `@dgaStyles` و`@dgaScripts` مرة واحدة كما في المثال السابق. تجنّب تشغيل أكثر من نسخة من Alpine.
- مرّر النصوص كنصوص عادية واترك Blade يتولى ترميزها. استخدم HTML الموثوق فقط، وتحقق من الصلاحيات على الخادم حتى عند تعطيل زر أو إخفاء حقل. يقيس `maxBytes()` حجم الملف بالبايت، بينما يقيس `maxSize()` الأصلي الحجم بوحدة KiB.
- راجع [مرجع واجهة PHP](php-api.md) للأسماء والطرق، و[تقدّم الترحيل](migration-progress.md) لنتائج الاختبارات والقيود.
