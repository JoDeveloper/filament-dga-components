<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use FilamentDga\Concerns\HasDgaItems;

class DgaAvatarGroup extends DgaComponent
{
    use HasDgaItems;

    protected const string COMPONENT = 'avatar-group';

    public function max(int|Closure $max): static
    {
        return $this->dga(['max' => $max]);
    }

    public function shape(string|Closure $shape): static
    {
        return $this->dga(['shape' => $shape]);
    }
}
