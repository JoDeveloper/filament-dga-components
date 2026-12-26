<?php

declare(strict_types=1);

namespace FilamentDga\Concerns;

use Closure;
use InvalidArgumentException;

trait HasDgaProperties
{
    /** @var array<string,mixed> */
    protected array $dgaProperties = [];

    public function getDgaName(): string
    {
        return static::COMPONENT;
    }

    /**
     * Apply trusted configuration. Each value may be a Filament closure.
     *
     * @param  array<string,mixed>  $properties
     */
    public function dga(array $properties): static
    {
        foreach ($properties as $name => $value) {
            if (! preg_match('/^[a-z][a-zA-Z0-9]*$/D', $name)
                || in_array($name, ['attributes', 'errors', 'component', 'app'], true)) {
                throw new InvalidArgumentException("Invalid DGA property [{$name}]. Use extraAttributes() for HTML attributes.");
            }

            $this->dgaProperties[$name] = $value;
            $this->configureDgaProperty($name, $value);
        }

        return $this;
    }

    protected function configureDgaProperty(string $name, mixed $value): void {}

    public function getDgaProperty(string $name, mixed $fallback = null): mixed
    {
        return array_key_exists($name, $this->dgaProperties)
            ? $this->evaluate($this->dgaProperties[$name]) : $fallback;
    }

    /** @return array<string,mixed> */
    public function getDgaProps(): array
    {
        $props = $this->dgaProperties;
        foreach ($props as $name => $value) {
            if ($value instanceof Closure) {
                $props[$name] = $this->evaluate($value);
            }
        }

        return $props;
    }

    public function variant(string|Closure $variant): static
    {
        return $this->dga(['variant' => $variant]);
    }
}
