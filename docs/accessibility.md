# Accessibility review · مراجعة إتاحة الوصول

**Unofficial community project.** This package is not issued, maintained, endorsed or certified by Saudi Arabia’s Digital Government Authority (DGA).

**مشروع مستقل غير رسمي.** لا تتبع الحزمة هيئة الحكومة الرقمية السعودية، ولم تصدرها الهيئة أو تعتمدها ولا تتولى صيانتها.

[Component guide](components.en.md) · [الدليل العربي](components.ar.md) · [Migration report](migration-progress.md) · [Safari checklist](safari.md)

## Scope and claim

This review covers the 70 component families, their Blade and Filament examples, and selected service scenarios. The automated target is WCAG 2.2 AA. It does not represent DGA approval, a third-party audit or complete conformance for an application that consumes this package. The host application remains responsible for its content, data, policies, page structure and end-to-end journeys.

يشمل هذا التقرير العائلات السبعين وأمثلة Blade وFilament وبعض سيناريوهات الخدمات. يستهدف الفحص الآلي مستوى AA من WCAG 2.2. لا يمثل التقرير اعتمادًا من الهيئة أو تدقيقًا مستقلاً أو مطابقة كاملة للتطبيق المستفيد. تبقى مسؤولية المحتوى والبيانات والصلاحيات ومسارات الخدمة على التطبيق المضيف.

## Sources and precedence

