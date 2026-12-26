<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use Illuminate\Contracts\Support\Htmlable;

class DgaLogoPlaceholder extends DgaComponent
{
    protected const string COMPONENT = 'logo-placeholder';

    public function layout(string|Closure $layout): static
    {
        return $this->dga(['layout' => $layout]);
    }

    public function mark(string|Htmlable|Closure $mark): static
    {
        return $this->dga(['mark' => $mark]);
    }
}
