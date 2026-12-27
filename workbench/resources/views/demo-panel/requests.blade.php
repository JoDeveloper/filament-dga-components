@php
    $new = $ar ? 'طلب خدمة جديد' : 'New request';
    $close = $ar ? 'إغلاق' : 'Close';
    $statuses = [
        'review' => [$rows[0]['status'], 'warning', 'clock'],
        'approved' => [$rows[1]['status'], 'success', 'check-circle'],
        'waiting' => [$rows[2]['status'], 'info', 'document-text'],
    ];
    $statusKeys = array_flip(array_map(fn ($status) => $status[0], $statuses));
@endphp
<div class="fi-wi-stats-overview" data-native="StatsOverview">
    @foreach ($stats as $stat)
        {{ $stat->container($schema)->render() }}
    @endforeach
</div>
<div id="saved" role="status" class="fi-no-notification fi-inline" data-message="{{ $ar ? 'تم حفظ الطلب التجريبي' : 'Sample request saved' }}"></div>
<section id="request-table" data-native="Table" class="fi-ta-ctn" aria-labelledby="table-title">
    <div class="fi-ta-main">
        <div class="fi-ta-header">
            <h2 class="fi-ta-header-heading" id="table-title">{{ $ar ? 'آخر الطلبات' : 'Recent requests' }}</h2>
            <div class="table-tools">
                <x-filament::input.wrapper>
                    <x-filament::input data-native="Search" id="search" type="search" :placeholder="$ar ? 'ابحث برقم الطلب أو الخدمة' : 'Search by ID or service'" :aria-label="$ar ? 'البحث في الطلبات' : 'Search requests'" autocomplete="off" />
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
        <div class="fi-tabs fi-contained request-filters" role="group" aria-label="{{ $ar ? 'حالة الطلب' : 'Request status' }}">
            @foreach (['all' => [$ar ? 'كل الطلبات' : 'All requests'], ...$statuses] as $key => $status)
                <button class="fi-tabs-item" data-filter="{{ $key }}" aria-pressed="false">
                    <span class="fi-tabs-item-label">{{ $status[0] }}</span>
                </button>
            @endforeach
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
        <nav class="fi-pagination" data-native="Pagination" aria-label="{{ $ar ? 'صفحات الطلبات' : 'Request pages' }}">
            <span id="range" role="status" data-of="{{ $ar ? 'من' : 'of' }}"></span>
            <x-filament::button color="gray" size="sm" id="previous">{{ $ar ? 'السابق' : 'Previous' }}</x-filament::button>
            <x-filament::button color="gray" size="sm" id="next">{{ $ar ? 'التالي' : 'Next' }}</x-filament::button>
        </nav>
    </div>
</section>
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
