<?php

declare(strict_types=1);

namespace FilamentDga\Concerns;

trait StylesNativeField
{
    use StylesNativeComponent;

    /** @return array<array-key,mixed> */
    public function getExtraFieldWrapperAttributes(): array
    {
        return $this->withDgaAttributes(parent::getExtraFieldWrapperAttributes());
    }

    protected function configureDgaProperty(string $name, mixed $value): void
    {
        // Map only the common public field options. Never call arbitrary methods from a property name.
        $method = match ($name) {
            'id', 'label', 'helperText', 'disabled', 'required', 'placeholder', 'readOnly', 'options',
            'searchable', 'multiple', 'autofocus', 'searchPlaceholder', 'maxLength', 'minLength', 'length', 'rows', 'step',
            'maxFiles', 'maxSize', 'acceptedFileTypes', 'minDate', 'maxDate' => $name,
            'value', 'defaultValue', 'checked', 'defaultChecked', 'pressed', 'defaultPressed' => 'default',
            'autoFocus' => 'autofocus',
            'minValue' => static::COMPONENT === 'date-picker' ? 'minDate' : null,
            'maxValue' => static::COMPONENT === 'date-picker' ? 'maxDate' : null,
            'showValue' => 'tooltips',
            'emptyMessage' => 'noSearchResultsMessage',
            'delimiters' => 'splitKeys',
            'leadingIcon' => 'prefixIcon',
            'type' => static::COMPONENT === 'text-input' ? 'type' : null,
            'max' => 'maxValue',
            'min' => 'minValue',
            'startAdornment' => 'prefix',
            'endAdornment' => 'suffix',
            default => null,
        };
        if ($method && method_exists($this, $method)) {
            $this->{$method}($value);
        }
    }
}
