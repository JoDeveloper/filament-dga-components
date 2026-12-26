@props(['page'=>1,'totalPages'=>1,'size'=>'md','href'=>null,'siblings'=>1,'label'=>null,'disabled'=>false])
@php
    $last = max(1,(int)$totalPages);
    $page = max(1,min($last,(int)$page));
    $radius = max(0,min((int)$siblings,10));
    $numbers = array_unique([1,...range(max(1,$page-$radius),min($last,$page+$radius)),$last]);
    $previous = 0;
    $href = value($href);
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
                    @if($disabled)
                        <span class="ddga-pagination__link ddga-pagination__overflow" aria-hidden="true">{{ \FilamentDga\Support\Dga::glyph('MoreHorizontal', ['class' => 'ddga-pagination__ellipsis-icon']) }}</span>
                    @else
                        <details class="dga-page-jump">
                            <summary class="ddga-pagination__link ddga-pagination__overflow" aria-label="{{ __('dga::nav.more') }}">{{ \FilamentDga\Support\Dga::glyph('MoreHorizontal', ['class' => 'ddga-pagination__ellipsis-icon']) }}</summary>
                            <div class="ddga-pagination__menu">
                                @if($n-$previous<=100)
                                    @for($i=$previous+1;$i<$n;$i++)
                                        <a class="ddga-pagination__menu-item" href="{{ $url($i) }}" data-page="{{ $i }}"
                                            x-on:click="if (!$dispatch('dga-page', { page: Number($el.dataset.page) })) $event.preventDefault()">{{ $i }}</a>
                                    @endfor
                                @else
                                    @php $marker = \Illuminate\Support\Str::random(16); @endphp
                                    <input type="number" min="{{ $previous+1 }}" max="{{ $n-1 }}" aria-label="{{ __('dga::nav.page') }}"
                                        data-url="{{ $url($marker) }}" data-marker="{{ $marker }}"
                                        x-on:keydown.enter.prevent="if ($el.value && $el.checkValidity() && $dispatch('dga-page', { page: $el.valueAsNumber })) location.assign($el.dataset.url.replaceAll($el.dataset.marker, $el.valueAsNumber))" />
                                @endif
                            </div>
                        </details>
                    @endif
                </li>
            @endif
            <li class="ddga-pagination__item">
                <a @class(['ddga-pagination__link','ddga-pagination__link--active'=>!$nav && $n===$page,'ddga-pagination__nav'=>$nav])
                    @if($inactive) role="link" aria-disabled="true" @else href="{{ $url($n) }}" @endif
                    @if(!$nav && $n===$page) aria-current="page" data-active="" @endif
                    aria-label="{{ $nav ? __('dga::nav.'.$entry) : __('dga::nav.page').' '.$n }}"
                    data-page="{{ $n }}"
                    @unless($inactive) x-on:click="if (!$dispatch('dga-page', { page: Number($el.dataset.page) })) $event.preventDefault()" @endunless>
                    @if($nav){{ \FilamentDga\Support\Dga::glyph($entry==='next'?'ArrowRight':'ArrowLeft', ['class' => 'ddga-pagination__nav-icon']) }}
                    @else{{ $n }}@endif
                </a>
            </li>
            @unless($nav) @php $previous=$n; @endphp @endunless
        @endforeach
        {{ $slot }}
    </ul>
</nav>
