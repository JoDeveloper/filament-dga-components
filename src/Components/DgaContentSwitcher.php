<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Filament\Forms\Components\ToggleButtons;
use FilamentDga\Concerns\HasDgaOptions;

class DgaContentSwitcher extends ToggleButtons
{
    use HasDgaOptions;

    protected const string COMPONENT = 'content-switcher';

    protected function setUp(): void
    {
        parent::setUp();

        $this->grouped();
    }
}
