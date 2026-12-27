<?php

declare(strict_types=1);

use Filament\Schemas\Schema;
use Filament\Support\Facades\FilamentAsset;
use Workbench\ThemeSamples;
use Workbench\ThemeStats;

// Only render the public Blade fragments. A complete Laravel response would
// include CSRF tokens, Livewire state and server routes that Pages cannot serve.
$panels = [];
foreach (['en', 'ar'] as $lang) {
    app()->setLocale($lang);
    $ar = $lang === 'ar';
    $schema = Schema::make(new ThemeStats);
    $panels[$lang] = demoStripLivewire(view('demo-panel', [
        'ar' => $ar,
        'schema' => $schema,
        'stats' => ThemeSamples::stats($ar),
        'rows' => ThemeSamples::requestRecords($ar),
        'services' => ThemeSamples::services($ar),
    ])->render());
}
$filament = file_get_contents('vendor/filament/filament/dist/theme.css');
$variables = FilamentAsset::renderStyles([]);
$theme = embedDemoFonts('dist/filament-dga-panel.css');
$script = file_get_contents(__DIR__.'/app.js');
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
    <meta http-equiv="Content-Security-Policy" content="default-src 'none'; style-src 'unsafe-inline'; script-src 'sha256-<?= $hash ?>'; font-src data:; img-src data:; form-action 'none'; base-uri 'none'">
    <title>Panel theme · Filament DGA</title>
    <?= $variables ?>
    <style><?= $filament ?></style>
    <style><?= $theme ?></style>
    <style><?= file_get_contents(__DIR__.'/style.css') ?></style>
</head>
<body class="fi-body fi-body-has-topbar">
    <template id="panel-marker" data-dga-panel></template>
    <div id="portal"></div>
    <?php foreach ($panels as $lang => $panel) { ?>
        <template id="panel-<?= $lang ?>"><?= $panel ?></template>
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
if (preg_match('~\b(?:wire:|csrf-token|livewire/|localhost|127\.0\.0\.1)|<script[^>]*\bsrc=~i', $panelHtml)) {
    throw new RuntimeException('The panel demo must be independent of the workbench.');
}
if (file_put_contents("$folder/panel-theme.html", $panelHtml) !== strlen($panelHtml)) {
    throw new RuntimeException('Failed to write the panel theme demo.');
}
echo "Built test-results/demo/panel-theme.html · Filament panel · English and Arabic\n";
