@props([
    'id' => null, 'name' => null, 'label' => null, 'helperText' => null, 'helperIcon' => null, 'placeholder' => null, 'value' => null, 'defaultValue' => null,
    'error' => false, 'errorMessage' => null, 'size' => 'lg', 'variant' => 'default', 'required' => false, 'disabled' => false, 'readOnly' => false,
    'clearLabel' => null, 'clearable' => true, 'voiceSearch' => false, 'voiceLabel' => null,
])
<div class="dga-contents" {{ $attributes->whereStartsWith(['x-on:dga-','@dga-']) }} x-data="{ filled: false, clear() {
    const input = this.$root.querySelector('input')
    if (!input.value || input.disabled || input.readOnly) return
    input.value = ''; input.dispatchEvent(new Event('input', {bubbles:true})); input.focus(); this.$dispatch('dga-clear')
}}" x-init="filled = !!$el.querySelector('input').value" x-on:input="filled = !!$event.target.value"
     x-on:keydown.enter="if ($event.target.type === 'search') $dispatch('dga-search', { value: $event.target.value })"
     x-on:keydown.escape="if (filled && !$event.target.readOnly) { $event.stopPropagation(); $event.preventDefault(); clear() }">
    <x-dga::text-input {{ $attributes->whereDoesntStartWith(['x-on:dga-','@dga-']) }} type="search" class="ddga-search-box"
        :id="$id" :name="$name" :label="$label" :helper-text="$helperText" :helper-icon="$helperIcon" :placeholder="$placeholder"
        :value="$value ?? $defaultValue" :error="$error" :error-message="$errorMessage" :size="$size" :variant="$variant"
        :required="$required" :disabled="$disabled" :read-only="$readOnly">
        <x-slot:startAdornment><x-dga::glyph name="SearchGlyph" data-slot="search-box-icon"/></x-slot:startAdornment>
        <x-slot:endAdornment>
            @if ($clearable && !$disabled && !$readOnly)
                <x-dga::button x-cloak x-show="filled" x-on:click="clear()" variant="ghost" size="icon-sm"
                    :aria-label="$clearLabel ?? __('dga::ui.clear')" data-slot="search-box-clear">{{ \FilamentDga\Support\Dga::glyph('Close') }}</x-dga::button>
            @endif
            @if ($voiceSearch)
                <x-dga::button x-show="!filled || !@js((bool) $clearable)" x-on:click="$dispatch('dga-voice-search')" variant="ghost" size="icon-sm"
                    :disabled="$disabled || $readOnly" :aria-label="$voiceLabel ?? __('dga::ui.voice')" data-slot="search-box-voice">{{ \FilamentDga\Support\Dga::glyph('Mic') }}</x-dga::button>
            @endif
        </x-slot:endAdornment>
    </x-dga::text-input>
</div>
