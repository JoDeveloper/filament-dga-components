<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Filament\Forms\Components\Concerns\CanBeReadOnly;
use Filament\Forms\Components\Concerns\HasExtraInputAttributes;
use Filament\Forms\Components\Field;
use FilamentDga\Concerns\HasDgaSize;
use FilamentDga\Concerns\RendersDgaControl;
use FilamentDga\Concerns\StylesNativeField;

abstract class DgaControl extends Field
{
    use CanBeReadOnly;
    use HasDgaSize;
    use HasExtraInputAttributes;
    use RendersDgaControl;
    use StylesNativeField;

    protected const string COMPONENT = '';

    protected string $view = 'dga::filament.control';
}
