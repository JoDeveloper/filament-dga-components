<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use FilamentDga\Concerns\HasDgaItems;

class DgaList extends DgaComponent
{
    use HasDgaItems;

    protected const string COMPONENT = 'list';

    public function tone(string|Closure $tone): static
    {
        return $this->dga(['tone' => $tone]);
    }
}
