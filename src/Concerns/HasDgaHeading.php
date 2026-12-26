<?php

declare(strict_types=1);

namespace FilamentDga\Concerns;

use Closure;
use Illuminate\Contracts\Support\Htmlable;

trait HasDgaHeading
{
    public function title(string|Htmlable|Closure $title): static
    {
        return $this->dga(['title' => $title]);
    }

    public function description(string|Htmlable|Closure $description): static
    {
        return $this->dga(['description' => $description]);
    }
}
