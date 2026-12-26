<?php

declare(strict_types=1);

namespace Workbench;

use Livewire\Component;

class OverlayProbe extends Component
{
    public bool $review = false;

    public bool $actions = false;

    public bool $help = false;

    public int $count = 0;

    public function render(): string
    {
        return <<<'BLADE'
            <section id="probe">
                <button type="button" wire:click="$set('review', true)">Server open</button>
                <x-dga::modal wire:model.live="review" title="Review" trigger="Open review">
                    <button type="button" wire:click="$set('review', false)">Server close</button>
                    <button type="button" wire:click="$set('count', {{ $count + 1 }})">Refresh {{ $count }}</button>
                </x-dga::modal>
                <x-dga::dropdown-menu wire:model.live="actions" trigger="Open actions" :items="['Publish','Copy']"/>
                <x-dga::popover wire:model.live="help" modal trigger="Open help">Help</x-dga::popover>
                <x-dga::drawer title="Edit" trigger="Unbound drawer">
                    <button type="button" wire:click="$set('count', {{ $count + 1 }})">Update {{ $count }}</button>
                </x-dga::drawer>
                <x-dga::popover trigger="Unbound popover" modal>
                    <button type="button" wire:click="$set('count', {{ $count + 1 }})">Update {{ $count }}</button>
                </x-dga::popover>
                <output id="snapshot">{{ (int) $review }}{{ (int) $actions }}{{ (int) $help }}-{{ $count }}</output>
            </section>
            BLADE;
    }
}
