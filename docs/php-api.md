# PHP API · مرجع واجهة PHP

**Unofficial community project.** This package is not issued, maintained, endorsed or certified by Saudi Arabia’s Digital Government Authority (DGA).

**مشروع مستقل غير رسمي.** لا تتبع الحزمة هيئة الحكومة الرقمية السعودية، ولم تصدرها الهيئة أو تعتمدها ولا تتولى صيانتها.

[Complete guide for all 70 components · دليل المكونات السبعين](components.md) · [Safari and VoiceOver checks · فحص قارئ الشاشة](safari.md)

Use the classes under `FilamentDga\Components`. All 70 catalog families have dedicated factories. The table links the PHP implementation and standalone Blade view. The extra factories below the table cover selected compound elements. Pass a unique field or action name, a display component key or the heading expected by the native layout. A notification's optional argument is its ID.

Each factory accepts `->dga(['propertyName' => $value])`. A value may be a closure evaluated with Filament's dependency injection. With schema display components, use `content()` for the default slot, `schema()` for nested controls and `extraAttributes()` for trusted template attributes. Filament methods such as `visible()`, `disabled()`, `live()`, `default()`, `required()`, `relationship()` and `authorize()` remain available on the corresponding native types.

For display components, the linked view's `@props` declaration defines the supported names and defaults. For native subclasses, prefer Filament's own methods. The adapter maps common labels, options, values and constraints to the appropriate native methods. A React callback name in an array does not register a browser listener. Use the Blade component's DOM events or native Filament action and state hooks. Some styling options are specific to the standalone view. See [architecture](architecture.md) and [migration matrix](component-migration-matrix.md).

توجد جميع الأصناف في النطاق `FilamentDga\Components`. يربط الجدول كل مكوّن بصنف PHP وقالب Blade ويعرض أهم الطرق المتاحة. استخدم اسماً فريداً للحقل أو الإجراء، ومرّر النص إلى `content()` في مكونات العرض أو استخدم `schema()` لدمج حقول متداخلة. تستقبل `dga()` مصفوفة من الخصائص بأسماء camelCase، ويمكن أن تكون القيمة دالة تُقيّم عند العرض. استخدم طرق Filament الأصلية للعلاقات والتحقق والصلاحيات، وأحداث Blade للتفاعل في المتصفح.

The [command and slider guide](commands-and-sliders.md) covers the scorer, controlled selection and range handling. [Overlay behavior](overlays.md) covers modal and nonmodal focus management. See [toast queues and tag validation](notifications-and-tags.md) for named stores and browser and server validators.

## Usage · أمثلة الاستخدام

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

```php
use FilamentDga\Components\DgaAction;
use FilamentDga\Components\DgaNotificationToast;
use FilamentDga\Infolists\DgaTagEntry;
use FilamentDga\Tables\Columns\DgaStatusColumn;
use FilamentDga\Tables\Filters\DgaStatusFilter;

$action = DgaAction::make('approve')->label('اعتماد')->requiresConfirmation()
    ->action(fn () => DgaNotificationToast::make()->title('تمت المراجعة')->success()->send());

$entry = DgaTagEntry::make('status')->variant('info-subtle');
$column = DgaStatusColumn::make('status')->sortable()
    ->tone(fn ($state) => $state === 'approved' ? 'success' : 'warning');
$filter = DgaStatusFilter::make('status')
    ->options(['approved' => 'معتمد', 'pending' => 'قيد المراجعة']);
```

Use the column and filter in a native table with `->columns([$column])->filters([$filter])`. The action example sends a notification only. For a persistent change enforce an application policy and perform the authorized write inside the action. A custom `formatStateUsing()` replaces the tag formatter on the entry or column.

## Method index · فهرس الطرق

The method column lists DGA shortcuts and selected inherited methods. `make()`, `dga()` and shared schema methods are omitted for space. The base column identifies the Filament type at the integration boundary.

