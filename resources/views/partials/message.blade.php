@if (filled($field->message))
    @php
        $messageKind = $field->messageKind;
        $icon = in_array($field->kind, ['text-input', 'textarea', 'number-input', 'dropdown', 'field']);
    @endphp
    <p id="{{ $field->id }}-{{ $messageKind }}" data-slot="field-{{ $messageKind }}"
       class="ddga-field__message ddga-field__message--{{ $messageKind }} {{ $icon ? 'ddga-field__message--with-icon' : '' }}"
       @if ($messageKind === 'error') aria-live="polite" @endif>
        @if ($icon)
            <span aria-hidden="true" class="ddga-field__message-icon">
                @if ($messageKind === 'helper' && isset($helperIcon))
                    {{ $helperIcon }}
                @else
                    <x-dga::glyph :name="$messageKind === 'error' ? 'AlertCircle' : (in_array($field->kind, ['field','dropdown']) ? 'Info' : 'HelpCircleGlyph')" width="16" height="16" />
                @endif
            </span>
        @endif
        {{ $field->message }}
    </p>
@endif
