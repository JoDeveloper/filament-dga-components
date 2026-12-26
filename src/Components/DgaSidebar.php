<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use FilamentDga\Concerns\HasDgaItems;
use Illuminate\Contracts\Support\Htmlable;

class DgaSidebar extends DgaComponent
{
    use HasDgaItems;

    protected const string COMPONENT = 'sidebar';

    public function title(string|Htmlable|Closure $title): static
    {
        return $this->dga(['title' => $title]);
    }

    public function side(string|Closure $side): static
    {
        return $this->dga(['side' => $side]);
    }

    public function collapsible(string|Closure $collapsible): static
    {
        return $this->dga(['collapsible' => $collapsible]);
    }

    public function footer(string|Htmlable|Closure $footer): static
    {
        return $this->dga(['footer' => $footer]);
    }

    public function open(bool|Closure $condition = true): static
    {
        return $this->dga(['open' => $condition]);
    }

    public function mobileBreakpoint(int|Closure $mobileBreakpoint): static
    {
        return $this->dga(['mobileBreakpoint' => $mobileBreakpoint]);
    }
}
