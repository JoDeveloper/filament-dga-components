<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Filament\Forms\Components\Toggle;
use FilamentDga\Concerns\HasDgaSize;
use FilamentDga\Concerns\StylesNativeField;

class DgaToggle extends Toggle
{
    use HasDgaSize;
    use StylesNativeField;

    protected const string COMPONENT = 'toggle';
}
