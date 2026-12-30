@php
    $options = \FilamentDga\Support\FullModePicker::options($field);
    $disabled = $field->isDisabled();
    $readOnly = $field->isReadOnly();
    $input = $field->getExtraInputAttributeBag()
        ->merge($field->getExtraTriggerAttributes())
        ->merge($field->getAccessibilityAttributes(), escape: false)
        ->merge([
            'placeholder' => $field->getPlaceholder(),
            'autofocus' => $field->isAutofocused(),
            'aria-required' => $field->isRequired() ? 'true' : null,
        ]);
    $binding = $field->getExtraAlpineAttributeBag()->merge([
        $field->applyStateBindingModifiers('wire:model') => $field->getStatePath(),
        'wire:key' => $field->getLivewireKey().'.picker.'.md5(serialize([$options, $disabled, $readOnly])),
    ]);
@endphp
<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <x-filament::input.wrapper
        :disabled="$disabled" :valid="!$field->hasValidationError()"
        :prefix="$field->getPrefixLabel()" :prefix-icon="$field->getPrefixIcon()" :prefix-icon-color="$field->getPrefixIconColor()"
        :prefix-actions="$field->getPrefixActions()" :inline-prefix="$field->isPrefixInline()"
        :suffix="$field->getSuffixLabel()" :suffix-icon="$field->getSuffixIcon()" :suffix-icon-color="$field->getSuffixIconColor()"
        :suffix-actions="$field->getSuffixActions()" :inline-suffix="$field->isSuffixInline()"
        :attributes="$field->getExtraAttributeBag()"
        x-on:focus-input.stop="$el.querySelector('input')?.focus()"
    >
        @include('dga::partials.date-time-picker', [
            'id' => $field->getId(),
            'label' => strip_tags((string) $field->getLabel()),
            // Livewire supplies the initial value via x-modelable. A stable x-data
            // expression preserves the selected calendar across Livewire morphs.
            'value' => null,
        ])
    </x-filament::input.wrapper>
</x-dynamic-component>
