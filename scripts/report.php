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
# Component migration matrix · مصفوفة الترحيل

**Unofficial community project.** This package is not issued, maintained, endorsed or certified by Saudi Arabia’s Digital Government Authority (DGA).

**مشروع مستقل غير رسمي.** لا تتبع الحزمة هيئة الحكومة الرقمية السعودية، ولم تصدرها الهيئة أو تعتمدها ولا تتولى صيانتها.

[Complete guide for all 70 components · دليل المكونات السبعين](components.md) · [Safari and VoiceOver checks · فحص قارئ الشاشة](safari.md)

Each family links to its source inventory, PHP implementation example and Blade example. **Adapted** means a dedicated PHP API exists with Filament state or configuration. It does not assert equivalence for every React prop, compound child, callback or combination. [PHP methods](php-api.md) and [integration differences](migration-progress.md) describe the available interface.

The two visual columns compare **Blade** defaults at five widths in Arabic and English, light and dark. The first uses the original React output. The second substitutes only foregrounds measured below 4.5:1 on the reference page. Both require equal height and zero differing pixels at pixelmatch threshold 0.1. The [contrast check](../tests/Browser/contrast.mjs) also verifies the corrected foreground and unchanged background. RTL and dark count gallery cases including both PHP and Blade previews. The tests column links to the examples exercised by the [catalog tests](../tests/Feature/GalleryExampleTest.php). Each row also passed twelve narrow-layout checks and twelve resize and ARIA checks. See the [DGA and WCAG review](accessibility.md) for manual checks.

يعرض الجدول عدد الحالات المتطابقة بصرياً من أصل عشرين لكل مكوّن قبل تصحيح تباين النص في المرجع وبعده. يشمل اختبار المعرض واجهتَي PHP وBlade. لا تثبت هذه العينات اكتمال جميع الخصائص أو المطابقة الرسمية.

| Source Component | Filament Equivalent | Strategy | PHP mapping | Upstream | DGA AA | RTL | Dark | Tests | Status |
|---|---|---|---|---|---|---|---|---|---|
MD;
$examples = <<<'MD'
# Component examples · أمثلة المكونات

**Unofficial community project.** This package is not issued, maintained, endorsed or certified by Saudi Arabia’s Digital Government Authority (DGA).

**مشروع مستقل غير رسمي.** لا تتبع الحزمة هيئة الحكومة الرقمية السعودية، ولم تصدرها الهيئة أو تعتمدها ولا تتولى صيانتها.

[Complete guide for all 70 components · دليل المكونات السبعين](components.md) · [Safari and VoiceOver checks · فحص قارئ الشاشة](safari.md)

Use the PHP expression in a Filament schema or the appropriate action list. Move the import to the top of the file. Give each field and action a unique name. Send a toast from a handler. The submit button expects a Livewire save method. The field example uses trusted static HTML. Standalone views require the [layout assets](architecture.md#standalone-layout). These snippets come from the same fixtures as the interactive gallery. The introductory descriptions are from the upstream catalog. Check the migration matrix for differences in PHP.

ضع عبارة PHP ضمن المخطط أو قائمة الإجراءات، وانقل سطر الاستيراد إلى بداية الملف. استخدم أسماء فريدة للحقول والإجراءات. أرسِل الإشعارات داخل معالج الحدث. يفترض مثال الزر وجود دالة حفظ في مكون Livewire. أضف ملفات التنسيق والبرمجة مرة واحدة عند استخدام Blade خارج اللوحة. تصف الفقرات التعريفية المكوّن الأصلي. راجع مصفوفة الترحيل لمعرفة الفروق.

MD;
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
    $result = $passed === 20 ? 'Passed' : 'Passed with [AA correction](migration-progress.md#visual-comparison)';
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
    $intro .= "\n| [$name](component-inventory.md#$slug) | [$type](../src/Components/$phpClass.php) | $strategy | $api | $passed/20 | $accessible/20 | 2/2 | 2/2 | [PHP + Blade](examples.md#$slug) | $result |";
    $examples .= "\n<a id=\"$slug\"></a>\n\n## $name · ".$meta['ar']."\n\n".$meta['description']."\n\n".$meta['descriptionAr']."\n\n";
    foreach ([true, false] as $ar) {
        [$php, $blade] = Examples::snippets($slug, Examples::props($slug, $ar));
        $examples .= ($ar ? '### العربية' : '### English')."\n\n```php\n$php\n```\n\n```blade\n$blade\n```\n\n";
    }
}
$total = count(Examples::catalog());
$custom = $total - $native;
$intro .= "\n\n$total dedicated APIs and Blade views. $native native extensions and $custom custom families. $matched families matched every raw screenshot. $comparisons of ".($total * 20)." raw catalog comparisons matched. $accessibleComparisons of ".($total * 20)." passed with DGA text contrast requirements.\n\n";
$intro .= <<<'MD'
## Additional Filament coverage

These panel features are separate from the source denominator. See the [native field styles](../resources/css/fields.css) and [panel selectors](../resources/css/panel.css).

| Surface | Scope | Evidence and limits |
|---|---|---|
| Shell | Full mode adds sidebar, active links, groups, topbar, page headings, menu triggers, breadcrumbs and footer styling. | Panel scoping tests. Tenant switching, collapsed navigation and every mobile path need host checks. |
| Forms | Native field wrappers, focus, labels, controls, validation, upload, rich text and nested containers. | State, conditional fields, repeaters and validation tested. Builder plugins and editor toolbars need application fixtures. |
| Tables | Table containers, headers, rows, native selection and filters, status column and filter. | Query and interaction tests. Bulk actions, summaries and grouping inherit Filament behavior. |
| Layout | Sections, tabs, nested schemas, dialogs and dropdowns. | Modal keyboard and Livewire wizard exercises. Native slide-overs and custom grids need host review. |
| Feedback | Native notification bridge and dedicated Blade status, toast and progress views. | Gallery samples. Check live announcements with assistive technology. |
| Authentication | Shared simple page, form and button rules. | Demo login uses sample data. Check real registration, reset and verification in the host. |
| Dashboards | Widget surfaces, metrics, SVG charts and fields. | Arabic dashboard fixture. Native chart plugins and application dashboard filters need review. |
MD;
publishContrastPairs($visual['contrast']);
file_put_contents('docs/component-migration-matrix.md', $intro."\n");
file_put_contents('docs/examples.md', rtrim($examples)."\n");
echo "$native native, $custom custom, $matched full original matches, $comparisons original and $accessibleComparisons AA screenshot matches.\n";
