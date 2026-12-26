@php
    $symbol = $toast
        ? (['info'=>'Info','success'=>'CheckCircle','warning'=>'AlertCircle','destructive'=>'AlertTriangle'][$type] ?? null)
        : (['success'=>'CheckSolid','warning'=>'AlertTriangleSolid'][$type] ?? 'HelpCircleSolid');
    $description ??= $slot;
    $base = 'ddga-'.$kind;
@endphp
<div {{ $attributes->class(['dga',$base,$base.'--'.$type,$base.'--'.($appearance ?? '')=>!$toast]) }}
    data-slot="{{ $kind }}" x-data="dgaAlert(@js((bool)$open),@js((int)$duration))" x-modelable="visible"
    x-show="visible" @if (!$open) x-cloak @endif
    @if ($toast)
        data-variant="{{ $type }}" x-bind:data-state="visible ? 'open' : 'closed'"
        @if ($duration > 0)
            @include('dga::partials.toast-pauses')
        @endif
        x-on:keydown.escape.stop="dismiss()" x-on:touchstart.passive="touch = $event.touches[0]"
        x-on:touchend="swipe($event.changedTouches[0], @js($swipeDirection ?? (str_starts_with($position,'top') ? 'up' : 'down')))"
    @else data-type="{{ $type }}" data-appearance="{{ $appearance }}" @endif
    @if ($live) role="{{ $live === 'assertive' ? 'alert' : 'status' }}" aria-live="{{ $live }}" @endif>
    <span class="{{ $base }}__stripe" aria-hidden="true"></span>
    <div class="{{ $base }}__header">
        @if ($icon !== false && ($icon || $symbol))
            <span class="{{ $base }}__icon" aria-hidden="true">@if ($icon){{ $icon }}@else{{ \FilamentDga\Support\Dga::glyph($symbol) }}@endif</span>
        @endif
        <div class="{{ $base }}__text">
            @if ($title)<p class="{{ $base }}__title" data-slot="{{ $kind }}-title">{{ $title }}</p>@endif
            @if (filled($description))<p class="{{ $base }}__description" data-slot="{{ $kind }}-description">{{ $description }}</p>@endif
        </div>
        @if ($dismissible)
            <button type="button" class="{{ $base }}__close" aria-label="{{ $closeLabel ?? __('dga::ui.close') }}" x-on:click="dismiss()">
                {{ \FilamentDga\Support\Dga::glyph($toast ? 'Close' : 'CloseSolid') }}
            </button>
        @endif
    </div>
    @if ($actions)<div class="{{ $base }}__actions" data-slot="{{ $kind }}-actions">{{ $actions }}</div>@endif
</div>
