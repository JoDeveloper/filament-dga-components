<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;

class DgaPagination extends DgaComponent
{
    protected const string COMPONENT = 'pagination';

    public function page(int|Closure $page): static
    {
        return $this->dga(['page' => $page]);
    }

    public function totalPages(int|Closure $totalPages): static
    {
        return $this->dga(['totalPages' => $totalPages]);
    }

    public function siblings(int|Closure $siblings): static
    {
        return $this->dga(['siblings' => $siblings]);
    }

    public function href(string|Closure $href): static
    {
        return $this->dga(['href' => $href]);
    }
}
