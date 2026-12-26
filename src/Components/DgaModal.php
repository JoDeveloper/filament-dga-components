<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use FilamentDga\Concerns\HasDgaHeading;
use FilamentDga\Concerns\HasModalBehavior;
use Illuminate\Contracts\Support\Htmlable;

class DgaModal extends DgaComponent
{
    use HasDgaHeading;
    use HasModalBehavior;

    protected const string COMPONENT = 'modal';

    public function trigger(string|Htmlable|Closure|false $trigger): static
    {
        return $this->dga(['trigger' => $trigger]);
    }

    public function footer(string|Htmlable|Closure $footer): static
    {
        return $this->dga(['footer' => $footer]);
    }

    public function dismissible(bool|Closure $condition = true): static
    {
        return $this->dga(['dismissible' => $condition]);
    }

    public function showCloseButton(bool|Closure $condition = true): static
    {
        return $this->dga(['showCloseButton' => $condition]);
    }

    public function icon(string|Htmlable|Closure $icon): static
    {
        return $this->dga(['icon' => $icon]);
    }
}
