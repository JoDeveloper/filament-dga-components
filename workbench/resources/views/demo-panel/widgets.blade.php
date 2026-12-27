<section class="fi-wi native-widget-showcase sample-wide" aria-labelledby="native-widgets-heading">
    <div class="fi-wi-header">
        <div>
            <h2 class="fi-wi-heading" id="native-widgets-heading">{{ $ar ? 'أدوات لوحة التحكم الأصلية' : 'Native dashboard widgets' }}</h2>
            <p class="fi-wi-description">{{ $ar ? 'إحصاءات ومخططات وجداول ومعلومات اللوحة وفق واجهات Filament.' : 'Stats, charts, tables and panel information using Filament interfaces.' }}</p>
        </div>
    </div>
    <div class="fi-wi-stats-overview native-widget-grid">@foreach ($stats as $index => $stat)<article class="fi-wi-stats-overview-stat" data-native="StatsOverviewWidget" data-widget="stat">
        <div class="fi-wi-stats-overview-stat-content">
            <div class="fi-wi-stats-overview-stat-label-ctn">
                <span class="fi-wi-stats-overview-stat-label">{{ $stat->getLabel() }}</span>
            </div>
            <div class="fi-wi-stats-overview-stat-value">{{ $stat->getValue() }}</div>
            <div class="fi-wi-stats-overview-stat-description fi-color-success">
                <x-filament::icon icon="heroicon-m-arrow-trending-up" />{{ $stat->getDescription() }}</div>
                <x-filament::icon class="fi-wi-stats-overview-stat-icon" :icon="['heroicon-o-inbox', 'heroicon-o-check-circle', 'heroicon-o-clock'][$index]" />
            </div>
            <div class="fi-wi-stats-overview-stat-chart" aria-hidden="true">
                <span style="height: 30%">
                </span>
                <span style="height: 55%">
                </span>
                <span style="height: 42%">
                </span>
                <span style="height: 78%">
                </span>
                <span style="height: 64%">
                </span>
            </div>
        </article>@endforeach</div>
    </section>
@include('demo-panel.chart')
<section class="fi-wi fi-wi-table native-widget-card" aria-labelledby="native-widget-table-heading">
    <div class="fi-wi-header">
        <h2 class="fi-wi-heading" id="native-widget-table-heading">{{ $ar ? 'آخر المعاملات' : 'Recent transactions' }}</h2>
        <x-filament::button type="button" color="gray" size="sm" data-widget-refresh icon="heroicon-o-arrow-path">{{ $ar ? 'تحديث' : 'Refresh' }}</x-filament::button>
    </div>
    <table class="fi-ta-table" data-native="TableWidget">
        <thead>
            <tr>
                <th class="fi-ta-header-cell" scope="col">{{ $ar ? 'المعرف' : 'ID' }}</th>
                <th class="fi-ta-header-cell" scope="col">{{ $ar ? 'المبلغ' : 'Amount' }}</th>
                <th class="fi-ta-header-cell" scope="col">{{ $ar ? 'الحالة' : 'Status' }}</th>
            </tr>
        </thead>
        <tbody>@foreach (array_slice($rows, 0, 3) as $index => $row)<tr class="fi-ta-row">
            <td class="fi-ta-cell">
                <strong>{{ $row['id'] }}</strong>
            </td>
            <td class="fi-ta-cell">{{ $index === 0 ? ($ar ? '١٬٢٠٠ ريال' : 'SAR 1,200') : ($ar ? '٨٥٠ ريال' : 'SAR 850') }}</td>
            <td class="fi-ta-cell">
                <x-filament::badge :color="$index === 1 ? 'success' : 'warning'">{{ $row['status'] }}</x-filament::badge>
            </td>
        </tr>@endforeach</tbody>
    </table>
</section>
<section class="fi-wi fi-account-widget native-widget-card" aria-labelledby="native-account-widget-heading" data-native="AccountWidget">
    <div class="fi-section-content">
        <span class="fi-avatar fi-avatar-xl" role="img" aria-label="{{ $ar ? 'صورة المستخدم' : 'User avatar' }}">{{ $ar ? 'س' : 'S' }}</span>
        <div class="fi-account-widget-main">
            <h2 class="fi-account-widget-heading" id="native-account-widget-heading">{{ $ar ? 'حساب المستخدم' : 'Account widget' }}</h2>
            <p class="fi-account-widget-user-name">{{ $ar ? 'سارة محمد القحطاني' : 'Sara Al-Qahtani' }}</p>
        </div>
        <form class="fi-account-widget-logout-form">
            <x-filament::button type="button" color="gray" size="sm" data-widget-logout>{{ $ar ? 'تسجيل الخروج' : 'Log out' }}</x-filament::button>
        </form>
    </div>
</section>
<section class="fi-wi fi-filament-info-widget native-widget-card" aria-labelledby="native-filament-info-heading" data-native="FilamentInfoWidget">
    <div class="fi-section-content">
        <span class="fi-filament-info-widget-logo" aria-hidden="true">
            <x-filament::icon icon="heroicon-o-swatch" />
        </span>
        <div class="fi-filament-info-widget-main">
            <h2 class="fi-filament-info-widget-heading" id="native-filament-info-heading">Filament DGA</h2>
            <p class="fi-filament-info-widget-version">{{ $ar ? 'سمة اللوحة v0.1.8' : 'Panel theme v0.1.8' }}</p>
        </div>
        <nav class="fi-filament-info-widget-links" aria-label="{{ $ar ? 'روابط المعلومات' : 'Information links' }}">
            <a href="https://github.com/JoDeveloper/filament-dga-components" data-widget-link>{{ $ar ? 'المصدر' : 'Source' }}</a>
            <a href="https://packagist.org/packages/filament-dga/filament-dga-components" data-widget-link>Packagist</a>
        </nav>
    </div>
</section>
<section class="fi-wi fi-wi-table native-widget-card sample-wide" aria-labelledby="native-widget-empty-heading">
    <div class="fi-wi-header">
        <h2 class="fi-wi-heading" id="native-widget-empty-heading">{{ $ar ? 'أداة فارغة' : 'Empty widget' }}</h2>
    </div>
    <div class="fi-empty-state" data-native="EmptyState">
        <x-filament::icon icon="heroicon-o-chart-bar" />
        <h3>{{ $ar ? 'لا توجد بيانات جديدة' : 'No new data' }}</h3>
        <p>{{ $ar ? 'ستظهر الإحصاءات هنا عند وصول معاملات جديدة.' : 'Statistics will appear here when new transactions arrive.' }}</p>
    </div>
</section>
