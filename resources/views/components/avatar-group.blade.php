@props(['items' => [], 'max' => null, 'size' => 'md', 'shape' => 'circle', 'overflowLabel' => null])
<div data-slot="avatar-group" {{ $attributes->class('dga ddga-avatar-group') }}>
    @foreach (array_slice($items,0,$max) as $item)
        <x-dga::avatar :size="$size" :shape="$shape" :src="$item['src'] ?? null" :fallback="$item['fallback'] ?? $item['label'] ?? $item" :alt="$item['alt'] ?? null"/>
    @endforeach
    @if ($max !== null && count($items) > $max)
        <x-dga::avatar :size="$size" :shape="$shape" role="img" :aria-label="$overflowLabel ?? __('dga::ui.more', ['count' => count($items) - $max])"><bdi dir="ltr">+{{ count($items) - $max }}</bdi></x-dga::avatar>
    @endif
    {{ $slot }}
</div>
