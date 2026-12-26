@props(['items'=>[],'announce'=>null,'index'=>null,'defaultIndex'=>0,'loop'=>false,'controls'=>'dots','dotSize'=>'md','arrowStyle'=>'primary','arrowSize'=>'lg',
    'autoplay'=>false,'autoplayInterval'=>5000,'swipe'=>true,'slideSize'=>null,'gap'=>null,'arrowGap'=>null,'arrowPlacement'=>'flank','align'=>'start','flush'=>false,'label'=>null,'bare'=>false])
@php
    $styles = [];
    foreach (['slide-size'=>$slideSize,'slide-gap'=>$gap,'arrow-gap'=>$arrowGap] as $token=>$length) {
        if (is_numeric($length)) $length .= 'px';
        if (preg_match('/^\d+(?:\.\d+)?(?:px|rem|em|%)$/D',(string)$length)) $styles[] = "--ddga-carousel-{$token}:{$length}";
    }
    $slides = $items ?: [$slot];
@endphp
<div role="region" data-slot="carousel" data-controls="{{ $controls }}" @if($slideSize) data-paged="true" @endif
    {{ $attributes->class(['dga ddga-carousel','ddga-carousel--'.$controls,'ddga-carousel--overlay'=>$arrowPlacement==='overlay','ddga-carousel--align-center'=>$align==='center','ddga-carousel--flush'=>$flush])->style($styles)->merge(['aria-label'=>$label??__('dga::nav.slide')]) }}
    x-data="dgaNavigation" x-modelable="current" x-init="initCarousel({{ (int)($index??$defaultIndex) }},@js((bool)$loop),{{ $autoplay?max(250,(int)$autoplayInterval):0 }})"
    x-on:keydown="carouselKey($event)" x-on:focusin="paused=true" x-on:mouseenter="hover=true" x-on:mouseleave="hover=false">
    <div class="ddga-carousel__viewport" data-slot="carousel-viewport" x-ref="viewport"
        @if($swipe) x-on:touchstart.passive="startX=$event.touches[0].clientX" x-on:touchend.passive="swipe($event.changedTouches[0].clientX)" @endif>
        <div class="ddga-carousel__track" data-slot="carousel-track" x-ref="track"
            x-bind:style="{'--ddga-carousel-index':current,'--ddga-carousel-per-view':perView,'--ddga-carousel-page-size':Math.min(perView,{{ count($slides) }}-current*perView)}">
            @foreach($slides as $item)
                <div class="ddga-carousel__slide" data-slot="carousel-slide" role="group" aria-label="{{ __('dga::nav.slide').' '.$loop->iteration.' / '.$loop->count }}"
                    x-bind:inert="Math.floor({{ $loop->index }}/perView)!==current" x-bind:aria-hidden="String(Math.floor({{ $loop->index }}/perView)!==current)">
                    {{ is_array($item) ? ($item['content']??$item['label']??'') : $item }}
                </div>
            @endforeach
        </div>
    </div>
    @if($controls!=='dots')
        @foreach(['previous'=>-1,'next'=>1] as $direction=>$by)
            <button type="button" class="ddga-carousel__nav ddga-carousel__nav--{{ $arrowStyle }} ddga-carousel__nav--{{ $arrowSize }}"
                data-slot="carousel-{{ $direction }}" aria-label="{{ __('dga::nav.'.$direction) }}"
                x-on:click="go(current+({{ $by }}))" x-bind:aria-disabled="String(count<2 || (!wrap && (current+({{ $by }})<0 || current+({{ $by }})>=count)))">
                {{ \FilamentDga\Support\Dga::glyph($by===1?'ChevronRight':'ChevronLeft', ['class' => 'ddga-carousel__nav-icon']) }}
            </button>
        @endforeach
    @endif
    @if($controls!=='arrows')
        <div data-slot="carousel-dots" @class(['ddga-carousel__dots','ddga-carousel__dots--'.$dotSize,'ddga-carousel__dots--bare'=>$bare])>
            @foreach($slides as $_)
                <button type="button" class="ddga-carousel__dot" x-show="{{ $loop->index }}<count" x-on:click="go({{ $loop->index }})"
                    x-bind:data-active="current==={{ $loop->index }}?'true':null" x-bind:aria-current="current==={{ $loop->index }}?'true':null"
                    aria-label="{{ __('dga::nav.slide').' '.$loop->iteration }}"></button>
            @endforeach
        </div>
    @endif
    @if($autoplay)
        <button type="button" class="ddga-button ddga-button--sm ddga-button--outline" x-on:click="paused=!paused" x-text="paused?@js(__('dga::nav.play')):@js(__('dga::nav.pause'))"></button>
    @endif
    <span role="status" class="ddga-sr-only" data-message="{{ $announce ?? __('dga::nav.slide_status') }}"
        x-bind:aria-live="{{ $autoplay ? "paused ? 'polite' : 'off'" : "'polite'" }}"
        x-text="$el.dataset.message.replace(':index',current+1).replace(':count',count)"></span>
</div>
