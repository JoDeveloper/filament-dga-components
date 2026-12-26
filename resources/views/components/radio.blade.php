@props(['id'=>null, 'name'=>null, 'label'=>null, 'helperText'=>null, 'error'=>false, 'errorMessage'=>null,
    'disabled'=>false, 'required'=>false, 'readOnly'=>false, 'value'=>null,'checked'=>null, 'options'=>[], 'defaultValue'=>null,'variant'=>'primary','orientation'=>'vertical'])
@php
    $field = new \FilamentDga\Support\FieldState('radio-group', $attributes, $id, $name, $error, $errorMessage, $helperText, $errors ?? null);
    if (!$options && $value !== null) {
        $options = [(string)$value => $label ?? $value];
        $value = $checked ? $value : $defaultValue;
        $label = null;
    }
    $value ??= $defaultValue;
@endphp
<div class="dga ddga-field" data-slot="radio-group-field" x-data="{ current: @js($value) }" x-modelable="current" {{ $attributes->whereStartsWith(['wire:model','x-model']) }}>
    @if ($label)
        <span class="ddga-radio-group__label" id="{{ $field->id }}-label">{{ $label }}@if ($required)<span class="ddga-radio-group__required" aria-hidden="true">*</span>@endif
        </span>
    @endif
    <div data-slot="radio-group" role="radiogroup" @if(!$label && !$attributes->has('aria-label') && !$attributes->has('aria-labelledby')) aria-label="{{ __('dga::ui.choose') }}" @endif aria-orientation="{{ $orientation }}" @if ($label) aria-labelledby="{{ $field->id }}-label" @endif
        @if ($readOnly) aria-readonly="true" x-on:click.capture.prevent x-on:keydown.capture="if ($event.key !== 'Tab') $event.preventDefault()" @endif
        {{ $field->attributes->except('name')->whereDoesntStartWith(['wire:model','x-model'])->class(['ddga-radio-group','ddga-radio-group--'.$orientation,
            'ddga-radio-group--neutral'=>$variant==='neutral','ddga-radio-group--error'=>$field->invalid,'ddga-radio-group--readonly'=>$readOnly]) }}>
        @foreach (\FilamentDga\Support\FieldState::options($options) as $option)
            @php($uid = $field->id.'-'.$loop->index)
            <div class="ddga-radio-row">
                <span class="ddga-radio dga-binary" x-bind:data-state="String(current) === @js((string) $option['value']) ? 'checked' : 'unchecked'"
                    @if ($disabled || $option['disabled']) data-disabled @endif>
                    <input data-slot="radio" type="radio" name="{{ $name ?? $field->id }}" x-model="current" value="{{ $option['value'] }}" id="{{ $uid }}"
                        @checked((string)$value === (string)$option['value']) @disabled($disabled || $option['disabled']) @required($required)>
                    <span class="ddga-radio__circle" aria-hidden="true">
                        <span class="ddga-radio__indicator" data-slot="radio-indicator" x-show="String(current) === @js((string)$option['value'])">
                            <span class="ddga-radio__dot"></span>
                        </span>
                    </span>
                </span>
                <label class="ddga-radio__label" for="{{ $uid }}">{{ $option['label'] }}</label>
            </div>
        @endforeach
        {{ $slot }}
    </div>
    @includeWhen(filled($field->message), 'dga::partials.message')
</div>
