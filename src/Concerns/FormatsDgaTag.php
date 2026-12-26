<?php

declare(strict_types=1);

namespace FilamentDga\Concerns;

use BackedEnum;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\View\View;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;

trait FormatsDgaTag
{
    use HasDgaProperties;

    protected function setUp(): void
    {
        parent::setUp();

        $this->formatStateUsing(static function (self $component, mixed $state): View {
            $text = match (true) {
                $state instanceof HasLabel => $state->getLabel(),
                $state instanceof BackedEnum => $state->value,
                default => $state,
            };

            return view('dga::components.'.$component->getDgaName(), [
                ...array_map(fn (mixed $value): mixed => $component->evaluate($value, ['state' => $state]), $component->dgaProperties),
                'attributes' => new ComponentAttributeBag,
                'slot' => new ComponentSlot(e($text)),
            ]);
        });
    }
}