| Class · الصنف | Blade | Filament base | Selected methods · الطرق |
|---|---|---|---|
| [`DgaAccordion`](../src/Components/DgaAccordion.php) أكورديون | [`x-dga::accordion`](../resources/views/components/accordion.blade.php) | `Component` | `multiple()`, `collapsible()`, `defaultValue()`, `flush()`, `iconAlign()`, `label()`, `size()`, `items()`, `orientation()` |
| [`DgaAspectRatio`](../src/Components/DgaAspectRatio.php) نسبة الأبعاد | [`x-dga::aspect-ratio`](../resources/views/components/aspect-ratio.blade.php) | `Component` | `ratio()` |
| [`DgaAvatar`](../src/Components/DgaAvatar.php) صورة رمزية | [`x-dga::avatar`](../resources/views/components/avatar.blade.php) | `Component` | `src()`, `alt()`, `fallback()`, `shape()`, `status()`, `statusLabel()`, `border()`, `colorScheme()`, `label()`, `size()` |
| [`DgaBreadcrumb`](../src/Components/DgaBreadcrumb.php) مسار تنقل | [`x-dga::breadcrumb`](../resources/views/components/breadcrumb.blade.php) | `Component` | `breadcrumbSeparator()`, `label()`, `size()`, `items()` |
| [`DgaButton`](../src/Components/DgaButton.php) زر | [`x-dga::button`](../resources/views/components/button.blade.php) | `Action` | `label()`, `icon()`, `action()`, `requiresConfirmation()`, `authorize()`, `href()`, `loading()`, `fullWidth()`, `variant()` |
| [`DgaCard`](../src/Components/DgaCard.php) بطاقة | [`x-dga::card`](../resources/views/components/card.blade.php) | `Section` | `heading()`, `description()`, `collapsible()`, `footerActions()`, `title()`, `content()`, `size()`, `variant()` |
| [`DgaCarousel`](../src/Components/DgaCarousel.php) معرض متحرك | [`x-dga::carousel`](../resources/views/components/carousel.blade.php) | `Component` | `index()`, `loop()`, `autoplay()`, `autoplayInterval()`, `controls()`, `swipe()`, `slideGap()`, `slideSize()`, `arrowPlacement()`, `label()`, `items()`, `announce()` |
| [`DgaCharts`](../src/Components/DgaCharts.php) مخططات | [`x-dga::charts`](../resources/views/components/charts.blade.php) | `Component` | `data()`, `chartType()`, `palette()`, `title()`, `legend()`, `stacked()`, `series()`, `categories()`, `donut()`, `area()`, `yMax()`, `width()`, `height()`, `xAxisLabel()`, `yAxisLabel()`, `size()` |
| [`DgaCheckbox`](../src/Components/DgaCheckbox.php) مربع اختيار | [`x-dga::checkbox`](../resources/views/components/checkbox.blade.php) | `Checkbox` | `label()`, `required()`, `accepted()`, `default()`, `size()`, `variant()` |
| [`DgaChip`](../src/Components/DgaChip.php) شريحة | [`x-dga::chip`](../resources/views/components/chip.blade.php) | `Component` | `selected()`, `rounded()`, `onColor()`, `leadingIcon()`, `trailingIcon()`, `label()`, `variant()`, `size()` |
| [`DgaCodeSnippet`](../src/Components/DgaCodeSnippet.php) مقتطف كود | [`x-dga::code-snippet`](../resources/views/components/code-snippet.blade.php) | `Component` | `languages()`, `code()`, `value()`, `lineNumbers()`, `maxLines()`, `copyLabel()`, `inline()`, `showMoreLabel()`, `showLessLabel()`, `label()`, `renderCode()` |
| [`DgaCollapsible`](../src/Components/DgaCollapsible.php) عنصر قابل للطي | [`x-dga::collapsible`](../resources/views/components/collapsible.blade.php) | `Component` | `trigger()`, `open()`, `defaultOpen()`, `label()` |
| [`DgaCommand`](../src/Components/DgaCommand.php) لوحة أوامر | [`x-dga::command`](../resources/views/components/command.blade.php) | `Component` | `trigger()`, `placeholder()`, `loop()`, `dialog()`, `shortcut()`, `shouldFilter()`, `emptyMessage()`, `label()`, `items()`, `defaultValue()`, `filter()`, `value()`, `disablePointerSelection()`, `vimBindings()`, `open()`, `defaultOpen()`, `description()` |
| [`DgaContentSwitcher`](../src/Components/DgaContentSwitcher.php) مبدل المحتوى | [`x-dga::content-switcher`](../resources/views/components/content-switcher.blade.php) | `ToggleButtons` | `label()`, `options()`, `grouped()`, `multiple()`, `items()` |
| [`DgaDatePicker`](../src/Components/DgaDatePicker.php) منتقي التاريخ | [`x-dga::date-picker`](../resources/views/components/date-picker.blade.php) | `DatePicker` | `label()`, `minDate()`, `maxDate()`, `native()`, `calendar()`, `size()`, `variant()` |
| [`DgaDateRangePicker`](../src/Components/DgaDateRangePicker.php) منتقي نطاق التاريخ | [`x-dga::date-range-picker`](../resources/views/components/date-range-picker.blade.php) | `Field` | `minDate()`, `maxDate()`, `readOnly()`, `readOnlyOn()`, `size()`, `extraInputAttributes()`, `variant()`, `calendar()` |
| [`DgaDescriptionList`](../src/Components/DgaDescriptionList.php) قائمة وصف | [`x-dga::description-list`](../resources/views/components/description-list.blade.php) | `Component` | `orientation()`, `divided()`, `items()` |
| [`DgaProvider`](../src/Components/DgaProvider.php) المزود | [`x-dga::dga-provider`](../resources/views/components/dga-provider.blade.php) | `Component` | `dir()`, `locale()`, `mode()`, `theme()` |
| [`DgaDigitalStamp`](../src/Components/DgaDigitalStamp.php) ختم رقمي | [`x-dga::digital-stamp`](../resources/views/components/digital-stamp.blade.php) | `Component` | `extension()`, `registrationNumber()`, `registrationHref()`, `statement()`, `triggerLabel()`, `open()` |
| [`DgaDivider`](../src/Components/DgaDivider.php) فاصل | [`x-dga::divider`](../resources/views/components/divider.blade.php) | `Component` | `orientation()`, `tone()`, `decorative()`, `labelPosition()`, `label()`, `variant()` |
| [`DgaDrawer`](../src/Components/DgaDrawer.php) لوح جانبي | [`x-dga::drawer`](../resources/views/components/drawer.blade.php) | `Component` | `side()`, `trigger()`, `footer()`, `open()`, `dismissible()`, `showCloseButton()`, `icon()`, `size()`, `title()`, `description()`, `modal()`, `defaultOpen()` |
| [`DgaDropdown`](../src/Components/DgaDropdown.php) قائمة منسدلة | [`x-dga::dropdown`](../resources/views/components/dropdown.blade.php) | `Select` | `label()`, `options()`, `multiple()`, `searchable()`, `preload()`, `relationship()`, `items()`, `variant()`, `size()` |
| [`DgaDropdownMenu`](../src/Components/DgaDropdownMenu.php) قائمة إجراءات | [`x-dga::dropdown-menu`](../resources/views/components/dropdown-menu.blade.php) | `Component` | `trigger()`, `open()`, `align()`, `side()`, `sideOffset()`, `loop()`, `label()`, `items()`, `modal()`, `defaultOpen()` |
| [`DgaEmptyState`](../src/Components/DgaEmptyState.php) حالة فارغة | [`x-dga::empty-state`](../resources/views/components/empty-state.blade.php) | `EmptyState` | `heading()`, `description()`, `footer()`, `title()`, `content()`, `size()`, `variant()` |
| [`DgaField`](../src/Components/DgaField.php) مجموعة الحقل | [`x-dga::field`](../resources/views/components/field.blade.php) | `Component` | `required()`, `helperText()`, `errorMessage()`, `error()`, `helperIcon()`, `label()` |
| [`DgaFileUpload`](../src/Components/DgaFileUpload.php) رفع الملفات | [`x-dga::file-upload`](../resources/views/components/file-upload.blade.php) | `FileUpload` | `label()`, `multiple()`, `acceptedFileTypes()`, `maxSize()`, `maxFiles()`, `accept()`, `maxBytes()`, `variant()` |
| [`DgaFiltration`](../src/Components/DgaFiltration.php) لوح تصفية | [`x-dga::filtration`](../resources/views/components/filtration.blade.php) | `Component` | `trigger()`, `overlay()`, `open()`, `options()`, `multiple()`, `searchable()`, `closeOnApply()`, `label()`, `size()`, `items()` |
| [`DgaFloatingButton`](../src/Components/DgaFloatingButton.php) زر عائم | [`x-dga::floating-button`](../resources/views/components/floating-button.blade.php) | `Action` | `label()`, `icon()`, `action()`, `requiresConfirmation()`, `authorize()`, `href()`, `loading()`, `fullWidth()`, `variant()` |
| [`DgaFooter`](../src/Components/DgaFooter.php) التذييل | [`x-dga::footer`](../resources/views/components/footer.blade.php) | `Component` | `caption()`, `background()`, `items()` |
| [`DgaHeader`](../src/Components/DgaHeader.php) الترويسة | [`x-dga::header`](../resources/views/components/header.blade.php) | `Component` | `title()`, `fullWidth()`, `brand()`, `href()`, `background()`, `label()`, `items()` |
| [`DgaInlineAlert`](../src/Components/DgaInlineAlert.php) تنبيه مضمن | [`x-dga::inline-alert`](../resources/views/components/inline-alert.blade.php) | `Callout` | `success()`, `warning()`, `danger()`, `actions()`, `type()`, `title()`, `content()` |
| [`DgaInputOTP`](../src/Components/DgaInputOTP.php) رمز تحقق | [`x-dga::input-otp`](../resources/views/components/input-otp.blade.php) | `OneTimeCodeInput` | `label()`, `length()`, `submitOnCompletion()`, `size()` |
| [`DgaLink`](../src/Components/DgaLink.php) رابط | [`x-dga::link`](../resources/views/components/link.blade.php) | `Action` | `label()`, `icon()`, `action()`, `requiresConfirmation()`, `authorize()`, `tone()`, `inline()`, `href()`, `loading()`, `fullWidth()` |
| [`DgaList`](../src/Components/DgaList.php) قائمة | [`x-dga::list`](../resources/views/components/list.blade.php) | `Component` | `tone()`, `variant()`, `items()` |
| [`DgaLogoPlaceholder`](../src/Components/DgaLogoPlaceholder.php) موضع الشعار | [`x-dga::logo-placeholder`](../resources/views/components/logo-placeholder.blade.php) | `Component` | `layout()`, `mark()`, `label()`, `size()` |
| [`DgaMenubar`](../src/Components/DgaMenubar.php) شريط قوائم | [`x-dga::menubar`](../resources/views/components/menubar.blade.php) | `Component` | `loop()`, `label()`, `variant()`, `size()`, `items()` |
| [`DgaMetric`](../src/Components/DgaMetric.php) مؤشر أداء | [`x-dga::metric`](../resources/views/components/metric.blade.php) | `Component` | `value()`, `change()`, `trend()`, `layout()`, `changeLabel()`, `footer()`, `data()`, `changeType()`, `icon()`, `label()` |
| [`DgaModal`](../src/Components/DgaModal.php) نافذة حوار | [`x-dga::modal`](../resources/views/components/modal.blade.php) | `Component` | `trigger()`, `footer()`, `open()`, `dismissible()`, `showCloseButton()`, `icon()`, `size()`, `title()`, `description()`, `modal()`, `defaultOpen()` |
| [`DgaNotification`](../src/Components/DgaNotification.php) إشعار | [`x-dga::notification`](../resources/views/components/notification.blade.php) | `Component` | `type()`, `lead()`, `icon()`, `open()`, `success()`, `dismissible()`, `title()`, `description()` |
| [`DgaNotificationToast`](../src/Components/DgaNotificationToast.php) إشعار منبثق | [`x-dga::notification-toast`](../resources/views/components/notification-toast.blade.php) | `Notification` | `title()`, `body()`, `success()`, `danger()`, `duration()`, `send()`, `variant()`, `store()`, `toastAction()`, `secondaryToastAction()`, `dispatchTo()`, `dismissFrom()`, `toToast()` |
| [`DgaNumberInput`](../src/Components/DgaNumberInput.php) حقل رقمي | [`x-dga::number-input`](../resources/views/components/number-input.blade.php) | `TextInput` | `label()`, `placeholder()`, `required()`, `maxLength()`, `readOnly()`, `prefix()`, `suffix()`, `size()`, `variant()` |
| [`DgaPagination`](../src/Components/DgaPagination.php) ترقيم صفحات | [`x-dga::pagination`](../resources/views/components/pagination.blade.php) | `Component` | `page()`, `totalPages()`, `siblings()`, `href()`, `label()`, `size()` |
| [`DgaPopover`](../src/Components/DgaPopover.php) لوح منبثق | [`x-dga::popover`](../resources/views/components/popover.blade.php) | `Component` | `trigger()`, `open()`, `side()`, `text()`, `title()`, `align()`, `arrow()`, `label()`, `size()`, `modal()`, `defaultOpen()` |
| [`DgaProgress`](../src/Components/DgaProgress.php) مؤشر تقدم | [`x-dga::progress`](../resources/views/components/progress.blade.php) | `Component` | `value()`, `max()`, `progressState()`, `helperText()`, `showValue()`, `description()`, `segments()`, `circular()`, `label()`, `variant()`, `size()`, `valueLabel()` |
| [`DgaProgressIndicator`](../src/Components/DgaProgressIndicator.php) مؤشر خطوات | [`x-dga::progress-indicator`](../resources/views/components/progress-indicator.blade.php) | `Component` | `current()`, `appearance()`, `orientation()`, `items()` |
| [`DgaQuote`](../src/Components/DgaQuote.php) اقتباس | [`x-dga::quote`](../resources/views/components/quote.blade.php) | `Component` | `quoteTitle()`, `author()`, `authorTitle()`, `cite()`, `whiteBackground()`, `size()` |
| [`DgaRadio`](../src/Components/DgaRadio.php) زر اختيار | [`x-dga::radio`](../resources/views/components/radio.blade.php) | `Radio` | `label()`, `options()`, `inline()`, `items()`, `variant()` |
| [`DgaRating`](../src/Components/DgaRating.php) تقييم | [`x-dga::rating`](../resources/views/components/rating.blade.php) | `Field` | `max()`, `allowHalf()`, `tone()`, `readOnly()`, `readOnlyOn()`, `size()`, `extraInputAttributes()`, `formatValueText()` |
| [`DgaSaudiRiyal`](../src/Components/DgaSaudiRiyal.php) الريال السعودي | [`x-dga::saudi-riyal`](../resources/views/components/saudi-riyal.blade.php) | `Component` | `value()`, `decimals()`, `numerals()`, `tone()`, `currencyLabel()`, `symbolOnly()`, `appearance()`, `locale()`, `size()` |
| [`DgaScrollArea`](../src/Components/DgaScrollArea.php) منطقة تمرير | [`x-dga::scroll-area`](../resources/views/components/scroll-area.blade.php) | `Component` | `orientation()`, `height()`, `type()`, `scrollHideDelay()`, `label()`, `viewportProps()` |
| [`DgaSearchBox`](../src/Components/DgaSearchBox.php) مربع بحث | [`x-dga::search-box`](../resources/views/components/search-box.blade.php) | `TextInput` | `label()`, `placeholder()`, `required()`, `maxLength()`, `readOnly()`, `prefix()`, `suffix()`, `size()`, `variant()` |
| [`DgaSecondNavHeader`](../src/Components/DgaSecondNavHeader.php) شريط التنقل الثانوي | [`x-dga::second-nav-header`](../resources/views/components/second-nav-header.blade.php) | `Component` | `fullWidth()`, `background()`, `divider()`, `items()` |
| [`DgaSelect`](../src/Components/DgaSelect.php) قائمة اختيار | [`x-dga::select`](../resources/views/components/select.blade.php) | `Select` | `label()`, `options()`, `multiple()`, `searchable()`, `preload()`, `relationship()`, `items()`, `variant()`, `size()` |
| [`DgaSidebar`](../src/Components/DgaSidebar.php) شريط جانبي | [`x-dga::sidebar`](../resources/views/components/sidebar.blade.php) | `Component` | `title()`, `side()`, `collapsible()`, `footer()`, `open()`, `mobileBreakpoint()`, `variant()`, `size()`, `items()` |
| [`DgaSkeleton`](../src/Components/DgaSkeleton.php) هيكل تحميل | [`x-dga::skeleton`](../resources/views/components/skeleton.blade.php) | `Component` | `shape()`, `animation()`, `width()`, `height()` |
| [`DgaSlideoutMenu`](../src/Components/DgaSlideoutMenu.php) قائمة منزلقة | [`x-dga::slideout-menu`](../resources/views/components/slideout-menu.blade.php) | `Component` | `trigger()`, `open()`, `footer()`, `side()`, `background()`, `title()`, `description()`, `items()`, `modal()`, `defaultOpen()` |
| [`DgaSlider`](../src/Components/DgaSlider.php) شريط تمرير | [`x-dga::slider`](../resources/views/components/slider.blade.php) | `Slider` | `range()`, `step()`, `tooltips()`, `size()`, `orientation()`, `inverted()`, `minStepsBetweenThumbs()`, `thumbAlignment()`, `preserveThumbOrder()`, `thumbLabels()`, `formatValue()`, `showValue()`, `readOnly()` |
| [`DgaSpinner`](../src/Components/DgaSpinner.php) مؤشر تحميل | [`x-dga::spinner`](../resources/views/components/spinner.blade.php) | `Component` | `tone()`, `accessibleLabel()`, `label()`, `size()` |
| [`DgaStatusTag`](../src/Components/DgaStatusTag.php) وسم الحالة | [`x-dga::status-tag`](../resources/views/components/status-tag.blade.php) | `Component` | `tone()`, `status()`, `success()`, `label()`, `size()` |
| [`DgaStructuredList`](../src/Components/DgaStructuredList.php) قائمة منظمة | [`x-dga::structured-list`](../resources/views/components/structured-list.blade.php) | `Component` | `compact()`, `rowDivider()`, `colDivider()`, `tableColumns()`, `rows()`, `caption()`, `contained()`, `selectable()`, `selected()`, `emptyMessage()` |
| [`DgaSwitch`](../src/Components/DgaSwitch.php) مفتاح تبديل | [`x-dga::switch`](../resources/views/components/switch.blade.php) | `Toggle` | `label()`, `default()`, `onColor()`, `offColor()` |
| [`DgaTable`](../src/Components/DgaTable.php) جدول | [`x-dga::table`](../resources/views/components/table.blade.php) | `Component` | `tableColumns()`, `rows()`, `caption()`, `striped()`, `contained()`, `stickyHeader()`, `selectable()`, `selected()`, `maxHeight()`, `emptyMessage()`, `size()` |
| [`DgaTabs`](../src/Components/DgaTabs.php) تبويبات | [`x-dga::tabs`](../resources/views/components/tabs.blade.php) | `Tabs` | `tabs()`, `activeTab()`, `vertical()`, `items()`, `size()` |
| [`DgaTag`](../src/Components/DgaTag.php) وسم | [`x-dga::tag`](../resources/views/components/tag.blade.php) | `Component` | `success()`, `shape()`, `outlined()`, `dismissible()`, `color()`, `startIcon()`, `endIcon()`, `label()`, `variant()`, `size()` |
| [`DgaTagInput`](../src/Components/DgaTagInput.php) حقل الوسوم | [`x-dga::tag-input`](../resources/views/components/tag-input.blade.php) | `TagsInput` | `label()`, `splitKeys()`, `suggestions()`, `maxTags()`, `size()`, `validate()`, `clientValidator()`, `allowDuplicates()`, `caseSensitive()`, `readOnly()` |
| [`DgaTextInput`](../src/Components/DgaTextInput.php) حقل نصي | [`x-dga::text-input`](../resources/views/components/text-input.blade.php) | `TextInput` | `label()`, `placeholder()`, `required()`, `maxLength()`, `readOnly()`, `prefix()`, `suffix()`, `size()`, `variant()` |
| [`DgaTextarea`](../src/Components/DgaTextarea.php) منطقة نصية | [`x-dga::textarea`](../resources/views/components/textarea.blade.php) | `Textarea` | `label()`, `placeholder()`, `rows()`, `maxLength()`, `required()`, `readOnly()`, `variant()` |
| [`DgaTimeline`](../src/Components/DgaTimeline.php) مخطط زمني | [`x-dga::timeline`](../resources/views/components/timeline.blade.php) | `Component` | `orientation()`, `size()`, `items()` |
| [`DgaToggle`](../src/Components/DgaToggle.php) زر تبديل | [`x-dga::toggle`](../resources/views/components/toggle.blade.php) | `Toggle` | `label()`, `default()`, `onColor()`, `offColor()`, `size()`, `variant()` |
| [`DgaTooltip`](../src/Components/DgaTooltip.php) تلميح | [`x-dga::tooltip`](../resources/views/components/tooltip.blade.php) | `Component` | `trigger()`, `text()`, `side()`, `open()`, `delayDuration()`, `title()`, `align()`, `arrow()`, `label()`, `disableHoverableContent()` |

