@php
    $types = [
        'BarChartWidget' => ['Bar', 'أعمدة'],
        'LineChartWidget' => ['Line', 'خطي'],
        'PieChartWidget' => ['Pie', 'دائري'],
        'DoughnutChartWidget' => ['Doughnut', 'حلقي'],
        'RadarChartWidget' => ['Radar', 'راداري'],
        'PolarAreaChartWidget' => ['Polar area', 'مساحة قطبية'],
        'ScatterChartWidget' => ['Scatter', 'مبعثر'],
        'BubbleChartWidget' => ['Bubble', 'فقاعي'],
    ];
    $channels = $ar ? ['البوابة', 'التطبيق', 'الهاتف', 'الفروع'] : ['Portal', 'App', 'Phone', 'Branches'];
@endphp
<section class="fi-wi fi-wi-chart native-widget-card sample-wide" aria-labelledby="chart-heading" data-native="ChartWidget">
    <div class="fi-wi-header">
        <h2 class="fi-wi-heading" id="chart-heading">{{ $ar ? 'الطلبات حسب القناة' : 'Requests by channel' }}</h2>
        <div class="fi-wi-chart-filter">
            <label class="fi-sr-only" for="chart-range">{{ $ar ? 'الفترة' : 'Chart range' }}</label>
            <x-filament::input.wrapper>
                <x-filament::input.select id="chart-range" data-native="ChartRange">
                    <option>{{ $ar ? 'هذا الشهر' : 'This month' }}</option>
                    <option>{{ $ar ? 'هذا العام' : 'This year' }}</option>
                </x-filament::input.select>
            </x-filament::input.wrapper>
            <label class="fi-sr-only" for="chart-type">{{ $ar ? 'نوع الرسم' : 'Chart type' }}</label>
            <x-filament::input.wrapper>
                <x-filament::input.select id="chart-type" :data-native="'ChartType '.implode(' ', array_keys($types))">
                    @foreach ($types as $type => $label)
                        <option value="{{ $type }}">{{ $label[$ar ? 1 : 0] }}</option>
                    @endforeach
                </x-filament::input.select>
            </x-filament::input.wrapper>
        </div>
    </div>
    <div class="fi-wi-chart-frame" id="chart-preview">
        <svg viewBox="0 -30 440 290" role="img" aria-labelledby="chart-heading" aria-describedby="chart-key"></svg>
        <ul id="chart-key" aria-live="polite">
            @foreach ($channels as $name)
                <li>{{ $name }} <strong></strong></li>
            @endforeach
        </ul>
    </div>
</section>
