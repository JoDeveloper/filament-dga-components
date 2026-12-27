<?php

declare(strict_types=1);
use Composer\InstalledVersions;
use Filament\Notifications\NotificationMailbox;
use Filament\Support\Facades\FilamentAsset;
use FilamentDga\Components\DgaNotificationToast;
use FilamentDga\FilamentDgaServiceProvider;
use FilamentDga\Tests\Fixtures\CatalogForm;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Blade;
use Livewire\Livewire;
use Workbench\Examples;
use Workbench\Gallery;

// Run from a clean consumer application with the package installed using --no-dev.
$root = dirname(__DIR__, 2);
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
// A standalone script runs outside Artisan's usual failure exit handling.
set_exception_handler(static function (Throwable $error): never {
    fwrite(STDERR, $error->getMessage().PHP_EOL);
    exit(1);
});
if (! $app->configurationIsCached() || ! $app->providerIsLoaded(FilamentDgaServiceProvider::class) || config('filament-dga.brand') !== []) {
    throw new Exception('missing provider or cached config');
}
if (class_exists(Gallery::class) || class_exists(CatalogForm::class)) {
    throw new Exception('Package development classes were autoloaded.');
}
if (InstalledVersions::isInstalled('orchestra/testbench') || InstalledVersions::isInstalled('phpunit/phpunit')) {
    throw new Exception('Run the consumer check without development dependencies.');
}
$html = Blade::render('@dgaStyles <x-dga::tag>جديد</x-dga::tag> @dgaScripts');
foreach (['جديد', 'filament-dga.css', 'filament-dga.js'] as $expected) {
    if (! str_contains($html, $expected)) {
        throw new Exception("$expected not rendered");
    }
}
foreach ([
    ['css', 'filament-dga.css'],
    ['css', 'filament-dga-panel.css'],
    ['js', 'filament-dga-panel.js'],
    ['js', 'filament-dga.js'],
] as [$extension, $asset]) {
    if (! hash_equals(hash_file('sha256', "$root/dist/$asset"), hash_file('sha256', "public/$extension/filament-dga/filament-dga-components/$asset"))) {
        throw new Exception("mismatching $asset");
    }
}
$sheetPath = 'public/css/filament-dga/filament-dga-components/filament-dga.css';
preg_match_all('~url\(([^)]*\.woff2)\)~', file_get_contents($sheetPath), $matches);
if (count($matches[1]) !== count(glob($root.'/dist/fonts/*.woff2'))) {
    throw new Exception('Font count mismatch');
}
foreach ($matches[1] as $url) {
    $font = dirname($sheetPath).'/'.$url;
    if (! is_file($font) || hash_file('sha256', $font) !== hash_file('sha256', $root.'/dist/fonts/'.basename($font))) {
        throw new Exception("Mismatching font asset $url");
    }
}
if (str_contains(FilamentAsset::renderStyles(), 'filament-dga')) {
    throw new Exception('Unexpected global style');
}
echo count($matches[1])." WOFF2 asset paths and hashes matched.\n";
$focused = Blade::render(<<<'BLADE'
    <x-dga::command filter="services" label="Services" :items="['Track']" />
    <x-dga::modal title="Details" :modal="false" />
    <x-dga::drawer title="Requests" :modal="false" />
    <x-dga::popover title="Help" modal />
    <x-dga::dropdown-menu trigger="Actions" :modal="false" />
    <x-dga::slideout-menu title="Navigation" :modal="false" />
    <x-dga::notification-toast store="license-renewals"/>
    <x-dga::slider label="Range" :value="[5,15]" thumb-alignment="edge" preserve-thumb-order />
    <x-dga::tag-input label="Regions" validate="regions"/>
    BLADE);
if (substr_count($focused, 'data-dga-modal="false"') !== 4 || substr_count($focused, 'data-dga-modal="true"') !== 1) {
    throw new Exception('Expected four nonmodal layers and a modal popover.');
}
foreach (['data-scorer="services"', 'data-store="license-renewals"', 'data-alignment="edge"', 'data-preserve-order', 'regions'] as $attribute) {
    if (! str_contains($focused, $attribute)) {
        throw new Exception("Missing configured option $attribute");
    }
}
$document = new DOMDocument;
$markup = '<!doctype html><html><head><meta charset="utf-8"></head><body>'.$focused.'</body></html>';
if (! $document->loadHTML($markup, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING)) {
    throw new Exception('Failed to parse the rendered controls.');
}
$controls = new DOMXPath($document);
foreach ([
    'modal-overlay' => 'false',
    'drawer-overlay' => 'false',
    'slideout-menu-overlay' => 'false',
    'dropdown-menu-content' => 'false',
    'popover-content' => 'true',
] as $slot => $expected) {
    $surface = $controls->query("//*[@data-slot='{$slot}']")->item(0);
    if ($surface?->getAttribute('data-dga-modal') !== $expected) {
        throw new Exception("The $slot surface did not receive modal=$expected");
    }
}
echo "All ten additional property bindings rendered.\n";
require $root.'/workbench/Examples.php';
require $root.'/tests/Fixtures/CatalogForm.php';
Livewire::component('dga-catalog-example', CatalogForm::class);
$count = $schemas = $notices = 0;
foreach (Examples::catalog() as $slug => $row) {
    $class = Examples::component($slug);
    if (! class_exists($class)) {
        throw new Exception("$class missing");
    }
    foreach (['ar', 'en'] as $lang) {
        app()->setLocale($lang);
        $props = Examples::props($slug, $lang === 'ar');
        $component = $class::make('example')->dga($props);
        if (! $component instanceof $class) {
            throw new Exception("$slug instance failed");
        }
        $blade = Examples::snippets($slug, $props)[1];
        $rendered = Blade::render($blade);
        if (trim($rendered) === '') {
            throw new Exception("$slug missing render");
        }
        $count++;

        if ($component instanceof DgaNotificationToast) {
            $component->send();
            if (! app(NotificationMailbox::class)->hasPendingNotifications() || $component->getTitle() !== $props['title']) {
                throw new Exception("Missing native $lang toast");
            }
            $notices++;

            continue;
        }

        $html = Livewire::mount('dga-catalog-example', [
            'componentClass' => $class,
            'props' => $props,
            'useGallery' => true,
        ], "$slug-$lang");
        if (! str_contains($html, 'wire:snapshot=') || ! str_contains($html, 'fi-sc')) {
            throw new Exception("Missing $lang Livewire schema for $slug");
        }
        $schemas++;
    }
}
echo "$schemas Livewire schemas mounted and $notices native notifications queued.\n";
echo 'Verified PHP '.PHP_VERSION.', Laravel '.app()->version().', Filament '.InstalledVersions::getPrettyVersion('filament/filament').', Livewire '.InstalledVersions::getPrettyVersion('livewire/livewire').", $count locale renders with cached config, provider discovery and matching CSS/JS hashes.\n";
