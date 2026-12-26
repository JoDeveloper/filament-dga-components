@props(['page'=>1,'totalPages'=>1,'size'=>'md','href'=>null,'siblings'=>1,'label'=>null,'disabled'=>false])
@php
    $last = max(1,(int)$totalPages);
    $page = max(1,min($last,(int)$page));
    $radius = max(0,min((int)$siblings,10));
    $numbers = array_unique([1,...range(max(1,$page-$radius),min($last,$page+$radius)),$last]);
    $previous = 0;
    $url = fn ($n) => \FilamentDga\Support\Dga::url($href ? str_replace('{page}',(string)$n,$href) : request()->fullUrlWithQuery(['page'=>$n]));
@endphp
<nav data-slot="pagination" {{ $attributes->class(['dga ddga-pagination','ddga-pagination--'.$size])->merge(['aria-label'=>$label ?? __('dga::nav.page')]) }} x-data="{}">
    <ul class="ddga-pagination__content">
        @foreach(['previous',...$numbers,'next'] as $entry)
            @php
                $nav = is_string($entry);
                $n = $nav ? $page + ($entry==='next'?1:-1) : $entry;
                $inactive = $disabled || $n < 1 || $n > $last;
            @endphp
            @if(!$nav && $n > $previous+1)
                <li class="ddga-pagination__item">
                    <details class="dga-page-jump">
                        <summary class="ddga-pagination__link ddga-pagination__overflow" aria-label="{{ __('dga::nav.more') }}"><x-dga::glyph name="MoreHorizontal" class="ddga-pagination__ellipsis-icon"/></summary>
                        <div class="ddga-pagination__menu">
                            @if($n-$previous<=100)
                                @for($i=$previous+1;$i<$n;$i++)
                                    <a class="ddga-pagination__menu-item" @unless($disabled) href="{{ $url($i) }}" @endunless>{{ $i }}</a>
                                @endfor
                            @else
                                <input type="number" min="{{ $previous+1 }}" max="{{ $n-1 }}" aria-label="{{ __('dga::nav.page') }}" @disabled($disabled)
                                    data-url="{{ $url(999999991) }}" x-on:keydown.enter.prevent="if($el.value && $el.checkValidity()) location.assign($el.dataset.url.replace('999999991',$el.valueAsNumber))" />
                            @endif
                        </div>
                    </details>
                </li>
            @endif
            <li class="ddga-pagination__item">
                <a @class(['ddga-pagination__link','ddga-pagination__link--active'=>!$nav && $n===$page,'ddga-pagination__nav'=>$nav])
                    @if($inactive) role="link" aria-disabled="true" @else href="{{ $url($n) }}" @endif
                    @if(!$nav && $n===$page) aria-current="page" data-active="" @endif
                    aria-label="{{ $nav ? __('dga::nav.'.$entry) : __('dga::nav.page').' '.$n }}"
                    data-page="{{ $n }}" x-on:click="if(!$el.dispatchEvent(new CustomEvent('dga-page',{detail:{page:Number($el.dataset.page)},bubbles:true,cancelable:true}))) $event.preventDefault()">
                    @if($nav)<x-dga::glyph :name="$entry==='next'?'ArrowRight':'ArrowLeft'" class="ddga-pagination__nav-icon"/>
                    @else{{ $n }}@endif
                </a>
            </li>
            @unless($nav) @php $previous=$n; @endphp @endunless
        @endforeach
        {{ $slot }}
    </ul>
</nav>
