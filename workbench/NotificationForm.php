<?php

declare(strict_types=1);

namespace Workbench;

use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use FilamentDga\Components\DgaNotificationToast;
use FilamentDga\Components\DgaTagInput;
use Livewire\Component;

class NotificationForm extends Component implements HasSchemas
{
    use InteractsWithSchemas;

    public array $data = [];

    public array $submitted = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            DgaTagInput::make('codes')->label('Service codes')->required()->maxTags(fn () => 3)
                ->validate(static fn (string $tag, array $tags): bool => $tag !== 'blocked' && ($tag !== 'second' || in_array('first', $tags, true)))
                ->live(),
        ]);
    }

    public function save(): void
    {
        $this->submitted = $this->form->getState();

        DgaNotificationToast::make('saved')->store('services')->success()
            ->title('Saved')->body(implode(', ', $this->submitted['codes']))->persistent()
            ->toastAction('View', 'view')->secondaryToastAction('Undo', 'undo', 'Undo save')
            ->dispatchTo($this);
    }

    public function dismiss(): void
    {
        DgaNotificationToast::make('saved')->store('services')->dismissFrom($this);
    }

    public function render(): string
    {
        return <<<'BLADE'
            <form wire:submit="save" id="native-tags">
                {{ $this->form }}
                <button type="submit">Save</button>
                <button type="button" wire:click="dismiss">Dismiss saved</button>
            </form>
        BLADE;
    }
}
