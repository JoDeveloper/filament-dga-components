@props(['items' => [], 'orientation' => 'horizontal', 'divided' => false])
<dl data-slot="description-list" {{ $attributes->class(['dga ddga-description-list','ddga-description-list--'.$orientation,'ddga-description-list--divided' => $divided]) }}>
    @foreach ($items as $key => $item)
        <div class="ddga-description-list__item" data-slot="description-item">
            <dt class="ddga-description-list__term" data-slot="description-term">{{ $item['term'] ?? $item['label'] ?? $key }}</dt>
            <dd class="ddga-description-list__details" data-slot="description-details">{{ is_array($item) ? ($item['details'] ?? $item['value'] ?? $item['content'] ?? '') : $item }}</dd>
        </div>
    @endforeach
    {{ $slot }}
</dl>
