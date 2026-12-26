<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Filament\Forms\Components\TextInput;
use FilamentDga\Concerns\HasDgaSize;
use FilamentDga\Concerns\StylesNativeField;

class DgaSearchBox extends TextInput
{
    use HasDgaSize;
    use StylesNativeField;

    protected const string COMPONENT = 'search-box';

    protected function setUp(): void
    {
        parent::setUp();

        $this->type('search');
    }
}
