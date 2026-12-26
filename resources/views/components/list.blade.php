@props(['items' => [], 'variant' => 'unordered', 'tone' => 'neutral', 'icon' => null, 'level' => 1])
@php($element = $variant === 'ordered' ? 'ol' : 'ul')
<{{ $element }} data-slot="list" {{ $attributes->class(['dga ddga-list', 'ddga-list--'.$variant, 'ddga-list--'.$tone])->merge(['role'=>'list']) }}>
    @foreach ($items as $item)
        <li data-slot="list-item" class="ddga-list__item" data-level="{{ $item['level'] ?? $level }}">
            @if ($variant === 'with-icon')
                <span class="ddga-list__icon" aria-hidden="true" data-slot="list-item-icon">
                    @if ($item['icon'] ?? $icon){{ $item['icon'] ?? $icon }}@else
                        <svg width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9.25"/><path d="m8.25 12 2.5 2.5 5-5.5"/>
                        </svg>
                    @endif
                </span>
            @endif
            {{ is_array($item) ? ($item['label'] ?? $item['content'] ?? '') : $item }}
        </li>
    @endforeach
    {{ $slot }}
</{{ $element }}>
