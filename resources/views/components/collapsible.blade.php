@props(['open' => null, 'defaultOpen' => false, 'disabled' => false, 'trigger' => null, 'label' => null])
@php($uid = \FilamentDga\Support\Dga::id())
<div data-slot="collapsible" {{ $attributes->class('dga ddga-collapsible') }}
    x-data="{ expanded: @js((bool) ($open ?? $defaultOpen)), get state() { return this.expanded ? 'open' : 'closed' } }"
    x-modelable="expanded" x-bind:data-state="state">
    <button type="button" class="ddga-collapsible__trigger" data-slot="collapsible-trigger" x-bind:data-state="state"
        @disabled($disabled) aria-controls="{{ $uid }}" aria-expanded="{{ ($open ?? $defaultOpen) ? 'true' : 'false' }}" x-bind:aria-expanded="String(expanded)"
        x-on:click="expanded = !expanded; $dispatch('dga-open-change',{open:expanded})">{{ $trigger ?? $label ?? __('dga::ui.details') }}</button>
    <div id="{{ $uid }}" data-slot="collapsible-content" class="ddga-collapsible__content" x-bind:data-state="state" x-show="expanded" x-cloak
        x-effect="expanded && $nextTick(() => $el.style.setProperty('--radix-collapsible-content-height', $el.scrollHeight+'px'))">
        <div class="ddga-collapsible__content-inner">{{ $slot }}</div>
    </div>
</div>
