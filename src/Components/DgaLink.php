<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;

class DgaLink extends DgaAction
{
    protected const string COMPONENT = 'link';

    protected function setUp(): void
    {
        parent::setUp();

        $this->link();
    }

    public function tone(string|Closure $tone): static
    {
        return $this->dga(['tone' => $tone]);
    }

    public function inline(bool|Closure $condition = true): static
    {
        return $this->dga(['inline' => $condition]);
    }
}
