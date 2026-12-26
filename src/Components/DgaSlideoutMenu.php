<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use FilamentDga\Concerns\HasDgaHeading;
use FilamentDga\Concerns\HasDgaItems;
use FilamentDga\Concerns\HasModalBehavior;
use Illuminate\Contracts\Support\Htmlable;

class DgaSlideoutMenu extends DgaComponent
{
    use HasDgaHeading;
    use HasDgaItems;
    use HasModalBehavior;

    protected const string COMPONENT = 'slideout-menu';

    public function trigger(string|Htmlable|Closure $trigger): static
    {
        return $this->dga(['trigger' => $trigger]);
    }

    public function footer(string|Htmlable|Closure $footer): static
    {
        return $this->dga(['footer' => $footer]);
    }

    public function side(string|Closure $side): static
    {
        return $this->dga(['side' => $side]);
    }

    public function background(string|Closure $background): static
    {
        return $this->dga(['background' => $background]);
    }
}
