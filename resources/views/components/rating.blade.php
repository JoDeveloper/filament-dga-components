@props([
    'id' => null, 'name' => null, 'label' => null, 'helperText' => null, 'error' => false, 'errorMessage' => null, 'size' => 'md', 'tone' => 'default',
    'max' => 5, 'value' => null, 'defaultValue' => 0, 'allowHalf' => false, 'disabled' => false, 'readOnly' => false, 'form' => null,
    'icon' => null, 'formatValueText' => null, 'required' => false,
])
@php
    $field = new \FilamentDga\Support\FieldState('rating', $attributes, $id, $name, $error, $errorMessage, $helperText, $errors ?? null);
    $max = max(1, (int) $max);
    $locked = $readOnly || $disabled;
    $star = $icon ?: \FilamentDga\Support\Dga::glyph('Star');
@endphp
<div class="dga ddga-field" data-slot="rating-field"
    x-data="dgaRating(@js((float) ($value ?? $defaultValue)), @js($max), @js((bool) $allowHalf), @js((bool) $locked))"
    x-modelable="current" {{ $attributes->whereStartsWith(['wire:model','x-model','x-on:dga-','@dga-']) }}>
    @if ($label)<span id="{{ $field->id }}-label" class="ddga-rating__label">{{ $label }}</span>@endif
    <div {{ $field->attributes->except('name')->whereDoesntStartWith(['wire:model','x-model','x-on:dga-','@dga-'])->class(['ddga-rating','ddga-rating--'.$size,
        'ddga-rating--brand' => $tone === 'brand','ddga-rating--error' => $field->invalid]) }}
        data-slot="rating" x-on:keydown="key($event)" x-on:pointerleave="hover = null"
        @if ($disabled) data-disabled aria-disabled="true" @endif
        @if ($readOnly)
            role="img" x-bind:aria-label="text"
        @else
            role="slider" tabindex="{{ $disabled ? -1 : 0 }}" aria-valuemin="0" aria-valuemax="{{ $max }}" x-bind:aria-valuenow="Number(current)"
            x-bind:aria-valuetext="text" @if ($label) aria-labelledby="{{ $field->id }}-label" @elseif (!$attributes->has('aria-label')) aria-label="{{ __('dga::ui.rating') }}" @endif
        @endif
        x-ref="track" data-value-text="{{ $formatValueText ? str_replace(':max', (string)$max, $formatValueText) : __('dga::ui.rating_text', ['max' => $max]) }}">
        @for ($i = 0; $i < $max; $i++)
            <span data-slot="rating-star" class="ddga-rating__star" x-bind:data-fill="level({{ $i }})" x-on:pointermove="preview($event,{{ $i }})" x-on:click="pick($event,{{ $i }})">
                @foreach (['bg','fill'] as $layer)
                    <span class="ddga-rating__star-{{ $layer }}" aria-hidden="true">
                        @if ($layer === 'fill')<span class="ddga-rating__star-fg">@endif
                        {{ $star }}
                        @if ($layer === 'fill')</span>@endif
                    </span>
                @endforeach
            </span>
        @endfor
    </div>
    <input type="text" class="ddga-sr-only" aria-hidden="true" tabindex="-1" @if ($name) name="{{ $name }}" @endif @if ($form) form="{{ $form }}" @endif
        x-bind:value="current || ''" @disabled($disabled) @required($required && !$readOnly) x-on:invalid.prevent="$refs.track.focus()">
    @includeWhen(filled($field->message), 'dga::partials.message')
</div>
