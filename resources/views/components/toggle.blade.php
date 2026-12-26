@props(['variant'=>'default', 'size'=>'md', 'pressed'=>null, 'defaultPressed'=>false, 'disabled'=>false, 'label'=>null])
<button data-slot="toggle" type="button" @disabled($disabled) {{ $attributes->class(['dga ddga-toggle','ddga-toggle--'.$variant,'ddga-toggle--'.$size]) }}
    x-data="{ chosen:@js((bool) ($pressed ?? $defaultPressed)) }" x-modelable="chosen"
    aria-pressed="{{ ($pressed ?? $defaultPressed) ? 'true' : 'false' }}"
    x-bind:aria-pressed="String(chosen)" x-bind:data-state="chosen ? 'on' : 'off'" x-on:click="chosen = !chosen; $dispatch('dga-change',{value:chosen})">
    {{ $label ?? $slot }}
</button>
