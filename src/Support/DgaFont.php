<?php

declare(strict_types=1);

namespace FilamentDga\Support;

use Filament\Support\Assets\Css;
use Filament\Support\Assets\Font;

final class DgaFont extends Font
{
    public function getStyle(): Css
    {
        // Font::getStyle creates a new Css instance, dropping the parent asset flag.
        // Our on-demand component sheet already includes the font-face rules.
        return parent::getStyle()->loadedOnRequest();
    }
}
