@once('filament-dga-panel-scripts')
    <script data-navigate-once data-navigate-track
        @if ($nonce = \Illuminate\Support\Facades\Vite::cspNonce()) nonce="{{ $nonce }}" @endif
        src="{{ \Filament\Support\Facades\FilamentAsset::getScriptSrc('filament-dga-panel', \FilamentDga\Support\Dga::PACKAGE) }}"></script>
@endonce
