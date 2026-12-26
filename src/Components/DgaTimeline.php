<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use FilamentDga\Concerns\HasDgaItems;

class DgaTimeline extends DgaComponent
{
    use HasDgaItems;

    protected const string COMPONENT = 'timeline';

    public function orientation(string|Closure $orientation): static
    {
        return $this->dga(['orientation' => $orientation]);
    }
}
