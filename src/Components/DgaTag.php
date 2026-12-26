<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use Illuminate\Contracts\Support\Htmlable;

class DgaTag extends DgaComponent
{
    protected const string COMPONENT = 'tag';

    public function success(): static
    {
        return $this->variant('success-subtle');
    }

    public function shape(string|Closure $shape): static
    {
        return $this->dga(['shape' => $shape]);
    }

    public function outlined(bool|Closure $condition = true): static
    {
        return $this->dga(['outlined' => $condition]);
    }

    public function dismissible(bool|Closure $condition = true): static
    {
        return $this->dga(['dismissible' => $condition]);
    }

    public function color(string|Closure $color): static
    {
        return $this->dga(['color' => $color]);
    }

    public function startIcon(string|Htmlable|Closure $startIcon): static
    {
        return $this->dga(['startIcon' => $startIcon]);
    }

    public function endIcon(string|Htmlable|Closure $endIcon): static
    {
        return $this->dga(['endIcon' => $endIcon]);
    }
}
