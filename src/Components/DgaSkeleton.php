<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;

class DgaSkeleton extends DgaComponent
{
    protected const string COMPONENT = 'skeleton';

    public function shape(string|Closure $shape): static
    {
        return $this->dga(['shape' => $shape]);
    }

    public function animation(string|Closure $animation): static
    {
        return $this->dga(['animation' => $animation]);
    }

    public function width(int|float|string|Closure $width): static
    {
        return $this->dga(['width' => $width]);
    }

    public function height(int|float|string|Closure $height): static
    {
        return $this->dga(['height' => $height]);
    }
}
