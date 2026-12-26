# PHP API · مرجع PHP

[Documentation](README.md) / [Component guide](components.en.md) / [دليل المكوّنات](components.ar.md)

Build a Filament schema with the 70 factories in `FilamentDga\Components`. Use the [method index](#methods) to find a class or [additional factories](#additional) for charts, grouped avatars and field messages.

> **Unofficial community project · مشروع مستقل غير رسمي**
> This library is independent of the Saudi Digital Government Authority (DGA). لم تصدر هيئة الحكومة الرقمية هذه الحزمة ولم تعتمدها.

## Choose a factory

- **Fields** take a state path. Use native Filament methods for validation, relationships, visibility and reactivity.
- **Actions** take a unique name. Check authorization in the action handler.
- **Display components** take a key or a native heading. Use `content()` for the default slot and `schema()` for nested fields.
- **Notifications** accept an optional identifier. Send them from a handler.

Every factory accepts `dga(['propertyName' => $value])`. A closure can receive injected Filament utilities. The default values in the guides come from Blade. Some presentation options apply only to the standalone view.

**بالعربية** — استخدم اسم الحقل لمسار الحالة، واسمًا فريدًا للإجراء. مرّر النص إلى `content()` والحقول المتداخلة إلى `schema()`. تقبل `dga()` مصفوفة خصائص بصيغة `camelCase` أو قيمًا تحسبها دوال عند العرض.

## Build a form · إنشاء نموذج

```php
use Filament\Schemas\Components\Utilities\Get;
use FilamentDga\Components\DgaDatePicker;
use FilamentDga\Components\DgaDateRangePicker;
use FilamentDga\Components\DgaModal;
use FilamentDga\Components\DgaRating;
use FilamentDga\Components\DgaSelect;
use FilamentDga\Components\DgaTag;
use FilamentDga\Components\DgaTextInput;

$schema->components([
    DgaTextInput::make('name')->label('الاسم الكامل')->live(onBlur: true)
        ->required()->maxLength(255),
    DgaSelect::make('department_id')->label('الإدارة')
        ->relationship('department', 'name')->searchable()->preload()->required(),
    DgaDatePicker::make('requested_on')->calendar('hijri')->required(),
    DgaDateRangePicker::make('period')->minDate('2026-01-01')->maxDate('2026-12-31'),
    DgaRating::make('rating')->allowHalf()->max(5),
    DgaModal::make('review')->trigger('مراجعة')->title('مراجعة الطلب')->schema([
        DgaTag::make('applicant')->content(fn (Get $get) => $get('name') ?: '—'),
    ]),
]);
```

The relationship example requires a schema bound to an Eloquent model with a `department()` relationship. With a static list, use `->options(['riyadh' => 'الرياض'])` or `->items([['value' => 'riyadh', 'label' => 'الرياض', 'disabled' => false]])` instead.

## Confirm an action · تأكيد إجراء

```php
use FilamentDga\Components\DgaAction;
use FilamentDga\Components\DgaNotificationToast;
use FilamentDga\Infolists\DgaTagEntry;
use FilamentDga\Tables\Columns\DgaStatusColumn;
use FilamentDga\Tables\Filters\DgaStatusFilter;

$action = DgaAction::make('approve')->label('اعتماد')->requiresConfirmation()
    ->action(fn () => DgaNotificationToast::make()
        ->title('تمت المراجعة')
        ->success()
        ->send());

$entry = DgaTagEntry::make('status')->variant('info-subtle');
$column = DgaStatusColumn::make('status')->sortable()
    ->tone(fn ($state) => $state === 'approved' ? 'success' : 'warning');
$filter = DgaStatusFilter::make('status')
    ->options(['approved' => 'معتمد', 'pending' => 'قيد المراجعة']);
```

Use the column and filter in a native table with `->columns([$column])->filters([$filter])`. The action example sends a notification only. For a persistent change enforce an application policy and perform the authorized write inside the action. A custom `formatStateUsing()` replaces the tag formatter on the entry or column.

<a id="methods"></a>

## Method index · فهرس الطرق

Choose a component name for its working example. The next line links to the PHP source and Blade template, followed by its Filament base. The lists show selected shortcuts beyond `make()` and `dga()`.

اختر اسم المكوّن للوصول إلى المثال. يليه رابط الصنف وقالب Blade والصنف الأساسي في Filament، ثم أهم الطرق المتاحة.

<!-- catalog:start -->

### Form inputs · حقول النماذج

**[Checkbox](components.en.md#checkbox) · [مربع اختيار](components.ar.md#checkbox)**

[`DgaCheckbox`](../src/Components/DgaCheckbox.php) · [`x-dga::checkbox`](../resources/views/components/checkbox.blade.php) · `Checkbox`

`label()`, `required()`, `accepted()`, `default()`, `size()`, `variant()`

**[Chip](components.en.md#chip) · [شريحة](components.ar.md#chip)**

[`DgaChip`](../src/Components/DgaChip.php) · [`x-dga::chip`](../resources/views/components/chip.blade.php) · `Component`

`selected()`, `rounded()`, `onColor()`, `leadingIcon()`, `trailingIcon()`, `label()`, `variant()`, `size()`

**[DatePicker](components.en.md#date-picker) · [منتقي التاريخ](components.ar.md#date-picker)**

[`DgaDatePicker`](../src/Components/DgaDatePicker.php) · [`x-dga::date-picker`](../resources/views/components/date-picker.blade.php) · `DatePicker`

`label()`, `minDate()`, `maxDate()`, `native()`, `calendar()`, `size()`, `variant()`

**[DateRangePicker](components.en.md#date-range-picker) · [منتقي نطاق التاريخ](components.ar.md#date-range-picker)**

[`DgaDateRangePicker`](../src/Components/DgaDateRangePicker.php) · [`x-dga::date-range-picker`](../resources/views/components/date-range-picker.blade.php) · `Field`

`minDate()`, `maxDate()`, `readOnly()`, `readOnlyOn()`, `size()`, `extraInputAttributes()`, `variant()`, `calendar()`

**[Dropdown](components.en.md#dropdown) · [قائمة منسدلة](components.ar.md#dropdown)**

[`DgaDropdown`](../src/Components/DgaDropdown.php) · [`x-dga::dropdown`](../resources/views/components/dropdown.blade.php) · `Select`

`label()`, `options()`, `multiple()`, `searchable()`, `preload()`, `relationship()`, `items()`, `variant()`, `size()`

**[Field](components.en.md#field) · [مجموعة الحقل](components.ar.md#field)**

[`DgaField`](../src/Components/DgaField.php) · [`x-dga::field`](../resources/views/components/field.blade.php) · `Component`

`required()`, `helperText()`, `errorMessage()`, `error()`, `helperIcon()`, `label()`

**[FileUpload](components.en.md#file-upload) · [رفع الملفات](components.ar.md#file-upload)**

[`DgaFileUpload`](../src/Components/DgaFileUpload.php) · [`x-dga::file-upload`](../resources/views/components/file-upload.blade.php) · `FileUpload`

`label()`, `multiple()`, `acceptedFileTypes()`, `maxSize()`, `maxFiles()`, `accept()`, `maxBytes()`, `variant()`

**[InputOTP](components.en.md#input-otp) · [رمز تحقق](components.ar.md#input-otp)**

[`DgaInputOTP`](../src/Components/DgaInputOTP.php) · [`x-dga::input-otp`](../resources/views/components/input-otp.blade.php) · `OneTimeCodeInput`

`label()`, `length()`, `submitOnCompletion()`, `size()`

**[NumberInput](components.en.md#number-input) · [حقل رقمي](components.ar.md#number-input)**

[`DgaNumberInput`](../src/Components/DgaNumberInput.php) · [`x-dga::number-input`](../resources/views/components/number-input.blade.php) · `TextInput`

`label()`, `placeholder()`, `required()`, `maxLength()`, `readOnly()`, `prefix()`, `suffix()`, `size()`, `variant()`

**[Radio](components.en.md#radio) · [زر اختيار](components.ar.md#radio)**

[`DgaRadio`](../src/Components/DgaRadio.php) · [`x-dga::radio`](../resources/views/components/radio.blade.php) · `Radio`

`label()`, `options()`, `inline()`, `items()`, `variant()`

**[Rating](components.en.md#rating) · [تقييم](components.ar.md#rating)**

[`DgaRating`](../src/Components/DgaRating.php) · [`x-dga::rating`](../resources/views/components/rating.blade.php) · `Field`

`max()`, `allowHalf()`, `tone()`, `readOnly()`, `readOnlyOn()`, `size()`, `extraInputAttributes()`, `formatValueText()`

**[SearchBox](components.en.md#search-box) · [مربع بحث](components.ar.md#search-box)**

[`DgaSearchBox`](../src/Components/DgaSearchBox.php) · [`x-dga::search-box`](../resources/views/components/search-box.blade.php) · `TextInput`

`label()`, `placeholder()`, `required()`, `maxLength()`, `readOnly()`, `prefix()`, `suffix()`, `size()`, `variant()`

**[Select](components.en.md#select) · [قائمة اختيار](components.ar.md#select)**

[`DgaSelect`](../src/Components/DgaSelect.php) · [`x-dga::select`](../resources/views/components/select.blade.php) · `Select`

`label()`, `options()`, `multiple()`, `searchable()`, `preload()`, `relationship()`, `items()`, `variant()`, `size()`

**[Slider](components.en.md#slider) · [شريط تمرير](components.ar.md#slider)**

[`DgaSlider`](../src/Components/DgaSlider.php) · [`x-dga::slider`](../resources/views/components/slider.blade.php) · `Slider`

`range()`, `step()`, `tooltips()`, `size()`, `orientation()`, `inverted()`, `minStepsBetweenThumbs()`, `thumbAlignment()`, `preserveThumbOrder()`, `thumbLabels()`, `formatValue()`, `showValue()`, `readOnly()`

**[Switch](components.en.md#switch) · [مفتاح تبديل](components.ar.md#switch)**

[`DgaSwitch`](../src/Components/DgaSwitch.php) · [`x-dga::switch`](../resources/views/components/switch.blade.php) · `Toggle`

`label()`, `default()`, `onColor()`, `offColor()`

**[TagInput](components.en.md#tag-input) · [حقل الوسوم](components.ar.md#tag-input)**

[`DgaTagInput`](../src/Components/DgaTagInput.php) · [`x-dga::tag-input`](../resources/views/components/tag-input.blade.php) · `TagsInput`

`label()`, `splitKeys()`, `suggestions()`, `maxTags()`, `size()`, `validate()`, `clientValidator()`, `allowDuplicates()`, `caseSensitive()`, `readOnly()`

**[TextInput](components.en.md#text-input) · [حقل نصي](components.ar.md#text-input)**

[`DgaTextInput`](../src/Components/DgaTextInput.php) · [`x-dga::text-input`](../resources/views/components/text-input.blade.php) · `TextInput`

`label()`, `placeholder()`, `required()`, `maxLength()`, `readOnly()`, `prefix()`, `suffix()`, `size()`, `variant()`

**[Textarea](components.en.md#textarea) · [منطقة نصية](components.ar.md#textarea)**

[`DgaTextarea`](../src/Components/DgaTextarea.php) · [`x-dga::textarea`](../resources/views/components/textarea.blade.php) · `Textarea`

`label()`, `placeholder()`, `rows()`, `maxLength()`, `required()`, `readOnly()`, `variant()`

### Actions & buttons · الأزرار والإجراءات

**[Button](components.en.md#button) · [زر](components.ar.md#button)**

[`DgaButton`](../src/Components/DgaButton.php) · [`x-dga::button`](../resources/views/components/button.blade.php) · `Action`

`label()`, `icon()`, `action()`, `requiresConfirmation()`, `authorize()`, `href()`, `loading()`, `fullWidth()`, `variant()`

**[ContentSwitcher](components.en.md#content-switcher) · [مبدل المحتوى](components.ar.md#content-switcher)**

[`DgaContentSwitcher`](../src/Components/DgaContentSwitcher.php) · [`x-dga::content-switcher`](../resources/views/components/content-switcher.blade.php) · `ToggleButtons`

`label()`, `options()`, `grouped()`, `multiple()`, `items()`

**[FloatingButton](components.en.md#floating-button) · [زر عائم](components.ar.md#floating-button)**

[`DgaFloatingButton`](../src/Components/DgaFloatingButton.php) · [`x-dga::floating-button`](../resources/views/components/floating-button.blade.php) · `Action`

`label()`, `icon()`, `action()`, `requiresConfirmation()`, `authorize()`, `href()`, `loading()`, `fullWidth()`, `variant()`

**[Link](components.en.md#link) · [رابط](components.ar.md#link)**

[`DgaLink`](../src/Components/DgaLink.php) · [`x-dga::link`](../resources/views/components/link.blade.php) · `Action`

`label()`, `icon()`, `action()`, `requiresConfirmation()`, `authorize()`, `tone()`, `inline()`, `href()`, `loading()`, `fullWidth()`

**[Toggle](components.en.md#toggle) · [زر تبديل](components.ar.md#toggle)**

[`DgaToggle`](../src/Components/DgaToggle.php) · [`x-dga::toggle`](../resources/views/components/toggle.blade.php) · `Toggle`

`label()`, `default()`, `onColor()`, `offColor()`, `size()`, `variant()`

### Navigation · التنقّل

**[Accordion](components.en.md#accordion) · [أكورديون](components.ar.md#accordion)**

[`DgaAccordion`](../src/Components/DgaAccordion.php) · [`x-dga::accordion`](../resources/views/components/accordion.blade.php) · `Component`

`multiple()`, `collapsible()`, `defaultValue()`, `flush()`, `iconAlign()`, `label()`, `size()`, `items()`, `orientation()`

**[Breadcrumb](components.en.md#breadcrumb) · [مسار تنقل](components.ar.md#breadcrumb)**

[`DgaBreadcrumb`](../src/Components/DgaBreadcrumb.php) · [`x-dga::breadcrumb`](../resources/views/components/breadcrumb.blade.php) · `Component`

`breadcrumbSeparator()`, `label()`, `size()`, `items()`

**[Carousel](components.en.md#carousel) · [معرض متحرك](components.ar.md#carousel)**

[`DgaCarousel`](../src/Components/DgaCarousel.php) · [`x-dga::carousel`](../resources/views/components/carousel.blade.php) · `Component`

`index()`, `loop()`, `autoplay()`, `autoplayInterval()`, `controls()`, `swipe()`, `slideGap()`, `slideSize()`, `arrowPlacement()`, `label()`, `items()`, `announce()`

**[Collapsible](components.en.md#collapsible) · [عنصر قابل للطي](components.ar.md#collapsible)**

[`DgaCollapsible`](../src/Components/DgaCollapsible.php) · [`x-dga::collapsible`](../resources/views/components/collapsible.blade.php) · `Component`

`trigger()`, `open()`, `defaultOpen()`, `label()`

**[Pagination](components.en.md#pagination) · [ترقيم صفحات](components.ar.md#pagination)**

[`DgaPagination`](../src/Components/DgaPagination.php) · [`x-dga::pagination`](../resources/views/components/pagination.blade.php) · `Component`

`page()`, `totalPages()`, `siblings()`, `href()`, `label()`, `size()`

**[ProgressIndicator](components.en.md#progress-indicator) · [مؤشر خطوات](components.ar.md#progress-indicator)**

[`DgaProgressIndicator`](../src/Components/DgaProgressIndicator.php) · [`x-dga::progress-indicator`](../resources/views/components/progress-indicator.blade.php) · `Component`

`current()`, `appearance()`, `orientation()`, `items()`

**[ScrollArea](components.en.md#scroll-area) · [منطقة تمرير](components.ar.md#scroll-area)**

[`DgaScrollArea`](../src/Components/DgaScrollArea.php) · [`x-dga::scroll-area`](../resources/views/components/scroll-area.blade.php) · `Component`

`orientation()`, `height()`, `type()`, `scrollHideDelay()`, `label()`, `viewportProps()`

**[Tabs](components.en.md#tabs) · [تبويبات](components.ar.md#tabs)**

[`DgaTabs`](../src/Components/DgaTabs.php) · [`x-dga::tabs`](../resources/views/components/tabs.blade.php) · `Tabs`

`tabs()`, `activeTab()`, `vertical()`, `items()`, `size()`

### Overlays · النوافذ والقوائم

**[Command](components.en.md#command) · [لوحة أوامر](components.ar.md#command)**

[`DgaCommand`](../src/Components/DgaCommand.php) · [`x-dga::command`](../resources/views/components/command.blade.php) · `Component`

`trigger()`, `placeholder()`, `loop()`, `dialog()`, `shortcut()`, `shouldFilter()`, `emptyMessage()`, `label()`, `items()`, `defaultValue()`, `filter()`, `value()`, `disablePointerSelection()`, `vimBindings()`, `open()`, `defaultOpen()`, `description()`

**[Drawer](components.en.md#drawer) · [لوح جانبي](components.ar.md#drawer)**

[`DgaDrawer`](../src/Components/DgaDrawer.php) · [`x-dga::drawer`](../resources/views/components/drawer.blade.php) · `Component`

`side()`, `trigger()`, `footer()`, `open()`, `dismissible()`, `showCloseButton()`, `icon()`, `size()`, `title()`, `description()`, `modal()`, `defaultOpen()`

**[DropdownMenu](components.en.md#dropdown-menu) · [قائمة إجراءات](components.ar.md#dropdown-menu)**

[`DgaDropdownMenu`](../src/Components/DgaDropdownMenu.php) · [`x-dga::dropdown-menu`](../resources/views/components/dropdown-menu.blade.php) · `Component`

`trigger()`, `open()`, `align()`, `side()`, `sideOffset()`, `loop()`, `label()`, `items()`, `modal()`, `defaultOpen()`

**[Filtration](components.en.md#filtration) · [لوح تصفية](components.ar.md#filtration)**

[`DgaFiltration`](../src/Components/DgaFiltration.php) · [`x-dga::filtration`](../resources/views/components/filtration.blade.php) · `Component`

`trigger()`, `overlay()`, `open()`, `options()`, `multiple()`, `searchable()`, `closeOnApply()`, `label()`, `size()`, `items()`

**[Menubar](components.en.md#menubar) · [شريط قوائم](components.ar.md#menubar)**

[`DgaMenubar`](../src/Components/DgaMenubar.php) · [`x-dga::menubar`](../resources/views/components/menubar.blade.php) · `Component`

`loop()`, `label()`, `variant()`, `size()`, `items()`

**[Modal](components.en.md#modal) · [نافذة حوار](components.ar.md#modal)**

[`DgaModal`](../src/Components/DgaModal.php) · [`x-dga::modal`](../resources/views/components/modal.blade.php) · `Component`

`trigger()`, `footer()`, `open()`, `dismissible()`, `showCloseButton()`, `icon()`, `size()`, `title()`, `description()`, `modal()`, `defaultOpen()`

**[Popover](components.en.md#popover) · [لوح منبثق](components.ar.md#popover)**

[`DgaPopover`](../src/Components/DgaPopover.php) · [`x-dga::popover`](../resources/views/components/popover.blade.php) · `Component`

`trigger()`, `open()`, `side()`, `text()`, `title()`, `align()`, `arrow()`, `label()`, `size()`, `modal()`, `defaultOpen()`

**[SlideoutMenu](components.en.md#slideout-menu) · [قائمة منزلقة](components.ar.md#slideout-menu)**

[`DgaSlideoutMenu`](../src/Components/DgaSlideoutMenu.php) · [`x-dga::slideout-menu`](../resources/views/components/slideout-menu.blade.php) · `Component`

`trigger()`, `open()`, `footer()`, `side()`, `background()`, `title()`, `description()`, `items()`, `modal()`, `defaultOpen()`

### Feedback · التنبيهات وحالات الانتظار

**[EmptyState](components.en.md#empty-state) · [حالة فارغة](components.ar.md#empty-state)**

[`DgaEmptyState`](../src/Components/DgaEmptyState.php) · [`x-dga::empty-state`](../resources/views/components/empty-state.blade.php) · `EmptyState`

`heading()`, `description()`, `footer()`, `title()`, `content()`, `size()`, `variant()`

**[InlineAlert](components.en.md#inline-alert) · [تنبيه مضمن](components.ar.md#inline-alert)**

[`DgaInlineAlert`](../src/Components/DgaInlineAlert.php) · [`x-dga::inline-alert`](../resources/views/components/inline-alert.blade.php) · `Callout`

`success()`, `warning()`, `danger()`, `actions()`, `type()`, `title()`, `content()`

**[Notification](components.en.md#notification) · [إشعار](components.ar.md#notification)**

[`DgaNotification`](../src/Components/DgaNotification.php) · [`x-dga::notification`](../resources/views/components/notification.blade.php) · `Component`

`type()`, `lead()`, `icon()`, `open()`, `success()`, `dismissible()`, `title()`, `description()`

**[NotificationToast](components.en.md#notification-toast) · [إشعار منبثق](components.ar.md#notification-toast)**

[`DgaNotificationToast`](../src/Components/DgaNotificationToast.php) · [`x-dga::notification-toast`](../resources/views/components/notification-toast.blade.php) · `Notification`

`title()`, `body()`, `success()`, `danger()`, `duration()`, `send()`, `variant()`, `store()`, `toastAction()`, `secondaryToastAction()`, `dispatchTo()`, `dismissFrom()`, `toToast()`

**[Progress](components.en.md#progress) · [مؤشر تقدم](components.ar.md#progress)**

[`DgaProgress`](../src/Components/DgaProgress.php) · [`x-dga::progress`](../resources/views/components/progress.blade.php) · `Component`

`value()`, `max()`, `progressState()`, `helperText()`, `showValue()`, `description()`, `segments()`, `circular()`, `label()`, `variant()`, `size()`, `valueLabel()`

**[Skeleton](components.en.md#skeleton) · [هيكل تحميل](components.ar.md#skeleton)**

[`DgaSkeleton`](../src/Components/DgaSkeleton.php) · [`x-dga::skeleton`](../resources/views/components/skeleton.blade.php) · `Component`

`shape()`, `animation()`, `width()`, `height()`

**[Spinner](components.en.md#spinner) · [مؤشر تحميل](components.ar.md#spinner)**

[`DgaSpinner`](../src/Components/DgaSpinner.php) · [`x-dga::spinner`](../resources/views/components/spinner.blade.php) · `Component`

`tone()`, `accessibleLabel()`, `label()`, `size()`

**[Tooltip](components.en.md#tooltip) · [تلميح](components.ar.md#tooltip)**

[`DgaTooltip`](../src/Components/DgaTooltip.php) · [`x-dga::tooltip`](../resources/views/components/tooltip.blade.php) · `Component`

`trigger()`, `text()`, `side()`, `open()`, `delayDuration()`, `title()`, `align()`, `arrow()`, `label()`, `disableHoverableContent()`

### Data display · عرض البيانات

**[AspectRatio](components.en.md#aspect-ratio) · [نسبة الأبعاد](components.ar.md#aspect-ratio)**

[`DgaAspectRatio`](../src/Components/DgaAspectRatio.php) · [`x-dga::aspect-ratio`](../resources/views/components/aspect-ratio.blade.php) · `Component`

`ratio()`

**[Avatar](components.en.md#avatar) · [صورة رمزية](components.ar.md#avatar)**

[`DgaAvatar`](../src/Components/DgaAvatar.php) · [`x-dga::avatar`](../resources/views/components/avatar.blade.php) · `Component`

`src()`, `alt()`, `fallback()`, `shape()`, `status()`, `statusLabel()`, `border()`, `colorScheme()`, `label()`, `size()`

**[Card](components.en.md#card) · [بطاقة](components.ar.md#card)**

[`DgaCard`](../src/Components/DgaCard.php) · [`x-dga::card`](../resources/views/components/card.blade.php) · `Section`

`heading()`, `description()`, `collapsible()`, `footerActions()`, `title()`, `content()`, `size()`, `variant()`

**[CodeSnippet](components.en.md#code-snippet) · [مقتطف كود](components.ar.md#code-snippet)**

[`DgaCodeSnippet`](../src/Components/DgaCodeSnippet.php) · [`x-dga::code-snippet`](../resources/views/components/code-snippet.blade.php) · `Component`

`languages()`, `code()`, `value()`, `lineNumbers()`, `maxLines()`, `copyLabel()`, `inline()`, `showMoreLabel()`, `showLessLabel()`, `label()`, `renderCode()`

**[DescriptionList](components.en.md#description-list) · [قائمة وصف](components.ar.md#description-list)**

[`DgaDescriptionList`](../src/Components/DgaDescriptionList.php) · [`x-dga::description-list`](../resources/views/components/description-list.blade.php) · `Component`

`orientation()`, `divided()`, `items()`

**[DigitalStamp](components.en.md#digital-stamp) · [ختم رقمي](components.ar.md#digital-stamp)**

[`DgaDigitalStamp`](../src/Components/DgaDigitalStamp.php) · [`x-dga::digital-stamp`](../resources/views/components/digital-stamp.blade.php) · `Component`

`extension()`, `registrationNumber()`, `registrationHref()`, `statement()`, `triggerLabel()`, `open()`

**[Divider](components.en.md#divider) · [فاصل](components.ar.md#divider)**

[`DgaDivider`](../src/Components/DgaDivider.php) · [`x-dga::divider`](../resources/views/components/divider.blade.php) · `Component`

`orientation()`, `tone()`, `decorative()`, `labelPosition()`, `label()`, `variant()`

**[List](components.en.md#list) · [قائمة](components.ar.md#list)**

[`DgaList`](../src/Components/DgaList.php) · [`x-dga::list`](../resources/views/components/list.blade.php) · `Component`

`tone()`, `variant()`, `items()`

**[Metric](components.en.md#metric) · [مؤشر أداء](components.ar.md#metric)**

[`DgaMetric`](../src/Components/DgaMetric.php) · [`x-dga::metric`](../resources/views/components/metric.blade.php) · `Component`

`value()`, `change()`, `trend()`, `layout()`, `changeLabel()`, `footer()`, `data()`, `changeType()`, `icon()`, `label()`

**[Quote](components.en.md#quote) · [اقتباس](components.ar.md#quote)**

[`DgaQuote`](../src/Components/DgaQuote.php) · [`x-dga::quote`](../resources/views/components/quote.blade.php) · `Component`

`quoteTitle()`, `author()`, `authorTitle()`, `cite()`, `whiteBackground()`, `size()`

**[SaudiRiyal](components.en.md#saudi-riyal) · [الريال السعودي](components.ar.md#saudi-riyal)**

[`DgaSaudiRiyal`](../src/Components/DgaSaudiRiyal.php) · [`x-dga::saudi-riyal`](../resources/views/components/saudi-riyal.blade.php) · `Component`

`value()`, `decimals()`, `numerals()`, `tone()`, `currencyLabel()`, `symbolOnly()`, `appearance()`, `locale()`, `size()`

**[StatusTag](components.en.md#status-tag) · [وسم الحالة](components.ar.md#status-tag)**

[`DgaStatusTag`](../src/Components/DgaStatusTag.php) · [`x-dga::status-tag`](../resources/views/components/status-tag.blade.php) · `Component`

`tone()`, `status()`, `success()`, `label()`, `size()`

**[StructuredList](components.en.md#structured-list) · [قائمة منظمة](components.ar.md#structured-list)**

[`DgaStructuredList`](../src/Components/DgaStructuredList.php) · [`x-dga::structured-list`](../resources/views/components/structured-list.blade.php) · `Component`

`compact()`, `rowDivider()`, `colDivider()`, `tableColumns()`, `rows()`, `caption()`, `contained()`, `selectable()`, `selected()`, `emptyMessage()`

**[Table](components.en.md#table) · [جدول](components.ar.md#table)**

[`DgaTable`](../src/Components/DgaTable.php) · [`x-dga::table`](../resources/views/components/table.blade.php) · `Component`

`tableColumns()`, `rows()`, `caption()`, `striped()`, `contained()`, `stickyHeader()`, `selectable()`, `selected()`, `maxHeight()`, `emptyMessage()`, `size()`

**[Tag](components.en.md#tag) · [وسم](components.ar.md#tag)**

[`DgaTag`](../src/Components/DgaTag.php) · [`x-dga::tag`](../resources/views/components/tag.blade.php) · `Component`

`success()`, `shape()`, `outlined()`, `dismissible()`, `color()`, `startIcon()`, `endIcon()`, `label()`, `variant()`, `size()`

**[Timeline](components.en.md#timeline) · [مخطط زمني](components.ar.md#timeline)**

[`DgaTimeline`](../src/Components/DgaTimeline.php) · [`x-dga::timeline`](../resources/views/components/timeline.blade.php) · `Component`

`orientation()`, `size()`, `items()`

### Data visualization · الرسوم البيانية

**[Charts](components.en.md#charts) · [مخططات](components.ar.md#charts)**

[`DgaCharts`](../src/Components/DgaCharts.php) · [`x-dga::charts`](../resources/views/components/charts.blade.php) · `Component`

`data()`, `chartType()`, `palette()`, `title()`, `legend()`, `stacked()`, `series()`, `categories()`, `donut()`, `area()`, `yMax()`, `width()`, `height()`, `xAxisLabel()`, `yAxisLabel()`, `size()`

### App shell · هيكل الصفحة

**[Footer](components.en.md#footer) · [التذييل](components.ar.md#footer)**

[`DgaFooter`](../src/Components/DgaFooter.php) · [`x-dga::footer`](../resources/views/components/footer.blade.php) · `Component`

`caption()`, `background()`, `items()`

**[Header](components.en.md#header) · [الترويسة](components.ar.md#header)**

[`DgaHeader`](../src/Components/DgaHeader.php) · [`x-dga::header`](../resources/views/components/header.blade.php) · `Component`

`title()`, `fullWidth()`, `brand()`, `href()`, `background()`, `label()`, `items()`

**[LogoPlaceholder](components.en.md#logo-placeholder) · [موضع الشعار](components.ar.md#logo-placeholder)**

[`DgaLogoPlaceholder`](../src/Components/DgaLogoPlaceholder.php) · [`x-dga::logo-placeholder`](../resources/views/components/logo-placeholder.blade.php) · `Component`

`layout()`, `mark()`, `label()`, `size()`

**[SecondNavHeader](components.en.md#second-nav-header) · [شريط التنقل الثانوي](components.ar.md#second-nav-header)**

[`DgaSecondNavHeader`](../src/Components/DgaSecondNavHeader.php) · [`x-dga::second-nav-header`](../resources/views/components/second-nav-header.blade.php) · `Component`

`fullWidth()`, `background()`, `divider()`, `items()`

**[Sidebar](components.en.md#sidebar) · [شريط جانبي](components.ar.md#sidebar)**

[`DgaSidebar`](../src/Components/DgaSidebar.php) · [`x-dga::sidebar`](../resources/views/components/sidebar.blade.php) · `Component`

`title()`, `side()`, `collapsible()`, `footer()`, `open()`, `mobileBreakpoint()`, `variant()`, `size()`, `items()`

### Provider & utilities · اللغة والمظهر

**[DgaProvider](components.en.md#dga-provider) · [المزود](components.ar.md#dga-provider)**

[`DgaProvider`](../src/Components/DgaProvider.php) · [`x-dga::dga-provider`](../resources/views/components/dga-provider.blade.php) · `Component`

`dir()`, `locale()`, `mode()`, `theme()`

<!-- catalog:end -->

<a id="additional"></a>

## Additional factories · مكوّنات إضافية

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

## Adapter details · ملاحظات التكامل

- `DgaDatePicker` defaults to Filament's native renderer. `calendar('hijri')` and `calendar('gregorian')` select the DGA calendar view. Both keep ISO values. Native display options such as affixes and the Filament date popup belong to the default renderer.
- `DgaRating` accepts whole values or half steps with `allowHalf()`. Required ratings must exceed zero. `DgaDateRangePicker` uses `['from' => '2026-03-01', 'to' => '2026-03-15']`.
- `DgaTable::tableColumns()` names the displayed data columns. Filament reserves `columns()` for layout. The same distinction applies to `slideGap()`, `progressState()` and `breadcrumbSeparator()`. Use native Filament tables for server-side sorting and filtering.
- `DgaCharts` accepts a list of label/value pairs via `data()`, or `categories()` and `series()` with named series containing numeric data. The three chart factories select `type` automatically and share the same Blade view.
- `DgaButton`, `DgaFloatingButton` and `DgaLink` are native actions. Set an accessible label and an icon when picking an icon-only button size. Use `href()` for a scheme-restricted URL. Native actions have a single icon position.
- `DgaNotification` is an inline schema element. `DgaNotificationToast::make()->send()` uses native Filament delivery by default. With [a named store](notifications-and-tags.md), `send()` flashes to the next request and `dispatchTo($this)` updates the mounted viewport. The Blade viewport manages position and duration.
- `DgaInputOTP` uses Filament's numeric OTP input. `DgaToggle` and `DgaSwitch` use the native Boolean toggle. For the reference-specific markup, standalone Blade exposes the respective individual controls.
- `DgaFileUpload` uses Filament's storage and FilePond. `dga(['accept' => '.pdf,image/*', 'maxSize' => 1048576])` accepts one MiB per file. `maxSize(1024)` expresses the same native limit in KiB.

ابدأ بالطرق الأصلية في Filament عند التعامل مع النماذج والجداول. يغيّر `calendar('hijri')` العرض ويحافظ على التاريخ الميلادي عند الحفظ. استخدم `tableColumns()` لأعمدة البيانات و`columns()` لتخطيط النموذج. يضيف `DgaNotification` تنبيهاً ضمن المحتوى، أما `DgaNotificationToast` فيرسل إشعار Filament بواسطة `send()`. عند استخدام زر أيقونة فقط، حدّد تسمية مفهومة لقارئ الشاشة.
