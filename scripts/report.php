<?php

declare(strict_types=1);

use Workbench\Examples;

require dirname(__DIR__).'/vendor/autoload.php';

function evidence(string $name): array
{
    return json_decode(file_get_contents("test-results/$name.json"), true, flags: JSON_THROW_ON_ERROR);
}

/** Reject duplicate fixtures even when the total count looks correct. */
function completeSamples(array $rows, array $dimensions, int $expected): bool
{
    if (count($rows) !== $expected) {
        return false;
    }

    $samples = [];
    foreach ($rows as $row) {
        $key = array_map(static fn ($dimension) => $row[$dimension], $dimensions);
        $samples[json_encode($key, JSON_THROW_ON_ERROR)] = true;
    }

    return count($samples) === $expected;
}

function publishContrastPairs(array $measurements): void
{
    $directory = 'docs/visual-evidence';
    if (! is_dir($directory) && ! mkdir($directory)) {
        throw new RuntimeException("Cannot create $directory");
    }

    $samples = array_column(array_filter($measurements, static fn ($row) => isset($row['sample'])), null, 'id');
    foreach (['command', 'dropdown', 'search-box', 'select', 'sidebar', 'slider'] as $id) {
        $name = $id === 'sidebar' ? 'ar-light-768' : 'ar-dark-375';
        $source = "$name-$id";
        $pair = $samples[$id] ?? null;
        if (! $pair || $pair['sample'] !== $source || $pair['name'] !== $name || $pair['reference']['ratio'] >= 4.5) {
            throw new RuntimeException("Missing measured reference pair for $id. Review any upstream color change.");
        }
        foreach (['reference', 'actual'] as $role) {
            $path = "test-results/catalog/$source-$role.png";
            if (! is_file($path) || ! copy($path, "$directory/$id-$role.png")) {
                throw new RuntimeException("Missing screenshot $path");
            }
        }
    }
}

$gallery = evidence((getenv('GALLERY_REPORT') ?: 'gallery').'/report');
$visual = evidence('catalog/report');
$access = evidence('accessibility');
$resizing = evidence('resize-chromium');
$semantics = evidence('semantics-chromium');
$reader = evidence('screen-reader-chromium');
$expectedReader = [];
foreach (['en', 'ar'] as $language) {
    foreach (['light', 'dark'] as $mode) {
        foreach (array_keys(Examples::catalog()) as $slug) {
            $expectedReader[] = ['lang' => $language, 'mode' => $mode, 'slug' => $slug, 'action' => $slug === 'skeleton' ? 'decorative' : 'focus'];
        }
    }
}
if ($reader['errors'] || $reader['results'] !== $expectedReader) {
    throw new RuntimeException('The screen reader page must pass in both languages and both themes.');
}
$slider = evidence('slider-reference');
if ($semantics['errors'] || ! completeSamples($semantics['results'], ['lang', 'mode', 'width'], 8)) {
    throw new RuntimeException('Incomplete or failed accessible name, pointer spacing or tab order checks.');
}
foreach ($semantics['results'] as $sample) {
    if (empty($sample['tabs']) || empty($sample['reverse']) || $sample['targets']['failures']
        || ! $sample['targets']['total'] || ! $sample['names'] || min($sample['names']) < 1) {
        throw new RuntimeException('Missing keyboard, pointer or role measurements for a catalog sample.');
    }
}
if ($slider['errors'] || ! completeSamples($slider['actual'], ['name', 'action'], 28) || $slider['actual'] !== $slider['reference']) {
    throw new RuntimeException('Slider reference interactions have not passed.');
}
foreach (['visual/report', 'accessible-visual/report'] as $report) {
    $states = evidence($report);
    if ($states['errors']
        || ! completeSamples($states['results'], ['id', 'name'], 380)
        || array_filter($states['results'], fn ($r) => $r['changed'] || $r['heightDifference'])) {
        throw new RuntimeException("Incomplete or failed state comparison in $report");
    }
}
$invalidColors = array_filter($visual['contrast'], static function (array $pair): bool {
    $reference = $pair['reference'];
    $actual = $pair['actual'];
    if ($actual['ratio'] < 4.5 || $actual['bg'] !== $reference['bg']) {
        return true;
    }

    return $reference['ratio'] < 4.5
        ? ($pair['adjusted']['fg'] ?? null) !== $actual['fg']
        : isset($pair['adjusted']);
});
if (! completeSamples($visual['contrast'], ['id', 'name'], 116) || $invalidColors) {
    throw new RuntimeException('The measured foregrounds must satisfy DGA §1.4.3.');
}
if ($visual['errors'] || $access['errors'] || $access['findings'] || $resizing['errors'] || $resizing['failures']) {
    throw new RuntimeException('Resolve browser errors and accessibility findings before reporting passing results.');
}

