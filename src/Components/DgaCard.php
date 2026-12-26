<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use Filament\Schemas\Components\Section;
use FilamentDga\Concerns\HasDgaSize;
use FilamentDga\Concerns\StylesNativeRoot;
use Illuminate\Contracts\Support\Htmlable;

class DgaCard extends Section
{
    use HasDgaSize;
    use StylesNativeRoot;

    protected const string COMPONENT = 'card';

    public function title(string|Htmlable|Closure $title): static
    {
        return $this->heading($title);
    }

    public function content(string|Htmlable|Closure $content): static
    {
        return $this->schema(static fn (self $component): array => [$component->evaluate($content)]);
    }

    protected function configureDgaProperty(string $name, mixed $value): void
    {
        match ($name) {
            'title', 'heading' => $this->heading($value),
            'description' => $this->description($value),
            'content', 'slot' => $this->content($value),
            'expandable' => $this->collapsible($value),
            'disabled' => $this->disabled($value),
            default => null,
        };
    }
}
