@props(['title'=>null,'description'=>null,'icon'=>null,'actions'=>null,'dismissible'=>false,'open'=>true,'closeLabel'=>null,'live'=>null,'lead'=>null,'type'=>'neutral'])
@php
    $symbol = ['warning'=>'AlertTriangleFeatured','success'=>'CheckCircleFeatured','critical'=>'AlertCircleFeatured'][$type] ?? 'InfoCircleFeatured';
    $lead ??= $title;
    $description ??= $slot;
@endphp
<div {{ $attributes->class(['dga ddga-notification','ddga-notification--'.$type]) }} data-slot="notification" data-type="{{ $type }}"
    @if ($live) role="{{ $live === 'assertive' ? 'alert' : 'status' }}" aria-live="{{ $live }}" @endif
    x-data="{ visible: @js((bool)$open) }" x-modelable="visible" x-show="visible" @if (!$open) x-cloak @endif>
    <div class="ddga-notification__title">
        <div class="ddga-notification__content">
            @if ($icon !== false)
                <span class="ddga-notification__icon" aria-hidden="true">@if ($icon){{ $icon }}@else{{ \FilamentDga\Support\Dga::glyph($symbol) }}@endif</span>
            @endif
            @if ($lead)<span class="ddga-notification__lead" data-slot="notification-lead">{{ $lead }}</span>@endif
            @if (filled($description))<p class="ddga-notification__message" data-slot="notification-message">{{ $description }}</p>@endif
            @if ($actions)<div class="ddga-notification__actions" data-slot="notification-actions">{{ $actions }}</div>@endif
        </div>
        @if ($dismissible)
            <button type="button" class="ddga-notification__close" x-on:click="visible = false; $dispatch('dga-dismiss')" aria-label="{{ $closeLabel ?? __('dga::ui.close') }}">
                {{ \FilamentDga\Support\Dga::glyph('CloseSolid') }}
            </button>
        @endif
    </div>
    <span class="ddga-notification__line" aria-hidden="true"></span>
</div>
