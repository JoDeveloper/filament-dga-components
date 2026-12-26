# Design tokens and typography

The package keeps the public custom property names from `@dev-dga/css` and `@dev-dga/tokens` 1.9.0. Every entry in the published `defaultTokens` map has a corresponding scoped CSS property. The production build checks all 318 names against the CSS before emitting assets. The count measures property coverage. It says nothing about component-level visual parity.

## Build and update

Run `npm ci` and `npm run build` from the repository root to reproduce the distribution. The Composer package includes the resulting files. Consumers publish them with `php artisan filament:assets`.

1. [fonts.mjs](../scripts/fonts.mjs) extracts the local WOFF2 subsets and copies their licenses. The stylesheet points to Filament’s published font paths.
2. [build.mjs](../scripts/build.mjs) reads the pinned CSS entry point and palette definitions with PostCSS. It replaces the document reset and global token selectors, preserves the component classes, cascade layers, media queries and keyframes, and checks for unexpected unscoped selectors.
3. The build checks the token names against the independently installed tokens package, combines the scoped rules with the Blade and panel adapters, and minifies the CSS. Vite bundles the Alpine data providers separately. There is no browser-side token conversion.
4. For an upstream release, run the project’s upstream comparison, review the changed palettes, selectors, responsive roles and assets, then update the two pinned versions together. Rebuild and compare the rendered specimens in both directions and modes. The build does not rewrite reviewed Blade or PHP source.

## Mapping

| Source groups | Published CSS | Behavior |
| --- | --- | --- |
| `colors`, `text` | `--ddga-color-*`, `--ddga-text-*` | Background, card, foreground, input, border, status and focus roles |
| `saGreen`, `brand`, `gray` | `--ddga-sa-*`, `--ddga-brand-*`, `--ddga-gray-*` | Twelve stops from 25 through 950, plus the Saudi flag color |
| `error`, `warning`, `success`, `info`, `gold`, `lavender` | `--ddga-{group}-{step}` | Full absolute palettes, including secondary accents |
| `alphaWhite`, `alphaBlack`, `alphaBrand`, `alphaStatus` | `--ddga-alpha-{family}-{step}` | Eleven steps for white, ink and brand, plus 10 and 20 for each status |
| `chart` | `--ddga-chart-1` through `--ddga-chart-6` | Series colors |
| `typography` | `--ddga-font-ar`, `--ddga-font-en`, `--ddga-font-mono`, `--ddga-font-{weight,size,line-height,tracking}-*` | Family stacks, fixed field type, display tracking and metrics |
| `typeRoles` | `--ddga-type-{role}-size`, `--ddga-type-{role}-line-height` | Twelve display and text roles |
| `spacing`, `spaceRoles` | `--ddga-space-*` | Fixed scale including half steps, plus section, content and icon gaps |
| `radius`, `shadows`, `blur` | `--ddga-radius-*`, `--ddga-shadow-*`, `--ddga-blur-*` | Corners, elevation and blur |
| `layout` | `--ddga-layout-*` | Maximum container width 80rem, paragraph width 45rem and named widths from 20rem to 120rem |
| `zIndex` | `--ddga-z-overlay`, `--ddga-z-modal`, `--ddga-z-popover`, `--ddga-z-toast` | 60, 61, 62 and 70. Native dialogs and popovers participate in the browser top layer. |

The primary role resolves to brand 600, initially Saudi green 600 (`#1B8354`). Hover and active use brand 700 and 900. Focus follows `--ddga-color-focus-ring`, which references primary text. Dark mode supplies 28 semantic overrides, including surfaces, ink, status text and shadows. Component-specific states and sizes remain in the distributed component rules. The source expresses motion and many border and icon dimensions locally. The build preserves those declarations. The Blade adapter also suppresses animation and transition duration under reduced motion.

The two responsive role queries replace 28 values below 960px and again below 600px. These differ from the separate exported utility breakpoints of 640, 768, 1024, 1280 and 1536px. No global Tailwind theme, grid, preflight or breakpoint is installed. For a Tailwind 4 theme, map only the roles the host uses.

```css
@theme inline {
    --color-service-brand: var(--ddga-color-primary);
    --color-service-ink: var(--ddga-text-primary);
    --radius-service: var(--ddga-radius-md);
}
```

## Scoping and overrides

Standalone components use `.dga`. Native Filament wrappers opt in with `.dga-theme` and panel shell styling uses `.dga-full`. The document root and body receive no unconditional reset. Filament’s `.dark` class and an ancestor with `data-theme="dark"` both activate dark rules. Dark component rules use CSS `@scope` to stop at an explicit light provider. A nested dark provider can opt in again. The [provider tests](../tests/Browser/themes.mjs) toggle the outer mode and check control colors, direction and content outside the package.

The [contrast measurements](migration-progress.md#visual-comparison) explain the foreground choices for dark fields, commands, slider values and active links. The base dark field prompt uses a 50% mix of opaque white and the background token. Resolving the color once prevents overlapping Arabic glyphs from accumulating opacity. With increased contrast requested, prompts and slider values use the primary text role.

Use a named palette to switch the entire ramp. The supported names are `sa-green`, `gray`, `error`, `warning`, `success`, `info`, `gold` and `lavender`.

```blade
<x-dga::dga-provider locale="ar" dir="rtl" mode="dark" :theme="['primary' => 'lavender']">
    <x-dga::button>إرسال الطلب</x-dga::button>
</x-dga::dga-provider>
```

The single-d aliases `--dga-brand-25` through `--dga-brand-950` and `--dga-brand-foreground` inherit through nested components. Each root binds its local double-d upstream properties to these aliases. An omitted stop retains the upstream default. A single custom hex value changes only stop 600. Supply a complete palette for consistent interactive states and check text contrast in each state.

```css
.service-brand {
    --dga-brand-600: #1b8354;
    --dga-brand-700: #166a45;
    --dga-brand-foreground: #fff;
}
```

The Arabic and English stacks both start with IBM Plex Sans Arabic. The local Arabic and Latin subsets cover weights 400, 500, 600 and 700. IBM Plex Mono includes the Latin 400 subset for code. Noto Sans Arabic, Inter, generic sans-serif and monospace appear in the source fallback stacks. The package makes no requests to third-party font services. See the [Arabic font license](../licenses/ibm-plex-sans-arabic.txt) and [monospace license](../licenses/ibm-plex-mono.txt).

## تخصيص رموز التصميم

تحتفظ الحزمة بأسماء متغيرات CSS الأصلية وعددها 318. يراجع أمر البناء `npm run build` تطابق الأسماء مع حزمة الرموز، ويستخرج الخطوط المحلية. بعد التثبيت انشر الأصول بالأمر `php artisan filament:assets`.

لتغيير الهوية البصرية استخدم الغلاف الموضح أعلاه واضبط `theme` على لوحة الألوان المناسبة. يمكن تخصيص الدرجات عبر المتغيرات التي تبدأ بـ `--dga-brand-`. تغيير الدرجة 600 وحدها لا يغيّر درجات التحويم والضغط. تحقق من التباين في الوضعين الفاتح والداكن بعد التخصيص. يرث المكوّن اتجاه الصفحة ما لم تحدد الاتجاه في الغلاف، ولا يغيّر لغة التطبيق أو اتجاهه العام.
