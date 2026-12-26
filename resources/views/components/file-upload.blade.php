@props([
    'id'=>null,'name'=>null,'variant'=>'dropzone','files'=>[],'accept'=>null,'maxSize'=>null,'maxFiles'=>null,'multiple'=>true,
    'disabled'=>false,'required'=>false,'label'=>null,'title'=>null,'description'=>null,'buttonLabel'=>null,
    'error'=>false,'errorMessage'=>null,'removeLabel'=>null,
])
@php
    $field = new \FilamentDga\Support\FieldState('file-upload',$attributes,$id,$name,(bool)$error,$errorMessage,$description,$errors ?? null);
    $drop = $variant === 'dropzone';
    $limit = $multiple ? $maxFiles : 1;
    $buttonLabel ??= __('dga::ui.browse');
    $browseId = $field->id.'-browse';
    $labelId = $attributes->get('aria-labelledby') ?: ($label ? $field->id.'-label' : null);
    $browseName = trim(implode(' ', array_filter([$browseId, $labelId, $required ? $field->id.'-required' : null])));
    $browseDescription = trim($field->attributes->get('aria-describedby').' '.$field->id.'-rejections');
@endphp
<div data-slot="file-upload-field" data-variant="{{ $variant }}" class="dga ddga-field ddga-file-upload"
    {{ $attributes->whereStartsWith(['x-on:dga-','@dga-']) }} x-data="dgaFiles(@js($limit),@js($maxSize),@js($files))"
    x-on:livewire-upload-start="busy = true" x-on:livewire-upload-finish="busy = false" x-on:livewire-upload-error="busy = false" x-on:livewire-upload-cancel="busy = false">
    @if ($drop)@includeWhen(filled($label), 'dga::partials.label')@endif
    <div class="{{ $drop ? 'ddga-file-upload__dropzone' : 'ddga-file-upload__header' }}"
        @if ($drop)
            data-slot="file-upload-dropzone" x-bind:data-dragging="dragging ? 'true' : null"
            x-on:dragover.prevent="dragging = !$refs.input.disabled" x-on:dragleave="dragging = false"
            x-on:drop.prevent="drop($event.dataTransfer.files)" x-on:click="$refs.input.click()"
        @endif @if ($disabled) data-disabled="true" aria-disabled="true" @endif>
        @if ($drop)
            <svg class="ddga-file-upload__border" aria-hidden="true" focusable="false"><rect width="100%" height="100%" rx="4" ry="4"/></svg>
            {{ \FilamentDga\Support\Dga::glyph('Upload', ['class' => 'ddga-file-upload__icon']) }}
            <div class="ddga-file-upload__copy">
                <span class="ddga-file-upload__title">{{ $title ?? __('dga::ui.drop') }}</span>
        @else
            @includeWhen(filled($label), 'dga::partials.label')
        @endif
        @if ($description && !$field->invalid)<span id="{{ $field->id }}-helper" class="ddga-file-upload__description">{{ $description }}</span>@endif
        @if ($drop)
            </div>
            @include('dga::partials.file-browse')
        @endif
    </div>
    @unless ($drop)
        @include('dga::partials.file-browse')
    @endunless
    @if ($required)<span hidden id="{{ $field->id }}-required">{{ __('dga::ui.required') }}</span>@endif
    {{-- The visible button provides the single accessible action. The input owns form and Livewire state. --}}
    <input {{ $field->attributes->whereDoesntStartWith(['x-on:dga-','@dga-','aria-'])->class('ddga-file-upload__input')->merge(['accept'=>$accept]) }}
        data-slot="file-upload-input" x-ref="input" type="file" hidden @if ($multiple) multiple @endif @disabled($disabled) @required($required)
        x-on:change.capture="choose($el.files)" x-on:invalid.prevent="invalid($el.validationMessage)">
    <div role="status" aria-atomic="true" class="ddga-sr-only" x-text="announcement"
        x-ref="live" data-added="{{ __('dga::ui.file_added') }}" data-removed="{{ __('dga::ui.file_removed') }}"></div>
    <ul role="list" class="ddga-file-upload__list" data-slot="file-upload-list" x-ref="list" x-show="rows.length" x-cloak x-bind:aria-busy="String(busy)">
        <template x-for="(row,index) in rows" x-bind:key="index">
            <li class="ddga-file-upload__file" x-bind:class="row.error && 'ddga-file-upload__file--error'" data-slot="file-upload-item">
                <div class="ddga-file-upload__file-main">
                    <span class="ddga-file-upload__file-indicator" x-bind:class="'ddga-file-upload__file-indicator--' + (busy ? 'loading' : row.status)">
                        <x-dga::spinner x-show="busy || row.status === 'loading'"/>
                        <x-dga::glyph name="Check" x-show="!busy && row.status === 'success'"/>
                        <x-dga::glyph name="AlertCircle" x-show="!!row.error"/>
                    </span>
                    <span class="ddga-file-upload__file-name" dir="auto" x-text="row.name"></span>
                    <button type="button" class="ddga-file-upload__file-remove" x-bind:aria-label="@js($removeLabel ?? __('dga::ui.dismiss'))+' '+row.name" @disabled($disabled) x-on:click="remove(index)">
                        {{ \FilamentDga\Support\Dga::glyph('Close') }}
                    </button>
                </div>
                <span class="ddga-file-upload__file-error" role="alert" x-show="row.error" x-text="row.error"></span>
            </li>
        </template>
    </ul>
    @if ($field->invalid)@includeWhen(filled($field->message), 'dga::partials.message')@endif
    <div role="alert" id="{{ $field->id }}-rejections" class="ddga-file-upload__file-error" x-show="errors.length" x-text="errors.join(', ')" x-cloak
        x-ref="messages" data-large="{{ __('dga::ui.file_size') }}" data-type="{{ __('dga::ui.file_type') }}" data-count="{{ __('dga::ui.file_count') }}"></div>
</div>
