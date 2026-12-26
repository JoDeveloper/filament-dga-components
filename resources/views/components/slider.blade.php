@props([
    'id'=>null, 'name'=>null, 'label'=>null, 'helperText'=>null, 'error'=>false, 'errorMessage'=>null,
    'disabled'=>false, 'required'=>false, 'readOnly'=>false, 'value'=>null, 'defaultValue'=>null,
    'min'=>0, 'max'=>100, 'step'=>1, 'size'=>'md', 'showValue'=>false, 'thumbLabels'=>[], 'form'=>null,
    'labelledBy'=>null, 'minDifference'=>null, 'maxDifference'=>null,
    'minStepsBetweenThumbs'=>0, 'preserveThumbOrder'=>false, 'thumbAlignment'=>'edge-proportional',
    'formatValue'=>null, 'orientation'=>'horizontal', 'inverted'=>false, 'dir'=>null,
])
@php
    $field = new \FilamentDga\Support\FieldState('slider', $attributes, $id, $name, $error, $errorMessage, $helperText, $errors ?? null);
    $value ??= $defaultValue ?? $min;
    $values = is_array($value) ? (array_values($value) ?: [$min]) : [$value];
    $range = count($values) > 1;
    $orientation = $orientation === 'vertical' ? 'vertical' : 'horizontal';
    $alignment = in_array($thumbAlignment, ['center', 'edge', 'edge-proportional'], true) ? $thumbAlignment : 'edge-proportional';
    $inputName = $name && is_array($value) && !str_ends_with($name,'[]') ? $name.'[]' : $name;
    // When max is off-grid, HTML range would silently rewrite it to the previous tick.
    // Let the DGA change handler snap input and preserve a selectable endpoint.
    $stepCount = ($max - $min) / max(PHP_FLOAT_EPSILON, (float) $step);
    $nativeStep = abs($stepCount - round($stepCount)) > 1e-9 ? 'any' : $step;
    $describedBy = $field->attributes->get('aria-describedby');
    $bindings = ['wire:model','x-model','x-on:dga-','@dga-'];
    $labelId = $attributes->get('aria-labelledby') ?? $labelledBy ?? ($label ? $field->id.'-label' : null);
@endphp
<div data-slot="slider-field" class="dga ddga-field ddga-slider-field ddga-slider-field--{{ $size }}"
    @if ($dir) dir="{{ $dir }}" @endif
    data-initial="{{ json_encode($value, JSON_THROW_ON_ERROR) }}" x-data="dgaRange(JSON.parse($el.dataset.initial))"
    x-modelable="current" {{ $attributes->whereStartsWith($bindings) }}>
    @if ($label)<span class="ddga-slider__label" id="{{ $field->id }}-label">{{ $label }}</span>@endif
    <div class="ddga-slider__control">
        <div data-slot="slider" x-ref="rail" data-orientation="{{ $orientation }}" data-alignment="{{ $alignment }}"
            data-min="{{ $min }}" data-max="{{ $max }}" data-step="{{ $step }}" data-spacing="{{ $minDifference ?? max(0,(int)$minStepsBetweenThumbs)*$step }}"
            @if($maxDifference !== null) data-max-difference="{{ $maxDifference }}" @endif
            @if ($formatValue) data-format="{{ $formatValue }}" @endif
            @if ($inverted) data-inverted @endif @if ($preserveThumbOrder) data-preserve-order @endif
            @if ($disabled) data-disabled @endif @if ($readOnly) data-readonly @endif
            @if ($range) role="group" @if ($labelId) aria-labelledby="{{ $labelId }}" @endif @endif
            x-on:pointerdown="start($event)" x-on:pointermove="slide($event)" x-on:pointerup="end($event)"
            x-on:lostpointercapture="end($event)" x-on:pointercancel="end($event)"
            {{ $field->attributes->except(['name','aria-labelledby','aria-describedby','aria-invalid','autofocus',...($range ? [] : ['aria-label'])])
                ->whereDoesntStartWith($bindings)->class(['ddga-slider','ddga-slider--error'=>$field->invalid]) }}>
            <div data-slot="slider-track" class="ddga-slider__track">
                <span data-slot="slider-range" class="ddga-slider__range" x-bind:style="endStyle()"></span>
            </div>
            @foreach ($values as $i => $amount)
                <input data-slot="slider-thumb" type="range" class="dga-slider-input"
                    @if ($form) form="{{ $form }}" @endif aria-orientation="{{ $orientation }}"
                    @if ($field->invalid) aria-invalid="true" @endif
                    @if ($formatValue) x-bind:aria-valuetext="format(values[{{ $i }}])" @endif
                    @if ($inputName) name="{{ $inputName }}" @endif value="{{ $amount }}" min="{{ $min }}" max="{{ $max }}" step="{{ $nativeStep }}"
                    @if (!$range && $labelId) aria-labelledby="{{ $labelId }}"
                    @else aria-label="{{ $range ? ($thumbLabels[$i] ?? ($i === 0 ? __('dga::ui.minimum') : ($loop->last ? __('dga::ui.maximum') : __('dga::ui.value').' '.($i+1)))) : ($attributes->get('aria-label') ?? __('dga::ui.value')) }}" @endif
                    @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
                    @if ($preserveThumbOrder && $range) x-bind:aria-valuemin="lower({{ $i }})" x-bind:aria-valuemax="upper({{ $i }})" @endif
                    @if ($readOnly) aria-readonly="true" @endif
                    @if ($loop->first && $attributes->get('autofocus')) autofocus @endif
                    x-bind:value="values[{{ $i }}]" x-on:input="nativeChange($el,{{ $i }})"
                    x-on:keydown="keyboard($event,{{ $i }})" @disabled($disabled)>
            @endforeach
        </div>
        @if ($showValue)<span class="ddga-slider__value" aria-hidden="true" x-text="values.map(v=>format(v)).join(' – ')"></span>@endif
    </div>
    @includeWhen(filled($field->message), 'dga::partials.message')
</div>
