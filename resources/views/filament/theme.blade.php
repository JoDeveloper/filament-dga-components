@once('filament-dga-theme')
    <script @if ($nonce = \Illuminate\Support\Facades\Vite::cspNonce()) nonce="{{ $nonce }}" @endif>
        document.body.classList.add(...@js(explode(' ', $classes)))
    </script>
@endonce
