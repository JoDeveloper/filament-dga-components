@props([
    'id' => null, 'name' => null, 'label' => null, 'helperText' => null, 'error' => false, 'errorMessage' => null,
    'length' => 6, 'groupSizes' => [], 'size' => 'md', 'mask' => false, 'separator' => null, 'value' => null,
    'defaultValue' => '', 'pattern' => '[0-9]*', 'disabled' => false, 'readOnly' => false, 'autoFocus' => false,
    'required' => false, 'form' => null,
])
@php
    $field = new \FilamentDga\Support\FieldState('input-otp', $attributes, $id, $name, $error, $errorMessage, $helperText, $errors ?? null);
    $length = max((int) $length, 1);
    $groups = $groupSizes && array_sum($groupSizes) === $length && min($groupSizes) > 0 ? $groupSizes : [$length];
    $index = 0;
@endphp
<div class="dga ddga-field" data-slot="input-otp-field" x-data="dgaOtp(@js((string) ($value ?? $defaultValue)), @js($length), @js($pattern))"
    x-modelable="current" {{ $attributes->whereStartsWith(['wire:model','x-model','x-on:dga-','@dga-']) }}>
    @includeWhen(filled($label), 'dga::partials.label')
    <div data-slot="input-otp" class="ddga-input-otp ddga-input-otp--{{ $size }} {{ $field->invalid ? 'ddga-input-otp--error' : '' }}">
        <input {{ $field->attributes->whereDoesntStartWith(['wire:model','x-model','x-on:dga-','@dga-'])->class('ddga-input-otp__input')->merge(compact('pattern','form')) }}
            data-slot="input-otp-input" type="text" dir="ltr" inputmode="{{ $pattern === '[0-9]*' ? 'numeric' : 'text' }}"
            autocomplete="one-time-code" maxlength="{{ $length }}" minlength="{{ $length }}"
            x-ref="input" x-bind:value="current ?? ''" x-on:input="change($el)" x-on:focus="focused = true; end()" x-on:pointerup="end()" x-on:blur="focused = false"
            @if ($autoFocus) autofocus @endif @required($required) @disabled($disabled) @readonly($readOnly)>
        <div dir="ltr" aria-hidden="true" data-slot="input-otp-row" class="ddga-input-otp__row">
            @foreach ($groups as $count)
                <div data-slot="input-otp-group" class="ddga-input-otp__group">
                    @for ($i = 0; $i < $count; $i++, $index++)
                        <div data-slot="input-otp-slot" class="ddga-input-otp__slot" x-bind:data-active="active === {{ $index }} ? '' : null" x-bind:data-filled="code[{{ $index }}] ? '' : null">
                            <span x-text="code[{{ $index }}] ? {{ $mask ? "'•'" : "code[$index]" }} : ''"></span>
                            <div x-show="active === {{ $index }} && code.length < {{ $length }}" class="ddga-input-otp__caret"></div>
                        </div>
                    @endfor
                </div>
                @unless ($loop->last)
                    <span class="ddga-input-otp__separator">@if ($separator){{ $separator }}@else<span class="ddga-input-otp__separator-dash"></span>@endif</span>
                @endunless
            @endforeach
        </div>
    </div>
    @includeWhen(filled($field->message), 'dga::partials.message')
</div>
