<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;

class DgaRating extends DgaControl
{
    protected const string COMPONENT = 'rating';

    protected function setUp(): void
    {
        parent::setUp();

        $this->rules(static function (self $component): array {
            $step = $component->getDgaProperty('allowHalf') ? 0.5 : 1;
            $min = $component->isRequired() ? $step : 0;
            $max = $component->getDgaProperty('max', 5);

            return ['numeric', "min:{$min}", "max:{$max}", "multiple_of:{$step}"];
        });
    }

    public function max(int|Closure $max): static
    {
        return $this->dga(['max' => $max]);
    }

    public function allowHalf(bool|Closure $condition = true): static
    {
        return $this->dga(['allowHalf' => $condition]);
    }

    public function tone(string|Closure $tone): static
    {
        return $this->dga(['tone' => $tone]);
    }

    public function formatValueText(string|Closure $value): static
    {
        return $this->dga(['formatValueText' => $value]);
    }
}
