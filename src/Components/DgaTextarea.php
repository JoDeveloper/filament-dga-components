<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Filament\Forms\Components\Textarea;
use FilamentDga\Concerns\HasDgaSize;
use FilamentDga\Concerns\StylesNativeField;

class DgaTextarea extends Textarea
{
    use HasDgaSize;
    use StylesNativeField;

    protected const string COMPONENT = 'textarea';
}
