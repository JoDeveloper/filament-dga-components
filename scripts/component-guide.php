<?php

declare(strict_types=1);

use Filament\Actions\Action;
use Filament\Forms\Components\Field;
use Workbench\Examples;

require dirname(__DIR__).'/vendor/autoload.php';

$root = dirname(__DIR__);
$catalog = Examples::catalog();
$notes = [];
foreach (file($root.'/docs/safari.md', FILE_IGNORE_NEW_LINES) as $line) {
    if (preg_match('/^\| ([a-z][a-z-]+) \| (.+?) \| (.+?) \| (.+?) \|$/u', $line, $parts)) {
        [, $slug, $en, $ar, $state] = $parts;
        $notes[$slug] = compact('en', 'ar', 'state');
    }
}
if (array_keys($notes) !== array_keys($catalog)) {
    throw new RuntimeException('Provide a bilingual Safari checklist entry for each catalog item in catalog order.');
}
$api = file_get_contents($root.'/docs/php-api.md');
$usage = json_decode(file_get_contents(__DIR__.'/component-usage.json'), true, flags: JSON_THROW_ON_ERROR);
if (array_keys($usage) !== array_keys($catalog)) {
    throw new RuntimeException('Provide usage notes in catalog order for both languages.');
}
$intro = [
    'ar' => <<<'MD'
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
MD,
    'en' => <<<'MD'
## Installation and setup

Each of the 70 sections covers purpose, the PHP class, Blade defaults, Livewire integration, a working example and an accessibility check. The [source inventory](component-inventory.md) lists upstream types, variants, tokens and dependencies. Review [implementation differences](migration-progress.md), the [accessibility matrix](accessibility.md) and the [Safari checklist](safari.md) before deployment. VoiceOver speech verification remains open.

Use PHP 8.4+ within version 8, Laravel 12 or 13, Filament 5.12.7+ within version 5 and Livewire 4.4.9+ within version 4. Configure Composer credentials outside the repository. Run these commands from the host application's root with read access to the private GitHub repository.

```sh
composer config repositories.filament-dga vcs https://github.com/JoDeveloper/filament-dga-components.git
composer require 'filament-dga/filament-dga-components:0.1.1'
php artisan filament:assets
```

Register `->plugin(\FilamentDga\FilamentDgaPlugin::make())` on your panel. The default styles only package components. Append `->theme()` to the plugin to style native controls or `->full()` to include the panel shell and navigation. Use the [standalone layout](architecture.md#standalone-layout) outside a panel. Load each asset once. The DGA script must precede Alpine startup.

```blade
<head>
    @livewireStyles
    @dgaStyles
</head>
<body>
    <x-dga::dga-provider locale="en" dir="ltr" mode="light">
        <x-dga::text-input label="Applicant name" wire:model.blur="name" required />
        <x-dga::tag>{{ $name }}</x-dga::tag>
    </x-dga::dga-provider>
    @dgaScripts
    @livewireScripts
</body>
```

Declare `public string $name = '';` in the parent Livewire component. The provider scopes direction and theme. Server translations come from Laravel's locale. Set the request locale to match the page. Use `locale="ar" dir="rtl"` for Arabic and `mode="dark"` for a dark region.

### Using the examples

- Move imports to the top of your PHP file. Put fields and display components in `$schema->components([...])`, actions in the appropriate action list, and toast delivery inside a handler. Replace the trailing semicolon with a comma in arrays. Give each field and action a unique name. The button examples use your host's `save()` method.
- PHP uses camelCase configuration. Blade accepts kebab-case attributes. Prefix dynamic values with `:`. The defaults below come from each view's `@props` declaration. A `null` can resolve to a translated label, inferred identifier or another runtime value. Native fields retain Filament's state, validation and rendering contracts. See the [PHP method index](php-api.md) and [installation guide](../README.md).
- Request an update only when dependent content needs it. For example, `DgaTextInput::make('name')->live(onBlur: true)` can feed `DgaTag::make('preview')->content(fn (\Filament\Schemas\Components\Utilities\Get $get) => $get('name') ?: '—')`. Static components render inside the parent without a separate Livewire instance.
- Bind compatible fields with `wire:model` or listen on a containing element. For example, `<div x-on:dga-select="$wire.choose($event.detail.value)">…</div>` delegates selection to the host's `choose()` handler. For uploads use Livewire's `WithFileUploads` trait. See [commands and sliders](commands-and-sliders.md), [overlay focus](overlays.md) and [notifications and validation](notifications-and-tags.md).
- When using Blade without Livewire, supply Alpine once, use native form names and regular submit handlers, and replace `wire:click` with the relevant action. The Field example uses trusted static HTML. Escape untrusted text, validate values and authorize actions on the server. Replace fragment links with valid destinations. Never present a demonstration stamp as evidence of government registration.
MD,
];

$disclaimers = [
    'ar' => '**مشروع مستقل غير رسمي. لا يتبع هيئة الحكومة الرقمية السعودية، ولم تصدره الهيئة أو تعتمده ولا تتولى صيانته.**',
    'en' => '**Unofficial community project. This package is not issued, maintained, endorsed or certified by Saudi Arabia’s Digital Government Authority (DGA).**',
];
$editions = ['components.md' => ['ar', 'en'], 'components.ar.md' => ['ar'], 'components.en.md' => ['en']];
$titles = ['ar' => 'دليل مكوّنات Filament DGA', 'en' => 'Filament DGA component guide'];
$documents = $entries = [];
foreach ($editions as $file => $languages) {
    $title = implode(' · ', array_map(fn ($lang) => $titles[$lang], $languages));
    $index = count($languages) > 1 ? 'الفهرس · Index' : ($languages[0] === 'ar' ? 'الفهرس' : 'Index');
    $docs = "# $title\n\n[العربية](components.ar.md) · [English](components.en.md) · [العربية والإنجليزية / Both](components.md) · [$index](#index)\n\n";
    foreach ($languages as $lang) {
        $docs .= $disclaimers[$lang]."\n\n";
    }
    foreach ($languages as $lang) {
        $docs .= $intro[$lang]."\n\n";
    }
    $column = count($languages) > 1 ? 'المكوّن · Component' : ($languages[0] === 'ar' ? 'المكوّن' : 'Component');
    $documents[$file] = $docs."<a id=\"index\"></a>\n\n## $index\n\n| # | $column | PHP | Blade |\n|---:|---|---|---|";
    $entries[$file] = '';
}
function arabicState(string $state): string
{
    return strtr($state, [
        'Bind the slotted control' => 'اربط الحقل الموجود داخل المكوّن',
        'Conditional rendering' => 'عرض شرطي',
        'Grouped links' => 'روابط مجمّعة',
        'Heading and slot' => 'العنوان والمحتوى الداخلي',
        'Image and fallback' => 'الصورة والبديل',
        'Label or slot' => 'التسمية أو المحتوى الداخلي',
        'Links and mobile menu' => 'الروابط وقائمة الجوال',
        'One-based `current`' => 'يبدأ `current` من واحد',
        'Optional `dga-dismiss`' => 'حدث اختياري `dga-dismiss`',
        'Slot and `author`' => 'المحتوى الداخلي و`author`',
        'Slot' => 'المحتوى الداخلي',
        'Title and description' => 'العنوان والوصف',
        'Tone and slot' => 'اللون والمحتوى الداخلي',
        'Trigger and slot' => 'زر الفتح والمحتوى الداخلي',
        'Viewport content' => 'محتوى منطقة التمرير',
        ' and ' => ' و', ' or ' => ' أو ', ' with ' => ' مع ', ', optional ' => '، واختياريًا ', ', ' => '، ',
    ]);
}
$number = 0;
foreach ($catalog as $slug => $meta) {
    $class = new ReflectionClass(Examples::component($slug));
    $name = $class->getShortName();
    $native = $class;
    while (str_starts_with($native->getName(), 'FilamentDga\\')) {
        $native = $native->getParentClass();
    }
    $view = "resources/views/components/$slug.blade.php";
    $source = file_get_contents($root.'/'.$view);
    if (! preg_match('/@props\(\[(.*?)\]\)/s', $source, $props)
        || ! preg_match('/^\| \[`'.preg_quote($name, '/').'`\].*? \| ([^|]+) \|$/m', $api, $methods)) {
        throw new RuntimeException("Missing configuration for $slug");
    }
    $defaults = trim(preg_replace('/\s+/', ' ', $props[1]), ', ');
    $defaults = preg_replace("/'([a-zA-Z0-9]+)'\s*=>\s*/", '$1 = ', $defaults);
    $defaults = preg_replace("/'[^']*'(*SKIP)(*FAIL)|,\\s*/", ', ', $defaults);
    $row = $notes[$slug];
    $number++;
    $hosts = match (true) {
        $class->isSubclassOf(Field::class) => ['ar' => 'استخدم اسم الحقل مسارًا لحالته في نموذج Filament وتحقق من قيمته على الخادم.', 'en' => 'Use the field name as the Filament form state path. Validate the value on the server.'],
        $class->isSubclassOf(Action::class) => ['ar' => 'سجّل الإجراء في المكوّن الأب وتحقق من صلاحية تنفيذه أو حدّد وجهة آمنة.', 'en' => 'Register the action with the host. Authorize its handler or provide a safe destination.'],
        $slug === 'notification-toast' => ['ar' => 'أرسل الإشعار من إجراء Livewire وأضف المخزن المطابق عند استخدام قائمة مسماة.', 'en' => 'Send from a Livewire action. Mount the matching toast store when using named queues.'],
        default => ['ar' => 'اعرض المكوّن داخل المخطط أو قالب Livewire ومرّر البيانات المتغيرة من المكوّن الأب عند الحاجة.', 'en' => 'Render inside the parent schema or Livewire view. Pass reactive data from the parent when needed.'],
    };
    $blocks = [];
    foreach (['ar', 'en'] as $lang) {
        $ar = $lang === 'ar';
        [$php,$blade] = Examples::snippets($slug, Examples::props($slug, $ar));
        $check = $ar ? 'فحص الوصول' : 'Accessibility check';
        $example = $ar ? 'مثال بالعربية' : 'English example';
        $state = $ar ? arabicState($row['state']) : $row['state'];
        $blocks[$lang] = "### $example\n\n{$usage[$slug][$lang]}\n\n**Livewire** · {$hosts[$lang]}\n\n**Blade** · $state\n\n```php\n$php\n```\n\n```blade\n$blade\n```\n\n**$check** · {$row[$lang]}";
    }
    foreach ($editions as $file => $languages) {
        $label = fn ($ar, $en) => count($languages) > 1 ? "$ar · $en" : ($languages[0] === 'ar' ? $ar : $en);
        $heading = $label($meta['ar'], $meta['name']);
        $links = $label('الأنواع والخيارات', 'Source types and variants');
        $index = $label('الفهرس', 'Index');
        $classLabel = $label('الصنف الأساسي', 'Base class');
        $propertyLabel = $label('قيم Blade الافتراضية', 'Blade defaults');
        $documents[$file] .= "\n| $number | [$heading](#$slug) | [`$name`](../src/Components/$name.php) | [`x-dga::$slug`](../$view) |";
        $section = "\n\n<a id=\"$slug\"></a>\n\n## $number. $heading\n\n";
        $section .= "[$index](#index) · [العربية](components.ar.md#$slug) · [English](components.en.md#$slug) · [$links](component-inventory.md#$slug)\n\n";
        $section .= "[`$name`](../src/Components/$name.php) · [`x-dga::$slug`](../$view) · $classLabel `{$native->getName()}`\n\n";
        $section .= '**PHP** · `make()`, `dga()`, '.trim($methods[1])."\n\n";
        $section .= "**$propertyLabel**\n\n```text\n".wordwrap($defaults, 96)."\n```";
        foreach ($languages as $lang) {
            $section .= "\n\n".$blocks[$lang];
        }
        $entries[$file] .= $section;
    }
}
foreach ($documents as $file => $header) {
    $document = $header.$entries[$file]."\n";
    $target = $root.'/docs/'.$file;
    if (in_array('--check', $argv, true)) {
        if (! is_file($target) || file_get_contents($target) !== $document) {
            throw new RuntimeException("Regenerate $file with php scripts/component-guide.php.");
        }
    } else {
        file_put_contents($target, $document);
    }
    echo $file.' · '.count($catalog)." components\n";
}
