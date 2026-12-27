@php
    $labels = $ar ? [
        'heading' => 'إدخالات Infolist الأصلية', 'intro' => 'كل أنواع إدخالات المعلومات الأساسية في Filament.',
        'entries' => 'أنواع الإدخالات', 'text' => 'رقم الطلب', 'icon' => 'التحقق', 'image' => 'الصورة', 'color' => 'لون العلامة',
        'keyValue' => 'بيانات إضافية', 'repeatable' => 'جهات الاتصال', 'code' => 'الحمولة', 'view' => 'إدخال View مخصص',
        'team' => 'الفريق', 'channel' => 'القناة', 'portal' => 'البوابة', 'priority' => 'الأولوية', 'normal' => 'عادية',
        'support' => 'الدعم', 'compliance' => 'الامتثال', 'primary' => 'أساسي', 'yes' => 'نعم', 'rendered' => 'يُعرض من قالب ViewEntry',
        'copy' => 'نسخ اللون', 'verified' => 'تم التحقق',
    ] : [
        'heading' => 'Native Infolist entries', 'intro' => 'Every core Filament information entry type in one view.',
        'entries' => 'Entry types', 'text' => 'Request reference', 'icon' => 'Verification', 'image' => 'Image entry', 'color' => 'Brand color',
        'keyValue' => 'Metadata', 'repeatable' => 'Contacts', 'code' => 'Payload', 'view' => 'Custom View entry', 'team' => 'Team',
        'channel' => 'Channel', 'portal' => 'Portal', 'priority' => 'Priority', 'normal' => 'Normal', 'support' => 'Support',
        'compliance' => 'Compliance', 'primary' => 'Primary', 'yes' => 'Yes', 'rendered' => 'Rendered by a ViewEntry template',
        'copy' => 'Copy color', 'verified' => 'Verified',
    ];
    $avatar = 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2264%22 height=%2264%22 viewBox=%220 0 64 64%22%3E%3Crect width=%2264%22 height=%2264%22 rx=%2232%22 fill=%22%23d9f2e5%22/%3E%3Ccircle cx=%2232%22 cy=%2225%22 r=%2211%22 fill=%22%231b8354%22/%3E%3Cpath d=%22M14 55c2-11 9-17 18-17s16 6 18 17%22 fill=%22%231b8354%22/%3E%3C/svg%3E';
@endphp

