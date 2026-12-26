<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;

class DgaSaudiRiyal extends DgaComponent
{
    protected const string COMPONENT = 'saudi-riyal';

    public function value(int|float|string|Closure $value): static
    {
        return $this->dga(['value' => $value]);
    }

    public function decimals(int|Closure $decimals): static
    {
        return $this->dga(['decimals' => $decimals]);
    }

    public function numerals(string|Closure $numerals): static
    {
        return $this->dga(['numerals' => $numerals]);
    }

    public function tone(string|Closure $tone): static
    {
        return $this->dga(['tone' => $tone]);
    }

    public function currencyLabel(string|Closure $currencyLabel): static
    {
        return $this->dga(['currencyLabel' => $currencyLabel]);
    }

    public function symbolOnly(bool|Closure $condition = true): static
    {
        return $this->dga(['symbolOnly' => $condition]);
    }

    public function appearance(string|Closure $appearance): static
    {
        return $this->dga(['appearance' => $appearance]);
    }

    public function locale(string|Closure $locale): static
    {
        return $this->dga(['locale' => $locale]);
    }
}
