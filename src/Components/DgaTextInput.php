<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Filament\Forms\Components\TextInput;
use FilamentDga\Concerns\HasDgaSize;
use FilamentDga\Concerns\StylesNativeField;

class DgaTextInput extends TextInput
{
    use HasDgaSize;
    use StylesNativeField;

    protected const string COMPONENT = 'text-input';
}
