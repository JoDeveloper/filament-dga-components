@props(['size' => 'md', 'state' => 'normal', 'variant' => 'primary', 'value' => null, 'max' => 100, 'label' => null,
    'showValue' => true, 'segments' => null, 'thickness' => null, 'description' => null])
@php
    [$diameter,$stroke] = ['sm'=>[64,4], 'md'=>[80,8], 'lg'=>[120,10], 'xl'=>[160,14], '2xl'=>[200,20]][$size] ?? [80,8];
    $stroke = min($diameter - 1, max(1,(float) ($thickness ?? $stroke)));
    $center = $diameter / 2;
    $radius = ($diameter - $stroke) / 2;
    $length = 2 * M_PI * $radius;
    $max = $max > 0 ? (float) $max : 100;
    $pct = min(1, max(0,(float)$value / $max));
    $status = in_array($state, ['success', 'error'], true);
    $count = (int) $segments;
    $filled = round($count * $pct);
@endphp
<div data-slot="circular-progress" role="progressbar" data-state="{{ $value === null ? 'indeterminate' : ($pct >= 1 ? 'complete' : 'loading') }}"
    aria-valuemin="0" aria-valuemax="{{ $max }}" @if ($value !== null) aria-valuenow="{{ min($max,max(0,(float)$value)) }}" @endif @if ($count >= 2) data-segmented @endif
    {{ $attributes->class(['dga ddga-circular-progress', 'ddga-circular-progress--'.$size, 'ddga-circular-progress--'.$variant, 'ddga-circular-progress--'.$state => $status])
        ->merge(['aria-label' => $label ?? $description ?? __('dga::ui.progress'),'style' => "inline-size:{$diameter}px;block-size:{$diameter}px"]) }}>
    <svg class="ddga-circular-progress__svg" viewBox="0 0 {{ $diameter }} {{ $diameter }}" width="{{ $diameter }}" height="{{ $diameter }}" aria-hidden="true">
        @if ($count >= 2)
            @for ($i=0; $i < $count; $i++)
                <circle class="ddga-circular-progress__segment {{ $i < $filled ? 'ddga-circular-progress__segment--filled' : '' }}" cx="{{ $center }}" cy="{{ $center }}"
                    r="{{ $radius }}" fill="none" stroke-width="{{ $stroke }}" stroke-dasharray="{{ $length * 0.84 / $count }} {{ $length }}"
                    transform="rotate({{ -90 + ($i + 0.08) * 360 / $count }} {{ $center }} {{ $center }})"/>
            @endfor
        @else
            <circle class="ddga-circular-progress__track" cx="{{ $center }}" cy="{{ $center }}" r="{{ $radius }}" fill="none" stroke-width="{{ $stroke }}"/>
            <circle class="ddga-circular-progress__indicator" cx="{{ $center }}" cy="{{ $center }}" r="{{ $radius }}" fill="none" stroke-width="{{ $stroke }}"
                stroke-linecap="round" stroke-dasharray="{{ $length }}" stroke-dashoffset="{{ $length * ($value === null ? 0.75 : ($status ? 0 : 1 - $pct)) }}" transform="rotate(-90 {{ $center }} {{ $center }})"/>
        @endif
    </svg>
    @if ($value !== null && ($status || $showValue || $description))
        <span class="ddga-circular-progress__label" aria-hidden="true">
            @if ($status)<span class="ddga-circular-progress__badge ddga-circular-progress__badge--{{ $state }}">{{ \FilamentDga\Support\Dga::glyph($state === 'success' ? 'Check' : 'Close') }}</span>
            @elseif ($showValue)<span class="ddga-circular-progress__value">{{ $count >= 2 ? $filled.'/'.$count : round(100*$pct).'%' }}</span>@endif
            @if ($description)<span class="ddga-circular-progress__text">{{ $description }}</span>@endif
        </span>
    @endif
</div>
