<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use Illuminate\Contracts\Support\Htmlable;

class DgaQuote extends DgaComponent
{
    protected const string COMPONENT = 'quote';

    public function quoteTitle(string|Htmlable|Closure $quoteTitle): static
    {
        return $this->dga(['quoteTitle' => $quoteTitle]);
    }

    public function author(string|Htmlable|Closure $author): static
    {
        return $this->dga(['author' => $author]);
    }

    public function authorTitle(string|Htmlable|Closure $authorTitle): static
    {
        return $this->dga(['authorTitle' => $authorTitle]);
    }

    public function cite(string|Closure $cite): static
    {
        return $this->dga(['cite' => $cite]);
    }

    public function whiteBackground(bool|Closure $condition = true): static
    {
        return $this->dga(['whiteBackground' => $condition]);
    }
}
