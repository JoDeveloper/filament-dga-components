@props(['items'=>[], 'size'=>'md','separator'=>null,'label'=>null])
<nav {{ $attributes->class(['dga ddga-breadcrumb','ddga-breadcrumb--'.$size])->merge(['aria-label'=>$label ?? __('dga::nav.breadcrumb')]) }} data-slot="breadcrumb">
    <ol class="ddga-breadcrumb__list">
        @foreach($items as $key=>$item)
            @php $item = is_array($item) ? $item : ['label'=>$item,'href'=>is_string($key) ? $key : null]; @endphp
            @unless($loop->first)
                <li aria-hidden="true" class="ddga-breadcrumb__separator">@isset($separator){{ $separator }}@else{{ \FilamentDga\Support\Dga::glyph('ChevronRight') }}@endisset</li>
            @endunless
            <li class="ddga-breadcrumb__item">
                @if(isset($item['items']))
                    <x-dga::dropdown-menu :items="$item['items']" :trigger="$item['label'] ?? __('dga::nav.more')" />
                @elseif(!$loop->last && isset($item['href']))
                    <a class="ddga-breadcrumb__link" href="{{ \FilamentDga\Support\Dga::url($item['href']) }}">{{ $item['label'] }}</a>
                @else
                    <span @if($loop->last) aria-current="page" @endif class="ddga-breadcrumb__page">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
        {{ $slot }}
    </ol>
</nav>
