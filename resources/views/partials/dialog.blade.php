@php($id = \FilamentDga\Support\Dga::id($id))
<div class="dga dga-contents" x-data="dgaDialog(@js((bool) ($open ?? $defaultOpen)), @js((bool) $dismissible))" x-modelable="expanded"
     {{ $attributes->whereStartsWith(['wire:model','x-model','x-on:dga-open-change','@dga-open-change']) }}
     x-on:dga-open.window="if ($event.detail?.id === $refs.dialog.id) expanded = true"
     x-on:dga-close.window="requestClose($event)">
    @if ($trigger !== false)
        <x-dga::button data-slot="{{ $kind }}-trigger" aria-haspopup="dialog" aria-controls="{{ $id }}" x-ref="trigger" x-on:click="expanded = !expanded" x-bind:aria-expanded="String(expanded)"
            :disabled="$disabled">{{ $trigger ?? $title ?? __('dga::ui.open') }}</x-dga::button>
    @endif
    <dialog {{ $attributes->whereDoesntStartWith(['wire:model','x-model','x-on:dga-open-change','@dga-open-change'])->except('id')->merge(['wire:key'=>'dga-dialog-surface'])->class(['dga-dialog', 'ddga-'.$kind.'__overlay']) }}
        id="{{ $id }}" x-ref="dialog"
        @include('dga::partials.dialog-attributes') data-slot="{{ $kind }}-overlay"
        @if ($title) aria-labelledby="{{ $id }}-title" @elseif (!$attributes->has('aria-label')) aria-label="{{ $trigger ?: __('dga::ui.open') }}" @endif
        @if ($description) aria-describedby="{{ $id }}-description" @endif
        x-bind:data-state="state">
        <div data-slot="{{ $kind }}-content" x-bind:data-state="state"
             class="ddga-{{ $kind }} ddga-{{ $kind }}--{{ $size }} {{ $kind === 'drawer' ? 'ddga-drawer--'.$side : ($centered ? 'ddga-modal--centered' : '') }}">
            @if ($title || $icon)
                <div data-slot="{{ $kind }}-header" class="ddga-{{ $kind }}__header">
                    @if ($icon)<span aria-hidden="true" class="ddga-{{ $kind }}__featured-icon">{{ $icon }}</span>@endif
                    @if ($title)<h2 id="{{ $id }}-title" class="ddga-{{ $kind }}__title" data-slot="{{ $kind }}-title">{{ $title }}</h2>@endif
                </div>
            @endif
            <div class="ddga-{{ $kind }}__body" data-slot="{{ $kind }}-body">
                @if ($description)<p id="{{ $id }}-description" class="ddga-{{ $kind }}__description" data-slot="{{ $kind }}-description">{{ $description }}</p>@endif
                {{ $slot }}
            </div>
            @if ($footer)<div class="ddga-{{ $kind }}__footer" data-slot="{{ $kind }}-footer">{{ $footer }}</div>@endif
            @if ($showCloseButton)
                <button type="button" data-slot="{{ $kind }}-close-x" class="ddga-{{ $kind }}__close" aria-label="{{ $closeLabel ?? __('dga::ui.close') }}"
                    x-on:click="expanded = false">{{ \FilamentDga\Support\Dga::glyph('Close') }}</button>
            @endif
        </div>
    </dialog>
</div>
