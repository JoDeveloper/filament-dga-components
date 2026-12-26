# Component migration matrix · مصفوفة الترحيل

[Documentation](README.md) / [Component guide](components.md) / [Verification report](migration-progress.md)

Expand a category to find the PHP class, native Filament base, tested examples and visual results for each component. For filtering and sorting, download the [complete nine-column matrix](component-migration-matrix.csv).

> **Unofficial community project · مشروع مستقل غير رسمي**
>
> These results describe the tested fixtures. The Saudi Digital Government Authority has not certified this package.

## Results at a glance

| Measurement | Passed |
| --- | ---: |
| Dedicated PHP classes and Blade views | 70 / 70 |
| Components with every original screenshot matched | 68 / 70 |
| Screenshots against original React | 1380 / 1400 |
| Screenshots after contrast adjustment | 1400 / 1400 |

The package includes **24 native extensions** and **46 custom components**. Each entry passed 12 narrow-layout checks and 12 resize and ARIA checks. The [catalog tests](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Feature/GalleryExampleTest.php) exercise both languages.

## How to read a result

- **Strategy** names the Filament base. An extension specializes a native control. A custom component uses a schema component or field as its base.
- **API parity** describes the Laravel adaptation. Review [property mappings](component-inventory.md) for callbacks, slots and configuration. Native Filament methods can differ from the Blade API.
- **Visual parity** shows original matches → contrast-adjusted matches out of 20. The [comparison method](migration-progress.md#visual-comparison) uses five widths, both languages and both modes. It checks equal heights and pixel differences at threshold 0.1.
- **RTL and dark** count gallery previews for both rendering paths. **Adjusted** identifies a measured contrast change. See the [manual accessibility checks](accessibility.md) for the remaining review.

**بالعربية** — افتح الفئة للاطّلاع على صنف PHP وأساسه في Filament. يوضّح كل سجل عدد الصور المتطابقة من عشرين قبل تحسين التباين وبعده، ونتائج فحص الاتجاه والوضع الداكن، ورابط المثال. لا تثبت هذه النتائج مطابقة رسمية.

<details>
<summary>Navigation (8)</summary>

**[Accordion](component-inventory.md#accordion) · [`DgaAccordion`](../src/Components/DgaAccordion.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#accordion)

---

**[Breadcrumb](component-inventory.md#breadcrumb) · [`DgaBreadcrumb`](../src/Components/DgaBreadcrumb.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#breadcrumb)

---

**[Carousel](component-inventory.md#carousel) · [`DgaCarousel`](../src/Components/DgaCarousel.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#carousel)

---

**[Collapsible](component-inventory.md#collapsible) · [`DgaCollapsible`](../src/Components/DgaCollapsible.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#collapsible)

---

**[Pagination](component-inventory.md#pagination) · [`DgaPagination`](../src/Components/DgaPagination.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#pagination)

---

**[ProgressIndicator](component-inventory.md#progress-indicator) · [`DgaProgressIndicator`](../src/Components/DgaProgressIndicator.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#progress-indicator)

---

**[ScrollArea](component-inventory.md#scroll-area) · [`DgaScrollArea`](../src/Components/DgaScrollArea.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#scroll-area)

---

**[Tabs](component-inventory.md#tabs) · [`DgaTabs`](../src/Components/DgaTabs.php)**

Extension · `Tabs` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#tabs)

</details>

<details>
<summary>Data display (16)</summary>

**[AspectRatio](component-inventory.md#aspect-ratio) · [`DgaAspectRatio`](../src/Components/DgaAspectRatio.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#aspect-ratio)

---

**[Avatar](component-inventory.md#avatar) · [`DgaAvatar`](../src/Components/DgaAvatar.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#avatar)

---

**[Card](component-inventory.md#card) · [`DgaCard`](../src/Components/DgaCard.php)**

Extension · `Section` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#card)

---

**[CodeSnippet](component-inventory.md#code-snippet) · [`DgaCodeSnippet`](../src/Components/DgaCodeSnippet.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#code-snippet)

---

**[DescriptionList](component-inventory.md#description-list) · [`DgaDescriptionList`](../src/Components/DgaDescriptionList.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#description-list)

---

**[DigitalStamp](component-inventory.md#digital-stamp) · [`DgaDigitalStamp`](../src/Components/DgaDigitalStamp.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#digital-stamp)

---

**[Divider](component-inventory.md#divider) · [`DgaDivider`](../src/Components/DgaDivider.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#divider)

---

**[List](component-inventory.md#list) · [`DgaList`](../src/Components/DgaList.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#list)

---

**[Metric](component-inventory.md#metric) · [`DgaMetric`](../src/Components/DgaMetric.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#metric)

---

**[Quote](component-inventory.md#quote) · [`DgaQuote`](../src/Components/DgaQuote.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#quote)

---

**[SaudiRiyal](component-inventory.md#saudi-riyal) · [`DgaSaudiRiyal`](../src/Components/DgaSaudiRiyal.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#saudi-riyal)

---

**[StatusTag](component-inventory.md#status-tag) · [`DgaStatusTag`](../src/Components/DgaStatusTag.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#status-tag)

---

**[StructuredList](component-inventory.md#structured-list) · [`DgaStructuredList`](../src/Components/DgaStructuredList.php)**

Custom · `Component` · Row arrays and templates

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#structured-list)

---

**[Table](component-inventory.md#table) · [`DgaTable`](../src/Components/DgaTable.php)**

Custom · `Component` · Row arrays and templates

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#table)

---

**[Tag](component-inventory.md#tag) · [`DgaTag`](../src/Components/DgaTag.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#tag)

---

**[Timeline](component-inventory.md#timeline) · [`DgaTimeline`](../src/Components/DgaTimeline.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#timeline)

</details>

<details>
<summary>Actions & buttons (5)</summary>

**[Button](component-inventory.md#button) · [`DgaButton`](../src/Components/DgaButton.php)**

Extension · `Action` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#button)

---

**[ContentSwitcher](component-inventory.md#content-switcher) · [`DgaContentSwitcher`](../src/Components/DgaContentSwitcher.php)**

Extension · `ToggleButtons` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#content-switcher)

---

**[FloatingButton](component-inventory.md#floating-button) · [`DgaFloatingButton`](../src/Components/DgaFloatingButton.php)**

Extension · `Action` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#floating-button)

---

**[Link](component-inventory.md#link) · [`DgaLink`](../src/Components/DgaLink.php)**

Extension · `Action` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#link)

---

**[Toggle](component-inventory.md#toggle) · [`DgaToggle`](../src/Components/DgaToggle.php)**

Extension · `Toggle` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#toggle)

</details>

<details>
<summary>Data visualization (1)</summary>

**[Charts](component-inventory.md#charts) · [`DgaCharts`](../src/Components/DgaCharts.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#charts)

</details>

<details>
<summary>Form inputs (18)</summary>

**[Checkbox](component-inventory.md#checkbox) · [`DgaCheckbox`](../src/Components/DgaCheckbox.php)**

Extension · `Checkbox` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#checkbox)

---

**[Chip](component-inventory.md#chip) · [`DgaChip`](../src/Components/DgaChip.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#chip)

---

**[DatePicker](component-inventory.md#date-picker) · [`DgaDatePicker`](../src/Components/DgaDatePicker.php)**

Extension · `DatePicker` · ISO values, native date editing

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#date-picker)

---

**[DateRangePicker](component-inventory.md#date-range-picker) · [`DgaDateRangePicker`](../src/Components/DgaDateRangePicker.php)**

Custom · `Field` · ISO values, native date editing

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#date-range-picker)

---

**[Dropdown](component-inventory.md#dropdown) · [`DgaDropdown`](../src/Components/DgaDropdown.php)**

Extension · `Select` · Native select + Blade combobox

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#dropdown)

---

**[Field](component-inventory.md#field) · [`DgaField`](../src/Components/DgaField.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#field)

---

**[FileUpload](component-inventory.md#file-upload) · [`DgaFileUpload`](../src/Components/DgaFileUpload.php)**

Extension · `FileUpload` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#file-upload)

---

**[InputOTP](component-inventory.md#input-otp) · [`DgaInputOTP`](../src/Components/DgaInputOTP.php)**

Extension · `OneTimeCodeInput` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#input-otp)

---

**[NumberInput](component-inventory.md#number-input) · [`DgaNumberInput`](../src/Components/DgaNumberInput.php)**

Extension · `TextInput` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#number-input)

---

**[Radio](component-inventory.md#radio) · [`DgaRadio`](../src/Components/DgaRadio.php)**

Extension · `Radio` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#radio)

---

**[Rating](component-inventory.md#rating) · [`DgaRating`](../src/Components/DgaRating.php)**

Custom · `Field` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#rating)

---

**[SearchBox](component-inventory.md#search-box) · [`DgaSearchBox`](../src/Components/DgaSearchBox.php)**

Extension · `TextInput` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#search-box)

---

**[Select](component-inventory.md#select) · [`DgaSelect`](../src/Components/DgaSelect.php)**

Extension · `Select` · Native select + Blade combobox

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#select)

---

**[Slider](component-inventory.md#slider) · [`DgaSlider`](../src/Components/DgaSlider.php)**

Extension · `Slider` · [Alignment, order and spacing](commands-and-sliders.md)

Visual 10 → 20 · RTL 2/2 · Dark 2/2 · [Adjusted](migration-progress.md#visual-comparison) · [Examples](examples.md#slider)

---

**[Switch](component-inventory.md#switch) · [`DgaSwitch`](../src/Components/DgaSwitch.php)**

Extension · `Toggle` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#switch)

---

**[TagInput](component-inventory.md#tag-input) · [`DgaTagInput`](../src/Components/DgaTagInput.php)**

Extension · `TagsInput` · [Candidate and submit validation](notifications-and-tags.md)

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#tag-input)

---

**[TextInput](component-inventory.md#text-input) · [`DgaTextInput`](../src/Components/DgaTextInput.php)**

Extension · `TextInput` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#text-input)

---

**[Textarea](component-inventory.md#textarea) · [`DgaTextarea`](../src/Components/DgaTextarea.php)**

Extension · `Textarea` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#textarea)

</details>

<details>
<summary>Overlays (8)</summary>

**[Command](component-inventory.md#command) · [`DgaCommand`](../src/Components/DgaCommand.php)**

Custom · `Component` · [Client and PHP scorers](commands-and-sliders.md)

Visual 10 → 20 · RTL 2/2 · Dark 2/2 · [Adjusted](migration-progress.md#visual-comparison) · [Examples](examples.md#command)

---

**[Drawer](component-inventory.md#drawer) · [`DgaDrawer`](../src/Components/DgaDrawer.php)**

Custom · `Component` · [Modal and nonmodal](overlays.md)

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#drawer)

---

**[DropdownMenu](component-inventory.md#dropdown-menu) · [`DgaDropdownMenu`](../src/Components/DgaDropdownMenu.php)**

Custom · `Component` · [Modal and nonmodal](overlays.md)

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#dropdown-menu)

---

**[Filtration](component-inventory.md#filtration) · [`DgaFiltration`](../src/Components/DgaFiltration.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#filtration)

---

**[Menubar](component-inventory.md#menubar) · [`DgaMenubar`](../src/Components/DgaMenubar.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#menubar)

---

**[Modal](component-inventory.md#modal) · [`DgaModal`](../src/Components/DgaModal.php)**

Custom · `Component` · [Modal and nonmodal](overlays.md)

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#modal)

---

**[Popover](component-inventory.md#popover) · [`DgaPopover`](../src/Components/DgaPopover.php)**

Custom · `Component` · [Modal and nonmodal](overlays.md)

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#popover)

---

**[SlideoutMenu](component-inventory.md#slideout-menu) · [`DgaSlideoutMenu`](../src/Components/DgaSlideoutMenu.php)**

Custom · `Component` · [Modal and nonmodal](overlays.md)

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#slideout-menu)

</details>

<details>
<summary>Provider & utilities (1)</summary>

**[DgaProvider](component-inventory.md#dga-provider) · [`DgaProvider`](../src/Components/DgaProvider.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#dga-provider)

</details>

<details>
<summary>Feedback (8)</summary>

**[EmptyState](component-inventory.md#empty-state) · [`DgaEmptyState`](../src/Components/DgaEmptyState.php)**

Extension · `EmptyState` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#empty-state)

---

**[InlineAlert](component-inventory.md#inline-alert) · [`DgaInlineAlert`](../src/Components/DgaInlineAlert.php)**

Extension · `Callout` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#inline-alert)

---

**[Notification](component-inventory.md#notification) · [`DgaNotification`](../src/Components/DgaNotification.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#notification)

---

**[NotificationToast](component-inventory.md#notification-toast) · [`DgaNotificationToast`](../src/Components/DgaNotificationToast.php)**

Extension · `Notification` · [Scoped and Filament stores](notifications-and-tags.md)

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#notification-toast)

---

**[Progress](component-inventory.md#progress) · [`DgaProgress`](../src/Components/DgaProgress.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#progress)

---

**[Skeleton](component-inventory.md#skeleton) · [`DgaSkeleton`](../src/Components/DgaSkeleton.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#skeleton)

---

**[Spinner](component-inventory.md#spinner) · [`DgaSpinner`](../src/Components/DgaSpinner.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#spinner)

---

**[Tooltip](component-inventory.md#tooltip) · [`DgaTooltip`](../src/Components/DgaTooltip.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#tooltip)

</details>

<details>
<summary>App shell (5)</summary>

**[Footer](component-inventory.md#footer) · [`DgaFooter`](../src/Components/DgaFooter.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#footer)

---

**[Header](component-inventory.md#header) · [`DgaHeader`](../src/Components/DgaHeader.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#header)

---

**[LogoPlaceholder](component-inventory.md#logo-placeholder) · [`DgaLogoPlaceholder`](../src/Components/DgaLogoPlaceholder.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#logo-placeholder)

---

**[SecondNavHeader](component-inventory.md#second-nav-header) · [`DgaSecondNavHeader`](../src/Components/DgaSecondNavHeader.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#second-nav-header)

---

**[Sidebar](component-inventory.md#sidebar) · [`DgaSidebar`](../src/Components/DgaSidebar.php)**

Custom · `Component` · Adapted

Visual 20 → 20 · RTL 2/2 · Dark 2/2 · Passed · [Examples](examples.md#sidebar)

</details>

## Additional Filament coverage

These panel features fall outside the 70-component count. See the [native field styles](https://github.com/JoDeveloper/filament-dga-components/blob/main/resources/css/fields.css) and [panel selectors](https://github.com/JoDeveloper/filament-dga-components/blob/main/resources/css/panel.css).

**Shell** — Full mode adds sidebar, active links, groups, topbar, page headings, menu triggers, breadcrumbs and footer styling.

Panel scoping tests. Tenant switching, collapsed navigation and every mobile path need host checks.

**Forms** — Native field wrappers, focus, labels, controls, validation, upload, rich text and nested containers.

State, conditional fields, repeaters and validation tested. Builder plugins and editor toolbars need application fixtures.

**Tables** — Table containers, headers, rows, native selection and filters, status column and filter.

Query and interaction tests. Bulk actions, summaries and grouping inherit Filament behavior.

**Layout** — Sections, tabs, nested schemas, dialogs and dropdowns.

Modal keyboard and Livewire wizard exercises. Native slide-overs and custom grids need host review.

**Feedback** — Native notification bridge and dedicated Blade status, toast and progress views.

Gallery samples. Check live announcements with assistive technology.

**Authentication** — Shared simple page, form and button rules.

Demo login uses sample data. Check real registration, reset and verification in the host.

**Dashboards** — Widget surfaces, metrics, SVG charts and fields.

Arabic dashboard fixture. Native chart plugins and application dashboard filters need review.
