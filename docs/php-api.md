# PHP API

[Documentation](README.md) / [Component guide](components.md) / [العربية](README.ar.md#examples)

Build a Filament schema with the 70 factories in `FilamentDga\Components`. Use the [method index](#methods) to find a class or [additional factories](#additional) for charts, grouped avatars and field messages.

## Choose a factory

- **Fields** take a state path. Use native Filament methods for validation, relationships, visibility and reactivity.
- **Actions** take a unique name. Check authorization in the action handler.
- **Display components** take a key or a native heading. Use `content()` for the default slot and `schema()` for nested fields.
- **Notifications** accept an optional identifier. Send them from a handler.

Every factory accepts `dga(['propertyName' => $value])`. A closure can receive injected Filament utilities. The default values in the guides come from Blade. Some presentation options apply only to the standalone view.

## Build a form

Place the imports at the top of the resource. Return the following schema from its `form()` method. For a form without relationships, start with the [two-field example](examples.md#form).

```php
use Filament\Schemas\Components\Utilities\Get;
use FilamentDga\Components\DgaDatePicker;
use FilamentDga\Components\DgaDateRangePicker;
use FilamentDga\Components\DgaModal;
use FilamentDga\Components\DgaRating;
use FilamentDga\Components\DgaSelect;
use FilamentDga\Components\DgaTag;
use FilamentDga\Components\DgaTextInput;

return $schema->components([
    DgaTextInput::make('name')
        ->label('Full name')
        ->live(onBlur: true)
        ->required()
        ->maxLength(255),
    DgaSelect::make('department_id')
        ->label('Department')
        ->relationship('department', 'name')
        ->searchable()
        ->preload()
        ->required(),
    DgaDatePicker::make('requested_on')->calendar('hijri')->required(),
    DgaDateRangePicker::make('period')
        ->minDate('2026-01-01')
        ->maxDate('2026-12-31'),
    DgaRating::make('rating')->allowHalf()->max(5),
    DgaModal::make('review')
        ->trigger('Review')
        ->title('Review application')
        ->schema([
            DgaTag::make('applicant')
                ->content(fn (Get $get) => $get('name') ?: '—'),
        ]),
]);
```

The relationship example requires a schema bound to an Eloquent model with a `department()` relationship. With a static list, use `->options(['riyadh' => 'Riyadh'])` or `->items([['value' => 'riyadh', 'label' => 'Riyadh', 'disabled' => false]])` instead.

## Confirm an action

```php
use FilamentDga\Components\DgaAction;
use FilamentDga\Components\DgaNotificationToast;
use FilamentDga\Infolists\DgaTagEntry;
use FilamentDga\Tables\Columns\DgaStatusColumn;
use FilamentDga\Tables\Filters\DgaStatusFilter;

$action = DgaAction::make('approve')->label('Approve')->requiresConfirmation()
    ->action(fn () => DgaNotificationToast::make()
        ->title('Review complete')
        ->success()
        ->send());

$entry = DgaTagEntry::make('status')->variant('info-subtle');
$column = DgaStatusColumn::make('status')->sortable()
    ->tone(fn ($state) => $state === 'approved' ? 'success' : 'warning');
$filter = DgaStatusFilter::make('status')
    ->options(['approved' => 'Approved', 'pending' => 'Pending']);
```

Use the column and filter in a native table with `->columns([$column])->filters([$filter])`. The action example sends a notification only. For a persistent change enforce an application policy and perform the authorized write inside the action. A custom `formatStateUsing()` replaces the tag formatter on the entry or column.

<a id="methods"></a>

## Method index

Choose a component name for its working example. The next line links to the PHP source and Blade template, followed by its Filament base. The lists show selected shortcuts beyond `make()` and `dga()`.

<!-- catalog:start -->

<details>
<summary>Form inputs (18)</summary>

**[Checkbox](components.md#checkbox)** · `Checkbox`

[`DgaCheckbox`](../src/Components/DgaCheckbox.php) · [`x-dga::checkbox`](../resources/views/components/checkbox.blade.php)

`label()`, `required()`, `accepted()`, `default()`, `size()`, `variant()`

---

**[Chip](components.md#chip)** · `Component`

[`DgaChip`](../src/Components/DgaChip.php) · [`x-dga::chip`](../resources/views/components/chip.blade.php)

`selected()`, `rounded()`, `onColor()`, `leadingIcon()`, `trailingIcon()`, `label()`, `variant()`, `size()`

---

**[Date picker](components.md#date-picker)** · `DatePicker`

[`DgaDatePicker`](../src/Components/DgaDatePicker.php) · [`x-dga::date-picker`](../resources/views/components/date-picker.blade.php)

`label()`, `minDate()`, `maxDate()`, `native()`, `calendar()`, `size()`, `variant()`

---

**[Date range picker](components.md#date-range-picker)** · `Field`

[`DgaDateRangePicker`](../src/Components/DgaDateRangePicker.php) · [`x-dga::date-range-picker`](../resources/views/components/date-range-picker.blade.php)

`minDate()`, `maxDate()`, `readOnly()`, `readOnlyOn()`, `size()`, `extraInputAttributes()`, `variant()`, `calendar()`

---

**[Dropdown](components.md#dropdown)** · `Select`

[`DgaDropdown`](../src/Components/DgaDropdown.php) · [`x-dga::dropdown`](../resources/views/components/dropdown.blade.php)

`label()`, `options()`, `multiple()`, `searchable()`, `preload()`, `relationship()`, `items()`, `variant()`, `size()`

---

**[Field](components.md#field)** · `Component`

[`DgaField`](../src/Components/DgaField.php) · [`x-dga::field`](../resources/views/components/field.blade.php)

`required()`, `helperText()`, `errorMessage()`, `error()`, `helperIcon()`, `label()`

---

**[File upload](components.md#file-upload)** · `FileUpload`

[`DgaFileUpload`](../src/Components/DgaFileUpload.php) · [`x-dga::file-upload`](../resources/views/components/file-upload.blade.php)

`label()`, `multiple()`, `acceptedFileTypes()`, `maxSize()`, `maxFiles()`, `accept()`, `maxBytes()`, `variant()`

---

**[One-time password (OTP)](components.md#input-otp)** · `OneTimeCodeInput`

[`DgaInputOTP`](../src/Components/DgaInputOTP.php) · [`x-dga::input-otp`](../resources/views/components/input-otp.blade.php)

`label()`, `length()`, `submitOnCompletion()`, `size()`

---

**[Number input](components.md#number-input)** · `TextInput`

[`DgaNumberInput`](../src/Components/DgaNumberInput.php) · [`x-dga::number-input`](../resources/views/components/number-input.blade.php)

`label()`, `placeholder()`, `required()`, `maxLength()`, `readOnly()`, `prefix()`, `suffix()`, `size()`, `variant()`

---

**[Radio](components.md#radio)** · `Radio`

[`DgaRadio`](../src/Components/DgaRadio.php) · [`x-dga::radio`](../resources/views/components/radio.blade.php)

`label()`, `options()`, `inline()`, `items()`, `variant()`

---

**[Rating](components.md#rating)** · `Field`

[`DgaRating`](../src/Components/DgaRating.php) · [`x-dga::rating`](../resources/views/components/rating.blade.php)

`max()`, `allowHalf()`, `tone()`, `readOnly()`, `readOnlyOn()`, `size()`, `extraInputAttributes()`, `formatValueText()`

---

**[Search box](components.md#search-box)** · `TextInput`

[`DgaSearchBox`](../src/Components/DgaSearchBox.php) · [`x-dga::search-box`](../resources/views/components/search-box.blade.php)

`label()`, `placeholder()`, `required()`, `maxLength()`, `readOnly()`, `prefix()`, `suffix()`, `size()`, `variant()`

---

**[Select](components.md#select)** · `Select`

[`DgaSelect`](../src/Components/DgaSelect.php) · [`x-dga::select`](../resources/views/components/select.blade.php)

`label()`, `options()`, `multiple()`, `searchable()`, `preload()`, `relationship()`, `items()`, `variant()`, `size()`

---

**[Slider](components.md#slider)** · `Slider`

[`DgaSlider`](../src/Components/DgaSlider.php) · [`x-dga::slider`](../resources/views/components/slider.blade.php)

`range()`, `step()`, `tooltips()`, `size()`, `orientation()`, `inverted()`, `minStepsBetweenThumbs()`, `thumbAlignment()`, `preserveThumbOrder()`, `thumbLabels()`, `formatValue()`, `showValue()`, `readOnly()`

---

**[Switch](components.md#switch)** · `Toggle`

[`DgaSwitch`](../src/Components/DgaSwitch.php) · [`x-dga::switch`](../resources/views/components/switch.blade.php)

`label()`, `default()`, `onColor()`, `offColor()`

---

**[Tag input](components.md#tag-input)** · `TagsInput`

[`DgaTagInput`](../src/Components/DgaTagInput.php) · [`x-dga::tag-input`](../resources/views/components/tag-input.blade.php)

`label()`, `splitKeys()`, `suggestions()`, `maxTags()`, `size()`, `validate()`, `clientValidator()`, `allowDuplicates()`, `caseSensitive()`, `readOnly()`

---

**[Text input](components.md#text-input)** · `TextInput`

[`DgaTextInput`](../src/Components/DgaTextInput.php) · [`x-dga::text-input`](../resources/views/components/text-input.blade.php)

`label()`, `placeholder()`, `required()`, `maxLength()`, `readOnly()`, `prefix()`, `suffix()`, `size()`, `variant()`

---

**[Text area](components.md#textarea)** · `Textarea`

[`DgaTextarea`](../src/Components/DgaTextarea.php) · [`x-dga::textarea`](../resources/views/components/textarea.blade.php)

`label()`, `placeholder()`, `rows()`, `maxLength()`, `required()`, `readOnly()`, `variant()`

</details>

<details>
<summary>Actions & buttons (5)</summary>

**[Button](components.md#button)** · `Action`

[`DgaButton`](../src/Components/DgaButton.php) · [`x-dga::button`](../resources/views/components/button.blade.php)

`label()`, `icon()`, `action()`, `requiresConfirmation()`, `authorize()`, `href()`, `loading()`, `fullWidth()`, `variant()`

---

**[Content switcher](components.md#content-switcher)** · `ToggleButtons`

[`DgaContentSwitcher`](../src/Components/DgaContentSwitcher.php) · [`x-dga::content-switcher`](../resources/views/components/content-switcher.blade.php)

`label()`, `options()`, `grouped()`, `multiple()`, `items()`

---

**[Floating button](components.md#floating-button)** · `Action`

[`DgaFloatingButton`](../src/Components/DgaFloatingButton.php) · [`x-dga::floating-button`](../resources/views/components/floating-button.blade.php)

`label()`, `icon()`, `action()`, `requiresConfirmation()`, `authorize()`, `href()`, `loading()`, `fullWidth()`, `variant()`

---

**[Link](components.md#link)** · `Action`

[`DgaLink`](../src/Components/DgaLink.php) · [`x-dga::link`](../resources/views/components/link.blade.php)

`label()`, `icon()`, `action()`, `requiresConfirmation()`, `authorize()`, `tone()`, `inline()`, `href()`, `loading()`, `fullWidth()`

---

**[Toggle](components.md#toggle)** · `Toggle`

[`DgaToggle`](../src/Components/DgaToggle.php) · [`x-dga::toggle`](../resources/views/components/toggle.blade.php)

`label()`, `default()`, `onColor()`, `offColor()`, `size()`, `variant()`

</details>

<details>
<summary>Navigation (8)</summary>

**[Accordion](components.md#accordion)** · `Component`

[`DgaAccordion`](../src/Components/DgaAccordion.php) · [`x-dga::accordion`](../resources/views/components/accordion.blade.php)

`multiple()`, `collapsible()`, `defaultValue()`, `flush()`, `iconAlign()`, `label()`, `size()`, `items()`, `orientation()`

---

**[Breadcrumb](components.md#breadcrumb)** · `Component`

[`DgaBreadcrumb`](../src/Components/DgaBreadcrumb.php) · [`x-dga::breadcrumb`](../resources/views/components/breadcrumb.blade.php)

`breadcrumbSeparator()`, `label()`, `size()`, `items()`

---

**[Carousel](components.md#carousel)** · `Component`

[`DgaCarousel`](../src/Components/DgaCarousel.php) · [`x-dga::carousel`](../resources/views/components/carousel.blade.php)

`index()`, `loop()`, `autoplay()`, `autoplayInterval()`, `controls()`, `swipe()`, `slideGap()`, `slideSize()`, `arrowPlacement()`, `label()`, `items()`, `announce()`

---

**[Collapsible](components.md#collapsible)** · `Component`

[`DgaCollapsible`](../src/Components/DgaCollapsible.php) · [`x-dga::collapsible`](../resources/views/components/collapsible.blade.php)

`trigger()`, `open()`, `defaultOpen()`, `label()`

---

**[Pagination](components.md#pagination)** · `Component`

[`DgaPagination`](../src/Components/DgaPagination.php) · [`x-dga::pagination`](../resources/views/components/pagination.blade.php)

`page()`, `totalPages()`, `siblings()`, `href()`, `label()`, `size()`

---

**[Progress indicator](components.md#progress-indicator)** · `Component`

[`DgaProgressIndicator`](../src/Components/DgaProgressIndicator.php) · [`x-dga::progress-indicator`](../resources/views/components/progress-indicator.blade.php)

`current()`, `appearance()`, `orientation()`, `items()`

---

**[Scroll area](components.md#scroll-area)** · `Component`

[`DgaScrollArea`](../src/Components/DgaScrollArea.php) · [`x-dga::scroll-area`](../resources/views/components/scroll-area.blade.php)

`orientation()`, `height()`, `type()`, `scrollHideDelay()`, `label()`, `viewportProps()`

---

**[Tabs](components.md#tabs)** · `Tabs`

[`DgaTabs`](../src/Components/DgaTabs.php) · [`x-dga::tabs`](../resources/views/components/tabs.blade.php)

`tabs()`, `activeTab()`, `vertical()`, `items()`, `size()`

</details>

<details>
<summary>Overlays (8)</summary>

**[Command](components.md#command)** · `Component`

[`DgaCommand`](../src/Components/DgaCommand.php) · [`x-dga::command`](../resources/views/components/command.blade.php)

`trigger()`, `placeholder()`, `loop()`, `dialog()`, `shortcut()`, `shouldFilter()`, `emptyMessage()`, `label()`, `items()`, `defaultValue()`, `filter()`, `value()`, `disablePointerSelection()`, `vimBindings()`, `open()`, `defaultOpen()`, `description()`

---

**[Drawer](components.md#drawer)** · `Component`

[`DgaDrawer`](../src/Components/DgaDrawer.php) · [`x-dga::drawer`](../resources/views/components/drawer.blade.php)

`side()`, `trigger()`, `footer()`, `open()`, `dismissible()`, `showCloseButton()`, `icon()`, `size()`, `title()`, `description()`, `modal()`, `defaultOpen()`

---

**[Dropdown menu](components.md#dropdown-menu)** · `Component`

[`DgaDropdownMenu`](../src/Components/DgaDropdownMenu.php) · [`x-dga::dropdown-menu`](../resources/views/components/dropdown-menu.blade.php)

`trigger()`, `open()`, `align()`, `side()`, `sideOffset()`, `loop()`, `label()`, `items()`, `modal()`, `defaultOpen()`

---

**[Filtration](components.md#filtration)** · `Component`

[`DgaFiltration`](../src/Components/DgaFiltration.php) · [`x-dga::filtration`](../resources/views/components/filtration.blade.php)

`trigger()`, `overlay()`, `open()`, `options()`, `multiple()`, `searchable()`, `closeOnApply()`, `label()`, `size()`, `items()`

---

**[Menubar](components.md#menubar)** · `Component`

[`DgaMenubar`](../src/Components/DgaMenubar.php) · [`x-dga::menubar`](../resources/views/components/menubar.blade.php)

`loop()`, `label()`, `variant()`, `size()`, `items()`

---

**[Modal](components.md#modal)** · `Component`

[`DgaModal`](../src/Components/DgaModal.php) · [`x-dga::modal`](../resources/views/components/modal.blade.php)

`trigger()`, `footer()`, `open()`, `dismissible()`, `showCloseButton()`, `icon()`, `size()`, `title()`, `description()`, `modal()`, `defaultOpen()`

---

**[Popover](components.md#popover)** · `Component`

[`DgaPopover`](../src/Components/DgaPopover.php) · [`x-dga::popover`](../resources/views/components/popover.blade.php)

`trigger()`, `open()`, `side()`, `text()`, `title()`, `align()`, `arrow()`, `label()`, `size()`, `modal()`, `defaultOpen()`

---

**[Slideout menu](components.md#slideout-menu)** · `Component`

[`DgaSlideoutMenu`](../src/Components/DgaSlideoutMenu.php) · [`x-dga::slideout-menu`](../resources/views/components/slideout-menu.blade.php)

`trigger()`, `open()`, `footer()`, `side()`, `background()`, `title()`, `description()`, `items()`, `modal()`, `defaultOpen()`

</details>

<details>
<summary>Feedback (8)</summary>

**[Empty state](components.md#empty-state)** · `EmptyState`

[`DgaEmptyState`](../src/Components/DgaEmptyState.php) · [`x-dga::empty-state`](../resources/views/components/empty-state.blade.php)

`heading()`, `description()`, `footer()`, `title()`, `content()`, `size()`, `variant()`

---

**[Inline alert](components.md#inline-alert)** · `Callout`

[`DgaInlineAlert`](../src/Components/DgaInlineAlert.php) · [`x-dga::inline-alert`](../resources/views/components/inline-alert.blade.php)

`success()`, `warning()`, `danger()`, `actions()`, `type()`, `title()`, `content()`

---

**[Notification](components.md#notification)** · `Component`

[`DgaNotification`](../src/Components/DgaNotification.php) · [`x-dga::notification`](../resources/views/components/notification.blade.php)

`type()`, `lead()`, `icon()`, `open()`, `success()`, `dismissible()`, `title()`, `description()`

---

**[Notification toast](components.md#notification-toast)** · `Notification`

[`DgaNotificationToast`](../src/Components/DgaNotificationToast.php) · [`x-dga::notification-toast`](../resources/views/components/notification-toast.blade.php)

`title()`, `body()`, `success()`, `danger()`, `duration()`, `send()`, `variant()`, `store()`, `toastAction()`, `secondaryToastAction()`, `dispatchTo()`, `dismissFrom()`, `toToast()`

---

**[Progress](components.md#progress)** · `Component`

[`DgaProgress`](../src/Components/DgaProgress.php) · [`x-dga::progress`](../resources/views/components/progress.blade.php)

`value()`, `max()`, `progressState()`, `helperText()`, `showValue()`, `description()`, `segments()`, `circular()`, `label()`, `variant()`, `size()`, `valueLabel()`

---

**[Skeleton](components.md#skeleton)** · `Component`

[`DgaSkeleton`](../src/Components/DgaSkeleton.php) · [`x-dga::skeleton`](../resources/views/components/skeleton.blade.php)

`shape()`, `animation()`, `width()`, `height()`

---

**[Spinner](components.md#spinner)** · `Component`

[`DgaSpinner`](../src/Components/DgaSpinner.php) · [`x-dga::spinner`](../resources/views/components/spinner.blade.php)

`tone()`, `accessibleLabel()`, `label()`, `size()`

---

**[Tooltip](components.md#tooltip)** · `Component`

[`DgaTooltip`](../src/Components/DgaTooltip.php) · [`x-dga::tooltip`](../resources/views/components/tooltip.blade.php)

`trigger()`, `text()`, `side()`, `open()`, `delayDuration()`, `title()`, `align()`, `arrow()`, `label()`, `disableHoverableContent()`

</details>

<details>
<summary>Data display (16)</summary>

**[Aspect ratio](components.md#aspect-ratio)** · `Component`

[`DgaAspectRatio`](../src/Components/DgaAspectRatio.php) · [`x-dga::aspect-ratio`](../resources/views/components/aspect-ratio.blade.php)

`ratio()`

---

**[Avatar](components.md#avatar)** · `Component`

[`DgaAvatar`](../src/Components/DgaAvatar.php) · [`x-dga::avatar`](../resources/views/components/avatar.blade.php)

`src()`, `alt()`, `fallback()`, `shape()`, `status()`, `statusLabel()`, `border()`, `colorScheme()`, `label()`, `size()`

---

**[Card](components.md#card)** · `Section`

[`DgaCard`](../src/Components/DgaCard.php) · [`x-dga::card`](../resources/views/components/card.blade.php)

`heading()`, `description()`, `collapsible()`, `footerActions()`, `title()`, `content()`, `size()`, `variant()`

---

**[Code snippet](components.md#code-snippet)** · `Component`

[`DgaCodeSnippet`](../src/Components/DgaCodeSnippet.php) · [`x-dga::code-snippet`](../resources/views/components/code-snippet.blade.php)

`languages()`, `code()`, `value()`, `lineNumbers()`, `maxLines()`, `copyLabel()`, `inline()`, `showMoreLabel()`, `showLessLabel()`, `label()`, `renderCode()`

---

**[Description list](components.md#description-list)** · `Component`

[`DgaDescriptionList`](../src/Components/DgaDescriptionList.php) · [`x-dga::description-list`](../resources/views/components/description-list.blade.php)

`orientation()`, `divided()`, `items()`

---

**[Digital stamp](components.md#digital-stamp)** · `Component`

[`DgaDigitalStamp`](../src/Components/DgaDigitalStamp.php) · [`x-dga::digital-stamp`](../resources/views/components/digital-stamp.blade.php)

`extension()`, `registrationNumber()`, `registrationHref()`, `statement()`, `triggerLabel()`, `open()`

---

**[Divider](components.md#divider)** · `Component`

[`DgaDivider`](../src/Components/DgaDivider.php) · [`x-dga::divider`](../resources/views/components/divider.blade.php)

`orientation()`, `tone()`, `decorative()`, `labelPosition()`, `label()`, `variant()`

---

**[List](components.md#list)** · `Component`

[`DgaList`](../src/Components/DgaList.php) · [`x-dga::list`](../resources/views/components/list.blade.php)

`tone()`, `variant()`, `items()`

---

**[Metric](components.md#metric)** · `Component`

[`DgaMetric`](../src/Components/DgaMetric.php) · [`x-dga::metric`](../resources/views/components/metric.blade.php)

`value()`, `change()`, `trend()`, `layout()`, `changeLabel()`, `footer()`, `data()`, `changeType()`, `icon()`, `label()`

---

**[Quote](components.md#quote)** · `Component`

[`DgaQuote`](../src/Components/DgaQuote.php) · [`x-dga::quote`](../resources/views/components/quote.blade.php)

`quoteTitle()`, `author()`, `authorTitle()`, `cite()`, `whiteBackground()`, `size()`

---

**[Saudi riyal](components.md#saudi-riyal)** · `Component`

[`DgaSaudiRiyal`](../src/Components/DgaSaudiRiyal.php) · [`x-dga::saudi-riyal`](../resources/views/components/saudi-riyal.blade.php)

`value()`, `decimals()`, `numerals()`, `tone()`, `currencyLabel()`, `symbolOnly()`, `appearance()`, `locale()`, `size()`

---

**[Status tag](components.md#status-tag)** · `Component`

[`DgaStatusTag`](../src/Components/DgaStatusTag.php) · [`x-dga::status-tag`](../resources/views/components/status-tag.blade.php)

`tone()`, `status()`, `success()`, `label()`, `size()`

---

**[Structured list](components.md#structured-list)** · `Component`

[`DgaStructuredList`](../src/Components/DgaStructuredList.php) · [`x-dga::structured-list`](../resources/views/components/structured-list.blade.php)

`compact()`, `rowDivider()`, `colDivider()`, `tableColumns()`, `rows()`, `caption()`, `contained()`, `selectable()`, `selected()`, `emptyMessage()`

---

**[Table](components.md#table)** · `Component`

[`DgaTable`](../src/Components/DgaTable.php) · [`x-dga::table`](../resources/views/components/table.blade.php)

`tableColumns()`, `rows()`, `caption()`, `striped()`, `contained()`, `stickyHeader()`, `selectable()`, `selected()`, `maxHeight()`, `emptyMessage()`, `size()`

---

**[Tag](components.md#tag)** · `Component`

[`DgaTag`](../src/Components/DgaTag.php) · [`x-dga::tag`](../resources/views/components/tag.blade.php)

`success()`, `shape()`, `outlined()`, `dismissible()`, `color()`, `startIcon()`, `endIcon()`, `label()`, `variant()`, `size()`

---

**[Timeline](components.md#timeline)** · `Component`

[`DgaTimeline`](../src/Components/DgaTimeline.php) · [`x-dga::timeline`](../resources/views/components/timeline.blade.php)

`orientation()`, `size()`, `items()`

</details>

<details>
<summary>Data visualization (1)</summary>

**[Charts](components.md#charts)** · `Component`

[`DgaCharts`](../src/Components/DgaCharts.php) · [`x-dga::charts`](../resources/views/components/charts.blade.php)

`data()`, `chartType()`, `palette()`, `title()`, `legend()`, `stacked()`, `series()`, `categories()`, `donut()`, `area()`, `yMax()`, `width()`, `height()`, `xAxisLabel()`, `yAxisLabel()`, `size()`

</details>

<details>
<summary>App shell (5)</summary>

**[Footer](components.md#footer)** · `Component`

[`DgaFooter`](../src/Components/DgaFooter.php) · [`x-dga::footer`](../resources/views/components/footer.blade.php)

`caption()`, `background()`, `items()`

---

**[Header](components.md#header)** · `Component`

[`DgaHeader`](../src/Components/DgaHeader.php) · [`x-dga::header`](../resources/views/components/header.blade.php)

`title()`, `fullWidth()`, `brand()`, `href()`, `background()`, `label()`, `items()`

---

**[Logo placeholder](components.md#logo-placeholder)** · `Component`

[`DgaLogoPlaceholder`](../src/Components/DgaLogoPlaceholder.php) · [`x-dga::logo-placeholder`](../resources/views/components/logo-placeholder.blade.php)

`layout()`, `mark()`, `label()`, `size()`

---

**[Secondary navigation](components.md#second-nav-header)** · `Component`

[`DgaSecondNavHeader`](../src/Components/DgaSecondNavHeader.php) · [`x-dga::second-nav-header`](../resources/views/components/second-nav-header.blade.php)

`fullWidth()`, `background()`, `divider()`, `items()`

---

**[Sidebar](components.md#sidebar)** · `Component`

[`DgaSidebar`](../src/Components/DgaSidebar.php) · [`x-dga::sidebar`](../resources/views/components/sidebar.blade.php)

`title()`, `side()`, `collapsible()`, `footer()`, `open()`, `mobileBreakpoint()`, `variant()`, `size()`, `items()`

</details>

<details>
<summary>Provider & utilities (1)</summary>

**[DGA provider](components.md#dga-provider)** · `Component`

[`DgaProvider`](../src/Components/DgaProvider.php) · [`x-dga::dga-provider`](../resources/views/components/dga-provider.blade.php)

`dir()`, `locale()`, `mode()`, `theme()`

</details>

<!-- catalog:end -->

<a id="additional"></a>

## Additional factories

**[`DgaAvatarGroup`](../src/Components/DgaAvatarGroup.php)** · [`x-dga::avatar-group`](../resources/views/components/avatar-group.blade.php) · `Component`

`max()`, `shape()`, `size()`, `items()`

**[`DgaCircularProgress`](../src/Components/DgaCircularProgress.php)** · [`x-dga::circular-progress`](../resources/views/components/circular-progress.blade.php) · `Component`

`value()`, `max()`, `progressState()`, `showValue()`, `description()`, `segments()`, `label()`, `variant()`, `size()`

**[`DgaFieldMessage`](../src/Components/DgaFieldMessage.php)** · [`x-dga::field-message`](../resources/views/components/field-message.blade.php) · `Component`

`message()`, `icon()`, `variant()`

**[`DgaHelpIcon`](../src/Components/DgaHelpIcon.php)** · [`x-dga::help-icon`](../resources/views/components/help-icon.blade.php) · `Component`

`trigger()`, `text()`, `side()`, `open()`, `delayDuration()`, `title()`, `align()`, `arrow()`, `label()`

**[`DgaBarChart`](../src/Components/DgaBarChart.php)** · [`x-dga::charts`](../resources/views/components/charts.blade.php) · `Component`

`data()`, `chartType()`, `palette()`, `title()`, `legend()`, `stacked()`, `series()`, `categories()`, `donut()`, `area()`, `yMax()`, `width()`, `height()`, `xAxisLabel()`, `yAxisLabel()`, `size()`

**[`DgaLineChart`](../src/Components/DgaLineChart.php)** · [`x-dga::charts`](../resources/views/components/charts.blade.php) · `Component`

`data()`, `chartType()`, `palette()`, `title()`, `legend()`, `stacked()`, `series()`, `categories()`, `donut()`, `area()`, `yMax()`, `width()`, `height()`, `xAxisLabel()`, `yAxisLabel()`, `size()`

**[`DgaPieChart`](../src/Components/DgaPieChart.php)** · [`x-dga::charts`](../resources/views/components/charts.blade.php) · `Component`

`data()`, `chartType()`, `palette()`, `title()`, `legend()`, `stacked()`, `series()`, `categories()`, `donut()`, `area()`, `yMax()`, `width()`, `height()`, `xAxisLabel()`, `yAxisLabel()`, `size()`

## Adapter details

- `DgaDatePicker` defaults to Filament's native renderer. `calendar('hijri')` and `calendar('gregorian')` select the DGA calendar view. Both keep ISO values. Native display options such as affixes and the Filament date popup belong to the default renderer.
- `DgaRating` accepts whole values or half steps with `allowHalf()`. Required ratings must exceed zero. `DgaDateRangePicker` uses `['from' => '2026-03-01', 'to' => '2026-03-15']`.
- `DgaTable::tableColumns()` names the displayed data columns. Filament reserves `columns()` for layout. The same distinction applies to `slideGap()`, `progressState()` and `breadcrumbSeparator()`. Use native Filament tables for server-side sorting and filtering.
- `DgaCharts` accepts a list of label/value pairs via `data()`, or `categories()` and `series()` with named series containing numeric data. The three chart factories select `type` automatically and share the same Blade view.
- `DgaButton`, `DgaFloatingButton` and `DgaLink` are native actions. Set an accessible label and an icon when picking an icon-only button size. Use `href()` for a scheme-restricted URL. Native actions have a single icon position.
- `DgaNotification` is an inline schema element. `DgaNotificationToast::make()->send()` uses native Filament delivery by default. With [a named store](notifications-and-tags.md), `send()` flashes to the next request and `dispatchTo($this)` updates the mounted viewport. The Blade viewport manages position and duration.
- `DgaInputOTP` uses Filament's numeric OTP input. `DgaToggle` and `DgaSwitch` use the native Boolean toggle. For the reference-specific markup, standalone Blade exposes the respective individual controls.
- `DgaFileUpload` uses Filament's storage and FilePond. `dga(['accept' => '.pdf,image/*', 'maxSize' => 1048576])` accepts one MiB per file. `maxSize(1024)` expresses the same native limit in KiB.

<details>
<summary>العربية</summary>

استخدم اسم الحقل لمسار الحالة، واسمًا فريدًا للإجراء. مرّر النص إلى `content()` والحقول المتداخلة إلى `schema()`. تقبل `dga()` مصفوفة خصائص بصيغة `camelCase` أو قيمًا تحسبها دوال عند العرض.

اختر اسم المكوّن للوصول إلى المثال. يليه رابط الصنف وقالب Blade والصنف الأساسي في Filament، ثم أهم الطرق المتاحة.

ابدأ بالطرق الأصلية في Filament عند التعامل مع النماذج والجداول. يغيّر `calendar('hijri')` العرض ويحافظ على التاريخ الميلادي عند الحفظ. استخدم `tableColumns()` لأعمدة البيانات و`columns()` لتخطيط النموذج. يضيف `DgaNotification` تنبيهاً ضمن المحتوى، أما `DgaNotificationToast` فيرسل إشعار Filament بواسطة `send()`. عند استخدام زر أيقونة فقط، حدّد تسمية مفهومة لقارئ الشاشة.

</details>
