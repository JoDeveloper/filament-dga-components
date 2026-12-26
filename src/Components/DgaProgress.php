<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use Illuminate\Contracts\Support\Htmlable;

class DgaProgress extends DgaComponent
{
    protected const string COMPONENT = 'progress';

    public function value(int|float|Closure $value): static
    {
        return $this->dga(['value' => $value]);
    }

    public function max(int|float|Closure $max): static
    {
        return $this->dga(['max' => $max]);
    }

    public function progressState(string|Closure $state): static
    {
        return $this->dga(['state' => $state]);
    }

    public function helperText(string|Htmlable|Closure $helperText): static
    {
        return $this->dga(['helperText' => $helperText]);
    }

    public function showValue(bool|Closure $condition = true): static
    {
        return $this->dga(['showValue' => $condition]);
    }

    public function description(string|Htmlable|Closure $description): static
    {
        return $this->dga(['description' => $description]);
    }

    public function segments(int|Closure $segments): static
    {
        return $this->dga(['segments' => $segments]);
    }

    public function circular(bool|Closure $condition = true): static
    {
        return $this->dga(['circular' => $condition]);
    }

    public function valueLabel(string|Closure $value): static
    {
        return $this->dga(['getValueLabel' => $value]);
    }
}
