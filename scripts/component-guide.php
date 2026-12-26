<?php

declare(strict_types=1);

use Workbench\Examples;

require dirname(__DIR__).'/vendor/autoload.php';

$root = dirname(__DIR__);
$catalog = Examples::catalog();
$usage = json_decode(file_get_contents(__DIR__.'/component-usage.json'), true, flags: JSON_THROW_ON_ERROR);
if (array_keys($usage) !== array_keys($catalog)) {
    throw new RuntimeException('Provide usage notes in catalog order for both languages.');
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

function bladeDefaults(string $source): string
{
    if (! preg_match('/@props\(\[(.*?)\]\)/s', $source, $match)) {
        throw new RuntimeException('Missing Blade properties.');
    }
    // Split only at the start of a property. A default may contain commas.
    $pairs = preg_split("/,\s*(?='\w+'\s*=>)/", trim($match[1], " ,\t\n\r"));
    $values = [];
    foreach ($pairs as $pair) {
        if (! preg_match("/^'(\w+)'\s*=>\s*(.+)$/s", $pair, $prop)) {
            throw new RuntimeException("Unexpected property: $pair");
        }
        $values[$prop[2]][] = '`'.$prop[1].'`';
    }
    $defaults = [];
    foreach ($values as $value => $names) {
        $defaults[] = '- `'.$value.'` → '.implode(', ', $names);
    }

    return implode("\n", $defaults);
}

function methodList(ReflectionClass $class, array $methods): string
{
    foreach ($methods as $method) {
        if (! $class->hasMethod($method) || ! $class->getMethod($method)->isPublic()) {
            throw new RuntimeException($class->name.'::'.$method.'() is not public.');
        }
    }

    return implode(', ', array_map(fn ($method) => '`'.$method.'()`', $methods));
}

function saveGuide(string $file, string $document): void
{
    global $argv;
    $target = dirname(__DIR__).'/docs/'.$file;
    $document = rtrim($document)."\n";
    if (in_array('--check', $argv, true)) {
        if (! is_file($target) || file_get_contents($target) !== $document) {
            throw new RuntimeException("Regenerate $file with php scripts/component-guide.php.");
        }
    } else {
        file_put_contents($target, $document);
    }
    echo "$file\n";
}

function replaceIndex(string $file, string $index): void
{
    $text = file_get_contents(dirname(__DIR__).'/docs/'.$file);
    $pattern = '/<!-- catalog:start -->.*?<!-- catalog:end -->/s';
    $updated = preg_replace_callback($pattern, fn () => "<!-- catalog:start -->\n\n".trim($index)."\n\n<!-- catalog:end -->", $text, -1, $count);
    if ($count !== 1) {
        throw new RuntimeException("Missing catalog markers in $file");
    }
    saveGuide($file, $updated);
}

$intro = [
    'en' => <<<'MD'
Choose a component to see when to use it, copy a Filament or Blade example, and check its keyboard behavior. Expand **API and defaults** for class names, methods and default values.

> **Unofficial community project.** Saudi Arabia’s Digital Government Authority (DGA) has not issued or endorsed this package.

[Install](../README.md#install-in-an-existing-filament-application) · [Livewire recipes](examples.md) · [Standalone layout](architecture.md#standalone-layout) · [Accessibility](accessibility.md)
MD,
    'ar' => <<<'MD'
اختر المكوّن لتعرف متى تستخدمه وكيف تجرّبه بلوحة المفاتيح. انسخ مثال Filament أو Blade، وافتح **الطرق والقيم الافتراضية** للاطّلاع على اسم الصنف وإعداداته.

> **مشروع مستقل غير رسمي.** لم تصدر هيئة الحكومة الرقمية السعودية هذه الحزمة ولم تعتمدها.

[التثبيت](../README.ar.md) · [أمثلة Livewire](examples.md) · [قالب مستقل](architecture.md#standalone-layout) · [إتاحة الوصول](accessibility.md)
MD,
];
$categories = [
    'Form inputs' => 'حقول النماذج',
    'Actions & buttons' => 'الأزرار والإجراءات',
    'Navigation' => 'التنقّل',
    'Overlays' => 'النوافذ والقوائم',
    'Feedback' => 'التنبيهات وحالات الانتظار',
    'Data display' => 'عرض البيانات',
    'Data visualization' => 'الرسوم البيانية',
    'App shell' => 'هيكل الصفحة',
    'Provider & utilities' => 'اللغة والمظهر',
];
$editions = ['components.md' => ['ar', 'en'], 'components.ar.md' => ['ar'], 'components.en.md' => ['en']];
$sections = $index = $methods = $checks = $recipes = [];
foreach ($catalog as $slug => $meta) {
    $row = $usage[$slug];
    $class = new ReflectionClass(Examples::component($slug));
    $name = $class->getShortName();
    $base = $class;
    while (str_starts_with($base->getName(), 'FilamentDga\\')) {
        $base = $base->getParentClass();
    }
    $view = "resources/views/components/$slug.blade.php";
    $defaults = bladeDefaults(file_get_contents($root.'/'.$view));
    $shortcuts = methodList($class, $row['methods']);
    $sources = "[`$name`](../src/Components/$name.php) · [`x-dga::$slug`](../$view)";
    $category = $meta['category'];
    if (! isset($categories[$category])) {
        throw new RuntimeException("Translate category $category.");
    }
    $recipes[$category][] = "<a id=\"$slug\"></a> [{$meta['name']}](components.en.md#$slug) · [{$meta['ar']}](components.ar.md#$slug)";
    $methods[$category][] = "**[{$meta['name']}](components.en.md#$slug) · [{$meta['ar']}](components.ar.md#$slug)**\n\n$sources · `{$base->getShortName()}`\n\n$shortcuts";
    $checks[] = "<details>\n<summary>{$meta['name']} · {$meta['ar']}</summary>\n\n{$row['check']['en']}\n\n{$row['check']['ar']}\n\n[English example](components.en.md#$slug) · [المثال العربي](components.ar.md#$slug) · {$row['binding']}\n\n</details>";
    $examples = [];
    foreach (['ar', 'en'] as $lang) {
        $ar = $lang === 'ar';
        [$php, $blade] = Examples::snippets($slug, Examples::props($slug, $ar));
        $check = $ar ? 'فحص الوصول' : 'Accessibility check';
        $state = $ar ? arabicState($row['binding']) : $row['binding'];
        $example = "{$row[$lang]}\n\n**Filament**\n\n```php\n$php\n```\n\n";
        $example .= "**Blade** · $state\n\n```blade\n$blade\n```\n\n";
        $examples[$lang] = $example."> **$check** · {$row['check'][$lang]}";
    }

    foreach ($editions as $file => $languages) {
        $both = count($languages) === 2;
        $label = fn ($ar, $en) => $both ? "$ar · $en" : ($languages[0] === 'ar' ? $ar : $en);
        $title = $label($meta['ar'], $meta['name']);
        $index[$file][$category][] = $both
            ? "| [{$meta['name']}](#$slug) | [{$meta['ar']}](#$slug) |"
            : "[$title](#$slug)";
        $section = "<a id=\"$slug\"></a>\n\n## $title\n\n";
        foreach ($languages as $lang) {
            if ($both) {
                $section .= $lang === 'ar' ? "### العربية\n\n" : "### English\n\n";
            }
            $section .= $examples[$lang]."\n\n";
        }
        $summary = $label('الطرق والقيم الافتراضية', 'API and defaults');
        $baseLabel = $label('الصنف الأساسي', 'Filament base');
        $propertyLabel = $label('قيم Blade الافتراضية', 'Blade defaults by value');
        $methodsLabel = $label('طرق PHP', 'PHP methods');
        $section .= "<details>\n<summary>$summary</summary>\n\n$sources\n\n";
        $section .= "**$baseLabel** · `{$base->getName()}`\n\n**$methodsLabel**\n\n`make()`, `dga()`, $shortcuts\n\n";
        $section .= "**$propertyLabel**\n\n$defaults\n\n</details>\n\n";
        $section .= '['.$label('الفهرس', 'Index')."](#index) · [العربية](components.ar.md#$slug) · [English](components.en.md#$slug) · [".$label('خصائص المصدر', 'Upstream properties')."](component-inventory.md#$slug)";
        $sections[$file][$category][] = $section;
    }
}
foreach ($editions as $file => $languages) {
    $both = count($languages) === 2;
    $label = fn ($ar, $en) => $both ? "$ar · $en" : ($languages[0] === 'ar' ? $ar : $en);
    $document = '# '.($both ? 'المكوّنات · Components' : $label('دليل المكوّنات', 'Component guide'))."\n\n";
    $document .= match ($file) {
        'components.en.md' => '[Index](#index) · [Documentation](README.md) · [العربية](components.ar.md) · [Both languages](components.md)',
        'components.ar.md' => '[الفهرس](#index) · [التوثيق](README.md) · [اللغتان](components.md) · [English](components.en.md)',
        default => '[الفهرس](#index) · [العربية](components.ar.md) · [English](components.en.md) · [Index](#index)',
    }."\n\n";
    foreach ($languages as $lang) {
        $document .= $intro[$lang]."\n\n";
    }
    $document .= "<a id=\"index\"></a>\n\n## ".($both ? 'الفهرس · Index' : $label('المكوّنات حسب الاستخدام', 'Browse by task'))."\n\n";
    foreach ($categories as $en => $ar) {
        if ($both) {
            $document .= "<details>\n<summary>$ar · $en</summary>\n\n| English | العربية |\n| --- | ---: |\n";
            $document .= implode("\n", $index[$file][$en])."\n\n</details>\n\n";
        } else {
            $document .= '**'.$label($ar, $en)."**\n\n".implode(" ·\n", $index[$file][$en])."\n\n";
        }
    }
    if (in_array('ar', $languages, true)) {
        $document .= <<<'MD'
### أين تضع المثال؟

- **الحقول والعرض** — ضع سطر `use` في بداية الملف، ثم أدرج المكوّن في `$schema->components([...])`. استبدل `example` باسم فريد.
- **الإجراءات** — أضف الزر إلى قائمة الإجراءات وعرّف `save()` في المكوّن الأب. أرسل الإشعارات من داخل دالة التنفيذ.
- **الربط** — استخدم `wire:model` للحقول المتوافقة أو استمع إلى الحدث المذكور بجانب Blade. في نموذج HTML عادي، استخدم `name` وحدد وجهة الإرسال.
- **الإعدادات** — استخدم `camelCase` في PHP و`kebab-case` في Blade. قد تُستبدل `null` بترجمة أو معرّف عند العرض. احتفظ بأساليب Filament للتحقق من القيم والصلاحيات.

MD;
    }
    if (in_array('en', $languages, true)) {
        $document .= <<<'MD'

### Where does the example go?

- **Fields and display components** — move `use` to the file header. Put the expression in `$schema->components([...])` and replace `example` with a unique name.
- **Actions** — add buttons to an action list and implement `save()` on the host. Send a toast from an action handler.
- **Binding** — use `wire:model` on compatible fields or listen for the event beside the Blade example. For a plain HTML form, set `name` and a submit handler.
- **Options** — use camelCase in PHP and kebab-case in Blade. A `null` default may resolve to a translation or generated ID. Keep validation and authorization on the server.

MD;
    }
    foreach (array_keys($categories) as $group) {
        $document .= "\n".implode("\n\n", $sections[$file][$group])."\n";
    }
    saveGuide($file, $document);
}
$api = $examples = '';
foreach ($categories as $en => $ar) {
    $examples .= "### $en · $ar\n\n- ".implode("\n- ", $recipes[$en])."\n\n";
    $api .= "### $en · $ar\n\n".implode("\n\n", $methods[$en])."\n\n";
}
replaceIndex('php-api.md', $api);
replaceIndex('examples.md', $examples);
$safari = '';
foreach (array_chunk($checks, 10) as $i => $group) {
    $number = $i + 1;
    $safari .= "### Group $number · المجموعة $number\n\n".implode("\n\n", $group)."\n\n";
}
replaceIndex('safari.md', $safari);
