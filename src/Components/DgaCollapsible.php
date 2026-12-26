<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use Illuminate\Contracts\Support\Htmlable;

class DgaCollapsible extends DgaComponent
{
    protected const string COMPONENT = 'collapsible';

    public function trigger(string|Htmlable|Closure $trigger): static
    {
        return $this->dga(['trigger' => $trigger]);
    }

    public function open(bool|Closure $condition = true): static
    {
        return $this->dga(['open' => $condition]);
    }

    public function defaultOpen(bool|Closure $condition = true): static
    {
        return $this->dga(['defaultOpen' => $condition]);
    }
}
