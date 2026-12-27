# Documentation

[Quick start](../README.md) · [All 70 components](components.md) · [العربية](README.ar.md)

Build forms, actions and page layouts with Filament, Blade or Livewire. This is an unofficial community package, independent of Saudi Arabia’s Digital Government Authority.

## Start here

1. [Install the package](installation.md) and register it in a panel or a Blade layout.
2. Build a [Filament form](examples.md#form), submit a [Blade form](examples.md#blade) or [bind a Livewire property](examples.md#livewire).
3. Try the [text input](components.md#text-input), [select](components.md#select) and [button](components.md#button) examples.

Use the [variant guide](variants.md) to compare settings and copy examples.

Keep your existing Filament forms and tables and style the entire panel with the [native panel theme](panel-theme.md) in Filament 5. Version 0.1.9 applies the responsive, contrast, keyboard-focus and RTL fixes to the shipped panel theme assets, including the lightweight chart-value helper. Try the [English online preview](https://jodeveloper.github.io/filament-dga-components/panel-theme.html) or its [Arabic RTL view](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar).

## Find a component

The [component guide](components.md) groups controls by task. Each entry includes PHP and Blade examples, state or event handling, defaults and an accessibility check. Expand **Arabic example** for the RTL version.

For a single language, use the [English edition](components.en.md) or [النسخة العربية](components.ar.md).

## How-to guides

| I want to… | Guide |
| --- | --- |
| Choose a factory or find a method | [PHP API](php-api.md) |
| Update a preview when a field changes | [Reactive forms](examples.md#reactive-preview) |
| Confirm an action and restore focus | [Dialogs and menus](overlays.md) |
| Queue a toast or validate tags | [Notifications and tags](notifications-and-tags.md) |
| Configure search or range inputs | [Commands and sliders](commands-and-sliders.md) |
| Change colors, typography or dark mode | [Design tokens](design-token-mapping.md) |
| Style a native Filament panel | [Native panel theme](panel-theme.md) |
| Understand state, assets and panel scope | [Architecture](architecture.md) |
| Check keyboard and screen reader support | [Accessibility](accessibility.md) |

## Troubleshooting

**Styles or fonts are missing.** Run `php artisan filament:assets`. Check that the browser can load the published CSS and WOFF2 files.

**A menu will not open.** In a [Blade layout](installation.md#blade), load `@dgaScripts` before Alpine starts. Livewire already supplies Alpine.

**A selection disappears after an update.** Match the stored value to an option key. Check the field’s state path and validation errors.

**The text direction is wrong.** Check the [request locale, page direction and provider](installation.md#language-and-direction) together.

## Verification and maintenance

<details>
<summary>Migration results, test reports and manual checks</summary>

- Compare the [upstream inventory](component-inventory.md) with the [migration matrix](component-migration-matrix.md) and [Laravel API changes](migration-progress.md#changes-in-the-laravel-api).
- Review the [ten property checks](migration-progress.md#property-verification) and [six contrast adjustments](migration-progress.md#visual-comparison).
- Read the [performance measurements](performance.md) and [Safari checklist](safari.md). VoiceOver speech still needs manual review.

</details>

[Update the package](installation.md#updates) · [Run the tests](../CONTRIBUTING.md) · [Security](../SECURITY.md) · [Changelog](../CHANGELOG.md) · [Release checklist](release.md) · [Licenses](installation.md#licenses)
