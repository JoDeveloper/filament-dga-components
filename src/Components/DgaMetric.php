<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use Illuminate\Contracts\Support\Htmlable;

class DgaMetric extends DgaComponent
{
    protected const string COMPONENT = 'metric';

    public function value(string|int|float|Htmlable|Closure $value): static
    {
        return $this->dga(['value' => $value]);
    }

    public function change(string|int|float|Htmlable|Closure $change): static
    {
        return $this->dga(['change' => $change]);
    }

    public function trend(string|Closure $trend): static
    {
        return $this->dga(['trend' => $trend]);
    }

    public function layout(string|Closure $layout): static
    {
        return $this->dga(['layout' => $layout]);
    }

    public function changeLabel(string|Htmlable|Closure $changeLabel): static
    {
        return $this->dga(['changeLabel' => $changeLabel]);
    }

    public function footer(string|Htmlable|Closure $footer): static
    {
        return $this->dga(['footer' => $footer]);
    }

    /** @param array<array-key,mixed>|Closure $data */
    public function data(array|Closure $data): static
    {
        return $this->dga(['data' => $data]);
    }

    public function changeType(string|Closure $changeType): static
    {
        return $this->dga(['changeType' => $changeType]);
    }

    public function icon(string|Htmlable|Closure $icon): static
    {
        return $this->dga(['icon' => $icon]);
    }
}
