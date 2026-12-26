<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use Illuminate\Contracts\Support\Htmlable;

class DgaAvatar extends DgaComponent
{
    protected const string COMPONENT = 'avatar';

    public function src(string|Closure $src): static
    {
        return $this->dga(['src' => $src]);
    }

    public function alt(string|Closure $alt): static
    {
        return $this->dga(['alt' => $alt]);
    }

    public function fallback(string|Htmlable|Closure $fallback): static
    {
        return $this->dga(['fallback' => $fallback]);
    }

    public function shape(string|Closure $shape): static
    {
        return $this->dga(['shape' => $shape]);
    }

    public function status(string|Closure $status): static
    {
        return $this->dga(['status' => $status]);
    }

    public function statusLabel(string|Closure $statusLabel): static
    {
        return $this->dga(['statusLabel' => $statusLabel]);
    }

    public function border(bool|Closure $condition = true): static
    {
        return $this->dga(['border' => $condition]);
    }

    public function colorScheme(string|Closure $colorScheme): static
    {
        return $this->dga(['colorScheme' => $colorScheme]);
    }
}
