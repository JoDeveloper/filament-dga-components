<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use FilamentDga\Concerns\HasDgaItems;
use Illuminate\Contracts\Support\Htmlable;

class DgaHeader extends DgaComponent
{
    use HasDgaItems;

    protected const string COMPONENT = 'header';

    public function title(string|Htmlable|Closure $title): static
    {
        return $this->dga(['title' => $title]);
    }

    public function fullWidth(bool|Closure $condition = true): static
    {
        return $this->dga(['fullWidth' => $condition]);
    }

    public function brand(string|Htmlable|Closure $brand): static
    {
        return $this->dga(['brand' => $brand]);
    }

    public function href(string|Closure $href): static
    {
        return $this->dga(['href' => $href]);
    }

    public function background(string|Closure $background): static
    {
        return $this->dga(['background' => $background]);
    }
}
