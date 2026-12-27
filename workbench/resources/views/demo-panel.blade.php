@php
    $title = $ar ? 'طلبات الخدمات' : 'Service requests';
    $new = $ar ? 'طلب خدمة جديد' : 'New request';
    $setup = $ar ? 'تفعيل السمة' : 'Theme setup';
    $close = $ar ? 'إغلاق' : 'Close';
    $statuses = [
        'review' => [$rows[0]['status'], 'warning', 'clock'],
        'approved' => [$rows[1]['status'], 'success', 'check-circle'],
        'waiting' => [$rows[2]['status'], 'info', 'document-text'],
    ];
    $statusKeys = array_flip(array_map(fn ($status) => $status[0], $statuses));
@endphp
<a id="skip" class="skip" href="#panel-theme">{{ $ar ? 'انتقل إلى الطلبات' : 'Skip to requests' }}</a>
<header class="fi-topbar-ctn">
    <div class="fi-topbar">
        <a id="components" href="{{ $ar ? 'index.html#ar/button' : 'index.html' }}">
            <span class="wordmark" dir="ltr">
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
        <div class="preferences">
            <button type="button" id="compare" aria-pressed="true">
                <span class="track" aria-hidden="true"></span>{{ $ar ? 'سمة DGA' : 'DGA theme' }}
            </button>
            <x-filament::input.wrapper>
                <x-filament::input.select id="theme" :aria-label="$ar ? 'المظهر' : 'Appearance'">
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
    <aside class="fi-sidebar fi-sidebar-open" aria-label="{{ $ar ? 'بوابة الخدمات' : 'Service portal' }}">
        <nav class="fi-sidebar-nav" aria-label="{{ $ar ? 'حالة الطلب' : 'Request status' }}">
            <div class="fi-sidebar-group">
                <div class="fi-sidebar-group-label">{{ $ar ? 'بوابة الخدمات' : 'Service portal' }}</div>
                <ul class="fi-sidebar-group-items">
                    @foreach (['all' => [$title, '', 'squares-2x2'], ...$statuses] as $key => $status)
                        <li class="fi-sidebar-item">
                            <button class="fi-sidebar-item-btn" data-filter="{{ $key }}" aria-pressed="false">
                                <x-filament::icon :icon="'heroicon-o-'.$status[2]" />
                                <span class="fi-sidebar-item-label">{{ $status[0] }}</span>
                            </button>
                        </li>
                    @endforeach
                </ul>
            </div>
        </nav>
        <div class="side-note">
            <x-filament::icon icon="heroicon-o-swatch" />
            <strong>{{ $ar ? 'سمة لوحة Filament' : 'Filament panel theme' }}</strong>
            <p>{{ $ar ? 'عطّل سمة DGA في الشريط العلوي لمقارنة التصميم بمظهر Filament الافتراضي.' : 'Turn off DGA theme in the top bar to compare the same panel with default Filament styling.' }}</p>
        </div>
    </aside>
    <div class="fi-main-ctn">
        <main id="panel-theme" class="fi-main" tabindex="-1">
            <div class="fi-header">
                <div>
                    <h1 class="fi-header-heading">{{ $title }}</h1>
                    <p class="fi-header-subheading">{{ $ar ? 'معاينة تفاعلية ببيانات تجريبية' : 'Interactive preview with sample data' }}</p>
                </div>
                <div class="header-actions">
                    <x-filament::button id="setup" color="gray" icon="heroicon-o-code-bracket" aria-haspopup="dialog">{{ $setup }}</x-filament::button>
                    <x-filament::button id="new-request" icon="heroicon-o-plus" aria-haspopup="dialog">{{ $new }}</x-filament::button>
                </div>
            </div>
            <div class="fi-wi-stats-overview">
                @foreach ($stats as $stat)
                    {{ $stat->container($schema)->render() }}
                @endforeach
            </div>
            <div id="saved" role="status" class="fi-no-notification fi-inline" data-message="{{ $ar ? 'تم حفظ الطلب التجريبي' : 'Sample request saved' }}"></div>
            <section class="fi-ta-ctn" aria-labelledby="table-title">
                <div class="fi-ta-main">
                    <div class="fi-ta-header">
                        <h2 class="fi-ta-header-heading" id="table-title">{{ $ar ? 'آخر الطلبات' : 'Recent requests' }}</h2>
                        <div class="table-tools">
                            <x-filament::input.wrapper>
                                <x-filament::input id="search" type="search" :placeholder="$ar ? 'ابحث برقم الطلب أو الخدمة' : 'Search by ID or service'" :aria-label="$ar ? 'البحث في الطلبات' : 'Search requests'" autocomplete="off" />
                            </x-filament::input.wrapper>
                            <x-filament::input.wrapper class="compact-filter">
                                <x-filament::input.select id="status" :aria-label="$ar ? 'حالة الطلب' : 'Request status'">
                                    <option value="all">{{ $ar ? 'كل الحالات' : 'All statuses' }}</option>
                                    @foreach ($statuses as $key => $status)
                                        <option value="{{ $key }}">{{ $status[0] }}</option>
                                    @endforeach
                                </x-filament::input.select>
                            </x-filament::input.wrapper>
                        </div>
                    </div>
                    <table class="fi-ta-table" aria-labelledby="table-title">
                        <thead>
                            <tr>
                                <th class="fi-ta-header-cell" scope="col" aria-sort="descending">
                                    <button class="fi-ta-header-cell-sort-btn" id="sort-request">
                                        {{ $ar ? 'الطلب' : 'Request' }}<x-filament::icon icon="heroicon-m-chevron-down" />
                                    </button>
                                </th>
                                <th class="fi-ta-header-cell" scope="col">{{ $ar ? 'الخدمة' : 'Service' }}</th>
                                <th class="fi-ta-header-cell" scope="col">{{ $ar ? 'الحالة' : 'Status' }}</th>
                                <th class="fi-ta-header-cell time" scope="col">{{ $ar ? 'آخر تحديث' : 'Updated' }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $row)
                                @php($key = $statusKeys[$row['status']])
                                <tr class="fi-ta-row" data-status="{{ $key }}">
                                    <td class="fi-ta-cell">{{ $row['id'] }}</td>
                                    <td class="fi-ta-cell">{{ $row['service'] }}</td>
                                    <td class="fi-ta-cell"><x-filament::badge :color="$statuses[$key][1]">{{ $row['status'] }}</x-filament::badge></td>
                                    <td class="fi-ta-cell time">{{ $row['updated'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <p id="empty" hidden>{{ $ar ? 'لا توجد طلبات مطابقة.' : 'No matching requests.' }}</p>
                    <nav class="fi-pagination" aria-label="{{ $ar ? 'صفحات الطلبات' : 'Request pages' }}">
                        <span id="range" role="status" data-of="{{ $ar ? 'من' : 'of' }}"></span>
                        <x-filament::button color="gray" size="sm" id="previous">{{ $ar ? 'السابق' : 'Previous' }}</x-filament::button>
                        <x-filament::button color="gray" size="sm" id="next">{{ $ar ? 'التالي' : 'Next' }}</x-filament::button>
                    </nav>
                </div>
            </section>
            <footer>
                <p>{{ $ar ? 'مشروع مجتمعي غير رسمي، لا يتبع هيئة الحكومة الرقمية السعودية.' : 'Unofficial community project. Independent of Saudi Arabia’s Digital Government Authority.' }}</p>
                <button id="credits" aria-haspopup="dialog">{{ $ar ? 'التراخيص' : 'Licenses' }}</button>
            </footer>
        </main>
    </div>
</div>
<dialog id="request-dialog" class="fi-modal-window" aria-labelledby="request-title">
    <div class="dialog-head">
        <h2 class="fi-modal-heading" id="request-title">{{ $new }}</h2>
        <button type="button" class="fi-icon-btn" data-close aria-label="{{ $close }}"><x-filament::icon icon="heroicon-o-x-mark" /></button>
    </div>
    <p class="fi-modal-description">{{ $ar ? 'استخدم بيانات تجريبية فقط. يُحذف الطلب عند إعادة تحميل الصفحة.' : 'Use sample data only. Reloading clears your requests.' }}</p>
    <form id="request-form" autocomplete="off">
        <div class="field">
            <label class="fi-fo-field-label" for="applicant">{{ $ar ? 'اسم المستفيد' : 'Applicant name' }}</label>
            <x-filament::input.wrapper>
                <x-filament::input id="applicant" :value="$ar ? 'سارة محمد القحطاني' : 'Sara Al-Qahtani'" required maxlength="100" />
            </x-filament::input.wrapper>
        </div>
        <div class="field">
            <label class="fi-fo-field-label" for="service">{{ $ar ? 'الخدمة' : 'Service' }}</label>
            <x-filament::input.wrapper>
                <x-filament::input.select id="service" required>
                    @foreach ($services as $key => $name)
                        <option value="{{ $key }}">{{ $name }}</option>
                    @endforeach
                </x-filament::input.select>
            </x-filament::input.wrapper>
        </div>
        <div class="field">
            <label class="fi-fo-field-label" for="date">{{ $ar ? 'تاريخ التقديم' : 'Submission date' }}</label>
            <x-filament::input.wrapper>
                <x-filament::input type="date" id="date" required />
            </x-filament::input.wrapper>
        </div>
        <div class="field">
            <label class="fi-fo-field-label" for="notes">{{ $ar ? 'ملاحظات' : 'Notes' }}</label>
            <div class="fi-input-wrp fi-fo-textarea"><textarea id="notes" rows="2" maxlength="500"></textarea></div>
        </div>
        <div class="dialog-actions">
            <x-filament::button id="save-request" type="submit">{{ $ar ? 'حفظ الطلب' : 'Save request' }}</x-filament::button>
            <x-filament::button color="gray" data-close>{{ $ar ? 'إلغاء' : 'Cancel' }}</x-filament::button>
        </div>
    </form>
</dialog>
<dialog id="guide" class="fi-modal-window" aria-labelledby="guide-title">
    <div class="dialog-head">
        <h2 id="guide-title" class="fi-modal-heading">{{ $setup }}</h2>
        <button class="fi-icon-btn" data-close aria-label="{{ $close }}"><x-filament::icon icon="heroicon-o-x-mark" /></button>
    </div>
    <p>{{ $ar ? 'تتوفر السمة في فرع main، ولا يشملها الإصدار v0.1.6. سجّل الإضافة في مزوّد لوحة Filament الحالية.' : 'The theme is on main and is separate from v0.1.6. Register the plugin in your existing Filament panel provider.' }}</p>
    <pre dir="ltr"><code id="snippet">use FilamentDga\FilamentDgaPlugin;

$panel->plugin(FilamentDgaPlugin::make()->panelTheme());</code></pre>
    <p>{{ $ar ? 'انشر ملفات السمة والخطوط المحلية.' : 'Publish the theme and its local fonts.' }}</p>
    <pre dir="ltr"><code>php artisan filament-dga:install</code></pre>
    <p class="fi-modal-description">{{ $ar ? 'تستخدم اللوحة ملف' : 'The panel loads' }} <bdi>filament-dga-panel.css</bdi> {{ $ar ? 'وتحتفظ بعناصر Filament الأصلية دون تحميل برمجيات مكوّنات DGA.' : 'and keeps native Filament controls without loading the DGA component scripts.' }}</p>
    <div class="dialog-actions">
        <x-filament::button id="copy" icon="heroicon-o-clipboard-document" :data-copied="$ar ? 'تم النسخ' : 'Copied'" :data-select="$ar ? 'انسخ النص المحدد' : 'Copy the selected text'">{{ $ar ? 'نسخ كود PHP' : 'Copy PHP' }}</x-filament::button>
        <span id="copy-status" role="status"></span>
    </div>
</dialog>
