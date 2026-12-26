<?php

declare(strict_types=1);

namespace FilamentDga\Tables\Filters;

use Filament\Forms\Components\Select;
use Filament\Tables\Filters\SelectFilter;

class DgaStatusFilter extends SelectFilter
{
    public function getFormField(): Select
    {
        return parent::getFormField()->extraFieldWrapperAttributes([
            'class' => 'dga-theme',
            'data-dga-component' => 'select',
        ], merge: true);
    }
}
