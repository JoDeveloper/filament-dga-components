<div dir="rtl" lang="ar">

# مرجع واجهة PHP

[التوثيق](README.ar.md) / [دليل المكوّنات](components.ar.md) / [English](php-api.md)

أنشئ مخطّط Filament باستخدام أصناف المكوّنات السبعين في `FilamentDga\Components`. ابحث عن صنف في [فهرس الدوال](#methods)، أو انتقل إلى [الأصناف الإضافية](#additional) للرسوم البيانية ومجموعات الصور الرمزية ورسائل الحقول.

<a id="choose-a-factory"></a>

## اختيار الصنف المناسب

- **الحقول** تأخذ مسار الحالة. استخدم دوال Filament الأصلية للتحقّق من القيم وضبط العلاقات والتحكّم في الظهور والتفاعل مع تغيّر الحالة.
- **الإجراءات** تتطلّب اسمًا فريدًا. تحقّق من صلاحية المستخدم داخل الدالة التي تنفّذ الإجراء.
- **مكوّنات العرض** تأخذ مفتاحًا أو عنوانًا بحسب المكوّن الأصلي. مرّر المحتوى الافتراضي إلى <span dir="ltr">`content()`</span> والحقول المتداخلة إلى <span dir="ltr">`schema()`</span>.
- **الإشعارات** تقبل معرّفًا اختياريًا. أرسلها من داخل دالة تنفيذ الإجراء.

تقبل المكوّنات جميعها <span dir="ltr">`dga(['propertyName' => $value])`</span>. يمكنك تمرير دالة مجهولة يتولّى Filament تزويدها بالأدوات اللازمة. القيم الافتراضية الواردة في الأدلة مأخوذة من قوالب Blade. بعض خيارات العرض تخصّ القالب المستقل وحده.

<a id="build-a-form"></a>

## إنشاء نموذج

أضف أسطر الاستيراد إلى بداية ملف المورد. أعد المخطّط التالي من دالة <span dir="ltr">`form()`</span>. لإنشاء نموذج لا يعتمد على علاقات بين السجلات، ابدأ [بمثال الحقلين](examples.ar.md#form).

<div dir="ltr">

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
        ->label('الاسم الكامل')
        ->live(onBlur: true)
        ->required()
        ->maxLength(255),
    DgaSelect::make('department_id')
        ->label('الإدارة')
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
        ->trigger('مراجعة')
        ->title('مراجعة الطلب')
        ->schema([
            DgaTag::make('applicant')
                ->content(fn (Get $get) => $get('name') ?: '—'),
        ]),
]);
```

</div>

يتطلّب هذا المثال ربط المخطّط بنموذج Eloquent يعرّف العلاقة <span dir="ltr">`department()`</span>. لاستخدام قائمة ثابتة، مرّر الخيارات بإحدى الصيغتين التاليتين.

<div dir="ltr">

- <span dir="ltr">`->options(['riyadh' => 'الرياض'])`</span>
- <span dir="ltr">`->items([['value' => 'riyadh', 'label' => 'الرياض', 'disabled' => false]])`</span>

</div>

<a id="confirm-an-action"></a>

## تأكيد إجراء

<div dir="ltr">

```php
use FilamentDga\Components\DgaAction;
use FilamentDga\Components\DgaNotificationToast;
use FilamentDga\Infolists\DgaTagEntry;
use FilamentDga\Tables\Columns\DgaStatusColumn;
use FilamentDga\Tables\Filters\DgaStatusFilter;

$action = DgaAction::make('approve')->label('اعتماد')->requiresConfirmation()
    ->action(fn () => DgaNotificationToast::make()
        ->title('اكتملت المراجعة')
        ->success()
        ->send());

$entry = DgaTagEntry::make('status')->variant('info-subtle');
$column = DgaStatusColumn::make('status')->sortable()
    ->tone(fn ($state) => $state === 'approved' ? 'success' : 'warning');
$filter = DgaStatusFilter::make('status')
    ->options(['approved' => 'معتمد', 'pending' => 'قيد المراجعة']);
