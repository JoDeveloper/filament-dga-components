<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use FilamentDga\Concerns\HasDgaItems;

class DgaSecondNavHeader extends DgaComponent
{
    use HasDgaItems;

    protected const string COMPONENT = 'second-nav-header';

    public function fullWidth(bool|Closure $condition = true): static
    {
        return $this->dga(['fullWidth' => $condition]);
    }

    public function background(string|Closure $background): static
    {
        return $this->dga(['background' => $background]);
    }

    public function divider(bool|Closure $condition = true): static
    {
        return $this->dga(['divider' => $condition]);
    }
}
