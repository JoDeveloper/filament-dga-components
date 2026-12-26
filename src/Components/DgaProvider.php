<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;

class DgaProvider extends DgaComponent
{
    protected const string COMPONENT = 'dga-provider';

    public function dir(string|Closure $dir): static
    {
        return $this->dga(['dir' => $dir]);
    }

    public function locale(string|Closure $locale): static
    {
        return $this->dga(['locale' => $locale]);
    }

    public function mode(string|Closure $mode): static
    {
        return $this->dga(['mode' => $mode]);
    }

    /** @param string|array<array-key,mixed>|Closure $theme */
    public function theme(string|array|Closure $theme): static
    {
        return $this->dga(['theme' => $theme]);
    }
}
