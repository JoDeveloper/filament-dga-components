@props(['id' => null, 'name' => null, 'label' => null, 'helperText' => null, 'helperIcon' => null, 'error' => false, 'errorMessage' => null, 'required' => false])
@php($field = new \FilamentDga\Support\FieldState('field', $attributes, $id, $name, $error, $errorMessage, $helperText, $errors ?? null))
<div {{ $attributes->class('dga ddga-field') }} data-slot="field"
    x-data x-init="const c = $refs.control.querySelector('input,select,textarea,button'); if (c) {
        c.id = @js($field->id);
        if (@js((bool)$required)) c.required = true;
        if (@js($field->invalid)) c.setAttribute('aria-invalid','true');
        const described = @js($field->attributes->get('aria-describedby'));
        if (described) c.setAttribute('aria-describedby', [described, c.getAttribute('aria-describedby')].filter(Boolean).join(' ')) }">
    @includeWhen(filled($label), 'dga::partials.label')
    <div class="dga-contents" x-ref="control">{{ $slot }}</div>
    @includeWhen(filled($field->message), 'dga::partials.message')
</div>
