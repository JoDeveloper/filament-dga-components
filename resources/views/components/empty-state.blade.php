@props(['variant' => 'default', 'size' => 'md', 'icon' => null, 'title' => null, 'description' => null, 'action' => null, 'secondaryAction' => null])
<div data-slot="empty-state" data-variant="{{ $variant }}" data-size="{{ $size }}"
    {{ $attributes->class(['dga ddga-empty-state','ddga-empty-state--'.$variant,'ddga-empty-state--'.$size]) }}>
    @if (filled($slot))
        {{ $slot }}
    @else
        @if ($icon !== false)
            <div data-slot="empty-state-media" class="ddga-empty-state__media" aria-hidden="true">
                @if ($icon){{ $icon }}@else{{ \FilamentDga\Support\Dga::glyph(['search'=>'Search','error'=>'AlertCircle','success'=>'Check'][$variant] ?? 'Inbox') }}@endif
            </div>
        @endif
        @if ($title)<h3 data-slot="empty-state-title" class="ddga-empty-state__title">{{ $title }}</h3>@endif
        @if ($description)<p data-slot="empty-state-description" class="ddga-empty-state__description">{{ $description }}</p>@endif
        @if ($action || $secondaryAction)<div data-slot="empty-state-actions" class="ddga-empty-state__actions">{{ $action }}{{ $secondaryAction }}</div>@endif
    @endif
</div>
