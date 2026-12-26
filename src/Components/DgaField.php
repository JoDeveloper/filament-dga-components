<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use Illuminate\Contracts\Support\Htmlable;

class DgaField extends DgaComponent
{
    protected const string COMPONENT = 'field';

    public function required(bool|Closure $condition = true): static
    {
        return $this->dga(['required' => $condition]);
    }

    public function helperText(string|Htmlable|Closure $helperText): static
    {
        return $this->dga(['helperText' => $helperText]);
    }

    public function errorMessage(string|Htmlable|Closure $errorMessage): static
    {
        return $this->dga(['errorMessage' => $errorMessage]);
    }

    public function error(bool|Closure $condition = true): static
    {
        return $this->dga(['error' => $condition]);
    }

    public function helperIcon(string|Htmlable|Closure $helperIcon): static
    {
        return $this->dga(['helperIcon' => $helperIcon]);
    }
}
