<?php

declare(strict_types=1);

namespace FilamentDga\Concerns;

use Closure;
use FilamentDga\Support\FieldState;

trait HasDgaOptions
{
    use StylesNativeField {
        configureDgaProperty as private configureFieldProperty;
    }

    /** @var array<array-key,bool> */
    protected array $disabledDgaOptions = [];

    /** @param array<array-key,mixed>|Closure $items */
    public function items(array|Closure $items): static
    {
        return $this->dga(['items' => $items]);
    }

    protected function configureDgaProperty(string $name, mixed $value): void
    {
        if ($name === 'items') {
            $this->options(static function (self $component): array {
                $items = FieldState::options($component->getDgaProperty('items'));
                $component->disabledDgaOptions = array_column($items, 'disabled', 'value');

                return array_column($items, 'label', 'value');
            });
            $this->disableOptionWhen(static fn (self $component, mixed $value): bool => (bool) ($component->disabledDgaOptions[$value] ?? false), merge: true);

            return;
        }

        $this->configureFieldProperty($name, $value);
    }
}
