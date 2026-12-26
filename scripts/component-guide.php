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
$editions = ['components.md' => ['en', 'ar'], 'components.ar.md' => ['ar'], 'components.en.md' => ['en']];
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
    $titleEn = match ($slug) {
        'input-otp' => 'One-time password (OTP)',
        'dga-provider' => 'DGA provider',
        'second-nav-header' => 'Secondary navigation',
        'saudi-riyal' => 'Saudi riyal',
        'textarea' => 'Text area',
        default => ucfirst(str_replace('-', ' ', $slug)),
    };
    $category = $meta['category'];
    if (! isset($categories[$category])) {
        throw new RuntimeException("Translate category $category.");
    }
    $recipes[$category][] = "<a id=\"$slug\"></a>[$titleEn](components.md#$slug)";
    $methods[$category][] = "**[$titleEn](components.md#$slug)** · `{$base->getShortName()}`\n\n$sources\n\n$shortcuts";
    $checks[] = "**[$titleEn](components.md#$slug)** — {$row['check']['en']}\n\n".
        "<details>\n<summary>Binding and Arabic check</summary>\n\n{$row['binding']}\n\n".
        "{$row['check']['ar']}\n\n[المثال العربي](components.ar.md#$slug)\n\n</details>";
    $examples = [];
    foreach (['en', 'ar'] as $lang) {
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
        $lang = $languages[0];
        $label = fn ($ar, $en) => $lang === 'ar' ? $ar : $en;
        $title = $label($meta['ar'], $titleEn);
        $index[$file][$category][] = "[$title](#$slug)";
        $section = "<a id=\"$slug\"></a>\n\n## $title\n\n{$examples[$lang]}\n\n";
        $summary = $label('الطرق والقيم الافتراضية', 'API and defaults');
        $baseLabel = $label('الصنف الأساسي', 'Filament base');
        $propertyLabel = $label('قيم Blade الافتراضية', 'Blade defaults by value');
        $methodsLabel = $label('طرق PHP', 'PHP methods');
        $section .= "<details>\n<summary>$summary</summary>\n\n$sources\n\n";
        $section .= "**$baseLabel** · `{$base->getName()}`\n\n**$methodsLabel**\n\n`make()`, `dga()`, $shortcuts\n\n";
        $section .= "**$propertyLabel**\n\n$defaults\n\n</details>\n\n";
        if ($both) {
            $section .= "<details>\n<summary>Arabic example</summary>\n\n**{$meta['ar']}**\n\n{$examples['ar']}\n\n</details>\n\n";
        }
        $section .= '['.$label('الفهرس', 'Back to index').'](#index) · ['.$label('خصائص المصدر', 'Properties')."](component-inventory.md#$slug)";
        $section .= $lang === 'ar'
            ? " · [المثال](components.ar.md#$slug) · [English](components.en.md#$slug)"
            : " · [English](components.en.md#$slug) · [Arabic](components.ar.md#$slug)";
        $sections[$file][$category][] = $section;
    }
}
foreach ($editions as $file => $languages) {
    $ar = $languages[0] === 'ar';
    $document = $ar ? <<<'MD'
# دليل المكوّنات

[التوثيق](README.ar.md) · [التثبيت](../README.ar.md) · [English](components.md)

اختر مكوّنًا للاطّلاع على مثالَي Filament وBlade. افتح «الطرق والقيم الافتراضية» لمعرفة الإعدادات المتاحة.

**مشروع مستقل غير رسمي.** لم تصدر هيئة الحكومة الرقمية السعودية هذه الحزمة ولم تعتمدها.

<a id="index"></a>

## الفهرس

MD
        : <<<'MD'
# Component guide

[Documentation](README.md) · [Installation](installation.md) · [Examples](examples.md) · [العربية](components.ar.md)

Choose a component to see its Filament and Blade examples. Open **API and defaults** for methods and configuration.

**Unofficial community project.** Independent of the Saudi Digital Government Authority.

<a id="index"></a>

## Find a component

MD;
    foreach ($categories as $en => $arabic) {
        $links = $index[$file][$en];
        $title = $ar ? $arabic : $en;
        $document .= "\n**$title**\n\n".implode(" ·\n", $links)."\n";
    }
    $document .= $ar ? <<<'MD'

<details>
<summary>أين أضع المثال؟</summary>

- انقل سطر `use` إلى بداية الملف وأضف الحقل أو مكوّن العرض إلى `$schema->components([...])`. استبدل `example` باسم فريد.
- ضع الأزرار في قائمة الإجراءات وعرّف `save()` في المكوّن الأب. أرسل الإشعارات من دالة التنفيذ.
- استخدم `wire:model` عند ربط الحقول المتوافقة، أو `name` في نموذج HTML عادي.
- استخدم `camelCase` للخصائص في PHP و`kebab-case` للسمات في Blade. قد تتحوّل `null` إلى تسمية مترجمة أو معرّف عند العرض.

</details>
MD
        : <<<'MD'

<details>
<summary>Where do I put the code?</summary>

- Move `use` to the file header. Put fields and display components in `$schema->components([...])`. Give each a unique name in place of `example`.
- Add buttons to an action list and implement `save()` on the host. Send toasts from an action handler.
- Bind compatible fields with `wire:model` or use `name` for plain HTML forms. Verify the value and permissions on the server.
- Use camelCase in PHP and kebab-case in Blade. A `null` default may resolve to a translation or generated ID.

</details>
MD;
    if (count($languages) === 2) {
        $document .= "\n\n<details>\n<summary>About the Arabic examples</summary>\n\n".
            "**مشروع مستقل غير رسمي.** لم تصدر هيئة الحكومة الرقمية السعودية هذه الحزمة ولم تعتمدها.\n\n".
            "[دليل المكوّنات بالعربية](components.ar.md)\n\n</details>";
    }
    foreach (array_keys($categories) as $group) {
        $document .= "\n\n".implode("\n\n", $sections[$file][$group]);
    }
    saveGuide($file, $document);
}
$api = $examples = '';
foreach (array_keys($categories) as $group) {
    $examples .= "**$group**\n\n".implode(" ·\n", $recipes[$group])."\n\n";
    $api .= "<details>\n<summary>$group (".count($methods[$group]).")</summary>\n\n".
        implode("\n\n---\n\n", $methods[$group])."\n\n</details>\n\n";
}
replaceIndex('php-api.md', $api);
replaceIndex('examples.md', $examples);
$safari = '';
foreach (array_chunk($checks, 10) as $i => $group) {
    $number = $i + 1;
    $safari .= "### Group $number\n\n".implode("\n\n", $group)."\n\n";
}
replaceIndex('safari.md', $safari);
