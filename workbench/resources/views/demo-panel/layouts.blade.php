@php
    $labels = $ar ? [
        'heading' => 'تخطيطات Filament الأصلية', 'intro' => 'أمثلة تفاعلية على مكوّنات Schema الأصلية في Filament.',
        'primitives' => 'أساسيات التخطيط', 'navigation' => 'التنقّل داخل Schema', 'horizontal' => 'تبويبات أفقية',
        'vertical' => 'تبويبات عمودية', 'wizard' => 'نموذج متعدد الخطوات', 'feedback' => 'الحالة والإجراءات',
        'verified' => 'تم التحقق', 'identity' => 'إثبات الهوية', 'address' => 'إثبات العنوان', 'first' => 'الاسم الأول',
        'last' => 'اسم العائلة', 'summary' => 'الملخص', 'notes' => 'الملاحظات', 'info' => 'المعلومات',
        'settings' => 'الإعدادات', 'details' => 'البيانات', 'review' => 'المراجعة', 'empty' => 'لا توجد مرفقات',
        'emptyDescription' => 'ستظهر الملفات هنا بعد رفعها.', 'add' => 'إضافة ملف', 'previous' => 'السابق',
        'next' => 'التالي', 'submit' => 'إرسال الطلب',
    ] : [
        'heading' => 'Native Filament layouts', 'intro' => 'Interactive examples of Filament native Schema components.',
        'primitives' => 'Layout primitives', 'navigation' => 'Schema navigation', 'horizontal' => 'Horizontal tabs',
        'vertical' => 'Vertical tabs', 'wizard' => 'Wizard form', 'feedback' => 'States and actions',
        'verified' => 'Verified', 'identity' => 'Proof of identity', 'address' => 'Proof of address',
        'first' => 'First name', 'last' => 'Last name', 'summary' => 'Summary', 'notes' => 'Notes',
        'info' => 'Information', 'settings' => 'Settings', 'details' => 'Details', 'review' => 'Review',
        'empty' => 'No attachments yet', 'emptyDescription' => 'Uploaded files will appear here.', 'add' => 'Add a file',
        'previous' => 'Previous', 'next' => 'Next', 'submit' => 'Submit request',
    ];
@endphp

