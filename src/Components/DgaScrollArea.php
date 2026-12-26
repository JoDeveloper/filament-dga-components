<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;

class DgaScrollArea extends DgaComponent
{
    protected const string COMPONENT = 'scroll-area';

    public function orientation(string|Closure $orientation): static
    {
        return $this->dga(['orientation' => $orientation]);
    }

    public function height(int|float|Closure $height): static
    {
        return $this->dga(['height' => $height]);
    }

    public function scrollHideDelay(int|Closure $milliseconds): static
    {
        return $this->dga(['scrollHideDelay' => $milliseconds]);
    }

    /** @param array<string, mixed>|Closure $attributes */
    public function viewportProps(array|Closure $attributes): static
    {
        return $this->dga(['viewportProps' => $attributes]);
    }

    public function type(string|Closure $type): static
    {
        return $this->dga(['type' => $type]);
    }
}
