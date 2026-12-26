<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use Filament\Forms\Components\Concerns\CanBeReadOnly;
use Filament\Forms\Components\Concerns\HasExtraInputAttributes;
use Filament\Forms\Components\Slider;
use FilamentDga\Concerns\HasDgaSize;
use FilamentDga\Concerns\RendersDgaControl;
use FilamentDga\Concerns\StylesNativeField;
use FilamentDga\Support\SliderRangeRule;
use Illuminate\Validation\Validator;
use InvalidArgumentException;

class DgaSlider extends Slider
{
    use CanBeReadOnly {
        readOnly as private setReadOnly;
    }
    use HasDgaSize;
    use HasExtraInputAttributes;
    use RendersDgaControl;
    use StylesNativeField {
        configureDgaProperty as private configureFieldProperty;
    }

    protected const string COMPONENT = 'slider';

    protected function setUp(): void
    {
        parent::setUp();

        // Filament validates each thumb's bounds and step. Validate their relationship too.
        $this->rule(static function (self $component): SliderRangeRule {
            $default = $component->getDefaultState();

            return new SliderRangeRule(
                $component->getThumbSpacing(),
                $component->getMaxDifference(),
                is_array($default) ? count($default) : null,
            );
        }, static fn (self $component): bool => $component->usesDgaRail());
    }

    private function usesDgaRail(): bool
    {
        return $this->hasView() && $this->getView() === 'dga::filament.control';
    }

    public function getStep(): int|float|string|null
    {
        // Filament registers its step rule only for a populated step. The DGA
        // rail has a default interval of one even when the field omits step().
        return parent::getStep() ?? ($this->usesDgaRail() ? 1 : null);
    }

    protected function getStepValidationRule(): string|Closure
    {
        $step = $this->getStep();
        if (! $this->usesDgaRail() || ! is_numeric($step) || $step <= 0) {
            return parent::getStepValidationRule();
        }

        $min = $this->getMinValueWithPadding();
        $max = $this->getMaxValueWithPadding();
        $count = ($max - $min) / $step;
        if (abs($count - round($count)) < 1e-9 && $min === $this->getMinValue()) {
            return parent::getStepValidationRule();
        }

        // When the last step overshoots the end of the rail the thumb can land
        // exactly at max. Keep all intermediate submitted values on the grid.
        return static function (string $attribute, mixed $value, Closure $fail, Validator $validator) use ($min, $max, $step): void {
            if (! is_numeric($value) || (float) $value === (float) $max) {
                return;
            }

            $ticks = ($value - $min) / $step;
            if (abs($ticks - round($ticks)) > 1e-9) {
                $validator->addFailure($attribute, 'MultipleOf', [$step]);
            }
        };
    }

    public function orientation(string|Closure $orientation): static
    {
        return $this->dga(['orientation' => $orientation]);
    }

    public function inverted(bool|Closure $inverted = true): static
    {
        return $this->dga(['inverted' => $inverted]);
    }

    public function minStepsBetweenThumbs(int|Closure $steps): static
    {
        return $this->dga(['minStepsBetweenThumbs' => $steps]);
    }

    public function preserveThumbOrder(bool|Closure $condition = true): static
    {
        return $this->dga(['preserveThumbOrder' => $condition]);
    }

    public function thumbAlignment(string|Closure $alignment): static
    {
        return $this->dga(['thumbAlignment' => $alignment]);
    }

    /** @param  list<string>|Closure  $labels */
    public function thumbLabels(array|Closure $labels): static
    {
        return $this->dga(['thumbLabels' => $labels]);
    }

    public function showValue(bool|Closure $condition = true): static
    {
        return $this->dga(['showValue' => $condition]);
    }

    /** Use :value as a placeholder for each thumb's current value. */
    public function formatValue(string|Closure $format): static
    {
        return $this->dga(['formatValue' => $format]);
    }

    public function readOnly(bool|Closure $condition = true): static
    {
        return $this->view('dga::filament.control')->setReadOnly($condition);
    }

    private function getThumbSpacing(): float
    {
        $steps = $this->getDgaProperty('minStepsBetweenThumbs');

        return $steps === null && ! array_key_exists('minStepsBetweenThumbs', $this->dgaProperties) ? (float) $this->getMinDifference() : max(0, (int) $steps) * (float) ($this->getStep() ?? 1);
    }

    protected function configureDgaProperty(string $name, mixed $value): void
    {
        if (in_array($name, ['thumbAlignment', 'preserveThumbOrder', 'thumbLabels', 'showValue', 'formatValue', 'minStepsBetweenThumbs', 'size', 'form'], true)) {
            // Keep the native field, state casts, validation and wrapper. Use the DGA rail
            // when an option needs semantics unavailable in Filament's noUiSlider view.
            $this->view('dga::filament.control');
        }

        if ($name === 'orientation') {
            $this->vertical(static fn (self $component): bool => $component->getDgaProperty('orientation') === 'vertical');
        } elseif ($name === 'minStepsBetweenThumbs') {
            $this->minDifference(static fn (self $component): int => (int) ceil($component->getThumbSpacing()));
        } elseif (in_array($name, ['dir', 'inverted'], true)) {
            $this->rtl(static function (self $component): bool {
                $rtl = $component->isVertical() || $component->getDgaProperty('dir', __('filament-panels::layout.direction')) === 'rtl';

                return $rtl !== (bool) $component->getDgaProperty('inverted', false);
            });
        } elseif ($name !== 'showValue') {
            $this->configureFieldProperty($name, $value);
        }
    }

    /** @return array<string,mixed> */
    protected function getControlProperties(): array
    {
        $props = $this->getDgaProps();
        $alignment = $props['thumbAlignment'] ?? 'edge-proportional';
        if (! in_array($alignment, ['center', 'edge', 'edge-proportional'], true)) {
            throw new InvalidArgumentException("Unknown slider thumb alignment [{$alignment}].");
        }

        $vertical = $this->isVertical();
        $inverted = $vertical ? ! $this->isRtl() : (bool) ($props['inverted'] ?? false);

        return [
            ...$props,
            'min' => $this->getMinValueWithPadding(),
            'max' => $this->getMaxValueWithPadding(),
            'step' => $this->getStep() ?? 1,
            'minDifference' => $this->getThumbSpacing(),
            'maxDifference' => $this->getMaxDifference(),
            'orientation' => $vertical ? 'vertical' : 'horizontal',
            'dir' => $vertical ? ($props['dir'] ?? null) : ($this->isRtl() !== $inverted ? 'rtl' : 'ltr'),
            'inverted' => $inverted,
            'labelledBy' => filled($this->getLabel()) ? $this->getId().'-label' : null,
        ];
    }
}
