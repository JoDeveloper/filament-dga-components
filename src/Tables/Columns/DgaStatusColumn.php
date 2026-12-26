<?php

declare(strict_types=1);

namespace FilamentDga\Tables\Columns;

use Closure;
use Filament\Tables\Columns\TextColumn;
use FilamentDga\Concerns\FormatsDgaTag;

class DgaStatusColumn extends TextColumn
{
    use FormatsDgaTag;

    protected const string COMPONENT = 'status-tag';

    public function tone(string|Closure $tone): static
    {
        return $this->dga(['tone' => $tone]);
    }
}
