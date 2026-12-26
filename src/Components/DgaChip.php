<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use Illuminate\Contracts\Support\Htmlable;

class DgaChip extends DgaComponent
{
    protected const string COMPONENT = 'chip';

    public function selected(bool|Closure $condition = true): static
    {
        return $this->dga(['selected' => $condition]);
    }

    public function rounded(bool|Closure $condition = true): static
    {
        return $this->dga(['rounded' => $condition]);
    }

    public function onColor(bool|Closure $condition = true): static
    {
        return $this->dga(['onColor' => $condition]);
    }

    public function leadingIcon(string|Htmlable|Closure $leadingIcon): static
    {
        return $this->dga(['leadingIcon' => $leadingIcon]);
    }

    public function trailingIcon(string|Htmlable|Closure $trailingIcon): static
    {
        return $this->dga(['trailingIcon' => $trailingIcon]);
    }
}
