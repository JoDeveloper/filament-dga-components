<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;

class DgaAspectRatio extends DgaComponent
{
    protected const string COMPONENT = 'aspect-ratio';

    public function ratio(int|float|string|Closure $ratio): static
    {
        return $this->dga(['ratio' => $ratio]);
    }
}
