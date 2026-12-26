<?php

declare(strict_types=1);

namespace FilamentDga\Concerns;

use Closure;
use FilamentDga\Enums\CalendarSystem;

trait HasDgaCalendar
{
    public function calendar(CalendarSystem|string|Closure $calendar): static
    {
        return $this->dga(['calendar' => $calendar]);
    }

    /** @return array<string,mixed> */
    protected function getCalendarProperties(): array
    {
        $props = $this->getDgaProps();
        if (isset($props['calendar'])) {
            $calendar = $props['calendar'];
            $props['calendar'] = ($calendar instanceof CalendarSystem ? $calendar : CalendarSystem::from($calendar))->value;
        }

        return $props;
    }

    public function getCalendar(): string
    {
        $calendar = $this->getDgaProperty('calendar', CalendarSystem::Gregorian);

        return ($calendar instanceof CalendarSystem ? $calendar : CalendarSystem::from($calendar))->value;
    }
}
