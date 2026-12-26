# Component migration matrix · مصفوفة الترحيل

**Unofficial community project.** This package is not issued, maintained, endorsed or certified by Saudi Arabia’s Digital Government Authority (DGA).

**مشروع مستقل غير رسمي.** لا تتبع الحزمة هيئة الحكومة الرقمية السعودية، ولم تصدرها الهيئة أو تعتمدها ولا تتولى صيانتها.

[Complete guide for all 70 components · دليل المكونات السبعين](components.md) · [Safari and VoiceOver checks · فحص قارئ الشاشة](safari.md)

Each family links to its source inventory, PHP implementation example and Blade example. **Adapted** means a dedicated PHP API exists with Filament state or configuration. It does not assert equivalence for every React prop, compound child, callback or combination. [PHP methods](php-api.md) and [integration differences](migration-progress.md) describe the available interface.

The two visual columns compare **Blade** defaults at five widths in Arabic and English, light and dark. The first uses the original React output. The second substitutes only foregrounds measured below 4.5:1 on the reference page. Both require equal height and zero differing pixels at pixelmatch threshold 0.1. The [contrast check](../tests/Browser/contrast.mjs) also verifies the corrected foreground and unchanged background. RTL and dark count gallery cases including both PHP and Blade previews. The tests column links to the examples exercised by the [catalog tests](../tests/Feature/GalleryExampleTest.php). Each row also passed twelve narrow-layout checks and twelve resize and ARIA checks. See the [DGA and WCAG review](accessibility.md) for manual checks.

يعرض الجدول عدد الحالات المتطابقة بصرياً من أصل عشرين لكل مكوّن قبل تصحيح تباين النص في المرجع وبعده. يشمل اختبار المعرض واجهتَي PHP وBlade. لا تثبت هذه العينات اكتمال جميع الخصائص أو المطابقة الرسمية.