$intro = <<<'MD'
# Component migration matrix

[Documentation](README.md) / [Component guide](components.md) / [Verification report](migration-progress.md) / [العربية](component-migration-matrix.ar.md)

Expand a category to find the PHP class, native Filament base, tested examples and visual results for each component. For filtering and sorting, download the [complete nine-column matrix](component-migration-matrix.csv).

> **Unofficial community project**
>
> These results describe the tested fixtures. The Saudi Digital Government Authority has not certified this package.

MD;
$arabicCategories = [
    'Navigation' => 'التنقّل',
    'Data display' => 'عرض البيانات',
    'Actions & buttons' => 'الأزرار والإجراءات',
    'Data visualization' => 'الرسوم البيانية',
    'Form inputs' => 'حقول النماذج',
    'Overlays' => 'النوافذ والقوائم',
    'Feedback' => 'التنبيهات وحالات الانتظار',
    'App shell' => 'هيكل الصفحة',
    'Provider & utilities' => 'اللغة والمظهر',
];
$arabicApi = static function (string $slug): string {
    return match ($slug) {
        'command' => '[ترتيب النتائج في المتصفح وPHP](commands-and-sliders.ar.md)',
        'drawer', 'modal', 'slideout-menu', 'dropdown-menu', 'popover' => '[النوافذ التي تقيّد التركيز والتي تسمح بمغادرتها](overlays.ar.md)',
        'notification-toast' => '[قوائم الإشعارات الخاصة وFilament](notifications-and-tags.ar.md)',
        'slider' => '[المحاذاة والترتيب والمسافات](commands-and-sliders.ar.md)',
        'tag-input' => '[التحقق من القيم والإرسال](notifications-and-tags.ar.md)',
        'date-picker', 'date-range-picker' => 'قيم ISO وتحرير التاريخ الأصلي',
        'select', 'dropdown' => 'قائمة Filament الأصلية وواجهة Blade المنسدلة',
        'table', 'structured-list' => 'مصفوفات الصفوف وقوالب العرض',
        default => 'واجهة متوافقة مع Filament',
    };
};
$implementation = [];
$arabicImplementation = [];
$csv = fopen('php://temp', 'w+');
fputcsv($csv, ['Source Component', 'Filament Equivalent', 'Strategy', 'API Parity', 'Visual Parity', 'RTL', 'Dark', 'Tests', 'Status'], escape: '');
$native = $matched = $comparisons = $accessibleComparisons = 0;
$verification = json_decode(file_get_contents('workbench/resources/verification.json'), true, flags: JSON_THROW_ON_ERROR);
foreach (Examples::catalog() as $slug => $meta) {
    $class = new ReflectionClass(Examples::component($slug));
    $base = $class;
    do {
        $base = $base->getParentClass();
    } while (str_starts_with($base->getName(), 'FilamentDga'));
    $type = $base->getShortName();
    $custom = in_array($type, ['Component', 'Field'], true);
    $native += (int) ! $custom;
    $strategy = $custom ? 'Custom' : 'Extension';
    $shots = array_filter($visual['results'], fn ($r) => $r['id'] === $slug);
    $passed = count(array_filter($shots, fn ($r) => ! $r['changed'] && ! $r['heightDifference']));
    $accessible = count(array_filter($shots, fn ($r) => ! $r['accessibleChanged'] && ! $r['heightDifference'] && (! $r['changed'] || $r['adjusted'])));
    $resized = array_filter($resizing['results'], fn ($r) => $r['id'] === $slug);
    if ($accessible !== 20 || ! completeSamples($resized, ['lang', 'mode', 'width', 'scale', 'text'], 12)) {
        throw new RuntimeException("Incomplete or failing accessibility comparisons for $slug");
    }
    $accessibleComparisons += $accessible;
    $checks = array_filter($gallery, fn ($r) => $r['item'] === $slug
        && empty($r['errors']) && $r['violations'] === []
        && ($r['comparisonImages'] ?? null) === 2
        && $r['direction'] === ($r['lang'] === 'ar' ? 'rtl' : 'ltr'));
    $narrow = array_filter($access['results'], fn ($r) => $r['id'] === $slug);
    if (! completeSamples($shots, ['name'], 20)
        || ! completeSamples($checks, ['lang', 'mode'], 4)
        || ! completeSamples($narrow, ['lang', 'mode', 'state'], 12)
        || count(array_filter($checks, fn ($r) => $r['lang'] === 'ar')) !== 2
        || count(array_filter($checks, fn ($r) => $r['mode'] === 'dark')) !== 2) {
        throw new RuntimeException("Incomplete evidence for $slug");
    }
    $matched += (int) ($passed === 20);
    $comparisons += $passed;
    $samples = [];
    foreach ($shots as $shot) {
        if (empty($shot['sample'])) {
            continue;
        }

        $language = substr($shot['name'], 0, 2);
        $samples[$language] = $shot['name'];
        foreach (['reference', 'actual'] as $role) {
            if (! is_file("test-results/catalog/{$shot['name']}-$slug-$role.png")) {
                throw new RuntimeException("Missing $role gallery image for $slug.");
            }
        }
    }
    $record = $verification[$slug] ?? null;
    if (! $record || ! isset($samples['ar'], $samples['en']) || $record['samples'] !== $samples
        || $record['total'] !== count($shots) || $record['original'] !== $passed || $record['accessible'] !== $accessible) {
        throw new RuntimeException("Stale or incomplete gallery comparison for $slug. Run npm run catalog first.");
    }
    $result = $passed === 20 ? 'Passed' : '[Adjusted](migration-progress.md#visual-comparison)';
    $api = match ($slug) {
        'command' => '[Client and PHP scorers](commands-and-sliders.md)',
        'drawer', 'modal', 'slideout-menu', 'dropdown-menu', 'popover' => '[Modal and nonmodal](overlays.md)',
        'notification-toast' => '[Scoped and Filament stores](notifications-and-tags.md)',
        'slider' => '[Alignment, order and spacing](commands-and-sliders.md)',
        'tag-input' => '[Candidate and submit validation](notifications-and-tags.md)',
        'date-picker', 'date-range-picker' => 'ISO values, native date editing',
        'select', 'dropdown' => 'Native select + Blade combobox',
        'table', 'structured-list' => 'Row arrays and templates',
        default => 'Adapted',
    };
    $name = $meta['name'];
    $phpClass = $class->getShortName();
    $group = $meta['category'];
    $mapping = "[$name](component-inventory.md#$slug) · [`$phpClass`](../src/Components/$phpClass.php)";
    $implementation[$group][] = "**$mapping**\n\n$strategy · `$type` · $api\n\n".
        "Visual $passed → $accessible · RTL 2/2 · Dark 2/2 · $result · [Examples](examples.md#$slug)";
    $arabicResult = $passed === 20 ? 'ناجح' : '[مُعدّل](migration-progress.ar.md#visual-comparison)';
    $arabicStrategy = $custom ? 'مكوّن مخصص' : 'امتداد Filament';
    $arabicMapping = "[{$meta['ar']}](component-inventory.ar.md#$slug) · [`$phpClass`](../src/Components/$phpClass.php)";
    $arabicImplementation[$group][] = "**$arabicMapping**\n\n$arabicStrategy · `$type` · ".$arabicApi($slug)."\n\n".
        "التطابق البصري $passed → $accessible · RTL 2/2 · الوضع الداكن 2/2 · $arabicResult · [الأمثلة](examples.ar.md#$slug)";
    $plain = static fn (string $link) => preg_replace('/\[(.*?)\]\(.*?\)/', '$1', $link);
    fputcsv($csv, [
        $name, $phpClass, "$strategy ($type)", $plain($api), "$passed/20 original, $accessible/20 adjusted",
        '2 of 2', '2 of 2', "docs/examples.md#$slug", $plain($result),
    ], escape: '');
}
$total = count(Examples::catalog());
$custom = $total - $native;
$shots = $total * 20;
$intro .= <<<MD

