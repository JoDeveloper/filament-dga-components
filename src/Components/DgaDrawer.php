<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;

class DgaDrawer extends DgaModal
{
    protected const string COMPONENT = 'drawer';

    public function side(string|Closure $side): static
    {
        return $this->dga(['side' => $side]);
    }
}
