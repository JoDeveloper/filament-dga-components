<section class="fi-ta-ctn native-table-showcase sample-wide" aria-labelledby="native-tables-heading">
    <div class="fi-ta-main">
        <div class="fi-ta-header">
            <div>
                <h2 class="fi-ta-header-heading" id="native-tables-heading">{{ $ar ? 'عناصر الجداول الأصلية' : 'Native table components' }}</h2>
                <p class="fi-ta-header-description">{{ $ar ? 'أعمدة وإجراءات ومرشّحات وتخطيطات Filament في حالة واحدة قابلة للتجربة.' : 'Filament columns, actions, filters and layouts in one interactive state.' }}</p>
            </div>
            <div class="table-tools sample-actions">
                <x-filament::input.wrapper>
                    <x-filament::input id="native-records-search" type="search" :placeholder="$ar ? 'ابحث في السجلات' : 'Search records'" :aria-label="$ar ? 'البحث في السجلات' : 'Search records'" autocomplete="off" />
                </x-filament::input.wrapper>
                <x-filament::button id="native-records-filter" color="gray" size="sm" icon="heroicon-o-funnel" aria-expanded="false" aria-controls="native-records-filter-panel">
                    {{ $ar ? 'تصفية' : 'Filter' }}
                </x-filament::button>
                <x-filament::button id="native-records-columns" color="gray" size="sm" icon="heroicon-o-view-columns" aria-expanded="false" aria-controls="native-records-column-manager">
                    {{ $ar ? 'الأعمدة' : 'Columns' }}
                </x-filament::button>
            </div>
        </div>
        <div id="native-records-filter-panel" class="fi-ta-filters native-records-filter-panel" hidden>
            <label class="sample-field" for="native-records-status">
                <span class="fi-fo-field-label">{{ $ar ? 'الحالة' : 'Status' }}</span>
                <x-filament::input.wrapper>
                    <x-filament::input.select id="native-records-status" data-native="SelectFilter">
                        <option value="all">{{ $ar ? 'كل الحالات' : 'All statuses' }}</option>
                        <option value="review">{{ $ar ? 'قيد المراجعة' : 'In review' }}</option>
                        <option value="approved">{{ $ar ? 'معتمد' : 'Approved' }}</option>
                        <option value="waiting">{{ $ar ? 'بانتظار المرفقات' : 'Awaiting documents' }}</option>
                    </x-filament::input.select>
                </x-filament::input.wrapper>
            </label>
            <label class="sample-field" for="native-records-channel">
                <span class="fi-fo-field-label">{{ $ar ? 'القناة' : 'Channel' }}</span>
                <x-filament::input.wrapper>
                    <x-filament::input.select id="native-records-channel" data-native="SelectFilter">
                        <option value="all">{{ $ar ? 'كل القنوات' : 'All channels' }}</option>
                        <option value="online">{{ $ar ? 'رقمية' : 'Online' }}</option>
                        <option value="office">{{ $ar ? 'حضورية' : 'In person' }}</option>
                    </x-filament::input.select>
                </x-filament::input.wrapper>
            </label>
            <x-filament::button id="native-records-clear" color="gray" size="sm">{{ $ar ? 'مسح التصفية' : 'Clear filters' }}</x-filament::button>
        </div>
        <div class="fi-ta-filter-indicators" data-native="Indicator" id="filter-indicators">
            <span class="fi-ta-filter-indicators-label">{{ $ar ? 'المرشّحات النشطة' : 'Active filters' }}</span>
            <div class="fi-ta-filter-indicators-badges-ctn" id="filter-badges"></div>
        </div>
        <fieldset id="native-records-column-manager" class="fi-ta-col-manager native-records-column-manager" data-native="ColumnManager" hidden>
            <legend class="fi-ta-col-manager-heading">{{ $ar ? 'مدير الأعمدة' : 'Column manager' }}</legend>
            <div class="native-record-column-options">
                <label><input type="checkbox" checked data-column-toggle="service">{{ $ar ? 'الخدمة' : 'Service' }}</label>
                <label><input type="checkbox" checked data-column-toggle="channel">{{ $ar ? 'القناة' : 'Channel' }}</label>
                <label><input type="checkbox" checked data-column-toggle="status">{{ $ar ? 'الحالة' : 'Status' }}</label>
                <label><input type="checkbox" checked data-column-toggle="updated">{{ $ar ? 'التحديث' : 'Updated' }}</label>
                <label><input type="checkbox" checked data-column-toggle="actions">{{ $ar ? 'الإجراءات' : 'Actions' }}</label>
            </div>
            <p class="fi-ta-col-manager-description">{{ $ar ? 'أخفِ الأعمدة أو أعد ترتيب السجلات باستخدام لوحة المفاتيح.' : 'Hide columns or reorder records with the keyboard.' }}</p>
        </fieldset>
        <div class="fi-ta-header-toolbar native-records-bulk" role="toolbar" aria-label="{{ $ar ? 'إجراءات السجلات' : 'Record actions' }}">
            <span id="native-records-selected" class="fi-ta-selection-indicator" role="status">{{ $ar ? 'لم تحدد سجلات' : 'No records selected' }}</span>
            <span id="native-records-feedback" class="native-records-feedback" role="status" aria-live="polite" hidden>
            </span>
            <div class="sample-actions">
                <x-filament::button id="native-records-bulk-approve" color="success" size="sm" disabled>{{ $ar ? 'اعتماد' : 'Approve' }}</x-filament::button>
                <x-filament::button id="native-records-bulk-delete" color="danger" size="sm" disabled>{{ $ar ? 'حذف' : 'Delete' }}</x-filament::button>
            </div>
        </div>
        <label class="fi-ta-grouping-demo" data-native="Grouping">
            <input type="checkbox" class="fi-checkbox-input" id="group-requests">
            {{ $ar ? 'تجميع حسب الحالة' : 'Group by status' }}
        </label>
        <div class="fi-ta-content native-records-scroll">
            <table class="fi-ta-table" data-native="Table" aria-labelledby="native-tables-heading">
                <thead>
                    <tr class="fi-ta-column-group" data-native="ColumnGroup">
                        <th class="fi-ta-header-cell" scope="colgroup" colspan="2">{{ $ar ? 'بيانات الطلب' : 'Request identity' }}</th>
                        <th class="fi-ta-header-cell" scope="colgroup" colspan="3">{{ $ar ? 'تفاصيل الخدمة' : 'Service details' }}</th>
                        <th class="fi-ta-header-cell" scope="colgroup" colspan="2">{{ $ar ? 'المتابعة' : 'Follow-up' }}</th>
                    </tr>
                    <tr>
                        <th class="fi-ta-header-cell fi-ta-selection-cell" scope="col">
                            <input id="native-records-all" type="checkbox" class="fi-checkbox-input" aria-label="{{ $ar ? 'تحديد كل السجلات' : 'Select all records' }}" data-native="CheckboxColumn">
                        </th>
                        <th class="fi-ta-header-cell" scope="col" aria-sort="descending">
                            <button type="button" class="fi-ta-header-cell-sort-btn" data-sort="id">{{ $ar ? 'الطلب' : 'Request' }} <x-filament::icon icon="heroicon-m-chevron-down" />
                        </button>
                    </th>
                    <th class="fi-ta-header-cell" scope="col" data-column="service">{{ $ar ? 'الخدمة' : 'Service' }}</th>
                    <th class="fi-ta-header-cell" scope="col" data-column="channel">{{ $ar ? 'القناة' : 'Channel' }}</th>
                    <th class="fi-ta-header-cell" scope="col" data-column="status">{{ $ar ? 'الحالة' : 'Status' }}</th>
                    <th class="fi-ta-header-cell" scope="col" data-column="updated">{{ $ar ? 'تاريخ التحديث' : 'Updated' }}</th>
                    <th class="fi-ta-header-cell" scope="col" data-column="actions">{{ $ar ? 'الإجراءات' : 'Actions' }}</th>
                </tr>
                </thead>
                <tbody>
                    @foreach (array_slice($rows, 0, 4) as $index => $row)
                        @php($status = $index === 1 ? 'approved' : ($index === 2 ? 'waiting' : 'review'))
                        <tr class="fi-ta-row" data-record-id="{{ $row['id'] }}" data-status="{{ $status }}" data-channel="{{ $index === 1 ? 'office' : 'online' }}">
                            <td class="fi-ta-cell fi-ta-selection-cell">
                                <input type="checkbox" class="fi-checkbox-input native-record-check" aria-label="{{ $ar ? 'تحديد الطلب '.$row['id'] : 'Select request '.$row['id'] }}" data-native="CheckboxColumn">
                            </td>
                            <td class="fi-ta-cell fi-ta-text fi-ta-text-with-icon">
                                <strong>{{ $row['id'] }}</strong>
                                <x-filament::icon icon="heroicon-o-document-text" data-native="IconColumn" />
                            </td>
                            <td class="fi-ta-cell fi-ta-text-input" data-column="service">
                                <label class="fi-sr-only" for="native-record-service-{{ $row['id'] }}">{{ $ar ? 'الخدمة' : 'Service' }}</label>
                                <x-filament::input.wrapper>
                                    <x-filament::input id="native-record-service-{{ $row['id'] }}" :value="$row['service']" data-native="TextInputColumn" />
                                </x-filament::input.wrapper>
                            </td>
                            <td class="fi-ta-cell fi-ta-select" data-column="channel">
                                <label class="fi-sr-only" for="native-record-channel-{{ $row['id'] }}">{{ $ar ? 'القناة' : 'Channel' }}</label>
                                <x-filament::input.wrapper>
                                    <x-filament::input.select id="native-record-channel-{{ $row['id'] }}" data-native="SelectColumn">
                                        <option value="online" @selected($index !== 1)>{{ $ar ? 'رقمية' : 'Online' }}</option>
                                        <option value="office" @selected($index === 1)>{{ $ar ? 'حضورية' : 'In person' }}</option>
                                    </x-filament::input.select>
                                </x-filament::input.wrapper>
                            </td>
                            <td class="fi-ta-cell fi-ta-text" data-column="status">
                                <x-filament::badge :color="$status === 'approved' ? 'success' : ($status === 'waiting' ? 'info' : 'warning')" data-native="BadgeColumn">{{ $row['status'] }}</x-filament::badge>
                            </td>
                            <td class="fi-ta-cell fi-ta-text" data-column="updated">
                                <span class="native-record-updated">{{ $row['updated'] }}</span>
                                <span class="fi-ta-image native-record-avatar" role="img" aria-label="{{ $ar ? 'رمز الخدمة' : 'Service symbol' }}" data-native="ImageColumn">
                                    <x-filament::icon icon="heroicon-o-building-office-2" />
                                </span>
                            </td>
                            <td class="fi-ta-cell fi-ta-actions" data-column="actions">
                                <div class="sample-actions">
                                    <x-filament::button type="button" color="gray" size="sm" data-record-action="view" aria-haspopup="dialog" aria-label="{{ $ar ? 'عرض الطلب '.$row['id'] : 'View request '.$row['id'] }}">{{ $ar ? 'عرض' : 'View' }}</x-filament::button>
                                    <x-filament::button type="button" color="gray" size="sm" icon="heroicon-o-arrow-up" data-native="Reorderable" data-record-reorder="up" aria-label="{{ $ar ? 'نقل السجل إلى الأعلى' : 'Move record up' }}">
                                    </x-filament::button>
                                    <x-filament::button type="button" color="gray" size="sm" icon="heroicon-o-arrow-down" data-native="Reorderable" data-record-reorder="down" aria-label="{{ $ar ? 'نقل السجل إلى الأسفل' : 'Move record down' }}">
                                    </x-filament::button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="fi-ta-empty-state" id="native-records-empty" hidden role="status">
            <x-filament::icon icon="heroicon-o-inbox" />
            <h3>{{ $ar ? 'لا توجد سجلات' : 'No records found' }}</h3>
            <p>{{ $ar ? 'جرّب إزالة المرشّحات أو تغيير عبارة البحث.' : 'Try clearing a filter or changing the search term.' }}</p>
        </div>
        <dialog id="view-request" aria-labelledby="view-title" class="fi-modal-window">
            <div class="dialog-head">
                <h2 id="view-title">{{ $ar ? 'تفاصيل الطلب' : 'Request details' }}</h2>
                <button class="fi-icon-btn" type="button" data-close aria-label="{{ $ar ? 'إغلاق' : 'Close' }}">
                    <x-filament::icon icon="heroicon-o-x-mark" />
                </button>
            </div>
            <p></p>
        </dialog>
        <nav class="fi-pagination" data-native="Pagination" aria-label="{{ $ar ? 'صفحات السجلات' : 'Record pages' }}">
            <span id="native-records-range" role="status">{{ $ar ? 'عرض ١–٤ من ٤' : 'Showing 1–4 of 4' }}</span>
            <x-filament::button id="native-records-previous" color="gray" size="sm" disabled>{{ $ar ? 'السابق' : 'Previous' }}</x-filament::button>
            <x-filament::button id="native-records-next" color="gray" size="sm" disabled>{{ $ar ? 'التالي' : 'Next' }}</x-filament::button>
        </nav>
    </div>
