    @if($legend && $entries)
        <ul class="ddga-charts__legend">
            @foreach($entries as $j=>$s)
                <li class="ddga-charts__legend-item"><span aria-hidden="true" class="ddga-charts__mark" style="background-color:{{ $colors[$j] }}"></span>{{ $s['label'] }}</li>
            @endforeach
        </ul>
    @endif