<div class="native-infolists" data-page="infolists" data-native-page="infolists">
    <section class="fi-section sample-section" aria-labelledby="native-infolists-title">
        <div class="fi-section-header">
            <div>
                <h2 class="fi-section-header-heading" id="native-infolists-title">{{ $labels['heading'] }}</h2>
                <p class="fi-section-description">{{ $labels['intro'] }}</p>
            </div>
        </div>
        <div class="fi-section-content-ctn">
            <div class="fi-section-content native-infolist-grid">
                <article class="native-entry-card" data-native="TextEntry Placeholder">
                    <span class="native-specimen-label">TextEntry</span>
                    <div class="fi-in-entry">
                        <div class="fi-in-entry-label-ctn"><span class="fi-in-entry-label">{{ $labels['text'] }}</span></div>
                        <div class="fi-in-entry-content"><span class="fi-badge fi-color-primary">REQ-2049</span></div>
                    </div>
                </article>
                <article class="native-entry-card" data-native="IconEntry">
                    <span class="native-specimen-label">IconEntry</span>
                    <div class="fi-in-entry">
                        <div class="fi-in-entry-label-ctn"><span class="fi-in-entry-label">{{ $labels['icon'] }}</span></div>
                        <div class="fi-in-entry-content">
                            <span class="native-icon native-icon-success" aria-hidden="true">
                                <x-filament::icon icon="heroicon-o-check-circle" />
                            </span>
                            <span>{{ $labels['verified'] }}</span>
                        </div>
                    </div>
                </article>
                <article class="native-entry-card" data-native="ImageEntry">
                    <span class="native-specimen-label">ImageEntry</span>
                    <div class="fi-in-entry">
                        <div class="fi-in-entry-label-ctn"><span class="fi-in-entry-label">{{ $labels['image'] }}</span></div>
                        <div class="fi-in-entry-content">
                            <img class="native-entry-avatar" src="{{ $avatar }}" alt="{{ $ar ? 'صورة المستفيد' : 'Applicant avatar' }}">
                        </div>
                    </div>
                </article>
                <article class="native-entry-card" data-native="ColorEntry">
                    <span class="native-specimen-label">ColorEntry</span>
                    <div class="fi-in-entry">
                        <div class="fi-in-entry-label-ctn"><span class="fi-in-entry-label">{{ $labels['color'] }}</span></div>
                        <div class="fi-in-entry-content native-color-entry">
                            <span class="native-color-swatch" aria-hidden="true"></span><code>#1B8354</code>
                            <button type="button" class="fi-copyable" data-copy-entry="#1B8354" aria-label="{{ $labels['copy'] }}">
                                <x-filament::icon icon="heroicon-o-clipboard-document" />
                            </button>
                        </div>
                    </div>
                </article>
                <article class="native-entry-card native-entry-card-wide" data-native="KeyValueEntry">
                    <span class="native-specimen-label">KeyValueEntry</span>
                    <div class="fi-in-entry">
                        <div class="fi-in-entry-label-ctn"><span class="fi-in-entry-label">{{ $labels['keyValue'] }}</span></div>
                        <div class="fi-in-entry-content">
                            <table class="fi-in-key-value" aria-label="{{ $labels['keyValue'] }}">
                                <tbody>
                                    <tr><th scope="row">{{ $labels['channel'] }}</th><td>{{ $labels['portal'] }}</td></tr>
                                    <tr><th scope="row">{{ $labels['priority'] }}</th><td>{{ $labels['normal'] }}</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </article>
                <article class="native-entry-card native-entry-card-wide" data-native="RepeatableEntry">
                    <span class="native-specimen-label">RepeatableEntry</span>
                    <div class="fi-in-entry">
                        <div class="fi-in-entry-label-ctn"><span class="fi-in-entry-label">{{ $labels['repeatable'] }}</span></div>
                        <div class="fi-in-entry-content">
                            <div class="fi-in-repeatable">
                                <div class="fi-in-repeatable-item"><strong>{{ $labels['support'] }}</strong><span>{{ $labels['primary'] }}</span></div>
                                <div class="fi-in-repeatable-item"><strong>{{ $labels['compliance'] }}</strong><span>{{ $labels['yes'] }}</span></div>
                            </div>
                        </div>
                    </div>
                </article>
                <article class="native-entry-card native-entry-card-wide" data-native="CodeEntry">
                    <span class="native-specimen-label">CodeEntry</span>
                    <div class="fi-in-entry">
                        <div class="fi-in-entry-label-ctn"><span class="fi-in-entry-label">{{ $labels['code'] }}</span></div>
                        <div class="fi-in-entry-content">
                            <pre dir="ltr" class="fi-in-code"><code>{
  "status": "approved",
  "score": 0.98
}</code></pre>
                        </div>
                    </div>
                </article>
                <article class="native-entry-card native-entry-card-wide" data-native="ViewEntry">
                    <span class="native-specimen-label">ViewEntry</span>
                    <div class="fi-in-entry">
                        <div class="fi-in-entry-label-ctn"><span class="fi-in-entry-label">{{ $labels['view'] }}</span></div>
                        <div class="fi-in-entry-content"><span class="fi-in-view-entry">{{ $labels['rendered'] }}</span></div>
                    </div>
                </article>
            </div>
        </div>
    </section>
    <p class="native-live-status" role="status" aria-live="polite" data-infolist-status></p>
</div>
