<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use Illuminate\Contracts\Support\Htmlable;

class DgaDigitalStamp extends DgaComponent
{
    protected const string COMPONENT = 'digital-stamp';

    public function extension(string|Closure $extension): static
    {
        return $this->dga(['extension' => $extension]);
    }

    public function registrationNumber(string|Closure $registrationNumber): static
    {
        return $this->dga(['registrationNumber' => $registrationNumber]);
    }

    public function registrationHref(string|Closure $registrationHref): static
    {
        return $this->dga(['registrationHref' => $registrationHref]);
    }

    public function statement(string|Htmlable|Closure $statement): static
    {
        return $this->dga(['statement' => $statement]);
    }

    public function triggerLabel(string|Closure $triggerLabel): static
    {
        return $this->dga(['triggerLabel' => $triggerLabel]);
    }

    public function open(bool|Closure $condition = true): static
    {
        return $this->dga(['open' => $condition]);
    }
}
