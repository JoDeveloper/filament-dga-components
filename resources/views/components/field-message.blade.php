@props(['variant' => 'helper', 'icon' => null, 'message' => null])
@if (filled($message ?? $slot))
    <p {{ $attributes->class(['dga ddga-field__message','ddga-field__message--'.$variant,'ddga-field__message--with-icon' => (bool) $icon]) }}
       data-slot="field-{{ $variant }}" @if ($variant === 'error') aria-live="polite" @endif>
        @if ($icon)<span aria-hidden="true" class="ddga-field__message-icon">{{ $icon }}</span>@endif
        {{ $message ?? $slot }}
    </p>
@endif
