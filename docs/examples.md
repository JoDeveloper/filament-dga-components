# Component examples · أمثلة المكونات

**Unofficial community project.** This package is not issued, maintained, endorsed or certified by Saudi Arabia’s Digital Government Authority (DGA).

**مشروع مستقل غير رسمي.** لا تتبع الحزمة هيئة الحكومة الرقمية السعودية، ولم تصدرها الهيئة أو تعتمدها ولا تتولى صيانتها.

[Complete guide for all 70 components · دليل المكونات السبعين](components.md) · [Safari and VoiceOver checks · فحص قارئ الشاشة](safari.md)

Use the PHP expression in a Filament schema or the appropriate action list. Move the import to the top of the file. Give each field and action a unique name. Send a toast from a handler. The submit button expects a Livewire save method. The field example uses trusted static HTML. Standalone views require the [layout assets](architecture.md#standalone-layout). These snippets come from the same fixtures as the interactive gallery. The introductory descriptions are from the upstream catalog. Check the migration matrix for differences in PHP.

ضع عبارة PHP ضمن المخطط أو قائمة الإجراءات، وانقل سطر الاستيراد إلى بداية الملف. استخدم أسماء فريدة للحقول والإجراءات. أرسِل الإشعارات داخل معالج الحدث. يفترض مثال الزر وجود دالة حفظ في مكون Livewire. أضف ملفات التنسيق والبرمجة مرة واحدة عند استخدام Blade خارج اللوحة. تصف الفقرات التعريفية المكوّن الأصلي. راجع مصفوفة الترحيل لمعرفة الفروق.

<a id="accordion"></a>

## Accordion · أكورديون

Accessible React accordion built on Radix with single or multiple open sections, collapsible mode, sizes, icon alignment, and a flush style. RTL ready.

أكورديون متاح الوصول في React مبني على Radix، يفتح قسماً واحداً أو عدة أقسام، ويوفر الوضع القابل للطي، الأحجام، محاذاة الأيقونة، والنمط المسطح. جاهز للاتجاه العربي.

### العربية

```php
use FilamentDga\Components\DgaAccordion;

DgaAccordion::make('example')
    ->dga(['items' => [['label' => 'طلب جديد', 'content' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة', 'value' => 'new'], ['label' => 'مراجعة الطلب', 'content' => 'قيد المراجعة', 'value' => 'review']]]);
```

```blade
<x-dga::accordion :items="[['label' => 'طلب جديد', 'content' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة', 'value' => 'new'], ['label' => 'مراجعة الطلب', 'content' => 'قيد المراجعة', 'value' => 'review']]" />
```

### English

```php
use FilamentDga\Components\DgaAccordion;

DgaAccordion::make('example')
    ->dga(['items' => [['label' => 'New request', 'content' => 'Renew a business license for small and medium enterprises', 'value' => 'new'], ['label' => 'Review request', 'content' => 'Under review', 'value' => 'review']]]);
```

```blade
<x-dga::accordion :items="[['label' => 'New request', 'content' => 'Renew a business license for small and medium enterprises', 'value' => 'new'], ['label' => 'Review request', 'content' => 'Under review', 'value' => 'review']]" />
```


<a id="aspect-ratio"></a>

## AspectRatio · نسبة الأبعاد

React aspect ratio container that locks children to a ratio such as 16/9, so images, maps, and embeds do not shift layout while loading.

حاوية نسبة أبعاد في React تثبت المحتوى على نسبة مثل 16/9، مما يمنع الصور، الخرائط، والتضمينات من إزاحة التخطيط أثناء التحميل.

### العربية

```php
use FilamentDga\Components\DgaAspectRatio;

DgaAspectRatio::make('example')
    ->dga(['ratio' => 1.7777777777777777, 'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة']);
```

```blade
<x-dga::aspect-ratio :ratio="1.7777777777777777">تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة</x-dga::aspect-ratio>
```

### English

```php
use FilamentDga\Components\DgaAspectRatio;

DgaAspectRatio::make('example')
    ->dga(['ratio' => 1.7777777777777777, 'slot' => 'Renew a business license for small and medium enterprises']);
```

```blade
<x-dga::aspect-ratio :ratio="1.7777777777777777">Renew a business license for small and medium enterprises</x-dga::aspect-ratio>
```


<a id="avatar"></a>

## Avatar · صورة رمزية

React avatar with image, initials fallback, sizes, shapes, status dot, and stacked groups with +N overflow. Accessible names built in.

صورة رمزية في React تدعم الصورة، بديل الأحرف الأولى، الأحجام، الأشكال، نقطة الحالة، والمجموعات المتراصة مع عداد فائض +N. الاسم المتاح الوصول مدمج.

### العربية

```php
use FilamentDga\Components\DgaAvatar;

DgaAvatar::make('example')
    ->dga(['fallback' => 'س م', 'status' => 'online', 'statusLabel' => 'متصل']);
```

```blade
<x-dga::avatar :fallback="'س م'" :status="'online'" :status-label="'متصل'" />
```

### English

```php
use FilamentDga\Components\DgaAvatar;

DgaAvatar::make('example')
    ->dga(['fallback' => 'SM', 'status' => 'online', 'statusLabel' => 'Online']);
```

```blade
<x-dga::avatar :fallback="'SM'" :status="'online'" :status-label="'Online'" />
```


<a id="breadcrumb"></a>

## Breadcrumb · مسار تنقل

Accessible React breadcrumb trail with links, a current page, custom separators, and collapsing of the middle items. Uses a nav landmark and aria-current.

مسار تنقل متاح الوصول في React يدعم الروابط، الصفحة الحالية، الفواصل المخصصة، وطي العناصر الوسطى. يستخدم معلم nav وaria-current.

### العربية

```php
use FilamentDga\Components\DgaBreadcrumb;

DgaBreadcrumb::make('example')
    ->dga(['items' => [['label' => 'طلبات التراخيص', 'href' => '#records', 'active' => true], ['label' => 'طلب جديد', 'href' => '#create']]]);
```

```blade
<x-dga::breadcrumb :items="[['label' => 'طلبات التراخيص', 'href' => '#records', 'active' => true], ['label' => 'طلب جديد', 'href' => '#create']]" />
```

### English

```php
use FilamentDga\Components\DgaBreadcrumb;

DgaBreadcrumb::make('example')
    ->dga(['items' => [['label' => 'License applications', 'href' => '#records', 'active' => true], ['label' => 'New request', 'href' => '#create']]]);
```

```blade
<x-dga::breadcrumb :items="[['label' => 'License applications', 'href' => '#records', 'active' => true], ['label' => 'New request', 'href' => '#create']]" />
```


<a id="button"></a>

## Button · زر

Accessible React button for Saudi government platforms: nine variants, sizes, icons, a loading state, and asChild for router links. RTL and dark ready.

زر React متاح الوصول للمنصات الحكومية السعودية: تسعة أنماط، أحجام، أيقونات، حالة تحميل، وخاصية asChild لروابط التوجيه. جاهز للعربية والوضع الداكن.

### العربية

```php
use FilamentDga\Components\DgaButton;

DgaButton::make('example')
    ->dga(['label' => 'إرسال الطلب', 'variant' => 'primary'])
    ->action(fn () => $this->save());
```

```blade
<x-dga::button :label="'إرسال الطلب'" :variant="'primary'" wire:click="save" />
```

### English

```php
use FilamentDga\Components\DgaButton;

DgaButton::make('example')
    ->dga(['label' => 'Submit request', 'variant' => 'primary'])
    ->action(fn () => $this->save());
```

```blade
<x-dga::button :label="'Submit request'" :variant="'primary'" wire:click="save" />
```


<a id="card"></a>

## Card · بطاقة

Composable React card surface with image, icon, header, content, footer, and expandable sections. Selectable and interactive variants for dashboards and portals.

سطح بطاقة مركب في React يضم الصورة، الأيقونة، الرأس، المحتوى، التذييل، والأقسام القابلة للتوسيع. يوفر نمطاً قابلاً للاختيار وآخر تفاعلياً للوحات التحكم والبوابات.

### العربية

```php
use FilamentDga\Components\DgaCard;

DgaCard::make('example')
    ->dga(['heading' => 'طلبات التراخيص', 'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة']);
```

```blade
<x-dga::card :heading="'طلبات التراخيص'">تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة</x-dga::card>
```

### English

```php
use FilamentDga\Components\DgaCard;

DgaCard::make('example')
    ->dga(['heading' => 'License applications', 'slot' => 'Renew a business license for small and medium enterprises']);
```

```blade
<x-dga::card :heading="'License applications'">Renew a business license for small and medium enterprises</x-dga::card>
```


<a id="carousel"></a>

## Carousel · معرض متحرك

Accessible React carousel with arrows, dots, keyboard, swipe, and loop, using the carousel role pattern with live announcements. RTL-aware navigation.

عرض شرائح متاح الوصول في React يدعم الأسهم، النقاط، لوحة المفاتيح، السحب، والتكرار، ويتبع نموذج الدور carousel مع إعلانات حية. تنقل يراعي الاتجاه من اليمين إلى اليسار.

### العربية

```php
use FilamentDga\Components\DgaCarousel;

DgaCarousel::make('example')
    ->dga(['items' => ['طلبات التراخيص', 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة', 'مراجعة الطلب'], 'controls' => 'both']);
```

```blade
<x-dga::carousel :items="['طلبات التراخيص', 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة', 'مراجعة الطلب']" :controls="'both'" />
```

### English

```php
use FilamentDga\Components\DgaCarousel;

DgaCarousel::make('example')
    ->dga(['items' => ['License applications', 'Renew a business license for small and medium enterprises', 'Review request'], 'controls' => 'both']);
```

```blade
<x-dga::carousel :items="['License applications', 'Renew a business license for small and medium enterprises', 'Review request']" :controls="'both'" />
```


<a id="charts"></a>

## Charts · مخططات

Dependency-free React SVG charts using the DGA categorical palette: BarChart, LineChart, and PieChart, each with an accessible table fallback and RTL support.

مخططات بيانية SVG في React بلا اعتماديات، تستخدم لوحة ألوان الهيئة الفئوية: BarChart، LineChart، وPieChart. لكل مخطط جدول بديل متاح الوصول ودعم للاتجاه العربي.

### العربية

```php
use FilamentDga\Components\DgaCharts;

DgaCharts::make('example')
    ->dga(['title' => 'طلبات التراخيص', 'data' => [['label' => 'طلب جديد', 'value' => 12], ['label' => 'قيد المراجعة', 'value' => 8], ['label' => 'معتمد', 'value' => 18]]]);
```

```blade
<x-dga::charts :title="'طلبات التراخيص'" :data="[['label' => 'طلب جديد', 'value' => 12], ['label' => 'قيد المراجعة', 'value' => 8], ['label' => 'معتمد', 'value' => 18]]" />
```

### English

```php
use FilamentDga\Components\DgaCharts;

DgaCharts::make('example')
    ->dga(['title' => 'License applications', 'data' => [['label' => 'New request', 'value' => 12], ['label' => 'Under review', 'value' => 8], ['label' => 'Approved', 'value' => 18]]]);
```

```blade
<x-dga::charts :title="'License applications'" :data="[['label' => 'New request', 'value' => 12], ['label' => 'Under review', 'value' => 8], ['label' => 'Approved', 'value' => 18]]" />
```


<a id="checkbox"></a>

## Checkbox · مربع اختيار

Accessible React checkbox with label, helper text, error state, indeterminate mode, and three sizes. Built on Radix, wired for forms, and RTL ready.

مربع اختيار متاح الوصول في React يدعم التسمية، النص المساعد، حالة الخطأ، الحالة غير المحددة، وثلاثة أحجام. مبني على Radix، مربوط بالنماذج، وجاهز للاتجاه العربي.

### العربية

```php
use FilamentDga\Components\DgaCheckbox;

DgaCheckbox::make('example')
    ->dga(['label' => 'استلام الإشعارات']);
```

```blade
<x-dga::checkbox :label="'استلام الإشعارات'" />
```

### English

```php
use FilamentDga\Components\DgaCheckbox;

DgaCheckbox::make('example')
    ->dga(['label' => 'Receive notifications']);
```

```blade
<x-dga::checkbox :label="'Receive notifications'" />
```


<a id="chip"></a>

## Chip · شريحة

Selectable React chip for filter bars, multi-select lists, and removable tokens, with variants, icons, and a rounded style. Exposes aria-pressed.

شريحة قابلة للاختيار في React لأشرطة التصفية، قوائم الاختيار المتعدد، والرموز القابلة للإزالة. تدعم الأنماط، الأيقونات، والشكل الدائري، وتعرض aria-pressed.

### العربية

```php
use FilamentDga\Components\DgaChip;

DgaChip::make('example')
    ->dga(['label' => 'قيد المراجعة']);
```

```blade
<x-dga::chip :label="'قيد المراجعة'" />
```

### English

```php
use FilamentDga\Components\DgaChip;

DgaChip::make('example')
    ->dga(['label' => 'Under review']);
```

```blade
<x-dga::chip :label="'Under review'" />
```


<a id="code-snippet"></a>

## CodeSnippet · مقتطف كود

React code block with language tabs, line numbers, a copy button, Show More collapsing, and an inline variant. Code stays left to right in Arabic pages.

كتلة كود في React تدعم تبويبات اللغات، أرقام الأسطر، زر النسخ، طي "عرض المزيد"، والنمط المضمن. يبقى الكود من اليسار إلى اليمين في الصفحات العربية.

### العربية

```php
use FilamentDga\Components\DgaCodeSnippet;

DgaCodeSnippet::make('example')
    ->dga(['code' => 'DgaButton::make(\'submit\')->label(\'إرسال الطلب\');']);
```

```blade
<x-dga::code-snippet :code="'DgaButton::make(\'submit\')->label(\'إرسال الطلب\');'" />
```

### English

```php
use FilamentDga\Components\DgaCodeSnippet;

DgaCodeSnippet::make('example')
    ->dga(['code' => 'DgaButton::make(\'submit\')->label(\'Submit request\');']);
```

```blade
<x-dga::code-snippet :code="'DgaButton::make(\'submit\')->label(\'Submit request\');'" />
```


<a id="collapsible"></a>

## Collapsible · عنصر قابل للطي

React collapsible disclosure built on Radix for a single show-hide region, with your own trigger button, an open-by-default option, and a chevron pattern.

منطقة إظهار وإخفاء واحدة في React مبنية على Radix، تدعم زر مشغل تختاره بنفسك، خيار الفتح افتراضياً، وشكلاً بسهم.

### العربية

```php
use FilamentDga\Components\DgaCollapsible;

DgaCollapsible::make('example')
    ->dga(['trigger' => 'مراجعة الطلب', 'title' => 'طلبات التراخيص', 'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة']);
```

```blade
<x-dga::collapsible :trigger="'مراجعة الطلب'" :title="'طلبات التراخيص'">تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة</x-dga::collapsible>
```

### English

```php
use FilamentDga\Components\DgaCollapsible;

DgaCollapsible::make('example')
    ->dga(['trigger' => 'Review request', 'title' => 'License applications', 'slot' => 'Renew a business license for small and medium enterprises']);
```

```blade
<x-dga::collapsible :trigger="'Review request'" :title="'License applications'">Renew a business license for small and medium enterprises</x-dga::collapsible>
```


<a id="command"></a>

## Command · لوحة أوامر

React command palette built on cmdk with fuzzy search, groups, shortcuts, and a CommandDialog that wires Cmd+K and Ctrl+K. Works inline or as an overlay.

لوحة أوامر في React مبنية على cmdk، تدعم البحث التقريبي، المجموعات، الاختصارات، وCommandDialog الذي يربط Cmd+K وCtrl+K. تعمل مضمنة أو منبثقة.

### العربية

```php
use FilamentDga\Components\DgaCommand;

DgaCommand::make('example')
    ->dga(['items' => [['label' => 'مراجعة الطلب', 'value' => 'review'], ['label' => 'عرض المرفقات', 'value' => 'files'], ['label' => 'المزيد', 'items' => [['label' => 'إرسال الطلب', 'value' => 'send']]]], 'trigger' => 'مراجعة الطلب']);
```

```blade
<x-dga::command :items="[['label' => 'مراجعة الطلب', 'value' => 'review'], ['label' => 'عرض المرفقات', 'value' => 'files'], ['label' => 'المزيد', 'items' => [['label' => 'إرسال الطلب', 'value' => 'send']]]]" :trigger="'مراجعة الطلب'" />
```

### English

```php
use FilamentDga\Components\DgaCommand;

DgaCommand::make('example')
    ->dga(['items' => [['label' => 'Review request', 'value' => 'review'], ['label' => 'Attachments', 'value' => 'files'], ['label' => 'More', 'items' => [['label' => 'Submit request', 'value' => 'send']]]], 'trigger' => 'Review request']);
```

```blade
<x-dga::command :items="[['label' => 'Review request', 'value' => 'review'], ['label' => 'Attachments', 'value' => 'files'], ['label' => 'More', 'items' => [['label' => 'Submit request', 'value' => 'send']]]]" :trigger="'Review request'" />
```


<a id="content-switcher"></a>

## ContentSwitcher · مبدل المحتوى

React segmented control that switches between mutually exclusive views, with sizes and an on-color variant for dark surfaces. Keyboard and RTL ready.

أداة تحكم مقسمة في React للتبديل بين عروض لا يظهر منها إلا واحد، وتدعم الأحجام ونمطاً للأسطح الداكنة. تعمل بلوحة المفاتيح وفي الاتجاه من اليمين إلى اليسار.

### العربية

```php
use FilamentDga\Components\DgaContentSwitcher;

DgaContentSwitcher::make('example')
    ->dga(['label' => 'المدينة', 'options' => ['riyadh' => 'الرياض', 'jeddah' => 'جدة'], 'items' => [['value' => 'riyadh', 'label' => 'الرياض'], ['value' => 'jeddah', 'label' => 'جدة']], 'defaultValue' => 'riyadh']);
```

```blade
<x-dga::content-switcher :label="'المدينة'" :options="['riyadh' => 'الرياض', 'jeddah' => 'جدة']" :items="[['value' => 'riyadh', 'label' => 'الرياض'], ['value' => 'jeddah', 'label' => 'جدة']]" :default-value="'riyadh'" />
```

### English

```php
use FilamentDga\Components\DgaContentSwitcher;

DgaContentSwitcher::make('example')
    ->dga(['label' => 'City', 'options' => ['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah'], 'items' => [['value' => 'riyadh', 'label' => 'Riyadh'], ['value' => 'jeddah', 'label' => 'Jeddah']], 'defaultValue' => 'riyadh']);
```

```blade
<x-dga::content-switcher :label="'City'" :options="['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah']" :items="[['value' => 'riyadh', 'label' => 'Riyadh'], ['value' => 'jeddah', 'label' => 'Jeddah']]" :default-value="'riyadh'" />
```


<a id="date-picker"></a>

## DatePicker · منتقي التاريخ

Accessible React date picker with an in-calendar Hijri (Umm al-Qura) and Gregorian toggle, min and max bounds, and Arabic support. Value is always a Date.

منتقي تاريخ متاح الوصول في React يدعم التبديل داخل التقويم بين الهجري (أم القرى) والميلادي، الحدين الأدنى والأقصى، والعربية. القيمة دائماً Date.

### العربية

```php
use FilamentDga\Components\DgaDatePicker;

DgaDatePicker::make('example')
    ->dga(['label' => 'تاريخ التقديم', 'value' => '2026-12-20']);
```

```blade
<x-dga::date-picker :label="'تاريخ التقديم'" :value="'2026-12-20'" />
```

### English

```php
use FilamentDga\Components\DgaDatePicker;

DgaDatePicker::make('example')
    ->dga(['label' => 'Application date', 'value' => '2026-12-20']);
```

```blade
<x-dga::date-picker :label="'Application date'" :value="'2026-12-20'" />
```


<a id="date-range-picker"></a>

## DateRangePicker · منتقي نطاق التاريخ

Accessible React date range picker for start and end dates on one calendar, with presets, Hijri and Gregorian views, and bounds. Shares the DatePicker core.

منتقي نطاق تاريخ متاح الوصول في React لتاريخي البداية والنهاية على تقويم واحد. يدعم الإعدادات الجاهزة، العرضين الهجري والميلادي، والحدود، ويشارك DatePicker نواته.

### العربية

```php
use FilamentDga\Components\DgaDateRangePicker;

DgaDateRangePicker::make('example')
    ->dga(['label' => 'فترة التقديم', 'value' => ['from' => '2026-12-01', 'to' => '2026-12-20']]);
```

```blade
<x-dga::date-range-picker :label="'فترة التقديم'" :value="['from' => '2026-12-01', 'to' => '2026-12-20']" />
```

### English

```php
use FilamentDga\Components\DgaDateRangePicker;

DgaDateRangePicker::make('example')
    ->dga(['label' => 'Application period', 'value' => ['from' => '2026-12-01', 'to' => '2026-12-20']]);
```

```blade
<x-dga::date-range-picker :label="'Application period'" :value="['from' => '2026-12-01', 'to' => '2026-12-20']" />
```


<a id="description-list"></a>

## DescriptionList · قائمة وصف

React key-value list rendering real dl, dt, and dd markup for review and summary screens, horizontal or vertical, with rich values and Arabic support.

قائمة مفتاح وقيمة في React تعرض عناصر dl، dt، وdd الحقيقية لشاشات المراجعة والملخص. تأتي أفقية أو عمودية، وتدعم القيم الغنية والعربية.

### العربية

```php
use FilamentDga\Components\DgaDescriptionList;

DgaDescriptionList::make('example')
    ->dga(['items' => ['طلبات التراخيص' => 'DGA-2048', 'المدينة' => 'الرياض']]);
```

```blade
<x-dga::description-list :items="['طلبات التراخيص' => 'DGA-2048', 'المدينة' => 'الرياض']" />
```

### English

```php
use FilamentDga\Components\DgaDescriptionList;

DgaDescriptionList::make('example')
    ->dga(['items' => ['License applications' => 'DGA-2048', 'City' => 'Riyadh']]);
```

```blade
<x-dga::description-list :items="['License applications' => 'DGA-2048', 'City' => 'Riyadh']" />
```


<a id="dga-provider"></a>

## DgaProvider · المزود

DgaProvider is the root of every @dev-dga app: it sets direction, dark mode, and the brand theme, and hosts the portal so overlays inherit them. Wrap once.

يمثل DgaProvider جذر كل تطبيق @dev-dga: يضبط الاتجاه، الوضع الداكن، وسمة العلامة، ويستضيف البوابة لترث الطبقات المنبثقة هذه الإعدادات. غلف به تطبيقك مرة واحدة.

### العربية

```php
use FilamentDga\Components\DgaProvider;

DgaProvider::make('example')
    ->dga(['dir' => 'rtl', 'locale' => 'ar', 'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة']);
```

```blade
<x-dga::dga-provider :dir="'rtl'" :locale="'ar'">تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة</x-dga::dga-provider>
```

### English

```php
use FilamentDga\Components\DgaProvider;

DgaProvider::make('example')
    ->dga(['dir' => 'ltr', 'locale' => 'en', 'slot' => 'Renew a business license for small and medium enterprises']);
```

```blade
<x-dga::dga-provider :dir="'ltr'" :locale="'en'">Renew a business license for small and medium enterprises</x-dga::dga-provider>
```


<a id="digital-stamp"></a>

## DigitalStamp · ختم رقمي

React DigitalStamp for Saudi government websites: the flag and statement bar, .gov.sa explainer panel, and DGA registration number, in Arabic and English.

مكون DigitalStamp للمواقع الحكومية السعودية في React: شريط العلم والعبارة، ولوحة شرح نطاق .gov.sa، ورقم تسجيل الهيئة، بالعربية والإنجليزية.

### العربية

```php
use FilamentDga\Components\DgaDigitalStamp;

DgaDigitalStamp::make('example')
    ->dga(['statement' => 'بيئة تجريبية للخدمات الرقمية']);
```

```blade
<x-dga::digital-stamp :statement="'بيئة تجريبية للخدمات الرقمية'" />
```

### English

```php
use FilamentDga\Components\DgaDigitalStamp;

DgaDigitalStamp::make('example')
    ->dga(['statement' => 'Digital services demonstration']);
```

```blade
<x-dga::digital-stamp :statement="'Digital services demonstration'" />
```


<a id="divider"></a>

## Divider · فاصل

React divider for horizontal or vertical separation, with optional inline label, tones, and a decorative mode. Uses the separator role.

فاصل في React للفصل الأفقي أو العمودي، مع تسمية مضمنة اختيارية، درجات، ووضع زخرفي. يستخدم الدور separator.

### العربية

```php
use FilamentDga\Components\DgaDivider;

DgaDivider::make('example')
    ->dga(['slot' => 'طلبات التراخيص']);
```

```blade
<x-dga::divider>طلبات التراخيص</x-dga::divider>
```

### English

```php
use FilamentDga\Components\DgaDivider;

DgaDivider::make('example')
    ->dga(['slot' => 'License applications']);
```

```blade
<x-dga::divider>License applications</x-dga::divider>
```


<a id="drawer"></a>

## Drawer · لوح جانبي

React drawer that slides in from the inline start, inline end, or bottom for settings, detail panels, and filter forms. Same focus handling as Modal, RTL-aware sides.

لوح في React ينزلق من بداية السطر أو نهايته أو من الأسفل، للإعدادات، لوحات التفاصيل، ونماذج التصفية. يدير التركيز كما يديره Modal، وتراعي جوانبه الاتجاه من اليمين إلى اليسار.

### العربية

```php
use FilamentDga\Components\DgaDrawer;

DgaDrawer::make('example')
    ->dga(['trigger' => 'مراجعة الطلب', 'title' => 'طلبات التراخيص', 'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة']);
```

```blade
<x-dga::drawer :trigger="'مراجعة الطلب'" :title="'طلبات التراخيص'">تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة</x-dga::drawer>
```

### English

```php
use FilamentDga\Components\DgaDrawer;

DgaDrawer::make('example')
    ->dga(['trigger' => 'Review request', 'title' => 'License applications', 'slot' => 'Renew a business license for small and medium enterprises']);
```

```blade
<x-dga::drawer :trigger="'Review request'" :title="'License applications'">Renew a business license for small and medium enterprises</x-dga::drawer>
```


<a id="dropdown"></a>

## Dropdown · قائمة منسدلة

React dropdown field with single and multiple selection, in-panel search, grouped options, and full field wiring. Built on cmdk for fast filtering in Arabic and English.

حقل قائمة منسدلة في React باختيار مفرد ومتعدد، بحث داخل اللوحة، خيارات مجمعة، وربط كامل للحقل. مبني على cmdk للتصفية السريعة بالعربية والإنجليزية.

### العربية

```php
use FilamentDga\Components\DgaDropdown;

DgaDropdown::make('example')
    ->dga(['label' => 'المدينة', 'options' => ['riyadh' => 'الرياض', 'jeddah' => 'جدة'], 'required' => true]);
```

```blade
<x-dga::dropdown :label="'المدينة'" :options="['riyadh' => 'الرياض', 'jeddah' => 'جدة']" :required="true" />
```

### English

```php
use FilamentDga\Components\DgaDropdown;

DgaDropdown::make('example')
    ->dga(['label' => 'City', 'options' => ['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah'], 'required' => true]);
```

```blade
<x-dga::dropdown :label="'City'" :options="['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah']" :required="true" />
```


<a id="dropdown-menu"></a>

## DropdownMenu · قائمة إجراءات

React dropdown action menu built on Radix with items, checkbox and radio items, labels, separators, sub-menus, and trailing slots. Full keyboard and RTL support.

قائمة إجراءات منسدلة في React مبنية على Radix، مع عناصر، مربعات اختيار، أزرار اختيار، تسميات، فواصل، قوائم فرعية، وفتحات نهائية. تدعم لوحة المفاتيح والاتجاه من اليمين إلى اليسار بالكامل.

### العربية

```php
use FilamentDga\Components\DgaDropdownMenu;

DgaDropdownMenu::make('example')
    ->dga(['items' => [['label' => 'مراجعة الطلب', 'value' => 'review'], ['label' => 'عرض المرفقات', 'value' => 'files'], ['label' => 'المزيد', 'items' => [['label' => 'إرسال الطلب', 'value' => 'send']]]], 'trigger' => 'مراجعة الطلب']);
```

```blade
<x-dga::dropdown-menu :items="[['label' => 'مراجعة الطلب', 'value' => 'review'], ['label' => 'عرض المرفقات', 'value' => 'files'], ['label' => 'المزيد', 'items' => [['label' => 'إرسال الطلب', 'value' => 'send']]]]" :trigger="'مراجعة الطلب'" />
```

### English

```php
use FilamentDga\Components\DgaDropdownMenu;

DgaDropdownMenu::make('example')
    ->dga(['items' => [['label' => 'Review request', 'value' => 'review'], ['label' => 'Attachments', 'value' => 'files'], ['label' => 'More', 'items' => [['label' => 'Submit request', 'value' => 'send']]]], 'trigger' => 'Review request']);
```

```blade
<x-dga::dropdown-menu :items="[['label' => 'Review request', 'value' => 'review'], ['label' => 'Attachments', 'value' => 'files'], ['label' => 'More', 'items' => [['label' => 'Submit request', 'value' => 'send']]]]" :trigger="'Review request'" />
```


<a id="empty-state"></a>

## EmptyState · حالة فارغة

React empty state for no data, no results, and error screens, with media, title, description, and actions, or composable parts. RTL ready.

مكون حالة فارغة في React لشاشات بلا بيانات أو بلا نتائج ولشاشات الخطأ، مع وسائط، عنوان، وصف، وإجراءات، أو أجزاء قابلة للتركيب. جاهز للاتجاه العربي.

### العربية

```php
use FilamentDga\Components\DgaEmptyState;

DgaEmptyState::make('example')
    ->dga(['title' => 'لا توجد طلبات', 'description' => 'طلب جديد']);
```

```blade
<x-dga::empty-state :title="'لا توجد طلبات'" :description="'طلب جديد'" />
```

### English

```php
use FilamentDga\Components\DgaEmptyState;

DgaEmptyState::make('example')
    ->dga(['title' => 'No requests', 'description' => 'New request']);
```

```blade
<x-dga::empty-state :title="'No requests'" :description="'New request'" />
```


<a id="field"></a>

## Field · مجموعة الحقل

Associates labels, help and errors with a control.

يربط التسمية والتعليمات ورسالة الخطأ بالحقل.

### العربية

```php
use FilamentDga\Components\DgaField;

DgaField::make('example')
    ->dga(['label' => 'اسم المستفيد', 'helperText' => 'كما يظهر في الهوية الوطنية', 'required' => true])
    ->content(new \Illuminate\Support\HtmlString('<input type="text" name="applicant">'));
```

```blade
<x-dga::field :label="'اسم المستفيد'" :helper-text="'كما يظهر في الهوية الوطنية'" :required="true"><input type="text" name="applicant"></x-dga::field>
```

### English

```php
use FilamentDga\Components\DgaField;

DgaField::make('example')
    ->dga(['label' => 'Applicant name', 'helperText' => 'As shown on your national ID', 'required' => true])
    ->content(new \Illuminate\Support\HtmlString('<input type="text" name="applicant">'));
```

```blade
<x-dga::field :label="'Applicant name'" :helper-text="'As shown on your national ID'" :required="true"><input type="text" name="applicant"></x-dga::field>
```


<a id="file-upload"></a>

## FileUpload · رفع الملفات

React file upload with drag and drop, accept and size validation, per-file status and progress, and a compact button variant. Controlled or uncontrolled, RTL ready.

مكون رفع ملفات في React بالسحب والإفلات، مع التحقق من النوع والحجم، حالة وتقدم لكل ملف، ونمط زر مضغوط. يعمل خاضعاً للتحكم أو دونه، وجاهز للاتجاه العربي.

### العربية

```php
use FilamentDga\Components\DgaFileUpload;

DgaFileUpload::make('example')
    ->dga(['label' => 'المرفقات', 'multiple' => true]);
```

```blade
<x-dga::file-upload :label="'المرفقات'" :multiple="true" />
```

### English

```php
use FilamentDga\Components\DgaFileUpload;

DgaFileUpload::make('example')
    ->dga(['label' => 'Attachments', 'multiple' => true]);
```

```blade
<x-dga::file-upload :label="'Attachments'" :multiple="true" />
```


<a id="filtration"></a>

## Filtration · لوح تصفية

React faceted filter panel, overlay or inline, with sections, checkbox filters, a results count, and Apply and Clear buttons. State stays in your code.

لوحة مرشحات متعددة الأوجه في React، منبثقة أو مضمنة، مع أقسام، مرشحات بمربعات اختيار، عداد نتائج، وزري التطبيق والمسح. تبقى الحالة في كودك.

### العربية

```php
use FilamentDga\Components\DgaFiltration;

DgaFiltration::make('example')
    ->dga(['label' => 'المدينة', 'options' => ['riyadh' => 'الرياض', 'jeddah' => 'جدة'], 'searchable' => true]);
```

```blade
<x-dga::filtration :label="'المدينة'" :options="['riyadh' => 'الرياض', 'jeddah' => 'جدة']" :searchable="true" />
```

### English

```php
use FilamentDga\Components\DgaFiltration;

DgaFiltration::make('example')
    ->dga(['label' => 'City', 'options' => ['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah'], 'searchable' => true]);
```

```blade
<x-dga::filtration :label="'City'" :options="['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah']" :searchable="true" />
```


<a id="floating-button"></a>

## FloatingButton · زر عائم

React floating action button for the one primary action on a screen: icon-only or extended pill, on plain or colored surfaces, with asChild for links. RTL-aware.

زر إجراء عائم (FAB) في React للإجراء الرئيسي الوحيد في الشاشة: أيقونة فقط أو حبة ممتدة، على سطح عادي أو ملون، مع asChild للروابط. يراعي الاتجاه من اليمين إلى اليسار.

### العربية

```php
use FilamentDga\Components\DgaFloatingButton;

DgaFloatingButton::make('example')
    ->dga(['label' => 'طلب جديد']);
```

```blade
<x-dga::floating-button :label="'طلب جديد'" />
```

### English

```php
use FilamentDga\Components\DgaFloatingButton;

DgaFloatingButton::make('example')
    ->dga(['label' => 'New request']);
```

```blade
<x-dga::floating-button :label="'New request'" />
```


<a id="footer"></a>

## Footer · التذييل

Grouped links, legal notices and platform identity.

مجموعات الروابط والمعلومات القانونية وهوية المنصة.

### العربية

```php
use FilamentDga\Components\DgaFooter;

DgaFooter::make('example')
    ->dga(['items' => [['label' => 'طلبات التراخيص', 'items' => [['label' => 'طلبات التراخيص', 'href' => '#records', 'active' => true], ['label' => 'طلب جديد', 'href' => '#create']]]], 'caption' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة']);
```

```blade
<x-dga::footer :items="[['label' => 'طلبات التراخيص', 'items' => [['label' => 'طلبات التراخيص', 'href' => '#records', 'active' => true], ['label' => 'طلب جديد', 'href' => '#create']]]]" :caption="'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة'" />
```

### English

```php
use FilamentDga\Components\DgaFooter;

DgaFooter::make('example')
    ->dga(['items' => [['label' => 'License applications', 'items' => [['label' => 'License applications', 'href' => '#records', 'active' => true], ['label' => 'New request', 'href' => '#create']]]], 'caption' => 'Renew a business license for small and medium enterprises']);
```

```blade
<x-dga::footer :items="[['label' => 'License applications', 'items' => [['label' => 'License applications', 'href' => '#records', 'active' => true], ['label' => 'New request', 'href' => '#create']]]]" :caption="'Renew a business license for small and medium enterprises'" />
```


<a id="header"></a>

## Header · الترويسة

Platform identity, navigation and user actions.

هوية المنصة وروابط التنقل وإجراءات المستخدم.

### العربية

```php
use FilamentDga\Components\DgaHeader;

DgaHeader::make('example')
    ->dga(['items' => [['label' => 'طلبات التراخيص', 'href' => '#records', 'active' => true], ['label' => 'طلب جديد', 'href' => '#create']], 'title' => 'طلبات التراخيص']);
```

```blade
<x-dga::header :items="[['label' => 'طلبات التراخيص', 'href' => '#records', 'active' => true], ['label' => 'طلب جديد', 'href' => '#create']]" :title="'طلبات التراخيص'" />
```

### English

```php
use FilamentDga\Components\DgaHeader;

DgaHeader::make('example')
    ->dga(['items' => [['label' => 'License applications', 'href' => '#records', 'active' => true], ['label' => 'New request', 'href' => '#create']], 'title' => 'License applications']);
```

```blade
<x-dga::header :items="[['label' => 'License applications', 'href' => '#records', 'active' => true], ['label' => 'New request', 'href' => '#create']]" :title="'License applications'" />
```


<a id="inline-alert"></a>

## InlineAlert · تنبيه مضمن

React inline alert for in-page messages: info, success, warning, and error types, a title, actions, and a dismiss button. Announced through live regions.

تنبيه مضمن في React للرسائل داخل الصفحة: أنواع المعلومة، النجاح، التحذير، والخطأ، مع عنوان، إجراءات، وزر إغلاق. تعلنه التقنيات المساعدة عبر المناطق الحية.

### العربية

```php
use FilamentDga\Components\DgaInlineAlert;

DgaInlineAlert::make('example')
    ->dga(['title' => 'حُفظ الطلب بنجاح', 'type' => 'success', 'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة']);
```

```blade
<x-dga::inline-alert :title="'حُفظ الطلب بنجاح'" :type="'success'">تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة</x-dga::inline-alert>
```

### English

```php
use FilamentDga\Components\DgaInlineAlert;

DgaInlineAlert::make('example')
    ->dga(['title' => 'Application saved', 'type' => 'success', 'slot' => 'Renew a business license for small and medium enterprises']);
```

```blade
<x-dga::inline-alert :title="'Application saved'" :type="'success'">Renew a business license for small and medium enterprises</x-dga::inline-alert>
```


<a id="input-otp"></a>

## InputOTP · رمز تحقق

React one-time passcode input for sign-in and verification: six-digit SMS codes, grouping, masked PIN, paste, autofill, and onComplete. Digits stay LTR in Arabic.

حقل رمز تحقق لمرة واحدة في React لتسجيل الدخول والتحقق: رموز رسائل نصية من 6 خانات، تجميع الخانات، رقم سري مقنّع، لصق، تعبئة تلقائية، وonComplete.

### العربية

```php
use FilamentDga\Components\DgaInputOTP;

DgaInputOTP::make('example')
    ->dga(['label' => 'رمز التحقق', 'length' => 6]);
```

```blade
<x-dga::input-otp :label="'رمز التحقق'" :length="6" />
```

### English

```php
use FilamentDga\Components\DgaInputOTP;

DgaInputOTP::make('example')
    ->dga(['label' => 'Verification code', 'length' => 6]);
```

```blade
<x-dga::input-otp :label="'Verification code'" :length="6" />
```


<a id="link"></a>

## Link · رابط

Accessible React text link in three tones and two sizes, with inline and external modes for Saudi government sites. Mirrors its trailing icon in RTL.

رابط نصي متاح الوصول في React، بـ 3 درجات وحجمين، مع وضع مضمن ووضع خارجي للمواقع الحكومية السعودية. تنعكس أيقونته النهائية في الاتجاه من اليمين إلى اليسار.

### العربية

```php
use FilamentDga\Components\DgaLink;

DgaLink::make('example')
    ->dga(['href' => '#records', 'label' => 'طلبات التراخيص']);
```

```blade
<x-dga::link :href="'#records'" :label="'طلبات التراخيص'" />
```

### English

```php
use FilamentDga\Components\DgaLink;

DgaLink::make('example')
    ->dga(['href' => '#records', 'label' => 'License applications']);
```

```blade
<x-dga::link :href="'#records'" :label="'License applications'" />
```


<a id="list"></a>

## List · قائمة

React list component for bullet, numbered, and icon lists with consistent rhythm, nesting, tones, and Arabic abjad counters in RTL.

مكون قائمة في React للقوائم النقطية، المرقمة، والأيقونية، مع إيقاع متسق، تداخل، درجات، وترقيم أبجدي عربي في الاتجاه من اليمين إلى اليسار.

### العربية

```php
use FilamentDga\Components\DgaList;

DgaList::make('example')
    ->dga(['items' => ['طلب جديد', 'قيد المراجعة', 'معتمد']]);
```

```blade
<x-dga::list :items="['طلب جديد', 'قيد المراجعة', 'معتمد']" />
```

### English

```php
use FilamentDga\Components\DgaList;

DgaList::make('example')
    ->dga(['items' => ['New request', 'Under review', 'Approved']]);
```

```blade
<x-dga::list :items="['New request', 'Under review', 'Approved']" />
```


<a id="logo-placeholder"></a>

## LogoPlaceholder · موضع الشعار

Labelled logo or supplied brand mark.

شعار تعريفي مع اسم المنصة.

### العربية

```php
use FilamentDga\Components\DgaLogoPlaceholder;

DgaLogoPlaceholder::make('example')
    ->dga(['label' => 'طلبات التراخيص']);
```

```blade
<x-dga::logo-placeholder :label="'طلبات التراخيص'" />
```

### English

```php
use FilamentDga\Components\DgaLogoPlaceholder;

DgaLogoPlaceholder::make('example')
    ->dga(['label' => 'License applications']);
```

```blade
<x-dga::logo-placeholder :label="'License applications'" />
```


<a id="menubar"></a>

## Menubar · شريط قوائم

React desktop-style horizontal menu bar built on Radix, with nested menus, checkbox and radio items, and outline triggers. Arrow keys move across and within menus.

شريط قوائم أفقي بأسلوب سطح المكتب في React مبني على Radix، مع قوائم متداخلة، عناصر مربعات اختيار وأزرار اختيار، ومشغلات محددة. تتنقل مفاتيح الأسهم بين القوائم وداخلها.

### العربية

```php
use FilamentDga\Components\DgaMenubar;

DgaMenubar::make('example')
    ->dga(['items' => [['label' => 'طلبات التراخيص', 'items' => [['label' => 'مراجعة الطلب', 'value' => 'review'], ['label' => 'عرض المرفقات', 'value' => 'files'], ['label' => 'المزيد', 'items' => [['label' => 'إرسال الطلب', 'value' => 'send']]]]], ['label' => 'طلب جديد', 'items' => [['label' => 'إرسال الطلب']]]]]);
```

```blade
<x-dga::menubar :items="[['label' => 'طلبات التراخيص', 'items' => [['label' => 'مراجعة الطلب', 'value' => 'review'], ['label' => 'عرض المرفقات', 'value' => 'files'], ['label' => 'المزيد', 'items' => [['label' => 'إرسال الطلب', 'value' => 'send']]]]], ['label' => 'طلب جديد', 'items' => [['label' => 'إرسال الطلب']]]]" />
```

### English

```php
use FilamentDga\Components\DgaMenubar;

DgaMenubar::make('example')
    ->dga(['items' => [['label' => 'License applications', 'items' => [['label' => 'Review request', 'value' => 'review'], ['label' => 'Attachments', 'value' => 'files'], ['label' => 'More', 'items' => [['label' => 'Submit request', 'value' => 'send']]]]], ['label' => 'New request', 'items' => [['label' => 'Submit request']]]]]);
```

```blade
<x-dga::menubar :items="[['label' => 'License applications', 'items' => [['label' => 'Review request', 'value' => 'review'], ['label' => 'Attachments', 'value' => 'files'], ['label' => 'More', 'items' => [['label' => 'Submit request', 'value' => 'send']]]]], ['label' => 'New request', 'items' => [['label' => 'Submit request']]]]" />
```


<a id="metric"></a>

## Metric · مؤشر أداء

React KPI metric card with label, value, change delta, trend, an optional sparkline, icon, and action slots. Group tiles with MetricGroup for dashboards.

بطاقة مؤشر أداء في React فيها تسمية، قيمة، مقدار تغير، اتجاه، مخطط مصغر اختياري، أيقونة، وفتحات إجراء. اجمع البطاقات في MetricGroup للوحات التحكم.

### العربية

```php
use FilamentDga\Components\DgaMetric;

DgaMetric::make('example')
    ->dga(['label' => 'طلبات التراخيص', 'value' => '1,280', 'change' => '12%', 'trend' => 'up']);
```

```blade
<x-dga::metric :label="'طلبات التراخيص'" :value="'1,280'" :change="'12%'" :trend="'up'" />
```

### English

```php
use FilamentDga\Components\DgaMetric;

DgaMetric::make('example')
    ->dga(['label' => 'License applications', 'value' => '1,280', 'change' => '12%', 'trend' => 'up']);
```

```blade
<x-dga::metric :label="'License applications'" :value="'1,280'" :change="'12%'" :trend="'up'" />
```


<a id="modal"></a>

## Modal · نافذة حوار

Accessible React modal dialog built on Radix: header icon, title, description, body, footer actions, sizes, focus trapping, and Escape to close. Inherits theme and RTL.

حوار منبثق متاح الوصول في React مبني على Radix: أيقونة رأس، عنوان، وصف، جسم، إجراءات تذييل، أحجام، حصر للتركيز، وEscape للإغلاق. يرث السمة والاتجاه.

### العربية

```php
use FilamentDga\Components\DgaModal;

DgaModal::make('example')
    ->dga(['trigger' => 'مراجعة الطلب', 'title' => 'طلبات التراخيص', 'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة']);
```

```blade
<x-dga::modal :trigger="'مراجعة الطلب'" :title="'طلبات التراخيص'">تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة</x-dga::modal>
```

### English

```php
use FilamentDga\Components\DgaModal;

DgaModal::make('example')
    ->dga(['trigger' => 'Review request', 'title' => 'License applications', 'slot' => 'Renew a business license for small and medium enterprises']);
```

```blade
<x-dga::modal :trigger="'Review request'" :title="'License applications'">Renew a business license for small and medium enterprises</x-dga::modal>
```


<a id="notification"></a>

## Notification · إشعار

React full-width notification banner for system messages at the top of a page: semantic types, a bold lead, actions, and a dismiss button. RTL ready.

شريط إشعار بعرض كامل في React لرسائل النظام في أعلى الصفحة: أنواع دلالية، عبارة افتتاحية بارزة، إجراءات، وزر إغلاق. جاهز للاتجاه العربي.

### العربية

```php
use FilamentDga\Components\DgaNotification;

DgaNotification::make('example')
    ->dga(['title' => 'حُفظ الطلب بنجاح', 'type' => 'success', 'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة']);
```

```blade
<x-dga::notification :title="'حُفظ الطلب بنجاح'" :type="'success'">تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة</x-dga::notification>
```

### English

```php
use FilamentDga\Components\DgaNotification;

DgaNotification::make('example')
    ->dga(['title' => 'Application saved', 'type' => 'success', 'slot' => 'Renew a business license for small and medium enterprises']);
```

```blade
<x-dga::notification :title="'Application saved'" :type="'success'">Renew a business license for small and medium enterprises</x-dga::notification>
```


<a id="notification-toast"></a>

## NotificationToast · إشعار منبثق

React toast notifications fired from a toast() function: variants, actions such as undo, updates in place, and a single viewport mounted near the app root.

إشعارات منبثقة في React تظهر عند استدعاء دالة toast(): أنماط، إجراءات مثل التراجع، تحديث في المكان، ومنفذ عرض واحد قرب جذر التطبيق.

### العربية

```php
use FilamentDga\Components\DgaNotificationToast;

DgaNotificationToast::make()
    ->dga(['title' => 'حُفظ الطلب بنجاح', 'variant' => 'success', 'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة'])
    ->send();
```

```blade
<x-dga::notification-toast :title="'حُفظ الطلب بنجاح'" :variant="'success'">تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة</x-dga::notification-toast>
```

### English

```php
use FilamentDga\Components\DgaNotificationToast;

DgaNotificationToast::make()
    ->dga(['title' => 'Application saved', 'variant' => 'success', 'slot' => 'Renew a business license for small and medium enterprises'])
    ->send();
```

```blade
<x-dga::notification-toast :title="'Application saved'" :variant="'success'">Renew a business license for small and medium enterprises</x-dga::notification-toast>
```


<a id="number-input"></a>

## NumberInput · حقل رقمي

React numeric input with plus and minus steppers, min, max, step, and decimal support. Holds number or null, wires label and error states, and stays LTR in Arabic.

حقل رقمي في React بأزرار زيادة ونقصان، مع min، max، step، ودعم الكسور. يحمل رقماً أو null، ويربط التسمية وحالات الخطأ. يبقى من اليسار إلى اليمين في العربية.

### العربية

```php
use FilamentDga\Components\DgaNumberInput;

DgaNumberInput::make('example')
    ->dga(['label' => 'عدد الفروع', 'min' => 1, 'value' => 3]);
```

```blade
<x-dga::number-input :label="'عدد الفروع'" :min="1" :value="3" />
```

### English

```php
use FilamentDga\Components\DgaNumberInput;

DgaNumberInput::make('example')
    ->dga(['label' => 'Branches', 'min' => 1, 'value' => 3]);
```

```blade
<x-dga::number-input :label="'Branches'" :min="1" :value="3" />
```


<a id="pagination"></a>

## Pagination · ترقيم صفحات

Accessible React pagination with previous and next, page links, an underline-bar current page, ellipses, and the paginationRange helper for a stable width.

ترقيم صفحات متاح الوصول في React: زرا السابق والتالي، روابط الصفحات، صفحة حالية بشريط سفلي، علامات حذف، ودالة paginationRange المساعدة لعرض ثابت.

### العربية

```php
use FilamentDga\Components\DgaPagination;

DgaPagination::make('example')
    ->dga(['page' => 3, 'totalPages' => 8]);
```

```blade
<x-dga::pagination :page="3" :total-pages="8" />
```

### English

```php
use FilamentDga\Components\DgaPagination;

DgaPagination::make('example')
    ->dga(['page' => 3, 'totalPages' => 8]);
```

```blade
<x-dga::pagination :page="3" :total-pages="8" />
```


<a id="popover"></a>

## Popover · لوح منبثق

React popover built on Radix for rich content anchored to a trigger: inline edit forms, filters, and previews, with an optional arrow and modal focus trapping.

لوحة منبثقة في React مبنية على Radix لمحتوى غني مثبت على مشغل: نماذج تحرير مضمنة، مرشحات، ومعاينات، مع سهم اختياري وحصر للتركيز في وضع modal.

### العربية

```php
use FilamentDga\Components\DgaPopover;

DgaPopover::make('example')
    ->dga(['trigger' => 'مراجعة الطلب', 'title' => 'طلبات التراخيص', 'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة']);
```

```blade
<x-dga::popover :trigger="'مراجعة الطلب'" :title="'طلبات التراخيص'">تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة</x-dga::popover>
```

### English

```php
use FilamentDga\Components\DgaPopover;

DgaPopover::make('example')
    ->dga(['trigger' => 'Review request', 'title' => 'License applications', 'slot' => 'Renew a business license for small and medium enterprises']);
```

```blade
<x-dga::popover :trigger="'Review request'" :title="'License applications'">Renew a business license for small and medium enterprises</x-dga::popover>
```


<a id="progress"></a>

## Progress · مؤشر تقدم

React linear progress bar and circular progress ring with determinate and indeterminate states, feedback states, label, helper text, and value display.

شريط تقدم خطي وحلقة تقدم دائرية في React: حالة محددة وغير محددة، حالات تغذية راجعة، تسمية، نص مساعد، وعرض للقيمة.

### العربية

```php
use FilamentDga\Components\DgaProgress;

DgaProgress::make('example')
    ->dga(['label' => 'طلبات التراخيص', 'value' => 65]);
```

```blade
<x-dga::progress :label="'طلبات التراخيص'" :value="65" />
```

### English

```php
use FilamentDga\Components\DgaProgress;

DgaProgress::make('example')
    ->dga(['label' => 'License applications', 'value' => 65]);
```

```blade
<x-dga::progress :label="'License applications'" :value="65" />
```


<a id="progress-indicator"></a>

## ProgressIndicator · مؤشر خطوات

React stepper for multi-step flows with completed, current, and upcoming states, horizontal and vertical layouts, and a dot appearance. Marks the current step for screen readers.

مؤشر خطوات في React للتدفقات متعددة الخطوات: حالات الخطوة (مكتملة، حالية، قادمة)، تخطيط أفقي أو عمودي، ومظهر نقطي. يحدد الخطوة الحالية لقارئ الشاشة.

### العربية

```php
use FilamentDga\Components\DgaProgressIndicator;

DgaProgressIndicator::make('example')
    ->dga(['items' => ['طلب جديد', 'مراجعة الطلب', 'معتمد'], 'current' => 2]);
```

```blade
<x-dga::progress-indicator :items="['طلب جديد', 'مراجعة الطلب', 'معتمد']" :current="2" />
```

### English

```php
use FilamentDga\Components\DgaProgressIndicator;

DgaProgressIndicator::make('example')
    ->dga(['items' => ['New request', 'Review request', 'Approved'], 'current' => 2]);
```

```blade
<x-dga::progress-indicator :items="['New request', 'Review request', 'Approved']" :current="2" />
```


<a id="quote"></a>

## Quote · اقتباس

React pull quote and blockquote with optional title, author, author title, and avatar, in sizes and tints. Renders semantic blockquote markup.

اقتباس بارز في React: عنوان اختياري، مؤلف، صفة المؤلف، صورة رمزية، أحجام، وتلوينات. يعرض عنصر blockquote الدلالي.

### العربية

```php
use FilamentDga\Components\DgaQuote;

DgaQuote::make('example')
    ->dga(['slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة', 'author' => 'طلبات التراخيص']);
```

```blade
<x-dga::quote :author="'طلبات التراخيص'">تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة</x-dga::quote>
```

### English

```php
use FilamentDga\Components\DgaQuote;

DgaQuote::make('example')
    ->dga(['slot' => 'Renew a business license for small and medium enterprises', 'author' => 'License applications']);
```

```blade
<x-dga::quote :author="'License applications'">Renew a business license for small and medium enterprises</x-dga::quote>
```


<a id="radio"></a>

## Radio · زر اختيار

Accessible React radio group with a shared label, helper text, error state, horizontal layout, and Arabic support. One choice from a small visible set.

مجموعة أزرار اختيار متاحة الوصول في React: تسمية مشتركة، نص مساعد، حالة خطأ، تخطيط أفقي، ودعم عربي. لاختيار خيار واحد من مجموعة صغيرة ظاهرة.

### العربية

```php
use FilamentDga\Components\DgaRadio;

DgaRadio::make('example')
    ->dga(['label' => 'المدينة', 'options' => ['riyadh' => 'الرياض', 'jeddah' => 'جدة'], 'required' => true]);
```

```blade
<x-dga::radio :label="'المدينة'" :options="['riyadh' => 'الرياض', 'jeddah' => 'جدة']" :required="true" />
```

### English

```php
use FilamentDga\Components\DgaRadio;

DgaRadio::make('example')
    ->dga(['label' => 'City', 'options' => ['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah'], 'required' => true]);
```

```blade
<x-dga::radio :label="'City'" :options="['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah']" :required="true" />
```


<a id="rating"></a>

## Rating · تقييم

Accessible React star rating that works as an input or a read-only display, with half-star precision, sizes, brand tone, and full keyboard support.

تقييم بالنجوم متاح الوصول في React، يصلح حقلاً للإدخال أو عرضاً للقراءة فقط: دقة نصف نجمة، أحجام، درجة العلامة، ودعم كامل للوحة المفاتيح.

### العربية

```php
use FilamentDga\Components\DgaRating;

DgaRating::make('example')
    ->dga(['label' => 'تقييم الخدمة', 'value' => 3.5, 'allowHalf' => true]);
```

```blade
<x-dga::rating :label="'تقييم الخدمة'" :value="3.5" :allow-half="true" />
```

### English

```php
use FilamentDga\Components\DgaRating;

DgaRating::make('example')
    ->dga(['label' => 'Rate the service', 'value' => 3.5, 'allowHalf' => true]);
```

```blade
<x-dga::rating :label="'Rate the service'" :value="3.5" :allow-half="true" />
```


<a id="saudi-riyal"></a>

## SaudiRiyal · الريال السعودي

React SaudiRiyal component that renders the official Riyal symbol with SDGA-compliant amount formatting: fixed symbol position, RTL-safe sign, numerals, and tones.

مكون SaudiRiyal في React يعرض رمز الريال الرسمي بتنسيق مبالغ متوافق مع SDGA: موضع ثابت للرمز، إشارة سالب صحيحة في الاتجاه من اليمين إلى اليسار، أرقام، ودرجات.

### العربية

```php
use FilamentDga\Components\DgaSaudiRiyal;

DgaSaudiRiyal::make('example')
    ->dga(['value' => 1250.5, 'decimals' => 2]);
```

```blade
<x-dga::saudi-riyal :value="1250.5" :decimals="2" />
```

### English

```php
use FilamentDga\Components\DgaSaudiRiyal;

DgaSaudiRiyal::make('example')
    ->dga(['value' => 1250.5, 'decimals' => 2]);
```

```blade
<x-dga::saudi-riyal :value="1250.5" :decimals="2" />
```


<a id="scroll-area"></a>

## ScrollArea · منطقة تمرير

React scroll area with themed cross-browser scrollbars for vertical, horizontal, or both axes. Bounded like native overflow and keyboard scrollable when named.

منطقة تمرير في React بأشرطة تمرير منسقة في كل المتصفحات، للمحور العمودي أو الأفقي أو كليهما. تحتاج إلى أبعاد محددة كما في overflow الأصلي، وتقبل التمرير بلوحة المفاتيح حين تحمل اسماً.

### العربية

```php
use FilamentDga\Components\DgaScrollArea;

DgaScrollArea::make('example')
    ->dga(['height' => 96, 'label' => 'طلبات التراخيص', 'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة ']);
```

```blade
<x-dga::scroll-area :height="96" :label="'طلبات التراخيص'">تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة </x-dga::scroll-area>
```

### English

```php
use FilamentDga\Components\DgaScrollArea;

DgaScrollArea::make('example')
    ->dga(['height' => 96, 'label' => 'License applications', 'slot' => 'Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises ']);
```

```blade
<x-dga::scroll-area :height="96" :label="'License applications'">Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises Renew a business license for small and medium enterprises </x-dga::scroll-area>
```


<a id="search-box"></a>

## SearchBox · مربع بحث

React search field built on TextInput with a magnifier, voice search, a clear button, and Enter to search. Works for live filtering and full search pages.

حقل بحث في React مبني على TextInput: عدسة، بحث صوتي، زر مسح، وEnter للبحث. يناسب التصفية الحية وصفحات البحث الكاملة.

### العربية

```php
use FilamentDga\Components\DgaSearchBox;

DgaSearchBox::make('example')
    ->dga(['label' => 'طلبات التراخيص', 'placeholder' => 'مراجعة الطلب']);
```

```blade
<x-dga::search-box :label="'طلبات التراخيص'" :placeholder="'مراجعة الطلب'" />
```

### English

```php
use FilamentDga\Components\DgaSearchBox;

DgaSearchBox::make('example')
    ->dga(['label' => 'License applications', 'placeholder' => 'Review request']);
```

```blade
<x-dga::search-box :label="'License applications'" :placeholder="'Review request'" />
```


<a id="second-nav-header"></a>

## SecondNavHeader · شريط التنقل الثانوي

Contextual navigation for a service.

روابط فرعية خاصة بالخدمة.

### العربية

```php
use FilamentDga\Components\DgaSecondNavHeader;

DgaSecondNavHeader::make('example')
    ->dga(['items' => [['label' => 'طلبات التراخيص', 'href' => '#records', 'active' => true], ['label' => 'طلب جديد', 'href' => '#create']]]);
```

```blade
<x-dga::second-nav-header :items="[['label' => 'طلبات التراخيص', 'href' => '#records', 'active' => true], ['label' => 'طلب جديد', 'href' => '#create']]" />
```

### English

```php
use FilamentDga\Components\DgaSecondNavHeader;

DgaSecondNavHeader::make('example')
    ->dga(['items' => [['label' => 'License applications', 'href' => '#records', 'active' => true], ['label' => 'New request', 'href' => '#create']]]);
```

```blade
<x-dga::second-nav-header :items="[['label' => 'License applications', 'href' => '#records', 'active' => true], ['label' => 'New request', 'href' => '#create']]" />
```


<a id="select"></a>

## Select · قائمة اختيار

Accessible React single-select field built on Radix, with label, helper text, error state, placeholder, and disabled options. Inherits dark mode and RTL.

حقل اختيار مفرد متاح الوصول في React مبني على Radix، مع تسمية، نص مساعد، حالة خطأ، نص نائب، وخيارات معطلة. يرث الوضع الداكن والاتجاه من اليمين إلى اليسار.

### العربية

```php
use FilamentDga\Components\DgaSelect;

DgaSelect::make('example')
    ->dga(['label' => 'المدينة', 'options' => ['riyadh' => 'الرياض', 'jeddah' => 'جدة'], 'required' => true]);
```

```blade
<x-dga::select :label="'المدينة'" :options="['riyadh' => 'الرياض', 'jeddah' => 'جدة']" :required="true" />
```

### English

```php
use FilamentDga\Components\DgaSelect;

DgaSelect::make('example')
    ->dga(['label' => 'City', 'options' => ['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah'], 'required' => true]);
```

```blade
<x-dga::select :label="'City'" :options="['riyadh' => 'Riyadh', 'jeddah' => 'Jeddah']" :required="true" />
```


<a id="sidebar"></a>

## Sidebar · شريط جانبي

React application sidebar with groups, menus, sub-menus, badges, and a collapsible icon rail on desktop that becomes a drawer on mobile. Flips sides in RTL.

شريط جانبي للتطبيقات في React: مجموعات، قوائم، قوائم فرعية، شارات، وشريط أيقونات قابلة للطي على سطح المكتب. يتحول الشريط إلى درج في الجوال، وينعكس جانبه في الاتجاه من اليمين إلى اليسار.

### العربية

```php
use FilamentDga\Components\DgaSidebar;

DgaSidebar::make('example')
    ->dga(['items' => [['label' => 'طلبات التراخيص', 'href' => '#records', 'active' => true], ['label' => 'طلب جديد', 'href' => '#create']], 'title' => 'طلبات التراخيص']);
```

```blade
<x-dga::sidebar :items="[['label' => 'طلبات التراخيص', 'href' => '#records', 'active' => true], ['label' => 'طلب جديد', 'href' => '#create']]" :title="'طلبات التراخيص'" />
```

### English

```php
use FilamentDga\Components\DgaSidebar;

DgaSidebar::make('example')
    ->dga(['items' => [['label' => 'License applications', 'href' => '#records', 'active' => true], ['label' => 'New request', 'href' => '#create']], 'title' => 'License applications']);
```

```blade
<x-dga::sidebar :items="[['label' => 'License applications', 'href' => '#records', 'active' => true], ['label' => 'New request', 'href' => '#create']]" :title="'License applications'" />
```


<a id="skeleton"></a>

## Skeleton · هيكل تحميل

React skeleton placeholder that mimics the shape of loading content: text lines, circles, cards, and inline shapes, with a shimmer that respects reduced motion.

عنصر نائب في React يحاكي شكل المحتوى أثناء التحميل: أسطر نص ودوائر وبطاقات وأشكال مضمنة، بلمعان يحترم تفضيل تقليل الحركة.

### العربية

```php
use FilamentDga\Components\DgaSkeleton;

DgaSkeleton::make('example')
    ->dga(['shape' => 'text', 'width' => '75%']);
```

```blade
<x-dga::skeleton :shape="'text'" :width="'75%'" />
```

### English

```php
use FilamentDga\Components\DgaSkeleton;

DgaSkeleton::make('example')
    ->dga(['shape' => 'text', 'width' => '75%']);
```

```blade
<x-dga::skeleton :shape="'text'" :width="'75%'" />
```


<a id="slideout-menu"></a>

## SlideoutMenu · قائمة منزلقة

React slide-in navigation panel with a header, grouped items, current-page links, and a footer, using real nav and list semantics. Side flips in RTL.

لوحة تنقل منزلقة في React برأس وعناصر مجمعة وروابط الصفحة الحالية وتذييل، بدلالات nav وقوائم حقيقية. ينعكس الجانب في الاتجاه من اليمين إلى اليسار.

### العربية

```php
use FilamentDga\Components\DgaSlideoutMenu;

DgaSlideoutMenu::make('example')
    ->dga(['items' => [['label' => 'طلبات التراخيص', 'href' => '#records', 'active' => true], ['label' => 'طلب جديد', 'href' => '#create']]]);
```

```blade
<x-dga::slideout-menu :items="[['label' => 'طلبات التراخيص', 'href' => '#records', 'active' => true], ['label' => 'طلب جديد', 'href' => '#create']]" />
```

### English

```php
use FilamentDga\Components\DgaSlideoutMenu;

DgaSlideoutMenu::make('example')
    ->dga(['items' => [['label' => 'License applications', 'href' => '#records', 'active' => true], ['label' => 'New request', 'href' => '#create']]]);
```

```blade
<x-dga::slideout-menu :items="[['label' => 'License applications', 'href' => '#records', 'active' => true], ['label' => 'New request', 'href' => '#create']]" />
```


<a id="slider"></a>

## Slider · شريط تمرير

Accessible React slider for a single value or a two-thumb range, with a live readout, custom formatting, sizes, and field wiring. Keyboard and RTL ready.

شريط تمرير متاح الوصول في React لقيمة واحدة أو نطاق بمقبضين، مع عرض حي للقيمة وتنسيق مخصص وأحجام وربط للحقل. يعمل بلوحة المفاتيح وفي الاتجاه من اليمين إلى اليسار.

### العربية

```php
use FilamentDga\Components\DgaSlider;

DgaSlider::make('example')
    ->dga(['label' => 'طلبات التراخيص', 'value' => 40, 'showValue' => true]);
```

```blade
<x-dga::slider :label="'طلبات التراخيص'" :value="40" :show-value="true" />
```

### English

```php
use FilamentDga\Components\DgaSlider;

DgaSlider::make('example')
    ->dga(['label' => 'License applications', 'value' => 40, 'showValue' => true]);
```

```blade
<x-dga::slider :label="'License applications'" :value="40" :show-value="true" />
```


<a id="spinner"></a>

## Spinner · مؤشر تحميل

React indeterminate loading spinner that follows the current text size and color, with sizes, tones, and an accessible label by default.

مؤشر تحميل غير محدد في React يتبع حجم النص ولونه الحاليين، بأحجام ودرجات وتسمية متاحة افتراضياً.

### العربية

```php
use FilamentDga\Components\DgaSpinner;

DgaSpinner::make('example')
    ->dga(['label' => 'قيد المراجعة', 'size' => 'md']);
```

```blade
<x-dga::spinner :label="'قيد المراجعة'" :size="'md'" />
```

### English

```php
use FilamentDga\Components\DgaSpinner;

DgaSpinner::make('example')
    ->dga(['label' => 'Under review', 'size' => 'md']);
```

```blade
<x-dga::spinner :label="'Under review'" :size="'md'" />
```


<a id="status-tag"></a>

## StatusTag · وسم الحالة

React status pill with a colored dot and label for request and process states: success, warning, error, info, and neutral tones in filled or subtle styles.

حبة حالة في React بنقطة ملونة وتسمية لحالات الطلبات والإجراءات: نجاح وتحذير وخطأ ومعلومة ومحايد، بأنماط معبأة أو خفيفة.

### العربية

```php
use FilamentDga\Components\DgaStatusTag;

DgaStatusTag::make('example')
    ->dga(['tone' => 'success', 'slot' => 'معتمد']);
```

```blade
<x-dga::status-tag :tone="'success'">معتمد</x-dga::status-tag>
```

### English

```php
use FilamentDga\Components\DgaStatusTag;

DgaStatusTag::make('example')
    ->dga(['tone' => 'success', 'slot' => 'Approved']);
```

```blade
<x-dga::status-tag :tone="'success'">Approved</x-dga::status-tag>
```


<a id="structured-list"></a>

## StructuredList · قائمة منظمة

Lightweight React structured list for header and text rows, with selectable rows, compact density, and no sorting overhead. Renders a real table.

قائمة منظمة خفيفة في React لصفوف الترويسة والنص، مع صفوف قابلة للاختيار وكثافة مضغوطة ودون عبء الفرز. تعرض جدولاً حقيقياً.

### العربية

```php
use FilamentDga\Components\DgaStructuredList;

DgaStructuredList::make('example')
    ->dga(['caption' => 'طلبات التراخيص', 'columns' => ['id' => ['label' => '#', 'sortable' => true], 'city' => 'المدينة', 'status' => 'الحالة'], 'rows' => [['id' => 2048, 'city' => 'الرياض', 'status' => 'قيد المراجعة'], ['id' => 1024, 'city' => 'جدة', 'status' => 'معتمد']], 'selectable' => true]);
```

```blade
<x-dga::structured-list :caption="'طلبات التراخيص'" :columns="['id' => ['label' => '#', 'sortable' => true], 'city' => 'المدينة', 'status' => 'الحالة']" :rows="[['id' => 2048, 'city' => 'الرياض', 'status' => 'قيد المراجعة'], ['id' => 1024, 'city' => 'جدة', 'status' => 'معتمد']]" :selectable="true" />
```

### English

```php
use FilamentDga\Components\DgaStructuredList;

DgaStructuredList::make('example')
    ->dga(['caption' => 'License applications', 'columns' => ['id' => ['label' => '#', 'sortable' => true], 'city' => 'City', 'status' => 'Status'], 'rows' => [['id' => 2048, 'city' => 'Riyadh', 'status' => 'Under review'], ['id' => 1024, 'city' => 'Jeddah', 'status' => 'Approved']], 'selectable' => true]);
```

```blade
<x-dga::structured-list :caption="'License applications'" :columns="['id' => ['label' => '#', 'sortable' => true], 'city' => 'City', 'status' => 'Status']" :rows="[['id' => 2048, 'city' => 'Riyadh', 'status' => 'Under review'], ['id' => 1024, 'city' => 'Jeddah', 'status' => 'Approved']]" :selectable="true" />
```


<a id="switch"></a>

## Switch · مفتاح تبديل

Accessible React switch for a single binary setting that applies immediately, with label, helper text, and states. Built on Radix and mirrored in RTL.

مفتاح تبديل متاح الوصول في React لإعداد ثنائي واحد يسري فوراً، مع تسمية ونص مساعد وحالات. مبني على Radix ومعكوس في الاتجاه من اليمين إلى اليسار.

### العربية

```php
use FilamentDga\Components\DgaSwitch;

DgaSwitch::make('example')
    ->dga(['label' => 'استلام الإشعارات']);
```

```blade
<x-dga::switch :label="'استلام الإشعارات'" />
```

### English

```php
use FilamentDga\Components\DgaSwitch;

DgaSwitch::make('example')
    ->dga(['label' => 'Receive notifications']);
```

```blade
<x-dga::switch :label="'Receive notifications'" />
```


<a id="table"></a>

## Table · جدول

Composable React data table with header, body, footer, caption, sortable and filterable headers, selectable rows, sizes, striping, and a sticky header.

جدول بيانات مركب في React برأس وجسم وتذييل وتعليق وترويسات قابلة للفرز والتصفية وصفوف قابلة للاختيار وأحجام وتلوين متناوب للصفوف وترويسة ثابتة.

### العربية

```php
use FilamentDga\Components\DgaTable;

DgaTable::make('example')
    ->dga(['caption' => 'طلبات التراخيص', 'columns' => ['id' => ['label' => '#', 'sortable' => true], 'city' => 'المدينة', 'status' => 'الحالة'], 'rows' => [['id' => 2048, 'city' => 'الرياض', 'status' => 'قيد المراجعة'], ['id' => 1024, 'city' => 'جدة', 'status' => 'معتمد']], 'selectable' => true]);
```

```blade
<x-dga::table :caption="'طلبات التراخيص'" :columns="['id' => ['label' => '#', 'sortable' => true], 'city' => 'المدينة', 'status' => 'الحالة']" :rows="[['id' => 2048, 'city' => 'الرياض', 'status' => 'قيد المراجعة'], ['id' => 1024, 'city' => 'جدة', 'status' => 'معتمد']]" :selectable="true" />
```

### English

```php
use FilamentDga\Components\DgaTable;

DgaTable::make('example')
    ->dga(['caption' => 'License applications', 'columns' => ['id' => ['label' => '#', 'sortable' => true], 'city' => 'City', 'status' => 'Status'], 'rows' => [['id' => 2048, 'city' => 'Riyadh', 'status' => 'Under review'], ['id' => 1024, 'city' => 'Jeddah', 'status' => 'Approved']], 'selectable' => true]);
```

```blade
<x-dga::table :caption="'License applications'" :columns="['id' => ['label' => '#', 'sortable' => true], 'city' => 'City', 'status' => 'Status']" :rows="[['id' => 2048, 'city' => 'Riyadh', 'status' => 'Under review'], ['id' => 1024, 'city' => 'Jeddah', 'status' => 'Approved']]" :selectable="true" />
```


<a id="tabs"></a>

## Tabs · تبويبات

Accessible React tabs built on Radix with a roving tablist, icons, full-width and flush styles, overflow handling, and Arabic labels. Arrow keys move between tabs.

تبويبات متاحة الوصول في React مبنية على Radix بقائمة تبويب متنقلة وأيقونات وأنماط بعرض كامل ومسطحة ومعالجة للفائض وتسميات عربية. تنقل مفاتيح الأسهم التركيز بين التبويبات.

### العربية

```php
use FilamentDga\Components\DgaTabs;

DgaTabs::make('example')
    ->dga(['items' => [['label' => 'طلب جديد', 'content' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة', 'value' => 'new'], ['label' => 'مراجعة الطلب', 'content' => 'قيد المراجعة', 'value' => 'review']]]);
```

```blade
<x-dga::tabs :items="[['label' => 'طلب جديد', 'content' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة', 'value' => 'new'], ['label' => 'مراجعة الطلب', 'content' => 'قيد المراجعة', 'value' => 'review']]" />
```

### English

```php
use FilamentDga\Components\DgaTabs;

DgaTabs::make('example')
    ->dga(['items' => [['label' => 'New request', 'content' => 'Renew a business license for small and medium enterprises', 'value' => 'new'], ['label' => 'Review request', 'content' => 'Under review', 'value' => 'review']]]);
```

```blade
<x-dga::tabs :items="[['label' => 'New request', 'content' => 'Renew a business license for small and medium enterprises', 'value' => 'new'], ['label' => 'Review request', 'content' => 'Under review', 'value' => 'review']]" />
```


<a id="tag"></a>

## Tag · وسم

Compact React tag for categories and keywords, in the SDGA tone set, three sizes, with icons and a dismissible mode. RTL ready.

وسم مضغوط في React للفئات والكلمات المفتاحية، بمجموعة درجات SDGA وثلاثة أحجام وأيقونات ووضع قابل للإزالة. جاهز للاتجاه العربي.

### العربية

```php
use FilamentDga\Components\DgaTag;

DgaTag::make('example')
    ->dga(['label' => 'قيد المراجعة']);
```

```blade
<x-dga::tag :label="'قيد المراجعة'" />
```

### English

```php
use FilamentDga\Components\DgaTag;

DgaTag::make('example')
    ->dga(['label' => 'Under review']);
```

```blade
<x-dga::tag :label="'Under review'" />
```


<a id="tag-input"></a>

## TagInput · حقل الوسوم

React tag input that commits typed text as removable chips, with validation, a maximum count, de-duplication, and field wiring. Keyboard and Arabic ready.

حقل وسوم في React يحول النص المكتوب إلى شرائح قابلة للإزالة، مع تحقق وحد أقصى ومنع التكرار وربط للحقل. يعمل بلوحة المفاتيح وبالعربية.

### العربية

```php
use FilamentDga\Components\DgaTagInput;

DgaTagInput::make('example')
    ->dga(['label' => 'المدينة', 'value' => ['الرياض', 'جدة']]);
```

```blade
<x-dga::tag-input :label="'المدينة'" :value="['الرياض', 'جدة']" />
```

### English

```php
use FilamentDga\Components\DgaTagInput;

DgaTagInput::make('example')
    ->dga(['label' => 'City', 'value' => ['Riyadh', 'Jeddah']]);
```

```blade
<x-dga::tag-input :label="'City'" :value="['Riyadh', 'Jeddah']" />
```


<a id="text-input"></a>

## TextInput · حقل نصي

Accessible single-line React text field with built-in label, helper text, error message, prefix and suffix adornments, and fill styles. Arabic and RTL ready.

حقل نصي أحادي السطر متاح الوصول في React مع تسمية مدمجة ونص مساعد ورسالة خطأ وبادئات ولاحقات وأنماط تعبئة. جاهز للعربية والاتجاه من اليمين إلى اليسار.

### العربية

```php
use FilamentDga\Components\DgaTextInput;

DgaTextInput::make('example')
    ->dga(['label' => 'اسم المستفيد', 'helperText' => 'كما يظهر في الهوية الوطنية', 'required' => true]);
```

```blade
<x-dga::text-input :label="'اسم المستفيد'" :helper-text="'كما يظهر في الهوية الوطنية'" :required="true" />
```

### English

```php
use FilamentDga\Components\DgaTextInput;

DgaTextInput::make('example')
    ->dga(['label' => 'Applicant name', 'helperText' => 'As shown on your national ID', 'required' => true]);
```

```blade
<x-dga::text-input :label="'Applicant name'" :helper-text="'As shown on your national ID'" :required="true" />
```


<a id="textarea"></a>

## Textarea · منطقة نصية

Accessible multi-line React text field that shares the TextInput label, helper, and error contract, with rows, resize control, and fill styles. RTL ready.

حقل نصي متعدد الأسطر متاح الوصول في React يشارك TextInput عقد التسمية والنص المساعد والخطأ، مع rows والتحكم في تغيير الحجم وأنماط التعبئة.

### العربية

```php
use FilamentDga\Components\DgaTextarea;

DgaTextarea::make('example')
    ->dga(['label' => 'وصف الطلب', 'required' => true]);
```

```blade
<x-dga::textarea :label="'وصف الطلب'" :required="true" />
```

### English

```php
use FilamentDga\Components\DgaTextarea;

DgaTextarea::make('example')
    ->dga(['label' => 'Request details', 'required' => true]);
```

```blade
<x-dga::textarea :label="'Request details'" :required="true" />
```


<a id="timeline"></a>

## Timeline · مخطط زمني

React vertical timeline for order history, request tracking, and activity feeds, with status markers, icons, and avatars. Ordered list semantics.

مخطط زمني عمودي في React لسجل الطلبات وتتبع المعاملات وموجز النشاط، بعلامات حالة وأيقونات وصور رمزية. يستخدم دلالات القائمة المرتبة.

### العربية

```php
use FilamentDga\Components\DgaTimeline;

DgaTimeline::make('example')
    ->dga(['items' => [['label' => 'طلب جديد', 'time' => '09:15', 'status' => 'success'], ['label' => 'مراجعة الطلب', 'time' => '10:00', 'status' => 'info']]]);
```

```blade
<x-dga::timeline :items="[['label' => 'طلب جديد', 'time' => '09:15', 'status' => 'success'], ['label' => 'مراجعة الطلب', 'time' => '10:00', 'status' => 'info']]" />
```

### English

```php
use FilamentDga\Components\DgaTimeline;

DgaTimeline::make('example')
    ->dga(['items' => [['label' => 'New request', 'time' => '09:15', 'status' => 'success'], ['label' => 'Review request', 'time' => '10:00', 'status' => 'info']]]);
```

```blade
<x-dga::timeline :items="[['label' => 'New request', 'time' => '09:15', 'status' => 'success'], ['label' => 'Review request', 'time' => '10:00', 'status' => 'info']]" />
```


<a id="toggle"></a>

## Toggle · زر تبديل

Two-state React toggle button for toolbars and formatting controls, with variants and sizes. Exposes aria-pressed and supports icon-only use with a label.

زر تبديل ثنائي الحالة في React لأشرطة الأدوات وأدوات التنسيق، بأنماط وأحجام. يعرض aria-pressed ويدعم الاستخدام بأيقونة فقط مع تسمية.

### العربية

```php
use FilamentDga\Components\DgaToggle;

DgaToggle::make('example')
    ->dga(['label' => 'استلام الإشعارات']);
```

```blade
<x-dga::toggle :label="'استلام الإشعارات'" />
```

### English

```php
use FilamentDga\Components\DgaToggle;

DgaToggle::make('example')
    ->dga(['label' => 'Receive notifications']);
```

```blade
<x-dga::toggle :label="'Receive notifications'" />
```


<a id="tooltip"></a>

## Tooltip · تلميح

Accessible React tooltip built on Radix that shows on hover and focus, with a HelpIcon trigger, a title and icon variant, and an inverted surface. RTL ready.

تلميح متاح الوصول في React مبني على Radix يظهر عند مرور المؤشر والتركيز، مع مشغل HelpIcon ونمط بعنوان وأيقونة وسطح معكوس. جاهز للاتجاه العربي.

### العربية

```php
use FilamentDga\Components\DgaTooltip;

DgaTooltip::make('example')
    ->dga(['trigger' => 'مراجعة الطلب', 'title' => 'طلبات التراخيص', 'slot' => 'تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة']);
```

```blade
<x-dga::tooltip :trigger="'مراجعة الطلب'" :title="'طلبات التراخيص'">تجديد رخصة مزاولة الأنشطة التجارية للمنشآت الصغيرة والمتوسطة</x-dga::tooltip>
```

### English

```php
use FilamentDga\Components\DgaTooltip;

DgaTooltip::make('example')
    ->dga(['trigger' => 'Review request', 'title' => 'License applications', 'slot' => 'Renew a business license for small and medium enterprises']);
```

```blade
<x-dga::tooltip :trigger="'Review request'" :title="'License applications'">Renew a business license for small and medium enterprises</x-dga::tooltip>
```
