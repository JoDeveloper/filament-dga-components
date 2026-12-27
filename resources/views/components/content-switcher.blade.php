@props(['items'=>[],'options'=>[],'name'=>null,'value'=>null,'defaultValue'=>null,'orientation'=>'horizontal','size'=>'md',
    'disabled'=>false,'label'=>null,'onColor'=>false,'loop'=>true,'rovingFocus'=>true])
@php
    $choices = \FilamentDga\Support\FieldState::options($items ?: $options);
    $current = $value ?? $defaultValue ?? $choices[0]['value'] ?? null;
@endphp
<div data-slot="content-switcher" data-orientation="{{ $orientation }}" role="group" {{ $attributes->class(['dga ddga-content-switcher','ddga-content-switcher--'.$size,'ddga-content-switcher--on-color'=>$onColor])->merge(['aria-label'=>$label]) }}
    x-data="dgaTabs(@js($current),@js($orientation),false,false,@js((bool)$loop))" x-modelable="current" x-on:keydown="move($event)">
    @foreach ($choices as $option)
        <button type="button" data-slot="content-switcher-item" data-option="{{ $option['value'] }}" class="ddga-content-switcher__item"
            aria-pressed="{{ (string) $current === (string) $option['value'] ? 'true' : 'false' }}"
            @if($rovingFocus) x-bind:tabindex="isActive($el) ? 0 : -1" @endif x-bind:aria-pressed="String(isActive($el))" x-bind:data-state="isActive($el) ? 'on' : 'off'"
            @disabled($disabled || $option['disabled']) x-on:click="activate($el)">{{ $option['label'] }}</button>
    @endforeach
    {{ $slot }}
    @if ($name)<input type="hidden" name="{{ $name }}" x-bind:value="current" @disabled($disabled)>@endif
</div>
