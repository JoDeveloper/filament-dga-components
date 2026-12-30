<!doctype html>
<html lang="en" dir="ltr" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <meta name="referrer" content="no-referrer">
    <meta http-equiv="Content-Security-Policy" content="default-src 'none'; style-src 'unsafe-inline'; script-src 'unsafe-inline' 'unsafe-eval'; font-src data:; img-src data: blob:; media-src blob:; form-action 'none'; base-uri 'none'">
    <title>Filament DGA · Documentation</title>
    <style><?= $css ?></style>
    <style><?= file_get_contents(__DIR__.'/style.css') ?></style>
</head>
<body>
<a id="skip" href="#content" data-i18n="skip">Skip to content</a>
<header class="topbar">
    <button id="open-menu" class="tool" aria-haspopup="dialog" data-label="menu"><?= icon('bars-3') ?></button>
    <a href="#installation" class="brand" id="brand" dir="ltr">
        <svg viewBox="0 0 40 40" width="36" height="36" fill="currentColor" aria-hidden="true">
            <path d="M19 1 37 11 19 21 1 11Z" fill="#19a76b"/>
            <path d="m1 15 8 4.5v10L1 25Zm10 5.5 8 4.5v14l-8-4.5z" fill="#126c47"/>
            <path d="m21 24 16-9v9l-16 9z" fill="#39bd89"/>
            <path d="m21 35 8-4.5V35l-8 4.5z" fill="#178157"/>
        </svg>
        Filament DGA
    </a>
    <span class="product" data-i18n="product">Documentation</span>
    <span class="unofficial" data-i18n="unofficial">Unofficial</span>
    <div class="tools">
        <a class="tool labeled panel-theme-link" id="panel-theme" href="panel-theme.html" data-label="panelTheme">
            <?= icon('swatch') ?><span data-i18n="panelTheme">Panel theme</span>
        </a>
        <button class="tool labeled" id="language"><?= icon('language') ?><span lang="ar">العربية</span></button>
        <button class="tool" id="theme" data-label="theme"><?= icon('moon') ?><?= icon('sun') ?></button>
        <button class="tool labeled" id="help" aria-haspopup="dialog" data-label="guide"><?= icon('question-mark-circle') ?><span data-i18n="guide">Demo help</span></button>
    </div>
