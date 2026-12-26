<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use FilamentDga\Concerns\HasDgaItems;
use Illuminate\Contracts\Support\Htmlable;

class DgaFooter extends DgaComponent
{
    use HasDgaItems;

    protected const string COMPONENT = 'footer';

    public function caption(string|Htmlable|Closure $caption): static
    {
        return $this->dga(['caption' => $caption]);
    }

    public function background(string|Closure $background): static
    {
        return $this->dga(['background' => $background]);
    }
}
