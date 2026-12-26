<x-dga::button :id="$browseId" :variant="$drop ? 'secondary' : 'black'" class="ddga-file-upload__browse"
    :aria-labelledby="$browseName" :aria-describedby="$browseDescription"
    :aria-errormessage="$attributes->get('aria-errormessage')" :aria-invalid="$field->invalid ? 'true' : null"
    :disabled="$disabled" x-ref="browse" x-on:click.stop="$refs.input.click()"
    :data-invalid="$field->invalid ? 'true' : null" x-bind:aria-invalid="errors.length || $el.dataset.invalid ? 'true' : null"
    :x-show="($drop || $multiple) ? 'true' : '!rows.length'">
    {{ $buttonLabel }}@if(!$labelId && $attributes->get('aria-label'))<span class="ddga-sr-only"> {{ $attributes->get('aria-label') }}</span>@endif
</x-dga::button>
