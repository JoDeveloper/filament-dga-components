<?php

declare(strict_types=1);

namespace FilamentDga\Support;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

final readonly class SliderRangeRule implements ValidationRule
{
    public function __construct(
        private float $minimum = 0,
        private ?float $maximum = null,
        private ?int $count = null,
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_array($value)) {
            if ($this->count !== null) {
                $fail('dga::validation.slider')->translate();
            }

            return;
        }

        if (! array_is_list($value) || $value === [] || ($this->count !== null && count($value) !== $this->count)) {
            $fail('dga::validation.slider')->translate();

            return;
        }

        foreach ($value as $i => $amount) {
            if (! is_numeric($amount) || ! is_finite((float) $amount)) {
                $fail('dga::validation.slider')->translate();

                return;
            }

            if ($i === 0) {
                continue;
            }

            $gap = (float) $amount - (float) $value[$i - 1];
            if ($gap + 1e-9 < $this->minimum || ($this->maximum !== null && $gap - 1e-9 > $this->maximum)) {
                $fail('dga::validation.slider')->translate();

                return;
            }
        }
    }
}
