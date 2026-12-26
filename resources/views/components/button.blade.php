@props([
    'variant' => 'primary', 'size' => 'md', 'fullWidth' => false, 'onColor' => false, 'iconFlip' => false,
    'startIcon' => null, 'endIcon' => null, 'disabled' => false, 'loading' => false, 'type' => 'button', 'href' => null, 'label' => null,
])
@php
    $as = isset($href) ? 'a' : 'button';
    $disabled = $disabled || $loading;
    $content = filled($slot ?? null) ? $slot : $label;
@endphp
<{{ $as }} {{ $attributes->class(['dga ddga-button', 'ddga-button--'.$size, 'ddga-button--'.$variant,
        'ddga-button--loading' => $loading, 'ddga-button--on-color' => $onColor, 'ddga-button--full-width' => $fullWidth])
        ->merge(['data-slot' => 'button', 'aria-disabled' => $disabled ? 'true' : null, 'aria-busy' => $loading ? 'true' : null]) }}
    @if ($as === 'button') type="{{ $type }}" @disabled($disabled)
    @elseif (!$disabled) href="{{ \FilamentDga\Support\Dga::url($href) }}"
    @else tabindex="-1" role="link" @endif>
    @if ($loading)
        <x-dga::spinner aria-hidden="true"/>
    @elseif ($startIcon)
        <span class="ddga-button__icon {{ $iconFlip ? 'ddga-icon-flip' : '' }}" aria-hidden="true">{{ $startIcon }}</span>
    @endif
    @if (filled($content))
        <span class="ddga-button__{{ str_starts_with($size, 'icon') ? 'icon' : 'text' }}">{{ $content }}</span>
    @endif
    @if (!$loading && $endIcon)
        <span class="ddga-button__icon {{ $iconFlip ? 'ddga-icon-flip' : '' }}" aria-hidden="true">{{ $endIcon }}</span>
    @endif
</{{ $as }}>
