<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Filament\Forms\Components\OneTimeCodeInput;
use FilamentDga\Concerns\HasDgaSize;
use FilamentDga\Concerns\StylesNativeField;

class DgaInputOTP extends OneTimeCodeInput
{
    use HasDgaSize;
    use StylesNativeField;

    protected const string COMPONENT = 'input-otp';
}
