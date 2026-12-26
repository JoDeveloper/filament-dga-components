<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use FilamentDga\Concerns\HasDgaItems;

class DgaDescriptionList extends DgaComponent
{
    use HasDgaItems;

    protected const string COMPONENT = 'description-list';

    public function orientation(string|Closure $orientation): static
    {
        return $this->dga(['orientation' => $orientation]);
    }

    public function divided(bool|Closure $condition = true): static
    {
        return $this->dga(['divided' => $condition]);
    }
}
