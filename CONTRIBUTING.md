# Development and maintenance

Use a source checkout with PHP 8.4+, Composer 2, SQLite, Node.js supported by Vite 8 and npm. The reference run used Node 26.15.0. Do not put the workbench on a public network. It uses development routes, local storage, an automatically generated local key, an in-memory database and simulated data.

## Set up the package

```sh
composer install
npm ci
npm ci --prefix tests/Visual
node_modules/.bin/playwright install chromium --only-shell
npm run build
php workbench/artisan filament:assets
php -S 127.0.0.1:8731 -t workbench/public
```

In another terminal open the [gallery](http://127.0.0.1:8731/dga/gallery) or [services](http://127.0.0.1:8731/dga/services?screen=wizard). Set `DGA_URL` to the origin if using another port. Rebuild and publish assets after browser code changes. Finish both steps before starting the browser suite so cached scripts match the templates.

## Test a local checkout

For an unreleased change, run these commands in a separate Laravel application's root. Substitute the absolute path of the source checkout.

```sh
composer config repositories.filament-dga path /absolute/path/to/filament-dga
composer require 'filament-dga/filament-dga-components:@dev' --update-no-dev
php artisan filament:assets
```

Use the [private tagged installation](README.md#install-in-an-existing-filament-application) to test distribution from GitHub. In a consumer application use one repository definition for the package at a time. Production assets in `dist/` are committed because consumer applications load them directly. Keep the generated workbench storage, local credentials, dependency directories and raw test captures out of Git.

## Screen reader review

Use the [bilingual checklist](docs/safari.md) and [local reader](http://127.0.0.1:8731/screen-reader?lang=en) for manual review. The reader is a development route. Its focus walk only starts on request. Run <code>node tests/Browser/screen-reader.mjs</code> for automated checks. Keep the checklist rows and the Arabic and English usage notes in [component-usage.json](scripts/component-usage.json) in catalog order. Run <code>php scripts/component-guide.php</code> to regenerate the [combined](docs/components.md), [Arabic](docs/components.ar.md) and [English](docs/components.en.md) guides or append <code>--check</code> to detect stale output. Use <code>DGA_GALLERY_PARALLEL=1 npm run browser</code> to test the gallery in four independent contexts concurrently.

## Verify changes

```sh
composer validate --strict
composer lint
composer analyse -- --debug
composer dga:test
npm run lint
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

- `browser` checks the vertical slice, service pages, Livewire actions, keyboard operation, narrow layout and the full bilingual gallery. `ITEMS=button,modal GALLERY_OUTPUT=test-results/selected npm test` is useful during development. A partial run cannot regenerate the coverage matrix.
- `npm run accessibility` checks narrow layouts, increased text, ARIA references, accessible names, target size or spacing, and forward and reverse tab order. To isolate keyboard and pointer regressions, use `node tests/Browser/semantics.mjs`. It supports the same `DGA_BROWSER` selection as the focused interaction tests.
- `browser` includes `npm run parity`. It checks nested themes, field events, commands, sliders, overlay focus, notification stores and tag validation in Chromium. After installing the matching Playwright engines, repeat this subset with `DGA_BROWSER=firefox npm run parity` and `DGA_BROWSER=webkit npm run parity`.
- `composer dga:visual` compares 380 states with unmodified React output. `regression` repeats the states with increased contrast requested and requires at least 7:1 on the Select prompt. It also compares 28 slider interactions and their commit values with React.
- `catalog` compares all families at five widths in each language and theme. Once all checks pass it writes the gallery scores to `workbench/resources/verification.json`. Run it before the gallery suite for a new baseline. It records the original reference first. On the reference page alone it then adjusts text measured below 4.5:1 in the six [documented roles](docs/migration-progress.md#visual-comparison). The test fails for any other difference, any shift in height or any remaining difference after that correction. Keep both comparisons.
- Run the benchmark on an idle server, then generate the performance report. Finally, `docs` checks public property mappings and regenerates the inventory, examples and matrix. It expects complete gallery, accessibility, resize, semantics, slider, state and catalog reports. It verifies the gallery scores against the image reports and copies the six unaltered [screenshot pairs](docs/migration-progress.md#paired-screenshots) from the catalog capture to `docs/visual-evidence/`. The local `test-results/catalog` directory holds all 140 bilingual pairs. Archived PNGs from earlier versions do not contribute to the counts. Inspect output before committing. Reports and screenshots are local under `test-results/`.
- For installation checks, create fresh Laravel 12 and 13 applications outside the package. Install a local checkout or private tag with `--update-no-dev`, publish assets, run `php artisan config:cache` and `php artisan view:cache`, then execute `php /absolute/path/to/filament-dga/tests/Installation/check.php` from each application root. Run this script from the source checkout of the same revision as the installed package. The check expects unmodified default settings. It verifies the CSS, JS and font hashes, the ten focused properties, all 140 localized Blade examples, the corresponding 138 Livewire schema mounts and the two native notifications.
- Use [the manual accessibility checklist](docs/accessibility.md) for each affected interaction. Keep untrusted strings escaped and include both translations. Do not introduce remote assets or add React to the production build.

## Review a new Dev-DGA version

1. Use a review branch. Pin candidate CSS and token versions at the root and React and CSS in `tests/Visual`. Update their lockfiles. Check their licenses and peer dependencies. Download the matching public [documentation hub](https://github.com/DevDhaif/dev-dga-hub) into `.reference/hub` for updated metadata. Without a checkout, the audit reuses the reviewed text for known components.
2. Run `composer dga:audit` and `composer dga:compare`. Review `test-results/upstream-diff.json` for new and removed families, unassigned exports, public declaration, component source, style, token and dependency changes. A changed baseline causes the comparison to exit nonzero. Inspect the actual declarations and CSS behind changed hashes. Compare global styles across all families.
3. Update translations, PHP APIs, views, examples, assets and tests explicitly. Recheck upstream documentation, stories, official DGA guidance and attribution. The audit never updates implementation code.
4. After reviewing the candidate run `node scripts/audit.mjs --snapshot` to replace the catalog and hashes intentionally. Check the resulting diff, run the complete verification sequence, and update the baseline version and commit in the documentation. Recheck fresh installs and review every changed screenshot before release.

## المساهمة

ثبّت اعتماديات PHP وNode وأدوات المقارنة في المجلد المنفصل ثم ابنِ الأصول وانشرها وشغّل الخادم المحلي بالأوامر السابقة. أضف لكل مكوّن مثالاً عربياً وإنجليزياً واختبارات للوحة وBlade. راجع لوحة المفاتيح والاتجاه والتباين والحالات التفاعلية. عند تحديث المصدر افحص تقرير الفروق قبل اعتماد النسخة الجديدة، ولا تنشر بيانات حقيقية أو ملفات من بيئة التجربة.
