@props([
    'id' => null, 'name' => null, 'label' => null, 'helperText' => null, 'helperIcon' => null, 'leadingIcon' => null,
    'error' => false, 'errorMessage' => null, 'required' => false, 'disabled' => false, 'readOnly' => false,
    'size' => 'md', 'variant' => 'default', 'options' => [], 'multiple' => false, 'value' => null, 'defaultValue' => null,
    'open' => null, 'defaultOpen' => false, 'emptyOption' => null, 'placeholder' => null, 'searchable' => false,
    'emptyMessage' => null, 'searchPlaceholder' => null, 'form' => null, 'autoComplete' => null,
])
@include('dga::partials.choices', ['kind' => 'select'])
