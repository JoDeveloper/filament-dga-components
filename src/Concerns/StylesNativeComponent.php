<?php

declare(strict_types=1);

namespace FilamentDga\Concerns;

use Illuminate\View\ComponentAttributeBag;

trait StylesNativeComponent
{
    use HasDgaProperties;

    /** @param array<array-key,mixed> $attributes
     * @return array<array-key,mixed>
     */
    protected function withDgaAttributes(array $attributes): array
    {
        return (new ComponentAttributeBag($attributes))->merge([
            'class' => 'dga-theme',
            'data-dga-component' => $this->getDgaName(),
            'data-dga-variant' => $this->getDgaProperty('variant'),
            'data-dga-size' => $this->getDgaProperty('size'),
        ])->getAttributes();
    }
}
