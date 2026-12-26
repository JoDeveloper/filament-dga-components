<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use Illuminate\Contracts\Support\Htmlable;

class DgaNotification extends DgaComponent
{
    protected const string COMPONENT = 'notification';

    public function type(string|Closure $type): static
    {
        return $this->dga(['type' => $type]);
    }

    public function lead(string|Htmlable|Closure $lead): static
    {
        return $this->dga(['lead' => $lead]);
    }

    public function icon(string|Htmlable|Closure $icon): static
    {
        return $this->dga(['icon' => $icon]);
    }

    public function open(bool|Closure $condition = true): static
    {
        return $this->dga(['open' => $condition]);
    }

    public function success(): static
    {
        return $this->type('success');
    }

    public function dismissible(bool|Closure $condition = true): static
    {
        return $this->dga(['dismissible' => $condition]);
    }

    public function title(string|Htmlable|Closure $title): static
    {
        return $this->dga(['title' => $title]);
    }

    public function description(string|Htmlable|Closure $description): static
    {
        return $this->dga(['description' => $description]);
    }
}
