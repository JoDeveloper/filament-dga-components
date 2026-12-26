@if (filled($label))
    <label for="{{ $field->id }}" id="{{ $field->id }}-label" class="ddga-{{ $field->kind }}__label">
        @if ($required && !in_array($field->kind,['select','input-otp','date-picker','date-range-picker']))<span aria-hidden="true" class="ddga-{{ $field->kind }}__required">*</span>@endif{{ $label }}@if ($required && in_array($field->kind,['select','input-otp','date-picker','date-range-picker']))<span aria-hidden="true" class="ddga-{{ $field->kind }}__required">*</span>@endif
    </label>
@endif