```

</div>

أضف العمود والمرشّح إلى جدول Filament باستخدام <span dir="ltr">`->columns([$column])->filters([$filter])`</span>. يرسل المثال إشعارًا فقط. لحفظ تغيير دائم، طبّق سياسة الصلاحيات في تطبيقك ثم نفّذ عملية الحفظ داخل الإجراء. إذا خصّصت `formatStateUsing()` في العنصر أو العمود، فستحلّ دالّتك محلّ منسّق الوسم.

<a id="methods"></a>

## فهرس الدوال

اختر اسم المكوّن لفتح مثاله. تجد بجواره اسم الصنف الأساسي في Filament، ثم رابطَي ملف PHP وقالب Blade. يعرض الفهرس أهم الدوال المتاحة إلى جانب <span dir="ltr">`make()`</span> و<span dir="ltr">`dga()`</span>.

<!-- catalog:start -->

<details>
<summary>حقول النماذج (18)</summary>

**[مربع اختيار](components.ar.md#checkbox)** · `Checkbox`

[`DgaCheckbox`](../src/Components/DgaCheckbox.php) · [`x-dga::checkbox`](../resources/views/components/checkbox.blade.php)

`label()`, `required()`, `accepted()`, `default()`, `size()`, `variant()`

---

**[شريحة](components.ar.md#chip)** · `Component`

[`DgaChip`](../src/Components/DgaChip.php) · [`x-dga::chip`](../resources/views/components/chip.blade.php)

`selected()`, `rounded()`, `onColor()`, `leadingIcon()`, `trailingIcon()`, `label()`, `variant()`, `size()`

---

**[منتقي التاريخ](components.ar.md#date-picker)** · `DatePicker`

[`DgaDatePicker`](../src/Components/DgaDatePicker.php) · [`x-dga::date-picker`](../resources/views/components/date-picker.blade.php)

`label()`, `minDate()`, `maxDate()`, `native()`, `calendar()`, `size()`, `variant()`

---

**[منتقي نطاق التاريخ](components.ar.md#date-range-picker)** · `Field`

[`DgaDateRangePicker`](../src/Components/DgaDateRangePicker.php) · [`x-dga::date-range-picker`](../resources/views/components/date-range-picker.blade.php)

`minDate()`, `maxDate()`, `readOnly()`, `readOnlyOn()`, `size()`, `extraInputAttributes()`, `variant()`, `calendar()`

---

**[قائمة منسدلة](components.ar.md#dropdown)** · `Select`

[`DgaDropdown`](../src/Components/DgaDropdown.php) · [`x-dga::dropdown`](../resources/views/components/dropdown.blade.php)

`label()`, `options()`, `multiple()`, `searchable()`, `preload()`, `relationship()`, `items()`, `variant()`, `size()`

---

**[مجموعة الحقل](components.ar.md#field)** · `Component`

[`DgaField`](../src/Components/DgaField.php) · [`x-dga::field`](../resources/views/components/field.blade.php)

`required()`, `helperText()`, `errorMessage()`, `error()`, `helperIcon()`, `label()`

---

**[رفع الملفات](components.ar.md#file-upload)** · `FileUpload`

[`DgaFileUpload`](../src/Components/DgaFileUpload.php) · [`x-dga::file-upload`](../resources/views/components/file-upload.blade.php)

`label()`, `multiple()`, `acceptedFileTypes()`, `maxSize()`, `maxFiles()`, `accept()`, `maxBytes()`, `variant()`

---

**[رمز تحقق](components.ar.md#input-otp)** · `OneTimeCodeInput`

[`DgaInputOTP`](../src/Components/DgaInputOTP.php) · [`x-dga::input-otp`](../resources/views/components/input-otp.blade.php)

`label()`, `length()`, `submitOnCompletion()`, `size()`

---

**[حقل رقمي](components.ar.md#number-input)** · `TextInput`

[`DgaNumberInput`](../src/Components/DgaNumberInput.php) · [`x-dga::number-input`](../resources/views/components/number-input.blade.php)

`label()`, `placeholder()`, `required()`, `maxLength()`, `readOnly()`, `prefix()`, `suffix()`, `size()`, `variant()`

---

**[زر اختيار](components.ar.md#radio)** · `Radio`

[`DgaRadio`](../src/Components/DgaRadio.php) · [`x-dga::radio`](../resources/views/components/radio.blade.php)

`label()`, `options()`, `inline()`, `items()`, `variant()`

---

**[تقييم](components.ar.md#rating)** · `Field`

[`DgaRating`](../src/Components/DgaRating.php) · [`x-dga::rating`](../resources/views/components/rating.blade.php)

`max()`, `allowHalf()`, `tone()`, `readOnly()`, `readOnlyOn()`, `size()`, `extraInputAttributes()`, `formatValueText()`

---

**[مربع بحث](components.ar.md#search-box)** · `TextInput`

[`DgaSearchBox`](../src/Components/DgaSearchBox.php) · [`x-dga::search-box`](../resources/views/components/search-box.blade.php)

`label()`, `placeholder()`, `required()`, `maxLength()`, `readOnly()`, `prefix()`, `suffix()`, `size()`, `variant()`

---

**[قائمة اختيار](components.ar.md#select)** · `Select`

[`DgaSelect`](../src/Components/DgaSelect.php) · [`x-dga::select`](../resources/views/components/select.blade.php)

`label()`, `options()`, `multiple()`, `searchable()`, `preload()`, `relationship()`, `items()`, `variant()`, `size()`

---

**[شريط تمرير](components.ar.md#slider)** · `Slider`

[`DgaSlider`](../src/Components/DgaSlider.php) · [`x-dga::slider`](../resources/views/components/slider.blade.php)

`range()`, `step()`, `tooltips()`, `size()`, `orientation()`, `inverted()`, `minStepsBetweenThumbs()`, `thumbAlignment()`, `preserveThumbOrder()`, `thumbLabels()`, `formatValue()`, `showValue()`, `readOnly()`

---

**[مفتاح تبديل](components.ar.md#switch)** · `Toggle`

[`DgaSwitch`](../src/Components/DgaSwitch.php) · [`x-dga::switch`](../resources/views/components/switch.blade.php)

`label()`, `default()`, `onColor()`, `offColor()`

---

**[حقل الوسوم](components.ar.md#tag-input)** · `TagsInput`

[`DgaTagInput`](../src/Components/DgaTagInput.php) · [`x-dga::tag-input`](../resources/views/components/tag-input.blade.php)

`label()`, `splitKeys()`, `suggestions()`, `maxTags()`, `size()`, `validate()`, `clientValidator()`, `allowDuplicates()`, `caseSensitive()`, `readOnly()`

---

**[حقل نصي](components.ar.md#text-input)** · `TextInput`

[`DgaTextInput`](../src/Components/DgaTextInput.php) · [`x-dga::text-input`](../resources/views/components/text-input.blade.php)

`label()`, `placeholder()`, `required()`, `maxLength()`, `readOnly()`, `prefix()`, `suffix()`, `size()`, `variant()`

---

**[منطقة نصية](components.ar.md#textarea)** · `Textarea`

[`DgaTextarea`](../src/Components/DgaTextarea.php) · [`x-dga::textarea`](../resources/views/components/textarea.blade.php)

`label()`, `placeholder()`, `rows()`, `maxLength()`, `required()`, `readOnly()`, `variant()`

</details>

<details>
<summary>الأزرار والإجراءات (5)</summary>

**[زر](components.ar.md#button)** · `Action`

[`DgaButton`](../src/Components/DgaButton.php) · [`x-dga::button`](../resources/views/components/button.blade.php)

`label()`, `icon()`, `action()`, `requiresConfirmation()`, `authorize()`, `href()`, `loading()`, `fullWidth()`, `variant()`

---

**[مبدل المحتوى](components.ar.md#content-switcher)** · `ToggleButtons`

[`DgaContentSwitcher`](../src/Components/DgaContentSwitcher.php) · [`x-dga::content-switcher`](../resources/views/components/content-switcher.blade.php)

`label()`, `options()`, `grouped()`, `multiple()`, `items()`

---

**[زر عائم](components.ar.md#floating-button)** · `Action`

[`DgaFloatingButton`](../src/Components/DgaFloatingButton.php) · [`x-dga::floating-button`](../resources/views/components/floating-button.blade.php)

`label()`, `icon()`, `action()`, `requiresConfirmation()`, `authorize()`, `href()`, `loading()`, `fullWidth()`, `variant()`

---

**[رابط](components.ar.md#link)** · `Action`

[`DgaLink`](../src/Components/DgaLink.php) · [`x-dga::link`](../resources/views/components/link.blade.php)

`label()`, `icon()`, `action()`, `requiresConfirmation()`, `authorize()`, `tone()`, `inline()`, `href()`, `loading()`, `fullWidth()`

---

**[زر تبديل](components.ar.md#toggle)** · `Toggle`

[`DgaToggle`](../src/Components/DgaToggle.php) · [`x-dga::toggle`](../resources/views/components/toggle.blade.php)

`label()`, `default()`, `onColor()`, `offColor()`, `size()`, `variant()`

</details>

<details>
<summary>التنقّل (8)</summary>

**[أكورديون](components.ar.md#accordion)** · `Component`

[`DgaAccordion`](../src/Components/DgaAccordion.php) · [`x-dga::accordion`](../resources/views/components/accordion.blade.php)

`multiple()`, `collapsible()`, `defaultValue()`, `flush()`, `iconAlign()`, `label()`, `size()`, `items()`, `orientation()`

---

**[مسار تنقل](components.ar.md#breadcrumb)** · `Component`

[`DgaBreadcrumb`](../src/Components/DgaBreadcrumb.php) · [`x-dga::breadcrumb`](../resources/views/components/breadcrumb.blade.php)

`breadcrumbSeparator()`, `label()`, `size()`, `items()`

---

**[معرض متحرك](components.ar.md#carousel)** · `Component`

[`DgaCarousel`](../src/Components/DgaCarousel.php) · [`x-dga::carousel`](../resources/views/components/carousel.blade.php)

`index()`, `loop()`, `autoplay()`, `autoplayInterval()`, `controls()`, `swipe()`, `slideGap()`, `slideSize()`, `arrowPlacement()`, `label()`, `items()`, `announce()`

---

**[عنصر قابل للطي](components.ar.md#collapsible)** · `Component`

[`DgaCollapsible`](../src/Components/DgaCollapsible.php) · [`x-dga::collapsible`](../resources/views/components/collapsible.blade.php)

`trigger()`, `open()`, `defaultOpen()`, `label()`

---

**[ترقيم صفحات](components.ar.md#pagination)** · `Component`

[`DgaPagination`](../src/Components/DgaPagination.php) · [`x-dga::pagination`](../resources/views/components/pagination.blade.php)

`page()`, `totalPages()`, `siblings()`, `href()`, `label()`, `size()`

---

**[مؤشر خطوات](components.ar.md#progress-indicator)** · `Component`

[`DgaProgressIndicator`](../src/Components/DgaProgressIndicator.php) · [`x-dga::progress-indicator`](../resources/views/components/progress-indicator.blade.php)

`current()`, `appearance()`, `orientation()`, `items()`

---

**[منطقة تمرير](components.ar.md#scroll-area)** · `Component`

[`DgaScrollArea`](../src/Components/DgaScrollArea.php) · [`x-dga::scroll-area`](../resources/views/components/scroll-area.blade.php)

`orientation()`, `height()`, `type()`, `scrollHideDelay()`, `label()`, `viewportProps()`

---

**[تبويبات](components.ar.md#tabs)** · `Tabs`

[`DgaTabs`](../src/Components/DgaTabs.php) · [`x-dga::tabs`](../resources/views/components/tabs.blade.php)

`tabs()`, `activeTab()`, `vertical()`, `items()`, `size()`

</details>

<details>
<summary>النوافذ والقوائم (8)</summary>

**[لوحة أوامر](components.ar.md#command)** · `Component`

[`DgaCommand`](../src/Components/DgaCommand.php) · [`x-dga::command`](../resources/views/components/command.blade.php)

`trigger()`, `placeholder()`, `loop()`, `dialog()`, `shortcut()`, `shouldFilter()`, `emptyMessage()`, `label()`, `items()`, `defaultValue()`, `filter()`, `value()`, `disablePointerSelection()`, `vimBindings()`, `open()`, `defaultOpen()`, `description()`

---

**[لوح جانبي](components.ar.md#drawer)** · `Component`

[`DgaDrawer`](../src/Components/DgaDrawer.php) · [`x-dga::drawer`](../resources/views/components/drawer.blade.php)

`side()`, `trigger()`, `footer()`, `open()`, `dismissible()`, `showCloseButton()`, `icon()`, `size()`, `title()`, `description()`, `modal()`, `defaultOpen()`

---

**[قائمة إجراءات](components.ar.md#dropdown-menu)** · `Component`

[`DgaDropdownMenu`](../src/Components/DgaDropdownMenu.php) · [`x-dga::dropdown-menu`](../resources/views/components/dropdown-menu.blade.php)

`trigger()`, `open()`, `align()`, `side()`, `sideOffset()`, `loop()`, `label()`, `items()`, `modal()`, `defaultOpen()`

---

**[لوح تصفية](components.ar.md#filtration)** · `Component`

[`DgaFiltration`](../src/Components/DgaFiltration.php) · [`x-dga::filtration`](../resources/views/components/filtration.blade.php)

`trigger()`, `overlay()`, `open()`, `options()`, `multiple()`, `searchable()`, `closeOnApply()`, `label()`, `size()`, `items()`

---

**[شريط قوائم](components.ar.md#menubar)** · `Component`

[`DgaMenubar`](../src/Components/DgaMenubar.php) · [`x-dga::menubar`](../resources/views/components/menubar.blade.php)

`loop()`, `label()`, `variant()`, `size()`, `items()`

---

**[نافذة حوار](components.ar.md#modal)** · `Component`

[`DgaModal`](../src/Components/DgaModal.php) · [`x-dga::modal`](../resources/views/components/modal.blade.php)

`trigger()`, `footer()`, `open()`, `dismissible()`, `showCloseButton()`, `icon()`, `size()`, `title()`, `description()`, `modal()`, `defaultOpen()`

---

**[لوح منبثق](components.ar.md#popover)** · `Component`

[`DgaPopover`](../src/Components/DgaPopover.php) · [`x-dga::popover`](../resources/views/components/popover.blade.php)

`trigger()`, `open()`, `side()`, `text()`, `title()`, `align()`, `arrow()`, `label()`, `size()`, `modal()`, `defaultOpen()`

---

**[قائمة منزلقة](components.ar.md#slideout-menu)** · `Component`

[`DgaSlideoutMenu`](../src/Components/DgaSlideoutMenu.php) · [`x-dga::slideout-menu`](../resources/views/components/slideout-menu.blade.php)

`trigger()`, `open()`, `footer()`, `side()`, `background()`, `title()`, `description()`, `items()`, `modal()`, `defaultOpen()`

</details>

<details>
<summary>التنبيهات وحالات الانتظار (8)</summary>

**[حالة فارغة](components.ar.md#empty-state)** · `EmptyState`

[`DgaEmptyState`](../src/Components/DgaEmptyState.php) · [`x-dga::empty-state`](../resources/views/components/empty-state.blade.php)

`heading()`, `description()`, `footer()`, `title()`, `content()`, `size()`, `variant()`

---

**[تنبيه مضمن](components.ar.md#inline-alert)** · `Callout`

[`DgaInlineAlert`](../src/Components/DgaInlineAlert.php) · [`x-dga::inline-alert`](../resources/views/components/inline-alert.blade.php)

`success()`, `warning()`, `danger()`, `actions()`, `type()`, `title()`, `content()`

---

**[إشعار](components.ar.md#notification)** · `Component`

[`DgaNotification`](../src/Components/DgaNotification.php) · [`x-dga::notification`](../resources/views/components/notification.blade.php)

`type()`, `lead()`, `icon()`, `open()`, `success()`, `dismissible()`, `title()`, `description()`

---

**[إشعار منبثق](components.ar.md#notification-toast)** · `Notification`

[`DgaNotificationToast`](../src/Components/DgaNotificationToast.php) · [`x-dga::notification-toast`](../resources/views/components/notification-toast.blade.php)

`title()`, `body()`, `success()`, `danger()`, `duration()`, `send()`, `variant()`, `store()`, `toastAction()`, `secondaryToastAction()`, `dispatchTo()`, `dismissFrom()`, `toToast()`

---

**[مؤشر تقدم](components.ar.md#progress)** · `Component`

[`DgaProgress`](../src/Components/DgaProgress.php) · [`x-dga::progress`](../resources/views/components/progress.blade.php)

`value()`, `max()`, `progressState()`, `helperText()`, `showValue()`, `description()`, `segments()`, `circular()`, `label()`, `variant()`, `size()`, `valueLabel()`

---

**[هيكل تحميل](components.ar.md#skeleton)** · `Component`

[`DgaSkeleton`](../src/Components/DgaSkeleton.php) · [`x-dga::skeleton`](../resources/views/components/skeleton.blade.php)

`shape()`, `animation()`, `width()`, `height()`

---

**[مؤشر تحميل](components.ar.md#spinner)** · `Component`

[`DgaSpinner`](../src/Components/DgaSpinner.php) · [`x-dga::spinner`](../resources/views/components/spinner.blade.php)

`tone()`, `accessibleLabel()`, `label()`, `size()`

---

**[تلميح](components.ar.md#tooltip)** · `Component`

[`DgaTooltip`](../src/Components/DgaTooltip.php) · [`x-dga::tooltip`](../resources/views/components/tooltip.blade.php)

`trigger()`, `text()`, `side()`, `open()`, `delayDuration()`, `title()`, `align()`, `arrow()`, `label()`, `disableHoverableContent()`

</details>

<details>
<summary>عرض البيانات (16)</summary>

**[نسبة الأبعاد](components.ar.md#aspect-ratio)** · `Component`

[`DgaAspectRatio`](../src/Components/DgaAspectRatio.php) · [`x-dga::aspect-ratio`](../resources/views/components/aspect-ratio.blade.php)

`ratio()`

---

**[صورة رمزية](components.ar.md#avatar)** · `Component`

[`DgaAvatar`](../src/Components/DgaAvatar.php) · [`x-dga::avatar`](../resources/views/components/avatar.blade.php)

`src()`, `alt()`, `fallback()`, `shape()`, `status()`, `statusLabel()`, `border()`, `colorScheme()`, `label()`, `size()`

---

**[بطاقة](components.ar.md#card)** · `Section`

[`DgaCard`](../src/Components/DgaCard.php) · [`x-dga::card`](../resources/views/components/card.blade.php)

`heading()`, `description()`, `collapsible()`, `footerActions()`, `title()`, `content()`, `size()`, `variant()`

---

**[مقتطف كود](components.ar.md#code-snippet)** · `Component`

[`DgaCodeSnippet`](../src/Components/DgaCodeSnippet.php) · [`x-dga::code-snippet`](../resources/views/components/code-snippet.blade.php)

`languages()`, `code()`, `value()`, `lineNumbers()`, `maxLines()`, `copyLabel()`, `inline()`, `showMoreLabel()`, `showLessLabel()`, `label()`, `renderCode()`

---

**[قائمة وصف](components.ar.md#description-list)** · `Component`

[`DgaDescriptionList`](../src/Components/DgaDescriptionList.php) · [`x-dga::description-list`](../resources/views/components/description-list.blade.php)

`orientation()`, `divided()`, `items()`

---

**[ختم رقمي](components.ar.md#digital-stamp)** · `Component`

[`DgaDigitalStamp`](../src/Components/DgaDigitalStamp.php) · [`x-dga::digital-stamp`](../resources/views/components/digital-stamp.blade.php)

`extension()`, `registrationNumber()`, `registrationHref()`, `statement()`, `triggerLabel()`, `open()`

---

**[فاصل](components.ar.md#divider)** · `Component`

[`DgaDivider`](../src/Components/DgaDivider.php) · [`x-dga::divider`](../resources/views/components/divider.blade.php)

`orientation()`, `tone()`, `decorative()`, `labelPosition()`, `label()`, `variant()`

---

**[قائمة](components.ar.md#list)** · `Component`

[`DgaList`](../src/Components/DgaList.php) · [`x-dga::list`](../resources/views/components/list.blade.php)

`tone()`, `variant()`, `items()`

---

**[مؤشر أداء](components.ar.md#metric)** · `Component`

[`DgaMetric`](../src/Components/DgaMetric.php) · [`x-dga::metric`](../resources/views/components/metric.blade.php)

`value()`, `change()`, `trend()`, `layout()`, `changeLabel()`, `footer()`, `data()`, `changeType()`, `icon()`, `label()`

---

**[اقتباس](components.ar.md#quote)** · `Component`

[`DgaQuote`](../src/Components/DgaQuote.php) · [`x-dga::quote`](../resources/views/components/quote.blade.php)

`quoteTitle()`, `author()`, `authorTitle()`, `cite()`, `whiteBackground()`, `size()`

---

**[الريال السعودي](components.ar.md#saudi-riyal)** · `Component`

[`DgaSaudiRiyal`](../src/Components/DgaSaudiRiyal.php) · [`x-dga::saudi-riyal`](../resources/views/components/saudi-riyal.blade.php)

`value()`, `decimals()`, `numerals()`, `tone()`, `currencyLabel()`, `symbolOnly()`, `appearance()`, `locale()`, `size()`

---

**[وسم الحالة](components.ar.md#status-tag)** · `Component`

[`DgaStatusTag`](../src/Components/DgaStatusTag.php) · [`x-dga::status-tag`](../resources/views/components/status-tag.blade.php)

`tone()`, `status()`, `success()`, `label()`, `size()`

---

**[قائمة منظمة](components.ar.md#structured-list)** · `Component`

[`DgaStructuredList`](../src/Components/DgaStructuredList.php) · [`x-dga::structured-list`](../resources/views/components/structured-list.blade.php)

`compact()`, `rowDivider()`, `colDivider()`, `tableColumns()`, `rows()`, `caption()`, `contained()`, `selectable()`, `selected()`, `emptyMessage()`

---

**[جدول](components.ar.md#table)** · `Component`

[`DgaTable`](../src/Components/DgaTable.php) · [`x-dga::table`](../resources/views/components/table.blade.php)

`tableColumns()`, `rows()`, `caption()`, `striped()`, `contained()`, `stickyHeader()`, `selectable()`, `selected()`, `maxHeight()`, `emptyMessage()`, `size()`

---

**[وسم](components.ar.md#tag)** · `Component`

[`DgaTag`](../src/Components/DgaTag.php) · [`x-dga::tag`](../resources/views/components/tag.blade.php)

`success()`, `shape()`, `outlined()`, `dismissible()`, `color()`, `startIcon()`, `endIcon()`, `label()`, `variant()`, `size()`

---

**[مخطط زمني](components.ar.md#timeline)** · `Component`

[`DgaTimeline`](../src/Components/DgaTimeline.php) · [`x-dga::timeline`](../resources/views/components/timeline.blade.php)

`orientation()`, `size()`, `items()`

</details>

<details>
<summary>الرسوم البيانية (1)</summary>

**[مخططات](components.ar.md#charts)** · `Component`

[`DgaCharts`](../src/Components/DgaCharts.php) · [`x-dga::charts`](../resources/views/components/charts.blade.php)

`data()`, `chartType()`, `palette()`, `title()`, `legend()`, `stacked()`, `series()`, `categories()`, `donut()`, `area()`, `yMax()`, `width()`, `height()`, `xAxisLabel()`, `yAxisLabel()`, `size()`

</details>

<details>
<summary>هيكل الصفحة (5)</summary>

**[التذييل](components.ar.md#footer)** · `Component`

[`DgaFooter`](../src/Components/DgaFooter.php) · [`x-dga::footer`](../resources/views/components/footer.blade.php)

`caption()`, `background()`, `items()`

---

**[الترويسة](components.ar.md#header)** · `Component`

[`DgaHeader`](../src/Components/DgaHeader.php) · [`x-dga::header`](../resources/views/components/header.blade.php)

`title()`, `fullWidth()`, `brand()`, `href()`, `background()`, `label()`, `items()`

---

**[موضع الشعار](components.ar.md#logo-placeholder)** · `Component`

[`DgaLogoPlaceholder`](../src/Components/DgaLogoPlaceholder.php) · [`x-dga::logo-placeholder`](../resources/views/components/logo-placeholder.blade.php)

`layout()`, `mark()`, `label()`, `size()`

---

**[شريط التنقل الثانوي](components.ar.md#second-nav-header)** · `Component`

[`DgaSecondNavHeader`](../src/Components/DgaSecondNavHeader.php) · [`x-dga::second-nav-header`](../resources/views/components/second-nav-header.blade.php)

`fullWidth()`, `background()`, `divider()`, `items()`

---

**[شريط جانبي](components.ar.md#sidebar)** · `Component`

[`DgaSidebar`](../src/Components/DgaSidebar.php) · [`x-dga::sidebar`](../resources/views/components/sidebar.blade.php)

`title()`, `side()`, `collapsible()`, `footer()`, `open()`, `mobileBreakpoint()`, `variant()`, `size()`, `items()`

</details>

<details>
<summary>اللغة والمظهر (1)</summary>

**[المزود](components.ar.md#dga-provider)** · `Component`

[`DgaProvider`](../src/Components/DgaProvider.php) · [`x-dga::dga-provider`](../resources/views/components/dga-provider.blade.php)

`dir()`, `locale()`, `mode()`, `theme()`

</details>

<!-- catalog:end -->

<a id="additional"></a>

## أصناف إضافية

<div dir="ltr">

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

</div>

<a id="adapter-details"></a>

## تفاصيل التكامل مع Filament

- يستخدم `DgaDatePicker` واجهة Filament الأصلية افتراضيًا. اختر <span dir="ltr">`calendar('hijri')`</span> أو <span dir="ltr">`calendar('gregorian')`</span> لعرض تقويم الحزمة. يحفظ الخياران التواريخ بصيغة ISO. تظلّ خيارات مثل السوابق واللواحق ونافذة التاريخ الأصلية متاحة في الواجهة الافتراضية.
- يقبل `DgaRating` الأعداد الصحيحة، ويمكنك السماح بأنصاف الدرجات عبر <span dir="ltr">`allowHalf()`</span>. يجب أن تتجاوز قيمة التقييم الإلزامي الصفر. يستخدم `DgaDateRangePicker` الصيغة `['from' => '2026-03-01', 'to' => '2026-03-15']`.
- تحدّد <span dir="ltr">`DgaTable::tableColumns()`</span> أعمدة البيانات، بينما يحجز Filament الدالة <span dir="ltr">`columns()`</span> لتخطيط الصفحة. ويمتدّ هذا التمييز إلى <span dir="ltr">`slideGap()`</span> و<span dir="ltr">`progressState()`</span> و<span dir="ltr">`breadcrumbSeparator()`</span>. استخدم جداول Filament الأصلية للفرز والتصفية على الخادم.
- يقبل `DgaCharts` أزواجًا من التسميات والقيم عبر <span dir="ltr">`data()`</span>، أو فئات وسلاسل مسمّاة من القيم الرقمية عبر <span dir="ltr">`categories()`</span> و<span dir="ltr">`series()`</span>. تختار أصناف الرسوم الثلاثة قيمة `type` تلقائيًا وتشترك في قالب Blade واحد.
- تعمل `DgaButton` و`DgaFloatingButton` و`DgaLink` كإجراءات Filament أصلية. إذا اخترت زرًا يعرض أيقونة فقط، فحدّد الأيقونة وتسمية مفهومة لقارئ الشاشة. استخدم <span dir="ltr">`href()`</span> للرابط الذي يخضع لقيود البروتوكولات المسموح بها. تدعم الإجراءات الأصلية موضعًا واحدًا للأيقونة.
- يعرض `DgaNotification` تنبيهًا داخل المخطّط. ترسل <span dir="ltr">`DgaNotificationToast::make()->send()`</span> إشعار Filament بالطريقة الأصلية افتراضيًا. عند استخدام [مخزن مسمّى](notifications-and-tags.ar.md)، تحتفظ <span dir="ltr">`send()`</span> بالإشعار حتى الطلب التالي، وتحدّث <span dir="ltr">`dispatchTo($this)`</span> منطقة العرض الحالية. يتحكّم قالب Blade في الموضع والمدة.
- يستخدم `DgaInputOTP` حقل Filament الرقمي لرموز التحقّق. ويستخدم `DgaToggle` و`DgaSwitch` مفتاح التبديل المنطقي الأصلي. للحصول على بنية HTML الخاصة بكل عنصر في التصميم المرجعي، استخدم قوالب Blade المستقلة.
- يعتمد `DgaFileUpload` على تخزين Filament ومكتبة FilePond. يحدّد <span dir="ltr">`dga(['accept' => '.pdf,image/*', 'maxSize' => 1048576])`</span> الحد الأقصى لكل ملف بميبيبايت واحد. تعبّر <span dir="ltr">`maxSize(1024)`</span> عن الحد نفسه بوحدة KiB.

</div>
