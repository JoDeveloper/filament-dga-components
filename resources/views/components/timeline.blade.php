@props(['items'=>[], 'orientation'=>'vertical','size'=>'md'])
<ol data-slot="timeline" data-orientation="{{ $orientation }}" {{ $attributes->class(['dga ddga-timeline','ddga-timeline--'.$size,'ddga-timeline--'.$orientation])->merge(['aria-label'=>__('dga::nav.timeline')]) }}>
    @foreach($items as $item)
        @php $item = is_array($item) ? $item : ['label'=>$item]; @endphp
        <li class="ddga-timeline__item">
            <span aria-hidden="true" data-status="{{ $item['status'] ?? 'default' }}" @if(($item['status'] ?? 'default')!=='default') data-reached="" @endif class="ddga-timeline__marker ddga-timeline__marker--{{ $item['status'] ?? 'default' }}">
                @isset($item['icon']){{ $item['icon'] }}@else<span class="ddga-timeline__dot"></span>@endisset
            </span>
            <div class="ddga-timeline__content">
                @isset($item['time'])<time class="ddga-timeline__time" @isset($item['dateTime']) datetime="{{ $item['dateTime'] }}" @endisset>{{ $item['time'] }}</time>@endisset
                <p class="ddga-timeline__title">{{ $item['title'] ?? $item['label'] ?? '' }}</p>
                @if(isset($item['description']) || isset($item['content']))<p class="ddga-timeline__description">{{ $item['description'] ?? $item['content'] }}</p>@endif
            </div>
        </li>
    @endforeach
    {{ $slot }}
</ol>
