<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use FilamentDga\Concerns\HasDgaItems;

class DgaAccordion extends DgaComponent
{
    use HasDgaItems;

    protected const string COMPONENT = 'accordion';

    public function multiple(bool|Closure $condition = true): static
    {
        return $this->dga(['type' => static fn (self $component): string => $component->evaluate($condition) ? 'multiple' : 'single']);
    }

    public function collapsible(bool|Closure $condition = true): static
    {
        return $this->dga(['collapsible' => $condition]);
    }

    /** @param string|array<int,string>|Closure $value */
    public function defaultValue(string|array|Closure $value): static
    {
        return $this->dga(['defaultValue' => $value]);
    }

    public function flush(bool|Closure $condition = true): static
    {
        return $this->dga(['flush' => $condition]);
    }

    public function iconAlign(string|Closure $iconAlign): static
    {
        return $this->dga(['iconAlign' => $iconAlign]);
    }

    public function orientation(string|Closure $value): static
    {
        return $this->dga(['orientation' => $value]);
    }
}
