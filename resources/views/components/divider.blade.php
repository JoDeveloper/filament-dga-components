@props(['orientation' => 'horizontal', 'variant' => 'solid', 'tone' => 'neutral', 'labelPosition' => 'center', 'decorative' => false, 'label' => null])
@php($labeled = $orientation === 'horizontal' && filled($label ?? $slot))
<div data-slot="divider" data-orientation="{{ $orientation }}" role="{{ $decorative ? 'none' : 'separator' }}"
    @if ($labeled && !$decorative && !$attributes->get('aria-label') && !$attributes->get('aria-labelledby'))
        aria-label="{{ trim(strip_tags((string) ($label ?? $slot))) }}"
    @endif
    @if (!$decorative && $orientation === 'vertical') aria-orientation="vertical" @endif
    {{ $attributes->class(['dga ddga-divider','ddga-divider--'.$orientation,'ddga-divider--'.$variant,'ddga-divider--tone-'.$tone,
        'ddga-divider--labeled' => $labeled,'ddga-divider--label-'.$labelPosition => $labeled]) }}>
    @if ($labeled)<span class="ddga-divider__label">{{ $label ?? $slot }}</span>@endif
</div>
