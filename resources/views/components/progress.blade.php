@props(['id' => null, 'size' => 'md', 'state' => 'normal', 'variant' => 'primary', 'value' => null, 'max' => 100, 'getValueLabel' => null, 'label' => null,
    'helperText' => null, 'showValue' => true, 'required' => false, 'circular' => false, 'segments' => null, 'thickness' => null, 'description' => null])
@if ($circular)
    @include('dga::components.circular-progress')
@else
    @php
        $id = \FilamentDga\Support\Dga::id($id);
        $max = $max > 0 ? (float) $max : 100;
        $pct = min(100, max(0, 100 * (float) $value / $max));
        $status = in_array($state, ['success', 'error'], true);
        $phase = $value === null ? 'indeterminate' : ($pct >= 100 ? 'complete' : 'loading');
    @endphp
    <div data-slot="progress-root" class="dga ddga-progress ddga-progress--{{ $size }} ddga-progress--{{ $variant }} {{ $status ? 'ddga-progress--'.$state : '' }}">
        @if ($label)
            <span id="{{ $id }}-label" class="ddga-progress__label" data-slot="progress-label">
                @if ($required)<span aria-hidden="true" class="ddga-progress__required">*</span>@endif{{ $label }}
            </span>
        @endif
        <div data-slot="progress" id="{{ $id }}" role="progressbar" data-state="{{ $phase }}" aria-valuemin="0" aria-valuemax="{{ $max }}"
            @if ($value !== null && $getValueLabel !== null)
                aria-valuetext="{{ $getValueLabel instanceof Closure ? $getValueLabel($value, $max) : strtr($getValueLabel, [':value'=>(string)$value, ':max'=>(string)$max]) }}"
            @endif
            @if ($value !== null) aria-valuenow="{{ min($max,max(0,(float)$value)) }}" @endif
            {{ $attributes->class('ddga-progress__track')->merge($label ? ['aria-labelledby' => $id.'-label'] : ['aria-label' => __('dga::ui.progress')]) }}>
            <div class="ddga-progress__indicator" data-slot="progress-indicator" data-state="{{ $phase }}" @if ($value !== null) style="inline-size:{{ $status ? 100 : $pct }}%" @endif>
                @if ($size === 'lg' && $showValue && $value !== null)<span class="ddga-progress__value" data-slot="progress-value" dir="auto">{{ round($pct) }}%</span>@endif
            </div>
        </div>
        @if ($helperText)
            <span class="ddga-progress__helper" data-slot="progress-helper">
                @if ($status)<span class="ddga-progress__badge ddga-progress__badge--{{ $state }}">{{ \FilamentDga\Support\Dga::glyph($state === 'success' ? 'Check' : 'Close') }}</span>
                @else<span class="ddga-progress__helper-icon">{{ \FilamentDga\Support\Dga::glyph('HelpCircle') }}</span>@endif
                <span class="ddga-progress__helper-text">{{ $helperText }}</span>
            </span>
        @endif
    </div>
@endif
