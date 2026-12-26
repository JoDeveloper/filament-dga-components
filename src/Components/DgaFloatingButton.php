<?php

declare(strict_types=1);

namespace FilamentDga\Components;

class DgaFloatingButton extends DgaButton
{
    protected const string COMPONENT = 'floating-button';

    protected function setUp(): void
    {
        parent::setUp();

        $this->defaultSize('lg')->icon('heroicon-o-plus');
    }
}
