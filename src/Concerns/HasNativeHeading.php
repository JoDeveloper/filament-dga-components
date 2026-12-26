<?php

declare(strict_types=1);

namespace FilamentDga\Concerns;

use Closure;
use Illuminate\Contracts\Support\Htmlable;

trait HasNativeHeading
{
    use HasDgaSize;
    use StylesNativeRoot;

    public function title(string|Htmlable|Closure $title): static
    {
        return $this->heading($title);
    }

    public function content(string|Htmlable|Closure $content): static
    {
        return $this->description($content);
    }

    protected function configureDgaProperty(string $name, mixed $value): void
    {
        match ($name) {
            'title', 'heading' => $this->heading($value),
            'slot', 'description' => $this->description($value),
            'icon' => $this->icon($value),
            default => null,
        };
    }
}
