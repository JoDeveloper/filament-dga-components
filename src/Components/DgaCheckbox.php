<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Filament\Forms\Components\Checkbox;
use FilamentDga\Concerns\HasDgaSize;
use FilamentDga\Concerns\StylesNativeField;

class DgaCheckbox extends Checkbox
{
    use HasDgaSize;
    use StylesNativeField;

    protected const string COMPONENT = 'checkbox';
}
