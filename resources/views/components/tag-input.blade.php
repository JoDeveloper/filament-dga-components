@props(['id'=>null, 'name'=>null, 'label'=>null, 'helperText'=>null, 'error'=>false, 'errorMessage'=>null,
    'disabled'=>false, 'required'=>false, 'readOnly'=>false, 'value'=>null, 'defaultValue'=>[], 'max'=>null, 'allowDuplicates'=>false, 'caseSensitive'=>false, 'delimiters'=>[','],
    'validate'=>null, 'validationKey'=>null, 'chipVariant'=>'secondary', 'size'=>'md', 'placeholder'=>null, 'removeLabel'=>null, 'formatAnnouncement'=>[]])
@php
    $field = new \FilamentDga\Support\FieldState('tag-input', $attributes, $id, $name, $error, $errorMessage, $helperText, $errors ?? null);
    $locked = $disabled || $readOnly;
    $bindings = ['wire:model', 'x-model', 'x-on:dga-', '@dga-'];
@endphp
<div data-slot="tag-input-field" class="dga ddga-field" data-initial="{{ json_encode($value ?? $defaultValue, JSON_THROW_ON_ERROR) }}"
    x-data="dgaTags(JSON.parse($el.dataset.initial),@js($max),@js((bool)$allowDuplicates),@js((bool)$caseSensitive),@js($delimiters),@js($validate),@js($validationKey))"
    data-rejected="{{ __('dga::validation.tag') }}" x-bind:aria-busy="pending ? 'true' : 'false'"
    data-added="{{ $formatAnnouncement['add'] ?? __('dga::ui.tag_added') }}"
    data-removed="{{ $formatAnnouncement['remove'] ?? __('dga::ui.tag_removed') }}"
    x-modelable="current" {{ $attributes->whereStartsWith($bindings) }}>
    @includeWhen(filled($label), 'dga::partials.label')
    <div data-slot="tag-input-control" class="ddga-tag-input ddga-tag-input--{{ $size }} {{ $field->invalid ? 'ddga-tag-input--error' : '' }}"
        @if ($disabled) data-disabled @endif x-on:mousedown="focusBox($event)">
        <ul data-slot="tag-input-list" class="ddga-tag-input__list" role="list" x-show="tags.length">
            <template x-for="(tag,index) in tags" x-bind:key="index">
                <li data-slot="tag-input-item" class="ddga-tag-input__item" role="listitem">
                    <span class="ddga-tag ddga-tag--{{ $chipVariant }} ddga-tag--{{ $size === 'lg' ? 'md' : 'sm' }}" data-slot="tag">
                        <span x-text="tag"></span>
                        @unless ($locked)
                            <button type="button" class="ddga-tag__close" x-bind:aria-label="@js($removeLabel ?? __('dga::ui.dismiss'))+' '+tag" x-on:click="remove(index)" x-bind:disabled="pending">{{ \FilamentDga\Support\Dga::glyph('Close') }}</button>
                        @endunless
                    </span>
                    @if ($name)<input type="hidden" name="{{ $name }}" @if ($attributes->has('form')) form="{{ $attributes->get('form') }}" @endif x-bind:value="tag" @disabled($disabled)>@endif
                </li>
            </template>
        </ul>
        <input {{ $field->attributes->except('name')->whereDoesntStartWith($bindings)->class('ddga-tag-input__field') }}
            type="text" data-slot="tag-input" x-model="draft" x-ref="input" x-bind:placeholder="tags.length ? null : @js($placeholder)" @disabled($disabled) @readonly($readOnly)
            @if ($required) x-bind:required="!tags.length" aria-required="true" @endif
            @unless ($locked) x-bind:readonly="pending" x-on:keydown="key($event)" x-on:paste="paste($event)" @endunless>
    </div>
    <div data-slot="tag-input-live" class="ddga-sr-only" role="status" aria-live="polite" x-text="announcement"></div>
    @includeWhen(filled($field->message), 'dga::partials.message')
</div>
