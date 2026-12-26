@props([
    'id' => null, 'name' => null, 'label' => null, 'helperText' => null, 'helperIcon' => null, 'placeholder' => null,
    'error' => false, 'errorMessage' => null, 'variant' => 'default', 'resize' => 'vertical', 'value' => null,
    'required' => false, 'disabled' => false, 'readOnly' => false, 'rows' => 3,
])
@php($field = new \FilamentDga\Support\FieldState('textarea', $attributes, $id, $name, $error, $errorMessage, $helperText, $errors ?? null))
<div class="dga ddga-field" data-slot="textarea-field">
    @includeWhen(filled($label), 'dga::partials.label')
    <div data-slot="textarea-control" class="ddga-textarea ddga-textarea--{{ $variant }} {{ $field->invalid ? 'ddga-textarea--error' : '' }} {{ $attributes->get('class') }}">
        <textarea {{ $field->attributes->except('class')->merge(compact('placeholder','rows')) }} data-slot="textarea"
            class="ddga-textarea__field ddga-textarea__field--resize-{{ $resize === 'none' ? 'none' : 'vertical' }}"
            @required($required) @disabled($disabled) @readonly($readOnly)>{{ $value ?? $slot }}</textarea>
    </div>
    @includeWhen(filled($field->message), 'dga::partials.message')
</div>
