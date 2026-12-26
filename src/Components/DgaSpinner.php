<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;

class DgaSpinner extends DgaComponent
{
    protected const string COMPONENT = 'spinner';

    public function tone(string|Closure $tone): static
    {
        return $this->dga(['tone' => $tone]);
    }

    public function accessibleLabel(string|Closure $label): static
    {
        return $this->extraAttributes(static fn (self $component): array => [
            'aria-label' => $component->evaluate($label),
        ], merge: true);
    }
}