</header>
<div class="layout">
    <div id="rail">
        <aside id="sidebar">
            <div class="search-row">
                <label class="search"><?= icon('magnifying-glass') ?><input type="search" id="search" autocomplete="off" data-label="search" aria-keyshortcuts="/" placeholder="Search components"><kbd>/</kbd></label>
                <button id="close-menu" class="tool" data-label="close"><?= icon('x-mark') ?></button>
            </div>
            <nav id="menu" aria-label="Documentation">
                <div id="guide-links">
                    <div class="nav-title"><strong data-i18n="start">Getting started</strong></div>
                    <?php foreach ($guides as $key => $guide) { ?>
                        <a data-guide="<?= e($key) ?>" href="#<?= e($key) ?>"><?= icon($guide['icon']) ?><span><?= e($guide['en']['name']) ?></span></a>
                    <?php } ?>
                </div>
                <div class="nav-title" id="component-heading"><strong data-i18n="components">Components</strong><span id="count" aria-live="polite"><?= count($items) ?></span></div>
                <?php foreach ($groups as $group => $names) { ?>
                    <details open>
                        <summary><?= icon('chevron-down') ?><span data-group="<?= e($group) ?>"><?= e($names[0]) ?></span></summary>
                        <?php foreach ($items as $slug => $item) {
                            if ($item['category'] !== $group) {
                                continue;
                            } ?>
                            <a data-slug="<?= e($slug) ?>" href="#<?= e($slug) ?>"><?= icon($icons[$slug]) ?><span><?= e($item['en']['name']) ?></span></a>
                        <?php } ?>
                    </details>
                <?php } ?>
                <p hidden id="no-results" data-i18n="noResults">No matching pages.</p>
            </nav>
        </aside>
    </div>
    <main id="content" tabindex="-1">
        <div class="path">
            <div class="crumb"><?= icon('book-open') ?><span id="section"></span><?= icon('chevron-right') ?><span id="category"></span></div>
            <div class="steps">
                <a class="tool" id="prev"><?= icon('arrow-left') ?></a>
                <a class="tool" id="next"><?= icon('arrow-right') ?></a>
            </div>
        </div>
        <h1 id="title" tabindex="-1"></h1>
        <p id="intro"></p>
        <article id="documentation" aria-labelledby="title" hidden></article>
        <div id="preview-slot">
            <section id="preview" class="panel" aria-labelledby="live">
                <div class="panel-head">
                    <h2 id="live"><?= icon('eye') ?><span data-i18n="preview">Preview</span></h2>
                    <div class="preview-options">
                        <fieldset>
                            <legend class="sr-only" data-i18n="previewLanguage">Preview language</legend>
                            <label><input type="radio" name="preview-lang" value="en" data-label="english"><span lang="en">EN</span></label>
                            <label><input type="radio" name="preview-lang" value="ar" data-label="arabic"><span lang="ar">عربي</span></label>
                        </fieldset>
                        <fieldset>
                            <legend class="sr-only" data-i18n="previewDirection">Preview direction</legend>
                            <label><input type="radio" name="preview-dir" value="ltr" data-label="ltr"><span dir="ltr">LTR</span></label>
                            <label><input type="radio" name="preview-dir" value="rtl" data-label="rtl"><span dir="ltr">RTL</span></label>
                        </fieldset>
                    </div>
                    <div class="tools">
                        <label for="state" data-i18n="state">Variant</label>
                        <select id="state"></select>
                        <button class="tool" id="reset" data-label="reset"><?= icon('arrow-path') ?></button>
                        <button class="tool" id="expand" data-label="expand"><?= icon('arrows-pointing-out') ?><?= icon('arrows-pointing-in') ?></button>
                    </div>
                </div>
                <div id="canvas"><div class="dga" id="sample"></div></div>
                <div id="notice" role="status"></div>
            </section>
        </div>
        <section class="panel source">
            <div class="panel-head">
                <div class="tabs" role="tablist" aria-label="Code">
                    <button role="tab" aria-controls="code-panel" id="filament"><?= icon('code-bracket') ?>Filament PHP</button>
                    <button role="tab" aria-controls="code-panel" id="blade"><?= icon('square-2-stack') ?>Blade</button>
                </div>
                <button class="tool labeled" id="copy" data-label="copy"><?= icon('clipboard-document') ?><span data-i18n="copy">Copy code</span></button>
            </div>
            <div id="code-panel" role="tabpanel" tabindex="0" dir="ltr"><pre><code id="code"></code></pre></div>
            <span id="copy-result" class="sr-only" role="status"></span>
        </section>
        <section id="tip"><?= icon('light-bulb') ?><div><h2 data-i18n="check">Accessibility check</h2><p id="check"></p></div></section>
        <footer><span data-i18n="disclaimer">Unofficial community project. Independent of Saudi Arabia’s Digital Government Authority.</span>
            <button class="text-button" id="credits" data-i18n="credits">Licenses</button></footer>
    </main>
</div>
<dialog id="drawer" aria-label="Components"></dialog>
<dialog id="expanded" aria-labelledby="live"></dialog>
<dialog id="about" aria-labelledby="about-title">
    <div class="panel-head"><h2 id="about-title"></h2><button class="tool" id="close-about" data-label="close"><?= icon('x-mark') ?></button></div>
    <div id="guide">
        <p data-i18n="about"></p>
        <h3 data-i18n="try"></h3>
        <p data-i18n="walkthrough"></p>
        <h3 data-i18n="local"></h3>
        <p data-i18n="localInstructions"></p>
        <pre dir="ltr"><code>composer install
npm ci
npm run build
php workbench/artisan filament:assets
php workbench/artisan serve --host=127.0.0.1 --port=8731</code></pre>
        <p data-i18n="visit"></p>
        <p dir="ltr"><code>http://127.0.0.1:8731/dga/gallery</code></p>
        <p data-i18n="disclaimer"></p>
    </div>
    <pre id="licenses" dir="ltr" hidden><?= e(implode("\n\n", $notices)) ?></pre>
</dialog>
<?php require __DIR__.'/guides.php'; ?>
<script id="data" type="application/json"><?= $payload ?></script>
<?php foreach (['dist/filament-dga.js', 'workbench/demo/app.js', 'node_modules/alpinejs/dist/cdn.min.js'] as $script) { ?>
<script><?= str_ireplace('</script', '<\/script', file_get_contents($script)) ?></script>
<?php } ?>
</body>
</html>
