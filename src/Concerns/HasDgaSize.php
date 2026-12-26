<?php

declare(strict_types=1);

namespace FilamentDga\Concerns;

use Closure;

trait HasDgaSize
{
    public function size(string|Closure $size): static
    {
        return $this->dga(['size' => $size]);
    }
}
