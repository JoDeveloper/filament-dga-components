@props([
    'size' => 'md', 'shape' => 'circle', 'status' => null, 'statusLabel' => null, 'colorScheme' => 'default',
    'border' => false, 'src' => null, 'alt' => null, 'fallback' => null, 'label' => null,
])
<span data-slot="avatar" {{ $attributes->class(['dga ddga-avatar','ddga-avatar--'.$size,'ddga-avatar--'.$shape,'ddga-avatar--border' => $border]) }}
    @if ($src) x-data="{ loaded:false }" @endif>
    @if ($src)
        <img class="ddga-avatar__image" data-slot="avatar-image" alt="{{ $alt ?? $label ?? '' }}" src="{{ \FilamentDga\Support\Dga::url($src) }}"
            x-init="loaded = $el.complete && $el.naturalWidth > 0" x-on:load="loaded = true" x-on:error="loaded = false" x-show="loaded">
    @endif
    <span data-slot="avatar-fallback" class="ddga-avatar__fallback ddga-avatar__fallback--{{ $colorScheme }}" @if ($src) x-show="!loaded" @endif>{{ $fallback ?? $label ?? $slot }}</span>
    @if ($status)
        <span class="ddga-avatar__status ddga-avatar__status--{{ $status }}" role="img" aria-label="{{ $statusLabel ?? __('dga::ui.'.$status) }}"></span>
    @endif
</span>
