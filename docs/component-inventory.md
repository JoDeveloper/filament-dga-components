# Dev-DGA 1.9.0 component inventory

**Unofficial community project.** This package is not issued, maintained, endorsed or certified by Saudi Arabia’s Digital Government Authority (DGA).

**مشروع مستقل غير رسمي.** لا تتبع الحزمة هيئة الحكومة الرقمية السعودية، ولم تصدرها الهيئة أو تعتمدها ولا تتولى صيانتها.

[Complete guide for all 70 components · دليل المكونات السبعين](components.md) · [Safari and VoiceOver checks · فحص قارئ الشاشة](safari.md)

The [hub](https://github.com/DevDhaif/dev-dga-hub/tree/5d598dc8ef3e77cbca5cf2326d6a96646943de66) documents 65 families. The npm distribution adds Field, Footer, Header, SecondNavHeader and LogoPlaceholder. We count 70 families. The 282 capitalized exports include compound parts (for example TableCell), chart types and the HelpIcon tooltip convenience control. We group these by source directory, including both date controls in the date-picker entry point. Calendar is internal. DataTable is a Storybook recipe. No extra family is counted for an alias, function or icon.

This is the **source** contract. See [migration matrix](component-migration-matrix.md) for implementation evidence. The table rows list component-specific and inherited widget props. Generic HTML, React refs and DOM events follow each element. An empty default means unspecified, inherited, or computed. DOM event mappings describe callbacks. The boolean onColor input configures styling. Content can come from children or named properties. State props indicate loading, disabled, read-only, validation, error and empty affordances where present. No independent state is implied for display components. Consult [machine-readable data](../resources/catalog.json) for Arabic notes and [per-component token lists and hashes](upstream.json) for the complete CSS dependencies.

The last column is a name-based migration aid. “Blade prop” means the root view declares that input. It does not certify equivalent types, defaults or behavior in native Filament. Use the [PHP method list](php-api.md), [examples](examples.md) and [changes in the Laravel API](migration-progress.md) to choose a binding. Compound parts generally use arrays, slots or nested schemas. A callback requires an event or server handler. The inventory build fails on an unclassified root property. The [focused behavior tests](migration-progress.md#property-verification) exercise the ten properties added during parity review.

Direction, color scheme and typography inherit through DgaProvider. Physical layout depends on available container width. Each entry lists explicit media queries, motion declarations and component-specific accessibility expectations. Source documentation describes React behavior, including Radix, cmdk and React Aria. It does not establish parity for Laravel.


<a id="accordion"></a>

## Accordion · أكورديون

Navigation · DgaAccordion · DgaComponent (Custom)

Accessible React accordion built on Radix with single or multiple open sections, collapsible mode, sizes, icon alignment, and a flush style. RTL ready.

أكورديون متاح الوصول في React مبني على Radix، يفتح قسماً واحداً أو عدة أقسام، ويوفر الوضع القابل للطي، الأحجام، محاذاة الأيقونة، والنمط المسطح. جاهز للاتجاه العربي.

Each trigger is a button with `aria-expanded` and `aria-controls`, and each panel is a region named by its trigger. The arrow keys move between triggers and Home and End jump to the first and last.

Headings inside triggers keep the document outline usable. The chevron is decorative and flips with the open state.

Dependencies ../../internal/icons, ../../utils/cn, class-variance-authority, radix-ui

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion background-color .15s, transform .2s, .2s ease-out ddga-accordion-down, .2s ease-out ddga-accordion-up, none

Tokens --ddga-color-focus-ring, --ddga-color-input, --ddga-color-secondary, --ddga-color-secondary-hover, --ddga-font-size-base, --ddga-font-weight-semibold, --ddga-gray-300, --ddga-gray-400, --ddga-gray-700, --ddga-space-12, --ddga-space-2, --ddga-space-3, --ddga-space-4, --ddga-space-6, --ddga-text-primary

[PHP and Blade examples](examples.md#accordion) · [View](../resources/views/components/accordion.blade.php) · [Class](../src/Components/DgaAccordion.php)

Declared Blade inputs orientation, id, items, type, value, defaultValue, collapsible, disabled, size, iconAlign, flush, label, title

### Accordion

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| size | "sm" &#124; "md" &#124; "lg" | 'lg' |  | Blade prop |
| iconAlign | "trailing" &#124; "leading" | 'trailing' |  | Blade prop |
| flush | boolean |  |  | Blade prop |
| type * | "single" |  |  | Blade prop |
| value | string |  | The controlled stateful value of the accordion item whose content is expanded. | Blade prop |
| defaultValue | string |  | The value of the item whose content is expanded when the accordion is initially rendered. Use `defaultValue` if you do not need to control the state of an accordion. | Blade prop |
| onValueChange | (value: string) => void |  | The callback that fires when the state of the accordion changes. | DOM event `dga-change` |
| collapsible | boolean | false | Whether an accordion item can be collapsed after it has been opened. | Blade prop |
| disabled | boolean | false | Whether or not an accordion is disabled from user interaction. | Blade prop |
| orientation | Orientation | vertical | The layout in which the Accordion operates. | Blade prop |
| dir | Direction |  | The language read direction. | HTML attribute. Check target element. |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### AccordionContent

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| forceMount | true |  | Used to force mounting when more control is needed. Useful when controlling animation with React animation libraries. | Compound child. See its parent configuration or slot. |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### AccordionItem

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| disabled | boolean | false | Whether or not an accordion item is disabled from user interaction. | Compound child. See its parent configuration or slot. |
| value * | string |  | A string value for the accordion item. All items within an accordion should use a unique value. | Compound child. See its parent configuration or slot. |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### AccordionTrigger

Element attributes and children.


<a id="aspect-ratio"></a>

## AspectRatio · نسبة الأبعاد

Data display · DgaAspectRatio · DgaComponent (Custom)

React aspect ratio container that locks children to a ratio such as 16/9, so images, maps, and embeds do not shift layout while loading.

حاوية نسبة أبعاد في React تثبت المحتوى على نسبة مثل 16/9، مما يمنع الصور، الخرائط، والتضمينات من إزاحة التخطيط أثناء التحميل.

AspectRatio adds no semantics of its own. The media inside needs its own `alt` text or title.

Reserving space avoids layout shifts that disorient users with low vision or motion sensitivity.

Dependencies ../../utils/cn, radix-ui

Media inherited

Motion none declared

Tokens --ddga-aspect-ratio

[PHP and Blade examples](examples.md#aspect-ratio) · [View](../resources/views/components/aspect-ratio.blade.php) · [Class](../src/Components/DgaAspectRatio.php)

Declared Blade inputs ratio

### AspectRatio

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| ratio | string &#124; number | 1 | Width-to-height ratio, fed to the native CSS `aspect-ratio` property. Prefer the readable string form (`ratio="16/9"`) - it stays legible in the rendered DOM and is a true CSS `&lt;ratio>`. The numeric form (`ratio={16 / 9}`) also works but JavaScript evaluates it to a float (`1.777…`), so the original intent is lost in dev tools. Default `1` (square). | Blade prop |
| asChild | boolean |  | Render the ratio onto the single child element (e.g. an `&lt;img>` / `&lt;video>`) via Radix `Slot`, instead of wrapping it in a `&lt;div>`. Avoids an extra wrapper around media. | React composition or ref. Use a slot or template reference. |


<a id="avatar"></a>

## Avatar · صورة رمزية

Data display · DgaAvatar · DgaComponent (Custom)

React avatar with image, initials fallback, sizes, shapes, status dot, and stacked groups with +N overflow. Accessible names built in.

صورة رمزية في React تدعم الصورة، بديل الأحرف الأولى، الأحجام، الأشكال، نقطة الحالة، والمجموعات المتراصة مع عداد فائض +N. الاسم المتاح الوصول مدمج.

Avatar exposes `role="img"` with an accessible name from the `alt` or fallback text. The status dot is decorative, so state the status in text nearby when it matters.

Groups announce the overflow count as text rather than only showing "+N" visually.

Dependencies ../../utils/cn, class-variance-authority, radix-ui, react

Media (forced-colors:active)

Motion none declared

Tokens --ddga-alpha-black-20, --ddga-alpha-white-20, --ddga-avatar-font-size, --ddga-avatar-font-weight, --ddga-avatar-size, --ddga-color-background, --ddga-color-destructive, --ddga-color-muted, --ddga-color-success, --ddga-color-warning, --ddga-error-100, --ddga-error-200, --ddga-error-700, --ddga-error-900, --ddga-font-size-2xs, --ddga-font-size-base, --ddga-font-size-display-md, --ddga-font-size-display-sm, --ddga-font-size-sm, --ddga-font-size-xl, --ddga-font-size-xs, --ddga-font-weight-bold, --ddga-font-weight-medium, --ddga-font-weight-regular, --ddga-font-weight-semibold, --ddga-gray-100, --ddga-gray-200, --ddga-gray-400, --ddga-gray-500, --ddga-gray-700, --ddga-gray-800, --ddga-info-100, --ddga-info-200, --ddga-info-700, --ddga-info-900, --ddga-radius-full, --ddga-radius-md, --ddga-radius-sm, --ddga-sa-100, --ddga-sa-200, --ddga-sa-800, --ddga-sa-900, --ddga-success-100, --ddga-success-200, --ddga-success-700, --ddga-success-900, --ddga-warning-100, --ddga-warning-200, --ddga-warning-700, --ddga-warning-900

[PHP and Blade examples](examples.md#avatar) · [View](../resources/views/components/avatar.blade.php) · [Class](../src/Components/DgaAvatar.php)

Declared Blade inputs size, shape, status, statusLabel, colorScheme, border, src, alt, fallback, label

### Avatar

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| size | "sm" &#124; "md" &#124; "lg" &#124; "xs" &#124; "xl" &#124; "2xl" &#124; "3xl" | 'md' |  | Blade prop |
| shape | "circle" &#124; "square" | 'circle' |  | Blade prop |
| status | AvatarStatus |  | Presence indicator rendered in the bottom-{end} corner. The color tracks the status (online → success, busy → destructive, away → warning, offline → muted). Position flips in RTL automatically via logical props. | Blade prop |
| statusLabel | string |  | Accessible label for the status indicator. Defaults to the status value (e.g. "online"). Pass a localized string for non-English UIs. | Blade prop |
| border | boolean |  | SDGA "Border": a 20% ink ring inside the edge (1px; 2px at `3xl`). | Blade prop |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### AvatarFallback

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| colorScheme | "primary" &#124; "secondary" &#124; "destructive" &#124; "default" &#124; "success" &#124; "warning" &#124; "info" |  |  | Compound child. See its parent configuration or slot. |
| delayMs | number |  |  | Compound child. See its parent configuration or slot. |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### AvatarGroup

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| max | number |  | Cap the number of visible Avatars. Excess children are collapsed into a trailing "+N" chip. When unset, every child is rendered. | Compound child. See its parent configuration or slot. |
| size | "sm" &#124; "md" &#124; "lg" &#124; "xs" &#124; "xl" &#124; "2xl" &#124; "3xl" | 'md' | Size cascaded to each child Avatar that doesn't already set its own size. | Compound child. See its parent configuration or slot. |
| shape | "circle" &#124; "square" | 'circle' | Shape cascaded to each child Avatar that doesn't already set its own shape. | Compound child. See its parent configuration or slot. |
| overflowLabel | (count: number) => string |  | Accessible label for the "+N" overflow chip. Defaults to `"N more"` - pass a localized builder for non-English UIs. | Compound child. See its parent configuration or slot. |

### AvatarImage

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| onLoadingStatusChange | (status: ImageLoadingStatus) => void |  |  | Compound child. See its parent configuration or slot. |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |


<a id="breadcrumb"></a>

## Breadcrumb · مسار تنقل

Navigation · DgaBreadcrumb · DgaComponent (Custom)

Accessible React breadcrumb trail with links, a current page, custom separators, and collapsing of the middle items. Uses a nav landmark and aria-current.

مسار تنقل متاح الوصول في React يدعم الروابط، الصفحة الحالية، الفواصل المخصصة، وطي العناصر الوسطى. يستخدم معلم nav وaria-current.

Breadcrumb renders a `<nav>` with an `aria-label` and an ordered list, so it is exposed as a landmark. The current page carries `aria-current="page"`, and separators are hidden from assistive technology.

The ellipsis for collapsed items is a button that reveals the hidden links.

Dependencies ../../internal/icons, ../../utils/cn, class-variance-authority, radix-ui

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion color .15s, none

Tokens --ddga-alpha-white-50, --ddga-color-ring, --ddga-font-size-sm, --ddga-font-size-xs, --ddga-font-weight-regular, --ddga-gray-400, --ddga-gray-500, --ddga-radius-sm, --ddga-space-1, --ddga-text-primary, --ddga-text-secondary, --ddga-text-tertiary

[PHP and Blade examples](examples.md#breadcrumb) · [View](../resources/views/components/breadcrumb.blade.php) · [Class](../src/Components/DgaBreadcrumb.php)

Declared Blade inputs items, size, separator, label

### Breadcrumb

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| size | "sm" &#124; "md" | 'md' |  | Blade prop |

### BreadcrumbEllipsis

Element attributes and children.

### BreadcrumbEllipsisTrigger

Element attributes and children.

### BreadcrumbItem

Element attributes and children.

### BreadcrumbLink

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  | Render as the consumer element (e.g., a router Link) via Radix Slot. | React composition or ref. Use a slot or template reference. |

### BreadcrumbList

Element attributes and children.

### BreadcrumbPage

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  | Render as the consumer element (e.g., a heading) via Radix Slot. | React composition or ref. Use a slot or template reference. |

### BreadcrumbSeparator

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| children | react.ReactNode |  | Override the default ChevronRight icon with custom content (e.g., `/`, `·`, or your own SVG). The wrapper itself stays `aria-hidden` since separators are decorative - the visited-state structure is conveyed via the `&lt;ol>` + `aria-current` semantics, not the separator glyph. | Slot or schema |


<a id="button"></a>

## Button · زر

Actions & buttons · DgaButton · DgaAction (Extension)

Accessible React button for Saudi government platforms: nine variants, sizes, icons, a loading state, and asChild for router links. RTL and dark ready.

زر React متاح الوصول للمنصات الحكومية السعودية: تسعة أنماط، أحجام، أيقونات، حالة تحميل، وخاصية asChild لروابط التوجيه. جاهز للعربية والوضع الداكن.

Button renders a native `<button>`, so focus, Enter, and Space work without extra wiring. While `loading` is set, the button exposes `aria-busy` and ignores clicks.

Icon-only buttons need an `aria-label`, because the icon alone gives screen readers nothing to announce. In `asChild` mode the disabled state uses `aria-disabled` and removes the element from the tab order; you must still block the underlying action yourself. A visible focus ring shows in light and dark mode.

Dependencies ../../utils/cn, ../Spinner, class-variance-authority, radix-ui, react

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion background-color .15s,border-color .15s,color .15s,opacity .15s, none

Tokens --ddga-alpha-white-20, --ddga-alpha-white-30, --ddga-alpha-white-40, --ddga-alpha-white-60, --ddga-alpha-white-70, --ddga-alpha-white-80, --ddga-color-background, --ddga-color-border, --ddga-color-destructive, --ddga-color-destructive-foreground, --ddga-color-destructive-hover, --ddga-color-focus-ring, --ddga-color-foreground, --ddga-color-input, --ddga-color-muted, --ddga-color-primary, --ddga-color-primary-active, --ddga-color-primary-foreground, --ddga-color-primary-hover, --ddga-color-secondary, --ddga-color-secondary-foreground, --ddga-color-secondary-hover, --ddga-error-100, --ddga-error-200, --ddga-error-50, --ddga-error-800, --ddga-error-900, --ddga-font-size-base, --ddga-font-size-sm, --ddga-font-size-xs, --ddga-font-weight-medium, --ddga-gray-200, --ddga-gray-400, --ddga-gray-500, --ddga-gray-600, --ddga-gray-700, --ddga-gray-800, --ddga-gray-950, --ddga-radius-sm, --ddga-sa-800, --ddga-space-1, --ddga-space-2, --ddga-space-3, --ddga-space-4, --ddga-text-error

[PHP and Blade examples](examples.md#button) · [View](../resources/views/components/button.blade.php) · [Class](../src/Components/DgaButton.php)

Declared Blade inputs variant, size, fullWidth, onColor, iconFlip, startIcon, endIcon, disabled, loading, type, href, label

### Button

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| variant | "primary" &#124; "secondary" &#124; "black" &#124; "outline" &#124; "ghost" &#124; "destructive" &#124; "destructive-outline" &#124; "destructive-subtle" &#124; "destructive-ghost" | 'primary' |  | Blade prop |
| size | "sm" &#124; "md" &#124; "lg" &#124; "icon" &#124; "icon-md" &#124; "icon-sm" &#124; "icon-xs" | 'md' |  | Blade prop |
| fullWidth | boolean |  |  | Blade prop |
| onColor | boolean |  |  | Blade prop |
| loading | boolean |  |  | Blade prop |
| startIcon | react.ReactNode |  | Leading icon. For an icon-only button pass the glyph as `children` with an icon size and an `aria-label`. | Blade prop |
| endIcon | react.ReactNode |  |  | Blade prop |
| iconFlip | boolean |  | Flip start/end icons horizontally in RTL (for chevrons, arrows, etc.) | Blade prop |
| asChild | boolean |  | Render as the single child element instead of a `&lt;button>`. Lets consumers compose Button with router links (`&lt;Button asChild>&lt;Link href="…">…&lt;/Link>&lt;/Button>`) without `&lt;button>&lt;a>` invalid nesting.  The `type` and native `disabled` attributes are dropped in this mode (they're meaningless on non-button elements) , the disabled visual + a11y state still works via `aria-disabled` + `tabIndex={-1}`. button.css matches on `[aria-disabled='true']` alongside `:disabled` so the styling applies on any element.  While `disabled` or `loading`, clicks (and Enter, which fires a click on links) are blocked before the child's own handler runs, so a router link doesn't navigate. | React composition or ref. Use a slot or template reference. |


<a id="card"></a>

## Card · بطاقة

Data display · DgaCard · Section (Extension)

Composable React card surface with image, icon, header, content, footer, and expandable sections. Selectable and interactive variants for dashboards and portals.

سطح بطاقة مركب في React يضم الصورة، الأيقونة، الرأس، المحتوى، التذييل، والأقسام القابلة للتوسيع. يوفر نمطاً قابلاً للاختيار وآخر تفاعلياً للوحات التحكم والبوابات.

A plain Card is a generic container with no role. Interactive cards expose `role="button"` and respond to Enter, and selectable cards expose `role="checkbox"` with `aria-checked`. Expandable content links its trigger with `aria-expanded` and `aria-controls`.

Give the card a heading through `CardTitle` so screen reader users can navigate by headings.

Dependencies ../../internal/icons, ../../utils/cn, ../Button, class-variance-authority, radix-ui, react

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion background-color .15s,box-shadow .15s,border-color .15s, transform .15s, none

Tokens --ddga-card-description-clamp, --ddga-card-description-min-lines, --ddga-card-gap, --ddga-card-image-aspect, --ddga-card-image-block-size, --ddga-card-padding, --ddga-color-background, --ddga-color-border, --ddga-color-card, --ddga-color-card-foreground, --ddga-color-input, --ddga-color-muted, --ddga-color-muted-foreground, --ddga-color-primary, --ddga-color-primary-foreground, --ddga-font-size-base, --ddga-font-size-lg, --ddga-font-weight-bold, --ddga-font-weight-regular, --ddga-gray-100, --ddga-gray-200, --ddga-gray-400, --ddga-gray-50, --ddga-gray-500, --ddga-gray-800, --ddga-radius-full, --ddga-radius-lg, --ddga-radius-md, --ddga-radius-xs, --ddga-sa-50, --ddga-sa-500, --ddga-sa-600, --ddga-sa-700, --ddga-shadow-lg, --ddga-shadow-md, --ddga-space-2, --ddga-space-3, --ddga-space-4, --ddga-space-6, --ddga-success-700, --ddga-text-brand, --ddga-text-primary, --ddga-text-success

[PHP and Blade examples](examples.md#card) · [View](../resources/views/components/card.blade.php) · [Class](../src/Components/DgaCard.php)

Declared Blade inputs variant, padding, orientation, align, interactive, disabled, selectable, selected, defaultSelected, expandable, expanded, defaultExpanded, expandLabel, heading, title, description, icon, featured, size, header, footer, image, details, minLines, clamp

### Card

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| variant | "outline" &#124; "ghost" &#124; "default" &#124; "elevated" &#124; "plain" &#124; "filled" &#124; "gradient" | 'default' |  | Blade prop |
| padding | "sm" &#124; "md" &#124; "lg" | 'md' |  | Blade prop |
| orientation | "vertical" &#124; "horizontal" | 'vertical' |  | Blade prop |
| interactive | boolean |  |  | Blade prop |
| align | "center" &#124; "start" | 'start' |  | Blade prop |
| asChild | boolean |  | Render as the single child element instead of a `&lt;div>` (see Button). | React composition or ref. Use a slot or template reference. |
| disabled | boolean |  | DGA Disabled state - mutes the surface (gray-200 bg / gray-400 text + icon) and marks the card `aria-disabled`. Suppresses Selectable toggling. | Blade prop |
| selectable | boolean |  | DGA Type=Selectable - the whole card becomes a checkbox (`role="checkbox"`, Space toggles) with a checkbox indicator at the top inline-end. Controlled via `selected` or uncontrolled via `defaultSelected`. Ignores `asChild`. | Blade prop |
| selected | boolean |  | Controlled selected state (Selectable). | Blade prop |
| defaultSelected | boolean |  | Uncontrolled initial selected state (Selectable). | Blade prop |
| onSelectedChange | (selected: boolean) => void |  | Fires with the next selected value when the user toggles a Selectable card. | DOM event `dga-change` |
| expandable | boolean |  | DGA Type=Expandable - renders a chevron toggle (icon-only Subtle button) at the bottom inline-end that shows/hides a `&lt;CardExpandableContent>` region. Controlled via `expanded` or uncontrolled via `defaultExpanded`. | Blade prop |
| expanded | boolean |  | Controlled expanded state (Expandable). | Blade prop |
| defaultExpanded | boolean |  | Uncontrolled initial expanded state (Expandable). | Blade prop |
| onExpandedChange | (expanded: boolean) => void |  | Fires with the next expanded value when the user toggles an Expandable card. | DOM event `dga-expanded` |
| expandLabel | string | 'Toggle details' | Accessible label for the expand/collapse toggle. Default `'Toggle details'`. | Blade prop |

### CardContent

Element attributes and children.

### CardDescription

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |
| minLines | number |  | Reserve room for at least this many 24px lines so cards in a row keep one height (the SDGA mobile News card draws four). | Compound child. See its parent configuration or slot. |
| clamp | number |  | Truncate after this many lines with an ellipsis. | Compound child. See its parent configuration or slot. |

### CardExpandableContent

Element attributes and children.

### CardFooter

Element attributes and children.

### CardHeader

Element attributes and children.

### CardIcon

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |
| featured | boolean |  | Render the DGA Platforms Code "Featured Icon" treatment - a 48px brand-light circle around the glyph (vs the bare inline icon). Pair with the SDGA Card pattern (featured icon → title → content → footer). | Compound child. See its parent configuration or slot. |
| size | "md" &#124; "lg" |  | Featured circle size: `md` 48px / 24px glyph (default) · `lg` 56px / 28px glyph (stat tiles). | Compound child. See its parent configuration or slot. |

### CardImage

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| aspectRatio | string |  | Aspect ratio of the image in vertical orientation (e.g. `'16/9'`, `'4/3'`, `'1/1'`). Default `'16/9'`, or `'auto'` when `blockSize` is set. Ignored in horizontal orientation, where the image fills the card's full height. | Compound child. See its parent configuration or slot. |
| blockSize | string &#124; number |  | Fixed height in px or any CSS length (the SDGA image slot is 250 tall). | Compound child. See its parent configuration or slot. |

### CardTitle

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  | Override the heading element (e.g. render an `&lt;h2>` or `&lt;a>`). | React composition or ref. Use a slot or template reference. |


<a id="carousel"></a>

## Carousel · معرض متحرك

Navigation · DgaCarousel · DgaComponent (Custom)

Accessible React carousel with arrows, dots, keyboard, swipe, and loop, using the carousel role pattern with live announcements. RTL-aware navigation.

عرض شرائح متاح الوصول في React يدعم الأسهم، النقاط، لوحة المفاتيح، السحب، والتكرار، ويتبع نموذج الدور carousel مع إعلانات حية. تنقل يراعي الاتجاه من اليمين إلى اليسار.

The carousel renders `role="region"` with `aria-roledescription="carousel"`, and each slide is a `role="group"` with a slide description. The left and right arrow keys move between slides, and Home and End jump to the ends. Inactive slides are marked inert, so hidden content is not focusable.

Slide changes are announced politely, previous and next have accessible names, and the current dot carries `aria-current`.

Dependencies ../../internal/icons, ../../utils/cn, class-variance-authority, radix-ui, react

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion transform .3s, background-color .15s, background-color .15s,color .15s, none

Tokens --ddga-carousel-arrow-gap, --ddga-carousel-index, --ddga-carousel-page-size, --ddga-carousel-per-view, --ddga-carousel-slide-gap, --ddga-carousel-slide-size, --ddga-color-border, --ddga-color-muted, --ddga-color-primary, --ddga-color-primary-active, --ddga-color-primary-foreground, --ddga-color-primary-hover, --ddga-color-secondary, --ddga-color-secondary-hover, --ddga-gray-100, --ddga-gray-200, --ddga-gray-400, --ddga-radius-full, --ddga-radius-sm, --ddga-space-3, --ddga-space-6, --ddga-space-8, --ddga-text-primary

[PHP and Blade examples](examples.md#carousel) · [View](../resources/views/components/carousel.blade.php) · [Class](../src/Components/DgaCarousel.php)

Declared Blade inputs items, announce, index, defaultIndex, loop, controls, dotSize, arrowStyle, arrowSize, autoplay, autoplayInterval, swipe, slideSize, gap, arrowGap, arrowPlacement, align, flush, label, bare

### Carousel

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| index | number | 0 | Controlled active index (a slide, or a page when `slideSize` is set). | Blade prop |
| defaultIndex | number |  | Uncontrolled initial index. Defaults to 0. | Blade prop |
| onIndexChange | (index: number) => void |  | Fires with the new index on any navigation. | DOM event `dga-index-change` |
| controls | "both" &#124; "dots" &#124; "arrows" | 'dots' | Which controls to lay out: dots below, arrows flanking, or both. | Blade prop |
| loop | boolean | false | Wrap past the ends instead of stopping. | Blade prop |
| dotSize | DotSize | 'md' | Dot indicator diameter: `sm` 8 · `md` 12 · `lg` 16 px. | Blade prop |
| arrowStyle | ArrowStyle | 'primary' | Arrow button style: filled green `primary`, transparent `subtle`, or the square gray `neutral` (SDGA Button Neutral). | Blade prop |
| arrowSize | ArrowSize | 'lg' | Arrow button diameter: `sm` 32 · `md` 40 · `lg` 48 px. | Blade prop |
| swipe | boolean | true | Enable pointer/touch swipe to navigate. Defaults to true. | Blade prop |
| autoplay | boolean | false | Auto-advance (house extension; pauses on hover/focus + reduced-motion). | Blade prop |
| autoplayInterval | number | 5000 | Auto-advance interval in ms. Defaults to 5000. | Blade prop |
| slideSize | string |  | Fixed inline size of every slide (any CSS length). Switches to page-based navigation: the viewport shows as many whole slides as fit, and arrows/dots move one page at a time. Without it, each slide fills the viewport. | Blade prop |
| gap | string |  | Space between slides (any CSS length). Defaults to 0. | Blade prop |
| align | "center" &#124; "start" | 'start' | Where the active page sits when slides don't fill the viewport; `center` lets the neighbours peek at both edges. | Blade prop |
| flush | boolean |  | Drop the SDGA shell padding (inline 24 / block 32) so the carousel sits flush in its container. | Blade prop |
| arrowGap | string |  | Space between the arrows and the viewport (`flank`, SDGA 44px) or their inset from its edges (`overlay`, 0). | Blade prop |
| arrowPlacement | "overlay" &#124; "flank" | 'flank' | `flank` (default) lays the arrows out beside the viewport; `overlay` floats them over its edges. | Blade prop |
| announce | (index: number, count: number) => string |  | Builds the screen-reader announcement after navigation (a visually hidden status). Defaults to `Slide {n} of {m}`. | Blade prop |

### CarouselDots

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| bare | boolean |  | Drop the pill padding (SDGA "Dots Only"). | Compound child. See its parent configuration or slot. |
| dotLabel | (index: number, count: number) => string |  | Build each dot's accessible label. Defaults to `Go to slide {n}`. | Compound child. See its parent configuration or slot. |

### CarouselNext

Element attributes and children.

### CarouselPrevious

Element attributes and children.

### CarouselSlide

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| index | number | 0 | 0-based position - injected by `CarouselViewport`. | Compound child. See its parent configuration or slot. |

### CarouselViewport

Element attributes and children.


<a id="charts"></a>

## Charts · مخططات

Data visualization · DgaCharts · DgaComponent (Custom)

Dependency-free React SVG charts using the DGA categorical palette: BarChart, LineChart, and PieChart, each with an accessible table fallback and RTL support.

مخططات بيانية SVG في React بلا اعتماديات، تستخدم لوحة ألوان الهيئة الفئوية: BarChart، LineChart، وPieChart. لكل مخطط جدول بديل متاح الوصول ودعم للاتجاه العربي.

Each chart renders `role="img"` with an accessible name and a visually hidden data table, so screen reader users get the actual values.

Colors come from the DGA categorical scale, and legends use text labels, not color alone. Axes and labels follow the page direction in RTL.

Dependencies ../../providers/DgaContext, ../../utils/cn, react

Media (forced-colors:active)

Motion none declared

Tokens --ddga-charts-axis, --ddga-charts-grid, --ddga-font-size-sm, --ddga-gray-100, --ddga-gray-300, --ddga-gray-700, --ddga-gray-800, --ddga-radius-full, --ddga-space-2, --ddga-space-3, --ddga-space-6

[PHP and Blade examples](examples.md#charts) · [View](../resources/views/components/charts.blade.php) · [Class](../src/Components/DgaCharts.php)

Declared Blade inputs title, type, series, categories, data, donut, legend, size, palette, area, stacked, curve, yMax, width, height, xAxisLabel, yAxisLabel, dir

### BarChart

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| palette | Palette | 'categorical' | Colour set: DGA categorical (default) or the monochrome brand-green sequence. | Blade prop |
| legend | boolean | true | Show the legend. | Blade prop |
| title | string | 'Pie chart' | Accessible name for the chart (also the data-table caption). | Blade prop |
| series * | ChartSeries[] |  |  | Blade prop |
| categories * | string[] |  |  | Blade prop |
| xAxisLabel | string |  | X-axis title. | Blade prop |
| yAxisLabel | string |  | Y-axis title (rotated). | Blade prop |
| yMax | number |  | Force the Y-axis maximum (default: auto, rounded to a nice value). | Blade prop |
| width | number | 520 | viewBox width / height. Charts scale responsively to their container. | Blade prop |
| height | number | 280 |  | Blade prop |
| stacked | boolean | true | Stack series into one column per category (default). `false` groups them side by side. | Blade prop |

### LineChart

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| palette | Palette | 'categorical' | Colour set: DGA categorical (default) or the monochrome brand-green sequence. | Blade prop |
| legend | boolean | true | Show the legend. | Blade prop |
| title | string | 'Pie chart' | Accessible name for the chart (also the data-table caption). | Blade prop |
| series * | ChartSeries[] |  |  | Blade prop |
| categories * | string[] |  |  | Blade prop |
| xAxisLabel | string |  | X-axis title. | Blade prop |
| yAxisLabel | string |  | Y-axis title (rotated). | Blade prop |
| yMax | number |  | Force the Y-axis maximum (default: auto, rounded to a nice value). | Blade prop |
| width | number | 520 | viewBox width / height. Charts scale responsively to their container. | Blade prop |
| height | number | 280 |  | Blade prop |
| area | boolean | true | Draw a soft area gradient under each line. | Blade prop |
| curve | "linear" &#124; "smooth" | 'smooth' | A smooth Catmull-Rom curve (SDGA "Gradual" default) or straight segments. | Blade prop |

### PieChart

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| palette | Palette | 'categorical' | Colour set: DGA categorical (default) or the monochrome brand-green sequence. | Blade prop |
| legend | boolean | true | Show the legend. | Blade prop |
| title | string | 'Pie chart' | Accessible name for the chart (also the data-table caption). | Blade prop |
| data * | ChartSlice[] |  |  | Blade prop |
| donut | boolean | false | Render a donut (50% hole) instead of a full pie. | Blade prop |
| size | number | 240 | Disk diameter in px. | Blade prop |


<a id="checkbox"></a>

## Checkbox · مربع اختيار

Form inputs · DgaCheckbox · Checkbox (Extension)

Accessible React checkbox with label, helper text, error state, indeterminate mode, and three sizes. Built on Radix, wired for forms, and RTL ready.

مربع اختيار متاح الوصول في React يدعم التسمية، النص المساعد، حالة الخطأ، الحالة غير المحددة، وثلاثة أحجام. مبني على Radix، مربوط بالنماذج، وجاهز للاتجاه العربي.

Checkbox is built on Radix and exposes the checkbox role with checked, unchecked, and mixed states. The label is associated so clicking it toggles the box, and helper text and errors are announced. Space toggles the state.

Keep consent text short and put the full terms behind a Link so the label stays readable.

Dependencies ../../field, ../../internal/icons, ../../utils/cn, class-variance-authority, radix-ui, react

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion background-color .15s,border-color .15s,box-shadow .15s, opacity .15s, none

Tokens --ddga-color-error, --ddga-color-focus-ring, --ddga-color-primary, --ddga-color-primary-active, --ddga-color-primary-foreground, --ddga-color-primary-hover, --ddga-font-size-base, --ddga-gray-100, --ddga-gray-200, --ddga-gray-300, --ddga-gray-400, --ddga-gray-500, --ddga-gray-600, --ddga-gray-700, --ddga-gray-950, --ddga-radius-full, --ddga-radius-xs, --ddga-space-2, --ddga-text-error, --ddga-text-primary, --ddga-text-tertiary

[PHP and Blade examples](examples.md#checkbox) · [View](../resources/views/components/checkbox.blade.php) · [Class](../src/Components/DgaCheckbox.php)

Declared Blade inputs id, name, label, helperText, error, errorMessage, disabled, required, readOnly, value, defaultChecked, checked, indeterminate, size, variant

### Checkbox

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| size | "sm" &#124; "md" &#124; "xs" | 'md' |  | Blade prop |
| variant | "primary" &#124; "neutral" | 'primary' |  | Blade prop |
| label | react.ReactNode |  | Visible label, sits beside the box, associated via `htmlFor`/`id`. | Blade prop |
| helperText | react.ReactNode |  | Hint shown below the row. Hidden while an error message is showing. | Blade prop |
| errorMessage | react.ReactNode |  | Message shown below the row when `error` is true. | Blade prop |
| error | boolean |  | Marks the field invalid: sets `aria-invalid` and error styling. | Blade prop |
| readOnly | boolean |  | Locks the value: shows state but can't be toggled; stays focusable, sets `aria-readonly`. | Blade prop |
| checked | CheckedState |  |  | Blade prop |
| defaultChecked | CheckedState |  |  | Blade prop |
| required | boolean |  |  | Blade prop |
| onCheckedChange | (checked: CheckedState) => void |  |  | DOM event `dga-change` |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |


<a id="chip"></a>

## Chip · شريحة

Form inputs · DgaChip · DgaComponent (Custom)

Selectable React chip for filter bars, multi-select lists, and removable tokens, with variants, icons, and a rounded style. Exposes aria-pressed.

شريحة قابلة للاختيار في React لأشرطة التصفية، قوائم الاختيار المتعدد، والرموز القابلة للإزالة. تدعم الأنماط، الأيقونات، والشكل الدائري، وتعرض aria-pressed.

Chip is a toggle button with `aria-pressed`, so its selected state is announced. Space and Enter toggle it, and disabled chips use `aria-disabled` so they stay in the reading order.

The selected state changes fill and border, not only color. A removable chip's close button has its own accessible name.

Dependencies ../../utils/cn, class-variance-authority, radix-ui, react

Media (forced-colors:active)

Motion background-color .15s,color .15s

Tokens --ddga-alpha-white-20, --ddga-alpha-white-40, --ddga-alpha-white-60, --ddga-alpha-white-70, --ddga-alpha-white-80, --ddga-chip-bg, --ddga-chip-fg, --ddga-color-focus-ring, --ddga-font-size-2xs, --ddga-font-size-base, --ddga-font-size-xs, --ddga-font-weight-medium, --ddga-font-weight-semibold, --ddga-gray-100, --ddga-gray-200, --ddga-gray-300, --ddga-gray-400, --ddga-gray-500, --ddga-gray-600, --ddga-gray-700, --ddga-gray-800, --ddga-gray-950, --ddga-radius-full, --ddga-radius-sm, --ddga-sa-200, --ddga-sa-400, --ddga-sa-50, --ddga-sa-600, --ddga-sa-700, --ddga-sa-800, --ddga-sa-900, --ddga-space-1, --ddga-space-3, --ddga-text-primary

[PHP and Blade examples](examples.md#chip) · [View](../resources/views/components/chip.blade.php) · [Class](../src/Components/DgaChip.php)

Declared Blade inputs variant, size, rounded, onColor, selected, defaultSelected, leadingIcon, trailingIcon, type, disabled, label

### Chip

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| variant | "primary" &#124; "neutral" | 'primary' |  | Blade prop |
| size | "sm" &#124; "md" &#124; "lg" | 'md' |  | Blade prop |
| rounded | boolean |  |  | Blade prop |
| onColor | boolean |  |  | Blade prop |
| selected | boolean |  | Controlled selected state - drives `aria-pressed` and the filled treatment. | Blade prop |
| defaultSelected | boolean | false | Uncontrolled initial selected state. | Blade prop |
| onSelectedChange | (selected: boolean) => void |  | Called with the next selected value when the chip toggles. | DOM event `dga-change` |
| leadingIcon | react.ReactNode |  | Leading icon (inherits the chip text colour; 14px, 18px at `lg`). | Blade prop |
| trailingIcon | react.ReactNode |  | Trailing icon. | Blade prop |
| asChild | boolean |  | Render as the child element (Radix `Slot`) - e.g. wrap a router link. | React composition or ref. Use a slot or template reference. |


<a id="code-snippet"></a>

## CodeSnippet · مقتطف كود

Data display · DgaCodeSnippet · DgaComponent (Custom)

React code block with language tabs, line numbers, a copy button, Show More collapsing, and an inline variant. Code stays left to right in Arabic pages.

كتلة كود في React تدعم تبويبات اللغات، أرقام الأسطر، زر النسخ، طي "عرض المزيد"، والنمط المضمن. يبقى الكود من اليسار إلى اليمين في الصفحات العربية.

The copy button has an accessible name and announces success through a live region. The Show More toggle exposes `aria-expanded`.

Code is rendered inside `<pre>` and `<code>` with a forced left-to-right direction, so it reads correctly inside Arabic content. Tabs are keyboard operable.

Dependencies ../../internal/icons, ../../utils/cn, ../Tabs/Tabs, react

Media (forced-colors:active)

Motion background-color .15s, transform .15s

Tokens --ddga-code-snippet-line-height, --ddga-code-snippet-max-lines, --ddga-color-border, --ddga-color-card, --ddga-color-muted, --ddga-font-mono, --ddga-font-size-sm, --ddga-gold-600, --ddga-gray-50, --ddga-gray-500, --ddga-radius-lg, --ddga-radius-sm, --ddga-space-1, --ddga-space-2, --ddga-space-3, --ddga-space-4, --ddga-space-6, --ddga-space-8, --ddga-text-brand, --ddga-text-placeholder, --ddga-text-primary, --ddga-text-tertiary

[PHP and Blade examples](examples.md#code-snippet) · [View](../resources/views/components/code-snippet.blade.php) · [Class](../src/Components/DgaCodeSnippet.php)

Declared Blade inputs code, renderCode, languages, inline, prefix, value, defaultValue, lineNumbers, maxLines, copyLabel, copiedLabel, showMoreLabel, showLessLabel, label

### CodeSnippet

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| languages * | CodeSnippetLanguage[] |  | One entry per language. A single entry hides the tab bar (SDGA single-tab). | Blade prop |
| value | string |  | Controlled active language. | Blade prop |
| defaultValue | string |  | Uncontrolled initial active language (defaults to the first). | Blade prop |
| onValueChange | (value: string) => void |  |  | DOM event `dga-change` |
| lineNumbers | boolean | true | Render the line-number gutter. | Blade prop |
| maxLines | number |  | Collapse to this many lines with a Show More toggle when exceeded. | Blade prop |
| renderCode | (ctx: { code: string; language: string; }) => ReactNode |  | Escape hatch: render highlighted code yourself; the active `code` still drives copy + line count. | Blade prop |
| onCopy | (text: string) => void |  |  | DOM event `dga-copy` |
| copyLabel | string | 'Copy code' | Accessible name for the copy button. | Blade prop |
| copiedLabel | string | 'Copied' | Live-region text announced after a successful copy. | Blade prop |
| showMoreLabel | string | 'Show More' | Label of the collapse toggle while collapsed. | Blade prop |
| showLessLabel | string | 'Show Less' | Label of the collapse toggle while expanded. | Blade prop |

### CodeSnippetInline

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| children * | string |  | The command text - copied verbatim. | Slot or schema |
| prefix | react.ReactNode |  | Leading label (e.g. `npm`) - rendered in gold. | Compound child. See its parent configuration or slot. |
| onCopy | (text: string) => void |  |  | Compound child. See its parent configuration or slot. |
| copyLabel | string | 'Copy code' | Accessible name for the copy button. | Compound child. See its parent configuration or slot. |
| copiedLabel | string | 'Copied' | Live-region text announced after a successful copy. | Compound child. See its parent configuration or slot. |


<a id="collapsible"></a>

## Collapsible · عنصر قابل للطي

Navigation · DgaCollapsible · DgaComponent (Custom)

React collapsible disclosure built on Radix for a single show-hide region, with your own trigger button, an open-by-default option, and a chevron pattern.

منطقة إظهار وإخفاء واحدة في React مبنية على Radix، تدعم زر مشغل تختاره بنفسك، خيار الفتح افتراضياً، وشكلاً بسهم.

The trigger exposes `aria-expanded` and `aria-controls`, so its state and target are announced. Space and Enter toggle it.

Use a real button as the trigger. If you add a chevron, keep it decorative and let the label carry the meaning.

Dependencies ../../utils/cn, radix-ui

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion .2s ease-out ddga-collapsible-down, .2s ease-out ddga-collapsible-up, none

Tokens --ddga-color-ring, --ddga-radius-sm, --ddga-text-primary, --ddga-text-secondary

[PHP and Blade examples](examples.md#collapsible) · [View](../resources/views/components/collapsible.blade.php) · [Class](../src/Components/DgaCollapsible.php)

Declared Blade inputs open, defaultOpen, disabled, trigger, label

### Collapsible

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| defaultOpen | boolean |  |  | Blade prop |
| open | boolean |  |  | Blade prop |
| disabled | boolean |  |  | Blade prop |
| onOpenChange | (open: boolean) => void |  |  | DOM event `dga-open-change` |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### CollapsibleContent

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| forceMount | true |  | Used to force mounting when more control is needed. Useful when controlling animation with React animation libraries. | Compound child. See its parent configuration or slot. |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### CollapsibleTrigger

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |


<a id="command"></a>

## Command · لوحة أوامر

Overlays · DgaCommand · DgaComponent (Custom)

React command palette built on cmdk with fuzzy search, groups, shortcuts, and a CommandDialog that wires Cmd+K and Ctrl+K. Works inline or as an overlay.

لوحة أوامر في React مبنية على cmdk، تدعم البحث التقريبي، المجموعات، الاختصارات، وCommandDialog الذي يربط Cmd+K وCtrl+K. تعمل مضمنة أو منبثقة.

The input is a `role="combobox"` tied to a `role="listbox"` of results, so arrow keys move through matches, Enter runs the highlighted item, and Escape closes. Give the input an `aria-label`.

The dialog variant traps focus and returns it on close. Shortcuts shown next to items are hints; every item also works by mouse and keyboard.

Dependencies ../../internal/icons, ../../providers/DgaContext, ../../utils/cn, class-variance-authority, cmdk, radix-ui, react

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion none declared

Tokens --ddga-color-border, --ddga-color-card, --ddga-color-card-foreground, --ddga-color-muted, --ddga-command-dialog-width, --ddga-font-size-sm, --ddga-font-size-xs, --ddga-font-weight-semibold, --ddga-radius-md, --ddga-radius-sm, --ddga-shadow-lg, --ddga-space-1, --ddga-space-2, --ddga-space-3, --ddga-space-5, --ddga-text-placeholder, --ddga-text-secondary, --ddga-text-tertiary, --ddga-z-modal, --ddga-z-overlay

[PHP and Blade examples](examples.md#command) · [View](../resources/views/components/command.blade.php) · [Class](../src/Components/DgaCommand.php)

Declared Blade inputs id, value, defaultValue, items, label, placeholder, emptyMessage, description, loop, shouldFilter, filter, filterComponentKey, dialog, shortcut, trigger, defaultOpen, open, disabled, disablePointerSelection, vimBindings

### Command

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| children | ReactNode |  |  | Slot or schema |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |
| label | string | 'Command palette' | Accessible label for this command menu. Not shown visibly. | Blade prop |
| shouldFilter | boolean |  | Optionally set to `false` to turn off the automatic filtering and sorting. If `false`, you must conditionally render valid items based on the search query yourself. | Blade prop |
| filter | CommandFilter |  | Custom filter function for whether each command menu item should matches the given search query. It should return a number between 0 and 1, with 1 being the best match and 0 being hidden entirely. By default, uses the `command-score` library. | [Command scorer](commands-and-sliders.md) · filter() |
| defaultValue | string &#124; (readonly string[] & string) |  | Optional default item value when it is initially rendered. | Blade prop |
| value | string |  | Optional controlled state of the selected command menu item. | Blade prop |
| onValueChange | (value: string) => void |  | Event handler called when the selected item of the menu changes. | DOM event `dga-value-change` |
| loop | boolean |  | Optionally set to `true` to turn on looping around when using the arrow keys. | Blade prop |
| disablePointerSelection | boolean |  | Optionally set to `true` to disable selection via pointer events. | Blade prop |
| vimBindings | boolean |  | Set to `false` to disable ctrl+n/j/p/k shortcuts. Defaults to `true`. | Blade prop |

### CommandDialog

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| open | boolean |  | Controlled open state. | Compound child. See its parent configuration or slot. |
| defaultOpen | boolean |  | Initial open state when uncontrolled. | Compound child. See its parent configuration or slot. |
| onOpenChange | (open: boolean) => void |  |  | Compound child. See its parent configuration or slot. |
| shortcut | string &#124; false | 'k' | Key for the built-in document shortcut (with Cmd on macOS / Ctrl elsewhere). Defaults to `'k'` (⌘K / Ctrl+K). Pass `false` to bind no listener and wire your own. The modifier is fixed; only the key is configurable. | Compound child. See its parent configuration or slot. |
| label | react.ReactNode | 'Command palette' | Accessible name → visually-hidden `DialogTitle`. Defaults to `"Command palette"`. | Compound child. See its parent configuration or slot. |
| description | react.ReactNode |  | Optional visually-hidden `DialogDescription`. | Compound child. See its parent configuration or slot. |
| className | string |  |  | Compound child. See its parent configuration or slot. |
| children * | react.ReactNode |  | `CommandInput` + `CommandList` + groups / items. | Slot or schema |
| shouldFilter | boolean |  | Optionally set to `false` to turn off the automatic filtering and sorting. If `false`, you must conditionally render valid items based on the search query yourself. | Compound child. See its parent configuration or slot. |
| filter | CommandFilter |  | Custom filter function for whether each command menu item should matches the given search query. It should return a number between 0 and 1, with 1 being the best match and 0 being hidden entirely. By default, uses the `command-score` library. | [Command scorer](commands-and-sliders.md) · filter() |
| loop | boolean |  | Optionally set to `true` to turn on looping around when using the arrow keys. | Compound child. See its parent configuration or slot. |

### CommandEmpty

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| children | ReactNode |  |  | Slot or schema |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### CommandGroup

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| children | ReactNode |  |  | Slot or schema |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |
| heading | ReactNode |  | Optional heading to render for this group. | Compound child. See its parent configuration or slot. |
| value | string |  | If no heading is provided, you must provide a value that is unique for this group. | Compound child. See its parent configuration or slot. |
| forceMount | boolean |  | Whether this group is forcibly rendered regardless of filtering. | Compound child. See its parent configuration or slot. |

### CommandInput

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |
| value | string |  | Optional controlled state for the value of the search input. | Compound child. See its parent configuration or slot. |
| onValueChange | (search: string) => void |  | Event handler called when the search value changes. | Compound child. See its parent configuration or slot. |

### CommandItem

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| value * | string |  | Stable value for filtering + the `onSelect` payload. Required: cmdk would otherwise derive it from the rendered text, so a label / translation / icon change would silently change what `onSelect` receives. | Compound child. See its parent configuration or slot. |
| startIcon | react.ReactNode |  | Leading icon - mirrors Menubar / DropdownMenu item icons. | Compound child. See its parent configuration or slot. |
| shortcut | react.ReactNode | 'k' | Right-aligned keyboard hint, e.g. `"⌘P"` - mirrors Menubar / DropdownMenu. | Compound child. See its parent configuration or slot. |
| onSelect | (value: string) => void |  | Fires when the item is chosen (click / Enter). Receives the item's `value` (cmdk defaults it to the text content when `value` is omitted).  Action-oriented: items run a command and don't track selection. Inside `CommandDialog` the consumer closes the dialog here, e.g. `onSelect={() => { setOpen(false); run(); }}`. | Compound child. See its parent configuration or slot. |
| children | ReactNode |  |  | Slot or schema |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |
| disabled | boolean |  | Whether this item is currently disabled. | Compound child. See its parent configuration or slot. |
| keywords | string[] |  | Optional keywords to match against when filtering. | Compound child. See its parent configuration or slot. |
| forceMount | boolean |  | Whether this item is forcibly rendered regardless of filtering. | Compound child. See its parent configuration or slot. |

### CommandList

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| children | ReactNode |  |  | Slot or schema |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |
| label | string | 'Command palette' | Accessible label for this List of suggestions. Not shown visibly. | Compound child. See its parent configuration or slot. |

### CommandSeparator

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |
| alwaysRender | boolean |  | Whether this separator should always be rendered. Useful if you disable automatic filtering. | Compound child. See its parent configuration or slot. |


<a id="content-switcher"></a>

## ContentSwitcher · مبدل المحتوى

Actions & buttons · DgaContentSwitcher · ToggleButtons (Extension)

React segmented control that switches between mutually exclusive views, with sizes and an on-color variant for dark surfaces. Keyboard and RTL ready.

أداة تحكم مقسمة في React للتبديل بين عروض لا يظهر منها إلا واحد، وتدعم الأحجام ونمطاً للأسطح الداكنة. تعمل بلوحة المفاتيح وفي الاتجاه من اليمين إلى اليسار.

The group needs an `aria-label` or `aria-labelledby` so its purpose is announced. Tab reaches the group and the arrow keys move between segments, following the reading direction in RTL.

The selected segment is exposed to assistive technology, and the selection is shown with a fill change rather than color alone.

Dependencies ../../utils/cn, class-variance-authority, radix-ui

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion background-color .15s,color .15s, none

Tokens --ddga-alpha-white-10, --ddga-alpha-white-20, --ddga-color-background, --ddga-color-foreground, --ddga-color-input, --ddga-color-primary, --ddga-color-primary-foreground, --ddga-color-secondary, --ddga-font-size-base, --ddga-font-size-lg, --ddga-font-size-xl, --ddga-font-weight-regular, --ddga-radius-md, --ddga-space-2, --ddga-space-3, --ddga-space-4, --ddga-text-primary

[PHP and Blade examples](examples.md#content-switcher) · [View](../resources/views/components/content-switcher.blade.php) · [Class](../src/Components/DgaContentSwitcher.php)

Declared Blade inputs items, options, name, value, defaultValue, orientation, size, disabled, label, onColor, loop, rovingFocus

### ContentSwitcher

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| size | "sm" &#124; "md" &#124; "lg" | 'md' |  | Blade prop |
| onColor | boolean | false |  | Blade prop |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |
| value | string |  | The controlled stateful value of the item that is pressed. | Blade prop |
| defaultValue | string |  | The value of the item that is pressed when initially rendered. Use `defaultValue` if you do not need to control the state of a toggle group. | Blade prop |
| onValueChange | (value: string) => void |  | The callback that fires when the value of the toggle group changes. | DOM event `dga-change` |
| disabled | boolean | false | Whether the group is disabled from user interaction. | Blade prop |
| rovingFocus | boolean | true | Whether the group should maintain roving focus of its buttons. | Blade prop |
| loop | boolean |  |  | Blade prop |
| orientation | Orientation |  |  | Blade prop |
| dir | Direction |  |  | HTML attribute. Check target element. |

### ContentSwitcherItem

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |
| value * | string |  | A string value for the toggle group item. All items within a toggle group should use a unique value. | Compound child. See its parent configuration or slot. |


<a id="date-picker"></a>

## DatePicker · منتقي التاريخ

Form inputs · DgaDatePicker · DatePicker (Extension)

Accessible React date picker with an in-calendar Hijri (Umm al-Qura) and Gregorian toggle, min and max bounds, and Arabic support. Value is always a Date.

منتقي تاريخ متاح الوصول في React يدعم التبديل داخل التقويم بين الهجري (أم القرى) والميلادي، الحدين الأدنى والأقصى، والعربية. القيمة دائماً Date.

The calendar follows the grid pattern from React Aria. Arrow keys move between days, Page Up and Page Down change the month, and Escape closes the popover. The field label, helper text, and error are wired like TextInput, and the calendar toggle has an accessible name.

Dates are announced in the active calendar system, so Hijri users hear Hijri dates.

Dependencies ../../internal/calendar, ../../internal/nested-layer, ../../utils/cn, @internationalized/date, class-variance-authority, react, react-aria-components

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion border-color .15s,box-shadow .15s,background-color .15s, clip-path .4s ease-out, none

Tokens --ddga-color-background, --ddga-color-border, --ddga-color-input, --ddga-color-muted, --ddga-color-primary, --ddga-color-primary-foreground, --ddga-error-700, --ddga-font-size-base, --ddga-font-size-sm, --ddga-font-weight-regular, --ddga-gray-100, --ddga-gray-25, --ddga-gray-300, --ddga-gray-400, --ddga-gray-500, --ddga-gray-700, --ddga-gray-950, --ddga-radius-sm, --ddga-shadow-md, --ddga-space-1, --ddga-space-2, --ddga-space-4, --ddga-text-error, --ddga-text-placeholder, --ddga-text-primary, --ddga-text-tertiary

[PHP and Blade examples](examples.md#date-picker) · [View](../resources/views/components/date-picker.blade.php) · [Class](../src/Components/DgaDatePicker.php)

Declared Blade inputs id, name, value, defaultValue, label, helperText, error, errorMessage, size, variant, disabled, required, readOnly, form, calendar, minValue, maxValue, defaultCalendar, showCalendarToggle, calendarLabels, showSecondaryCalendar

### DatePicker

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| size | "md" &#124; "lg" | 'lg' |  | Blade prop |
| variant | "default" &#124; "filled-lighter" &#124; "filled-darker" | 'default' |  | Blade prop |
| value | Date |  | Currently selected date (controlled). Local Y/M/D. | Blade prop |
| defaultValue | Date |  | Initial value when uncontrolled. | Blade prop |
| onChange | (value: Date &#124; null) => void |  | Fires whenever the user picks a day. `null` when cleared. | DOM event `dga-change` |
| minValue | Date |  | Earliest pickable date (inclusive). | Blade prop |
| maxValue | Date |  | Latest pickable date (inclusive). | Blade prop |
| label | react.ReactNode |  | Visible label above the trigger. | Blade prop |
| helperText | react.ReactNode |  | Hint shown below the trigger. Hidden while an error message is showing. | Blade prop |
| errorMessage | react.ReactNode |  | Message shown below the trigger when `error` is true. | Blade prop |
| error | boolean |  | Marks the field invalid - sets `aria-invalid` and error styling. | Blade prop |
| required | boolean |  | Marks the field required: adds the asterisk and `aria-required`, and blocks native form submission while empty. | Blade prop |
| name | string |  | Submits the value under this name in native forms (`FormData`), as a Gregorian `YYYY-MM-DD` string even while the calendar displays Hijri. Empty submits `""`; disabled doesn't submit. | Blade prop |
| form | string |  | Associates the hidden input with a `&lt;form>` by id, like the native `form` attribute. | Blade prop |
| disabled | boolean |  | Disables the trigger entirely. | Blade prop |
| readOnly | boolean |  | Read-only: value is shown but not editable (segments + calendar locked). | Blade prop |
| id | string |  | Caller-supplied id for the field. | Blade prop |
| className | string |  | Forwarded to the Group (the trigger row), matching Input/Select. | HTML attribute. Check target element. |
| aria-label | string |  |  | HTML attribute. Check target element. |
| aria-labelledby | string |  |  | HTML attribute. Check target element. |
| calendar | CalendarSystem |  | Calendar system (controlled). Omit to let the user toggle freely with the in-popover switch. | Blade prop |
| defaultCalendar | CalendarSystem | 'gregorian' | Initial calendar system when uncontrolled. Defaults to `'gregorian'`. | Blade prop |
| onCalendarChange | (calendar: CalendarSystem) => void |  | Fires whenever the calendar system toggles. | DOM event `dga-calendar-change` |
| showCalendarToggle | boolean | true | Show the Gregorian↔Hijri toggle inside the popover. Defaults to `true`, but is forced off when `calendar` is controlled - a toggle that ignores its click is a worse footgun than no toggle. | Blade prop |
| calendarLabels | CalendarLabels |  | Override the toggle labels. Defaults are locale-aware (English / Arabic). | Blade prop |
| showSecondaryCalendar | boolean | false | When `true`, each day cell also shows the *other* calendar's day number as small secondary text (e.g., Hijri active → Gregorian day shown small underneath). Helps users cross-reference dates between calendar systems without round-tripping the toggle. Defaults to `false`. | Blade prop |


<a id="date-range-picker"></a>

## DateRangePicker · منتقي نطاق التاريخ

Form inputs · DgaDateRangePicker · DgaControl (Custom)

Accessible React date range picker for start and end dates on one calendar, with presets, Hijri and Gregorian views, and bounds. Shares the DatePicker core.

منتقي نطاق تاريخ متاح الوصول في React لتاريخي البداية والنهاية على تقويم واحد. يدعم الإعدادات الجاهزة، العرضين الهجري والميلادي، والحدود، ويشارك DatePicker نواته.

The range calendar uses the same keyboard model as DatePicker. Arrow keys move, Page Up and Page Down change months, and Enter selects the start and then the end. The selected span is announced.

The field label, helper text, and error follow the TextInput wiring. Presets are ordinary buttons, so they are reachable by keyboard.

Dependencies ../../internal/calendar, ../../internal/nested-layer, ../../utils/cn, @internationalized/date, class-variance-authority, react, react-aria-components

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion border-color .15s,box-shadow .15s,background-color .15s, clip-path .4s ease-out, none

Tokens --ddga-color-background, --ddga-color-border, --ddga-color-foreground, --ddga-color-input, --ddga-color-muted, --ddga-color-primary, --ddga-color-primary-foreground, --ddga-error-700, --ddga-font-size-base, --ddga-font-size-sm, --ddga-font-weight-regular, --ddga-gray-100, --ddga-gray-25, --ddga-gray-300, --ddga-gray-400, --ddga-gray-500, --ddga-gray-700, --ddga-gray-950, --ddga-radius-full, --ddga-radius-sm, --ddga-sa-100, --ddga-shadow-md, --ddga-space-1, --ddga-space-2, --ddga-space-4, --ddga-text-error, --ddga-text-placeholder, --ddga-text-primary, --ddga-text-tertiary

[PHP and Blade examples](examples.md#date-range-picker) · [View](../resources/views/components/date-range-picker.blade.php) · [Class](../src/Components/DgaDateRangePicker.php)

Declared Blade inputs id, name, value, defaultValue, label, helperText, error, errorMessage, size, variant, disabled, required, readOnly, form, calendar, minValue, maxValue, defaultCalendar, showCalendarToggle, calendarLabels, showSecondaryCalendar, startName, endName

### DateRangePicker

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| size | "md" &#124; "lg" | 'lg' |  | Blade prop |
| variant | "default" &#124; "filled-lighter" &#124; "filled-darker" | 'default' |  | Blade prop |
| value | DateRange |  | Currently selected range (controlled). `null` clears it. | Blade prop |
| defaultValue | DateRange |  | Initial range when uncontrolled. | Blade prop |
| onChange | (value: DateRange &#124; null) => void |  | Fires when a complete range is picked, or `null` when cleared. | DOM event `dga-change` |
| minValue | Date |  | Earliest pickable date (inclusive). | Blade prop |
| maxValue | Date |  | Latest pickable date (inclusive). | Blade prop |
| label | react.ReactNode |  | Visible label above the trigger. | Blade prop |
| helperText | react.ReactNode |  | Hint shown below the trigger. Hidden while an error message is showing. | Blade prop |
| errorMessage | react.ReactNode |  | Message shown below the trigger when `error` is true. | Blade prop |
| error | boolean |  | Marks the field invalid - sets `aria-invalid` and error styling. | Blade prop |
| required | boolean |  | Marks the field required: adds the asterisk and `aria-required`, and blocks native form submission while either end is empty. | Blade prop |
| startName | string |  | Submits the start date under this name in native forms (`FormData`), as a Gregorian `YYYY-MM-DD` string even while the calendar displays Hijri. Empty submits `""`. | Blade prop |
| endName | string |  | Submits the end date under this name. Same format as `startName`. | Blade prop |
| form | string |  | Associates both hidden inputs with a `&lt;form>` by id, like the native `form` attribute. | Blade prop |
| disabled | boolean |  | Disables the trigger entirely. | Blade prop |
| readOnly | boolean |  | Read-only: value is shown but not editable (segments + calendar locked). | Blade prop |
| id | string |  | Caller-supplied id for the field. | Blade prop |
| className | string |  | Forwarded to the Group (the trigger row), matching Input/Select. | HTML attribute. Check target element. |
| aria-label | string |  |  | HTML attribute. Check target element. |
| aria-labelledby | string |  |  | HTML attribute. Check target element. |
| calendar | CalendarSystem |  | Calendar system (controlled). Omit to let the user toggle freely. | Blade prop |
| defaultCalendar | CalendarSystem | 'gregorian' | Initial calendar system when uncontrolled. Defaults to `'gregorian'`. | Blade prop |
| onCalendarChange | (calendar: CalendarSystem) => void |  | Fires whenever the calendar system toggles. | DOM event `dga-calendar-change` |
| showCalendarToggle | boolean | true | Show the Gregorian↔Hijri toggle inside the popover. Defaults to `true`, but is forced off when `calendar` is controlled. | Blade prop |
| calendarLabels | CalendarLabels |  | Override the toggle labels. Defaults are locale-aware (English / Arabic). | Blade prop |
| showSecondaryCalendar | boolean | false | When `true`, each day cell also shows the *other* calendar's day number as small secondary text. Helps cross-reference Hijri↔Gregorian. Default `false`. | Blade prop |


<a id="description-list"></a>

## DescriptionList · قائمة وصف

Data display · DgaDescriptionList · DgaComponent (Custom)

React key-value list rendering real dl, dt, and dd markup for review and summary screens, horizontal or vertical, with rich values and Arabic support.

قائمة مفتاح وقيمة في React تعرض عناصر dl، dt، وdd الحقيقية لشاشات المراجعة والملخص. تأتي أفقية أو عمودية، وتدعم القيم الغنية والعربية.

The list renders native `<dl>`, `<dt>`, and `<dd>` elements, so screen readers announce each term with its description.

Keep terms short and unique, and put rich content such as StatusTag inside the details rather than the term.

Dependencies ../../utils/cn, class-variance-authority

Media (max-width:480px), (forced-colors:active)

Motion none declared

Tokens --ddga-color-border, --ddga-dl-term-width, --ddga-font-size-base, --ddga-font-weight-medium, --ddga-space-1, --ddga-space-2, --ddga-space-4, --ddga-text-primary, --ddga-text-secondary

[PHP and Blade examples](examples.md#description-list) · [View](../resources/views/components/description-list.blade.php) · [Class](../src/Components/DgaDescriptionList.php)

Declared Blade inputs items, orientation, divided

### DescriptionDetails

Element attributes and children.

### DescriptionItem

Element attributes and children.

### DescriptionList

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| orientation | "vertical" &#124; "horizontal" | 'horizontal' |  | Blade prop |
| divided | boolean |  |  | Blade prop |

### DescriptionTerm

Element attributes and children.


<a id="dga-provider"></a>

## DgaProvider · المزود

Provider & utilities · DgaProvider · DgaComponent (Custom)

DgaProvider is the root of every @dev-dga app: it sets direction, dark mode, and the brand theme, and hosts the portal so overlays inherit them. Wrap once.

يمثل DgaProvider جذر كل تطبيق @dev-dga: يضبط الاتجاه، الوضع الداكن، وسمة العلامة، ويستضيف البوابة لترث الطبقات المنبثقة هذه الإعدادات. غلف به تطبيقك مرة واحدة.

The provider sets the `dir` attribute so the browser's bidirectional algorithm and assistive technology follow the reading direction. Set `lang` on the document yourself so screen readers switch voices for Arabic.

Overlays render inside the provider's portal, so they inherit direction, theme, and contrast settings rather than falling back to the document defaults.

Dependencies ./DgaContext, ./theme-contrast, @dev-dga/tokens, radix-ui, react

Media inherited

Motion none declared

Tokens inherited

[PHP and Blade examples](examples.md#dga-provider) · [View](../resources/views/components/dga-provider.blade.php) · [Class](../src/Components/DgaProvider.php)

Declared Blade inputs dir, locale, mode, theme, as

### DgaProvider

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| dir | "ltr" &#124; "rtl" | 'ltr' |  | Blade prop |
| locale | string |  |  | Blade prop |
| mode | "dark" &#124; "light" | 'light' |  | Blade prop |
| theme | DgaTheme |  | Brand theme. `theme.primary` accepts a palette name (`'lavender'`), any CSS color string (`'#7C3AED'`, brand step 600; the other steps derive via `color-mix()`), or an explicit `{ base, hover, active, foreground? }` triplet. In development, a color whose primary buttons fall below 4.5:1 warns once. The override-object pattern (`style={{ '--ddga-color-primary': '...' }}`) still works , `style` wins over `theme`. | Blade prop |
| as | DgaRootElement |  |  | Blade prop |
| className | string |  |  | HTML attribute. Check target element. |
| style | react.CSSProperties |  |  | HTML attribute. Check target element. |
| children * | react.ReactNode |  |  | Slot or schema |


<a id="digital-stamp"></a>

## DigitalStamp · ختم رقمي

Data display · DgaDigitalStamp · DgaComponent (Custom)

React DigitalStamp for Saudi government websites: the flag and statement bar, .gov.sa explainer panel, and DGA registration number, in Arabic and English.

مكون DigitalStamp للمواقع الحكومية السعودية في React: شريط العلم والعبارة، ولوحة شرح نطاق .gov.sa، ورقم تسجيل الهيئة، بالعربية والإنجليزية.

The explainer toggle is a button with `aria-expanded` and `aria-controls`, so the panel state is announced. The flag and marks are decorative and the statement is text.

The default copy is the English SDGA text. Pass the Arabic statement and panel copy through props, as the Arabic example shows; the bar itself follows the page direction.

Dependencies ../../internal/icons, ../../utils/cn, class-variance-authority, react

Media (forced-colors:active)

Motion transform .15s

Tokens --ddga-color-background, --ddga-color-muted, --ddga-font-size-base, --ddga-font-size-lg, --ddga-font-size-sm, --ddga-font-weight-medium, --ddga-font-weight-regular, --ddga-font-weight-semibold, --ddga-gray-300, --ddga-gray-700, --ddga-radius-full, --ddga-radius-md, --ddga-radius-sm, --ddga-sa-700, --ddga-shadow-xs, --ddga-space-1, --ddga-space-1-5, --ddga-space-10, --ddga-space-2, --ddga-space-3, --ddga-space-4, --ddga-space-6, --ddga-space-8, --ddga-success-700, --ddga-text-brand, --ddga-text-primary

[PHP and Blade examples](examples.md#digital-stamp) · [View](../resources/views/components/digital-stamp.blade.php) · [Class](../src/Components/DgaDigitalStamp.php)

Declared Blade inputs extension, statement, triggerLabel, domainTitle, domainDescription, securityTitle, securityDescription, registrationLabel, registrationNumber, registrationHref, logo, open, defaultOpen

### DigitalStamp

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| extension | DigitalStampExtension | 'gov.sa' | Domain extension - selects the default verification copy + highlighted domain. | Blade prop |
| statement | react.ReactNode | 'A government website registered with the Digital Government Authority.' | Bar statement, shown beside the flag. | Blade prop |
| triggerLabel | react.ReactNode | 'How you know?' | Disclosure trigger label. | Blade prop |
| domainTitle | react.ReactNode |  | Domain-verification column title. Defaults to the SDGA copy for `extension` (domain in `&lt;strong>`). | Blade prop |
| domainDescription | react.ReactNode |  | Domain-verification column body. | Blade prop |
| securityTitle | react.ReactNode |  | Security/HTTPS column title. Defaults to the SDGA copy (`HTTPS` in `&lt;strong>`). | Blade prop |
| securityDescription | react.ReactNode |  | Security/HTTPS column body. | Blade prop |
| registrationLabel | react.ReactNode | 'Registered on Digital Government Authority:' | Registration-panel lead label. | Blade prop |
| registrationNumber | react.ReactNode |  | DGA registration number shown (and linked) in the panel. The panel is omitted when this is empty. | Blade prop |
| registrationHref | string |  | href for the registration-number link. Falls back to plain text when omitted. | Blade prop |
| logo | react.ReactNode |  | Official DGA logo node rendered in the registration panel (consumer-supplied asset; it's trademarked). | Blade prop |
| open | boolean |  | Controlled open state of the disclosure panel. | Blade prop |
| defaultOpen | boolean | false | Uncontrolled initial open state. | Blade prop |
| onOpenChange | (open: boolean) => void |  | Called with the next open state when the user toggles the panel. | DOM event `dga-open-change` |


<a id="divider"></a>

## Divider · فاصل

Data display · DgaDivider · DgaComponent (Custom)

React divider for horizontal or vertical separation, with optional inline label, tones, and a decorative mode. Uses the separator role.

فاصل في React للفصل الأفقي أو العمودي، مع تسمية مضمنة اختيارية، درجات، ووضع زخرفي. يستخدم الدور separator.

Divider renders `role="separator"` with `aria-orientation` so assistive technology knows its direction. Pass `decorative` for purely visual lines to render `role="none"` and keep them out of the accessibility tree.

A labelled divider reads its label as text.

Dependencies ../../utils/cn, class-variance-authority

Media (forced-colors:active)

Motion none declared

Tokens --ddga-alpha-white-30, --ddga-color-input, --ddga-color-primary, --ddga-divider-color, --ddga-font-size-sm, --ddga-space-3, --ddga-space-6, --ddga-text-secondary

[PHP and Blade examples](examples.md#divider) · [View](../resources/views/components/divider.blade.php) · [Class](../src/Components/DgaDivider.php)

Declared Blade inputs orientation, variant, tone, labelPosition, decorative, label

### Divider

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| orientation | "vertical" &#124; "horizontal" | 'horizontal' |  | Blade prop |
| variant | "solid" &#124; "dashed" | 'solid' |  | Blade prop |
| tone | "primary" &#124; "neutral" &#124; "white" &#124; "alpha-white" | 'neutral' | SDGA Color axis. `neutral` (gray-300, default) · `primary` (SA green) · `alpha-white` (30% white) · `white`. The white tones are fixed for use on colored / dark surfaces. Override per-instance via `--ddga-divider-color`. | Blade prop |
| children | react.ReactNode |  | Optional label rendered inside a horizontal divider. Ignored when `orientation="vertical"`. When set, the divider renders as a three-part flex (line - label - line) instead of a single bar. | Slot or schema |
| labelPosition | "center" &#124; "start" &#124; "end" | 'center' | Where to place the label along the divider. Defaults to `center`. Ignored when no label is provided. `start` and `end` are logical (LTR/RTL aware). | Blade prop |
| decorative | boolean | false | If `true`, the divider is treated as purely decorative and removed from the accessibility tree (`role="none"`). Defaults to `false`. | Blade prop |


<a id="drawer"></a>

## Drawer · لوح جانبي

Overlays · DgaDrawer · DgaModal (Custom)

React drawer that slides in from the inline start, inline end, or bottom for settings, detail panels, and filter forms. Same focus handling as Modal, RTL-aware sides.

لوح في React ينزلق من بداية السطر أو نهايته أو من الأسفل، للإعدادات، لوحات التفاصيل، ونماذج التصفية. يدير التركيز كما يديره Modal، وتراعي جوانبه الاتجاه من اليمين إلى اليسار.

Drawer is built on the same Dialog base as Modal: focus is trapped inside, Escape closes it, and focus returns to the trigger. Title and description parts give the panel its accessible name.

The close button has an accessible name, and the panel follows the page direction so it slides in from the expected edge.

Dependencies ../../internal/default-labels, ../../internal/icons, ../../internal/nested-layer, ../../providers/DgaContext, ../../utils/cn, class-variance-authority, radix-ui, react

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion none

Tokens --ddga-color-border, --ddga-color-card, --ddga-color-card-foreground, --ddga-color-foreground, --ddga-color-muted, --ddga-color-ring, --ddga-font-size-lg, --ddga-font-size-sm, --ddga-font-weight-semibold, --ddga-radius-md, --ddga-shadow-lg, --ddga-space-1, --ddga-space-2, --ddga-space-3, --ddga-space-4, --ddga-text-secondary, --ddga-z-modal, --ddga-z-overlay

[PHP and Blade examples](examples.md#drawer) · [View](../resources/views/components/drawer.blade.php) · [Class](../src/Components/DgaDrawer.php)

Declared Blade inputs id, trigger, title, description, footer, icon, showCloseButton, closeLabel, open, defaultOpen, dismissible, modal, size, side, disabled

### Drawer

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| children | ReactNode |  |  | Slot or schema |
| open | boolean |  |  | Blade prop |
| defaultOpen | boolean |  |  | Blade prop |
| onOpenChange | (open: boolean) => void |  |  | DOM event `dga-open-change` |
| modal | boolean |  |  | [Modal behavior](overlays.md) · modal() |

### DrawerBody

Element attributes and children.

### DrawerClose

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### DrawerContent

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| side | "start" &#124; "end" &#124; "top" &#124; "bottom" | 'end' |  | Compound child. See its parent configuration or slot. |
| size | "sm" &#124; "md" &#124; "lg" &#124; "full" | 'md' |  | Compound child. See its parent configuration or slot. |
| showCloseButton | boolean | true | Show the corner X close button. Defaults to `true`. | Compound child. See its parent configuration or slot. |
| closeLabel | string |  | Localized aria-label for the close button. Defaults to `"Close"`, or `"إغلاق"` when the DgaProvider locale is Arabic. | Compound child. See its parent configuration or slot. |
| forceMount | true |  | Used to force mounting when more control is needed. Useful when controlling animation with React animation libraries. | Compound child. See its parent configuration or slot. |
| onOpenAutoFocus | (event: Event) => void |  | Event handler called when auto-focusing on open. Can be prevented. | Compound child. See its parent configuration or slot. |
| onCloseAutoFocus | (event: Event) => void |  | Event handler called when auto-focusing on close. Can be prevented. | Compound child. See its parent configuration or slot. |
| deferPointerDownOutside | boolean |  | When `true`, a `'pointerdown'` event outside of the layered element will wait for the interaction's click event before dispatching, allowing third-party code to stop propagation of later events and cancel dismissal. | Compound child. See its parent configuration or slot. |
| onEscapeKeyDown | (event: KeyboardEvent) => void |  | Event handler called when the escape key is down. Can be prevented. | Compound child. See its parent configuration or slot. |
| onPointerDownOutside | (event: PointerDownOutsideEvent) => void |  | Event handler called when the a `pointerdown` event happens outside of the `DismissableLayer`. Can be prevented. | Compound child. See its parent configuration or slot. |
| onFocusOutside | (event: FocusOutsideEvent) => void |  | Event handler called when the focus moves outside of the `DismissableLayer`. Can be prevented. | Compound child. See its parent configuration or slot. |
| onInteractOutside | (event: PointerDownOutsideEvent &#124; FocusOutsideEvent) => void |  | Event handler called when an interaction happens outside the `DismissableLayer`. Specifically, when a `pointerdown` event happens outside or focus moves outside of it. Can be prevented. | Compound child. See its parent configuration or slot. |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### DrawerDescription

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### DrawerFooter

Element attributes and children.

### DrawerHeader

Element attributes and children.

### DrawerTitle

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### DrawerTrigger

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |


<a id="dropdown"></a>

## Dropdown · قائمة منسدلة

Form inputs · DgaDropdown · Select (Extension)

React dropdown field with single and multiple selection, in-panel search, grouped options, and full field wiring. Built on cmdk for fast filtering in Arabic and English.

حقل قائمة منسدلة في React باختيار مفرد ومتعدد، بحث داخل اللوحة، خيارات مجمعة، وربط كامل للحقل. مبني على cmdk للتصفية السريعة بالعربية والإنجليزية.

The trigger reports `aria-haspopup`, and the field label, helper text, and error use the same wiring as TextInput. Inside the panel, the search input and option list follow the combobox pattern from cmdk. Arrow keys move through options, Enter toggles the highlighted one, and Escape closes.

Selected values are announced, and in multiple mode each selection stays visible in the trigger.

Dependencies ../../field, ../../hooks/useFormReset, ../../internal/icons, ../../providers/DgaContext, ../../utils/cn, class-variance-authority, cmdk, radix-ui, react

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion border-color .15s,box-shadow .15s,background-color .15s, clip-path .4s ease-out, .12s cubic-bezier(.16,1,.3,1) ddga-dropdown-in, 80ms ease-in ddga-dropdown-out, none

Tokens --ddga-color-background, --ddga-color-border, --ddga-color-input, --ddga-color-muted, --ddga-error-700, --ddga-font-size-base, --ddga-font-size-sm, --ddga-font-weight-regular, --ddga-font-weight-semibold, --ddga-gray-100, --ddga-gray-200, --ddga-gray-25, --ddga-gray-300, --ddga-gray-400, --ddga-gray-500, --ddga-gray-700, --ddga-gray-950, --ddga-radius-md, --ddga-radius-sm, --ddga-radius-xs, --ddga-shadow-2xl, --ddga-shadow-md, --ddga-space-1, --ddga-space-2, --ddga-space-3, --ddga-space-4, --ddga-text-error, --ddga-text-placeholder, --ddga-text-primary, --ddga-text-secondary, --ddga-text-tertiary, --ddga-z-popover

[PHP and Blade examples](examples.md#dropdown) · [View](../resources/views/components/dropdown.blade.php) · [Class](../src/Components/DgaDropdown.php)

Declared Blade inputs id, name, label, helperText, helperIcon, leadingIcon, error, errorMessage, required, disabled, readOnly, size, variant, options, multiple, value, defaultValue, open, defaultOpen, emptyOption, placeholder, searchable, emptyMessage, searchPlaceholder, form, autoComplete, getLabel

### Dropdown

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| size | "md" &#124; "lg" | 'lg' |  | Blade prop |
| variant | "default" &#124; "filled-lighter" &#124; "filled-darker" | 'default' |  | Blade prop |
| open | boolean |  |  | Blade prop |
| defaultOpen | boolean |  |  | Blade prop |
| onOpenChange | (open: boolean) => void |  |  | DOM event `dga-open-change` |
| label | react.ReactNode |  | Visible label above the trigger. | Blade prop |
| helperText | react.ReactNode |  | Hint shown below the trigger when there's no error. | Blade prop |
| helperIcon | react.ReactNode |  | 16px icon before `helperText` (SDGA "Swap Icon"). Defaults to the SDGA info-circle. | Blade prop |
| leadingIcon | react.ReactNode |  | 20px decorative icon before the value (SDGA "Leading icon"). | Blade prop |
| errorMessage | react.ReactNode |  | Message shown below the trigger when `error` is true. | Blade prop |
| error | boolean |  | Marks the field invalid - sets `aria-invalid` and the error border. | Blade prop |
| required | boolean |  | Adds the required asterisk and `aria-required`; with `name`, blocks native submit while empty. | Blade prop |
| name | string |  | Submits the selection under this name in native forms (`FormData`). Single submits the value, or `""` when empty. `multiple` submits one entry per value under this exact name (read with `getAll(name)`; pass `name="cities[]"` for PHP and Laravel), and nothing when empty. | Blade prop |
| form | string |  | Associates the hidden inputs with a `&lt;form>` by id, like the native `form` attribute. | Blade prop |
| disabled | boolean |  | Disables the trigger entirely. | Blade prop |
| readOnly | boolean |  | Shows the value but blocks opening (SDGA Read-only). | Blade prop |
| placeholder | react.ReactNode |  | Placeholder shown when nothing is selected. | Blade prop |
| searchable | boolean | false | Render the in-panel filter input (combobox behavior). Off by default - the plain SDGA dropdown. A hidden focusable input is kept either way for cmdk's keyboard model. | Blade prop |
| searchPlaceholder | string | 'Search…' | Placeholder for the filter input when `searchable`. | Blade prop |
| emptyMessage | react.ReactNode | 'No results.' | Shown when a filter matches nothing. | Blade prop |
| getLabel | (value: string) => ReactNode |  | Override the trigger label resolver (e.g. async-loaded options). | Blade prop |
| id | string |  |  | Blade prop |
| className | string |  |  | HTML attribute. Check target element. |
| aria-label | string |  |  | HTML attribute. Check target element. |
| aria-labelledby | string |  |  | HTML attribute. Check target element. |
| children * | react.ReactNode |  | `&lt;DropdownItem>` (+ optional `DropdownGroup` / `DropdownSeparator`). | Slot or schema |
| multiple | false | false |  | Blade prop |
| value | string |  |  | Blade prop |
| defaultValue | string |  |  | Blade prop |
| onValueChange | (value: string) => void |  |  | DOM event `dga-change` |

### DropdownGroup

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| heading | react.ReactNode |  | Optional heading to render for this group. | Compound child. See its parent configuration or slot. |
| children | ReactNode |  |  | Slot or schema |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |
| value | string |  | If no heading is provided, you must provide a value that is unique for this group. | Compound child. See its parent configuration or slot. |
| forceMount | boolean |  | Whether this group is forcibly rendered regardless of filtering. | Compound child. See its parent configuration or slot. |

### DropdownItem

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| value * | string |  | Stable value for filtering + selection. | Compound child. See its parent configuration or slot. |
| keywords | string[] |  | Extra search terms cmdk matches against the filter input. | Compound child. See its parent configuration or slot. |
| disabled | boolean |  | Whether this item is currently disabled. | Compound child. See its parent configuration or slot. |
| onSelect | (value: string) => void |  | Fires alongside the root's `onValueChange`. | Compound child. See its parent configuration or slot. |
| children | ReactNode |  |  | Slot or schema |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |
| forceMount | boolean |  | Whether this item is forcibly rendered regardless of filtering. | Compound child. See its parent configuration or slot. |

### DropdownSeparator

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |
| alwaysRender | boolean |  | Whether this separator should always be rendered. Useful if you disable automatic filtering. | Compound child. See its parent configuration or slot. |


<a id="dropdown-menu"></a>

## DropdownMenu · قائمة إجراءات

Overlays · DgaDropdownMenu · DgaComponent (Custom)

React dropdown action menu built on Radix with items, checkbox and radio items, labels, separators, sub-menus, and trailing slots. Full keyboard and RTL support.

قائمة إجراءات منسدلة في React مبنية على Radix، مع عناصر، مربعات اختيار، أزرار اختيار، تسميات، فواصل، قوائم فرعية، وفتحات نهائية. تدعم لوحة المفاتيح والاتجاه من اليمين إلى اليسار بالكامل.

Radix provides the menu pattern: the trigger opens a `role="menu"` list, arrow keys move between items, typing jumps to a match, Enter activates, and Escape closes and returns focus. Checkbox and radio items expose `aria-checked`.

Sub-menus open with the arrow key that points into the reading direction, so they work in RTL.

Dependencies ../../internal/icons, ../../providers/DgaContext, ../../utils/cn, class-variance-authority, radix-ui, react

Media (forced-colors:active), (prefers-reduced-motion:reduce)

Motion .12s cubic-bezier(.16,1,.3,1) ddga-dropdown-menu-in, 80ms ease-in ddga-dropdown-menu-out, none

Tokens --ddga-color-background, --ddga-color-border, --ddga-color-input, --ddga-color-muted, --ddga-error-200, --ddga-error-50, --ddga-font-size-base, --ddga-font-size-xs, --ddga-font-weight-bold, --ddga-font-weight-regular, --ddga-gray-100, --ddga-gray-200, --ddga-gray-400, --ddga-gray-800, --ddga-radius-md, --ddga-radius-sm, --ddga-sa-400, --ddga-sa-50, --ddga-shadow-2xl, --ddga-space-2, --ddga-space-3, --ddga-space-4, --ddga-text-brand, --ddga-text-error, --ddga-text-primary, --ddga-z-popover

[PHP and Blade examples](examples.md#dropdown-menu) · [View](../resources/views/components/dropdown-menu.blade.php) · [Class](../src/Components/DgaDropdownMenu.php)

Declared Blade inputs items, trigger, label, disabled, open, defaultOpen, modal, loop, align, side, sideOffset

### DropdownMenu

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| children | ReactNode |  |  | Slot or schema |
| dir | Direction |  |  | HTML attribute. Check target element. |
| open | boolean |  |  | Blade prop |
| defaultOpen | boolean |  |  | Blade prop |
| onOpenChange | (open: boolean) => void |  |  | DOM event `dga-open-change` |
| modal | boolean |  |  | [Modal behavior](overlays.md) · modal() |

### DropdownMenuCheckboxItem

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| onSelect | (event: Event) => void |  |  | Compound child. See its parent configuration or slot. |
| disabled | boolean |  |  | Compound child. See its parent configuration or slot. |
| textValue | string |  |  | Compound child. See its parent configuration or slot. |
| checked | CheckedState |  |  | Compound child. See its parent configuration or slot. |
| onCheckedChange | (checked: boolean) => void |  |  | Compound child. See its parent configuration or slot. |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### DropdownMenuContent

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| forceMount | true |  | Used to force mounting when more control is needed. Useful when controlling animation with React animation libraries. | Compound child. See its parent configuration or slot. |
| onCloseAutoFocus | (event: Event) => void |  | Event handler called when auto-focusing on close. Can be prevented. | Compound child. See its parent configuration or slot. |
| loop | boolean | false | Whether keyboard navigation should loop around | Compound child. See its parent configuration or slot. |
| onEscapeKeyDown | (event: KeyboardEvent) => void |  |  | Compound child. See its parent configuration or slot. |
| onPointerDownOutside | (event: PointerDownOutsideEvent) => void |  |  | Compound child. See its parent configuration or slot. |
| onFocusOutside | (event: FocusOutsideEvent) => void |  |  | Compound child. See its parent configuration or slot. |
| onInteractOutside | (event: PointerDownOutsideEvent &#124; FocusOutsideEvent) => void |  |  | Compound child. See its parent configuration or slot. |
| side | "top" &#124; "right" &#124; "bottom" &#124; "left" |  |  | Compound child. See its parent configuration or slot. |
| sideOffset | number | 6 |  | Compound child. See its parent configuration or slot. |
| align | "center" &#124; "start" &#124; "end" |  |  | Compound child. See its parent configuration or slot. |
| alignOffset | number |  |  | Compound child. See its parent configuration or slot. |
| arrowPadding | number |  |  | Compound child. See its parent configuration or slot. |
| avoidCollisions | boolean |  |  | Compound child. See its parent configuration or slot. |
| collisionBoundary | Element &#124; Element[] |  |  | Compound child. See its parent configuration or slot. |
| collisionPadding | number &#124; Partial&lt;Record&lt;"top" &#124; "right" &#124; "bottom" &#124; "left", number>> |  |  | Compound child. See its parent configuration or slot. |
| collisionStrategy | CollisionStrategy |  |  | Compound child. See its parent configuration or slot. |
| sticky | Sticky |  |  | Compound child. See its parent configuration or slot. |
| hideWhenDetached | boolean |  |  | Compound child. See its parent configuration or slot. |
| updatePositionStrategy | UpdatePositionStrategy |  |  | Compound child. See its parent configuration or slot. |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### DropdownMenuGroup

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### DropdownMenuItem

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| destructive | boolean |  | Style as a destructive action (red text, red hover). House extension - not in SDGA Menu. | Compound child. See its parent configuration or slot. |
| startIcon | react.ReactNode |  | Icon rendered before the label, sized to SDGA's 24px. | Compound child. See its parent configuration or slot. |
| trailing | react.ReactNode |  | Trailing element (SDGA "trail"): a counter, icon, `&lt;Tag>`, `&lt;Switch>`, or `&lt;Button>`. Interactive trailing content must `stopPropagation()` on its own click (or set `onSelect={(e) => e.preventDefault()}` on this item) - otherwise the click bubbles to the row and closes the menu. | Compound child. See its parent configuration or slot. |
| asChild | boolean |  | Render the single child (a router `&lt;Link>`) as the item; `startIcon` and `trailing` land inside it. | React composition or ref. Use a slot or template reference. |
| onSelect | (event: Event) => void |  |  | Compound child. See its parent configuration or slot. |
| disabled | boolean |  |  | Compound child. See its parent configuration or slot. |
| textValue | string |  |  | Compound child. See its parent configuration or slot. |

### DropdownMenuLabel

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### DropdownMenuRadioGroup

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| value | string |  |  | Compound child. See its parent configuration or slot. |
| onValueChange | (value: string) => void |  |  | Compound child. See its parent configuration or slot. |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### DropdownMenuRadioItem

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| onSelect | (event: Event) => void |  |  | Compound child. See its parent configuration or slot. |
| disabled | boolean |  |  | Compound child. See its parent configuration or slot. |
| textValue | string |  |  | Compound child. See its parent configuration or slot. |
| value * | string |  |  | Compound child. See its parent configuration or slot. |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### DropdownMenuSeparator

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### DropdownMenuSub

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| children | ReactNode |  |  | Slot or schema |
| open | boolean |  |  | Compound child. See its parent configuration or slot. |
| defaultOpen | boolean |  |  | Compound child. See its parent configuration or slot. |
| onOpenChange | (open: boolean) => void |  |  | Compound child. See its parent configuration or slot. |

### DropdownMenuSubContent

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| loop | boolean | false | Whether keyboard navigation should loop around | Compound child. See its parent configuration or slot. |
| onEscapeKeyDown | (event: KeyboardEvent) => void |  |  | Compound child. See its parent configuration or slot. |
| onPointerDownOutside | (event: PointerDownOutsideEvent) => void |  |  | Compound child. See its parent configuration or slot. |
| onFocusOutside | (event: FocusOutsideEvent) => void |  |  | Compound child. See its parent configuration or slot. |
| onInteractOutside | (event: PointerDownOutsideEvent &#124; FocusOutsideEvent) => void |  |  | Compound child. See its parent configuration or slot. |
| forceMount | true |  | Used to force mounting when more control is needed. Useful when controlling animation with React animation libraries. | Compound child. See its parent configuration or slot. |
| align | AlignSubContent |  | Controls the direction the subcontent appears from its anchor menu item Default: start | Compound child. See its parent configuration or slot. |
| sideOffset | number | 6 |  | Compound child. See its parent configuration or slot. |
| alignOffset | number |  |  | Compound child. See its parent configuration or slot. |
| arrowPadding | number |  |  | Compound child. See its parent configuration or slot. |
| avoidCollisions | boolean |  |  | Compound child. See its parent configuration or slot. |
| collisionBoundary | Element &#124; Element[] |  |  | Compound child. See its parent configuration or slot. |
| collisionPadding | number &#124; Partial&lt;Record&lt;"top" &#124; "right" &#124; "bottom" &#124; "left", number>> |  |  | Compound child. See its parent configuration or slot. |
| collisionStrategy | CollisionStrategy |  |  | Compound child. See its parent configuration or slot. |
| sticky | Sticky |  |  | Compound child. See its parent configuration or slot. |
| hideWhenDetached | boolean |  |  | Compound child. See its parent configuration or slot. |
| updatePositionStrategy | UpdatePositionStrategy |  |  | Compound child. See its parent configuration or slot. |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### DropdownMenuSubTrigger

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| startIcon | react.ReactNode |  |  | Compound child. See its parent configuration or slot. |
| disabled | boolean |  |  | Compound child. See its parent configuration or slot. |
| textValue | string |  |  | Compound child. See its parent configuration or slot. |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### DropdownMenuTrigger

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |


<a id="empty-state"></a>

## EmptyState · حالة فارغة

Feedback · DgaEmptyState · EmptyState (Extension)

React empty state for no data, no results, and error screens, with media, title, description, and actions, or composable parts. RTL ready.

مكون حالة فارغة في React لشاشات بلا بيانات أو بلا نتائج ولشاشات الخطأ، مع وسائط، عنوان، وصف، وإجراءات، أو أجزاء قابلة للتركيب. جاهز للاتجاه العربي.

The title is a heading and the description is text, so the state is announced in order. Media is decorative and hidden from assistive technology.

Actions are real buttons or links, so keyboard users can recover without leaving the page.

Dependencies ../../internal/icons, ../../utils/cn, class-variance-authority, radix-ui, react

Media (forced-colors:active)

Motion none declared

Tokens --ddga-empty-state-icon-size, --ddga-empty-state-media-size, --ddga-empty-state-tint-bg, --ddga-empty-state-tint-fg, --ddga-error-200, --ddga-error-50, --ddga-error-600, --ddga-font-size-base, --ddga-font-size-lg, --ddga-font-size-sm, --ddga-font-size-xl, --ddga-font-weight-semibold, --ddga-gray-100, --ddga-gray-300, --ddga-gray-600, --ddga-radius-full, --ddga-space-12, --ddga-space-2, --ddga-space-3, --ddga-space-4, --ddga-space-5, --ddga-space-6, --ddga-space-8, --ddga-success-200, --ddga-success-50, --ddga-success-600, --ddga-text-primary, --ddga-text-secondary

[PHP and Blade examples](examples.md#empty-state) · [View](../resources/views/components/empty-state.blade.php) · [Class](../src/Components/DgaEmptyState.php)

Declared Blade inputs variant, size, icon, title, description, action, secondaryAction

### EmptyState

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| variant | "search" &#124; "default" &#124; "error" &#124; "success" | 'default' |  | Blade prop |
| size | "sm" &#124; "md" &#124; "lg" | 'md' |  | Blade prop |
| icon | react.ReactNode |  | Leading media (icon or illustration). Pass `false` to hide the media. Defaults to a variant-appropriate icon. Ignored when `children` is set. | Blade prop |
| title | react.ReactNode |  | Title. Ignored when `children` is set. | Blade prop |
| description | react.ReactNode |  | Supporting description below the title. Ignored when `children` is set. | Blade prop |
| action | react.ReactNode |  | Primary action, e.g. a `&lt;Button>`. Ignored when `children` is set. | Blade prop |
| secondaryAction | react.ReactNode |  | Secondary action beside the primary one. Ignored when `children` is set. | Blade prop |
| asChild | boolean |  | Render the consumer's own element as the root (Radix `Slot`) instead of a `&lt;div>`, so the empty-state surface can compose with a custom container. As with the other composable parts, supply a single child element. | React composition or ref. Use a slot or template reference. |

### EmptyStateActions

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### EmptyStateDescription

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### EmptyStateMedia

Element attributes and children.

### EmptyStateTitle

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  | Override the heading element (e.g. render an `&lt;h2>` on full-page states). | React composition or ref. Use a slot or template reference. |


<a id="field"></a>

## Field · مجموعة الحقل

Form inputs · DgaField · DgaComponent (Custom)

Associates labels, help and errors with a control.

يربط التسمية والتعليمات ورسالة الخطأ بالحقل.

Use meaningful landmarks, a visible accessible name and native keyboard semantics.

Dependencies ../internal/icons, ../utils/cn, ./FieldMessage, ./use-field-a11y, radix-ui, react

Media inherited

Motion none declared

Tokens --ddga-font-size-sm, --ddga-font-weight-regular, --ddga-space-1, --ddga-space-2, --ddga-text-error, --ddga-text-primary, --ddga-text-secondary

[PHP and Blade examples](examples.md#field) · [View](../resources/views/components/field.blade.php) · [Class](../src/Components/DgaField.php)

Declared Blade inputs id, name, label, helperText, helperIcon, error, errorMessage, required

### Field

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| id | string |  | Id for the control (`FieldControl`'s child); defaults to a generated one. | Blade prop |
| required | boolean |  | Sets `required` on the control and shows the `*` on `FieldLabel`. | Blade prop |
| error | boolean |  | Marks the control invalid without an error message. A non-empty `FieldError` already does. | Blade prop |

### FieldControl

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| children * | react.ReactElement&lt;unknown, string &#124; react.JSXElementConstructor&lt;any>> |  | One element (`&lt;input type="file">`, `&lt;select>`) that receives the id and ARIA wiring. | Slot or schema |

### FieldError

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| children | react.ReactNode |  | The message. Empty (`undefined`, `null`, `''`) renders nothing and leaves the control valid. | Slot or schema |

### FieldHelper

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| children | react.ReactNode |  |  | Slot or schema |
| icon | react.ReactNode |  | 16px leading icon; defaults to the SDGA info glyph. | Compound child. See its parent configuration or slot. |

### FieldLabel

Element attributes and children.

### FieldMessage

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| id | string |  | Target for a control's `aria-describedby`. Omit for a form-level message with no control. | Compound child. See its parent configuration or slot. |
| variant * | "error" &#124; "helper" |  | `error` announces politely; `helper` is static. | Compound child. See its parent configuration or slot. |
| icon | react.ReactNode |  | Optional 16px leading feedback icon (SDGA helper/error glyph). | Compound child. See its parent configuration or slot. |
| children | react.ReactNode |  | The message. Empty (`undefined`, `null`, `''`) renders nothing. | Slot or schema |


<a id="file-upload"></a>

## FileUpload · رفع الملفات

Form inputs · DgaFileUpload · FileUpload (Extension)

React file upload with drag and drop, accept and size validation, per-file status and progress, and a compact button variant. Controlled or uncontrolled, RTL ready.

مكون رفع ملفات في React بالسحب والإفلات، مع التحقق من النوع والحجم، حالة وتقدم لكل ملف، ونمط زر مضغوط. يعمل خاضعاً للتحكم أو دونه، وجاهز للاتجاه العربي.

The drop zone is also a button, so keyboard users can open the file picker with Enter or Space. Rejections are announced through a `role="alert"` list with the reason for each file.

Each file row exposes its status and a labelled remove button. The field label, helper text, and error are wired like TextInput.

Dependencies ../../field, ../../hooks/useFormReset, ../../internal/icons, ../../utils/cn, ../Button, ../Spinner, react

Media (forced-colors:active)

Motion background-color .15s,color .15s, color .15s

Tokens --ddga-color-error, --ddga-color-error-foreground, --ddga-color-input, --ddga-color-muted, --ddga-color-ring, --ddga-color-secondary-hover, --ddga-color-success, --ddga-color-success-foreground, --ddga-error-700, --ddga-font-size-base, --ddga-font-size-sm, --ddga-font-size-xs, --ddga-font-weight-medium, --ddga-font-weight-regular, --ddga-gray-200, --ddga-gray-400, --ddga-radius-full, --ddga-radius-sm, --ddga-space-2, --ddga-space-4, --ddga-space-6, --ddga-success-25, --ddga-success-700, --ddga-text-error, --ddga-text-primary, --ddga-text-secondary

[PHP and Blade examples](examples.md#file-upload) · [View](../resources/views/components/file-upload.blade.php) · [Class](../src/Components/DgaFileUpload.php)

Declared Blade inputs id, name, variant, files, accept, maxSize, maxFiles, multiple, disabled, required, label, title, description, buttonLabel, error, errorMessage, removeLabel

### FileUpload

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| variant | "button" &#124; "dropzone" | 'dropzone' |  | Blade prop |
| files | UploadFile[] |  | Controlled list of files to render. The consumer is the source of truth. With `name`, the native input mirrors this list, so the files submit through `FormData` (multipart) and `required` passes once the list is non-empty. `form.reset()` doesn't clear the list; clear `files` in your own reset handler. Omit it for an uncontrolled field: the component keeps the selected files, shows a remove button per file, and `form.reset()` clears them. | Blade prop |
| onFilesAdded | (accepted: File[]) => void |  | Called with the files that passed validation. When `files` is controlled, wrap each in an {@link UploadFile} (assigning an `id`) and start the upload. | DOM event `dga-files-added` |
| onFilesRejected | (rejections: FileRejection[]) => void |  | Called with files that failed validation. Never enter `files`. | DOM event `dga-files-rejected` |
| onRemove | (id: string) => void |  | Per-row remove handler. Omit to hide the remove button (uncontrolled fields always show it). | DOM event `dga-file-remove` |
| accept | string |  | Native `accept` string (e.g. `'image/*,.pdf'`). Also drives validation. | Blade prop |
| maxSize | number |  | Maximum size per file, in bytes. | Blade prop |
| maxFiles | number |  | Maximum total files (existing + incoming). When `multiple` is false this is forced to 1. | Blade prop |
| multiple | boolean | true | Allow selecting/dropping more than one file. Defaults to true. | Blade prop |
| disabled | boolean | false | Disables the drop zone / button and the picker. | Blade prop |
| required | boolean |  | Marks the field required: renders the asterisk and sets the input's `required` attribute. | Blade prop |
| label | react.ReactNode |  | Visible field label, auto-associated to the input. | Blade prop |
| title | react.ReactNode | 'Drag and drop files here to upload' |  | Blade prop |
| description | react.ReactNode |  |  | Blade prop |
| buttonLabel | react.ReactNode | 'Browse Files' |  | Blade prop |
| errorMessage | react.ReactNode |  | Message shown below the field when `error` is true. | Blade prop |
| error | boolean |  | Marks the field invalid: sets `aria-invalid` and error styling. | Blade prop |
| removeLabel | string | 'Remove' | Accessible label for the per-row remove button. Defaults to `'Remove'`. | Blade prop |
| id | string |  |  | Blade prop |
| className | string |  |  | HTML attribute. Check target element. |
| aria-label | string |  | Defines a string value that labels the current element. | HTML attribute. Check target element. |
| aria-labelledby | string |  | Identifies the element (or elements) that labels the current element. | HTML attribute. Check target element. |


<a id="filtration"></a>

## Filtration · لوح تصفية

Overlays · DgaFiltration · DgaComponent (Custom)

React faceted filter panel, overlay or inline, with sections, checkbox filters, a results count, and Apply and Clear buttons. State stays in your code.

لوحة مرشحات متعددة الأوجه في React، منبثقة أو مضمنة، مع أقسام، مرشحات بمربعات اختيار، عداد نتائج، وزري التطبيق والمسح. تبقى الحالة في كودك.

Each section is a `role="group"` named by its heading, and the overlay trigger exposes `aria-expanded` and `aria-controls`. Filters inside are real checkboxes and inputs with labels.

Apply and Clear are buttons, and the results count is text so screen readers can read how many matches remain.

Dependencies ../../internal/icons, ../../utils/cn, ../Button, ../Checkbox, ../Popover, ../SearchBox, class-variance-authority, radix-ui, react

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion transform .15s

Tokens --ddga-color-background, --ddga-color-border, --ddga-color-foreground, --ddga-color-input, --ddga-color-muted, --ddga-color-ring, --ddga-font-size-sm, --ddga-font-weight-medium, --ddga-font-weight-regular, --ddga-font-weight-semibold, --ddga-radius-sm, --ddga-space-1, --ddga-space-2, --ddga-space-3, --ddga-space-4, --ddga-space-5, --ddga-text-brand, --ddga-text-primary, --ddga-text-tertiary

[PHP and Blade examples](examples.md#filtration) · [View](../resources/views/components/filtration.blade.php) · [Class](../src/Components/DgaFiltration.php)

Declared Blade inputs items, options, trigger, label, name, open, defaultOpen, overlay, size, value, defaultValue, searchable, searchPlaceholder, collapseAfter, applyLabel, clearLabel, closeOnApply, multiple, disabled, side, align, sideOffset

### Filtration

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| overlay | boolean | true | Floating overlay anchored to the trigger (default) vs an embedded inline panel. | Blade prop |
| open | boolean |  | Controlled open state (overlay only). | Blade prop |
| defaultOpen | boolean |  | Uncontrolled initial open state (overlay only). | Blade prop |
| onOpenChange | (open: boolean) => void |  |  | DOM event `dga-open-change` |
| children | react.ReactNode |  |  | Slot or schema |

### FiltrationCheckboxFilter

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| options * | FiltrationCheckboxOption[] |  |  | Compound child. See its parent configuration or slot. |
| value | string[] |  | Controlled selected values. | Compound child. See its parent configuration or slot. |
| defaultValue | string[] |  | Uncontrolled initial selected values. | Compound child. See its parent configuration or slot. |
| onValueChange | (next: string[]) => void |  |  | Compound child. See its parent configuration or slot. |
| searchable | boolean | false | Show a search field that filters options by label. | Compound child. See its parent configuration or slot. |
| searchPlaceholder | string |  |  | Compound child. See its parent configuration or slot. |
| searchLabel | string | 'Search options' | Accessible label for the search field (it has no visible label). | Compound child. See its parent configuration or slot. |
| collapseAfter | number |  | Collapse to the first N options behind a "Show more" toggle. | Compound child. See its parent configuration or slot. |
| showMoreLabel | (remaining: number) => ReactNode |  | Maps the hidden-count → the expand button label. Default `Show {n} more`. | Compound child. See its parent configuration or slot. |
| showLessLabel | react.ReactNode | 'Show less' |  | Compound child. See its parent configuration or slot. |
| aria-label | string |  | Defines a string value that labels the current element. | Compound child. See its parent configuration or slot. |
| aria-labelledby | string |  | Identifies the element (or elements) that labels the current element. | Compound child. See its parent configuration or slot. |
| className | string |  |  | Compound child. See its parent configuration or slot. |

### FiltrationFooter

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| applyLabel | react.ReactNode | 'Apply Filters' |  | Compound child. See its parent configuration or slot. |
| clearLabel | react.ReactNode | 'Clear Filter' |  | Compound child. See its parent configuration or slot. |
| appliedCount | number |  | Appended to the apply label as `(n)`. | Compound child. See its parent configuration or slot. |
| onApply | () => void |  |  | Compound child. See its parent configuration or slot. |
| onClear | () => void |  |  | Compound child. See its parent configuration or slot. |
| closeOnApply | boolean | true | Close the overlay when Apply is pressed (overlay only). Default `true`. | Compound child. See its parent configuration or slot. |

### FiltrationOption

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| children * | react.ReactNode |  |  | Slot or schema |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |
| value * | string |  |  | Compound child. See its parent configuration or slot. |
| checked | boolean |  |  | Compound child. See its parent configuration or slot. |
| required | boolean |  |  | Compound child. See its parent configuration or slot. |

### FiltrationOptionList

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| name | string |  |  | Compound child. See its parent configuration or slot. |
| form | string |  |  | Compound child. See its parent configuration or slot. |
| required | boolean |  |  | Compound child. See its parent configuration or slot. |
| disabled | boolean |  |  | Compound child. See its parent configuration or slot. |
| dir | Direction |  |  | Compound child. See its parent configuration or slot. |
| orientation | Orientation |  |  | Compound child. See its parent configuration or slot. |
| loop | boolean |  |  | Compound child. See its parent configuration or slot. |
| defaultValue | string |  |  | Compound child. See its parent configuration or slot. |
| value | string |  |  | Compound child. See its parent configuration or slot. |
| onValueChange | (value: string) => void |  |  | Compound child. See its parent configuration or slot. |

### FiltrationPanel

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| deferPointerDownOutside | boolean |  | When `true`, a `'pointerdown'` event outside of the layered element will wait for the interaction's click event before dispatching, allowing third-party code to stop propagation of later events and cancel dismissal. | Compound child. See its parent configuration or slot. |
| onEscapeKeyDown | (event: KeyboardEvent) => void |  | Event handler called when the escape key is down. Can be prevented. | Compound child. See its parent configuration or slot. |
| onPointerDownOutside | (event: PointerDownOutsideEvent) => void |  | Event handler called when the a `pointerdown` event happens outside of the `DismissableLayer`. Can be prevented. | Compound child. See its parent configuration or slot. |
| onFocusOutside | (event: FocusOutsideEvent) => void |  | Event handler called when the focus moves outside of the `DismissableLayer`. Can be prevented. | Compound child. See its parent configuration or slot. |
| onInteractOutside | (event: PointerDownOutsideEvent &#124; FocusOutsideEvent) => void |  | Event handler called when an interaction happens outside the `DismissableLayer`. Specifically, when a `pointerdown` event happens outside or focus moves outside of it. Can be prevented. | Compound child. See its parent configuration or slot. |
| forceMount | true |  | Used to force mounting when more control is needed. Useful when controlling animation with React animation libraries. | Compound child. See its parent configuration or slot. |
| onOpenAutoFocus | (event: Event) => void |  | Event handler called when auto-focusing on open. Can be prevented. | Compound child. See its parent configuration or slot. |
| onCloseAutoFocus | (event: Event) => void |  | Event handler called when auto-focusing on close. Can be prevented. | Compound child. See its parent configuration or slot. |
| loopFocus | boolean | true | When `true`, tabbing from the last item will focus the first tabbable and shift+tab from the first item will focus the last tabbable. When `false`, tabbing out of the content follows the trigger's place in the tab order: tab from the last item focuses the next tabbable after the trigger, and shift+tab from the first item focuses the trigger. Only applies to non-modal popovers, modal popovers always loop focus. | Compound child. See its parent configuration or slot. |
| side | "top" &#124; "right" &#124; "bottom" &#124; "left" |  |  | Compound child. See its parent configuration or slot. |
| sideOffset | number |  |  | Compound child. See its parent configuration or slot. |
| align | "center" &#124; "start" &#124; "end" |  |  | Compound child. See its parent configuration or slot. |
| alignOffset | number |  |  | Compound child. See its parent configuration or slot. |
| arrowPadding | number |  |  | Compound child. See its parent configuration or slot. |
| avoidCollisions | boolean |  |  | Compound child. See its parent configuration or slot. |
| collisionBoundary | Element &#124; Element[] |  |  | Compound child. See its parent configuration or slot. |
| collisionPadding | number &#124; Partial&lt;Record&lt;"top" &#124; "right" &#124; "bottom" &#124; "left", number>> |  |  | Compound child. See its parent configuration or slot. |
| collisionStrategy | CollisionStrategy |  |  | Compound child. See its parent configuration or slot. |
| sticky | Sticky |  |  | Compound child. See its parent configuration or slot. |
| hideWhenDetached | boolean |  |  | Compound child. See its parent configuration or slot. |
| updatePositionStrategy | UpdatePositionStrategy |  |  | Compound child. See its parent configuration or slot. |

### FiltrationResults

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| aria-label | string |  | Names the applied-filters chip group for assistive tech, e.g. "Applied filters". | Compound child. See its parent configuration or slot. |

### FiltrationSection

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| label * | react.ReactNode |  | Section heading (Text sm/Semibold). | Compound child. See its parent configuration or slot. |
| count | number |  | Selected-count badge; rendered via `formatCount`. | Compound child. See its parent configuration or slot. |
| formatCount | (count: number) => ReactNode |  | Maps `count` → the suffix text. Defaults to `(n selections)`. Override for i18n. | Compound child. See its parent configuration or slot. |

### FiltrationTrigger

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| size | "sm" &#124; "md" &#124; "lg" &#124; "icon" &#124; "icon-md" &#124; "icon-sm" &#124; "icon-xs" | 'lg' |  | Compound child. See its parent configuration or slot. |
| fullWidth | boolean |  |  | Compound child. See its parent configuration or slot. |
| onColor | boolean |  |  | Compound child. See its parent configuration or slot. |
| loading | boolean |  |  | Compound child. See its parent configuration or slot. |
| startIcon | react.ReactNode |  | Leading icon. For an icon-only button pass the glyph as `children` with an icon size and an `aria-label`. | Compound child. See its parent configuration or slot. |
| endIcon | react.ReactNode |  |  | Compound child. See its parent configuration or slot. |
| iconFlip | boolean |  | Flip start/end icons horizontally in RTL (for chevrons, arrows, etc.) | Compound child. See its parent configuration or slot. |


<a id="floating-button"></a>

## FloatingButton · زر عائم

Actions & buttons · DgaFloatingButton · DgaButton (Extension)

React floating action button for the one primary action on a screen: icon-only or extended pill, on plain or colored surfaces, with asChild for links. RTL-aware.

زر إجراء عائم (FAB) في React للإجراء الرئيسي الوحيد في الشاشة: أيقونة فقط أو حبة ممتدة، على سطح عادي أو ملون، مع asChild للروابط. يراعي الاتجاه من اليمين إلى اليسار.

The `icon` is decorative, so an icon-only FloatingButton must carry an `aria-label` that names the action. The extended pill uses its visible `children` as the accessible name. The disabled state is exposed through `aria-disabled` so the control stays discoverable.

Because the button floats, check that it does not overlap focusable content and that its contrast holds on the surface behind it.

Dependencies ../../utils/cn, class-variance-authority, radix-ui, react

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion background-color .15s,color .15s, none

Tokens --ddga-alpha-white-20, --ddga-alpha-white-30, --ddga-alpha-white-40, --ddga-alpha-white-60, --ddga-alpha-white-70, --ddga-alpha-white-80, --ddga-color-primary, --ddga-color-primary-active, --ddga-color-primary-foreground, --ddga-color-primary-hover, --ddga-color-secondary, --ddga-color-secondary-hover, --ddga-font-size-base, --ddga-font-weight-medium, --ddga-gray-200, --ddga-gray-400, --ddga-gray-500, --ddga-gray-600, --ddga-gray-700, --ddga-gray-800, --ddga-gray-950, --ddga-radius-full, --ddga-sa-800, --ddga-space-2, --ddga-space-4, --ddga-space-5, --ddga-text-primary

[PHP and Blade examples](examples.md#floating-button) · [View](../resources/views/components/floating-button.blade.php) · [Class](../src/Components/DgaFloatingButton.php)

Declared Blade inputs variant, size, onColor, iconFlip, icon, disabled, type, label

### FloatingButton

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| variant | "primary" &#124; "secondary" &#124; "black" | 'primary' |  | Blade prop |
| size | "sm" &#124; "lg" | 'lg' |  | Blade prop |
| onColor | boolean |  |  | Blade prop |
| icon * | react.ReactNode |  | Lead action glyph, rendered at 24px (e.g. a plus for "create"). | Blade prop |
| children | react.ReactNode |  | Optional label. Present → an **extended** pill (icon + label, gap 8); omit → a circular **icon-only** FAB (then provide an `aria-label`). | Slot or schema |
| iconFlip | boolean |  | Flip the icon horizontally in RTL (for directional glyphs). | Blade prop |
| asChild | boolean |  | Render as the single child element instead of a `&lt;button>`, to compose with router links: `&lt;FloatingButton asChild icon={…}>&lt;a href="…" />&lt;/FloatingButton>`. `type` and native `disabled` are dropped; disabled then relies on `aria-disabled` + `tabIndex={-1}` (consumer must still gate the action). | React composition or ref. Use a slot or template reference. |


<a id="footer"></a>

## Footer · التذييل

App shell · DgaFooter · DgaComponent (Custom)

Grouped links, legal notices and platform identity.

مجموعات الروابط والمعلومات القانونية وهوية المنصة.

Use meaningful landmarks, a visible accessible name and native keyboard semantics.

Dependencies ../../utils/cn, class-variance-authority, radix-ui, react

Media (forced-colors:active)

Motion none declared

Tokens --ddga-alpha-white-30, --ddga-color-input, --ddga-color-muted, --ddga-font-size-base, --ddga-font-size-sm, --ddga-font-weight-medium, --ddga-font-weight-semibold, --ddga-footer-legal-gap, --ddga-footer-logo-opacity, --ddga-layout-container-max, --ddga-layout-container-padding, --ddga-radius-xs, --ddga-sa-flag, --ddga-space-10, --ddga-space-12, --ddga-space-2, --ddga-space-4, --ddga-space-6, --ddga-space-8, --ddga-text-primary, --ddga-text-secondary

[PHP and Blade examples](examples.md#footer) · [View](../resources/views/components/footer.blade.php) · [Class](../src/Components/DgaFooter.php)

Declared Blade inputs items, background, caption, logos, meta, legal, icons

### Footer

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| background | "default" &#124; "dark" | 'default' | SDGA Background Color: gray-100 `default` or `dark` green (white text; pass `onColor` to the icon buttons). | Blade prop |

### FooterCaption

Element attributes and children.

### FooterColumn

Element attributes and children.

### FooterGroup

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| label * | react.ReactNode |  | SDGA "Group Label": 16px medium with a 1px divider under it. | Compound child. See its parent configuration or slot. |

### FooterIcons

Element attributes and children.

### FooterLegal

Element attributes and children.

### FooterLegalInfo

Element attributes and children.

### FooterLegalLinks

Element attributes and children.

### FooterLink

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  | Render as the child element (e.g. a router `&lt;Link>`). | React composition or ref. Use a slot or template reference. |
| underline | boolean |  | Always underline (the SDGA legal links: Sitemap, RSS, Mobile App). | Compound child. See its parent configuration or slot. |

### FooterLinks

Element attributes and children.

### FooterLogos

Element attributes and children.

### FooterMeta

Element attributes and children.

### FooterNav

Element attributes and children.


<a id="header"></a>

## Header · الترويسة

App shell · DgaHeader · DgaComponent (Custom)

Platform identity, navigation and user actions.

هوية المنصة وروابط التنقل وإجراءات المستخدم.

Use meaningful landmarks, a visible accessible name and native keyboard semantics.

Dependencies ../../internal/default-labels, ../../internal/icons, ../../utils/cn, ../Button, class-variance-authority, radix-ui, react

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion background-color .15s,color .15s, transform .15s, background-color .15s, none

Tokens --ddga-alpha-white-10, --ddga-color-background, --ddga-color-border, --ddga-color-foreground, --ddga-color-input, --ddga-color-muted, --ddga-color-muted-foreground, --ddga-color-primary, --ddga-color-primary-active, --ddga-color-primary-foreground, --ddga-color-primary-hover, --ddga-font-size-base, --ddga-font-size-lg, --ddga-font-size-sm, --ddga-font-size-xs, --ddga-font-weight-bold, --ddga-font-weight-medium, --ddga-font-weight-semibold, --ddga-gray-100, --ddga-gray-200, --ddga-gray-400, --ddga-gray-50, --ddga-gray-800, --ddga-layout-container-max, --ddga-layout-container-padding, --ddga-layout-container-padding-mobile, --ddga-radius-full, --ddga-radius-lg, --ddga-radius-md, --ddga-radius-sm, --ddga-sa-400, --ddga-sa-50, --ddga-sa-flag, --ddga-shadow-lg, --ddga-space-1, --ddga-space-10, --ddga-space-2, --ddga-space-3, --ddga-space-4, --ddga-space-6, --ddga-space-8, --ddga-text-brand, --ddga-text-primary, --ddga-text-secondary

[PHP and Blade examples](examples.md#header) · [View](../resources/views/components/header.blade.php) · [Class](../src/Components/DgaHeader.php)

Declared Blade inputs items, fullWidth, brand, title, actions, href, label, background

### Header

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| fullWidth | boolean |  | SDGA Full-width: let the bar content span edge to edge instead of a centered 1280px container. | Blade prop |

### HeaderAction

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  | Render as the child element (e.g. a router `&lt;Link>`). | React composition or ref. Use a slot or template reference. |
| icon | react.ReactNode |  | Leading 24px icon. | Compound child. See its parent configuration or slot. |
| selected | boolean |  | Marks the current section: primary fill, white label, SA-400 selector bar (SDGA Selected). | Compound child. See its parent configuration or slot. |
| iconOnly | boolean |  | Hide the label visually (it still names the control). With `asChild`, wrap your own label in a visually hidden element. | Compound child. See its parent configuration or slot. |
| iconPosition | "top" &#124; "inline" | 'inline' | `inline` (default) sits the icon beside the label; `top` stacks it above a 12px label. | Compound child. See its parent configuration or slot. |

### HeaderActions

Element attributes and children.

### HeaderBrand

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### HeaderMenuButton

Element attributes and children.

### HeaderMenuItem

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  | Render as the child element (e.g. a router `&lt;Link>`). | React composition or ref. Use a slot or template reference. |
| icon | react.ReactNode |  | Leading 24px icon. | Compound child. See its parent configuration or slot. |
| selected | boolean |  | Marks the current section: primary fill, white label, SA-400 selector bar (SDGA Selected). | Compound child. See its parent configuration or slot. |
| expandable | boolean |  | Show the 20px chevron for an item that opens a sub-menu; pair with `aria-expanded`. | Compound child. See its parent configuration or slot. |

### HeaderNav

Element attributes and children.

### HeaderSubMenu

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| open | boolean | false | Show the panel. | Compound child. See its parent configuration or slot. |
| onClose | () => void |  | Called on Escape and from the close button (rendered only when provided). | Compound child. See its parent configuration or slot. |
| closeLabel | string |  | Localized close-button label. Defaults to `"Close"`, or `"إغلاق"` when the DgaProvider locale is Arabic. | Compound child. See its parent configuration or slot. |
| background | "default" &#124; "dark" |  | SDGA Background: white `default` or `dark` green. | Compound child. See its parent configuration or slot. |

### HeaderSubMenuGroup

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| label | react.ReactNode |  | Group heading (SDGA "Group label", 18px bold primary). | Compound child. See its parent configuration or slot. |

### HeaderSubMenuItem

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  | Render as the child element (e.g. a router `&lt;Link>`). | React composition or ref. Use a slot or template reference. |
| icon | react.ReactNode |  | Leading 24px icon. | Compound child. See its parent configuration or slot. |
| iconStyle | "simple" &#124; "boxed" | 'simple' | SDGA Link style for the icon: bare `simple` or a 48px `boxed` brand-light tile. | Compound child. See its parent configuration or slot. |
| description | react.ReactNode |  | Helper text under the label. | Compound child. See its parent configuration or slot. |

### HeaderUtilityButton

Element attributes and children.


<a id="inline-alert"></a>

## InlineAlert · تنبيه مضمن

Feedback · DgaInlineAlert · Callout (Extension)

React inline alert for in-page messages: info, success, warning, and error types, a title, actions, and a dismiss button. Announced through live regions.

تنبيه مضمن في React للرسائل داخل الصفحة: أنواع المعلومة، النجاح، التحذير، والخطأ، مع عنوان، إجراءات، وزر إغلاق. تعلنه التقنيات المساعدة عبر المناطق الحية.

Error and warning alerts render `role="alert"` so they interrupt, and info and success alerts render `role="status"` so they are announced politely. The icon is decorative; the type is also carried by the title and text.

The dismiss button has an accessible name. Place the alert near the content it describes so the reading order makes sense.

Dependencies ../../internal/default-labels, ../../internal/icons, ../../utils/cn, class-variance-authority, radix-ui, react

Media (forced-colors:active)

Motion background-color .15s

Tokens --ddga-color-input, --ddga-error-200, --ddga-error-25, --ddga-error-50, --ddga-error-600, --ddga-error-700, --ddga-font-size-base, --ddga-font-size-sm, --ddga-font-weight-medium, --ddga-font-weight-semibold, --ddga-gray-100, --ddga-gray-200, --ddga-gray-25, --ddga-gray-300, --ddga-gray-50, --ddga-gray-700, --ddga-gray-800, --ddga-gray-900, --ddga-info-200, --ddga-info-25, --ddga-info-50, --ddga-info-600, --ddga-info-700, --ddga-inline-alert-icon-bg, --ddga-inline-alert-icon-fg, --ddga-inline-alert-stripe, --ddga-inline-alert-tint-bg, --ddga-inline-alert-tint-border, --ddga-inline-alert-tint-title, --ddga-radius-full, --ddga-radius-md, --ddga-radius-sm, --ddga-space-1, --ddga-space-10, --ddga-space-2, --ddga-space-3, --ddga-space-4, --ddga-space-6, --ddga-success-200, --ddga-success-25, --ddga-success-50, --ddga-success-600, --ddga-success-700, --ddga-text-primary, --ddga-warning-200, --ddga-warning-25, --ddga-warning-50, --ddga-warning-600, --ddga-warning-700

[PHP and Blade examples](examples.md#inline-alert) · [View](../resources/views/components/inline-alert.blade.php) · [Class](../src/Components/DgaInlineAlert.php)

Declared Blade inputs title, description, icon, actions, dismissible, open, closeLabel, live, type, appearance

### InlineAlert

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| type | "destructive" &#124; "neutral" &#124; "success" &#124; "warning" &#124; "info" | 'neutral' |  | Blade prop |
| appearance | "color" &#124; "white" | 'white' |  | Blade prop |
| title * | react.ReactNode |  | Lead text, shown semibold - the alert's headline. | Blade prop |
| icon | react.ReactNode |  | Featured leading icon. Pass `false` to hide it. Defaults to the SDGA glyph for the type (help-circle for neutral/info/destructive, triangle for warning, check for success). | Blade prop |
| actions | react.ReactNode |  | Action buttons row - pass `InlineAlertAction`s. On narrow widths they stack full-width and the first one renders as the filled primary. | Blade prop |
| onClose | () => void |  | Provide to render the trailing close button and make the alert dismissible. | DOM event `dga-dismiss` |
| open | boolean |  | Controlled visibility. Pair with `onClose` to own the state yourself. | Blade prop |
| closeLabel | string |  | Localized close-button label. Defaults to `"Dismiss"`, or `"إغلاق"` when the DgaProvider locale is Arabic. | Blade prop |
| live | "polite" &#124; "assertive" |  | Wire the alert into the a11y tree as a live region. `polite` (role=status) announces gracefully; `assertive` (role=alert) interrupts. Omit for static banners. | Blade prop |

### InlineAlertAction

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  | Render as the single child (e.g. a router `&lt;Link>`) instead of a `&lt;button>`. | React composition or ref. Use a slot or template reference. |


<a id="input-otp"></a>

## InputOTP · رمز تحقق

Form inputs · DgaInputOTP · OneTimeCodeInput (Extension)

React one-time passcode input for sign-in and verification: six-digit SMS codes, grouping, masked PIN, paste, autofill, and onComplete. Digits stay LTR in Arabic.

حقل رمز تحقق لمرة واحدة في React لتسجيل الدخول والتحقق: رموز رسائل نصية من 6 خانات، تجميع الخانات، رقم سري مقنّع، لصق، تعبئة تلقائية، وonComplete.

Each slot is a labelled input, and the group carries the field label, helper text, and error through the same wiring as TextInput. Typing advances automatically, Backspace moves back, and pasting a full code fills every slot.

SMS autofill and paste both fill the slots. Digits keep a left-to-right order inside Arabic pages.

Dependencies ../../field, ../../hooks/useFormReset, ../../utils/cn, class-variance-authority, react

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion border-color .15s,box-shadow .15s, 1s step-end infinite ddga-input-otp-caret, none

Tokens --ddga-color-background, --ddga-color-border, --ddga-color-error, --ddga-color-input, --ddga-color-muted, --ddga-color-ring, --ddga-font-size-base, --ddga-font-size-lg, --ddga-font-size-sm, --ddga-font-size-xl, --ddga-font-weight-medium, --ddga-radius-full, --ddga-radius-md, --ddga-text-error, --ddga-text-primary, --ddga-text-tertiary

[PHP and Blade examples](examples.md#input-otp) · [View](../resources/views/components/input-otp.blade.php) · [Class](../src/Components/DgaInputOTP.php)

Declared Blade inputs id, name, label, helperText, error, errorMessage, length, groupSizes, size, mask, separator, value, defaultValue, pattern, disabled, readOnly, autoFocus, required, form

### InputOTP

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| size | "sm" &#124; "md" &#124; "lg" | 'md' |  | Blade prop |
| length | number | 6 | Number of slots. Defaults to 6 (Saudi SMS OTP length). | Blade prop |
| groupSizes | number[] |  | Optional visual grouping; must sum to `length`. Default: one group. | Blade prop |
| value | string |  | Controlled value (the entered characters). | Blade prop |
| defaultValue | string |  | Uncontrolled initial value. | Blade prop |
| onChange | (value: string) => void |  |  | DOM event `dga-change` |
| onComplete | (value: string) => void |  | Fires when all `length` slots are filled. | DOM event `dga-complete` |
| pattern | string |  | Full-string regex the entered value must match. Defaults to digits-only. | Blade prop |
| mask | boolean | false | Render dots instead of characters (PIN entry). | Blade prop |
| separator | react.ReactNode |  | Override the divider rendered between groups. | Blade prop |
| disabled | boolean |  |  | Blade prop |
| autoFocus | boolean |  |  | Blade prop |
| name | string |  |  | Blade prop |
| form | string |  | Associates the input with a `&lt;form>` by id, like the native `form` attribute. | Blade prop |
| required | boolean |  |  | Blade prop |
| label | react.ReactNode |  | Visible field label, auto-associated to the input via `htmlFor`/`id`. | Blade prop |
| helperText | react.ReactNode |  | Hint shown below the field. Hidden while an error message is showing. | Blade prop |
| errorMessage | react.ReactNode |  | Message shown below the field when invalid. | Blade prop |
| error | boolean |  | Marks the field invalid: sets `aria-invalid` and error styling. | Blade prop |


<a id="link"></a>

## Link · رابط

Actions & buttons · DgaLink · DgaAction (Extension)

Accessible React text link in three tones and two sizes, with inline and external modes for Saudi government sites. Mirrors its trailing icon in RTL.

رابط نصي متاح الوصول في React، بـ 3 درجات وحجمين، مع وضع مضمن ووضع خارجي للمواقع الحكومية السعودية. تنعكس أيقونته النهائية في الاتجاه من اليمين إلى اليسار.

Link renders a native `<a>`, so it is keyboard focusable and announced as a link. External links show a visual indicator; the icon is `aria-hidden`, so add context in the link text when the destination is not obvious.

Directional icons flip in RTL so the arrow still points along the reading direction. Write link text that describes the destination rather than "click here".

Dependencies ../../internal/icons, ../../utils/cn, class-variance-authority, radix-ui, react

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion color .15s,text-decoration-color .15s, none

Tokens --ddga-alpha-white-30, --ddga-alpha-white-60, --ddga-alpha-white-80, --ddga-alpha-white-90, --ddga-font-size-base, --ddga-font-size-sm, --ddga-gray-100, --ddga-gray-200, --ddga-gray-300, --ddga-gray-400, --ddga-gray-500, --ddga-gray-700, --ddga-link-color, --ddga-link-color-disabled, --ddga-link-color-hover, --ddga-link-color-pressed, --ddga-link-color-visited, --ddga-link-focus-ring, --ddga-sa-200, --ddga-sa-300, --ddga-sa-400, --ddga-sa-500, --ddga-sa-800, --ddga-space-1, --ddga-space-2, --ddga-text-brand, --ddga-text-primary

[PHP and Blade examples](examples.md#link) · [View](../resources/views/components/link.blade.php) · [Class](../src/Components/DgaLink.php)

Declared Blade inputs href, tone, size, inline, disabled, external, externalIcon, rel, startIcon, endIcon, iconFlip, label

### Link

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| tone | "primary" &#124; "onColor" &#124; "neutral" | 'primary' | Color family (SDGA Style axis). `primary` (SA green), `neutral` (gray-700), `onColor` (white - for dark/colored surfaces). | Blade prop |
| size | "sm" &#124; "md" | 'md' | `md` = 16/24 + 20px icons, `sm` = 14/20 + 16px icons. | Blade prop |
| inline | boolean | false | Underline always (for links inside running prose - WCAG 1.4.1). When `false` the link only underlines on hover/pressed. Set this for any in-text link. | Blade prop |
| disabled | boolean |  | Render the link in its disabled state (`aria-disabled`, not focusable, not clickable). | Blade prop |
| external | boolean |  | External link: appends a decorative ↗ icon and sets `rel="noopener noreferrer"` (merged with any consumer `rel`). `target` is left to the consumer - forcing `_blank` is an a11y opinion best owned by the caller. | Blade prop |
| externalIcon | boolean | true | Show the ↗ icon on an `external` link. Set `false` to keep the `rel` hardening without the icon (footer and legal links). | Blade prop |
| startIcon | react.ReactNode |  | Leading icon. Decorative - rendered `aria-hidden`. | Blade prop |
| endIcon | react.ReactNode |  | Trailing icon. Decorative. When both `external` and `endIcon` are set, the consumer's `endIcon` wins (the auto ↗ is suppressed). | Blade prop |
| iconFlip | boolean |  | Flip start/end icons horizontally in RTL (for directional arrows/chevrons). | Blade prop |
| asChild | boolean |  | Render as the single child element instead of an `&lt;a>`. Lets consumers compose with framework routers (`&lt;Link asChild>&lt;RouterLink to="…">…&lt;/RouterLink>&lt;/Link>`). | React composition or ref. Use a slot or template reference. |


<a id="list"></a>

## List · قائمة

Data display · DgaList · DgaComponent (Custom)

React list component for bullet, numbered, and icon lists with consistent rhythm, nesting, tones, and Arabic abjad counters in RTL.

مكون قائمة في React للقوائم النقطية، المرقمة، والأيقونية، مع إيقاع متسق، تداخل، درجات، وترقيم أبجدي عربي في الاتجاه من اليمين إلى اليسار.

List renders native `<ul>` or `<ol>`, so item counts and positions are announced. Icons are `aria-hidden`, and the item text carries the meaning.

Nested lists keep proper structure so screen readers report levels correctly. In Arabic, ordered lists count with abjad letters.

Dependencies ../../utils/cn, class-variance-authority, react

Media inherited

Motion none declared

Tokens --ddga-font-size-base, --ddga-font-weight-regular, --ddga-space-2, --ddga-space-6, --ddga-text-brand, --ddga-text-primary

[PHP and Blade examples](examples.md#list) · [View](../resources/views/components/list.blade.php) · [Class](../src/Components/DgaList.php)

Declared Blade inputs items, variant, tone, icon, level

### List

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| variant | "ordered" &#124; "unordered" &#124; "with-icon" | 'unordered' |  | Blade prop |
| tone | "primary" &#124; "neutral" &#124; "on-color" | 'neutral' |  | Blade prop |

### ListItem

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| level | 1 &#124; 2 | 1 | Nesting depth: `2` indents 24px and shifts the marker (ordered → letters, unordered → bullet). | Compound child. See its parent configuration or slot. |
| icon | react.ReactNode |  | `with-icon` lists only - overrides the default check-circle for this item. | Compound child. See its parent configuration or slot. |


<a id="logo-placeholder"></a>

## LogoPlaceholder · موضع الشعار

App shell · DgaLogoPlaceholder · DgaComponent (Custom)

Labelled logo or supplied brand mark.

شعار تعريفي مع اسم المنصة.

Use meaningful landmarks, a visible accessible name and native keyboard semantics.

Dependencies ../../internal/icons, ../../utils/cn, class-variance-authority, radix-ui, react

Media (forced-colors:active)

Motion none declared

Tokens --ddga-color-background, --ddga-color-muted-foreground, --ddga-font-size-base, --ddga-font-size-sm, --ddga-font-size-xs, --ddga-font-weight-medium, --ddga-gray-400, --ddga-gray-500, --ddga-radius-xs, --ddga-space-1, --ddga-space-2, --ddga-text-primary

[PHP and Blade examples](examples.md#logo-placeholder) · [View](../resources/views/components/logo-placeholder.blade.php) · [Class](../src/Components/DgaLogoPlaceholder.php)

Declared Blade inputs size, layout, label, mark

### LogoPlaceholder

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| label * | react.ReactNode |  | The label beside or under the mark (SDGA "Platform Logo"). Names the placeholder for assistive tech. | Blade prop |
| size | "sm" &#124; "md" &#124; "lg" | 'sm' | Mark size: `sm` 32 (label 12/18) · `md` 48 (14/20) · `lg` 64 (16/24). | Blade prop |
| layout | "side" &#124; "top" | 'side' | `side` (default) sits the label beside the mark; `top` stacks the label under it. | Blade prop |
| mark | react.ReactNode |  | Replace the palm-and-swords mark, e.g. with a real logo `&lt;img alt="">`. Decorative. | Blade prop |
| asChild | boolean |  | Render as the single child element (e.g. a router `&lt;Link>` or an `&lt;a>` to the home page). | React composition or ref. Use a slot or template reference. |


<a id="menubar"></a>

## Menubar · شريط قوائم

Overlays · DgaMenubar · DgaComponent (Custom)

React desktop-style horizontal menu bar built on Radix, with nested menus, checkbox and radio items, and outline triggers. Arrow keys move across and within menus.

شريط قوائم أفقي بأسلوب سطح المكتب في React مبني على Radix، مع قوائم متداخلة، عناصر مربعات اختيار وأزرار اختيار، ومشغلات محددة. تتنقل مفاتيح الأسهم بين القوائم وداخلها.

The bar renders `role="menubar"` with menu triggers. The left and right arrow keys move between menus, the up and down keys move within one, and Escape closes the open menu. Typing jumps to a matching item.

Checkbox and radio items expose `aria-checked`. The arrow keys follow the reading direction in RTL.

Dependencies ../../internal/icons, ../../providers/DgaContext, ../../utils/cn, class-variance-authority, radix-ui, react

Media (forced-colors:active), (prefers-reduced-motion:reduce)

Motion background-color .12s,border-color .12s,color .12s, background-color .12s, .12s cubic-bezier(.16,1,.3,1) ddga-menubar-menu-in, 80ms ease-in ddga-menubar-menu-out, none

Tokens --ddga-color-background, --ddga-color-border, --ddga-color-foreground, --ddga-color-muted, --ddga-color-primary, --ddga-color-ring, --ddga-error-200, --ddga-error-50, --ddga-font-size-base, --ddga-font-size-sm, --ddga-font-size-xs, --ddga-font-weight-medium, --ddga-font-weight-semibold, --ddga-radius-full, --ddga-radius-md, --ddga-radius-sm, --ddga-shadow-md, --ddga-space-1, --ddga-space-2, --ddga-text-brand, --ddga-text-error, --ddga-text-secondary, --ddga-text-tertiary, --ddga-z-popover

[PHP and Blade examples](examples.md#menubar) · [View](../resources/views/components/menubar.blade.php) · [Class](../src/Components/DgaMenubar.php)

Declared Blade inputs items, label, size, variant, disabled, loop, value, defaultValue

### Menubar

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| value | string |  |  | Blade prop |
| defaultValue | string |  |  | Blade prop |
| onValueChange | (value: string) => void |  |  | DOM event `dga-change` |
| loop | boolean |  |  | Blade prop |
| dir | Direction |  |  | HTML attribute. Check target element. |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### MenubarCheckboxItem

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| onSelect | (event: Event) => void |  |  | Compound child. See its parent configuration or slot. |
| disabled | boolean |  |  | Compound child. See its parent configuration or slot. |
| textValue | string |  |  | Compound child. See its parent configuration or slot. |
| checked | CheckedState |  |  | Compound child. See its parent configuration or slot. |
| onCheckedChange | (checked: boolean) => void |  |  | Compound child. See its parent configuration or slot. |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### MenubarContent

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| size | "sm" &#124; "md" | 'md' |  | Compound child. See its parent configuration or slot. |
| forceMount | true |  | Used to force mounting when more control is needed. Useful when controlling animation with React animation libraries. | Compound child. See its parent configuration or slot. |
| onCloseAutoFocus | (event: Event) => void |  | Event handler called when auto-focusing on close. Can be prevented. | Compound child. See its parent configuration or slot. |
| loop | boolean | false | Whether keyboard navigation should loop around | Compound child. See its parent configuration or slot. |
| onEscapeKeyDown | (event: KeyboardEvent) => void |  |  | Compound child. See its parent configuration or slot. |
| onPointerDownOutside | (event: PointerDownOutsideEvent) => void |  |  | Compound child. See its parent configuration or slot. |
| onFocusOutside | (event: FocusOutsideEvent) => void |  |  | Compound child. See its parent configuration or slot. |
| onInteractOutside | (event: PointerDownOutsideEvent &#124; FocusOutsideEvent) => void |  |  | Compound child. See its parent configuration or slot. |
| side | "top" &#124; "right" &#124; "bottom" &#124; "left" |  |  | Compound child. See its parent configuration or slot. |
| sideOffset | number | 6 |  | Compound child. See its parent configuration or slot. |
| align | "center" &#124; "start" &#124; "end" |  |  | Compound child. See its parent configuration or slot. |
| alignOffset | number |  |  | Compound child. See its parent configuration or slot. |
| arrowPadding | number |  |  | Compound child. See its parent configuration or slot. |
| avoidCollisions | boolean |  |  | Compound child. See its parent configuration or slot. |
| collisionBoundary | Element &#124; Element[] |  |  | Compound child. See its parent configuration or slot. |
| collisionPadding | number &#124; Partial&lt;Record&lt;"top" &#124; "right" &#124; "bottom" &#124; "left", number>> |  |  | Compound child. See its parent configuration or slot. |
| collisionStrategy | CollisionStrategy |  |  | Compound child. See its parent configuration or slot. |
| sticky | Sticky |  |  | Compound child. See its parent configuration or slot. |
| hideWhenDetached | boolean |  |  | Compound child. See its parent configuration or slot. |
| updatePositionStrategy | UpdatePositionStrategy |  |  | Compound child. See its parent configuration or slot. |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### MenubarGroup

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### MenubarItem

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| destructive | boolean |  | Style as a destructive action (red text, red hover). | Compound child. See its parent configuration or slot. |
| startIcon | react.ReactNode |  | Icon rendered before the label. Sized to 1em. | Compound child. See its parent configuration or slot. |
| shortcut | react.ReactNode |  | Trailing text shown muted, e.g. a keyboard shortcut hint ("⌘K"). | Compound child. See its parent configuration or slot. |
| onSelect | (event: Event) => void |  |  | Compound child. See its parent configuration or slot. |
| disabled | boolean |  |  | Compound child. See its parent configuration or slot. |
| textValue | string |  |  | Compound child. See its parent configuration or slot. |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### MenubarLabel

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### MenubarMenu

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| __scopeMenubar | Scope |  |  | Compound child. See its parent configuration or slot. |
| value | string |  |  | Compound child. See its parent configuration or slot. |
| children | ReactNode |  |  | Slot or schema |

### MenubarRadioGroup

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| value | string |  |  | Compound child. See its parent configuration or slot. |
| onValueChange | (value: string) => void |  |  | Compound child. See its parent configuration or slot. |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### MenubarRadioItem

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| onSelect | (event: Event) => void |  |  | Compound child. See its parent configuration or slot. |
| disabled | boolean |  |  | Compound child. See its parent configuration or slot. |
| textValue | string |  |  | Compound child. See its parent configuration or slot. |
| value * | string |  |  | Compound child. See its parent configuration or slot. |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### MenubarSeparator

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### MenubarSub

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| children | ReactNode |  |  | Slot or schema |
| open | boolean |  |  | Compound child. See its parent configuration or slot. |
| defaultOpen | boolean |  |  | Compound child. See its parent configuration or slot. |
| onOpenChange | (open: boolean) => void |  |  | Compound child. See its parent configuration or slot. |

### MenubarSubContent

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| size | "sm" &#124; "md" | 'md' |  | Compound child. See its parent configuration or slot. |
| loop | boolean | false | Whether keyboard navigation should loop around | Compound child. See its parent configuration or slot. |
| onEscapeKeyDown | (event: KeyboardEvent) => void |  |  | Compound child. See its parent configuration or slot. |
| onPointerDownOutside | (event: PointerDownOutsideEvent) => void |  |  | Compound child. See its parent configuration or slot. |
| onFocusOutside | (event: FocusOutsideEvent) => void |  |  | Compound child. See its parent configuration or slot. |
| onInteractOutside | (event: PointerDownOutsideEvent &#124; FocusOutsideEvent) => void |  |  | Compound child. See its parent configuration or slot. |
| forceMount | true |  | Used to force mounting when more control is needed. Useful when controlling animation with React animation libraries. | Compound child. See its parent configuration or slot. |
| align | AlignSubContent |  | Controls the direction the subcontent appears from its anchor menu item Default: start | Compound child. See its parent configuration or slot. |
| sideOffset | number | 6 |  | Compound child. See its parent configuration or slot. |
| alignOffset | number |  |  | Compound child. See its parent configuration or slot. |
| arrowPadding | number |  |  | Compound child. See its parent configuration or slot. |
| avoidCollisions | boolean |  |  | Compound child. See its parent configuration or slot. |
| collisionBoundary | Element &#124; Element[] |  |  | Compound child. See its parent configuration or slot. |
| collisionPadding | number &#124; Partial&lt;Record&lt;"top" &#124; "right" &#124; "bottom" &#124; "left", number>> |  |  | Compound child. See its parent configuration or slot. |
| collisionStrategy | CollisionStrategy |  |  | Compound child. See its parent configuration or slot. |
| sticky | Sticky |  |  | Compound child. See its parent configuration or slot. |
| hideWhenDetached | boolean |  |  | Compound child. See its parent configuration or slot. |
| updatePositionStrategy | UpdatePositionStrategy |  |  | Compound child. See its parent configuration or slot. |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### MenubarSubTrigger

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| startIcon | react.ReactNode |  |  | Compound child. See its parent configuration or slot. |
| disabled | boolean |  |  | Compound child. See its parent configuration or slot. |
| textValue | string |  |  | Compound child. See its parent configuration or slot. |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### MenubarTrigger

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| variant | "outline" &#124; "default" |  |  | Compound child. See its parent configuration or slot. |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |


<a id="metric"></a>

## Metric · مؤشر أداء

Data display · DgaMetric · DgaComponent (Custom)

React KPI metric card with label, value, change delta, trend, an optional sparkline, icon, and action slots. Group tiles with MetricGroup for dashboards.

بطاقة مؤشر أداء في React فيها تسمية، قيمة، مقدار تغير، اتجاه، مخطط مصغر اختياري، أيقونة، وفتحات إجراء. اجمع البطاقات في MetricGroup للوحات التحكم.

The label and value are text, so they read in order. The trend icon is decorative; the `change` text must include the direction, such as "+12%", so it is not conveyed by color or icon alone.

The sparkline is hidden from assistive technology and the value carries the meaning. Separators between tiles use `role="separator"`.

Dependencies ../../internal/icons, ../../utils/cn, class-variance-authority, radix-ui, react

Media (forced-colors:active)

Motion none declared

Tokens --ddga-color-card, --ddga-color-card-foreground, --ddga-color-input, --ddga-error-400, --ddga-error-600, --ddga-error-700, --ddga-font-line-height-display-md, --ddga-font-size-display-md, --ddga-font-size-sm, --ddga-font-tracking-display, --ddga-font-weight-bold, --ddga-font-weight-medium, --ddga-gray-100, --ddga-gray-800, --ddga-metric-change-color, --ddga-metric-chart-area, --ddga-metric-chart-line, --ddga-metric-group-columns, --ddga-metric-group-gap, --ddga-metric-ink, --ddga-radius-full, --ddga-radius-lg, --ddga-sa-50, --ddga-shadow-md, --ddga-space-1, --ddga-space-2, --ddga-space-3, --ddga-space-4, --ddga-space-6, --ddga-success-400, --ddga-success-600, --ddga-success-700, --ddga-text-error, --ddga-text-primary, --ddga-text-secondary, --ddga-text-success, --ddga-text-tertiary

[PHP and Blade examples](examples.md#metric) · [View](../resources/views/components/metric.blade.php) · [Class](../src/Components/DgaMetric.php)

Declared Blade inputs layout, icon, label, action, value, change, trend, changeType, changeLabel, chart, data, markers, footer

### Metric

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| layout | "small" &#124; "large" | 'large' |  | Blade prop |
| icon | react.ReactNode |  | Featured icon, shown in a 32px brand-tinted circle at the start of the header. | Blade prop |
| label | react.ReactNode |  | Short label beside the icon (e.g. "24h Views"). | Blade prop |
| action | react.ReactNode |  | Header slot at the inline-end (e.g. a "more" menu trigger button). | Blade prop |
| value | react.ReactNode |  | The metric, pre-formatted by the consumer (e.g. "50%", "SAR 1.2M"). | Blade prop |
| change | react.ReactNode |  | Change text - include the sign (e.g. "+100%") so AT conveys direction; color comes from `trend`. | Blade prop |
| trend | Trend |  | Trend: `up` → success arrow, `down` → error arrow. Drives the glyph + color. | Blade prop |
| changeType | ChangeType |  | Change glyph style - `01` directional arrow (default) · `02` trend glyph. | Blade prop |
| changeLabel | react.ReactNode |  | Muted comparison text beside the change (e.g. "vs last month"). | Blade prop |
| chart | react.ReactNode |  | Trend chart - pass a `&lt;MetricChart>` (full-width in `large`, beside the value in `small`). | Blade prop |
| footer | react.ReactNode |  | Footer actions; when present, a full-bleed divider sits above a space-between actions row. | Blade prop |
| asChild | boolean |  | Render the card as its single child (a router `&lt;Link>`), so the whole card navigates. The child's own children render after the figures. Don't combine with `action` or `footer` controls: interactive content inside a link is invalid. | React composition or ref. Use a slot or template reference. |

### MetricChange

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| trend | Trend |  |  | Compound child. See its parent configuration or slot. |
| type | ChangeType |  | `01` directional arrow (default) · `02` trend glyph. | Compound child. See its parent configuration or slot. |

### MetricChart

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| data * | number[] |  | The series to plot (any numeric scale). | Compound child. See its parent configuration or slot. |
| trend | Trend |  | Line + area + marker color: `up` → success, `down` → error. Default `up`. | Compound child. See its parent configuration or slot. |
| markers | number[] |  | Indices of `data` to mark with a dot. Defaults to the highest point. | Compound child. See its parent configuration or slot. |

### MetricGroup

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| orientation | "vertical" &#124; "horizontal" |  |  | Compound child. See its parent configuration or slot. |
| gap | "sm" &#124; "md" &#124; "lg" |  |  | Compound child. See its parent configuration or slot. |
| columns | number |  | Fixed column count for the horizontal grid (collapses to one column on narrow screens). Omit for an auto-fit responsive grid. | Compound child. See its parent configuration or slot. |


<a id="modal"></a>

## Modal · نافذة حوار

Overlays · DgaModal · DgaComponent (Custom)

Accessible React modal dialog built on Radix: header icon, title, description, body, footer actions, sizes, focus trapping, and Escape to close. Inherits theme and RTL.

حوار منبثق متاح الوصول في React مبني على Radix: أيقونة رأس، عنوان، وصف، جسم، إجراءات تذييل، أحجام، حصر للتركيز، وEscape للإغلاق. يرث السمة والاتجاه.

Modal is a Radix Dialog: it renders `role="dialog"` with `aria-modal`, traps focus while open, closes on Escape, and returns focus to the trigger on close. `ModalTitle` and `ModalDescription` are linked to the dialog so its name and purpose are announced.

The close button uses `closeLabel` as its accessible name, and the overlay inherits direction and theme from the provider.

Dependencies ../../internal/default-labels, ../../internal/icons, ../../internal/nested-layer, ../../providers/DgaContext, ../../utils/cn, class-variance-authority, radix-ui, react

Media (max-width:480px), (prefers-reduced-motion:reduce), (forced-colors:active)

Motion background-color .15s,color .15s

Tokens --ddga-alpha-white-10, --ddga-color-card, --ddga-color-card-foreground, --ddga-color-muted, --ddga-color-ring, --ddga-font-size-lg, --ddga-font-size-sm, --ddga-font-weight-regular, --ddga-font-weight-semibold, --ddga-gray-50, --ddga-gray-700, --ddga-gray-800, --ddga-radius-full, --ddga-radius-md, --ddga-radius-sm, --ddga-shadow-3xl, --ddga-space-2, --ddga-space-4, --ddga-space-6, --ddga-space-8, --ddga-text-primary, --ddga-text-secondary, --ddga-z-modal, --ddga-z-overlay

[PHP and Blade examples](examples.md#modal) · [View](../resources/views/components/modal.blade.php) · [Class](../src/Components/DgaModal.php)

Declared Blade inputs id, trigger, title, description, footer, icon, showCloseButton, closeLabel, open, defaultOpen, dismissible, modal, size, centered, disabled

### Modal

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| children | ReactNode |  |  | Slot or schema |
| open | boolean |  |  | Blade prop |
| defaultOpen | boolean |  |  | Blade prop |
| onOpenChange | (open: boolean) => void |  |  | DOM event `dga-open-change` |
| modal | boolean |  |  | [Modal behavior](overlays.md) · modal() |

### ModalBody

Element attributes and children.

### ModalClose

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### ModalContent

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| size | "default" &#124; "full" | 'default' |  | Compound child. See its parent configuration or slot. |
| centered | boolean | false |  | Compound child. See its parent configuration or slot. |
| title * | react.ReactNode |  | Shortcut: renders `ModalHeader` > `ModalTitle`, and wraps `children` in `ModalBody`. | Compound child. See its parent configuration or slot. |
| description | react.ReactNode |  | Shortcut: a `ModalDescription` at the top of the body (SDGA supporting text). | Compound child. See its parent configuration or slot. |
| footer | react.ReactNode |  | Shortcut: the actions, rendered in `ModalFooter`. | Compound child. See its parent configuration or slot. |
| showCloseButton | boolean | true | Render the corner X close button. Defaults to `true`. Set `false` for action-forcing dialogs where the user must pick a footer action. | Compound child. See its parent configuration or slot. |
| closeLabel | string |  | Localized label for the close button. Defaults to `"Close"`, or `"إغلاق"` when the DgaProvider locale is Arabic. | Compound child. See its parent configuration or slot. |
| forceMount | true |  | Used to force mounting when more control is needed. Useful when controlling animation with React animation libraries. | Compound child. See its parent configuration or slot. |
| onOpenAutoFocus | (event: Event) => void |  | Event handler called when auto-focusing on open. Can be prevented. | Compound child. See its parent configuration or slot. |
| onCloseAutoFocus | (event: Event) => void |  | Event handler called when auto-focusing on close. Can be prevented. | Compound child. See its parent configuration or slot. |
| deferPointerDownOutside | boolean |  | When `true`, a `'pointerdown'` event outside of the layered element will wait for the interaction's click event before dispatching, allowing third-party code to stop propagation of later events and cancel dismissal. | Compound child. See its parent configuration or slot. |
| onEscapeKeyDown | (event: KeyboardEvent) => void |  | Event handler called when the escape key is down. Can be prevented. | Compound child. See its parent configuration or slot. |
| onPointerDownOutside | (event: PointerDownOutsideEvent) => void |  | Event handler called when the a `pointerdown` event happens outside of the `DismissableLayer`. Can be prevented. | Compound child. See its parent configuration or slot. |
| onFocusOutside | (event: FocusOutsideEvent) => void |  | Event handler called when the focus moves outside of the `DismissableLayer`. Can be prevented. | Compound child. See its parent configuration or slot. |
| onInteractOutside | (event: PointerDownOutsideEvent &#124; FocusOutsideEvent) => void |  | Event handler called when an interaction happens outside the `DismissableLayer`. Specifically, when a `pointerdown` event happens outside or focus moves outside of it. Can be prevented. | Compound child. See its parent configuration or slot. |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### ModalDescription

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  | Override the element (e.g. render a `&lt;div>` for richer markup). | React composition or ref. Use a slot or template reference. |

### ModalFooter

Element attributes and children.

### ModalHeader

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |
| icon | react.ReactNode |  | Optional featured icon shown above the title in a 40px SDGA disc. | Compound child. See its parent configuration or slot. |

### ModalTitle

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  | Override the heading element (e.g. render an `&lt;h3>` instead of the default `&lt;h2>`). | React composition or ref. Use a slot or template reference. |

### ModalTrigger

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |


<a id="notification"></a>

## Notification · إشعار

Feedback · DgaNotification · DgaComponent (Custom)

React full-width notification banner for system messages at the top of a page: semantic types, a bold lead, actions, and a dismiss button. RTL ready.

شريط إشعار بعرض كامل في React لرسائل النظام في أعلى الصفحة: أنواع دلالية، عبارة افتتاحية بارزة، إجراءات، وزر إغلاق. جاهز للاتجاه العربي.

The banner uses `role="alert"` for error and warning types and `role="status"` for the rest, so screen readers announce it on arrival. Actions are real buttons or links and the dismiss control has an accessible name.

Keep the banner in the document flow so keyboard users encounter it before the content it affects.

Dependencies ../../internal/default-labels, ../../internal/icons, ../../utils/cn, class-variance-authority, react

Media (forced-colors:active)

Motion background-color .15s

Tokens --ddga-error-300, --ddga-error-400, --ddga-error-50, --ddga-error-600, --ddga-error-700, --ddga-font-size-base, --ddga-font-weight-bold, --ddga-gray-100, --ddga-gray-400, --ddga-gray-50, --ddga-gray-700, --ddga-gray-800, --ddga-gray-900, --ddga-info-300, --ddga-info-400, --ddga-info-50, --ddga-info-600, --ddga-info-700, --ddga-notification-accent, --ddga-notification-fill, --ddga-notification-line-opacity, --ddga-notification-text, --ddga-radius-sm, --ddga-radius-xs, --ddga-space-2, --ddga-space-3, --ddga-space-4, --ddga-space-6, --ddga-success-300, --ddga-success-400, --ddga-success-50, --ddga-success-600, --ddga-success-700, --ddga-text-primary, --ddga-warning-300, --ddga-warning-400, --ddga-warning-50, --ddga-warning-600, --ddga-warning-700

[PHP and Blade examples](examples.md#notification) · [View](../resources/views/components/notification.blade.php) · [Class](../src/Components/DgaNotification.php)

Declared Blade inputs title, description, icon, actions, dismissible, open, closeLabel, live, lead, type

### Notification

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| type | "neutral" &#124; "success" &#124; "warning" &#124; "info" &#124; "critical" | 'neutral' |  | Blade prop |
| children * | react.ReactNode |  | The message body - always present per SDGA (the one required content). | Slot or schema |
| lead | react.ReactNode |  | Bold lead-in shown before the message, e.g. `"Important:"`. | Blade prop |
| icon | react.ReactNode |  | Featured leading icon. Pass `false` to hide it; defaults to the type's glyph. | Blade prop |
| actions | react.ReactNode |  | Trailing action row - compose `&lt;Link tone="neutral">` and/or `&lt;Button variant="black" size="md">` (the exact SDGA action variants). | Blade prop |
| onClose | () => void |  | Provide to render the trailing ✕ and make the banner dismissible. | DOM event `dga-dismiss` |
| open | boolean |  | Controlled visibility. Pair with `onClose` to own the state yourself. | Blade prop |
| closeLabel | string |  | Localized close-button label. Defaults to `"Dismiss"`, or `"إغلاق"` when the DgaProvider locale is Arabic. | Blade prop |
| live | "polite" &#124; "assertive" |  | Wire the banner into the a11y tree as a live region. `polite` (role=status) announces gracefully; `assertive` (role=alert) interrupts. Omit for static banners. | Blade prop |


<a id="notification-toast"></a>

## NotificationToast · إشعار منبثق

Feedback · DgaNotificationToast · Notification (Extension)

React toast notifications fired from a toast() function: variants, actions such as undo, updates in place, and a single viewport mounted near the app root.

إشعارات منبثقة في React تظهر عند استدعاء دالة toast(): أنماط، إجراءات مثل التراجع، تحديث في المكان، ومنفذ عرض واحد قرب جذر التطبيق.

Toasts are announced through the viewport's live region, so screen reader users hear them without losing focus. Each toast's dismiss button has an accessible name, and actions are real buttons.

Because toasts are transient, never put required information only in a toast. Repeat outcomes in the page content where users can find them later.

Dependencies ../../internal/default-labels, ../../internal/icons, ../../utils/cn, ./toast-store, class-variance-authority, radix-ui, react

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion background-color .15s, .22s cubic-bezier(.16,1,.3,1) ddga-notification-toast-in, .18s forwards ddga-notification-toast-out, transform .2s ease-out

Tokens --ddga-error-50, --ddga-error-600, --ddga-error-700, --ddga-font-size-base, --ddga-font-size-sm, --ddga-font-weight-medium, --ddga-font-weight-semibold, --ddga-gray-100, --ddga-gray-200, --ddga-gray-300, --ddga-gray-50, --ddga-gray-700, --ddga-gray-800, --ddga-gray-900, --ddga-info-50, --ddga-info-600, --ddga-info-700, --ddga-notification-toast-icon-bg, --ddga-notification-toast-icon-fg, --ddga-notification-toast-stripe, --ddga-radius-full, --ddga-radius-md, --ddga-radius-sm, --ddga-shadow-3xl, --ddga-space-1, --ddga-space-10, --ddga-space-2, --ddga-space-3, --ddga-space-4, --ddga-space-6, --ddga-success-50, --ddga-success-600, --ddga-success-700, --ddga-text-primary, --ddga-warning-50, --ddga-warning-600, --ddga-warning-700, --ddga-z-toast

[PHP and Blade examples](examples.md#notification-toast) · [View](../resources/views/components/notification-toast.blade.php) · [Class](../src/Components/DgaNotificationToast.php)

Declared Blade inputs title, description, icon, actions, open, closeLabel, live, variant, duration, position, containerized, closeButton, hideIcon, swipeDirection, store, toasts

### NotificationToast

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| position | ToastPosition | 'bottom-end' | Where toasts stack. Logical: start/end flip in RTL. Default `bottom-end`. | Blade prop |
| containerized | boolean | false | Pin the viewport to a positioned ancestor (via `position: absolute`) instead of the browser viewport (`position: fixed`). Set this for Storybook stories, embedded widgets, and any layout where the NotificationToast should stay within a parent box. Caller is responsible for placing the NotificationToast inside an element with `position: relative` (or other positioned containing block). | Blade prop |
| duration | number | 4000 | ms; default 4000. Set 0 (or Infinity) to disable auto-dismiss globally. | Blade prop |
| closeButton | boolean | true | Show a close (X) button on each toast. Defaults to true. | Blade prop |
| closeLabel | string |  | Localized label for the close button. Defaults to `"Dismiss"`, or `"إغلاق"` when the DgaProvider locale is Arabic. | Blade prop |
| hideIcon | boolean | false | Hide the default leading icon per variant. | Blade prop |
| className | string |  | Extra class on the Radix Viewport. | HTML attribute. Check target element. |
| swipeDirection | "right" &#124; "left" &#124; "up" &#124; "down" |  | Override swipe direction. Defaults based on `position`. | Blade prop |
| store | ToastStore |  | The toast store this NotificationToast subscribes to. Defaults to the module-level singleton so the bare `toast()` API works without setup. Pass an isolated store (created via `createToastStore()` + `createToast(store)`) when you need multiple independent NotificationToasts on the same page - common in Storybook, docs sites, and embedded widgets. | [Named toast store](notifications-and-tags.md) · store() |


<a id="number-input"></a>

## NumberInput · حقل رقمي

Form inputs · DgaNumberInput · TextInput (Extension)

React numeric input with plus and minus steppers, min, max, step, and decimal support. Holds number or null, wires label and error states, and stays LTR in Arabic.

حقل رقمي في React بأزرار زيادة ونقصان، مع min، max، step، ودعم الكسور. يحمل رقماً أو null، ويربط التسمية وحالات الخطأ. يبقى من اليسار إلى اليمين في العربية.

The label, helper text, and error message are wired the same way as TextInput. The ArrowUp and ArrowDown keys change the value by `step`, and the stepper buttons carry accessible names.

Values are clamped rather than rejected, so users do not lose their input. Digits remain left to right inside Arabic layouts so the number reads correctly.

Dependencies ../../field, ../../hooks/useFormReset, ../../internal/icons, ../../utils/cn, ../../utils/compose-refs, class-variance-authority, react

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion border-color .15s,box-shadow .15s,background-color .15s, background-color .15s, clip-path .4s ease-out, none

Tokens --ddga-color-background, --ddga-color-border, --ddga-color-input, --ddga-color-muted, --ddga-error-700, --ddga-font-size-base, --ddga-font-size-sm, --ddga-font-weight-regular, --ddga-gray-100, --ddga-gray-200, --ddga-gray-25, --ddga-gray-300, --ddga-gray-400, --ddga-gray-500, --ddga-gray-700, --ddga-gray-950, --ddga-radius-sm, --ddga-shadow-md, --ddga-space-1, --ddga-space-2, --ddga-space-3, --ddga-space-4, --ddga-text-error, --ddga-text-placeholder, --ddga-text-primary, --ddga-text-secondary, --ddga-text-tertiary

[PHP and Blade examples](examples.md#number-input) · [View](../resources/views/components/number-input.blade.php) · [Class](../src/Components/DgaNumberInput.php)

Declared Blade inputs id, name, label, helperText, helperIcon, placeholder, error, errorMessage, size, variant, stepperVariant, min, max, step, value, defaultValue, hideControls, incrementLabel, decrementLabel, required, disabled, readOnly

### NumberInput

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| size | "md" &#124; "lg" | 'lg' |  | Blade prop |
| variant | "default" &#124; "filled-lighter" &#124; "filled-darker" | 'default' |  | Blade prop |
| stepperVariant | "solid" &#124; "subtle" | 'solid' |  | Blade prop |
| value | number |  | Controlled value. `null` represents an empty field. | Blade prop |
| defaultValue | number |  | Uncontrolled initial value. | Blade prop |
| onValueChange | (value: number &#124; null) => void |  | Fires with the parsed value, or `null` when the field is cleared. | DOM event `dga-change` |
| min | number |  | Lower bound. Clamped on blur and at the stepper buttons. | Blade prop |
| max | number |  | Upper bound. Clamped on blur and at the stepper buttons. | Blade prop |
| step | number | 1 | Stepper / ArrowUp-Down increment. Defaults to 1. | Blade prop |
| hideControls | boolean | false | Hide the ＋ / − buttons (keyboard + typing only). | Blade prop |
| decrementLabel | string | 'Decrease' | Accessible label for the decrement button. Defaults to `'Decrease'`. | Blade prop |
| incrementLabel | string | 'Increase' | Accessible label for the increment button. Defaults to `'Increase'`. | Blade prop |
| label | react.ReactNode |  | Visible field label, auto-associated to the input via `htmlFor`/`id`. | Blade prop |
| helperText | react.ReactNode |  | Hint shown below the field. Hidden while an error message is showing. | Blade prop |
| helperIcon | react.ReactNode |  | 16px icon before `helperText` (SDGA "Swap Helper Icon"). Defaults to the SDGA help-circle. | Blade prop |
| errorMessage | react.ReactNode |  | Message shown below the field when `error` is true. | Blade prop |
| error | boolean |  | Marks the field invalid: sets `aria-invalid` and error styling. | Blade prop |


<a id="pagination"></a>

## Pagination · ترقيم صفحات

Navigation · DgaPagination · DgaComponent (Custom)

Accessible React pagination with previous and next, page links, an underline-bar current page, ellipses, and the paginationRange helper for a stable width.

ترقيم صفحات متاح الوصول في React: زرا السابق والتالي، روابط الصفحات، صفحة حالية بشريط سفلي، علامات حذف، ودالة paginationRange المساعدة لعرض ثابت.

Pagination renders a `<nav>` with an `aria-label` and a list of links. The active page carries `aria-current="page"`, and disabled previous and next controls expose `aria-disabled`.

Previous and next have accessible names, and their icons flip in RTL so they point the right way.

Dependencies ../../internal/icons, ../../providers/DgaContext, ../../utils/cn, class-variance-authority, radix-ui, react

Media (forced-colors:active), (prefers-reduced-motion:reduce)

Motion background-color .15s,border-color .15s, none

Tokens --ddga-color-background, --ddga-color-input, --ddga-color-muted, --ddga-color-primary, --ddga-font-size-base, --ddga-font-size-sm, --ddga-gray-400, --ddga-radius-full, --ddga-radius-sm, --ddga-shadow-xl, --ddga-space-1, --ddga-space-2, --ddga-text-primary, --ddga-z-popover

[PHP and Blade examples](examples.md#pagination) · [View](../resources/views/components/pagination.blade.php) · [Class](../src/Components/DgaPagination.php)

Declared Blade inputs page, totalPages, size, href, siblings, label, disabled

### Pagination

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| size | "sm" &#124; "md" &#124; "lg" | 'md' |  | Blade prop |

### PaginationContent

Element attributes and children.

### PaginationEllipsis

Element attributes and children.

### PaginationItem

Element attributes and children.

### PaginationLink

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| isActive | boolean |  |  | Compound child. See its parent configuration or slot. |
| asChild | boolean |  | Render as the consumer element (e.g., router Link) via Radix Slot. | React composition or ref. Use a slot or template reference. |

### PaginationNext

Element attributes and children.

### PaginationOverflow

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| pages * | number[] |  | The collapsed page numbers to list in the jump-to-page menu. | Compound child. See its parent configuration or slot. |
| current | number |  | Current page - marked with `aria-current` + a trailing check. | Compound child. See its parent configuration or slot. |
| onSelect * | (page: number) => void |  | Called with the chosen page number. | Compound child. See its parent configuration or slot. |
| label | string | 'Previous' | Accessible label for the trigger. Defaults to `"More pages"`. | Compound child. See its parent configuration or slot. |

### PaginationPrevious

Element attributes and children.


<a id="popover"></a>

## Popover · لوح منبثق

Overlays · DgaPopover · DgaComponent (Custom)

React popover built on Radix for rich content anchored to a trigger: inline edit forms, filters, and previews, with an optional arrow and modal focus trapping.

لوحة منبثقة في React مبنية على Radix لمحتوى غني مثبت على مشغل: نماذج تحرير مضمنة، مرشحات، ومعاينات، مع سهم اختياري وحصر للتركيز في وضع modal.

The panel renders `role="dialog"`, so give it an `aria-label` or `aria-labelledby`. Escape closes it and focus returns to the trigger. With `modal`, focus is trapped inside the panel.

Anchor the popover to a focusable trigger so keyboard users can open it.

Dependencies ../../internal/default-labels, ../../internal/icons, ../../providers/DgaContext, ../../utils/cn, class-variance-authority, radix-ui, react

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion background-color .15s,color .15s, .12s cubic-bezier(.16,1,.3,1) ddga-popover-in, 80ms ease-in ddga-popover-out

Tokens --ddga-color-background, --ddga-color-border, --ddga-color-foreground, --ddga-color-muted, --ddga-color-ring, --ddga-font-size-base, --ddga-font-size-sm, --ddga-radius-md, --ddga-radius-sm, --ddga-shadow-md, --ddga-space-2, --ddga-space-3, --ddga-space-4, --ddga-text-primary, --ddga-text-secondary, --ddga-z-popover

[PHP and Blade examples](examples.md#popover) · [View](../resources/views/components/popover.blade.php) · [Class](../src/Components/DgaPopover.php)

Declared Blade inputs id, trigger, label, title, text, side, align, sideOffset, modal, arrow, open, defaultOpen, delayDuration, disabled, inverted, icon, size, closeLabel, showCloseButton

### Popover

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| children | ReactNode |  |  | Slot or schema |
| open | boolean |  |  | Blade prop |
| defaultOpen | boolean |  |  | Blade prop |
| onOpenChange | (open: boolean) => void |  |  | DOM event `dga-open-change` |
| modal | boolean |  |  | [Modal behavior](overlays.md) · modal() |

### PopoverAnchor

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| virtualRef | React.RefObject&lt;Measurable> |  |  | Compound child. See its parent configuration or slot. |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### PopoverClose

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| closeLabel | string |  | Localized label for the default corner-X button. Only used when no `children` (and no `asChild`) are provided. Defaults to `"Close"`, or `"إغلاق"` when the DgaProvider locale is Arabic. | Compound child. See its parent configuration or slot. |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### PopoverContent

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| size | "sm" &#124; "md" | 'md' |  | Compound child. See its parent configuration or slot. |
| arrow | boolean | false | Show a small arrow pointing at the trigger. Defaults to false. | Compound child. See its parent configuration or slot. |
| deferPointerDownOutside | boolean |  | When `true`, a `'pointerdown'` event outside of the layered element will wait for the interaction's click event before dispatching, allowing third-party code to stop propagation of later events and cancel dismissal. | Compound child. See its parent configuration or slot. |
| onEscapeKeyDown | (event: KeyboardEvent) => void |  | Event handler called when the escape key is down. Can be prevented. | Compound child. See its parent configuration or slot. |
| onPointerDownOutside | (event: PointerDownOutsideEvent) => void |  | Event handler called when the a `pointerdown` event happens outside of the `DismissableLayer`. Can be prevented. | Compound child. See its parent configuration or slot. |
| onFocusOutside | (event: FocusOutsideEvent) => void |  | Event handler called when the focus moves outside of the `DismissableLayer`. Can be prevented. | Compound child. See its parent configuration or slot. |
| onInteractOutside | (event: PointerDownOutsideEvent &#124; FocusOutsideEvent) => void |  | Event handler called when an interaction happens outside the `DismissableLayer`. Specifically, when a `pointerdown` event happens outside or focus moves outside of it. Can be prevented. | Compound child. See its parent configuration or slot. |
| forceMount | true |  | Used to force mounting when more control is needed. Useful when controlling animation with React animation libraries. | Compound child. See its parent configuration or slot. |
| onOpenAutoFocus | (event: Event) => void |  | Event handler called when auto-focusing on open. Can be prevented. | Compound child. See its parent configuration or slot. |
| onCloseAutoFocus | (event: Event) => void |  | Event handler called when auto-focusing on close. Can be prevented. | Compound child. See its parent configuration or slot. |
| loopFocus | boolean | true | When `true`, tabbing from the last item will focus the first tabbable and shift+tab from the first item will focus the last tabbable. When `false`, tabbing out of the content follows the trigger's place in the tab order: tab from the last item focuses the next tabbable after the trigger, and shift+tab from the first item focuses the trigger. Only applies to non-modal popovers, modal popovers always loop focus. | Compound child. See its parent configuration or slot. |
| side | "top" &#124; "right" &#124; "bottom" &#124; "left" |  |  | Compound child. See its parent configuration or slot. |
| sideOffset | number | 6 |  | Compound child. See its parent configuration or slot. |
| align | "center" &#124; "start" &#124; "end" |  |  | Compound child. See its parent configuration or slot. |
| alignOffset | number |  |  | Compound child. See its parent configuration or slot. |
| arrowPadding | number |  |  | Compound child. See its parent configuration or slot. |
| avoidCollisions | boolean |  |  | Compound child. See its parent configuration or slot. |
| collisionBoundary | Element &#124; Element[] |  |  | Compound child. See its parent configuration or slot. |
| collisionPadding | number &#124; Partial&lt;Record&lt;"top" &#124; "right" &#124; "bottom" &#124; "left", number>> |  |  | Compound child. See its parent configuration or slot. |
| collisionStrategy | CollisionStrategy |  |  | Compound child. See its parent configuration or slot. |
| sticky | Sticky |  |  | Compound child. See its parent configuration or slot. |
| hideWhenDetached | boolean |  |  | Compound child. See its parent configuration or slot. |
| updatePositionStrategy | UpdatePositionStrategy |  |  | Compound child. See its parent configuration or slot. |

### PopoverTrigger

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |


<a id="progress"></a>

## Progress · مؤشر تقدم

Feedback · DgaProgress · DgaComponent (Custom)

React linear progress bar and circular progress ring with determinate and indeterminate states, feedback states, label, helper text, and value display.

شريط تقدم خطي وحلقة تقدم دائرية في React: حالة محددة وغير محددة، حالات تغذية راجعة، تسمية، نص مساعد، وعرض للقيمة.

Progress renders `role="progressbar"` with `aria-valuenow`, `aria-valuemin`, and `aria-valuemax`, and omits the current value while indeterminate. The visible `label` names the bar; the ring has no visible label, so pass `aria-label` or `aria-labelledby`.

Use `getValueLabel` to announce a friendlier value such as "3 of 5 files".

Dependencies ../../internal/icons, ../../utils/cn, class-variance-authority, radix-ui, react

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion inline-size .2s ease-out, none, 1.4s cubic-bezier(.65,.05,.36,1) infinite ddga-progress-slide, stroke-dashoffset .2s ease-out, stroke .2s, 1.4s linear infinite ddga-circular-progress-spin

Tokens --ddga-color-border, --ddga-color-destructive, --ddga-color-primary, --ddga-color-success, --ddga-error-700, --ddga-font-size-2xl, --ddga-font-size-base, --ddga-font-size-lg, --ddga-font-size-sm, --ddga-font-size-xl, --ddga-font-size-xs, --ddga-font-weight-bold, --ddga-font-weight-regular, --ddga-gray-100, --ddga-gray-300, --ddga-gray-700, --ddga-progress-fill, --ddga-radius-full, --ddga-radius-md, --ddga-radius-sm, --ddga-space-0-5, --ddga-space-1, --ddga-space-2, --ddga-success-700, --ddga-text-error, --ddga-text-primary, --ddga-text-secondary, --ddga-text-success

[PHP and Blade examples](examples.md#progress) · [View](../resources/views/components/progress.blade.php) · [Class](../src/Components/DgaProgress.php)

Declared Blade inputs id, size, state, variant, value, max, getValueLabel, label, helperText, showValue, required, circular, segments, thickness, description

### CircularProgress

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| size | "sm" &#124; "md" &#124; "lg" &#124; "xl" &#124; "2xl" | 'md' |  | Compound child. See its parent configuration or slot. |
| variant | "primary" &#124; "neutral" | 'primary' |  | Compound child. See its parent configuration or slot. |
| state | "error" &#124; "success" &#124; "normal" | 'normal' |  | Compound child. See its parent configuration or slot. |
| value | number |  |  | Compound child. See its parent configuration or slot. |
| max | number | 100 |  | Compound child. See its parent configuration or slot. |
| thickness | number |  |  | Compound child. See its parent configuration or slot. |
| segments | number |  |  | Compound child. See its parent configuration or slot. |
| showValue | boolean | true |  | Compound child. See its parent configuration or slot. |
| description | react.ReactNode |  |  | Compound child. See its parent configuration or slot. |
| aria-label | string |  |  | Compound child. See its parent configuration or slot. |
| aria-labelledby | string |  |  | Compound child. See its parent configuration or slot. |

### Progress

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| size | "sm" &#124; "md" &#124; "lg" | 'md' |  | Blade prop |
| variant | "primary" &#124; "neutral" | 'primary' |  | Blade prop |
| state | "error" &#124; "success" &#124; "normal" | 'normal' |  | Blade prop |
| value | number |  | Current progress. `null`/omitted renders the indeterminate slide. Clamp to `[0, max]` yourself. | Blade prop |
| max | number | 100 | Maximum value. Defaults to 100. | Blade prop |
| label | react.ReactNode |  |  | Blade prop |
| required | boolean | false |  | Blade prop |
| helperText | react.ReactNode |  |  | Blade prop |
| showValue | boolean | true |  | Blade prop |
| aria-label | string |  |  | HTML attribute. Check target element. |
| aria-labelledby | string |  |  | HTML attribute. Check target element. |
| getValueLabel | (value: number, max: number) => string |  |  | Blade prop |


<a id="progress-indicator"></a>

## ProgressIndicator · مؤشر خطوات

Navigation · DgaProgressIndicator · DgaComponent (Custom)

React stepper for multi-step flows with completed, current, and upcoming states, horizontal and vertical layouts, and a dot appearance. Marks the current step for screen readers.

مؤشر خطوات في React للتدفقات متعددة الخطوات: حالات الخطوة (مكتملة، حالية، قادمة)، تخطيط أفقي أو عمودي، ومظهر نقطي. يحدد الخطوة الحالية لقارئ الشاشة.

The steps render as an ordered list, and the current step carries `aria-current="step"`. Completed and upcoming states are described in text, not only by color or icon.

Keep step titles short and unique so they read well in the list.

Dependencies ../../internal/icons, ../../utils/cn, class-variance-authority

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion background-color .15s,border-color .15s,color .15s,box-shadow .15s, none

Tokens --ddga-color-background, --ddga-color-input, --ddga-color-primary, --ddga-color-primary-foreground, --ddga-color-primary-hover, --ddga-font-size-base, --ddga-font-size-sm, --ddga-gray-400, --ddga-gray-500, --ddga-gray-700, --ddga-gray-800, --ddga-radius-full, --ddga-space-1, --ddga-space-2, --ddga-space-4, --ddga-space-8, --ddga-text-brand, --ddga-text-primary, --ddga-text-secondary, --ddga-text-tertiary

[PHP and Blade examples](examples.md#progress-indicator) · [View](../resources/views/components/progress-indicator.blade.php) · [Class](../src/Components/DgaProgressIndicator.php)

Declared Blade inputs items, orientation, appearance, current

### ProgressIndicator

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| orientation | "vertical" &#124; "horizontal" | 'horizontal' |  | Blade prop |
| appearance | "dot" &#124; "circles" | 'circles' |  | Blade prop |

### Step

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| state | "current" &#124; "completed" &#124; "upcoming" |  |  | Compound child. See its parent configuration or slot. |

### StepContent

Element attributes and children.

### StepDescription

Element attributes and children.

### StepIndicator

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| step | string &#124; number |  | The 1-based step number to render. Shown for `current` and `upcoming` steps, and for `completed` steps in the `dot` appearance. Ignored for a `completed` step in the `circles` appearance - it shows a check instead. | Compound child. See its parent configuration or slot. |

### StepTitle

Element attributes and children.


<a id="quote"></a>

## Quote · اقتباس

Data display · DgaQuote · DgaComponent (Custom)

React pull quote and blockquote with optional title, author, author title, and avatar, in sizes and tints. Renders semantic blockquote markup.

اقتباس بارز في React: عنوان اختياري، مؤلف، صفة المؤلف، صورة رمزية، أحجام، وتلوينات. يعرض عنصر blockquote الدلالي.

Quote renders a native `<blockquote>`, so screen readers announce it as a quotation. The author and title are text, and the avatar is decorative.

Decorative quotation marks are `aria-hidden`.

Dependencies ../../utils/cn, class-variance-authority, react

Media (forced-colors:active)

Motion none declared

Tokens --ddga-color-background, --ddga-color-muted, --ddga-font-size-2xl, --ddga-font-size-lg, --ddga-font-size-xl, --ddga-font-weight-medium, --ddga-font-weight-regular, --ddga-gray-50, --ddga-gray-700, --ddga-quote-mark, --ddga-quote-paragraph, --ddga-quote-tint, --ddga-radius-full, --ddga-radius-lg, --ddga-sa-800, --ddga-space-12, --ddga-space-16, --ddga-space-2, --ddga-space-4, --ddga-space-5, --ddga-text-primary, --ddga-text-secondary

[PHP and Blade examples](examples.md#quote) · [View](../resources/views/components/quote.blade.php) · [Class](../src/Components/DgaQuote.php)

Declared Blade inputs size, whiteBackground, quoteTitle, author, authorTitle, avatar, cite

### Quote

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| size | "sm" &#124; "lg" | 'lg' |  | Blade prop |
| whiteBackground | boolean | true |  | Blade prop |
| children | react.ReactNode |  | The quote text - the cited sentence. Rendered inside the `&lt;blockquote>`. | Slot or schema |
| quoteTitle | react.ReactNode |  | Optional bold lead-in above the quote (SDGA "Title of quote" - Display xs). | Blade prop |
| author | react.ReactNode |  | Attribution name (SDGA "Author's name" - Text xl, medium). | Blade prop |
| authorTitle | react.ReactNode |  | Secondary attribution line - role / brief (SDGA author title - Text lg). | Blade prop |
| avatar | react.ReactNode |  | Avatar media (e.g. an `&lt;Avatar />`), shown 80px at the inline-start of the author row. Decorative (`aria-hidden`); only rendered alongside textual attribution. | Blade prop |
| cite | string |  | Source URL - set as the machine-readable `cite=` attribute on the `&lt;blockquote>`. | Blade prop |


<a id="radio"></a>

## Radio · زر اختيار

Form inputs · DgaRadio · Radio (Extension)

Accessible React radio group with a shared label, helper text, error state, horizontal layout, and Arabic support. One choice from a small visible set.

مجموعة أزرار اختيار متاحة الوصول في React: تسمية مشتركة، نص مساعد، حالة خطأ، تخطيط أفقي، ودعم عربي. لاختيار خيار واحد من مجموعة صغيرة ظاهرة.

RadioGroup owns the group label, helper text, and error, so the whole set is announced as one question. Tab moves focus into the group and the arrow keys move between options, following the reading direction in RTL.

Space or Enter selects the focused option. Errors set `aria-invalid` on the group.

Dependencies ../../field, ../../utils/cn, class-variance-authority, radix-ui, react

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion border-color .15s,color .15s,background-color .15s, opacity .15s, none

Tokens --ddga-color-background, --ddga-color-error, --ddga-color-focus-ring, --ddga-color-primary, --ddga-color-primary-active, --ddga-font-size-base, --ddga-font-size-sm, --ddga-font-weight-medium, --ddga-gray-100, --ddga-gray-300, --ddga-gray-400, --ddga-gray-500, --ddga-gray-600, --ddga-gray-700, --ddga-gray-950, --ddga-radius-full, --ddga-sa-800, --ddga-space-1, --ddga-space-3, --ddga-space-4, --ddga-text-error, --ddga-text-primary, --ddga-text-tertiary

[PHP and Blade examples](examples.md#radio) · [View](../resources/views/components/radio.blade.php) · [Class](../src/Components/DgaRadio.php)

Declared Blade inputs id, name, label, helperText, error, errorMessage, disabled, required, readOnly, value, checked, options, defaultValue, variant, orientation

### Radio

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| label | react.ReactNode |  | Visible label for this radio, sits beside the circle, associated via htmlFor/id. | Blade prop |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |
| value * | string |  |  | Blade prop |
| checked | boolean |  |  | Blade prop |
| required | boolean |  |  | Blade prop |

### RadioGroup

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| variant | "primary" &#124; "neutral" | 'primary' |  | Compound child. See its parent configuration or slot. |
| orientation | "vertical" &#124; "horizontal" | 'vertical' |  | Compound child. See its parent configuration or slot. |
| label | react.ReactNode |  | Group label, sits above the rows. Associated to the group via aria-labelledby. | Compound child. See its parent configuration or slot. |
| helperText | react.ReactNode |  | Hint shown below the group. Hidden while an error message is showing. | Compound child. See its parent configuration or slot. |
| errorMessage | react.ReactNode |  | Message shown below the group when `error` is true (or when only `errorMessage` is set). | Compound child. See its parent configuration or slot. |
| error | boolean |  | Marks the group invalid: sets aria-invalid and applies error styling. | Compound child. See its parent configuration or slot. |
| readOnly | boolean |  | Locks the group: shows the value but can't be changed; stays focusable, sets aria-readonly. | Compound child. See its parent configuration or slot. |
| children * | react.ReactNode |  | `&lt;Radio>` children. | Slot or schema |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |
| name | string |  |  | Compound child. See its parent configuration or slot. |
| form | string |  |  | Compound child. See its parent configuration or slot. |
| required | boolean |  |  | Compound child. See its parent configuration or slot. |
| disabled | boolean |  |  | Compound child. See its parent configuration or slot. |
| dir | Direction |  |  | Compound child. See its parent configuration or slot. |
| loop | boolean |  |  | Compound child. See its parent configuration or slot. |
| defaultValue | string |  |  | Compound child. See its parent configuration or slot. |
| value | string |  |  | Compound child. See its parent configuration or slot. |
| onValueChange | (value: string) => void |  |  | Compound child. See its parent configuration or slot. |


<a id="rating"></a>

## Rating · تقييم

Form inputs · DgaRating · DgaControl (Custom)

Accessible React star rating that works as an input or a read-only display, with half-star precision, sizes, brand tone, and full keyboard support.

تقييم بالنجوم متاح الوصول في React، يصلح حقلاً للإدخال أو عرضاً للقراءة فقط: دقة نصف نجمة، أحجام، درجة العلامة، ودعم كامل للوحة المفاتيح.

The interactive Rating is a `slider` role: arrow keys change the score, Home and End jump to the extremes, and `aria-valuetext` announces the value with its label. A read-only Rating renders as an image with an accessible name, so it is announced but not focusable.

Label the control through `label` or `aria-label`, and use the error message to explain a missing rating.

Dependencies ../../field, ../../hooks/useFormReset, ../../internal/icons, ../../utils/cn, class-variance-authority, react

Media (forced-colors:active)

Motion none declared

Tokens --ddga-color-border, --ddga-color-error, --ddga-color-muted, --ddga-color-primary, --ddga-color-ring, --ddga-font-size-sm, --ddga-font-weight-medium, --ddga-gold-600, --ddga-radius-full, --ddga-radius-sm, --ddga-rating-color, --ddga-rating-disc, --ddga-rating-empty, --ddga-space-1, --ddga-text-primary

[PHP and Blade examples](examples.md#rating) · [View](../resources/views/components/rating.blade.php) · [Class](../src/Components/DgaRating.php)

Declared Blade inputs id, name, label, helperText, error, errorMessage, size, tone, max, value, defaultValue, allowHalf, disabled, readOnly, form, icon, formatValueText, required

### Rating

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| size | "sm" &#124; "md" &#124; "lg" | 'md' |  | Blade prop |
| value | number |  | Controlled value (0…max). `.5` increments are allowed when `allowHalf`. | Blade prop |
| defaultValue | number |  | Uncontrolled initial value. Defaults to 0. | Blade prop |
| onValueChange | (value: number) => void |  | Fires with the chosen rating. | DOM event `dga-change` |
| max | number | 5 | Number of stars. Defaults to 5. | Blade prop |
| allowHalf | boolean | false | Allow half-star (`.5`) precision. | Blade prop |
| readOnly | boolean | false | Display only - no interaction, exposed as `role="img"`. | Blade prop |
| disabled | boolean | false | Non-interactive and dimmed. | Blade prop |
| name | string |  | Submits the value under this name in native forms (`FormData`), as a number string such as `"4"` or `"3.5"`. Unrated submits `"0"`; disabled doesn't submit. | Blade prop |
| form | string |  | Associates the hidden input with a `&lt;form>` by id, like the native `form` attribute. | Blade prop |
| label | react.ReactNode |  | Visible field label. | Blade prop |
| helperText | react.ReactNode |  | Hint shown below the field. Hidden while an error message is showing. | Blade prop |
| errorMessage | react.ReactNode |  | Message shown below the field when `error` is true. | Blade prop |
| error | boolean |  | Marks the field invalid: sets `aria-invalid` and error styling. | Blade prop |
| tone | "default" &#124; "brand" | 'default' | SDGA Style axis. `default` (gold) · `brand` (SA green). Recolor per instance via the `--ddga-rating-color` CSS variable. | Blade prop |
| icon | react.ReactNode |  | Symbol rendered instead of the default star (e.g. a heart). Used for both the empty and filled layers - fill/empty colors come from CSS, so pass an icon that uses `currentColor`. Defaults to the SDGA star. | Blade prop |
| formatValueText | (value: number, max: number) => string |  | Builds the accessible value text / read-only label. Defaults to `"{value} out of {max} stars"`. Override for localization. | Blade prop |
| id | string |  |  | Blade prop |
| className | string |  |  | HTML attribute. Check target element. |
| aria-label | string |  | Defines a string value that labels the current element. | HTML attribute. Check target element. |
| aria-labelledby | string |  | Identifies the element (or elements) that labels the current element. | HTML attribute. Check target element. |


<a id="saudi-riyal"></a>

## SaudiRiyal · الريال السعودي

Data display · DgaSaudiRiyal · DgaComponent (Custom)

React SaudiRiyal component that renders the official Riyal symbol with SDGA-compliant amount formatting: fixed symbol position, RTL-safe sign, numerals, and tones.

مكون SaudiRiyal في React يعرض رمز الريال الرسمي بتنسيق مبالغ متوافق مع SDGA: موضع ثابت للرمز، إشارة سالب صحيحة في الاتجاه من اليمين إلى اليسار، أرقام، ودرجات.

The amount is exposed as an image with an accessible name that reads the currency and value, and the symbol glyph is `aria-hidden`. Digits stay left to right in Arabic layouts, and negative amounts keep the sign on the correct side.

The component inherits font size so it scales with the surrounding text.

Dependencies ../../providers/DgaContext, ../../utils/cn, class-variance-authority, radix-ui, react

Media (forced-colors:active)

Motion none declared

Tokens --ddga-alpha-white-90, --ddga-color-background, --ddga-color-error, --ddga-color-error-foreground, --ddga-color-primary, --ddga-color-primary-foreground, --ddga-color-success-foreground, --ddga-font-size-2xl, --ddga-font-size-2xs, --ddga-font-size-base, --ddga-font-size-display-sm, --ddga-font-size-lg, --ddga-font-size-sm, --ddga-font-size-xl, --ddga-font-size-xs, --ddga-radius-full, --ddga-success-700, --ddga-text-brand, --ddga-text-error, --ddga-text-secondary, --ddga-text-success

[PHP and Blade examples](examples.md#saudi-riyal) · [View](../resources/views/components/saudi-riyal.blade.php) · [Class](../src/Components/DgaSaudiRiyal.php)

Declared Blade inputs value, size, tone, decimals, numerals, currencyLabel, locale, symbolOnly, appearance

### SaudiRiyal

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| size | "sm" &#124; "lg" &#124; "base" &#124; "xs" &#124; "xl" &#124; "2xl" &#124; "3xl" &#124; "2xs" |  |  | Blade prop |
| tone | "default" &#124; "error" &#124; "success" &#124; "inverted" &#124; "brand" &#124; "muted" | 'default' |  | Blade prop |
| value | string &#124; number |  | The amount. A `number` is formatted (grouping, `decimals`, `numerals`); a string renders as-is (e.g. "123 million"). | Blade prop |
| decimals | number |  | Fixed fraction digits (e.g. `2` → halalas). Omit to use the locale default. Numbers only. | Blade prop |
| numerals | Numerals | 'latn' (matches SDGA examples); `'auto'` follows the locale. | Digit system for a numeric `value`. | Blade prop |
| currencyLabel | react.ReactNode |  | Screen-reader currency name read after the amount. Defaults to a localized "Saudi Riyal". | Blade prop |
| asChild | boolean | false | Merge props onto a single child (e.g. an `&lt;a>`) instead of a `&lt;span>`. Content still comes from `value`. | React composition or ref. Use a slot or template reference. |
| children | react.ReactNode |  | Passthrough content when `value` is omitted (ignored in `asChild` mode, where the child is the wrapper element). | Slot or schema |

### SaudiRiyalSymbol

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| size | "sm" &#124; "lg" &#124; "base" &#124; "xs" &#124; "xl" &#124; "2xl" &#124; "3xl" &#124; "2xs" |  |  | Compound child. See its parent configuration or slot. |
| tone | "default" &#124; "error" &#124; "success" &#124; "inverted" &#124; "brand" &#124; "muted" | 'default' |  | Compound child. See its parent configuration or slot. |
| appearance | "plain" &#124; "coin" | 'plain' |  | Compound child. See its parent configuration or slot. |


<a id="scroll-area"></a>

## ScrollArea · منطقة تمرير

Navigation · DgaScrollArea · DgaComponent (Custom)

React scroll area with themed cross-browser scrollbars for vertical, horizontal, or both axes. Bounded like native overflow and keyboard scrollable when named.

منطقة تمرير في React بأشرطة تمرير منسقة في كل المتصفحات، للمحور العمودي أو الأفقي أو كليهما. تحتاج إلى أبعاد محددة كما في overflow الأصلي، وتقبل التمرير بلوحة المفاتيح حين تحمل اسماً.

Pass `aria-label` or `aria-labelledby` to name the region; the viewport then becomes focusable so keyboard users can scroll it with the arrow keys.

The custom scrollbars are visual only. Content inside stays in the normal reading order.

Dependencies ../../utils/cn, class-variance-authority, radix-ui

Media (forced-colors:active), (prefers-reduced-motion:reduce)

Motion opacity .16s, none

Tokens --ddga-color-ring, --ddga-gray-400, --ddga-gray-500, --ddga-radius-full, --ddga-scroll-area-size, --ddga-scroll-area-thumb, --ddga-scroll-area-thumb-hover, --ddga-space-0-5

[PHP and Blade examples](examples.md#scroll-area) · [View](../resources/views/components/scroll-area.blade.php) · [Class](../src/Components/DgaScrollArea.php)

Declared Blade inputs orientation, label, height, type, scrollHideDelay, viewportProps

### ScrollArea

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| orientation | ScrollAreaOrientation | 'vertical' | Which scrollbar(s) to render. Default `'vertical'`. | Blade prop |
| viewportRef | react.Ref&lt;HTMLDivElement> |  | Ref to the scrollable viewport - use for programmatic scrolling. | React composition or ref. Use a slot or template reference. |
| viewportProps | Omit&lt;react.DetailedHTMLProps&lt;react.HTMLAttributes&lt;HTMLDivElement>, HTMLDivElement>, "ref"> |  | Extra props forwarded to the viewport element (use `viewportRef` for the ref). To drop the extra tab stop when the scrolled content is itself fully focusable (e.g. a list of links), pass `viewportProps={{ tabIndex: -1 }}`. | Blade prop |
| aria-label | string |  | Names the scroll region. Warns (dev only) if neither this nor `aria-labelledby` is set. | HTML attribute. Check target element. |
| aria-labelledby | string |  | Identifies the element (or elements) that labels the current element. | HTML attribute. Check target element. |
| type | ScrollAreaType | 'hover' |  | Blade prop |
| dir | Direction |  |  | HTML attribute. Check target element. |
| scrollHideDelay | number | 600 |  | Blade prop |


<a id="search-box"></a>

## SearchBox · مربع بحث

Form inputs · DgaSearchBox · TextInput (Extension)

React search field built on TextInput with a magnifier, voice search, a clear button, and Enter to search. Works for live filtering and full search pages.

حقل بحث في React مبني على TextInput: عدسة، بحث صوتي، زر مسح، وEnter للبحث. يناسب التصفية الحية وصفحات البحث الكاملة.

The input keeps a visible label or an `aria-label`, and the magnifier icon is decorative. Enter runs the search and Escape clears the field. The clear and voice buttons are real buttons with accessible names.

When filtering live, announce the result count in a live region so screen reader users get feedback.

Dependencies ../../internal/icons, ../../utils/cn, ../Button, ../TextInput, react

Media inherited

Motion none declared

Tokens --ddga-font-size-base, --ddga-gray-700, --ddga-text-tertiary

[PHP and Blade examples](examples.md#search-box) · [View](../resources/views/components/search-box.blade.php) · [Class](../src/Components/DgaSearchBox.php)

Declared Blade inputs id, name, label, helperText, helperIcon, placeholder, value, defaultValue, error, errorMessage, size, variant, required, disabled, readOnly, clearLabel, clearable, voiceSearch, voiceLabel

### SearchBox

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| size | "md" &#124; "lg" |  |  | Blade prop |
| variant | "default" &#124; "filled-lighter" &#124; "filled-darker" |  |  | Blade prop |
| label | react.ReactNode |  | Visible field label, auto-associated to the input via `htmlFor`/`id`. | Blade prop |
| helperText | react.ReactNode |  | Hint shown below the field. Hidden while an error message is showing. | Blade prop |
| helperIcon | react.ReactNode |  | 16px icon before `helperText` (SDGA "Swap Helper Icon"). Defaults to the SDGA help-circle. | Blade prop |
| errorMessage | react.ReactNode |  | Message shown below the field when `error` is true. | Blade prop |
| error | boolean |  | Marks the field invalid: sets `aria-invalid` and error styling. | Blade prop |
| onSearch | (value: string) => void |  | Fires on Enter with the current query string. | DOM event `dga-search` |
| voiceSearch | boolean | true | Show the SDGA voice-search mic while the field is empty. Default `true`. | Blade prop |
| onVoiceSearch | (value: string) => void |  | Fires when the voice-search mic is activated, with the current query. | DOM event `dga-voice-search` |
| onClear | () => void |  | Fires when the field is cleared (clear button or Escape). | DOM event `dga-clear` |
| clearable | boolean | true | Show the clear (×) button while the field has a value. Default `true`. | Blade prop |
| clearLabel | string | 'Clear search' | Accessible label for the clear button. Default `'Clear search'`. | Blade prop |
| voiceLabel | string | 'Search by voice' | Accessible label for the voice-search mic. Default `'Search by voice'`. | Blade prop |


<a id="second-nav-header"></a>

## SecondNavHeader · شريط التنقل الثانوي

App shell · DgaSecondNavHeader · DgaComponent (Custom)

Contextual navigation for a service.

روابط فرعية خاصة بالخدمة.

Use meaningful landmarks, a visible accessible name and native keyboard semantics.

Dependencies ../../utils/cn, class-variance-authority, react

Media (forced-colors:active)

Motion none declared

Tokens --ddga-color-input, --ddga-color-muted, --ddga-color-primary, --ddga-color-primary-foreground, --ddga-font-size-base, --ddga-font-weight-regular, --ddga-layout-container-max, --ddga-layout-container-padding, --ddga-space-1, --ddga-space-1-5, --ddga-space-4, --ddga-text-secondary

[PHP and Blade examples](examples.md#second-nav-header) · [View](../resources/views/components/second-nav-header.blade.php) · [Class](../src/Components/DgaSecondNavHeader.php)

Declared Blade inputs items, actions, fullWidth, divider, background

### SecondNavHeader

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| background | "primary" &#124; "default" | 'default' | SDGA Style: gray-100 `default` or `primary` green (white text; pass `onColor` to the action buttons). | Blade prop |
| fullWidth | boolean |  | Let the content span edge to edge instead of a centered 1280px container (as `Header`). | Blade prop |
| divider | boolean | true | Draw the 1px bottom divider (SDGA "Show divider"). Default `true`. | Blade prop |

### SecondNavHeaderActions

Element attributes and children.

### SecondNavHeaderItem

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| icon | react.ReactNode |  | Leading 24px icon (SDGA "sub-header-Item"). Decorative. | Compound child. See its parent configuration or slot. |

### SecondNavHeaderItems

Element attributes and children.


<a id="select"></a>

## Select · قائمة اختيار

Form inputs · DgaSelect · Select (Extension)

Accessible React single-select field built on Radix, with label, helper text, error state, placeholder, and disabled options. Inherits dark mode and RTL.

حقل اختيار مفرد متاح الوصول في React مبني على Radix، مع تسمية، نص مساعد، حالة خطأ، نص نائب، وخيارات معطلة. يرث الوضع الداكن والاتجاه من اليمين إلى اليسار.

The trigger is a button linked to the visible `label`, and the list opens as a listbox with keyboard navigation from Radix: arrow keys move, typing jumps to a matching option, Enter selects, and Escape closes.

Helper text and errors are announced through `aria-describedby` and `aria-invalid`. The open list renders inside the provider portal, so it inherits direction and dark mode.

Dependencies ../../field, ../../internal/icons, ../../providers/DgaContext, ../../utils/cn, class-variance-authority, radix-ui, react

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion border-color .15s,box-shadow .15s, rotate .15s, none

Tokens --ddga-color-background, --ddga-color-border, --ddga-color-error, --ddga-color-input, --ddga-color-muted, --ddga-color-ring, --ddga-font-size-base, --ddga-font-size-sm, --ddga-font-weight-medium, --ddga-radius-md, --ddga-radius-sm, --ddga-shadow-md, --ddga-space-1, --ddga-space-2, --ddga-space-3, --ddga-space-4, --ddga-space-8, --ddga-text-brand, --ddga-text-error, --ddga-text-placeholder, --ddga-text-primary, --ddga-text-tertiary, --ddga-z-popover

[PHP and Blade examples](examples.md#select) · [View](../resources/views/components/select.blade.php) · [Class](../src/Components/DgaSelect.php)

Declared Blade inputs id, name, label, helperText, helperIcon, leadingIcon, error, errorMessage, required, disabled, readOnly, size, variant, options, multiple, value, defaultValue, open, defaultOpen, emptyOption, placeholder, searchable, emptyMessage, searchPlaceholder, form, autoComplete

### Select

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| size | "sm" &#124; "md" | 'md' |  | Blade prop |
| label | react.ReactNode |  | Visible label above the trigger, associated via `htmlFor`/`id`. | Blade prop |
| helperText | react.ReactNode |  | Hint shown below the trigger. Hidden while an error message is showing. | Blade prop |
| errorMessage | react.ReactNode |  | Message shown below the trigger when `error` is true. | Blade prop |
| error | boolean |  | Marks the field invalid: sets `aria-invalid` and error styling. | Blade prop |
| placeholder | react.ReactNode |  | Placeholder shown in the trigger when no value is selected. | Blade prop |
| emptyOption | react.ReactNode |  | Label for a first option that means "no value" (`None`, `All`). It maps to `""` in `value`, `defaultValue`, `onValueChange`, and the submitted form value, and is selected by default. | Blade prop |
| children * | react.ReactNode |  | `&lt;SelectItem>` children, rendered inside the dropdown panel. | Slot or schema |
| id | string |  | Caller-supplied id for the trigger; falls back to a generated one. | Blade prop |
| className | string |  | Forwarded to the trigger (the focusable control). | HTML attribute. Check target element. |
| aria-label | string |  |  | HTML attribute. Check target element. |
| aria-labelledby | string |  |  | HTML attribute. Check target element. |
| open | boolean |  |  | Blade prop |
| defaultOpen | boolean |  |  | Blade prop |
| onOpenChange | (open: boolean) => void |  |  | DOM event `dga-open-change` |
| name | string |  |  | Blade prop |
| autoComplete | string |  |  | Blade prop |
| disabled | boolean |  |  | Blade prop |
| required | boolean |  |  | Blade prop |
| form | string |  |  | Blade prop |
| value | string |  |  | Blade prop |
| defaultValue | string |  |  | Blade prop |
| onValueChange | (value: string) => void |  |  | DOM event `dga-change` |

### SelectItem

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| children * | react.ReactNode |  | The visible label for this item. | Slot or schema |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |
| value * | string |  |  | Compound child. See its parent configuration or slot. |
| disabled | boolean |  |  | Compound child. See its parent configuration or slot. |
| textValue | string |  |  | Compound child. See its parent configuration or slot. |


<a id="sidebar"></a>

## Sidebar · شريط جانبي

App shell · DgaSidebar · DgaComponent (Custom)

React application sidebar with groups, menus, sub-menus, badges, and a collapsible icon rail on desktop that becomes a drawer on mobile. Flips sides in RTL.

شريط جانبي للتطبيقات في React: مجموعات، قوائم، قوائم فرعية، شارات، وشريط أيقونات قابلة للطي على سطح المكتب. يتحول الشريط إلى درج في الجوال، وينعكس جانبه في الاتجاه من اليمين إلى اليسار.

Menus render as lists of buttons and links, and the active item is marked with `aria-current`. Collapsible groups expose `aria-expanded`. When collapsed to the icon rail, each item shows a tooltip so the label is still available.

The trigger has an accessible name, and `SidebarProvider` offers a keyboard shortcut you can set with `keyboardShortcut`. On mobile, the sidebar opens as a drawer with focus trapping.

Dependencies ../../hooks/useDir, ../../internal/default-labels, ../../internal/icons, ../../utils/cn, ../Drawer, ../Skeleton, ../Tooltip, ./SidebarContext, ./useIsMobile, class-variance-authority, radix-ui, react

Media (forced-colors:active), (prefers-reduced-motion:reduce)

Motion inline-size .25s cubic-bezier(.4,0,.2,1), padding-inline .25s cubic-bezier(.4,0,.2,1), block-size .25s cubic-bezier(.4,0,.2,1),opacity .15s, opacity .15s, background-color .12s,color .12s,padding-inline .25s cubic-bezier(.4,0,.2,1), color .12s, background-color .12s,color .12s, none

Tokens --ddga-color-background, --ddga-color-border, --ddga-color-muted, --ddga-color-ring, --ddga-font-size-base, --ddga-font-size-sm, --ddga-font-size-xs, --ddga-font-weight-medium, --ddga-font-weight-semibold, --ddga-radius-full, --ddga-radius-md, --ddga-radius-sm, --ddga-shadow-md, --ddga-shadow-sm, --ddga-sidebar-width, --ddga-sidebar-width-icon, --ddga-space-1, --ddga-space-2, --ddga-space-3, --ddga-text-brand, --ddga-text-primary, --ddga-text-secondary, --ddga-text-tertiary

[PHP and Blade examples](examples.md#sidebar) · [View](../resources/views/components/sidebar.blade.php) · [Class](../src/Components/DgaSidebar.php)

Declared Blade inputs items, title, footer, side, collapsible, variant, defaultOpen, open, mobileBreakpoint, keyboardShortcut, size

### Sidebar

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| variant | "sidebar" &#124; "floating" &#124; "inset" | 'sidebar' |  | Blade prop |
| collapsible | "icon" &#124; "none" &#124; "offcanvas" | 'icon' |  | Blade prop |
| side | "start" &#124; "end" | 'start' | Logical side; flips with dir. Default 'start'. | Blade prop |

### SidebarContent

Element attributes and children.

### SidebarFooter

Element attributes and children.

### SidebarGroup

Element attributes and children.

### SidebarGroupAction

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### SidebarGroupContent

Element attributes and children.

### SidebarGroupLabel

Element attributes and children.

### SidebarHeader

Element attributes and children.

### SidebarInset

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |
| scrollable | boolean |  | Kept for compatibility. Since 1.5.0 the inset is always the shell's vertical scroll region, so this has no effect. For a fixed header with only the body scrolling, nest a scroll region inside the inset (see the App shell story). | Compound child. See its parent configuration or slot. |

### SidebarMenu

Element attributes and children.

### SidebarMenuAction

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |
| showOnHover | boolean |  | Reveal the action only on row hover/focus (CSS-driven). | Compound child. See its parent configuration or slot. |

### SidebarMenuBadge

Element attributes and children.

### SidebarMenuButton

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| size | "sm" &#124; "md" &#124; "lg" | 'md' |  | Compound child. See its parent configuration or slot. |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |
| isActive | boolean |  |  | Compound child. See its parent configuration or slot. |
| tooltip | react.ReactNode |  | Tooltip content shown only when the rail is collapsed (desktop). | Compound child. See its parent configuration or slot. |

### SidebarMenuItem

Element attributes and children.

### SidebarMenuSkeleton

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| showIcon | boolean |  |  | Compound child. See its parent configuration or slot. |

### SidebarMenuSub

Element attributes and children.

### SidebarMenuSubButton

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| size | "sm" &#124; "md" | 'md' |  | Compound child. See its parent configuration or slot. |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |
| isActive | boolean |  |  | Compound child. See its parent configuration or slot. |

### SidebarMenuSubItem

Element attributes and children.

### SidebarProvider

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| defaultOpen | boolean | true | Uncontrolled initial desktop state. Default true (expanded). | Compound child. See its parent configuration or slot. |
| open | boolean |  | Controlled desktop open state. | Compound child. See its parent configuration or slot. |
| onOpenChange | (open: boolean) => void |  |  | Compound child. See its parent configuration or slot. |
| mobileBreakpoint | number | 768 | Viewport width (px) below which the mobile Drawer engages. Default 768. | Compound child. See its parent configuration or slot. |
| keyboardShortcut | boolean | true | Register Cmd/Ctrl+B to toggle. Default true. | Compound child. See its parent configuration or slot. |

### SidebarRail

Element attributes and children.

### SidebarSeparator

Element attributes and children.

### SidebarTrigger

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |


<a id="skeleton"></a>

## Skeleton · هيكل تحميل

Feedback · DgaSkeleton · DgaComponent (Custom)

React skeleton placeholder that mimics the shape of loading content: text lines, circles, cards, and inline shapes, with a shimmer that respects reduced motion.

عنصر نائب في React يحاكي شكل المحتوى أثناء التحميل: أسطر نص ودوائر وبطاقات وأشكال مضمنة، بلمعان يحترم تفضيل تقليل الحركة.

Skeleton is `aria-hidden`, so it is invisible to screen readers. Mark the loading surface with `aria-busy="true"` and announce completion through a live region when the content arrives.

The shimmer animation is disabled when the user prefers reduced motion.

Dependencies ../../utils/cn, class-variance-authority

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion 1.6s ease-in-out infinite alternate ddga-skeleton-shimmer, none

Tokens --ddga-gray-200, --ddga-gray-300, --ddga-gray-400, --ddga-radius-full, --ddga-radius-lg, --ddga-radius-md, --ddga-radius-sm

[PHP and Blade examples](examples.md#skeleton) · [View](../resources/views/components/skeleton.blade.php) · [Class](../src/Components/DgaSkeleton.php)

Declared Blade inputs shape, animation, width, height

### Skeleton

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| shape | "circle" &#124; "text" &#124; "square" &#124; "rectangle" | 'text' |  | Blade prop |
| animation | "none" &#124; "shimmer" | 'shimmer' |  | Blade prop |
| width | string &#124; number |  | Inline width override (any valid CSS length, e.g. `"60%"`, `200`, `"4rem"`). Defaults: `text` → `100%`; `rectangle` → `100%`; `circle`/`square` → `40px`. | Blade prop |
| height | string &#124; number |  | Inline height override. Defaults: `text` → `1em` (tracks line-height, ≈ SDGA Line 22/14); `rectangle` → `40px` (= SDGA Large); `circle`/`square` → matches `width` (aspect-ratio 1). | Blade prop |


<a id="slideout-menu"></a>

## SlideoutMenu · قائمة منزلقة

Overlays · DgaSlideoutMenu · DgaComponent (Custom)

React slide-in navigation panel with a header, grouped items, current-page links, and a footer, using real nav and list semantics. Side flips in RTL.

لوحة تنقل منزلقة في React برأس وعناصر مجمعة وروابط الصفحة الحالية وتذييل، بدلالات nav وقوائم حقيقية. ينعكس الجانب في الاتجاه من اليمين إلى اليسار.

The panel renders a `<nav>` with a real list of links, so screen readers expose it as a navigation landmark. The current page is marked with `aria-current="page"`, and separators use `role="separator"`.

The close button and trigger have accessible names, and the panel opens from the inline start so it matches the reading direction.

Dependencies ../../internal/default-labels, ../../internal/icons, ../../internal/nested-layer, ../../providers/DgaContext, ../../utils/cn, class-variance-authority, radix-ui, react

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion transform .15s, none

Tokens --ddga-alpha-white-10, --ddga-color-background, --ddga-color-input, --ddga-color-muted, --ddga-font-size-base, --ddga-font-size-xs, --ddga-font-weight-bold, --ddga-font-weight-regular, --ddga-font-weight-semibold, --ddga-gray-100, --ddga-gray-200, --ddga-gray-300, --ddga-gray-50, --ddga-gray-700, --ddga-gray-800, --ddga-radius-full, --ddga-radius-sm, --ddga-sa-400, --ddga-sa-50, --ddga-space-1, --ddga-space-10, --ddga-space-2, --ddga-space-3, --ddga-space-4, --ddga-text-brand, --ddga-text-primary, --ddga-text-tertiary, --ddga-z-modal, --ddga-z-overlay

[PHP and Blade examples](examples.md#slideout-menu) · [View](../resources/views/components/slideout-menu.blade.php) · [Class](../src/Components/DgaSlideoutMenu.php)

Declared Blade inputs items, side, background, modal, trigger, title, description, icon, footer, showCloseButton, closeLabel, open, defaultOpen, sidebarButton, headerButton, disabled, id

### SlideoutMenu

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| children | ReactNode |  |  | Slot or schema |
| open | boolean |  |  | Blade prop |
| defaultOpen | boolean |  |  | Blade prop |
| onOpenChange | (open: boolean) => void |  |  | DOM event `dga-open-change` |
| modal | boolean |  |  | [Modal behavior](overlays.md) · modal() |

### SlideoutMenuBody

Element attributes and children.

### SlideoutMenuClose

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### SlideoutMenuContent

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| side | "start" &#124; "end" | 'start' |  | Compound child. See its parent configuration or slot. |
| background | "white" &#124; "gray" | 'gray' |  | Compound child. See its parent configuration or slot. |
| forceMount | true |  | Used to force mounting when more control is needed. Useful when controlling animation with React animation libraries. | Compound child. See its parent configuration or slot. |
| onOpenAutoFocus | (event: Event) => void |  | Event handler called when auto-focusing on open. Can be prevented. | Compound child. See its parent configuration or slot. |
| onCloseAutoFocus | (event: Event) => void |  | Event handler called when auto-focusing on close. Can be prevented. | Compound child. See its parent configuration or slot. |
| deferPointerDownOutside | boolean |  | When `true`, a `'pointerdown'` event outside of the layered element will wait for the interaction's click event before dispatching, allowing third-party code to stop propagation of later events and cancel dismissal. | Compound child. See its parent configuration or slot. |
| onEscapeKeyDown | (event: KeyboardEvent) => void |  | Event handler called when the escape key is down. Can be prevented. | Compound child. See its parent configuration or slot. |
| onPointerDownOutside | (event: PointerDownOutsideEvent) => void |  | Event handler called when the a `pointerdown` event happens outside of the `DismissableLayer`. Can be prevented. | Compound child. See its parent configuration or slot. |
| onFocusOutside | (event: FocusOutsideEvent) => void |  | Event handler called when the focus moves outside of the `DismissableLayer`. Can be prevented. | Compound child. See its parent configuration or slot. |
| onInteractOutside | (event: PointerDownOutsideEvent &#124; FocusOutsideEvent) => void |  | Event handler called when an interaction happens outside the `DismissableLayer`. Specifically, when a `pointerdown` event happens outside or focus moves outside of it. Can be prevented. | Compound child. See its parent configuration or slot. |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### SlideoutMenuDescription

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### SlideoutMenuFooter

Element attributes and children.

### SlideoutMenuGroup

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| label | react.ReactNode |  | Section heading rendered above the list (SDGA "Group Label"). | Compound child. See its parent configuration or slot. |

### SlideoutMenuHeader

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| icon | react.ReactNode |  | Optional featured icon, shown in a 32px brand-tinted disc before the title. | Compound child. See its parent configuration or slot. |
| showCloseButton | boolean | true | Render the close (X) button. Defaults to `true`. | Compound child. See its parent configuration or slot. |
| closeLabel | string |  | Localized aria-label for the close button. Defaults to `"Close"`, or `"إغلاق"` when the DgaProvider locale is Arabic. | Compound child. See its parent configuration or slot. |

### SlideoutMenuItem

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  | Render as the child element (e.g. an `&lt;a>` or router `&lt;Link>`). | React composition or ref. Use a slot or template reference. |
| icon | react.ReactNode |  | Leading 24px icon. | Compound child. See its parent configuration or slot. |
| trailing | react.ReactNode |  | Trailing slot - counter text, an icon button, a check, a `Tag`, etc. | Compound child. See its parent configuration or slot. |
| active | boolean |  | Marks the current page - sets `aria-current="page"` and the active style. | Compound child. See its parent configuration or slot. |
| level | 1 &#124; 2 | 1 | SDGA Nav Drawer level: `2` indents the row under its parent (40px). Defaults to `1`. | Compound child. See its parent configuration or slot. |
| expanded | boolean |  | SDGA Nav Drawer "Parent (Sub-menu)": renders a rotating chevron in the trailing slot and sets `aria-expanded`. Render the level-2 rows after this item while it is expanded. | Compound child. See its parent configuration or slot. |

### SlideoutMenuSeparator

Element attributes and children.

### SlideoutMenuTitle

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |

### SlideoutMenuTrigger

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |


<a id="slider"></a>

## Slider · شريط تمرير

Form inputs · DgaSlider · Slider (Extension)

Accessible React slider for a single value or a two-thumb range, with a live readout, custom formatting, sizes, and field wiring. Keyboard and RTL ready.

شريط تمرير متاح الوصول في React لقيمة واحدة أو نطاق بمقبضين، مع عرض حي للقيمة وتنسيق مخصص وأحجام وربط للحقل. يعمل بلوحة المفاتيح وفي الاتجاه من اليمين إلى اليسار.

Each thumb is a `slider` role with the current value exposed and `aria-valuetext` from `formatValue`, so a screen reader hears "25 percent" rather than a raw number. Arrow keys move by `step`, Page Up and Page Down move faster, and Home and End jump to the limits.

Name multiple thumbs with `thumbLabels`. The track flips in RTL so the arrow keys still feel natural.

Dependencies ../../field, ../../utils/cn, class-variance-authority, radix-ui, react

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion box-shadow .15s, none

Tokens --ddga-color-background, --ddga-color-error, --ddga-color-muted, --ddga-color-primary, --ddga-color-ring, --ddga-font-size-base, --ddga-font-size-sm, --ddga-font-size-xs, --ddga-font-weight-regular, --ddga-gray-700, --ddga-radius-full, --ddga-radius-sm, --ddga-slider-rail, --ddga-slider-thumb, --ddga-space-1, --ddga-space-2, --ddga-space-3, --ddga-space-4, --ddga-success-700, --ddga-text-primary

[PHP and Blade examples](examples.md#slider) · [View](../resources/views/components/slider.blade.php) · [Class](../src/Components/DgaSlider.php)

Declared Blade inputs id, name, label, helperText, error, errorMessage, disabled, required, readOnly, value, defaultValue, min, max, step, size, showValue, thumbLabels, form, labelledBy, minDifference, maxDifference, minStepsBetweenThumbs, preserveThumbOrder, thumbAlignment, formatValue, orientation, inverted, dir

### Slider

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| value | SliderValue |  | Controlled value. `number` → single thumb, `number[]` → one thumb each. | Blade prop |
| defaultValue | SliderValue |  | Uncontrolled initial value. Defaults to a single thumb at `min`. | Blade prop |
| onValueChange | (value: SliderValue) => void |  | Fires continuously while dragging. Shape mirrors `value`/`defaultValue`. | DOM event `dga-change` |
| onValueCommit | (value: SliderValue) => void |  | Fires once on release (pointer up / keyboard commit). | DOM event `dga-commit` |
| label | react.ReactNode |  | Visible field label, associated to the thumb(s) via `aria-labelledby`. | Blade prop |
| helperText | react.ReactNode |  | Hint shown below the field. Hidden while an error message is showing. | Blade prop |
| errorMessage | react.ReactNode |  | Message shown below the field when `error` is true. | Blade prop |
| error | boolean |  | Marks the field invalid: sets `aria-invalid` and error styling. | Blade prop |
| size | "sm" &#124; "md" |  | Control size. Scales rail, thumb, label, and helper text. Defaults to `md`. | Blade prop |
| showValue | boolean | false | Render the current value(s) as text beside the label. | Blade prop |
| formatValue | (value: number) => string |  | Formats each value for `showValue` and the thumb's `aria-valuetext` (e.g. percentages or currency). | Blade prop |
| thumbLabels | [string, string] |  | Accessible names for the two range thumbs. Ignored for single thumbs. Defaults to `['Minimum', 'Maximum']`. | Blade prop |
| name | string |  |  | Blade prop |
| disabled | boolean |  |  | Blade prop |
| orientation | Orientation |  |  | Blade prop |
| dir | Direction |  |  | Blade prop |
| min | number | 0 |  | Blade prop |
| max | number | 100 |  | Blade prop |
| step | number |  |  | Blade prop |
| minStepsBetweenThumbs | number |  |  | Blade prop |
| preserveThumbOrder | boolean | false | When `true`, thumbs keep their relative order and won't cross over one another while dragging. Each thumb is constrained to the values of its neighbors instead of swapping positions when dragged past them. | [Thumb crossing](commands-and-sliders.md) · preserveThumbOrder() |
| inverted | boolean |  |  | Blade prop |
| thumbAlignment | ThumbAlignment | 'edge-proportional' | How thumbs are positioned at the slider's edges and how they follow the pointer while dragging.  - `'edge-proportional'`: Thumbs stop at the slider's edges, staying within   its bounds. The value is proportional to the pointer's position along the   whole slider, so pressing 25% of the way along always sets 25% of the   range, regardless of thumb size or where a thumb was grabbed. To stay   within bounds, a dragged thumb moves slightly less than the pointer. - `'edge'`: Thumbs stop at the slider's edges, staying within its bounds.   Pressing the track moves a thumb's center to the pointer, and a dragged   thumb keeps the point where it was grabbed under the pointer. - `'center'`: Thumbs are centered on the slider's edges at the minimum and   maximum values, extending past them. | [Thumb alignment](commands-and-sliders.md) · thumbAlignment() |
| form | string |  |  | Blade prop |


<a id="spinner"></a>

## Spinner · مؤشر تحميل

Feedback · DgaSpinner · DgaComponent (Custom)

React indeterminate loading spinner that follows the current text size and color, with sizes, tones, and an accessible label by default.

مؤشر تحميل غير محدد في React يتبع حجم النص ولونه الحاليين، بأحجام ودرجات وتسمية متاحة افتراضياً.

Spinner announces "Loading" by default through `aria-label`; pass your own label to say what is loading. Inside a control that already has a label, pass `aria-hidden="true"` to avoid a double announcement.

Pair the spinner with `aria-busy="true"` on the region that is loading so the state is exposed to assistive technology.

Dependencies ../../internal/default-labels, ../../utils/cn, class-variance-authority

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion .6s linear infinite ddga-spin

Tokens --ddga-alpha-white-30, --ddga-color-muted, --ddga-color-primary, --ddga-text-primary

[PHP and Blade examples](examples.md#spinner) · [View](../resources/views/components/spinner.blade.php) · [Class](../src/Components/DgaSpinner.php)

Declared Blade inputs size, tone, label

### Spinner

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| size | "sm" &#124; "md" &#124; "lg" &#124; "xl" |  |  | Blade prop |
| tone | "primary" &#124; "onColor" &#124; "neutral" |  |  | Blade prop |
| aria-label | string |  | Defines a string value that labels the current element. Accessible label announced by screen readers. Defaults to "Loading". Pass `aria-hidden="true"` (e.g. inside a Button that already has its own label) to suppress. | HTML attribute. Check target element. |


<a id="status-tag"></a>

## StatusTag · وسم الحالة

Data display · DgaStatusTag · DgaComponent (Custom)

React status pill with a colored dot and label for request and process states: success, warning, error, info, and neutral tones in filled or subtle styles.

حبة حالة في React بنقطة ملونة وتسمية لحالات الطلبات والإجراءات: نجاح وتحذير وخطأ ومعلومة ومحايد، بأنماط معبأة أو خفيفة.

The state is carried by the text. The colored dot is decorative and `aria-hidden`, so meaning never depends on color alone.

Tones are chosen to meet contrast in both fills and both themes. Keep labels short and identical in every table and card that shows the same state.

Dependencies ../../utils/cn, class-variance-authority

Media (forced-colors:active)

Motion none declared

Tokens --ddga-alpha-white-10, --ddga-alpha-white-60, --ddga-error-200, --ddga-error-50, --ddga-error-600, --ddga-error-800, --ddga-font-size-2xs, --ddga-font-size-base, --ddga-font-size-xs, --ddga-font-weight-medium, --ddga-font-weight-semibold, --ddga-gray-200, --ddga-gray-50, --ddga-gray-600, --ddga-gray-800, --ddga-info-200, --ddga-info-50, --ddga-info-600, --ddga-info-800, --ddga-radius-full, --ddga-space-2, --ddga-space-4, --ddga-status-tag-dot, --ddga-success-200, --ddga-success-50, --ddga-success-700, --ddga-success-800, --ddga-warning-200, --ddga-warning-50, --ddga-warning-700, --ddga-warning-800

[PHP and Blade examples](examples.md#status-tag) · [View](../resources/views/components/status-tag.blade.php) · [Class](../src/Components/DgaStatusTag.php)

Declared Blade inputs tone, status, size, label

### StatusTag

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| tone | "error" &#124; "neutral" &#124; "success" &#124; "warning" &#124; "info" | 'neutral' |  | Blade prop |
| status | "ghost" &#124; "subtle" &#124; "inverted" | 'subtle' |  | Blade prop |
| size | "sm" &#124; "md" &#124; "lg" | 'md' |  | Blade prop |


<a id="structured-list"></a>

## StructuredList · قائمة منظمة

Data display · DgaStructuredList · DgaTable (Custom)

Lightweight React structured list for header and text rows, with selectable rows, compact density, and no sorting overhead. Renders a real table.

قائمة منظمة خفيفة في React لصفوف الترويسة والنص، مع صفوف قابلة للاختيار وكثافة مضغوطة ودون عبء الفرز. تعرض جدولاً حقيقياً.

The list renders a native `<table>` with header cells, so columns are announced with each value. Selectable rows expose `role="checkbox"` with the checked state and toggle on click or Space.

Give the table an `aria-label` that names the data set.

Dependencies ../../utils/cn, ../Checkbox, class-variance-authority, react

Media (forced-colors:active)

Motion background-color .12s

Tokens --ddga-color-background, --ddga-color-card, --ddga-color-input, --ddga-color-muted-foreground, --ddga-font-size-base, --ddga-font-size-xs, --ddga-font-weight-medium, --ddga-font-weight-regular, --ddga-gray-200, --ddga-gray-400, --ddga-gray-50, --ddga-gray-700, --ddga-radius-md, --ddga-sl-divider, --ddga-space-2, --ddga-space-4, --ddga-text-primary, --ddga-text-secondary

[PHP and Blade examples](examples.md#structured-list) · [View](../resources/views/components/structured-list.blade.php) · [Class](../src/Components/DgaStructuredList.php)

Declared Blade inputs columns, rows, caption, selectable, selected, footer, emptyMessage, compact, contained, rowDivider, colDivider

### StructuredList

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| compact | boolean |  |  | Blade prop |
| contained | boolean |  |  | Blade prop |
| rowDivider | boolean | true |  | Blade prop |
| colDivider | boolean | true |  | Blade prop |
| selectable | boolean |  |  | Blade prop |

### StructuredListBody

Element attributes and children.

### StructuredListCell

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| align | Align |  |  | Compound child. See its parent configuration or slot. |
| __control | react.ReactNode |  |  | Compound child. See its parent configuration or slot. |

### StructuredListHead

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| align | Align |  |  | Compound child. See its parent configuration or slot. |

### StructuredListHeader

Element attributes and children.

### StructuredListRow

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| selected | boolean |  | Selected state of a `selectable` row (controlled). Drives the row's auto-rendered checkbox + `data-state="selected"`. | Compound child. See its parent configuration or slot. |
| onSelectedChange | (selected: boolean) => void |  | Fired when a `selectable` row toggles - by its checkbox, a click anywhere on the row, or keyboard on the checkbox. | Compound child. See its parent configuration or slot. |
| disabled | boolean |  | Visually + interactively mutes the row and its checkbox. | Compound child. See its parent configuration or slot. |
| selectionLabel | string |  | Accessible name for a `selectable` row's auto-rendered checkbox. | Compound child. See its parent configuration or slot. |


<a id="switch"></a>

## Switch · مفتاح تبديل

Form inputs · DgaSwitch · Toggle (Extension)

Accessible React switch for a single binary setting that applies immediately, with label, helper text, and states. Built on Radix and mirrored in RTL.

مفتاح تبديل متاح الوصول في React لإعداد ثنائي واحد يسري فوراً، مع تسمية ونص مساعد وحالات. مبني على Radix ومعكوس في الاتجاه من اليمين إلى اليسار.

Switch exposes `role="switch"` with `aria-checked`, so screen readers announce it as a switch and read its state. Space toggles it, and the label is associated so clicking it works.

The thumb moves along the reading direction, so the on position sits at the inline end in RTL. The thumb position carries the state as well as the color.

Dependencies ../../field, ../../internal/icons, ../../utils/cn, class-variance-authority, radix-ui, react

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion background-color .15s,box-shadow .15s, opacity .15s, translate .15s,background-color .15s, none

Tokens --ddga-color-background, --ddga-color-error, --ddga-color-foreground, --ddga-color-muted, --ddga-color-primary, --ddga-color-primary-active, --ddga-font-size-base, --ddga-font-weight-medium, --ddga-gray-100, --ddga-gray-200, --ddga-gray-300, --ddga-gray-400, --ddga-gray-500, --ddga-gray-600, --ddga-gray-700, --ddga-gray-800, --ddga-gray-950, --ddga-radius-full, --ddga-radius-xs, --ddga-sa-800, --ddga-shadow-sm, --ddga-space-2, --ddga-space-4, --ddga-switch-off, --ddga-switch-on, --ddga-switch-ring, --ddga-text-error, --ddga-text-primary, --ddga-text-tertiary

[PHP and Blade examples](examples.md#switch) · [View](../resources/views/components/switch.blade.php) · [Class](../src/Components/DgaSwitch.php)

Declared Blade inputs id, name, label, helperText, error, errorMessage, disabled, required, readOnly, value, defaultChecked, checked, checkIcon, labelPosition

### Switch

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| label | react.ReactNode |  | Visible label, sits beside the track, associated via `htmlFor`/`id`. | Blade prop |
| helperText | react.ReactNode |  | Hint shown below the row. Hidden while an error message is showing. | Blade prop |
| errorMessage | react.ReactNode |  | Message shown below the row when `error` is true. | Blade prop |
| error | boolean |  | Marks the field invalid: sets `aria-invalid` and error styling. | Blade prop |
| checkIcon | boolean |  | Knocks the SDGA check out of the thumb while on (SDGA "Icon"). | Blade prop |
| labelPosition | "start" &#124; "end" | 'end' | `start` puts the label first and the switch at the end of the row (SDGA "Trail switch"). | Blade prop |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |
| checked | boolean |  |  | Blade prop |
| defaultChecked | boolean |  |  | Blade prop |
| required | boolean |  |  | Blade prop |
| onCheckedChange | (checked: boolean) => void |  |  | DOM event `dga-change` |


<a id="table"></a>

## Table · جدول

Data display · DgaTable · DgaComponent (Custom)

Composable React data table with header, body, footer, caption, sortable and filterable headers, selectable rows, sizes, striping, and a sticky header.

جدول بيانات مركب في React برأس وجسم وتذييل وتعليق وترويسات قابلة للفرز والتصفية وصفوف قابلة للاختيار وأحجام وتلوين متناوب للصفوف وترويسة ثابتة.

Table renders a native `<table>`; add a `TableCaption` to name it. The scroll wrapper becomes a focusable `role="region"` when you pass `aria-label`, so keyboard users can scroll wide tables.

Sortable headers expose `aria-sort`, and the toggle buttons announce their state. Selectable rows use real checkboxes with labels.

Dependencies ../../internal/icons, ../../utils/cn, ../../utils/compose-refs, class-variance-authority, radix-ui, react

Media (forced-colors:active)

Motion background-color .12s, background-color .12s,color .12s

Tokens --ddga-color-card, --ddga-color-focus-ring, --ddga-color-input, --ddga-color-muted, --ddga-color-primary, --ddga-color-ring, --ddga-font-size-base, --ddga-font-size-sm, --ddga-font-size-xs, --ddga-font-weight-medium, --ddga-gray-200, --ddga-gray-400, --ddga-gray-50, --ddga-gray-600, --ddga-gray-700, --ddga-gray-800, --ddga-gray-950, --ddga-radius-sm, --ddga-sa-50, --ddga-space-2, --ddga-space-4, --ddga-table-pad-block, --ddga-table-pad-inline, --ddga-table-row-h, --ddga-text-primary, --ddga-text-secondary, --ddga-text-tertiary

[PHP and Blade examples](examples.md#table) · [View](../resources/views/components/table.blade.php) · [Class](../src/Components/DgaTable.php)

Declared Blade inputs columns, rows, caption, size, striped, contained, stickyHeader, maxHeight, selectable, selected, footer, emptyMessage, structured, compact, rowDivider, colDivider

### Table

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| size | "sm" &#124; "md" &#124; "lg" | 'md' |  | Blade prop |
| striped | boolean |  |  | Blade prop |
| contained | boolean |  |  | Blade prop |
| stickyHeader | boolean |  |  | Blade prop |
| aria-label | string |  | Accessible name for the **scroll region** wrapping the table. Strongly recommended: a wide table scrolls horizontally, and a named, focusable region lets keyboard and screen-reader users find and scroll it. When provided, the wrapper becomes `role="region"` `tabindex="0"`; when omitted, it degrades to a plain scroll container and a dev warning fires. Note: this names the region, not the `&lt;table>` - use `&lt;TableCaption>` for the table's own name. | HTML attribute. Check target element. |
| aria-labelledby | string |  | Accessible name for the scroll region, by id reference. See `aria-label`. | HTML attribute. Check target element. |
| maxHeight | string &#124; number |  | Caps the scroll region's block-size (number → px) so the body scrolls vertically within it. **Required for `stickyHeader` to engage** - sticky needs a height-constrained, scrollable ancestor; without it the region grows to content height and the header has nothing to stick to. | Blade prop |

### TableBody

Element attributes and children.

### TableCaption

Element attributes and children.

### TableCell

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| align | "center" &#124; "start" &#124; "end" |  |  | Compound child. See its parent configuration or slot. |

### TableFooter

Element attributes and children.

### TableHead

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| align | "center" &#124; "start" &#124; "end" |  |  | Compound child. See its parent configuration or slot. |
| sortable | boolean |  | Renders the column as sortable: wraps content in a button and sets `aria-sort`. Sort *logic* is the consumer's - wire `onClick`. | Compound child. See its parent configuration or slot. |
| sortDirection | false &#124; "desc" &#124; "asc" | false | Current sort direction, or `false` when unsorted. | Compound child. See its parent configuration or slot. |
| sortLabel | string |  | Visually-hidden, **caller-localized** cue appended to the sort button's accessible name (e.g. "activate to sort ascending"). `aria-sort` already conveys state, but a focused button otherwise announces only its column label; this adds the action cue. Kept as a prop (not hard-coded text) so the design system stays language-neutral - pass Arabic in RTL. Only used when `sortable`. Typed `string` (not `ReactNode`) so interactive content can't be hidden into a keyboard-reachable, invisible trap. | Compound child. See its parent configuration or slot. |
| filterable | boolean |  | Renders the column's filter toggle: an icon-only funnel button sharing the sort icon-box treatment, with `aria-pressed`. Filter *logic* is the consumer's - wire `onClick`. Takes precedence over `sortable`. | Compound child. See its parent configuration or slot. |
| filterActive | boolean | false | Whether the filter is currently applied - drives `aria-pressed` and the active (filled) icon-box. | Compound child. See its parent configuration or slot. |
| filterLabel | string |  | Visually-hidden, **caller-localized** name for the icon-only filter button (e.g. "Filter"). Required with `filterable` so the toggle has an accessible name; a dev warning fires when missing. | Compound child. See its parent configuration or slot. |
| onClick | react.MouseEventHandler&lt;HTMLButtonElement> |  | Click handler bound to the sort/filter button (only rendered when `sortable` or `filterable`). | Compound child. See its parent configuration or slot. |
| disabled | boolean |  | Disables the sort/filter button (renders the SDGA Disabled icon-box state). | Compound child. See its parent configuration or slot. |

### TableHeader

Element attributes and children.

### TableRow

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| selected | boolean |  | Visually highlights the row and sets `data-state="selected"`. Selection semantics for assistive tech come from a checkbox in the cell (see the DataTable recipe), not from the row. | Compound child. See its parent configuration or slot. |

### TableRowLink

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  | Render your router link (`&lt;Link href>`) as the row link via Radix Slot. | React composition or ref. Use a slot or template reference. |


<a id="tabs"></a>

## Tabs · تبويبات

Navigation · DgaTabs · Tabs (Extension)

Accessible React tabs built on Radix with a roving tablist, icons, full-width and flush styles, overflow handling, and Arabic labels. Arrow keys move between tabs.

تبويبات متاحة الوصول في React مبنية على Radix بقائمة تبويب متنقلة وأيقونات وأنماط بعرض كامل ومسطحة ومعالجة للفائض وتسميات عربية. تنقل مفاتيح الأسهم التركيز بين التبويبات.

Tabs follow the tabs pattern: `role="tablist"`, `role="tab"`, and `role="tabpanel"` with the selected tab exposed. The arrow keys move focus between tabs, Home and End jump to the ends, and the arrow keys follow the reading direction in RTL.

Give the list an `aria-label`. Overflowing tabs move into a "More" menu whose label you control with `moreLabel`.

Dependencies ../../internal/icons, ../../utils/cn, ../DropdownMenu/DropdownMenu, class-variance-authority, radix-ui, react

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion color .15s,background-color .15s,box-shadow .15s, color .15s,background-color .15s, none

Tokens --ddga-color-background, --ddga-color-border, --ddga-color-input, --ddga-color-muted, --ddga-color-primary, --ddga-color-ring, --ddga-font-size-base, --ddga-font-size-sm, --ddga-gray-400, --ddga-gray-700, --ddga-radius-full, --ddga-radius-sm, --ddga-radius-xs, --ddga-space-0-5, --ddga-space-1, --ddga-space-1-5, --ddga-space-2, --ddga-space-3, --ddga-space-4, --ddga-tabs-indicator-thickness, --ddga-tabs-pad-inline, --ddga-text-primary, --ddga-text-secondary

[PHP and Blade examples](examples.md#tabs) · [View](../resources/views/components/tabs.blade.php) · [Class](../src/Components/DgaTabs.php)

Declared Blade inputs id, items, value, defaultValue, orientation, size, fullWidth, flush, overflow, moreLabel, disabled, label, activationMode

### Tabs

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| size | "sm" &#124; "md" &#124; "lg" | 'md' |  | Blade prop |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |
| value | string |  | The value for the selected tab, if controlled | Blade prop |
| defaultValue | string |  | The value of the tab to select by default, if uncontrolled | Blade prop |
| onValueChange | (value: string) => void |  | A function called when a new tab is selected | DOM event `dga-change` |
| orientation | Orientation | horizontal | The orientation the tabs are layed out. Mainly so arrow navigation is done accordingly (left & right vs. up & down) | Blade prop |
| dir | Direction |  | The direction of navigation between toolbar items. | HTML attribute. Check target element. |
| activationMode | ActivationMode | automatic | Whether a tab is activated automatically or manually. | Blade prop |

### TabsContent

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |
| value * | string |  |  | Compound child. See its parent configuration or slot. |
| forceMount | true |  | Used to force mounting when more control is needed. Useful when controlling animation with React animation libraries. | Compound child. See its parent configuration or slot. |

### TabsList

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| fullWidth | boolean |  |  | Compound child. See its parent configuration or slot. |
| flush | boolean |  |  | Compound child. See its parent configuration or slot. |
| overflow | boolean |  | Collapse tabs that don't fit into a trailing "More" overflow menu (SDGA "More Tab"). Horizontal lists only - the list fills its container's inline size and pushes the overflow trigger to the trailing edge. | Compound child. See its parent configuration or slot. |
| moreLabel | string | 'More tabs' | Accessible name for the overflow trigger when `overflow` is set. | Compound child. See its parent configuration or slot. |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |
| loop | boolean |  |  | Compound child. See its parent configuration or slot. |

### TabsTrigger

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| startIcon | react.ReactNode |  | Leading icon, rendered before the label in a decorative (`aria-hidden`) wrapper. Ignored when `asChild` is set - compose icons inside your own element in that mode. | Compound child. See its parent configuration or slot. |
| endIcon | react.ReactNode |  | Trailing icon (e.g. a count/badge glyph). Same rules as `startIcon`. | Compound child. See its parent configuration or slot. |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |
| value * | string |  |  | Compound child. See its parent configuration or slot. |


<a id="tag"></a>

## Tag · وسم

Data display · DgaTag · DgaComponent (Custom)

Compact React tag for categories and keywords, in the SDGA tone set, three sizes, with icons and a dismissible mode. RTL ready.

وسم مضغوط في React للفئات والكلمات المفتاحية، بمجموعة درجات SDGA وثلاثة أحجام وأيقونات ووضع قابل للإزالة. جاهز للاتجاه العربي.

Tag is text, so it is read as part of the content. Icons are `aria-hidden`; the label must carry the meaning.

The dismiss button has an accessible name that includes the tag text, and the tone colors meet contrast requirements in light and dark mode.

Dependencies ../../internal/default-labels, ../../internal/icons, ../../utils/cn, class-variance-authority, radix-ui, react

Media (forced-colors:active)

Motion none declared

Tokens --ddga-alpha-white-10, --ddga-alpha-white-20, --ddga-alpha-white-60, --ddga-color-border, --ddga-color-destructive, --ddga-color-destructive-foreground, --ddga-color-foreground, --ddga-color-info, --ddga-color-info-foreground, --ddga-color-primary, --ddga-color-primary-foreground, --ddga-color-ring, --ddga-color-secondary, --ddga-color-secondary-foreground, --ddga-color-success-foreground, --ddga-color-warning-foreground, --ddga-error-200, --ddga-error-50, --ddga-error-700, --ddga-error-800, --ddga-font-size-2xs, --ddga-font-size-base, --ddga-font-size-xs, --ddga-font-weight-medium, --ddga-font-weight-semibold, --ddga-gray-100, --ddga-gray-200, --ddga-gray-50, --ddga-gray-600, --ddga-gray-700, --ddga-gray-800, --ddga-info-200, --ddga-info-50, --ddga-info-700, --ddga-info-800, --ddga-radius-full, --ddga-radius-sm, --ddga-sa-200, --ddga-sa-50, --ddga-sa-700, --ddga-sa-800, --ddga-space-1, --ddga-space-2, --ddga-space-3, --ddga-success-200, --ddga-success-50, --ddga-success-700, --ddga-success-800, --ddga-warning-200, --ddga-warning-50, --ddga-warning-700, --ddga-warning-800

[PHP and Blade examples](examples.md#tag) · [View](../resources/views/components/tag.blade.php) · [Class](../src/Components/DgaTag.php)

Declared Blade inputs variant, color, size, shape, iconOnly, outlined, dismissible, open, closeLabel, startIcon, endIcon, label

### Tag

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| variant | "primary" &#124; "secondary" &#124; "outline" &#124; "destructive" &#124; "destructive-subtle" &#124; "default" &#124; "success" &#124; "warning" &#124; "info" &#124; "primary-subtle" &#124; "secondary-subtle" &#124; "success-subtle" &#124; "warning-subtle" &#124; "info-subtle" &#124; "on-color" | 'default' |  | Blade prop |
| size | "sm" &#124; "md" &#124; "lg" | 'md' |  | Blade prop |
| shape | "pill" &#124; "squared" | 'pill' |  | Blade prop |
| iconOnly | boolean |  |  | Blade prop |
| outlined | boolean |  |  | Blade prop |
| asChild | boolean |  | Render as the single child element instead of a `&lt;span>` (see Button). | React composition or ref. Use a slot or template reference. |
| startIcon | react.ReactNode |  | Icon rendered before the tag text. Sized to the tag font (0.875em). | Blade prop |
| endIcon | react.ReactNode |  | Icon rendered after the tag text. Sized to the tag font (0.875em). | Blade prop |
| dismissible | boolean |  | Render a trailing close button - turns the tag into the DGA "tag/chip" pattern. Uncontrolled by default: the tag hides itself when the close button is clicked. Pass `open` to control visibility yourself.  Not combinable with `asChild` - the consumer's slotted element (usually an `&lt;a>`) would end up with an interactive `&lt;button>` inside it, which is invalid HTML. In that combo the close button is suppressed and a dev warning is logged. | Blade prop |
| open | boolean |  | Controlled visibility. When provided, `onDismiss` becomes the only signal. | Blade prop |
| onDismiss | () => void |  | Fires when the close button is clicked, in both controlled and uncontrolled mode. | DOM event `dga-dismiss` |
| closeLabel | string |  | Accessible label on the close button. Defaults to `"Dismiss"`, or `"إزالة"` when the DgaProvider locale is Arabic. | Blade prop |


<a id="tag-input"></a>

## TagInput · حقل الوسوم

Form inputs · DgaTagInput · TagsInput (Extension)

React tag input that commits typed text as removable chips, with validation, a maximum count, de-duplication, and field wiring. Keyboard and Arabic ready.

حقل وسوم في React يحول النص المكتوب إلى شرائح قابلة للإزالة، مع تحقق وحد أقصى ومنع التكرار وربط للحقل. يعمل بلوحة المفاتيح وبالعربية.

The chips render as a list, so screen readers hear how many values exist and can move through them. Enter or a comma commits a value and Backspace removes the last one, and a live region announces additions and removals.

The field label, helper text, and error are wired like TextInput. Each remove button carries the tag name in its accessible label.

Dependencies ../../field, ../../hooks/useFormReset, ../../utils/cn, ../Tag, class-variance-authority, react

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion border-color .15s,box-shadow .15s, none

Tokens --ddga-color-background, --ddga-color-error, --ddga-color-input, --ddga-color-muted, --ddga-color-ring, --ddga-font-size-base, --ddga-font-size-lg, --ddga-font-size-sm, --ddga-font-weight-medium, --ddga-radius-sm, --ddga-space-1, --ddga-space-2, --ddga-space-3, --ddga-text-error, --ddga-text-placeholder, --ddga-text-primary

[PHP and Blade examples](examples.md#tag-input) · [View](../resources/views/components/tag-input.blade.php) · [Class](../src/Components/DgaTagInput.php)

Declared Blade inputs id, name, label, helperText, error, errorMessage, disabled, required, readOnly, value, defaultValue, max, allowDuplicates, caseSensitive, delimiters, validate, validationKey, chipVariant, size, placeholder, removeLabel, formatAnnouncement

### TagInput

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| size | "sm" &#124; "md" &#124; "lg" | 'md' |  | Blade prop |
| name | string |  | Submits each tag as its own `FormData` entry under this exact name, in order, like a native `&lt;select multiple>`: read them with `getAll(name)`. For PHP and Laravel arrays, pass `name="tags[]"`. No tags submits nothing, and the uncommitted draft text is never submitted. | Blade prop |
| value | string[] |  | Controlled tag list. | Blade prop |
| defaultValue | string[] |  | Uncontrolled initial tag list. | Blade prop |
| onChange | (tags: string[]) => void |  | Fires with the full accepted tag set after every add/remove. | DOM event `dga-change` |
| label | react.ReactNode |  | Visible field label, associated to the text input. | Blade prop |
| helperText | react.ReactNode |  | Hint shown below the field. Hidden while an error message is showing. | Blade prop |
| errorMessage | react.ReactNode |  | Message shown below the field when invalid. | Blade prop |
| error | boolean |  | Marks the field invalid: sets `aria-invalid` and error styling. | Blade prop |
| max | number |  | Caps the number of tags. Adds beyond the cap are no-ops. | Blade prop |
| allowDuplicates | boolean | false | Allow the same tag more than once. Off → duplicates are rejected. | Blade prop |
| caseSensitive | boolean | false | Make duplicate detection case-sensitive. Default: case-insensitive. | Blade prop |
| validate | (tag: string, tags: string[]) => boolean |  | Consumer gate run on each candidate tag. Return false to reject (draft kept). | [Candidate validator](notifications-and-tags.md) · validate() |
| delimiters | string[] |  | Characters that commit the draft and split a paste. Newline always splits a paste. | Blade prop |
| chipVariant | "primary" &#124; "secondary" &#124; "outline" &#124; "destructive" &#124; "destructive-subtle" &#124; "default" &#124; "success" &#124; "warning" &#124; "info" &#124; "primary-subtle" &#124; "secondary-subtle" &#124; "success-subtle" &#124; "warning-subtle" &#124; "info-subtle" &#124; "on-color" | 'secondary' | Tag variant used for the chips. | Blade prop |
| removeLabel | (tag: string) => string |  | Accessible name for each chip's remove button. | Blade prop |
| formatAnnouncement | (tag: string, action: "add" &#124; "remove") => string |  | Live-region text announced on add/remove (screen readers). | Blade prop |


<a id="text-input"></a>

## TextInput · حقل نصي

Form inputs · DgaTextInput · TextInput (Extension)

Accessible single-line React text field with built-in label, helper text, error message, prefix and suffix adornments, and fill styles. Arabic and RTL ready.

حقل نصي أحادي السطر متاح الوصول في React مع تسمية مدمجة ونص مساعد ورسالة خطأ وبادئات ولاحقات وأنماط تعبئة. جاهز للعربية والاتجاه من اليمين إلى اليسار.

The `label` is wired to the input with `htmlFor` and `id`, so clicking it focuses the field and screen readers announce it. `helperText` and `errorMessage` are linked through `aria-describedby`, and `error` sets `aria-invalid`. Required fields announce as required.

Do not use the placeholder as the only label. It disappears on input and fails contrast requirements.

Dependencies ../../field, ../../internal/icons, ../../utils/cn, class-variance-authority, react

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion border-color .15s,box-shadow .15s,background-color .15s, background-color .15s, clip-path .4s ease-out, none

Tokens --ddga-color-background, --ddga-color-border, --ddga-color-input, --ddga-color-muted, --ddga-error-700, --ddga-font-size-base, --ddga-font-size-sm, --ddga-font-weight-regular, --ddga-gray-100, --ddga-gray-200, --ddga-gray-25, --ddga-gray-300, --ddga-gray-400, --ddga-gray-500, --ddga-gray-600, --ddga-gray-700, --ddga-gray-950, --ddga-radius-sm, --ddga-shadow-md, --ddga-space-1, --ddga-space-2, --ddga-space-3, --ddga-space-4, --ddga-text-error, --ddga-text-placeholder, --ddga-text-primary, --ddga-text-secondary, --ddga-text-tertiary

[PHP and Blade examples](examples.md#text-input) · [View](../resources/views/components/text-input.blade.php) · [Class](../src/Components/DgaTextInput.php)

Declared Blade inputs id, name, label, helperText, helperIcon, error, errorMessage, size, variant, startAdornment, endAdornment, type, value, required, disabled, readOnly, placeholder

### TextInput

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| size | "md" &#124; "lg" | 'lg' |  | Blade prop |
| variant | "default" &#124; "filled-lighter" &#124; "filled-darker" | 'default' |  | Blade prop |
| label | react.ReactNode |  | Visible field label, auto-associated to the input via `htmlFor`/`id`. | Blade prop |
| helperText | react.ReactNode |  | Hint shown below the field. Hidden while an error message is showing. | Blade prop |
| helperIcon | react.ReactNode |  | 16px icon before `helperText` (SDGA "Swap Helper Icon"). Defaults to the SDGA help-circle. | Blade prop |
| errorMessage | react.ReactNode |  | Message shown below the field when `error` is true. | Blade prop |
| error | boolean |  | Marks the field invalid: sets `aria-invalid` and error styling. | Blade prop |
| startAdornment | react.ReactNode |  | Content rendered inside the field, before the input (icon, `TextInputAffix`, or short text). Not `aria-hidden` (may be interactive); mark purely-decorative icons `aria-hidden` yourself. | Blade prop |
| endAdornment | react.ReactNode |  | Content rendered inside the field, after the input. Compose a clear button or password-reveal toggle here with `&lt;Button size="icon-sm">`, the 28px in-field icon size that fits without overflow. | Blade prop |

### TextInputAffix

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| variant | "solid" &#124; "subtle" | 'default' | `solid` = the SDGA gray prefix/suffix chip; `subtle` = borderless text. | Compound child. See its parent configuration or slot. |

### TextInputDropdown

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| variant | "solid" &#124; "subtle" | 'default' | `solid` = the SDGA gray dropdown chip; `subtle` = transparent. | Compound child. See its parent configuration or slot. |
| icon | react.ReactNode |  | Leading badge icon (e.g. `&lt;BadgeCheck />`), sized 24/20 to the field. | Compound child. See its parent configuration or slot. |
| selected | boolean |  | Open/selected - paints the SDGA dark `#384250` chip + white text. | Compound child. See its parent configuration or slot. |


<a id="textarea"></a>

## Textarea · منطقة نصية

Form inputs · DgaTextarea · Textarea (Extension)

Accessible multi-line React text field that shares the TextInput label, helper, and error contract, with rows, resize control, and fill styles. RTL ready.

حقل نصي متعدد الأسطر متاح الوصول في React يشارك TextInput عقد التسمية والنص المساعد والخطأ، مع rows والتحكم في تغيير الحجم وأنماط التعبئة.

The label, helper text, and error message use the same wiring as TextInput: `htmlFor` for the label and `aria-describedby` for the messages, with `aria-invalid` on error.

Keep the default height generous, because keyboard users cannot drag the resize handle. Announce character limits in text rather than color.

Dependencies ../../field, ../../internal/icons, ../../utils/cn, class-variance-authority, react

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion border-color .15s,box-shadow .15s,background-color .15s, clip-path .4s ease-out, none

Tokens --ddga-color-background, --ddga-color-border, --ddga-color-input, --ddga-color-muted, --ddga-error-700, --ddga-font-size-base, --ddga-font-size-sm, --ddga-font-weight-regular, --ddga-gray-100, --ddga-gray-25, --ddga-gray-300, --ddga-gray-400, --ddga-gray-500, --ddga-gray-700, --ddga-gray-950, --ddga-radius-sm, --ddga-shadow-md, --ddga-space-1, --ddga-space-2, --ddga-space-3, --ddga-space-4, --ddga-text-error, --ddga-text-placeholder, --ddga-text-primary, --ddga-text-secondary, --ddga-text-tertiary

[PHP and Blade examples](examples.md#textarea) · [View](../resources/views/components/textarea.blade.php) · [Class](../src/Components/DgaTextarea.php)

Declared Blade inputs id, name, label, helperText, helperIcon, placeholder, error, errorMessage, variant, resize, value, required, disabled, readOnly, rows

### Textarea

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| variant | "default" &#124; "filled-lighter" &#124; "filled-darker" | 'default' |  | Blade prop |
| label | react.ReactNode |  | Visible field label, auto-associated to the textarea via `htmlFor`/`id`. | Blade prop |
| helperText | react.ReactNode |  | Hint shown below the field. Hidden while an error message is showing. | Blade prop |
| helperIcon | react.ReactNode |  | 16px icon before `helperText` (SDGA "Swap Icon"). Defaults to the SDGA help-circle. | Blade prop |
| errorMessage | react.ReactNode |  | Message shown below the field when `error` is true. | Blade prop |
| error | boolean |  | Marks the field invalid: sets `aria-invalid` and error styling. | Blade prop |
| resize | "vertical" &#124; "none" | 'vertical' | Vertical resize handle (`none` locks it for fixed layouts). Horizontal/both omitted - they break form layout. | Blade prop |


<a id="timeline"></a>

## Timeline · مخطط زمني

Data display · DgaTimeline · DgaComponent (Custom)

React vertical timeline for order history, request tracking, and activity feeds, with status markers, icons, and avatars. Ordered list semantics.

مخطط زمني عمودي في React لسجل الطلبات وتتبع المعاملات وموجز النشاط، بعلامات حالة وأيقونات وصور رمزية. يستخدم دلالات القائمة المرتبة.

Timeline renders an ordered list, so the number and order of events are announced. Marker status and icons are decorative, so each item's text must state what happened and when.

Keep the newest or oldest first consistently across the product.

Dependencies ../../utils/cn, class-variance-authority

Media (forced-colors:active)

Motion none declared

Tokens --ddga-color-border, --ddga-color-error, --ddga-color-info, --ddga-color-success, --ddga-color-warning, --ddga-font-size-sm, --ddga-font-size-xs, --ddga-radius-full, --ddga-space-1, --ddga-space-2, --ddga-space-3, --ddga-space-4, --ddga-space-5, --ddga-text-primary, --ddga-text-tertiary, --ddga-timeline-dot-size, --ddga-timeline-gap, --ddga-timeline-node-color, --ddga-timeline-node-size, --ddga-timeline-rail-gap

[PHP and Blade examples](examples.md#timeline) · [View](../resources/views/components/timeline.blade.php) · [Class](../src/Components/DgaTimeline.php)

Declared Blade inputs items, orientation, size

### Timeline

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| size | "sm" &#124; "md" | 'md' |  | Blade prop |
| orientation | "vertical" &#124; "horizontal" | 'vertical' |  | Blade prop |

### TimelineContent

Element attributes and children.

### TimelineDescription

Element attributes and children.

### TimelineItem

Element attributes and children.

### TimelineMarker

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| status | "default" &#124; "error" &#124; "success" &#124; "warning" &#124; "info" |  |  | Compound child. See its parent configuration or slot. |

### TimelineTime

Element attributes and children.

### TimelineTitle

Element attributes and children.


<a id="toggle"></a>

## Toggle · زر تبديل

Actions & buttons · DgaToggle · Toggle (Extension)

Two-state React toggle button for toolbars and formatting controls, with variants and sizes. Exposes aria-pressed and supports icon-only use with a label.

زر تبديل ثنائي الحالة في React لأشرطة الأدوات وأدوات التنسيق، بأنماط وأحجام. يعرض aria-pressed ويدعم الاستخدام بأيقونة فقط مع تسمية.

Toggle is a native button that exposes its state through `aria-pressed`, so screen readers announce "pressed" or "not pressed". Space and Enter flip the state.

Icon-only toggles need an `aria-label` that names the control, not the state; the state comes from `aria-pressed`. The pressed state changes the fill as well as the color, so it does not depend on color alone.

Dependencies ../../utils/cn, class-variance-authority, radix-ui

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion background-color .15s,border-color .15s,color .15s, none

Tokens --ddga-color-input, --ddga-color-muted, --ddga-color-primary, --ddga-color-primary-foreground, --ddga-color-primary-hover, --ddga-color-ring, --ddga-font-size-base, --ddga-font-size-lg, --ddga-font-size-sm, --ddga-font-weight-medium, --ddga-radius-sm, --ddga-space-2, --ddga-space-3, --ddga-space-4, --ddga-text-primary

[PHP and Blade examples](examples.md#toggle) · [View](../resources/views/components/toggle.blade.php) · [Class](../src/Components/DgaToggle.php)

Declared Blade inputs variant, size, pressed, defaultPressed, disabled, label

### Toggle

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| variant | "outline" &#124; "default" | 'default' |  | Blade prop |
| size | "sm" &#124; "md" &#124; "lg" | 'md' |  | Blade prop |
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |
| pressed | boolean |  | The controlled state of the toggle. | Blade prop |
| defaultPressed | boolean | false | The state of the toggle when initially rendered. Use `defaultPressed` if you do not need to control the state of the toggle. | Blade prop |
| onPressedChange | (pressed: boolean) => void |  | The callback that fires when the state of the toggle changes. | DOM event `dga-change` |


<a id="tooltip"></a>

## Tooltip · تلميح

Feedback · DgaTooltip · DgaComponent (Custom)

Accessible React tooltip built on Radix that shows on hover and focus, with a HelpIcon trigger, a title and icon variant, and an inverted surface. RTL ready.

تلميح متاح الوصول في React مبني على Radix يظهر عند مرور المؤشر والتركيز، مع مشغل HelpIcon ونمط بعنوان وأيقونة وسطح معكوس. جاهز للاتجاه العربي.

The tooltip opens on hover and on keyboard focus, and Escape closes it. Radix associates the content with the trigger, so screen readers read the hint when the trigger is focused.

The trigger must itself be focusable, so wrap a button or link with `TooltipTrigger asChild`. Keep the text short; tooltips are not for paragraphs.

Dependencies ../../providers/DgaContext, ../../utils/cn, class-variance-authority, radix-ui, react

Media (prefers-reduced-motion:reduce), (forced-colors:active)

Motion none declared

Tokens --ddga-font-size-xs, --ddga-font-weight-regular, --ddga-font-weight-semibold, --ddga-gray-100, --ddga-gray-50, --ddga-gray-700, --ddga-gray-800, --ddga-radius-full, --ddga-radius-sm, --ddga-shadow-lg, --ddga-space-1, --ddga-space-2, --ddga-text-primary, --ddga-tooltip-heading, --ddga-tooltip-paragraph, --ddga-tooltip-surface, --ddga-z-popover

[PHP and Blade examples](examples.md#tooltip) · [View](../resources/views/components/tooltip.blade.php) · [Class](../src/Components/DgaTooltip.php)

Declared Blade inputs id, trigger, label, title, text, side, align, sideOffset, arrow, open, defaultOpen, disableHoverableContent, delayDuration, disabled, inverted, icon

### HelpIcon

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| inverted | boolean | false | Dark surface (gray-800) instead of the default light card. Mirrors SDGA `Inverted`. | Compound child. See its parent configuration or slot. |
| title | react.ReactNode |  | Bold heading shown above the body text. | Compound child. See its parent configuration or slot. |
| arrow | boolean | true | Show the beak pointing at the trigger. Defaults to true. | Compound child. See its parent configuration or slot. |
| label * | string |  | Accessible name for the help trigger (the icon has no text). | Compound child. See its parent configuration or slot. |
| children * | react.ReactNode |  | Tooltip body text. | Slot or schema |
| className | string |  | Class on the trigger button. | Compound child. See its parent configuration or slot. |
| side | "top" &#124; "right" &#124; "bottom" &#124; "left" |  |  | Compound child. See its parent configuration or slot. |
| sideOffset | number | 6 |  | Compound child. See its parent configuration or slot. |
| align | "center" &#124; "start" &#124; "end" |  |  | Compound child. See its parent configuration or slot. |
| open | boolean |  |  | Compound child. See its parent configuration or slot. |
| defaultOpen | boolean |  |  | Compound child. See its parent configuration or slot. |
| onOpenChange | (open: boolean) => void |  |  | Compound child. See its parent configuration or slot. |
| delayDuration | number | 700 | The duration from when the pointer enters the trigger until the tooltip gets opened. This will override the prop with the same name passed to Provider. | Compound child. See its parent configuration or slot. |

### Tooltip

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| children | ReactNode |  |  | Slot or schema |
| open | boolean |  |  | Blade prop |
| defaultOpen | boolean |  |  | Blade prop |
| onOpenChange | (open: boolean) => void |  |  | DOM event `dga-open-change` |
| delayDuration | number | 700 | The duration from when the pointer enters the trigger until the tooltip gets opened. This will override the prop with the same name passed to Provider. | Blade prop |
| disableHoverableContent | boolean | false | When `true`, trying to hover the content will result in the tooltip closing as the pointer leaves the trigger. | Blade prop |

### TooltipContent

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| inverted | boolean | false | Dark surface (gray-800) instead of the default light card. Mirrors SDGA `Inverted`. | Compound child. See its parent configuration or slot. |
| title | react.ReactNode |  | Bold heading shown above the body text. | Compound child. See its parent configuration or slot. |
| icon | react.ReactNode |  | Leading help badge: `true` renders the SDGA "?" help-circle, or pass your own node. | Compound child. See its parent configuration or slot. |
| arrow | boolean | true | Show the beak pointing at the trigger. Defaults to true. | Compound child. See its parent configuration or slot. |
| side | "top" &#124; "right" &#124; "bottom" &#124; "left" |  |  | Compound child. See its parent configuration or slot. |
| sideOffset | number | 6 |  | Compound child. See its parent configuration or slot. |
| align | "center" &#124; "start" &#124; "end" |  |  | Compound child. See its parent configuration or slot. |
| alignOffset | number |  |  | Compound child. See its parent configuration or slot. |
| arrowPadding | number |  |  | Compound child. See its parent configuration or slot. |
| avoidCollisions | boolean |  |  | Compound child. See its parent configuration or slot. |
| collisionBoundary | Element &#124; Element[] |  |  | Compound child. See its parent configuration or slot. |
| collisionPadding | number &#124; Partial&lt;Record&lt;"top" &#124; "right" &#124; "bottom" &#124; "left", number>> |  |  | Compound child. See its parent configuration or slot. |
| collisionStrategy | CollisionStrategy |  |  | Compound child. See its parent configuration or slot. |
| sticky | Sticky |  |  | Compound child. See its parent configuration or slot. |
| hideWhenDetached | boolean |  |  | Compound child. See its parent configuration or slot. |
| updatePositionStrategy | UpdatePositionStrategy |  |  | Compound child. See its parent configuration or slot. |
| forceMount | true |  | Used to force mounting when more control is needed. Useful when controlling animation with React animation libraries. | Compound child. See its parent configuration or slot. |
| aria-label | string |  | A more descriptive label for accessibility purpose | Compound child. See its parent configuration or slot. |
| onEscapeKeyDown | (event: KeyboardEvent) => void |  | Event handler called when the escape key is down. Can be prevented. | Compound child. See its parent configuration or slot. |
| onPointerDownOutside | (event: PointerDownOutsideEvent) => void |  | Event handler called when the a `pointerdown` event happens outside of the `Tooltip`. Can be prevented. | Compound child. See its parent configuration or slot. |

### TooltipTrigger

| Property | Type | Default | Behavior | Laravel mapping |
|---|---|---|---|---|
| asChild | boolean |  |  | React composition or ref. Use a slot or template reference. |
