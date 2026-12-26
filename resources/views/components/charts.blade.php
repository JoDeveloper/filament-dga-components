@props(['title'=>null,'type'=>'bar','series'=>[],'categories'=>[],'data'=>[],'donut'=>false,'legend'=>true,'size'=>240,
    'palette'=>null,'area'=>true,'stacked'=>true,'curve'=>'smooth','yMax'=>null,'width'=>520,'height'=>280,'xAxisLabel'=>null,'yAxisLabel'=>null,'dir'=>null])
@php
    $type = in_array($type,['bar','line','pie'],true) ? $type : 'bar';
    $title ??= __('dga::nav.data');
    $pie = $type==='pie';
    $rtl = ($dir ?? (app()->getLocale()==='ar'?'rtl':'ltr')) === 'rtl';
    $uid = \FilamentDga\Support\Dga::id();
    $data = collect($data)->map(fn($d,$k)=>is_array($d)?$d:['label'=>$k,'value'=>$d])->values()->all();
    if (!$categories) $categories = array_column($data,'label');
    if (!$series && $data) $series = [['label'=>$title,'data'=>array_column($data,'value')]];
    $series=array_values($series);
    $entries = $pie ? $data : $series;
    $colors = [];
    foreach ($entries as $j=>$entry) $colors[] = \FilamentDga\Support\ChartPlot::color($type,$palette??($pie?'categorical':'brand'),$j,$entry['color']??null);
    $val = fn($j,$i) => max(0,(float)($series[$j]['data'][$i]??0));
    $size=is_numeric($size)?max(1,(int)$size):240;
    $width=$pie?$size:max(120,(int)$width);
    $height=$pie?$size:max(90,(int)$height);
    $sums = array_fill(0,count($categories),0);
    $highest=0;
    foreach ($categories as $i=>$category) foreach($series as $j=>$s) {
        $sums[$i]+=$val($j,$i);
        $highest=max($highest,$type==='bar' && $stacked ? $sums[$i] : $val($j,$i));
    }
    $ticks=\FilamentDga\Support\ChartPlot::ticks((float)($yMax??$highest));
    $bottom=$height-($xAxisLabel?46:26);
    $left=$rtl?12:($yAxisLabel?64:46);
    $right=$width-($rtl?($yAxisLabel?64:46):12);
    $x=fn($t)=>$rtl?$right-$t*($right-$left):$left+$t*($right-$left);
    $y=fn($v)=>$bottom-$v/max($ticks)*($bottom-10);
    $n=count($categories);
    $center=fn($i)=>$type==='bar'?($i+0.5)/max($n,1):($n<=1?0.5:$i/($n-1));
    $bar=min(32,($right-$left)/max($n,1)*0.54);
    $total=collect($data)->sum(fn($slice)=>max(0,(float)($slice['value']??0)))?:1;
    $fraction=0;
@endphp
<figure {{ $attributes->class(['dga ddga-charts','ddga-charts--'.$type]) }} data-slot="chart" aria-label="{{ $title }}" dir="{{ $rtl?'rtl':'ltr' }}">
    @unless($pie) @include('dga::partials.chart-legend') @endunless
    <svg class="ddga-charts__plot" width="{{ $width }}" height="{{ $height }}" viewBox="0 0 {{ $width }} {{ $height }}" aria-hidden="true">
        @if($pie)
            @foreach($data as $j=>$slice)
                @php
                    $part=max(0,(float)($slice['value']??0))/$total*100;
                    $r=$size*($donut?0.375:0.25);
                @endphp
                <circle cx="{{ $size/2 }}" cy="{{ $size/2 }}" r="{{ $r }}" fill="none" pathLength="100"
                    stroke="{{ $colors[$j] }}" stroke-width="{{ $size*($donut?0.25:0.5) }}" stroke-dasharray="{{ $part }} {{ 100-$part }}"
                    stroke-dashoffset="{{ -$fraction }}" transform="rotate(-90 {{ $size/2 }} {{ $size/2 }})"/>
                @php $fraction+=$part; @endphp
            @endforeach
        @else
            <g fill="var(--ddga-charts-axis)" font-size="14" text-anchor="middle">
                @foreach($ticks as $tick)
                    <line x1="{{ $left }}" x2="{{ $right }}" y1="{{ $y($tick) }}" y2="{{ $y($tick) }}" stroke="var(--ddga-charts-grid)" />
                    <text x="{{ $rtl?$right+8:$left-8 }}" y="{{ $y($tick)+4 }}" text-anchor="{{ $rtl?'start':'end' }}">{{ $tick }}</text>
                @endforeach
                @foreach($categories as $i=>$category)
                    <text x="{{ $x($center($i)) }}" y="{{ $bottom+20 }}">{{ $category }}</text>
                @endforeach
                @if($xAxisLabel)<text x="{{ ($left+$right)/2 }}" y="{{ $height-4 }}">{{ $xAxisLabel }}</text>@endif
                @if($yAxisLabel)<text transform="translate({{ $rtl?$width-14:14 }} {{ ($bottom+10)/2 }}) rotate(-90)">{{ $yAxisLabel }}</text>@endif
            </g>
            @php $running=array_fill(0,$n,0); @endphp
            @foreach($series as $j=>$s)
                @if($type==='bar')
                    @foreach($categories as $i=>$_)
                        @php
                            $w=$stacked?$bar:$bar/count($series);
                            $base=$stacked?$running[$i]:0;
                            $running[$i]+=$val($j,$i);
                            $top=$y($base+$val($j,$i));
                        @endphp
                        <rect x="{{ $x($center($i))-$bar/2+($stacked?0:$j*$w) }}" y="{{ $top }}" width="{{ $w }}" height="{{ $y($base)-$top }}" fill="{{ $colors[$j] }}"/>
                    @endforeach
                @elseif($n)
                    @php
                        $points=array_map(fn($i)=>[$x($center($i)),$y($val($j,$i))],array_keys($categories));
                        $path=\FilamentDga\Support\ChartPlot::line($points,$curve==='smooth');
                    @endphp
                    @if($area)
                        <defs><linearGradient id="{{ $uid }}-{{ $j }}" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="{{ $colors[$j] }}" stop-opacity=".28"/><stop offset="100%" stop-color="{{ $colors[$j] }}" stop-opacity="0"/></linearGradient></defs>
                        <path d="{{ $path }} L {{ $points[$n-1][0] }} {{ $bottom }} L {{ $points[0][0] }} {{ $bottom }} Z" fill="url(#{{ $uid }}-{{ $j }})"/>
                    @endif
                    <path d="{{ $path }}" stroke="{{ $colors[$j] }}" fill="none" stroke-width="2" stroke-linejoin="round" stroke-linecap="round"/>
                @endif
            @endforeach
        @endif
    </svg>
    @if($pie) @include('dga::partials.chart-legend') @endif
    <div class="ddga-charts__sr-only dga-chart-data">
    <table>
        <caption>{{ $title }}</caption>
        <thead><tr><th scope="col">{{ $xAxisLabel ?? $title }}</th>@foreach($series as $s)<th scope="col">{{ $s['label'] }}</th>@endforeach</tr></thead>
        <tbody>@foreach($categories as $i=>$category)<tr><th scope="row">{{ $category }}</th>@foreach($series as $s)<td>{{ $s['data'][$i]??0 }}</td>@endforeach</tr>@endforeach</tbody>
    </table>
    </div>
    {{ $slot }}
</figure>
