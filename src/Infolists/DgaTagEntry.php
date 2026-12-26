<?php

declare(strict_types=1);

namespace FilamentDga\Infolists;

use Filament\Infolists\Components\TextEntry;
use FilamentDga\Concerns\FormatsDgaTag;

class DgaTagEntry extends TextEntry
{
    use FormatsDgaTag;

    protected const string COMPONENT = 'tag';
}
