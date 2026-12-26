<?php

declare(strict_types=1);

namespace FilamentDga\Concerns;

use Closure;

trait HasDgaItems
{
    /** @param array<array-key,mixed>|Closure $items */
    public function items(array|Closure $items): static
    {
        return $this->dga(['items' => $items]);
    }
}
