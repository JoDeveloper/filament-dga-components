<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use FilamentDga\Concerns\HasDgaCalendar;
use FilamentDga\Support\DateRangeRule;

class DgaDateRangePicker extends DgaControl
{
    use HasDgaCalendar;

    protected const string COMPONENT = 'date-range-picker';

    protected function setUp(): void
    {
        parent::setUp();

        $normalize = static function (mixed $state): mixed {
            if (is_array($state) && ! array_diff_key($state, ['from' => true, 'to' => true])
                && blank($state['from'] ?? null) && blank($state['to'] ?? null)) {
                return null;
            }

            return $state;
        };

        $this->mutateStateForValidationUsing($normalize)
            ->dehydrateStateUsing($normalize)
            ->rule(static fn (self $component): DateRangeRule => new DateRangeRule(
                $component->getDgaProperty('minValue'),
                $component->getDgaProperty('maxValue'),
            ));
    }

    public function minDate(string|Closure $date): static
    {
        return $this->dga(['minValue' => $date]);
    }

    public function maxDate(string|Closure $date): static
    {
        return $this->dga(['maxValue' => $date]);
    }

    /** @return array<string,mixed> */
    protected function getControlProperties(): array
    {
        return $this->getCalendarProperties();
    }
}
