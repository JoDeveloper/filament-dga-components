<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;

class DgaDivider extends DgaComponent
{
    protected const string COMPONENT = 'divider';

    public function orientation(string|Closure $orientation): static
    {
        return $this->dga(['orientation' => $orientation]);
    }

    public function tone(string|Closure $tone): static
    {
        return $this->dga(['tone' => $tone]);
    }

    public function decorative(bool|Closure $condition = true): static
    {
        return $this->dga(['decorative' => $condition]);
    }

    public function labelPosition(string|Closure $labelPosition): static
    {
        return $this->dga(['labelPosition' => $labelPosition]);
    }
}