| Source Component | Filament Equivalent | Strategy | PHP mapping | Upstream | DGA AA | RTL | Dark | Tests | Status |
|---|---|---|---|---|---|---|---|---|---|
| [Accordion](component-inventory.md#accordion) | [Component](../src/Components/DgaAccordion.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#accordion) | Passed |
| [AspectRatio](component-inventory.md#aspect-ratio) | [Component](../src/Components/DgaAspectRatio.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#aspect-ratio) | Passed |
| [Avatar](component-inventory.md#avatar) | [Component](../src/Components/DgaAvatar.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#avatar) | Passed |
| [Breadcrumb](component-inventory.md#breadcrumb) | [Component](../src/Components/DgaBreadcrumb.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#breadcrumb) | Passed |
| [Button](component-inventory.md#button) | [Action](../src/Components/DgaButton.php) | Extension | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#button) | Passed |
| [Card](component-inventory.md#card) | [Section](../src/Components/DgaCard.php) | Extension | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#card) | Passed |
| [Carousel](component-inventory.md#carousel) | [Component](../src/Components/DgaCarousel.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#carousel) | Passed |
| [Charts](component-inventory.md#charts) | [Component](../src/Components/DgaCharts.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#charts) | Passed |
| [Checkbox](component-inventory.md#checkbox) | [Checkbox](../src/Components/DgaCheckbox.php) | Extension | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#checkbox) | Passed |
| [Chip](component-inventory.md#chip) | [Component](../src/Components/DgaChip.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#chip) | Passed |
| [CodeSnippet](component-inventory.md#code-snippet) | [Component](../src/Components/DgaCodeSnippet.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#code-snippet) | Passed |
| [Collapsible](component-inventory.md#collapsible) | [Component](../src/Components/DgaCollapsible.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#collapsible) | Passed |
| [Command](component-inventory.md#command) | [Component](../src/Components/DgaCommand.php) | Custom | [Client and PHP scorers](commands-and-sliders.md) | 10/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#command) | Passed with [AA correction](migration-progress.md#visual-comparison) |
| [ContentSwitcher](component-inventory.md#content-switcher) | [ToggleButtons](../src/Components/DgaContentSwitcher.php) | Extension | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#content-switcher) | Passed |
| [DatePicker](component-inventory.md#date-picker) | [DatePicker](../src/Components/DgaDatePicker.php) | Extension | ISO values, native date editing | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#date-picker) | Passed |
| [DateRangePicker](component-inventory.md#date-range-picker) | [Field](../src/Components/DgaDateRangePicker.php) | Custom | ISO values, native date editing | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#date-range-picker) | Passed |
| [DescriptionList](component-inventory.md#description-list) | [Component](../src/Components/DgaDescriptionList.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#description-list) | Passed |
| [DgaProvider](component-inventory.md#dga-provider) | [Component](../src/Components/DgaProvider.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#dga-provider) | Passed |
| [DigitalStamp](component-inventory.md#digital-stamp) | [Component](../src/Components/DgaDigitalStamp.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#digital-stamp) | Passed |
| [Divider](component-inventory.md#divider) | [Component](../src/Components/DgaDivider.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#divider) | Passed |
| [Drawer](component-inventory.md#drawer) | [Component](../src/Components/DgaDrawer.php) | Custom | [Modal and nonmodal](overlays.md) | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#drawer) | Passed |
| [Dropdown](component-inventory.md#dropdown) | [Select](../src/Components/DgaDropdown.php) | Extension | Native select + Blade combobox | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#dropdown) | Passed |
| [DropdownMenu](component-inventory.md#dropdown-menu) | [Component](../src/Components/DgaDropdownMenu.php) | Custom | [Modal and nonmodal](overlays.md) | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#dropdown-menu) | Passed |
| [EmptyState](component-inventory.md#empty-state) | [EmptyState](../src/Components/DgaEmptyState.php) | Extension | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#empty-state) | Passed |
| [Field](component-inventory.md#field) | [Component](../src/Components/DgaField.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#field) | Passed |
| [FileUpload](component-inventory.md#file-upload) | [FileUpload](../src/Components/DgaFileUpload.php) | Extension | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#file-upload) | Passed |
| [Filtration](component-inventory.md#filtration) | [Component](../src/Components/DgaFiltration.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#filtration) | Passed |
| [FloatingButton](component-inventory.md#floating-button) | [Action](../src/Components/DgaFloatingButton.php) | Extension | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#floating-button) | Passed |
| [Footer](component-inventory.md#footer) | [Component](../src/Components/DgaFooter.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#footer) | Passed |
| [Header](component-inventory.md#header) | [Component](../src/Components/DgaHeader.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#header) | Passed |
| [InlineAlert](component-inventory.md#inline-alert) | [Callout](../src/Components/DgaInlineAlert.php) | Extension | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#inline-alert) | Passed |
| [InputOTP](component-inventory.md#input-otp) | [OneTimeCodeInput](../src/Components/DgaInputOTP.php) | Extension | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#input-otp) | Passed |
| [Link](component-inventory.md#link) | [Action](../src/Components/DgaLink.php) | Extension | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#link) | Passed |
| [List](component-inventory.md#list) | [Component](../src/Components/DgaList.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#list) | Passed |
| [LogoPlaceholder](component-inventory.md#logo-placeholder) | [Component](../src/Components/DgaLogoPlaceholder.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#logo-placeholder) | Passed |
| [Menubar](component-inventory.md#menubar) | [Component](../src/Components/DgaMenubar.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#menubar) | Passed |
| [Metric](component-inventory.md#metric) | [Component](../src/Components/DgaMetric.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#metric) | Passed |
| [Modal](component-inventory.md#modal) | [Component](../src/Components/DgaModal.php) | Custom | [Modal and nonmodal](overlays.md) | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#modal) | Passed |
| [Notification](component-inventory.md#notification) | [Component](../src/Components/DgaNotification.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#notification) | Passed |
| [NotificationToast](component-inventory.md#notification-toast) | [Notification](../src/Components/DgaNotificationToast.php) | Extension | [Scoped and Filament stores](notifications-and-tags.md) | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#notification-toast) | Passed |
| [NumberInput](component-inventory.md#number-input) | [TextInput](../src/Components/DgaNumberInput.php) | Extension | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#number-input) | Passed |
| [Pagination](component-inventory.md#pagination) | [Component](../src/Components/DgaPagination.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#pagination) | Passed |
| [Popover](component-inventory.md#popover) | [Component](../src/Components/DgaPopover.php) | Custom | [Modal and nonmodal](overlays.md) | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#popover) | Passed |
| [Progress](component-inventory.md#progress) | [Component](../src/Components/DgaProgress.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#progress) | Passed |
| [ProgressIndicator](component-inventory.md#progress-indicator) | [Component](../src/Components/DgaProgressIndicator.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#progress-indicator) | Passed |
| [Quote](component-inventory.md#quote) | [Component](../src/Components/DgaQuote.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#quote) | Passed |
| [Radio](component-inventory.md#radio) | [Radio](../src/Components/DgaRadio.php) | Extension | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#radio) | Passed |
| [Rating](component-inventory.md#rating) | [Field](../src/Components/DgaRating.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#rating) | Passed |
| [SaudiRiyal](component-inventory.md#saudi-riyal) | [Component](../src/Components/DgaSaudiRiyal.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#saudi-riyal) | Passed |
| [ScrollArea](component-inventory.md#scroll-area) | [Component](../src/Components/DgaScrollArea.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#scroll-area) | Passed |
| [SearchBox](component-inventory.md#search-box) | [TextInput](../src/Components/DgaSearchBox.php) | Extension | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#search-box) | Passed |
| [SecondNavHeader](component-inventory.md#second-nav-header) | [Component](../src/Components/DgaSecondNavHeader.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#second-nav-header) | Passed |
| [Select](component-inventory.md#select) | [Select](../src/Components/DgaSelect.php) | Extension | Native select + Blade combobox | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#select) | Passed |
| [Sidebar](component-inventory.md#sidebar) | [Component](../src/Components/DgaSidebar.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#sidebar) | Passed |
| [Skeleton](component-inventory.md#skeleton) | [Component](../src/Components/DgaSkeleton.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#skeleton) | Passed |
| [SlideoutMenu](component-inventory.md#slideout-menu) | [Component](../src/Components/DgaSlideoutMenu.php) | Custom | [Modal and nonmodal](overlays.md) | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#slideout-menu) | Passed |
| [Slider](component-inventory.md#slider) | [Slider](../src/Components/DgaSlider.php) | Extension | [Alignment, order and spacing](commands-and-sliders.md) | 10/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#slider) | Passed with [AA correction](migration-progress.md#visual-comparison) |
| [Spinner](component-inventory.md#spinner) | [Component](../src/Components/DgaSpinner.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#spinner) | Passed |
| [StatusTag](component-inventory.md#status-tag) | [Component](../src/Components/DgaStatusTag.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#status-tag) | Passed |
| [StructuredList](component-inventory.md#structured-list) | [Component](../src/Components/DgaStructuredList.php) | Custom | Row arrays and templates | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#structured-list) | Passed |
| [Switch](component-inventory.md#switch) | [Toggle](../src/Components/DgaSwitch.php) | Extension | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#switch) | Passed |
| [Table](component-inventory.md#table) | [Component](../src/Components/DgaTable.php) | Custom | Row arrays and templates | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#table) | Passed |
| [Tabs](component-inventory.md#tabs) | [Tabs](../src/Components/DgaTabs.php) | Extension | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#tabs) | Passed |
| [Tag](component-inventory.md#tag) | [Component](../src/Components/DgaTag.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#tag) | Passed |
| [TagInput](component-inventory.md#tag-input) | [TagsInput](../src/Components/DgaTagInput.php) | Extension | [Candidate and submit validation](notifications-and-tags.md) | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#tag-input) | Passed |
| [TextInput](component-inventory.md#text-input) | [TextInput](../src/Components/DgaTextInput.php) | Extension | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#text-input) | Passed |
| [Textarea](component-inventory.md#textarea) | [Textarea](../src/Components/DgaTextarea.php) | Extension | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#textarea) | Passed |
| [Timeline](component-inventory.md#timeline) | [Component](../src/Components/DgaTimeline.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#timeline) | Passed |
| [Toggle](component-inventory.md#toggle) | [Toggle](../src/Components/DgaToggle.php) | Extension | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#toggle) | Passed |
| [Tooltip](component-inventory.md#tooltip) | [Component](../src/Components/DgaTooltip.php) | Custom | Adapted | 20/20 | 20/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#tooltip) | Passed |

70 dedicated APIs and Blade views. 24 native extensions and 46 custom families. 68 families matched every raw screenshot. 1380 of 1400 raw catalog comparisons matched. 1400 of 1400 passed with DGA text contrast requirements.

## Additional Filament coverage

These panel features are separate from the source denominator. See the [native field styles](../resources/css/fields.css) and [panel selectors](../resources/css/panel.css).

| Surface | Scope | Evidence and limits |
|---|---|---|
| Shell | Full mode adds sidebar, active links, groups, topbar, page headings, menu triggers, breadcrumbs and footer styling. | Panel scoping tests. Tenant switching, collapsed navigation and every mobile path need host checks. |
| Forms | Native field wrappers, focus, labels, controls, validation, upload, rich text and nested containers. | State, conditional fields, repeaters and validation tested. Builder plugins and editor toolbars need application fixtures. |
| Tables | Table containers, headers, rows, native selection and filters, status column and filter. | Query and interaction tests. Bulk actions, summaries and grouping inherit Filament behavior. |
| Layout | Sections, tabs, nested schemas, dialogs and dropdowns. | Modal keyboard and Livewire wizard exercises. Native slide-overs and custom grids need host review. |
| Feedback | Native notification bridge and dedicated Blade status, toast and progress views. | Gallery samples. Check live announcements with assistive technology. |
| Authentication | Shared simple page, form and button rules. | Demo login uses sample data. Check real registration, reset and verification in the host. |
| Dashboards | Widget surfaces, metrics, SVG charts and fields. | Arabic dashboard fixture. Native chart plugins and application dashboard filters need review. |
