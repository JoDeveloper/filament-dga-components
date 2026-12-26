<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Filament\Forms\Components\Radio;
use FilamentDga\Concerns\HasDgaOptions;
use FilamentDga\Concerns\HasDgaSize;

class DgaRadio extends Radio
{
    use HasDgaOptions;
    use HasDgaSize;

    protected const string COMPONENT = 'radio';
}
