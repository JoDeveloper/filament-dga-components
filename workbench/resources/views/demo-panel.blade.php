@php
    $prefix = $ar ? '#ar/' : '#';
    $new = $ar ? 'طلب خدمة جديد' : 'New request';
    $setup = $ar ? 'تفعيل السمة' : 'Theme setup';
    $close = $ar ? 'إغلاق' : 'Close';
    $navigation = $ar ? 'استعراض مكوّنات Filament' : 'Browse Filament components';
    $find = $ar ? 'ابحث عن مكوّن' : 'Find a component';
    $installation = $ar ? 'دليل التثبيت' : 'Installation guide';
    $installationHref = $ar ? 'index.html#ar/installation' : 'index.html#installation';
@endphp
<a id="skip" class="skip" href="#panel-theme">{{ $ar ? 'انتقل إلى المحتوى' : 'Skip to content' }}</a>
<header class="fi-topbar-ctn" data-native="Topbar">
    <div class="fi-topbar">
        <a id="components" href="{{ $ar ? 'index.html#ar/button' : 'index.html#button' }}">
            <span class="wordmark fi-logo" data-native="Logo" dir="ltr">
                <svg viewBox="0 0 40 40" width="34" height="34" aria-hidden="true">
                    <path d="M19 1 37 11 19 21 1 11Z" fill="#19a76b"/>
                    <path d="m1 15 8 4.5v10L1 25Zm10 5.5 8 4.5v14l-8-4.5z" fill="#126c47"/>
                    <path d="m21 24 16-9v9l-16 9z" fill="#39bd89"/>
                    <path d="m21 35 8-4.5V35l-8 4.5z" fill="#178157"/>
                </svg>
                <span>Filament DGA</span>
            </span>
            <span class="return">{{ $ar ? 'المكوّنات' : 'Components' }} <x-filament::icon icon="heroicon-o-arrow-up-right" /></span>
        </a>
        <button id="find" type="button" aria-haspopup="dialog" aria-keyshortcuts="Control+k Meta+k">
            <x-filament::icon icon="heroicon-o-magnifying-glass" />
            <span>{{ $ar ? 'ابحث عن مكوّن' : 'Find a component' }}</span>
            <kbd dir="ltr">Ctrl K</kbd>
        </button>
        <div class="preferences">
            <button type="button" id="compare" aria-pressed="true">
                <span class="track" aria-hidden="true"></span>{{ $ar ? 'سمة DGA' : 'DGA theme' }}
            </button>
            <x-filament::input.wrapper>
                <x-filament::input.select id="theme" data-native="ThemeSwitcher" :aria-label="$ar ? 'المظهر' : 'Appearance'">
                    <option value="system">{{ $ar ? 'النظام' : 'System' }}</option>
                    <option value="light">{{ $ar ? 'فاتح' : 'Light' }}</option>
                    <option value="dark">{{ $ar ? 'داكن' : 'Dark' }}</option>
                </x-filament::input.select>
            </x-filament::input.wrapper>
            <button type="button" id="language" lang="{{ $ar ? 'en' : 'ar' }}">
                <x-filament::icon icon="heroicon-o-language" />{{ $ar ? 'English' : 'العربية' }}
            </button>
        </div>
    </div>
