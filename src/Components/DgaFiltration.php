<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use FilamentDga\Concerns\HasDgaItems;
use Illuminate\Contracts\Support\Htmlable;

class DgaFiltration extends DgaComponent
{
    use HasDgaItems;

    protected const string COMPONENT = 'filtration';

    public function trigger(string|Htmlable|Closure $trigger): static
    {
        return $this->dga(['trigger' => $trigger]);
    }

    public function overlay(bool|Closure $condition = true): static
    {
        return $this->dga(['overlay' => $condition]);
    }

    public function open(bool|Closure $condition = true): static
    {
        return $this->dga(['open' => $condition]);
    }

    /** @param array<array-key,mixed>|Closure $options */
    public function options(array|Closure $options): static
    {
        return $this->dga(['options' => $options]);
    }

    public function multiple(bool|Closure $condition = true): static
    {
        return $this->dga(['multiple' => $condition]);
    }

    public function searchable(bool|Closure $condition = true): static
    {
        return $this->dga(['searchable' => $condition]);
    }

    public function closeOnApply(bool|Closure $condition = true): static
    {
        return $this->dga(['closeOnApply' => $condition]);
    }
}
