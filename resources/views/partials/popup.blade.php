@php
    $id = \FilamentDga\Support\Dga::id($id);
    $base = 'ddga-'.$kind;
@endphp
<div class="dga dga-contents" x-data="dgaPopup(@js($tip),@js((bool)($open ?? $defaultOpen)),@js($side),@js($align),@js((int)$sideOffset),@js((int)$delayDuration))"
    x-modelable="expanded" {{ $attributes->whereStartsWith(['wire:model','x-model','x-on:dga-open-change','@dga-open-change']) }}
    @if (!$tip)
        x-on:dga-open.window="if ($event.detail?.id === $refs.popup.id) show()"
        x-on:dga-close.window="if ($event.detail?.id ? $event.detail.id === $refs.popup.id : $event.target.closest?.('[data-dga-modal]') === $refs.popup) hide()"
    @endif>
    <button type="button" data-slot="{{ $help ? 'tooltip-help' : $kind.'-trigger' }}" @disabled($disabled)
        class="{{ $help ? 'ddga-tooltip-help' : 'ddga-button ddga-button--secondary ddga-button--md' }}" x-ref="trigger"
        @if ($tip)
            aria-describedby="{{ $id }}" x-on:focus="show()"
            x-on:blur="if (!$el.matches(':hover') && (@js($disableHoverableContent ?? false) || !$refs.popup.matches(':hover'))) hide(false)"
            x-on:pointerenter="schedule(true)" x-on:pointerleave="schedule(false)"
        @else
            aria-haspopup="dialog" aria-controls="{{ $id }}" x-bind:aria-expanded="String(expanded)" x-on:click="expanded ? hide() : show()"
        @endif
        @if ($help) aria-label="{{ $label ?? __('dga::ui.help') }}" @endif>
        @if ($help)@include('dga::partials.help-glyph',['triggerGlyph'=>true])
        @else{{ $trigger ?? $label ?? $title ?? __('dga::ui.open') }}@endif
    </button>
    {{-- A scrollable tooltip can otherwise enter the tab order as its trigger loses focus. --}}
    <div id="{{ $id }}" data-slot="{{ $kind }}-content" popover="manual" role="{{ $tip ? 'tooltip' : 'dialog' }}" x-ref="popup" tabindex="-1"
         @if (!$tip)
             data-dga-modal="{{ $modal ? 'true' : 'false' }}" aria-modal="{{ $modal ? 'true' : 'false' }}"
         @endif
         {{ $attributes->whereDoesntStartWith(['wire:model','x-model','x-on:dga-open-change','@dga-open-change'])->except('id')->merge(['wire:key'=>'dga-'.$kind.'-surface'])->class(['dga-popup dga-floating',$base,'ddga-tooltip--inverted'=>$tip && $inverted,'ddga-popover--'.($size ?? '')=>!$tip]) }}
         x-bind:data-state="expanded ? 'open' : 'closed'"
         @if ($tip)
            @if(!($disableHoverableContent ?? false)) x-on:pointerenter="cancel()" x-on:pointerleave="schedule(false)" @endif
         @else @if (!$attributes->has('aria-label')) aria-label="{{ $title ?? $label ?? $trigger ?? __('dga::ui.details') }}" @endif @endif>
        @if ($tip)
            @if ($icon)
                <span class="ddga-tooltip__icon" aria-hidden="true">
                    @if ($icon === true)@include('dga::partials.help-glyph',['triggerGlyph'=>false])@else{{ $icon }}@endif
                </span>
            @endif
            <div class="ddga-tooltip__text">
                @if ($title)<p class="ddga-tooltip__title">{{ $title }}</p>@endif
                <div class="ddga-tooltip__body">{{ $text ?? $slot }}</div>
            </div>
        @else
            {{ $text ?? $slot }}
            @if ($showCloseButton)
                <button type="button" class="ddga-popover__close" data-slot="popover-close" aria-label="{{ $closeLabel ?? __('dga::ui.close') }}" x-on:click="hide(true)">
                    {{ \FilamentDga\Support\Dga::glyph('Close') }}
                </button>
            @endif
        @endif
        @if ($arrow)
            <svg class="{{ $base }}__arrow dga-arrow" width="{{ $tip ? 28 : 16 }}" height="{{ $tip ? 6 : 8 }}" viewBox="0 0 30 10" preserveAspectRatio="none" aria-hidden="true">
                <polygon points="0,0 30,0 15,10"/>
            </svg>
        @endif
    </div>
</div>
