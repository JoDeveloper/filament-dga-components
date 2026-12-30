# Changelog

[Documentation](docs/README.md) · [Upgrade instructions](docs/installation.md#updates) · [العربية](CHANGELOG.ar.md)

This independent community package has no affiliation with Saudi Arabia’s Digital Government Authority.

<a id="0115-2026-12-30"></a>

## [0.1.15](https://github.com/JoDeveloper/filament-dga-components/tree/v0.1.15) · 2026-12-30

- Fixed repeated `spl_object_hash()` deprecation notices during application startup and Artisan commands on Laravel 12 with PHP 8.6. The container keeps the same keys for closure bindings. Other warnings and deprecations remain visible.
- Added regression tests for nested closures, contextual bindings and the PHP and Laravel version checks.
- From v0.1.13 or v0.1.14, run `composer update filament-dga/filament-dga-components`. The published assets are unchanged. [Upgrade guide](docs/installation.md#updates).

<a id="0114-2026-12-30"></a>

## [0.1.14](https://github.com/JoDeveloper/filament-dga-components/tree/v0.1.14) · 2026-12-30

- Fixed a session startup error on Laravel 12 with PHP 8.6 that could prevent a page or notification from rendering. Keep your existing session driver and Filament components.
- Added a regression test that saves a notification in a database session, follows a redirect and checks that the notification appears only once. CI now tests a fresh installation on Laravel 12 with PHP 8.6.
- If you already use v0.1.13, run `composer update filament-dga/filament-dga-components`. This patch leaves published assets unchanged. See the [compatibility notes](docs/installation.md#requirements) for Laravel 12’s PHP support range.

<a id="0113-2026-12-30"></a>

## [0.1.13](https://github.com/JoDeveloper/filament-dga-components/tree/v0.1.13) · 2026-12-30

- In `->full()`, existing Filament selects, choice filters and editable choice columns use DGA dropdowns. Standard file uploads use a localized DGA drop zone. Filament component names, validation, keyboard behavior and saved values stay intact. Search, multiple selection, option limits, custom views and specialized upload layouts keep their configured behavior.
- Full mode sizes checkboxes and radio buttons at 24 × 24 px, switches at 48 × 24 px and one-time-code inputs at 44 × 44 px. Sliders have 8 px tracks and 16 px thumbs.
- After updating, run `php artisan filament:assets` to publish the updated assets. [Try the dropdown and upload examples](https://jodeveloper.github.io/filament-dga-components/#examples).

<a id="0112-2026-12-30"></a>

## [0.1.12](https://github.com/JoDeveloper/filament-dga-components/tree/v0.1.12) · 2026-12-30

- In `->full()`, Filament’s `DatePicker` and `DateTimePicker` now open a DGA calendar with Gregorian and Hijri tabs. `DateTimePicker` and `TimePicker` include DGA time controls. Saved formats, custom views and explicit `->native(false)` pickers stay intact.
- After updating, run `php artisan filament:assets` to publish the updated assets.

<a id="0111-2026-12-30"></a>

## [0.1.11](https://github.com/JoDeveloper/filament-dga-components/tree/v0.1.11) · 2026-12-30

- The [demo](https://jodeveloper.github.io/filament-dga-components/#installation) opens with copyable installation steps in English and Arabic. Compare plugin modes, try Filament and Blade examples, and find update instructions alongside all 70 components.
- The [panel preview](https://jodeveloper.github.io/filament-dga-components/panel-theme.html) links back to setup in the selected language. Existing component and variant links still work.
- This release changes documentation and the demo only. Applications on v0.1.10 can keep their existing setup and published assets.

<a id="0110-2026-12-30"></a>

## [0.1.10](https://github.com/JoDeveloper/filament-dga-components/tree/v0.1.10) · 2026-12-30

- `->full()` now applies the same complete native theme and chart helper as `->panelTheme()` and also loads the DGA components. Keep your existing Filament classes. After updating, run `php artisan filament:assets`.
- The English and Arabic quick starts now show one setup path, an unchanged Filament field and a comparison of all four plugin modes.

<a id="019-2026-12-27"></a>

## [0.1.9](https://github.com/JoDeveloper/filament-dga-components/tree/v0.1.9) · 2026-12-27

- Forms, OTP fields, filters and editable tables fit narrow layouts. Tabs and action groups keep their labels readable in Arabic and English.
- Keyboard focus is clearer in both color modes. Arabic phone fields keep the country code on the left.
- A small, panel-only Chart.js helper displays localized values below native charts. It uses the data already loaded by Filament.
- The [online demo](https://jodeveloper.github.io/filament-dga-components/panel-theme.html) now includes 125 native Filament types across 14 sections.
- After upgrading, keep your existing `->panelTheme()` registration and run `php artisan filament:assets`.

<a id="018-2026-12-27"></a>

## [0.1.8](https://github.com/JoDeveloper/filament-dga-components/tree/v0.1.8) · 2026-12-27

- Extended the [Filament panel theme](docs/panel-theme.md) across native editors, uploads, wizards, infolists, editable tables, slide-overs and the login page.
- Improved selected-state contrast, keyboard focus, vertical tab alignment in RTL layouts and grouped choices on narrow screens. The theme preserves application-defined status palettes.
- Added checks for changes in Filament’s CSS selectors. Verified English and Arabic layouts in light and dark modes at 320 and 1360 pixels in Chromium, Firefox and WebKit.
- After updating, republish the theme with `php artisan filament:assets`.

<a id="017-2026-12-27"></a>

## [0.1.7](https://github.com/JoDeveloper/filament-dga-components/tree/v0.1.7) · 2026-12-27

- Added an opt-in [panel theme](docs/panel-theme.md) for existing Filament resources. Use `FilamentDgaPlugin::make()->panelTheme()` to load the panel stylesheet and local fonts without the DGA component scripts.
- Added a bilingual workbench preview with a native form, modal, notifications, statistics and a searchable table.
- Added the [English online panel theme preview](https://jodeveloper.github.io/filament-dga-components/panel-theme.html) and its [Arabic RTL view](https://jodeveloper.github.io/filament-dga-components/panel-theme.html#ar). The static preview uses local sample data and does not represent a production Livewire request.

Run `php artisan filament:assets` after updating to publish the panel stylesheet. Existing panels keep their current styling until you enable the theme.

<a id="016-2026-12-27"></a>

## [0.1.6](https://github.com/JoDeveloper/filament-dga-components/tree/v0.1.6) · 2026-12-27

- Added [676 variants and states](docs/variants.md) across all 70 components. Search the demo for a variant, share a direct link such as [vertical tabs](https://jodeveloper.github.io/filament-dga-components/#tabs/vertical) and switch languages without losing your selection.
- Set the language and writing direction independently in Live preview. Both settings work in expanded view and travel with shared links.
- Fixed voice search, vertical content switchers and icon-only tag labels. Added header action layouts and boxed submenu icons.
- Added accessible overflow labels for avatar groups and support for `nav`, `header` and `footer` as provider elements.

Run `php artisan filament:assets` after updating to refresh the stylesheet.

<a id="015-2026-12-26"></a>

## [0.1.5](https://github.com/JoDeveloper/filament-dga-components/tree/v0.1.5) · 2026-12-26

- In [benchmarks of all 70 components](docs/component-performance.md) against v0.1.4, the sum of median render times fell by 10.8% for Blade and 8.3% for Filament. Browser initialization stayed about the same.
- Reduced work in Blade icons, field messages and Filament view bindings. Custom and published Filament wrappers keep their full method bindings.
- Indexed selections in Accordion, Select, Dropdown, Table and Structured List. Table IDs still distinguish numbers from strings.
- Sped up repeated command searches, table sorting and calendar navigation. Date pickers defer grid setup until the calendar opens.

Run `php artisan filament:assets` after updating to refresh the JavaScript bundle.

<a id="014-2026-12-26"></a>

## [0.1.4](https://github.com/JoDeveloper/filament-dga-components/tree/v0.1.4) · 2026-12-26

- Selects and dropdowns keep the highlighted option when Livewire reorders the list. If the option disappears or becomes disabled, keyboard focus moves to an available option.
- Select and Dropdown now look up selected values in a set and normalize search text once per filter. Resetting a form restores both the displayed and submitted selections.
- Tables sort correctly when a page omits its language or uses a locale such as `ar_SA`.
- Disabled pagination controls no longer open jump menus or emit page changes. Jump links and number inputs honor canceled `dga-page` events. Blade also accepts a closure that returns the URL template.
- Added `php artisan filament-dga:install` to publish package assets after installation and offer an optional GitHub star invitation only in an interactive terminal.
- Added Arabic editions of the remaining guides and direct links to official DGA sources in both READMEs. English remains the default.
- CI installs the distribution archive in fresh Laravel 12 and 13 applications without development dependencies.

After updating, run `php artisan filament:assets` to publish the new JavaScript.

## [0.1.3](https://github.com/JoDeveloper/filament-dga-components/tree/v0.1.3) · 2026-12-26

- Added PHP 8.3 support for Laravel 12 and 13. The component APIs and compiled assets are unchanged.
- Updated the development lockfile and HTML checks to run on PHP 8.3. CI now tests both Laravel versions on PHP 8.3 and 8.4.
- Made English the default for the documentation and component gallery. Arabic guides and RTL examples remain available from the language links.

## [0.1.2](https://github.com/JoDeveloper/filament-dga-components/tree/v0.1.2) · 2026-12-26

This patch changes documentation and distribution. Applications can keep their current component code.

- Added concise English and Arabic installation guides, a documentation home page, a real bilingual preview and a task-based guide to all 70 components with readable Filament and Blade examples.
- Added per-component method, default, binding and accessibility references. The API index and Safari checklist group related controls.
- Added read-only CI checks for Laravel 12 and 13, a Chromium smoke test and a [sortable migration matrix](docs/component-migration-matrix.csv).
- Added `composer dga:guides`, `composer dga:package` and the release checklist. The archive check validates runtime files, compiled assets, documentation and third-party notices against the committed revision.
- Added security reporting guidance, package metadata, Composer support links and release notes. The guides explain the project’s independent status.
- Kept the workbench, upstream comparison project, tests and frontend build sources out of Composer distribution archives. Included all three component manuals and required license notices.
- Updated the Composer lockfile to Carbon 3.17.0 for its date and interval parsing fixes.
- Updated the private development build to esbuild 0.28.2. Distributed CSS and JavaScript remain byte-for-byte unchanged from 0.1.1.

## [0.1.1](https://github.com/JoDeveloper/filament-dga-components/tree/v0.1.1) · 2026-12-26

- Added an [unofficial bilingual manual](docs/components.md) for all 70 components and a [Safari review checklist](docs/safari.md).
- Improved navigation names, lists, timelines, step status, metrics, separators and loading indicators. Exposed pressed and expanded states before JavaScript starts.
- Added localized date descriptions, retained calendar focus on WebKit and deferred resize writes to the next frame.
- Added one accessible file chooser action with localized feedback, error associations and keyboard focus recovery.
- Added a development-only focus walk, cross-browser checks and coverage for the published examples.

## [0.1.0](https://github.com/JoDeveloper/filament-dga-components/tree/v0.1.0) · 2026-12-26

- Added dedicated Filament PHP factories and standalone Blade views for the 70 families discovered in Dev-DGA 1.9.0.
- Added opt-in component, theme and full panel modes with scoped tokens, local fonts and Arabic and English resources.
- Added the development gallery, 15 Arabic service examples, isolated React comparisons and the upstream audit.
- Improved dark-mode contrast, Arabic date formatting, compact chart reflow, keyboard controls, form error associations and live announcements.
- Added client and server command scoring, slider alignment and thumb ordering, configurable modal focus in five overlay families, named notification stores and candidate validation for tags.
- Fixed event delivery on Livewire updates and kept nested light and dark providers independent. Added measured contrast checks for six families, increased-contrast screenshots and comparisons of slider interactions with React.
- Kept tooltips out of the tab order, fixed nested Escape behavior and paused inline toast timeouts during focus, hover and hidden tabs. Enforced the DGA slider's default step on submission.
- Added Arabic and English visual comparisons to the development gallery and checks for named controls, target spacing and keyboard traversal.
- See the [migration progress report](docs/migration-progress.md) for verification limits, accessibility review and differences from the source.
