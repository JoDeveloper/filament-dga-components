<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use FilamentDga\Concerns\HasDgaItems;

class DgaProgressIndicator extends DgaComponent
{
    use HasDgaItems;

    protected const string COMPONENT = 'progress-indicator';

    public function current(int|Closure $current): static
    {
        return $this->dga(['current' => $current]);
    }

    public function appearance(string|Closure $appearance): static
    {
        return $this->dga(['appearance' => $appearance]);
    }

    public function orientation(string|Closure $orientation): static
    {
        return $this->dga(['orientation' => $orientation]);
    }
}
