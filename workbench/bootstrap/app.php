<?php

declare(strict_types=1);

use FilamentDga\FilamentDgaServiceProvider;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Workbench\FullPanel;
use Workbench\GalleryPanel;
use Workbench\NativePanel;
use Workbench\ThemePanel;

$root = dirname(__DIR__);
require_once dirname($root).'/vendor/autoload.php';

foreach (['bootstrap/cache', 'storage/framework/views', 'storage/framework/sessions', 'storage/framework/cache/data', 'storage/logs', 'storage/app/private'] as $directory) {
    if (! is_dir($root.'/'.$directory)) {
        mkdir($root.'/'.$directory, 0755, true);
    }
}
$key = $root.'/storage/key';
if (! is_file($key)) {
    file_put_contents($key, 'base64:'.base64_encode(random_bytes(32)), LOCK_EX);
}
$_ENV['COMPOSER_VENDOR_DIR'] = dirname($root).'/vendor';
$_ENV['APP_KEY'] = file_get_contents($key);
$_ENV['APP_ENV'] = 'local';
$_ENV['APP_LOCALE'] = 'ar';
$_ENV['SESSION_DRIVER'] = 'file';
// Native Filament notifications are read by a separate Livewire request.
$_ENV['CACHE_STORE'] = 'file';
$_ENV['QUEUE_CONNECTION'] = 'sync';
$_ENV['DB_DATABASE'] = ':memory:';
$_ENV['DB_CONNECTION'] = 'sqlite';

$app = Application::configure(basePath: $root)
    ->withProviders([FilamentDgaServiceProvider::class, GalleryPanel::class, NativePanel::class, ThemePanel::class, FullPanel::class])
    ->withRouting(web: $root.'/routes.php')
    ->withMiddleware(fn (Middleware $middleware) => $middleware->redirectGuestsTo('/dga/gallery'))
    ->withExceptions(fn (Exceptions $exceptions) => null)
    ->create();

return $app->useAppPath($root);
