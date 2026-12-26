<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use FilamentDga\Concerns\HasDgaItems;

class DgaMenubar extends DgaComponent
{
    use HasDgaItems;

    protected const string COMPONENT = 'menubar';

    public function loop(bool|Closure $condition = true): static
    {
        return $this->dga(['loop' => $condition]);
    }
}
