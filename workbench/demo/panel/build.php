<?php

declare(strict_types=1);

use Filament\Schemas\Schema;
use Filament\Support\Facades\FilamentAsset;
use Symfony\Component\Process\Process;
use Workbench\ThemeSamples;
use Workbench\ThemeStats;

// Only render the public Blade fragments. A complete Laravel response would
// include CSRF tokens, Livewire state and server routes that Pages cannot serve.
$pages = require __DIR__.'/pages.php';
$panels = $samples = [];
$routes = array_merge(...array_column($pages, 'items'));
foreach (['en', 'ar'] as $lang) {
    app()->setLocale($lang);
    $ar = $lang === 'ar';
    $schema = Schema::make(new ThemeStats);
    $panels[$lang] = demoStripLivewire(view('demo-panel', compact('ar', 'lang', 'pages'))->render());
    $data = [
        'ar' => $ar, 'lang' => $lang, 'schema' => $schema,
        'account' => ThemeSamples::accountName($ar),
        'accountEmail' => ThemeSamples::ACCOUNT_EMAIL,
        'contacts' => ThemeSamples::contacts($ar),
        'stats' => ThemeSamples::stats($ar),
        'rows' => ThemeSamples::requestRecords($ar),
        'services' => ThemeSamples::services($ar),
    ];
    foreach (array_keys($routes) as $id) {
        $samples[$lang][$id] = demoStripLivewire(view("demo-panel.$id", $data)->render());
    }
}
$filament = file_get_contents('vendor/filament/filament/dist/theme.css');
$variables = FilamentAsset::renderStyles([]);
$theme = embedDemoFonts('dist/filament-dga-panel.css');
// Bundle only the local preview handlers. A single hash lets the file work
// offline without permitting inline event attributes or dynamic evaluation.
$script = (new Process([
    'node_modules/.bin/esbuild', __DIR__.'/app.js', '--bundle', '--format=iife', '--target=es2022', '--minify',
]))->mustRun()->getOutput();
$hash = base64_encode(hash('sha256', $script, true));
$licenses = ['LICENSE', 'workbench/demo/filament-license.txt', 'workbench/demo/heroicons-license.txt',
    'vendor/blade-ui-kit/blade-heroicons/LICENSE.md', 'node_modules/tailwindcss/LICENSE', ...glob('licenses/*.txt')];

ob_start();
?>
<!doctype html>
<html lang="en" dir="ltr" class="fi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="referrer" content="no-referrer">
    <meta name="robots" content="noindex,nofollow">
    <meta http-equiv="Content-Security-Policy" content="default-src 'none'; style-src 'unsafe-inline'; script-src 'sha256-<?= $hash ?>'; font-src data:; img-src data:; media-src data:; form-action 'none'; base-uri 'none'">
    <title>Panel theme · Filament DGA</title>
    <?= $variables ?>
    <style><?= $filament ?></style>
    <style><?= $theme ?></style>
    <?php foreach (glob(__DIR__.'/*.css') as $sheet) { ?>
        <style><?= file_get_contents($sheet) ?></style>
    <?php } ?>
</head>
<body class="fi-body fi-body-has-topbar">
    <template id="panel-marker" data-dga-panel></template>
    <div id="portal"></div>
    <?php foreach ($panels as $lang => $panel) { ?>
        <template id="panel-<?= $lang ?>"><?= $panel ?></template>
        <?php foreach ($samples[$lang] as $id => $html) { ?>
            <template id="view-<?= $lang ?>-<?= $id ?>"><?= $html ?></template>
        <?php } ?>
    <?php } ?>
    <dialog id="licenses" class="fi-modal-window" aria-labelledby="license-title">
        <div class="dialog-head">
            <h2 id="license-title"></h2>
            <button type="button" class="fi-icon-btn" data-close><?= icon('x-mark') ?></button>
        </div>
        <pre dir="ltr" lang="en"><?= e(implode("\n\n", array_map('file_get_contents', $licenses))) ?></pre>
    </dialog>
    <noscript>Enable JavaScript to preview the panel. <span lang="ar" dir="rtl">فعّل جافاسكربت لمعاينة اللوحة.</span></noscript>
    <script><?= $script ?></script>
</body>
</html>
<?php
$panelHtml = ob_get_clean();
if (substr_count($panelHtml, '<script') !== 1 || preg_match('~\b(?:wire:|csrf-token|livewire/|localhost|127\.0\.0\.1)|<script[^>]*\bsrc=|<[^>]+\son[a-z]+=~i', $panelHtml)) {
    throw new RuntimeException('The panel demo must be independent of the workbench.');
}
if (file_put_contents("$folder/panel-theme.html", $panelHtml) !== strlen($panelHtml)) {
    throw new RuntimeException('Failed to write the panel theme demo.');
}
echo 'Built test-results/demo/panel-theme.html · '.count($routes)." native Filament pages · English and Arabic\n";
