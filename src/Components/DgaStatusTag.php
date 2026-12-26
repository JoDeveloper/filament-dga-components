<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;

class DgaStatusTag extends DgaComponent
{
    protected const string COMPONENT = 'status-tag';

    public function tone(string|Closure $tone): static
    {
        return $this->dga(['tone' => $tone]);
    }

    public function status(string|Closure $status): static
    {
        return $this->dga(['status' => $status]);
    }

    public function success(): static
    {
        return $this->tone('success');
    }
}
