<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use FilamentDga\Concerns\HasModalBehavior;
use Illuminate\Contracts\Support\Htmlable;

class DgaPopover extends DgaComponent
{
    use HasModalBehavior;

    protected const string COMPONENT = 'popover';

    public function trigger(string|Htmlable|Closure $trigger): static
    {
        return $this->dga(['trigger' => $trigger]);
    }

    public function side(string|Closure $side): static
    {
        return $this->dga(['side' => $side]);
    }

    public function text(string|Htmlable|Closure $text): static
    {
        return $this->dga(['text' => $text]);
    }

    public function title(string|Htmlable|Closure $title): static
    {
        return $this->dga(['title' => $title]);
    }

    public function align(string|Closure $align): static
    {
        return $this->dga(['align' => $align]);
    }

    public function arrow(bool|Closure $condition = true): static
    {
        return $this->dga(['arrow' => $condition]);
    }
}