## Results at a glance

| Measurement | Passed |
| --- | ---: |
| Dedicated PHP classes and Blade views | $total / $total |
| Components with every original screenshot matched | $matched / $total |
| Screenshots against original React | $comparisons / $shots |
| Screenshots after contrast adjustment | $accessibleComparisons / $shots |

The package includes **$native native extensions** and **$custom custom components**. Each entry passed 12 narrow-layout checks and 12 resize and ARIA checks. The [catalog tests](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Feature/GalleryExampleTest.php) exercise both languages.

## How to read a result

- **Strategy** names the Filament base. An extension specializes a native control. A custom component uses a schema component or field as its base.
- **API parity** describes the Laravel adaptation. Review [property mappings](component-inventory.md) for callbacks, slots and configuration. Native Filament methods can differ from the Blade API.
- **Visual parity** shows original matches → contrast-adjusted matches out of 20. The [comparison method](migration-progress.md#visual-comparison) uses five widths, both languages and both modes. It checks equal heights and pixel differences at threshold 0.1.
- **RTL and dark** count gallery previews for both rendering paths. **Adjusted** identifies a measured contrast change. See the [manual accessibility checks](accessibility.md) for the remaining review.

MD;
foreach ($implementation as $group => $rows) {
    $intro .= "\n<details>\n<summary>$group (".count($rows).")</summary>\n\n";
    $intro .= implode("\n\n---\n\n", $rows)."\n\n</details>\n";
}
$intro .= <<<'MD'

## Additional Filament coverage

These panel features fall outside the 70-component count. See the [native field styles](https://github.com/JoDeveloper/filament-dga-components/blob/main/resources/css/fields.css) and [panel selectors](https://github.com/JoDeveloper/filament-dga-components/blob/main/resources/css/panel.css).

**Shell** — Full mode adds sidebar, active links, groups, topbar, page headings, menu triggers, breadcrumbs and footer styling.

Panel scoping tests. Tenant switching, collapsed navigation and every mobile path need host checks.

**Forms** — Native field wrappers, focus, labels, controls, validation, upload, rich text and nested containers.

State, conditional fields, repeaters and validation tested. Builder plugins and editor toolbars need application fixtures.

**Tables** — Table containers, headers, rows, native selection and filters, status column and filter.

Query and interaction tests. Bulk actions, summaries and grouping inherit Filament behavior.

**Layout** — Sections, tabs, nested schemas, dialogs and dropdowns.

Modal keyboard and Livewire wizard exercises. Native slide-overs and custom grids need host review.

**Feedback** — Native notification bridge and dedicated Blade status, toast and progress views.

Gallery samples. Check live announcements with assistive technology.

**Authentication** — Shared simple page, form and button rules.

Demo login uses sample data. Check real registration, reset and verification in the host.

**Dashboards** — Widget surfaces, metrics, SVG charts and fields.

Arabic dashboard fixture. Native chart plugins and application dashboard filters need review.
MD;
$arabicIntro = <<<MD
<div dir="rtl" lang="ar">

# مصفوفة ترحيل المكوّنات

[التوثيق](README.ar.md) / [دليل المكوّنات](components.ar.md) / [تقرير التحقّق](migration-progress.ar.md) / [English](component-migration-matrix.md)

افتح الفئة للاطّلاع على صنف PHP، وصنفه الأساسي في Filament، وأمثلة التشغيل، ونتائج المقارنة البصرية لكل مكوّن. لتنزيل البيانات وفرزها استخدم [المصفوفة الكاملة ذات الأعمدة التسعة](component-migration-matrix.csv).

> **مشروع مجتمعي مستقل وغير رسمي**
>
> تصف النتائج أمثلة الاختبار الموجودة في هذا المستودع. لم تعتمد هيئة الحكومة الرقمية السعودية هذه الحزمة.

## ملخّص النتائج

| القياس | النتيجة |
| --- | ---: |
| أصناف PHP وواجهات Blade المخصّصة | $total / $total |
| المكوّنات التي تطابقت فيها كل الصور الأصلية | $matched / $total |
| الصور المقارنة مع React الأصلي | $comparisons / $shots |
| الصور بعد تعديل التباين | $accessibleComparisons / $shots |

تضم الحزمة **$native امتدادات أصلية** و**$custom مكوّنًا مخصصًا**. اجتاز كل سجل 12 فحصًا للشاشات الضيقة و12 فحصًا لتغيير الحجم وARIA. تختبر [اختبارات الفهرس](https://github.com/JoDeveloper/filament-dga-components/blob/main/tests/Feature/GalleryExampleTest.php) اللغتين العربية والإنجليزية.

## طريقة قراءة النتائج

- يحدّد **الأسلوب** أساس Filament. يخصص الامتداد عنصر تحكم أصليًا، بينما يستخدم المكوّن المخصص عنصر schema أو field كأساس.
- يصف **توافق الواجهة** تكييف Laravel. راجع [خرائط الخصائص](component-inventory.ar.md) للدوال الراجعة والمحتوى والإعدادات. قد تختلف دوال Filament الأصلية عن واجهة Blade.
- يوضح **التطابق البصري** عدد المطابقات الأصلية ثم المطابقات بعد تعديل التباين من أصل 20. تستخدم [طريقة المقارنة](migration-progress.ar.md#visual-comparison) خمسة عروض وكلتا اللغتين والوضعين، وتتحقق من تساوي الارتفاعات وفروق البكسل بعتبة 0.1.
- يبيّن **RTL والوضع الداكن** معاينات المعرض لمساري العرض. وتدل كلمة **مُعدّل** على تعديل موثّق بقياس التباين. راجع [فحوص إمكانية الوصول اليدوية](accessibility.ar.md) لبقية المراجعة.

MD;
foreach ($arabicImplementation as $group => $rows) {
    $arabicIntro .= "\n<details>\n<summary>".($arabicCategories[$group] ?? throw new RuntimeException("Translate category $group.")).' ('.count($rows).")</summary>\n\n";
    $arabicIntro .= implode("\n\n---\n\n", $rows)."\n\n</details>\n";
}
$arabicIntro .= <<<'MD'

## تغطية Filament الإضافية

تقع خصائص اللوحة التالية خارج عدّ المكوّنات السبعين. راجع [أنماط الحقول الأصلية](https://github.com/JoDeveloper/filament-dga-components/blob/main/resources/css/fields.css) و[محدّدات اللوحة](https://github.com/JoDeveloper/filament-dga-components/blob/main/resources/css/panel.css).

**هيكل التطبيق** — يضيف الوضع الكامل الشريط الجانبي والروابط النشطة والمجموعات والشريط العلوي وعناوين الصفحات ومشغّلات القوائم ومسارات التنقّل والتذييل. تحتاج اختبارات نطاق اللوحة وتبديل المستأجر والتنقّل المطوي وكل مسار للهواتف إلى التحقّق في التطبيق المضيف.

**النماذج** — تغطي الاختبارات أغلفة الحقول الأصلية والتركيز والتسميات وعناصر التحكّم والتحقّق والرفع والنص المنسّق والحاويات المتداخلة. تحتاج إضافات Builder وأشرطة أدوات المحرر إلى أمثلة من التطبيق المضيف.

**الجداول** — تغطي الاختبارات حاويات الجداول والعناوين والصفوف والتحديد والمرشّحات الأصلية وعمود الحالة ومرشّحه. ترث الإجراءات الجماعية والملخصات والتجميع من Filament، لذلك تحقّق منها في التطبيق المضيف.

**التخطيط** — تغطي الاختبارات الأقسام والتبويبات والمخططات المتداخلة ونوافذ الحوار والقوائم المنسدلة. تحتاج الشرائح الأصلية والشبكات المخصصة إلى مراجعة في التطبيق المضيف.

**التنبيهات** — تغطي العينات جسر إشعارات Filament ومشاهد الحالة والوسوم والإشعارات المنبثقة ومؤشرات التقدم في Blade. راجع الإعلانات المباشرة باستخدام التقنية المساعدة.

**المصادقة** — تشترك الصفحات البسيطة والنماذج والأزرار في القواعد نفسها. يستخدم تسجيل الدخول التجريبي بيانات عينة، فتحقّق من التسجيل وإعادة ضبط كلمة المرور والتحقق في التطبيق المضيف.

**لوحات المعلومات** — تغطي الأسطح والمؤشرات والرسوم SVG والحقول. تحتاج إضافات الرسوم البيانية الأصلية ومرشّحات لوحة التطبيق إلى مراجعة إضافية.

</div>
MD;
publishContrastPairs($visual['contrast']);
rewind($csv);
file_put_contents('docs/component-migration-matrix.csv', stream_get_contents($csv));
fclose($csv);
file_put_contents('docs/component-migration-matrix.md', $intro."\n");
file_put_contents('docs/component-migration-matrix.ar.md', $arabicIntro."\n");
echo "$native native, $custom custom, $matched full original matches, $comparisons original and $accessibleComparisons AA screenshot matches.\n";
