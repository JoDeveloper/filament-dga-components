# Verification report

[Documentation](README.md) / [Component guide](components.md)

> **Unofficial community project.** This package is independent of Saudi Arabia’s Digital Government Authority (DGA). It is not issued, maintained, endorsed or certified by DGA.

[Accessibility review](accessibility.md) · [Safari checklist](safari.md)

## Key results

- All 70 components have a public PHP class, a fluent `make()` API, a standalone Blade tag and bilingual examples.
- All [ten additional properties](#property-verification) have fluent APIs, Blade inputs and behavior tests.
- The unmodified React baseline matches 1,380 of 1,400 captures. After [six contrast adjustments](#visual-comparison), all 1,400 captures match.
- Safari’s native accessibility tree was reviewed in Arabic and English, light and dark. VoiceOver speech remains unverified.

This report records repository evidence. It does not confer DGA approval, WCAG certification or approval of a consuming application.

## Tested versions

This release requires PHP 8.3 or later within the supported package range. Clean application checks passed on PHP 8.3.38 and 8.4.29 with Laravel 12 and 13, Filament 5.12.7 and Livewire 4.4.13.

## Baseline and authority

The review used [React](https://www.npmjs.com/package/@dev-dga/react/v/1.9.0), [CSS](https://www.npmjs.com/package/@dev-dga/css/v/1.9.0) and [tokens](https://www.npmjs.com/package/@dev-dga/tokens/v/1.9.0) at version 1.9.0. Registry integrity values matched their lockfiles. See the [source hashes](upstream.json) and [token map](design-token-mapping.md).

The public documentation baseline was [DevDhaif/dev-dga-hub at 5d598dc](https://github.com/DevDhaif/dev-dga-hub/tree/5d598dc8ef3e77cbca5cf2326d6a96646943de66). The [component directory](https://dev-dga-hub.vercel.app/components), [Storybook](https://dev-dga.vercel.app), [templates](https://dev-dga-templates.vercel.app) and [compliance material](https://dev-dga-hub.vercel.app/compliance) supplied public reference context. The Storybook index had 665 entries, which is not a browser test of every story.

The 65 documented families expand to 70 when Field, Header, Footer, SecondNavHeader and LogoPlaceholder are included. All 282 capitalized public exports were assigned to a family. Compound parts such as TableCell use slots and data structures. Chart types and helper controls have convenience classes. The [migration matrix](component-migration-matrix.md) lists every family and its tests.

[DGA Platforms Code](https://dga.gov.sa/sites/default/files/2024-11/دليل%20كود%20المنصات%20نظام%20التصميم%20الموحد%20للمملكة%20العربية%20السعودية-V1.0%20.pdf#page=7) and the [DGA accessibility policy](https://dga.gov.sa/en/digital-accessibility-policy) take precedence for government design and inclusion. The [compliance matrix](accessibility.md) documents applicability and remaining work. The upstream self-assessment cannot establish coverage of this release.

## Delivery at a glance

| Measure | Evidence |
| --- | --- |
| Individually implemented | 70/70 unique public PHP classes with `make()`, fluent configuration and Blade tags |
| Native Filament subclasses | 24 |
| Custom Filament families | 46, including 44 schema components and two custom fields |
| Bilingual Blade | 70/70 in Arabic RTL and English LTR |
| Tested families | 70/70 across PHP, gallery, examples and browser samples |
| Root property classification | 670/670, including configuration, content, event and HTML attributes |
| DGA contrast fixtures | 70/70 across 20 combinations per family |
| Original React pixel matches | 1,380/1,400 |
| Contrast-adjusted catalog matches | 1,400/1,400 |
| Unimplemented or blocked families | 0 |
| Published token names | 318/318 |

## Automated evidence

[Reproduce the checks](../CONTRIBUTING.md#verify-changes) · [Keyboard tests](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/semantics.mjs) · [Screen reader fixtures](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/screen-reader.mjs)

The primary browser run used Chromium with Playwright 1.66.1 and axe-core 4.14.1. The focused commands, forms, overlays, notifications, sliders and 15 service scenarios passed.

| Check | Observed result |
| --- | --- |
| PHPUnit and Orchestra Testbench | 274 tests and 2,977 assertions passed on each of Laravel 12 and 13. Includes every family, both languages, closures, validation, file constraints and notification delivery. |
| Clean applications | Laravel 12.78.0 and 13.49.0, PHP 8.3.38 and 8.4.29, Filament 5.12.7 and Livewire 4.4.13. Provider discovery, config cache, view cache, CSS, JS and fonts matched. |
| Interaction | 26 service and interaction checks, 20 control checks and 19 overlay scenarios. [Local service examples](http://127.0.0.1:8731/dga/services) cover 15 Arabic workflows. |
| [Browser gallery](http://127.0.0.1:8731/dga/gallery) | 280 preview checks. Arabic light at 375 and dark at 768, English dark at 1280 and light at 1440. Both preview paths, direction and duplicate IDs passed. |
| Narrow layouts | 840 Chromium observations across 70 × 2 languages × 2 modes × 3 display settings at 320 px. No detected overflow or motion findings. |
| Resize and relationships | 840 checks per engine in Chromium, Firefox and WebKit at equivalent 200% and 400% viewports and 200% root text size. |
| Names, targets and tab order | Chromium recorded 644 names across 14 roles, 628 pointer targets including 112 spacing checks and 1,320 keyboard stops. Firefox recorded 1,368 stops and WebKit 432 under platform keyboard settings. |
| Screen reader samples | Native Safari trees reviewed for 70 components in both languages and themes. VoiceOver speech remains unverified. The browser regression passed 280 sample checks per engine. |
| Provider isolation | 90 nested light and dark contrast assertions per browser across both directions, fields, sidebar and actions. |
| Quality and build | Composer validation, Pint, PHPStan level 6, JavaScript linting, Vite build, token checks and scope checks passed. |
| Source comparison | Pinned packages match the reviewed manifest. No unassigned export, new family or removed family was detected. |

<a id="visual-comparison"></a>

## Visual comparison

Playwright captured React and standalone Blade output with Chromium, device scale 1, identical local fonts and content, reduced motion, widths 375, 768, 1280, 1440 and 1920, both languages and both modes. A raw match means zero differing pixels under pixelmatch threshold 0.1 and equal height. Native Filament controls have behavioral coverage but no React pixel-equality assertion.

### Raw difference and contrast resolution

The original catalog comparison records **1,380/1,400** matches. The remaining 20 are ten dark Command and ten dark Slider samples, with at most 71 changed pixels in a capture. The [DGA accessibility guideline, section 1.4.3, page 43](https://dga.gov.sa/sites/default/files/2024-05/Guideline%20For%20Web%20Accessibility%20of%20Digital%20Channels%20Content%20to%20Serve%20People%20with%20Disabilities%20and%20the%20Elderly-V2.0_0.pdf#page=43) requires at least 4.5:1 for normal text, including placeholders.

- **Command prompt** · 3.04:1 → **5.78:1** · Dark muted foreground

- **Dropdown placeholder** · 3.92:1 → **5.29:1** · Opaque foreground over the control surface

- **Search box placeholder** · 3.92:1 → **5.29:1** · Opaque foreground across joined Arabic glyphs

- **Select placeholder** · 3.92:1 → **5.29:1** · Primary text selected for the higher contrast preference

- **Active sidebar link** · 4.32:1 → **6.00:1** · Brand 700 on muted background

- **Slider value** · 1.84:1 → **9.48:1** · Semantic secondary text in both modes

The [contrast test](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/contrast.mjs) measures 116 text and background pairs. All 116 delivered pairs pass. The [catalog comparison](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/catalog.mjs) adjusts only the measured failing reference foreground and verifies identical repaired foregrounds, unchanged backgrounds and unchanged geometry. The delivered page receives no correction. All **1,400/1,400** samples pass this second comparison.

<a id="paired-screenshots"></a>

<details>
<summary>Paired screenshots</summary>

These are original, unedited component crops from the Arabic run. Sidebar uses the 768 px light layout because it collapses at 375 px. Other samples use 375 px dark layout.

| Role | React 1.9.0 | Filament DGA Blade |
| --- | --- | --- |
| Command prompt | ![Command prompt at 3.04 to 1](visual-evidence/command-reference.png) | ![Command prompt at 5.78 to 1](visual-evidence/command-actual.png) |
| Dropdown placeholder | ![Dropdown at 3.92 to 1](visual-evidence/dropdown-reference.png) | ![Dropdown at 5.29 to 1](visual-evidence/dropdown-actual.png) |
| Search box placeholder | ![Search box at 3.92 to 1](visual-evidence/search-box-reference.png) | ![Search box at 5.29 to 1](visual-evidence/search-box-actual.png) |
| Select placeholder | ![Select at 3.92 to 1](visual-evidence/select-reference.png) | ![Select at 5.29 to 1](visual-evidence/select-actual.png) |
| Active sidebar link | ![Active link at 4.32 to 1](visual-evidence/sidebar-reference.png) | ![Active link at 6.00 to 1](visual-evidence/sidebar-actual.png) |
| Slider value | ![Slider value at 1.84 to 1](visual-evidence/slider-reference.png) | ![Slider value at 9.48 to 1](visual-evidence/slider-actual.png) |

</details>

The [state suite](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/visual.mjs) matches **380/380** across focus, active, hover, selected, disabled, read-only, loading, error, success, empty and expanded states. A separate increased-contrast run matches **380/380** and requires at least 7:1 for the Select prompt. [28 slider interactions](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/slider-reference.mjs) compare values and commit payloads, including off-center dragging, track presses, crossing, stepped movement and RTL.

<a id="changes-in-the-laravel-api"></a>

## Changes in the Laravel API

### Children, fragments, forwarded refs and `asChild`

Blade slots, `content()`, `schema()`, arrays, IDs and trusted attributes.

**Host check** · Arbitrary React trees and refs have no direct PHP representation. Review semantics and nested interactions.

### Controlled values and callbacks

Filament defaults, Livewire bindings, Alpine state and events such as `dga-change`, `dga-open-change`, `dga-select`, `dga-commit` and `dga-index-change`.

**Host check** · Events vary by control. Review the linked view and JS module. A supplied `on…` key does not register a listener.

### Native fields

Filament validation, relationships, query search, uploads and date controls. `calendar('hijri')` opts into the additional calendar. Date ranges use `from` and `to` with Gregorian ISO persistence.

**Host check** · Native combobox, FilePond, tag and calendar behavior differs from React primitives.

### Accessibility formatting

Carousel `announce()`, Rating `formatValueText()`, Progress `valueLabel()` and TagInput add/remove messages.

**Host check** · Confirm live announcements with assistive technology. Validate tags on the server.

### Advanced slots and options

Trusted PHP code rendering, escaped plain strings, client or PHP command scoring and three slider alignment modes.

**Host check** · Verify host-specific rendering and compound slot combinations.

### Overlays and stores

Modal and nonmodal focus, nested dismissal, Livewire updates and independent named toast queues.

**Host check** · Test focus with application-specific nested controls.

### Tables, layout and panel

In-memory presentation tables plus native column, filter and infolist extensions.

**Host check** · Review editor, tenant, authentication, bulk action, dashboard and navigation combinations.

### Application responsibility

Trusted view attributes, server authorization, translated labels and safe destinations. Deployment needs no React, Next.js, documentation server or external fonts.

**Host check** · Verify real policies, content, responsive layouts, service flows, stamp data and branding.

<a id="property-verification"></a>

## Property verification

The generated [inventory](component-inventory.md) rejects unclassified root properties. These assertions cover the ten previously missing occurrences.

**Command** · [filter](commands-and-sliders.md)

Ranking, keywords, disabled items, clearing, stale-result cancellation and opt-out. [PHP](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Feature/CommandSliderTest.php) · [Browser](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/control-parity.mjs)

**Modal** · [modal](overlays.md)

Focus loop, outside actions and restoration. [PHP](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Feature/OverlayParityTest.php) · [Browser](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/overlays.mjs)

**Drawer** · [modal](overlays.md)

Both modes and keyboard dismissal. [PHP](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Feature/OverlayParityTest.php) · [Browser](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/overlays.mjs)

**SlideoutMenu** · [modal](overlays.md)

Background interaction, Escape and keyboard loop. [PHP](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Feature/OverlayParityTest.php) · [Browser](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/overlays.mjs)

**DropdownMenu** · [modal](overlays.md)

Roving selection, nested menus and inert siblings. [PHP](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Feature/OverlayParityTest.php) · [Browser](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/overlays.mjs)

**Popover** · [modal](overlays.md)

Modal isolation, nonmodal dismissal and unmount cleanup. [PHP](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Feature/OverlayParityTest.php) · [Browser](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/overlays.mjs)

**NotificationToast** · [store](notifications-and-tags.md)

Queues, lifecycle, actions, swipe, focus, hover, visibility and timers. [PHP](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Feature/NotificationTagTest.php) · [Browser](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/notifications.mjs)

**Slider** · [preserveThumbOrder](commands-and-sliders.md)

Crossing, order, fractional gaps, keyboard focus and submitted state. [PHP](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Feature/CommandSliderTest.php) · [Browser](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/slider-reference.mjs)

**Slider** · [thumbAlignment](commands-and-sliders.md)

Center, edge and proportional geometry with dragging. [PHP](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Feature/CommandSliderTest.php) · [Browser](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/control-parity.mjs)

**TagInput** · [validate](notifications-and-tags.md)

Callbacks, prior tags, rejected draft retention, paste and server submission. [PHP](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Feature/NotificationTagTest.php) · [Browser](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/notifications.mjs)

## Performance

See the [local benchmark](performance.md). Its small samples come from a local development server. Use production workloads for capacity decisions.

<details>
<summary>العربية</summary>

اكتُشفت سبعون عائلة، منها خمس إضافية على دليل المكونات المنشور. يتوفر لكل عائلة صنف PHP ومثال Blade واختبارات. تغطي التعديلات الخصائص العشر الناقصة. نجحت المقارنات البصرية البالغ عددها ١٤٠٠ بعد تطبيق الحد الأدنى لتباين النص في المرجع، وتطابقت ١٣٨٠ مقارنة مع المرجع الأصلي. بقي الاختلاف في نصّين بالوضع الداكن في لوحة الأوامر وشريط التمرير لضمان وضوح القراءة. رُوجعت شجرة الوصول في سفاري لكل المكونات باللغتين والوضعين. بقي التحقق من نطق VoiceOver ومحتوى الجهة ومساراتها الفعلية. لا تدّعي الحزمة اعتمادًا رسميًا من هيئة الحكومة الرقمية.

يتطلب هذا الإصدار PHP 8.3 أو أحدث ضمن نطاق الحزمة، وقد اجتازت التطبيقات النظيفة الاختبار على PHP 8.3.38 و8.4.29 مع Laravel 12 و13.

</details>
