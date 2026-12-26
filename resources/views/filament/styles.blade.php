@once('filament-dga-styles')
    @php
        $variables = \FilamentDga\Support\Dga::brandVariables(array_replace(config('filament-dga.brand'), $brand ?? []));
    @endphp
    <link rel="stylesheet" data-navigate-track href="{{ \Filament\Support\Facades\FilamentAsset::getStyleHref('filament-dga', \FilamentDga\Support\Dga::PACKAGE) }}">
    @if ($variables !== '')
        <style @if ($nonce = \Illuminate\Support\Facades\Vite::cspNonce()) nonce="{{ $nonce }}" @endif>
            .dga, .dga-theme, .dga-full { {{ $variables }} }
        </style>
    @endif
@endonce
