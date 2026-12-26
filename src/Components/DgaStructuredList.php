<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;

class DgaStructuredList extends DgaTable
{
    protected const string COMPONENT = 'structured-list';

    public function compact(bool|Closure $condition = true): static
    {
        return $this->dga(['compact' => $condition]);
    }

    public function rowDivider(bool|Closure $condition = true): static
    {
        return $this->dga(['rowDivider' => $condition]);
    }

    public function colDivider(bool|Closure $condition = true): static
    {
        return $this->dga(['colDivider' => $condition]);
    }
}
