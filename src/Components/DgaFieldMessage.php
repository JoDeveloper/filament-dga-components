<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use Illuminate\Contracts\Support\Htmlable;

class DgaFieldMessage extends DgaComponent
{
    protected const string COMPONENT = 'field-message';

    public function message(string|Htmlable|Closure $message): static
    {
        return $this->dga(['message' => $message]);
    }

    public function icon(string|Htmlable|Closure $icon): static
    {
        return $this->dga(['icon' => $icon]);
    }
}