## Additional factories · مكونات إضافية

| Class · الصنف | Blade | Filament base | Selected methods · الطرق |
|---|---|---|---|
| [`DgaAvatarGroup`](../src/Components/DgaAvatarGroup.php)  | [`x-dga::avatar-group`](../resources/views/components/avatar-group.blade.php) | `Component` | `max()`, `shape()`, `size()`, `items()` |
| [`DgaCircularProgress`](../src/Components/DgaCircularProgress.php)  | [`x-dga::circular-progress`](../resources/views/components/circular-progress.blade.php) | `Component` | `value()`, `max()`, `progressState()`, `showValue()`, `description()`, `segments()`, `label()`, `variant()`, `size()` |
| [`DgaFieldMessage`](../src/Components/DgaFieldMessage.php)  | [`x-dga::field-message`](../resources/views/components/field-message.blade.php) | `Component` | `message()`, `icon()`, `variant()` |
| [`DgaHelpIcon`](../src/Components/DgaHelpIcon.php)  | [`x-dga::help-icon`](../resources/views/components/help-icon.blade.php) | `Component` | `trigger()`, `text()`, `side()`, `open()`, `delayDuration()`, `title()`, `align()`, `arrow()`, `label()` |
| [`DgaBarChart`](../src/Components/DgaBarChart.php)  | [`x-dga::charts`](../resources/views/components/charts.blade.php) | `Component` | `data()`, `chartType()`, `palette()`, `title()`, `legend()`, `stacked()`, `series()`, `categories()`, `donut()`, `area()`, `yMax()`, `width()`, `height()`, `xAxisLabel()`, `yAxisLabel()`, `size()` |
| [`DgaLineChart`](../src/Components/DgaLineChart.php)  | [`x-dga::charts`](../resources/views/components/charts.blade.php) | `Component` | `data()`, `chartType()`, `palette()`, `title()`, `legend()`, `stacked()`, `series()`, `categories()`, `donut()`, `area()`, `yMax()`, `width()`, `height()`, `xAxisLabel()`, `yAxisLabel()`, `size()` |
| [`DgaPieChart`](../src/Components/DgaPieChart.php)  | [`x-dga::charts`](../resources/views/components/charts.blade.php) | `Component` | `data()`, `chartType()`, `palette()`, `title()`, `legend()`, `stacked()`, `series()`, `categories()`, `donut()`, `area()`, `yMax()`, `width()`, `height()`, `xAxisLabel()`, `yAxisLabel()`, `size()` |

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
