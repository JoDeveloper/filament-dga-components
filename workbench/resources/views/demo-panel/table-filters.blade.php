@php
    $copy = $ar ? [
        'heading' => 'أعمدة ومرشّحات الجداول الأصلية',
        'intro' => 'أمثلة محلية قابلة للتجربة للأعمدة المنطقية والوسوم والعرض المخصص وملخّصات الجدول وجميع أنواع المرشّحات.',
        'columns' => 'أنواع الأعمدة',
        'columnsIntro' => 'تُظهر الخلايا قيمًا حقيقية مع حالة قابلة للتغيير دون طلبات خادم.',
        'request' => 'الطلب',
        'service' => 'الخدمة',
        'approved' => 'معتمد',
        'tags' => 'الوسوم',
        'progress' => 'التقدّم',
        'yes' => 'نعم',
        'no' => 'لا',
        'toggleBoolean' => 'تغيير حالة الاعتماد',
        'summary' => 'ملخّصات الجهة',
        'count' => 'العدد',
        'average' => 'المتوسط',
        'range' => 'النطاق',
        'sum' => 'المجموع',
        'values' => 'القيم',
        'filters' => 'أنواع المرشّحات',
        'filtersIntro' => 'جرّب المرشّحات معًا؛ تُحدَّث الصفوف والملخّصات محليًا.',
        'filter' => 'مرشّح عام',
        'search' => 'ابحث في الطلبات أو الخدمات',
        'selectFilter' => 'SelectFilter',
        'status' => 'الحالة',
        'allStatuses' => 'كل الحالات',
        'review' => 'قيد المراجعة',
        'approvedStatus' => 'معتمد',
        'waiting' => 'بانتظار المرفقات',
        'multiSelect' => 'MultiSelectFilter',
        'channel' => 'القنوات',
        'allChannels' => 'كل القنوات',
        'online' => 'رقمية',
        'office' => 'حضورية',
        'phone' => 'هاتفية',
        'ternary' => 'TernaryFilter',
        'documents' => 'المستندات مكتملة',
        'all' => 'الكل',
        'true' => 'نعم',
        'false' => 'لا',
        'trashed' => 'TrashedFilter',
        'trashedLabel' => 'حالة السجلات المحذوفة',
        'withTrashed' => 'مع المحذوفة',
        'onlyTrashed' => 'المحذوفة فقط',
        'queryBuilder' => 'QueryBuilder',
        'queryIntro' => 'أضف شروطًا مركّبة لتصفية السجلات.',
        'field' => 'الحقل',
        'operator' => 'المعامل',
        'value' => 'القيمة',
        'reference' => 'رقم الطلب',
        'contains' => 'يحتوي',
        'equals' => 'يساوي',
        'greater' => 'أكبر من',
        'less' => 'أصغر من',
        'addRule' => 'إضافة شرط',
        'removeRule' => 'حذف الشرط',
        'apply' => 'تطبيق المرشّحات',
        'reset' => 'إعادة الضبط',
        'visible' => 'السجلات الظاهرة',
        'noResults' => 'لا توجد سجلات مطابقة.',
        'allRecords' => 'كل السجلات',
        'amount' => 'القيمة',
        'score' => 'الدرجة',
        'trashedRecord' => 'محذوف',
        'activeRecord' => 'نشط',
        'filterStatus' => 'جاهز للتصفية.',
    ] : [
        'heading' => 'Native table columns and filters',
        'intro' => 'Interactive local specimens for Boolean, Tags and View columns, table summaries and every filter type.',
        'columns' => 'Column types',
        'columnsIntro' => 'Cells show real values with a local toggle and no server requests.',
        'request' => 'Request',
        'service' => 'Service',
        'approved' => 'Approved',
        'tags' => 'Tags',
        'progress' => 'Progress',
        'yes' => 'Yes',
        'no' => 'No',
        'toggleBoolean' => 'Toggle approval state',
        'summary' => 'Table summaries',
        'count' => 'Count',
        'average' => 'Average',
        'range' => 'Range',
        'sum' => 'Sum',
        'values' => 'Values',
        'filters' => 'Filter types',
        'filtersIntro' => 'Combine the filters to update rows and summaries locally.',
        'filter' => 'Base Filter',
        'search' => 'Search requests or services',
        'selectFilter' => 'SelectFilter',
        'status' => 'Status',
        'allStatuses' => 'All statuses',
        'review' => 'In review',
        'approvedStatus' => 'Approved',
        'waiting' => 'Awaiting documents',
        'multiSelect' => 'MultiSelectFilter',
        'channel' => 'Channels',
        'allChannels' => 'All channels',
        'online' => 'Online',
        'office' => 'In person',
        'phone' => 'Phone',
        'ternary' => 'TernaryFilter',
        'documents' => 'Documents complete',
        'all' => 'All',
        'true' => 'Yes',
        'false' => 'No',
        'trashed' => 'TrashedFilter',
        'trashedLabel' => 'Trashed records',
        'withTrashed' => 'With trashed',
        'onlyTrashed' => 'Only trashed',
        'queryBuilder' => 'QueryBuilder',
        'queryIntro' => 'Add compound conditions to filter the records.',
        'field' => 'Field',
        'operator' => 'Operator',
        'value' => 'Value',
        'reference' => 'Request ID',
        'contains' => 'Contains',
        'equals' => 'Equals',
        'greater' => 'Greater than',
        'less' => 'Less than',
        'addRule' => 'Add rule',
        'removeRule' => 'Remove rule',
        'apply' => 'Apply filters',
        'reset' => 'Reset',
        'visible' => 'Visible records',
        'noResults' => 'No matching records.',
        'allRecords' => 'All records',
        'amount' => 'Amount',
        'score' => 'Score',
        'trashedRecord' => 'Trashed',
        'activeRecord' => 'Active',
        'filterStatus' => 'Ready to filter.',
    ];

    $tableRows = $ar ? [
        ['id' => '2048', 'service' => 'تجديد رخصة منشأة', 'status' => 'review', 'channel' => 'online', 'approved' => false, 'documents' => true, 'trashed' => false, 'amount' => 1200, 'score' => 82, 'tags' => ['ترخيص', 'عاجل']],
        ['id' => '2047', 'service' => 'تصريح نشاط رقمي', 'status' => 'approved', 'channel' => 'office', 'approved' => true, 'documents' => true, 'trashed' => false, 'amount' => 850, 'score' => 94, 'tags' => ['تصريح']],
        ['id' => '2046', 'service' => 'استشارة امتثال', 'status' => 'waiting', 'channel' => 'phone', 'approved' => false, 'documents' => false, 'trashed' => false, 'amount' => 450, 'score' => 61, 'tags' => ['امتثال', 'مستندات']],
        ['id' => '2045', 'service' => 'بلاغ خدمة', 'status' => 'review', 'channel' => 'online', 'approved' => false, 'documents' => true, 'trashed' => true, 'amount' => 300, 'score' => 48, 'tags' => ['دعم']],
        ['id' => '2044', 'service' => 'تحديث بيانات منشأة', 'status' => 'approved', 'channel' => 'office', 'approved' => true, 'documents' => true, 'trashed' => false, 'amount' => 700, 'score' => 88, 'tags' => ['بيانات']],
    ] : [
        ['id' => '2048', 'service' => 'Renew establishment licence', 'status' => 'review', 'channel' => 'online', 'approved' => false, 'documents' => true, 'trashed' => false, 'amount' => 1200, 'score' => 82, 'tags' => ['Licence', 'Urgent']],
        ['id' => '2047', 'service' => 'Digital activity permit', 'status' => 'approved', 'channel' => 'office', 'approved' => true, 'documents' => true, 'trashed' => false, 'amount' => 850, 'score' => 94, 'tags' => ['Permit']],
        ['id' => '2046', 'service' => 'Compliance consultation', 'status' => 'waiting', 'channel' => 'phone', 'approved' => false, 'documents' => false, 'trashed' => false, 'amount' => 450, 'score' => 61, 'tags' => ['Compliance', 'Documents']],
        ['id' => '2045', 'service' => 'Service complaint', 'status' => 'review', 'channel' => 'online', 'approved' => false, 'documents' => true, 'trashed' => true, 'amount' => 300, 'score' => 48, 'tags' => ['Support']],
        ['id' => '2044', 'service' => 'Establishment data update', 'status' => 'approved', 'channel' => 'office', 'approved' => true, 'documents' => true, 'trashed' => false, 'amount' => 700, 'score' => 88, 'tags' => ['Data']],
    ];

    $statusLabels = [
        'review' => $copy['review'],
        'approved' => $copy['approvedStatus'],
        'waiting' => $copy['waiting'],
    ];
    $channelLabels = [
        'online' => $copy['online'],
        'office' => $copy['office'],
        'phone' => $copy['phone'],
    ];
