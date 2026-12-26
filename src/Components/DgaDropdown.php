<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Filament\Forms\Components\Select;
use FilamentDga\Concerns\HasDgaOptions;
use FilamentDga\Concerns\HasDgaSize;

class DgaDropdown extends Select
{
    use HasDgaOptions;
    use HasDgaSize;

    protected const string COMPONENT = 'dropdown';

    protected function setUp(): void
    {
        parent::setUp();

        $this->native(false)->searchable();
    }
}
