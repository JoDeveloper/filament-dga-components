# Verification report · تقدّم الترحيل

**Unofficial community project.** This package is not issued, maintained, endorsed or certified by Saudi Arabia’s Digital Government Authority (DGA).

**مشروع مستقل غير رسمي.** لا تتبع الحزمة هيئة الحكومة الرقمية السعودية، ولم تصدرها الهيئة أو تعتمدها ولا تتولى صيانتها.

[Complete guide for all 70 components · دليل المكونات السبعين](components.md) · [Safari and VoiceOver checks · فحص قارئ الشاشة](safari.md)

**70 of 70 component families are implemented and tested.** All ten missing root properties have fluent APIs, Blade inputs, examples and behavior tests. The six visual discrepancies were reviewed against the DGA contrast requirement. The package passes all 1,400 catalog comparisons with that requirement applied. The unmodified React rendering differs on 20 dark Command and Slider samples. See [visual evidence](#visual-comparison) and the [component matrix](component-migration-matrix.md). [Private Composer installation](../README.md#install-in-an-existing-filament-application) uses the GitHub tag `v0.1.1`.

## Baseline and discovery

On 26 December 2026, the public npm registry reported version 1.9.0 for React, CSS and tokens. Each registry integrity value matched its lockfile. The public documentation repository still pointed to the reviewed commit.

- [DevDhaif/dev-dga-hub at 5d598dc](https://github.com/DevDhaif/dev-dga-hub/tree/5d598dc8ef3e77cbca5cf2326d6a96646943de66) is the documentation baseline. The source review covered the repository listing, README, Arabic and English component guides, accessibility and release notes and public issue and pull request records. [Component directory](https://dev-dga-hub.vercel.app/components), [Storybook](https://dev-dga.vercel.app), [templates](https://dev-dga-templates.vercel.app) and [compliance material](https://dev-dga-hub.vercel.app/compliance) supplied public examples and review context. The Storybook index had 665 entries. Indexing a story does not constitute a browser test of that story.
- Published [React](https://www.npmjs.com/package/@dev-dga/react/v/1.9.0), [CSS](https://www.npmjs.com/package/@dev-dga/css/v/1.9.0) and [tokens](https://www.npmjs.com/package/@dev-dga/tokens/v/1.9.0) were inspected independently at 1.9.0 using package archives, TypeScript declarations, distributed JavaScript and source maps, component styles and dependency metadata. See [source hashes and grouped exports](upstream.json) and [inventory](component-inventory.md). No private implementation was used.
- The 65 documented families expand to 70 when Field, Header, Footer, SecondNavHeader and LogoPlaceholder are included. All 282 capitalized public exports were assigned to a family. Compound parts such as TableCell are represented by slots and data structures. Chart types and helper controls have additional convenience classes. The denominator is families, not symbols, templates, stories or the official guide's count of web elements.
- [Platforms Code](https://dga.gov.sa/sites/default/files/2024-11/دليل%20كود%20المنصات%20نظام%20التصميم%20الموحد%20للمملكة%20العربية%20السعودية-V1.0%20.pdf#page=7) and [DGA accessibility policy](https://dga.gov.sa/en/digital-accessibility-policy) take precedence for government design and inclusion. The [compliance matrix](accessibility.md) documents applicability and remaining work. The older upstream accessibility self-assessment cannot establish coverage of this release.

## Delivery by family

| Measure | Result | What it establishes |
|---|---:|---|
| Discovered and individually implemented | 70/70 | Unique public PHP classes, `make()`, fluent configuration and Blade tags |
| Native Filament subclasses | 24 | Native fields, actions, schema elements and notification |
| Custom Filament families | 46 | 44 schema components and two custom fields, including subclasses of package components |
| Blade | 70/70 | Standalone examples in both languages with the host's Alpine runtime |
| Tested | 70/70 | PHP configuration, gallery rendering, examples and browser samples |
| Root property classification | 670/670 | Includes configuration, content, event and HTML attribute mappings. Zero unclassified root properties. |
| Default Blade fixtures, DGA contrast | 70/70 | All 20 combinations per family |
| Default Blade fixtures, original React | 68/70 | The remaining two families use higher-contrast text in dark mode |
| Unimplemented or blocked families | 0 | Manual assistive technology and host-specific application review remain necessary. |
| Tokens | 318/318 | Published CSS custom property names checked at build time. Includes 28 dark semantic overrides separately documented in the [mapping](design-token-mapping.md). |

The [component-by-component table](component-migration-matrix.md) links all implementations and examples. The [gallery](http://127.0.0.1:8731/dga/gallery) uses the actual Filament schema and package views. Use the locale, direction, theme, preview width, state, search and category controls. Some configuration states apply only to particular components. Open **Visual comparison with Dev-DGA** for the measured match counts, a screenshot pair and, where applicable, the text contrast ratios. The reference link opens the public documentation. Generate the local Arabic and English image pairs with `npm run catalog`. [Service demonstrations](http://127.0.0.1:8731/dga/services) use fictional data and local Livewire state. They do not authenticate users, persist approvals or connect to government systems.

## Automated evidence

The primary browser run used Chromium with Playwright 1.66.1 and axe-core 4.14.1. The focused commands, form events, overlays, notifications, sliders, tag validation, nested colors, keyboard, pointer, resizing and ARIA checks also ran in Playwright Firefox and WebKit. These runs exercise browser engines. They do not emulate spoken output from assistive technology.

| Check | Observed result |
|---|---|
| PHPUnit and Orchestra Testbench | 274 tests, 2,977 assertions, passed. Includes every family, both languages, closures, validation, file constraints, form hydration, conditional fields, repeaters, SQL-backed relationships, actions, table filters, nested schemas and panel isolation. |
| Clean applications | Laravel 12.78.0 and 13.49.0, PHP 8.4.29, Filament 5.12.7, Livewire 4.4.13. Provider discovery, config cache, view cache, CSS, JS and nine font hashes, 140 localized factory and Blade examples per install plus all ten focused property bindings. Each clean installation mounted 138 Livewire schemas and queued two native toast notifications. |
| Browser | Modal, Escape and return focus, accordion and select slice. 20 additional control checks and 26 service and interaction checks. All 15 service pages at 375 and 1280 px, desktop service axe scans, wizard validation, uploads, filtering, pagination, keyboard input and SPA navigation. |
| Focused interactions | 19 dialog, tooltip and menu scenarios, local and PHP command filtering, toast lifecycle, tag candidate checks, array and scalar sliders, filter placement and event delivery. See the [test files](../tests/Browser). |
| Gallery | 280 preview checks. Arabic light at 375 and dark at 768, English dark at 1280 and light at 1440. Both preview paths, direction, duplicate IDs, horizontal page overflow, console errors and axe violations. Each comparison panel opened with the keyboard. All 560 displayed images matched their captured PNGs. |
| Narrow layouts | 840 observations in Chromium across 70 × 2 languages × 2 modes × 3 display settings at 320 px. No detected overflow or motion findings. Forced colors and spacing checks are structural. |
| Resizing and relationships | Another 840 checks per engine in Chromium, Firefox and WebKit at 200% and 400% equivalent CSS viewports and 200% root text size. Checked overflow and visible controls' ARIA references. |
| [Names, targets and tab order](../tests/Browser/semantics.mjs) | In Chromium, 644 names across 14 roles, 628 pointer targets including 112 checked for spacing, and 1,320 keyboard stops in both directions across eight catalog layouts. Firefox passed 1,368 and WebKit passed 432 stops under their platform keyboard settings. The name and target counts were the same in all three engines. The tab test starts and ends at explicit controls outside the catalog. |
| [Screen reader samples](safari.md) | Native Safari accessibility trees reviewed for 70 components in Arabic and English, light and dark. VoiceOver speech remains unverified. The [browser regression](../tests/Browser/screen-reader.mjs) passed 280 sample checks per engine in Chromium, Firefox and WebKit. It checks focus, decorative omissions, state changes, calendar descriptions, file announcements and keyboard recovery. |
| Provider isolation | 90 contrast assertions for nested light/dark providers per browser. Covers both directions, base and filled fields, an active sidebar link, an action and unscoped content. |
| Quality and build | Composer validation, Pint, PHPStan level 6, JavaScript linting and Vite production build. The CSS build validates scopes, token names and compiler warnings. No standalone Stylelint setup. |
| Source comparison | Pinned packages match the reviewed manifest. No unassigned export, new or removed family detected. |

## Visual comparison

Playwright captured real React and standalone Blade output with Chromium, device scale 1, identical local fonts and content, reduced motion, widths 375, 768, 1280, 1440 and 1920, both languages and both color modes. Matching means zero differing pixels under pixelmatch's 0.1 threshold and default antialias handling, plus equal height. This compares the Blade fixtures. Native Filament controls also appear in gallery screenshots and behavioral checks, but those screenshots have no React pixel equality assertion.

The original catalog comparison records **1,380/1,400** matching screenshots. All heights match. The remaining 20 are dark Command and Slider samples, ten each, with at most 71 changed pixels in a single capture. The [DGA accessibility guideline, §1.4.3, p. 43](https://dga.gov.sa/sites/default/files/2024-05/Guideline%20For%20Web%20Accessibility%20of%20Digital%20Channels%20Content%20to%20Serve%20People%20with%20Disabilities%20and%20the%20Elderly-V2.0_0.pdf#page=43) requires at least 4.5:1 for normal text including placeholders. The package preserves that minimum.

| Component | Measured text | Upstream contrast | Delivered contrast | Resolution |
|---|---|---:|---:|---|
| Command | Dark search prompt on gray 800 | 3.04:1 | 5.78:1 | Dark muted foreground |
| Dropdown | Dark placeholder on gray 950 | 3.92:1 | 5.29:1 | Composite white at 50% once on the control surface |
| SearchBox | Dark placeholder on gray 950 | 3.92:1 | 5.29:1 | Same opaque foreground across joined Arabic glyphs |
| Select | Dark placeholder on gray 950 | 3.92:1 | 5.29:1 | Same opaque foreground. The higher contrast preference selects primary text. |
| Sidebar | Active light navigation link | 4.32:1 | 6.00:1 | Brand 700 on muted. The reference uses its supported `asChild` link element and the same destination. |
| Slider | Dark value label | 1.84:1 | 9.48:1 | Semantic secondary text in both modes |

### Paired screenshots

These are the original, unedited component crops from the Arabic run. The sidebar uses the 768 px light layout because it collapses at 375 px. The other samples use the 375 px dark layout. Open an image at full size to inspect the glyphs. A visible foreground change can fall below the screenshot comparator's color tolerance. The contrast test therefore measures the text independently.

| Role | React 1.9.0 | Filament DGA Blade |
|---|---|---|
| Command search prompt | ![Command prompt at 3.04 to 1](visual-evidence/command-reference.png) | ![Command prompt at 5.78 to 1](visual-evidence/command-actual.png) |
| Dropdown placeholder | ![Dropdown at 3.92 to 1](visual-evidence/dropdown-reference.png) | ![Dropdown at 5.29 to 1](visual-evidence/dropdown-actual.png) |
| Search box placeholder | ![Search box at 3.92 to 1](visual-evidence/search-box-reference.png) | ![Search box at 5.29 to 1](visual-evidence/search-box-actual.png) |
| Select placeholder | ![Select at 3.92 to 1](visual-evidence/select-reference.png) | ![Select at 5.29 to 1](visual-evidence/select-actual.png) |
| Active sidebar link | ![Active link at 4.32 to 1](visual-evidence/sidebar-reference.png) | ![Active link at 6.00 to 1](visual-evidence/sidebar-actual.png) |
| Slider value | ![Slider value at 1.84 to 1](visual-evidence/slider-reference.png) | ![Slider value at 9.48 to 1](visual-evidence/slider-actual.png) |

### Comparison method

The [contrast test](../tests/Browser/contrast.mjs) reads 116 text and background pairs per implementation. Of these, 58 in the reference fell below 4.5:1. All 116 pass in the delivered views. Four collapsed mobile sidebars have no visible active link. It measures computed colors and composes alpha over the painted surface. The companion [catalog comparison](../tests/Browser/catalog.mjs) changes just the foreground of a measured, failing reference role. It verifies identical foregrounds after repair, unchanged backgrounds and unchanged reference geometry. The delivered page receives no correction. All **1,400/1,400** samples pass this second comparison. No pixel masks or relaxed tolerances are used.

The [state suite](../tests/Browser/visual.mjs) matches **380/380** against the original React version, including focus, active, hover, selected, disabled, read-only, loading, error, success, empty and expanded states. A separate run with `prefers-contrast: more` matches **380/380** against a reference with primary text for the Select prompt and requires at least 7:1 for that text. [28 slider interactions](../tests/Browser/slider-reference.mjs) compare values and commit payloads directly to the installed reference, including off-center dragging, track presses, crossing, stepped movement and RTL.

The test outputs live under `test-results/`. See `catalog/report.json`, `visual/report.json`, `accessible-visual/report.json`, `slider-reference.json`, `gallery/report.json`, `accessibility.json`, `resize-chromium.json`, `semantics-chromium.json`, `interaction.json` and `benchmark.json`. Rebuild with the [contributor commands](../CONTRIBUTING.md).

## Changes in the Laravel API

| Upstream behavior | Laravel integration | Remaining review |
|---|---|---|
| Children, fragments, forwarded refs and `asChild` | Blade slots, `content()`, `schema()`, arrays, IDs and trusted attributes | Arbitrary React render trees and refs have no direct PHP representation. Review element semantics and nested interactions. |
| Controlled value and callbacks | Filament defaults and hooks, Livewire bindings, Alpine state and DOM events such as `dga-change`, `dga-open-change`, `dga-select`, `dga-commit` and `dga-index-change` | Events vary by control. Review the linked view and JS module. Do not assume a supplied `on…` key registers an event. |
| Native fields | Prefer Filament's validation, relationships, query search, uploads and date controls. `calendar('hijri')` opts into the additional calendar. Date ranges use `from` and `to` and Gregorian ISO persistence. | Native combobox, FilePond, tag and calendar keyboard behavior differs from the React primitives. Focused date editing uses the browser's date segments. |
| Accessibility formatting | Carousel accepts `:index` and `:count` in `announce()`. Rating supports `:value` and `:max` in `formatValueText()`. Progress has `valueLabel()`. TagInput uses add and remove messages and a cancelable `dga-before-tag-add` event. | Confirm live announcements in assistive technology. Validate tags server-side even when a browser handler rejects invalid entries. |
| Advanced slots and options | Code rendering accepts trusted PHP and escapes plain strings. The command scorer uses a registered client function or a PHP closure. Sliders support all three alignment modes. | Verify host-specific rendering and compound slot combinations. |
| Overlays and stores | Dialogs and menus support modal and nonmodal focus, nested dismissal and Livewire updates. Named stores support independent toast queues, actions and dismissal. | Applications choose queue scope and message persistence. Test focus with app-specific nested controls. |
| Table, layout and panel | In-memory presentation tables and native column, filter and infolist extensions. Theme coverage is separately identified in the matrix. | Review host-specific editor, tenant, authentication, bulk action, dashboard and navigation combinations. |
| Application responsibility | Use developer-controlled view attributes, authorize on the server, supply translated labels and trustworthy destinations. Deployment needs no React, Next.js, documentation server or external fonts. | Verify real policies, content, responsive layouts and complete service flows. Confirm issued digital stamp data, host branding and accessibility before public use. |

## Property verification

The generated [inventory](component-inventory.md) rejects unclassified root properties. Name coverage alone cannot prove behavior. These focused assertions cover the ten previously missing occurrences.

| Family | Public property | Behavior checked | Tests |
|---|---|---|---|
| Command | [`filter`](commands-and-sliders.md) | Stable group ranking, keywords, disabled items, clearing, cancellation of stale results and opt-out | [PHP](../tests/Feature/CommandSliderTest.php) · [Browser](../tests/Browser/control-parity.mjs) |
| Modal | [`modal`](overlays.md) | Focus loop, outside actions and focus restoration | [PHP](../tests/Feature/OverlayParityTest.php) · [Browser](../tests/Browser/overlays.mjs) |
| Drawer | [`modal`](overlays.md) | Both modes and keyboard dismissal | [PHP](../tests/Feature/OverlayParityTest.php) · [Browser](../tests/Browser/overlays.mjs) |
| SlideoutMenu | [`modal`](overlays.md) | Background interaction, Escape and keyboard loop | [PHP](../tests/Feature/OverlayParityTest.php) · [Browser](../tests/Browser/overlays.mjs) |
| DropdownMenu | [`modal`](overlays.md) | Roving selection, nested menus and inert siblings | [PHP](../tests/Feature/OverlayParityTest.php) · [Browser](../tests/Browser/overlays.mjs) |
| Popover | [`modal`](overlays.md) | Modal isolation, nonmodal dismissal and unmount cleanup | [PHP](../tests/Feature/OverlayParityTest.php) · [Browser](../tests/Browser/overlays.mjs) |
| NotificationToast | [`store`](notifications-and-tags.md) | Independent queues, lifecycle, action events, swipe, focus, hover, visibility changes and timer controls | [PHP](../tests/Feature/NotificationTagTest.php) · [Browser](../tests/Browser/notifications.mjs) |
| Slider | [`preserveThumbOrder`](commands-and-sliders.md) | Crossing, order, fractional gaps, keyboard focus and submitted state | [PHP](../tests/Feature/CommandSliderTest.php) · [Browser](../tests/Browser/slider-reference.mjs) |
| Slider | [`thumbAlignment`](commands-and-sliders.md) | Center, edge and edge-proportional geometry and dragging | [PHP](../tests/Feature/CommandSliderTest.php) · [Browser](../tests/Browser/control-parity.mjs) |
| TagInput | [`validate`](notifications-and-tags.md) | Registered callbacks, prior tags, rejected draft retention, paste and server-side submission | [PHP](../tests/Feature/NotificationTagTest.php) · [Browser](../tests/Browser/notifications.mjs) |

## Performance

See the [local benchmark](performance.md). Results are small-sample observations from a local development server. Use production workloads to make capacity decisions.

## خلاصة التحقق

اكتُشفت سبعون عائلة، منها خمس إضافية على دليل المكونات المنشور. يتوفر لكل عائلة صنف PHP ومثال Blade واختبارات. تغطي التعديلات الخصائص العشر التي كانت ناقصة. نجحت المقارنات البصرية البالغ عددها ١٤٠٠ بعد تطبيق الحد الأدنى لتباين النص في المرجع. تطابقت ١٣٨٠ مقارنة مع المرجع الأصلي. اقتصر الاختلاف المتبقي على نصّين في الوضع الداكن في لوحة الأوامر وشريط التمرير لضمان وضوح القراءة. رُوجعت شجرة الوصول في سفاري لكل المكونات باللغتين والوضعين. بقي التحقق من نطق VoiceOver ومحتوى الجهة ومساراتها الفعلية. لا تدّعي الحزمة اعتماداً رسمياً من هيئة الحكومة الرقمية.
