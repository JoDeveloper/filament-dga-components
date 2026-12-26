<?php

declare(strict_types=1);

namespace FilamentDga\Support;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** Apply the same candidate check to a form post and to a pending Livewire draft. */
final readonly class TagRule implements ValidationRule
{
    /** @param  (Closure(string, list<string>): bool)|null  $validate */
    public function __construct(
        private ?Closure $validate = null,
        private ?int $max = null,
        private bool $allowDuplicates = false,
        private bool $caseSensitive = false,
    ) {}

    /** @param  array<array-key,mixed>  $tags */
    public function accepts(string $tag, array $tags): bool
    {
        if ($tag === '' || trim($tag) !== $tag || ! array_is_list($tags)
            || ($this->max !== null && count($tags) >= $this->max)) {
            return false;
        }

        $key = $this->caseSensitive ? $tag : mb_strtolower($tag);
        foreach ($tags as $previous) {
            if (! is_string($previous) || trim($previous) === '') {
                return false;
            }
            if (! $this->allowDuplicates && $key === ($this->caseSensitive ? $previous : mb_strtolower($previous))) {
                return false;
            }
        }

        return $this->validate === null || ($this->validate)($tag, $tags) === true;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_array($value) || ! array_is_list($value)) {
            $fail('dga::validation.tag')->translate();

            return;
        }

        $tags = [];
        foreach ($value as $tag) {
            if (! is_string($tag) || ! $this->accepts($tag, $tags)) {
                $fail('dga::validation.tag')->translate();

                return;
            }

            $tags[] = $tag;
        }
    }
}
