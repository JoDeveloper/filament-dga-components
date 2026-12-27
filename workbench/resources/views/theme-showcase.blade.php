<x-filament-panels::page>
    <form wire:submit="saveRequest">
        {{ $this->form }}
    </form>

    {{ $this->table }}
</x-filament-panels::page>
