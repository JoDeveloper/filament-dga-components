# Development guide

[Documentation](docs/README.md) / [العربية](CONTRIBUTING.ar.md)

This repository contains the Composer package, its local workbench, the upstream comparison project and the browser test suite. The package is an unofficial community project and has no affiliation with Saudi Arabia's Digital Government Authority.

Use PHP 8.3 or 8.4, Composer 2, SQLite and the Node.js version supported by Vite 8. The reference run used Node 26.15.0. Keep the workbench on loopback. It uses development routes, simulated data, local storage and an automatically generated application key.

<a id="offline-demo"></a>

## Online and offline demos

Open the [installation guide](https://jodeveloper.github.io/filament-dga-components/#installation), [component explorer](https://jodeveloper.github.io/filament-dga-components/#button) or [panel theme](https://jodeveloper.github.io/filament-dga-components/panel-theme.html) in English and Arabic. Both demo files run entirely in the browser.

Build offline copies from the repository root.

```sh
composer install
npm ci
npm run demo
```

Open `test-results/demo/index.html` for the guides and component explorer and `test-results/demo/panel-theme.html` for the native panel theme preview. Keep both files together because the links between them are relative. Run `npm run demo:test` with Playwright Chromium installed to verify both files. Actions in the portable demos stay in the browser. For server-side validation, uploads and Livewire requests, use the [Laravel workbench](#set-up-the-workbench).

Define localized examples in `workbench/demo/variants/`. Each entry has an English label, an Arabic label and overrides for the default example. A fourth value selects a companion component such as `avatar-group` with its own properties. Run `php scripts/component-guide.php` to update the [variant guide](docs/variants.md) and `composer dga:guides` to verify both languages.

## Set up the workbench

Run these commands from the repository root. Use Artisan’s server so that Laravel can serve Livewire’s JavaScript route on PHP 8.3.

```sh
composer install
npm ci
npm ci --prefix tests/Visual
node_modules/.bin/playwright install chromium --only-shell
npm run build
php workbench/artisan filament:assets
php workbench/artisan serve --host=127.0.0.1 --port=8731 --no-reload --tries=1
```

Open the gallery in [English](http://127.0.0.1:8731/dga/gallery) or [Arabic](http://127.0.0.1:8731/dga/gallery?lang=ar). The [service scenarios](http://127.0.0.1:8731/dga/services?screen=wizard) use Arabic. Set `DGA_URL` when using another port. Rebuild and publish assets after browser or template changes before starting a browser suite.

## Test a local checkout

Use a separate Laravel application and replace the path below with the absolute path to this checkout.

```sh
composer config repositories.filament-dga path /absolute/path/to/filament-dga
composer require 'filament-dga/filament-dga-components:@dev' --update-no-dev
php artisan filament:assets
```

Use one repository definition at a time. The [tagged installation](README.md#install-in-an-existing-filament-application) checks the GitHub distribution. Production assets in `dist/` are committed because consumer applications load them directly. Keep workbench storage, credentials, dependency directories and raw captures out of Git.

## Edit components and guides

Every catalog entry needs a dedicated PHP class, a Blade view, English and Arabic examples, and automated coverage. Add a regression test for behavior that changes. Use synthetic content in examples and screenshots. Keep labels, events and accessibility notes in [component-usage.json](https://github.com/JoDeveloper/filament-dga-components/blob/main/scripts/component-usage.json) in catalog order. The file stores each component's usage note, method list, binding and bilingual accessibility check.

Keep English in `name.md` and add the full Arabic edition in `name.ar.md`. Link each page to its translation near the title. The [English-only component guide](docs/components.en.md) shares [its Arabic edition](docs/components.ar.md) with the bilingual guide. Put Arabic prose in an RTL container and code blocks in LTR containers.

Run the guide generator after changing the catalog, usage data or examples.

```sh
php scripts/component-guide.php
php scripts/component-guide.php --check
```

The generator maintains the [combined](docs/components.md), [English](docs/components.en.md) and [Arabic](docs/components.ar.md) manuals. `composer dga:guides` checks generated pages, language links and internal documentation links. Keep property descriptions in [the Arabic inventory dictionary](https://github.com/JoDeveloper/filament-dga-components/blob/main/scripts/inventory-descriptions.ar.json) keyed by their exact upstream text, including code literals. `npm run docs` regenerates the upstream inventory, migration matrix and component guides. The PHP API, Safari checklist and examples page contain generated indexes between `catalog` markers. Edit the surrounding guidance directly.

The preview uses the real Blade fixtures from the local workbench.

```sh
node scripts/preview.mjs
```

It writes [docs/preview.png](docs/preview.png) after the workbench is running. Review the Arabic light and English dark panels before updating the installation preview.

## Screen reader review

Use the [bilingual Safari checklist](docs/safari.md) and the [local reader page](http://127.0.0.1:8731/screen-reader?lang=en) for manual review. The reader is a development route and its focus walk starts only when requested. Run the automated checks with the following command.

```sh
node tests/Browser/screen-reader.mjs
```

The automated result covers names, roles, focus and state in Chromium, Firefox and WebKit where those engines are installed. It cannot establish VoiceOver speech, pronunciation, rotor order or timing. Record those observations separately and keep the limitation visible in the documentation.

## Verify changes

The GitHub workflow tests PHP 8.3 and 8.4 with both Laravel 12 and 13. It also runs the suite and fresh installation on Laravel 12 with PHP 8.6 to catch session regressions. The lockfile targets PHP 8.3 and Laravel 13. Regenerate it on PHP 8.3 so contributors can run `composer install` on either runtime. The workflow also verifies the archive, asset build and selected Chromium fixtures. Run the full visual and [accessibility checks](docs/accessibility.md) locally before a release.

Run the focused checks while iterating, then run the full sequence before review.

```sh
composer validate --strict
composer audit --locked
npm audit
npm --prefix tests/Visual audit
composer dga:guides
composer lint
composer analyse -- --debug
composer dga:test
npm run lint
npm run panel:audit
composer dga:audit
composer dga:compare
npm run catalog
composer dga:visual
npm run regression
npm run browser
npm run benchmark
node scripts/performance.mjs
npm run docs
```

`browser` covers the vertical slice, service pages, Livewire actions, keyboard operation, narrow layouts and the bilingual gallery. A focused development run can use `ITEMS=button,modal GALLERY_OUTPUT=test-results/selected npm test`. A partial run cannot regenerate the coverage matrix.

`npm run panel:audit` checks panel selectors, tokens and scope. Run `npm run panel:test` against the running workbench to isolate the [panel theme tests](docs/panel-theme.md) included in `npm run browser`.

`npm run accessibility` checks narrow layouts, increased text, ARIA references, accessible names, target size and forward and reverse tab order. Use `node tests/Browser/semantics.mjs` to isolate keyboard and pointer checks. Set `DGA_BROWSER=firefox` or `DGA_BROWSER=webkit` when repeating a browser subset.

`composer dga:visual` compares 380 states with the unmodified React reference. `npm run regression` repeats the states with the approved contrast corrections and compares 28 slider interactions and their committed values. `npm run catalog` compares every family at five widths in both languages and themes. It records the original reference, checks equal heights and accepts only the six documented text contrast adjustments.

The benchmark must run on an idle server before `node scripts/performance.mjs`. `npm run docs` expects complete gallery, accessibility, resize, semantics, slider, state and catalog reports. It checks property mappings, regenerates inventory and matrix files, and copies six screenshot pairs to `docs/visual-evidence/`. The 140 catalog captures remain local under `test-results/`.

## Consumer checks

From a clean, committed checkout, run the same checks as CI. Each command verifies the ZIP from `HEAD`, installs it in a temporary Laravel application without development dependencies, and removes the application on exit. You’ll need Bash, Composer, Git and `unzip`.

```sh
bash tests/Installation/consumer.sh 12
bash tests/Installation/consumer.sh 13
```

### Test a specific checkout or tag

Create fresh Laravel 12 and Laravel 13 applications outside this repository. Install the same local checkout or Git tag with `--update-no-dev`, publish assets and cache configuration and views.

```sh
php artisan package:discover
php artisan filament:assets
php artisan config:cache
php artisan view:cache
php /absolute/path/to/filament-dga/tests/Installation/check.php
```

Run the script from the source checkout that matches the installed revision. It verifies provider discovery, compiled CSS and JavaScript hashes, all distributed fonts, the ten focused property bindings, 140 localized Blade examples, 138 Livewire schema mounts and two native notifications. The application must not expose the workbench or development classes.

For a committed release, follow the [release checklist](docs/release.md) and run `composer dga:package` from the clean checkout. The archive check compares the ZIP against the current `HEAD`, so it belongs after the release commit and before the tag is pushed. It verifies the runtime classes, views, configuration, assets, documentation and license notices, and rejects development files.

## Contribute safely

Work on a branch from `main`. Keep the public package notice in English and Arabic. Describe accessibility impact in the pull request and include a regression test. Do not add remote assets or React to the production build. Keep sensitive reports in the [security process](SECURITY.md).

## Review a new Dev-DGA version

1. Create a review branch. Pin candidate CSS, token and React versions in the root and `tests/Visual`, then update both lockfiles. Check licenses and peer dependencies. Download the matching public [documentation hub](https://github.com/DevDhaif/dev-dga-hub) into `.reference/hub` when new metadata is needed.
2. Run `composer dga:audit` and `composer dga:compare`. Review `test-results/upstream-diff.json` for new or removed families, unassigned exports, source changes, token changes, dependency changes and public declaration changes. A changed baseline fails until it is reviewed.
3. Update translations, PHP APIs, views, examples, assets and tests explicitly. Recheck official DGA guidance and attribution. The audit never updates implementation code.
4. After approval, run `node scripts/audit.mjs --snapshot` to replace the catalog and hashes intentionally. Run the complete verification sequence, update the baseline version and commit in the documentation, then repeat consumer checks and review every changed screenshot.
