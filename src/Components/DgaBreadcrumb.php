<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use FilamentDga\Concerns\HasDgaItems;
use Illuminate\Contracts\Support\Htmlable;

class DgaBreadcrumb extends DgaComponent
{
    use HasDgaItems;

    protected const string COMPONENT = 'breadcrumb';

    public function breadcrumbSeparator(string|Htmlable|Closure $separator): static
    {
        return $this->dga(['separator' => $separator]);
    }
}
