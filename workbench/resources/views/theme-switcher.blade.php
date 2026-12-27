<x-filament::dropdown placement="bottom-end" :shift="true">
    <x-slot name="trigger">
        <x-filament::icon-button
            icon="heroicon-o-swatch"
            color="gray"
            :label="__('filament-panels::layout.actions.theme_switcher.label')"
        />
    </x-slot>
    <x-filament::dropdown.list>
        <x-filament-panels::theme-switcher />
    </x-filament::dropdown.list>
</x-filament::dropdown>
