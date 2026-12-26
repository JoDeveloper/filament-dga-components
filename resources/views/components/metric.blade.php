@props(['layout'=>'large','icon'=>null,'label'=>null,'action'=>null,'value'=>null,'change'=>null,'trend'=>null,
    'changeType'=>'01','changeLabel'=>null,'chart'=>null,'data'=>[],'markers'=>null,'footer'=>null])
<div data-slot="metric" {{ $attributes->class(['dga ddga-metric', 'ddga-metric--'.$layout]) }}>
    @if ($icon || $label || $action)
        <div class="ddga-metric__header">
            <div class="ddga-metric__heading">
                @if ($icon)<span class="ddga-metric__icon" aria-hidden="true">{{ $icon }}</span>@endif
                @if ($label)<div class="ddga-metric__label" data-slot="metric-label">{{ $label }}</div>@endif
            </div>
            @if ($action)<div class="ddga-metric__action">{{ $action }}</div>@endif
        </div>
    @endif
    <div class="ddga-metric__body">
        <div class="ddga-metric__figures">
            <div class="ddga-metric__value" data-slot="metric-value">{{ $value ?? $slot }}</div>
            @if ($change !== null || $changeLabel)
                <div class="ddga-metric__info">
                    <span class="ddga-metric__change {{ $trend ? 'ddga-metric__change--'.$trend : '' }}" data-slot="metric-change">
                        @if ($trend)<span class="ddga-metric__change-icon" aria-hidden="true">{{ \FilamentDga\Support\Dga::glyph(($changeType === '02' ? 'Trend' : 'Arrow').ucfirst($trend)) }}</span>@endif
                        @if (in_array($trend, ['up', 'down'], true))<span class="ddga-sr-only">{{ __('dga::ui.trend_'.$trend) }} </span>@endif
                        {{ $change }}
                    </span>
                    @if ($changeLabel)<span class="ddga-metric__change-label">{{ $changeLabel }}</span>@endif
                </div>
            @endif
        </div>
        @if ($data)
            @php
                $series = array_values(array_map('floatval',$data));
                $span = max($series) - min($series) ?: 1;
                $minimum = min($series);
                $line = '';
                $points = [];
                $gradient = \FilamentDga\Support\Dga::id();
                foreach ($series as $i => $point) {
                    $x = count($series) < 2 ? 50 : 100 * $i / (count($series)-1);
                    $y = 58 - 52 * ($point - $minimum) / $span;
                    $points[$i] = [$x,$y];
                    $line .= ($i ? ' L' : 'M').round($x,2).','.round($y,2);
                }
            @endphp
            <div class="ddga-metric__chart" data-slot="metric-chart" data-trend="{{ $trend ?? 'up' }}">
                <span class="ddga-sr-only">{{ __('dga::ui.series') }} · {{ implode(', ', $series) }}</span>
                <svg class="ddga-metric__chart-svg" viewBox="0 0 100 64" preserveAspectRatio="none" aria-hidden="true">
                    <defs><linearGradient id="{{ $gradient }}" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="var(--ddga-metric-chart-area)" stop-opacity="0.2"/>
                        <stop offset="100%" stop-color="var(--ddga-metric-chart-area)" stop-opacity="0"/>
                    </linearGradient></defs>
                    <path class="ddga-metric__chart-area" d="{{ $line }} L100,64 L0,64 Z" fill="url(#{{ $gradient }})"/>
                    <path class="ddga-metric__chart-line" d="{{ $line }}" vector-effect="non-scaling-stroke"/>
                </svg>
                @foreach ($markers ?? [array_search(max($series),$series)] as $i)
                    @if (isset($points[$i]))<span class="ddga-metric__chart-marker" style="left:{{ $points[$i][0] }}%;top:{{ $points[$i][1] / 64 * 100 }}%"></span>@endif
                @endforeach
            </div>
        @else
            {{ $chart }}
        @endif
    </div>
    @if ($footer)
        <div class="ddga-metric__footer"><div class="ddga-metric__divider" role="separator"></div><div class="ddga-metric__actions">{{ $footer }}</div></div>
    @endif
</div>
