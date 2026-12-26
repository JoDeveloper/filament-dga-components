@props([
    'id' => null, 'name' => null, 'label' => null, 'helperText' => null, 'helperIcon' => null, 'placeholder' => null,
    'error' => false, 'errorMessage' => null, 'size' => 'lg', 'variant' => 'default', 'stepperVariant' => 'solid',
    'min' => null, 'max' => null, 'step' => 1, 'value' => null, 'defaultValue' => null, 'hideControls' => false,
    'incrementLabel' => null, 'decrementLabel' => null, 'required' => false, 'disabled' => false, 'readOnly' => false,
])
@php
    $field = new \FilamentDga\Support\FieldState('number-input', $attributes, $id, $name, $error, $errorMessage, $helperText, $errors ?? null);
    $value ??= $defaultValue;
@endphp
<div class="dga ddga-field" data-slot="number-input-field" x-data="dgaNumber">
    @includeWhen(filled($label), 'dga::partials.label')
    <div data-slot="number-input-control" class="ddga-number-input ddga-number-input--{{ $size }} ddga-number-input--{{ $variant }} {{ $stepperVariant === 'subtle' ? 'ddga-number-input--steppers-subtle' : '' }} {{ $field->invalid ? 'ddga-number-input--error' : '' }} {{ $attributes->get('class') }}">
        @if (!$hideControls)
            <button type="button" tabindex="-1" class="ddga-number-input__step ddga-number-input__step--increment" data-slot="number-input-increment"
                x-on:click="stepBy(1)" x-bind:disabled="locked || atMax" aria-label="{{ $incrementLabel ?? __('dga::ui.increment') }}">{{ \FilamentDga\Support\Dga::glyph('Plus') }}</button>
        @endif
        <input {{ $field->attributes->except('class')->merge(compact('placeholder','min','max','step','value')) }}
            x-ref="input" x-on:input="sync(); $dispatch('dga-change',{value:Number.isFinite($el.valueAsNumber)?$el.valueAsNumber:null})" type="number" dir="ltr" data-slot="number-input" class="ddga-number-input__field"
            @required($required) @disabled($disabled) @readonly($readOnly)>
        @if (!$hideControls)
            <button type="button" tabindex="-1" class="ddga-number-input__step ddga-number-input__step--decrement" data-slot="number-input-decrement"
                x-on:click="stepBy(-1)" x-bind:disabled="locked || atMin" aria-label="{{ $decrementLabel ?? __('dga::ui.decrement') }}">{{ \FilamentDga\Support\Dga::glyph('Minus') }}</button>
        @endif
    </div>
    @includeWhen(filled($field->message), 'dga::partials.message')
</div>
