@props([
    'id' => null, 'name' => null, 'label' => null, 'helperText' => null, 'helperIcon' => null,
    'error' => false, 'errorMessage' => null, 'size' => 'lg', 'variant' => 'default',
    'startAdornment' => null, 'endAdornment' => null, 'type' => 'text', 'value' => null,
    'required' => false, 'disabled' => false, 'readOnly' => false, 'placeholder' => null,
])
@php($field = new \FilamentDga\Support\FieldState('text-input', $attributes, $id, $name, $error, $errorMessage, $helperText, $errors ?? null))
<div class="dga ddga-field" data-slot="text-input-field">
    @includeWhen(filled($label), 'dga::partials.label')
    <div class="ddga-text-input ddga-text-input--{{ $size }} ddga-text-input--{{ $variant }} {{ $field->invalid ? 'ddga-text-input--error' : '' }} {{ $attributes->get('class') }}" data-slot="text-input-control">
        @if (filled($startAdornment))
            <span class="ddga-text-input__adornment ddga-text-input__adornment--start" data-slot="text-input-adornment">{{ $startAdornment }}</span>
        @endif
        <input {{ $field->attributes->except('class')->merge(compact('type','value','placeholder')) }}
            data-slot="text-input" class="ddga-text-input__field" @required($required) @disabled($disabled) @readonly($readOnly)>
        @if (filled($endAdornment))
            <span class="ddga-text-input__adornment ddga-text-input__adornment--end" data-slot="text-input-adornment">{{ $endAdornment }}</span>
        @endif
    </div>
    @includeWhen(filled($field->message), 'dga::partials.message')
</div>
