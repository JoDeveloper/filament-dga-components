<?php

declare(strict_types=1);

use FilamentDga\Components\DgaNotificationToast;
use FilamentDga\FilamentDgaServiceProvider;
use FilamentDga\Tests\Fixtures\CatalogForm;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Livewire;
use Workbench\Examples;

// Run identical fixtures and dependencies against either checkout.
$project = dirname(__DIR__);
$package = realpath($argv[1] ?? $project);
$rounds = (int) ($argv[2] ?? 9);
if (! $package || ! is_file($package.'/src/FilamentDgaServiceProvider.php') || $rounds < 1) {
    throw new InvalidArgumentException('Expected a package directory and a positive number of rounds.');
}
$loader = require $project.'/vendor/autoload.php';
$loader->setPsr4('FilamentDga\\', $package.'/src');
$app = require $project.'/workbench/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
set_exception_handler(static function (Throwable $e): never {
    fwrite(STDERR, $e->getMessage()."\n".$e->getTraceAsString()."\n");
    exit(1);
});
if ((new ReflectionClass(FilamentDgaServiceProvider::class))->getFileName() !== $package.'/src/FilamentDgaServiceProvider.php') {
    throw new RuntimeException('The Composer class map masks the selected package. Run composer dump-autoload without optimization.');
}
Livewire::component('dga-benchmark', CatalogForm::class);
$fixtures = [];
$directory = storage_path('framework/component-benchmark');
if (! is_dir($directory)) {
    mkdir($directory, 0755, true);
}
foreach (array_keys(Examples::catalog()) as $slug) {
    $class = Examples::component($slug);
    if (! str_starts_with((new ReflectionClass($class))->getFileName(), $package.'/src/')) {
        throw new RuntimeException("Unexpected class path for $class. Run composer dump-autoload without optimization.");
    }
    $view = view()->getFinder()->find('dga::components.'.$slug);
    if (! str_starts_with($view, $package.'/resources/views/')) {
        throw new RuntimeException("Unexpected template for $slug: $view");
    }
    foreach (['en', 'ar'] as $lang) {
        $props = Examples::props($slug, $lang === 'ar');
        $blade = Examples::snippets($slug, $props)[1];
        $path = "$directory/$slug-$lang.blade.php";
        if (! is_file($path) || file_get_contents($path) !== $blade) {
            file_put_contents($path, $blade);
        }
        $fixtures[] = [$slug, $lang, $class, $props, $path];
    }
}
// Large, deterministic Blade fixtures are measured separately from the default catalog.
$choices = ['multiple' => true, 'options' => range(1, 1000), 'value' => range(0, 998, 2)];
$table = ['columns' => ['id' => 'ID'], 'rows' => array_map(static fn ($id) => ['id' => $id], range(0, 2999)), 'selected' => range(0, 2998, 2)];
$large = [
    'select' => $choices,
    'dropdown' => $choices,
    'accordion' => ['type' => 'multiple', 'items' => array_fill(0, 200, 'Content'), 'value' => range(0, 198, 2)],
    'table' => $table,
    'structured-list' => $table,
];
$results = $stress = [];
for ($round = -2; $round < $rounds; $round++) {
    foreach ($round % 2 ? array_reverse($fixtures) : $fixtures as [$slug, $lang, $class, $props, $path]) {
        $app->setLocale($lang);
        $t0 = hrtime(true);
        $html = view()->file($path)->render();
        $bladeNs = hrtime(true) - $t0;
        if (trim($html) === '') {
            throw new RuntimeException("Empty Blade example: $slug ($lang)");
        }

        $t0 = hrtime(true);
        if ($class === DgaNotificationToast::class) {
            $class::make('example')->dga($props)->send();
        } else {
            $html = Livewire::mount('dga-benchmark', [
                'componentClass' => $class,
                'props' => $props,
                'useGallery' => true,
            ], "$slug-$lang");
        }
        $mountNs = hrtime(true) - $t0;
        if ($class !== DgaNotificationToast::class && (! str_contains($html, 'wire:snapshot=') || ! str_contains($html, 'fi-sc'))) {
            throw new RuntimeException("Missing schema: $slug ($lang)");
        }
        Livewire::flushState();
        if ($round >= 0) {
            $results[$slug][$lang]['blade'][] = $bladeNs / 1000;
            $results[$slug][$lang]['filament'][] = $mountNs / 1000;
        }
    }
    $app->setLocale('en');
    foreach ($large as $slug => $props) {
        $props += ['attributes' => new ComponentAttributeBag, 'slot' => new ComponentSlot];
        $start = hrtime(true);
        $html = view('dga::components.'.$slug, $props)->render();
        $elapsed = hrtime(true) - $start;
        [$needle, $expected] = match ($slug) {
            'select', 'dropdown' => [' selected', 500],
            'accordion' => [' aria-expanded="true"', 100],
            default => ['data-state="selected"', 1500],
        };
        if (substr_count($html, $needle) !== $expected) {
            throw new RuntimeException("Unexpected selection in large $slug");
        }
        if ($round >= 0) {
            $stress[$slug][] = $elapsed / 1000;
        }
    }
    gc_collect_cycles();
}
echo json_encode(['php' => PHP_VERSION, 'opcache' => (bool) ini_get('opcache.enable_cli'), 'unit' => 'us', 'samples' => $results, 'large' => $stress], JSON_THROW_ON_ERROR)."\n";