</header>
<div class="fi-layout">
    <aside class="fi-sidebar fi-sidebar-open" data-native="Sidebar" data-keywords="القائمة الجانبية" aria-label="{{ $navigation }}">
        <nav class="fi-sidebar-nav" aria-label="{{ $navigation }}">
            @foreach ($pages as $group)
                <div class="fi-sidebar-group">
                    <button class="fi-sidebar-group-btn" type="button" aria-expanded="true" aria-controls="group-{{ $loop->index }}">
                        <span class="fi-sidebar-group-label">{{ $group[$lang] }}</span>
                        <x-filament::icon icon="heroicon-m-chevron-down" />
                    </button>
                    <ul class="fi-sidebar-group-items" id="group-{{ $loop->index }}">
                        @foreach ($group['items'] as $id => $item)
                            <li class="fi-sidebar-item">
                                <a href="{{ $prefix.$id }}" data-route="{{ $id }}" data-intro="{{ $item[$ar ? 4 : 3] }}" class="fi-sidebar-item-btn">
                                    <x-filament::icon :icon="'heroicon-o-'.$item[0]" />
                                    <span class="fi-sidebar-item-label">{{ $item[$ar ? 2 : 1] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
            <div class="panel-version">
                <x-filament::icon icon="heroicon-o-swatch" />
                <span>{{ $ar ? 'سمة اللوحة' : 'Panel theme' }}</span>
                <bdi>v0.1.15</bdi>
            </div>
        </nav>
    </aside>
    <div class="fi-main-ctn">
        <main id="panel-theme" class="fi-main" tabindex="-1">
            <div class="mobile-pages">
                <label for="page-select">{{ $navigation }}</label>
                <x-filament::input.wrapper>
                    <x-filament::input.select id="page-select" data-native="Sidebar">
                        @foreach ($pages as $group)
                            <optgroup label="{{ $group[$lang] }}">
                                @foreach ($group['items'] as $id => $item)
                                    <option value="{{ $id }}">{{ $item[$ar ? 2 : 1] }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </x-filament::input.select>
                </x-filament::input.wrapper>
            </div>
            <div class="fi-header" data-native="Header">
                <div>
                    <h1 class="fi-header-heading" id="page-title"></h1>
                    <p class="fi-header-subheading" id="page-intro"></p>
                </div>
                <div class="header-actions">
                    <x-filament::button id="setup" color="gray" icon="heroicon-o-code-bracket" aria-haspopup="dialog">{{ $setup }}</x-filament::button>
                    <x-filament::button data-native="CreateAction" id="new-request" icon="heroicon-o-plus" aria-haspopup="dialog">{{ $new }}</x-filament::button>
                </div>
            </div>
            <div id="native-page"></div>
            <footer>
                <p>{{ $ar ? 'مشروع مجتمعي غير رسمي، لا يتبع هيئة الحكومة الرقمية السعودية.' : 'Unofficial community project. Independent of Saudi Arabia’s Digital Government Authority.' }}</p>
                <a id="docs-installation" href="{{ $installationHref }}">{{ $installation }}</a>
                <button id="credits" aria-haspopup="dialog">{{ $ar ? 'التراخيص' : 'Licenses' }}</button>
            </footer>
        </main>
    </div>
</div>
<dialog id="guide" class="fi-modal-window" aria-labelledby="guide-title">
    <div class="dialog-head">
        <h2 id="guide-title" class="fi-modal-heading">{{ $setup }}</h2>
        <button class="fi-icon-btn" data-close aria-label="{{ $close }}"><x-filament::icon icon="heroicon-o-x-mark" /></button>
    </div>
    <p>{{ $ar ? 'ثبّت الإصدار v0.1.15 أو أحدث في مشروع Laravel، ثم انشر ملفات الواجهة.' : 'Install v0.1.15 or later in your Laravel project and publish the assets.' }}</p>
    <p><a id="guide-installation" href="{{ $installationHref }}">{{ $ar ? 'اقرأ دليل التثبيت الكامل' : 'Read the full installation guide' }}</a></p>
    <p><a id="guide-examples" href="index.html{{ $prefix }}examples">{{ $ar ? 'جرّب حقول Filament في الوضع الكامل' : 'Try Filament fields in full mode' }}</a></p>
    <pre dir="ltr"><code>composer require "filament-dga/filament-dga-components:^0.1.15"
php artisan filament-dga:install --no-interaction</code></pre>
    <p>{{ $ar ? 'لسمة اللوحة وحدها، سجّل الإضافة مرة واحدة في مزوّد لوحة Filament. لإتاحة مكوّنات DGA أيضًا، اختر' : 'For the panel theme alone, register the plugin once in your Filament panel provider. To enable DGA components too, use' }} <code dir="ltr">-&gt;full()</code>.</p>
    <pre dir="ltr"><code id="snippet">use FilamentDga\FilamentDgaPlugin;

$panel->plugin(FilamentDgaPlugin::make()->panelTheme());</code></pre>
    <p>{{ $ar ? 'إذا كنت تحدّث الحزمة من إصدار أقدم من v0.1.13، فأعد نشر ملفات الواجهة.' : 'Upgrading from before v0.1.13? Republish the assets after updating.' }}</p>
    <pre dir="ltr"><code>php artisan filament:assets</code></pre>
    <p class="fi-modal-description">{{ $ar ? 'تستخدم اللوحة ملف' : 'The panel loads' }} <bdi>filament-dga-panel.css</bdi> {{ $ar ? 'وتحتفظ بعناصر Filament الأصلية دون تحميل برمجيات مكوّنات DGA.' : 'and keeps native Filament controls without loading the DGA component scripts.' }}</p>
    <div class="dialog-actions">
        <x-filament::button id="copy" icon="heroicon-o-clipboard-document" :data-copied="$ar ? 'تم النسخ' : 'Copied'" :data-select="$ar ? 'انسخ النص المحدد' : 'Copy the selected text'">{{ $ar ? 'نسخ كود PHP' : 'Copy PHP' }}</x-filament::button>
        <span id="copy-status" role="status"></span>
    </div>
</dialog>
<dialog class="fi-modal-window" id="finder" aria-labelledby="finder-title" data-native="GlobalSearch">
    <div class="dialog-head">
        <h2 id="finder-title" class="fi-modal-heading">{{ $find }}</h2>
        <button type="button" class="fi-icon-btn" data-close aria-label="{{ $close }}"><x-filament::icon icon="heroicon-o-x-mark" /></button>
    </div>
    <div class="fi-global-search">
        <div class="fi-global-search-field">
            <x-filament::input.wrapper prefix-icon="heroicon-o-magnifying-glass">
                <x-filament::input type="search" id="finder-query" :aria-label="$find" :placeholder="$ar ? 'مثال: التقويم أو DatePicker' : 'Try calendar or DatePicker'" autocomplete="off" />
            </x-filament::input.wrapper>
        </div>
        <p id="finder-count" role="status" class="fi-global-search-result-detail"></p>
        <ul class="fi-global-search-results" id="finder-results"></ul>
    </div>
</dialog>
