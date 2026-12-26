# Design tokens and typography

[Documentation](README.md) / [Component guide](components.md)

Use semantic DGA tokens for palette, typography, spacing, responsive behavior and dark mode without changing component markup.

## Apply a theme to one section

Use a provider for a local palette, direction and mode.

```blade
<x-dga::dga-provider
    locale="en"
    dir="ltr"
    mode="dark"
    :theme="['primary' => 'lavender']"
>
    <x-dga::button>Submit request</x-dga::button>
</x-dga::dga-provider>
```

For a Tailwind 4 theme, map only the semantic roles the host uses.

```css
@theme inline {
    --color-service-brand: var(--ddga-color-primary);
    --color-service-ink: var(--ddga-text-primary);
    --radius-service: var(--ddga-radius-md);
}
```

## Published token groups

The package preserves the public property names from `@dev-dga/css` and
`@dev-dga/tokens` 1.9.0. The build checks all 318 names before it emits CSS.
That count proves token coverage. It does not prove component-level visual parity.

| Source group | Published properties | Use |
| --- | --- | --- |
| `colors`, `text` | `--ddga-color-*`, `--ddga-text-*` | Surfaces, text, inputs, borders, status and focus |
| `saGreen`, `brand`, `gray` | `--ddga-sa-*`, `--ddga-brand-*`, `--ddga-gray-*` | Stops 25–950 and Saudi flag color |
| `error`, `warning`, `success`, `info`, `gold`, `lavender` | `--ddga-{group}-{step}` | Status and accent palettes |
| `alphaWhite`, `alphaBlack`, `alphaBrand`, `alphaStatus` | `--ddga-alpha-{family}-{step}` | White, ink, brand and status transparency |
| `chart` | `--ddga-chart-1` through `--ddga-chart-6` | Data-series colors |
| `typography` | `--ddga-font-*` | Families, weights, sizes, line height and tracking |
| `typeRoles` | `--ddga-type-{role}-*` | Twelve display and text roles |
| `spacing`, `spaceRoles` | `--ddga-space-*` | Scale, section, content and icon gaps |
| `radius`, `shadows`, `blur` | `--ddga-radius-*`, `--ddga-shadow-*`, `--ddga-blur-*` | Corners, elevation and blur |
| `layout` | `--ddga-layout-*` | Container, paragraph and named widths |
| `zIndex` | `--ddga-z-overlay`, `--ddga-z-modal`, `--ddga-z-popover`, `--ddga-z-toast` | 60, 61, 62 and 70 |

The primary role starts at brand 600 (`#1B8354`). Hover and active use brand 700
and 900. Focus uses `--ddga-color-focus-ring`, which references primary text.
Dark mode supplies 28 semantic overrides for surfaces, ink, status text and
shadows. Component state and size tokens remain in the distributed component
rules.

## Scope and override tokens

Standalone components use `.dga`. Native Filament wrappers opt into `.dga-theme`,
and full panel shell styling uses `.dga-full`. The package applies no unconditional
document reset. Filament’s `.dark` state and `data-theme="dark"` activate dark
rules. CSS scope prevents a light provider from inheriting dark rules from an
ancestor, while a nested dark provider can opt in again.

Supported named palettes are `sa-green`, `gray`, `error`, `warning`, `success`,
`info`, `gold` and `lavender`.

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
complete ramp for consistent hover, active and disabled states. Check text
contrast in light and dark modes after every override.

The [provider tests](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Browser/themes.mjs) toggle nested modes and check
direction, control colors and content outside the package. The [contrast evidence](migration-progress.md#visual-comparison)
documents the six measured foreground adjustments for fields, commands, sliders
and active links.

## Responsive and motion rules

Two responsive role queries replace 28 values below 960px and below 600px. These
are separate from exported utility breakpoints at 640, 768, 1024, 1280 and
1536px. The package installs no global Tailwind theme, grid, preflight or
breakpoint. Blade adapters honor reduced-motion preferences by suppressing
animation and transition duration.

## Typography and fonts

Arabic and English stacks start with IBM Plex Sans Arabic. Local Arabic and Latin
subsets cover weights 400, 500, 600 and 700. IBM Plex Mono provides the Latin 400
subset for code. Noto Sans Arabic, Inter, generic sans-serif and monospace are
fallbacks from the source stacks. The package makes no requests to third-party
font services.

See the [Arabic font license](../licenses/ibm-plex-sans-arabic.txt) and
[monospace license](../licenses/ibm-plex-mono.txt).

## Rebuild published assets

Run these commands from the repository root when changing a token or upgrading
the pinned upstream packages.

```sh
npm ci
npm run build
php artisan filament:assets
```

The build extracts local fonts, reads pinned CSS and palette definitions,
preserves component classes, cascade layers, media queries and keyframes, checks
for unexpected unscoped selectors, validates token names and minifies CSS. Vite
bundles Alpine providers separately. There is no browser-side token conversion.

Review changed palettes, selectors, responsive roles and assets before updating
the pinned versions. Rebuild and compare rendered specimens in both directions
and modes. The build does not rewrite reviewed PHP, Blade or translations.

<details>
<summary>العربية</summary>

للاستخدام بالعربية، ابدأ من [دليل التثبيت العربي](../README.ar.md) ثم اختر
[دليل المكوّنات العربي](components.ar.md). استخدم `dga-provider` لتحديد لوحة
الألوان والاتجاه والوضع ضمن نطاق محلي.

تحتفظ الحزمة بأسماء الخصائص الأصلية وعددها 318، ويتحقق أمر البناء من تطابقها
مع حزم الرموز ويستخرج الخطوط المحلية. بعد التثبيت انشر الأصول بالأمر
`php artisan filament:assets`.

تبدأ الهوية الافتراضية من الأخضر السعودي. عند تخصيص `--dga-brand-*` وفّر
الدرجات المستخدمة في الحالات التفاعلية وتحقق من تباين النص في الوضعين الفاتح
والداكن. يرث المكوّن الاتجاه من الصفحة ما لم يحدد الغلاف اتجاهًا محليًا.

تأتي الخطوط محليًا ولا ترسل طلبات إلى خدمات خطوط خارجية. احتفظ بإشعارات تراخيص
الخطوط عند إعادة التوزيع، وراجع [تقرير التحقق](migration-progress.md) بعد تغيير
الألوان أو الخطوط.

</details>

Unofficial community project. Independent of the Saudi Digital Government Authority.
