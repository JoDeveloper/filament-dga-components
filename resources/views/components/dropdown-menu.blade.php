@props([
    'items'=>[], 'trigger'=>null, 'label'=>null, 'disabled'=>false, 'open'=>null, 'defaultOpen'=>false,
    'modal'=>true, 'loop'=>false, 'align'=>'start', 'side'=>'bottom', 'sideOffset'=>6,
])
@php
    $popup = \FilamentDga\Support\Dga::id();
@endphp
<div {{ $attributes->class('dga dga-menu') }} data-slot="dropdown-menu"
    x-data="dgaDropdown(@js((bool) ($open ?? $defaultOpen)))" x-modelable="expanded"
    x-on:keydown="menuKey($event)" x-on:toggle.capture="menuToggle($event)"
    x-on:dga-open.window="if ($event.detail?.id && [$refs.menu.id, $el.id].includes($event.detail.id)) expanded = true"
    x-on:dga-close.window="if ($event.detail?.id ? [$refs.menu.id, $el.id].includes($event.detail.id) : $event.target.closest?.('[data-dga-modal]') === $refs.menu) expanded = false"
    x-on:resize.window="positionMenus()" x-on:scroll.window="positionMenus()" data-loop="{{ (int)$loop }}">
    <x-dga::button :disabled="$disabled" data-slot="dropdown-menu-trigger"
        aria-haspopup="menu" x-bind:aria-expanded="String(expanded)" aria-controls="{{ $popup }}"
        popovertarget="{{ $popup }}" x-on:click.prevent="expanded = !expanded">
        {{ $trigger ?? $label ?? __('dga::nav.menu') }}
    </x-dga::button>
    @include('dga::partials.menu',['prefix'=>'ddga-dropdown-menu','menuLabel'=>$label ?? $trigger ?? __('dga::nav.menu'),'depth'=>0,'menuSlot'=>$slot])
</div>
