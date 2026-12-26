<?php

declare(strict_types=1);

namespace FilamentDga\Support;

use Illuminate\View\ComponentAttributeBag;

/** The same label, description and validation contract for each standalone control. */
final readonly class FieldState
{
    public string $id;

    public bool $invalid;

    public mixed $message;

    public string $messageKind;

    public ComponentAttributeBag $attributes;

    public function __construct(
        public string $kind,
        ComponentAttributeBag $attributes,
        ?string $id,
        ?string $name,
        bool $error,
        mixed $errorMessage,
        mixed $helperText,
        mixed $errors,
    ) {
        $this->id = Dga::id($id ?? $attributes->get('id'));
        $binding = $attributes->whereStartsWith('wire:model')->first();
        $model = $binding ?? $name;
        // Livewire falls back to id when diffing siblings. The auto-generated
        // id changes after a render. Keep the same input node, selection and
        // upload callbacks attached through validation and unrelated morphs.
        if ($binding && ! $attributes->has('wire:key')) {
            $attributes = $attributes->merge(['wire:key' => 'dga-'.$kind.'-'.$binding]);
        }
        $errorMessage ??= $model && $errors ? $errors->first($model) : null;
        $hasErrorMessage = filled($errorMessage);
        $this->invalid = $error || $hasErrorMessage;
        $this->message = $hasErrorMessage ? $errorMessage : $helperText;
        $this->messageKind = $hasErrorMessage ? 'error' : 'helper';
        $description = trim(implode(' ', [
            $attributes->get('aria-describedby'),
            filled($this->message) ? $this->id.'-'.$this->messageKind : null,
        ]));
        $this->attributes = $attributes->except(['id', 'aria-describedby'])->merge([
            'id' => $this->id,
            'name' => $name,
            'aria-invalid' => $this->invalid ? 'true' : null,
            'aria-describedby' => $description ?: null,
        ]);
    }

    /**
     * @param  iterable<array-key,mixed>  $options
     * @return list<array<string,mixed>>
     */
    public static function options(iterable $options): array
    {
        $result = [];
        foreach ($options as $key => $item) {
            $option = is_array($item) ? $item : ['label' => $item];
            $result[] = $option + ['value' => $key, 'label' => $key, 'disabled' => false];
        }

        return $result;
    }
}
