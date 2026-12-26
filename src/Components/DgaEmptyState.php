<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Filament\Schemas\Components\EmptyState;
use FilamentDga\Concerns\HasNativeHeading;

class DgaEmptyState extends EmptyState
{
    use HasNativeHeading;

    protected const string COMPONENT = 'empty-state';
}