@endphp

<div class="native-table-filters" data-native-family="table-filters" data-page-family="table-filters">
    <section class="fi-section sample-section" aria-labelledby="table-filters-heading">
        <div class="fi-section-header">
            <h2 class="fi-section-header-heading" id="table-filters-heading">{{ $copy['heading'] }}</h2>
            <p class="fi-section-header-description">{{ $copy['intro'] }}</p>
        </div>
    </section>

    <section class="fi-section sample-section" aria-labelledby="table-column-types-heading">
        <div class="fi-section-header">
            <h2 class="fi-section-header-heading" id="table-column-types-heading">{{ $copy['columns'] }}</h2>
            <p class="fi-section-header-description">{{ $copy['columnsIntro'] }}</p>
        </div>
        <div class="fi-section-content-ctn">
            <div class="fi-section-content native-table-filters-columns">
                <div class="native-table-filters-scroll">
                    <table class="fi-ta-table native-filter-table" aria-describedby="table-column-types-heading">
                        <caption class="fi-sr-only">{{ $copy['columns'] }}</caption>
                        <thead>
                            <tr>
                                <th class="fi-ta-header-cell" scope="col">{{ $copy['request'] }}</th>
                                <th class="fi-ta-header-cell" scope="col">{{ $copy['service'] }}</th>
                                <th class="fi-ta-header-cell" scope="col">{{ $copy['approved'] }}</th>
                                <th class="fi-ta-header-cell" scope="col">{{ $copy['tags'] }}</th>
                                <th class="fi-ta-header-cell" scope="col">{{ $copy['progress'] }}</th>
                            </tr>
                        </thead>
                        <tbody data-filter-rows>
                            @foreach ($tableRows as $row)
                                <tr class="fi-ta-row" data-filter-row data-record-id="{{ $row['id'] }}" data-service="{{ strtolower($row['service']) }}" data-status="{{ $row['status'] }}" data-channel="{{ $row['channel'] }}" data-documents="{{ $row['documents'] ? 'true' : 'false' }}" data-trashed="{{ $row['trashed'] ? 'true' : 'false' }}" data-amount="{{ $row['amount'] }}" data-score="{{ $row['score'] }}" data-tags="{{ strtolower(implode(' ', $row['tags'])) }}" data-approved="{{ $row['approved'] ? 'true' : 'false' }}">
                                    <th class="fi-ta-cell fi-ta-text" scope="row" data-label="{{ $copy['request'] }}"><strong>{{ $row['id'] }}</strong></th>
                                    <td class="fi-ta-cell fi-ta-text" data-label="{{ $copy['service'] }}">{{ $row['service'] }}</td>
                                    <td class="fi-ta-cell" data-label="{{ $copy['approved'] }}" data-native="BooleanColumn">
                                        <button class="native-boolean-cell" type="button" data-boolean-toggle aria-pressed="{{ $row['approved'] ? 'true' : 'false' }}" data-state="{{ $row['approved'] ? 'true' : 'false' }}">
                                            <span class="fi-sr-only">{{ $copy['toggleBoolean'] }} {{ $row['id'] }}</span>
                                            <span class="native-boolean-icon" aria-hidden="true" data-boolean-icon>{{ $row['approved'] ? '✓' : '—' }}</span>
                                            <span class="native-boolean-label" data-boolean-label>{{ $row['approved'] ? $copy['yes'] : $copy['no'] }}</span>
                                        </button>
                                    </td>
                                    <td class="fi-ta-cell" data-label="{{ $copy['tags'] }}" data-native="TagsColumn">
                                        <div class="native-filter-tags" aria-label="{{ $copy['tags'] }}">
                                            @foreach ($row['tags'] as $tag)
                                                <span class="fi-badge fi-color-gray"><span class="fi-badge-label">{{ $tag }}</span></span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="fi-ta-cell" data-label="{{ $copy['progress'] }}" data-native="ViewColumn">
                                        <div class="native-view-column">
                                            <div class="native-view-column-head">
                                                <span>{{ $row['score'] }}%</span>
                                                <span class="fi-sr-only">{{ $copy['progress'] }}</span>
                                            </div>
                                            <meter min="0" max="100" value="{{ $row['score'] }}" aria-label="{{ $copy['progress'] }} {{ $row['id'] }}">
                                            </meter>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="native-table-filters-empty" data-filter-empty role="status" hidden>{{ $copy['noResults'] }}</p>
            </div>
        </div>
    </section>

    <section class="fi-section sample-section" aria-labelledby="table-summary-heading">
        <div class="fi-section-header">
            <h2 class="fi-section-header-heading" id="table-summary-heading">{{ $copy['summary'] }}</h2>
        </div>
        <div class="fi-section-content-ctn">
            <div class="fi-section-content native-summary-grid">
                <article class="native-summary-card" data-native="Count">
                    <span class="native-specimen-label" lang="en" dir="ltr">Count</span>
                    <span class="native-summary-label">{{ $copy['count'] }}</span>
                    <strong data-summary-count>{{ count($tableRows) }}</strong>
                </article>
                <article class="native-summary-card" data-native="Average">
                    <span class="native-specimen-label" lang="en" dir="ltr">Average</span>
                    <span class="native-summary-label">{{ $copy['average'] }}</span>
                    <strong data-summary-average>—</strong>
                </article>
                <article class="native-summary-card" data-native="Range">
                    <span class="native-specimen-label" lang="en" dir="ltr">Range</span>
                    <span class="native-summary-label">{{ $copy['range'] }}</span>
                    <strong data-summary-range>—</strong>
                </article>
                <article class="native-summary-card" data-native="Sum">
                    <span class="native-specimen-label" lang="en" dir="ltr">Sum</span>
                    <span class="native-summary-label">{{ $copy['sum'] }}</span>
                    <strong data-summary-sum>—</strong>
                </article>
                <article class="native-summary-card native-summary-card-values" data-native="Values">
                    <span class="native-specimen-label" lang="en" dir="ltr">Values</span>
                    <span class="native-summary-label">{{ $copy['values'] }}</span>
                    <div class="native-summary-values" data-summary-values><span class="fi-badge fi-color-gray">—</span></div>
                </article>
            </div>
        </div>
    </section>

    <section class="fi-section sample-section" aria-labelledby="table-filter-types-heading">
        <div class="fi-section-header">
            <h2 class="fi-section-header-heading" id="table-filter-types-heading">{{ $copy['filters'] }}</h2>
            <p class="fi-section-header-description">{{ $copy['filtersIntro'] }}</p>
        </div>
        <div class="fi-section-content-ctn">
            <form class="fi-section-content native-filter-form" data-filter-form novalidate>
                <div class="native-filter-grid">
                    <fieldset class="native-filter-card" data-native="Filter">
                        <legend class="native-specimen-label"><bdi lang="en" dir="ltr">Filter</bdi></legend>
                        <label class="fi-fo-field-label" for="native-filter-search">{{ $copy['filter'] }}</label>
                        <x-filament::input.wrapper suffix-icon="heroicon-o-magnifying-glass">
                            <x-filament::input id="native-filter-search" type="search" data-filter-search :placeholder="$copy['search']" autocomplete="off" />
                        </x-filament::input.wrapper>
                    </fieldset>

                    <fieldset class="native-filter-card" data-native="SelectFilter">
                        <legend class="native-specimen-label"><bdi lang="en" dir="ltr">SelectFilter</bdi></legend>
                        <label class="fi-fo-field-label" for="native-filter-status">{{ $copy['status'] }}</label>
                        <x-filament::input.wrapper>
                            <x-filament::input.select id="native-filter-status" data-filter-status>
                                <option value="all">{{ $copy['allStatuses'] }}</option>
                                <option value="review">{{ $copy['review'] }}</option>
                                <option value="approved">{{ $copy['approvedStatus'] }}</option>
                                <option value="waiting">{{ $copy['waiting'] }}</option>
                            </x-filament::input.select>
                        </x-filament::input.wrapper>
                    </fieldset>

                    <fieldset class="native-filter-card" data-native="MultiSelectFilter">
                        <legend class="native-specimen-label"><bdi lang="en" dir="ltr">MultiSelectFilter</bdi></legend>
                        <label class="fi-fo-field-label" for="native-filter-channel">{{ $copy['channel'] }}</label>
                        <x-filament::input.wrapper>
                            <x-filament::input.select id="native-filter-channel" data-filter-channel multiple size="3" aria-describedby="native-filter-channel-help">
                                <option value="online">{{ $copy['online'] }}</option>
                                <option value="office">{{ $copy['office'] }}</option>
                                <option value="phone">{{ $copy['phone'] }}</option>
                            </x-filament::input.select>
                        </x-filament::input.wrapper>
                        <span id="native-filter-channel-help" class="fi-fo-field-wrp-helper-text">{{ $copy['allChannels'] }} · <bdi lang="en" dir="ltr">Ctrl/⌘</bdi> {{ $ar ? 'للاختيار المتعدد' : 'for multiple selection' }}</span>
                    </fieldset>

                    <fieldset class="native-filter-card" data-native="TernaryFilter">
                        <legend class="native-specimen-label"><bdi lang="en" dir="ltr">TernaryFilter</bdi></legend>
                        <label class="fi-fo-field-label" for="native-filter-documents">{{ $copy['documents'] }}</label>
                        <x-filament::input.wrapper>
                            <x-filament::input.select id="native-filter-documents" data-filter-documents>
                                <option value="all">{{ $copy['all'] }}</option>
                                <option value="true">{{ $copy['true'] }}</option>
                                <option value="false">{{ $copy['false'] }}</option>
                            </x-filament::input.select>
                        </x-filament::input.wrapper>
                    </fieldset>

                    <fieldset class="native-filter-card" data-native="TrashedFilter">
                        <legend class="native-specimen-label"><bdi lang="en" dir="ltr">TrashedFilter</bdi></legend>
                        <label class="fi-fo-field-label" for="native-filter-trashed">{{ $copy['trashedLabel'] }}</label>
                        <x-filament::input.wrapper>
                            <x-filament::input.select id="native-filter-trashed" data-filter-trashed>
                                <option value="all">{{ $copy['all'] }}</option>
                                <option value="with">{{ $copy['withTrashed'] }}</option>
                                <option value="only">{{ $copy['onlyTrashed'] }}</option>
                            </x-filament::input.select>
                        </x-filament::input.wrapper>
                    </fieldset>
                </div>

                <fieldset class="native-filter-card native-query-builder" data-native="QueryBuilder">
                    <legend class="native-specimen-label"><bdi lang="en" dir="ltr">QueryBuilder</bdi></legend>
                    <p class="native-filter-description">{{ $copy['queryIntro'] }}</p>
                    <div class="native-query-rules" data-query-rules>
                        <div class="native-query-rule" data-query-rule>
                            <label class="sample-field">
                                <span class="fi-fo-field-label">{{ $copy['field'] }}</span>
                                <select class="fi-input" data-query-field>
                                    <option value="service">{{ $copy['service'] }}</option>
                                    <option value="status">{{ $copy['status'] }}</option>
                                    <option value="amount">{{ $copy['amount'] }}</option>
                                    <option value="score">{{ $copy['score'] }}</option>
                                </select>
                            </label>
                            <label class="sample-field">
                                <span class="fi-fo-field-label">{{ $copy['operator'] }}</span>
                                <select class="fi-input" data-query-operator>
                                    <option value="contains">{{ $copy['contains'] }}</option>
                                    <option value="equals">{{ $copy['equals'] }}</option>
                                    <option value="greater">{{ $copy['greater'] }}</option>
                                    <option value="less">{{ $copy['less'] }}</option>
                                </select>
                            </label>
                            <label class="sample-field">
                                <span class="fi-fo-field-label">{{ $copy['value'] }}</span>
                                <input class="fi-input" type="search" data-query-value placeholder="{{ $copy['reference'] }}" autocomplete="off" />
                            </label>
                            <button class="fi-icon-btn native-query-remove" type="button" data-query-remove aria-label="{{ $copy['removeRule'] }}">
                                <x-filament::icon icon="heroicon-o-trash" />
                            </button>
                        </div>
                    </div>
                    <div class="native-query-actions">
                        <button class="fi-btn fi-color-gray" type="button" data-query-add><x-filament::icon icon="heroicon-o-plus" />{{ $copy['addRule'] }}</button>
                    </div>
                </fieldset>

                <div class="native-filter-actions">
                    <button class="fi-btn fi-color-primary" type="submit" data-filter-apply><x-filament::icon icon="heroicon-o-funnel" />{{ $copy['apply'] }}</button>
                    <button class="fi-btn fi-color-gray" type="button" data-filter-reset>{{ $copy['reset'] }}</button>
                    <span class="native-filter-live" data-filter-live role="status" aria-live="polite">{{ $copy['filterStatus'] }}</span>
                </div>
            </form>
        </div>
    </section>
</div>
