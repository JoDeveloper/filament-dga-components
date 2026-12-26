<?php

declare(strict_types=1);

namespace FilamentDga\Concerns;

use Closure;

trait HasModalBehavior
{
    public function modal(bool|Closure $condition = true): static
    {
        return $this->dga(['modal' => $condition]);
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
