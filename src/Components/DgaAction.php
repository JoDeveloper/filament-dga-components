<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use Filament\Actions\Action;
use Filament\Support\Enums\IconPosition;
use Filament\Support\Enums\Size;
use FilamentDga\Concerns\HasDgaProperties;
use FilamentDga\Support\Dga;
use Illuminate\View\ComponentAttributeBag;

class DgaAction extends Action
{
    use HasDgaProperties;

    protected const string COMPONENT = 'button';

    public function href(string|Closure $href): static
    {
        return $this->url(static fn (self $action): string => Dga::url($action->evaluate($href)));
    }

    public function loading(bool|Closure $condition = true): static
    {
        return $this->dga(['loading' => $condition]);
    }

    public function fullWidth(bool|Closure $condition = true): static
    {
        return $this->dga(['fullWidth' => $condition]);
    }

    public function isDisabled(): bool
    {
        return parent::isDisabled() || $this->getDgaProperty('loading', false);
    }

    public function isLabelHidden(): bool
    {
        return parent::isLabelHidden() || str_starts_with($this->getDgaSize(), 'icon');
    }

    public function getSize(): Size|string|null
    {
        $size = parent::getSize();

        return match ($size) {
            'icon' => Size::Large,
            'icon-md' => Size::Medium,
            'icon-sm' => Size::Small,
            'icon-xs' => Size::ExtraSmall,
            default => $size,
        };
    }

    protected function getDgaSize(): string
    {
        $size = parent::getSize();
        $size = $size instanceof Size ? $size->value : $size;
        if (static::COMPONENT === 'floating-button') {
            return in_array($size, ['xs', 'sm'], true) ? 'sm' : 'lg';
        }

        return match ($size) {
            'xs' => 'sm',
            'xl' => 'lg',
            default => $size ?? 'md',
        };
    }

    /** @return array<array-key,mixed> */
    public function getExtraAttributes(): array
    {
        $size = $this->getDgaSize();
        $variant = $this->getDgaProperty('variant', 'primary');
        $kind = $this->getDgaName();
        $base = 'ddga-'.$kind;
        $inline = $kind === 'link' && $this->getDgaProperty('inline');
        $loading = (bool) $this->getDgaProperty('loading');
        if ($kind === 'link') {
            $tone = $this->getDgaProperty('tone', $variant);
            $variant = $tone === 'onColor' ? 'on-color' : $tone;
        }

        return (new ComponentAttributeBag(parent::getExtraAttributes()))
            ->class([
                'dga dga-theme', $base, "{$base}--{$variant}", "{$base}--{$size}",
                "{$base}--loading" => $loading,
                "{$base}--on-color" => $this->getDgaProperty('onColor'),
                "{$base}--full-width" => $this->getDgaProperty('fullWidth'),
                'ddga-link--inline' => $inline,
                'ddga-link--standalone' => $kind === 'link' && ! $inline,
            ])->merge([
                'aria-busy' => $loading ? 'true' : null,
                'data-dga-component' => $kind,
                'data-dga-size' => $size,
                'data-dga-variant' => $variant,
            ])->getAttributes();
    }

    protected function configureDgaProperty(string $name, mixed $value): void
    {
        match ($name) {
            'label', 'slot' => $this->label($value),
            'variant' => $this->color(static fn (self $action): string => match ($action->getDgaProperty('variant')) {
                'destructive', 'destructive-outline', 'destructive-subtle', 'destructive-ghost' => 'danger',
                'secondary', 'black', 'ghost' => 'gray',
                default => 'primary',
            })->outlined(static fn (self $action): bool => in_array($action->getDgaProperty('variant'), ['outline', 'destructive-outline'], true)),
            'size' => $this->size($value),
            'href' => $this->href($value),
            'external' => $this->openUrlInNewTab($value),
            'icon', 'startIcon' => $this->icon($value),
            'endIcon' => $this->icon($value)->iconPosition(IconPosition::After),
            'disabled' => $this->disabled($value),
            default => null,
        };
    }
}
