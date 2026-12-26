<x-filament-panels::page>
    {{ $this->sample }}
    @if($dga)
        <x-dga::button wire:click="increment">حفظ</x-dga::button>
    @else
        <x-filament::button wire:click="increment">حفظ</x-filament::button>
    @endif
    <output>{{ $clicks }}</output>
</x-filament-panels::page>
