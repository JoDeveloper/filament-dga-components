@props(['variant' => 'primary', 'size' => 'md', 'rounded' => false, 'onColor' => false, 'selected' => null,
    'defaultSelected' => false, 'leadingIcon' => null, 'trailingIcon' => null, 'type' => 'button', 'disabled' => false, 'label' => null])
<button type="{{ $type }}" data-slot="chip"
    {{ $attributes->class(['dga ddga-chip','ddga-chip--'.$variant,'ddga-chip--'.$size,'ddga-chip--rounded' => $rounded,'ddga-chip--on-color' => $onColor]) }}
    @disabled($disabled) x-data="{ chosen:@js((bool) ($selected ?? $defaultSelected)) }" x-modelable="chosen"
    aria-pressed="{{ ($selected ?? $defaultSelected) ? 'true' : 'false' }}"
    x-bind:aria-pressed="String(chosen)" x-on:click="chosen = !chosen; $dispatch('dga-change', {value:chosen})">
    @if ($leadingIcon)<span class="ddga-chip__icon" aria-hidden="true">{{ $leadingIcon }}</span>@endif
    <span class="ddga-chip__label">{{ $label ?? $slot }}</span>
    @if ($trailingIcon)<span class="ddga-chip__icon" aria-hidden="true">{{ $trailingIcon }}</span>@endif
</button>