<div class="native-layouts" data-page="layouts" data-native-page="layouts">
    <section class="fi-section sample-section" aria-labelledby="native-layouts-title">
        <div class="fi-section-header">
            <div>
                <h2 class="fi-section-header-heading" id="native-layouts-title">{{ $labels['heading'] }}</h2>
                <p class="fi-section-description">{{ $labels['intro'] }}</p>
            </div>
        </div>
        <div class="fi-section-content-ctn">
            <div class="fi-section-content native-layout-grid">
                <article class="native-specimen" data-native="Grid">
                    <span class="native-specimen-label">Grid</span>
                    <div class="native-grid-preview"><span>1</span><span>2</span><span>3</span><span>4</span></div>
                </article>
                <article class="native-specimen" data-native="Group">
                    <span class="native-specimen-label">Group</span>
                    <div class="native-group-preview">
                        <span>{{ $labels['identity'] }}</span><span>{{ $labels['address'] }}</span>
                    </div>
                </article>
                <article class="native-specimen" data-native="Flex">
                    <span class="native-specimen-label">Flex</span>
                    <div class="native-flex-preview">
                        <span class="fi-badge fi-color-success">{{ $labels['verified'] }}</span>
                        <span class="fi-badge">{{ $ar ? 'عنصر أصلي' : 'Native element' }}</span>
                    </div>
                </article>
                <article class="native-specimen" data-native="FusedGroup">
                    <span class="native-specimen-label">FusedGroup</span>
                    <div class="fi-input-wrp native-fused-preview">
                        <span class="native-input-prefix">#</span><span>2049</span>
                        <span class="native-input-divider"></span>
                        <span>{{ $ar ? 'طلب خدمة' : 'Service request' }}</span>
                    </div>
                </article>
                <article class="native-specimen" data-native="UnorderedList">
                    <span class="native-specimen-label">UnorderedList</span>
                    <ul class="fi-sc-unordered-list native-unordered-list">
                        <li>{{ $labels['identity'] }}</li><li>{{ $labels['address'] }}</li>
                    </ul>
                </article>
                <article class="native-specimen" data-native="Fieldset">
                    <span class="native-specimen-label">Fieldset</span>
                    <fieldset class="fi-fieldset native-fieldset">
                        <legend>{{ $labels['details'] }}</legend>
                        <span class="fi-badge fi-color-primary">{{ $ar ? 'طلب 2049' : 'Request 2049' }}</span>
                    </fieldset>
                </article>
                <article class="native-specimen native-specimen-wide" data-native="Section">
                    <span class="native-specimen-label">Section</span>
                    <div class="native-callout">
                        <span class="native-icon" aria-hidden="true"><x-filament::icon icon="heroicon-o-information-circle" /></span>
                        <div><strong>{{ $labels['primitives'] }}</strong><p>{{ $labels['intro'] }}</p></div>
                    </div>
                </article>
                <article class="native-specimen" data-native="Text">
                    <span class="native-specimen-label">Text</span>
                    <p class="fi-sc-text native-text">{{ $ar ? 'محتوى Schema دلالي' : 'Semantic Schema content' }}</p>
                </article>
                <article class="native-specimen" data-native="Icon">
                    <span class="native-specimen-label">Icon</span>
                    <span class="native-icon native-icon-success" role="img" aria-label="{{ $labels['verified'] }}">
                        <x-filament::icon icon="heroicon-o-check-circle" />
                    </span>
                </article>
                <article class="native-specimen" data-native="Image">
                    <span class="native-specimen-label">Image</span>
                    <div class="native-image-placeholder" role="img" aria-label="{{ $ar ? 'صورة تحقق' : 'Verification image' }}">
                        <x-filament::icon icon="heroicon-o-photo" />
                    </div>
                </article>
                <article class="native-specimen" data-native="Html">
                    <span class="native-specimen-label">Html</span>
                    <p class="native-html-preview"><strong>{{ $ar ? 'HTML دلالي' : 'Semantic HTML' }}</strong><br>{{ $ar ? 'جزء صغير داخل Schema.' : 'A small fragment inside a Schema.' }}</p>
                </article>
            </div>
        </div>
    </section>

    <section class="fi-section sample-section" aria-labelledby="native-layout-navigation">
        <div class="fi-section-header">
            <h2 class="fi-section-header-heading" id="native-layout-navigation">{{ $labels['navigation'] }}</h2>
        </div>
        <div class="fi-section-content-ctn">
            <div class="fi-section-content native-navigation-grid">
                <article class="native-specimen native-specimen-wide" data-native="Tabs">
                    <span class="native-specimen-label">Tabs · {{ $labels['horizontal'] }}</span>
                    <div class="fi-tabs native-tabs" id="native-layouts-tabs" data-layout-tabs="horizontal">
                        <div class="fi-tabs-list" role="tablist" aria-label="{{ $labels['horizontal'] }}">
                            <button type="button" class="fi-tabs-item" id="layout-tab-summary" role="tab" aria-selected="true" aria-controls="layout-panel-summary" data-layout-tab="summary">{{ $labels['summary'] }}</button>
                            <button type="button" class="fi-tabs-item" id="layout-tab-notes" role="tab" aria-selected="false" aria-controls="layout-panel-notes" data-layout-tab="notes" tabindex="-1">{{ $labels['notes'] }}</button>
                        </div>
                        <div class="fi-tabs-content">
                            <div id="layout-panel-summary" role="tabpanel" tabindex="0" aria-labelledby="layout-tab-summary" data-layout-panel="summary">
                                <strong>{{ $ar ? 'جاهز للمراجعة' : 'Ready for review' }}</strong>
                                <p>{{ $ar ? 'المستندات مكتملة.' : 'Documents are complete.' }}</p>
                            </div>
                            <div id="layout-panel-notes" role="tabpanel" tabindex="0" aria-labelledby="layout-tab-notes" data-layout-panel="notes" hidden>
                                <strong>{{ $labels['notes'] }}</strong>
                                <p>{{ $ar ? 'لا توجد ملاحظات جديدة.' : 'There are no new notes.' }}</p>
                            </div>
                        </div>
                    </div>
                </article>
                <article class="native-specimen native-specimen-wide" data-native="Tabs.vertical">
                    <span class="native-specimen-label">Tabs · {{ $labels['vertical'] }}</span>
                    <div class="fi-tabs fi-vertical native-tabs native-vertical-tabs" id="native-layouts-vertical-tabs" data-layout-tabs="vertical">
                        <div class="fi-tabs-list" role="tablist" aria-label="{{ $labels['vertical'] }}" aria-orientation="vertical">
                            <button type="button" class="fi-tabs-item" id="layout-tab-info" role="tab" aria-selected="true" aria-controls="layout-panel-info" data-layout-tab="info">{{ $labels['info'] }}</button>
                            <button type="button" class="fi-tabs-item" id="layout-tab-settings" role="tab" aria-selected="false" aria-controls="layout-panel-settings" data-layout-tab="settings" tabindex="-1">{{ $labels['settings'] }}</button>
                        </div>
                        <div class="fi-tabs-content">
                            <div id="layout-panel-info" role="tabpanel" tabindex="0" aria-labelledby="layout-tab-info" data-layout-panel="info">
                                <strong>{{ $ar ? 'نورة العتيبي' : 'Noura Al-Otaibi' }}</strong>
                                <p>{{ $ar ? 'صاحب الطلب' : 'Applicant' }}</p>
                            </div>
                            <div id="layout-panel-settings" role="tabpanel" tabindex="0" aria-labelledby="layout-tab-settings" data-layout-panel="settings" hidden>
                                <strong>{{ $ar ? 'التنبيهات مفعّلة' : 'Alerts enabled' }}</strong>
                                <p>{{ $ar ? 'تصل التحديثات عبر البوابة.' : 'Updates arrive through the portal.' }}</p>
                            </div>
                        </div>
                    </div>
                </article>
                <article class="native-specimen native-specimen-wide" data-native="Wizard">
                    <span class="native-specimen-label">Wizard</span>
                    <div class="fi-sc-wizard native-wizard" id="native-layouts-wizard">
                        <ol class="fi-sc-wizard-steps" aria-label="{{ $labels['wizard'] }}">
                            <li><button type="button" class="fi-sc-wizard-step fi-active" data-layout-step="0" aria-current="step"><span>1</span>{{ $labels['details'] }}</button></li>
                            <li><button type="button" class="fi-sc-wizard-step" data-layout-step="1"><span>2</span>{{ $labels['review'] }}</button></li>
                        </ol>
                        <div class="fi-sc-wizard-content">
                            <div data-layout-step-panel="0">
                                <strong>{{ $labels['details'] }}</strong>
                                <p>{{ $ar ? 'أدخل بيانات صاحب الطلب.' : 'Enter the applicant details.' }}</p>
                            </div>
                            <div data-layout-step-panel="1" hidden>
                                <strong>{{ $labels['review'] }}</strong>
                                <p>{{ $ar ? 'تحقق من البيانات قبل الإرسال.' : 'Check the details before submitting.' }}</p>
                            </div>
                        </div>
                        <div class="fi-sc-wizard-footer native-actions">
                            <button type="button" class="fi-btn" data-layout-prev disabled>{{ $labels['previous'] }}</button>
                            <button type="button" class="fi-btn fi-color-primary" data-layout-next>{{ $labels['next'] }}</button>
                            <button type="button" class="fi-btn fi-color-success" data-layout-submit hidden>{{ $labels['submit'] }}</button>
                        </div>
                        <p class="native-live-status" role="status" aria-live="polite" data-layout-wizard-status></p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="fi-section sample-section" aria-labelledby="native-layout-feedback">
        <div class="fi-section-header">
            <h2 class="fi-section-header-heading" id="native-layout-feedback">{{ $labels['feedback'] }}</h2>
        </div>
        <div class="fi-section-content-ctn">
            <div class="fi-section-content native-layout-grid">
                <article class="native-specimen" data-native="Actions">
                    <span class="native-specimen-label">Actions</span>
                    <div class="native-actions">
                        <button type="button" class="fi-btn fi-color-success" data-layout-action="submit">{{ $labels['verified'] }}</button>
                        <button type="button" class="fi-btn" data-layout-action="settings">{{ $labels['settings'] }}</button>
                    </div>
                </article>
                <article class="native-specimen" data-native="EmptyState">
                    <span class="native-specimen-label">EmptyState</span>
                    <div class="fi-empty-state">
                        <span class="native-empty-icon"><x-filament::icon icon="heroicon-o-paper-clip" /></span>
                        <strong data-layout-empty-title>{{ $labels['empty'] }}</strong>
                        <p data-layout-empty-description>{{ $labels['emptyDescription'] }}</p>
                        <button type="button" class="fi-btn fi-color-primary" data-layout-action="upload">{{ $labels['add'] }}</button>
                    </div>
                </article>
                <article class="native-specimen native-specimen-wide" data-native="Callout">
                    <span class="native-specimen-label">Callout</span>
                    <div class="native-callout native-callout-info">
                        <span class="native-icon"><x-filament::icon icon="heroicon-o-information-circle" /></span>
                        <p>{{ $ar ? 'تعمل المكوّنات الأصلية داخل Livewire وتحافظ على حالة النموذج.' : 'Native components work inside Livewire and preserve form state.' }}</p>
                    </div>
                </article>
                <article class="native-specimen" data-native="EmbeddedSchema">
                    <span class="native-specimen-label">EmbeddedSchema</span>
                    <fieldset class="fi-fieldset sample-field">
                        <legend class="fi-fieldset-legend">{{ $ar ? 'بيانات التواصل' : 'Contact details' }}</legend>
                        <label for="embedded-phone">{{ $ar ? 'الهاتف' : 'Phone' }}</label>
                        <x-filament::input.wrapper prefix="+966">
                            <x-filament::input type="tel" id="embedded-phone" dir="ltr" placeholder="501234567" />
                        </x-filament::input.wrapper>
                    </fieldset>
                </article>
                <article class="native-specimen" data-native="EmbeddedTable">
                    <span class="native-specimen-label">EmbeddedTable</span>
                    <table class="fi-ta-table" aria-label="{{ $ar ? 'حالات الطلبات' : 'Request status' }}">
                        <thead>
                            <tr>
                                <th scope="col">{{ $ar ? 'الطلب' : 'Request' }}</th>
                                <th scope="col">{{ $ar ? 'الحالة' : 'Status' }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach (array_slice($rows, 0, 2) as $row)
                                <tr class="fi-ta-row">
                                    <td>{{ $row['id'] }}</td>
                                    <td><x-filament::badge :color="$loop->first ? 'warning' : 'success'">{{ $row['status'] }}</x-filament::badge></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </article>
                <article class="native-specimen" data-native="Livewire JsComponent">
                    <span class="native-specimen-label">Livewire · JsComponent</span>
                    <p>{{ $ar ? 'معاينة محلية لعدّاد تفاعلي دون اتصال بالخادم.' : 'Local preview of a counter with no server connection.' }}</p>
                    <div class="sample-actions">
                        <x-filament::button id="counter-add" color="gray" icon="heroicon-o-plus">
                            {{ $ar ? 'إضافة طلب' : 'Add request' }}
                        </x-filament::button>
                        <output id="counter-value" for="counter-add" aria-label="{{ $ar ? 'عدد الطلبات' : 'Request count' }}">0</output>
                    </div>
                </article>
                <article class="native-specimen" data-native="RenderHook View">
                    <span class="native-specimen-label">RenderHook · View</span>
                    <aside class="fi-callout fi-color fi-color-info">
                        <x-filament::icon icon="heroicon-o-information-circle" />
                        {{ $ar ? 'تنبيه مخصّص قبل النموذج. المدة المتوقعة للمراجعة يومان.' : 'Custom notice before the form. Allow two days for review.' }}
                    </aside>
                </article>
                <article class="native-specimen" data-native="LoadingSection">
                    <span class="native-specimen-label">LoadingSection</span>
                    <div class="native-loading-state" role="status" aria-live="polite">
                        <span class="native-loading-dot"></span>{{ $ar ? 'جارٍ تحميل القسم...' : 'Loading section...' }}
                    </div>
                </article>
                <article class="native-specimen" data-native="AsyncComponent">
                    <span class="native-specimen-label">AsyncComponent</span>
                    <div class="native-async-state">
                        <span class="native-loading-dot"></span>
                        <span>{{ $ar ? 'سيظهر المحتوى قريبًا.' : 'Content will appear shortly.' }}</span>
                    </div>
                </article>
                <article class="native-specimen" data-native="LoadingPlaceholder">
                    <span class="native-specimen-label">LoadingPlaceholder</span>
                    <div class="native-placeholder-lines" role="status" aria-label="{{ $ar ? 'جارٍ التحميل' : 'Loading' }}">
                        <span>
                        </span>
                        <span>
                        </span>
                        <span>
                        </span>
                    </div>
                </article>
                <article class="native-specimen" data-native="LazyLoadedState">
                    <span class="native-specimen-label">LazyLoadedState</span>
                    <div class="native-async-state">
                        <span class="native-loading-dot"></span>
                        <span>{{ $ar ? 'يتم التحميل عند الظهور.' : 'Loads when visible.' }}</span>
                    </div>
                </article>
            </div>
        </div>
        <p class="native-live-status" role="status" aria-live="polite" data-layout-status></p>
    </section>
</div>
