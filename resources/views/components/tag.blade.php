@props([
    'variant' => null, 'color' => 'default', 'size' => 'md', 'shape' => 'pill', 'iconOnly' => false, 'outlined' => false,
    'dismissible' => false, 'open' => true, 'closeLabel' => null, 'startIcon' => null, 'endIcon' => null, 'label' => null,
])
<span {{ $attributes->class(['dga ddga-tag', 'ddga-tag--'.($variant ?? $color), 'ddga-tag--'.$size,
    'ddga-tag--squared' => $shape === 'squared', 'ddga-tag--icon-only' => $iconOnly, 'ddga-tag--outlined' => $outlined]) }}
    data-slot="tag" @if($dismissible || !$open) x-data="{ visible: @js((bool) $open) }" x-modelable="visible" x-show="visible" @if(!$open) x-cloak @endif @endif>
    @if ($startIcon)<span class="ddga-tag__icon" aria-hidden="true">{{ $startIcon }}</span>@endif
    @if ($iconOnly && ($startIcon || $endIcon))
        <span class="ddga-sr-only">{{ filled($slot ?? null) ? $slot : $label }}</span>
    @else
        {{ filled($slot ?? null) ? $slot : $label }}
    @endif
    @if ($endIcon)<span class="ddga-tag__icon" aria-hidden="true">{{ $endIcon }}</span>@endif
    @if ($dismissible)
        <button type="button" data-slot="tag-close" class="ddga-tag__close" aria-label="{{ $closeLabel ?? __('dga::ui.dismiss') }}"
            x-on:click="visible = false; $dispatch('dga-dismiss')">{{ \FilamentDga\Support\Dga::glyph('Close') }}</button>
    @endif
</span>
