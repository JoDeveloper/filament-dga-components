@props(['size'=>'sm','layout'=>'side','label'=>null,'mark'=>null])
<span data-slot="logo-placeholder" {{ $attributes->class(['dga','ddga-logo-placeholder','ddga-logo-placeholder--'.$size,'ddga-logo-placeholder--'.$layout]) }}>
    <span class="ddga-logo-placeholder__mark" aria-hidden="true">@isset($mark){{ $mark }}@else{{ \FilamentDga\Support\Dga::glyph('PalmSwords') }}@endisset</span>
    <span class="ddga-logo-placeholder__label">{{ $label ?? (filled((string)$slot) ? $slot : __('dga::nav.platform')) }}</span>
</span>
