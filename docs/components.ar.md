# دليل مكوّنات Filament DGA

[العربية](components.ar.md) · [English](components.en.md) · [العربية والإنجليزية / Both](components.md) · [الفهرس](#index)

**مشروع مستقل غير رسمي. لا يتبع هيئة الحكومة الرقمية السعودية، ولم تصدره الهيئة أو تعتمده ولا تتولى صيانته.**

## التثبيت والتهيئة

يتناول هذا الدليل المكونات السبعين. يتضمن كل قسم متى تستخدم المكوّن، وصنف PHP، وقالب Blade، والقيم الافتراضية، وطريقة الربط مع Livewire، ومثالًا عمليًا، وفحصًا لإتاحة الوصول. يوضح [جرد المكونات](component-inventory.md) الأنواع والخيارات والاعتماديات في المصدر. راجع [فروق التنفيذ](migration-progress.md) و[إتاحة الوصول](accessibility.md) و[فحص سفاري](safari.md) قبل النشر. لم يكتمل التحقق من النطق الفعلي في VoiceOver.

تتطلب الحزمة PHP من 8.4 ضمن السلسلة الثامنة، وLaravel 12 أو 13، وFilament من 5.12.7 ضمن السلسلة الخامسة، وLivewire من 4.4.9 ضمن السلسلة الرابعة. تحتاج إلى صلاحية قراءة المستودع الخاص. احفظ بيانات اعتماد Composer خارج المستودع وشغّل الأوامر التالية من مجلد تطبيقك.

```sh
composer config repositories.filament-dga vcs https://github.com/JoDeveloper/filament-dga-components.git
composer require 'filament-dga/filament-dga-components:0.1.1'
php artisan filament:assets
```

أضف `->plugin(\FilamentDga\FilamentDgaPlugin::make())` إلى إعداد لوحة Filament. يقتصر التنسيق افتراضيًا على المكوّنات. استخدم `->theme()` على الإضافة لتنسيق عناصر اللوحة الأصلية، أو `->full()` لتضمين بنية اللوحة والتنقل أيضًا. خارج اللوحة استخدم [تخطيط Blade المستقل](architecture.md#standalone-layout). حمّل كل ملف مرة واحدة، وضع برمجيات الحزمة قبل بدء تشغيل Alpine.

```blade
<head>
    @livewireStyles
    @dgaStyles
</head>
<body>
    <x-dga::dga-provider locale="ar" dir="rtl" mode="light">
        <x-dga::text-input label="اسم المستفيد" wire:model.blur="name" required />
        <x-dga::tag>{{ $name }}</x-dga::tag>
    </x-dga::dga-provider>
    @dgaScripts
    @livewireScripts
</body>
```

عرّف الخاصية `public string $name = '';` في مكوّن Livewire الأب. يحدّد المزوّد الاتجاه والمظهر داخل نطاقه، وتأتي ترجمات الخادم من لغة Laravel. طابق لغة الطلب مع الصفحة. استخدم `locale="en" dir="ltr"` للإنجليزية و`mode="dark"` للوضع الداكن.

### استخدام الأمثلة

- انقل تعليمات الاستيراد إلى أعلى ملف PHP. أضف الحقول ومكوّنات العرض إلى `$schema->components([...])` والإجراءات إلى قائمة الإجراءات. أرسل الإشعارات من دالة التنفيذ. استبدل الفاصلة المنقوطة في نهاية التعبير بفاصلة عند إدراجه في مصفوفة. امنح كل حقل وإجراء اسمًا فريدًا. تتطلب أمثلة الحفظ دالة `save()` في المكوّن الأب.
- اكتب خصائص PHP بصيغة `camelCase` وسمات Blade بصيغة `kebab-case`. أضف `:` قبل السمة عند تمرير قيمة ديناميكية. تؤخذ القيم الافتراضية من `@props` في القالب. قد تتحول `null` عند العرض إلى تسمية مترجمة أو معرّف مولّد. تحتفظ حقول Filament الأصلية بآليات إدارة الحالة والتحقق والعرض. راجع [مرجع الطرق](php-api.md) و[دليل التثبيت](../README.ar.md).
- حدّث الخادم عند حاجة مكوّن آخر إلى القيمة. يمكن ربط `DgaTextInput::make('name')->live(onBlur: true)` بالمكوّن `DgaTag::make('preview')->content(fn (\Filament\Schemas\Components\Utilities\Get $get) => $get('name') ?: '—')`. تُعرض المكوّنات الثابتة داخل الأب دون إنشاء مثيل Livewire منفصل.
- اربط الحقول المتوافقة عبر `wire:model` أو استمع إلى الحدث في عنصر محيط. يمرّر `<div x-on:dga-select="$wire.choose($event.detail.value)">…</div>` القيمة إلى دالة `choose()` في الأب. استخدم `WithFileUploads` لرفع الملفات. راجع [الأوامر وشرائط التمرير](commands-and-sliders.md) و[تركيز النوافذ](overlays.md) و[الإشعارات والتحقق](notifications-and-tags.md).
- عند استخدام Blade دون Livewire، حمّل Alpine مرة واحدة واستخدم أسماء الحقول وإرسال النماذج المعتاد واستبدل `wire:click` بالإجراء المناسب. يستخدم مثال الحقل HTML ثابتًا موثوقًا. عالج النصوص غير الموثوقة بأمان وتحقق من البيانات والصلاحيات على الخادم. استبدل روابط الأمثلة بوجهات صحيحة ولا تعرض الختم التجريبي بوصفه تسجيلًا حكوميًا.

<a id="index"></a>

## الفهرس

| # | المكوّن | PHP | Blade |
|---:|---|---|---|
| 1 | [أكورديون](#accordion) | [`DgaAccordion`](../src/Components/DgaAccordion.php) | [`x-dga::accordion`](../resources/views/components/accordion.blade.php) |
| 2 | [نسبة الأبعاد](#aspect-ratio) | [`DgaAspectRatio`](../src/Components/DgaAspectRatio.php) | [`x-dga::aspect-ratio`](../resources/views/components/aspect-ratio.blade.php) |
| 3 | [صورة رمزية](#avatar) | [`DgaAvatar`](../src/Components/DgaAvatar.php) | [`x-dga::avatar`](../resources/views/components/avatar.blade.php) |
| 4 | [مسار تنقل](#breadcrumb) | [`DgaBreadcrumb`](../src/Components/DgaBreadcrumb.php) | [`x-dga::breadcrumb`](../resources/views/components/breadcrumb.blade.php) |
| 5 | [زر](#button) | [`DgaButton`](../src/Components/DgaButton.php) | [`x-dga::button`](../resources/views/components/button.blade.php) |
| 6 | [بطاقة](#card) | [`DgaCard`](../src/Components/DgaCard.php) | [`x-dga::card`](../resources/views/components/card.blade.php) |
| 7 | [معرض متحرك](#carousel) | [`DgaCarousel`](../src/Components/DgaCarousel.php) | [`x-dga::carousel`](../resources/views/components/carousel.blade.php) |
| 8 | [مخططات](#charts) | [`DgaCharts`](../src/Components/DgaCharts.php) | [`x-dga::charts`](../resources/views/components/charts.blade.php) |
| 9 | [مربع اختيار](#checkbox) | [`DgaCheckbox`](../src/Components/DgaCheckbox.php) | [`x-dga::checkbox`](../resources/views/components/checkbox.blade.php) |
| 10 | [شريحة](#chip) | [`DgaChip`](../src/Components/DgaChip.php) | [`x-dga::chip`](../resources/views/components/chip.blade.php) |
| 11 | [مقتطف كود](#code-snippet) | [`DgaCodeSnippet`](../src/Components/DgaCodeSnippet.php) | [`x-dga::code-snippet`](../resources/views/components/code-snippet.blade.php) |
| 12 | [عنصر قابل للطي](#collapsible) | [`DgaCollapsible`](../src/Components/DgaCollapsible.php) | [`x-dga::collapsible`](../resources/views/components/collapsible.blade.php) |
| 13 | [لوحة أوامر](#command) | [`DgaCommand`](../src/Components/DgaCommand.php) | [`x-dga::command`](../resources/views/components/command.blade.php) |
| 14 | [مبدل المحتوى](#content-switcher) | [`DgaContentSwitcher`](../src/Components/DgaContentSwitcher.php) | [`x-dga::content-switcher`](../resources/views/components/content-switcher.blade.php) |
| 15 | [منتقي التاريخ](#date-picker) | [`DgaDatePicker`](../src/Components/DgaDatePicker.php) | [`x-dga::date-picker`](../resources/views/components/date-picker.blade.php) |
| 16 | [منتقي نطاق التاريخ](#date-range-picker) | [`DgaDateRangePicker`](../src/Components/DgaDateRangePicker.php) | [`x-dga::date-range-picker`](../resources/views/components/date-range-picker.blade.php) |
| 17 | [قائمة وصف](#description-list) | [`DgaDescriptionList`](../src/Components/DgaDescriptionList.php) | [`x-dga::description-list`](../resources/views/components/description-list.blade.php) |
| 18 | [المزود](#dga-provider) | [`DgaProvider`](../src/Components/DgaProvider.php) | [`x-dga::dga-provider`](../resources/views/components/dga-provider.blade.php) |
| 19 | [ختم رقمي](#digital-stamp) | [`DgaDigitalStamp`](../src/Components/DgaDigitalStamp.php) | [`x-dga::digital-stamp`](../resources/views/components/digital-stamp.blade.php) |
| 20 | [فاصل](#divider) | [`DgaDivider`](../src/Components/DgaDivider.php) | [`x-dga::divider`](../resources/views/components/divider.blade.php) |
| 21 | [لوح جانبي](#drawer) | [`DgaDrawer`](../src/Components/DgaDrawer.php) | [`x-dga::drawer`](../resources/views/components/drawer.blade.php) |
| 22 | [قائمة منسدلة](#dropdown) | [`DgaDropdown`](../src/Components/DgaDropdown.php) | [`x-dga::dropdown`](../resources/views/components/dropdown.blade.php) |
| 23 | [قائمة إجراءات](#dropdown-menu) | [`DgaDropdownMenu`](../src/Components/DgaDropdownMenu.php) | [`x-dga::dropdown-menu`](../resources/views/components/dropdown-menu.blade.php) |
| 24 | [حالة فارغة](#empty-state) | [`DgaEmptyState`](../src/Components/DgaEmptyState.php) | [`x-dga::empty-state`](../resources/views/components/empty-state.blade.php) |
| 25 | [مجموعة الحقل](#field) | [`DgaField`](../src/Components/DgaField.php) | [`x-dga::field`](../resources/views/components/field.blade.php) |
| 26 | [رفع الملفات](#file-upload) | [`DgaFileUpload`](../src/Components/DgaFileUpload.php) | [`x-dga::file-upload`](../resources/views/components/file-upload.blade.php) |
| 27 | [لوح تصفية](#filtration) | [`DgaFiltration`](../src/Components/DgaFiltration.php) | [`x-dga::filtration`](../resources/views/components/filtration.blade.php) |
| 28 | [زر عائم](#floating-button) | [`DgaFloatingButton`](../src/Components/DgaFloatingButton.php) | [`x-dga::floating-button`](../resources/views/components/floating-button.blade.php) |
| 29 | [التذييل](#footer) | [`DgaFooter`](../src/Components/DgaFooter.php) | [`x-dga::footer`](../resources/views/components/footer.blade.php) |
| 30 | [الترويسة](#header) | [`DgaHeader`](../src/Components/DgaHeader.php) | [`x-dga::header`](../resources/views/components/header.blade.php) |
| 31 | [تنبيه مضمن](#inline-alert) | [`DgaInlineAlert`](../src/Components/DgaInlineAlert.php) | [`x-dga::inline-alert`](../resources/views/components/inline-alert.blade.php) |
| 32 | [رمز تحقق](#input-otp) | [`DgaInputOTP`](../src/Components/DgaInputOTP.php) | [`x-dga::input-otp`](../resources/views/components/input-otp.blade.php) |
| 33 | [رابط](#link) | [`DgaLink`](../src/Components/DgaLink.php) | [`x-dga::link`](../resources/views/components/link.blade.php) |
| 34 | [قائمة](#list) | [`DgaList`](../src/Components/DgaList.php) | [`x-dga::list`](../resources/views/components/list.blade.php) |
| 35 | [موضع الشعار](#logo-placeholder) | [`DgaLogoPlaceholder`](../src/Components/DgaLogoPlaceholder.php) | [`x-dga::logo-placeholder`](../resources/views/components/logo-placeholder.blade.php) |
| 36 | [شريط قوائم](#menubar) | [`DgaMenubar`](../src/Components/DgaMenubar.php) | [`x-dga::menubar`](../resources/views/components/menubar.blade.php) |
| 37 | [مؤشر أداء](#metric) | [`DgaMetric`](../src/Components/DgaMetric.php) | [`x-dga::metric`](../resources/views/components/metric.blade.php) |
| 38 | [نافذة حوار](#modal) | [`DgaModal`](../src/Components/DgaModal.php) | [`x-dga::modal`](../resources/views/components/modal.blade.php) |
| 39 | [إشعار](#notification) | [`DgaNotification`](../src/Components/DgaNotification.php) | [`x-dga::notification`](../resources/views/components/notification.blade.php) |
| 40 | [إشعار منبثق](#notification-toast) | [`DgaNotificationToast`](../src/Components/DgaNotificationToast.php) | [`x-dga::notification-toast`](../resources/views/components/notification-toast.blade.php) |
| 41 | [حقل رقمي](#number-input) | [`DgaNumberInput`](../src/Components/DgaNumberInput.php) | [`x-dga::number-input`](../resources/views/components/number-input.blade.php) |
| 42 | [ترقيم صفحات](#pagination) | [`DgaPagination`](../src/Components/DgaPagination.php) | [`x-dga::pagination`](../resources/views/components/pagination.blade.php) |
| 43 | [لوح منبثق](#popover) | [`DgaPopover`](../src/Components/DgaPopover.php) | [`x-dga::popover`](../resources/views/components/popover.blade.php) |
| 44 | [مؤشر تقدم](#progress) | [`DgaProgress`](../src/Components/DgaProgress.php) | [`x-dga::progress`](../resources/views/components/progress.blade.php) |
| 45 | [مؤشر خطوات](#progress-indicator) | [`DgaProgressIndicator`](../src/Components/DgaProgressIndicator.php) | [`x-dga::progress-indicator`](../resources/views/components/progress-indicator.blade.php) |
| 46 | [اقتباس](#quote) | [`DgaQuote`](../src/Components/DgaQuote.php) | [`x-dga::quote`](../resources/views/components/quote.blade.php) |
| 47 | [زر اختيار](#radio) | [`DgaRadio`](../src/Components/DgaRadio.php) | [`x-dga::radio`](../resources/views/components/radio.blade.php) |
| 48 | [تقييم](#rating) | [`DgaRating`](../src/Components/DgaRating.php) | [`x-dga::rating`](../resources/views/components/rating.blade.php) |
| 49 | [الريال السعودي](#saudi-riyal) | [`DgaSaudiRiyal`](../src/Components/DgaSaudiRiyal.php) | [`x-dga::saudi-riyal`](../resources/views/components/saudi-riyal.blade.php) |
| 50 | [منطقة تمرير](#scroll-area) | [`DgaScrollArea`](../src/Components/DgaScrollArea.php) | [`x-dga::scroll-area`](../resources/views/components/scroll-area.blade.php) |
| 51 | [مربع بحث](#search-box) | [`DgaSearchBox`](../src/Components/DgaSearchBox.php) | [`x-dga::search-box`](../resources/views/components/search-box.blade.php) |
| 52 | [شريط التنقل الثانوي](#second-nav-header) | [`DgaSecondNavHeader`](../src/Components/DgaSecondNavHeader.php) | [`x-dga::second-nav-header`](../resources/views/components/second-nav-header.blade.php) |
| 53 | [قائمة اختيار](#select) | [`DgaSelect`](../src/Components/DgaSelect.php) | [`x-dga::select`](../resources/views/components/select.blade.php) |
| 54 | [شريط جانبي](#sidebar) | [`DgaSidebar`](../src/Components/DgaSidebar.php) | [`x-dga::sidebar`](../resources/views/components/sidebar.blade.php) |
| 55 | [هيكل تحميل](#skeleton) | [`DgaSkeleton`](../src/Components/DgaSkeleton.php) | [`x-dga::skeleton`](../resources/views/components/skeleton.blade.php) |
| 56 | [قائمة منزلقة](#slideout-menu) | [`DgaSlideoutMenu`](../src/Components/DgaSlideoutMenu.php) | [`x-dga::slideout-menu`](../resources/views/components/slideout-menu.blade.php) |
| 57 | [شريط تمرير](#slider) | [`DgaSlider`](../src/Components/DgaSlider.php) | [`x-dga::slider`](../resources/views/components/slider.blade.php) |
| 58 | [مؤشر تحميل](#spinner) | [`DgaSpinner`](../src/Components/DgaSpinner.php) | [`x-dga::spinner`](../resources/views/components/spinner.blade.php) |
| 59 | [وسم الحالة](#status-tag) | [`DgaStatusTag`](../src/Components/DgaStatusTag.php) | [`x-dga::status-tag`](../resources/views/components/status-tag.blade.php) |
| 60 | [قائمة منظمة](#structured-list) | [`DgaStructuredList`](../src/Components/DgaStructuredList.php) | [`x-dga::structured-list`](../resources/views/components/structured-list.blade.php) |
| 61 | [مفتاح تبديل](#switch) | [`DgaSwitch`](../src/Components/DgaSwitch.php) | [`x-dga::switch`](../resources/views/components/switch.blade.php) |
| 62 | [جدول](#table) | [`DgaTable`](../src/Components/DgaTable.php) | [`x-dga::table`](../resources/views/components/table.blade.php) |
| 63 | [تبويبات](#tabs) | [`DgaTabs`](../src/Components/DgaTabs.php) | [`x-dga::tabs`](../resources/views/components/tabs.blade.php) |
| 64 | [وسم](#tag) | [`DgaTag`](../src/Components/DgaTag.php) | [`x-dga::tag`](../resources/views/components/tag.blade.php) |
| 65 | [حقل الوسوم](#tag-input) | [`DgaTagInput`](../src/Components/DgaTagInput.php) | [`x-dga::tag-input`](../resources/views/components/tag-input.blade.php) |
| 66 | [حقل نصي](#text-input) | [`DgaTextInput`](../src/Components/DgaTextInput.php) | [`x-dga::text-input`](../resources/views/components/text-input.blade.php) |
| 67 | [منطقة نصية](#textarea) | [`DgaTextarea`](../src/Components/DgaTextarea.php) | [`x-dga::textarea`](../resources/views/components/textarea.blade.php) |
| 68 | [مخطط زمني](#timeline) | [`DgaTimeline`](../src/Components/DgaTimeline.php) | [`x-dga::timeline`](../resources/views/components/timeline.blade.php) |
| 69 | [زر تبديل](#toggle) | [`DgaToggle`](../src/Components/DgaToggle.php) | [`x-dga::toggle`](../resources/views/components/toggle.blade.php) |
| 70 | [تلميح](#tooltip) | [`DgaTooltip`](../src/Components/DgaTooltip.php) | [`x-dga::tooltip`](../resources/views/components/tooltip.blade.php) |

<a id="accordion"></a>

## 1. أكورديون

[الفهرس](#index) · [العربية](components.ar.md#accordion) · [English](components.en.md#accordion) · [الأنواع والخيارات](component-inventory.md#accordion)

[`DgaAccordion`](../src/Components/DgaAccordion.php) · [`x-dga::accordion`](../resources/views/components/accordion.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `multiple()`, `collapsible()`, `defaultValue()`, `flush()`, `iconAlign()`, `label()`, `size()`, `items()`, `orientation()`

**قيم Blade الافتراضية**

```text
orientation = 'vertical', id = null, items = [], type = 'single', value = null, defaultValue =
null, collapsible = true, disabled = false, size = 'lg', iconAlign = 'trailing', flush = false,
label = null, title = null
```

### مثال بالعربية

اجمع الإجابات المترابطة في `items`. أعطِ كل عنصر قيمة `value` ثابتة، واضبط `type="multiple"` للسماح بفتح عدة أقسام معًا.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `dga-change`

```php
use FilamentDga\Components\DgaAccordion;

DgaAccordion::make('example')
    ->dga(['items' => [['label' => 'طلب جديد', 'content' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة', 'value' => 'new'], ['label' => 'مراجعة الطلب', 'content' => 'قيد المراجعة', 'value' => 'review']]]);
```

```blade
<x-dga::accordion :items="[['label' => 'طلب جديد', 'content' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة', 'value' => 'new'], ['label' => 'مراجعة الطلب', 'content' => 'قيد المراجعة', 'value' => 'review']]" />
```

**فحص الوصول** · افتح طلبًا جديدًا بالمسافة وتنقّل بين العناوين بالأسهم وتحقق من حالة التوسيع.

<a id="aspect-ratio"></a>

## 2. نسبة الأبعاد

[الفهرس](#index) · [العربية](components.ar.md#aspect-ratio) · [English](components.en.md#aspect-ratio) · [الأنواع والخيارات](component-inventory.md#aspect-ratio)

[`DgaAspectRatio`](../src/Components/DgaAspectRatio.php) · [`x-dga::aspect-ratio`](../resources/views/components/aspect-ratio.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `ratio()`

**قيم Blade الافتراضية**

```text
ratio = 1
```

### مثال بالعربية

احجز مساحة للصورة أو الفيديو قبل التحميل. مرّر حاصل قسمة العرض على الارتفاع إلى `ratio` وضع الوسائط داخل المكوّن.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · المحتوى الداخلي

```php
use FilamentDga\Components\DgaAspectRatio;

DgaAspectRatio::make('example')
    ->dga(['ratio' => 1.7777777777777777, 'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة']);
```

```blade
<x-dga::aspect-ratio :ratio="1.7777777777777777">تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة</x-dga::aspect-ratio>
```

**فحص الوصول** · تحقّق من ترتيب وصف الخدمة عند تغيير العرض وأضف بديلًا للوسائط.

<a id="avatar"></a>

## 3. صورة رمزية

[الفهرس](#index) · [العربية](components.ar.md#avatar) · [English](components.en.md#avatar) · [الأنواع والخيارات](component-inventory.md#avatar)

[`DgaAvatar`](../src/Components/DgaAvatar.php) · [`x-dga::avatar`](../resources/views/components/avatar.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `src()`, `alt()`, `fallback()`, `shape()`, `status()`, `statusLabel()`, `border()`, `colorScheme()`, `label()`, `size()`

**قيم Blade الافتراضية**

```text
size = 'md', shape = 'circle', status = null, statusLabel = null, colorScheme = 'default',
border = false, src = null, alt = null, fallback = null, label = null
```

### مثال بالعربية

عرّف بالشخص عبر `src` و`alt`، واستخدم `fallback` للأحرف الأولى و`statusLabel` لوصف حالة الاتصال.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · الصورة والبديل

```php
use FilamentDga\Components\DgaAvatar;

DgaAvatar::make('example')
    ->dga(['fallback' => 'س م', 'status' => 'online', 'statusLabel' => 'متصل']);
```

```blade
<x-dga::avatar :fallback="'س م'" :status="'online'" :status-label="'متصل'" />
```

**فحص الوصول** · تحقّق من الحرفين س م وحالة متصل وأضف وصفًا للصورة ذات المعنى.

<a id="breadcrumb"></a>

## 4. مسار تنقل

[الفهرس](#index) · [العربية](components.ar.md#breadcrumb) · [English](components.en.md#breadcrumb) · [الأنواع والخيارات](component-inventory.md#breadcrumb)

[`DgaBreadcrumb`](../src/Components/DgaBreadcrumb.php) · [`x-dga::breadcrumb`](../resources/views/components/breadcrumb.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `breadcrumbSeparator()`, `label()`, `size()`, `items()`

**قيم Blade الافتراضية**

```text
items = [], size = 'md', separator = null, label = null
```

### مثال بالعربية

رتّب عناصر `items` من القسم الأعلى إلى الصفحة الحالية، وأضف روابط صالحة للصفحات السابقة.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `href`

```php
use FilamentDga\Components\DgaBreadcrumb;

DgaBreadcrumb::make('example')
    ->dga(['items' => [['label' => 'طلبات التراخيص', 'href' => '#records', 'active' => true], ['label' => 'طلب جديد', 'href' => '#create']]]);
```

```blade
<x-dga::breadcrumb :items="[['label' => 'طلبات التراخيص', 'href' => '#records', 'active' => true], ['label' => 'طلب جديد', 'href' => '#create']]" />
```

**فحص الوصول** · اتبع رابط طلبات التراخيص وتحقّق من تمييز الصفحة الحالية طلب جديد.

<a id="button"></a>

## 5. زر

[الفهرس](#index) · [العربية](components.ar.md#button) · [English](components.en.md#button) · [الأنواع والخيارات](component-inventory.md#button)

[`DgaButton`](../src/Components/DgaButton.php) · [`x-dga::button`](../resources/views/components/button.blade.php) · الصنف الأساسي `Filament\Actions\Action`

**PHP** · `make()`, `dga()`, `label()`, `icon()`, `action()`, `requiresConfirmation()`, `authorize()`, `href()`, `loading()`, `fullWidth()`, `variant()`

**قيم Blade الافتراضية**

```text
variant = 'primary', size = 'md', fullWidth = false, onColor = false, iconFlip = false,
startIcon = null, endIcon = null, disabled = false, loading = false, type = 'button', href =
null, label = null
```

### مثال بالعربية

استخدم إجراءً مسمى في Filament لتنفيذ عملية على الخادم. عيّن `type="submit"` لإرسال نموذج مستقل.

**Livewire** · سجّل الإجراء في المكوّن الأب وتحقق من صلاحية تنفيذه أو حدّد وجهة آمنة.

**Blade** · `wire:click`

```php
use FilamentDga\Components\DgaButton;

DgaButton::make('example')
    ->dga(['label' => 'إرسال الطلب', 'variant' => 'primary'])
    ->action(fn () => $this->save());
```

```blade
<x-dga::button :label="'إرسال الطلب'" :variant="'primary'" wire:click="save" />
```

**فحص الوصول** · فعّل إرسال الطلب مرة واحدة وتحقق من منع الإرسال المتكرر أثناء التحميل.

<a id="card"></a>

## 6. بطاقة

[الفهرس](#index) · [العربية](components.ar.md#card) · [English](components.en.md#card) · [الأنواع والخيارات](component-inventory.md#card)

[`DgaCard`](../src/Components/DgaCard.php) · [`x-dga::card`](../resources/views/components/card.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Section`

**PHP** · `make()`, `dga()`, `heading()`, `description()`, `collapsible()`, `footerActions()`, `title()`, `content()`, `size()`, `variant()`

**قيم Blade الافتراضية**

```text
variant = 'default', padding = 'md', orientation = 'vertical', align = 'start', interactive =
false, disabled = false, selectable = false, selected = null, defaultSelected = false,
expandable = false, expanded = null, defaultExpanded = false, expandLabel = null, heading =
null, title = null, description = null, icon = null, featured = false, size = 'md', header =
null, footer = null, image = null, details = null, minLines = null, clamp = null
```

### مثال بالعربية

اجمع العنوان والوصف والإجراءات المرتبطة في بطاقة. ضع المحتوى داخلها والإجراءات الثانوية في `footer`.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · العنوان والمحتوى الداخلي

```php
use FilamentDga\Components\DgaCard;

DgaCard::make('example')
    ->dga(['heading' => 'طلبات التراخيص', 'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة']);
```

```blade
<x-dga::card :heading="'طلبات التراخيص'">تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة</x-dga::card>
```

**فحص الوصول** · اقرأ عنوان طلبات التراخيص قبل المحتوى وأبقِ الإجراءات قابلة للتركيز.

<a id="carousel"></a>

## 7. معرض متحرك

[الفهرس](#index) · [العربية](components.ar.md#carousel) · [English](components.en.md#carousel) · [الأنواع والخيارات](component-inventory.md#carousel)

[`DgaCarousel`](../src/Components/DgaCarousel.php) · [`x-dga::carousel`](../resources/views/components/carousel.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `index()`, `loop()`, `autoplay()`, `autoplayInterval()`, `controls()`, `swipe()`, `slideGap()`, `slideSize()`, `arrowPlacement()`, `label()`, `items()`, `announce()`

**قيم Blade الافتراضية**

```text
items = [], announce = null, index = null, defaultIndex = 0, loop = false, controls = 'dots',
dotSize = 'md', arrowStyle = 'primary', arrowSize = 'lg', autoplay = false, autoplayInterval =
5000, swipe = true, slideSize = null, gap = null, arrowGap = null, arrowPlacement = 'flank',
align = 'start', flush = false, label = null, bare = false
```

### مثال بالعربية

اعرض شرائح متتابعة. تبدأ قيمة `defaultIndex` من الصفر. اترك التشغيل التلقائي معطلًا إن لم يتوفر زر للإيقاف.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `dga-index-change`

```php
use FilamentDga\Components\DgaCarousel;

DgaCarousel::make('example')
    ->dga(['items' => ['طلبات التراخيص', 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة', 'مراجعة الطلب'], 'controls' => 'both']);
```

```blade
<x-dga::carousel :items="['طلبات التراخيص', 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة', 'مراجعة الطلب']" :controls="'both'" />
```

**فحص الوصول** · انتقل من الشريحة الأولى إلى التالية وتحقق من تخطي الشرائح المخفية وإمكانية الإيقاف.

<a id="charts"></a>

## 8. مخططات

[الفهرس](#index) · [العربية](components.ar.md#charts) · [English](components.en.md#charts) · [الأنواع والخيارات](component-inventory.md#charts)

[`DgaCharts`](../src/Components/DgaCharts.php) · [`x-dga::charts`](../resources/views/components/charts.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `data()`, `chartType()`, `palette()`, `title()`, `legend()`, `stacked()`, `series()`, `categories()`, `donut()`, `area()`, `yMax()`, `width()`, `height()`, `xAxisLabel()`, `yAxisLabel()`, `size()`

**قيم Blade الافتراضية**

```text
title = null, type = 'bar', series = [], categories = [], data = [], donut = false, legend =
true, size = 240, palette = null, area = true, stacked = true, curve = 'smooth', yMax = null,
width = 520, height = 280, xAxisLabel = null, yAxisLabel = null, dir = null
```

### مثال بالعربية

اختر رسمًا عموديًا أو خطيًا أو دائريًا عبر `type`. مرّر القيم وتسمياتها إلى `data` أو قارن سلاسل متعددة عبر `series` و`categories`.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `data` أو `series`

```php
use FilamentDga\Components\DgaCharts;

DgaCharts::make('example')
    ->dga(['title' => 'طلبات التراخيص', 'data' => [['label' => 'طلب جديد', 'value' => 12], ['label' => 'قيد المراجعة', 'value' => 8], ['label' => 'معتمد', 'value' => 18]]]);
```

```blade
<x-dga::charts :title="'طلبات التراخيص'" :data="[['label' => 'طلب جديد', 'value' => 12], ['label' => 'قيد المراجعة', 'value' => 8], ['label' => 'معتمد', 'value' => 18]]" />
```

**فحص الوصول** · راجع جدول طلبات التراخيص وقارن القيم 12 و8 و18 بالرسم.

<a id="checkbox"></a>

## 9. مربع اختيار

[الفهرس](#index) · [العربية](components.ar.md#checkbox) · [English](components.en.md#checkbox) · [الأنواع والخيارات](component-inventory.md#checkbox)

[`DgaCheckbox`](../src/Components/DgaCheckbox.php) · [`x-dga::checkbox`](../resources/views/components/checkbox.blade.php) · الصنف الأساسي `Filament\Forms\Components\Checkbox`

**PHP** · `make()`, `dga()`, `label()`, `required()`, `accepted()`, `default()`, `size()`, `variant()`

**قيم Blade الافتراضية**

```text
id = null, name = null, label = null, helperText = null, error = false, errorMessage = null,
disabled = false, required = false, readOnly = false, value = null, defaultChecked = false,
checked = null, indeterminate = false, size = 'md', variant = 'primary'
```

### مثال بالعربية

سجّل اختيارًا مستقلًا بنعم أو لا. استخدم `indeterminate` لتمثيل التحديد الجزئي لمجموعة.

**Livewire** · استخدم اسم الحقل مسارًا لحالته في نموذج Filament وتحقق من قيمته على الخادم.

**Blade** · `wire:model`، `dga-change`

```php
use FilamentDga\Components\DgaCheckbox;

DgaCheckbox::make('example')
    ->dga(['label' => 'استلام الإشعارات']);
```

```blade
<x-dga::checkbox :label="'استلام الإشعارات'" />
```

**فحص الوصول** · بدّل استلام الإشعارات بالمسافة واختبر التحديد الجزئي والكامل.

<a id="chip"></a>

## 10. شريحة

[الفهرس](#index) · [العربية](components.ar.md#chip) · [English](components.en.md#chip) · [الأنواع والخيارات](component-inventory.md#chip)

[`DgaChip`](../src/Components/DgaChip.php) · [`x-dga::chip`](../resources/views/components/chip.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `selected()`, `rounded()`, `onColor()`, `leadingIcon()`, `trailingIcon()`, `label()`, `variant()`, `size()`

**قيم Blade الافتراضية**

```text
variant = 'primary', size = 'md', rounded = false, onColor = false, selected = null,
defaultSelected = false, leadingIcon = null, trailingIcon = null, type = 'button', disabled =
false, label = null
```

### مثال بالعربية

اعرض خيارًا موجزًا للتصفية أو التفضيلات وحدّد حالته الأولية عبر `defaultSelected`.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `dga-change`

```php
use FilamentDga\Components\DgaChip;

DgaChip::make('example')
    ->dga(['label' => 'قيد المراجعة']);
```

```blade
<x-dga::chip :label="'قيد المراجعة'" />
```

**فحص الوصول** · اضغط قيد المراجعة وتأكد من تبدّل حالة الضغط وثبات الاسم.

<a id="code-snippet"></a>

## 11. مقتطف كود

[الفهرس](#index) · [العربية](components.ar.md#code-snippet) · [English](components.en.md#code-snippet) · [الأنواع والخيارات](component-inventory.md#code-snippet)

[`DgaCodeSnippet`](../src/Components/DgaCodeSnippet.php) · [`x-dga::code-snippet`](../resources/views/components/code-snippet.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `languages()`, `code()`, `value()`, `lineNumbers()`, `maxLines()`, `copyLabel()`, `inline()`, `showMoreLabel()`, `showLessLabel()`, `label()`, `renderCode()`

**قيم Blade الافتراضية**

```text
code = null, renderCode = null, languages = [], inline = false, prefix = null, value = null,
defaultValue = null, lineNumbers = true, maxLines = null, copyLabel = null, copiedLabel = null,
showMoreLabel = null, showLessLabel = null, label = null
```

### مثال بالعربية

مرّر الشيفرة إلى `code`. حدّد عدد الأسطر عبر `maxLines` وامنح إجراء النسخ تسمية واضحة.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `dga-copy`

```php
use FilamentDga\Components\DgaCodeSnippet;

DgaCodeSnippet::make('example')
    ->dga(['code' => 'DgaButton::make(\'submit\')->label(\'إرسال الطلب\');']);
```

```blade
<x-dga::code-snippet :code="'DgaButton::make(\'submit\')->label(\'إرسال الطلب\');'" />
```

**فحص الوصول** · اقرأ الشيفرة بترتيبها وفعّل نسخ الشيفرة وتحقق من النتيجة.

<a id="collapsible"></a>

## 12. عنصر قابل للطي

[الفهرس](#index) · [العربية](components.ar.md#collapsible) · [English](components.en.md#collapsible) · [الأنواع والخيارات](component-inventory.md#collapsible)

[`DgaCollapsible`](../src/Components/DgaCollapsible.php) · [`x-dga::collapsible`](../resources/views/components/collapsible.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `trigger()`, `open()`, `defaultOpen()`, `label()`

**قيم Blade الافتراضية**

```text
open = null, defaultOpen = false, disabled = false, trigger = null, label = null
```

### مثال بالعربية

أظهر مجموعة واحدة من التفاصيل الاختيارية بزر. استخدم `defaultOpen` لإظهارها منذ البداية.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `dga-open-change`

```php
use FilamentDga\Components\DgaCollapsible;

DgaCollapsible::make('example')
    ->dga(['trigger' => 'مراجعة الطلب', 'title' => 'طلبات التراخيص', 'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة']);
```

```blade
<x-dga::collapsible :trigger="'مراجعة الطلب'" :title="'طلبات التراخيص'">تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة</x-dga::collapsible>
```

**فحص الوصول** · افتح مراجعة الطلب ثم اطوها وتحقق من تخطي المحتوى المخفي.

<a id="command"></a>

## 13. لوحة أوامر

[الفهرس](#index) · [العربية](components.ar.md#command) · [English](components.en.md#command) · [الأنواع والخيارات](component-inventory.md#command)

[`DgaCommand`](../src/Components/DgaCommand.php) · [`x-dga::command`](../resources/views/components/command.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `trigger()`, `placeholder()`, `loop()`, `dialog()`, `shortcut()`, `shouldFilter()`, `emptyMessage()`, `label()`, `items()`, `defaultValue()`, `filter()`, `value()`, `disablePointerSelection()`, `vimBindings()`, `open()`, `defaultOpen()`, `description()`

**قيم Blade الافتراضية**

```text
id = null, value = null, defaultValue = null, items = [], label = null, placeholder = null,
emptyMessage = null, description = null, loop = false, shouldFilter = true, filter = null,
filterComponentKey = null, dialog = false, shortcut = null, trigger = null, defaultOpen = false,
open = null, disabled = false, disablePointerSelection = false, vimBindings = true
```

### مثال بالعربية

ابحث في الأوامر بالتسمية والكلمات المفتاحية. نفّذ الإجراء عند تأكيد الاختيار بعد التحقق من الصلاحيات.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `dga-value-change`، `dga-select`

```php
use FilamentDga\Components\DgaCommand;

DgaCommand::make('example')
    ->dga(['items' => [['label' => 'مراجعة الطلب', 'value' => 'review'], ['label' => 'عرض المرفقات', 'value' => 'files'], ['label' => 'المزيد', 'items' => [['label' => 'إرسال الطلب', 'value' => 'send']]]], 'trigger' => 'مراجعة الطلب']);
```

```blade
<x-dga::command :items="[['label' => 'مراجعة الطلب', 'value' => 'review'], ['label' => 'عرض المرفقات', 'value' => 'files'], ['label' => 'المزيد', 'items' => [['label' => 'إرسال الطلب', 'value' => 'send']]]]" :trigger="'مراجعة الطلب'" />
```

**فحص الوصول** · اكتب في بحث وتنقل بالأسهم ثم أكد الاختيار بمفتاح الإدخال.

<a id="content-switcher"></a>

## 14. مبدل المحتوى

[الفهرس](#index) · [العربية](components.ar.md#content-switcher) · [English](components.en.md#content-switcher) · [الأنواع والخيارات](component-inventory.md#content-switcher)

[`DgaContentSwitcher`](../src/Components/DgaContentSwitcher.php) · [`x-dga::content-switcher`](../resources/views/components/content-switcher.blade.php) · الصنف الأساسي `Filament\Forms\Components\ToggleButtons`

**PHP** · `make()`, `dga()`, `label()`, `options()`, `grouped()`, `multiple()`, `items()`

**قيم Blade الافتراضية**

```text
items = [], options = [], name = null, value = null, defaultValue = null, orientation =
'horizontal', size = 'md', disabled = false, label = null, onColor = false, loop = true,
rovingFocus = true
```

### مثال بالعربية

اختر طريقة واحدة لعرض البيانات نفسها. ثبّت قيم الخيارات بين اللغات وترجم التسميات وحدها.

**Livewire** · استخدم اسم الحقل مسارًا لحالته في نموذج Filament وتحقق من قيمته على الخادم.

**Blade** · `dga-change`

```php
use FilamentDga\Components\DgaContentSwitcher;

DgaContentSwitcher::make('example')
    ->dga(['label' => 'المدينة', 'options' => ['riyadh' => 'الرياض', 'jeddah' => 'جدة'], 'items' => [['value' => 'riyadh', 'label' => 'الرياض'], ['value' => 'jeddah', 'label' => 'جدة']], 'defaultValue' => 'riyadh']);
```

```blade
<x-dga::content-switcher :label="'المدينة'" :options="['riyadh' => 'الرياض', 'jeddah' => 'جدة']" :items="[['value' => 'riyadh', 'label' => 'الرياض'], ['value' => 'jeddah', 'label' => 'جدة']]" :default-value="'riyadh'" />
```

**فحص الوصول** · غيّر المدينة من الرياض إلى جدة بالسهم الأيسر وتحقق من تحديد خيار واحد.

<a id="date-picker"></a>

## 15. منتقي التاريخ

[الفهرس](#index) · [العربية](components.ar.md#date-picker) · [English](components.en.md#date-picker) · [الأنواع والخيارات](component-inventory.md#date-picker)

[`DgaDatePicker`](../src/Components/DgaDatePicker.php) · [`x-dga::date-picker`](../resources/views/components/date-picker.blade.php) · الصنف الأساسي `Filament\Forms\Components\DatePicker`

**PHP** · `make()`, `dga()`, `label()`, `minDate()`, `maxDate()`, `native()`, `calendar()`, `size()`, `variant()`

**قيم Blade الافتراضية**

```text
id = null, name = null, value = null, defaultValue = null, label = null, helperText = null,
error = false, errorMessage = null, size = 'lg', variant = 'default', disabled = false, required
= false, readOnly = false, form = null, calendar = null, minValue = null, maxValue = null,
defaultCalendar = 'gregorian', showCalendarToggle = true, calendarLabels = [],
showSecondaryCalendar = false
```

### مثال بالعربية

احفظ التاريخ بصيغة `YYYY-MM-DD`. استخدم `calendar` لتثبيت العرض على التقويم الميلادي أو الهجري.

**Livewire** · استخدم اسم الحقل مسارًا لحالته في نموذج Filament وتحقق من قيمته على الخادم.

**Blade** · `dga-change`، `dga-calendar-change`

```php
use FilamentDga\Components\DgaDatePicker;

DgaDatePicker::make('example')
    ->dga(['label' => 'تاريخ التقديم', 'value' => '2026-12-20']);
```

```blade
<x-dga::date-picker :label="'تاريخ التقديم'" :value="'2026-12-20'" />
```

**فحص الوصول** · راجع تاريخ التقديم والتقويم المحدد وبدّل التقويم ثم عُد إلى زر الفتح بمفتاح الهروب.

<a id="date-range-picker"></a>

## 16. منتقي نطاق التاريخ

[الفهرس](#index) · [العربية](components.ar.md#date-range-picker) · [English](components.en.md#date-range-picker) · [الأنواع والخيارات](component-inventory.md#date-range-picker)

[`DgaDateRangePicker`](../src/Components/DgaDateRangePicker.php) · [`x-dga::date-range-picker`](../resources/views/components/date-range-picker.blade.php) · الصنف الأساسي `Filament\Forms\Components\Field`

**PHP** · `make()`, `dga()`, `minDate()`, `maxDate()`, `readOnly()`, `readOnlyOn()`, `size()`, `extraInputAttributes()`, `variant()`, `calendar()`

**قيم Blade الافتراضية**

```text
id = null, name = null, value = null, defaultValue = null, label = null, helperText = null,
error = false, errorMessage = null, size = 'lg', variant = 'default', disabled = false, required
= false, readOnly = false, form = null, calendar = null, minValue = null, maxValue = null,
defaultCalendar = 'gregorian', showCalendarToggle = true, calendarLabels = [],
showSecondaryCalendar = false, startName = null, endName = null
```

### مثال بالعربية

احفظ طرفي الفترة في مصفوفة بالمفتاحين `from` و`to`. تحقّق من الترتيب والحدود عند الإرسال.

**Livewire** · استخدم اسم الحقل مسارًا لحالته في نموذج Filament وتحقق من قيمته على الخادم.

**Blade** · `wire:model` مع `from` و`to`

```php
use FilamentDga\Components\DgaDateRangePicker;

DgaDateRangePicker::make('example')
    ->dga(['label' => 'فترة التقديم', 'value' => ['from' => '2026-12-01', 'to' => '2026-12-20']]);
```

```blade
<x-dga::date-range-picker :label="'فترة التقديم'" :value="['from' => '2026-12-01', 'to' => '2026-12-20']" />
```

**فحص الوصول** · ميّز تاريخ البداية عن تاريخ النهاية لفترة التقديم وراجع وصف كل تاريخ.

<a id="description-list"></a>

## 17. قائمة وصف

[الفهرس](#index) · [العربية](components.ar.md#description-list) · [English](components.en.md#description-list) · [الأنواع والخيارات](component-inventory.md#description-list)

[`DgaDescriptionList`](../src/Components/DgaDescriptionList.php) · [`x-dga::description-list`](../resources/views/components/description-list.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `orientation()`, `divided()`, `items()`

**قيم Blade الافتراضية**

```text
items = [], orientation = 'horizontal', divided = false
```

### مثال بالعربية

اربط كل مصطلح بقيمته في ملخص للقراءة. استخدم مصفوفة ترابطية للقيم البسيطة.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `items`

```php
use FilamentDga\Components\DgaDescriptionList;

DgaDescriptionList::make('example')
    ->dga(['items' => ['طلبات التراخيص' => 'DGA-2048', 'المدينة' => 'الرياض']]);
```

```blade
<x-dga::description-list :items="['طلبات التراخيص' => 'DGA-2048', 'المدينة' => 'الرياض']" />
```

**فحص الوصول** · اقرأ كل مصطلح مع قيمته مثل المدينة والرياض.

<a id="dga-provider"></a>

## 18. المزود

[الفهرس](#index) · [العربية](components.ar.md#dga-provider) · [English](components.en.md#dga-provider) · [الأنواع والخيارات](component-inventory.md#dga-provider)

[`DgaProvider`](../src/Components/DgaProvider.php) · [`x-dga::dga-provider`](../resources/views/components/dga-provider.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `dir()`, `locale()`, `mode()`, `theme()`

**قيم Blade الافتراضية**

```text
dir = null, locale = null, mode = null, theme = null, as = 'div'
```

### مثال بالعربية

حدّد اللغة والاتجاه والمظهر والألوان لمنطقة من الصفحة. اضبط لغة Laravel أيضًا لترجمة الرسائل.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `locale`، `dir`، `mode`

```php
use FilamentDga\Components\DgaProvider;

DgaProvider::make('example')
    ->dga(['dir' => 'rtl', 'locale' => 'ar', 'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة']);
```

```blade
<x-dga::dga-provider :dir="'rtl'" :locale="'ar'">تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة</x-dga::dga-provider>
```

**فحص الوصول** · تأكد من وراثة وصف الخدمة للغة والاتجاه والوضع المحدد.

<a id="digital-stamp"></a>

## 19. ختم رقمي

[الفهرس](#index) · [العربية](components.ar.md#digital-stamp) · [English](components.en.md#digital-stamp) · [الأنواع والخيارات](component-inventory.md#digital-stamp)

[`DgaDigitalStamp`](../src/Components/DgaDigitalStamp.php) · [`x-dga::digital-stamp`](../resources/views/components/digital-stamp.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `extension()`, `registrationNumber()`, `registrationHref()`, `statement()`, `triggerLabel()`, `open()`

**قيم Blade الافتراضية**

```text
extension = 'gov.sa', statement = null, triggerLabel = null, domainTitle = null,
domainDescription = null, securityTitle = null, securityDescription = null, registrationLabel =
null, registrationNumber = null, registrationHref = null, logo = null, open = null, defaultOpen
= false
```

### مثال بالعربية

اشرح طريقة التحقق من النطاق الحكومي والاتصال الآمن. استخدم بيانات التسجيل التي تصدرها الجهة المختصة فقط.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `dga-open-change`

```php
use FilamentDga\Components\DgaDigitalStamp;

DgaDigitalStamp::make('example')
    ->dga(['statement' => 'بيئة تجريبية للخدمات الرقمية']);
```

```blade
<x-dga::digital-stamp :statement="'بيئة تجريبية للخدمات الرقمية'" />
```

**فحص الوصول** · وسّع إرشادات التحقق من الموقع واحرص على استخدام بيانات تسجيل صحيحة عند النشر.

<a id="divider"></a>

## 20. فاصل

[الفهرس](#index) · [العربية](components.ar.md#divider) · [English](components.en.md#divider) · [الأنواع والخيارات](component-inventory.md#divider)

[`DgaDivider`](../src/Components/DgaDivider.php) · [`x-dga::divider`](../resources/views/components/divider.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `orientation()`, `tone()`, `decorative()`, `labelPosition()`, `label()`, `variant()`

**قيم Blade الافتراضية**

```text
orientation = 'horizontal', variant = 'solid', tone = 'neutral', labelPosition = 'center',
decorative = false, label = null
```

### مثال بالعربية

افصل الأقسام بتسمية أفقية اختيارية. فعّل `decorative` إذا كان الخط للزينة فقط.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · التسمية أو المحتوى الداخلي

```php
use FilamentDga\Components\DgaDivider;

DgaDivider::make('example')
    ->dga(['slot' => 'طلبات التراخيص']);
```

```blade
<x-dga::divider>طلبات التراخيص</x-dga::divider>
```

**فحص الوصول** · تحقّق من اسم الفاصل طلبات التراخيص وتجاهل الخطوط الزخرفية.

<a id="drawer"></a>

## 21. لوح جانبي

[الفهرس](#index) · [العربية](components.ar.md#drawer) · [English](components.en.md#drawer) · [الأنواع والخيارات](component-inventory.md#drawer)

[`DgaDrawer`](../src/Components/DgaDrawer.php) · [`x-dga::drawer`](../resources/views/components/drawer.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `side()`, `trigger()`, `footer()`, `open()`, `dismissible()`, `showCloseButton()`, `icon()`, `size()`, `title()`, `description()`, `modal()`, `defaultOpen()`

**قيم Blade الافتراضية**

```text
id = null, trigger = null, title = null, description = null, footer = null, icon = null,
showCloseButton = true, closeLabel = null, open = null, defaultOpen = false, dismissible = true,
modal = true, size = 'md', side = 'end', disabled = false
```

### مثال بالعربية

اعرض مهمة فرعية بجوار المحتوى الأساسي. أضف عنوانًا وحدّد جهة الفتح عبر `side`.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `dga-open-change`

```php
use FilamentDga\Components\DgaDrawer;

DgaDrawer::make('example')
    ->dga(['trigger' => 'مراجعة الطلب', 'title' => 'طلبات التراخيص', 'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة']);
```

```blade
<x-dga::drawer :trigger="'مراجعة الطلب'" :title="'طلبات التراخيص'">تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة</x-dga::drawer>
```

**فحص الوصول** · افتح مراجعة الطلب وتحقق من عنوان اللوحة واحتواء التركيز ثم عودته عند الإغلاق.

<a id="dropdown"></a>

## 22. قائمة منسدلة

[الفهرس](#index) · [العربية](components.ar.md#dropdown) · [English](components.en.md#dropdown) · [الأنواع والخيارات](component-inventory.md#dropdown)

[`DgaDropdown`](../src/Components/DgaDropdown.php) · [`x-dga::dropdown`](../resources/views/components/dropdown.blade.php) · الصنف الأساسي `Filament\Forms\Components\Select`

**PHP** · `make()`, `dga()`, `label()`, `options()`, `multiple()`, `searchable()`, `preload()`, `relationship()`, `items()`, `variant()`, `size()`

**قيم Blade الافتراضية**

```text
id = null, name = null, label = null, helperText = null, helperIcon = null, leadingIcon = null,
error = false, errorMessage = null, required = false, disabled = false, readOnly = false, size =
'lg', variant = 'default', options = [], multiple = false, value = null, defaultValue = null,
open = null, defaultOpen = false, emptyOption = null, placeholder = null, searchable = false,
emptyMessage = null, searchPlaceholder = null, form = null, autoComplete = null, getLabel = null
```

### مثال بالعربية

اعرض قائمة خيارات مختصرة. اربط القيم بالتسميات في `options` وفعّل `searchable` للقوائم الطويلة.

**Livewire** · استخدم اسم الحقل مسارًا لحالته في نموذج Filament وتحقق من قيمته على الخادم.

**Blade** · `wire:model`، `dga-change`

```php
use FilamentDga\Components\DgaDropdown;

DgaDropdown::make('example')
    ->dga(['label' => 'المدينة', 'options' => ['riyadh' => 'الرياض', 'jeddah' => 'جدة'], 'required' => true]);
```

```blade
<x-dga::dropdown :label="'المدينة'" :options="['riyadh' => 'الرياض', 'jeddah' => 'جدة']" :required="true" />
```

**فحص الوصول** · افتح قائمة المدينة واختر مدينة بلوحة المفاتيح وراجع القيمة.

<a id="dropdown-menu"></a>

## 23. قائمة إجراءات

[الفهرس](#index) · [العربية](components.ar.md#dropdown-menu) · [English](components.en.md#dropdown-menu) · [الأنواع والخيارات](component-inventory.md#dropdown-menu)

[`DgaDropdownMenu`](../src/Components/DgaDropdownMenu.php) · [`x-dga::dropdown-menu`](../resources/views/components/dropdown-menu.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `trigger()`, `open()`, `align()`, `side()`, `sideOffset()`, `loop()`, `label()`, `items()`, `modal()`, `defaultOpen()`

**قيم Blade الافتراضية**

```text
items = [], trigger = null, label = null, disabled = false, open = null, defaultOpen = false,
modal = true, loop = false, align = 'start', side = 'bottom', sideOffset = 6
```

### مثال بالعربية

اجمع الإجراءات تحت زر واحد. أنشئ القوائم الفرعية عبر `items` المتداخلة واستخدم قيمًا ثابتة لتمييز الإجراءات.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `dga-select`، `dga-open-change`

```php
use FilamentDga\Components\DgaDropdownMenu;

DgaDropdownMenu::make('example')
    ->dga(['items' => [['label' => 'مراجعة الطلب', 'value' => 'review'], ['label' => 'عرض المرفقات', 'value' => 'files'], ['label' => 'المزيد', 'items' => [['label' => 'إرسال الطلب', 'value' => 'send']]]], 'trigger' => 'مراجعة الطلب']);
```

```blade
<x-dga::dropdown-menu :items="[['label' => 'مراجعة الطلب', 'value' => 'review'], ['label' => 'عرض المرفقات', 'value' => 'files'], ['label' => 'المزيد', 'items' => [['label' => 'إرسال الطلب', 'value' => 'send']]]]" :trigger="'مراجعة الطلب'" />
```

**فحص الوصول** · افتح مراجعة الطلب وادخل القائمة الفرعية بالأسهم وعُد إلى الأصل بمفتاح الهروب.

<a id="empty-state"></a>

## 24. حالة فارغة

[الفهرس](#index) · [العربية](components.ar.md#empty-state) · [English](components.en.md#empty-state) · [الأنواع والخيارات](component-inventory.md#empty-state)

[`DgaEmptyState`](../src/Components/DgaEmptyState.php) · [`x-dga::empty-state`](../resources/views/components/empty-state.blade.php) · الصنف الأساسي `Filament\Schemas\Components\EmptyState`

**PHP** · `make()`, `dga()`, `heading()`, `description()`, `footer()`, `title()`, `content()`, `size()`, `variant()`

**قيم Blade الافتراضية**

```text
variant = 'default', size = 'md', icon = null, title = null, description = null, action = null,
secondaryAction = null
```

### مثال بالعربية

وضّح سبب خلو القائمة واقترح خطوة تالية مناسبة. خصّص رسالة أخرى لفشل الطلب.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · العنوان والوصف

```php
use FilamentDga\Components\DgaEmptyState;

DgaEmptyState::make('example')
    ->dga(['title' => 'لا توجد طلبات', 'description' => 'طلب جديد']);
```

```blade
<x-dga::empty-state :title="'لا توجد طلبات'" :description="'طلب جديد'" />
```

**فحص الوصول** · اقرأ لا توجد طلبات ثم الخطوة التالية وأبق الرسالة ظاهرة.

<a id="field"></a>

## 25. مجموعة الحقل

[الفهرس](#index) · [العربية](components.ar.md#field) · [English](components.en.md#field) · [الأنواع والخيارات](component-inventory.md#field)

[`DgaField`](../src/Components/DgaField.php) · [`x-dga::field`](../resources/views/components/field.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `required()`, `helperText()`, `errorMessage()`, `error()`, `helperIcon()`, `label()`

**قيم Blade الافتراضية**

```text
id = null, name = null, label = null, helperText = null, helperIcon = null, error = false,
errorMessage = null, required = false
```

### مثال بالعربية

أحط حقلًا مخصصًا واحدًا بهذا المكوّن لربط التسمية والإرشادات ورسالة الخطأ بمعرّفه. ضع الحقل داخله.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · اربط الحقل الموجود داخل المكوّن

```php
use FilamentDga\Components\DgaField;

DgaField::make('example')
    ->dga(['label' => 'اسم المستفيد', 'helperText' => 'كما يظهر في الهوية الوطنية', 'required' => true])
    ->content(new \Illuminate\Support\HtmlString('<input type="text" name="applicant">'));
```

```blade
<x-dga::field :label="'اسم المستفيد'" :helper-text="'كما يظهر في الهوية الوطنية'" :required="true"><input type="text" name="applicant"></x-dga::field>
```

**فحص الوصول** · ركّز على اسم المستفيد وتأكد من ارتباط التسمية والإلزام وتوجيهات الهوية بالحقل.

<a id="file-upload"></a>

## 26. رفع الملفات

[الفهرس](#index) · [العربية](components.ar.md#file-upload) · [English](components.en.md#file-upload) · [الأنواع والخيارات](component-inventory.md#file-upload)

[`DgaFileUpload`](../src/Components/DgaFileUpload.php) · [`x-dga::file-upload`](../resources/views/components/file-upload.blade.php) · الصنف الأساسي `Filament\Forms\Components\FileUpload`

**PHP** · `make()`, `dga()`, `label()`, `multiple()`, `acceptedFileTypes()`, `maxSize()`, `maxFiles()`, `accept()`, `maxBytes()`, `variant()`

**قيم Blade الافتراضية**

```text
id = null, name = null, variant = 'dropzone', files = [], accept = null, maxSize = null,
maxFiles = null, multiple = true, disabled = false, required = false, label = null, title =
null, description = null, buttonLabel = null, error = false, errorMessage = null, removeLabel =
null
```

### مثال بالعربية

اختر منطقة إسقاط أو زرًا. تقاس `maxSize` في Blade بالبايت. استخدم `maxBytes()` في PHP وطبّق القيود على الخادم.

**Livewire** · استخدم اسم الحقل مسارًا لحالته في نموذج Filament وتحقق من قيمته على الخادم.

**Blade** · `wire:model`، `dga-files-added`، `dga-files-rejected`، `dga-file-remove`

```php
use FilamentDga\Components\DgaFileUpload;

DgaFileUpload::make('example')
    ->dga(['label' => 'المرفقات', 'multiple' => true]);
```

```blade
<x-dga::file-upload :label="'المرفقات'" :multiple="true" />
```

**فحص الوصول** · فعّل تصفح الملفات للمرفقات وراجع رسائل الرفض والإزالة وموضع التركيز بعد حذف آخر ملف.

<a id="filtration"></a>

## 27. لوح تصفية

[الفهرس](#index) · [العربية](components.ar.md#filtration) · [English](components.en.md#filtration) · [الأنواع والخيارات](component-inventory.md#filtration)

[`DgaFiltration`](../src/Components/DgaFiltration.php) · [`x-dga::filtration`](../resources/views/components/filtration.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `trigger()`, `overlay()`, `open()`, `options()`, `multiple()`, `searchable()`, `closeOnApply()`, `label()`, `size()`, `items()`

**قيم Blade الافتراضية**

```text
items = [], options = [], trigger = null, label = null, name = null, open = null, defaultOpen =
false, overlay = true, size = 'lg', value = null, defaultValue = [], searchable = false,
searchPlaceholder = null, collapseAfter = null, applyLabel = null, clearLabel = null,
closeOnApply = true, multiple = true, disabled = false, side = 'bottom', align = 'start',
sideOffset = 4
```

### مثال بالعربية

اجمع قيمة تصفية واحدة أو عدة قيم. طبّقها في استعلام المكوّن الأب وأعِد الترقيم إلى الصفحة الأولى بعد التغيير.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `dga-apply`، `dga-clear`

```php
use FilamentDga\Components\DgaFiltration;

DgaFiltration::make('example')
    ->dga(['label' => 'المدينة', 'options' => ['riyadh' => 'الرياض', 'jeddah' => 'جدة'], 'searchable' => true]);
```

```blade
<x-dga::filtration :label="'المدينة'" :options="['riyadh' => 'الرياض', 'jeddah' => 'جدة']" :searchable="true" />
```

**فحص الوصول** · افتح تصفية وحدد حالة ثم طبّق التصفية وراجع عودة التركيز واختبر المسح.

<a id="floating-button"></a>

## 28. زر عائم

[الفهرس](#index) · [العربية](components.ar.md#floating-button) · [English](components.en.md#floating-button) · [الأنواع والخيارات](component-inventory.md#floating-button)

[`DgaFloatingButton`](../src/Components/DgaFloatingButton.php) · [`x-dga::floating-button`](../resources/views/components/floating-button.blade.php) · الصنف الأساسي `Filament\Actions\Action`

**PHP** · `make()`, `dga()`, `label()`, `icon()`, `action()`, `requiresConfirmation()`, `authorize()`, `href()`, `loading()`, `fullWidth()`, `variant()`

**قيم Blade الافتراضية**

```text
variant = 'primary', size = 'lg', onColor = false, iconFlip = false, icon = null, disabled =
false, type = 'button', label = null
```

### مثال بالعربية

ضع الإجراء الأكثر استخدامًا في متناول المستخدم، وسمِّ الزر الذي يقتصر على أيقونة تسميةً يمكن لقارئ الشاشة قراءتها.

**Livewire** · سجّل الإجراء في المكوّن الأب وتحقق من صلاحية تنفيذه أو حدّد وجهة آمنة.

**Blade** · `wire:click`

```php
use FilamentDga\Components\DgaFloatingButton;

DgaFloatingButton::make('example')
    ->dga(['label' => 'طلب جديد']);
```

```blade
<x-dga::floating-button :label="'طلب جديد'" />
```

**فحص الوصول** · انتقل إلى طلب جديد بلوحة المفاتيح وتأكد من عدم حجب موضع التركيز.

<a id="footer"></a>

## 29. التذييل

[الفهرس](#index) · [العربية](components.ar.md#footer) · [English](components.en.md#footer) · [الأنواع والخيارات](component-inventory.md#footer)

[`DgaFooter`](../src/Components/DgaFooter.php) · [`x-dga::footer`](../resources/views/components/footer.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `caption()`, `background()`, `items()`

**قيم Blade الافتراضية**

```text
items = [], background = 'default', caption = null, logos = null, meta = null, legal = null,
icons = null
```

### مثال بالعربية

اجمع روابط الوجهات تحت عناوين واضحة وأضف وصف الخدمة أسفلها.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · روابط مجمّعة

```php
use FilamentDga\Components\DgaFooter;

DgaFooter::make('example')
    ->dga(['items' => [['label' => 'طلبات التراخيص', 'items' => [['label' => 'طلبات التراخيص', 'href' => '#records', 'active' => true], ['label' => 'طلب جديد', 'href' => '#create']]]], 'caption' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة']);
```

```blade
<x-dga::footer :items="[['label' => 'طلبات التراخيص', 'items' => [['label' => 'طلبات التراخيص', 'href' => '#records', 'active' => true], ['label' => 'طلب جديد', 'href' => '#create']]]]" :caption="'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة'" />
```

**فحص الوصول** · انتقل إلى روابط التذييل وراجع روابط مجموعة طلبات التراخيص.

<a id="header"></a>

## 30. الترويسة

[الفهرس](#index) · [العربية](components.ar.md#header) · [English](components.en.md#header) · [الأنواع والخيارات](component-inventory.md#header)

[`DgaHeader`](../src/Components/DgaHeader.php) · [`x-dga::header`](../resources/views/components/header.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `title()`, `fullWidth()`, `brand()`, `href()`, `background()`, `label()`, `items()`

**قيم Blade الافتراضية**

```text
items = [], fullWidth = false, brand = null, title = null, actions = null, href = '/', label =
null, background = 'default'
```

### مثال بالعربية

أضف رابط الهوية والتنقل الرئيسي. ميّز العنصر النشط وحافظ على الروابط نفسها في عرض الجوال.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · الروابط وقائمة الجوال

```php
use FilamentDga\Components\DgaHeader;

DgaHeader::make('example')
    ->dga(['items' => [['label' => 'طلبات التراخيص', 'href' => '#records', 'active' => true], ['label' => 'طلب جديد', 'href' => '#create']], 'title' => 'طلبات التراخيص']);
```

```blade
<x-dga::header :items="[['label' => 'طلبات التراخيص', 'href' => '#records', 'active' => true], ['label' => 'طلب جديد', 'href' => '#create']]" :title="'طلبات التراخيص'" />
```

**فحص الوصول** · حدّد التنقل الرئيسي والصفحة الحالية ثم اختبر القائمة المدمجة في العرض الضيق.

<a id="inline-alert"></a>

## 31. تنبيه مضمن

[الفهرس](#index) · [العربية](components.ar.md#inline-alert) · [English](components.en.md#inline-alert) · [الأنواع والخيارات](component-inventory.md#inline-alert)

[`DgaInlineAlert`](../src/Components/DgaInlineAlert.php) · [`x-dga::inline-alert`](../resources/views/components/inline-alert.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Callout`

**PHP** · `make()`, `dga()`, `success()`, `warning()`, `danger()`, `actions()`, `type()`, `title()`, `content()`

**قيم Blade الافتراضية**

```text
title = null, description = null, icon = null, actions = null, dismissible = false, open = true,
closeLabel = null, live = null, type = 'neutral', appearance = 'white'
```

### مثال بالعربية

ضع التنبيه قرب المهمة المعنية بعنوان واضح وحدّد `live` للإعلانات المتغيرة.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `live`، واختياريًا `dga-dismiss`

```php
use FilamentDga\Components\DgaInlineAlert;

DgaInlineAlert::make('example')
    ->dga(['title' => 'حُفظ الطلب بنجاح', 'type' => 'success', 'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة']);
```

```blade
<x-dga::inline-alert :title="'حُفظ الطلب بنجاح'" :type="'success'">تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة</x-dga::inline-alert>
```

**فحص الوصول** · اقرأ حُفظ الطلب بنجاح ووصفه واضبط الإعلان عند ظهور رسالة بعد إجراء.

<a id="input-otp"></a>

## 32. رمز تحقق

[الفهرس](#index) · [العربية](components.ar.md#input-otp) · [English](components.en.md#input-otp) · [الأنواع والخيارات](component-inventory.md#input-otp)

[`DgaInputOTP`](../src/Components/DgaInputOTP.php) · [`x-dga::input-otp`](../resources/views/components/input-otp.blade.php) · الصنف الأساسي `Filament\Forms\Components\OneTimeCodeInput`

**PHP** · `make()`, `dga()`, `label()`, `length()`, `submitOnCompletion()`, `size()`

**قيم Blade الافتراضية**

```text
id = null, name = null, label = null, helperText = null, error = false, errorMessage = null,
length = 6, groupSizes = [], size = 'md', mask = false, separator = null, value = null,
defaultValue = '', pattern = '[0-9]*', disabled = false, readOnly = false, autoFocus = false,
required = false, form = null
```

### مثال بالعربية

استقبل الرمز كنص للحفاظ على الأصفار الأولى. طابق `length` مع طول الرمز في الخادم واسمح باللصق.

**Livewire** · استخدم اسم الحقل مسارًا لحالته في نموذج Filament وتحقق من قيمته على الخادم.

**Blade** · `wire:model`، `dga-complete`

```php
use FilamentDga\Components\DgaInputOTP;

DgaInputOTP::make('example')
    ->dga(['label' => 'رمز التحقق', 'length' => 6]);
```

```blade
<x-dga::input-otp :label="'رمز التحقق'" :length="6" />
```

**فحص الوصول** · الصق رمز التحقق كاملًا في حقل واحد وتأكد من إطلاق حدث الاكتمال مرة واحدة.

<a id="link"></a>

## 33. رابط

[الفهرس](#index) · [العربية](components.ar.md#link) · [English](components.en.md#link) · [الأنواع والخيارات](component-inventory.md#link)

[`DgaLink`](../src/Components/DgaLink.php) · [`x-dga::link`](../resources/views/components/link.blade.php) · الصنف الأساسي `Filament\Actions\Action`

**PHP** · `make()`, `dga()`, `label()`, `icon()`, `action()`, `requiresConfirmation()`, `authorize()`, `tone()`, `inline()`, `href()`, `loading()`, `fullWidth()`

**قيم Blade الافتراضية**

```text
href = null, tone = 'primary', size = 'md', inline = false, disabled = false, external = false,
externalIcon = true, rel = null, startIcon = null, endIcon = null, iconFlip = false, label =
null
```

### مثال بالعربية

انتقل إلى وجهة صالحة عبر `href`، واختر نصًا يوضح الوجهة حتى عند قراءته منفردًا.

**Livewire** · سجّل الإجراء في المكوّن الأب وتحقق من صلاحية تنفيذه أو حدّد وجهة آمنة.

**Blade** · `href`

```php
use FilamentDga\Components\DgaLink;

DgaLink::make('example')
    ->dga(['href' => '#records', 'label' => 'طلبات التراخيص']);
```

```blade
<x-dga::link :href="'#records'" :label="'طلبات التراخيص'" />
```

**فحص الوصول** · افتح طلبات التراخيص بمفتاح الإدخال واستخدم نصًا يوضح الوجهة.

<a id="list"></a>

## 34. قائمة

[الفهرس](#index) · [العربية](components.ar.md#list) · [English](components.en.md#list) · [الأنواع والخيارات](component-inventory.md#list)

[`DgaList`](../src/Components/DgaList.php) · [`x-dga::list`](../resources/views/components/list.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `tone()`, `variant()`, `items()`

**قيم Blade الافتراضية**

```text
items = [], variant = 'unordered', tone = 'neutral', icon = null, level = 1
```

### مثال بالعربية

استخدم `ordered` للتسلسل و`unordered` للمجموعات. عبّر عن معنى الأيقونة في نص العنصر.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `items`

```php
use FilamentDga\Components\DgaList;

DgaList::make('example')
    ->dga(['items' => ['طلب جديد', 'قيد المراجعة', 'معتمد']]);
```

```blade
<x-dga::list :items="['طلب جديد', 'قيد المراجعة', 'معتمد']" />
```

**فحص الوصول** · تنقل بين حالات الطلب الثلاث وتحقّق من حدود كل عنصر.

<a id="logo-placeholder"></a>

## 35. موضع الشعار

[الفهرس](#index) · [العربية](components.ar.md#logo-placeholder) · [English](components.en.md#logo-placeholder) · [الأنواع والخيارات](component-inventory.md#logo-placeholder)

[`DgaLogoPlaceholder`](../src/Components/DgaLogoPlaceholder.php) · [`x-dga::logo-placeholder`](../resources/views/components/logo-placeholder.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `layout()`, `mark()`, `label()`, `size()`

**قيم Blade الافتراضية**

```text
size = 'sm', layout = 'side', label = null, mark = null
```

### مثال بالعربية

احجز مكان الهوية أثناء إعداد النموذج الأولي. عيّن `label` إلى الاسم الذي ينبغي للمستخدم قراءته.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `label`

```php
use FilamentDga\Components\DgaLogoPlaceholder;

DgaLogoPlaceholder::make('example')
    ->dga(['label' => 'طلبات التراخيص']);
```

```blade
<x-dga::logo-placeholder :label="'طلبات التراخيص'" />
```

**فحص الوصول** · تحقق من اسم الهوية المؤقتة واستبدلها بشعار مصرح به ووصف مناسب.

<a id="menubar"></a>

## 36. شريط قوائم

[الفهرس](#index) · [العربية](components.ar.md#menubar) · [English](components.en.md#menubar) · [الأنواع والخيارات](component-inventory.md#menubar)

[`DgaMenubar`](../src/Components/DgaMenubar.php) · [`x-dga::menubar`](../resources/views/components/menubar.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `loop()`, `label()`, `variant()`, `size()`, `items()`

**قيم Blade الافتراضية**

```text
items = [], label = null, size = 'md', variant = 'default', disabled = false, loop = true, value
= null, defaultValue = null
```

### مثال بالعربية

نظّم عدة قوائم أوامر في شريط أفقي. خصّص لكل عنصر رئيسي قائمة إجراءات مستقلة.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `dga-change`، `dga-select`

```php
use FilamentDga\Components\DgaMenubar;

DgaMenubar::make('example')
    ->dga(['items' => [['label' => 'طلبات التراخيص', 'items' => [['label' => 'مراجعة الطلب', 'value' => 'review'], ['label' => 'عرض المرفقات', 'value' => 'files'], ['label' => 'المزيد', 'items' => [['label' => 'إرسال الطلب', 'value' => 'send']]]]], ['label' => 'طلب جديد', 'items' => [['label' => 'إرسال الطلب']]]]]);
```

```blade
<x-dga::menubar :items="[['label' => 'طلبات التراخيص', 'items' => [['label' => 'مراجعة الطلب', 'value' => 'review'], ['label' => 'عرض المرفقات', 'value' => 'files'], ['label' => 'المزيد', 'items' => [['label' => 'إرسال الطلب', 'value' => 'send']]]]], ['label' => 'طلب جديد', 'items' => [['label' => 'إرسال الطلب']]]]" />
```

**فحص الوصول** · انتقل بين طلبات التراخيص وطلب جديد بالأسهم وراجع إغلاق القائمة الفرعية.

<a id="metric"></a>

## 37. مؤشر أداء

[الفهرس](#index) · [العربية](components.ar.md#metric) · [English](components.en.md#metric) · [الأنواع والخيارات](component-inventory.md#metric)

[`DgaMetric`](../src/Components/DgaMetric.php) · [`x-dga::metric`](../resources/views/components/metric.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `value()`, `change()`, `trend()`, `layout()`, `changeLabel()`, `footer()`, `data()`, `changeType()`, `icon()`, `label()`

**قيم Blade الافتراضية**

```text
layout = 'large', icon = null, label = null, action = null, value = null, change = null, trend =
null, changeType = '01', changeLabel = null, chart = null, data = [], markers = null, footer =
null
```

### مثال بالعربية

اعرض القيمة ومقدار تغيّرها. حدّد الاتجاه عبر `trend` وفترة المقارنة عبر `changeLabel`.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `value`، `trend`، `data`

```php
use FilamentDga\Components\DgaMetric;

DgaMetric::make('example')
    ->dga(['label' => 'طلبات التراخيص', 'value' => '1,280', 'change' => '12%', 'trend' => 'up']);
```

```blade
<x-dga::metric :label="'طلبات التراخيص'" :value="'1,280'" :change="'12%'" :trend="'up'" />
```

**فحص الوصول** · اقرأ القيمة 1,280 وارتفاع 12% وتأكد من وضوح الاتجاه دون السهم.

<a id="modal"></a>

## 38. نافذة حوار

[الفهرس](#index) · [العربية](components.ar.md#modal) · [English](components.en.md#modal) · [الأنواع والخيارات](component-inventory.md#modal)

[`DgaModal`](../src/Components/DgaModal.php) · [`x-dga::modal`](../resources/views/components/modal.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `trigger()`, `footer()`, `open()`, `dismissible()`, `showCloseButton()`, `icon()`, `size()`, `title()`, `description()`, `modal()`, `defaultOpen()`

**قيم Blade الافتراضية**

```text
id = null, trigger = null, title = null, description = null, footer = null, icon = null,
showCloseButton = true, closeLabel = null, open = null, defaultOpen = false, dismissible = true,
modal = true, size = 'default', centered = false, disabled = false
```

### مثال بالعربية

اعرض مهمة محددة بعنوان واضح ووسيلة إغلاق صريحة وإجراء تأكيد عند الحاجة.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `dga-open-change`

```php
use FilamentDga\Components\DgaModal;

DgaModal::make('example')
    ->dga(['trigger' => 'مراجعة الطلب', 'title' => 'طلبات التراخيص', 'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة']);
```

```blade
<x-dga::modal :trigger="'مراجعة الطلب'" :title="'طلبات التراخيص'">تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة</x-dga::modal>
```

**فحص الوصول** · افتح مراجعة الطلب وراجع عنوان الحوار ثم أغلقه وتحقّق من عودة التركيز.

<a id="notification"></a>

## 39. إشعار

[الفهرس](#index) · [العربية](components.ar.md#notification) · [English](components.en.md#notification) · [الأنواع والخيارات](component-inventory.md#notification)

[`DgaNotification`](../src/Components/DgaNotification.php) · [`x-dga::notification`](../resources/views/components/notification.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `type()`, `lead()`, `icon()`, `open()`, `success()`, `dismissible()`, `title()`, `description()`

**قيم Blade الافتراضية**

```text
title = null, description = null, icon = null, actions = null, dismissible = false, open = true,
closeLabel = null, live = null, lead = null, type = 'neutral'
```

### مثال بالعربية

اعرض رسالة داخل الصفحة. أضف مقدمة عبر `lead` أو عنوانًا عبر `title` ووضّح طريقة معالجة الخطأ.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `live`، واختياريًا `dga-dismiss`

```php
use FilamentDga\Components\DgaNotification;

DgaNotification::make('example')
    ->dga(['title' => 'حُفظ الطلب بنجاح', 'type' => 'success', 'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة']);
```

```blade
<x-dga::notification :title="'حُفظ الطلب بنجاح'" :type="'success'">تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة</x-dga::notification>
```

**فحص الوصول** · اقرأ حُفظ الطلب بنجاح مع الرسالة واستخدم الإعلان الفوري للأحداث العاجلة فقط.

<a id="notification-toast"></a>

## 40. إشعار منبثق

[الفهرس](#index) · [العربية](components.ar.md#notification-toast) · [English](components.en.md#notification-toast) · [الأنواع والخيارات](component-inventory.md#notification-toast)

[`DgaNotificationToast`](../src/Components/DgaNotificationToast.php) · [`x-dga::notification-toast`](../resources/views/components/notification-toast.blade.php) · الصنف الأساسي `Filament\Notifications\Notification`

**PHP** · `make()`, `dga()`, `title()`, `body()`, `success()`, `danger()`, `duration()`, `send()`, `variant()`, `store()`, `toastAction()`, `secondaryToastAction()`, `dispatchTo()`, `dismissFrom()`, `toToast()`

**قيم Blade الافتراضية**

```text
title = null, description = null, icon = null, actions = null, open = true, closeLabel = null,
live = null, variant = 'default', duration = 4000, position = 'bottom-end', containerized =
false, closeButton = true, hideIcon = false, swipeDirection = null, store = null, toasts = []
```

### مثال بالعربية

أرسل إشعارًا موجزًا بعد الإجراء. استخدم مخزنًا مسمى لفصل قوائم الانتظار وأبقِ التعليمات المهمة متاحة في الصفحة.

**Livewire** · أرسل الإشعار من إجراء Livewire وأضف المخزن المطابق عند استخدام قائمة مسماة.

**Blade** · `send()` أو `dispatchTo()`

```php
use FilamentDga\Components\DgaNotificationToast;

DgaNotificationToast::make()
    ->dga(['title' => 'حُفظ الطلب بنجاح', 'variant' => 'success', 'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة'])
    ->send();
```

```blade
<x-dga::notification-toast :title="'حُفظ الطلب بنجاح'" :variant="'success'">تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة</x-dga::notification-toast>
```

**فحص الوصول** · راجع رسالة الحفظ وزر الإغلاق واختبر المؤقت عند انتقال التركيز إلى الإشعار.

<a id="number-input"></a>

## 41. حقل رقمي

[الفهرس](#index) · [العربية](components.ar.md#number-input) · [English](components.en.md#number-input) · [الأنواع والخيارات](component-inventory.md#number-input)

[`DgaNumberInput`](../src/Components/DgaNumberInput.php) · [`x-dga::number-input`](../resources/views/components/number-input.blade.php) · الصنف الأساسي `Filament\Forms\Components\TextInput`

**PHP** · `make()`, `dga()`, `label()`, `placeholder()`, `required()`, `maxLength()`, `readOnly()`, `prefix()`, `suffix()`, `size()`, `variant()`

**قيم Blade الافتراضية**

```text
id = null, name = null, label = null, helperText = null, helperIcon = null, placeholder = null,
error = false, errorMessage = null, size = 'lg', variant = 'default', stepperVariant = 'solid',
min = null, max = null, step = 1, value = null, defaultValue = null, hideControls = false,
incrementLabel = null, decrementLabel = null, required = false, disabled = false, readOnly =
false
```

### مثال بالعربية

أدخل كمية بحدين وخطوة تغيير. استخدم حقلًا نصيًا للمعرّفات التي تبدأ بأصفار.

**Livewire** · استخدم اسم الحقل مسارًا لحالته في نموذج Filament وتحقق من قيمته على الخادم.

**Blade** · `wire:model`، `dga-change`

```php
use FilamentDga\Components\DgaNumberInput;

DgaNumberInput::make('example')
    ->dga(['label' => 'عدد الفروع', 'min' => 1, 'value' => 3]);
```

```blade
<x-dga::number-input :label="'عدد الفروع'" :min="1" :value="3" />
```

**فحص الوصول** · ابدأ بثلاثة فروع وجرّب الأسهم وزري الزيادة والنقصان وحد القيمة الأدنى.

<a id="pagination"></a>

## 42. ترقيم صفحات

[الفهرس](#index) · [العربية](components.ar.md#pagination) · [English](components.en.md#pagination) · [الأنواع والخيارات](component-inventory.md#pagination)

[`DgaPagination`](../src/Components/DgaPagination.php) · [`x-dga::pagination`](../resources/views/components/pagination.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `page()`, `totalPages()`, `siblings()`, `href()`, `label()`, `size()`

**قيم Blade الافتراضية**

```text
page = 1, totalPages = 1, size = 'md', href = null, siblings = 1, label = null, disabled = false
```

### مثال بالعربية

حدّد `page` و`totalPages`. يمكن تضمين `{page}` في قالب `href` لإدراج رقم الصفحة المقصودة.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `page` و`href`

```php
use FilamentDga\Components\DgaPagination;

DgaPagination::make('example')
    ->dga(['page' => 3, 'totalPages' => 8]);
```

```blade
<x-dga::pagination :page="3" :total-pages="8" />
```

**فحص الوصول** · حدّد الصفحة الثالثة واستخدم السابق والتالي ثم تأكد من تمييز الصفحة الجديدة.

<a id="popover"></a>

## 43. لوح منبثق

[الفهرس](#index) · [العربية](components.ar.md#popover) · [English](components.en.md#popover) · [الأنواع والخيارات](component-inventory.md#popover)

[`DgaPopover`](../src/Components/DgaPopover.php) · [`x-dga::popover`](../resources/views/components/popover.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `trigger()`, `open()`, `side()`, `text()`, `title()`, `align()`, `arrow()`, `label()`, `size()`, `modal()`, `defaultOpen()`

**قيم Blade الافتراضية**

```text
id = null, trigger = null, label = null, title = null, text = null, side = 'bottom', align =
'center', sideOffset = 6, modal = false, arrow = false, open = null, defaultOpen = false,
delayDuration = 700, disabled = false, inverted = false, icon = false, size = 'md', closeLabel =
null, showCloseButton = true
```

### مثال بالعربية

اعرض لوحة صغيرة مرتبطة بزر وحدّد جهتها ومحاذاتها وأبقِ إجراءاتها المهمة قابلة للوصول.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `dga-open-change`

```php
use FilamentDga\Components\DgaPopover;

DgaPopover::make('example')
    ->dga(['trigger' => 'مراجعة الطلب', 'title' => 'طلبات التراخيص', 'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة']);
```

```blade
<x-dga::popover :trigger="'مراجعة الطلب'" :title="'طلبات التراخيص'">تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة</x-dga::popover>
```

**فحص الوصول** · افتح مراجعة الطلب وتأكد من إغلاق اللوحة وعودة التركيز إلى الزر.

<a id="progress"></a>

## 44. مؤشر تقدم

[الفهرس](#index) · [العربية](components.ar.md#progress) · [English](components.en.md#progress) · [الأنواع والخيارات](component-inventory.md#progress)

[`DgaProgress`](../src/Components/DgaProgress.php) · [`x-dga::progress`](../resources/views/components/progress.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `value()`, `max()`, `progressState()`, `helperText()`, `showValue()`, `description()`, `segments()`, `circular()`, `label()`, `variant()`, `size()`, `valueLabel()`

**قيم Blade الافتراضية**

```text
id = null, size = 'md', state = 'normal', variant = 'primary', value = null, max = 100,
getValueLabel = null, label = null, helperText = null, showValue = true, required = false,
circular = false, segments = null, thickness = null, description = null
```

### مثال بالعربية

اعرض مقدار العمل المنجز بالنسبة إلى `max`. مرّر قيمة فارغة عند عدم معرفة النسبة وأضف تسمية.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `value`، `max`

```php
use FilamentDga\Components\DgaProgress;

DgaProgress::make('example')
    ->dga(['label' => 'طلبات التراخيص', 'value' => 65]);
```

```blade
<x-dga::progress :label="'طلبات التراخيص'" :value="65" />
```

**فحص الوصول** · راجع تقدم طلبات التراخيص بقيمة 65 من 100 واترك القيمة فارغة عند جهل النسبة.

<a id="progress-indicator"></a>

## 45. مؤشر خطوات

[الفهرس](#index) · [العربية](components.ar.md#progress-indicator) · [English](components.en.md#progress-indicator) · [الأنواع والخيارات](component-inventory.md#progress-indicator)

[`DgaProgressIndicator`](../src/Components/DgaProgressIndicator.php) · [`x-dga::progress-indicator`](../resources/views/components/progress-indicator.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `current()`, `appearance()`, `orientation()`, `items()`

**قيم Blade الافتراضية**

```text
items = [], orientation = 'horizontal', appearance = 'circles', current = null
```

### مثال بالعربية

اعرض مراحل العملية. ابدأ ترقيم `current` من واحد أو حدّد حالة كل عنصر صراحة.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · يبدأ `current` من واحد

```php
use FilamentDga\Components\DgaProgressIndicator;

DgaProgressIndicator::make('example')
    ->dga(['items' => ['طلب جديد', 'مراجعة الطلب', 'معتمد'], 'current' => 2]);
```

```blade
<x-dga::progress-indicator :items="['طلب جديد', 'مراجعة الطلب', 'معتمد']" :current="2" />
```

**فحص الوصول** · راجع الخطوات الثلاث وميّز المكتملة والحالية والقادمة دون الاعتماد على اللون.

<a id="quote"></a>

## 46. اقتباس

[الفهرس](#index) · [العربية](components.ar.md#quote) · [English](components.en.md#quote) · [الأنواع والخيارات](component-inventory.md#quote)

[`DgaQuote`](../src/Components/DgaQuote.php) · [`x-dga::quote`](../resources/views/components/quote.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `quoteTitle()`, `author()`, `authorTitle()`, `cite()`, `whiteBackground()`, `size()`

**قيم Blade الافتراضية**

```text
size = 'lg', whiteBackground = true, quoteTitle = null, author = null, authorTitle = null,
avatar = null, cite = null
```

### مثال بالعربية

ضع نص الاقتباس داخل المكوّن واسم صاحبه في `author` وأضف مرجعًا دقيقًا.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · المحتوى الداخلي و`author`

```php
use FilamentDga\Components\DgaQuote;

DgaQuote::make('example')
    ->dga(['slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة', 'author' => 'طلبات التراخيص']);
```

```blade
<x-dga::quote :author="'طلبات التراخيص'">تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة</x-dga::quote>
```

**فحص الوصول** · اقرأ الاقتباس قبل اسم صاحبه وأضف المصدر عند توفره.

<a id="radio"></a>

## 47. زر اختيار

[الفهرس](#index) · [العربية](components.ar.md#radio) · [English](components.en.md#radio) · [الأنواع والخيارات](component-inventory.md#radio)

[`DgaRadio`](../src/Components/DgaRadio.php) · [`x-dga::radio`](../resources/views/components/radio.blade.php) · الصنف الأساسي `Filament\Forms\Components\Radio`

**PHP** · `make()`, `dga()`, `label()`, `options()`, `inline()`, `items()`, `variant()`

**قيم Blade الافتراضية**

```text
id = null, name = null, label = null, helperText = null, error = false, errorMessage = null,
disabled = false, required = false, readOnly = false, value = null, checked = null, options =
[], defaultValue = null, variant = 'primary', orientation = 'vertical'
```

### مثال بالعربية

اعرض خيارات لا يمكن الجمع بينها بتسميات ظاهرة. استخدم اسم مجموعة واحدًا وقيمًا مختلفة.

**Livewire** · استخدم اسم الحقل مسارًا لحالته في نموذج Filament وتحقق من قيمته على الخادم.

**Blade** · `wire:model`

```php
use FilamentDga\Components\DgaRadio;

DgaRadio::make('example')
    ->dga(['label' => 'المدينة', 'options' => ['riyadh' => 'الرياض', 'jeddah' => 'جدة'], 'required' => true]);
```

```blade
<x-dga::radio :label="'المدينة'" :options="['riyadh' => 'الرياض', 'jeddah' => 'جدة']" :required="true" />
```

**فحص الوصول** · انتقل من الرياض إلى جدة داخل مجموعة المدينة بالأسهم وتحقق من تحديد خيار واحد.

<a id="rating"></a>

## 48. تقييم

[الفهرس](#index) · [العربية](components.ar.md#rating) · [English](components.en.md#rating) · [الأنواع والخيارات](component-inventory.md#rating)

[`DgaRating`](../src/Components/DgaRating.php) · [`x-dga::rating`](../resources/views/components/rating.blade.php) · الصنف الأساسي `Filament\Forms\Components\Field`

**PHP** · `make()`, `dga()`, `max()`, `allowHalf()`, `tone()`, `readOnly()`, `readOnlyOn()`, `size()`, `extraInputAttributes()`, `formatValueText()`

**قيم Blade الافتراضية**

```text
id = null, name = null, label = null, helperText = null, error = false, errorMessage = null,
size = 'md', tone = 'default', max = 5, value = null, defaultValue = 0, allowHalf = false,
disabled = false, readOnly = false, form = null, icon = null, formatValueText = null, required =
false
```

### مثال بالعربية

استقبل تقييمًا من `max`. فعّل `allowHalf` لأنصاف الدرجات أو `readOnly` لعرض تقييم سابق.

**Livewire** · استخدم اسم الحقل مسارًا لحالته في نموذج Filament وتحقق من قيمته على الخادم.

**Blade** · `wire:model`، `dga-change`

```php
use FilamentDga\Components\DgaRating;

DgaRating::make('example')
    ->dga(['label' => 'تقييم الخدمة', 'value' => 3.5, 'allowHalf' => true]);
```

```blade
<x-dga::rating :label="'تقييم الخدمة'" :value="3.5" :allow-half="true" />
```

**فحص الوصول** · راجع تقييم الخدمة بثلاث نجوم ونصف من خمس وغيّره بنصف نجمة بالأسهم.

<a id="saudi-riyal"></a>

## 49. الريال السعودي

[الفهرس](#index) · [العربية](components.ar.md#saudi-riyal) · [English](components.en.md#saudi-riyal) · [الأنواع والخيارات](component-inventory.md#saudi-riyal)

[`DgaSaudiRiyal`](../src/Components/DgaSaudiRiyal.php) · [`x-dga::saudi-riyal`](../resources/views/components/saudi-riyal.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `value()`, `decimals()`, `numerals()`, `tone()`, `currencyLabel()`, `symbolOnly()`, `appearance()`, `locale()`, `size()`

**قيم Blade الافتراضية**

```text
value = null, size = null, tone = 'default', decimals = null, numerals = 'latn', currencyLabel =
null, locale = null, symbolOnly = false, appearance = 'plain'
```

### مثال بالعربية

مرّر مبلغًا رقميًا وحدّد منازل العرض عبر `decimals`. استخدم `currencyLabel` لاسم العملة المقروء.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `value` و`decimals`

```php
use FilamentDga\Components\DgaSaudiRiyal;

DgaSaudiRiyal::make('example')
    ->dga(['value' => 1250.5, 'decimals' => 2]);
```

```blade
<x-dga::saudi-riyal :value="1250.5" :decimals="2" />
```

**فحص الوصول** · راجع نطق المبلغ 1,250.50 مع اسم الريال السعودي والكسور في الاتجاهين.

<a id="scroll-area"></a>

## 50. منطقة تمرير

[الفهرس](#index) · [العربية](components.ar.md#scroll-area) · [English](components.en.md#scroll-area) · [الأنواع والخيارات](component-inventory.md#scroll-area)

[`DgaScrollArea`](../src/Components/DgaScrollArea.php) · [`x-dga::scroll-area`](../resources/views/components/scroll-area.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `orientation()`, `height()`, `type()`, `scrollHideDelay()`, `label()`, `viewportProps()`

**قيم Blade الافتراضية**

```text
orientation = 'vertical', label = null, height = null, type = 'hover', scrollHideDelay = 600,
viewportProps = []
```

### مثال بالعربية

اضبط ارتفاع المنطقة الطويلة عبر `height`. سمِّ منطقة التمرير وأتح الوصول إلى محتواها بلوحة المفاتيح.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · محتوى منطقة التمرير

```php
use FilamentDga\Components\DgaScrollArea;

DgaScrollArea::make('example')
    ->dga(['height' => 96, 'label' => 'طلبات التراخيص', 'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة ']);
```

```blade
<x-dga::scroll-area :height="96" :label="'طلبات التراخيص'">تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة </x-dga::scroll-area>
```

**فحص الوصول** · ركّز على منطقة طلبات التراخيص ومررها بلوحة المفاتيح ثم اخرج منها بمفتاح الجدولة.

<a id="search-box"></a>

## 51. مربع بحث

[الفهرس](#index) · [العربية](components.ar.md#search-box) · [English](components.en.md#search-box) · [الأنواع والخيارات](component-inventory.md#search-box)

[`DgaSearchBox`](../src/Components/DgaSearchBox.php) · [`x-dga::search-box`](../resources/views/components/search-box.blade.php) · الصنف الأساسي `Filament\Forms\Components\TextInput`

**PHP** · `make()`, `dga()`, `label()`, `placeholder()`, `required()`, `maxLength()`, `readOnly()`, `prefix()`, `suffix()`, `size()`, `variant()`

**قيم Blade الافتراضية**

```text
id = null, name = null, label = null, helperText = null, helperIcon = null, placeholder = null,
value = null, defaultValue = null, error = false, errorMessage = null, size = 'lg', variant =
'default', required = false, disabled = false, readOnly = false, clearLabel = null, clearable =
true, voiceSearch = false, voiceLabel = null
```

### مثال بالعربية

استقبل عبارة البحث واستخدم حدث البحث للإرسال الصريح أو أخّر التحديثات المتتابعة في المكوّن الأب.

**Livewire** · استخدم اسم الحقل مسارًا لحالته في نموذج Filament وتحقق من قيمته على الخادم.

**Blade** · `wire:model`، `dga-search`، `dga-clear`

```php
use FilamentDga\Components\DgaSearchBox;

DgaSearchBox::make('example')
    ->dga(['label' => 'طلبات التراخيص', 'placeholder' => 'مراجعة الطلب']);
```

```blade
<x-dga::search-box :label="'طلبات التراخيص'" :placeholder="'مراجعة الطلب'" />
```

**فحص الوصول** · أدخل عبارة في بحث طلبات التراخيص واختبر البحث والمسح بلوحة المفاتيح.

<a id="second-nav-header"></a>

## 52. شريط التنقل الثانوي

[الفهرس](#index) · [العربية](components.ar.md#second-nav-header) · [English](components.en.md#second-nav-header) · [الأنواع والخيارات](component-inventory.md#second-nav-header)

[`DgaSecondNavHeader`](../src/Components/DgaSecondNavHeader.php) · [`x-dga::second-nav-header`](../resources/views/components/second-nav-header.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `fullWidth()`, `background()`, `divider()`, `items()`

**قيم Blade الافتراضية**

```text
items = [], actions = null, fullWidth = false, divider = true, background = 'default'
```

### مثال بالعربية

وفّر مستوى تنقل ثانيًا داخل قسم الخدمة الحالي وامنحه اسمًا مميزًا.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `items`

```php
use FilamentDga\Components\DgaSecondNavHeader;

DgaSecondNavHeader::make('example')
    ->dga(['items' => [['label' => 'طلبات التراخيص', 'href' => '#records', 'active' => true], ['label' => 'طلب جديد', 'href' => '#create']]]);
```

```blade
<x-dga::second-nav-header :items="[['label' => 'طلبات التراخيص', 'href' => '#records', 'active' => true], ['label' => 'طلب جديد', 'href' => '#create']]" />
```

**فحص الوصول** · ميّز شريط التنقل الثانوي عن الرئيسي وراجع الروابط.

<a id="select"></a>

## 53. قائمة اختيار

[الفهرس](#index) · [العربية](components.ar.md#select) · [English](components.en.md#select) · [الأنواع والخيارات](component-inventory.md#select)

[`DgaSelect`](../src/Components/DgaSelect.php) · [`x-dga::select`](../resources/views/components/select.blade.php) · الصنف الأساسي `Filament\Forms\Components\Select`

**PHP** · `make()`, `dga()`, `label()`, `options()`, `multiple()`, `searchable()`, `preload()`, `relationship()`, `items()`, `variant()`, `size()`

**قيم Blade الافتراضية**

```text
id = null, name = null, label = null, helperText = null, helperIcon = null, leadingIcon = null,
error = false, errorMessage = null, required = false, disabled = false, readOnly = false, size =
'md', variant = 'default', options = [], multiple = false, value = null, defaultValue = null,
open = null, defaultOpen = false, emptyOption = null, placeholder = null, searchable = false,
emptyMessage = null, searchPlaceholder = null, form = null, autoComplete = null
```

### مثال بالعربية

اربط مفاتيح الخيارات المحفوظة بتسميات مترجمة. استخدم علاقات Filament للخيارات المأخوذة من نموذج بيانات.

**Livewire** · استخدم اسم الحقل مسارًا لحالته في نموذج Filament وتحقق من قيمته على الخادم.

**Blade** · `wire:model`، `dga-change`

```php
use FilamentDga\Components\DgaSelect;

DgaSelect::make('example')
    ->dga(['label' => 'المدينة', 'options' => ['riyadh' => 'الرياض', 'jeddah' => 'جدة'], 'required' => true]);
```

```blade
<x-dga::select :label="'المدينة'" :options="['riyadh' => 'الرياض', 'jeddah' => 'جدة']" :required="true" />
```

**فحص الوصول** · وسّع قائمة المدينة وتأكد من استبدال اختر خيارًا بالقيمة المحددة.

<a id="sidebar"></a>

## 54. شريط جانبي

[الفهرس](#index) · [العربية](components.ar.md#sidebar) · [English](components.en.md#sidebar) · [الأنواع والخيارات](component-inventory.md#sidebar)

[`DgaSidebar`](../src/Components/DgaSidebar.php) · [`x-dga::sidebar`](../resources/views/components/sidebar.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `title()`, `side()`, `collapsible()`, `footer()`, `open()`, `mobileBreakpoint()`, `variant()`, `size()`, `items()`

**قيم Blade الافتراضية**

```text
items = [], title = null, footer = null, side = 'start', collapsible = 'icon', variant =
'sidebar', defaultOpen = true, open = null, mobileBreakpoint = 768, keyboardShortcut = 'b', size
= 'md'
```

### مثال بالعربية

نظّم روابط الأقسام وإجراءاتها بجانب المحتوى واضبط `mobileBreakpoint` ليتناسب مع تخطيط الصفحة.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `items` و`open`

```php
use FilamentDga\Components\DgaSidebar;

DgaSidebar::make('example')
    ->dga(['items' => [['label' => 'طلبات التراخيص', 'href' => '#records', 'active' => true], ['label' => 'طلب جديد', 'href' => '#create']], 'title' => 'طلبات التراخيص']);
```

```blade
<x-dga::sidebar :items="[['label' => 'طلبات التراخيص', 'href' => '#records', 'active' => true], ['label' => 'طلب جديد', 'href' => '#create']]" :title="'طلبات التراخيص'" />
```

**فحص الوصول** · حدّد قائمة طلبات التراخيص وتحقق من الوجهة الحالية في العرض المدمج.

<a id="skeleton"></a>

## 55. هيكل تحميل

[الفهرس](#index) · [العربية](components.ar.md#skeleton) · [English](components.en.md#skeleton) · [الأنواع والخيارات](component-inventory.md#skeleton)

[`DgaSkeleton`](../src/Components/DgaSkeleton.php) · [`x-dga::skeleton`](../resources/views/components/skeleton.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `shape()`, `animation()`, `width()`, `height()`

**قيم Blade الافتراضية**

```text
shape = 'text', animation = 'shimmer', width = null, height = null
```

### مثال بالعربية

احجز أبعاد المحتوى النهائي أثناء التحميل وأزِل الهيكل عند وصول البيانات.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · عرض شرطي

```php
use FilamentDga\Components\DgaSkeleton;

DgaSkeleton::make('example')
    ->dga(['shape' => 'text', 'width' => '75%']);
```

```blade
<x-dga::skeleton :shape="'text'" :width="'75%'" />
```

**فحص الوصول** · يتجاهل القارئ الهيكل الزخرفي. أضف حالة تحميل في المنطقة المحيطة عند الحاجة.

<a id="slideout-menu"></a>

## 56. قائمة منزلقة

[الفهرس](#index) · [العربية](components.ar.md#slideout-menu) · [English](components.en.md#slideout-menu) · [الأنواع والخيارات](component-inventory.md#slideout-menu)

[`DgaSlideoutMenu`](../src/Components/DgaSlideoutMenu.php) · [`x-dga::slideout-menu`](../resources/views/components/slideout-menu.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `trigger()`, `open()`, `footer()`, `side()`, `background()`, `title()`, `description()`, `items()`, `modal()`, `defaultOpen()`

**قيم Blade الافتراضية**

```text
items = [], side = 'start', background = 'gray', modal = true, trigger = null, title = null,
description = null, icon = null, footer = null, showCloseButton = true, closeLabel = null, open
= null, defaultOpen = false, sidebarButton = false, headerButton = false, disabled = false, id =
null
```

### مثال بالعربية

انقل التنقل إلى لوحة جانبية في الشاشات الصغيرة وحافظ على عناوين المجموعات والوجهة الحالية.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `dga-open-change`

```php
use FilamentDga\Components\DgaSlideoutMenu;

DgaSlideoutMenu::make('example')
    ->dga(['items' => [['label' => 'طلبات التراخيص', 'href' => '#records', 'active' => true], ['label' => 'طلب جديد', 'href' => '#create']]]);
```

```blade
<x-dga::slideout-menu :items="[['label' => 'طلبات التراخيص', 'href' => '#records', 'active' => true], ['label' => 'طلب جديد', 'href' => '#create']]" />
```

**فحص الوصول** · افتح القائمة وراجع الروابط ثم تحقق من الإغلاق وعودة التركيز.

<a id="slider"></a>

## 57. شريط تمرير

[الفهرس](#index) · [العربية](components.ar.md#slider) · [English](components.en.md#slider) · [الأنواع والخيارات](component-inventory.md#slider)

[`DgaSlider`](../src/Components/DgaSlider.php) · [`x-dga::slider`](../resources/views/components/slider.blade.php) · الصنف الأساسي `Filament\Forms\Components\Slider`

**PHP** · `make()`, `dga()`, `range()`, `step()`, `tooltips()`, `size()`, `orientation()`, `inverted()`, `minStepsBetweenThumbs()`, `thumbAlignment()`, `preserveThumbOrder()`, `thumbLabels()`, `formatValue()`, `showValue()`, `readOnly()`

**قيم Blade الافتراضية**

```text
id = null, name = null, label = null, helperText = null, error = false, errorMessage = null,
disabled = false, required = false, readOnly = false, value = null, defaultValue = null, min =
0, max = 100, step = 1, size = 'md', showValue = false, thumbLabels = [], form = null,
labelledBy = null, minDifference = null, maxDifference = null, minStepsBetweenThumbs = 0,
preserveThumbOrder = false, thumbAlignment = 'edge-proportional', formatValue = null,
orientation = 'horizontal', inverted = false, dir = null
```

### مثال بالعربية

استخدم قيمة واحدة أو عدة قيم للنطاق. سمِّ كل مقبض وحدّد الحدود والخطوة وأقل مسافة بينها.

**Livewire** · استخدم اسم الحقل مسارًا لحالته في نموذج Filament وتحقق من قيمته على الخادم.

**Blade** · `dga-change`، `dga-commit`

```php
use FilamentDga\Components\DgaSlider;

DgaSlider::make('example')
    ->dga(['label' => 'طلبات التراخيص', 'value' => 40, 'showValue' => true]);
```

```blade
<x-dga::slider :label="'طلبات التراخيص'" :value="40" :show-value="true" />
```

**فحص الوصول** · عدّل القيمة 40 بالأسهم واختبر الحدين بمفتاحي البداية والنهاية.

<a id="spinner"></a>

## 58. مؤشر تحميل

[الفهرس](#index) · [العربية](components.ar.md#spinner) · [English](components.en.md#spinner) · [الأنواع والخيارات](component-inventory.md#spinner)

[`DgaSpinner`](../src/Components/DgaSpinner.php) · [`x-dga::spinner`](../resources/views/components/spinner.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `tone()`, `accessibleLabel()`, `label()`, `size()`

**قيم Blade الافتراضية**

```text
size = null, tone = null, label = null
```

### مثال بالعربية

وضّح الانتظار القصير بتسمية تصف الحالة واستخدم شريط تقدم عند معرفة النسبة.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `label`

```php
use FilamentDga\Components\DgaSpinner;

DgaSpinner::make('example')
    ->dga(['label' => 'قيد المراجعة', 'size' => 'md']);
```

```blade
<x-dga::spinner :label="'قيد المراجعة'" :size="'md'" />
```

**فحص الوصول** · تحقق من حالة قيد المراجعة مرة واحدة وأخفِ المؤشر المكرر داخل زر مسمى.

<a id="status-tag"></a>

## 59. وسم الحالة

[الفهرس](#index) · [العربية](components.ar.md#status-tag) · [English](components.en.md#status-tag) · [الأنواع والخيارات](component-inventory.md#status-tag)

[`DgaStatusTag`](../src/Components/DgaStatusTag.php) · [`x-dga::status-tag`](../resources/views/components/status-tag.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `tone()`, `status()`, `success()`, `label()`, `size()`

**قيم Blade الافتراضية**

```text
tone = 'neutral', status = 'subtle', size = 'md', label = null
```

### مثال بالعربية

اربط الحالة المختصرة بلون مناسب واختر نصًا واضحًا عند قراءته منفردًا.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · اللون والمحتوى الداخلي

```php
use FilamentDga\Components\DgaStatusTag;

DgaStatusTag::make('example')
    ->dga(['tone' => 'success', 'slot' => 'معتمد']);
```

```blade
<x-dga::status-tag :tone="'success'">معتمد</x-dga::status-tag>
```

**فحص الوصول** · تأكد من ظهور معتمد نصيًا دون الاعتماد على اللون الأخضر.

<a id="structured-list"></a>

## 60. قائمة منظمة

[الفهرس](#index) · [العربية](components.ar.md#structured-list) · [English](components.en.md#structured-list) · [الأنواع والخيارات](component-inventory.md#structured-list)

[`DgaStructuredList`](../src/Components/DgaStructuredList.php) · [`x-dga::structured-list`](../resources/views/components/structured-list.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `compact()`, `rowDivider()`, `colDivider()`, `tableColumns()`, `rows()`, `caption()`, `contained()`, `selectable()`, `selected()`, `emptyMessage()`

**قيم Blade الافتراضية**

```text
columns = [], rows = [], caption = null, selectable = false, selected = [], footer = null,
emptyMessage = null, compact = false, contained = false, rowDivider = true, colDivider = true
```

### مثال بالعربية

اعرض صفوفًا متناسقة تحت أعمدة مسماة. فعّل `compact` لتقليل التباعد وأضف رسالة لحالة الفراغ.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `rows` و`columns`

```php
use FilamentDga\Components\DgaStructuredList;

DgaStructuredList::make('example')
    ->dga(['caption' => 'طلبات التراخيص', 'columns' => ['id' => ['label' => '#', 'sortable' => true], 'city' => 'المدينة', 'status' => 'الحالة'], 'rows' => [['id' => 2048, 'city' => 'الرياض', 'status' => 'قيد المراجعة'], ['id' => 1024, 'city' => 'جدة', 'status' => 'معتمد']], 'selectable' => true]);
```

```blade
<x-dga::structured-list :caption="'طلبات التراخيص'" :columns="['id' => ['label' => '#', 'sortable' => true], 'city' => 'المدينة', 'status' => 'الحالة']" :rows="[['id' => 2048, 'city' => 'الرياض', 'status' => 'قيد المراجعة'], ['id' => 1024, 'city' => 'جدة', 'status' => 'معتمد']]" :selectable="true" />
```

**فحص الوصول** · راجع عنوان جدول طلبات التراخيص وربط قيم الصفوف بالأعمدة.

<a id="switch"></a>

## 61. مفتاح تبديل

[الفهرس](#index) · [العربية](components.ar.md#switch) · [English](components.en.md#switch) · [الأنواع والخيارات](component-inventory.md#switch)

[`DgaSwitch`](../src/Components/DgaSwitch.php) · [`x-dga::switch`](../resources/views/components/switch.blade.php) · الصنف الأساسي `Filament\Forms\Components\Toggle`

**PHP** · `make()`, `dga()`, `label()`, `default()`, `onColor()`, `offColor()`

**قيم Blade الافتراضية**

```text
id = null, name = null, label = null, helperText = null, error = false, errorMessage = null,
disabled = false, required = false, readOnly = false, value = null, defaultChecked = false,
checked = null, checkIcon = false, labelPosition = 'end'
```

### مثال بالعربية

اعرض تفضيلًا قابلًا للتشغيل والإيقاف واربطه بقيمة منطقية ووضّح متى يسري التغيير.

**Livewire** · استخدم اسم الحقل مسارًا لحالته في نموذج Filament وتحقق من قيمته على الخادم.

**Blade** · `wire:model`، `dga-change`

```php
use FilamentDga\Components\DgaSwitch;

DgaSwitch::make('example')
    ->dga(['label' => 'استلام الإشعارات']);
```

```blade
<x-dga::switch :label="'استلام الإشعارات'" />
```

**فحص الوصول** · بدّل استلام الإشعارات بالمسافة وتحقّق من التشغيل والإيقاف.

<a id="table"></a>

## 62. جدول

[الفهرس](#index) · [العربية](components.ar.md#table) · [English](components.en.md#table) · [الأنواع والخيارات](component-inventory.md#table)

[`DgaTable`](../src/Components/DgaTable.php) · [`x-dga::table`](../resources/views/components/table.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `tableColumns()`, `rows()`, `caption()`, `striped()`, `contained()`, `stickyHeader()`, `selectable()`, `selected()`, `maxHeight()`, `emptyMessage()`, `size()`

**قيم Blade الافتراضية**

```text
columns = [], rows = [], caption = null, size = 'md', striped = false, contained = false,
stickyHeader = false, maxHeight = null, selectable = false, selected = [], footer = null,
emptyMessage = null, structured = false, compact = false, rowDivider = true, colDivider = true
```

### مثال بالعربية

طابق `columns` مع مفاتيح الصفوف. استخدم `tableColumns()` لأعمدة البيانات في PHP و`columns()` لتخطيط المخطط.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `dga-sort`، `dga-select`

```php
use FilamentDga\Components\DgaTable;

DgaTable::make('example')
    ->dga(['caption' => 'طلبات التراخيص', 'columns' => ['id' => ['label' => '#', 'sortable' => true], 'city' => 'المدينة', 'status' => 'الحالة'], 'rows' => [['id' => 2048, 'city' => 'الرياض', 'status' => 'قيد المراجعة'], ['id' => 1024, 'city' => 'جدة', 'status' => 'معتمد']], 'selectable' => true]);
```

```blade
<x-dga::table :caption="'طلبات التراخيص'" :columns="['id' => ['label' => '#', 'sortable' => true], 'city' => 'المدينة', 'status' => 'الحالة']" :rows="[['id' => 2048, 'city' => 'الرياض', 'status' => 'قيد المراجعة'], ['id' => 1024, 'city' => 'جدة', 'status' => 'معتمد']]" :selectable="true" />
```

**فحص الوصول** · تنقّل عبر أعمدة طلبات التراخيص واختبر اتجاه الفرز والتحديد بلوحة المفاتيح.

<a id="tabs"></a>

## 63. تبويبات

[الفهرس](#index) · [العربية](components.ar.md#tabs) · [English](components.en.md#tabs) · [الأنواع والخيارات](component-inventory.md#tabs)

[`DgaTabs`](../src/Components/DgaTabs.php) · [`x-dga::tabs`](../resources/views/components/tabs.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Tabs`

**PHP** · `make()`, `dga()`, `tabs()`, `activeTab()`, `vertical()`, `items()`, `size()`

**قيم Blade الافتراضية**

```text
id = null, items = [], value = null, defaultValue = null, orientation = 'horizontal', size =
'md', fullWidth = false, flush = false, overflow = false, moreLabel = null, disabled = false,
label = null, activationMode = 'automatic'
```

### مثال بالعربية

تنقّل بين لوحات مترابطة. امنح كل عنصر قيمة ثابتة وتسمية قصيرة ومحتوى للوحة.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `dga-change`

```php
use FilamentDga\Components\DgaTabs;

DgaTabs::make('example')
    ->dga(['items' => [['label' => 'طلب جديد', 'content' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة', 'value' => 'new'], ['label' => 'مراجعة الطلب', 'content' => 'قيد المراجعة', 'value' => 'review']]]);
```

```blade
<x-dga::tabs :items="[['label' => 'طلب جديد', 'content' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة', 'value' => 'new'], ['label' => 'مراجعة الطلب', 'content' => 'قيد المراجعة', 'value' => 'review']]" />
```

**فحص الوصول** · ابدأ بطلب جديد وانتقل إلى مراجعة الطلب بالأسهم وتحقق من اللوحة المرتبطة.

<a id="tag"></a>

## 64. وسم

[الفهرس](#index) · [العربية](components.ar.md#tag) · [English](components.en.md#tag) · [الأنواع والخيارات](component-inventory.md#tag)

[`DgaTag`](../src/Components/DgaTag.php) · [`x-dga::tag`](../resources/views/components/tag.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `success()`, `shape()`, `outlined()`, `dismissible()`, `color()`, `startIcon()`, `endIcon()`, `label()`, `variant()`, `size()`

**قيم Blade الافتراضية**

```text
variant = null, color = 'default', size = 'md', shape = 'pill', iconOnly = false, outlined =
false, dismissible = false, open = true, closeLabel = null, startIcon = null, endIcon = null,
label = null
```

### مثال بالعربية

أضف وسمًا للفئة أو الاختيار. فعّل الإزالة عندما يكون أثرها واضحًا.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · حدث اختياري `dga-dismiss`

```php
use FilamentDga\Components\DgaTag;

DgaTag::make('example')
    ->dga(['label' => 'قيد المراجعة']);
```

```blade
<x-dga::tag :label="'قيد المراجعة'" />
```

**فحص الوصول** · اقرأ قيد المراجعة وخصّص اسم زر الإزالة عندما يكون الوسم قابلًا للحذف.

<a id="tag-input"></a>

## 65. حقل الوسوم

[الفهرس](#index) · [العربية](components.ar.md#tag-input) · [English](components.en.md#tag-input) · [الأنواع والخيارات](component-inventory.md#tag-input)

[`DgaTagInput`](../src/Components/DgaTagInput.php) · [`x-dga::tag-input`](../resources/views/components/tag-input.blade.php) · الصنف الأساسي `Filament\Forms\Components\TagsInput`

**PHP** · `make()`, `dga()`, `label()`, `splitKeys()`, `suggestions()`, `maxTags()`, `size()`, `validate()`, `clientValidator()`, `allowDuplicates()`, `caseSensitive()`, `readOnly()`

**قيم Blade الافتراضية**

```text
id = null, name = null, label = null, helperText = null, error = false, errorMessage = null,
disabled = false, required = false, readOnly = false, value = null, defaultValue = [], max =
null, allowDuplicates = false, caseSensitive = false, delimiters = [','], validate = null,
validationKey = null, chipVariant = 'secondary', size = 'md', placeholder = null, removeLabel =
null, formatAnnouncement = []
```

### مثال بالعربية

اجمع الوسوم في مصفوفة. حدّد الفواصل وسياسة التكرار والحد الأقصى وتحقق من الوسوم عند الإرسال.

**Livewire** · استخدم اسم الحقل مسارًا لحالته في نموذج Filament وتحقق من قيمته على الخادم.

**Blade** · `wire:model`، `dga-change`

```php
use FilamentDga\Components\DgaTagInput;

DgaTagInput::make('example')
    ->dga(['label' => 'المدينة', 'value' => ['الرياض', 'جدة']]);
```

```blade
<x-dga::tag-input :label="'المدينة'" :value="['الرياض', 'جدة']" />
```

**فحص الوصول** · راجع الرياض وجدة وأضف مدينة ثم احذفها واختبر الرسالة والتركيز.

<a id="text-input"></a>

## 66. حقل نصي

[الفهرس](#index) · [العربية](components.ar.md#text-input) · [English](components.en.md#text-input) · [الأنواع والخيارات](component-inventory.md#text-input)

[`DgaTextInput`](../src/Components/DgaTextInput.php) · [`x-dga::text-input`](../resources/views/components/text-input.blade.php) · الصنف الأساسي `Filament\Forms\Components\TextInput`

**PHP** · `make()`, `dga()`, `label()`, `placeholder()`, `required()`, `maxLength()`, `readOnly()`, `prefix()`, `suffix()`, `size()`, `variant()`

**قيم Blade الافتراضية**

```text
id = null, name = null, label = null, helperText = null, helperIcon = null, error = false,
errorMessage = null, size = 'lg', variant = 'default', startAdornment = null, endAdornment =
null, type = 'text', value = null, required = false, disabled = false, readOnly = false,
placeholder = null
```

### مثال بالعربية

استقبل سطرًا واحدًا بتسمية ظاهرة. ضع تعليمات التنسيق في النص الإرشادي.

**Livewire** · استخدم اسم الحقل مسارًا لحالته في نموذج Filament وتحقق من قيمته على الخادم.

**Blade** · `wire:model`

```php
use FilamentDga\Components\DgaTextInput;

DgaTextInput::make('example')
    ->dga(['label' => 'اسم المستفيد', 'helperText' => 'كما يظهر في الهوية الوطنية', 'required' => true]);
```

```blade
<x-dga::text-input :label="'اسم المستفيد'" :helper-text="'كما يظهر في الهوية الوطنية'" :required="true" />
```

**فحص الوصول** · تحقق من اسم المستفيد والإلزام وتعليمات الهوية ثم راجع رسالة التحقق من الخادم.

<a id="textarea"></a>

## 67. منطقة نصية

[الفهرس](#index) · [العربية](components.ar.md#textarea) · [English](components.en.md#textarea) · [الأنواع والخيارات](component-inventory.md#textarea)

[`DgaTextarea`](../src/Components/DgaTextarea.php) · [`x-dga::textarea`](../resources/views/components/textarea.blade.php) · الصنف الأساسي `Filament\Forms\Components\Textarea`

**PHP** · `make()`, `dga()`, `label()`, `placeholder()`, `rows()`, `maxLength()`, `required()`, `readOnly()`, `variant()`

**قيم Blade الافتراضية**

```text
id = null, name = null, label = null, helperText = null, helperIcon = null, placeholder = null,
error = false, errorMessage = null, variant = 'default', resize = 'vertical', value = null,
required = false, disabled = false, readOnly = false, rows = 3
```

### مثال بالعربية

استقبل إجابة مطوّلة وحدّد عددًا مناسبًا من الأسطر ووضّح حد الطول قبل الكتابة.

**Livewire** · استخدم اسم الحقل مسارًا لحالته في نموذج Filament وتحقق من قيمته على الخادم.

**Blade** · `wire:model`

```php
use FilamentDga\Components\DgaTextarea;

DgaTextarea::make('example')
    ->dga(['label' => 'وصف الطلب', 'required' => true]);
```

```blade
<x-dga::textarea :label="'وصف الطلب'" :required="true" />
```

**فحص الوصول** · تحقق من أن وصف الطلب حقل إلزامي متعدد الأسطر يقبل فواصل الأسطر.

<a id="timeline"></a>

## 68. مخطط زمني

[الفهرس](#index) · [العربية](components.ar.md#timeline) · [English](components.en.md#timeline) · [الأنواع والخيارات](component-inventory.md#timeline)

[`DgaTimeline`](../src/Components/DgaTimeline.php) · [`x-dga::timeline`](../resources/views/components/timeline.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `orientation()`, `size()`, `items()`

**قيم Blade الافتراضية**

```text
items = [], orientation = 'vertical', size = 'md'
```

### مثال بالعربية

رتّب الأحداث زمنيًا. مرّر النص الظاهر إلى `time` والقيمة القابلة للمعالجة إلى `dateTime`.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · `items`، واختياريًا `statusLabel`

```php
use FilamentDga\Components\DgaTimeline;

DgaTimeline::make('example')
    ->dga(['items' => [['label' => 'طلب جديد', 'time' => '09:15', 'status' => 'success'], ['label' => 'مراجعة الطلب', 'time' => '10:00', 'status' => 'info']]]);
```

```blade
<x-dga::timeline :items="[['label' => 'طلب جديد', 'time' => '09:15', 'status' => 'success'], ['label' => 'مراجعة الطلب', 'time' => '10:00', 'status' => 'info']]" />
```

**فحص الوصول** · اقرأ كل وقت مع الحدث وحالته بما في ذلك النجاح في 09:15.

<a id="toggle"></a>

## 69. زر تبديل

[الفهرس](#index) · [العربية](components.ar.md#toggle) · [English](components.en.md#toggle) · [الأنواع والخيارات](component-inventory.md#toggle)

[`DgaToggle`](../src/Components/DgaToggle.php) · [`x-dga::toggle`](../resources/views/components/toggle.blade.php) · الصنف الأساسي `Filament\Forms\Components\Toggle`

**PHP** · `make()`, `dga()`, `label()`, `default()`, `onColor()`, `offColor()`, `size()`, `variant()`

**قيم Blade الافتراضية**

```text
variant = 'default', size = 'md', pressed = null, defaultPressed = false, disabled = false,
label = null
```

### مثال بالعربية

استخدم زرًا يحتفظ بحالة الضغط. حدّد الحالة الأولية في Blade عبر `pressed` أو `defaultPressed`.

**Livewire** · استخدم اسم الحقل مسارًا لحالته في نموذج Filament وتحقق من قيمته على الخادم.

**Blade** · `dga-change`

```php
use FilamentDga\Components\DgaToggle;

DgaToggle::make('example')
    ->dga(['label' => 'استلام الإشعارات']);
```

```blade
<x-dga::toggle :label="'استلام الإشعارات'" />
```

**فحص الوصول** · اضغط استلام الإشعارات وتحقق من حالة الضغط الجديدة مع ثبات الاسم.

<a id="tooltip"></a>

## 70. تلميح

[الفهرس](#index) · [العربية](components.ar.md#tooltip) · [English](components.en.md#tooltip) · [الأنواع والخيارات](component-inventory.md#tooltip)

[`DgaTooltip`](../src/Components/DgaTooltip.php) · [`x-dga::tooltip`](../resources/views/components/tooltip.blade.php) · الصنف الأساسي `Filament\Schemas\Components\Component`

**PHP** · `make()`, `dga()`, `trigger()`, `text()`, `side()`, `open()`, `delayDuration()`, `title()`, `align()`, `arrow()`, `label()`, `disableHoverableContent()`

**قيم Blade الافتراضية**

```text
id = null, trigger = null, label = null, title = null, text = null, side = 'top', align =
'center', sideOffset = 6, arrow = true, open = null, defaultOpen = false,
disableHoverableContent = false, delayDuration = 700, disabled = false, inverted = false, icon =
false
```

### مثال بالعربية

أضف شرحًا مختصرًا لعنصر يقبل التركيز. استخدم لوحة منبثقة إذا كان المحتوى يتطلب تفاعلًا.

**Livewire** · اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.

**Blade** · زر الفتح والمحتوى الداخلي

```php
use FilamentDga\Components\DgaTooltip;

DgaTooltip::make('example')
    ->dga(['trigger' => 'مراجعة الطلب', 'title' => 'طلبات التراخيص', 'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة']);
```

```blade
<x-dga::tooltip :trigger="'مراجعة الطلب'" :title="'طلبات التراخيص'">تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة</x-dga::tooltip>
```

**فحص الوصول** · ركّز على مراجعة الطلب وتحقق من وصف التلميح وأغلقه بمفتاح الهروب. أبقِ المعلومات الأساسية ظاهرة.
