<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Filament\Forms\Components\Select;
use FilamentDga\Concerns\HasDgaOptions;
use FilamentDga\Concerns\HasDgaSize;

class DgaSelect extends Select
{
    use HasDgaOptions;
    use HasDgaSize;

    protected const string COMPONENT = 'select';
}
