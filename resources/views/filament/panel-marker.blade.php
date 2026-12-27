@once('filament-dga-panel-marker')
    @php
        // Keep application-specific status palettes, including ones registered
        // globally. The primary scale is configured separately through brand().
        $keep = [];
        foreach (\Filament\Support\Colors\ColorManager::DEFAULT_COLORS as $role => $default) {
            if ($role !== 'primary' && \Filament\Support\Facades\FilamentColor::getColor($role) !== $default) {
                $keep[] = $role;
            }
        }
    @endphp
    <template data-dga-panel @if ($keep) data-keep-colors="{{ implode(' ', $keep) }}" @endif></template>
@endonce
