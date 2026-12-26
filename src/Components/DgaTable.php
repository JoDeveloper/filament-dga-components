<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use Illuminate\Contracts\Support\Htmlable;

class DgaTable extends DgaComponent
{
    protected const string COMPONENT = 'table';

    /** @param array<string,string|array<string,mixed>>|Closure $columns */
    public function tableColumns(array|Closure $columns): static
    {
        return $this->dga(['columns' => $columns]);
    }

    /** @param array<array-key,array<string,mixed>>|Closure $rows */
    public function rows(array|Closure $rows): static
    {
        return $this->dga(['rows' => $rows]);
    }

    public function caption(string|Htmlable|Closure $caption): static
    {
        return $this->dga(['caption' => $caption]);
    }

    public function striped(bool|Closure $condition = true): static
    {
        return $this->dga(['striped' => $condition]);
    }

    public function contained(bool|Closure $condition = true): static
    {
        return $this->dga(['contained' => $condition]);
    }

    public function stickyHeader(bool|Closure $condition = true): static
    {
        return $this->dga(['stickyHeader' => $condition]);
    }

    public function selectable(bool|Closure $condition = true): static
    {
        return $this->dga(['selectable' => $condition]);
    }

    /** @param array<array-key,mixed>|Closure $selected */
    public function selected(array|Closure $selected): static
    {
        return $this->dga(['selected' => $selected]);
    }

    public function maxHeight(int|string|Closure $maxHeight): static
    {
        return $this->dga(['maxHeight' => $maxHeight]);
    }

    public function emptyMessage(string|Closure $emptyMessage): static
    {
        return $this->dga(['emptyMessage' => $emptyMessage]);
    }
}
