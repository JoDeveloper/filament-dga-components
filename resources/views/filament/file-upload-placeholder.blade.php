{{-- FilePond owns the label, keyboard interaction and hidden file input. --}}
<span data-dga-upload>
    {{ \FilamentDga\Support\Dga::glyph('Upload', ['class' => 'ddga-file-upload__icon']) }}
    <span class="ddga-file-upload__title">{{ __('dga::ui.drop') }}</span>
    <span class="filepond--label-action dga ddga-button ddga-button--md ddga-button--secondary">{{ __('dga::ui.browse') }}</span>
</span>
