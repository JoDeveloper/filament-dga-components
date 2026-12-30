<?php

declare(strict_types=1);

use Illuminate\Contracts\Console\Kernel;
use Workbench\Examples;
use Workbench\Variants;

chdir(dirname(__DIR__, 2));
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

// A failed static export must fail the Pages job, even after Laravel boots.
set_exception_handler(static function (Throwable $error): never {
    fwrite(STDERR, $error->getMessage().PHP_EOL);
    exit(1);
});

$items = require __DIR__.'/catalog.php';
$guides = [
    'installation' => [
        'icon' => 'arrow-down-tray',
        'keywords' => ['composer', 'requirements', 'setup', 'المتطلبات', 'الإعداد'],
        'en' => ['name' => 'Installation', 'intro' => 'Apply the DGA theme to an existing Filament panel. Keep your Filament imports, forms and validation.'],
        'ar' => ['name' => 'التثبيت', 'intro' => 'طبّق سمة DGA على لوحة Filament الحالية مع الاحتفاظ بأسطر الاستيراد والنماذج وقواعد التحقّق.'],
    ],
    'plugin-modes' => [
        'icon' => 'adjustments-horizontal',
        'keywords' => ['->full()', '->panelTheme()', '->theme()', '->componentsOnly()', 'السمة'],
        'en' => ['name' => 'Plugin modes', 'intro' => 'Choose one mode per panel. You can style the whole panel, keep its layout or add only the components you need.'],
        'ar' => ['name' => 'أوضاع الإضافة', 'intro' => 'اختر وضعًا واحدًا لكل لوحة. يمكنك تنسيق اللوحة بالكامل أو الاحتفاظ بتخطيطها أو إضافة المكوّنات التي تحتاجها فقط.'],
    ],
    'examples' => [
        'icon' => 'code-bracket',
        'keywords' => ['Blade', 'schema', 'Select', 'Toggle', 'FileUpload', 'نموذج', 'رفع الملفات'],
        'en' => ['name' => 'Examples', 'intro' => 'Use Filament fields alongside DGA components in a resource, or add a component to a standalone Blade page.'],
        'ar' => ['name' => 'أمثلة', 'intro' => 'استخدم حقول Filament مع مكوّنات DGA في نموذج المورد، أو أضف مكوّنًا إلى صفحة Blade مستقلة.'],
    ],
    'updates' => [
        'icon' => 'arrow-path',
        'keywords' => ['upgrade', 'filament:assets', 'الترقية'],
        'en' => ['name' => 'Updates and troubleshooting', 'intro' => 'Upgrade to v0.1.15 for full-mode DGA controls, Laravel 12 session compatibility and the PHP 8.6 container deprecation fix.'],
        'ar' => ['name' => 'التحديث وحل المشكلات', 'intro' => 'حدّث إلى الإصدار v0.1.15 للحصول على عناصر DGA في الوضع الكامل وتوافق جلسات Laravel 12 وإصلاح تحذير الحاوية مع PHP 8.6.'],
    ],
];
$descriptions = json_decode(file_get_contents(__DIR__.'/descriptions.json'), true, flags: JSON_THROW_ON_ERROR);
$usage = json_decode(file_get_contents('scripts/component-usage.json'), true, flags: JSON_THROW_ON_ERROR);
$groups = [
    'Actions & buttons' => ['Actions', 'الإجراءات'],
    'Form inputs' => ['Form inputs', 'حقول الإدخال'],
    'Data display' => ['Data display', 'عرض البيانات'],
    'Data visualization' => ['Data visualization', 'الرسوم البيانية'],
    'Feedback' => ['Feedback', 'التنبيهات'],
    'Navigation' => ['Navigation', 'التنقل'],
    'Overlays' => ['Overlays', 'النوافذ المنبثقة'],
    'App shell' => ['App shell', 'هيكل التطبيق'],
    'Provider & utilities' => ['Utilities', 'الأدوات'],
];
$icons = [
    'button' => 'cursor-arrow-rays', 'floating-button' => 'plus-circle', 'content-switcher' => 'view-columns',
    'toggle' => 'arrows-right-left', 'link' => 'link', 'checkbox' => 'check-circle', 'chip' => 'tag', 'date-picker' => 'calendar-days',
    'date-range-picker' => 'calendar', 'dropdown' => 'chevron-down', 'field' => 'rectangle-stack', 'file-upload' => 'arrow-up-tray',
    'input-otp' => 'key', 'number-input' => 'hashtag', 'radio' => 'radio', 'rating' => 'star', 'search-box' => 'magnifying-glass',
    'select' => 'chevron-up-down', 'slider' => 'adjustments-horizontal', 'switch' => 'arrows-right-left', 'tag-input' => 'tag',
    'text-input' => 'bars-2', 'textarea' => 'bars-3-bottom-left', 'aspect-ratio' => 'arrows-pointing-out',
    'avatar' => 'user-circle', 'card' => 'credit-card', 'code-snippet' => 'code-bracket', 'description-list' => 'list-bullet',
    'digital-stamp' => 'check-badge', 'divider' => 'minus', 'list' => 'list-bullet', 'metric' => 'arrow-trending-up',
    'quote' => 'chat-bubble-bottom-center-text', 'saudi-riyal' => 'banknotes', 'status-tag' => 'check-circle',
    'structured-list' => 'queue-list', 'table' => 'table-cells', 'tag' => 'tag', 'timeline' => 'clock', 'charts' => 'chart-bar',
    'empty-state' => 'inbox', 'inline-alert' => 'exclamation-triangle', 'notification' => 'bell', 'notification-toast' => 'bell-alert',
    'progress' => 'bars-2', 'skeleton' => 'square-3-stack-3d', 'spinner' => 'arrow-path', 'tooltip' => 'information-circle',
    'accordion' => 'bars-3', 'breadcrumb' => 'chevron-double-right', 'carousel' => 'rectangle-group', 'collapsible' => 'arrows-pointing-in',
    'pagination' => 'ellipsis-horizontal', 'progress-indicator' => 'ellipsis-horizontal-circle', 'scroll-area' => 'arrows-up-down',
    'tabs' => 'folder', 'command' => 'command-line', 'drawer' => 'window', 'dropdown-menu' => 'bars-arrow-down',
    'filtration' => 'funnel', 'menubar' => 'bars-3', 'modal' => 'rectangle-stack', 'popover' => 'chat-bubble-left',
    'slideout-menu' => 'rectangle-group', 'footer' => 'bars-3-bottom-left', 'header' => 'rectangle-group',
    'logo-placeholder' => 'photo', 'second-nav-header' => 'queue-list', 'sidebar' => 'view-columns', 'dga-provider' => 'cube',
];

