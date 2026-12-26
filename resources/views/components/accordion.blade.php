@props([
    'orientation' => 'vertical', 'id' => null, 'items' => [], 'type' => 'single', 'value' => null, 'defaultValue' => null,
    'collapsible' => true, 'disabled' => false, 'size' => 'lg', 'iconAlign' => 'trailing', 'flush' => false,
    'label' => null, 'title' => null,
])
@php
    $id = \FilamentDga\Support\Dga::id($id);
    $items = $items ?: [['label' => $title ?? $label, 'content' => $slot ?? '']];
    $initial = $value ?? $defaultValue ?? ($type === 'multiple' ? [] : '');
    $expandedValues = $type === 'multiple' ? array_fill_keys(array_map('strval', (array) $initial), true) : [];
    $chevron = \FilamentDga\Support\Dga::glyph('ChevronDown', ['class' => 'ddga-accordion__chevron', 'data-slot' => 'accordion-chevron']);
@endphp
<div {{ $attributes->class(['dga ddga-accordion', 'ddga-accordion--'.$size, 'ddga-accordion--icon-leading' => $iconAlign === 'leading', 'ddga-accordion--flush' => $flush]) }}
     data-slot="accordion" data-orientation="{{ $orientation }}" id="{{ $id }}" x-data="dgaAccordion(@js($initial), @js($type === 'multiple'), @js((bool) $collapsible))" x-modelable="current">
    @foreach ($items as $key => $item)
        @php
            $item = is_array($item) ? $item : ['label' => $key, 'content' => $item];
            $token = (string) ($item['value'] ?? $key);
            $uid = $id.'-'.$loop->index;
            $expanded = $type === 'multiple' ? isset($expandedValues[$token]) : (string) $initial === $token;
        @endphp
        <div class="ddga-accordion__item" data-slot="accordion-item" x-bind:data-state="state(@js($token))">
            <h3 class="ddga-accordion__header">
                <button type="button" id="{{ $uid }}-trigger" aria-controls="{{ $uid }}-panel" class="ddga-accordion__trigger" data-slot="accordion-trigger"
                    aria-expanded="{{ $expanded ? 'true' : 'false' }}" x-bind:aria-expanded="String(selected(@js($token)))" x-bind:data-state="state(@js($token))"
                    x-bind:aria-disabled="!multiple && !collapsible && selected(@js($token)) ? 'true' : null"
                    @disabled($disabled || ($item['disabled'] ?? false))
                    x-on:keydown="move($event)" x-on:click="toggle(@js($token))">
                    <span class="ddga-accordion__title">{{ $item['label'] ?? $item['title'] ?? $key }}</span>
                    {{ $chevron }}
                </button>
            </h3>
            <div data-slot="accordion-content" class="ddga-accordion__content" id="{{ $uid }}-panel" role="region" aria-labelledby="{{ $uid }}-trigger"
                x-cloak x-show="selected(@js($token))" x-bind:data-state="state(@js($token))"
                x-effect="selected(@js($token)) && $nextTick(() => $el.style.setProperty('--radix-accordion-content-height', $el.scrollHeight+'px'))">
                <div class="ddga-accordion__content-inner">{{ $item['content'] ?? $item['description'] ?? '' }}</div>
            </div>
        </div>
    @endforeach
</div>
