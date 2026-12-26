# Design tokens and typography · رموز التصميم والخطوط

[Documentation home](README.md) · [Architecture](architecture.md) · [Accessibility review](accessibility.md)

> **Unofficial community project.** The package is independent of Saudi Arabia’s
> Digital Government Authority (DGA). It is not issued, maintained, endorsed or
> certified by DGA.
>
> **مشروع مستقل غير رسمي.** لا تتبع هذه الحزمة هيئة الحكومة الرقمية السعودية،
> ولم تصدرها الهيئة أو تعتمدها ولا تتولى صيانتها.

The package preserves the public custom-property names from `@dev-dga/css` and
`@dev-dga/tokens` 1.9.0. The build checks 318 published token names before it
emits CSS. That count proves token coverage. It does not prove component-level
visual parity.

## Use tokens in an application

Use the provider for a local palette, direction and mode. Keep application tokens
semantic so a light or dark mode can change the value without changing markup.

```blade
<x-dga::dga-provider
    locale="ar"
    dir="rtl"
    mode="dark"
    :theme="['primary' => 'lavender']"
>
    <x-dga::button>إرسال الطلب</x-dga::button>
</x-dga::dga-provider>
```

For a Tailwind 4 theme, map only the roles the host uses.

```css
@theme inline {
    --color-service-brand: var(--ddga-color-primary);
    --color-service-ink: var(--ddga-text-primary);
    --radius-service: var(--ddga-radius-md);
}
```

## Token groups

**Surfaces, text, inputs, borders, status and focus**

`colors`, `text` → `--ddga-color-*`, `--ddga-text-*`

**Stops 25–950 and Saudi flag color**

`saGreen`, `brand`, `gray` → `--ddga-sa-*`, `--ddga-brand-*`, `--ddga-gray-*`

**Absolute status and accent palettes**

`error`, `warning`, `success`, `info`, `gold`, `lavender` → `--ddga-{group}-{step}`

**White, ink, brand and status transparency**

`alphaWhite`, `alphaBlack`, `alphaBrand`, `alphaStatus` → `--ddga-alpha-{family}-{step}`

**Data-series colors**

`chart` → `--ddga-chart-1` through `--ddga-chart-6`

**Families, weights, sizes, line height and tracking**

`typography` → `--ddga-font-*`

**Twelve display and text roles**

`typeRoles` → `--ddga-type-{role}-*`

**Scale, section, content and icon gaps**

`spacing`, `spaceRoles` → `--ddga-space-*`

**Corners, elevation and blur**

`radius`, `shadows`, `blur` → `--ddga-radius-*`, `--ddga-shadow-*`, `--ddga-blur-*`

**Container, paragraph and named widths**

`layout` → `--ddga-layout-*`

**60, 61, 62 and 70**

`zIndex` → `--ddga-z-overlay`, `--ddga-z-modal`, `--ddga-z-popover`, `--ddga-z-toast`

The primary role starts at brand 600 (`#1B8354`). Hover and active use brand 700
and 900. Focus uses `--ddga-color-focus-ring`, which references primary text.
Dark mode supplies 28 semantic overrides for surfaces, ink, status text and
shadows. Component state and size tokens remain in the distributed component
rules.

## Responsive and motion rules

Two responsive role queries replace 28 values below 960px and below 600px. These
are separate from exported utility breakpoints at 640, 768, 1024, 1280 and
1536px. The package installs no global Tailwind theme, grid, preflight or
breakpoint. Blade adapters honor reduced-motion preferences by suppressing
animation and transition duration.

## Scope an override safely

Standalone components use `.dga`. Native Filament wrappers opt into `.dga-theme`,
and full panel shell styling uses `.dga-full`. The package applies no unconditional
document reset. Filament’s `.dark` class and `data-theme="dark"` activate dark
rules. CSS scope prevents a light provider from inheriting dark rules from an
ancestor, while a nested dark provider can opt in again.

Use a named palette for a complete ramp. Supported names are `sa-green`, `gray`,
`error`, `warning`, `success`, `info`, `gold` and `lavender`.

```css
.service-brand {
    --dga-brand-600: #1b8354;
    --dga-brand-700: #166a45;
    --dga-brand-foreground: #fff;
}
```

The aliases `--dga-brand-25` through `--dga-brand-950` and
`--dga-brand-foreground` inherit through nested components. An omitted stop keeps
the upstream default. A single custom hex value changes only stop 600. Supply a
complete ramp for consistent hover, active and disabled states, then check text
contrast in light and dark modes.

The [provider tests](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/themes.mjs) toggle nested modes and check
direction, control colors and content outside the package. The [contrast evidence](migration-progress.md#visual-comparison)
documents the six measured foreground adjustments for fields, commands, sliders
and active links.

## Typography and fonts

Arabic and English stacks start with IBM Plex Sans Arabic. Local Arabic and Latin
subsets cover weights 400, 500, 600 and 700. IBM Plex Mono provides the Latin 400
subset for code. Noto Sans Arabic, Inter, generic sans-serif and monospace are
fallbacks from the source stacks. The package makes no requests to third-party
font services.

See the [Arabic font license](../licenses/ibm-plex-sans-arabic.txt) and
[monospace license](../licenses/ibm-plex-mono.txt).

## Rebuild the published assets

Run these commands from the repository root when changing a source token or
upgrading the pinned upstream packages.

```sh
npm ci
npm run build
php artisan filament:assets
```

The build pipeline extracts local fonts, reads pinned CSS and palette definitions,
preserves component classes, cascade layers, media queries and keyframes, checks
for unexpected unscoped selectors, validates token names, then minifies CSS. Vite
bundles Alpine providers separately. There is no browser-side token conversion.

Review changed palettes, selectors, responsive roles and assets before updating
the pinned versions. Rebuild and compare rendered specimens in both directions
and modes. The build does not rewrite reviewed PHP, Blade or translations.

## تخصيص رموز التصميم

تحتفظ الحزمة بأسماء الخصائص الأصلية وعددها 318، ويتحقق أمر البناء من تطابقها
مع حزم الرموز ويستخرج الخطوط المحلية. بعد التثبيت انشر الأصول بالأمر
`php artisan filament:assets`.

استخدم `dga-provider` لتحديد لوحة الألوان والاتجاه والوضع ضمن نطاق محلي. تبدأ
الهوية الافتراضية من الأخضر السعودي. عند تخصيص `--dga-brand-*` وفّر الدرجات
المستخدمة في الحالات التفاعلية وتحقق من تباين النص في الوضعين الفاتح والداكن.

يرث المكوّن الاتجاه من الصفحة ما لم يحدد الغلاف اتجاهًا محليًا. لا يغير
`locale` لغة التطبيق العامة. تأتي الخطوط محليًا ولا ترسل طلبات إلى خدمات خطوط
خارجية. احتفظ بإشعارات تراخيص الخطوط عند إعادة التوزيع.
