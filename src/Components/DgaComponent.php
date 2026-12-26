<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use Filament\Schemas\Components\Component;
use FilamentDga\Concerns\HasDgaProperties;
use FilamentDga\Concerns\HasDgaSize;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\View;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;

abstract class DgaComponent extends Component
{
    use HasDgaProperties;
    use HasDgaSize;

    protected const string COMPONENT = '';

    protected string $view = 'dga::filament.component';

    public static function make(?string $name = null): static
    {
        $component = app(static::class);
        $component->key($name);
        $component->configure();

        return $component;
    }

    public function content(string|Htmlable|Closure|null $content): static
    {
        return $this->dga(['slot' => $content]);
    }

    public function label(string|Htmlable|Closure|null $label): static
    {
        return $this->dga(['label' => $label]);
    }

    protected function configureDgaProperty(string $name, mixed $value): void
    {
        if ($name === 'disabled') {
            $this->disabled($value);
        }
    }

    public function getDgaView(): View
    {
        $props = $this->getDgaProps();
        $props['id'] ??= $this->getId();
        $attributes = (new ComponentAttributeBag)->merge($this->getExtraAttributes())->merge(['id' => $props['id']]);
        if ($this->isDisabled()) {
            $props['disabled'] = true;
        }

        $content = $props['slot'] ?? null;
        if (isset($this->childComponents['default'])) {
            $content = $this->getChildSchema();
        }

        return view('dga::components.'.$this->getDgaName(), [
            ...$props,
            'attributes' => $attributes,
            'slot' => new ComponentSlot(e($content)),
        ]);
    }
}
