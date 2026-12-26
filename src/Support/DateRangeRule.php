<?php

declare(strict_types=1);

namespace FilamentDga\Support;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

final readonly class DateRangeRule implements ValidationRule
{
    public function __construct(
        private ?string $min = null,
        private ?string $max = null,
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_array($value) || count($value) !== 2
            || ! $this->isDate($value['from'] ?? null) || ! $this->isDate($value['to'] ?? null)
            || $value['from'] > $value['to']
            || ($this->min !== null && $value['from'] < $this->min)
            || ($this->max !== null && $value['to'] > $this->max)) {
            $fail('dga::validation.date_range')->translate();
        }
    }

    private function isDate(mixed $date): bool
    {
        if (! is_string($date) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/D', $date)) {
            return false;
        }

        [$year, $month, $day] = array_map('intval', explode('-', $date));

        return checkdate($month, $day, $year);
    }
}