</section>
<section class="fi-ta-ctn native-table-layouts sample-wide" aria-labelledby="native-table-layouts-heading">
    <div class="fi-ta-main">
        <div class="fi-ta-header">
            <h2 class="fi-ta-header-heading" id="native-table-layouts-heading">{{ $ar ? 'تخطيطات الأعمدة' : 'Table layouts' }}</h2>
            <p class="fi-ta-header-description">{{ $ar ? 'تخطيطات الشبكة والانقسام والتكديس المتجاوبة.' : 'Responsive grid, split and stack layouts.' }}</p>
        </div>
        <div class="native-record-layout-grid">
            <article class="fi-ta-record fi-ta-record-panel" data-native="PanelLayout"><header>
                <strong>{{ $ar ? 'تخطيط اللوحة' : 'Panel layout' }}</strong>
                <span class="fi-badge fi-color-success">{{ $ar ? 'نشط' : 'Active' }}</span></header>
                <p>{{ $ar ? 'معلومات الطلب داخل لوحة واضحة.' : 'Request details in a contained panel.' }}</p>
                <footer>
                    <span>{{ $ar ? 'تخطيط Panel' : 'Panel layout' }}</span>
                    <x-filament::icon icon="heroicon-o-chevron-right" />
                </footer>
            </article>
            <article class="fi-ta-record fi-ta-record-grid" data-native="GridLayout">
                <strong>{{ $ar ? 'تخطيط الشبكة' : 'Grid layout' }}</strong>
                <div>
                    <span class="fi-ta-text"><b>{{ $ar ? 'القناة' : 'Channel' }}</b><br>{{ $ar ? 'رقمية' : 'Online' }}</span>
                    <span class="fi-ta-text"><b>{{ $ar ? 'الأولوية' : 'Priority' }}</b><br>{{ $ar ? 'عادية' : 'Normal' }}</span>
                </div>
                <footer class="fi-ta-content">
                    <x-filament::icon icon="heroicon-o-squares-2x2" /> Grid</footer>
                </article>
                <article class="fi-ta-record fi-ta-record-split" data-native="SplitLayout">
                    <strong>{{ $ar ? 'تخطيط الانقسام' : 'Split layout' }}</strong>
                    <div class="fi-ta-split-content">
                        <span>{{ $ar ? 'تاريخ الطلب' : 'Submitted' }}<br><b>{{ $ar ? 'اليوم' : 'Today' }}</b>
                        </span>
                        <span>{{ $ar ? 'المالك' : 'Owner' }}<br><b>{{ $ar ? 'فريق الدعم' : 'Support team' }}</b>
                        </span>
                    </div>
                    <footer class="fi-ta-content">
                        <x-filament::icon icon="heroicon-o-arrows-right-left" /> Split</footer>
                    </article>
                    <article class="fi-ta-record fi-ta-record-stack" data-native="StackLayout">
                        <strong>{{ $ar ? 'تخطيط التكديس' : 'Stack layout' }}</strong>
                        <div class="fi-ta-stack-content">
                            <span>{{ $ar ? 'الخدمة' : 'Service' }}<br><b>{{ $ar ? 'الترخيص' : 'Licensing' }}</b>
                            </span>
                            <span>{{ $ar ? 'آخر تحديث' : 'Last update' }}<br><b>{{ $ar ? 'منذ ٥ دقائق' : '5 minutes ago' }}</b>
                            </span>
                        </div>
                        <footer class="fi-ta-content">
                            <x-filament::icon icon="heroicon-o-bars-3" /> Stack</footer>
                        </article>
                    </div>
                    <div class="native-column-types" data-native="ColumnTypes" aria-labelledby="native-column-types-heading">
                        <h3 id="native-column-types-heading">{{ $ar ? 'أنواع أعمدة Filament' : 'Filament column types' }}</h3>
                        <div class="native-column-type-grid">
                            <article data-native="TextColumn">
                                <strong>TextColumn</strong>
                                <span>{{ $ar ? 'نص قابل للفرز' : 'Sortable text' }}</span>
                            </article>
                            <article data-native="TextInputColumn">
                                <strong>TextInputColumn</strong>
                                <span>{{ $ar ? 'تحرير مباشر' : 'Inline editing' }}</span>
                            </article>
                            <article data-native="SelectColumn">
                                <strong>SelectColumn</strong>
                                <span>{{ $ar ? 'اختيار مباشر' : 'Inline select' }}</span>
                            </article>
                            <article data-native="ToggleColumn">
                                <strong>ToggleColumn</strong>
                                <label class="fi-toggle native-table-toggle">
                                    <input type="checkbox" id="native-toggle-column" role="switch" checked aria-label="{{ $ar ? 'تفعيل المثال' : 'Enable example' }}">
                                    <span class="fi-toggle-track" aria-hidden="true"><span class="fi-toggle-thumb"></span></span>
                                </label>
                            </article>
                            <article data-native="IconColumn">
                                <strong>IconColumn</strong>
                                <x-filament::icon icon="heroicon-o-check-circle" />
                            </article>
                            <article data-native="ImageColumn">
                                <strong>ImageColumn</strong>
                                <span class="native-column-avatar" role="img" aria-label="{{ $ar ? 'صورة المثال' : 'Example image' }}">DGA</span>
                            </article>
                            <article data-native="ColorColumn">
                                <strong>ColorColumn</strong>
                                <span class="native-column-swatch" role="img" aria-label="{{ $ar ? 'لون أساسي' : 'Primary color' }}">
                                </span>
                            </article>
                            <article data-native="BadgeColumn">
                                <strong>BadgeColumn</strong><x-filament::badge color="success">{{ $ar ? 'معتمد' : 'Approved' }}</x-filament::badge>
                            </article>
                        </div>
                    </div>
                    <div class="fi-ta-empty-state native-table-empty-example" data-native="EmptyState">
                        <x-filament::icon icon="heroicon-o-document-magnifying-glass" />
                        <h3>{{ $ar ? 'حالة فارغة' : 'Empty state' }}</h3>
                        <p>{{ $ar ? 'يوضح هذا المثال الرسالة والإجراء اللذين يظهران عند عدم وجود بيانات.' : 'This example shows the message and action used when data unavailable.' }}</p>
                        <x-filament::button type="button" color="gray" size="sm" data-empty-action>{{ $ar ? 'إعادة المحاولة' : 'Try again' }}</x-filament::button>
                    </div>
                </div>
            </section>

@include('demo-panel.table-filters')
