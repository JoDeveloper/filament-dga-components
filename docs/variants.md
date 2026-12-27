# Component variants and states

[Documentation](README.md) · [Component guide](components.md) · [العربية](variants.ar.md)

Choose a variant to open a live example and copy its Filament or Blade code. Try [vertical tabs](https://jodeveloper.github.io/filament-dga-components/#tabs/vertical), then use **EN / عربي** in Live preview to change just the sample and code. **LTR / RTL** sets the writing direction independently. The URL keeps both settings. Reset restores the default example and the page language.

The tables show what changes for each example. Lists and long strings appear by property name. Open the example for the complete values. The preview uses Blade. Native Filament controls can differ in appearance and interaction. Server actions require the [local gallery](../CONTRIBUTING.md#offline-demo).

**Unofficial community project.** Independent of the Saudi Digital Government Authority.

<a id="index"></a>

## Find a component

**Form inputs**

[Checkbox](#checkbox) ·
[Chip](#chip) ·
[Date picker](#date-picker) ·
[Date range picker](#date-range-picker) ·
[Dropdown](#dropdown) ·
[Field](#field) ·
[File upload](#file-upload) ·
[One-time password (OTP)](#input-otp) ·
[Number input](#number-input) ·
[Radio](#radio) ·
[Rating](#rating) ·
[Search box](#search-box) ·
[Select](#select) ·
[Slider](#slider) ·
[Switch](#switch) ·
[Tag input](#tag-input) ·
[Text input](#text-input) ·
[Text area](#textarea)

**Actions & buttons**

[Button](#button) ·
[Content switcher](#content-switcher) ·
[Floating button](#floating-button) ·
[Link](#link) ·
[Toggle](#toggle)

**Navigation**

[Accordion](#accordion) ·
[Breadcrumb](#breadcrumb) ·
[Carousel](#carousel) ·
[Collapsible](#collapsible) ·
[Pagination](#pagination) ·
[Progress indicator](#progress-indicator) ·
[Scroll area](#scroll-area) ·
[Tabs](#tabs)

**Overlays**

[Command](#command) ·
[Drawer](#drawer) ·
[Dropdown menu](#dropdown-menu) ·
[Filtration](#filtration) ·
[Menubar](#menubar) ·
[Modal](#modal) ·
[Popover](#popover) ·
[Slideout menu](#slideout-menu)

**Feedback**

[Empty state](#empty-state) ·
[Inline alert](#inline-alert) ·
[Notification](#notification) ·
[Notification toast](#notification-toast) ·
[Progress](#progress) ·
[Skeleton](#skeleton) ·
[Spinner](#spinner) ·
[Tooltip](#tooltip)

**Data display**

[Aspect ratio](#aspect-ratio) ·
[Avatar](#avatar) ·
[Card](#card) ·
[Code snippet](#code-snippet) ·
[Description list](#description-list) ·
[Digital stamp](#digital-stamp) ·
[Divider](#divider) ·
[List](#list) ·
[Metric](#metric) ·
[Quote](#quote) ·
[Saudi riyal](#saudi-riyal) ·
[Status tag](#status-tag) ·
[Structured list](#structured-list) ·
[Table](#table) ·
[Tag](#tag) ·
[Timeline](#timeline)

**Data visualization**

[Charts](#charts)

**App shell**

[Footer](#footer) ·
[Header](#header) ·
[Logo placeholder](#logo-placeholder) ·
[Secondary navigation](#second-nav-header) ·
[Sidebar](#sidebar)

**Provider & utilities**

[DGA provider](#dga-provider)

<a id="checkbox"></a>

## Checkbox

[Default demo](https://jodeveloper.github.io/filament-dga-components/#checkbox) · [Usage and API](components.md#checkbox) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#checkbox) | `size = 'md'` · `variant = 'primary'` |
| [Neutral](https://jodeveloper.github.io/filament-dga-components/#checkbox/neutral) | `variant = 'neutral'` |
| [Small](https://jodeveloper.github.io/filament-dga-components/#checkbox/small) | `size = 'sm'` |
| [Extra small](https://jodeveloper.github.io/filament-dga-components/#checkbox/extra-small) | `size = 'xs'` |
| [Checked](https://jodeveloper.github.io/filament-dga-components/#checkbox/checked) | `checked = true` |
| [Indeterminate](https://jodeveloper.github.io/filament-dga-components/#checkbox/indeterminate) | `indeterminate = true` |
| [Disabled](https://jodeveloper.github.io/filament-dga-components/#checkbox/disabled) | `disabled = true` · `checked = true` |
| [Read only](https://jodeveloper.github.io/filament-dga-components/#checkbox/readonly) | `readOnly = true` · `checked = true` |
| [Error](https://jodeveloper.github.io/filament-dga-components/#checkbox/error) | `error = true` · `errorMessage = 'This field needs attention.'` |
| [Required](https://jodeveloper.github.io/filament-dga-components/#checkbox/required) | `required = true` |
| [Helper text](https://jodeveloper.github.io/filament-dga-components/#checkbox/helper) | `helperText` |

<a id="chip"></a>

## Chip

[Default demo](https://jodeveloper.github.io/filament-dga-components/#chip) · [Usage and API](components.md#chip) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#chip) | `variant = 'primary'` · `size = 'md'` · `type = 'button'` |
| [Neutral](https://jodeveloper.github.io/filament-dga-components/#chip/neutral) | `variant = 'neutral'` |
| [Small](https://jodeveloper.github.io/filament-dga-components/#chip/small) | `size = 'sm'` |
| [Large](https://jodeveloper.github.io/filament-dga-components/#chip/large) | `size = 'lg'` |
| [Rounded](https://jodeveloper.github.io/filament-dga-components/#chip/rounded) | `rounded = true` |
| [On color](https://jodeveloper.github.io/filament-dga-components/#chip/on-color) | `onColor = true` |
| [Selected](https://jodeveloper.github.io/filament-dga-components/#chip/selected) | `selected = true` |
| [Selected rounded](https://jodeveloper.github.io/filament-dga-components/#chip/selected-rounded) | `selected = true` · `rounded = true` |
| [Disabled](https://jodeveloper.github.io/filament-dga-components/#chip/disabled) | `disabled = true` |

<a id="date-picker"></a>

## Date picker

[Default demo](https://jodeveloper.github.io/filament-dga-components/#date-picker) · [Usage and API](components.md#date-picker) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#date-picker) | `size = 'lg'` · `variant = 'default'` |
| [Medium](https://jodeveloper.github.io/filament-dga-components/#date-picker/medium) | `size = 'md'` |
| [Filled light](https://jodeveloper.github.io/filament-dga-components/#date-picker/filled-lighter) | `variant = 'filled-lighter'` |
| [Filled dark](https://jodeveloper.github.io/filament-dga-components/#date-picker/filled-darker) | `variant = 'filled-darker'` |
| [Hijri calendar](https://jodeveloper.github.io/filament-dga-components/#date-picker/hijri) | `defaultCalendar = 'hijri'` |
| [Secondary calendar](https://jodeveloper.github.io/filament-dga-components/#date-picker/secondary-calendar) | `showSecondaryCalendar = true` |
| [Fixed Gregorian](https://jodeveloper.github.io/filament-dga-components/#date-picker/fixed-gregorian) | `calendar = 'gregorian'` · `showCalendarToggle = false` |
| [Custom calendar labels](https://jodeveloper.github.io/filament-dga-components/#date-picker/custom-calendar-labels) | `calendarLabels` |
| [Bounded dates](https://jodeveloper.github.io/filament-dga-components/#date-picker/bounded) | `value = '2026-06-15'` · `minValue = '2026-01-01'` · `maxValue = '2026-12-31'` |
| [Disabled](https://jodeveloper.github.io/filament-dga-components/#date-picker/disabled) | `disabled = true` |
| [Read only](https://jodeveloper.github.io/filament-dga-components/#date-picker/readonly) | `readOnly = true` · `value = '2026-06-15'` |
| [Error](https://jodeveloper.github.io/filament-dga-components/#date-picker/error) | `error = true` · `errorMessage = 'This field needs attention.'` |
| [Required](https://jodeveloper.github.io/filament-dga-components/#date-picker/required) | `required = true` |

<a id="date-range-picker"></a>

## Date range picker

[Default demo](https://jodeveloper.github.io/filament-dga-components/#date-range-picker) · [Usage and API](components.md#date-range-picker) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#date-range-picker) | `size = 'lg'` · `variant = 'default'` |
| [Medium](https://jodeveloper.github.io/filament-dga-components/#date-range-picker/medium) | `size = 'md'` |
| [Filled light](https://jodeveloper.github.io/filament-dga-components/#date-range-picker/filled-lighter) | `variant = 'filled-lighter'` |
| [Filled dark](https://jodeveloper.github.io/filament-dga-components/#date-range-picker/filled-darker) | `variant = 'filled-darker'` |
| [Hijri calendar](https://jodeveloper.github.io/filament-dga-components/#date-range-picker/hijri) | `defaultCalendar = 'hijri'` |
| [Secondary calendar](https://jodeveloper.github.io/filament-dga-components/#date-range-picker/secondary-calendar) | `showSecondaryCalendar = true` |
| [Fixed Gregorian](https://jodeveloper.github.io/filament-dga-components/#date-range-picker/fixed-gregorian) | `calendar = 'gregorian'` · `showCalendarToggle = false` |
| [Custom calendar labels](https://jodeveloper.github.io/filament-dga-components/#date-range-picker/custom-calendar-labels) | `calendarLabels` |
| [Bounded dates](https://jodeveloper.github.io/filament-dga-components/#date-range-picker/bounded) | `value` · `minValue = '2026-01-01'` · `maxValue = '2026-12-31'` |
| [Disabled](https://jodeveloper.github.io/filament-dga-components/#date-range-picker/disabled) | `disabled = true` |
| [Read only](https://jodeveloper.github.io/filament-dga-components/#date-range-picker/readonly) | `readOnly = true` · `value` |
| [Error](https://jodeveloper.github.io/filament-dga-components/#date-range-picker/error) | `error = true` · `errorMessage = 'This field needs attention.'` |
| [Required](https://jodeveloper.github.io/filament-dga-components/#date-range-picker/required) | `required = true` |

<a id="dropdown"></a>

## Dropdown

[Default demo](https://jodeveloper.github.io/filament-dga-components/#dropdown) · [Usage and API](components.md#dropdown) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#dropdown) | `size = 'lg'` · `variant = 'default'` |
| [Medium](https://jodeveloper.github.io/filament-dga-components/#dropdown/medium) | `size = 'md'` |
| [Filled light](https://jodeveloper.github.io/filament-dga-components/#dropdown/filled-lighter) | `variant = 'filled-lighter'` |
| [Filled dark](https://jodeveloper.github.io/filament-dga-components/#dropdown/filled-darker) | `variant = 'filled-darker'` |
| [Searchable](https://jodeveloper.github.io/filament-dga-components/#dropdown/searchable) | `searchable = true` · `searchPlaceholder = 'Search cities'` |
| [Multiple selection](https://jodeveloper.github.io/filament-dga-components/#dropdown/multiple) | `multiple = true` · `value` |
| [Disabled option](https://jodeveloper.github.io/filament-dga-components/#dropdown/disabled-option) | `options` |
| [Empty results](https://jodeveloper.github.io/filament-dga-components/#dropdown/empty-results) | `searchable = true` · `options` · `emptyMessage = 'No cities found.'` |
| [Disabled](https://jodeveloper.github.io/filament-dga-components/#dropdown/disabled) | `disabled = true` |
| [Read only](https://jodeveloper.github.io/filament-dga-components/#dropdown/readonly) | `readOnly = true` · `value = 'riyadh'` |
| [Error](https://jodeveloper.github.io/filament-dga-components/#dropdown/error) | `error = true` · `errorMessage = 'This field needs attention.'` |
| [Optional](https://jodeveloper.github.io/filament-dga-components/#dropdown/optional) | `required = false` |

<a id="field"></a>

## Field

[Default demo](https://jodeveloper.github.io/filament-dga-components/#field) · [Usage and API](components.md#field) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Helper message](https://jodeveloper.github.io/filament-dga-components/#field/helper-message) | `DgaFieldMessage` · `message = 'Use the name on your ID.'` |
| [Error message](https://jodeveloper.github.io/filament-dga-components/#field/error-message) | `DgaFieldMessage` · `variant = 'error'` · `message = 'This field needs attention.'` · `icon = '!'` |
| [Optional](https://jodeveloper.github.io/filament-dga-components/#field/optional) | `required = false` |
| [Helper text](https://jodeveloper.github.io/filament-dga-components/#field/helper) | `helperText` |
| [Error](https://jodeveloper.github.io/filament-dga-components/#field/error) | `error = true` · `errorMessage = 'This field needs attention.'` |
| [Error without message](https://jodeveloper.github.io/filament-dga-components/#field/error-without-message) | `error = true` · Omit `errorMessage` |

<a id="file-upload"></a>

## File upload

[Default demo](https://jodeveloper.github.io/filament-dga-components/#file-upload) · [Usage and API](components.md#file-upload) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#file-upload) | `variant = 'dropzone'` |
| [Button upload](https://jodeveloper.github.io/filament-dga-components/#file-upload/button) | `variant = 'button'` |
| [Single file](https://jodeveloper.github.io/filament-dga-components/#file-upload/single-file) | `multiple = false` |
| [PDF only](https://jodeveloper.github.io/filament-dga-components/#file-upload/pdf-only) | `accept = 'application/pdf'` |
| [Images only](https://jodeveloper.github.io/filament-dga-components/#file-upload/image-types) | `accept = 'image/*'` · `multiple = true` |
| [Size limit](https://jodeveloper.github.io/filament-dga-components/#file-upload/size-limit) | `maxSize = 2097152` |
| [File count limit](https://jodeveloper.github.io/filament-dga-components/#file-upload/file-limit) | `maxFiles = 3` |
| [Uploading](https://jodeveloper.github.io/filament-dga-components/#file-upload/uploading) | `files` |
| [Uploaded successfully](https://jodeveloper.github.io/filament-dga-components/#file-upload/uploaded-success) | `files` |
| [Upload error](https://jodeveloper.github.io/filament-dga-components/#file-upload/uploaded-error) | `files` |
| [Disabled](https://jodeveloper.github.io/filament-dga-components/#file-upload/disabled) | `disabled = true` |
| [Error](https://jodeveloper.github.io/filament-dga-components/#file-upload/error) | `error = true` · `errorMessage = 'This field needs attention.'` |
| [Required](https://jodeveloper.github.io/filament-dga-components/#file-upload/required) | `required = true` |

<a id="input-otp"></a>

## One-time password (OTP)

[Default demo](https://jodeveloper.github.io/filament-dga-components/#input-otp) · [Usage and API](components.md#input-otp) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#input-otp) | `size = 'md'` |
| [Small](https://jodeveloper.github.io/filament-dga-components/#input-otp/small) | `size = 'sm'` |
| [Large](https://jodeveloper.github.io/filament-dga-components/#input-otp/large) | `size = 'lg'` |
| [Four-digit code](https://jodeveloper.github.io/filament-dga-components/#input-otp/short-code) | `length = 4` |
| [Grouped code](https://jodeveloper.github.io/filament-dga-components/#input-otp/grouped) | `length = 6` · `groupSizes` · `separator = '-'` |
| [Masked](https://jodeveloper.github.io/filament-dga-components/#input-otp/masked) | `mask = true` |
| [Alphanumeric](https://jodeveloper.github.io/filament-dga-components/#input-otp/alphanumeric) | `pattern = '[A-Za-z0-9]*'` · `defaultValue = 'A7K2'` |
| [Disabled](https://jodeveloper.github.io/filament-dga-components/#input-otp/disabled) | `disabled = true` |
| [Read only](https://jodeveloper.github.io/filament-dga-components/#input-otp/readonly) | `readOnly = true` · `defaultValue = '123456'` |
| [Error](https://jodeveloper.github.io/filament-dga-components/#input-otp/error) | `error = true` · `errorMessage = 'This field needs attention.'` |
| [Required](https://jodeveloper.github.io/filament-dga-components/#input-otp/required) | `required = true` |

<a id="number-input"></a>

## Number input

[Default demo](https://jodeveloper.github.io/filament-dga-components/#number-input) · [Usage and API](components.md#number-input) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#number-input) | `size = 'lg'` · `variant = 'default'` |
| [Medium](https://jodeveloper.github.io/filament-dga-components/#number-input/medium) | `size = 'md'` |
| [Filled light](https://jodeveloper.github.io/filament-dga-components/#number-input/filled-lighter) | `variant = 'filled-lighter'` |
| [Filled dark](https://jodeveloper.github.io/filament-dga-components/#number-input/filled-darker) | `variant = 'filled-darker'` |
| [Subtle steppers](https://jodeveloper.github.io/filament-dga-components/#number-input/subtle-steppers) | `stepperVariant = 'subtle'` |
| [Hidden controls](https://jodeveloper.github.io/filament-dga-components/#number-input/hide-controls) | `hideControls = true` |
| [Bounded value](https://jodeveloper.github.io/filament-dga-components/#number-input/bounded) | `min = 1` · `max = 10` · `value = 4` |
| [Decimal step](https://jodeveloper.github.io/filament-dga-components/#number-input/decimal-step) | `min = 0` · `max = 10` · `step = 0.5` · `value = 2.5` |
| [Disabled](https://jodeveloper.github.io/filament-dga-components/#number-input/disabled) | `disabled = true` · `value = 3` |
| [Read only](https://jodeveloper.github.io/filament-dga-components/#number-input/readonly) | `readOnly = true` · `value = 3` |
| [Error](https://jodeveloper.github.io/filament-dga-components/#number-input/error) | `error = true` · `errorMessage = 'This field needs attention.'` |
| [Required](https://jodeveloper.github.io/filament-dga-components/#number-input/required) | `required = true` |

<a id="radio"></a>

## Radio

[Default demo](https://jodeveloper.github.io/filament-dga-components/#radio) · [Usage and API](components.md#radio) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#radio) | `variant = 'primary'` · `orientation = 'vertical'` |
| [Horizontal](https://jodeveloper.github.io/filament-dga-components/#radio/horizontal) | `orientation = 'horizontal'` |
| [Neutral](https://jodeveloper.github.io/filament-dga-components/#radio/neutral) | `variant = 'neutral'` |
| [Selected](https://jodeveloper.github.io/filament-dga-components/#radio/selected) | `value = 'riyadh'` · `defaultValue = 'riyadh'` · `checked = true` |
| [Disabled option](https://jodeveloper.github.io/filament-dga-components/#radio/disabled-option) | `options` |
| [Disabled](https://jodeveloper.github.io/filament-dga-components/#radio/disabled) | `disabled = true` |
| [Read only](https://jodeveloper.github.io/filament-dga-components/#radio/readonly) | `readOnly = true` · `value = 'riyadh'` |
| [Error](https://jodeveloper.github.io/filament-dga-components/#radio/error) | `error = true` · `errorMessage = 'This field needs attention.'` |
| [Optional](https://jodeveloper.github.io/filament-dga-components/#radio/optional) | `required = false` |

<a id="rating"></a>

## Rating

[Default demo](https://jodeveloper.github.io/filament-dga-components/#rating) · [Usage and API](components.md#rating) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#rating) | `size = 'md'` · `tone = 'default'` |
| [Small](https://jodeveloper.github.io/filament-dga-components/#rating/small) | `size = 'sm'` |
| [Large](https://jodeveloper.github.io/filament-dga-components/#rating/large) | `size = 'lg'` |
| [Whole stars](https://jodeveloper.github.io/filament-dga-components/#rating/whole-stars) | `allowHalf = false` · `value = 4` |
| [Brand tone](https://jodeveloper.github.io/filament-dga-components/#rating/brand-tone) | `tone = 'brand'` |
| [Ten stars](https://jodeveloper.github.io/filament-dga-components/#rating/ten-stars) | `max = 10` · `value = 7` · `size = 'sm'` |
| [Custom value text](https://jodeveloper.github.io/filament-dga-components/#rating/custom-value-text) | `formatValueText = ':value of :max'` · `value = 4` |
| [Disabled](https://jodeveloper.github.io/filament-dga-components/#rating/disabled) | `disabled = true` · `value = 3` |
| [Read only](https://jodeveloper.github.io/filament-dga-components/#rating/readonly) | `readOnly = true` · `value = 4` |
| [Error](https://jodeveloper.github.io/filament-dga-components/#rating/error) | `error = true` · `errorMessage = 'This field needs attention.'` |
| [Required](https://jodeveloper.github.io/filament-dga-components/#rating/required) | `required = true` |

<a id="search-box"></a>

## Search box

[Default demo](https://jodeveloper.github.io/filament-dga-components/#search-box) · [Usage and API](components.md#search-box) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#search-box) | `size = 'lg'` · `variant = 'default'` |
| [Medium](https://jodeveloper.github.io/filament-dga-components/#search-box/medium) | `size = 'md'` |
| [Filled light](https://jodeveloper.github.io/filament-dga-components/#search-box/filled-lighter) | `variant = 'filled-lighter'` |
| [Filled dark](https://jodeveloper.github.io/filament-dga-components/#search-box/filled-darker) | `variant = 'filled-darker'` |
| [With value](https://jodeveloper.github.io/filament-dga-components/#search-box/with-value) | `value = 'License renewal'` |
| [Without clear button](https://jodeveloper.github.io/filament-dga-components/#search-box/without-clear) | `clearable = false` |
| [Voice search](https://jodeveloper.github.io/filament-dga-components/#search-box/voice-search) | `voiceSearch = true` |
| [Required](https://jodeveloper.github.io/filament-dga-components/#search-box/required) | `required = true` |
| [Disabled](https://jodeveloper.github.io/filament-dga-components/#search-box/disabled) | `disabled = true` |
| [Read only](https://jodeveloper.github.io/filament-dga-components/#search-box/readonly) | `readOnly = true` · `value = 'License renewal'` |
| [Error](https://jodeveloper.github.io/filament-dga-components/#search-box/error) | `error = true` · `errorMessage = 'This field needs attention.'` |

<a id="select"></a>

## Select

[Default demo](https://jodeveloper.github.io/filament-dga-components/#select) · [Usage and API](components.md#select) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#select) | `size = 'md'` · `variant = 'default'` |
| [Small](https://jodeveloper.github.io/filament-dga-components/#select/small) | `size = 'sm'` |
| [Searchable](https://jodeveloper.github.io/filament-dga-components/#select/searchable) | `searchable = true` · `searchPlaceholder = 'Search cities'` |
| [Multiple selection](https://jodeveloper.github.io/filament-dga-components/#select/multiple) | `multiple = true` · `value` |
| [Selected](https://jodeveloper.github.io/filament-dga-components/#select/selected) | `value = 'riyadh'` |
| [Empty option](https://jodeveloper.github.io/filament-dga-components/#select/empty-option) | `emptyOption = 'All cities'` · `value = ''` |
| [Disabled option](https://jodeveloper.github.io/filament-dga-components/#select/disabled-option) | `options` |
| [Disabled](https://jodeveloper.github.io/filament-dga-components/#select/disabled) | `disabled = true` |
| [Read only](https://jodeveloper.github.io/filament-dga-components/#select/readonly) | `readOnly = true` · `value = 'riyadh'` |
| [Error](https://jodeveloper.github.io/filament-dga-components/#select/error) | `error = true` · `errorMessage = 'This field needs attention.'` |
| [Optional](https://jodeveloper.github.io/filament-dga-components/#select/optional) | `required = false` |

<a id="slider"></a>

## Slider

[Default demo](https://jodeveloper.github.io/filament-dga-components/#slider) · [Usage and API](components.md#slider) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#slider) | `size = 'md'` · `thumbAlignment = 'edge-proportional'` · `orientation = 'horizontal'` |
| [Steps of ten](https://jodeveloper.github.io/filament-dga-components/#slider/stepped) | `step = 10` · `value = 60` |
| [Left to right](https://jodeveloper.github.io/filament-dga-components/#slider/ltr) | `dir = 'ltr'` |
| [Small](https://jodeveloper.github.io/filament-dga-components/#slider/small) | `size = 'sm'` |
| [Hide value](https://jodeveloper.github.io/filament-dga-components/#slider/hide-value) | `showValue = false` |
| [Range](https://jodeveloper.github.io/filament-dga-components/#slider/range) | `value` · `thumbLabels` |
| [Vertical](https://jodeveloper.github.io/filament-dga-components/#slider/vertical) | `orientation = 'vertical'` |
| [RTL direction](https://jodeveloper.github.io/filament-dga-components/#slider/rtl) | `dir = 'rtl'` |
| [Inverted](https://jodeveloper.github.io/filament-dga-components/#slider/inverted) | `inverted = true` |
| [Preserve thumb order](https://jodeveloper.github.io/filament-dga-components/#slider/preserve-order) | `value` · `preserveThumbOrder = true` |
| [Minimum spacing](https://jodeveloper.github.io/filament-dga-components/#slider/minimum-spacing) | `value` · `minStepsBetweenThumbs = 10` |
| [Centered thumbs](https://jodeveloper.github.io/filament-dga-components/#slider/center-alignment) | `thumbAlignment = 'center'` |
| [Edge thumbs](https://jodeveloper.github.io/filament-dga-components/#slider/edge-alignment) | `thumbAlignment = 'edge'` |
| [Formatted value](https://jodeveloper.github.io/filament-dga-components/#slider/formatted-value) | `showValue = true` · `formatValue = ':value%'` |
| [Disabled](https://jodeveloper.github.io/filament-dga-components/#slider/disabled) | `disabled = true` · `value = 40` |
| [Read only](https://jodeveloper.github.io/filament-dga-components/#slider/readonly) | `readOnly = true` · `value = 40` |
| [Error](https://jodeveloper.github.io/filament-dga-components/#slider/error) | `error = true` · `errorMessage = 'This field needs attention.'` |

<a id="switch"></a>

## Switch

[Default demo](https://jodeveloper.github.io/filament-dga-components/#switch) · [Usage and API](components.md#switch) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Checked](https://jodeveloper.github.io/filament-dga-components/#switch/checked) | `checked = true` |
| [Label at start](https://jodeveloper.github.io/filament-dga-components/#switch/label-start) | `labelPosition = 'start'` |
| [Check icon](https://jodeveloper.github.io/filament-dga-components/#switch/check-icon) | `checkIcon = true` · `checked = true` |
| [Disabled](https://jodeveloper.github.io/filament-dga-components/#switch/disabled) | `disabled = true` |
| [Read only](https://jodeveloper.github.io/filament-dga-components/#switch/readonly) | `readOnly = true` · `checked = true` |
| [Error](https://jodeveloper.github.io/filament-dga-components/#switch/error) | `error = true` · `errorMessage = 'This field needs attention.'` |
| [Required](https://jodeveloper.github.io/filament-dga-components/#switch/required) | `required = true` |
| [Helper text](https://jodeveloper.github.io/filament-dga-components/#switch/helper) | `helperText` |

<a id="tag-input"></a>

## Tag input

[Default demo](https://jodeveloper.github.io/filament-dga-components/#tag-input) · [Usage and API](components.md#tag-input) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#tag-input) | `chipVariant = 'secondary'` · `size = 'md'` |
| [Primary chips](https://jodeveloper.github.io/filament-dga-components/#tag-input/primary-chips) | `chipVariant = 'primary'` |
| [Default tone chips](https://jodeveloper.github.io/filament-dga-components/#tag-input/default-chips) | `chipVariant = 'default'` |
| [Success chips](https://jodeveloper.github.io/filament-dga-components/#tag-input/success-chips) | `chipVariant = 'success'` |
| [Warning chips](https://jodeveloper.github.io/filament-dga-components/#tag-input/warning-chips) | `chipVariant = 'warning'` |
| [Information chips](https://jodeveloper.github.io/filament-dga-components/#tag-input/info-chips) | `chipVariant = 'info'` |
| [On color chips](https://jodeveloper.github.io/filament-dga-components/#tag-input/on-color-chips) | `chipVariant = 'on-color'` |
| [Primary subtle chips](https://jodeveloper.github.io/filament-dga-components/#tag-input/primary-subtle-chips) | `chipVariant = 'primary-subtle'` |
| [Success subtle chips](https://jodeveloper.github.io/filament-dga-components/#tag-input/success-subtle-chips) | `chipVariant = 'success-subtle'` |
| [Warning subtle chips](https://jodeveloper.github.io/filament-dga-components/#tag-input/warning-subtle-chips) | `chipVariant = 'warning-subtle'` |
| [Information subtle chips](https://jodeveloper.github.io/filament-dga-components/#tag-input/info-subtle-chips) | `chipVariant = 'info-subtle'` |
| [Secondary subtle chips](https://jodeveloper.github.io/filament-dga-components/#tag-input/secondary-subtle-chips) | `chipVariant = 'secondary-subtle'` |
| [Destructive subtle chips](https://jodeveloper.github.io/filament-dga-components/#tag-input/destructive-subtle-chips) | `chipVariant = 'destructive-subtle'` |
| [Small](https://jodeveloper.github.io/filament-dga-components/#tag-input/small) | `size = 'sm'` |
| [Large](https://jodeveloper.github.io/filament-dga-components/#tag-input/large) | `size = 'lg'` |
| [Existing tags](https://jodeveloper.github.io/filament-dga-components/#tag-input/existing-tags) | `value` |
| [Maximum tags](https://jodeveloper.github.io/filament-dga-components/#tag-input/max-tags) | `max = 3` · `value` |
| [Allow duplicates](https://jodeveloper.github.io/filament-dga-components/#tag-input/allow-duplicates) | `allowDuplicates = true` · `value` |
| [Case sensitive](https://jodeveloper.github.io/filament-dga-components/#tag-input/case-sensitive) | `caseSensitive = true` |
| [Outline chips](https://jodeveloper.github.io/filament-dga-components/#tag-input/outline-chips) | `chipVariant = 'outline'` |
| [Destructive chips](https://jodeveloper.github.io/filament-dga-components/#tag-input/destructive-chips) | `chipVariant = 'destructive'` |
| [Custom delimiters](https://jodeveloper.github.io/filament-dga-components/#tag-input/custom-delimiters) | `delimiters` |
| [Disabled](https://jodeveloper.github.io/filament-dga-components/#tag-input/disabled) | `disabled = true` · `value` |
| [Read only](https://jodeveloper.github.io/filament-dga-components/#tag-input/readonly) | `readOnly = true` · `value` |
| [Error](https://jodeveloper.github.io/filament-dga-components/#tag-input/error) | `error = true` · `errorMessage = 'This field needs attention.'` |
| [Required](https://jodeveloper.github.io/filament-dga-components/#tag-input/required) | `required = true` |

<a id="text-input"></a>

## Text input

[Default demo](https://jodeveloper.github.io/filament-dga-components/#text-input) · [Usage and API](components.md#text-input) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#text-input) | `size = 'lg'` · `variant = 'default'` · `type = 'text'` |
| [Medium](https://jodeveloper.github.io/filament-dga-components/#text-input/medium) | `size = 'md'` |
| [Filled light](https://jodeveloper.github.io/filament-dga-components/#text-input/filled-lighter) | `variant = 'filled-lighter'` |
| [Filled dark](https://jodeveloper.github.io/filament-dga-components/#text-input/filled-darker) | `variant = 'filled-darker'` |
| [With value](https://jodeveloper.github.io/filament-dga-components/#text-input/with-value) | `value = 'Applicant name'` |
| [Password](https://jodeveloper.github.io/filament-dga-components/#text-input/password) | `type = 'password'` · `value = 'sample-password'` |
| [Prefix](https://jodeveloper.github.io/filament-dga-components/#text-input/prefix) | `startAdornment = 'ID'` |
| [Suffix](https://jodeveloper.github.io/filament-dga-components/#text-input/suffix) | `endAdornment = 'SAR'` |
| [Disabled](https://jodeveloper.github.io/filament-dga-components/#text-input/disabled) | `disabled = true` · `value = 'Applicant name'` |
| [Read only](https://jodeveloper.github.io/filament-dga-components/#text-input/readonly) | `readOnly = true` · `value = 'Applicant name'` |
| [Error](https://jodeveloper.github.io/filament-dga-components/#text-input/error) | `error = true` · `errorMessage = 'This field needs attention.'` |
| [Optional](https://jodeveloper.github.io/filament-dga-components/#text-input/optional) | `required = false` |

<a id="textarea"></a>

## Text area

[Default demo](https://jodeveloper.github.io/filament-dga-components/#textarea) · [Usage and API](components.md#textarea) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#textarea) | `variant = 'default'` |
| [Filled light](https://jodeveloper.github.io/filament-dga-components/#textarea/filled-lighter) | `variant = 'filled-lighter'` |
| [Filled dark](https://jodeveloper.github.io/filament-dga-components/#textarea/filled-darker) | `variant = 'filled-darker'` |
| [Fixed height](https://jodeveloper.github.io/filament-dga-components/#textarea/resize-none) | `resize = 'none'` |
| [More rows](https://jodeveloper.github.io/filament-dga-components/#textarea/more-rows) | `rows = 6` |
| [Disabled](https://jodeveloper.github.io/filament-dga-components/#textarea/disabled) | `disabled = true` |
| [Read only](https://jodeveloper.github.io/filament-dga-components/#textarea/readonly) | `readOnly = true` · `value = 'Request details'` |
| [Error](https://jodeveloper.github.io/filament-dga-components/#textarea/error) | `error = true` · `errorMessage = 'This field needs attention.'` |
| [Optional](https://jodeveloper.github.io/filament-dga-components/#textarea/optional) | `required = false` |
| [Helper text](https://jodeveloper.github.io/filament-dga-components/#textarea/helper) | `helperText` |

<a id="button"></a>

## Button

[Default demo](https://jodeveloper.github.io/filament-dga-components/#button) · [Usage and API](components.md#button) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#button) | `variant = 'primary'` · `size = 'md'` · `type = 'button'` |
| [Leading icon](https://jodeveloper.github.io/filament-dga-components/#button/leading-icon) | `startIcon = '+'` |
| [Trailing icon](https://jodeveloper.github.io/filament-dga-components/#button/trailing-icon) | `endIcon = '✓'` |
| [Directional icon](https://jodeveloper.github.io/filament-dga-components/#button/directional-icon) | `endIcon = '→'` · `iconFlip = true` · `label = 'Next'` |
| [Primary](https://jodeveloper.github.io/filament-dga-components/#button/primary) | `variant = 'primary'` · `label = 'Submit application'` |
| [Secondary](https://jodeveloper.github.io/filament-dga-components/#button/secondary) | `variant = 'secondary'` |
| [Outline](https://jodeveloper.github.io/filament-dga-components/#button/outline) | `variant = 'outline'` |
| [Destructive](https://jodeveloper.github.io/filament-dga-components/#button/destructive) | `variant = 'destructive'` · `label = 'Delete'` |
| [Full width](https://jodeveloper.github.io/filament-dga-components/#button/full-width) | `fullWidth = true` |
| [Black](https://jodeveloper.github.io/filament-dga-components/#button/black) | `variant = 'black'` |
| [Ghost](https://jodeveloper.github.io/filament-dga-components/#button/ghost) | `variant = 'ghost'` |
| [Destructive outline](https://jodeveloper.github.io/filament-dga-components/#button/destructive-outline) | `variant = 'destructive-outline'` |
| [Destructive subtle](https://jodeveloper.github.io/filament-dga-components/#button/destructive-subtle) | `variant = 'destructive-subtle'` |
| [Destructive ghost](https://jodeveloper.github.io/filament-dga-components/#button/destructive-ghost) | `variant = 'destructive-ghost'` |
| [Small button](https://jodeveloper.github.io/filament-dga-components/#button/small) | `size = 'sm'` |
| [Large button](https://jodeveloper.github.io/filament-dga-components/#button/large) | `size = 'lg'` |
| [Icon-only add](https://jodeveloper.github.io/filament-dga-components/#button/icon-add) | `size = 'icon'` · Omit `label` · `startIcon = '+'` · `aria-label = 'Add request'` |
| [Icon-only add medium](https://jodeveloper.github.io/filament-dga-components/#button/icon-add-md) | `size = 'icon-md'` · Omit `label` · `startIcon = '+'` · `aria-label = 'Add request'` |
| [Icon-only add small](https://jodeveloper.github.io/filament-dga-components/#button/icon-add-sm) | `size = 'icon-sm'` · Omit `label` · `startIcon = '+'` · `aria-label = 'Add request'` |
| [Icon-only add extra small](https://jodeveloper.github.io/filament-dga-components/#button/icon-add-xs) | `size = 'icon-xs'` · Omit `label` · `startIcon = '+'` · `aria-label = 'Add request'` |
| [Loading](https://jodeveloper.github.io/filament-dga-components/#button/loading) | `loading = true` · `label = 'Saving'` |
| [Disabled](https://jodeveloper.github.io/filament-dga-components/#button/disabled) | `disabled = true` |
| [On-color dark surface](https://jodeveloper.github.io/filament-dga-components/#button/on-color-dark-surface) | `onColor = true` · `variant = 'primary'` · `label = 'Submit request'` |

<a id="content-switcher"></a>

## Content switcher

[Default demo](https://jodeveloper.github.io/filament-dga-components/#content-switcher) · [Usage and API](components.md#content-switcher) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#content-switcher) | `orientation = 'horizontal'` · `size = 'md'` |
| [Small](https://jodeveloper.github.io/filament-dga-components/#content-switcher/small) | `size = 'sm'` |
| [Large](https://jodeveloper.github.io/filament-dga-components/#content-switcher/large) | `size = 'lg'` |
| [On-color dark surface](https://jodeveloper.github.io/filament-dga-components/#content-switcher/on-color-dark-surface) | `onColor = true` |
| [Vertical orientation](https://jodeveloper.github.io/filament-dga-components/#content-switcher/vertical) | `orientation = 'vertical'` |
| [Disabled](https://jodeveloper.github.io/filament-dga-components/#content-switcher/disabled) | `disabled = true` |
| [Static tab order](https://jodeveloper.github.io/filament-dga-components/#content-switcher/no-roving-focus) | `rovingFocus = false` |
| [No keyboard loop](https://jodeveloper.github.io/filament-dga-components/#content-switcher/no-loop) | `loop = false` |
| [Jeddah selected](https://jodeveloper.github.io/filament-dga-components/#content-switcher/selected-jeddah) | `defaultValue = 'jeddah'` |

<a id="floating-button"></a>

## Floating button

[Default demo](https://jodeveloper.github.io/filament-dga-components/#floating-button) · [Usage and API](components.md#floating-button) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#floating-button) | `variant = 'primary'` · `size = 'lg'` · `type = 'button'` |
| [Directional icon](https://jodeveloper.github.io/filament-dga-components/#floating-button/directional-icon) | `icon = '→'` · `iconFlip = true` · `label = 'Next'` |
| [Secondary](https://jodeveloper.github.io/filament-dga-components/#floating-button/secondary) | `variant = 'secondary'` |
| [Black](https://jodeveloper.github.io/filament-dga-components/#floating-button/black) | `variant = 'black'` |
| [Small](https://jodeveloper.github.io/filament-dga-components/#floating-button/small) | `size = 'sm'` |
| [Icon-only](https://jodeveloper.github.io/filament-dga-components/#floating-button/icon-only) | Omit `label` · `icon = '+'` · `aria-label = 'Add request'` |
| [On-color dark surface](https://jodeveloper.github.io/filament-dga-components/#floating-button/on-color-dark-surface) | `onColor = true` · Omit `label` · `icon = '+'` · `aria-label = 'Add request'` |
| [Disabled](https://jodeveloper.github.io/filament-dga-components/#floating-button/disabled) | `disabled = true` |

<a id="link"></a>

## Link

[Default demo](https://jodeveloper.github.io/filament-dga-components/#link) · [Usage and API](components.md#link) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#link) | `tone = 'primary'` · `size = 'md'` |
| [Leading icon](https://jodeveloper.github.io/filament-dga-components/#link/leading-icon) | `startIcon = '+'` |
| [Directional icon at end](https://jodeveloper.github.io/filament-dga-components/#link/trailing-icon) | `endIcon = '→'` · `iconFlip = true` |
| [Neutral](https://jodeveloper.github.io/filament-dga-components/#link/neutral) | `tone = 'neutral'` |
| [On-color dark surface](https://jodeveloper.github.io/filament-dga-components/#link/on-color-dark-surface) | `tone = 'onColor'` |
| [Small](https://jodeveloper.github.io/filament-dga-components/#link/small) | `size = 'sm'` |
| [Inline](https://jodeveloper.github.io/filament-dga-components/#link/inline) | `inline = true` |
| [External](https://jodeveloper.github.io/filament-dga-components/#link/external) | `external = true` · `href = '#external-service'` · `label = 'Open external service'` |
| [External without icon](https://jodeveloper.github.io/filament-dga-components/#link/external-without-icon) | `external = true` · `externalIcon = false` · `href = '#external-service'` · `label = 'Open external service'` |
| [Disabled](https://jodeveloper.github.io/filament-dga-components/#link/disabled) | `disabled = true` |

<a id="toggle"></a>

## Toggle

[Default demo](https://jodeveloper.github.io/filament-dga-components/#toggle) · [Usage and API](components.md#toggle) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#toggle) | `variant = 'default'` · `size = 'md'` |
| [Outline](https://jodeveloper.github.io/filament-dga-components/#toggle/outline) | `variant = 'outline'` |
| [Small](https://jodeveloper.github.io/filament-dga-components/#toggle/small) | `size = 'sm'` |
| [Large](https://jodeveloper.github.io/filament-dga-components/#toggle/large) | `size = 'lg'` |
| [Pressed](https://jodeveloper.github.io/filament-dga-components/#toggle/pressed) | `defaultPressed = true` |
| [Disabled](https://jodeveloper.github.io/filament-dga-components/#toggle/disabled) | `disabled = true` |

<a id="accordion"></a>

## Accordion

[Default demo](https://jodeveloper.github.io/filament-dga-components/#accordion) · [Usage and API](components.md#accordion) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#accordion) | `orientation = 'vertical'` · `type = 'single'` · `size = 'lg'` |
| [Medium](https://jodeveloper.github.io/filament-dga-components/#accordion/medium) | `size = 'md'` |
| [Keep a section open](https://jodeveloper.github.io/filament-dga-components/#accordion/non-collapsible) | `collapsible = false` · `defaultValue = 'new'` |
| [Multiple open sections](https://jodeveloper.github.io/filament-dga-components/#accordion/multiple) | `type = 'multiple'` · `defaultValue` · `items` |
| [Flush style](https://jodeveloper.github.io/filament-dga-components/#accordion/flush) | `flush = true` |
| [Leading chevron](https://jodeveloper.github.io/filament-dga-components/#accordion/leading-icon) | `iconAlign = 'leading'` |
| [Horizontal keyboard navigation](https://jodeveloper.github.io/filament-dga-components/#accordion/horizontal) | `orientation = 'horizontal'` |
| [Disabled](https://jodeveloper.github.io/filament-dga-components/#accordion/disabled) | `disabled = true` |
| [Expanded section](https://jodeveloper.github.io/filament-dga-components/#accordion/expanded) | `defaultValue = 'new'` |
| [Small](https://jodeveloper.github.io/filament-dga-components/#accordion/small) | `size = 'sm'` |

<a id="breadcrumb"></a>

## Breadcrumb

[Default demo](https://jodeveloper.github.io/filament-dga-components/#breadcrumb) · [Usage and API](components.md#breadcrumb) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#breadcrumb) | `size = 'md'` |
| [Compact trail](https://jodeveloper.github.io/filament-dga-components/#breadcrumb/small) | `size = 'sm'` |
| [Slash separator](https://jodeveloper.github.io/filament-dga-components/#breadcrumb/custom-separator) | `separator = '/'` |
| [Collapsed middle](https://jodeveloper.github.io/filament-dga-components/#breadcrumb/collapsed) | `items` |

<a id="carousel"></a>

## Carousel

[Default demo](https://jodeveloper.github.io/filament-dga-components/#carousel) · [Usage and API](components.md#carousel) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#carousel) | `align = 'start'` |
| [Medium controls](https://jodeveloper.github.io/filament-dga-components/#carousel/medium) | `items` · `controls = 'both'` · `arrowSize = 'md'` · `dotSize = 'md'` |
| [End-aligned slides](https://jodeveloper.github.io/filament-dga-components/#carousel/end) | `items` · `align = 'end'` · `slideSize = '200px'` |
| [Autoplay with pause control](https://jodeveloper.github.io/filament-dga-components/#carousel/autoplay) | `autoplay = true` · `autoplayInterval = 8000` · `loop = true` |
| [Dots only](https://jodeveloper.github.io/filament-dga-components/#carousel/dots) | `controls = 'dots'` |
| [Arrows, dots and loop](https://jodeveloper.github.io/filament-dga-components/#carousel/both-loop) | `items` · `controls = 'both'` · `loop = true` |
| [Primary arrows](https://jodeveloper.github.io/filament-dga-components/#carousel/primary-arrows) | `items` · `controls = 'arrows'` · `arrowStyle = 'primary'` |
| [Subtle arrows](https://jodeveloper.github.io/filament-dga-components/#carousel/subtle-arrows) | `items` · `controls = 'arrows'` · `arrowStyle = 'subtle'` |
| [Neutral arrows](https://jodeveloper.github.io/filament-dga-components/#carousel/neutral-arrows) | `items` · `controls = 'arrows'` · `arrowStyle = 'neutral'` |
| [Overlay arrows](https://jodeveloper.github.io/filament-dga-components/#carousel/overlay) | `items` · `controls = 'both'` · `arrowPlacement = 'overlay'` |
| [Centered slides](https://jodeveloper.github.io/filament-dga-components/#carousel/centered) | `items` · `align = 'center'` |
| [Paged slides](https://jodeveloper.github.io/filament-dga-components/#carousel/paged) | `items` · `controls = 'both'` · `slideSize = '180px'` · `gap = '12px'` |
| [Flush viewport](https://jodeveloper.github.io/filament-dga-components/#carousel/flush) | `items` · `flush = true` |
| [Bare dot controls](https://jodeveloper.github.io/filament-dga-components/#carousel/bare-dots) | `items` · `controls = 'dots'` · `bare = true` |
| [Keyboard and button controls](https://jodeveloper.github.io/filament-dga-components/#carousel/no-swipe) | `items` · `controls = 'both'` · `swipe = false` |
| [Wide arrow spacing](https://jodeveloper.github.io/filament-dga-components/#carousel/wide-arrow-gap) | `items` · `controls = 'arrows'` · `arrowGap = '48px'` |
| [Small controls](https://jodeveloper.github.io/filament-dga-components/#carousel/small) | `items` · `controls = 'both'` · `arrowSize = 'sm'` · `dotSize = 'sm'` |
| [Large controls](https://jodeveloper.github.io/filament-dga-components/#carousel/large) | `items` · `controls = 'both'` · `arrowSize = 'lg'` · `dotSize = 'lg'` |

<a id="collapsible"></a>

## Collapsible

[Default demo](https://jodeveloper.github.io/filament-dga-components/#collapsible) · [Usage and API](components.md#collapsible) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Open by default](https://jodeveloper.github.io/filament-dga-components/#collapsible/expanded) | `defaultOpen = true` |
| [Disabled](https://jodeveloper.github.io/filament-dga-components/#collapsible/disabled) | `disabled = true` |

<a id="pagination"></a>

## Pagination

[Default demo](https://jodeveloper.github.io/filament-dga-components/#pagination) · [Usage and API](components.md#pagination) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#pagination) | `size = 'md'` |
| [Small](https://jodeveloper.github.io/filament-dga-components/#pagination/small) | `size = 'sm'` |
| [Large](https://jodeveloper.github.io/filament-dga-components/#pagination/large) | `size = 'lg'` |
| [Disabled](https://jodeveloper.github.io/filament-dga-components/#pagination/disabled) | `disabled = true` |
| [Wide page range](https://jodeveloper.github.io/filament-dga-components/#pagination/wide-range) | `page = 7` · `totalPages = 24` · `siblings = 2` |
| [Compact page range](https://jodeveloper.github.io/filament-dga-components/#pagination/compact-range) | `page = 7` · `totalPages = 24` · `siblings = 0` |
| [First page](https://jodeveloper.github.io/filament-dga-components/#pagination/first-page) | `page = 1` · `totalPages = 8` |
| [Last page](https://jodeveloper.github.io/filament-dga-components/#pagination/last-page) | `page = 8` · `totalPages = 8` |

<a id="progress-indicator"></a>

## Progress indicator

[Default demo](https://jodeveloper.github.io/filament-dga-components/#progress-indicator) · [Usage and API](components.md#progress-indicator) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#progress-indicator) | `orientation = 'horizontal'` · `appearance = 'circles'` |
| [Vertical steps](https://jodeveloper.github.io/filament-dga-components/#progress-indicator/vertical) | `orientation = 'vertical'` · `items` · `current = 2` |
| [Dot appearance](https://jodeveloper.github.io/filament-dga-components/#progress-indicator/dots) | `appearance = 'dot'` · `items` · `current = 2` |
| [Completed step states](https://jodeveloper.github.io/filament-dga-components/#progress-indicator/completed) | `items` |

<a id="scroll-area"></a>

## Scroll area

[Default demo](https://jodeveloper.github.io/filament-dga-components/#scroll-area) · [Usage and API](components.md#scroll-area) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#scroll-area) | `orientation = 'vertical'` · `type = 'hover'` |
| [Horizontal scrolling](https://jodeveloper.github.io/filament-dga-components/#scroll-area/horizontal) | `orientation = 'horizontal'` · `type = 'always'` · `label = 'Service tags'` · `slot` · `viewportProps` |
| [Both axes](https://jodeveloper.github.io/filament-dga-components/#scroll-area/both-axes) | `orientation = 'both'` · `type = 'always'` · `height = 96` · `label = 'Data grid'` · `slot` · `viewportProps` |
| [Automatic scrollbars](https://jodeveloper.github.io/filament-dga-components/#scroll-area/auto) | `type = 'auto'` |
| [Scroll-activated scrollbar](https://jodeveloper.github.io/filament-dga-components/#scroll-area/scroll) | `type = 'scroll'` |
| [Always visible scrollbar](https://jodeveloper.github.io/filament-dga-components/#scroll-area/always-visible) | `type = 'always'` |
| [Delayed scrollbar hide](https://jodeveloper.github.io/filament-dga-components/#scroll-area/delayed-hide) | `scrollHideDelay = 1200` |

<a id="tabs"></a>

## Tabs

[Default demo](https://jodeveloper.github.io/filament-dga-components/#tabs) · [Usage and API](components.md#tabs) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#tabs) | `orientation = 'horizontal'` · `size = 'md'` · `activationMode = 'automatic'` |
| [Vertical tabs](https://jodeveloper.github.io/filament-dga-components/#tabs/vertical) | `orientation = 'vertical'` · `items` |
| [Manual activation](https://jodeveloper.github.io/filament-dga-components/#tabs/manual) | `activationMode = 'manual'` · `items` · `defaultValue = 'overview'` |
| [Full-width tabs](https://jodeveloper.github.io/filament-dga-components/#tabs/full-width) | `fullWidth = true` · `items` · `defaultValue = 'overview'` |
| [Flush tabs](https://jodeveloper.github.io/filament-dga-components/#tabs/flush) | `flush = true` · `items` · `defaultValue = 'overview'` |
| [Overflow menu](https://jodeveloper.github.io/filament-dga-components/#tabs/overflow) | `overflow = true` · `items` · `defaultValue = 'overview'` · `moreLabel = 'More tabs'` |
| [Disabled](https://jodeveloper.github.io/filament-dga-components/#tabs/disabled) | `disabled = true` · `items` · `defaultValue = 'overview'` |
| [Small](https://jodeveloper.github.io/filament-dga-components/#tabs/small) | `size = 'sm'` · `items` · `defaultValue = 'overview'` |
| [Large](https://jodeveloper.github.io/filament-dga-components/#tabs/large) | `size = 'lg'` · `items` · `defaultValue = 'overview'` |

<a id="command"></a>

## Command

[Default demo](https://jodeveloper.github.io/filament-dga-components/#command) · [Usage and API](components.md#command) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Command dialog](https://jodeveloper.github.io/filament-dga-components/#command/dialog) | `dialog = true` · `items` · `trigger = 'Open command palette'` |
| [Custom keyboard shortcut](https://jodeveloper.github.io/filament-dga-components/#command/custom-shortcut) | `dialog = true` · `shortcut = 'j'` · `items` · `trigger = 'Open quick switcher'` |
| [No text filtering](https://jodeveloper.github.io/filament-dga-components/#command/no-filter) | `shouldFilter = false` · `items` |
| [Looping keyboard navigation](https://jodeveloper.github.io/filament-dga-components/#command/looping) | `loop = true` · `items` |
| [Keyboard-only highlighting](https://jodeveloper.github.io/filament-dga-components/#command/pointer-selection-off) | `disablePointerSelection = true` · `items` |
| [Vim bindings off](https://jodeveloper.github.io/filament-dga-components/#command/vim-off) | `vimBindings = false` · `items` |
| [Shortcut disabled](https://jodeveloper.github.io/filament-dga-components/#command/shortcut-off) | `dialog = true` · `shortcut = false` · `items` · `trigger = 'Open command palette'` |
| [Disabled](https://jodeveloper.github.io/filament-dga-components/#command/disabled) | `disabled = true` · `items` |
| [Grouped commands](https://jodeveloper.github.io/filament-dga-components/#command/grouped) | `items` |

<a id="drawer"></a>

## Drawer

[Default demo](https://jodeveloper.github.io/filament-dga-components/#drawer) · [Usage and API](components.md#drawer) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#drawer) | `size = 'md'` · `side = 'end'` |
| [Bottom sheet](https://jodeveloper.github.io/filament-dga-components/#drawer/bottom-sheet) | `side = 'bottom'` · `size = 'lg'` |
| [Top sheet](https://jodeveloper.github.io/filament-dga-components/#drawer/top-sheet) | `side = 'top'` · `size = 'lg'` |
| [Inline-start drawer](https://jodeveloper.github.io/filament-dga-components/#drawer/start-side) | `side = 'start'` |
| [Full-size drawer](https://jodeveloper.github.io/filament-dga-components/#drawer/full-screen) | `size = 'full'` |
| [Non-modal drawer](https://jodeveloper.github.io/filament-dga-components/#drawer/non-modal) | `modal = false` |
| [Disabled trigger](https://jodeveloper.github.io/filament-dga-components/#drawer/disabled) | `disabled = true` |
| [Persistent drawer](https://jodeveloper.github.io/filament-dga-components/#drawer/persistent) | `dismissible = false` |
| [Small drawer](https://jodeveloper.github.io/filament-dga-components/#drawer/small) | `size = 'sm'` |
| [Large drawer](https://jodeveloper.github.io/filament-dga-components/#drawer/large) | `size = 'lg'` |
| [Without close button](https://jodeveloper.github.io/filament-dga-components/#drawer/no-close-button) | `showCloseButton = false` |

<a id="dropdown-menu"></a>

## Dropdown menu

[Default demo](https://jodeveloper.github.io/filament-dga-components/#dropdown-menu) · [Usage and API](components.md#dropdown-menu) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#dropdown-menu) | `align = 'start'` · `side = 'bottom'` |
| [Nested menu](https://jodeveloper.github.io/filament-dga-components/#dropdown-menu/sub-menu) | `items` |
| [Checkbox items](https://jodeveloper.github.io/filament-dga-components/#dropdown-menu/checkboxes) | `items` |
| [Radio group](https://jodeveloper.github.io/filament-dga-components/#dropdown-menu/radio-group) | `items` |
| [Destructive action](https://jodeveloper.github.io/filament-dga-components/#dropdown-menu/destructive) | `items` |
| [Top-start placement](https://jodeveloper.github.io/filament-dga-components/#dropdown-menu/top-start) | `side = 'top'` · `align = 'start'` |
| [Top-center placement](https://jodeveloper.github.io/filament-dga-components/#dropdown-menu/top-center) | `side = 'top'` · `align = 'center'` |
| [Top-end placement](https://jodeveloper.github.io/filament-dga-components/#dropdown-menu/top-end) | `side = 'top'` · `align = 'end'` |
| [Bottom-center placement](https://jodeveloper.github.io/filament-dga-components/#dropdown-menu/bottom-center) | `side = 'bottom'` · `align = 'center'` |
| [Bottom-end placement](https://jodeveloper.github.io/filament-dga-components/#dropdown-menu/bottom-end) | `side = 'bottom'` · `align = 'end'` |
| [Right-side placement](https://jodeveloper.github.io/filament-dga-components/#dropdown-menu/right-side) | `side = 'right'` |
| [Left-side placement](https://jodeveloper.github.io/filament-dga-components/#dropdown-menu/left-side) | `side = 'left'` |
| [Looping keyboard navigation](https://jodeveloper.github.io/filament-dga-components/#dropdown-menu/looping) | `loop = true` |
| [Non-modal menu](https://jodeveloper.github.io/filament-dga-components/#dropdown-menu/non-modal) | `modal = false` |
| [Disabled trigger](https://jodeveloper.github.io/filament-dga-components/#dropdown-menu/disabled) | `disabled = true` |

<a id="filtration"></a>

## Filtration

[Default demo](https://jodeveloper.github.io/filament-dga-components/#filtration) · [Usage and API](components.md#filtration) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#filtration) | `size = 'lg'` · `side = 'bottom'` · `align = 'start'` |
| [Without search](https://jodeveloper.github.io/filament-dga-components/#filtration/no-search) | `searchable = false` |
| [Inline filter panel](https://jodeveloper.github.io/filament-dga-components/#filtration/inline) | `overlay = false` · `options` |
| [Single-choice filter](https://jodeveloper.github.io/filament-dga-components/#filtration/single) | `multiple = false` · `options` · `value = 'datasets'` |
| [Searchable filters](https://jodeveloper.github.io/filament-dga-components/#filtration/searchable) | `searchable = true` · `collapseAfter = 3` · `options` |
| [Collapsed options](https://jodeveloper.github.io/filament-dga-components/#filtration/collapsed) | `collapseAfter = 2` · `options` |
| [Top-start placement](https://jodeveloper.github.io/filament-dga-components/#filtration/top-start) | `side = 'top'` · `align = 'start'` · `options` |
| [Top-center placement](https://jodeveloper.github.io/filament-dga-components/#filtration/top-center) | `side = 'top'` · `align = 'center'` · `options` |
| [Top-end placement](https://jodeveloper.github.io/filament-dga-components/#filtration/top-end) | `side = 'top'` · `align = 'end'` · `options` |
| [Bottom-center placement](https://jodeveloper.github.io/filament-dga-components/#filtration/bottom-center) | `side = 'bottom'` · `align = 'center'` · `options` |
| [Bottom-end placement](https://jodeveloper.github.io/filament-dga-components/#filtration/bottom-end) | `side = 'bottom'` · `align = 'end'` · `options` |
| [Right-side placement](https://jodeveloper.github.io/filament-dga-components/#filtration/right-side) | `side = 'right'` · `options` |
| [Left-side placement](https://jodeveloper.github.io/filament-dga-components/#filtration/left-side) | `side = 'left'` · `options` |
| [Keep open after apply](https://jodeveloper.github.io/filament-dga-components/#filtration/stay-open) | `closeOnApply = false` · `options` |
| [Disabled filter](https://jodeveloper.github.io/filament-dga-components/#filtration/disabled) | `disabled = true` · `options` |
| [Small trigger](https://jodeveloper.github.io/filament-dga-components/#filtration/small) | `size = 'sm'` · `options` |
| [Large trigger](https://jodeveloper.github.io/filament-dga-components/#filtration/large) | `size = 'lg'` · `options` |

<a id="menubar"></a>

## Menubar

[Default demo](https://jodeveloper.github.io/filament-dga-components/#menubar) · [Usage and API](components.md#menubar) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#menubar) | `size = 'md'` · `variant = 'default'` |
| [Outline triggers](https://jodeveloper.github.io/filament-dga-components/#menubar/outline) | `items` |
| [Small menubar](https://jodeveloper.github.io/filament-dga-components/#menubar/small) | `size = 'sm'` · `items` |
| [Non-looping keyboard navigation](https://jodeveloper.github.io/filament-dga-components/#menubar/non-looping) | `loop = false` · `items` |
| [Disabled menubar](https://jodeveloper.github.io/filament-dga-components/#menubar/disabled) | `disabled = true` · `items` |
| [Grouped actions](https://jodeveloper.github.io/filament-dga-components/#menubar/grouped-actions) | `items` |

<a id="modal"></a>

## Modal

[Default demo](https://jodeveloper.github.io/filament-dga-components/#modal) · [Usage and API](components.md#modal) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#modal) | `size = 'default'` |
| [Full-size dialog](https://jodeveloper.github.io/filament-dga-components/#modal/full-screen) | `size = 'full'` |
| [Centered dialog](https://jodeveloper.github.io/filament-dga-components/#modal/centered) | `centered = true` |
| [Non-modal dialog](https://jodeveloper.github.io/filament-dga-components/#modal/non-modal) | `modal = false` |
| [Persistent dialog](https://jodeveloper.github.io/filament-dga-components/#modal/persistent) | `dismissible = false` |
| [Disabled trigger](https://jodeveloper.github.io/filament-dga-components/#modal/disabled) | `disabled = true` |
| [Without close button](https://jodeveloper.github.io/filament-dga-components/#modal/no-close-button) | `showCloseButton = false` |

<a id="popover"></a>

## Popover

[Default demo](https://jodeveloper.github.io/filament-dga-components/#popover) · [Usage and API](components.md#popover) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#popover) | `side = 'bottom'` · `align = 'center'` · `size = 'md'` |
| [With arrow](https://jodeveloper.github.io/filament-dga-components/#popover/with-arrow) | `arrow = true` |
| [Modal popover](https://jodeveloper.github.io/filament-dga-components/#popover/modal) | `modal = true` |
| [Top-center placement](https://jodeveloper.github.io/filament-dga-components/#popover/top-center) | `side = 'top'` · `align = 'center'` |
| [Top-end placement](https://jodeveloper.github.io/filament-dga-components/#popover/top-end) | `side = 'top'` · `align = 'end'` |
| [Top-start placement](https://jodeveloper.github.io/filament-dga-components/#popover/top-start) | `side = 'top'` · `align = 'start'` |
| [Bottom-start placement](https://jodeveloper.github.io/filament-dga-components/#popover/bottom-start) | `side = 'bottom'` · `align = 'start'` |
| [Bottom-end placement](https://jodeveloper.github.io/filament-dga-components/#popover/bottom-end) | `side = 'bottom'` · `align = 'end'` |
| [Right-side placement](https://jodeveloper.github.io/filament-dga-components/#popover/right-side) | `side = 'right'` |
| [Left-side placement](https://jodeveloper.github.io/filament-dga-components/#popover/left-side) | `side = 'left'` |
| [Without close button](https://jodeveloper.github.io/filament-dga-components/#popover/no-close-button) | `showCloseButton = false` |
| [Small popover](https://jodeveloper.github.io/filament-dga-components/#popover/small) | `size = 'sm'` |
| [Disabled trigger](https://jodeveloper.github.io/filament-dga-components/#popover/disabled) | `disabled = true` |

<a id="slideout-menu"></a>

## Slideout menu

[Default demo](https://jodeveloper.github.io/filament-dga-components/#slideout-menu) · [Usage and API](components.md#slideout-menu) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#slideout-menu) | `side = 'start'` |
| [White surface](https://jodeveloper.github.io/filament-dga-components/#slideout-menu/white-surface) | `background = 'white'` |
| [Inline-end panel](https://jodeveloper.github.io/filament-dga-components/#slideout-menu/end-side) | `side = 'end'` |
| [Non-modal menu](https://jodeveloper.github.io/filament-dga-components/#slideout-menu/non-modal) | `modal = false` |
| [Expanded nested navigation](https://jodeveloper.github.io/filament-dga-components/#slideout-menu/nested-navigation) | `items` |
| [Header menu trigger](https://jodeveloper.github.io/filament-dga-components/#slideout-menu/compact-header) | `headerButton = true` |
| [Sidebar trigger](https://jodeveloper.github.io/filament-dga-components/#slideout-menu/sidebar-trigger) | `sidebarButton = true` |
| [Without close button](https://jodeveloper.github.io/filament-dga-components/#slideout-menu/no-close-button) | `showCloseButton = false` |
| [Disabled trigger](https://jodeveloper.github.io/filament-dga-components/#slideout-menu/disabled) | `disabled = true` |

<a id="empty-state"></a>

## Empty state

[Default demo](https://jodeveloper.github.io/filament-dga-components/#empty-state) · [Usage and API](components.md#empty-state) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#empty-state) | `variant = 'default'` · `size = 'md'` |
| [No search results](https://jodeveloper.github.io/filament-dga-components/#empty-state/search) | `variant = 'search'` · `title = 'No results found'` · `description` |
| [Error state](https://jodeveloper.github.io/filament-dga-components/#empty-state/error) | `variant = 'error'` · `title = 'Could not load applications'` · `description = 'Try again or contact support.'` |
| [Success state](https://jodeveloper.github.io/filament-dga-components/#empty-state/success) | `variant = 'success'` · `title = 'You are all caught up'` · `description` |
| [Small](https://jodeveloper.github.io/filament-dga-components/#empty-state/small) | `size = 'sm'` |
| [Large](https://jodeveloper.github.io/filament-dga-components/#empty-state/large) | `size = 'lg'` |
| [Without media](https://jodeveloper.github.io/filament-dga-components/#empty-state/without-media) | `icon = false` |

<a id="inline-alert"></a>

## Inline alert

[Default demo](https://jodeveloper.github.io/filament-dga-components/#inline-alert) · [Usage and API](components.md#inline-alert) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#inline-alert) | `type = 'success'` · `appearance = 'white'` |
| [Polite announcement](https://jodeveloper.github.io/filament-dga-components/#inline-alert/polite) | `live = 'polite'` |
| [Neutral](https://jodeveloper.github.io/filament-dga-components/#inline-alert/neutral) | `type = 'neutral'` |
| [Information](https://jodeveloper.github.io/filament-dga-components/#inline-alert/info) | `type = 'info'` |
| [Warning](https://jodeveloper.github.io/filament-dga-components/#inline-alert/warning) | `type = 'warning'` |
| [Destructive](https://jodeveloper.github.io/filament-dga-components/#inline-alert/destructive) | `type = 'destructive'` |
| [Color appearance](https://jodeveloper.github.io/filament-dga-components/#inline-alert/color-appearance) | `appearance = 'color'` |
| [Dismissible](https://jodeveloper.github.io/filament-dga-components/#inline-alert/dismissible) | `dismissible = true` · `closeLabel = 'Dismiss alert'` |
| [Assertive announcement](https://jodeveloper.github.io/filament-dga-components/#inline-alert/assertive) | `live = 'assertive'` · `type = 'warning'` |

<a id="notification"></a>

## Notification

[Default demo](https://jodeveloper.github.io/filament-dga-components/#notification) · [Usage and API](components.md#notification) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#notification) | `type = 'success'` |
| [Neutral](https://jodeveloper.github.io/filament-dga-components/#notification/neutral) | `type = 'neutral'` |
| [Polite announcement](https://jodeveloper.github.io/filament-dga-components/#notification/polite) | `live = 'polite'` |
| [Information](https://jodeveloper.github.io/filament-dga-components/#notification/info) | `type = 'info'` |
| [Warning](https://jodeveloper.github.io/filament-dga-components/#notification/warning) | `type = 'warning'` |
| [Critical](https://jodeveloper.github.io/filament-dga-components/#notification/critical) | `type = 'critical'` |
| [Dismissible](https://jodeveloper.github.io/filament-dga-components/#notification/dismissible) | `dismissible = true` · `closeLabel = 'Dismiss notification'` |
| [Assertive announcement](https://jodeveloper.github.io/filament-dga-components/#notification/assertive) | `live = 'assertive'` · `type = 'warning'` |

<a id="notification-toast"></a>

## Notification toast

[Default demo](https://jodeveloper.github.io/filament-dga-components/#notification-toast) · [Usage and API](components.md#notification-toast) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#notification-toast) | `variant = 'success'` · `position = 'bottom-end'` |
| [Top center](https://jodeveloper.github.io/filament-dga-components/#notification-toast/top-center) | `position = 'top-center'` |
| [Bottom center](https://jodeveloper.github.io/filament-dga-components/#notification-toast/bottom-center) | `position = 'bottom-center'` |
| [Dismiss after 8 seconds](https://jodeveloper.github.io/filament-dga-components/#notification-toast/timed) | `duration = 8000` |
| [Default tone](https://jodeveloper.github.io/filament-dga-components/#notification-toast/default-tone) | `variant = 'default'` |
| [Top start](https://jodeveloper.github.io/filament-dga-components/#notification-toast/top-start) | `position = 'top-start'` |
| [Without icon](https://jodeveloper.github.io/filament-dga-components/#notification-toast/no-icon) | `hideIcon = true` |
| [Without close button](https://jodeveloper.github.io/filament-dga-components/#notification-toast/no-close) | `closeButton = false` |
| [Swipe left](https://jodeveloper.github.io/filament-dga-components/#notification-toast/swipe-left) | `swipeDirection = 'left'` |
| [Swipe right](https://jodeveloper.github.io/filament-dga-components/#notification-toast/swipe-right) | `swipeDirection = 'right'` |
| [Swipe up](https://jodeveloper.github.io/filament-dga-components/#notification-toast/swipe-up) | `swipeDirection = 'up'` |
| [Swipe down](https://jodeveloper.github.io/filament-dga-components/#notification-toast/swipe-down) | `swipeDirection = 'down'` · `position = 'top-start'` |
| [Persistent information toast](https://jodeveloper.github.io/filament-dga-components/#notification-toast/info-persistent) | `variant = 'info'` · `containerized = true` · `duration = 0` |
| [Persistent success toast](https://jodeveloper.github.io/filament-dga-components/#notification-toast/success-persistent) | `variant = 'success'` · `title = 'Application submitted'` · `containerized = true` · `duration = 0` |
| [Persistent warning toast](https://jodeveloper.github.io/filament-dga-components/#notification-toast/warning-persistent) | `variant = 'warning'` · `containerized = true` · `duration = 0` |
| [Persistent destructive toast](https://jodeveloper.github.io/filament-dga-components/#notification-toast/destructive-persistent) | `variant = 'destructive'` · `containerized = true` · `duration = 0` |
| [Top-end persistent toast](https://jodeveloper.github.io/filament-dga-components/#notification-toast/top-end-persistent) | `position = 'top-end'` · `containerized = true` · `duration = 0` |
| [Bottom-start persistent toast](https://jodeveloper.github.io/filament-dga-components/#notification-toast/bottom-start-persistent) | `position = 'bottom-start'` · `containerized = true` · `duration = 0` |

<a id="progress"></a>

## Progress

[Default demo](https://jodeveloper.github.io/filament-dga-components/#progress) · [Usage and API](components.md#progress) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#progress) | `size = 'md'` · `variant = 'primary'` |
| [Hide percentage](https://jodeveloper.github.io/filament-dga-components/#progress/unlabeled-value) | `size = 'lg'` · `showValue = false` |
| [Required](https://jodeveloper.github.io/filament-dga-components/#progress/required) | `required = true` |
| [Segmented circle](https://jodeveloper.github.io/filament-dga-components/#progress/segmented) | `circular = true` · `segments = 10` · `size = 'lg'` · `value = 70` |
| [Small](https://jodeveloper.github.io/filament-dga-components/#progress/small) | `size = 'sm'` |
| [Large](https://jodeveloper.github.io/filament-dga-components/#progress/large) | `size = 'lg'` |
| [Extra large](https://jodeveloper.github.io/filament-dga-components/#progress/extra-large) | `size = 'xl'` |
| [Two extra large](https://jodeveloper.github.io/filament-dga-components/#progress/two-extra-large) | `size = '2xl'` |
| [Neutral](https://jodeveloper.github.io/filament-dga-components/#progress/neutral) | `variant = 'neutral'` |
| [Success](https://jodeveloper.github.io/filament-dga-components/#progress/success) | `state = 'success'` · `value = 100` |
| [Error](https://jodeveloper.github.io/filament-dga-components/#progress/error) | `state = 'error'` · `value = 0` |
| [Indeterminate](https://jodeveloper.github.io/filament-dga-components/#progress/indeterminate) | Omit `value` |
| [Circular](https://jodeveloper.github.io/filament-dga-components/#progress/circular) | `DgaCircularProgress` · `value = 72` · `description = 'Complete'` · `label = 'Completion progress'` |

<a id="skeleton"></a>

## Skeleton

[Default demo](https://jodeveloper.github.io/filament-dga-components/#skeleton) · [Usage and API](components.md#skeleton) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#skeleton) | `shape = 'text'` |
| [Circle](https://jodeveloper.github.io/filament-dga-components/#skeleton/circle) | `shape = 'circle'` · `width = 48` · `height = 48` |
| [Square](https://jodeveloper.github.io/filament-dga-components/#skeleton/square) | `shape = 'square'` · `width = 96` · `height = 96` |
| [Rectangle](https://jodeveloper.github.io/filament-dga-components/#skeleton/rectangle) | `shape = 'rectangle'` · `width = 240` · `height = 96` |
| [No animation](https://jodeveloper.github.io/filament-dga-components/#skeleton/no-animation) | `animation = 'none'` |
| [Full width](https://jodeveloper.github.io/filament-dga-components/#skeleton/full-width) | `width = '100%'` |

<a id="spinner"></a>

## Spinner

[Default demo](https://jodeveloper.github.io/filament-dga-components/#spinner) · [Usage and API](components.md#spinner) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#spinner) | `size = 'md'` |
| [Small](https://jodeveloper.github.io/filament-dga-components/#spinner/small) | `size = 'sm'` |
| [Large](https://jodeveloper.github.io/filament-dga-components/#spinner/large) | `size = 'lg'` |
| [Extra large](https://jodeveloper.github.io/filament-dga-components/#spinner/extra-large) | `size = 'xl'` |
| [Primary tone](https://jodeveloper.github.io/filament-dga-components/#spinner/primary) | `tone = 'primary'` |
| [Neutral tone](https://jodeveloper.github.io/filament-dga-components/#spinner/neutral) | `tone = 'neutral'` |
| [On-color dark surface](https://jodeveloper.github.io/filament-dga-components/#spinner/on-color-dark-surface) | `tone = 'onColor'` |

<a id="tooltip"></a>

## Tooltip

[Default demo](https://jodeveloper.github.io/filament-dga-components/#tooltip) · [Usage and API](components.md#tooltip) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#tooltip) | `side = 'top'` · `align = 'center'` |
| [Help icon](https://jodeveloper.github.io/filament-dga-components/#tooltip/help-icon) | `DgaHelpIcon` · `label = 'Help'` · `text` |
| [Disabled](https://jodeveloper.github.io/filament-dga-components/#tooltip/disabled) | `disabled = true` |
| [Trigger hover only](https://jodeveloper.github.io/filament-dga-components/#tooltip/trigger-only) | `disableHoverableContent = true` |
| [No delay](https://jodeveloper.github.io/filament-dga-components/#tooltip/instant) | `delayDuration = 0` |
| [Inverted](https://jodeveloper.github.io/filament-dga-components/#tooltip/inverted) | `inverted = true` |
| [Without arrow](https://jodeveloper.github.io/filament-dga-components/#tooltip/without-arrow) | `arrow = false` |
| [Right side](https://jodeveloper.github.io/filament-dga-components/#tooltip/side-right) | `side = 'right'` |
| [Bottom side](https://jodeveloper.github.io/filament-dga-components/#tooltip/side-bottom) | `side = 'bottom'` |
| [Left side](https://jodeveloper.github.io/filament-dga-components/#tooltip/side-left) | `side = 'left'` |
| [Start aligned](https://jodeveloper.github.io/filament-dga-components/#tooltip/align-start) | `align = 'start'` |
| [End aligned](https://jodeveloper.github.io/filament-dga-components/#tooltip/align-end) | `align = 'end'` |
| [With icon](https://jodeveloper.github.io/filament-dga-components/#tooltip/with-icon) | `icon = true` · `title = 'National ID'` |

<a id="aspect-ratio"></a>

## Aspect ratio

[Default demo](https://jodeveloper.github.io/filament-dga-components/#aspect-ratio) · [Usage and API](components.md#aspect-ratio) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Square (1:1)](https://jodeveloper.github.io/filament-dga-components/#aspect-ratio/square) | `ratio = 1` |
| [Portrait (3:4)](https://jodeveloper.github.io/filament-dga-components/#aspect-ratio/portrait) | `ratio = 0.75` |
| [Banner (3:1)](https://jodeveloper.github.io/filament-dga-components/#aspect-ratio/banner) | `ratio = 3` |

<a id="avatar"></a>

## Avatar

[Default demo](https://jodeveloper.github.io/filament-dga-components/#avatar) · [Usage and API](components.md#avatar) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#avatar) | `status = 'online'` · `size = 'md'` · `shape = 'circle'` |
| [Avatar group](https://jodeveloper.github.io/filament-dga-components/#avatar/group) | `DgaAvatarGroup` · `items` |
| [Group with overflow](https://jodeveloper.github.io/filament-dga-components/#avatar/group-overflow) | `DgaAvatarGroup` · `items` · `max = 3` |
| [Initials without status](https://jodeveloper.github.io/filament-dga-components/#avatar/initials) | Omit `status` · Omit `statusLabel` |
| [Extra small](https://jodeveloper.github.io/filament-dga-components/#avatar/extra-small) | `size = 'xs'` |
| [2XL](https://jodeveloper.github.io/filament-dga-components/#avatar/2xl) | `size = '2xl'` |
| [3XL](https://jodeveloper.github.io/filament-dga-components/#avatar/3xl) | `size = '3xl'` |
| [Small](https://jodeveloper.github.io/filament-dga-components/#avatar/small) | `size = 'sm'` |
| [Large](https://jodeveloper.github.io/filament-dga-components/#avatar/large) | `size = 'lg'` |
| [Extra large](https://jodeveloper.github.io/filament-dga-components/#avatar/extra-large) | `size = 'xl'` |
| [Square](https://jodeveloper.github.io/filament-dga-components/#avatar/square) | `shape = 'square'` |
| [Primary fallback](https://jodeveloper.github.io/filament-dga-components/#avatar/primary-fallback) | `colorScheme = 'primary'` |
| [Secondary fallback](https://jodeveloper.github.io/filament-dga-components/#avatar/secondary-fallback) | `colorScheme = 'secondary'` |
| [Destructive fallback](https://jodeveloper.github.io/filament-dga-components/#avatar/destructive-fallback) | `colorScheme = 'destructive'` |
| [Success fallback](https://jodeveloper.github.io/filament-dga-components/#avatar/success-fallback) | `colorScheme = 'success'` |
| [Warning fallback](https://jodeveloper.github.io/filament-dga-components/#avatar/warning-fallback) | `colorScheme = 'warning'` |
| [Info fallback](https://jodeveloper.github.io/filament-dga-components/#avatar/info-fallback) | `colorScheme = 'info'` |
| [Busy](https://jodeveloper.github.io/filament-dga-components/#avatar/busy) | `status = 'busy'` · `statusLabel = 'Busy'` |
| [Away](https://jodeveloper.github.io/filament-dga-components/#avatar/away) | `status = 'away'` · `statusLabel = 'Away'` |
| [Offline](https://jodeveloper.github.io/filament-dga-components/#avatar/offline) | `status = 'offline'` · `statusLabel = 'Offline'` |
| [Bordered](https://jodeveloper.github.io/filament-dga-components/#avatar/bordered) | `border = true` |

<a id="card"></a>

## Card

[Default demo](https://jodeveloper.github.io/filament-dga-components/#card) · [Usage and API](components.md#card) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#card) | `variant = 'default'` · `orientation = 'vertical'` · `align = 'start'` · `size = 'md'` |
| [Outline](https://jodeveloper.github.io/filament-dga-components/#card/outline) | `variant = 'outline'` |
| [Elevated](https://jodeveloper.github.io/filament-dga-components/#card/elevated) | `variant = 'elevated'` |
| [Filled](https://jodeveloper.github.io/filament-dga-components/#card/filled) | `variant = 'filled'` |
| [Gradient](https://jodeveloper.github.io/filament-dga-components/#card/gradient) | `variant = 'gradient'` |
| [Ghost](https://jodeveloper.github.io/filament-dga-components/#card/ghost) | `variant = 'ghost'` |
| [Plain](https://jodeveloper.github.io/filament-dga-components/#card/plain) | `variant = 'plain'` |
| [Horizontal](https://jodeveloper.github.io/filament-dga-components/#card/horizontal) | `orientation = 'horizontal'` |
| [Centered](https://jodeveloper.github.io/filament-dga-components/#card/centered) | `align = 'center'` |
| [Compact](https://jodeveloper.github.io/filament-dga-components/#card/compact) | `padding = 'sm'` |
| [Spacious](https://jodeveloper.github.io/filament-dga-components/#card/spacious) | `padding = 'lg'` |
| [Interactive](https://jodeveloper.github.io/filament-dga-components/#card/interactive) | `interactive = true` |
| [Featured icon](https://jodeveloper.github.io/filament-dga-components/#card/featured-icon) | `icon = '★'` · `featured = true` · `size = 'lg'` |
| [Disabled](https://jodeveloper.github.io/filament-dga-components/#card/disabled) | `disabled = true` |
| [Selectable](https://jodeveloper.github.io/filament-dga-components/#card/selectable) | `selectable = true` |
| [Selected](https://jodeveloper.github.io/filament-dga-components/#card/selected) | `selectable = true` · `selected = true` |
| [Expandable](https://jodeveloper.github.io/filament-dga-components/#card/expandable) | `expandable = true` · `defaultExpanded = false` · `details = 'Additional request details'` · `expandLabel = 'Show request details'` |

<a id="code-snippet"></a>

## Code snippet

[Default demo](https://jodeveloper.github.io/filament-dga-components/#code-snippet) · [Usage and API](components.md#code-snippet) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Without line numbers](https://jodeveloper.github.io/filament-dga-components/#code-snippet/without-line-numbers) | `lineNumbers = false` |
| [Collapsed](https://jodeveloper.github.io/filament-dga-components/#code-snippet/collapsed) | `maxLines = 2` · `code` |
| [Multiple languages](https://jodeveloper.github.io/filament-dga-components/#code-snippet/multi-language) | `languages` |
| [Inline code](https://jodeveloper.github.io/filament-dga-components/#code-snippet/inline) | `inline = true` · `code = 'DgaButton::make(\'submit\')'` |

<a id="description-list"></a>

## Description list

[Default demo](https://jodeveloper.github.io/filament-dga-components/#description-list) · [Usage and API](components.md#description-list) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#description-list) | `orientation = 'horizontal'` |
| [Vertical](https://jodeveloper.github.io/filament-dga-components/#description-list/vertical) | `orientation = 'vertical'` |
| [Divided](https://jodeveloper.github.io/filament-dga-components/#description-list/divided) | `divided = true` |
| [Vertical and divided](https://jodeveloper.github.io/filament-dga-components/#description-list/vertical-divided) | `orientation = 'vertical'` · `divided = true` |
| [Rich values](https://jodeveloper.github.io/filament-dga-components/#description-list/rich-values) | `items` |

<a id="digital-stamp"></a>

## Digital stamp

[Default demo](https://jodeveloper.github.io/filament-dga-components/#digital-stamp) · [Usage and API](components.md#digital-stamp) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Education domain](https://jodeveloper.github.io/filament-dga-components/#digital-stamp/education) | `extension = 'edu.sa'` |
| [Health domain](https://jodeveloper.github.io/filament-dga-components/#digital-stamp/health) | `extension = 'med.sa'` |
| [Organization domain](https://jodeveloper.github.io/filament-dga-components/#digital-stamp/organization) | `extension = 'org.sa'` |
| [School domain](https://jodeveloper.github.io/filament-dga-components/#digital-stamp/school) | `extension = 'sch.sa'` |
| [Saudi domain](https://jodeveloper.github.io/filament-dga-components/#digital-stamp/saudi) | `extension = 'sa'` |

<a id="divider"></a>

## Divider

[Default demo](https://jodeveloper.github.io/filament-dga-components/#divider) · [Usage and API](components.md#divider) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#divider) | `orientation = 'horizontal'` · `variant = 'solid'` · `tone = 'neutral'` |
| [Without a label](https://jodeveloper.github.io/filament-dga-components/#divider/unlabeled) | Omit `slot` |
| [Decorative](https://jodeveloper.github.io/filament-dga-components/#divider/decorative) | `decorative = true` |
| [Label at start](https://jodeveloper.github.io/filament-dga-components/#divider/labeled-start) | `labelPosition = 'start'` |
| [White](https://jodeveloper.github.io/filament-dga-components/#divider/white) | `tone = 'white'` |
| [Translucent white](https://jodeveloper.github.io/filament-dga-components/#divider/alpha-white) | `tone = 'alpha-white'` |
| [Dashed](https://jodeveloper.github.io/filament-dga-components/#divider/dashed) | `variant = 'dashed'` |
| [Primary tone](https://jodeveloper.github.io/filament-dga-components/#divider/primary) | `tone = 'primary'` |
| [Vertical](https://jodeveloper.github.io/filament-dga-components/#divider/vertical) | `orientation = 'vertical'` |
| [Labeled](https://jodeveloper.github.io/filament-dga-components/#divider/labeled) | `label = 'Application details'` |
| [Label at end](https://jodeveloper.github.io/filament-dga-components/#divider/labeled-end) | `label = 'Application details'` · `labelPosition = 'end'` |

<a id="list"></a>

## List

[Default demo](https://jodeveloper.github.io/filament-dga-components/#list) · [Usage and API](components.md#list) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#list) | `variant = 'unordered'` · `tone = 'neutral'` |
| [Ordered](https://jodeveloper.github.io/filament-dga-components/#list/ordered) | `variant = 'ordered'` |
| [With icon](https://jodeveloper.github.io/filament-dga-components/#list/with-icon) | `variant = 'with-icon'` |
| [Custom icon](https://jodeveloper.github.io/filament-dga-components/#list/custom-icon) | `variant = 'with-icon'` · `icon = '✓'` |
| [Primary tone](https://jodeveloper.github.io/filament-dga-components/#list/primary) | `tone = 'primary'` |
| [On color](https://jodeveloper.github.io/filament-dga-components/#list/on-color) | `tone = 'on-color'` |
| [Nested items](https://jodeveloper.github.io/filament-dga-components/#list/nested) | `variant = 'unordered'` · `items` |

<a id="metric"></a>

## Metric

[Default demo](https://jodeveloper.github.io/filament-dga-components/#metric) · [Usage and API](components.md#metric) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#metric) | `layout = 'large'` |
| [Small](https://jodeveloper.github.io/filament-dga-components/#metric/small) | `layout = 'small'` |
| [With chart](https://jodeveloper.github.io/filament-dga-components/#metric/with-chart) | `data` · `trend = 'up'` · `change = '+14%'` · `changeLabel = 'vs last month'` |
| [Down trend](https://jodeveloper.github.io/filament-dga-components/#metric/down) | `trend = 'down'` · `change = '-8%'` · `changeLabel = 'vs last month'` |
| [Trend glyph](https://jodeveloper.github.io/filament-dga-components/#metric/trend-glyph) | `trend = 'up'` · `changeType = '02'` · `change = '+12%'` |
| [Down trend glyph](https://jodeveloper.github.io/filament-dga-components/#metric/down-trend-glyph) | `trend = 'down'` · `changeType = '02'` · `change = '-8%'` |
| [Compact chart](https://jodeveloper.github.io/filament-dga-components/#metric/compact-chart) | `layout = 'small'` · `data` · `trend = 'up'` |
| [Full card](https://jodeveloper.github.io/filament-dga-components/#metric/full-card) | `icon = '↗'` · `action = '⋯'` · `footer = 'Updated just now'` · `change = '+12%'` · `trend = 'up'` · `changeType = '01'` |

<a id="quote"></a>

## Quote

[Default demo](https://jodeveloper.github.io/filament-dga-components/#quote) · [Usage and API](components.md#quote) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#quote) | `size = 'lg'` |
| [Small](https://jodeveloper.github.io/filament-dga-components/#quote/small) | `size = 'sm'` |
| [Plain background](https://jodeveloper.github.io/filament-dga-components/#quote/plain) | `whiteBackground = false` |
| [With attribution](https://jodeveloper.github.io/filament-dga-components/#quote/attributed) | `quoteTitle = 'Service promise'` · `author = 'Digital Services Team'` · `authorTitle = 'Customer experience'` · `avatar = 'DS'` · `cite = '#service-promise'` |

<a id="saudi-riyal"></a>

## Saudi riyal

[Default demo](https://jodeveloper.github.io/filament-dga-components/#saudi-riyal) · [Usage and API](components.md#saudi-riyal) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#saudi-riyal) | `tone = 'default'` · `appearance = 'plain'` |
| [Extra small](https://jodeveloper.github.io/filament-dga-components/#saudi-riyal/extra-small) | `size = 'xs'` |
| [2XL](https://jodeveloper.github.io/filament-dga-components/#saudi-riyal/2xl) | `size = '2xl'` |
| [3XL](https://jodeveloper.github.io/filament-dga-components/#saudi-riyal/3xl) | `size = '3xl'` |
| [2XS](https://jodeveloper.github.io/filament-dga-components/#saudi-riyal/2xs) | `size = '2xs'` |
| [Base size](https://jodeveloper.github.io/filament-dga-components/#saudi-riyal/base) | `size = 'base'` |
| [Inverted](https://jodeveloper.github.io/filament-dga-components/#saudi-riyal/inverted) | `tone = 'inverted'` |
| [Small](https://jodeveloper.github.io/filament-dga-components/#saudi-riyal/small) | `size = 'sm'` |
| [Large](https://jodeveloper.github.io/filament-dga-components/#saudi-riyal/large) | `size = 'lg'` |
| [Extra large](https://jodeveloper.github.io/filament-dga-components/#saudi-riyal/extra-large) | `size = 'xl'` |
| [Success tone](https://jodeveloper.github.io/filament-dga-components/#saudi-riyal/success) | `tone = 'success'` |
| [Error tone](https://jodeveloper.github.io/filament-dga-components/#saudi-riyal/error) | `tone = 'error'` |
| [Brand tone](https://jodeveloper.github.io/filament-dga-components/#saudi-riyal/brand) | `tone = 'brand'` |
| [Muted tone](https://jodeveloper.github.io/filament-dga-components/#saudi-riyal/muted) | `tone = 'muted'` |
| [Arabic numerals](https://jodeveloper.github.io/filament-dga-components/#saudi-riyal/arabic-numerals) | `numerals = 'arab'` |
| [Automatic numerals](https://jodeveloper.github.io/filament-dga-components/#saudi-riyal/automatic-numerals) | `numerals = 'auto'` · `value = 12345.67` |
| [Negative amount](https://jodeveloper.github.io/filament-dga-components/#saudi-riyal/negative) | `value = -1250.5` |
| [Written value](https://jodeveloper.github.io/filament-dga-components/#saudi-riyal/written-value) | `value = '1.2 million'` |
| [Symbol only](https://jodeveloper.github.io/filament-dga-components/#saudi-riyal/symbol-only) | `symbolOnly = true` |
| [Coin symbol](https://jodeveloper.github.io/filament-dga-components/#saudi-riyal/coin-symbol) | `symbolOnly = true` · `appearance = 'coin'` |

<a id="status-tag"></a>

## Status tag

[Default demo](https://jodeveloper.github.io/filament-dga-components/#status-tag) · [Usage and API](components.md#status-tag) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#status-tag) | `tone = 'success'` · `status = 'subtle'` · `size = 'md'` |
| [Neutral](https://jodeveloper.github.io/filament-dga-components/#status-tag/neutral) | `tone = 'neutral'` |
| [Error](https://jodeveloper.github.io/filament-dga-components/#status-tag/error) | `tone = 'error'` |
| [Warning](https://jodeveloper.github.io/filament-dga-components/#status-tag/warning) | `tone = 'warning'` |
| [Info](https://jodeveloper.github.io/filament-dga-components/#status-tag/info) | `tone = 'info'` |
| [Ghost](https://jodeveloper.github.io/filament-dga-components/#status-tag/ghost) | `status = 'ghost'` |
| [Inverted](https://jodeveloper.github.io/filament-dga-components/#status-tag/inverted) | `status = 'inverted'` |
| [Small](https://jodeveloper.github.io/filament-dga-components/#status-tag/small) | `size = 'sm'` |
| [Large](https://jodeveloper.github.io/filament-dga-components/#status-tag/large) | `size = 'lg'` |

<a id="structured-list"></a>

## Structured list

[Default demo](https://jodeveloper.github.io/filament-dga-components/#structured-list) · [Usage and API](components.md#structured-list) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Without row selection](https://jodeveloper.github.io/filament-dga-components/#structured-list/no-selection) | `selectable = false` |
| [Compact](https://jodeveloper.github.io/filament-dga-components/#structured-list/compact) | `compact = true` |
| [Contained](https://jodeveloper.github.io/filament-dga-components/#structured-list/contained) | `contained = true` |
| [Without row dividers](https://jodeveloper.github.io/filament-dga-components/#structured-list/without-row-dividers) | `rowDivider = false` |
| [Without column dividers](https://jodeveloper.github.io/filament-dga-components/#structured-list/without-column-dividers) | `colDivider = false` |
| [End-aligned cells](https://jodeveloper.github.io/filament-dga-components/#structured-list/end-aligned) | `columns` |
| [Selected row](https://jodeveloper.github.io/filament-dga-components/#structured-list/selected-row) | `selectable = true` · `rows` |
| [Empty](https://jodeveloper.github.io/filament-dga-components/#structured-list/empty) | `rows` · `emptyMessage = 'No records found'` |

<a id="table"></a>

## Table

[Default demo](https://jodeveloper.github.io/filament-dga-components/#table) · [Usage and API](components.md#table) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#table) | `size = 'md'` |
| [Without row selection](https://jodeveloper.github.io/filament-dga-components/#table/no-selection) | `selectable = false` |
| [Small](https://jodeveloper.github.io/filament-dga-components/#table/small) | `size = 'sm'` |
| [Large](https://jodeveloper.github.io/filament-dga-components/#table/large) | `size = 'lg'` |
| [Striped](https://jodeveloper.github.io/filament-dga-components/#table/striped) | `striped = true` |
| [Contained](https://jodeveloper.github.io/filament-dga-components/#table/contained) | `contained = true` |
| [Compact](https://jodeveloper.github.io/filament-dga-components/#table/compact) | `structured = true` · `compact = true` |
| [Without row dividers](https://jodeveloper.github.io/filament-dga-components/#table/without-row-dividers) | `structured = true` · `rowDivider = false` |
| [Without column dividers](https://jodeveloper.github.io/filament-dga-components/#table/without-column-dividers) | `structured = true` · `colDivider = false` |
| [Structured mode](https://jodeveloper.github.io/filament-dga-components/#table/structured) | `structured = true` · `compact = true` · `rowDivider = false` · `colDivider = false` |
| [Sticky header](https://jodeveloper.github.io/filament-dga-components/#table/sticky-header) | `stickyHeader = true` · `maxHeight = '240px'` |
| [Scrollable](https://jodeveloper.github.io/filament-dga-components/#table/scrollable) | `maxHeight = '160px'` |
| [Filterable](https://jodeveloper.github.io/filament-dga-components/#table/filterable) | `columns` |
| [Selected row](https://jodeveloper.github.io/filament-dga-components/#table/selected) | `selectable = true` · `selected` |
| [Centered columns](https://jodeveloper.github.io/filament-dga-components/#table/center-aligned) | `columns` |
| [End-aligned columns](https://jodeveloper.github.io/filament-dga-components/#table/end-aligned) | `columns` |
| [Sorted ascending](https://jodeveloper.github.io/filament-dga-components/#table/sort-ascending) | `columns` |
| [Sorted descending](https://jodeveloper.github.io/filament-dga-components/#table/sort-descending) | `columns` |
| [Active filter](https://jodeveloper.github.io/filament-dga-components/#table/filter-active) | `columns` |
| [Empty](https://jodeveloper.github.io/filament-dga-components/#table/empty) | `rows` · `emptyMessage = 'No applications found'` |

<a id="tag"></a>

## Tag

[Default demo](https://jodeveloper.github.io/filament-dga-components/#tag) · [Usage and API](components.md#tag) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#tag) | `size = 'md'` · `shape = 'pill'` |
| [Default tone](https://jodeveloper.github.io/filament-dga-components/#tag/default-tone) | `variant = 'default'` · `dismissible = true` |
| [Icon-only label](https://jodeveloper.github.io/filament-dga-components/#tag/icon-only) | `iconOnly = true` · `label = 'Approved'` · `startIcon = '✓'` |
| [Primary](https://jodeveloper.github.io/filament-dga-components/#tag/primary) | `variant = 'primary'` |
| [Secondary](https://jodeveloper.github.io/filament-dga-components/#tag/secondary) | `variant = 'secondary'` |
| [Outline](https://jodeveloper.github.io/filament-dga-components/#tag/outline) | `variant = 'outline'` |
| [Destructive](https://jodeveloper.github.io/filament-dga-components/#tag/destructive) | `variant = 'destructive'` |
| [Destructive subtle](https://jodeveloper.github.io/filament-dga-components/#tag/destructive-subtle) | `variant = 'destructive-subtle'` |
| [Success](https://jodeveloper.github.io/filament-dga-components/#tag/success) | `variant = 'success'` |
| [Warning](https://jodeveloper.github.io/filament-dga-components/#tag/warning) | `variant = 'warning'` |
| [Info](https://jodeveloper.github.io/filament-dga-components/#tag/info) | `variant = 'info'` |
| [Primary subtle](https://jodeveloper.github.io/filament-dga-components/#tag/primary-subtle) | `variant = 'primary-subtle'` |
| [Secondary subtle](https://jodeveloper.github.io/filament-dga-components/#tag/secondary-subtle) | `variant = 'secondary-subtle'` |
| [Success subtle](https://jodeveloper.github.io/filament-dga-components/#tag/success-subtle) | `variant = 'success-subtle'` |
| [Warning subtle](https://jodeveloper.github.io/filament-dga-components/#tag/warning-subtle) | `variant = 'warning-subtle'` |
| [Info subtle](https://jodeveloper.github.io/filament-dga-components/#tag/info-subtle) | `variant = 'info-subtle'` |
| [On color](https://jodeveloper.github.io/filament-dga-components/#tag/on-color) | `variant = 'on-color'` |
| [Squared](https://jodeveloper.github.io/filament-dga-components/#tag/squared) | `shape = 'squared'` |
| [Outlined](https://jodeveloper.github.io/filament-dga-components/#tag/outlined) | `outlined = true` |
| [Dismissible](https://jodeveloper.github.io/filament-dga-components/#tag/dismissible) | `dismissible = true` · `closeLabel = 'Remove status'` |
| [Small](https://jodeveloper.github.io/filament-dga-components/#tag/small) | `size = 'sm'` |
| [Large](https://jodeveloper.github.io/filament-dga-components/#tag/large) | `size = 'lg'` |

<a id="timeline"></a>

## Timeline

[Default demo](https://jodeveloper.github.io/filament-dga-components/#timeline) · [Usage and API](components.md#timeline) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#timeline) | `orientation = 'vertical'` · `size = 'md'` |
| [Horizontal](https://jodeveloper.github.io/filament-dga-components/#timeline/horizontal) | `orientation = 'horizontal'` |
| [Small](https://jodeveloper.github.io/filament-dga-components/#timeline/small) | `size = 'sm'` |
| [Default status](https://jodeveloper.github.io/filament-dga-components/#timeline/default-status) | `items` |
| [Info status](https://jodeveloper.github.io/filament-dga-components/#timeline/info-status) | `items` |
| [Warning step](https://jodeveloper.github.io/filament-dga-components/#timeline/warning) | `items` |
| [Error step](https://jodeveloper.github.io/filament-dga-components/#timeline/error) | `items` |
| [Completed steps](https://jodeveloper.github.io/filament-dga-components/#timeline/completed) | `items` |
| [All statuses](https://jodeveloper.github.io/filament-dga-components/#timeline/all-statuses) | `items` |

<a id="charts"></a>

## Charts

[Default demo](https://jodeveloper.github.io/filament-dga-components/#charts) · [Usage and API](components.md#charts) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#charts) | `type = 'bar'` |
| [Grouped bars](https://jodeveloper.github.io/filament-dga-components/#charts/grouped-bars) | `type = 'bar'` · `stacked = false` · `title = 'Requests by channel'` · `categories` · `series` |
| [Stacked bars](https://jodeveloper.github.io/filament-dga-components/#charts/stacked-bars) | `type = 'bar'` · `stacked = true` · `title = 'Requests by status'` · `categories` · `series` |
| [Line](https://jodeveloper.github.io/filament-dga-components/#charts/line) | `type = 'line'` · `area = false` · `curve = 'linear'` · `title = 'Monthly applications'` · `categories` · `series` |
| [Smooth area](https://jodeveloper.github.io/filament-dga-components/#charts/smooth-area) | `type = 'line'` · `area = true` · `curve = 'smooth'` · `title = 'Service demand'` · `categories` · `series` |
| [Pie](https://jodeveloper.github.io/filament-dga-components/#charts/pie) | `type = 'pie'` · `donut = false` · `title = 'Requests by channel'` · `data` |
| [Donut](https://jodeveloper.github.io/filament-dga-components/#charts/donut) | `type = 'pie'` · `donut = true` · `title = 'Requests by status'` · `data` |
| [Brand palette](https://jodeveloper.github.io/filament-dga-components/#charts/brand-palette) | `type = 'bar'` · `palette = 'brand'` · `title = 'Brand colors'` · `categories` · `series` |
| [Without legend](https://jodeveloper.github.io/filament-dga-components/#charts/without-legend) | `type = 'line'` · `legend = false` · `area = false` · `title = 'Compact trend'` · `categories` · `series` |

<a id="footer"></a>

## Footer

[Default demo](https://jodeveloper.github.io/filament-dga-components/#footer) · [Usage and API](components.md#footer) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Dark footer](https://jodeveloper.github.io/filament-dga-components/#footer/dark-background) | `background = 'dark'` |
| [Underlined legal links](https://jodeveloper.github.io/filament-dga-components/#footer/underlined-legal-links) | `items` · `legal = 'Legal links'` · `meta = 'Last updated: 2026'` |
| [Legal-only footer](https://jodeveloper.github.io/filament-dga-components/#footer/legal-only) | Omit `items` · `legal = 'Privacy · Terms · Sitemap'` · `caption` · `meta = 'All rights reserved'` · `logos = 'Government entity logo'` |

<a id="header"></a>

## Header

[Default demo](https://jodeveloper.github.io/filament-dga-components/#header) · [Usage and API](components.md#header) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Inline action icon](https://jodeveloper.github.io/filament-dga-components/#header/inline-action) | `actions` |
| [Action icon above label](https://jodeveloper.github.io/filament-dga-components/#header/top-action) | `actions` |
| [Icon-only action](https://jodeveloper.github.io/filament-dga-components/#header/icon-only) | `actions` |
| [Simple and boxed submenu icons](https://jodeveloper.github.io/filament-dga-components/#header/submenu-icons) | `items` |
| [Full-width header](https://jodeveloper.github.io/filament-dga-components/#header/full-width) | `fullWidth = true` |
| [Nested navigation](https://jodeveloper.github.io/filament-dga-components/#header/nested-navigation) | `items` |
| [Dark navigation submenu](https://jodeveloper.github.io/filament-dga-components/#header/dark-submenu) | `background = 'dark'` · `items` |

<a id="logo-placeholder"></a>

## Logo placeholder

[Default demo](https://jodeveloper.github.io/filament-dga-components/#logo-placeholder) · [Usage and API](components.md#logo-placeholder) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#logo-placeholder) | `size = 'sm'` · `layout = 'side'` |
| [Medium logo](https://jodeveloper.github.io/filament-dga-components/#logo-placeholder/medium) | `size = 'md'` · `label = 'Services platform'` |
| [Large logo](https://jodeveloper.github.io/filament-dga-components/#logo-placeholder/large) | `size = 'lg'` · `label = 'Digital services platform'` |
| [Stacked logo](https://jodeveloper.github.io/filament-dga-components/#logo-placeholder/stacked) | `layout = 'top'` · `label = 'Services portal'` |
| [Custom mark](https://jodeveloper.github.io/filament-dga-components/#logo-placeholder/custom-mark) | `mark = 'DGA'` · `label = 'Government portal'` |
| [Large stacked logo](https://jodeveloper.github.io/filament-dga-components/#logo-placeholder/large-stacked) | `size = 'lg'` · `layout = 'top'` · `label = 'National services platform'` |

<a id="second-nav-header"></a>

## Secondary navigation

[Default demo](https://jodeveloper.github.io/filament-dga-components/#second-nav-header) · [Usage and API](components.md#second-nav-header) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Primary background](https://jodeveloper.github.io/filament-dga-components/#second-nav-header/primary-background) | `background = 'primary'` |
| [Full-width secondary navigation](https://jodeveloper.github.io/filament-dga-components/#second-nav-header/full-width) | `fullWidth = true` |
| [Without divider](https://jodeveloper.github.io/filament-dga-components/#second-nav-header/without-divider) | `divider = false` |
| [Links with icons](https://jodeveloper.github.io/filament-dga-components/#second-nav-header/icon-links) | `items` |
| [Primary full-width navigation](https://jodeveloper.github.io/filament-dga-components/#second-nav-header/primary-full-width) | `background = 'primary'` · `fullWidth = true` · `divider = false` |

<a id="sidebar"></a>

## Sidebar

[Default demo](https://jodeveloper.github.io/filament-dga-components/#sidebar) · [Usage and API](components.md#sidebar) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#sidebar) | `side = 'start'` · `variant = 'sidebar'` · `size = 'md'` |
| [Floating sidebar](https://jodeveloper.github.io/filament-dga-components/#sidebar/floating) | `variant = 'floating'` |
| [Inset sidebar](https://jodeveloper.github.io/filament-dga-components/#sidebar/inset) | `variant = 'inset'` |
| [Fixed sidebar](https://jodeveloper.github.io/filament-dga-components/#sidebar/no-collapse) | `collapsible = 'none'` |
| [Off-canvas sidebar](https://jodeveloper.github.io/filament-dga-components/#sidebar/offcanvas) | `collapsible = 'offcanvas'` |
| [Sidebar on the end side](https://jodeveloper.github.io/filament-dga-components/#sidebar/end-side) | `side = 'end'` |
| [Compact menu items](https://jodeveloper.github.io/filament-dga-components/#sidebar/compact) | `size = 'sm'` |
| [Large menu items](https://jodeveloper.github.io/filament-dga-components/#sidebar/spacious) | `size = 'lg'` |
| [Nested menu](https://jodeveloper.github.io/filament-dga-components/#sidebar/nested-menu) | `items` |
| [Initially collapsed rail](https://jodeveloper.github.io/filament-dga-components/#sidebar/collapsed) | `defaultOpen = false` |
| [Responsive breakpoint](https://jodeveloper.github.io/filament-dga-components/#sidebar/responsive) | `mobileBreakpoint = 1024` |
| [Custom keyboard shortcut](https://jodeveloper.github.io/filament-dga-components/#sidebar/custom-shortcut) | `keyboardShortcut = 'm'` |

<a id="dga-provider"></a>

## DGA provider

[Default demo](https://jodeveloper.github.io/filament-dga-components/#dga-provider) · [Usage and API](components.md#dga-provider) · [Back to index](#index)

| Try a variant | Settings |
| --- | --- |
| [Default settings](https://jodeveloper.github.io/filament-dga-components/#dga-provider) | `dir = 'ltr'` |
| [Saudi green](https://jodeveloper.github.io/filament-dga-components/#dga-provider/sa-green-theme) | `theme = 'sa-green'` |
| [Article element](https://jodeveloper.github.io/filament-dga-components/#dga-provider/article-root) | `as = 'article'` |
| [Aside element](https://jodeveloper.github.io/filament-dga-components/#dga-provider/aside-root) | `as = 'aside'` |
| [Nav element](https://jodeveloper.github.io/filament-dga-components/#dga-provider/nav-root) | `as = 'nav'` |
| [Header element](https://jodeveloper.github.io/filament-dga-components/#dga-provider/header-root) | `as = 'header'` |
| [Footer element](https://jodeveloper.github.io/filament-dga-components/#dga-provider/footer-root) | `as = 'footer'` |
| [Span element](https://jodeveloper.github.io/filament-dga-components/#dga-provider/span-root) | `as = 'span'` |
| [Light mode](https://jodeveloper.github.io/filament-dga-components/#dga-provider/light-mode) | `mode = 'light'` |
| [Dark mode](https://jodeveloper.github.io/filament-dga-components/#dga-provider/dark-mode) | `mode = 'dark'` |
| [Lavender brand theme](https://jodeveloper.github.io/filament-dga-components/#dga-provider/lavender-theme) | `theme = 'lavender'` |
| [Gray brand theme](https://jodeveloper.github.io/filament-dga-components/#dga-provider/gray-theme) | `theme = 'gray'` |
| [Gold brand theme](https://jodeveloper.github.io/filament-dga-components/#dga-provider/gold-theme) | `theme = 'gold'` |
| [Success brand theme](https://jodeveloper.github.io/filament-dga-components/#dga-provider/success-theme) | `theme = 'success'` |
| [Info brand theme](https://jodeveloper.github.io/filament-dga-components/#dga-provider/info-theme) | `theme = 'info'` |
| [Warning brand theme](https://jodeveloper.github.io/filament-dga-components/#dga-provider/warning-theme) | `theme = 'warning'` |
| [Error brand theme](https://jodeveloper.github.io/filament-dga-components/#dga-provider/error-theme) | `theme = 'error'` |
| [Section root element](https://jodeveloper.github.io/filament-dga-components/#dga-provider/section-root) | `as = 'section'` |
| [Dark lavender provider](https://jodeveloper.github.io/filament-dga-components/#dga-provider/dark-lavender) | `mode = 'dark'` · `theme = 'lavender'` |
