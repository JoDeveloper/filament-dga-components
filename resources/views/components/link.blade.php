@props(['href' => null, 'tone' => 'primary', 'size' => 'md', 'inline' => false, 'disabled' => false, 'external' => false, 'externalIcon' => true,
    'rel' => null, 'startIcon' => null, 'endIcon' => null, 'iconFlip' => false, 'label' => null])
<a data-slot="link" {{ $attributes->class(['dga ddga-link','ddga-link--'.($tone === 'onColor' ? 'on-color' : $tone),
    'ddga-link--'.$size, $inline ? 'ddga-link--inline' : 'ddga-link--standalone']) }}
    @if ($disabled) aria-disabled="true" tabindex="-1" role="link" @else href="{{ \FilamentDga\Support\Dga::url($href) }}" @endif
    @if ($rel || $external) rel="{{ trim(($rel ?? '').($external ? ' noopener noreferrer' : '')) }}" @endif>
    @if ($startIcon)<span class="ddga-link__icon {{ $iconFlip ? 'ddga-icon-flip' : '' }}" aria-hidden="true" data-slot="link-start-icon">{{ $startIcon }}</span>@endif
    {{ $label ?? $slot }}
    @if ($endIcon)<span class="ddga-link__icon {{ $iconFlip ? 'ddga-icon-flip' : '' }}" aria-hidden="true" data-slot="link-end-icon">{{ $endIcon }}</span>
    @elseif ($external && $externalIcon)<span class="ddga-link__icon ddga-link__icon--external" aria-hidden="true" data-slot="link-external-icon">{{ \FilamentDga\Support\Dga::glyph('ExternalLink') }}</span>@endif
</a>
