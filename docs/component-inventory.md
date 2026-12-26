# Component inventory

[Documentation](README.md) / [Component guide](components.md) / [العربية](component-inventory.ar.md)

The reviewed upstream contract for all 70 families. Each entry links to its PHP class, Blade view and working examples, then keeps source properties and implementation mappings in an expandable section.

> **Unofficial community project.** This package is independent of Saudi Arabia’s Digital Government Authority (DGA) and is not issued, maintained, endorsed or certified by it.

<details>
<summary>Scope and attribution</summary>

The source hub documents 65 families. The npm distribution adds Field, Footer, Header, SecondNavHeader and LogoPlaceholder, which brings this package inventory to 70. Compound exports such as TableCell, chart types and HelpIcon remain properties or convenience controls inside their family. Calendar is internal and DataTable is a Storybook recipe, so neither creates another family.

This inventory records component-specific and inherited properties, defaults, accessibility expectations, media rules, motion, design tokens and Laravel mappings. An unspecified default is inherited, computed or absent from the upstream declaration. A Blade prop mapping means the root Blade view declares that input. It does not certify equivalent React types, defaults or behavior in native Filament. Compound children use arrays, slots or nested schemas. A callback needs a DOM event or server handler. Display components do not create an independent Livewire instance.

See the [source hub](https://github.com/DevDhaif/dev-dga-hub/tree/5d598dc8ef3e77cbca5cf2326d6a96646943de66), [machine-readable catalog](https://github.com/JoDeveloper/filament-dga-components/blob/main/resources/catalog.json), [upstream snapshot](upstream.json), [migration matrix](component-migration-matrix.md), [PHP API](php-api.md) and [verification report](migration-progress.md).

</details>

## Browse by category

**Navigation** · [Accordion](#accordion) · [Breadcrumb](#breadcrumb) · [Carousel](#carousel) · [Collapsible](#collapsible) · [Pagination](#pagination) · [ProgressIndicator](#progress-indicator) · [ScrollArea](#scroll-area) · [Tabs](#tabs)

**Data display** · [AspectRatio](#aspect-ratio) · [Avatar](#avatar) · [Card](#card) · [CodeSnippet](#code-snippet) · [DescriptionList](#description-list) · [DigitalStamp](#digital-stamp) · [Divider](#divider) · [List](#list) · [Metric](#metric) · [Quote](#quote) · [SaudiRiyal](#saudi-riyal) · [StatusTag](#status-tag) · [StructuredList](#structured-list) · [Table](#table) · [Tag](#tag) · [Timeline](#timeline)

**Actions and buttons** · [Button](#button) · [ContentSwitcher](#content-switcher) · [FloatingButton](#floating-button) · [Link](#link) · [Toggle](#toggle)

**Data visualization** · [Charts](#charts)

**Form inputs** · [Checkbox](#checkbox) · [Chip](#chip) · [DatePicker](#date-picker) · [DateRangePicker](#date-range-picker) · [Dropdown](#dropdown) · [Field](#field) · [FileUpload](#file-upload) · [InputOTP](#input-otp) · [NumberInput](#number-input) · [Radio](#radio) · [Rating](#rating) · [SearchBox](#search-box) · [Select](#select) · [Slider](#slider) · [Switch](#switch) · [TagInput](#tag-input) · [TextInput](#text-input) · [Textarea](#textarea)

**Overlays** · [Command](#command) · [Drawer](#drawer) · [DropdownMenu](#dropdown-menu) · [Filtration](#filtration) · [Menubar](#menubar) · [Modal](#modal) · [Popover](#popover) · [SlideoutMenu](#slideout-menu)

**Feedback** · [EmptyState](#empty-state) · [InlineAlert](#inline-alert) · [Notification](#notification) · [NotificationToast](#notification-toast) · [Progress](#progress) · [Skeleton](#skeleton) · [Spinner](#spinner) · [Tooltip](#tooltip)

**App shell and utilities** · [DgaProvider](#dga-provider) · [Footer](#footer) · [Header](#header) · [LogoPlaceholder](#logo-placeholder) · [SecondNavHeader](#second-nav-header) · [Sidebar](#sidebar)


<a id="accordion"></a>

## Accordion

**Navigation** · `DgaAccordion` · base `DgaComponent` · Custom API

Accessible React accordion built on Radix with single or multiple open sections, collapsible mode, sizes, icon alignment, and a flush style. RTL ready.

### Accessibility and behavior

Each trigger is a button with `aria-expanded` and `aria-controls`, and each panel is a region named by its trigger. The arrow keys move between triggers and Home and End jump to the first and last.

Headings inside triggers keep the document outline usable. The chevron is decorative and flips with the open state.

[PHP and Blade examples](examples.md#accordion) · [View](../resources/views/components/accordion.blade.php) · [Class](../src/Components/DgaAccordion.php)

**Declared Blade inputs** · `orientation`, `id`, `items`, `type`, `value`, `defaultValue`, `collapsible`, `disabled`, `size`, `iconAlign`, `flush`, `label`, `title`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**أكورديون**

أكورديون متاح الوصول في React مبني على Radix، يفتح قسماً واحداً أو عدة أقسام، ويوفر الوضع القابل للطي، الأحجام، محاذاة الأيقونة، والنمط المسطح. جاهز للاتجاه العربي.

</div>

</details>

<details>
<summary>Source details and API properties (17)</summary>

- Dependencies
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `background-color .15s`
  - `transform .2s`
  - `.2s ease-out ddga-accordion-down`
  - `.2s ease-out ddga-accordion-up`
  - `none`
- Design tokens
  - `--ddga-color-focus-ring`
  - `--ddga-color-input`
  - `--ddga-color-secondary`
  - `--ddga-color-secondary-hover`
  - `--ddga-font-size-base`
  - `--ddga-font-weight-semibold`
  - `--ddga-gray-300`
  - `--ddga-gray-400`
  - `--ddga-gray-700`
  - `--ddga-space-12`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-space-6`
  - `--ddga-text-primary`

#### Accordion

- `size` · `"sm" | "md" | "lg"` · default `'lg'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `iconAlign` · `"trailing" | "leading"` · default `'trailing'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `flush` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `type *` · `"single"` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `value` · `string` · default unspecified
  The controlled stateful value of the accordion item whose content is expanded.
  Laravel mapping · Blade prop

- `defaultValue` · `string` · default unspecified
  The value of the item whose content is expanded when the accordion is initially rendered. Use
  `defaultValue` if you do not need to control the state of an accordion.
  Laravel mapping · Blade prop

- `onValueChange` · `(value: string) => void` · default unspecified
  The callback that fires when the state of the accordion changes.
  Laravel mapping · DOM event `dga-change`

- `collapsible` · `boolean` · default `false`
  Whether an accordion item can be collapsed after it has been opened.
  Laravel mapping · Blade prop

- `disabled` · `boolean` · default `false`
  Whether or not an accordion is disabled from user interaction.
  Laravel mapping · Blade prop

- `orientation` · `Orientation` · default `vertical`
  The layout in which the Accordion operates.
  Laravel mapping · Blade prop

- `dir` · `Direction` · default unspecified
  The language read direction.
  Laravel mapping · HTML attribute. Check target element.

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### AccordionContent

- `forceMount` · `true` · default unspecified
  Used to force mounting when more control is needed. Useful when controlling animation with React
  animation libraries.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### AccordionItem

- `disabled` · `boolean` · default `false`
  Whether or not an accordion item is disabled from user interaction.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `value *` · `string` · default unspecified
  A string value for the accordion item. All items within an accordion should use a unique value.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### AccordionTrigger

Element attributes and children.

</details>

<a id="aspect-ratio"></a>

## AspectRatio

**Data display** · `DgaAspectRatio` · base `DgaComponent` · Custom API

React aspect ratio container that locks children to a ratio such as 16/9, so images, maps, and embeds do not shift layout while loading.

### Accessibility and behavior

AspectRatio adds no semantics of its own. The media inside needs its own `alt` text or title.

Reserving space avoids layout shifts that disorient users with low vision or motion sensitivity.

[PHP and Blade examples](examples.md#aspect-ratio) · [View](../resources/views/components/aspect-ratio.blade.php) · [Class](../src/Components/DgaAspectRatio.php)

**Declared Blade inputs** · `ratio`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**نسبة الأبعاد**

حاوية نسبة أبعاد في React تثبت المحتوى على نسبة مثل 16/9، مما يمنع الصور، الخرائط، والتضمينات من إزاحة التخطيط أثناء التحميل.

</div>

</details>

<details>
<summary>Source details and API properties (2)</summary>

- Dependencies
  - `../../utils/cn`
  - `radix-ui`
- Media rules
  - `inherited`
- Motion
  - `none declared`
- Design tokens
  - `--ddga-aspect-ratio`

#### AspectRatio

- `ratio` · `string | number` · default `1`
  Width-to-height ratio, fed to the native CSS `aspect-ratio` property. Prefer the readable string form
  (`ratio="16/9"`) - it stays legible in the rendered DOM and is a true CSS `<ratio>`. The numeric form
  (`ratio={16 / 9}`) also works but JavaScript evaluates it to a float (`1.777…`), so the original intent
  is lost in dev tools. Default `1` (square).
  Laravel mapping · Blade prop

- `asChild` · `boolean` · default unspecified
  Render the ratio onto the single child element (e.g. an `<img>` / `<video>`) via Radix `Slot`, instead
  of wrapping it in a `<div>`. Avoids an extra wrapper around media.
  Laravel mapping · React composition or ref. Use a slot or template reference.

</details>

<a id="avatar"></a>

## Avatar

**Data display** · `DgaAvatar` · base `DgaComponent` · Custom API

React avatar with image, initials fallback, sizes, shapes, status dot, and stacked groups with +N overflow. Accessible names built in.

### Accessibility and behavior

Avatar exposes `role="img"` with an accessible name from the `alt` or fallback text. The status dot is decorative, so state the status in text nearby when it matters.

Groups announce the overflow count as text rather than only showing "+N" visually.

[PHP and Blade examples](examples.md#avatar) · [View](../resources/views/components/avatar.blade.php) · [Class](../src/Components/DgaAvatar.php)

**Declared Blade inputs** · `size`, `shape`, `status`, `statusLabel`, `colorScheme`, `border`, `src`, `alt`, `fallback`, `label`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**صورة رمزية**

صورة رمزية في React تدعم الصورة، بديل الأحرف الأولى، الأحجام، الأشكال، نقطة الحالة، والمجموعات المتراصة مع عداد فائض +N. الاسم المتاح الوصول مدمج.

</div>

</details>

<details>
<summary>Source details and API properties (15)</summary>

- Dependencies
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(forced-colors:active)`
- Motion
  - `none declared`
- Design tokens
  - `--ddga-alpha-black-20`
  - `--ddga-alpha-white-20`
  - `--ddga-avatar-font-size`
  - `--ddga-avatar-font-weight`
  - `--ddga-avatar-size`
  - `--ddga-color-background`
  - `--ddga-color-destructive`
  - `--ddga-color-muted`
  - `--ddga-color-success`
  - `--ddga-color-warning`
  - `--ddga-error-100`
  - `--ddga-error-200`
  - `--ddga-error-700`
  - `--ddga-error-900`
  - `--ddga-font-size-2xs`
  - `--ddga-font-size-base`
  - `--ddga-font-size-display-md`
  - `--ddga-font-size-display-sm`
  - `--ddga-font-size-sm`
  - `--ddga-font-size-xl`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-bold`
  - `--ddga-font-weight-medium`
  - `--ddga-font-weight-regular`
  - `--ddga-font-weight-semibold`
  - `--ddga-gray-100`
  - `--ddga-gray-200`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-gray-700`
  - `--ddga-gray-800`
  - `--ddga-info-100`
  - `--ddga-info-200`
  - `--ddga-info-700`
  - `--ddga-info-900`
  - `--ddga-radius-full`
  - `--ddga-radius-md`
  - `--ddga-radius-sm`
  - `--ddga-sa-100`
  - `--ddga-sa-200`
  - `--ddga-sa-800`
  - `--ddga-sa-900`
  - `--ddga-success-100`
  - `--ddga-success-200`
  - `--ddga-success-700`
  - `--ddga-success-900`
  - `--ddga-warning-100`
  - `--ddga-warning-200`
  - `--ddga-warning-700`
  - `--ddga-warning-900`

#### Avatar

- `size` · `"sm" | "md" | "lg" | "xs" | "xl" | "2xl" | "3xl"` · default `'md'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `shape` · `"circle" | "square"` · default `'circle'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `status` · `AvatarStatus` · default unspecified
  Presence indicator rendered in the bottom-{end} corner. The color tracks the status (online → success,
  busy → destructive, away → warning, offline → muted). Position flips in RTL automatically via logical
  props.
  Laravel mapping · Blade prop

- `statusLabel` · `string` · default unspecified
  Accessible label for the status indicator. Defaults to the status value (e.g. "online"). Pass a
  localized string for non-English UIs.
  Laravel mapping · Blade prop

- `border` · `boolean` · default unspecified
  SDGA "Border": a 20% ink ring inside the edge (1px; 2px at `3xl`).
  Laravel mapping · Blade prop

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### AvatarFallback

- `colorScheme` · `"primary" | "secondary" | "destructive" | "default" | "success" | "warning" | "info"` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `delayMs` · `number` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### AvatarGroup

- `max` · `number` · default unspecified
  Cap the number of visible Avatars. Excess children are collapsed into a trailing "+N" chip. When unset,
  every child is rendered.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `size` · `"sm" | "md" | "lg" | "xs" | "xl" | "2xl" | "3xl"` · default `'md'`
  Size cascaded to each child Avatar that doesn't already set its own size.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `shape` · `"circle" | "square"` · default `'circle'`
  Shape cascaded to each child Avatar that doesn't already set its own shape.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `overflowLabel` · `(count: number) => string` · default unspecified
  Accessible label for the "+N" overflow chip. Defaults to `"N more"` - pass a localized builder for
  non-English UIs.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### AvatarImage

- `onLoadingStatusChange` · `(status: ImageLoadingStatus) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

</details>

<a id="breadcrumb"></a>

## Breadcrumb

**Navigation** · `DgaBreadcrumb` · base `DgaComponent` · Custom API

Accessible React breadcrumb trail with links, a current page, custom separators, and collapsing of the middle items. Uses a nav landmark and aria-current.

### Accessibility and behavior

Breadcrumb renders a `<nav>` with an `aria-label` and an ordered list, so it is exposed as a landmark. The current page carries `aria-current="page"`, and separators are hidden from assistive technology.

The ellipsis for collapsed items is a button that reveals the hidden links.

[PHP and Blade examples](examples.md#breadcrumb) · [View](../resources/views/components/breadcrumb.blade.php) · [Class](../src/Components/DgaBreadcrumb.php)

**Declared Blade inputs** · `items`, `size`, `separator`, `label`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**مسار تنقل**

مسار تنقل متاح الوصول في React يدعم الروابط، الصفحة الحالية، الفواصل المخصصة، وطي العناصر الوسطى. يستخدم معلم nav وaria-current.

</div>

</details>

<details>
<summary>Source details and API properties (4)</summary>

- Dependencies
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `color .15s`
  - `none`
- Design tokens
  - `--ddga-alpha-white-50`
  - `--ddga-color-ring`
  - `--ddga-font-size-sm`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-regular`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-radius-sm`
  - `--ddga-space-1`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`
  - `--ddga-text-tertiary`

#### Breadcrumb

- `size` · `"sm" | "md"` · default `'md'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

#### BreadcrumbEllipsis

Element attributes and children.

#### BreadcrumbEllipsisTrigger

Element attributes and children.

#### BreadcrumbItem

Element attributes and children.

#### BreadcrumbLink

- `asChild` · `boolean` · default unspecified
  Render as the consumer element (e.g., a router Link) via Radix Slot.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### BreadcrumbList

Element attributes and children.

#### BreadcrumbPage

- `asChild` · `boolean` · default unspecified
  Render as the consumer element (e.g., a heading) via Radix Slot.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### BreadcrumbSeparator

- `children` · `react.ReactNode` · default unspecified
  Override the default ChevronRight icon with custom content (e.g., `/`, `·`, or your own SVG). The
  wrapper itself stays `aria-hidden` since separators are decorative - the visited-state structure is
  conveyed via the `<ol>` + `aria-current` semantics, not the separator glyph.
  Laravel mapping · Slot or schema

</details>

<a id="button"></a>

## Button

**Actions & buttons** · `DgaButton` · base `DgaAction` · Extension API

Accessible React button for Saudi government platforms: nine variants, sizes, icons, a loading state, and asChild for router links. RTL and dark ready.

### Accessibility and behavior

Button renders a native `<button>`, so focus, Enter, and Space work without extra wiring. While `loading` is set, the button exposes `aria-busy` and ignores clicks.

Icon-only buttons need an `aria-label`, because the icon alone gives screen readers nothing to announce. In `asChild` mode the disabled state uses `aria-disabled` and removes the element from the tab order; you must still block the underlying action yourself. A visible focus ring shows in light and dark mode.

[PHP and Blade examples](examples.md#button) · [View](../resources/views/components/button.blade.php) · [Class](../src/Components/DgaButton.php)

**Declared Blade inputs** · `variant`, `size`, `fullWidth`, `onColor`, `iconFlip`, `startIcon`, `endIcon`, `disabled`, `loading`, `type`, `href`, `label`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**زر**

زر React متاح الوصول للمنصات الحكومية السعودية: تسعة أنماط، أحجام، أيقونات، حالة تحميل، وخاصية asChild لروابط التوجيه. جاهز للعربية والوضع الداكن.

</div>

</details>

<details>
<summary>Source details and API properties (9)</summary>

- Dependencies
  - `../../utils/cn`
  - `../Spinner`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `background-color .15s,border-color .15s,color .15s,opacity .15s`
  - `none`
- Design tokens
  - `--ddga-alpha-white-20`
  - `--ddga-alpha-white-30`
  - `--ddga-alpha-white-40`
  - `--ddga-alpha-white-60`
  - `--ddga-alpha-white-70`
  - `--ddga-alpha-white-80`
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-destructive`
  - `--ddga-color-destructive-foreground`
  - `--ddga-color-destructive-hover`
  - `--ddga-color-focus-ring`
  - `--ddga-color-foreground`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-color-primary`
  - `--ddga-color-primary-active`
  - `--ddga-color-primary-foreground`
  - `--ddga-color-primary-hover`
  - `--ddga-color-secondary`
  - `--ddga-color-secondary-foreground`
  - `--ddga-color-secondary-hover`
  - `--ddga-error-100`
  - `--ddga-error-200`
  - `--ddga-error-50`
  - `--ddga-error-800`
  - `--ddga-error-900`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-medium`
  - `--ddga-gray-200`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-gray-600`
  - `--ddga-gray-700`
  - `--ddga-gray-800`
  - `--ddga-gray-950`
  - `--ddga-radius-sm`
  - `--ddga-sa-800`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-text-error`

#### Button

- `variant` · `"primary" | "secondary" | "black" | "outline" | "ghost" | "destructive" | "destructive-outline" | "destructive-subtle" | "destructive-ghost"` · default `'primary'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `size` · `"sm" | "md" | "lg" | "icon" | "icon-md" | "icon-sm" | "icon-xs"` · default `'md'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `fullWidth` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `onColor` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `loading` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `startIcon` · `react.ReactNode` · default unspecified
  Leading icon. For an icon-only button pass the glyph as `children` with an icon size and an
  `aria-label`.
  Laravel mapping · Blade prop

- `endIcon` · `react.ReactNode` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `iconFlip` · `boolean` · default unspecified
  Flip start/end icons horizontally in RTL (for chevrons, arrows, etc.)
  Laravel mapping · Blade prop

- `asChild` · `boolean` · default unspecified
  Render as the single child element instead of a `<button>`. Lets consumers compose Button with router
  links (`<Button asChild><Link href="…">…</Link></Button>`) without `<button><a>` invalid nesting. The
  `type` and native `disabled` attributes are dropped in this mode (they're meaningless on non-button
  elements) , the disabled visual + a11y state still works via `aria-disabled` + `tabIndex={-1}`.
  button.css matches on `[aria-disabled='true']` alongside `:disabled` so the styling applies on any
  element. While `disabled` or `loading`, clicks (and Enter, which fires a click on links) are blocked
  before the child's own handler runs, so a router link doesn't navigate.
  Laravel mapping · React composition or ref. Use a slot or template reference.

</details>

<a id="card"></a>

## Card

**Data display** · `DgaCard` · base `Section` · Extension API

Composable React card surface with image, icon, header, content, footer, and expandable sections. Selectable and interactive variants for dashboards and portals.

### Accessibility and behavior

A plain Card is a generic container with no role. Interactive cards expose `role="button"` and respond to Enter, and selectable cards expose `role="checkbox"` with `aria-checked`. Expandable content links its trigger with `aria-expanded` and `aria-controls`.

Give the card a heading through `CardTitle` so screen reader users can navigate by headings.

[PHP and Blade examples](examples.md#card) · [View](../resources/views/components/card.blade.php) · [Class](../src/Components/DgaCard.php)

**Declared Blade inputs** · `variant`, `padding`, `orientation`, `align`, `interactive`, `disabled`, `selectable`, `selected`, `defaultSelected`, `expandable`, `expanded`, `defaultExpanded`, `expandLabel`, `heading`, `title`, `description`, `icon`, `featured`, `size`, `header`, `footer`, `image`, `details`, `minLines`, `clamp`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**بطاقة**

سطح بطاقة مركب في React يضم الصورة، الأيقونة، الرأس، المحتوى، التذييل، والأقسام القابلة للتوسيع. يوفر نمطاً قابلاً للاختيار وآخر تفاعلياً للوحات التحكم والبوابات.

</div>

</details>

<details>
<summary>Source details and API properties (25)</summary>

- Dependencies
  - `../../internal/icons`
  - `../../utils/cn`
  - `../Button`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `background-color .15s,box-shadow .15s,border-color .15s`
  - `transform .15s`
  - `none`
- Design tokens
  - `--ddga-card-description-clamp`
  - `--ddga-card-description-min-lines`
  - `--ddga-card-gap`
  - `--ddga-card-image-aspect`
  - `--ddga-card-image-block-size`
  - `--ddga-card-padding`
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-card`
  - `--ddga-color-card-foreground`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-color-muted-foreground`
  - `--ddga-color-primary`
  - `--ddga-color-primary-foreground`
  - `--ddga-font-size-base`
  - `--ddga-font-size-lg`
  - `--ddga-font-weight-bold`
  - `--ddga-font-weight-regular`
  - `--ddga-gray-100`
  - `--ddga-gray-200`
  - `--ddga-gray-400`
  - `--ddga-gray-50`
  - `--ddga-gray-500`
  - `--ddga-gray-800`
  - `--ddga-radius-full`
  - `--ddga-radius-lg`
  - `--ddga-radius-md`
  - `--ddga-radius-xs`
  - `--ddga-sa-50`
  - `--ddga-sa-500`
  - `--ddga-sa-600`
  - `--ddga-sa-700`
  - `--ddga-shadow-lg`
  - `--ddga-shadow-md`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-space-6`
  - `--ddga-success-700`
  - `--ddga-text-brand`
  - `--ddga-text-primary`
  - `--ddga-text-success`

#### Card

- `variant` · `"outline" | "ghost" | "default" | "elevated" | "plain" | "filled" | "gradient"` · default `'default'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `padding` · `"sm" | "md" | "lg"` · default `'md'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `orientation` · `"vertical" | "horizontal"` · default `'vertical'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `interactive` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `align` · `"center" | "start"` · default `'start'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `asChild` · `boolean` · default unspecified
  Render as the single child element instead of a `<div>` (see Button).
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `disabled` · `boolean` · default unspecified
  DGA Disabled state - mutes the surface (gray-200 bg / gray-400 text + icon) and marks the card
  `aria-disabled`. Suppresses Selectable toggling.
  Laravel mapping · Blade prop

- `selectable` · `boolean` · default unspecified
  DGA Type=Selectable - the whole card becomes a checkbox (`role="checkbox"`, Space toggles) with a
  checkbox indicator at the top inline-end. Controlled via `selected` or uncontrolled via
  `defaultSelected`. Ignores `asChild`.
  Laravel mapping · Blade prop

- `selected` · `boolean` · default unspecified
  Controlled selected state (Selectable).
  Laravel mapping · Blade prop

- `defaultSelected` · `boolean` · default unspecified
  Uncontrolled initial selected state (Selectable).
  Laravel mapping · Blade prop

- `onSelectedChange` · `(selected: boolean) => void` · default unspecified
  Fires with the next selected value when the user toggles a Selectable card.
  Laravel mapping · DOM event `dga-change`

- `expandable` · `boolean` · default unspecified
  DGA Type=Expandable - renders a chevron toggle (icon-only Subtle button) at the bottom inline-end that
  shows/hides a `<CardExpandableContent>` region. Controlled via `expanded` or uncontrolled via
  `defaultExpanded`.
  Laravel mapping · Blade prop

- `expanded` · `boolean` · default unspecified
  Controlled expanded state (Expandable).
  Laravel mapping · Blade prop

- `defaultExpanded` · `boolean` · default unspecified
  Uncontrolled initial expanded state (Expandable).
  Laravel mapping · Blade prop

- `onExpandedChange` · `(expanded: boolean) => void` · default unspecified
  Fires with the next expanded value when the user toggles an Expandable card.
  Laravel mapping · DOM event `dga-expanded`

- `expandLabel` · `string` · default `'Toggle details'`
  Accessible label for the expand/collapse toggle. Default `'Toggle details'`.
  Laravel mapping · Blade prop

#### CardContent

Element attributes and children.

#### CardDescription

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `minLines` · `number` · default unspecified
  Reserve room for at least this many 24px lines so cards in a row keep one height (the SDGA mobile News
  card draws four).
  Laravel mapping · Compound child. See its parent configuration or slot.

- `clamp` · `number` · default unspecified
  Truncate after this many lines with an ellipsis.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### CardExpandableContent

Element attributes and children.

#### CardFooter

Element attributes and children.

#### CardHeader

Element attributes and children.

#### CardIcon

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `featured` · `boolean` · default unspecified
  Render the DGA Platforms Code "Featured Icon" treatment - a 48px brand-light circle around the glyph (vs
  the bare inline icon). Pair with the SDGA Card pattern (featured icon → title → content → footer).
  Laravel mapping · Compound child. See its parent configuration or slot.

- `size` · `"md" | "lg"` · default unspecified
  Featured circle size: `md` 48px / 24px glyph (default) · `lg` 56px / 28px glyph (stat tiles).
  Laravel mapping · Compound child. See its parent configuration or slot.

#### CardImage

- `aspectRatio` · `string` · default unspecified
  Aspect ratio of the image in vertical orientation (e.g. `'16/9'`, `'4/3'`, `'1/1'`). Default `'16/9'`,
  or `'auto'` when `blockSize` is set. Ignored in horizontal orientation, where the image fills the card's
  full height.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `blockSize` · `string | number` · default unspecified
  Fixed height in px or any CSS length (the SDGA image slot is 250 tall).
  Laravel mapping · Compound child. See its parent configuration or slot.

#### CardTitle

- `asChild` · `boolean` · default unspecified
  Override the heading element (e.g. render an `<h2>` or `<a>`).
  Laravel mapping · React composition or ref. Use a slot or template reference.

</details>

<a id="carousel"></a>

## Carousel

**Navigation** · `DgaCarousel` · base `DgaComponent` · Custom API

Accessible React carousel with arrows, dots, keyboard, swipe, and loop, using the carousel role pattern with live announcements. RTL-aware navigation.

### Accessibility and behavior

The carousel renders `role="region"` with `aria-roledescription="carousel"`, and each slide is a `role="group"` with a slide description. The left and right arrow keys move between slides, and Home and End jump to the ends. Inactive slides are marked inert, so hidden content is not focusable.

Slide changes are announced politely, previous and next have accessible names, and the current dot carries `aria-current`.

[PHP and Blade examples](examples.md#carousel) · [View](../resources/views/components/carousel.blade.php) · [Class](../src/Components/DgaCarousel.php)

**Declared Blade inputs** · `items`, `announce`, `index`, `defaultIndex`, `loop`, `controls`, `dotSize`, `arrowStyle`, `arrowSize`, `autoplay`, `autoplayInterval`, `swipe`, `slideSize`, `gap`, `arrowGap`, `arrowPlacement`, `align`, `flush`, `label`, `bare`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**معرض متحرك**

عرض شرائح متاح الوصول في React يدعم الأسهم، النقاط، لوحة المفاتيح، السحب، والتكرار، ويتبع نموذج الدور carousel مع إعلانات حية. تنقل يراعي الاتجاه من اليمين إلى اليسار.

</div>

</details>

<details>
<summary>Source details and API properties (21)</summary>

- Dependencies
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `transform .3s`
  - `background-color .15s`
  - `background-color .15s,color .15s`
  - `none`
- Design tokens
  - `--ddga-carousel-arrow-gap`
  - `--ddga-carousel-index`
  - `--ddga-carousel-page-size`
  - `--ddga-carousel-per-view`
  - `--ddga-carousel-slide-gap`
  - `--ddga-carousel-slide-size`
  - `--ddga-color-border`
  - `--ddga-color-muted`
  - `--ddga-color-primary`
  - `--ddga-color-primary-active`
  - `--ddga-color-primary-foreground`
  - `--ddga-color-primary-hover`
  - `--ddga-color-secondary`
  - `--ddga-color-secondary-hover`
  - `--ddga-gray-100`
  - `--ddga-gray-200`
  - `--ddga-gray-400`
  - `--ddga-radius-full`
  - `--ddga-radius-sm`
  - `--ddga-space-3`
  - `--ddga-space-6`
  - `--ddga-space-8`
  - `--ddga-text-primary`

#### Carousel

- `index` · `number` · default `0`
  Controlled active index (a slide, or a page when `slideSize` is set).
  Laravel mapping · Blade prop

- `defaultIndex` · `number` · default unspecified
  Uncontrolled initial index. Defaults to 0.
  Laravel mapping · Blade prop

- `onIndexChange` · `(index: number) => void` · default unspecified
  Fires with the new index on any navigation.
  Laravel mapping · DOM event `dga-index-change`

- `controls` · `"both" | "dots" | "arrows"` · default `'dots'`
  Which controls to lay out: dots below, arrows flanking, or both.
  Laravel mapping · Blade prop

- `loop` · `boolean` · default `false`
  Wrap past the ends instead of stopping.
  Laravel mapping · Blade prop

- `dotSize` · `DotSize` · default `'md'`
  Dot indicator diameter: `sm` 8 · `md` 12 · `lg` 16 px.
  Laravel mapping · Blade prop

- `arrowStyle` · `ArrowStyle` · default `'primary'`
  Arrow button style: filled green `primary`, transparent `subtle`, or the square gray `neutral` (SDGA
  Button Neutral).
  Laravel mapping · Blade prop

- `arrowSize` · `ArrowSize` · default `'lg'`
  Arrow button diameter: `sm` 32 · `md` 40 · `lg` 48 px.
  Laravel mapping · Blade prop

- `swipe` · `boolean` · default `true`
  Enable pointer/touch swipe to navigate. Defaults to true.
  Laravel mapping · Blade prop

- `autoplay` · `boolean` · default `false`
  Auto-advance (house extension; pauses on hover/focus + reduced-motion).
  Laravel mapping · Blade prop

- `autoplayInterval` · `number` · default `5000`
  Auto-advance interval in ms. Defaults to 5000.
  Laravel mapping · Blade prop

- `slideSize` · `string` · default unspecified
  Fixed inline size of every slide (any CSS length). Switches to page-based navigation: the viewport shows
  as many whole slides as fit, and arrows/dots move one page at a time. Without it, each slide fills the
  viewport.
  Laravel mapping · Blade prop

- `gap` · `string` · default unspecified
  Space between slides (any CSS length). Defaults to 0.
  Laravel mapping · Blade prop

- `align` · `"center" | "start"` · default `'start'`
  Where the active page sits when slides don't fill the viewport; `center` lets the neighbours peek at
  both edges.
  Laravel mapping · Blade prop

- `flush` · `boolean` · default unspecified
  Drop the SDGA shell padding (inline 24 / block 32) so the carousel sits flush in its container.
  Laravel mapping · Blade prop

- `arrowGap` · `string` · default unspecified
  Space between the arrows and the viewport (`flank`, SDGA 44px) or their inset from its edges (`overlay`,
  0).
  Laravel mapping · Blade prop

- `arrowPlacement` · `"overlay" | "flank"` · default `'flank'`
  `flank` (default) lays the arrows out beside the viewport; `overlay` floats them over its edges.
  Laravel mapping · Blade prop

- `announce` · `(index: number, count: number) => string` · default unspecified
  Builds the screen-reader announcement after navigation (a visually hidden status). Defaults to `Slide
  {n} of {m}`.
  Laravel mapping · Blade prop

#### CarouselDots

- `bare` · `boolean` · default unspecified
  Drop the pill padding (SDGA "Dots Only").
  Laravel mapping · Compound child. See its parent configuration or slot.

- `dotLabel` · `(index: number, count: number) => string` · default unspecified
  Build each dot's accessible label. Defaults to `Go to slide {n}`.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### CarouselNext

Element attributes and children.

#### CarouselPrevious

Element attributes and children.

#### CarouselSlide

- `index` · `number` · default `0`
  0-based position - injected by `CarouselViewport`.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### CarouselViewport

Element attributes and children.

</details>

<a id="charts"></a>

## Charts

**Data visualization** · `DgaCharts` · base `DgaComponent` · Custom API

Dependency-free React SVG charts using the DGA categorical palette: BarChart, LineChart, and PieChart, each with an accessible table fallback and RTL support.

### Accessibility and behavior

Each chart renders `role="img"` with an accessible name and a visually hidden data table, so screen reader users get the actual values.

Colors come from the DGA categorical scale, and legends use text labels, not color alone. Axes and labels follow the page direction in RTL.

[PHP and Blade examples](examples.md#charts) · [View](../resources/views/components/charts.blade.php) · [Class](../src/Components/DgaCharts.php)

**Declared Blade inputs** · `title`, `type`, `series`, `categories`, `data`, `donut`, `legend`, `size`, `palette`, `area`, `stacked`, `curve`, `yMax`, `width`, `height`, `xAxisLabel`, `yAxisLabel`, `dir`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**مخططات**

مخططات بيانية SVG في React بلا اعتماديات، تستخدم لوحة ألوان الهيئة الفئوية: BarChart، LineChart، وPieChart. لكل مخطط جدول بديل متاح الوصول ودعم للاتجاه العربي.

</div>

</details>

<details>
<summary>Source details and API properties (29)</summary>

- Dependencies
  - `../../providers/DgaContext`
  - `../../utils/cn`
  - `react`
- Media rules
  - `(forced-colors:active)`
- Motion
  - `none declared`
- Design tokens
  - `--ddga-charts-axis`
  - `--ddga-charts-grid`
  - `--ddga-font-size-sm`
  - `--ddga-gray-100`
  - `--ddga-gray-300`
  - `--ddga-gray-700`
  - `--ddga-gray-800`
  - `--ddga-radius-full`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-6`

#### BarChart

- `palette` · `Palette` · default `'categorical'`
  Colour set: DGA categorical (default) or the monochrome brand-green sequence.
  Laravel mapping · Blade prop

- `legend` · `boolean` · default `true`
  Show the legend.
  Laravel mapping · Blade prop

- `title` · `string` · default `'Pie chart'`
  Accessible name for the chart (also the data-table caption).
  Laravel mapping · Blade prop

- `series *` · `ChartSeries[]` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `categories *` · `string[]` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `xAxisLabel` · `string` · default unspecified
  X-axis title.
  Laravel mapping · Blade prop

- `yAxisLabel` · `string` · default unspecified
  Y-axis title (rotated).
  Laravel mapping · Blade prop

- `yMax` · `number` · default unspecified
  Force the Y-axis maximum (default: auto, rounded to a nice value).
  Laravel mapping · Blade prop

- `width` · `number` · default `520`
  viewBox width / height. Charts scale responsively to their container.
  Laravel mapping · Blade prop

- `height` · `number` · default `280`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `stacked` · `boolean` · default `true`
  Stack series into one column per category (default). `false` groups them side by side.
  Laravel mapping · Blade prop

#### LineChart

- `palette` · `Palette` · default `'categorical'`
  Colour set: DGA categorical (default) or the monochrome brand-green sequence.
  Laravel mapping · Blade prop

- `legend` · `boolean` · default `true`
  Show the legend.
  Laravel mapping · Blade prop

- `title` · `string` · default `'Pie chart'`
  Accessible name for the chart (also the data-table caption).
  Laravel mapping · Blade prop

- `series *` · `ChartSeries[]` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `categories *` · `string[]` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `xAxisLabel` · `string` · default unspecified
  X-axis title.
  Laravel mapping · Blade prop

- `yAxisLabel` · `string` · default unspecified
  Y-axis title (rotated).
  Laravel mapping · Blade prop

- `yMax` · `number` · default unspecified
  Force the Y-axis maximum (default: auto, rounded to a nice value).
  Laravel mapping · Blade prop

- `width` · `number` · default `520`
  viewBox width / height. Charts scale responsively to their container.
  Laravel mapping · Blade prop

- `height` · `number` · default `280`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `area` · `boolean` · default `true`
  Draw a soft area gradient under each line.
  Laravel mapping · Blade prop

- `curve` · `"linear" | "smooth"` · default `'smooth'`
  A smooth Catmull-Rom curve (SDGA "Gradual" default) or straight segments.
  Laravel mapping · Blade prop

#### PieChart

- `palette` · `Palette` · default `'categorical'`
  Colour set: DGA categorical (default) or the monochrome brand-green sequence.
  Laravel mapping · Blade prop

- `legend` · `boolean` · default `true`
  Show the legend.
  Laravel mapping · Blade prop

- `title` · `string` · default `'Pie chart'`
  Accessible name for the chart (also the data-table caption).
  Laravel mapping · Blade prop

- `data *` · `ChartSlice[]` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `donut` · `boolean` · default `false`
  Render a donut (50% hole) instead of a full pie.
  Laravel mapping · Blade prop

- `size` · `number` · default `240`
  Disk diameter in px.
  Laravel mapping · Blade prop

</details>

<a id="checkbox"></a>

## Checkbox

**Form inputs** · `DgaCheckbox` · base `Checkbox` · Extension API

Accessible React checkbox with label, helper text, error state, indeterminate mode, and three sizes. Built on Radix, wired for forms, and RTL ready.

### Accessibility and behavior

Checkbox is built on Radix and exposes the checkbox role with checked, unchecked, and mixed states. The label is associated so clicking it toggles the box, and helper text and errors are announced. Space toggles the state.

Keep consent text short and put the full terms behind a Link so the label stays readable.

[PHP and Blade examples](examples.md#checkbox) · [View](../resources/views/components/checkbox.blade.php) · [Class](../src/Components/DgaCheckbox.php)

**Declared Blade inputs** · `id`, `name`, `label`, `helperText`, `error`, `errorMessage`, `disabled`, `required`, `readOnly`, `value`, `defaultChecked`, `checked`, `indeterminate`, `size`, `variant`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**مربع اختيار**

مربع اختيار متاح الوصول في React يدعم التسمية، النص المساعد، حالة الخطأ، الحالة غير المحددة، وثلاثة أحجام. مبني على Radix، مربوط بالنماذج، وجاهز للاتجاه العربي.

</div>

</details>

<details>
<summary>Source details and API properties (12)</summary>

- Dependencies
  - `../../field`
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `background-color .15s,border-color .15s,box-shadow .15s`
  - `opacity .15s`
  - `none`
- Design tokens
  - `--ddga-color-error`
  - `--ddga-color-focus-ring`
  - `--ddga-color-primary`
  - `--ddga-color-primary-active`
  - `--ddga-color-primary-foreground`
  - `--ddga-color-primary-hover`
  - `--ddga-font-size-base`
  - `--ddga-gray-100`
  - `--ddga-gray-200`
  - `--ddga-gray-300`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-gray-600`
  - `--ddga-gray-700`
  - `--ddga-gray-950`
  - `--ddga-radius-full`
  - `--ddga-radius-xs`
  - `--ddga-space-2`
  - `--ddga-text-error`
  - `--ddga-text-primary`
  - `--ddga-text-tertiary`

#### Checkbox

- `size` · `"sm" | "md" | "xs"` · default `'md'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `variant` · `"primary" | "neutral"` · default `'primary'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `label` · `react.ReactNode` · default unspecified
  Visible label, sits beside the box, associated via `htmlFor`/`id`.
  Laravel mapping · Blade prop

- `helperText` · `react.ReactNode` · default unspecified
  Hint shown below the row. Hidden while an error message is showing.
  Laravel mapping · Blade prop

- `errorMessage` · `react.ReactNode` · default unspecified
  Message shown below the row when `error` is true.
  Laravel mapping · Blade prop

- `error` · `boolean` · default unspecified
  Marks the field invalid: sets `aria-invalid` and error styling.
  Laravel mapping · Blade prop

- `readOnly` · `boolean` · default unspecified
  Locks the value: shows state but can't be toggled; stays focusable, sets `aria-readonly`.
  Laravel mapping · Blade prop

- `checked` · `CheckedState` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `defaultChecked` · `CheckedState` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `required` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `onCheckedChange` · `(checked: CheckedState) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · DOM event `dga-change`

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

</details>

<a id="chip"></a>

## Chip

**Form inputs** · `DgaChip` · base `DgaComponent` · Custom API

Selectable React chip for filter bars, multi-select lists, and removable tokens, with variants, icons, and a rounded style. Exposes aria-pressed.

### Accessibility and behavior

Chip is a toggle button with `aria-pressed`, so its selected state is announced. Space and Enter toggle it, and disabled chips use `aria-disabled` so they stay in the reading order.

The selected state changes fill and border, not only color. A removable chip's close button has its own accessible name.

[PHP and Blade examples](examples.md#chip) · [View](../resources/views/components/chip.blade.php) · [Class](../src/Components/DgaChip.php)

**Declared Blade inputs** · `variant`, `size`, `rounded`, `onColor`, `selected`, `defaultSelected`, `leadingIcon`, `trailingIcon`, `type`, `disabled`, `label`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**شريحة**

شريحة قابلة للاختيار في React لأشرطة التصفية، قوائم الاختيار المتعدد، والرموز القابلة للإزالة. تدعم الأنماط، الأيقونات، والشكل الدائري، وتعرض aria-pressed.

</div>

</details>

<details>
<summary>Source details and API properties (10)</summary>

- Dependencies
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(forced-colors:active)`
- Motion
  - `background-color .15s,color .15s`
- Design tokens
  - `--ddga-alpha-white-20`
  - `--ddga-alpha-white-40`
  - `--ddga-alpha-white-60`
  - `--ddga-alpha-white-70`
  - `--ddga-alpha-white-80`
  - `--ddga-chip-bg`
  - `--ddga-chip-fg`
  - `--ddga-color-focus-ring`
  - `--ddga-font-size-2xs`
  - `--ddga-font-size-base`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-medium`
  - `--ddga-font-weight-semibold`
  - `--ddga-gray-100`
  - `--ddga-gray-200`
  - `--ddga-gray-300`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-gray-600`
  - `--ddga-gray-700`
  - `--ddga-gray-800`
  - `--ddga-gray-950`
  - `--ddga-radius-full`
  - `--ddga-radius-sm`
  - `--ddga-sa-200`
  - `--ddga-sa-400`
  - `--ddga-sa-50`
  - `--ddga-sa-600`
  - `--ddga-sa-700`
  - `--ddga-sa-800`
  - `--ddga-sa-900`
  - `--ddga-space-1`
  - `--ddga-space-3`
  - `--ddga-text-primary`

#### Chip

- `variant` · `"primary" | "neutral"` · default `'primary'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `size` · `"sm" | "md" | "lg"` · default `'md'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `rounded` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `onColor` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `selected` · `boolean` · default unspecified
  Controlled selected state - drives `aria-pressed` and the filled treatment.
  Laravel mapping · Blade prop

- `defaultSelected` · `boolean` · default `false`
  Uncontrolled initial selected state.
  Laravel mapping · Blade prop

- `onSelectedChange` · `(selected: boolean) => void` · default unspecified
  Called with the next selected value when the chip toggles.
  Laravel mapping · DOM event `dga-change`

- `leadingIcon` · `react.ReactNode` · default unspecified
  Leading icon (inherits the chip text colour; 14px, 18px at `lg`).
  Laravel mapping · Blade prop

- `trailingIcon` · `react.ReactNode` · default unspecified
  Trailing icon.
  Laravel mapping · Blade prop

- `asChild` · `boolean` · default unspecified
  Render as the child element (Radix `Slot`) - e.g. wrap a router link.
  Laravel mapping · React composition or ref. Use a slot or template reference.

</details>

<a id="code-snippet"></a>

## CodeSnippet

**Data display** · `DgaCodeSnippet` · base `DgaComponent` · Custom API

React code block with language tabs, line numbers, a copy button, Show More collapsing, and an inline variant. Code stays left to right in Arabic pages.

### Accessibility and behavior

The copy button has an accessible name and announces success through a live region. The Show More toggle exposes `aria-expanded`.

Code is rendered inside `<pre>` and `<code>` with a forced left-to-right direction, so it reads correctly inside Arabic content. Tabs are keyboard operable.

[PHP and Blade examples](examples.md#code-snippet) · [View](../resources/views/components/code-snippet.blade.php) · [Class](../src/Components/DgaCodeSnippet.php)

**Declared Blade inputs** · `code`, `renderCode`, `languages`, `inline`, `prefix`, `value`, `defaultValue`, `lineNumbers`, `maxLines`, `copyLabel`, `copiedLabel`, `showMoreLabel`, `showLessLabel`, `label`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**مقتطف كود**

كتلة كود في React تدعم تبويبات اللغات، أرقام الأسطر، زر النسخ، طي "عرض المزيد"، والنمط المضمن. يبقى الكود من اليسار إلى اليمين في الصفحات العربية.

</div>

</details>

<details>
<summary>Source details and API properties (17)</summary>

- Dependencies
  - `../../internal/icons`
  - `../../utils/cn`
  - `../Tabs/Tabs`
  - `react`
- Media rules
  - `(forced-colors:active)`
- Motion
  - `background-color .15s`
  - `transform .15s`
- Design tokens
  - `--ddga-code-snippet-line-height`
  - `--ddga-code-snippet-max-lines`
  - `--ddga-color-border`
  - `--ddga-color-card`
  - `--ddga-color-muted`
  - `--ddga-font-mono`
  - `--ddga-font-size-sm`
  - `--ddga-gold-600`
  - `--ddga-gray-50`
  - `--ddga-gray-500`
  - `--ddga-radius-lg`
  - `--ddga-radius-sm`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-space-6`
  - `--ddga-space-8`
  - `--ddga-text-brand`
  - `--ddga-text-placeholder`
  - `--ddga-text-primary`
  - `--ddga-text-tertiary`

#### CodeSnippet

- `languages *` · `CodeSnippetLanguage[]` · default unspecified
  One entry per language. A single entry hides the tab bar (SDGA single-tab).
  Laravel mapping · Blade prop

- `value` · `string` · default unspecified
  Controlled active language.
  Laravel mapping · Blade prop

- `defaultValue` · `string` · default unspecified
  Uncontrolled initial active language (defaults to the first).
  Laravel mapping · Blade prop

- `onValueChange` · `(value: string) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · DOM event `dga-change`

- `lineNumbers` · `boolean` · default `true`
  Render the line-number gutter.
  Laravel mapping · Blade prop

- `maxLines` · `number` · default unspecified
  Collapse to this many lines with a Show More toggle when exceeded.
  Laravel mapping · Blade prop

- `renderCode` · `(ctx: { code: string; language: string; }) => ReactNode` · default unspecified
  Escape hatch: render highlighted code yourself; the active `code` still drives copy + line count.
  Laravel mapping · Blade prop

- `onCopy` · `(text: string) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · DOM event `dga-copy`

- `copyLabel` · `string` · default `'Copy code'`
  Accessible name for the copy button.
  Laravel mapping · Blade prop

- `copiedLabel` · `string` · default `'Copied'`
  Live-region text announced after a successful copy.
  Laravel mapping · Blade prop

- `showMoreLabel` · `string` · default `'Show More'`
  Label of the collapse toggle while collapsed.
  Laravel mapping · Blade prop

- `showLessLabel` · `string` · default `'Show Less'`
  Label of the collapse toggle while expanded.
  Laravel mapping · Blade prop

#### CodeSnippetInline

- `children *` · `string` · default unspecified
  The command text - copied verbatim.
  Laravel mapping · Slot or schema

- `prefix` · `react.ReactNode` · default unspecified
  Leading label (e.g. `npm`) - rendered in gold.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onCopy` · `(text: string) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `copyLabel` · `string` · default `'Copy code'`
  Accessible name for the copy button.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `copiedLabel` · `string` · default `'Copied'`
  Live-region text announced after a successful copy.
  Laravel mapping · Compound child. See its parent configuration or slot.

</details>

<a id="collapsible"></a>

## Collapsible

**Navigation** · `DgaCollapsible` · base `DgaComponent` · Custom API

React collapsible disclosure built on Radix for a single show-hide region, with your own trigger button, an open-by-default option, and a chevron pattern.

### Accessibility and behavior

The trigger exposes `aria-expanded` and `aria-controls`, so its state and target are announced. Space and Enter toggle it.

Use a real button as the trigger. If you add a chevron, keep it decorative and let the label carry the meaning.

[PHP and Blade examples](examples.md#collapsible) · [View](../resources/views/components/collapsible.blade.php) · [Class](../src/Components/DgaCollapsible.php)

**Declared Blade inputs** · `open`, `defaultOpen`, `disabled`, `trigger`, `label`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**عنصر قابل للطي**

منطقة إظهار وإخفاء واحدة في React مبنية على Radix، تدعم زر مشغل تختاره بنفسك، خيار الفتح افتراضياً، وشكلاً بسهم.

</div>

</details>

<details>
<summary>Source details and API properties (8)</summary>

- Dependencies
  - `../../utils/cn`
  - `radix-ui`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `.2s ease-out ddga-collapsible-down`
  - `.2s ease-out ddga-collapsible-up`
  - `none`
- Design tokens
  - `--ddga-color-ring`
  - `--ddga-radius-sm`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`

#### Collapsible

- `defaultOpen` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `open` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `disabled` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `onOpenChange` · `(open: boolean) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · DOM event `dga-open-change`

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### CollapsibleContent

- `forceMount` · `true` · default unspecified
  Used to force mounting when more control is needed. Useful when controlling animation with React
  animation libraries.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### CollapsibleTrigger

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

</details>

<a id="command"></a>

## Command

**Overlays** · `DgaCommand` · base `DgaComponent` · Custom API

React command palette built on cmdk with fuzzy search, groups, shortcuts, and a CommandDialog that wires Cmd+K and Ctrl+K. Works inline or as an overlay.

### Accessibility and behavior

The input is a `role="combobox"` tied to a `role="listbox"` of results, so arrow keys move through matches, Enter runs the highlighted item, and Escape closes. Give the input an `aria-label`.

The dialog variant traps focus and returns it on close. Shortcuts shown next to items are hints; every item also works by mouse and keyboard.

[PHP and Blade examples](examples.md#command) · [View](../resources/views/components/command.blade.php) · [Class](../src/Components/DgaCommand.php)

**Declared Blade inputs** · `id`, `value`, `defaultValue`, `items`, `label`, `placeholder`, `emptyMessage`, `description`, `loop`, `shouldFilter`, `filter`, `filterComponentKey`, `dialog`, `shortcut`, `trigger`, `defaultOpen`, `open`, `disabled`, `disablePointerSelection`, `vimBindings`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**لوحة أوامر**

لوحة أوامر في React مبنية على cmdk، تدعم البحث التقريبي، المجموعات، الاختصارات، وCommandDialog الذي يربط Cmd+K وCtrl+K. تعمل مضمنة أو منبثقة.

</div>

</details>

<details>
<summary>Source details and API properties (46)</summary>

- Dependencies
  - `../../internal/icons`
  - `../../providers/DgaContext`
  - `../../utils/cn`
  - `class-variance-authority`
  - `cmdk`
  - `radix-ui`
  - `react`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `none declared`
- Design tokens
  - `--ddga-color-border`
  - `--ddga-color-card`
  - `--ddga-color-card-foreground`
  - `--ddga-color-muted`
  - `--ddga-command-dialog-width`
  - `--ddga-font-size-sm`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-semibold`
  - `--ddga-radius-md`
  - `--ddga-radius-sm`
  - `--ddga-shadow-lg`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-5`
  - `--ddga-text-placeholder`
  - `--ddga-text-secondary`
  - `--ddga-text-tertiary`
  - `--ddga-z-modal`
  - `--ddga-z-overlay`

#### Command

- `children` · `ReactNode` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Slot or schema

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `label` · `string` · default `'Command palette'`
  Accessible label for this command menu. Not shown visibly.
  Laravel mapping · Blade prop

- `shouldFilter` · `boolean` · default unspecified
  Optionally set to `false` to turn off the automatic filtering and sorting. If `false`, you must
  conditionally render valid items based on the search query yourself.
  Laravel mapping · Blade prop

- `filter` · `CommandFilter` · default unspecified
  Custom filter function for whether each command menu item should matches the given search query. It
  should return a number between 0 and 1, with 1 being the best match and 0 being hidden entirely. By
  default, uses the `command-score` library.
  Laravel mapping · [Command scorer](commands-and-sliders.md) · `filter()`

- `defaultValue` · `string | (readonly string[] & string)` · default unspecified
  Optional default item value when it is initially rendered.
  Laravel mapping · Blade prop

- `value` · `string` · default unspecified
  Optional controlled state of the selected command menu item.
  Laravel mapping · Blade prop

- `onValueChange` · `(value: string) => void` · default unspecified
  Event handler called when the selected item of the menu changes.
  Laravel mapping · DOM event `dga-value-change`

- `loop` · `boolean` · default unspecified
  Optionally set to `true` to turn on looping around when using the arrow keys.
  Laravel mapping · Blade prop

- `disablePointerSelection` · `boolean` · default unspecified
  Optionally set to `true` to disable selection via pointer events.
  Laravel mapping · Blade prop

- `vimBindings` · `boolean` · default unspecified
  Set to `false` to disable ctrl+n/j/p/k shortcuts. Defaults to `true`.
  Laravel mapping · Blade prop

#### CommandDialog

- `open` · `boolean` · default unspecified
  Controlled open state.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `defaultOpen` · `boolean` · default unspecified
  Initial open state when uncontrolled.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onOpenChange` · `(open: boolean) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `shortcut` · `string | false` · default `'k'`
  Key for the built-in document shortcut (with Cmd on macOS / Ctrl elsewhere). Defaults to `'k'` (⌘K /
  Ctrl+K). Pass `false` to bind no listener and wire your own. The modifier is fixed; only the key is
  configurable.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `label` · `react.ReactNode` · default `'Command palette'`
  Accessible name → visually-hidden `DialogTitle`. Defaults to `"Command palette"`.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `description` · `react.ReactNode` · default unspecified
  Optional visually-hidden `DialogDescription`.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `className` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `children *` · `react.ReactNode` · default unspecified
  `CommandInput` + `CommandList` + groups / items.
  Laravel mapping · Slot or schema

- `shouldFilter` · `boolean` · default unspecified
  Optionally set to `false` to turn off the automatic filtering and sorting. If `false`, you must
  conditionally render valid items based on the search query yourself.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `filter` · `CommandFilter` · default unspecified
  Custom filter function for whether each command menu item should matches the given search query. It
  should return a number between 0 and 1, with 1 being the best match and 0 being hidden entirely. By
  default, uses the `command-score` library.
  Laravel mapping · [Command scorer](commands-and-sliders.md) · `filter()`

- `loop` · `boolean` · default unspecified
  Optionally set to `true` to turn on looping around when using the arrow keys.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### CommandEmpty

- `children` · `ReactNode` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Slot or schema

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### CommandGroup

- `children` · `ReactNode` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Slot or schema

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `heading` · `ReactNode` · default unspecified
  Optional heading to render for this group.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `value` · `string` · default unspecified
  If no heading is provided, you must provide a value that is unique for this group.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `forceMount` · `boolean` · default unspecified
  Whether this group is forcibly rendered regardless of filtering.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### CommandInput

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `value` · `string` · default unspecified
  Optional controlled state for the value of the search input.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onValueChange` · `(search: string) => void` · default unspecified
  Event handler called when the search value changes.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### CommandItem

- `value *` · `string` · default unspecified
  Stable value for filtering + the `onSelect` payload. Required: cmdk would otherwise derive it from the
  rendered text, so a label / translation / icon change would silently change what `onSelect` receives.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `startIcon` · `react.ReactNode` · default unspecified
  Leading icon - mirrors Menubar / DropdownMenu item icons.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `shortcut` · `react.ReactNode` · default `'k'`
  Right-aligned keyboard hint, e.g. `"⌘P"` - mirrors Menubar / DropdownMenu.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onSelect` · `(value: string) => void` · default unspecified
  Fires when the item is chosen (click / Enter). Receives the item's `value` (cmdk defaults it to the text
  content when `value` is omitted). Action-oriented: items run a command and don't track selection. Inside
  `CommandDialog` the consumer closes the dialog here, e.g. `onSelect={() => { setOpen(false); run(); }}`.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `children` · `ReactNode` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Slot or schema

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `disabled` · `boolean` · default unspecified
  Whether this item is currently disabled.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `keywords` · `string[]` · default unspecified
  Optional keywords to match against when filtering.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `forceMount` · `boolean` · default unspecified
  Whether this item is forcibly rendered regardless of filtering.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### CommandList

- `children` · `ReactNode` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Slot or schema

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `label` · `string` · default `'Command palette'`
  Accessible label for this List of suggestions. Not shown visibly.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### CommandSeparator

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `alwaysRender` · `boolean` · default unspecified
  Whether this separator should always be rendered. Useful if you disable automatic filtering.
  Laravel mapping · Compound child. See its parent configuration or slot.

</details>

<a id="content-switcher"></a>

## ContentSwitcher

**Actions & buttons** · `DgaContentSwitcher` · base `ToggleButtons` · Extension API

React segmented control that switches between mutually exclusive views, with sizes and an on-color variant for dark surfaces. Keyboard and RTL ready.

### Accessibility and behavior

The group needs an `aria-label` or `aria-labelledby` so its purpose is announced. Tab reaches the group and the arrow keys move between segments, following the reading direction in RTL.

The selected segment is exposed to assistive technology, and the selection is shown with a fill change rather than color alone.

[PHP and Blade examples](examples.md#content-switcher) · [View](../resources/views/components/content-switcher.blade.php) · [Class](../src/Components/DgaContentSwitcher.php)

**Declared Blade inputs** · `items`, `options`, `name`, `value`, `defaultValue`, `orientation`, `size`, `disabled`, `label`, `onColor`, `loop`, `rovingFocus`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**مبدل المحتوى**

أداة تحكم مقسمة في React للتبديل بين عروض لا يظهر منها إلا واحد، وتدعم الأحجام ونمطاً للأسطح الداكنة. تعمل بلوحة المفاتيح وفي الاتجاه من اليمين إلى اليسار.

</div>

</details>

<details>
<summary>Source details and API properties (13)</summary>

- Dependencies
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `background-color .15s,color .15s`
  - `none`
- Design tokens
  - `--ddga-alpha-white-10`
  - `--ddga-alpha-white-20`
  - `--ddga-color-background`
  - `--ddga-color-foreground`
  - `--ddga-color-input`
  - `--ddga-color-primary`
  - `--ddga-color-primary-foreground`
  - `--ddga-color-secondary`
  - `--ddga-font-size-base`
  - `--ddga-font-size-lg`
  - `--ddga-font-size-xl`
  - `--ddga-font-weight-regular`
  - `--ddga-radius-md`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-text-primary`

#### ContentSwitcher

- `size` · `"sm" | "md" | "lg"` · default `'md'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `onColor` · `boolean` · default `false`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `value` · `string` · default unspecified
  The controlled stateful value of the item that is pressed.
  Laravel mapping · Blade prop

- `defaultValue` · `string` · default unspecified
  The value of the item that is pressed when initially rendered. Use `defaultValue` if you do not need to
  control the state of a toggle group.
  Laravel mapping · Blade prop

- `onValueChange` · `(value: string) => void` · default unspecified
  The callback that fires when the value of the toggle group changes.
  Laravel mapping · DOM event `dga-change`

- `disabled` · `boolean` · default `false`
  Whether the group is disabled from user interaction.
  Laravel mapping · Blade prop

- `rovingFocus` · `boolean` · default `true`
  Whether the group should maintain roving focus of its buttons.
  Laravel mapping · Blade prop

- `loop` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `orientation` · `Orientation` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `dir` · `Direction` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · HTML attribute. Check target element.

#### ContentSwitcherItem

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `value *` · `string` · default unspecified
  A string value for the toggle group item. All items within a toggle group should use a unique value.
  Laravel mapping · Compound child. See its parent configuration or slot.

</details>

<a id="date-picker"></a>

## DatePicker

**Form inputs** · `DgaDatePicker` · base `DatePicker` · Extension API

Accessible React date picker with an in-calendar Hijri (Umm al-Qura) and Gregorian toggle, min and max bounds, and Arabic support. Value is always a Date.

### Accessibility and behavior

The calendar follows the grid pattern from React Aria. Arrow keys move between days, Page Up and Page Down change the month, and Escape closes the popover. The field label, helper text, and error are wired like TextInput, and the calendar toggle has an accessible name.

Dates are announced in the active calendar system, so Hijri users hear Hijri dates.

[PHP and Blade examples](examples.md#date-picker) · [View](../resources/views/components/date-picker.blade.php) · [Class](../src/Components/DgaDatePicker.php)

**Declared Blade inputs** · `id`, `name`, `value`, `defaultValue`, `label`, `helperText`, `error`, `errorMessage`, `size`, `variant`, `disabled`, `required`, `readOnly`, `form`, `calendar`, `minValue`, `maxValue`, `defaultCalendar`, `showCalendarToggle`, `calendarLabels`, `showSecondaryCalendar`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**منتقي التاريخ**

منتقي تاريخ متاح الوصول في React يدعم التبديل داخل التقويم بين الهجري (أم القرى) والميلادي، الحدين الأدنى والأقصى، والعربية. القيمة دائماً Date.

</div>

</details>

<details>
<summary>Source details and API properties (26)</summary>

- Dependencies
  - `../../internal/calendar`
  - `../../internal/nested-layer`
  - `../../utils/cn`
  - `@internationalized/date`
  - `class-variance-authority`
  - `react`
  - `react-aria-components`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `border-color .15s,box-shadow .15s,background-color .15s`
  - `clip-path .4s ease-out`
  - `none`
- Design tokens
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-color-primary`
  - `--ddga-color-primary-foreground`
  - `--ddga-error-700`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-regular`
  - `--ddga-gray-100`
  - `--ddga-gray-25`
  - `--ddga-gray-300`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-gray-700`
  - `--ddga-gray-950`
  - `--ddga-radius-sm`
  - `--ddga-shadow-md`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-4`
  - `--ddga-text-error`
  - `--ddga-text-placeholder`
  - `--ddga-text-primary`
  - `--ddga-text-tertiary`

#### DatePicker

- `size` · `"md" | "lg"` · default `'lg'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `variant` · `"default" | "filled-lighter" | "filled-darker"` · default `'default'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `value` · `Date` · default unspecified
  Currently selected date (controlled). Local Y/M/D.
  Laravel mapping · Blade prop

- `defaultValue` · `Date` · default unspecified
  Initial value when uncontrolled.
  Laravel mapping · Blade prop

- `onChange` · `(value: Date | null) => void` · default unspecified
  Fires whenever the user picks a day. `null` when cleared.
  Laravel mapping · DOM event `dga-change`

- `minValue` · `Date` · default unspecified
  Earliest pickable date (inclusive).
  Laravel mapping · Blade prop

- `maxValue` · `Date` · default unspecified
  Latest pickable date (inclusive).
  Laravel mapping · Blade prop

- `label` · `react.ReactNode` · default unspecified
  Visible label above the trigger.
  Laravel mapping · Blade prop

- `helperText` · `react.ReactNode` · default unspecified
  Hint shown below the trigger. Hidden while an error message is showing.
  Laravel mapping · Blade prop

- `errorMessage` · `react.ReactNode` · default unspecified
  Message shown below the trigger when `error` is true.
  Laravel mapping · Blade prop

- `error` · `boolean` · default unspecified
  Marks the field invalid - sets `aria-invalid` and error styling.
  Laravel mapping · Blade prop

- `required` · `boolean` · default unspecified
  Marks the field required: adds the asterisk and `aria-required`, and blocks native form submission while
  empty.
  Laravel mapping · Blade prop

- `name` · `string` · default unspecified
  Submits the value under this name in native forms (`FormData`), as a Gregorian `YYYY-MM-DD` string even
  while the calendar displays Hijri. Empty submits `""`; disabled doesn't submit.
  Laravel mapping · Blade prop

- `form` · `string` · default unspecified
  Associates the hidden input with a `<form>` by id, like the native `form` attribute.
  Laravel mapping · Blade prop

- `disabled` · `boolean` · default unspecified
  Disables the trigger entirely.
  Laravel mapping · Blade prop

- `readOnly` · `boolean` · default unspecified
  Read-only: value is shown but not editable (segments + calendar locked).
  Laravel mapping · Blade prop

- `id` · `string` · default unspecified
  Caller-supplied id for the field.
  Laravel mapping · Blade prop

- `className` · `string` · default unspecified
  Forwarded to the Group (the trigger row), matching Input/Select.
  Laravel mapping · HTML attribute. Check target element.

- `aria-label` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · HTML attribute. Check target element.

- `aria-labelledby` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · HTML attribute. Check target element.

- `calendar` · `CalendarSystem` · default unspecified
  Calendar system (controlled). Omit to let the user toggle freely with the in-popover switch.
  Laravel mapping · Blade prop

- `defaultCalendar` · `CalendarSystem` · default `'gregorian'`
  Initial calendar system when uncontrolled. Defaults to `'gregorian'`.
  Laravel mapping · Blade prop

- `onCalendarChange` · `(calendar: CalendarSystem) => void` · default unspecified
  Fires whenever the calendar system toggles.
  Laravel mapping · DOM event `dga-calendar-change`

- `showCalendarToggle` · `boolean` · default `true`
  Show the Gregorian↔Hijri toggle inside the popover. Defaults to `true`, but is forced off when
  `calendar` is controlled - a toggle that ignores its click is a worse footgun than no toggle.
  Laravel mapping · Blade prop

- `calendarLabels` · `CalendarLabels` · default unspecified
  Override the toggle labels. Defaults are locale-aware (English / Arabic).
  Laravel mapping · Blade prop

- `showSecondaryCalendar` · `boolean` · default `false`
  When `true`, each day cell also shows the *other* calendar's day number as small secondary text (e.g.,
  Hijri active → Gregorian day shown small underneath). Helps users cross-reference dates between calendar
  systems without round-tripping the toggle. Defaults to `false`.
  Laravel mapping · Blade prop

</details>

<a id="date-range-picker"></a>

## DateRangePicker

**Form inputs** · `DgaDateRangePicker` · base `DgaControl` · Custom API

Accessible React date range picker for start and end dates on one calendar, with presets, Hijri and Gregorian views, and bounds. Shares the DatePicker core.

### Accessibility and behavior

The range calendar uses the same keyboard model as DatePicker. Arrow keys move, Page Up and Page Down change months, and Enter selects the start and then the end. The selected span is announced.

The field label, helper text, and error follow the TextInput wiring. Presets are ordinary buttons, so they are reachable by keyboard.

[PHP and Blade examples](examples.md#date-range-picker) · [View](../resources/views/components/date-range-picker.blade.php) · [Class](../src/Components/DgaDateRangePicker.php)

**Declared Blade inputs** · `id`, `name`, `value`, `defaultValue`, `label`, `helperText`, `error`, `errorMessage`, `size`, `variant`, `disabled`, `required`, `readOnly`, `form`, `calendar`, `minValue`, `maxValue`, `defaultCalendar`, `showCalendarToggle`, `calendarLabels`, `showSecondaryCalendar`, `startName`, `endName`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**منتقي نطاق التاريخ**

منتقي نطاق تاريخ متاح الوصول في React لتاريخي البداية والنهاية على تقويم واحد. يدعم الإعدادات الجاهزة، العرضين الهجري والميلادي، والحدود، ويشارك DatePicker نواته.

</div>

</details>

<details>
<summary>Source details and API properties (27)</summary>

- Dependencies
  - `../../internal/calendar`
  - `../../internal/nested-layer`
  - `../../utils/cn`
  - `@internationalized/date`
  - `class-variance-authority`
  - `react`
  - `react-aria-components`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `border-color .15s,box-shadow .15s,background-color .15s`
  - `clip-path .4s ease-out`
  - `none`
- Design tokens
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-foreground`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-color-primary`
  - `--ddga-color-primary-foreground`
  - `--ddga-error-700`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-regular`
  - `--ddga-gray-100`
  - `--ddga-gray-25`
  - `--ddga-gray-300`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-gray-700`
  - `--ddga-gray-950`
  - `--ddga-radius-full`
  - `--ddga-radius-sm`
  - `--ddga-sa-100`
  - `--ddga-shadow-md`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-4`
  - `--ddga-text-error`
  - `--ddga-text-placeholder`
  - `--ddga-text-primary`
  - `--ddga-text-tertiary`

#### DateRangePicker

- `size` · `"md" | "lg"` · default `'lg'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `variant` · `"default" | "filled-lighter" | "filled-darker"` · default `'default'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `value` · `DateRange` · default unspecified
  Currently selected range (controlled). `null` clears it.
  Laravel mapping · Blade prop

- `defaultValue` · `DateRange` · default unspecified
  Initial range when uncontrolled.
  Laravel mapping · Blade prop

- `onChange` · `(value: DateRange | null) => void` · default unspecified
  Fires when a complete range is picked, or `null` when cleared.
  Laravel mapping · DOM event `dga-change`

- `minValue` · `Date` · default unspecified
  Earliest pickable date (inclusive).
  Laravel mapping · Blade prop

- `maxValue` · `Date` · default unspecified
  Latest pickable date (inclusive).
  Laravel mapping · Blade prop

- `label` · `react.ReactNode` · default unspecified
  Visible label above the trigger.
  Laravel mapping · Blade prop

- `helperText` · `react.ReactNode` · default unspecified
  Hint shown below the trigger. Hidden while an error message is showing.
  Laravel mapping · Blade prop

- `errorMessage` · `react.ReactNode` · default unspecified
  Message shown below the trigger when `error` is true.
  Laravel mapping · Blade prop

- `error` · `boolean` · default unspecified
  Marks the field invalid - sets `aria-invalid` and error styling.
  Laravel mapping · Blade prop

- `required` · `boolean` · default unspecified
  Marks the field required: adds the asterisk and `aria-required`, and blocks native form submission while
  either end is empty.
  Laravel mapping · Blade prop

- `startName` · `string` · default unspecified
  Submits the start date under this name in native forms (`FormData`), as a Gregorian `YYYY-MM-DD` string
  even while the calendar displays Hijri. Empty submits `""`.
  Laravel mapping · Blade prop

- `endName` · `string` · default unspecified
  Submits the end date under this name. Same format as `startName`.
  Laravel mapping · Blade prop

- `form` · `string` · default unspecified
  Associates both hidden inputs with a `<form>` by id, like the native `form` attribute.
  Laravel mapping · Blade prop

- `disabled` · `boolean` · default unspecified
  Disables the trigger entirely.
  Laravel mapping · Blade prop

- `readOnly` · `boolean` · default unspecified
  Read-only: value is shown but not editable (segments + calendar locked).
  Laravel mapping · Blade prop

- `id` · `string` · default unspecified
  Caller-supplied id for the field.
  Laravel mapping · Blade prop

- `className` · `string` · default unspecified
  Forwarded to the Group (the trigger row), matching Input/Select.
  Laravel mapping · HTML attribute. Check target element.

- `aria-label` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · HTML attribute. Check target element.

- `aria-labelledby` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · HTML attribute. Check target element.

- `calendar` · `CalendarSystem` · default unspecified
  Calendar system (controlled). Omit to let the user toggle freely.
  Laravel mapping · Blade prop

- `defaultCalendar` · `CalendarSystem` · default `'gregorian'`
  Initial calendar system when uncontrolled. Defaults to `'gregorian'`.
  Laravel mapping · Blade prop

- `onCalendarChange` · `(calendar: CalendarSystem) => void` · default unspecified
  Fires whenever the calendar system toggles.
  Laravel mapping · DOM event `dga-calendar-change`

- `showCalendarToggle` · `boolean` · default `true`
  Show the Gregorian↔Hijri toggle inside the popover. Defaults to `true`, but is forced off when
  `calendar` is controlled.
  Laravel mapping · Blade prop

- `calendarLabels` · `CalendarLabels` · default unspecified
  Override the toggle labels. Defaults are locale-aware (English / Arabic).
  Laravel mapping · Blade prop

- `showSecondaryCalendar` · `boolean` · default `false`
  When `true`, each day cell also shows the *other* calendar's day number as small secondary text. Helps
  cross-reference Hijri↔Gregorian. Default `false`.
  Laravel mapping · Blade prop

</details>

<a id="description-list"></a>

## DescriptionList

**Data display** · `DgaDescriptionList` · base `DgaComponent` · Custom API

React key-value list rendering real dl, dt, and dd markup for review and summary screens, horizontal or vertical, with rich values and Arabic support.

### Accessibility and behavior

The list renders native `<dl>`, `<dt>`, and `<dd>` elements, so screen readers announce each term with its description.

Keep terms short and unique, and put rich content such as StatusTag inside the details rather than the term.

[PHP and Blade examples](examples.md#description-list) · [View](../resources/views/components/description-list.blade.php) · [Class](../src/Components/DgaDescriptionList.php)

**Declared Blade inputs** · `items`, `orientation`, `divided`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**قائمة وصف**

قائمة مفتاح وقيمة في React تعرض عناصر dl، dt، وdd الحقيقية لشاشات المراجعة والملخص. تأتي أفقية أو عمودية، وتدعم القيم الغنية والعربية.

</div>

</details>

<details>
<summary>Source details and API properties (2)</summary>

- Dependencies
  - `../../utils/cn`
  - `class-variance-authority`
- Media rules
  - `(max-width:480px)`
  - `(forced-colors:active)`
- Motion
  - `none declared`
- Design tokens
  - `--ddga-color-border`
  - `--ddga-dl-term-width`
  - `--ddga-font-size-base`
  - `--ddga-font-weight-medium`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-4`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`

#### DescriptionDetails

Element attributes and children.

#### DescriptionItem

Element attributes and children.

#### DescriptionList

- `orientation` · `"vertical" | "horizontal"` · default `'horizontal'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `divided` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

#### DescriptionTerm

Element attributes and children.

</details>

<a id="dga-provider"></a>

## DgaProvider

**Provider & utilities** · `DgaProvider` · base `DgaComponent` · Custom API

DgaProvider is the root of every @dev-dga app: it sets direction, dark mode, and the brand theme, and hosts the portal so overlays inherit them. Wrap once.

### Accessibility and behavior

The provider sets the `dir` attribute so the browser's bidirectional algorithm and assistive technology follow the reading direction. Set `lang` on the document yourself so screen readers switch voices for Arabic.

Overlays render inside the provider's portal, so they inherit direction, theme, and contrast settings rather than falling back to the document defaults.

[PHP and Blade examples](examples.md#dga-provider) · [View](../resources/views/components/dga-provider.blade.php) · [Class](../src/Components/DgaProvider.php)

**Declared Blade inputs** · `dir`, `locale`, `mode`, `theme`, `as`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**المزود**

يمثل DgaProvider جذر كل تطبيق @dev-dga: يضبط الاتجاه، الوضع الداكن، وسمة العلامة، ويستضيف البوابة لترث الطبقات المنبثقة هذه الإعدادات. غلف به تطبيقك مرة واحدة.

</div>

</details>

<details>
<summary>Source details and API properties (8)</summary>

- Dependencies
  - `./DgaContext`
  - `./theme-contrast`
  - `@dev-dga/tokens`
  - `radix-ui`
  - `react`
- Media rules
  - `inherited`
- Motion
  - `none declared`
- Design tokens
  - `inherited`

#### DgaProvider

- `dir` · `"ltr" | "rtl"` · default `'ltr'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `locale` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `mode` · `"dark" | "light"` · default `'light'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `theme` · `DgaTheme` · default unspecified
  Brand theme. `theme.primary` accepts a palette name (`'lavender'`), any CSS color string (`'#7C3AED'`,
  brand step 600; the other steps derive via `color-mix()`), or an explicit `{ base, hover, active,
  foreground? }` triplet. In development, a color whose primary buttons fall below 4.5:1 warns once. The
  override-object pattern (`style={{ '--ddga-color-primary': '...' }}`) still works , `style` wins over
  `theme`.
  Laravel mapping · Blade prop

- `as` · `DgaRootElement` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `className` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · HTML attribute. Check target element.

- `style` · `react.CSSProperties` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · HTML attribute. Check target element.

- `children *` · `react.ReactNode` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Slot or schema

</details>

<a id="digital-stamp"></a>

## DigitalStamp

**Data display** · `DgaDigitalStamp` · base `DgaComponent` · Custom API

React DigitalStamp for Saudi government websites: the flag and statement bar, .gov.sa explainer panel, and DGA registration number, in Arabic and English.

### Accessibility and behavior

The explainer toggle is a button with `aria-expanded` and `aria-controls`, so the panel state is announced. The flag and marks are decorative and the statement is text.

The default copy is the English SDGA text. Pass the Arabic statement and panel copy through props, as the Arabic example shows; the bar itself follows the page direction.

[PHP and Blade examples](examples.md#digital-stamp) · [View](../resources/views/components/digital-stamp.blade.php) · [Class](../src/Components/DgaDigitalStamp.php)

**Declared Blade inputs** · `extension`, `statement`, `triggerLabel`, `domainTitle`, `domainDescription`, `securityTitle`, `securityDescription`, `registrationLabel`, `registrationNumber`, `registrationHref`, `logo`, `open`, `defaultOpen`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**ختم رقمي**

مكون DigitalStamp للمواقع الحكومية السعودية في React: شريط العلم والعبارة، ولوحة شرح نطاق .gov.sa، ورقم تسجيل الهيئة، بالعربية والإنجليزية.

</div>

</details>

<details>
<summary>Source details and API properties (14)</summary>

- Dependencies
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `react`
- Media rules
  - `(forced-colors:active)`
- Motion
  - `transform .15s`
- Design tokens
  - `--ddga-color-background`
  - `--ddga-color-muted`
  - `--ddga-font-size-base`
  - `--ddga-font-size-lg`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-medium`
  - `--ddga-font-weight-regular`
  - `--ddga-font-weight-semibold`
  - `--ddga-gray-300`
  - `--ddga-gray-700`
  - `--ddga-radius-full`
  - `--ddga-radius-md`
  - `--ddga-radius-sm`
  - `--ddga-sa-700`
  - `--ddga-shadow-xs`
  - `--ddga-space-1`
  - `--ddga-space-1-5`
  - `--ddga-space-10`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-space-6`
  - `--ddga-space-8`
  - `--ddga-success-700`
  - `--ddga-text-brand`
  - `--ddga-text-primary`

#### DigitalStamp

- `extension` · `DigitalStampExtension` · default `'gov.sa'`
  Domain extension - selects the default verification copy + highlighted domain.
  Laravel mapping · Blade prop

- `statement` · `react.ReactNode` · default `'A government website registered with the Digital Government Authority.'`
  Bar statement, shown beside the flag.
  Laravel mapping · Blade prop

- `triggerLabel` · `react.ReactNode` · default `'How you know?'`
  Disclosure trigger label.
  Laravel mapping · Blade prop

- `domainTitle` · `react.ReactNode` · default unspecified
  Domain-verification column title. Defaults to the SDGA copy for `extension` (domain in `<strong>`).
  Laravel mapping · Blade prop

- `domainDescription` · `react.ReactNode` · default unspecified
  Domain-verification column body.
  Laravel mapping · Blade prop

- `securityTitle` · `react.ReactNode` · default unspecified
  Security/HTTPS column title. Defaults to the SDGA copy (`HTTPS` in `<strong>`).
  Laravel mapping · Blade prop

- `securityDescription` · `react.ReactNode` · default unspecified
  Security/HTTPS column body.
  Laravel mapping · Blade prop

- `registrationLabel` · `react.ReactNode` · default `'Registered on Digital Government Authority:'`
  Registration-panel lead label.
  Laravel mapping · Blade prop

- `registrationNumber` · `react.ReactNode` · default unspecified
  DGA registration number shown (and linked) in the panel. The panel is omitted when this is empty.
  Laravel mapping · Blade prop

- `registrationHref` · `string` · default unspecified
  href for the registration-number link. Falls back to plain text when omitted.
  Laravel mapping · Blade prop

- `logo` · `react.ReactNode` · default unspecified
  Official DGA logo node rendered in the registration panel (consumer-supplied asset; it's trademarked).
  Laravel mapping · Blade prop

- `open` · `boolean` · default unspecified
  Controlled open state of the disclosure panel.
  Laravel mapping · Blade prop

- `defaultOpen` · `boolean` · default `false`
  Uncontrolled initial open state.
  Laravel mapping · Blade prop

- `onOpenChange` · `(open: boolean) => void` · default unspecified
  Called with the next open state when the user toggles the panel.
  Laravel mapping · DOM event `dga-open-change`

</details>

<a id="divider"></a>

## Divider

**Data display** · `DgaDivider` · base `DgaComponent` · Custom API

React divider for horizontal or vertical separation, with optional inline label, tones, and a decorative mode. Uses the separator role.

### Accessibility and behavior

Divider renders `role="separator"` with `aria-orientation` so assistive technology knows its direction. Pass `decorative` for purely visual lines to render `role="none"` and keep them out of the accessibility tree.

A labelled divider reads its label as text.

[PHP and Blade examples](examples.md#divider) · [View](../resources/views/components/divider.blade.php) · [Class](../src/Components/DgaDivider.php)

**Declared Blade inputs** · `orientation`, `variant`, `tone`, `labelPosition`, `decorative`, `label`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**فاصل**

فاصل في React للفصل الأفقي أو العمودي، مع تسمية مضمنة اختيارية، درجات، ووضع زخرفي. يستخدم الدور separator.

</div>

</details>

<details>
<summary>Source details and API properties (6)</summary>

- Dependencies
  - `../../utils/cn`
  - `class-variance-authority`
- Media rules
  - `(forced-colors:active)`
- Motion
  - `none declared`
- Design tokens
  - `--ddga-alpha-white-30`
  - `--ddga-color-input`
  - `--ddga-color-primary`
  - `--ddga-divider-color`
  - `--ddga-font-size-sm`
  - `--ddga-space-3`
  - `--ddga-space-6`
  - `--ddga-text-secondary`

#### Divider

- `orientation` · `"vertical" | "horizontal"` · default `'horizontal'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `variant` · `"solid" | "dashed"` · default `'solid'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `tone` · `"primary" | "neutral" | "white" | "alpha-white"` · default `'neutral'`
  SDGA Color axis. `neutral` (gray-300, default) · `primary` (SA green) · `alpha-white` (30% white) ·
  `white`. The white tones are fixed for use on colored / dark surfaces. Override per-instance via
  `--ddga-divider-color`.
  Laravel mapping · Blade prop

- `children` · `react.ReactNode` · default unspecified
  Optional label rendered inside a horizontal divider. Ignored when `orientation="vertical"`. When set,
  the divider renders as a three-part flex (line - label - line) instead of a single bar.
  Laravel mapping · Slot or schema

- `labelPosition` · `"center" | "start" | "end"` · default `'center'`
  Where to place the label along the divider. Defaults to `center`. Ignored when no label is provided.
  `start` and `end` are logical (LTR/RTL aware).
  Laravel mapping · Blade prop

- `decorative` · `boolean` · default `false`
  If `true`, the divider is treated as purely decorative and removed from the accessibility tree
  (`role="none"`). Defaults to `false`.
  Laravel mapping · Blade prop

</details>

<a id="drawer"></a>

## Drawer

**Overlays** · `DgaDrawer` · base `DgaModal` · Custom API

React drawer that slides in from the inline start, inline end, or bottom for settings, detail panels, and filter forms. Same focus handling as Modal, RTL-aware sides.

### Accessibility and behavior

Drawer is built on the same Dialog base as Modal: focus is trapped inside, Escape closes it, and focus returns to the trigger. Title and description parts give the panel its accessible name.

The close button has an accessible name, and the panel follows the page direction so it slides in from the expected edge.

[PHP and Blade examples](examples.md#drawer) · [View](../resources/views/components/drawer.blade.php) · [Class](../src/Components/DgaDrawer.php)

**Declared Blade inputs** · `id`, `trigger`, `title`, `description`, `footer`, `icon`, `showCloseButton`, `closeLabel`, `open`, `defaultOpen`, `dismissible`, `modal`, `size`, `side`, `disabled`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**لوح جانبي**

لوح في React ينزلق من بداية السطر أو نهايته أو من الأسفل، للإعدادات، لوحات التفاصيل، ونماذج التصفية. يدير التركيز كما يديره Modal، وتراعي جوانبه الاتجاه من اليمين إلى اليسار.

</div>

</details>

<details>
<summary>Source details and API properties (22)</summary>

- Dependencies
  - `../../internal/default-labels`
  - `../../internal/icons`
  - `../../internal/nested-layer`
  - `../../providers/DgaContext`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `none`
- Design tokens
  - `--ddga-color-border`
  - `--ddga-color-card`
  - `--ddga-color-card-foreground`
  - `--ddga-color-foreground`
  - `--ddga-color-muted`
  - `--ddga-color-ring`
  - `--ddga-font-size-lg`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-semibold`
  - `--ddga-radius-md`
  - `--ddga-shadow-lg`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-text-secondary`
  - `--ddga-z-modal`
  - `--ddga-z-overlay`

#### Drawer

- `children` · `ReactNode` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Slot or schema

- `open` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `defaultOpen` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `onOpenChange` · `(open: boolean) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · DOM event `dga-open-change`

- `modal` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · [Modal behavior](overlays.md) · `modal()`

#### DrawerBody

Element attributes and children.

#### DrawerClose

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### DrawerContent

- `side` · `"start" | "end" | "top" | "bottom"` · default `'end'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `size` · `"sm" | "md" | "lg" | "full"` · default `'md'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `showCloseButton` · `boolean` · default `true`
  Show the corner X close button. Defaults to `true`.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `closeLabel` · `string` · default unspecified
  Localized aria-label for the close button. Defaults to `"Close"`, or `"إغلاق"` when the DgaProvider
  locale is Arabic.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `forceMount` · `true` · default unspecified
  Used to force mounting when more control is needed. Useful when controlling animation with React
  animation libraries.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onOpenAutoFocus` · `(event: Event) => void` · default unspecified
  Event handler called when auto-focusing on open. Can be prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onCloseAutoFocus` · `(event: Event) => void` · default unspecified
  Event handler called when auto-focusing on close. Can be prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `deferPointerDownOutside` · `boolean` · default unspecified
  When `true`, a `'pointerdown'` event outside of the layered element will wait for the interaction's
  click event before dispatching, allowing third-party code to stop propagation of later events and cancel
  dismissal.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onEscapeKeyDown` · `(event: KeyboardEvent) => void` · default unspecified
  Event handler called when the escape key is down. Can be prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onPointerDownOutside` · `(event: PointerDownOutsideEvent) => void` · default unspecified
  Event handler called when the a `pointerdown` event happens outside of the `DismissableLayer`. Can be
  prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onFocusOutside` · `(event: FocusOutsideEvent) => void` · default unspecified
  Event handler called when the focus moves outside of the `DismissableLayer`. Can be prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onInteractOutside` · `(event: PointerDownOutsideEvent | FocusOutsideEvent) => void` · default unspecified
  Event handler called when an interaction happens outside the `DismissableLayer`. Specifically, when a
  `pointerdown` event happens outside or focus moves outside of it. Can be prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### DrawerDescription

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### DrawerFooter

Element attributes and children.

#### DrawerHeader

Element attributes and children.

#### DrawerTitle

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### DrawerTrigger

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

</details>

<a id="dropdown"></a>

## Dropdown

**Form inputs** · `DgaDropdown` · base `Select` · Extension API

React dropdown field with single and multiple selection, in-panel search, grouped options, and full field wiring. Built on cmdk for fast filtering in Arabic and English.

### Accessibility and behavior

The trigger reports `aria-haspopup`, and the field label, helper text, and error use the same wiring as TextInput. Inside the panel, the search input and option list follow the combobox pattern from cmdk. Arrow keys move through options, Enter toggles the highlighted one, and Escape closes.

Selected values are announced, and in multiple mode each selection stays visible in the trigger.

[PHP and Blade examples](examples.md#dropdown) · [View](../resources/views/components/dropdown.blade.php) · [Class](../src/Components/DgaDropdown.php)

**Declared Blade inputs** · `id`, `name`, `label`, `helperText`, `helperIcon`, `leadingIcon`, `error`, `errorMessage`, `required`, `disabled`, `readOnly`, `size`, `variant`, `options`, `multiple`, `value`, `defaultValue`, `open`, `defaultOpen`, `emptyOption`, `placeholder`, `searchable`, `emptyMessage`, `searchPlaceholder`, `form`, `autoComplete`, `getLabel`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**قائمة منسدلة**

حقل قائمة منسدلة في React باختيار مفرد ومتعدد، بحث داخل اللوحة، خيارات مجمعة، وربط كامل للحقل. مبني على cmdk للتصفية السريعة بالعربية والإنجليزية.

</div>

</details>

<details>
<summary>Source details and API properties (44)</summary>

- Dependencies
  - `../../field`
  - `../../hooks/useFormReset`
  - `../../internal/icons`
  - `../../providers/DgaContext`
  - `../../utils/cn`
  - `class-variance-authority`
  - `cmdk`
  - `radix-ui`
  - `react`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `border-color .15s,box-shadow .15s,background-color .15s`
  - `clip-path .4s ease-out`
  - `.12s cubic-bezier(.16,1,.3,1) ddga-dropdown-in`
  - `80ms ease-in ddga-dropdown-out`
  - `none`
- Design tokens
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-error-700`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-regular`
  - `--ddga-font-weight-semibold`
  - `--ddga-gray-100`
  - `--ddga-gray-200`
  - `--ddga-gray-25`
  - `--ddga-gray-300`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-gray-700`
  - `--ddga-gray-950`
  - `--ddga-radius-md`
  - `--ddga-radius-sm`
  - `--ddga-radius-xs`
  - `--ddga-shadow-2xl`
  - `--ddga-shadow-md`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-text-error`
  - `--ddga-text-placeholder`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`
  - `--ddga-text-tertiary`
  - `--ddga-z-popover`

#### Dropdown

- `size` · `"md" | "lg"` · default `'lg'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `variant` · `"default" | "filled-lighter" | "filled-darker"` · default `'default'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `open` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `defaultOpen` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `onOpenChange` · `(open: boolean) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · DOM event `dga-open-change`

- `label` · `react.ReactNode` · default unspecified
  Visible label above the trigger.
  Laravel mapping · Blade prop

- `helperText` · `react.ReactNode` · default unspecified
  Hint shown below the trigger when there's no error.
  Laravel mapping · Blade prop

- `helperIcon` · `react.ReactNode` · default unspecified
  16px icon before `helperText` (SDGA "Swap Icon"). Defaults to the SDGA info-circle.
  Laravel mapping · Blade prop

- `leadingIcon` · `react.ReactNode` · default unspecified
  20px decorative icon before the value (SDGA "Leading icon").
  Laravel mapping · Blade prop

- `errorMessage` · `react.ReactNode` · default unspecified
  Message shown below the trigger when `error` is true.
  Laravel mapping · Blade prop

- `error` · `boolean` · default unspecified
  Marks the field invalid - sets `aria-invalid` and the error border.
  Laravel mapping · Blade prop

- `required` · `boolean` · default unspecified
  Adds the required asterisk and `aria-required`; with `name`, blocks native submit while empty.
  Laravel mapping · Blade prop

- `name` · `string` · default unspecified
  Submits the selection under this name in native forms (`FormData`). Single submits the value, or `""`
  when empty. `multiple` submits one entry per value under this exact name (read with `getAll(name)`; pass
  `name="cities[]"` for PHP and Laravel), and nothing when empty.
  Laravel mapping · Blade prop

- `form` · `string` · default unspecified
  Associates the hidden inputs with a `<form>` by id, like the native `form` attribute.
  Laravel mapping · Blade prop

- `disabled` · `boolean` · default unspecified
  Disables the trigger entirely.
  Laravel mapping · Blade prop

- `readOnly` · `boolean` · default unspecified
  Shows the value but blocks opening (SDGA Read-only).
  Laravel mapping · Blade prop

- `placeholder` · `react.ReactNode` · default unspecified
  Placeholder shown when nothing is selected.
  Laravel mapping · Blade prop

- `searchable` · `boolean` · default `false`
  Render the in-panel filter input (combobox behavior). Off by default - the plain SDGA dropdown. A hidden
  focusable input is kept either way for cmdk's keyboard model.
  Laravel mapping · Blade prop

- `searchPlaceholder` · `string` · default `'Search…'`
  Placeholder for the filter input when `searchable`.
  Laravel mapping · Blade prop

- `emptyMessage` · `react.ReactNode` · default `'No results.'`
  Shown when a filter matches nothing.
  Laravel mapping · Blade prop

- `getLabel` · `(value: string) => ReactNode` · default unspecified
  Override the trigger label resolver (e.g. async-loaded options).
  Laravel mapping · Blade prop

- `id` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `className` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · HTML attribute. Check target element.

- `aria-label` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · HTML attribute. Check target element.

- `aria-labelledby` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · HTML attribute. Check target element.

- `children *` · `react.ReactNode` · default unspecified
  `<DropdownItem>` (+ optional `DropdownGroup` / `DropdownSeparator`).
  Laravel mapping · Slot or schema

- `multiple` · `false` · default `false`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `value` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `defaultValue` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `onValueChange` · `(value: string) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · DOM event `dga-change`

#### DropdownGroup

- `heading` · `react.ReactNode` · default unspecified
  Optional heading to render for this group.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `children` · `ReactNode` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Slot or schema

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `value` · `string` · default unspecified
  If no heading is provided, you must provide a value that is unique for this group.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `forceMount` · `boolean` · default unspecified
  Whether this group is forcibly rendered regardless of filtering.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### DropdownItem

- `value *` · `string` · default unspecified
  Stable value for filtering + selection.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `keywords` · `string[]` · default unspecified
  Extra search terms cmdk matches against the filter input.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `disabled` · `boolean` · default unspecified
  Whether this item is currently disabled.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onSelect` · `(value: string) => void` · default unspecified
  Fires alongside the root's `onValueChange`.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `children` · `ReactNode` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Slot or schema

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `forceMount` · `boolean` · default unspecified
  Whether this item is forcibly rendered regardless of filtering.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### DropdownSeparator

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `alwaysRender` · `boolean` · default unspecified
  Whether this separator should always be rendered. Useful if you disable automatic filtering.
  Laravel mapping · Compound child. See its parent configuration or slot.

</details>

<a id="dropdown-menu"></a>

## DropdownMenu

**Overlays** · `DgaDropdownMenu` · base `DgaComponent` · Custom API

React dropdown action menu built on Radix with items, checkbox and radio items, labels, separators, sub-menus, and trailing slots. Full keyboard and RTL support.

### Accessibility and behavior

Radix provides the menu pattern: the trigger opens a `role="menu"` list, arrow keys move between items, typing jumps to a match, Enter activates, and Escape closes and returns focus. Checkbox and radio items expose `aria-checked`.

Sub-menus open with the arrow key that points into the reading direction, so they work in RTL.

[PHP and Blade examples](examples.md#dropdown-menu) · [View](../resources/views/components/dropdown-menu.blade.php) · [Class](../src/Components/DgaDropdownMenu.php)

**Declared Blade inputs** · `items`, `trigger`, `label`, `disabled`, `open`, `defaultOpen`, `modal`, `loop`, `align`, `side`, `sideOffset`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**قائمة إجراءات**

قائمة إجراءات منسدلة في React مبنية على Radix، مع عناصر، مربعات اختيار، أزرار اختيار، تسميات، فواصل، قوائم فرعية، وفتحات نهائية. تدعم لوحة المفاتيح والاتجاه من اليمين إلى اليسار بالكامل.

</div>

</details>

<details>
<summary>Source details and API properties (77)</summary>

- Dependencies
  - `../../internal/icons`
  - `../../providers/DgaContext`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(forced-colors:active)`
  - `(prefers-reduced-motion:reduce)`
- Motion
  - `.12s cubic-bezier(.16,1,.3,1) ddga-dropdown-menu-in`
  - `80ms ease-in ddga-dropdown-menu-out`
  - `none`
- Design tokens
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-error-200`
  - `--ddga-error-50`
  - `--ddga-font-size-base`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-bold`
  - `--ddga-font-weight-regular`
  - `--ddga-gray-100`
  - `--ddga-gray-200`
  - `--ddga-gray-400`
  - `--ddga-gray-800`
  - `--ddga-radius-md`
  - `--ddga-radius-sm`
  - `--ddga-sa-400`
  - `--ddga-sa-50`
  - `--ddga-shadow-2xl`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-text-brand`
  - `--ddga-text-error`
  - `--ddga-text-primary`
  - `--ddga-z-popover`

#### DropdownMenu

- `children` · `ReactNode` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Slot or schema

- `dir` · `Direction` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · HTML attribute. Check target element.

- `open` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `defaultOpen` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `onOpenChange` · `(open: boolean) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · DOM event `dga-open-change`

- `modal` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · [Modal behavior](overlays.md) · `modal()`

#### DropdownMenuCheckboxItem

- `onSelect` · `(event: Event) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `disabled` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `textValue` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `checked` · `CheckedState` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onCheckedChange` · `(checked: boolean) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### DropdownMenuContent

- `forceMount` · `true` · default unspecified
  Used to force mounting when more control is needed. Useful when controlling animation with React
  animation libraries.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onCloseAutoFocus` · `(event: Event) => void` · default unspecified
  Event handler called when auto-focusing on close. Can be prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `loop` · `boolean` · default `false`
  Whether keyboard navigation should loop around
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onEscapeKeyDown` · `(event: KeyboardEvent) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onPointerDownOutside` · `(event: PointerDownOutsideEvent) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onFocusOutside` · `(event: FocusOutsideEvent) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onInteractOutside` · `(event: PointerDownOutsideEvent | FocusOutsideEvent) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `side` · `"top" | "right" | "bottom" | "left"` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `sideOffset` · `number` · default `6`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `align` · `"center" | "start" | "end"` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `alignOffset` · `number` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `arrowPadding` · `number` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `avoidCollisions` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `collisionBoundary` · `Element | Element[]` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `collisionPadding` · `number | Partial<Record<"top" | "right" | "bottom" | "left", number>>` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `collisionStrategy` · `CollisionStrategy` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `sticky` · `Sticky` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `hideWhenDetached` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `updatePositionStrategy` · `UpdatePositionStrategy` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### DropdownMenuGroup

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### DropdownMenuItem

- `destructive` · `boolean` · default unspecified
  Style as a destructive action (red text, red hover). House extension - not in SDGA Menu.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `startIcon` · `react.ReactNode` · default unspecified
  Icon rendered before the label, sized to SDGA's 24px.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `trailing` · `react.ReactNode` · default unspecified
  Trailing element (SDGA "trail"): a counter, icon, `<Tag>`, `<Switch>`, or `<Button>`. Interactive
  trailing content must `stopPropagation()` on its own click (or set `onSelect={(e) =>
  e.preventDefault()}` on this item) - otherwise the click bubbles to the row and closes the menu.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `asChild` · `boolean` · default unspecified
  Render the single child (a router `<Link>`) as the item; `startIcon` and `trailing` land inside it.
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `onSelect` · `(event: Event) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `disabled` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `textValue` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### DropdownMenuLabel

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### DropdownMenuRadioGroup

- `value` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onValueChange` · `(value: string) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### DropdownMenuRadioItem

- `onSelect` · `(event: Event) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `disabled` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `textValue` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `value *` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### DropdownMenuSeparator

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### DropdownMenuSub

- `children` · `ReactNode` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Slot or schema

- `open` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `defaultOpen` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onOpenChange` · `(open: boolean) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### DropdownMenuSubContent

- `loop` · `boolean` · default `false`
  Whether keyboard navigation should loop around
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onEscapeKeyDown` · `(event: KeyboardEvent) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onPointerDownOutside` · `(event: PointerDownOutsideEvent) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onFocusOutside` · `(event: FocusOutsideEvent) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onInteractOutside` · `(event: PointerDownOutsideEvent | FocusOutsideEvent) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `forceMount` · `true` · default unspecified
  Used to force mounting when more control is needed. Useful when controlling animation with React
  animation libraries.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `align` · `AlignSubContent` · default unspecified
  Controls the direction the subcontent appears from its anchor menu item Default: start
  Laravel mapping · Compound child. See its parent configuration or slot.

- `sideOffset` · `number` · default `6`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `alignOffset` · `number` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `arrowPadding` · `number` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `avoidCollisions` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `collisionBoundary` · `Element | Element[]` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `collisionPadding` · `number | Partial<Record<"top" | "right" | "bottom" | "left", number>>` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `collisionStrategy` · `CollisionStrategy` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `sticky` · `Sticky` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `hideWhenDetached` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `updatePositionStrategy` · `UpdatePositionStrategy` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### DropdownMenuSubTrigger

- `startIcon` · `react.ReactNode` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `disabled` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `textValue` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### DropdownMenuTrigger

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

</details>

<a id="empty-state"></a>

## EmptyState

**Feedback** · `DgaEmptyState` · base `EmptyState` · Extension API

React empty state for no data, no results, and error screens, with media, title, description, and actions, or composable parts. RTL ready.

### Accessibility and behavior

The title is a heading and the description is text, so the state is announced in order. Media is decorative and hidden from assistive technology.

Actions are real buttons or links, so keyboard users can recover without leaving the page.

[PHP and Blade examples](examples.md#empty-state) · [View](../resources/views/components/empty-state.blade.php) · [Class](../src/Components/DgaEmptyState.php)

**Declared Blade inputs** · `variant`, `size`, `icon`, `title`, `description`, `action`, `secondaryAction`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**حالة فارغة**

مكون حالة فارغة في React لشاشات بلا بيانات أو بلا نتائج ولشاشات الخطأ، مع وسائط، عنوان، وصف، وإجراءات، أو أجزاء قابلة للتركيب. جاهز للاتجاه العربي.

</div>

</details>

<details>
<summary>Source details and API properties (11)</summary>

- Dependencies
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(forced-colors:active)`
- Motion
  - `none declared`
- Design tokens
  - `--ddga-empty-state-icon-size`
  - `--ddga-empty-state-media-size`
  - `--ddga-empty-state-tint-bg`
  - `--ddga-empty-state-tint-fg`
  - `--ddga-error-200`
  - `--ddga-error-50`
  - `--ddga-error-600`
  - `--ddga-font-size-base`
  - `--ddga-font-size-lg`
  - `--ddga-font-size-sm`
  - `--ddga-font-size-xl`
  - `--ddga-font-weight-semibold`
  - `--ddga-gray-100`
  - `--ddga-gray-300`
  - `--ddga-gray-600`
  - `--ddga-radius-full`
  - `--ddga-space-12`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-space-5`
  - `--ddga-space-6`
  - `--ddga-space-8`
  - `--ddga-success-200`
  - `--ddga-success-50`
  - `--ddga-success-600`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`

#### EmptyState

- `variant` · `"search" | "default" | "error" | "success"` · default `'default'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `size` · `"sm" | "md" | "lg"` · default `'md'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `icon` · `react.ReactNode` · default unspecified
  Leading media (icon or illustration). Pass `false` to hide the media. Defaults to a variant-appropriate
  icon. Ignored when `children` is set.
  Laravel mapping · Blade prop

- `title` · `react.ReactNode` · default unspecified
  Title. Ignored when `children` is set.
  Laravel mapping · Blade prop

- `description` · `react.ReactNode` · default unspecified
  Supporting description below the title. Ignored when `children` is set.
  Laravel mapping · Blade prop

- `action` · `react.ReactNode` · default unspecified
  Primary action, e.g. a `<Button>`. Ignored when `children` is set.
  Laravel mapping · Blade prop

- `secondaryAction` · `react.ReactNode` · default unspecified
  Secondary action beside the primary one. Ignored when `children` is set.
  Laravel mapping · Blade prop

- `asChild` · `boolean` · default unspecified
  Render the consumer's own element as the root (Radix `Slot`) instead of a `<div>`, so the empty-state
  surface can compose with a custom container. As with the other composable parts, supply a single child
  element.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### EmptyStateActions

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### EmptyStateDescription

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### EmptyStateMedia

Element attributes and children.

#### EmptyStateTitle

- `asChild` · `boolean` · default unspecified
  Override the heading element (e.g. render an `<h2>` on full-page states).
  Laravel mapping · React composition or ref. Use a slot or template reference.

</details>

<a id="field"></a>

## Field

**Form inputs** · `DgaField` · base `DgaComponent` · Custom API

Associates labels, help and errors with a control.

### Accessibility and behavior

Use meaningful landmarks, a visible accessible name and native keyboard semantics.

[PHP and Blade examples](examples.md#field) · [View](../resources/views/components/field.blade.php) · [Class](../src/Components/DgaField.php)

**Declared Blade inputs** · `id`, `name`, `label`, `helperText`, `helperIcon`, `error`, `errorMessage`, `required`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**مجموعة الحقل**

يربط التسمية والتعليمات ورسالة الخطأ بالحقل.

</div>

</details>

<details>
<summary>Source details and API properties (11)</summary>

- Dependencies
  - `../internal/icons`
  - `../utils/cn`
  - `./FieldMessage`
  - `./use-field-a11y`
  - `radix-ui`
  - `react`
- Media rules
  - `inherited`
- Motion
  - `none declared`
- Design tokens
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-regular`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-text-error`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`

#### Field

- `id` · `string` · default unspecified
  Id for the control (`FieldControl`'s child); defaults to a generated one.
  Laravel mapping · Blade prop

- `required` · `boolean` · default unspecified
  Sets `required` on the control and shows the `*` on `FieldLabel`.
  Laravel mapping · Blade prop

- `error` · `boolean` · default unspecified
  Marks the control invalid without an error message. A non-empty `FieldError` already does.
  Laravel mapping · Blade prop

#### FieldControl

- `children *` · `react.ReactElement<unknown, string | react.JSXElementConstructor<any>>` · default unspecified
  One element (`<input type="file">`, `<select>`) that receives the id and ARIA wiring.
  Laravel mapping · Slot or schema

#### FieldError

- `children` · `react.ReactNode` · default unspecified
  The message. Empty (`undefined`, `null`, `''`) renders nothing and leaves the control valid.
  Laravel mapping · Slot or schema

#### FieldHelper

- `children` · `react.ReactNode` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Slot or schema

- `icon` · `react.ReactNode` · default unspecified
  16px leading icon; defaults to the SDGA info glyph.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### FieldLabel

Element attributes and children.

#### FieldMessage

- `id` · `string` · default unspecified
  Target for a control's `aria-describedby`. Omit for a form-level message with no control.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `variant *` · `"error" | "helper"` · default unspecified
  `error` announces politely; `helper` is static.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `icon` · `react.ReactNode` · default unspecified
  Optional 16px leading feedback icon (SDGA helper/error glyph).
  Laravel mapping · Compound child. See its parent configuration or slot.

- `children` · `react.ReactNode` · default unspecified
  The message. Empty (`undefined`, `null`, `''`) renders nothing.
  Laravel mapping · Slot or schema

</details>

<a id="file-upload"></a>

## FileUpload

**Form inputs** · `DgaFileUpload` · base `FileUpload` · Extension API

React file upload with drag and drop, accept and size validation, per-file status and progress, and a compact button variant. Controlled or uncontrolled, RTL ready.

### Accessibility and behavior

The drop zone is also a button, so keyboard users can open the file picker with Enter or Space. Rejections are announced through a `role="alert"` list with the reason for each file.

Each file row exposes its status and a labelled remove button. The field label, helper text, and error are wired like TextInput.

[PHP and Blade examples](examples.md#file-upload) · [View](../resources/views/components/file-upload.blade.php) · [Class](../src/Components/DgaFileUpload.php)

**Declared Blade inputs** · `id`, `name`, `variant`, `files`, `accept`, `maxSize`, `maxFiles`, `multiple`, `disabled`, `required`, `label`, `title`, `description`, `buttonLabel`, `error`, `errorMessage`, `removeLabel`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**رفع الملفات**

مكون رفع ملفات في React بالسحب والإفلات، مع التحقق من النوع والحجم، حالة وتقدم لكل ملف، ونمط زر مضغوط. يعمل خاضعاً للتحكم أو دونه، وجاهز للاتجاه العربي.

</div>

</details>

<details>
<summary>Source details and API properties (22)</summary>

- Dependencies
  - `../../field`
  - `../../hooks/useFormReset`
  - `../../internal/icons`
  - `../../utils/cn`
  - `../Button`
  - `../Spinner`
  - `react`
- Media rules
  - `(forced-colors:active)`
- Motion
  - `background-color .15s,color .15s`
  - `color .15s`
- Design tokens
  - `--ddga-color-error`
  - `--ddga-color-error-foreground`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-color-ring`
  - `--ddga-color-secondary-hover`
  - `--ddga-color-success`
  - `--ddga-color-success-foreground`
  - `--ddga-error-700`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-medium`
  - `--ddga-font-weight-regular`
  - `--ddga-gray-200`
  - `--ddga-gray-400`
  - `--ddga-radius-full`
  - `--ddga-radius-sm`
  - `--ddga-space-2`
  - `--ddga-space-4`
  - `--ddga-space-6`
  - `--ddga-success-25`
  - `--ddga-success-700`
  - `--ddga-text-error`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`

#### FileUpload

- `variant` · `"button" | "dropzone"` · default `'dropzone'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `files` · `UploadFile[]` · default unspecified
  Controlled list of files to render. The consumer is the source of truth. With `name`, the native input
  mirrors this list, so the files submit through `FormData` (multipart) and `required` passes once the
  list is non-empty. `form.reset()` doesn't clear the list; clear `files` in your own reset handler. Omit
  it for an uncontrolled field: the component keeps the selected files, shows a remove button per file,
  and `form.reset()` clears them.
  Laravel mapping · Blade prop

- `onFilesAdded` · `(accepted: File[]) => void` · default unspecified
  Called with the files that passed validation. When `files` is controlled, wrap each in an {@link
  UploadFile} (assigning an `id`) and start the upload.
  Laravel mapping · DOM event `dga-files-added`

- `onFilesRejected` · `(rejections: FileRejection[]) => void` · default unspecified
  Called with files that failed validation. Never enter `files`.
  Laravel mapping · DOM event `dga-files-rejected`

- `onRemove` · `(id: string) => void` · default unspecified
  Per-row remove handler. Omit to hide the remove button (uncontrolled fields always show it).
  Laravel mapping · DOM event `dga-file-remove`

- `accept` · `string` · default unspecified
  Native `accept` string (e.g. `'image/*,.pdf'`). Also drives validation.
  Laravel mapping · Blade prop

- `maxSize` · `number` · default unspecified
  Maximum size per file, in bytes.
  Laravel mapping · Blade prop

- `maxFiles` · `number` · default unspecified
  Maximum total files (existing + incoming). When `multiple` is false this is forced to 1.
  Laravel mapping · Blade prop

- `multiple` · `boolean` · default `true`
  Allow selecting/dropping more than one file. Defaults to true.
  Laravel mapping · Blade prop

- `disabled` · `boolean` · default `false`
  Disables the drop zone / button and the picker.
  Laravel mapping · Blade prop

- `required` · `boolean` · default unspecified
  Marks the field required: renders the asterisk and sets the input's `required` attribute.
  Laravel mapping · Blade prop

- `label` · `react.ReactNode` · default unspecified
  Visible field label, auto-associated to the input.
  Laravel mapping · Blade prop

- `title` · `react.ReactNode` · default `'Drag and drop files here to upload'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `description` · `react.ReactNode` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `buttonLabel` · `react.ReactNode` · default `'Browse Files'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `errorMessage` · `react.ReactNode` · default unspecified
  Message shown below the field when `error` is true.
  Laravel mapping · Blade prop

- `error` · `boolean` · default unspecified
  Marks the field invalid: sets `aria-invalid` and error styling.
  Laravel mapping · Blade prop

- `removeLabel` · `string` · default `'Remove'`
  Accessible label for the per-row remove button. Defaults to `'Remove'`.
  Laravel mapping · Blade prop

- `id` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `className` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · HTML attribute. Check target element.

- `aria-label` · `string` · default unspecified
  Defines a string value that labels the current element.
  Laravel mapping · HTML attribute. Check target element.

- `aria-labelledby` · `string` · default unspecified
  Identifies the element (or elements) that labels the current element.
  Laravel mapping · HTML attribute. Check target element.

</details>

<a id="filtration"></a>

## Filtration

**Overlays** · `DgaFiltration` · base `DgaComponent` · Custom API

React faceted filter panel, overlay or inline, with sections, checkbox filters, a results count, and Apply and Clear buttons. State stays in your code.

### Accessibility and behavior

Each section is a `role="group"` named by its heading, and the overlay trigger exposes `aria-expanded` and `aria-controls`. Filters inside are real checkboxes and inputs with labels.

Apply and Clear are buttons, and the results count is text so screen readers can read how many matches remain.

[PHP and Blade examples](examples.md#filtration) · [View](../resources/views/components/filtration.blade.php) · [Class](../src/Components/DgaFiltration.php)

**Declared Blade inputs** · `items`, `options`, `trigger`, `label`, `name`, `open`, `defaultOpen`, `overlay`, `size`, `value`, `defaultValue`, `searchable`, `searchPlaceholder`, `collapseAfter`, `applyLabel`, `clearLabel`, `closeOnApply`, `multiple`, `disabled`, `side`, `align`, `sideOffset`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**لوح تصفية**

لوحة مرشحات متعددة الأوجه في React، منبثقة أو مضمنة، مع أقسام، مرشحات بمربعات اختيار، عداد نتائج، وزري التطبيق والمسح. تبقى الحالة في كودك.

</div>

</details>

<details>
<summary>Source details and API properties (71)</summary>

- Dependencies
  - `../../internal/icons`
  - `../../utils/cn`
  - `../Button`
  - `../Checkbox`
  - `../Popover`
  - `../SearchBox`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `transform .15s`
- Design tokens
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-foreground`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-color-ring`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-medium`
  - `--ddga-font-weight-regular`
  - `--ddga-font-weight-semibold`
  - `--ddga-radius-sm`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-space-5`
  - `--ddga-text-brand`
  - `--ddga-text-primary`
  - `--ddga-text-tertiary`

#### Filtration

- `overlay` · `boolean` · default `true`
  Floating overlay anchored to the trigger (default) vs an embedded inline panel.
  Laravel mapping · Blade prop

- `open` · `boolean` · default unspecified
  Controlled open state (overlay only).
  Laravel mapping · Blade prop

- `defaultOpen` · `boolean` · default unspecified
  Uncontrolled initial open state (overlay only).
  Laravel mapping · Blade prop

- `onOpenChange` · `(open: boolean) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · DOM event `dga-open-change`

- `children` · `react.ReactNode` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Slot or schema

#### FiltrationCheckboxFilter

- `options *` · `FiltrationCheckboxOption[]` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `value` · `string[]` · default unspecified
  Controlled selected values.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `defaultValue` · `string[]` · default unspecified
  Uncontrolled initial selected values.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onValueChange` · `(next: string[]) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `searchable` · `boolean` · default `false`
  Show a search field that filters options by label.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `searchPlaceholder` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `searchLabel` · `string` · default `'Search options'`
  Accessible label for the search field (it has no visible label).
  Laravel mapping · Compound child. See its parent configuration or slot.

- `collapseAfter` · `number` · default unspecified
  Collapse to the first N options behind a "Show more" toggle.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `showMoreLabel` · `(remaining: number) => ReactNode` · default unspecified
  Maps the hidden-count → the expand button label. Default `Show {n} more`.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `showLessLabel` · `react.ReactNode` · default `'Show less'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `aria-label` · `string` · default unspecified
  Defines a string value that labels the current element.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `aria-labelledby` · `string` · default unspecified
  Identifies the element (or elements) that labels the current element.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `className` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### FiltrationFooter

- `applyLabel` · `react.ReactNode` · default `'Apply Filters'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `clearLabel` · `react.ReactNode` · default `'Clear Filter'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `appliedCount` · `number` · default unspecified
  Appended to the apply label as `(n)`.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onApply` · `() => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onClear` · `() => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `closeOnApply` · `boolean` · default `true`
  Close the overlay when Apply is pressed (overlay only). Default `true`.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### FiltrationOption

- `children *` · `react.ReactNode` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Slot or schema

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `value *` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `checked` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `required` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### FiltrationOptionList

- `name` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `form` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `required` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `disabled` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `dir` · `Direction` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `orientation` · `Orientation` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `loop` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `defaultValue` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `value` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onValueChange` · `(value: string) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### FiltrationPanel

- `deferPointerDownOutside` · `boolean` · default unspecified
  When `true`, a `'pointerdown'` event outside of the layered element will wait for the interaction's
  click event before dispatching, allowing third-party code to stop propagation of later events and cancel
  dismissal.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onEscapeKeyDown` · `(event: KeyboardEvent) => void` · default unspecified
  Event handler called when the escape key is down. Can be prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onPointerDownOutside` · `(event: PointerDownOutsideEvent) => void` · default unspecified
  Event handler called when the a `pointerdown` event happens outside of the `DismissableLayer`. Can be
  prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onFocusOutside` · `(event: FocusOutsideEvent) => void` · default unspecified
  Event handler called when the focus moves outside of the `DismissableLayer`. Can be prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onInteractOutside` · `(event: PointerDownOutsideEvent | FocusOutsideEvent) => void` · default unspecified
  Event handler called when an interaction happens outside the `DismissableLayer`. Specifically, when a
  `pointerdown` event happens outside or focus moves outside of it. Can be prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `forceMount` · `true` · default unspecified
  Used to force mounting when more control is needed. Useful when controlling animation with React
  animation libraries.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onOpenAutoFocus` · `(event: Event) => void` · default unspecified
  Event handler called when auto-focusing on open. Can be prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onCloseAutoFocus` · `(event: Event) => void` · default unspecified
  Event handler called when auto-focusing on close. Can be prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `loopFocus` · `boolean` · default `true`
  When `true`, tabbing from the last item will focus the first tabbable and shift+tab from the first item
  will focus the last tabbable. When `false`, tabbing out of the content follows the trigger's place in
  the tab order: tab from the last item focuses the next tabbable after the trigger, and shift+tab from
  the first item focuses the trigger. Only applies to non-modal popovers, modal popovers always loop
  focus.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `side` · `"top" | "right" | "bottom" | "left"` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `sideOffset` · `number` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `align` · `"center" | "start" | "end"` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `alignOffset` · `number` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `arrowPadding` · `number` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `avoidCollisions` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `collisionBoundary` · `Element | Element[]` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `collisionPadding` · `number | Partial<Record<"top" | "right" | "bottom" | "left", number>>` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `collisionStrategy` · `CollisionStrategy` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `sticky` · `Sticky` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `hideWhenDetached` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `updatePositionStrategy` · `UpdatePositionStrategy` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### FiltrationResults

- `aria-label` · `string` · default unspecified
  Names the applied-filters chip group for assistive tech, e.g. "Applied filters".
  Laravel mapping · Compound child. See its parent configuration or slot.

#### FiltrationSection

- `label *` · `react.ReactNode` · default unspecified
  Section heading (Text sm/Semibold).
  Laravel mapping · Compound child. See its parent configuration or slot.

- `count` · `number` · default unspecified
  Selected-count badge; rendered via `formatCount`.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `formatCount` · `(count: number) => ReactNode` · default unspecified
  Maps `count` → the suffix text. Defaults to `(n selections)`. Override for i18n.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### FiltrationTrigger

- `size` · `"sm" | "md" | "lg" | "icon" | "icon-md" | "icon-sm" | "icon-xs"` · default `'lg'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `fullWidth` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onColor` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `loading` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `startIcon` · `react.ReactNode` · default unspecified
  Leading icon. For an icon-only button pass the glyph as `children` with an icon size and an
  `aria-label`.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `endIcon` · `react.ReactNode` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `iconFlip` · `boolean` · default unspecified
  Flip start/end icons horizontally in RTL (for chevrons, arrows, etc.)
  Laravel mapping · Compound child. See its parent configuration or slot.

</details>

<a id="floating-button"></a>

## FloatingButton

**Actions & buttons** · `DgaFloatingButton` · base `DgaButton` · Extension API

React floating action button for the one primary action on a screen: icon-only or extended pill, on plain or colored surfaces, with asChild for links. RTL-aware.

### Accessibility and behavior

The `icon` is decorative, so an icon-only FloatingButton must carry an `aria-label` that names the action. The extended pill uses its visible `children` as the accessible name. The disabled state is exposed through `aria-disabled` so the control stays discoverable.

Because the button floats, check that it does not overlap focusable content and that its contrast holds on the surface behind it.

[PHP and Blade examples](examples.md#floating-button) · [View](../resources/views/components/floating-button.blade.php) · [Class](../src/Components/DgaFloatingButton.php)

**Declared Blade inputs** · `variant`, `size`, `onColor`, `iconFlip`, `icon`, `disabled`, `type`, `label`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**زر عائم**

زر إجراء عائم (FAB) في React للإجراء الرئيسي الوحيد في الشاشة: أيقونة فقط أو حبة ممتدة، على سطح عادي أو ملون، مع asChild للروابط. يراعي الاتجاه من اليمين إلى اليسار.

</div>

</details>

<details>
<summary>Source details and API properties (7)</summary>

- Dependencies
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `background-color .15s,color .15s`
  - `none`
- Design tokens
  - `--ddga-alpha-white-20`
  - `--ddga-alpha-white-30`
  - `--ddga-alpha-white-40`
  - `--ddga-alpha-white-60`
  - `--ddga-alpha-white-70`
  - `--ddga-alpha-white-80`
  - `--ddga-color-primary`
  - `--ddga-color-primary-active`
  - `--ddga-color-primary-foreground`
  - `--ddga-color-primary-hover`
  - `--ddga-color-secondary`
  - `--ddga-color-secondary-hover`
  - `--ddga-font-size-base`
  - `--ddga-font-weight-medium`
  - `--ddga-gray-200`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-gray-600`
  - `--ddga-gray-700`
  - `--ddga-gray-800`
  - `--ddga-gray-950`
  - `--ddga-radius-full`
  - `--ddga-sa-800`
  - `--ddga-space-2`
  - `--ddga-space-4`
  - `--ddga-space-5`
  - `--ddga-text-primary`

#### FloatingButton

- `variant` · `"primary" | "secondary" | "black"` · default `'primary'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `size` · `"sm" | "lg"` · default `'lg'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `onColor` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `icon *` · `react.ReactNode` · default unspecified
  Lead action glyph, rendered at 24px (e.g. a plus for "create").
  Laravel mapping · Blade prop

- `children` · `react.ReactNode` · default unspecified
  Optional label. Present → an **extended** pill (icon + label, gap 8); omit → a circular **icon-only**
  FAB (then provide an `aria-label`).
  Laravel mapping · Slot or schema

- `iconFlip` · `boolean` · default unspecified
  Flip the icon horizontally in RTL (for directional glyphs).
  Laravel mapping · Blade prop

- `asChild` · `boolean` · default unspecified
  Render as the single child element instead of a `<button>`, to compose with router links:
  `<FloatingButton asChild icon={…}><a href="…" /></FloatingButton>`. `type` and native `disabled` are
  dropped; disabled then relies on `aria-disabled` + `tabIndex={-1}` (consumer must still gate the
  action).
  Laravel mapping · React composition or ref. Use a slot or template reference.

</details>

<a id="footer"></a>

## Footer

**App shell** · `DgaFooter` · base `DgaComponent` · Custom API

Grouped links, legal notices and platform identity.

### Accessibility and behavior

Use meaningful landmarks, a visible accessible name and native keyboard semantics.

[PHP and Blade examples](examples.md#footer) · [View](../resources/views/components/footer.blade.php) · [Class](../src/Components/DgaFooter.php)

**Declared Blade inputs** · `items`, `background`, `caption`, `logos`, `meta`, `legal`, `icons`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**التذييل**

مجموعات الروابط والمعلومات القانونية وهوية المنصة.

</div>

</details>

<details>
<summary>Source details and API properties (4)</summary>

- Dependencies
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(forced-colors:active)`
- Motion
  - `none declared`
- Design tokens
  - `--ddga-alpha-white-30`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-medium`
  - `--ddga-font-weight-semibold`
  - `--ddga-footer-legal-gap`
  - `--ddga-footer-logo-opacity`
  - `--ddga-layout-container-max`
  - `--ddga-layout-container-padding`
  - `--ddga-radius-xs`
  - `--ddga-sa-flag`
  - `--ddga-space-10`
  - `--ddga-space-12`
  - `--ddga-space-2`
  - `--ddga-space-4`
  - `--ddga-space-6`
  - `--ddga-space-8`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`

#### Footer

- `background` · `"default" | "dark"` · default `'default'`
  SDGA Background Color: gray-100 `default` or `dark` green (white text; pass `onColor` to the icon
  buttons).
  Laravel mapping · Blade prop

#### FooterCaption

Element attributes and children.

#### FooterColumn

Element attributes and children.

#### FooterGroup

- `label *` · `react.ReactNode` · default unspecified
  SDGA "Group Label": 16px medium with a 1px divider under it.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### FooterIcons

Element attributes and children.

#### FooterLegal

Element attributes and children.

#### FooterLegalInfo

Element attributes and children.

#### FooterLegalLinks

Element attributes and children.

#### FooterLink

- `asChild` · `boolean` · default unspecified
  Render as the child element (e.g. a router `<Link>`).
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `underline` · `boolean` · default unspecified
  Always underline (the SDGA legal links: Sitemap, RSS, Mobile App).
  Laravel mapping · Compound child. See its parent configuration or slot.

#### FooterLinks

Element attributes and children.

#### FooterLogos

Element attributes and children.

#### FooterMeta

Element attributes and children.

#### FooterNav

Element attributes and children.

</details>

<a id="header"></a>

## Header

**App shell** · `DgaHeader` · base `DgaComponent` · Custom API

Platform identity, navigation and user actions.

### Accessibility and behavior

Use meaningful landmarks, a visible accessible name and native keyboard semantics.

[PHP and Blade examples](examples.md#header) · [View](../resources/views/components/header.blade.php) · [Class](../src/Components/DgaHeader.php)

**Declared Blade inputs** · `items`, `fullWidth`, `brand`, `title`, `actions`, `href`, `label`, `background`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**الترويسة**

هوية المنصة وروابط التنقل وإجراءات المستخدم.

</div>

</details>

<details>
<summary>Source details and API properties (20)</summary>

- Dependencies
  - `../../internal/default-labels`
  - `../../internal/icons`
  - `../../utils/cn`
  - `../Button`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `background-color .15s,color .15s`
  - `transform .15s`
  - `background-color .15s`
  - `none`
- Design tokens
  - `--ddga-alpha-white-10`
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-foreground`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-color-muted-foreground`
  - `--ddga-color-primary`
  - `--ddga-color-primary-active`
  - `--ddga-color-primary-foreground`
  - `--ddga-color-primary-hover`
  - `--ddga-font-size-base`
  - `--ddga-font-size-lg`
  - `--ddga-font-size-sm`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-bold`
  - `--ddga-font-weight-medium`
  - `--ddga-font-weight-semibold`
  - `--ddga-gray-100`
  - `--ddga-gray-200`
  - `--ddga-gray-400`
  - `--ddga-gray-50`
  - `--ddga-gray-800`
  - `--ddga-layout-container-max`
  - `--ddga-layout-container-padding`
  - `--ddga-layout-container-padding-mobile`
  - `--ddga-radius-full`
  - `--ddga-radius-lg`
  - `--ddga-radius-md`
  - `--ddga-radius-sm`
  - `--ddga-sa-400`
  - `--ddga-sa-50`
  - `--ddga-sa-flag`
  - `--ddga-shadow-lg`
  - `--ddga-space-1`
  - `--ddga-space-10`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-space-6`
  - `--ddga-space-8`
  - `--ddga-text-brand`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`

#### Header

- `fullWidth` · `boolean` · default unspecified
  SDGA Full-width: let the bar content span edge to edge instead of a centered 1280px container.
  Laravel mapping · Blade prop

#### HeaderAction

- `asChild` · `boolean` · default unspecified
  Render as the child element (e.g. a router `<Link>`).
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `icon` · `react.ReactNode` · default unspecified
  Leading 24px icon.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `selected` · `boolean` · default unspecified
  Marks the current section: primary fill, white label, SA-400 selector bar (SDGA Selected).
  Laravel mapping · Compound child. See its parent configuration or slot.

- `iconOnly` · `boolean` · default unspecified
  Hide the label visually (it still names the control). With `asChild`, wrap your own label in a visually
  hidden element.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `iconPosition` · `"top" | "inline"` · default `'inline'`
  `inline` (default) sits the icon beside the label; `top` stacks it above a 12px label.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### HeaderActions

Element attributes and children.

#### HeaderBrand

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### HeaderMenuButton

Element attributes and children.

#### HeaderMenuItem

- `asChild` · `boolean` · default unspecified
  Render as the child element (e.g. a router `<Link>`).
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `icon` · `react.ReactNode` · default unspecified
  Leading 24px icon.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `selected` · `boolean` · default unspecified
  Marks the current section: primary fill, white label, SA-400 selector bar (SDGA Selected).
  Laravel mapping · Compound child. See its parent configuration or slot.

- `expandable` · `boolean` · default unspecified
  Show the 20px chevron for an item that opens a sub-menu; pair with `aria-expanded`.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### HeaderNav

Element attributes and children.

#### HeaderSubMenu

- `open` · `boolean` · default `false`
  Show the panel.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onClose` · `() => void` · default unspecified
  Called on Escape and from the close button (rendered only when provided).
  Laravel mapping · Compound child. See its parent configuration or slot.

- `closeLabel` · `string` · default unspecified
  Localized close-button label. Defaults to `"Close"`, or `"إغلاق"` when the DgaProvider locale is Arabic.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `background` · `"default" | "dark"` · default unspecified
  SDGA Background: white `default` or `dark` green.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### HeaderSubMenuGroup

- `label` · `react.ReactNode` · default unspecified
  Group heading (SDGA "Group label", 18px bold primary).
  Laravel mapping · Compound child. See its parent configuration or slot.

#### HeaderSubMenuItem

- `asChild` · `boolean` · default unspecified
  Render as the child element (e.g. a router `<Link>`).
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `icon` · `react.ReactNode` · default unspecified
  Leading 24px icon.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `iconStyle` · `"simple" | "boxed"` · default `'simple'`
  SDGA Link style for the icon: bare `simple` or a 48px `boxed` brand-light tile.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `description` · `react.ReactNode` · default unspecified
  Helper text under the label.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### HeaderUtilityButton

Element attributes and children.

</details>

<a id="inline-alert"></a>

## InlineAlert

**Feedback** · `DgaInlineAlert` · base `Callout` · Extension API

React inline alert for in-page messages: info, success, warning, and error types, a title, actions, and a dismiss button. Announced through live regions.

### Accessibility and behavior

Error and warning alerts render `role="alert"` so they interrupt, and info and success alerts render `role="status"` so they are announced politely. The icon is decorative; the type is also carried by the title and text.

The dismiss button has an accessible name. Place the alert near the content it describes so the reading order makes sense.

[PHP and Blade examples](examples.md#inline-alert) · [View](../resources/views/components/inline-alert.blade.php) · [Class](../src/Components/DgaInlineAlert.php)

**Declared Blade inputs** · `title`, `description`, `icon`, `actions`, `dismissible`, `open`, `closeLabel`, `live`, `type`, `appearance`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**تنبيه مضمن**

تنبيه مضمن في React للرسائل داخل الصفحة: أنواع المعلومة، النجاح، التحذير، والخطأ، مع عنوان، إجراءات، وزر إغلاق. تعلنه التقنيات المساعدة عبر المناطق الحية.

</div>

</details>

<details>
<summary>Source details and API properties (10)</summary>

- Dependencies
  - `../../internal/default-labels`
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(forced-colors:active)`
- Motion
  - `background-color .15s`
- Design tokens
  - `--ddga-color-input`
  - `--ddga-error-200`
  - `--ddga-error-25`
  - `--ddga-error-50`
  - `--ddga-error-600`
  - `--ddga-error-700`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-medium`
  - `--ddga-font-weight-semibold`
  - `--ddga-gray-100`
  - `--ddga-gray-200`
  - `--ddga-gray-25`
  - `--ddga-gray-300`
  - `--ddga-gray-50`
  - `--ddga-gray-700`
  - `--ddga-gray-800`
  - `--ddga-gray-900`
  - `--ddga-info-200`
  - `--ddga-info-25`
  - `--ddga-info-50`
  - `--ddga-info-600`
  - `--ddga-info-700`
  - `--ddga-inline-alert-icon-bg`
  - `--ddga-inline-alert-icon-fg`
  - `--ddga-inline-alert-stripe`
  - `--ddga-inline-alert-tint-bg`
  - `--ddga-inline-alert-tint-border`
  - `--ddga-inline-alert-tint-title`
  - `--ddga-radius-full`
  - `--ddga-radius-md`
  - `--ddga-radius-sm`
  - `--ddga-space-1`
  - `--ddga-space-10`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-space-6`
  - `--ddga-success-200`
  - `--ddga-success-25`
  - `--ddga-success-50`
  - `--ddga-success-600`
  - `--ddga-success-700`
  - `--ddga-text-primary`
  - `--ddga-warning-200`
  - `--ddga-warning-25`
  - `--ddga-warning-50`
  - `--ddga-warning-600`
  - `--ddga-warning-700`

#### InlineAlert

- `type` · `"destructive" | "neutral" | "success" | "warning" | "info"` · default `'neutral'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `appearance` · `"color" | "white"` · default `'white'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `title *` · `react.ReactNode` · default unspecified
  Lead text, shown semibold - the alert's headline.
  Laravel mapping · Blade prop

- `icon` · `react.ReactNode` · default unspecified
  Featured leading icon. Pass `false` to hide it. Defaults to the SDGA glyph for the type (help-circle for
  neutral/info/destructive, triangle for warning, check for success).
  Laravel mapping · Blade prop

- `actions` · `react.ReactNode` · default unspecified
  Action buttons row - pass `InlineAlertAction`s. On narrow widths they stack full-width and the first one
  renders as the filled primary.
  Laravel mapping · Blade prop

- `onClose` · `() => void` · default unspecified
  Provide to render the trailing close button and make the alert dismissible.
  Laravel mapping · DOM event `dga-dismiss`

- `open` · `boolean` · default unspecified
  Controlled visibility. Pair with `onClose` to own the state yourself.
  Laravel mapping · Blade prop

- `closeLabel` · `string` · default unspecified
  Localized close-button label. Defaults to `"Dismiss"`, or `"إغلاق"` when the DgaProvider locale is
  Arabic.
  Laravel mapping · Blade prop

- `live` · `"polite" | "assertive"` · default unspecified
  Wire the alert into the a11y tree as a live region. `polite` (role=status) announces gracefully;
  `assertive` (role=alert) interrupts. Omit for static banners.
  Laravel mapping · Blade prop

#### InlineAlertAction

- `asChild` · `boolean` · default unspecified
  Render as the single child (e.g. a router `<Link>`) instead of a `<button>`.
  Laravel mapping · React composition or ref. Use a slot or template reference.

</details>

<a id="input-otp"></a>

## InputOTP

**Form inputs** · `DgaInputOTP` · base `OneTimeCodeInput` · Extension API

React one-time passcode input for sign-in and verification: six-digit SMS codes, grouping, masked PIN, paste, autofill, and onComplete. Digits stay LTR in Arabic.

### Accessibility and behavior

Each slot is a labelled input, and the group carries the field label, helper text, and error through the same wiring as TextInput. Typing advances automatically, Backspace moves back, and pasting a full code fills every slot.

SMS autofill and paste both fill the slots. Digits keep a left-to-right order inside Arabic pages.

[PHP and Blade examples](examples.md#input-otp) · [View](../resources/views/components/input-otp.blade.php) · [Class](../src/Components/DgaInputOTP.php)

**Declared Blade inputs** · `id`, `name`, `label`, `helperText`, `error`, `errorMessage`, `length`, `groupSizes`, `size`, `mask`, `separator`, `value`, `defaultValue`, `pattern`, `disabled`, `readOnly`, `autoFocus`, `required`, `form`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**رمز تحقق**

حقل رمز تحقق لمرة واحدة في React لتسجيل الدخول والتحقق: رموز رسائل نصية من 6 خانات، تجميع الخانات، رقم سري مقنّع، لصق، تعبئة تلقائية، وonComplete.

</div>

</details>

<details>
<summary>Source details and API properties (19)</summary>

- Dependencies
  - `../../field`
  - `../../hooks/useFormReset`
  - `../../utils/cn`
  - `class-variance-authority`
  - `react`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `border-color .15s,box-shadow .15s`
  - `1s step-end infinite ddga-input-otp-caret`
  - `none`
- Design tokens
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-error`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-color-ring`
  - `--ddga-font-size-base`
  - `--ddga-font-size-lg`
  - `--ddga-font-size-sm`
  - `--ddga-font-size-xl`
  - `--ddga-font-weight-medium`
  - `--ddga-radius-full`
  - `--ddga-radius-md`
  - `--ddga-text-error`
  - `--ddga-text-primary`
  - `--ddga-text-tertiary`

#### InputOTP

- `size` · `"sm" | "md" | "lg"` · default `'md'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `length` · `number` · default `6`
  Number of slots. Defaults to 6 (Saudi SMS OTP length).
  Laravel mapping · Blade prop

- `groupSizes` · `number[]` · default unspecified
  Optional visual grouping; must sum to `length`. Default: one group.
  Laravel mapping · Blade prop

- `value` · `string` · default unspecified
  Controlled value (the entered characters).
  Laravel mapping · Blade prop

- `defaultValue` · `string` · default unspecified
  Uncontrolled initial value.
  Laravel mapping · Blade prop

- `onChange` · `(value: string) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · DOM event `dga-change`

- `onComplete` · `(value: string) => void` · default unspecified
  Fires when all `length` slots are filled.
  Laravel mapping · DOM event `dga-complete`

- `pattern` · `string` · default unspecified
  Full-string regex the entered value must match. Defaults to digits-only.
  Laravel mapping · Blade prop

- `mask` · `boolean` · default `false`
  Render dots instead of characters (PIN entry).
  Laravel mapping · Blade prop

- `separator` · `react.ReactNode` · default unspecified
  Override the divider rendered between groups.
  Laravel mapping · Blade prop

- `disabled` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `autoFocus` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `name` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `form` · `string` · default unspecified
  Associates the input with a `<form>` by id, like the native `form` attribute.
  Laravel mapping · Blade prop

- `required` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `label` · `react.ReactNode` · default unspecified
  Visible field label, auto-associated to the input via `htmlFor`/`id`.
  Laravel mapping · Blade prop

- `helperText` · `react.ReactNode` · default unspecified
  Hint shown below the field. Hidden while an error message is showing.
  Laravel mapping · Blade prop

- `errorMessage` · `react.ReactNode` · default unspecified
  Message shown below the field when invalid.
  Laravel mapping · Blade prop

- `error` · `boolean` · default unspecified
  Marks the field invalid: sets `aria-invalid` and error styling.
  Laravel mapping · Blade prop

</details>

<a id="link"></a>

## Link

**Actions & buttons** · `DgaLink` · base `DgaAction` · Extension API

Accessible React text link in three tones and two sizes, with inline and external modes for Saudi government sites. Mirrors its trailing icon in RTL.

### Accessibility and behavior

Link renders a native `<a>`, so it is keyboard focusable and announced as a link. External links show a visual indicator; the icon is `aria-hidden`, so add context in the link text when the destination is not obvious.

Directional icons flip in RTL so the arrow still points along the reading direction. Write link text that describes the destination rather than "click here".

[PHP and Blade examples](examples.md#link) · [View](../resources/views/components/link.blade.php) · [Class](../src/Components/DgaLink.php)

**Declared Blade inputs** · `href`, `tone`, `size`, `inline`, `disabled`, `external`, `externalIcon`, `rel`, `startIcon`, `endIcon`, `iconFlip`, `label`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**رابط**

رابط نصي متاح الوصول في React، بـ 3 درجات وحجمين، مع وضع مضمن ووضع خارجي للمواقع الحكومية السعودية. تنعكس أيقونته النهائية في الاتجاه من اليمين إلى اليسار.

</div>

</details>

<details>
<summary>Source details and API properties (10)</summary>

- Dependencies
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `color .15s,text-decoration-color .15s`
  - `none`
- Design tokens
  - `--ddga-alpha-white-30`
  - `--ddga-alpha-white-60`
  - `--ddga-alpha-white-80`
  - `--ddga-alpha-white-90`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-gray-100`
  - `--ddga-gray-200`
  - `--ddga-gray-300`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-gray-700`
  - `--ddga-link-color`
  - `--ddga-link-color-disabled`
  - `--ddga-link-color-hover`
  - `--ddga-link-color-pressed`
  - `--ddga-link-color-visited`
  - `--ddga-link-focus-ring`
  - `--ddga-sa-200`
  - `--ddga-sa-300`
  - `--ddga-sa-400`
  - `--ddga-sa-500`
  - `--ddga-sa-800`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-text-brand`
  - `--ddga-text-primary`

#### Link

- `tone` · `"primary" | "onColor" | "neutral"` · default `'primary'`
  Color family (SDGA Style axis). `primary` (SA green), `neutral` (gray-700), `onColor` (white - for
  dark/colored surfaces).
  Laravel mapping · Blade prop

- `size` · `"sm" | "md"` · default `'md'`
  `md` = 16/24 + 20px icons, `sm` = 14/20 + 16px icons.
  Laravel mapping · Blade prop

- `inline` · `boolean` · default `false`
  Underline always (for links inside running prose - WCAG 1.4.1). When `false` the link only underlines on
  hover/pressed. Set this for any in-text link.
  Laravel mapping · Blade prop

- `disabled` · `boolean` · default unspecified
  Render the link in its disabled state (`aria-disabled`, not focusable, not clickable).
  Laravel mapping · Blade prop

- `external` · `boolean` · default unspecified
  External link: appends a decorative ↗ icon and sets `rel="noopener noreferrer"` (merged with any
  consumer `rel`). `target` is left to the consumer - forcing `_blank` is an a11y opinion best owned by
  the caller.
  Laravel mapping · Blade prop

- `externalIcon` · `boolean` · default `true`
  Show the ↗ icon on an `external` link. Set `false` to keep the `rel` hardening without the icon (footer
  and legal links).
  Laravel mapping · Blade prop

- `startIcon` · `react.ReactNode` · default unspecified
  Leading icon. Decorative - rendered `aria-hidden`.
  Laravel mapping · Blade prop

- `endIcon` · `react.ReactNode` · default unspecified
  Trailing icon. Decorative. When both `external` and `endIcon` are set, the consumer's `endIcon` wins
  (the auto ↗ is suppressed).
  Laravel mapping · Blade prop

- `iconFlip` · `boolean` · default unspecified
  Flip start/end icons horizontally in RTL (for directional arrows/chevrons).
  Laravel mapping · Blade prop

- `asChild` · `boolean` · default unspecified
  Render as the single child element instead of an `<a>`. Lets consumers compose with framework routers
  (`<Link asChild><RouterLink to="…">…</RouterLink></Link>`).
  Laravel mapping · React composition or ref. Use a slot or template reference.

</details>

<a id="list"></a>

## List

**Data display** · `DgaList` · base `DgaComponent` · Custom API

React list component for bullet, numbered, and icon lists with consistent rhythm, nesting, tones, and Arabic abjad counters in RTL.

### Accessibility and behavior

List renders native `<ul>` or `<ol>`, so item counts and positions are announced. Icons are `aria-hidden`, and the item text carries the meaning.

Nested lists keep proper structure so screen readers report levels correctly. In Arabic, ordered lists count with abjad letters.

[PHP and Blade examples](examples.md#list) · [View](../resources/views/components/list.blade.php) · [Class](../src/Components/DgaList.php)

**Declared Blade inputs** · `items`, `variant`, `tone`, `icon`, `level`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**قائمة**

مكون قائمة في React للقوائم النقطية، المرقمة، والأيقونية، مع إيقاع متسق، تداخل، درجات، وترقيم أبجدي عربي في الاتجاه من اليمين إلى اليسار.

</div>

</details>

<details>
<summary>Source details and API properties (4)</summary>

- Dependencies
  - `../../utils/cn`
  - `class-variance-authority`
  - `react`
- Media rules
  - `inherited`
- Motion
  - `none declared`
- Design tokens
  - `--ddga-font-size-base`
  - `--ddga-font-weight-regular`
  - `--ddga-space-2`
  - `--ddga-space-6`
  - `--ddga-text-brand`
  - `--ddga-text-primary`

#### List

- `variant` · `"ordered" | "unordered" | "with-icon"` · default `'unordered'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `tone` · `"primary" | "neutral" | "on-color"` · default `'neutral'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

#### ListItem

- `level` · `1 | 2` · default `1`
  Nesting depth: `2` indents 24px and shifts the marker (ordered → letters, unordered → bullet).
  Laravel mapping · Compound child. See its parent configuration or slot.

- `icon` · `react.ReactNode` · default unspecified
  `with-icon` lists only - overrides the default check-circle for this item.
  Laravel mapping · Compound child. See its parent configuration or slot.

</details>

<a id="logo-placeholder"></a>

## LogoPlaceholder

**App shell** · `DgaLogoPlaceholder` · base `DgaComponent` · Custom API

Labelled logo or supplied brand mark.

### Accessibility and behavior

Use meaningful landmarks, a visible accessible name and native keyboard semantics.

[PHP and Blade examples](examples.md#logo-placeholder) · [View](../resources/views/components/logo-placeholder.blade.php) · [Class](../src/Components/DgaLogoPlaceholder.php)

**Declared Blade inputs** · `size`, `layout`, `label`, `mark`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**موضع الشعار**

شعار تعريفي مع اسم المنصة.

</div>

</details>

<details>
<summary>Source details and API properties (5)</summary>

- Dependencies
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(forced-colors:active)`
- Motion
  - `none declared`
- Design tokens
  - `--ddga-color-background`
  - `--ddga-color-muted-foreground`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-medium`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-radius-xs`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-text-primary`

#### LogoPlaceholder

- `label *` · `react.ReactNode` · default unspecified
  The label beside or under the mark (SDGA "Platform Logo"). Names the placeholder for assistive tech.
  Laravel mapping · Blade prop

- `size` · `"sm" | "md" | "lg"` · default `'sm'`
  Mark size: `sm` 32 (label 12/18) · `md` 48 (14/20) · `lg` 64 (16/24).
  Laravel mapping · Blade prop

- `layout` · `"side" | "top"` · default `'side'`
  `side` (default) sits the label beside the mark; `top` stacks the label under it.
  Laravel mapping · Blade prop

- `mark` · `react.ReactNode` · default unspecified
  Replace the palm-and-swords mark, e.g. with a real logo `<img alt="">`. Decorative.
  Laravel mapping · Blade prop

- `asChild` · `boolean` · default unspecified
  Render as the single child element (e.g. a router `<Link>` or an `<a>` to the home page).
  Laravel mapping · React composition or ref. Use a slot or template reference.

</details>

<a id="menubar"></a>

## Menubar

**Overlays** · `DgaMenubar` · base `DgaComponent` · Custom API

React desktop-style horizontal menu bar built on Radix, with nested menus, checkbox and radio items, and outline triggers. Arrow keys move across and within menus.

### Accessibility and behavior

The bar renders `role="menubar"` with menu triggers. The left and right arrow keys move between menus, the up and down keys move within one, and Escape closes the open menu. Typing jumps to a matching item.

Checkbox and radio items expose `aria-checked`. The arrow keys follow the reading direction in RTL.

[PHP and Blade examples](examples.md#menubar) · [View](../resources/views/components/menubar.blade.php) · [Class](../src/Components/DgaMenubar.php)

**Declared Blade inputs** · `items`, `label`, `size`, `variant`, `disabled`, `loop`, `value`, `defaultValue`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**شريط قوائم**

شريط قوائم أفقي بأسلوب سطح المكتب في React مبني على Radix، مع قوائم متداخلة، عناصر مربعات اختيار وأزرار اختيار، ومشغلات محددة. تتنقل مفاتيح الأسهم بين القوائم وداخلها.

</div>

</details>

<details>
<summary>Source details and API properties (83)</summary>

- Dependencies
  - `../../internal/icons`
  - `../../providers/DgaContext`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(forced-colors:active)`
  - `(prefers-reduced-motion:reduce)`
- Motion
  - `background-color .12s,border-color .12s,color .12s`
  - `background-color .12s`
  - `.12s cubic-bezier(.16,1,.3,1) ddga-menubar-menu-in`
  - `80ms ease-in ddga-menubar-menu-out`
  - `none`
- Design tokens
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-foreground`
  - `--ddga-color-muted`
  - `--ddga-color-primary`
  - `--ddga-color-ring`
  - `--ddga-error-200`
  - `--ddga-error-50`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-medium`
  - `--ddga-font-weight-semibold`
  - `--ddga-radius-full`
  - `--ddga-radius-md`
  - `--ddga-radius-sm`
  - `--ddga-shadow-md`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-text-brand`
  - `--ddga-text-error`
  - `--ddga-text-secondary`
  - `--ddga-text-tertiary`
  - `--ddga-z-popover`

#### Menubar

- `value` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `defaultValue` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `onValueChange` · `(value: string) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · DOM event `dga-change`

- `loop` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `dir` · `Direction` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · HTML attribute. Check target element.

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### MenubarCheckboxItem

- `onSelect` · `(event: Event) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `disabled` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `textValue` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `checked` · `CheckedState` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onCheckedChange` · `(checked: boolean) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### MenubarContent

- `size` · `"sm" | "md"` · default `'md'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `forceMount` · `true` · default unspecified
  Used to force mounting when more control is needed. Useful when controlling animation with React
  animation libraries.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onCloseAutoFocus` · `(event: Event) => void` · default unspecified
  Event handler called when auto-focusing on close. Can be prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `loop` · `boolean` · default `false`
  Whether keyboard navigation should loop around
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onEscapeKeyDown` · `(event: KeyboardEvent) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onPointerDownOutside` · `(event: PointerDownOutsideEvent) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onFocusOutside` · `(event: FocusOutsideEvent) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onInteractOutside` · `(event: PointerDownOutsideEvent | FocusOutsideEvent) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `side` · `"top" | "right" | "bottom" | "left"` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `sideOffset` · `number` · default `6`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `align` · `"center" | "start" | "end"` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `alignOffset` · `number` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `arrowPadding` · `number` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `avoidCollisions` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `collisionBoundary` · `Element | Element[]` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `collisionPadding` · `number | Partial<Record<"top" | "right" | "bottom" | "left", number>>` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `collisionStrategy` · `CollisionStrategy` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `sticky` · `Sticky` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `hideWhenDetached` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `updatePositionStrategy` · `UpdatePositionStrategy` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### MenubarGroup

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### MenubarItem

- `destructive` · `boolean` · default unspecified
  Style as a destructive action (red text, red hover).
  Laravel mapping · Compound child. See its parent configuration or slot.

- `startIcon` · `react.ReactNode` · default unspecified
  Icon rendered before the label. Sized to 1em.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `shortcut` · `react.ReactNode` · default unspecified
  Trailing text shown muted, e.g. a keyboard shortcut hint ("⌘K").
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onSelect` · `(event: Event) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `disabled` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `textValue` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### MenubarLabel

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### MenubarMenu

- `__scopeMenubar` · `Scope` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `value` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `children` · `ReactNode` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Slot or schema

#### MenubarRadioGroup

- `value` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onValueChange` · `(value: string) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### MenubarRadioItem

- `onSelect` · `(event: Event) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `disabled` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `textValue` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `value *` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### MenubarSeparator

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### MenubarSub

- `children` · `ReactNode` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Slot or schema

- `open` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `defaultOpen` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onOpenChange` · `(open: boolean) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### MenubarSubContent

- `size` · `"sm" | "md"` · default `'md'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `loop` · `boolean` · default `false`
  Whether keyboard navigation should loop around
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onEscapeKeyDown` · `(event: KeyboardEvent) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onPointerDownOutside` · `(event: PointerDownOutsideEvent) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onFocusOutside` · `(event: FocusOutsideEvent) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onInteractOutside` · `(event: PointerDownOutsideEvent | FocusOutsideEvent) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `forceMount` · `true` · default unspecified
  Used to force mounting when more control is needed. Useful when controlling animation with React
  animation libraries.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `align` · `AlignSubContent` · default unspecified
  Controls the direction the subcontent appears from its anchor menu item Default: start
  Laravel mapping · Compound child. See its parent configuration or slot.

- `sideOffset` · `number` · default `6`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `alignOffset` · `number` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `arrowPadding` · `number` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `avoidCollisions` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `collisionBoundary` · `Element | Element[]` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `collisionPadding` · `number | Partial<Record<"top" | "right" | "bottom" | "left", number>>` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `collisionStrategy` · `CollisionStrategy` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `sticky` · `Sticky` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `hideWhenDetached` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `updatePositionStrategy` · `UpdatePositionStrategy` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### MenubarSubTrigger

- `startIcon` · `react.ReactNode` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `disabled` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `textValue` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### MenubarTrigger

- `variant` · `"outline" | "default"` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

</details>

<a id="metric"></a>

## Metric

**Data display** · `DgaMetric` · base `DgaComponent` · Custom API

React KPI metric card with label, value, change delta, trend, an optional sparkline, icon, and action slots. Group tiles with MetricGroup for dashboards.

### Accessibility and behavior

The label and value are text, so they read in order. The trend icon is decorative; the `change` text must include the direction, such as "+12%", so it is not conveyed by color or icon alone.

The sparkline is hidden from assistive technology and the value carries the meaning. Separators between tiles use `role="separator"`.

[PHP and Blade examples](examples.md#metric) · [View](../resources/views/components/metric.blade.php) · [Class](../src/Components/DgaMetric.php)

**Declared Blade inputs** · `layout`, `icon`, `label`, `action`, `value`, `change`, `trend`, `changeType`, `changeLabel`, `chart`, `data`, `markers`, `footer`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**مؤشر أداء**

بطاقة مؤشر أداء في React فيها تسمية، قيمة، مقدار تغير، اتجاه، مخطط مصغر اختياري، أيقونة، وفتحات إجراء. اجمع البطاقات في MetricGroup للوحات التحكم.

</div>

</details>

<details>
<summary>Source details and API properties (20)</summary>

- Dependencies
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(forced-colors:active)`
- Motion
  - `none declared`
- Design tokens
  - `--ddga-color-card`
  - `--ddga-color-card-foreground`
  - `--ddga-color-input`
  - `--ddga-error-400`
  - `--ddga-error-600`
  - `--ddga-error-700`
  - `--ddga-font-line-height-display-md`
  - `--ddga-font-size-display-md`
  - `--ddga-font-size-sm`
  - `--ddga-font-tracking-display`
  - `--ddga-font-weight-bold`
  - `--ddga-font-weight-medium`
  - `--ddga-gray-100`
  - `--ddga-gray-800`
  - `--ddga-metric-change-color`
  - `--ddga-metric-chart-area`
  - `--ddga-metric-chart-line`
  - `--ddga-metric-group-columns`
  - `--ddga-metric-group-gap`
  - `--ddga-metric-ink`
  - `--ddga-radius-full`
  - `--ddga-radius-lg`
  - `--ddga-sa-50`
  - `--ddga-shadow-md`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-space-6`
  - `--ddga-success-400`
  - `--ddga-success-600`
  - `--ddga-success-700`
  - `--ddga-text-error`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`
  - `--ddga-text-success`
  - `--ddga-text-tertiary`

#### Metric

- `layout` · `"small" | "large"` · default `'large'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `icon` · `react.ReactNode` · default unspecified
  Featured icon, shown in a 32px brand-tinted circle at the start of the header.
  Laravel mapping · Blade prop

- `label` · `react.ReactNode` · default unspecified
  Short label beside the icon (e.g. "24h Views").
  Laravel mapping · Blade prop

- `action` · `react.ReactNode` · default unspecified
  Header slot at the inline-end (e.g. a "more" menu trigger button).
  Laravel mapping · Blade prop

- `value` · `react.ReactNode` · default unspecified
  The metric, pre-formatted by the consumer (e.g. "50%", "SAR 1.2M").
  Laravel mapping · Blade prop

- `change` · `react.ReactNode` · default unspecified
  Change text - include the sign (e.g. "+100%") so AT conveys direction; color comes from `trend`.
  Laravel mapping · Blade prop

- `trend` · `Trend` · default unspecified
  Trend: `up` → success arrow, `down` → error arrow. Drives the glyph + color.
  Laravel mapping · Blade prop

- `changeType` · `ChangeType` · default unspecified
  Change glyph style - `01` directional arrow (default) · `02` trend glyph.
  Laravel mapping · Blade prop

- `changeLabel` · `react.ReactNode` · default unspecified
  Muted comparison text beside the change (e.g. "vs last month").
  Laravel mapping · Blade prop

- `chart` · `react.ReactNode` · default unspecified
  Trend chart - pass a `<MetricChart>` (full-width in `large`, beside the value in `small`).
  Laravel mapping · Blade prop

- `footer` · `react.ReactNode` · default unspecified
  Footer actions; when present, a full-bleed divider sits above a space-between actions row.
  Laravel mapping · Blade prop

- `asChild` · `boolean` · default unspecified
  Render the card as its single child (a router `<Link>`), so the whole card navigates. The child's own
  children render after the figures. Don't combine with `action` or `footer` controls: interactive content
  inside a link is invalid.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### MetricChange

- `trend` · `Trend` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `type` · `ChangeType` · default unspecified
  `01` directional arrow (default) · `02` trend glyph.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### MetricChart

- `data *` · `number[]` · default unspecified
  The series to plot (any numeric scale).
  Laravel mapping · Compound child. See its parent configuration or slot.

- `trend` · `Trend` · default unspecified
  Line + area + marker color: `up` → success, `down` → error. Default `up`.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `markers` · `number[]` · default unspecified
  Indices of `data` to mark with a dot. Defaults to the highest point.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### MetricGroup

- `orientation` · `"vertical" | "horizontal"` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `gap` · `"sm" | "md" | "lg"` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `columns` · `number` · default unspecified
  Fixed column count for the horizontal grid (collapses to one column on narrow screens). Omit for an
  auto-fit responsive grid.
  Laravel mapping · Compound child. See its parent configuration or slot.

</details>

<a id="modal"></a>

## Modal

**Overlays** · `DgaModal` · base `DgaComponent` · Custom API

Accessible React modal dialog built on Radix: header icon, title, description, body, footer actions, sizes, focus trapping, and Escape to close. Inherits theme and RTL.

### Accessibility and behavior

Modal is a Radix Dialog: it renders `role="dialog"` with `aria-modal`, traps focus while open, closes on Escape, and returns focus to the trigger on close. `ModalTitle` and `ModalDescription` are linked to the dialog so its name and purpose are announced.

The close button uses `closeLabel` as its accessible name, and the overlay inherits direction and theme from the provider.

[PHP and Blade examples](examples.md#modal) · [View](../resources/views/components/modal.blade.php) · [Class](../src/Components/DgaModal.php)

**Declared Blade inputs** · `id`, `trigger`, `title`, `description`, `footer`, `icon`, `showCloseButton`, `closeLabel`, `open`, `defaultOpen`, `dismissible`, `modal`, `size`, `centered`, `disabled`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**نافذة حوار**

حوار منبثق متاح الوصول في React مبني على Radix: أيقونة رأس، عنوان، وصف، جسم، إجراءات تذييل، أحجام، حصر للتركيز، وEscape للإغلاق. يرث السمة والاتجاه.

</div>

</details>

<details>
<summary>Source details and API properties (27)</summary>

- Dependencies
  - `../../internal/default-labels`
  - `../../internal/icons`
  - `../../internal/nested-layer`
  - `../../providers/DgaContext`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(max-width:480px)`
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `background-color .15s,color .15s`
- Design tokens
  - `--ddga-alpha-white-10`
  - `--ddga-color-card`
  - `--ddga-color-card-foreground`
  - `--ddga-color-muted`
  - `--ddga-color-ring`
  - `--ddga-font-size-lg`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-regular`
  - `--ddga-font-weight-semibold`
  - `--ddga-gray-50`
  - `--ddga-gray-700`
  - `--ddga-gray-800`
  - `--ddga-radius-full`
  - `--ddga-radius-md`
  - `--ddga-radius-sm`
  - `--ddga-shadow-3xl`
  - `--ddga-space-2`
  - `--ddga-space-4`
  - `--ddga-space-6`
  - `--ddga-space-8`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`
  - `--ddga-z-modal`
  - `--ddga-z-overlay`

#### Modal

- `children` · `ReactNode` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Slot or schema

- `open` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `defaultOpen` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `onOpenChange` · `(open: boolean) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · DOM event `dga-open-change`

- `modal` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · [Modal behavior](overlays.md) · `modal()`

#### ModalBody

Element attributes and children.

#### ModalClose

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### ModalContent

- `size` · `"default" | "full"` · default `'default'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `centered` · `boolean` · default `false`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `title *` · `react.ReactNode` · default unspecified
  Shortcut: renders `ModalHeader` > `ModalTitle`, and wraps `children` in `ModalBody`.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `description` · `react.ReactNode` · default unspecified
  Shortcut: a `ModalDescription` at the top of the body (SDGA supporting text).
  Laravel mapping · Compound child. See its parent configuration or slot.

- `footer` · `react.ReactNode` · default unspecified
  Shortcut: the actions, rendered in `ModalFooter`.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `showCloseButton` · `boolean` · default `true`
  Render the corner X close button. Defaults to `true`. Set `false` for action-forcing dialogs where the
  user must pick a footer action.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `closeLabel` · `string` · default unspecified
  Localized label for the close button. Defaults to `"Close"`, or `"إغلاق"` when the DgaProvider locale is
  Arabic.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `forceMount` · `true` · default unspecified
  Used to force mounting when more control is needed. Useful when controlling animation with React
  animation libraries.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onOpenAutoFocus` · `(event: Event) => void` · default unspecified
  Event handler called when auto-focusing on open. Can be prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onCloseAutoFocus` · `(event: Event) => void` · default unspecified
  Event handler called when auto-focusing on close. Can be prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `deferPointerDownOutside` · `boolean` · default unspecified
  When `true`, a `'pointerdown'` event outside of the layered element will wait for the interaction's
  click event before dispatching, allowing third-party code to stop propagation of later events and cancel
  dismissal.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onEscapeKeyDown` · `(event: KeyboardEvent) => void` · default unspecified
  Event handler called when the escape key is down. Can be prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onPointerDownOutside` · `(event: PointerDownOutsideEvent) => void` · default unspecified
  Event handler called when the a `pointerdown` event happens outside of the `DismissableLayer`. Can be
  prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onFocusOutside` · `(event: FocusOutsideEvent) => void` · default unspecified
  Event handler called when the focus moves outside of the `DismissableLayer`. Can be prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onInteractOutside` · `(event: PointerDownOutsideEvent | FocusOutsideEvent) => void` · default unspecified
  Event handler called when an interaction happens outside the `DismissableLayer`. Specifically, when a
  `pointerdown` event happens outside or focus moves outside of it. Can be prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### ModalDescription

- `asChild` · `boolean` · default unspecified
  Override the element (e.g. render a `<div>` for richer markup).
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### ModalFooter

Element attributes and children.

#### ModalHeader

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `icon` · `react.ReactNode` · default unspecified
  Optional featured icon shown above the title in a 40px SDGA disc.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### ModalTitle

- `asChild` · `boolean` · default unspecified
  Override the heading element (e.g. render an `<h3>` instead of the default `<h2>`).
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### ModalTrigger

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

</details>

<a id="notification"></a>

## Notification

**Feedback** · `DgaNotification` · base `DgaComponent` · Custom API

React full-width notification banner for system messages at the top of a page: semantic types, a bold lead, actions, and a dismiss button. RTL ready.

### Accessibility and behavior

The banner uses `role="alert"` for error and warning types and `role="status"` for the rest, so screen readers announce it on arrival. Actions are real buttons or links and the dismiss control has an accessible name.

Keep the banner in the document flow so keyboard users encounter it before the content it affects.

[PHP and Blade examples](examples.md#notification) · [View](../resources/views/components/notification.blade.php) · [Class](../src/Components/DgaNotification.php)

**Declared Blade inputs** · `title`, `description`, `icon`, `actions`, `dismissible`, `open`, `closeLabel`, `live`, `lead`, `type`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**إشعار**

شريط إشعار بعرض كامل في React لرسائل النظام في أعلى الصفحة: أنواع دلالية، عبارة افتتاحية بارزة، إجراءات، وزر إغلاق. جاهز للاتجاه العربي.

</div>

</details>

<details>
<summary>Source details and API properties (9)</summary>

- Dependencies
  - `../../internal/default-labels`
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `react`
- Media rules
  - `(forced-colors:active)`
- Motion
  - `background-color .15s`
- Design tokens
  - `--ddga-error-300`
  - `--ddga-error-400`
  - `--ddga-error-50`
  - `--ddga-error-600`
  - `--ddga-error-700`
  - `--ddga-font-size-base`
  - `--ddga-font-weight-bold`
  - `--ddga-gray-100`
  - `--ddga-gray-400`
  - `--ddga-gray-50`
  - `--ddga-gray-700`
  - `--ddga-gray-800`
  - `--ddga-gray-900`
  - `--ddga-info-300`
  - `--ddga-info-400`
  - `--ddga-info-50`
  - `--ddga-info-600`
  - `--ddga-info-700`
  - `--ddga-notification-accent`
  - `--ddga-notification-fill`
  - `--ddga-notification-line-opacity`
  - `--ddga-notification-text`
  - `--ddga-radius-sm`
  - `--ddga-radius-xs`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-space-6`
  - `--ddga-success-300`
  - `--ddga-success-400`
  - `--ddga-success-50`
  - `--ddga-success-600`
  - `--ddga-success-700`
  - `--ddga-text-primary`
  - `--ddga-warning-300`
  - `--ddga-warning-400`
  - `--ddga-warning-50`
  - `--ddga-warning-600`
  - `--ddga-warning-700`

#### Notification

- `type` · `"neutral" | "success" | "warning" | "info" | "critical"` · default `'neutral'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `children *` · `react.ReactNode` · default unspecified
  The message body - always present per SDGA (the one required content).
  Laravel mapping · Slot or schema

- `lead` · `react.ReactNode` · default unspecified
  Bold lead-in shown before the message, e.g. `"Important:"`.
  Laravel mapping · Blade prop

- `icon` · `react.ReactNode` · default unspecified
  Featured leading icon. Pass `false` to hide it; defaults to the type's glyph.
  Laravel mapping · Blade prop

- `actions` · `react.ReactNode` · default unspecified
  Trailing action row - compose `<Link tone="neutral">` and/or `<Button variant="black" size="md">` (the
  exact SDGA action variants).
  Laravel mapping · Blade prop

- `onClose` · `() => void` · default unspecified
  Provide to render the trailing ✕ and make the banner dismissible.
  Laravel mapping · DOM event `dga-dismiss`

- `open` · `boolean` · default unspecified
  Controlled visibility. Pair with `onClose` to own the state yourself.
  Laravel mapping · Blade prop

- `closeLabel` · `string` · default unspecified
  Localized close-button label. Defaults to `"Dismiss"`, or `"إغلاق"` when the DgaProvider locale is
  Arabic.
  Laravel mapping · Blade prop

- `live` · `"polite" | "assertive"` · default unspecified
  Wire the banner into the a11y tree as a live region. `polite` (role=status) announces gracefully;
  `assertive` (role=alert) interrupts. Omit for static banners.
  Laravel mapping · Blade prop

</details>

<a id="notification-toast"></a>

## NotificationToast

**Feedback** · `DgaNotificationToast` · base `Notification` · Extension API

React toast notifications fired from a toast() function: variants, actions such as undo, updates in place, and a single viewport mounted near the app root.

### Accessibility and behavior

Toasts are announced through the viewport's live region, so screen reader users hear them without losing focus. Each toast's dismiss button has an accessible name, and actions are real buttons.

Because toasts are transient, never put required information only in a toast. Repeat outcomes in the page content where users can find them later.

[PHP and Blade examples](examples.md#notification-toast) · [View](../resources/views/components/notification-toast.blade.php) · [Class](../src/Components/DgaNotificationToast.php)

**Declared Blade inputs** · `title`, `description`, `icon`, `actions`, `open`, `closeLabel`, `live`, `variant`, `duration`, `position`, `containerized`, `closeButton`, `hideIcon`, `swipeDirection`, `store`, `toasts`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**إشعار منبثق**

إشعارات منبثقة في React تظهر عند استدعاء دالة toast(): أنماط، إجراءات مثل التراجع، تحديث في المكان، ومنفذ عرض واحد قرب جذر التطبيق.

</div>

</details>

<details>
<summary>Source details and API properties (9)</summary>

- Dependencies
  - `../../internal/default-labels`
  - `../../internal/icons`
  - `../../utils/cn`
  - `./toast-store`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `background-color .15s`
  - `.22s cubic-bezier(.16,1,.3,1) ddga-notification-toast-in`
  - `.18s forwards ddga-notification-toast-out`
  - `transform .2s ease-out`
- Design tokens
  - `--ddga-error-50`
  - `--ddga-error-600`
  - `--ddga-error-700`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-medium`
  - `--ddga-font-weight-semibold`
  - `--ddga-gray-100`
  - `--ddga-gray-200`
  - `--ddga-gray-300`
  - `--ddga-gray-50`
  - `--ddga-gray-700`
  - `--ddga-gray-800`
  - `--ddga-gray-900`
  - `--ddga-info-50`
  - `--ddga-info-600`
  - `--ddga-info-700`
  - `--ddga-notification-toast-icon-bg`
  - `--ddga-notification-toast-icon-fg`
  - `--ddga-notification-toast-stripe`
  - `--ddga-radius-full`
  - `--ddga-radius-md`
  - `--ddga-radius-sm`
  - `--ddga-shadow-3xl`
  - `--ddga-space-1`
  - `--ddga-space-10`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-space-6`
  - `--ddga-success-50`
  - `--ddga-success-600`
  - `--ddga-success-700`
  - `--ddga-text-primary`
  - `--ddga-warning-50`
  - `--ddga-warning-600`
  - `--ddga-warning-700`
  - `--ddga-z-toast`

#### NotificationToast

- `position` · `ToastPosition` · default `'bottom-end'`
  Where toasts stack. Logical: start/end flip in RTL. Default `bottom-end`.
  Laravel mapping · Blade prop

- `containerized` · `boolean` · default `false`
  Pin the viewport to a positioned ancestor (via `position: absolute`) instead of the browser viewport
  (`position: fixed`). Set this for Storybook stories, embedded widgets, and any layout where the
  NotificationToast should stay within a parent box. Caller is responsible for placing the
  NotificationToast inside an element with `position: relative` (or other positioned containing block).
  Laravel mapping · Blade prop

- `duration` · `number` · default `4000`
  ms; default 4000. Set 0 (or Infinity) to disable auto-dismiss globally.
  Laravel mapping · Blade prop

- `closeButton` · `boolean` · default `true`
  Show a close (X) button on each toast. Defaults to true.
  Laravel mapping · Blade prop

- `closeLabel` · `string` · default unspecified
  Localized label for the close button. Defaults to `"Dismiss"`, or `"إغلاق"` when the DgaProvider locale
  is Arabic.
  Laravel mapping · Blade prop

- `hideIcon` · `boolean` · default `false`
  Hide the default leading icon per variant.
  Laravel mapping · Blade prop

- `className` · `string` · default unspecified
  Extra class on the Radix Viewport.
  Laravel mapping · HTML attribute. Check target element.

- `swipeDirection` · `"right" | "left" | "up" | "down"` · default unspecified
  Override swipe direction. Defaults based on `position`.
  Laravel mapping · Blade prop

- `store` · `ToastStore` · default unspecified
  The toast store this NotificationToast subscribes to. Defaults to the module-level singleton so the bare
  `toast()` API works without setup. Pass an isolated store (created via `createToastStore()` +
  `createToast(store)`) when you need multiple independent NotificationToasts on the same page - common in
  Storybook, docs sites, and embedded widgets.
  Laravel mapping · [Named toast store](notifications-and-tags.md) · `store()`

</details>

<a id="number-input"></a>

## NumberInput

**Form inputs** · `DgaNumberInput` · base `TextInput` · Extension API

React numeric input with plus and minus steppers, min, max, step, and decimal support. Holds number or null, wires label and error states, and stays LTR in Arabic.

### Accessibility and behavior

The label, helper text, and error message are wired the same way as TextInput. The ArrowUp and ArrowDown keys change the value by `step`, and the stepper buttons carry accessible names.

Values are clamped rather than rejected, so users do not lose their input. Digits remain left to right inside Arabic layouts so the number reads correctly.

[PHP and Blade examples](examples.md#number-input) · [View](../resources/views/components/number-input.blade.php) · [Class](../src/Components/DgaNumberInput.php)

**Declared Blade inputs** · `id`, `name`, `label`, `helperText`, `helperIcon`, `placeholder`, `error`, `errorMessage`, `size`, `variant`, `stepperVariant`, `min`, `max`, `step`, `value`, `defaultValue`, `hideControls`, `incrementLabel`, `decrementLabel`, `required`, `disabled`, `readOnly`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**حقل رقمي**

حقل رقمي في React بأزرار زيادة ونقصان، مع min، max، step، ودعم الكسور. يحمل رقماً أو null، ويربط التسمية وحالات الخطأ. يبقى من اليسار إلى اليمين في العربية.

</div>

</details>

<details>
<summary>Source details and API properties (17)</summary>

- Dependencies
  - `../../field`
  - `../../hooks/useFormReset`
  - `../../internal/icons`
  - `../../utils/cn`
  - `../../utils/compose-refs`
  - `class-variance-authority`
  - `react`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `border-color .15s,box-shadow .15s,background-color .15s`
  - `background-color .15s`
  - `clip-path .4s ease-out`
  - `none`
- Design tokens
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-error-700`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-regular`
  - `--ddga-gray-100`
  - `--ddga-gray-200`
  - `--ddga-gray-25`
  - `--ddga-gray-300`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-gray-700`
  - `--ddga-gray-950`
  - `--ddga-radius-sm`
  - `--ddga-shadow-md`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-text-error`
  - `--ddga-text-placeholder`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`
  - `--ddga-text-tertiary`

#### NumberInput

- `size` · `"md" | "lg"` · default `'lg'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `variant` · `"default" | "filled-lighter" | "filled-darker"` · default `'default'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `stepperVariant` · `"solid" | "subtle"` · default `'solid'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `value` · `number` · default unspecified
  Controlled value. `null` represents an empty field.
  Laravel mapping · Blade prop

- `defaultValue` · `number` · default unspecified
  Uncontrolled initial value.
  Laravel mapping · Blade prop

- `onValueChange` · `(value: number | null) => void` · default unspecified
  Fires with the parsed value, or `null` when the field is cleared.
  Laravel mapping · DOM event `dga-change`

- `min` · `number` · default unspecified
  Lower bound. Clamped on blur and at the stepper buttons.
  Laravel mapping · Blade prop

- `max` · `number` · default unspecified
  Upper bound. Clamped on blur and at the stepper buttons.
  Laravel mapping · Blade prop

- `step` · `number` · default `1`
  Stepper / ArrowUp-Down increment. Defaults to 1.
  Laravel mapping · Blade prop

- `hideControls` · `boolean` · default `false`
  Hide the ＋ / − buttons (keyboard + typing only).
  Laravel mapping · Blade prop

- `decrementLabel` · `string` · default `'Decrease'`
  Accessible label for the decrement button. Defaults to `'Decrease'`.
  Laravel mapping · Blade prop

- `incrementLabel` · `string` · default `'Increase'`
  Accessible label for the increment button. Defaults to `'Increase'`.
  Laravel mapping · Blade prop

- `label` · `react.ReactNode` · default unspecified
  Visible field label, auto-associated to the input via `htmlFor`/`id`.
  Laravel mapping · Blade prop

- `helperText` · `react.ReactNode` · default unspecified
  Hint shown below the field. Hidden while an error message is showing.
  Laravel mapping · Blade prop

- `helperIcon` · `react.ReactNode` · default unspecified
  16px icon before `helperText` (SDGA "Swap Helper Icon"). Defaults to the SDGA help-circle.
  Laravel mapping · Blade prop

- `errorMessage` · `react.ReactNode` · default unspecified
  Message shown below the field when `error` is true.
  Laravel mapping · Blade prop

- `error` · `boolean` · default unspecified
  Marks the field invalid: sets `aria-invalid` and error styling.
  Laravel mapping · Blade prop

</details>

<a id="pagination"></a>

## Pagination

**Navigation** · `DgaPagination` · base `DgaComponent` · Custom API

Accessible React pagination with previous and next, page links, an underline-bar current page, ellipses, and the paginationRange helper for a stable width.

### Accessibility and behavior

Pagination renders a `<nav>` with an `aria-label` and a list of links. The active page carries `aria-current="page"`, and disabled previous and next controls expose `aria-disabled`.

Previous and next have accessible names, and their icons flip in RTL so they point the right way.

[PHP and Blade examples](examples.md#pagination) · [View](../resources/views/components/pagination.blade.php) · [Class](../src/Components/DgaPagination.php)

**Declared Blade inputs** · `page`, `totalPages`, `size`, `href`, `siblings`, `label`, `disabled`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**ترقيم صفحات**

ترقيم صفحات متاح الوصول في React: زرا السابق والتالي، روابط الصفحات، صفحة حالية بشريط سفلي، علامات حذف، ودالة paginationRange المساعدة لعرض ثابت.

</div>

</details>

<details>
<summary>Source details and API properties (7)</summary>

- Dependencies
  - `../../internal/icons`
  - `../../providers/DgaContext`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(forced-colors:active)`
  - `(prefers-reduced-motion:reduce)`
- Motion
  - `background-color .15s,border-color .15s`
  - `none`
- Design tokens
  - `--ddga-color-background`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-color-primary`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-gray-400`
  - `--ddga-radius-full`
  - `--ddga-radius-sm`
  - `--ddga-shadow-xl`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-text-primary`
  - `--ddga-z-popover`

#### Pagination

- `size` · `"sm" | "md" | "lg"` · default `'md'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

#### PaginationContent

Element attributes and children.

#### PaginationEllipsis

Element attributes and children.

#### PaginationItem

Element attributes and children.

#### PaginationLink

- `isActive` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `asChild` · `boolean` · default unspecified
  Render as the consumer element (e.g., router Link) via Radix Slot.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### PaginationNext

Element attributes and children.

#### PaginationOverflow

- `pages *` · `number[]` · default unspecified
  The collapsed page numbers to list in the jump-to-page menu.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `current` · `number` · default unspecified
  Current page - marked with `aria-current` + a trailing check.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onSelect *` · `(page: number) => void` · default unspecified
  Called with the chosen page number.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `label` · `string` · default `'Previous'`
  Accessible label for the trigger. Defaults to `"More pages"`.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### PaginationPrevious

Element attributes and children.

</details>

<a id="popover"></a>

## Popover

**Overlays** · `DgaPopover` · base `DgaComponent` · Custom API

React popover built on Radix for rich content anchored to a trigger: inline edit forms, filters, and previews, with an optional arrow and modal focus trapping.

### Accessibility and behavior

The panel renders `role="dialog"`, so give it an `aria-label` or `aria-labelledby`. Escape closes it and focus returns to the trigger. With `modal`, focus is trapped inside the panel.

Anchor the popover to a focusable trigger so keyboard users can open it.

[PHP and Blade examples](examples.md#popover) · [View](../resources/views/components/popover.blade.php) · [Class](../src/Components/DgaPopover.php)

**Declared Blade inputs** · `id`, `trigger`, `label`, `title`, `text`, `side`, `align`, `sideOffset`, `modal`, `arrow`, `open`, `defaultOpen`, `delayDuration`, `disabled`, `inverted`, `icon`, `size`, `closeLabel`, `showCloseButton`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**لوح منبثق**

لوحة منبثقة في React مبنية على Radix لمحتوى غني مثبت على مشغل: نماذج تحرير مضمنة، مرشحات، ومعاينات، مع سهم اختياري وحصر للتركيز في وضع modal.

</div>

</details>

<details>
<summary>Source details and API properties (33)</summary>

- Dependencies
  - `../../internal/default-labels`
  - `../../internal/icons`
  - `../../providers/DgaContext`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `background-color .15s,color .15s`
  - `.12s cubic-bezier(.16,1,.3,1) ddga-popover-in`
  - `80ms ease-in ddga-popover-out`
- Design tokens
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-foreground`
  - `--ddga-color-muted`
  - `--ddga-color-ring`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-radius-md`
  - `--ddga-radius-sm`
  - `--ddga-shadow-md`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`
  - `--ddga-z-popover`

#### Popover

- `children` · `ReactNode` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Slot or schema

- `open` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `defaultOpen` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `onOpenChange` · `(open: boolean) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · DOM event `dga-open-change`

- `modal` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · [Modal behavior](overlays.md) · `modal()`

#### PopoverAnchor

- `virtualRef` · `React.RefObject<Measurable>` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### PopoverClose

- `closeLabel` · `string` · default unspecified
  Localized label for the default corner-X button. Only used when no `children` (and no `asChild`) are
  provided. Defaults to `"Close"`, or `"إغلاق"` when the DgaProvider locale is Arabic.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### PopoverContent

- `size` · `"sm" | "md"` · default `'md'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `arrow` · `boolean` · default `false`
  Show a small arrow pointing at the trigger. Defaults to false.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `deferPointerDownOutside` · `boolean` · default unspecified
  When `true`, a `'pointerdown'` event outside of the layered element will wait for the interaction's
  click event before dispatching, allowing third-party code to stop propagation of later events and cancel
  dismissal.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onEscapeKeyDown` · `(event: KeyboardEvent) => void` · default unspecified
  Event handler called when the escape key is down. Can be prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onPointerDownOutside` · `(event: PointerDownOutsideEvent) => void` · default unspecified
  Event handler called when the a `pointerdown` event happens outside of the `DismissableLayer`. Can be
  prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onFocusOutside` · `(event: FocusOutsideEvent) => void` · default unspecified
  Event handler called when the focus moves outside of the `DismissableLayer`. Can be prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onInteractOutside` · `(event: PointerDownOutsideEvent | FocusOutsideEvent) => void` · default unspecified
  Event handler called when an interaction happens outside the `DismissableLayer`. Specifically, when a
  `pointerdown` event happens outside or focus moves outside of it. Can be prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `forceMount` · `true` · default unspecified
  Used to force mounting when more control is needed. Useful when controlling animation with React
  animation libraries.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onOpenAutoFocus` · `(event: Event) => void` · default unspecified
  Event handler called when auto-focusing on open. Can be prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onCloseAutoFocus` · `(event: Event) => void` · default unspecified
  Event handler called when auto-focusing on close. Can be prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `loopFocus` · `boolean` · default `true`
  When `true`, tabbing from the last item will focus the first tabbable and shift+tab from the first item
  will focus the last tabbable. When `false`, tabbing out of the content follows the trigger's place in
  the tab order: tab from the last item focuses the next tabbable after the trigger, and shift+tab from
  the first item focuses the trigger. Only applies to non-modal popovers, modal popovers always loop
  focus.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `side` · `"top" | "right" | "bottom" | "left"` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `sideOffset` · `number` · default `6`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `align` · `"center" | "start" | "end"` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `alignOffset` · `number` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `arrowPadding` · `number` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `avoidCollisions` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `collisionBoundary` · `Element | Element[]` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `collisionPadding` · `number | Partial<Record<"top" | "right" | "bottom" | "left", number>>` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `collisionStrategy` · `CollisionStrategy` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `sticky` · `Sticky` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `hideWhenDetached` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `updatePositionStrategy` · `UpdatePositionStrategy` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### PopoverTrigger

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

</details>

<a id="progress"></a>

## Progress

**Feedback** · `DgaProgress` · base `DgaComponent` · Custom API

React linear progress bar and circular progress ring with determinate and indeterminate states, feedback states, label, helper text, and value display.

### Accessibility and behavior

Progress renders `role="progressbar"` with `aria-valuenow`, `aria-valuemin`, and `aria-valuemax`, and omits the current value while indeterminate. The visible `label` names the bar; the ring has no visible label, so pass `aria-label` or `aria-labelledby`.

Use `getValueLabel` to announce a friendlier value such as "3 of 5 files".

[PHP and Blade examples](examples.md#progress) · [View](../resources/views/components/progress.blade.php) · [Class](../src/Components/DgaProgress.php)

**Declared Blade inputs** · `id`, `size`, `state`, `variant`, `value`, `max`, `getValueLabel`, `label`, `helperText`, `showValue`, `required`, `circular`, `segments`, `thickness`, `description`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**مؤشر تقدم**

شريط تقدم خطي وحلقة تقدم دائرية في React: حالة محددة وغير محددة، حالات تغذية راجعة، تسمية، نص مساعد، وعرض للقيمة.

</div>

</details>

<details>
<summary>Source details and API properties (23)</summary>

- Dependencies
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `inline-size .2s ease-out`
  - `none`
  - `1.4s cubic-bezier(.65,.05,.36,1) infinite ddga-progress-slide`
  - `stroke-dashoffset .2s ease-out`
  - `stroke .2s`
  - `1.4s linear infinite ddga-circular-progress-spin`
- Design tokens
  - `--ddga-color-border`
  - `--ddga-color-destructive`
  - `--ddga-color-primary`
  - `--ddga-color-success`
  - `--ddga-error-700`
  - `--ddga-font-size-2xl`
  - `--ddga-font-size-base`
  - `--ddga-font-size-lg`
  - `--ddga-font-size-sm`
  - `--ddga-font-size-xl`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-bold`
  - `--ddga-font-weight-regular`
  - `--ddga-gray-100`
  - `--ddga-gray-300`
  - `--ddga-gray-700`
  - `--ddga-progress-fill`
  - `--ddga-radius-full`
  - `--ddga-radius-md`
  - `--ddga-radius-sm`
  - `--ddga-space-0-5`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-success-700`
  - `--ddga-text-error`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`
  - `--ddga-text-success`

#### CircularProgress

- `size` · `"sm" | "md" | "lg" | "xl" | "2xl"` · default `'md'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `variant` · `"primary" | "neutral"` · default `'primary'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `state` · `"error" | "success" | "normal"` · default `'normal'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `value` · `number` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `max` · `number` · default `100`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `thickness` · `number` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `segments` · `number` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `showValue` · `boolean` · default `true`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `description` · `react.ReactNode` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `aria-label` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `aria-labelledby` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### Progress

- `size` · `"sm" | "md" | "lg"` · default `'md'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `variant` · `"primary" | "neutral"` · default `'primary'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `state` · `"error" | "success" | "normal"` · default `'normal'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `value` · `number` · default unspecified
  Current progress. `null`/omitted renders the indeterminate slide. Clamp to `[0, max]` yourself.
  Laravel mapping · Blade prop

- `max` · `number` · default `100`
  Maximum value. Defaults to 100.
  Laravel mapping · Blade prop

- `label` · `react.ReactNode` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `required` · `boolean` · default `false`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `helperText` · `react.ReactNode` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `showValue` · `boolean` · default `true`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `aria-label` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · HTML attribute. Check target element.

- `aria-labelledby` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · HTML attribute. Check target element.

- `getValueLabel` · `(value: number, max: number) => string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

</details>

<a id="progress-indicator"></a>

## ProgressIndicator

**Navigation** · `DgaProgressIndicator` · base `DgaComponent` · Custom API

React stepper for multi-step flows with completed, current, and upcoming states, horizontal and vertical layouts, and a dot appearance. Marks the current step for screen readers.

### Accessibility and behavior

The steps render as an ordered list, and the current step carries `aria-current="step"`. Completed and upcoming states are described in text, not only by color or icon.

Keep step titles short and unique so they read well in the list.

[PHP and Blade examples](examples.md#progress-indicator) · [View](../resources/views/components/progress-indicator.blade.php) · [Class](../src/Components/DgaProgressIndicator.php)

**Declared Blade inputs** · `items`, `orientation`, `appearance`, `current`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**مؤشر خطوات**

مؤشر خطوات في React للتدفقات متعددة الخطوات: حالات الخطوة (مكتملة، حالية، قادمة)، تخطيط أفقي أو عمودي، ومظهر نقطي. يحدد الخطوة الحالية لقارئ الشاشة.

</div>

</details>

<details>
<summary>Source details and API properties (4)</summary>

- Dependencies
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `background-color .15s,border-color .15s,color .15s,box-shadow .15s`
  - `none`
- Design tokens
  - `--ddga-color-background`
  - `--ddga-color-input`
  - `--ddga-color-primary`
  - `--ddga-color-primary-foreground`
  - `--ddga-color-primary-hover`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-gray-700`
  - `--ddga-gray-800`
  - `--ddga-radius-full`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-4`
  - `--ddga-space-8`
  - `--ddga-text-brand`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`
  - `--ddga-text-tertiary`

#### ProgressIndicator

- `orientation` · `"vertical" | "horizontal"` · default `'horizontal'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `appearance` · `"dot" | "circles"` · default `'circles'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

#### Step

- `state` · `"current" | "completed" | "upcoming"` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### StepContent

Element attributes and children.

#### StepDescription

Element attributes and children.

#### StepIndicator

- `step` · `string | number` · default unspecified
  The 1-based step number to render. Shown for `current` and `upcoming` steps, and for `completed` steps
  in the `dot` appearance. Ignored for a `completed` step in the `circles` appearance - it shows a check
  instead.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### StepTitle

Element attributes and children.

</details>

<a id="quote"></a>

## Quote

**Data display** · `DgaQuote` · base `DgaComponent` · Custom API

React pull quote and blockquote with optional title, author, author title, and avatar, in sizes and tints. Renders semantic blockquote markup.

### Accessibility and behavior

Quote renders a native `<blockquote>`, so screen readers announce it as a quotation. The author and title are text, and the avatar is decorative.

Decorative quotation marks are `aria-hidden`.

[PHP and Blade examples](examples.md#quote) · [View](../resources/views/components/quote.blade.php) · [Class](../src/Components/DgaQuote.php)

**Declared Blade inputs** · `size`, `whiteBackground`, `quoteTitle`, `author`, `authorTitle`, `avatar`, `cite`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**اقتباس**

اقتباس بارز في React: عنوان اختياري، مؤلف، صفة المؤلف، صورة رمزية، أحجام، وتلوينات. يعرض عنصر blockquote الدلالي.

</div>

</details>

<details>
<summary>Source details and API properties (8)</summary>

- Dependencies
  - `../../utils/cn`
  - `class-variance-authority`
  - `react`
- Media rules
  - `(forced-colors:active)`
- Motion
  - `none declared`
- Design tokens
  - `--ddga-color-background`
  - `--ddga-color-muted`
  - `--ddga-font-size-2xl`
  - `--ddga-font-size-lg`
  - `--ddga-font-size-xl`
  - `--ddga-font-weight-medium`
  - `--ddga-font-weight-regular`
  - `--ddga-gray-50`
  - `--ddga-gray-700`
  - `--ddga-quote-mark`
  - `--ddga-quote-paragraph`
  - `--ddga-quote-tint`
  - `--ddga-radius-full`
  - `--ddga-radius-lg`
  - `--ddga-sa-800`
  - `--ddga-space-12`
  - `--ddga-space-16`
  - `--ddga-space-2`
  - `--ddga-space-4`
  - `--ddga-space-5`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`

#### Quote

- `size` · `"sm" | "lg"` · default `'lg'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `whiteBackground` · `boolean` · default `true`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `children` · `react.ReactNode` · default unspecified
  The quote text - the cited sentence. Rendered inside the `<blockquote>`.
  Laravel mapping · Slot or schema

- `quoteTitle` · `react.ReactNode` · default unspecified
  Optional bold lead-in above the quote (SDGA "Title of quote" - Display xs).
  Laravel mapping · Blade prop

- `author` · `react.ReactNode` · default unspecified
  Attribution name (SDGA "Author's name" - Text xl, medium).
  Laravel mapping · Blade prop

- `authorTitle` · `react.ReactNode` · default unspecified
  Secondary attribution line - role / brief (SDGA author title - Text lg).
  Laravel mapping · Blade prop

- `avatar` · `react.ReactNode` · default unspecified
  Avatar media (e.g. an `<Avatar />`), shown 80px at the inline-start of the author row. Decorative
  (`aria-hidden`); only rendered alongside textual attribution.
  Laravel mapping · Blade prop

- `cite` · `string` · default unspecified
  Source URL - set as the machine-readable `cite=` attribute on the `<blockquote>`.
  Laravel mapping · Blade prop

</details>

<a id="radio"></a>

## Radio

**Form inputs** · `DgaRadio` · base `Radio` · Extension API

Accessible React radio group with a shared label, helper text, error state, horizontal layout, and Arabic support. One choice from a small visible set.

### Accessibility and behavior

RadioGroup owns the group label, helper text, and error, so the whole set is announced as one question. Tab moves focus into the group and the arrow keys move between options, following the reading direction in RTL.

Space or Enter selects the focused option. Errors set `aria-invalid` on the group.

[PHP and Blade examples](examples.md#radio) · [View](../resources/views/components/radio.blade.php) · [Class](../src/Components/DgaRadio.php)

**Declared Blade inputs** · `id`, `name`, `label`, `helperText`, `error`, `errorMessage`, `disabled`, `required`, `readOnly`, `value`, `checked`, `options`, `defaultValue`, `variant`, `orientation`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**زر اختيار**

مجموعة أزرار اختيار متاحة الوصول في React: تسمية مشتركة، نص مساعد، حالة خطأ، تخطيط أفقي، ودعم عربي. لاختيار خيار واحد من مجموعة صغيرة ظاهرة.

</div>

</details>

<details>
<summary>Source details and API properties (23)</summary>

- Dependencies
  - `../../field`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `border-color .15s,color .15s,background-color .15s`
  - `opacity .15s`
  - `none`
- Design tokens
  - `--ddga-color-background`
  - `--ddga-color-error`
  - `--ddga-color-focus-ring`
  - `--ddga-color-primary`
  - `--ddga-color-primary-active`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-medium`
  - `--ddga-gray-100`
  - `--ddga-gray-300`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-gray-600`
  - `--ddga-gray-700`
  - `--ddga-gray-950`
  - `--ddga-radius-full`
  - `--ddga-sa-800`
  - `--ddga-space-1`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-text-error`
  - `--ddga-text-primary`
  - `--ddga-text-tertiary`

#### Radio

- `label` · `react.ReactNode` · default unspecified
  Visible label for this radio, sits beside the circle, associated via htmlFor/id.
  Laravel mapping · Blade prop

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `value *` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `checked` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `required` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

#### RadioGroup

- `variant` · `"primary" | "neutral"` · default `'primary'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `orientation` · `"vertical" | "horizontal"` · default `'vertical'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `label` · `react.ReactNode` · default unspecified
  Group label, sits above the rows. Associated to the group via aria-labelledby.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `helperText` · `react.ReactNode` · default unspecified
  Hint shown below the group. Hidden while an error message is showing.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `errorMessage` · `react.ReactNode` · default unspecified
  Message shown below the group when `error` is true (or when only `errorMessage` is set).
  Laravel mapping · Compound child. See its parent configuration or slot.

- `error` · `boolean` · default unspecified
  Marks the group invalid: sets aria-invalid and applies error styling.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `readOnly` · `boolean` · default unspecified
  Locks the group: shows the value but can't be changed; stays focusable, sets aria-readonly.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `children *` · `react.ReactNode` · default unspecified
  `<Radio>` children.
  Laravel mapping · Slot or schema

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `name` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `form` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `required` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `disabled` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `dir` · `Direction` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `loop` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `defaultValue` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `value` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onValueChange` · `(value: string) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

</details>

<a id="rating"></a>

## Rating

**Form inputs** · `DgaRating` · base `DgaControl` · Custom API

Accessible React star rating that works as an input or a read-only display, with half-star precision, sizes, brand tone, and full keyboard support.

### Accessibility and behavior

The interactive Rating is a `slider` role: arrow keys change the score, Home and End jump to the extremes, and `aria-valuetext` announces the value with its label. A read-only Rating renders as an image with an accessible name, so it is announced but not focusable.

Label the control through `label` or `aria-label`, and use the error message to explain a missing rating.

[PHP and Blade examples](examples.md#rating) · [View](../resources/views/components/rating.blade.php) · [Class](../src/Components/DgaRating.php)

**Declared Blade inputs** · `id`, `name`, `label`, `helperText`, `error`, `errorMessage`, `size`, `tone`, `max`, `value`, `defaultValue`, `allowHalf`, `disabled`, `readOnly`, `form`, `icon`, `formatValueText`, `required`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**تقييم**

تقييم بالنجوم متاح الوصول في React، يصلح حقلاً للإدخال أو عرضاً للقراءة فقط: دقة نصف نجمة، أحجام، درجة العلامة، ودعم كامل للوحة المفاتيح.

</div>

</details>

<details>
<summary>Source details and API properties (21)</summary>

- Dependencies
  - `../../field`
  - `../../hooks/useFormReset`
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `react`
- Media rules
  - `(forced-colors:active)`
- Motion
  - `none declared`
- Design tokens
  - `--ddga-color-border`
  - `--ddga-color-error`
  - `--ddga-color-muted`
  - `--ddga-color-primary`
  - `--ddga-color-ring`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-medium`
  - `--ddga-gold-600`
  - `--ddga-radius-full`
  - `--ddga-radius-sm`
  - `--ddga-rating-color`
  - `--ddga-rating-disc`
  - `--ddga-rating-empty`
  - `--ddga-space-1`
  - `--ddga-text-primary`

#### Rating

- `size` · `"sm" | "md" | "lg"` · default `'md'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `value` · `number` · default unspecified
  Controlled value (0…max). `.5` increments are allowed when `allowHalf`.
  Laravel mapping · Blade prop

- `defaultValue` · `number` · default unspecified
  Uncontrolled initial value. Defaults to 0.
  Laravel mapping · Blade prop

- `onValueChange` · `(value: number) => void` · default unspecified
  Fires with the chosen rating.
  Laravel mapping · DOM event `dga-change`

- `max` · `number` · default `5`
  Number of stars. Defaults to 5.
  Laravel mapping · Blade prop

- `allowHalf` · `boolean` · default `false`
  Allow half-star (`.5`) precision.
  Laravel mapping · Blade prop

- `readOnly` · `boolean` · default `false`
  Display only - no interaction, exposed as `role="img"`.
  Laravel mapping · Blade prop

- `disabled` · `boolean` · default `false`
  Non-interactive and dimmed.
  Laravel mapping · Blade prop

- `name` · `string` · default unspecified
  Submits the value under this name in native forms (`FormData`), as a number string such as `"4"` or
  `"3.5"`. Unrated submits `"0"`; disabled doesn't submit.
  Laravel mapping · Blade prop

- `form` · `string` · default unspecified
  Associates the hidden input with a `<form>` by id, like the native `form` attribute.
  Laravel mapping · Blade prop

- `label` · `react.ReactNode` · default unspecified
  Visible field label.
  Laravel mapping · Blade prop

- `helperText` · `react.ReactNode` · default unspecified
  Hint shown below the field. Hidden while an error message is showing.
  Laravel mapping · Blade prop

- `errorMessage` · `react.ReactNode` · default unspecified
  Message shown below the field when `error` is true.
  Laravel mapping · Blade prop

- `error` · `boolean` · default unspecified
  Marks the field invalid: sets `aria-invalid` and error styling.
  Laravel mapping · Blade prop

- `tone` · `"default" | "brand"` · default `'default'`
  SDGA Style axis. `default` (gold) · `brand` (SA green). Recolor per instance via the
  `--ddga-rating-color` CSS variable.
  Laravel mapping · Blade prop

- `icon` · `react.ReactNode` · default unspecified
  Symbol rendered instead of the default star (e.g. a heart). Used for both the empty and filled layers -
  fill/empty colors come from CSS, so pass an icon that uses `currentColor`. Defaults to the SDGA star.
  Laravel mapping · Blade prop

- `formatValueText` · `(value: number, max: number) => string` · default unspecified
  Builds the accessible value text / read-only label. Defaults to `"{value} out of {max} stars"`. Override
  for localization.
  Laravel mapping · Blade prop

- `id` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `className` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · HTML attribute. Check target element.

- `aria-label` · `string` · default unspecified
  Defines a string value that labels the current element.
  Laravel mapping · HTML attribute. Check target element.

- `aria-labelledby` · `string` · default unspecified
  Identifies the element (or elements) that labels the current element.
  Laravel mapping · HTML attribute. Check target element.

</details>

<a id="saudi-riyal"></a>

## SaudiRiyal

**Data display** · `DgaSaudiRiyal` · base `DgaComponent` · Custom API

React SaudiRiyal component that renders the official Riyal symbol with SDGA-compliant amount formatting: fixed symbol position, RTL-safe sign, numerals, and tones.

### Accessibility and behavior

The amount is exposed as an image with an accessible name that reads the currency and value, and the symbol glyph is `aria-hidden`. Digits stay left to right in Arabic layouts, and negative amounts keep the sign on the correct side.

The component inherits font size so it scales with the surrounding text.

[PHP and Blade examples](examples.md#saudi-riyal) · [View](../resources/views/components/saudi-riyal.blade.php) · [Class](../src/Components/DgaSaudiRiyal.php)

**Declared Blade inputs** · `value`, `size`, `tone`, `decimals`, `numerals`, `currencyLabel`, `locale`, `symbolOnly`, `appearance`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**الريال السعودي**

مكون SaudiRiyal في React يعرض رمز الريال الرسمي بتنسيق مبالغ متوافق مع SDGA: موضع ثابت للرمز، إشارة سالب صحيحة في الاتجاه من اليمين إلى اليسار، أرقام، ودرجات.

</div>

</details>

<details>
<summary>Source details and API properties (11)</summary>

- Dependencies
  - `../../providers/DgaContext`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(forced-colors:active)`
- Motion
  - `none declared`
- Design tokens
  - `--ddga-alpha-white-90`
  - `--ddga-color-background`
  - `--ddga-color-error`
  - `--ddga-color-error-foreground`
  - `--ddga-color-primary`
  - `--ddga-color-primary-foreground`
  - `--ddga-color-success-foreground`
  - `--ddga-font-size-2xl`
  - `--ddga-font-size-2xs`
  - `--ddga-font-size-base`
  - `--ddga-font-size-display-sm`
  - `--ddga-font-size-lg`
  - `--ddga-font-size-sm`
  - `--ddga-font-size-xl`
  - `--ddga-font-size-xs`
  - `--ddga-radius-full`
  - `--ddga-success-700`
  - `--ddga-text-brand`
  - `--ddga-text-error`
  - `--ddga-text-secondary`
  - `--ddga-text-success`

#### SaudiRiyal

- `size` · `"sm" | "lg" | "base" | "xs" | "xl" | "2xl" | "3xl" | "2xs"` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `tone` · `"default" | "error" | "success" | "inverted" | "brand" | "muted"` · default `'default'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `value` · `string | number` · default unspecified
  The amount. A `number` is formatted (grouping, `decimals`, `numerals`); a string renders as-is (e.g.
  "123 million").
  Laravel mapping · Blade prop

- `decimals` · `number` · default unspecified
  Fixed fraction digits (e.g. `2` → halalas). Omit to use the locale default. Numbers only.
  Laravel mapping · Blade prop

- `numerals` · `Numerals` · default `'latn' (matches SDGA examples); \`'auto'\` follows the locale.`
  Digit system for a numeric `value`.
  Laravel mapping · Blade prop

- `currencyLabel` · `react.ReactNode` · default unspecified
  Screen-reader currency name read after the amount. Defaults to a localized "Saudi Riyal".
  Laravel mapping · Blade prop

- `asChild` · `boolean` · default `false`
  Merge props onto a single child (e.g. an `<a>`) instead of a `<span>`. Content still comes from `value`.
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `children` · `react.ReactNode` · default unspecified
  Passthrough content when `value` is omitted (ignored in `asChild` mode, where the child is the wrapper
  element).
  Laravel mapping · Slot or schema

#### SaudiRiyalSymbol

- `size` · `"sm" | "lg" | "base" | "xs" | "xl" | "2xl" | "3xl" | "2xs"` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `tone` · `"default" | "error" | "success" | "inverted" | "brand" | "muted"` · default `'default'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `appearance` · `"plain" | "coin"` · default `'plain'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

</details>

<a id="scroll-area"></a>

## ScrollArea

**Navigation** · `DgaScrollArea` · base `DgaComponent` · Custom API

React scroll area with themed cross-browser scrollbars for vertical, horizontal, or both axes. Bounded like native overflow and keyboard scrollable when named.

### Accessibility and behavior

Pass `aria-label` or `aria-labelledby` to name the region; the viewport then becomes focusable so keyboard users can scroll it with the arrow keys.

The custom scrollbars are visual only. Content inside stays in the normal reading order.

[PHP and Blade examples](examples.md#scroll-area) · [View](../resources/views/components/scroll-area.blade.php) · [Class](../src/Components/DgaScrollArea.php)

**Declared Blade inputs** · `orientation`, `label`, `height`, `type`, `scrollHideDelay`, `viewportProps`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**منطقة تمرير**

منطقة تمرير في React بأشرطة تمرير منسقة في كل المتصفحات، للمحور العمودي أو الأفقي أو كليهما. تحتاج إلى أبعاد محددة كما في overflow الأصلي، وتقبل التمرير بلوحة المفاتيح حين تحمل اسماً.

</div>

</details>

<details>
<summary>Source details and API properties (8)</summary>

- Dependencies
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
- Media rules
  - `(forced-colors:active)`
  - `(prefers-reduced-motion:reduce)`
- Motion
  - `opacity .16s`
  - `none`
- Design tokens
  - `--ddga-color-ring`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-radius-full`
  - `--ddga-scroll-area-size`
  - `--ddga-scroll-area-thumb`
  - `--ddga-scroll-area-thumb-hover`
  - `--ddga-space-0-5`

#### ScrollArea

- `orientation` · `ScrollAreaOrientation` · default `'vertical'`
  Which scrollbar(s) to render. Default `'vertical'`.
  Laravel mapping · Blade prop

- `viewportRef` · `react.Ref<HTMLDivElement>` · default unspecified
  Ref to the scrollable viewport - use for programmatic scrolling.
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `viewportProps` · `Omit<react.DetailedHTMLProps<react.HTMLAttributes<HTMLDivElement>, HTMLDivElement>, "ref">` · default unspecified
  Extra props forwarded to the viewport element (use `viewportRef` for the ref). To drop the extra tab
  stop when the scrolled content is itself fully focusable (e.g. a list of links), pass `viewportProps={{
  tabIndex: -1 }}`.
  Laravel mapping · Blade prop

- `aria-label` · `string` · default unspecified
  Names the scroll region. Warns (dev only) if neither this nor `aria-labelledby` is set.
  Laravel mapping · HTML attribute. Check target element.

- `aria-labelledby` · `string` · default unspecified
  Identifies the element (or elements) that labels the current element.
  Laravel mapping · HTML attribute. Check target element.

- `type` · `ScrollAreaType` · default `'hover'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `dir` · `Direction` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · HTML attribute. Check target element.

- `scrollHideDelay` · `number` · default `600`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

</details>

<a id="search-box"></a>

## SearchBox

**Form inputs** · `DgaSearchBox` · base `TextInput` · Extension API

React search field built on TextInput with a magnifier, voice search, a clear button, and Enter to search. Works for live filtering and full search pages.

### Accessibility and behavior

The input keeps a visible label or an `aria-label`, and the magnifier icon is decorative. Enter runs the search and Escape clears the field. The clear and voice buttons are real buttons with accessible names.

When filtering live, announce the result count in a live region so screen reader users get feedback.

[PHP and Blade examples](examples.md#search-box) · [View](../resources/views/components/search-box.blade.php) · [Class](../src/Components/DgaSearchBox.php)

**Declared Blade inputs** · `id`, `name`, `label`, `helperText`, `helperIcon`, `placeholder`, `value`, `defaultValue`, `error`, `errorMessage`, `size`, `variant`, `required`, `disabled`, `readOnly`, `clearLabel`, `clearable`, `voiceSearch`, `voiceLabel`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**مربع بحث**

حقل بحث في React مبني على TextInput: عدسة، بحث صوتي، زر مسح، وEnter للبحث. يناسب التصفية الحية وصفحات البحث الكاملة.

</div>

</details>

<details>
<summary>Source details and API properties (14)</summary>

- Dependencies
  - `../../internal/icons`
  - `../../utils/cn`
  - `../Button`
  - `../TextInput`
  - `react`
- Media rules
  - `inherited`
- Motion
  - `none declared`
- Design tokens
  - `--ddga-font-size-base`
  - `--ddga-gray-700`
  - `--ddga-text-tertiary`

#### SearchBox

- `size` · `"md" | "lg"` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `variant` · `"default" | "filled-lighter" | "filled-darker"` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `label` · `react.ReactNode` · default unspecified
  Visible field label, auto-associated to the input via `htmlFor`/`id`.
  Laravel mapping · Blade prop

- `helperText` · `react.ReactNode` · default unspecified
  Hint shown below the field. Hidden while an error message is showing.
  Laravel mapping · Blade prop

- `helperIcon` · `react.ReactNode` · default unspecified
  16px icon before `helperText` (SDGA "Swap Helper Icon"). Defaults to the SDGA help-circle.
  Laravel mapping · Blade prop

- `errorMessage` · `react.ReactNode` · default unspecified
  Message shown below the field when `error` is true.
  Laravel mapping · Blade prop

- `error` · `boolean` · default unspecified
  Marks the field invalid: sets `aria-invalid` and error styling.
  Laravel mapping · Blade prop

- `onSearch` · `(value: string) => void` · default unspecified
  Fires on Enter with the current query string.
  Laravel mapping · DOM event `dga-search`

- `voiceSearch` · `boolean` · default `true`
  Show the SDGA voice-search mic while the field is empty. Default `true`.
  Laravel mapping · Blade prop

- `onVoiceSearch` · `(value: string) => void` · default unspecified
  Fires when the voice-search mic is activated, with the current query.
  Laravel mapping · DOM event `dga-voice-search`

- `onClear` · `() => void` · default unspecified
  Fires when the field is cleared (clear button or Escape).
  Laravel mapping · DOM event `dga-clear`

- `clearable` · `boolean` · default `true`
  Show the clear (×) button while the field has a value. Default `true`.
  Laravel mapping · Blade prop

- `clearLabel` · `string` · default `'Clear search'`
  Accessible label for the clear button. Default `'Clear search'`.
  Laravel mapping · Blade prop

- `voiceLabel` · `string` · default `'Search by voice'`
  Accessible label for the voice-search mic. Default `'Search by voice'`.
  Laravel mapping · Blade prop

</details>

<a id="second-nav-header"></a>

## SecondNavHeader

**App shell** · `DgaSecondNavHeader` · base `DgaComponent` · Custom API

Contextual navigation for a service.

### Accessibility and behavior

Use meaningful landmarks, a visible accessible name and native keyboard semantics.

[PHP and Blade examples](examples.md#second-nav-header) · [View](../resources/views/components/second-nav-header.blade.php) · [Class](../src/Components/DgaSecondNavHeader.php)

**Declared Blade inputs** · `items`, `actions`, `fullWidth`, `divider`, `background`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**شريط التنقل الثانوي**

روابط فرعية خاصة بالخدمة.

</div>

</details>

<details>
<summary>Source details and API properties (4)</summary>

- Dependencies
  - `../../utils/cn`
  - `class-variance-authority`
  - `react`
- Media rules
  - `(forced-colors:active)`
- Motion
  - `none declared`
- Design tokens
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-color-primary`
  - `--ddga-color-primary-foreground`
  - `--ddga-font-size-base`
  - `--ddga-font-weight-regular`
  - `--ddga-layout-container-max`
  - `--ddga-layout-container-padding`
  - `--ddga-space-1`
  - `--ddga-space-1-5`
  - `--ddga-space-4`
  - `--ddga-text-secondary`

#### SecondNavHeader

- `background` · `"primary" | "default"` · default `'default'`
  SDGA Style: gray-100 `default` or `primary` green (white text; pass `onColor` to the action buttons).
  Laravel mapping · Blade prop

- `fullWidth` · `boolean` · default unspecified
  Let the content span edge to edge instead of a centered 1280px container (as `Header`).
  Laravel mapping · Blade prop

- `divider` · `boolean` · default `true`
  Draw the 1px bottom divider (SDGA "Show divider"). Default `true`.
  Laravel mapping · Blade prop

#### SecondNavHeaderActions

Element attributes and children.

#### SecondNavHeaderItem

- `icon` · `react.ReactNode` · default unspecified
  Leading 24px icon (SDGA "sub-header-Item"). Decorative.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### SecondNavHeaderItems

Element attributes and children.

</details>

<a id="select"></a>

## Select

**Form inputs** · `DgaSelect` · base `Select` · Extension API

Accessible React single-select field built on Radix, with label, helper text, error state, placeholder, and disabled options. Inherits dark mode and RTL.

### Accessibility and behavior

The trigger is a button linked to the visible `label`, and the list opens as a listbox with keyboard navigation from Radix: arrow keys move, typing jumps to a matching option, Enter selects, and Escape closes.

Helper text and errors are announced through `aria-describedby` and `aria-invalid`. The open list renders inside the provider portal, so it inherits direction and dark mode.

[PHP and Blade examples](examples.md#select) · [View](../resources/views/components/select.blade.php) · [Class](../src/Components/DgaSelect.php)

**Declared Blade inputs** · `id`, `name`, `label`, `helperText`, `helperIcon`, `leadingIcon`, `error`, `errorMessage`, `required`, `disabled`, `readOnly`, `size`, `variant`, `options`, `multiple`, `value`, `defaultValue`, `open`, `defaultOpen`, `emptyOption`, `placeholder`, `searchable`, `emptyMessage`, `searchPlaceholder`, `form`, `autoComplete`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**قائمة اختيار**

حقل اختيار مفرد متاح الوصول في React مبني على Radix، مع تسمية، نص مساعد، حالة خطأ، نص نائب، وخيارات معطلة. يرث الوضع الداكن والاتجاه من اليمين إلى اليسار.

</div>

</details>

<details>
<summary>Source details and API properties (28)</summary>

- Dependencies
  - `../../field`
  - `../../internal/icons`
  - `../../providers/DgaContext`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `border-color .15s,box-shadow .15s`
  - `rotate .15s`
  - `none`
- Design tokens
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-error`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-color-ring`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-medium`
  - `--ddga-radius-md`
  - `--ddga-radius-sm`
  - `--ddga-shadow-md`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-space-8`
  - `--ddga-text-brand`
  - `--ddga-text-error`
  - `--ddga-text-placeholder`
  - `--ddga-text-primary`
  - `--ddga-text-tertiary`
  - `--ddga-z-popover`

#### Select

- `size` · `"sm" | "md"` · default `'md'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `label` · `react.ReactNode` · default unspecified
  Visible label above the trigger, associated via `htmlFor`/`id`.
  Laravel mapping · Blade prop

- `helperText` · `react.ReactNode` · default unspecified
  Hint shown below the trigger. Hidden while an error message is showing.
  Laravel mapping · Blade prop

- `errorMessage` · `react.ReactNode` · default unspecified
  Message shown below the trigger when `error` is true.
  Laravel mapping · Blade prop

- `error` · `boolean` · default unspecified
  Marks the field invalid: sets `aria-invalid` and error styling.
  Laravel mapping · Blade prop

- `placeholder` · `react.ReactNode` · default unspecified
  Placeholder shown in the trigger when no value is selected.
  Laravel mapping · Blade prop

- `emptyOption` · `react.ReactNode` · default unspecified
  Label for a first option that means "no value" (`None`, `All`). It maps to `""` in `value`,
  `defaultValue`, `onValueChange`, and the submitted form value, and is selected by default.
  Laravel mapping · Blade prop

- `children *` · `react.ReactNode` · default unspecified
  `<SelectItem>` children, rendered inside the dropdown panel.
  Laravel mapping · Slot or schema

- `id` · `string` · default unspecified
  Caller-supplied id for the trigger; falls back to a generated one.
  Laravel mapping · Blade prop

- `className` · `string` · default unspecified
  Forwarded to the trigger (the focusable control).
  Laravel mapping · HTML attribute. Check target element.

- `aria-label` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · HTML attribute. Check target element.

- `aria-labelledby` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · HTML attribute. Check target element.

- `open` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `defaultOpen` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `onOpenChange` · `(open: boolean) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · DOM event `dga-open-change`

- `name` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `autoComplete` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `disabled` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `required` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `form` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `value` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `defaultValue` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `onValueChange` · `(value: string) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · DOM event `dga-change`

#### SelectItem

- `children *` · `react.ReactNode` · default unspecified
  The visible label for this item.
  Laravel mapping · Slot or schema

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `value *` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `disabled` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `textValue` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

</details>

<a id="sidebar"></a>

## Sidebar

**App shell** · `DgaSidebar` · base `DgaComponent` · Custom API

React application sidebar with groups, menus, sub-menus, badges, and a collapsible icon rail on desktop that becomes a drawer on mobile. Flips sides in RTL.

### Accessibility and behavior

Menus render as lists of buttons and links, and the active item is marked with `aria-current`. Collapsible groups expose `aria-expanded`. When collapsed to the icon rail, each item shows a tooltip so the label is still available.

The trigger has an accessible name, and `SidebarProvider` offers a keyboard shortcut you can set with `keyboardShortcut`. On mobile, the sidebar opens as a drawer with focus trapping.

[PHP and Blade examples](examples.md#sidebar) · [View](../resources/views/components/sidebar.blade.php) · [Class](../src/Components/DgaSidebar.php)

**Declared Blade inputs** · `items`, `title`, `footer`, `side`, `collapsible`, `variant`, `defaultOpen`, `open`, `mobileBreakpoint`, `keyboardShortcut`, `size`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**شريط جانبي**

شريط جانبي للتطبيقات في React: مجموعات، قوائم، قوائم فرعية، شارات، وشريط أيقونات قابلة للطي على سطح المكتب. يتحول الشريط إلى درج في الجوال، وينعكس جانبه في الاتجاه من اليمين إلى اليسار.

</div>

</details>

<details>
<summary>Source details and API properties (22)</summary>

- Dependencies
  - `../../hooks/useDir`
  - `../../internal/default-labels`
  - `../../internal/icons`
  - `../../utils/cn`
  - `../Drawer`
  - `../Skeleton`
  - `../Tooltip`
  - `./SidebarContext`
  - `./useIsMobile`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(forced-colors:active)`
  - `(prefers-reduced-motion:reduce)`
- Motion
  - `inline-size .25s cubic-bezier(.4,0,.2,1)`
  - `padding-inline .25s cubic-bezier(.4,0,.2,1)`
  - `block-size .25s cubic-bezier(.4,0,.2,1),opacity .15s`
  - `opacity .15s`
  - `background-color .12s,color .12s,padding-inline .25s cubic-bezier(.4,0,.2,1)`
  - `color .12s`
  - `background-color .12s,color .12s`
  - `none`
- Design tokens
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-muted`
  - `--ddga-color-ring`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-medium`
  - `--ddga-font-weight-semibold`
  - `--ddga-radius-full`
  - `--ddga-radius-md`
  - `--ddga-radius-sm`
  - `--ddga-shadow-md`
  - `--ddga-shadow-sm`
  - `--ddga-sidebar-width`
  - `--ddga-sidebar-width-icon`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-text-brand`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`
  - `--ddga-text-tertiary`

#### Sidebar

- `variant` · `"sidebar" | "floating" | "inset"` · default `'sidebar'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `collapsible` · `"icon" | "none" | "offcanvas"` · default `'icon'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `side` · `"start" | "end"` · default `'start'`
  Logical side; flips with dir. Default 'start'.
  Laravel mapping · Blade prop

#### SidebarContent

Element attributes and children.

#### SidebarFooter

Element attributes and children.

#### SidebarGroup

Element attributes and children.

#### SidebarGroupAction

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### SidebarGroupContent

Element attributes and children.

#### SidebarGroupLabel

Element attributes and children.

#### SidebarHeader

Element attributes and children.

#### SidebarInset

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `scrollable` · `boolean` · default unspecified
  Kept for compatibility. Since 1.5.0 the inset is always the shell's vertical scroll region, so this has
  no effect. For a fixed header with only the body scrolling, nest a scroll region inside the inset (see
  the App shell story).
  Laravel mapping · Compound child. See its parent configuration or slot.

#### SidebarMenu

Element attributes and children.

#### SidebarMenuAction

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `showOnHover` · `boolean` · default unspecified
  Reveal the action only on row hover/focus (CSS-driven).
  Laravel mapping · Compound child. See its parent configuration or slot.

#### SidebarMenuBadge

Element attributes and children.

#### SidebarMenuButton

- `size` · `"sm" | "md" | "lg"` · default `'md'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `isActive` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `tooltip` · `react.ReactNode` · default unspecified
  Tooltip content shown only when the rail is collapsed (desktop).
  Laravel mapping · Compound child. See its parent configuration or slot.

#### SidebarMenuItem

Element attributes and children.

#### SidebarMenuSkeleton

- `showIcon` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### SidebarMenuSub

Element attributes and children.

#### SidebarMenuSubButton

- `size` · `"sm" | "md"` · default `'md'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `isActive` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### SidebarMenuSubItem

Element attributes and children.

#### SidebarProvider

- `defaultOpen` · `boolean` · default `true`
  Uncontrolled initial desktop state. Default true (expanded).
  Laravel mapping · Compound child. See its parent configuration or slot.

- `open` · `boolean` · default unspecified
  Controlled desktop open state.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onOpenChange` · `(open: boolean) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `mobileBreakpoint` · `number` · default `768`
  Viewport width (px) below which the mobile Drawer engages. Default 768.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `keyboardShortcut` · `boolean` · default `true`
  Register Cmd/Ctrl+B to toggle. Default true.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### SidebarRail

Element attributes and children.

#### SidebarSeparator

Element attributes and children.

#### SidebarTrigger

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

</details>

<a id="skeleton"></a>

## Skeleton

**Feedback** · `DgaSkeleton` · base `DgaComponent` · Custom API

React skeleton placeholder that mimics the shape of loading content: text lines, circles, cards, and inline shapes, with a shimmer that respects reduced motion.

### Accessibility and behavior

Skeleton is `aria-hidden`, so it is invisible to screen readers. Mark the loading surface with `aria-busy="true"` and announce completion through a live region when the content arrives.

The shimmer animation is disabled when the user prefers reduced motion.

[PHP and Blade examples](examples.md#skeleton) · [View](../resources/views/components/skeleton.blade.php) · [Class](../src/Components/DgaSkeleton.php)

**Declared Blade inputs** · `shape`, `animation`, `width`, `height`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**هيكل تحميل**

عنصر نائب في React يحاكي شكل المحتوى أثناء التحميل: أسطر نص ودوائر وبطاقات وأشكال مضمنة، بلمعان يحترم تفضيل تقليل الحركة.

</div>

</details>

<details>
<summary>Source details and API properties (4)</summary>

- Dependencies
  - `../../utils/cn`
  - `class-variance-authority`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `1.6s ease-in-out infinite alternate ddga-skeleton-shimmer`
  - `none`
- Design tokens
  - `--ddga-gray-200`
  - `--ddga-gray-300`
  - `--ddga-gray-400`
  - `--ddga-radius-full`
  - `--ddga-radius-lg`
  - `--ddga-radius-md`
  - `--ddga-radius-sm`

#### Skeleton

- `shape` · `"circle" | "text" | "square" | "rectangle"` · default `'text'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `animation` · `"none" | "shimmer"` · default `'shimmer'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `width` · `string | number` · default unspecified
  Inline width override (any valid CSS length, e.g. `"60%"`, `200`, `"4rem"`). Defaults: `text` → `100%`;
  `rectangle` → `100%`; `circle`/`square` → `40px`.
  Laravel mapping · Blade prop

- `height` · `string | number` · default unspecified
  Inline height override. Defaults: `text` → `1em` (tracks line-height, ≈ SDGA Line 22/14); `rectangle` →
  `40px` (= SDGA Large); `circle`/`square` → matches `width` (aspect-ratio 1).
  Laravel mapping · Blade prop

</details>

<a id="slideout-menu"></a>

## SlideoutMenu

**Overlays** · `DgaSlideoutMenu` · base `DgaComponent` · Custom API

React slide-in navigation panel with a header, grouped items, current-page links, and a footer, using real nav and list semantics. Side flips in RTL.

### Accessibility and behavior

The panel renders a `<nav>` with a real list of links, so screen readers expose it as a navigation landmark. The current page is marked with `aria-current="page"`, and separators use `role="separator"`.

The close button and trigger have accessible names, and the panel opens from the inline start so it matches the reading direction.

[PHP and Blade examples](examples.md#slideout-menu) · [View](../resources/views/components/slideout-menu.blade.php) · [Class](../src/Components/DgaSlideoutMenu.php)

**Declared Blade inputs** · `items`, `side`, `background`, `modal`, `trigger`, `title`, `description`, `icon`, `footer`, `showCloseButton`, `closeLabel`, `open`, `defaultOpen`, `sidebarButton`, `headerButton`, `disabled`, `id`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**قائمة منزلقة**

لوحة تنقل منزلقة في React برأس وعناصر مجمعة وروابط الصفحة الحالية وتذييل، بدلالات nav وقوائم حقيقية. ينعكس الجانب في الاتجاه من اليمين إلى اليسار.

</div>

</details>

<details>
<summary>Source details and API properties (30)</summary>

- Dependencies
  - `../../internal/default-labels`
  - `../../internal/icons`
  - `../../internal/nested-layer`
  - `../../providers/DgaContext`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `transform .15s`
  - `none`
- Design tokens
  - `--ddga-alpha-white-10`
  - `--ddga-color-background`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-font-size-base`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-bold`
  - `--ddga-font-weight-regular`
  - `--ddga-font-weight-semibold`
  - `--ddga-gray-100`
  - `--ddga-gray-200`
  - `--ddga-gray-300`
  - `--ddga-gray-50`
  - `--ddga-gray-700`
  - `--ddga-gray-800`
  - `--ddga-radius-full`
  - `--ddga-radius-sm`
  - `--ddga-sa-400`
  - `--ddga-sa-50`
  - `--ddga-space-1`
  - `--ddga-space-10`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-text-brand`
  - `--ddga-text-primary`
  - `--ddga-text-tertiary`
  - `--ddga-z-modal`
  - `--ddga-z-overlay`

#### SlideoutMenu

- `children` · `ReactNode` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Slot or schema

- `open` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `defaultOpen` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `onOpenChange` · `(open: boolean) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · DOM event `dga-open-change`

- `modal` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · [Modal behavior](overlays.md) · `modal()`

#### SlideoutMenuBody

Element attributes and children.

#### SlideoutMenuClose

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### SlideoutMenuContent

- `side` · `"start" | "end"` · default `'start'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `background` · `"white" | "gray"` · default `'gray'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `forceMount` · `true` · default unspecified
  Used to force mounting when more control is needed. Useful when controlling animation with React
  animation libraries.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onOpenAutoFocus` · `(event: Event) => void` · default unspecified
  Event handler called when auto-focusing on open. Can be prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onCloseAutoFocus` · `(event: Event) => void` · default unspecified
  Event handler called when auto-focusing on close. Can be prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `deferPointerDownOutside` · `boolean` · default unspecified
  When `true`, a `'pointerdown'` event outside of the layered element will wait for the interaction's
  click event before dispatching, allowing third-party code to stop propagation of later events and cancel
  dismissal.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onEscapeKeyDown` · `(event: KeyboardEvent) => void` · default unspecified
  Event handler called when the escape key is down. Can be prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onPointerDownOutside` · `(event: PointerDownOutsideEvent) => void` · default unspecified
  Event handler called when the a `pointerdown` event happens outside of the `DismissableLayer`. Can be
  prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onFocusOutside` · `(event: FocusOutsideEvent) => void` · default unspecified
  Event handler called when the focus moves outside of the `DismissableLayer`. Can be prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onInteractOutside` · `(event: PointerDownOutsideEvent | FocusOutsideEvent) => void` · default unspecified
  Event handler called when an interaction happens outside the `DismissableLayer`. Specifically, when a
  `pointerdown` event happens outside or focus moves outside of it. Can be prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### SlideoutMenuDescription

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### SlideoutMenuFooter

Element attributes and children.

#### SlideoutMenuGroup

- `label` · `react.ReactNode` · default unspecified
  Section heading rendered above the list (SDGA "Group Label").
  Laravel mapping · Compound child. See its parent configuration or slot.

#### SlideoutMenuHeader

- `icon` · `react.ReactNode` · default unspecified
  Optional featured icon, shown in a 32px brand-tinted disc before the title.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `showCloseButton` · `boolean` · default `true`
  Render the close (X) button. Defaults to `true`.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `closeLabel` · `string` · default unspecified
  Localized aria-label for the close button. Defaults to `"Close"`, or `"إغلاق"` when the DgaProvider
  locale is Arabic.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### SlideoutMenuItem

- `asChild` · `boolean` · default unspecified
  Render as the child element (e.g. an `<a>` or router `<Link>`).
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `icon` · `react.ReactNode` · default unspecified
  Leading 24px icon.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `trailing` · `react.ReactNode` · default unspecified
  Trailing slot - counter text, an icon button, a check, a `Tag`, etc.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `active` · `boolean` · default unspecified
  Marks the current page - sets `aria-current="page"` and the active style.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `level` · `1 | 2` · default `1`
  SDGA Nav Drawer level: `2` indents the row under its parent (40px). Defaults to `1`.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `expanded` · `boolean` · default unspecified
  SDGA Nav Drawer "Parent (Sub-menu)": renders a rotating chevron in the trailing slot and sets
  `aria-expanded`. Render the level-2 rows after this item while it is expanded.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### SlideoutMenuSeparator

Element attributes and children.

#### SlideoutMenuTitle

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

#### SlideoutMenuTrigger

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

</details>

<a id="slider"></a>

## Slider

**Form inputs** · `DgaSlider` · base `Slider` · Extension API

Accessible React slider for a single value or a two-thumb range, with a live readout, custom formatting, sizes, and field wiring. Keyboard and RTL ready.

### Accessibility and behavior

Each thumb is a `slider` role with the current value exposed and `aria-valuetext` from `formatValue`, so a screen reader hears "25 percent" rather than a raw number. Arrow keys move by `step`, Page Up and Page Down move faster, and Home and End jump to the limits.

Name multiple thumbs with `thumbLabels`. The track flips in RTL so the arrow keys still feel natural.

[PHP and Blade examples](examples.md#slider) · [View](../resources/views/components/slider.blade.php) · [Class](../src/Components/DgaSlider.php)

**Declared Blade inputs** · `id`, `name`, `label`, `helperText`, `error`, `errorMessage`, `disabled`, `required`, `readOnly`, `value`, `defaultValue`, `min`, `max`, `step`, `size`, `showValue`, `thumbLabels`, `form`, `labelledBy`, `minDifference`, `maxDifference`, `minStepsBetweenThumbs`, `preserveThumbOrder`, `thumbAlignment`, `formatValue`, `orientation`, `inverted`, `dir`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**شريط تمرير**

شريط تمرير متاح الوصول في React لقيمة واحدة أو نطاق بمقبضين، مع عرض حي للقيمة وتنسيق مخصص وأحجام وربط للحقل. يعمل بلوحة المفاتيح وفي الاتجاه من اليمين إلى اليسار.

</div>

</details>

<details>
<summary>Source details and API properties (24)</summary>

- Dependencies
  - `../../field`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `box-shadow .15s`
  - `none`
- Design tokens
  - `--ddga-color-background`
  - `--ddga-color-error`
  - `--ddga-color-muted`
  - `--ddga-color-primary`
  - `--ddga-color-ring`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-regular`
  - `--ddga-gray-700`
  - `--ddga-radius-full`
  - `--ddga-radius-sm`
  - `--ddga-slider-rail`
  - `--ddga-slider-thumb`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-success-700`
  - `--ddga-text-primary`

#### Slider

- `value` · `SliderValue` · default unspecified
  Controlled value. `number` → single thumb, `number[]` → one thumb each.
  Laravel mapping · Blade prop

- `defaultValue` · `SliderValue` · default unspecified
  Uncontrolled initial value. Defaults to a single thumb at `min`.
  Laravel mapping · Blade prop

- `onValueChange` · `(value: SliderValue) => void` · default unspecified
  Fires continuously while dragging. Shape mirrors `value`/`defaultValue`.
  Laravel mapping · DOM event `dga-change`

- `onValueCommit` · `(value: SliderValue) => void` · default unspecified
  Fires once on release (pointer up / keyboard commit).
  Laravel mapping · DOM event `dga-commit`

- `label` · `react.ReactNode` · default unspecified
  Visible field label, associated to the thumb(s) via `aria-labelledby`.
  Laravel mapping · Blade prop

- `helperText` · `react.ReactNode` · default unspecified
  Hint shown below the field. Hidden while an error message is showing.
  Laravel mapping · Blade prop

- `errorMessage` · `react.ReactNode` · default unspecified
  Message shown below the field when `error` is true.
  Laravel mapping · Blade prop

- `error` · `boolean` · default unspecified
  Marks the field invalid: sets `aria-invalid` and error styling.
  Laravel mapping · Blade prop

- `size` · `"sm" | "md"` · default unspecified
  Control size. Scales rail, thumb, label, and helper text. Defaults to `md`.
  Laravel mapping · Blade prop

- `showValue` · `boolean` · default `false`
  Render the current value(s) as text beside the label.
  Laravel mapping · Blade prop

- `formatValue` · `(value: number) => string` · default unspecified
  Formats each value for `showValue` and the thumb's `aria-valuetext` (e.g. percentages or currency).
  Laravel mapping · Blade prop

- `thumbLabels` · `[string, string]` · default unspecified
  Accessible names for the two range thumbs. Ignored for single thumbs. Defaults to `['Minimum',
  'Maximum']`.
  Laravel mapping · Blade prop

- `name` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `disabled` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `orientation` · `Orientation` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `dir` · `Direction` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `min` · `number` · default `0`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `max` · `number` · default `100`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `step` · `number` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `minStepsBetweenThumbs` · `number` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `preserveThumbOrder` · `boolean` · default `false`
  When `true`, thumbs keep their relative order and won't cross over one another while dragging. Each
  thumb is constrained to the values of its neighbors instead of swapping positions when dragged past
  them.
  Laravel mapping · [Thumb crossing](commands-and-sliders.md) · `preserveThumbOrder()`

- `inverted` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `thumbAlignment` · `ThumbAlignment` · default `'edge-proportional'`
  How thumbs are positioned at the slider's edges and how they follow the pointer while dragging. -
  `'edge-proportional'`: Thumbs stop at the slider's edges, staying within its bounds. The value is
  proportional to the pointer's position along the whole slider, so pressing 25% of the way along always
  sets 25% of the range, regardless of thumb size or where a thumb was grabbed. To stay within bounds, a
  dragged thumb moves slightly less than the pointer. - `'edge'`: Thumbs stop at the slider's edges,
  staying within its bounds. Pressing the track moves a thumb's center to the pointer, and a dragged thumb
  keeps the point where it was grabbed under the pointer. - `'center'`: Thumbs are centered on the
  slider's edges at the minimum and maximum values, extending past them.
  Laravel mapping · [Thumb alignment](commands-and-sliders.md) · `thumbAlignment()`

- `form` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

</details>

<a id="spinner"></a>

## Spinner

**Feedback** · `DgaSpinner` · base `DgaComponent` · Custom API

React indeterminate loading spinner that follows the current text size and color, with sizes, tones, and an accessible label by default.

### Accessibility and behavior

Spinner announces "Loading" by default through `aria-label`; pass your own label to say what is loading. Inside a control that already has a label, pass `aria-hidden="true"` to avoid a double announcement.

Pair the spinner with `aria-busy="true"` on the region that is loading so the state is exposed to assistive technology.

[PHP and Blade examples](examples.md#spinner) · [View](../resources/views/components/spinner.blade.php) · [Class](../src/Components/DgaSpinner.php)

**Declared Blade inputs** · `size`, `tone`, `label`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**مؤشر تحميل**

مؤشر تحميل غير محدد في React يتبع حجم النص ولونه الحاليين، بأحجام ودرجات وتسمية متاحة افتراضياً.

</div>

</details>

<details>
<summary>Source details and API properties (3)</summary>

- Dependencies
  - `../../internal/default-labels`
  - `../../utils/cn`
  - `class-variance-authority`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `.6s linear infinite ddga-spin`
- Design tokens
  - `--ddga-alpha-white-30`
  - `--ddga-color-muted`
  - `--ddga-color-primary`
  - `--ddga-text-primary`

#### Spinner

- `size` · `"sm" | "md" | "lg" | "xl"` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `tone` · `"primary" | "onColor" | "neutral"` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `aria-label` · `string` · default unspecified
  Defines a string value that labels the current element. Accessible label announced by screen readers.
  Defaults to "Loading". Pass `aria-hidden="true"` (e.g. inside a Button that already has its own label)
  to suppress.
  Laravel mapping · HTML attribute. Check target element.

</details>

<a id="status-tag"></a>

## StatusTag

**Data display** · `DgaStatusTag` · base `DgaComponent` · Custom API

React status pill with a colored dot and label for request and process states: success, warning, error, info, and neutral tones in filled or subtle styles.

### Accessibility and behavior

The state is carried by the text. The colored dot is decorative and `aria-hidden`, so meaning never depends on color alone.

Tones are chosen to meet contrast in both fills and both themes. Keep labels short and identical in every table and card that shows the same state.

[PHP and Blade examples](examples.md#status-tag) · [View](../resources/views/components/status-tag.blade.php) · [Class](../src/Components/DgaStatusTag.php)

**Declared Blade inputs** · `tone`, `status`, `size`, `label`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**وسم الحالة**

حبة حالة في React بنقطة ملونة وتسمية لحالات الطلبات والإجراءات: نجاح وتحذير وخطأ ومعلومة ومحايد، بأنماط معبأة أو خفيفة.

</div>

</details>

<details>
<summary>Source details and API properties (3)</summary>

- Dependencies
  - `../../utils/cn`
  - `class-variance-authority`
- Media rules
  - `(forced-colors:active)`
- Motion
  - `none declared`
- Design tokens
  - `--ddga-alpha-white-10`
  - `--ddga-alpha-white-60`
  - `--ddga-error-200`
  - `--ddga-error-50`
  - `--ddga-error-600`
  - `--ddga-error-800`
  - `--ddga-font-size-2xs`
  - `--ddga-font-size-base`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-medium`
  - `--ddga-font-weight-semibold`
  - `--ddga-gray-200`
  - `--ddga-gray-50`
  - `--ddga-gray-600`
  - `--ddga-gray-800`
  - `--ddga-info-200`
  - `--ddga-info-50`
  - `--ddga-info-600`
  - `--ddga-info-800`
  - `--ddga-radius-full`
  - `--ddga-space-2`
  - `--ddga-space-4`
  - `--ddga-status-tag-dot`
  - `--ddga-success-200`
  - `--ddga-success-50`
  - `--ddga-success-700`
  - `--ddga-success-800`
  - `--ddga-warning-200`
  - `--ddga-warning-50`
  - `--ddga-warning-700`
  - `--ddga-warning-800`

#### StatusTag

- `tone` · `"error" | "neutral" | "success" | "warning" | "info"` · default `'neutral'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `status` · `"ghost" | "subtle" | "inverted"` · default `'subtle'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `size` · `"sm" | "md" | "lg"` · default `'md'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

</details>

<a id="structured-list"></a>

## StructuredList

**Data display** · `DgaStructuredList` · base `DgaTable` · Custom API

Lightweight React structured list for header and text rows, with selectable rows, compact density, and no sorting overhead. Renders a real table.

### Accessibility and behavior

The list renders a native `<table>` with header cells, so columns are announced with each value. Selectable rows expose `role="checkbox"` with the checked state and toggle on click or Space.

Give the table an `aria-label` that names the data set.

[PHP and Blade examples](examples.md#structured-list) · [View](../resources/views/components/structured-list.blade.php) · [Class](../src/Components/DgaStructuredList.php)

**Declared Blade inputs** · `columns`, `rows`, `caption`, `selectable`, `selected`, `footer`, `emptyMessage`, `compact`, `contained`, `rowDivider`, `colDivider`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**قائمة منظمة**

قائمة منظمة خفيفة في React لصفوف الترويسة والنص، مع صفوف قابلة للاختيار وكثافة مضغوطة ودون عبء الفرز. تعرض جدولاً حقيقياً.

</div>

</details>

<details>
<summary>Source details and API properties (12)</summary>

- Dependencies
  - `../../utils/cn`
  - `../Checkbox`
  - `class-variance-authority`
  - `react`
- Media rules
  - `(forced-colors:active)`
- Motion
  - `background-color .12s`
- Design tokens
  - `--ddga-color-background`
  - `--ddga-color-card`
  - `--ddga-color-input`
  - `--ddga-color-muted-foreground`
  - `--ddga-font-size-base`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-medium`
  - `--ddga-font-weight-regular`
  - `--ddga-gray-200`
  - `--ddga-gray-400`
  - `--ddga-gray-50`
  - `--ddga-gray-700`
  - `--ddga-radius-md`
  - `--ddga-sl-divider`
  - `--ddga-space-2`
  - `--ddga-space-4`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`

#### StructuredList

- `compact` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `contained` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `rowDivider` · `boolean` · default `true`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `colDivider` · `boolean` · default `true`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `selectable` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

#### StructuredListBody

Element attributes and children.

#### StructuredListCell

- `align` · `Align` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `__control` · `react.ReactNode` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### StructuredListHead

- `align` · `Align` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### StructuredListHeader

Element attributes and children.

#### StructuredListRow

- `selected` · `boolean` · default unspecified
  Selected state of a `selectable` row (controlled). Drives the row's auto-rendered checkbox +
  `data-state="selected"`.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onSelectedChange` · `(selected: boolean) => void` · default unspecified
  Fired when a `selectable` row toggles - by its checkbox, a click anywhere on the row, or keyboard on the
  checkbox.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `disabled` · `boolean` · default unspecified
  Visually + interactively mutes the row and its checkbox.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `selectionLabel` · `string` · default unspecified
  Accessible name for a `selectable` row's auto-rendered checkbox.
  Laravel mapping · Compound child. See its parent configuration or slot.

</details>

<a id="switch"></a>

## Switch

**Form inputs** · `DgaSwitch` · base `Toggle` · Extension API

Accessible React switch for a single binary setting that applies immediately, with label, helper text, and states. Built on Radix and mirrored in RTL.

### Accessibility and behavior

Switch exposes `role="switch"` with `aria-checked`, so screen readers announce it as a switch and read its state. Space toggles it, and the label is associated so clicking it works.

The thumb moves along the reading direction, so the on position sits at the inline end in RTL. The thumb position carries the state as well as the color.

[PHP and Blade examples](examples.md#switch) · [View](../resources/views/components/switch.blade.php) · [Class](../src/Components/DgaSwitch.php)

**Declared Blade inputs** · `id`, `name`, `label`, `helperText`, `error`, `errorMessage`, `disabled`, `required`, `readOnly`, `value`, `defaultChecked`, `checked`, `checkIcon`, `labelPosition`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**مفتاح تبديل**

مفتاح تبديل متاح الوصول في React لإعداد ثنائي واحد يسري فوراً، مع تسمية ونص مساعد وحالات. مبني على Radix ومعكوس في الاتجاه من اليمين إلى اليسار.

</div>

</details>

<details>
<summary>Source details and API properties (11)</summary>

- Dependencies
  - `../../field`
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `background-color .15s,box-shadow .15s`
  - `opacity .15s`
  - `translate .15s,background-color .15s`
  - `none`
- Design tokens
  - `--ddga-color-background`
  - `--ddga-color-error`
  - `--ddga-color-foreground`
  - `--ddga-color-muted`
  - `--ddga-color-primary`
  - `--ddga-color-primary-active`
  - `--ddga-font-size-base`
  - `--ddga-font-weight-medium`
  - `--ddga-gray-100`
  - `--ddga-gray-200`
  - `--ddga-gray-300`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-gray-600`
  - `--ddga-gray-700`
  - `--ddga-gray-800`
  - `--ddga-gray-950`
  - `--ddga-radius-full`
  - `--ddga-radius-xs`
  - `--ddga-sa-800`
  - `--ddga-shadow-sm`
  - `--ddga-space-2`
  - `--ddga-space-4`
  - `--ddga-switch-off`
  - `--ddga-switch-on`
  - `--ddga-switch-ring`
  - `--ddga-text-error`
  - `--ddga-text-primary`
  - `--ddga-text-tertiary`

#### Switch

- `label` · `react.ReactNode` · default unspecified
  Visible label, sits beside the track, associated via `htmlFor`/`id`.
  Laravel mapping · Blade prop

- `helperText` · `react.ReactNode` · default unspecified
  Hint shown below the row. Hidden while an error message is showing.
  Laravel mapping · Blade prop

- `errorMessage` · `react.ReactNode` · default unspecified
  Message shown below the row when `error` is true.
  Laravel mapping · Blade prop

- `error` · `boolean` · default unspecified
  Marks the field invalid: sets `aria-invalid` and error styling.
  Laravel mapping · Blade prop

- `checkIcon` · `boolean` · default unspecified
  Knocks the SDGA check out of the thumb while on (SDGA "Icon").
  Laravel mapping · Blade prop

- `labelPosition` · `"start" | "end"` · default `'end'`
  `start` puts the label first and the switch at the end of the row (SDGA "Trail switch").
  Laravel mapping · Blade prop

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `checked` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `defaultChecked` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `required` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `onCheckedChange` · `(checked: boolean) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · DOM event `dga-change`

</details>

<a id="table"></a>

## Table

**Data display** · `DgaTable` · base `DgaComponent` · Custom API

Composable React data table with header, body, footer, caption, sortable and filterable headers, selectable rows, sizes, striping, and a sticky header.

### Accessibility and behavior

Table renders a native `<table>`; add a `TableCaption` to name it. The scroll wrapper becomes a focusable `role="region"` when you pass `aria-label`, so keyboard users can scroll wide tables.

Sortable headers expose `aria-sort`, and the toggle buttons announce their state. Selectable rows use real checkboxes with labels.

[PHP and Blade examples](examples.md#table) · [View](../resources/views/components/table.blade.php) · [Class](../src/Components/DgaTable.php)

**Declared Blade inputs** · `columns`, `rows`, `caption`, `size`, `striped`, `contained`, `stickyHeader`, `maxHeight`, `selectable`, `selected`, `footer`, `emptyMessage`, `structured`, `compact`, `rowDivider`, `colDivider`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**جدول**

جدول بيانات مركب في React برأس وجسم وتذييل وتعليق وترويسات قابلة للفرز والتصفية وصفوف قابلة للاختيار وأحجام وتلوين متناوب للصفوف وترويسة ثابتة.

</div>

</details>

<details>
<summary>Source details and API properties (19)</summary>

- Dependencies
  - `../../internal/icons`
  - `../../utils/cn`
  - `../../utils/compose-refs`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(forced-colors:active)`
- Motion
  - `background-color .12s`
  - `background-color .12s,color .12s`
- Design tokens
  - `--ddga-color-card`
  - `--ddga-color-focus-ring`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-color-primary`
  - `--ddga-color-ring`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-medium`
  - `--ddga-gray-200`
  - `--ddga-gray-400`
  - `--ddga-gray-50`
  - `--ddga-gray-600`
  - `--ddga-gray-700`
  - `--ddga-gray-800`
  - `--ddga-gray-950`
  - `--ddga-radius-sm`
  - `--ddga-sa-50`
  - `--ddga-space-2`
  - `--ddga-space-4`
  - `--ddga-table-pad-block`
  - `--ddga-table-pad-inline`
  - `--ddga-table-row-h`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`
  - `--ddga-text-tertiary`

#### Table

- `size` · `"sm" | "md" | "lg"` · default `'md'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `striped` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `contained` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `stickyHeader` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `aria-label` · `string` · default unspecified
  Accessible name for the **scroll region** wrapping the table. Strongly recommended: a wide table scrolls
  horizontally, and a named, focusable region lets keyboard and screen-reader users find and scroll it.
  When provided, the wrapper becomes `role="region"` `tabindex="0"`; when omitted, it degrades to a plain
  scroll container and a dev warning fires. Note: this names the region, not the `<table>` - use
  `<TableCaption>` for the table's own name.
  Laravel mapping · HTML attribute. Check target element.

- `aria-labelledby` · `string` · default unspecified
  Accessible name for the scroll region, by id reference. See `aria-label`.
  Laravel mapping · HTML attribute. Check target element.

- `maxHeight` · `string | number` · default unspecified
  Caps the scroll region's block-size (number → px) so the body scrolls vertically within it. **Required
  for `stickyHeader` to engage** - sticky needs a height-constrained, scrollable ancestor; without it the
  region grows to content height and the header has nothing to stick to.
  Laravel mapping · Blade prop

#### TableBody

Element attributes and children.

#### TableCaption

Element attributes and children.

#### TableCell

- `align` · `"center" | "start" | "end"` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### TableFooter

Element attributes and children.

#### TableHead

- `align` · `"center" | "start" | "end"` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `sortable` · `boolean` · default unspecified
  Renders the column as sortable: wraps content in a button and sets `aria-sort`. Sort *logic* is the
  consumer's - wire `onClick`.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `sortDirection` · `false | "desc" | "asc"` · default `false`
  Current sort direction, or `false` when unsorted.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `sortLabel` · `string` · default unspecified
  Visually-hidden, **caller-localized** cue appended to the sort button's accessible name (e.g. "activate
  to sort ascending"). `aria-sort` already conveys state, but a focused button otherwise announces only
  its column label; this adds the action cue. Kept as a prop (not hard-coded text) so the design system
  stays language-neutral - pass Arabic in RTL. Only used when `sortable`. Typed `string` (not `ReactNode`)
  so interactive content can't be hidden into a keyboard-reachable, invisible trap.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `filterable` · `boolean` · default unspecified
  Renders the column's filter toggle: an icon-only funnel button sharing the sort icon-box treatment, with
  `aria-pressed`. Filter *logic* is the consumer's - wire `onClick`. Takes precedence over `sortable`.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `filterActive` · `boolean` · default `false`
  Whether the filter is currently applied - drives `aria-pressed` and the active (filled) icon-box.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `filterLabel` · `string` · default unspecified
  Visually-hidden, **caller-localized** name for the icon-only filter button (e.g. "Filter"). Required
  with `filterable` so the toggle has an accessible name; a dev warning fires when missing.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onClick` · `react.MouseEventHandler<HTMLButtonElement>` · default unspecified
  Click handler bound to the sort/filter button (only rendered when `sortable` or `filterable`).
  Laravel mapping · Compound child. See its parent configuration or slot.

- `disabled` · `boolean` · default unspecified
  Disables the sort/filter button (renders the SDGA Disabled icon-box state).
  Laravel mapping · Compound child. See its parent configuration or slot.

#### TableHeader

Element attributes and children.

#### TableRow

- `selected` · `boolean` · default unspecified
  Visually highlights the row and sets `data-state="selected"`. Selection semantics for assistive tech
  come from a checkbox in the cell (see the DataTable recipe), not from the row.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### TableRowLink

- `asChild` · `boolean` · default unspecified
  Render your router link (`<Link href>`) as the row link via Radix Slot.
  Laravel mapping · React composition or ref. Use a slot or template reference.

</details>

<a id="tabs"></a>

## Tabs

**Navigation** · `DgaTabs` · base `Tabs` · Extension API

Accessible React tabs built on Radix with a roving tablist, icons, full-width and flush styles, overflow handling, and Arabic labels. Arrow keys move between tabs.

### Accessibility and behavior

Tabs follow the tabs pattern: `role="tablist"`, `role="tab"`, and `role="tabpanel"` with the selected tab exposed. The arrow keys move focus between tabs, Home and End jump to the ends, and the arrow keys follow the reading direction in RTL.

Give the list an `aria-label`. Overflowing tabs move into a "More" menu whose label you control with `moreLabel`.

[PHP and Blade examples](examples.md#tabs) · [View](../resources/views/components/tabs.blade.php) · [Class](../src/Components/DgaTabs.php)

**Declared Blade inputs** · `id`, `items`, `value`, `defaultValue`, `orientation`, `size`, `fullWidth`, `flush`, `overflow`, `moreLabel`, `disabled`, `label`, `activationMode`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**تبويبات**

تبويبات متاحة الوصول في React مبنية على Radix بقائمة تبويب متنقلة وأيقونات وأنماط بعرض كامل ومسطحة ومعالجة للفائض وتسميات عربية. تنقل مفاتيح الأسهم التركيز بين التبويبات.

</div>

</details>

<details>
<summary>Source details and API properties (21)</summary>

- Dependencies
  - `../../internal/icons`
  - `../../utils/cn`
  - `../DropdownMenu/DropdownMenu`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `color .15s,background-color .15s,box-shadow .15s`
  - `color .15s,background-color .15s`
  - `none`
- Design tokens
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-color-primary`
  - `--ddga-color-ring`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-gray-400`
  - `--ddga-gray-700`
  - `--ddga-radius-full`
  - `--ddga-radius-sm`
  - `--ddga-radius-xs`
  - `--ddga-space-0-5`
  - `--ddga-space-1`
  - `--ddga-space-1-5`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-tabs-indicator-thickness`
  - `--ddga-tabs-pad-inline`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`

#### Tabs

- `size` · `"sm" | "md" | "lg"` · default `'md'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `value` · `string` · default unspecified
  The value for the selected tab, if controlled
  Laravel mapping · Blade prop

- `defaultValue` · `string` · default unspecified
  The value of the tab to select by default, if uncontrolled
  Laravel mapping · Blade prop

- `onValueChange` · `(value: string) => void` · default unspecified
  A function called when a new tab is selected
  Laravel mapping · DOM event `dga-change`

- `orientation` · `Orientation` · default `horizontal`
  The orientation the tabs are layed out. Mainly so arrow navigation is done accordingly (left & right vs.
  up & down)
  Laravel mapping · Blade prop

- `dir` · `Direction` · default unspecified
  The direction of navigation between toolbar items.
  Laravel mapping · HTML attribute. Check target element.

- `activationMode` · `ActivationMode` · default `automatic`
  Whether a tab is activated automatically or manually.
  Laravel mapping · Blade prop

#### TabsContent

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `value *` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `forceMount` · `true` · default unspecified
  Used to force mounting when more control is needed. Useful when controlling animation with React
  animation libraries.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### TabsList

- `fullWidth` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `flush` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `overflow` · `boolean` · default unspecified
  Collapse tabs that don't fit into a trailing "More" overflow menu (SDGA "More Tab"). Horizontal lists
  only - the list fills its container's inline size and pushes the overflow trigger to the trailing edge.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `moreLabel` · `string` · default `'More tabs'`
  Accessible name for the overflow trigger when `overflow` is set.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `loop` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### TabsTrigger

- `startIcon` · `react.ReactNode` · default unspecified
  Leading icon, rendered before the label in a decorative (`aria-hidden`) wrapper. Ignored when `asChild`
  is set - compose icons inside your own element in that mode.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `endIcon` · `react.ReactNode` · default unspecified
  Trailing icon (e.g. a count/badge glyph). Same rules as `startIcon`.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `value *` · `string` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

</details>

<a id="tag"></a>

## Tag

**Data display** · `DgaTag` · base `DgaComponent` · Custom API

Compact React tag for categories and keywords, in the SDGA tone set, three sizes, with icons and a dismissible mode. RTL ready.

### Accessibility and behavior

Tag is text, so it is read as part of the content. Icons are `aria-hidden`; the label must carry the meaning.

The dismiss button has an accessible name that includes the tag text, and the tone colors meet contrast requirements in light and dark mode.

[PHP and Blade examples](examples.md#tag) · [View](../resources/views/components/tag.blade.php) · [Class](../src/Components/DgaTag.php)

**Declared Blade inputs** · `variant`, `color`, `size`, `shape`, `iconOnly`, `outlined`, `dismissible`, `open`, `closeLabel`, `startIcon`, `endIcon`, `label`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**وسم**

وسم مضغوط في React للفئات والكلمات المفتاحية، بمجموعة درجات SDGA وثلاثة أحجام وأيقونات ووضع قابل للإزالة. جاهز للاتجاه العربي.

</div>

</details>

<details>
<summary>Source details and API properties (12)</summary>

- Dependencies
  - `../../internal/default-labels`
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(forced-colors:active)`
- Motion
  - `none declared`
- Design tokens
  - `--ddga-alpha-white-10`
  - `--ddga-alpha-white-20`
  - `--ddga-alpha-white-60`
  - `--ddga-color-border`
  - `--ddga-color-destructive`
  - `--ddga-color-destructive-foreground`
  - `--ddga-color-foreground`
  - `--ddga-color-info`
  - `--ddga-color-info-foreground`
  - `--ddga-color-primary`
  - `--ddga-color-primary-foreground`
  - `--ddga-color-ring`
  - `--ddga-color-secondary`
  - `--ddga-color-secondary-foreground`
  - `--ddga-color-success-foreground`
  - `--ddga-color-warning-foreground`
  - `--ddga-error-200`
  - `--ddga-error-50`
  - `--ddga-error-700`
  - `--ddga-error-800`
  - `--ddga-font-size-2xs`
  - `--ddga-font-size-base`
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-medium`
  - `--ddga-font-weight-semibold`
  - `--ddga-gray-100`
  - `--ddga-gray-200`
  - `--ddga-gray-50`
  - `--ddga-gray-600`
  - `--ddga-gray-700`
  - `--ddga-gray-800`
  - `--ddga-info-200`
  - `--ddga-info-50`
  - `--ddga-info-700`
  - `--ddga-info-800`
  - `--ddga-radius-full`
  - `--ddga-radius-sm`
  - `--ddga-sa-200`
  - `--ddga-sa-50`
  - `--ddga-sa-700`
  - `--ddga-sa-800`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-success-200`
  - `--ddga-success-50`
  - `--ddga-success-700`
  - `--ddga-success-800`
  - `--ddga-warning-200`
  - `--ddga-warning-50`
  - `--ddga-warning-700`
  - `--ddga-warning-800`

#### Tag

- `variant` · `"primary" | "secondary" | "outline" | "destructive" | "destructive-subtle" | "default" | "success" | "warning" | "info" | "primary-subtle" | "secondary-subtle" | "success-subtle" | "warning-subtle" | "info-subtle" | "on-color"` · default `'default'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `size` · `"sm" | "md" | "lg"` · default `'md'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `shape` · `"pill" | "squared"` · default `'pill'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `iconOnly` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `outlined` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `asChild` · `boolean` · default unspecified
  Render as the single child element instead of a `<span>` (see Button).
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `startIcon` · `react.ReactNode` · default unspecified
  Icon rendered before the tag text. Sized to the tag font (0.875em).
  Laravel mapping · Blade prop

- `endIcon` · `react.ReactNode` · default unspecified
  Icon rendered after the tag text. Sized to the tag font (0.875em).
  Laravel mapping · Blade prop

- `dismissible` · `boolean` · default unspecified
  Render a trailing close button - turns the tag into the DGA "tag/chip" pattern. Uncontrolled by default:
  the tag hides itself when the close button is clicked. Pass `open` to control visibility yourself. Not
  combinable with `asChild` - the consumer's slotted element (usually an `<a>`) would end up with an
  interactive `<button>` inside it, which is invalid HTML. In that combo the close button is suppressed
  and a dev warning is logged.
  Laravel mapping · Blade prop

- `open` · `boolean` · default unspecified
  Controlled visibility. When provided, `onDismiss` becomes the only signal.
  Laravel mapping · Blade prop

- `onDismiss` · `() => void` · default unspecified
  Fires when the close button is clicked, in both controlled and uncontrolled mode.
  Laravel mapping · DOM event `dga-dismiss`

- `closeLabel` · `string` · default unspecified
  Accessible label on the close button. Defaults to `"Dismiss"`, or `"إزالة"` when the DgaProvider locale
  is Arabic.
  Laravel mapping · Blade prop

</details>

<a id="tag-input"></a>

## TagInput

**Form inputs** · `DgaTagInput` · base `TagsInput` · Extension API

React tag input that commits typed text as removable chips, with validation, a maximum count, de-duplication, and field wiring. Keyboard and Arabic ready.

### Accessibility and behavior

The chips render as a list, so screen readers hear how many values exist and can move through them. Enter or a comma commits a value and Backspace removes the last one, and a live region announces additions and removals.

The field label, helper text, and error are wired like TextInput. Each remove button carries the tag name in its accessible label.

[PHP and Blade examples](examples.md#tag-input) · [View](../resources/views/components/tag-input.blade.php) · [Class](../src/Components/DgaTagInput.php)

**Declared Blade inputs** · `id`, `name`, `label`, `helperText`, `error`, `errorMessage`, `disabled`, `required`, `readOnly`, `value`, `defaultValue`, `max`, `allowDuplicates`, `caseSensitive`, `delimiters`, `validate`, `validationKey`, `chipVariant`, `size`, `placeholder`, `removeLabel`, `formatAnnouncement`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**حقل الوسوم**

حقل وسوم في React يحول النص المكتوب إلى شرائح قابلة للإزالة، مع تحقق وحد أقصى ومنع التكرار وربط للحقل. يعمل بلوحة المفاتيح وبالعربية.

</div>

</details>

<details>
<summary>Source details and API properties (17)</summary>

- Dependencies
  - `../../field`
  - `../../hooks/useFormReset`
  - `../../utils/cn`
  - `../Tag`
  - `class-variance-authority`
  - `react`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `border-color .15s,box-shadow .15s`
  - `none`
- Design tokens
  - `--ddga-color-background`
  - `--ddga-color-error`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-color-ring`
  - `--ddga-font-size-base`
  - `--ddga-font-size-lg`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-medium`
  - `--ddga-radius-sm`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-text-error`
  - `--ddga-text-placeholder`
  - `--ddga-text-primary`

#### TagInput

- `size` · `"sm" | "md" | "lg"` · default `'md'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `name` · `string` · default unspecified
  Submits each tag as its own `FormData` entry under this exact name, in order, like a native `<select
  multiple>`: read them with `getAll(name)`. For PHP and Laravel arrays, pass `name="tags[]"`. No tags
  submits nothing, and the uncommitted draft text is never submitted.
  Laravel mapping · Blade prop

- `value` · `string[]` · default unspecified
  Controlled tag list.
  Laravel mapping · Blade prop

- `defaultValue` · `string[]` · default unspecified
  Uncontrolled initial tag list.
  Laravel mapping · Blade prop

- `onChange` · `(tags: string[]) => void` · default unspecified
  Fires with the full accepted tag set after every add/remove.
  Laravel mapping · DOM event `dga-change`

- `label` · `react.ReactNode` · default unspecified
  Visible field label, associated to the text input.
  Laravel mapping · Blade prop

- `helperText` · `react.ReactNode` · default unspecified
  Hint shown below the field. Hidden while an error message is showing.
  Laravel mapping · Blade prop

- `errorMessage` · `react.ReactNode` · default unspecified
  Message shown below the field when invalid.
  Laravel mapping · Blade prop

- `error` · `boolean` · default unspecified
  Marks the field invalid: sets `aria-invalid` and error styling.
  Laravel mapping · Blade prop

- `max` · `number` · default unspecified
  Caps the number of tags. Adds beyond the cap are no-ops.
  Laravel mapping · Blade prop

- `allowDuplicates` · `boolean` · default `false`
  Allow the same tag more than once. Off → duplicates are rejected.
  Laravel mapping · Blade prop

- `caseSensitive` · `boolean` · default `false`
  Make duplicate detection case-sensitive. Default: case-insensitive.
  Laravel mapping · Blade prop

- `validate` · `(tag: string, tags: string[]) => boolean` · default unspecified
  Consumer gate run on each candidate tag. Return false to reject (draft kept).
  Laravel mapping · [Candidate validator](notifications-and-tags.md) · `validate()`

- `delimiters` · `string[]` · default unspecified
  Characters that commit the draft and split a paste. Newline always splits a paste.
  Laravel mapping · Blade prop

- `chipVariant` · `"primary" | "secondary" | "outline" | "destructive" | "destructive-subtle" | "default" | "success" | "warning" | "info" | "primary-subtle" | "secondary-subtle" | "success-subtle" | "warning-subtle" | "info-subtle" | "on-color"` · default `'secondary'`
  Tag variant used for the chips.
  Laravel mapping · Blade prop

- `removeLabel` · `(tag: string) => string` · default unspecified
  Accessible name for each chip's remove button.
  Laravel mapping · Blade prop

- `formatAnnouncement` · `(tag: string, action: "add" | "remove") => string` · default unspecified
  Live-region text announced on add/remove (screen readers).
  Laravel mapping · Blade prop

</details>

<a id="text-input"></a>

## TextInput

**Form inputs** · `DgaTextInput` · base `TextInput` · Extension API

Accessible single-line React text field with built-in label, helper text, error message, prefix and suffix adornments, and fill styles. Arabic and RTL ready.

### Accessibility and behavior

The `label` is wired to the input with `htmlFor` and `id`, so clicking it focuses the field and screen readers announce it. `helperText` and `errorMessage` are linked through `aria-describedby`, and `error` sets `aria-invalid`. Required fields announce as required.

Do not use the placeholder as the only label. It disappears on input and fails contrast requirements.

[PHP and Blade examples](examples.md#text-input) · [View](../resources/views/components/text-input.blade.php) · [Class](../src/Components/DgaTextInput.php)

**Declared Blade inputs** · `id`, `name`, `label`, `helperText`, `helperIcon`, `error`, `errorMessage`, `size`, `variant`, `startAdornment`, `endAdornment`, `type`, `value`, `required`, `disabled`, `readOnly`, `placeholder`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**حقل نصي**

حقل نصي أحادي السطر متاح الوصول في React مع تسمية مدمجة ونص مساعد ورسالة خطأ وبادئات ولاحقات وأنماط تعبئة. جاهز للعربية والاتجاه من اليمين إلى اليسار.

</div>

</details>

<details>
<summary>Source details and API properties (13)</summary>

- Dependencies
  - `../../field`
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `react`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `border-color .15s,box-shadow .15s,background-color .15s`
  - `background-color .15s`
  - `clip-path .4s ease-out`
  - `none`
- Design tokens
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-error-700`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-regular`
  - `--ddga-gray-100`
  - `--ddga-gray-200`
  - `--ddga-gray-25`
  - `--ddga-gray-300`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-gray-600`
  - `--ddga-gray-700`
  - `--ddga-gray-950`
  - `--ddga-radius-sm`
  - `--ddga-shadow-md`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-text-error`
  - `--ddga-text-placeholder`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`
  - `--ddga-text-tertiary`

#### TextInput

- `size` · `"md" | "lg"` · default `'lg'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `variant` · `"default" | "filled-lighter" | "filled-darker"` · default `'default'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `label` · `react.ReactNode` · default unspecified
  Visible field label, auto-associated to the input via `htmlFor`/`id`.
  Laravel mapping · Blade prop

- `helperText` · `react.ReactNode` · default unspecified
  Hint shown below the field. Hidden while an error message is showing.
  Laravel mapping · Blade prop

- `helperIcon` · `react.ReactNode` · default unspecified
  16px icon before `helperText` (SDGA "Swap Helper Icon"). Defaults to the SDGA help-circle.
  Laravel mapping · Blade prop

- `errorMessage` · `react.ReactNode` · default unspecified
  Message shown below the field when `error` is true.
  Laravel mapping · Blade prop

- `error` · `boolean` · default unspecified
  Marks the field invalid: sets `aria-invalid` and error styling.
  Laravel mapping · Blade prop

- `startAdornment` · `react.ReactNode` · default unspecified
  Content rendered inside the field, before the input (icon, `TextInputAffix`, or short text). Not
  `aria-hidden` (may be interactive); mark purely-decorative icons `aria-hidden` yourself.
  Laravel mapping · Blade prop

- `endAdornment` · `react.ReactNode` · default unspecified
  Content rendered inside the field, after the input. Compose a clear button or password-reveal toggle
  here with `<Button size="icon-sm">`, the 28px in-field icon size that fits without overflow.
  Laravel mapping · Blade prop

#### TextInputAffix

- `variant` · `"solid" | "subtle"` · default `'default'`
  `solid` = the SDGA gray prefix/suffix chip; `subtle` = borderless text.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### TextInputDropdown

- `variant` · `"solid" | "subtle"` · default `'default'`
  `solid` = the SDGA gray dropdown chip; `subtle` = transparent.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `icon` · `react.ReactNode` · default unspecified
  Leading badge icon (e.g. `<BadgeCheck />`), sized 24/20 to the field.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `selected` · `boolean` · default unspecified
  Open/selected - paints the SDGA dark `#384250` chip + white text.
  Laravel mapping · Compound child. See its parent configuration or slot.

</details>

<a id="textarea"></a>

## Textarea

**Form inputs** · `DgaTextarea` · base `Textarea` · Extension API

Accessible multi-line React text field that shares the TextInput label, helper, and error contract, with rows, resize control, and fill styles. RTL ready.

### Accessibility and behavior

The label, helper text, and error message use the same wiring as TextInput: `htmlFor` for the label and `aria-describedby` for the messages, with `aria-invalid` on error.

Keep the default height generous, because keyboard users cannot drag the resize handle. Announce character limits in text rather than color.

[PHP and Blade examples](examples.md#textarea) · [View](../resources/views/components/textarea.blade.php) · [Class](../src/Components/DgaTextarea.php)

**Declared Blade inputs** · `id`, `name`, `label`, `helperText`, `helperIcon`, `placeholder`, `error`, `errorMessage`, `variant`, `resize`, `value`, `required`, `disabled`, `readOnly`, `rows`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**منطقة نصية**

حقل نصي متعدد الأسطر متاح الوصول في React يشارك TextInput عقد التسمية والنص المساعد والخطأ، مع rows والتحكم في تغيير الحجم وأنماط التعبئة.

</div>

</details>

<details>
<summary>Source details and API properties (7)</summary>

- Dependencies
  - `../../field`
  - `../../internal/icons`
  - `../../utils/cn`
  - `class-variance-authority`
  - `react`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `border-color .15s,box-shadow .15s,background-color .15s`
  - `clip-path .4s ease-out`
  - `none`
- Design tokens
  - `--ddga-color-background`
  - `--ddga-color-border`
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-error-700`
  - `--ddga-font-size-base`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-regular`
  - `--ddga-gray-100`
  - `--ddga-gray-25`
  - `--ddga-gray-300`
  - `--ddga-gray-400`
  - `--ddga-gray-500`
  - `--ddga-gray-700`
  - `--ddga-gray-950`
  - `--ddga-radius-sm`
  - `--ddga-shadow-md`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-text-error`
  - `--ddga-text-placeholder`
  - `--ddga-text-primary`
  - `--ddga-text-secondary`
  - `--ddga-text-tertiary`

#### Textarea

- `variant` · `"default" | "filled-lighter" | "filled-darker"` · default `'default'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `label` · `react.ReactNode` · default unspecified
  Visible field label, auto-associated to the textarea via `htmlFor`/`id`.
  Laravel mapping · Blade prop

- `helperText` · `react.ReactNode` · default unspecified
  Hint shown below the field. Hidden while an error message is showing.
  Laravel mapping · Blade prop

- `helperIcon` · `react.ReactNode` · default unspecified
  16px icon before `helperText` (SDGA "Swap Icon"). Defaults to the SDGA help-circle.
  Laravel mapping · Blade prop

- `errorMessage` · `react.ReactNode` · default unspecified
  Message shown below the field when `error` is true.
  Laravel mapping · Blade prop

- `error` · `boolean` · default unspecified
  Marks the field invalid: sets `aria-invalid` and error styling.
  Laravel mapping · Blade prop

- `resize` · `"vertical" | "none"` · default `'vertical'`
  Vertical resize handle (`none` locks it for fixed layouts). Horizontal/both omitted - they break form
  layout.
  Laravel mapping · Blade prop

</details>

<a id="timeline"></a>

## Timeline

**Data display** · `DgaTimeline` · base `DgaComponent` · Custom API

React vertical timeline for order history, request tracking, and activity feeds, with status markers, icons, and avatars. Ordered list semantics.

### Accessibility and behavior

Timeline renders an ordered list, so the number and order of events are announced. Marker status and icons are decorative, so each item's text must state what happened and when.

Keep the newest or oldest first consistently across the product.

[PHP and Blade examples](examples.md#timeline) · [View](../resources/views/components/timeline.blade.php) · [Class](../src/Components/DgaTimeline.php)

**Declared Blade inputs** · `items`, `orientation`, `size`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**مخطط زمني**

مخطط زمني عمودي في React لسجل الطلبات وتتبع المعاملات وموجز النشاط، بعلامات حالة وأيقونات وصور رمزية. يستخدم دلالات القائمة المرتبة.

</div>

</details>

<details>
<summary>Source details and API properties (3)</summary>

- Dependencies
  - `../../utils/cn`
  - `class-variance-authority`
- Media rules
  - `(forced-colors:active)`
- Motion
  - `none declared`
- Design tokens
  - `--ddga-color-border`
  - `--ddga-color-error`
  - `--ddga-color-info`
  - `--ddga-color-success`
  - `--ddga-color-warning`
  - `--ddga-font-size-sm`
  - `--ddga-font-size-xs`
  - `--ddga-radius-full`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-space-5`
  - `--ddga-text-primary`
  - `--ddga-text-tertiary`
  - `--ddga-timeline-dot-size`
  - `--ddga-timeline-gap`
  - `--ddga-timeline-node-color`
  - `--ddga-timeline-node-size`
  - `--ddga-timeline-rail-gap`

#### Timeline

- `size` · `"sm" | "md"` · default `'md'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `orientation` · `"vertical" | "horizontal"` · default `'vertical'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

#### TimelineContent

Element attributes and children.

#### TimelineDescription

Element attributes and children.

#### TimelineItem

Element attributes and children.

#### TimelineMarker

- `status` · `"default" | "error" | "success" | "warning" | "info"` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### TimelineTime

Element attributes and children.

#### TimelineTitle

Element attributes and children.

</details>

<a id="toggle"></a>

## Toggle

**Actions & buttons** · `DgaToggle` · base `Toggle` · Extension API

Two-state React toggle button for toolbars and formatting controls, with variants and sizes. Exposes aria-pressed and supports icon-only use with a label.

### Accessibility and behavior

Toggle is a native button that exposes its state through `aria-pressed`, so screen readers announce "pressed" or "not pressed". Space and Enter flip the state.

Icon-only toggles need an `aria-label` that names the control, not the state; the state comes from `aria-pressed`. The pressed state changes the fill as well as the color, so it does not depend on color alone.

[PHP and Blade examples](examples.md#toggle) · [View](../resources/views/components/toggle.blade.php) · [Class](../src/Components/DgaToggle.php)

**Declared Blade inputs** · `variant`, `size`, `pressed`, `defaultPressed`, `disabled`, `label`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**زر تبديل**

زر تبديل ثنائي الحالة في React لأشرطة الأدوات وأدوات التنسيق، بأنماط وأحجام. يعرض aria-pressed ويدعم الاستخدام بأيقونة فقط مع تسمية.

</div>

</details>

<details>
<summary>Source details and API properties (6)</summary>

- Dependencies
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `background-color .15s,border-color .15s,color .15s`
  - `none`
- Design tokens
  - `--ddga-color-input`
  - `--ddga-color-muted`
  - `--ddga-color-primary`
  - `--ddga-color-primary-foreground`
  - `--ddga-color-primary-hover`
  - `--ddga-color-ring`
  - `--ddga-font-size-base`
  - `--ddga-font-size-lg`
  - `--ddga-font-size-sm`
  - `--ddga-font-weight-medium`
  - `--ddga-radius-sm`
  - `--ddga-space-2`
  - `--ddga-space-3`
  - `--ddga-space-4`
  - `--ddga-text-primary`

#### Toggle

- `variant` · `"outline" | "default"` · default `'default'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `size` · `"sm" | "md" | "lg"` · default `'md'`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

- `pressed` · `boolean` · default unspecified
  The controlled state of the toggle.
  Laravel mapping · Blade prop

- `defaultPressed` · `boolean` · default `false`
  The state of the toggle when initially rendered. Use `defaultPressed` if you do not need to control the
  state of the toggle.
  Laravel mapping · Blade prop

- `onPressedChange` · `(pressed: boolean) => void` · default unspecified
  The callback that fires when the state of the toggle changes.
  Laravel mapping · DOM event `dga-change`

</details>

<a id="tooltip"></a>

## Tooltip

**Feedback** · `DgaTooltip` · base `DgaComponent` · Custom API

Accessible React tooltip built on Radix that shows on hover and focus, with a HelpIcon trigger, a title and icon variant, and an inverted surface. RTL ready.

### Accessibility and behavior

The tooltip opens on hover and on keyboard focus, and Escape closes it. Radix associates the content with the trigger, so screen readers read the hint when the trigger is focused.

The trigger must itself be focusable, so wrap a button or link with `TooltipTrigger asChild`. Keep the text short; tooltips are not for paragraphs.

[PHP and Blade examples](examples.md#tooltip) · [View](../resources/views/components/tooltip.blade.php) · [Class](../src/Components/DgaTooltip.php)

**Declared Blade inputs** · `id`, `trigger`, `label`, `title`, `text`, `side`, `align`, `sideOffset`, `arrow`, `open`, `defaultOpen`, `disableHoverableContent`, `delayDuration`, `disabled`, `inverted`, `icon`

<details>
<summary>العربية</summary>

<div lang="ar" dir="rtl">

**تلميح**

تلميح متاح الوصول في React مبني على Radix يظهر عند مرور المؤشر والتركيز، مع مشغل HelpIcon ونمط بعنوان وأيقونة وسطح معكوس. جاهز للاتجاه العربي.

</div>

</details>

<details>
<summary>Source details and API properties (40)</summary>

- Dependencies
  - `../../providers/DgaContext`
  - `../../utils/cn`
  - `class-variance-authority`
  - `radix-ui`
  - `react`
- Media rules
  - `(prefers-reduced-motion:reduce)`
  - `(forced-colors:active)`
- Motion
  - `none declared`
- Design tokens
  - `--ddga-font-size-xs`
  - `--ddga-font-weight-regular`
  - `--ddga-font-weight-semibold`
  - `--ddga-gray-100`
  - `--ddga-gray-50`
  - `--ddga-gray-700`
  - `--ddga-gray-800`
  - `--ddga-radius-full`
  - `--ddga-radius-sm`
  - `--ddga-shadow-lg`
  - `--ddga-space-1`
  - `--ddga-space-2`
  - `--ddga-text-primary`
  - `--ddga-tooltip-heading`
  - `--ddga-tooltip-paragraph`
  - `--ddga-tooltip-surface`
  - `--ddga-z-popover`

#### HelpIcon

- `inverted` · `boolean` · default `false`
  Dark surface (gray-800) instead of the default light card. Mirrors SDGA `Inverted`.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `title` · `react.ReactNode` · default unspecified
  Bold heading shown above the body text.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `arrow` · `boolean` · default `true`
  Show the beak pointing at the trigger. Defaults to true.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `label *` · `string` · default unspecified
  Accessible name for the help trigger (the icon has no text).
  Laravel mapping · Compound child. See its parent configuration or slot.

- `children *` · `react.ReactNode` · default unspecified
  Tooltip body text.
  Laravel mapping · Slot or schema

- `className` · `string` · default unspecified
  Class on the trigger button.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `side` · `"top" | "right" | "bottom" | "left"` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `sideOffset` · `number` · default `6`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `align` · `"center" | "start" | "end"` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `open` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `defaultOpen` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onOpenChange` · `(open: boolean) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `delayDuration` · `number` · default `700`
  The duration from when the pointer enters the trigger until the tooltip gets opened. This will override
  the prop with the same name passed to Provider.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### Tooltip

- `children` · `ReactNode` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Slot or schema

- `open` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `defaultOpen` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Blade prop

- `onOpenChange` · `(open: boolean) => void` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · DOM event `dga-open-change`

- `delayDuration` · `number` · default `700`
  The duration from when the pointer enters the trigger until the tooltip gets opened. This will override
  the prop with the same name passed to Provider.
  Laravel mapping · Blade prop

- `disableHoverableContent` · `boolean` · default `false`
  When `true`, trying to hover the content will result in the tooltip closing as the pointer leaves the
  trigger.
  Laravel mapping · Blade prop

#### TooltipContent

- `inverted` · `boolean` · default `false`
  Dark surface (gray-800) instead of the default light card. Mirrors SDGA `Inverted`.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `title` · `react.ReactNode` · default unspecified
  Bold heading shown above the body text.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `icon` · `react.ReactNode` · default unspecified
  Leading help badge: `true` renders the SDGA "?" help-circle, or pass your own node.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `arrow` · `boolean` · default `true`
  Show the beak pointing at the trigger. Defaults to true.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `side` · `"top" | "right" | "bottom" | "left"` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `sideOffset` · `number` · default `6`
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `align` · `"center" | "start" | "end"` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `alignOffset` · `number` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `arrowPadding` · `number` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `avoidCollisions` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `collisionBoundary` · `Element | Element[]` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `collisionPadding` · `number | Partial<Record<"top" | "right" | "bottom" | "left", number>>` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `collisionStrategy` · `CollisionStrategy` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `sticky` · `Sticky` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `hideWhenDetached` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `updatePositionStrategy` · `UpdatePositionStrategy` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `forceMount` · `true` · default unspecified
  Used to force mounting when more control is needed. Useful when controlling animation with React
  animation libraries.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `aria-label` · `string` · default unspecified
  A more descriptive label for accessibility purpose
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onEscapeKeyDown` · `(event: KeyboardEvent) => void` · default unspecified
  Event handler called when the escape key is down. Can be prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

- `onPointerDownOutside` · `(event: PointerDownOutsideEvent) => void` · default unspecified
  Event handler called when the a `pointerdown` event happens outside of the `Tooltip`. Can be prevented.
  Laravel mapping · Compound child. See its parent configuration or slot.

#### TooltipTrigger

- `asChild` · `boolean` · default unspecified
  No additional behavior is documented in the upstream declaration.
  Laravel mapping · React composition or ref. Use a slot or template reference.

</details>
