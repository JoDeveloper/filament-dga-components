<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use Filament\Schemas\Components\Callout;
use FilamentDga\Concerns\HasNativeHeading;

class DgaInlineAlert extends Callout
{
    use HasNativeHeading {
        configureDgaProperty as private configureHeadingProperty;
    }

    protected const string COMPONENT = 'inline-alert';

    public function type(string|Closure $type): static
    {
        return $this->dga(['type' => $type]);
    }

    protected function configureDgaProperty(string $name, mixed $value): void
    {
        if ($name === 'type') {
            $this->status(static function (self $component): string {
                $type = $component->getDgaProperty('type');

                return $type === 'destructive' ? 'danger' : $type;
            });

            return;
        }

        $this->configureHeadingProperty($name, $value);
    }
}
