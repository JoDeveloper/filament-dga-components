@props(['orientation'=>'vertical','label'=>null,'height'=>null,'type'=>'hover','scrollHideDelay'=>600,'viewportProps'=>[]])
<div data-slot="scroll-area" {{ $attributes->except(['aria-label','aria-labelledby'])->class(['dga ddga-scroll-area']) }}
     data-type="{{ $type }}" x-data="{ scrolling: false, timer: null, destroy() { clearTimeout(this.timer) } }"
     x-bind:data-scrolling="scrolling ? 'true' : null" @if(is_numeric($height)) style="block-size:{{ (float)$height }}px" @endif>
    <div {{ (new \Illuminate\View\ComponentAttributeBag)->merge($viewportProps)
            ->class(['ddga-scroll-area__viewport','ddga-scroll-area__viewport--'.$orientation])
            ->merge($attributes->only(['aria-label','aria-labelledby'])->all())
            ->merge(['role'=>'region','tabindex'=>'0','aria-label'=>$label ?? __('dga::nav.main')]) }}
        x-on:scroll.passive="scrolling=true; clearTimeout(timer); timer=setTimeout(()=>scrolling=false,{{ max(0,(int)$scrollHideDelay) }})"
        data-slot="scroll-area-viewport"><div>{{ $slot }}</div></div>
</div>
