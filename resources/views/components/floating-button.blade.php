@props(['variant' => 'primary', 'size' => 'lg', 'onColor' => false, 'iconFlip' => false, 'icon' => null, 'disabled' => false, 'type' => 'button', 'label' => null])
<button type="{{ $type }}" data-slot="floating-button" @disabled($disabled)
    {{ $attributes->class(['dga ddga-floating-button','ddga-floating-button--'.$size,'ddga-floating-button--'.$variant,
        'ddga-floating-button--on-color' => $onColor])->merge(['aria-disabled' => $disabled ? 'true' : null]) }}>
    <span class="ddga-floating-button__icon {{ $iconFlip ? 'ddga-icon-flip' : '' }}" aria-hidden="true">@if ($icon){{ $icon }}@else{{ \FilamentDga\Support\Dga::glyph('Plus') }}@endif</span>
    @if (filled($label ?? $slot))<span class="ddga-floating-button__text">{{ $label ?? $slot }}</span>@endif
</button>
