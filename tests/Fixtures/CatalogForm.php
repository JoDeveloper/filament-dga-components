<?php

declare(strict_types=1);

namespace FilamentDga\Tests\Fixtures;

use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Livewire\Attributes\Locked;
use Livewire\Component;

class CatalogForm extends Component implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

    #[Locked]
    public string $componentClass;

    #[Locked]
    public array $props;

    #[Locked]
    public bool $useGallery = false;

    public array $data = [];

    public function mount(string $componentClass, array $props, bool $useGallery = false): void
    {
        $this->componentClass = $componentClass;
        $this->props = $props;
        $this->useGallery = $useGallery;
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        $component = $this->componentClass::make('example')
            ->dga($this->props);
        if (! $this->useGallery) {
            $component->dga(['label' => static fn () => 'الطلب']);
        }

        return $schema->statePath('data')->components([$component]);
    }

    public function render(): string
    {
        return '<div>{{ $this->form }}</div>';
    }
}
