<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use FilamentDga\Concerns\HasDgaItems;
use FilamentDga\Concerns\HasModalBehavior;
use Illuminate\Contracts\Support\Htmlable;

class DgaDropdownMenu extends DgaComponent
{
    use HasDgaItems;
    use HasModalBehavior;

    protected const string COMPONENT = 'dropdown-menu';

    public function trigger(string|Htmlable|Closure $trigger): static
    {
        return $this->dga(['trigger' => $trigger]);
    }

    public function align(string|Closure $align): static
    {
        return $this->dga(['align' => $align]);
    }

    public function side(string|Closure $side): static
    {
        return $this->dga(['side' => $side]);
    }

    public function sideOffset(int|Closure $sideOffset): static
    {
        return $this->dga(['sideOffset' => $sideOffset]);
    }

    public function loop(bool|Closure $condition = true): static
    {
        return $this->dga(['loop' => $condition]);
    }
}
