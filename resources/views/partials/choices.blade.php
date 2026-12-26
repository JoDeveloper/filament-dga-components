@php
    $field = new \FilamentDga\Support\FieldState($kind, $attributes, $id, $name, $error, $errorMessage, $helperText, $errors ?? null);
    $current = $value ?? $defaultValue ?? ($multiple ? [] : '');
    $selected = array_fill_keys(array_map('strval', (array) $current), true);
    $base = 'ddga-'.$kind;
    $options = \FilamentDga\Support\FieldState::options($options);
    if (($getLabel ?? null) instanceof Closure || is_array($getLabel ?? null)) {
        foreach ($options as $index => $option) {
            $options[$index]['label'] = $getLabel instanceof Closure
                ? $getLabel($option['value'])
                : ($getLabel[$option['value']] ?? $option['label']);
        }
    }
    $bindings = ['wire:model','x-model','x-on:dga-','@dga-'];
    $accessibleLabel = $attributes->get('aria-label') ?? (is_string($label) ? $label : null) ?? __('dga::ui.options');
@endphp
<div class="dga ddga-field" data-slot="{{ $kind }}-field" x-data="dgaChoices(@js($current), @js((bool) $multiple), @js((bool) ($open ?? $defaultOpen)))"
    x-modelable="current" {{ $attributes->whereStartsWith($bindings) }}
    x-on:click.outside="hide(false)" x-on:focusout="if ($event.relatedTarget && !$el.contains($event.relatedTarget)) hide(false)"
    x-on:keydown="key($event)">
    @includeWhen(filled($label), 'dga::partials.label')
    <select x-ref="native" @if($autoComplete) autocomplete="{{ $autoComplete }}" @endif class="ddga-sr-only" aria-hidden="true" tabindex="-1" x-on:invalid.prevent="$refs.trigger.focus()"
        @if ($name) name="{{ $name }}" @endif @if ($form) form="{{ $form }}" @endif @if ($multiple) multiple @endif
        @required($required && !$readOnly) @disabled($disabled) x-on:change="read()">
        @if (!$multiple)
            <option value="" @disabled($emptyOption === null) @selected(isset($selected['']))>{{ $emptyOption ?? '' }}</option>
        @endif
        @foreach ($options as $option)
            <option value="{{ $option['value'] }}" @disabled($option['disabled']) @selected(isset($selected[(string) $option['value']]))
                data-keywords="{{ implode(' ', (array) ($option['keywords'] ?? [])) }}">{{ $option['label'] }}</option>
        @endforeach
        {{ $slot }}
    </select>
    <button {{ $field->attributes->except('name')->whereDoesntStartWith($bindings)->class([
        $base.'-trigger', $base.'-trigger--'.$size, $base.'-trigger--'.$variant => $kind === 'dropdown', $base.'-trigger--error' => $field->invalid,
    ]) }} type="button" role="combobox" aria-controls="{{ $field->id }}-list" aria-haspopup="listbox" data-slot="{{ $kind }}-trigger"
        x-ref="trigger" x-bind:aria-expanded="String(expanded)" x-bind:aria-activedescendant="activeId"
        x-bind:data-placeholder="display === '' ? '' : null" x-bind:data-state="expanded ? 'open' : 'closed'"
        x-on:click="expanded ? hide() : show()" @disabled($disabled)
        @if ($required) aria-required="true" @endif @if ($readOnly) aria-readonly="true" @endif>
        @if ($leadingIcon)<span class="{{ $base }}__leading-icon" aria-hidden="true">{{ $leadingIcon }}</span>@endif
        <span class="{{ $base }}__value" x-bind:class="!display && '{{ $base }}__placeholder'" x-text="display || @js($placeholder ?? __('dga::ui.choose'))"></span>
        <x-dga::glyph :name="$kind === 'dropdown' ? 'DropdownChevron' : 'ChevronDown'" class="{{ $base }}__icon"/>
    </button>
    <div popover="manual" x-ref="popup" class="dga-popup {{ $base }}-content" data-slot="{{ $kind }}-content" x-bind:data-state="expanded ? 'open' : 'closed'">
        <div class="{{ $base }}-command">
            @if ($searchable)
                <input x-ref="filter" type="search" role="combobox" aria-autocomplete="list" aria-expanded="true" aria-controls="{{ $field->id }}-list"
                    x-bind:aria-activedescendant="activeId" aria-label="{{ $searchPlaceholder ?? __('dga::ui.search') }}" x-model="query"
                    class="ddga-dropdown-input" placeholder="{{ $searchPlaceholder ?? __('dga::ui.search') }}">
            @endif
            <div role="listbox" id="{{ $field->id }}-list" aria-label="{{ $accessibleLabel }}" class="{{ $kind === 'dropdown' ? 'ddga-dropdown-list' : 'ddga-select-viewport' }}"
                 @if ($multiple) aria-multiselectable="true" @endif>
                <template x-for="option in matches" x-bind:key="option.index">
                    <div class="{{ $base }}-item" role="option" data-slot="{{ $kind }}-item" x-bind:id="$refs.trigger.id + '-choice-' + option.index"
                        x-on:pointermove="if (!option.disabled) active = option.index" x-on:mousedown.prevent x-on:click="pick(option)"
                        x-bind:aria-selected="String(selected(option))" x-bind:aria-disabled="String(option.disabled)"
                        x-bind:data-disabled="option.disabled ? 'true' : null" x-bind:data-highlighted="active === option.index ? '' : null"
                        x-bind:data-selected="String(active === option.index)">
                        @if ($multiple)
                            <span class="ddga-dropdown-item__checkbox" aria-hidden="true" x-bind:data-checked="selected(option) ? '' : null">
                                <x-dga::glyph name="Check" x-show="selected(option)"/>
                            </span>
                        @endif
                        <span class="{{ $base }}-item__label" x-text="option.label"></span>
                        @if (!$multiple)
                            <span class="{{ $kind === 'select' ? 'ddga-select-item__indicator' : 'ddga-dropdown-item__check' }}" x-show="selected(option)">
                                <x-dga::glyph name="Check" class="{{ $base }}-item__check"/>
                            </span>
                        @endif
                    </div>
                </template>
            </div>
            <p role="status" class="ddga-dropdown-empty" x-show="!matches.length">{{ $emptyMessage ?? __('dga::ui.no_results') }}</p>
        </div>
    </div>
    @includeWhen(filled($field->message), 'dga::partials.message')
</div>