function icon(string $name): string
{
    $path = 'vendor/blade-ui-kit/blade-heroicons/resources/svg/o-'.$name.'.svg';
    if (! is_file($path)) {
        throw new RuntimeException("Missing icon $name");
    }

    return str_replace('data-slot="icon"', 'class="icon"', trim(file_get_contents($path)));
}

function buttonExamples(bool $arabic): array
{
    $labels = $arabic
        ? ['primary' => 'إرسال الطلب', 'secondary' => 'حفظ المسودة', 'outline' => 'إلغاء', 'destructive' => 'حذف']
        : ['primary' => 'Submit request', 'secondary' => 'Save draft', 'outline' => 'Cancel', 'destructive' => 'Delete'];
    $html = $blade = $actions = [];
    foreach ($labels as $variant => $label) {
        $sample = demoSample('button', $arabic, ['label' => $label, 'variant' => $variant]);
        $html[] = $sample['html'];
        $blade[] = $sample['blade'];
        $actions[] = "    DgaButton::make('$variant')->label('$label')->variant('$variant'),";
    }

    return [
        'html' => implode('', $html),
        'blade' => implode("\n", $blade),
        'php' => "use FilamentDga\\Components\\DgaButton;\n\nreturn [\n".implode("\n", $actions)."\n];",
    ];
}

if (array_keys(Examples::catalog()) !== array_keys($items) || array_diff_key($items, $descriptions) || array_diff_key($items, $icons)) {
    throw new RuntimeException('Incomplete demo inventory.');
}
foreach ($items as $slug => &$item) {
    if (! isset($groups[$item['category']])) {
        throw new RuntimeException("Unknown group for $slug");
    }
    foreach (['en', 'ar'] as $lang) {
        $arabic = $lang === 'ar';
        if ($slug === 'button') {
            $item[$lang] = buttonExamples($arabic) + $item[$lang];
        }
        $item[$lang]['intro'] = $descriptions[$slug][$lang];
        $item[$lang]['check'] = $usage[$slug]['check'][$lang];
        foreach (Variants::for($slug, $arabic) as $id => $variant) {
            $item[$lang]['states'][$id] = [
                'label' => $variant['label'],
                ...demoSample($variant['component'], $arabic, $variant['props']),
            ];
        }
    }
    if (empty($item['en']['states']) || array_keys($item['en']['states']) !== array_keys($item['ar']['states'])) {
        throw new RuntimeException("Missing or mismatched variants for $slug");
    }
}
unset($item);

function embedDemoFonts(string $sheet): string
{
    $css = preg_replace_callback('~url\([^)]*/([\w.-]+\.woff2)\)~', static function ($match) {
        $path = 'dist/fonts/'.$match[1];
        if (! is_file($path)) {
            throw new RuntimeException("Missing embedded font: $path");
        }

        return 'url(data:font/woff2;base64,'.base64_encode(file_get_contents($path)).')';
    }, file_get_contents($sheet), -1, $fonts);
    if ($fonts !== count(glob('dist/fonts/*.woff2'))) {
        throw new RuntimeException('Incomplete demo fonts.');
    }

    return $css;
}

$css = embedDemoFonts('dist/filament-dga.css');
// The Arabic explorer shell must not mirror icons inside an LTR sample.
$css = str_replace('[dir=rtl] ', ':where(#sample)[dir=rtl] ', $css);

$licenses = ['LICENSE', ...glob('licenses/*.txt'), 'workbench/demo/alpine-license.txt', 'node_modules/@vue/reactivity/LICENSE', 'node_modules/@vue/shared/LICENSE', 'workbench/demo/heroicons-license.txt', 'vendor/blade-ui-kit/blade-heroicons/LICENSE.md'];
$notices = [];
foreach ($licenses as $file) {
    $notices[] = $file."\n\n".trim(file_get_contents($file));
}
$payload = json_encode(compact('items', 'groups', 'guides'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_THROW_ON_ERROR);
ob_start();
require __DIR__.'/page.php';
$html = ob_get_clean();
$folder = dirname(__DIR__, 2).'/test-results/demo';
if (! is_dir($folder)) {
    mkdir($folder, 0755, true);
}
if (file_put_contents("$folder/index.html", $html) !== strlen($html)) {
    throw new RuntimeException('Failed to write the demo.');
}
$count = array_sum(array_map(static fn ($item) => count($item['en']['states']), $items));
printf("Built test-results/demo/index.html · %d components · %d variants · English and Arabic · %d local fonts\n", count($items), $count, count(glob('dist/fonts/*.woff2')));

require __DIR__.'/panel/build.php';