1. The [DGA Platforms Code guide v1.0, pages 7 and 10](https://dga.gov.sa/sites/default/files/2024-11/دليل%20كود%20المنصات%20نظام%20التصميم%20الموحد%20للمملكة%20العربية%20السعودية-V1.0%20.pdf#page=7) describes consistent government interfaces and inclusion. Its 55-element inventory is separate from the Dev-DGA package and cannot approve this implementation.
2. The [DGA digital accessibility policy](https://dga.gov.sa/en/digital-accessibility-policy) adopts WCAG 2.2 AA. The [digital channels guideline v2.0, DGA-1-2-4-203](https://dga.gov.sa/sites/default/files/2024-05/Guideline%20For%20Web%20Accessibility%20of%20Digital%20Channels%20Content%20to%20Serve%20People%20with%20Disabilities%20and%20the%20Elderly-V2.0_0.pdf#page=6) provides criterion guidance. The matrix links to the [W3C normative text](https://www.w3.org/TR/WCAG22/).
3. The [official DGA site](https://dga.gov.sa/en) explains the digital stamp, domain and HTTPS context. Obtain real registration details from the [issuing service](https://dga.gov.sa/en/listing-services/issue-digital-stamp). Never present a demonstration stamp as an issued credential.
4. [Dev-DGA](https://dev-dga-hub.vercel.app/compliance) is the visual reference. When it conflicts with an accessibility requirement, this package keeps legibility and records the difference in [visual evidence](migration-progress.md#visual-comparison).

## Compliance matrix

The matrix keeps each required field together so it remains readable on a narrow screen. **Result** describes repository evidence. **Remaining gap** describes work for the host or manual review.

### Consistency and official identity

<details>
<summary>Consistent government interface</summary>

- **Source reference** — Platforms Code, pages 7 and 10.
- **Applicable components** — All 70.
- **Implementation** — Shared type, spacing, color and direction tokens with dedicated PHP and Blade APIs.
- **Verification method** — Token build, React screenshots and [per-family results](component-migration-matrix.md).
- **Result** — Sampled.
- **Remaining gap** — Compare each variant with current issuing-entity design files. Confirm logos, content and service templates.

</details>

<details>
<summary>Government domains and secure links</summary>

- **Source reference** — [DGA homepage](https://dga.gov.sa/en) and [issuing service](https://dga.gov.sa/en/listing-services/issue-digital-stamp).
- **Applicable components** — DigitalStamp, Header, Footer and Link.
- **Implementation** — Expandable domain and HTTPS instructions with optional registration link. Demonstration text is marked as sample wording.
- **Verification method** — Gallery render and source review.
- **Result** — Partial.
- **Remaining gap** — Host must verify registration, domain, HTTPS, wording and brand rights.

</details>

### Structure, language and alternatives

<details>
<summary>Meaningful alternatives and structure</summary>

- **Source reference** — [WCAG 1.1.1](https://dga.gov.sa/sites/default/files/2024-05/Guideline%20For%20Web%20Accessibility%20of%20Digital%20Channels%20Content%20to%20Serve%20People%20with%20Disabilities%20and%20the%20Elderly-V2.0_0.pdf#page=18), 1.3.1 and [4.1.2](https://dga.gov.sa/sites/default/files/2024-05/Guideline%20For%20Web%20Accessibility%20of%20Digital%20Channels%20Content%20to%20Serve%20People%20with%20Disabilities%20and%20the%20Elderly-V2.0_0.pdf#page=154).
- **Applicable components** — All components, especially charts, avatars, icons, tables and navigation.
- **Implementation** — Decorative icons are hidden. Charts expose a data table. Tables have headers, controls have names and regions have labels.
- **Verification method** — axe, gallery and [accessible-name checks for 14 roles](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/semantics.mjs).
- **Result** — 644 named roles in Chromium across eight configurations.
- **Remaining gap** — Inspect names, heading hierarchy and real-content reading order with a screen reader.

</details>

<details>
<summary>Language and reading order</summary>

- **Source reference** — WCAG 1.3.2, [3.1.1](https://dga.gov.sa/sites/default/files/2024-05/Guideline%20For%20Web%20Accessibility%20of%20Digital%20Channels%20Content%20to%20Serve%20People%20with%20Disabilities%20and%20the%20Elderly-V2.0_0.pdf#page=114) and 3.1.2.
- **Applicable components** — All components.
- **Implementation** — Localized labels and date segments, logical CSS, Arabic RTL and English LTR.
- **Verification method** — Arabic and English renders in both themes.
- **Result** — Sampled.
- **Remaining gap** — Check inline language changes, identifiers, email and number pronunciation, plus browser-specific editing.

</details>

### Contrast and responsive behavior

<details>
<summary>Text, controls and independent meaning</summary>

- **Source reference** — [WCAG 1.4.3](https://www.w3.org/TR/WCAG22/#contrast-minimum), 1.4.1 and 1.4.11, including [DGA page 43](https://dga.gov.sa/sites/default/files/2024-05/Guideline%20For%20Web%20Accessibility%20of%20Digital%20Channels%20Content%20to%20Serve%20People%20with%20Disabilities%20and%20the%20Elderly-V2.0_0.pdf#page=43).
- **Applicable components** — All components, especially fields, sidebar, alerts and charts.
- **Implementation** — Higher contrast for dark placeholders and slider value, stronger active link, text statuses and a chart data table.
- **Verification method** — axe previews, [116 measured foregrounds](migration-progress.md#visual-comparison), 90 nested-provider checks per engine, increased contrast and forced colors.
- **Result** — All six reviewed roles meet the 4.5:1 requirement.
- **Remaining gap** — Measure borders, focus, disabled presentation, chart series, overlays and every custom palette. Ensure labels do not rely on color alone.

</details>

<details>
<summary>Resize, reflow and text spacing</summary>

- **Source reference** — WCAG 1.4.4, [1.4.10](https://dga.gov.sa/sites/default/files/2024-05/Guideline%20For%20Web%20Accessibility%20of%20Digital%20Channels%20Content%20to%20Serve%20People%20with%20Disabilities%20and%20the%20Elderly-V2.0_0.pdf#page=53) and [1.4.12](https://dga.gov.sa/sites/default/files/2024-05/Guideline%20For%20Web%20Accessibility%20of%20Digital%20Channels%20Content%20to%20Serve%20People%20with%20Disabilities%20and%20the%20Elderly-V2.0_0.pdf#page=56).
- **Applicable components** — All components.
- **Implementation** — Flexible containers, horizontally scrollable data, an accessible table wrapper and visible chart data in forced colors.
- **Verification method** — 320 CSS pixels with 1.5 line height, 2em paragraph spacing, .12em letter spacing and .16em word spacing, plus [equivalent zoom and 200% root-text checks](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/resize.mjs).
- **Result** — 840 narrow and 840 resize and ARIA checks passed.
- **Remaining gap** — Verify actual 200% text zoom and 400% browser zoom in portrait and landscape, including clipped or scrolled content.

</details>

### Keyboard, pointer and motion

<details>
<summary>Keyboard, focus, visibility and Escape</summary>

- **Source reference** — [WCAG 2.1.1](https://www.w3.org/TR/WCAG22/#keyboard), 2.1.2, 2.4.3, 2.4.7, [2.4.11](https://dga.gov.sa/sites/default/files/2024-05/Guideline%20For%20Web%20Accessibility%20of%20Digital%20Channels%20Content%20to%20Serve%20People%20with%20Disabilities%20and%20the%20Elderly-V2.0_0.pdf#page=94) and [1.4.13](https://dga.gov.sa/sites/default/files/2024-05/Guideline%20For%20Web%20Accessibility%20of%20Digital%20Channels%20Content%20to%20Serve%20People%20with%20Disabilities%20and%20the%20Elderly-V2.0_0.pdf#page=57).
- **Applicable components** — All interactive controls, especially dialogs, drawers, command, menus, select, tabs, calendars and tooltips.
- **Implementation** — Native controls, focus management, hoverable tooltips, Escape, arrow-key interaction and visible focus outlines.
- **Verification method** — Playwright controls, [nested overlays](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/overlays.mjs), [field events](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/field-events.mjs) and [forward and reverse traversal](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/semantics.mjs).
- **Result** — Selected modal and nonmodal interactions passed, with 1,320 Chromium catalog keyboard stops.
- **Remaining gap** — Complete every flow by keyboard alone, including reverse tabbing, nested overlays, hidden focus, sticky headers, hover dismissal, touch and voice input.

</details>

<details>
<summary>Pointer access and minimum target</summary>

- **Source reference** — WCAG 2.5.3, [2.5.7](https://dga.gov.sa/sites/default/files/2024-05/Guideline%20For%20Web%20Accessibility%20of%20Digital%20Channels%20Content%20to%20Serve%20People%20with%20Disabilities%20and%20the%20Elderly-V2.0_0.pdf#page=110) and [2.5.8](https://dga.gov.sa/sites/default/files/2024-05/Guideline%20For%20Web%20Accessibility%20of%20Digital%20Channels%20Content%20to%20Serve%20People%20with%20Disabilities%20and%20the%20Elderly-V2.0_0.pdf#page=111).
- **Applicable components** — Buttons, pagination, OTP, slider, rating, carousel, icons and row actions.
- **Implementation** — Native activation, visible labels, selection and non-swipe alternatives.
- **Verification method** — [Size and spacing measurements](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/semantics.mjs), [slider track press and simulated touch](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/control-parity.mjs).
- **Result** — 628 Chromium targets. 112 used the [spacing exception](https://www.w3.org/WAI/WCAG22/Understanding/target-size-minimum.html).
- **Remaining gap** — Measure targets against 24 × 24 CSS pixels or a documented exception. Test non-drag alternatives on touch hardware.

</details>

<details>
<summary>Timing and motion</summary>

- **Source reference** — [WCAG 2.2.2](https://dga.gov.sa/sites/default/files/2024-05/Guideline%20For%20Web%20Accessibility%20of%20Digital%20Channels%20Content%20to%20Serve%20People%20with%20Disabilities%20and%20the%20Elderly-V2.0_0.pdf#page=69) and 2.3.1.
- **Applicable components** — Carousel, notifications, progress, spinner, skeleton, dialogs and navigation.
- **Implementation** — Reduced-motion CSS, a paused carousel under reduced motion and configurable toast timing.
- **Verification method** — Reduced-motion inspection and [toast hover, focus, visibility and timer checks](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/notifications.mjs).
- **Result** — Selected interactions passed.
- **Remaining gap** — Check autoplay, dismissal timing, persistent alternatives and pause behavior with real content.

</details>

### Forms and status

<details>
<summary>Inputs, errors, status and authentication</summary>

- **Source reference** — WCAG 1.3.5, 3.3.1–4, 3.3.7, [3.3.8](https://dga.gov.sa/sites/default/files/2024-05/Guideline%20For%20Web%20Accessibility%20of%20Digital%20Channels%20Content%20to%20Serve%20People%20with%20Disabilities%20and%20the%20Elderly-V2.0_0.pdf#page=149) and [4.1.3](https://dga.gov.sa/sites/default/files/2024-05/Guideline%20For%20Web%20Accessibility%20of%20Digital%20Channels%20Content%20to%20Serve%20People%20with%20Disabilities%20and%20the%20Elderly-V2.0_0.pdf#page=156).
- **Applicable components** — Forms, OTP, file upload, notifications and service wizard.
- **Implementation** — Labels, helper and error associations, live regions, server validation and state retention.
- **Verification method** — PHPUnit, Livewire and browser interactions including [invalid draft and submitted tag data](notifications-and-tags.md).
- **Result** — Sampled.
- **Remaining gap** — Verify announcements after morphs, password-manager and paste support, clear instructions, reversible operations and real authentication.

</details>

## Reproduce and release-review checklist

Run the [development commands](../CONTRIBUTING.md). The gallery includes PHP and Blade previews. The narrow test checks overflow and animation, while the [catalog comparison](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/catalog.mjs) measures foregrounds, placeholder opacity and painted backgrounds. The checks enforce 4.5:1 for normal text, including placeholders. A zero axe violation count cannot detect every clipping, overlap, color-only meaning, speech-order or timing issue.

The role and target checks run at 375 and 1280 CSS pixels in both languages and themes. The name test requires a nonempty accessible name. For targets smaller than 24 CSS pixels, the spacing test follows [the DGA page 112 illustration](https://dga.gov.sa/sites/default/files/2024-05/Guideline%20For%20Web%20Accessibility%20of%20Digital%20Channels%20Content%20to%20Serve%20People%20with%20Disabilities%20and%20the%20Elderly-V2.0_0.pdf#page=112). It uses DOM rectangles and treats a spatial slider as one control. It cannot establish spoken names or physical-device ease of use.

For each [component row](component-migration-matrix.md), test relevant variants and states in Arabic and English, both themes, with keyboard and touch. Repeat with NVDA and Firefox or Chrome, VoiceOver and Safari, and a mobile screen reader. Record device, OS, browser, assistive technology, state, expected result, actual result and issue owner. Include validation, cancellation, error recovery, skip links, landmarks, media alternatives and help placement.

## نطاق التحقق

اعتمدنا [سياسة هيئة الحكومة الرقمية](https://dga.gov.sa/en/digital-accessibility-policy) واستهدفنا المستوى AA من WCAG 2.2. شمل الفحص الآلي جميع المكونات في الاتجاهين والوضعين، مع اختبارات بعرض 320 بكسل وتباعد نص موسّع وألوان مفروضة. اجتازت العينات المقيسة الحد الأدنى 4.5:1. رُوجعت شجرة الوصول في سفاري، وبقي التحقق من نطق VoiceOver والتكبير وأهداف اللمس وجميع الحالات التفاعلية ومسارات التطبيق الفعلية. يجب أن تتحقق الجهة من بيانات الختم الرقمي وحقوق الهوية قبل الاستخدام. لا تُعد النتائج شهادة مطابقة.
