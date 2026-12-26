<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Filament\Forms\Components\DatePicker;
use FilamentDga\Concerns\HasDgaCalendar;
use FilamentDga\Concerns\HasDgaSize;
use FilamentDga\Concerns\RendersDgaControl;
use FilamentDga\Concerns\StylesNativeField;

class DgaDatePicker extends DatePicker
{
    use HasDgaCalendar;
    use HasDgaSize;
    use RendersDgaControl;
    use StylesNativeField {
        configureDgaProperty as private configureFieldProperty;
    }

    protected const string COMPONENT = 'date-picker';

    protected function configureDgaProperty(string $name, mixed $value): void
    {
        if ($name === 'calendar') {
            // Switch views only when explicitly requested. Both displays exchange ISO dates.
            $this->view('dga::filament.control')->native()->format('Y-m-d')->rule('date_format:Y-m-d');

            return;
        }

        $this->configureFieldProperty($name, $value);
    }

    /** @return array<string,mixed> */
    protected function getControlProperties(): array
    {
        return [
            ...$this->getCalendarProperties(),
            'minValue' => $this->getDateLimitForInput($this->getMinDate()),
            'maxValue' => $this->getDateLimitForInput($this->getMaxDate(), isMaximum: true),
        ];
    }
}
