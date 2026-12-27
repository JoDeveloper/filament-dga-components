<?php

declare(strict_types=1);

use Workbench\Examples;
use Workbench\Variants;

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

/** Keep tables short. The linked demo includes the complete sample data and markup. */
function variantSettings(array $changes, bool $ar): string
{
    $settings = [];
    foreach ($changes as $key => $value) {
        if (is_null($value)) {
            $settings[] = ($ar ? 'احذف ' : 'Omit ')."`$key`";
        } elseif (is_array($value) || (is_string($value) && (mb_strlen($value) > 30 || preg_match('/[\r\n|`<>]/', $value)))) {
            $settings[] = "`$key`";
        } else {
            $settings[] = "`$key = ".var_export($value, true)."`";
        }
    }

    return implode(' · ', $settings);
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
$variantSections = $sections = $index = $methods = $checks = $recipes = [];
foreach ($catalog as $slug => $meta) {
    $row = $usage[$slug];
    $class = new ReflectionClass(Examples::component($slug));
    $name = $class->getShortName();
    $base = $class;
    while (str_starts_with($base->getName(), 'FilamentDga\\')) {
        $base = $base->getParentClass();
    }
    $view = "resources/views/components/$slug.blade.php";
    $template = file_get_contents($root.'/'.$view);
    $defaults = bladeDefaults($template);
    preg_match('/@props\(\[(.*?)\]\)/s', $template, $definition);
    preg_match_all("/'(\w+)'\s*=>\s*'([^']+)'/", $definition[1], $pairs);
    $stringDefaults = array_combine($pairs[1], $pairs[2]);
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
    $examples = [];
    foreach (['en', 'ar'] as $lang) {
        $ar = $lang === 'ar';
        $title = $ar ? $meta['ar'] : $titleEn;
        $path = $ar ? 'components.ar.md' : 'components.md';
        $link = "[$title]($path#$slug)";
        $recipes[$lang][$category][] = "<a id=\"$slug\"></a>$link";
        $methods[$lang][$category][] = "**$link** · `{$base->getShortName()}`\n\n$sources\n\n$shortcuts";
        $state = $ar ? arabicState($row['binding']) : $row['binding'];
        $summary = $ar ? 'الربط والمثال الإنجليزي' : 'Binding and Arabic check';
        $alternative = $ar
            ? "[المثال بالإنجليزية](components.en.md#$slug)"
            : "{$row['check']['ar']}\n\n[المثال العربي](components.ar.md#$slug)";
        $checks[$lang][] = "**$link** — {$row['check'][$lang]}\n\n".
            "<details>\n<summary>$summary</summary>\n\n$state\n\n$alternative\n\n</details>";

        [$php, $blade] = Examples::snippets($slug, Examples::props($slug, $ar));
        $check = $ar ? 'فحص الوصول' : 'Accessibility check';
        $before = $ar ? "<div dir=\"ltr\">\n\n" : '';
        $after = $ar ? "</div>\n\n" : '';
        $example = "{$row[$lang]}\n\n**Filament**\n\n{$before}```php\n$php\n```\n\n$after";
        $example .= "**Blade** · $state\n\n{$before}```blade\n$blade\n```\n\n$after";
        $baseProps = Examples::props($slug, $ar) + $stringDefaults;
        $variantPath = $ar ? 'variants.ar.md' : 'variants.md';
        $alternates = Variants::for($slug, $ar);
        $explore = $ar ? 'تصفّح الأنماط والحالات' : 'Explore variants and states';
        $example .= "[$explore]($variantPath#$slug)\n\n";
        if ($slug === 'tabs') {
            $url = Variants::url($slug, $ar, 'vertical');
            [$verticalPhp, $verticalBlade] = Examples::snippets($slug, $alternates['vertical']['props']);
            $example .= $ar
                ? "**[التبويبات الرأسية]($url)**\n\nاستخدم `->vertical()` في Filament أو `orientation=\"vertical\"` في Blade. تنقّل بالسهمين ↑ و↓، وانتقل إلى التبويب الأول أو الأخير بمفتاحَي Home وEnd.\n\n"
                : "**[Vertical tabs]($url)**\n\nUse `->vertical()` in Filament or `orientation=\"vertical\"` in Blade. Press ↑ or ↓ to move between tabs. Home and End jump to the first and last tabs.\n\n";
            $example .= "{$before}```php\n$verticalPhp\n```\n\n```blade\n$verticalBlade\n```\n\n$after";
        }

        $default = Variants::url($slug, $ar);
        $list = "<a id=\"$slug\"></a>\n\n## $title\n\n";
        $list .= $ar
            ? "[المثال الافتراضي]($default) · [طريقة الاستخدام]($path#$slug) · [الفهرس](#index)\n\n| جرّب النمط | الإعدادات |\n"
            : "[Default demo]($default) · [Usage and API]($path#$slug) · [Back to index](#index)\n\n| Try a variant | Settings |\n";
        $list .= "| --- | --- |\n";
        $fields = ['size', 'orientation', 'variant', 'tone', 'shape', 'appearance', 'type', 'layout', 'align', 'side', 'position', 'activationMode', 'thumbAlignment', 'chipVariant', 'status', 'mode', 'dir'];
        $defaultsRow = array_intersect_key($baseProps, array_flip($fields));
        if ($defaultsRow) {
            $nameDefault = $ar ? 'الإعداد الافتراضي' : 'Default settings';
            $list .= "| [$nameDefault]($default) | ".variantSettings($defaultsRow, $ar)." |\n";
        }
        foreach ($alternates as $id => $variant) {
            $url = Variants::url($slug, $ar, (string) $id);
            $settings = variantSettings($variant['changes'], $ar);
            if ($variant['component'] !== $slug) {
                $settings = '`'.class_basename(Examples::component($variant['component'])).'` · '.$settings;
            }
            $list .= "| [{$variant['label']}]($url) | $settings |\n";
        }
        $variantSections[$lang][$category][] = $list;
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
        $inventory = $label('component-inventory.ar.md', 'component-inventory.md');
        $section .= '['.$label('الفهرس', 'Back to index').'](#index) · ['.$label('خصائص المصدر', 'Properties')."]($inventory#$slug)";
        $section .= $lang === 'ar'
            ? " · [المثال](components.ar.md#$slug) · [English](components.en.md#$slug)"
            : " · [English](components.en.md#$slug) · [Arabic](components.ar.md#$slug)";
        $sections[$file][$category][] = $section;
    }
}
foreach ($editions as $file => $languages) {
    $ar = $languages[0] === 'ar';
    $document = $ar ? <<<'MD'
<div dir="rtl" lang="ar">

# دليل المكوّنات

[التوثيق](README.ar.md) · [التثبيت](installation.ar.md) · [الأمثلة](examples.ar.md) · [الأنماط](variants.ar.md) · [English](components.md)

اختر مكوّنًا للاطّلاع على مثالَي Filament وBlade. افتح «الطرق والقيم الافتراضية» لمعرفة الإعدادات المتاحة.

**مشروع مستقل غير رسمي.** لم تصدر هيئة الحكومة الرقمية السعودية هذه الحزمة ولم تعتمدها.

<a id="index"></a>

## الفهرس

MD
        : <<<'MD'
# Component guide

[Documentation](README.md) · [Installation](installation.md) · [Examples](examples.md) · [Variants](variants.md) · [العربية](components.ar.md)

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
    if ($ar) {
        $document .= "\n\n</div>";
    }
    saveGuide($file, $document);
}

foreach (['en' => '.md', 'ar' => '.ar.md'] as $lang => $suffix) {
    $ar = $lang === 'ar';
    $guide = $ar ? <<<'MD'
<div dir="rtl" lang="ar">

# أنماط المكوّنات وحالاتها

[التوثيق](README.ar.md) · [دليل المكوّنات](components.ar.md) · [English](variants.md)

اختر نمطًا لفتح مثال تفاعلي بالعربية ونسخ شيفرة Filament أو Blade. جرّب [التبويبات الرأسية](https://jodeveloper.github.io/filament-dga-components/#ar/tabs/vertical)، ثم بدّل لغة المثال والشيفرة فقط من **EN / عربي** في المعاينة التفاعلية. اختر **RTL / LTR** لضبط اتجاه الكتابة بشكل مستقل. يحتفظ الرابط بالإعدادين، ويعيد زر الضبط المثال الافتراضي ولغة الصفحة.

توضّح الجداول ما يتغيّر في كل مثال. للخصائص التي تحتوي على قوائم أو نصوص طويلة، يظهر اسم الخاصية فقط. افتح المثال للاطّلاع على القيم كاملة. تستخدم المعاينة Blade، وقد تختلف عناصر Filament الأصلية في الشكل وطريقة التفاعل. تتطلّب إجراءات الخادم تشغيل [المعرض المحلي](../CONTRIBUTING.ar.md#offline-demo).

**مشروع مجتمعي غير رسمي ومستقل عن هيئة الحكومة الرقمية السعودية.**

<a id="index"></a>

## الفهرس

MD
        : <<<'MD'
# Component variants and states

[Documentation](README.md) · [Component guide](components.md) · [العربية](variants.ar.md)

Choose a variant to open a live example and copy its Filament or Blade code. Try [vertical tabs](https://jodeveloper.github.io/filament-dga-components/#tabs/vertical), then use **EN / عربي** in Live preview to change just the sample and code. **LTR / RTL** sets the writing direction independently. The URL keeps both settings. Reset restores the default example and the page language.

The tables show what changes for each example. Lists and long strings appear by property name. Open the example for the complete values. The preview uses Blade. Native Filament controls can differ in appearance and interaction. Server actions require the [local gallery](../CONTRIBUTING.md#offline-demo).

**Unofficial community project.** Independent of the Saudi Digital Government Authority.

<a id="index"></a>

## Find a component

MD;
    $api = $examples = $safari = '';
    foreach ($categories as $group => $arabic) {
        $title = $lang === 'ar' ? $arabic : $group;
        $guide .= "\n**$title**\n\n".implode(" ·\n", $index['components'.$suffix][$group])."\n";
        $examples .= "**$title**\n\n".implode(" ·\n", $recipes[$lang][$group])."\n\n";
        $items = $methods[$lang][$group];
        $api .= "<details>\n<summary>$title (".count($items).")</summary>\n\n".
            implode("\n\n---\n\n", $items)."\n\n</details>\n\n";
    }
    foreach (array_chunk($checks[$lang], 10) as $i => $group) {
        $number = $i + 1;
        $heading = $lang === 'ar' ? "<a id=\"group-$number\"></a>\n\n### المجموعة $number" : "### Group $number";
        $safari .= "$heading\n\n".implode("\n\n", $group)."\n\n";
    }
    foreach (array_keys($categories) as $group) {
        $guide .= "\n".implode("\n", $variantSections[$lang][$group]);
    }
    saveGuide('variants'.$suffix, $guide.($ar ? "\n</div>" : ''));
    replaceIndex('php-api'.$suffix, $api);
    replaceIndex('examples'.$suffix, $examples);
    replaceIndex('safari'.$suffix, $safari);
}
