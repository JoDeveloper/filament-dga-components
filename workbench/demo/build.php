<?php

declare(strict_types=1);

use Illuminate\Contracts\Console\Kernel;
use Workbench\Examples;

chdir(dirname(__DIR__, 2));
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$items = require __DIR__.'/catalog.php';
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

$states = [
    'default' => ['Default', 'افتراضي'],
    'disabled' => ['Disabled', 'معطّل'],
    'loading' => ['Loading', 'جارٍ التحميل'],
    'error' => ['Error', 'خطأ'],
    'readonly' => ['Read only', 'للقراءة فقط'],
    'empty' => ['Empty', 'فارغ'],
    'expanded' => ['Expanded', 'موسّع'],
    'small' => ['Small', 'صغير'],
    'large' => ['Large', 'كبير'],
];
$variants = [
    'disabled' => ['button', 'floating-button', 'toggle', 'checkbox', 'date-picker', 'date-range-picker', 'dropdown', 'file-upload', 'input-otp', 'number-input', 'radio', 'rating', 'select', 'slider', 'switch', 'tag-input', 'text-input', 'textarea', 'pagination'],
    'loading' => ['button'],
    'error' => ['text-input', 'textarea', 'select', 'dropdown', 'date-picker', 'date-range-picker', 'file-upload', 'number-input'],
    'readonly' => ['text-input', 'textarea', 'select', 'dropdown'],
    'empty' => ['table', 'structured-list'],
    'expanded' => ['collapsible'],
    'small' => ['button', 'text-input', 'textarea', 'avatar', 'tag', 'status-tag', 'spinner'],
    'large' => ['button', 'text-input', 'textarea', 'avatar', 'tag', 'status-tag', 'spinner'],
];

function buttonExamples(bool $arabic, array $props): array
{
    $labels = $arabic
        ? ['primary' => 'إرسال الطلب', 'secondary' => 'حفظ المسودة', 'outline' => 'إلغاء', 'destructive' => 'حذف']
        : ['primary' => 'Submit request', 'secondary' => 'Save draft', 'outline' => 'Cancel', 'destructive' => 'Delete'];
    $html = $blade = $actions = [];
    $methods = match (true) {
        isset($props['size']) => "->size('{$props['size']}')",
        isset($props['disabled']) => '->disabled()',
        isset($props['loading']) => '->loading()',
        default => '',
    };
    foreach ($labels as $variant => $label) {
        $sample = demoSample('button', $arabic, ['label' => $label, 'variant' => $variant] + $props);
        $html[] = $sample['html'];
        $blade[] = $sample['blade'];
        $actions[] = "    DgaButton::make('$variant')->label('$label')->variant('$variant')$methods,";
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
            $item[$lang] = buttonExamples($arabic, []) + $item[$lang];
        }
        $item[$lang]['intro'] = $descriptions[$slug][$lang];
        $item[$lang]['check'] = $usage[$slug]['check'][$lang];
        foreach ($variants as $state => $slugs) {
            if (in_array($slug, $slugs, true)) {
                $props = Examples::props($slug, $arabic, $state);
                if (in_array($state, ['small', 'large'], true)) {
                    $props['size'] = $state === 'small' ? 'sm' : 'lg';
                }
                $item[$lang]['states'][$state] = $slug === 'button'
                    ? buttonExamples($arabic, $props)
                    : demoSample($slug, $arabic, $props);
            }
        }
    }
}
unset($item);

$css = preg_replace_callback('~url\([^)]*/([\w.-]+\.woff2)\)~', static function ($match) {
    $path = 'dist/fonts/'.$match[1];
    if (! is_file($path)) {
        throw new RuntimeException("Missing embedded font: $path");
    }

    return 'url(data:font/woff2;base64,'.base64_encode(file_get_contents($path)).')';
}, file_get_contents('dist/filament-dga.css'), -1, $fonts);
if ($fonts !== count(glob('dist/fonts/*.woff2'))) {
    throw new RuntimeException('Incomplete demo fonts.');
}

$licenses = ['LICENSE', ...glob('licenses/*.txt'), 'workbench/demo/alpine-license.txt', 'node_modules/@vue/reactivity/LICENSE', 'node_modules/@vue/shared/LICENSE', 'workbench/demo/heroicons-license.txt', 'vendor/blade-ui-kit/blade-heroicons/LICENSE.md'];
$notices = [];
foreach ($licenses as $file) {
    $notices[] = $file."\n\n".trim(file_get_contents($file));
}
$payload = json_encode(compact('items', 'groups', 'states'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_THROW_ON_ERROR);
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
printf("Built test-results/demo/index.html · %d components · English and Arabic · %d local fonts\n", count($items), $fonts);
