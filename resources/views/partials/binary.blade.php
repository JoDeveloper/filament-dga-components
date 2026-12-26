@php
    $field = new \FilamentDga\Support\FieldState($kind, $attributes, $id, $name, $error, $errorMessage, $helperText, $errors ?? null);
    $check = $kind === 'checkbox';
    $initial = $checked ?? $defaultChecked;
    $mixed = $check && ($indeterminate || $initial === 'indeterminate');
@endphp
<div data-slot="{{ $kind }}-field" class="dga ddga-field {{ $labelPosition === 'start' ? 'ddga-switch-field--label-start' : '' }}"
    x-data="{ current: @js(!$mixed && (bool) $initial), mixed: @js((bool)$mixed), get state() { return this.mixed ? 'indeterminate' : (this.current ? 'checked' : 'unchecked') } }"
    x-modelable="current" {{ $attributes->whereStartsWith(['wire:model','x-model']) }}>
    <div class="ddga-{{ $kind }}-row">
        @if ($labelPosition === 'start')@includeWhen(filled($label), 'dga::partials.label')@endif
        <span class="dga-binary ddga-{{ $kind }} {{ $check ? 'ddga-checkbox--'.$size : '' }} {{ $variant === 'neutral' ? 'ddga-checkbox--neutral' : '' }} {{ $checkIcon ? 'ddga-switch--check-icon' : '' }} {{ $field->invalid ? 'ddga-'.$kind.'--error' : '' }}"
            x-bind:data-state="state" @if ($disabled) data-disabled @endif @if ($readOnly) data-readonly @endif>
            <input {{ $field->attributes->whereDoesntStartWith(['wire:model','x-model']) }} type="checkbox" data-slot="{{ $kind }}" @if (!$check) role="switch" @endif
                @if ($value !== null) value="{{ $value }}" @endif @checked(!$mixed && $initial) @disabled($disabled) @required($required)
                @if ($readOnly) aria-readonly="true" x-on:click.prevent @endif
                x-model="current" x-init="$el.indeterminate = mixed" x-on:change="mixed = false; $dispatch('dga-change',{value:$el.checked})">
            @if ($check)
                <span x-show="current || mixed" x-bind:data-state="state" class="ddga-checkbox__indicator" data-slot="checkbox-indicator" aria-hidden="true">
                    {{ \FilamentDga\Support\Dga::glyph('Check', ['class' => 'ddga-checkbox__check']) }}
                    <span class="ddga-checkbox__minus"></span>
                </span>
            @else
                <span class="ddga-switch__thumb" x-bind:data-state="state" data-slot="switch-thumb"></span>
            @endif
        </span>
        @if ($labelPosition !== 'start')@includeWhen(filled($label), 'dga::partials.label')@endif
    </div>
    @includeWhen(filled($field->message), 'dga::partials.message')
</div>
