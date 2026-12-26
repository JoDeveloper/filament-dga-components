<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use Illuminate\Contracts\Support\Htmlable;

class DgaTooltip extends DgaComponent
{
    protected const string COMPONENT = 'tooltip';

    public function trigger(string|Htmlable|Closure $trigger): static
    {
        return $this->dga(['trigger' => $trigger]);
    }

    public function text(string|Htmlable|Closure $text): static
    {
        return $this->dga(['text' => $text]);
    }

    public function side(string|Closure $side): static
    {
        return $this->dga(['side' => $side]);
    }

    public function open(bool|Closure $condition = true): static
    {
        return $this->dga(['open' => $condition]);
    }

    public function delayDuration(int|Closure $delayDuration): static
    {
        return $this->dga(['delayDuration' => $delayDuration]);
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

    public function disableHoverableContent(bool|Closure $value = true): static
    {
        return $this->dga(['disableHoverableContent' => $value]);
    }
}
