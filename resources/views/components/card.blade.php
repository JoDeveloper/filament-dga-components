@props([
    'variant' => 'default', 'padding' => 'md', 'orientation' => 'vertical', 'align' => 'start', 'interactive' => false,
    'disabled' => false, 'selectable' => false, 'selected' => null, 'defaultSelected' => false,
    'expandable' => false, 'expanded' => null, 'defaultExpanded' => false, 'expandLabel' => null,
    'heading' => null, 'title' => null, 'description' => null, 'icon' => null, 'featured' => false, 'size' => 'md',
    'header' => null, 'footer' => null, 'image' => null, 'details' => null, 'minLines' => null, 'clamp' => null,
])
@php
    $detailId = \FilamentDga\Support\Dga::id();
    $title ??= $heading;
@endphp
<div data-slot="card" data-orientation="{{ $orientation }}" {{ $attributes->class([
    'dga ddga-card','ddga-card--'.$variant,'ddga-card--'.$orientation,'ddga-card--padding-'.$padding => $padding !== 'none',
    'ddga-card--center' => $align === 'center','ddga-card--interactive' => $interactive,'ddga-card--disabled' => $disabled,
    'ddga-card--selectable' => $selectable,'ddga-card--expandable' => $expandable,
]) }}
    @if ($selectable || $expandable || $interactive)
        x-data="{ chosen:@js((bool) ($selected ?? $defaultSelected)), revealed:@js((bool) ($expanded ?? $defaultExpanded)) }"
        @if ($disabled) aria-disabled="true" data-disabled="true" x-on:click.capture.prevent.stop @endif
        @if ($selectable || ($interactive && !$expandable))
            role="{{ $selectable ? 'checkbox' : 'button' }}" tabindex="{{ $disabled ? -1 : 0 }}"
            x-on:keydown.enter.self.prevent="$el.click()" x-on:keydown.space.self.prevent="$el.click()"
        @endif
        @if ($selectable)
            x-modelable="chosen" x-bind:aria-checked="String(chosen)" x-bind:data-state="chosen ? 'checked' : 'unchecked'"
            x-on:click="if (!$event.target.closest('a,button,input,select,textarea')) { chosen = !chosen; $dispatch('dga-change', {value:chosen}) }"
        @endif
        @if ($expandable) x-bind:data-expanded="String(revealed)" @endif
    @endif>
    @if ($selectable)
        <span class="ddga-card__select-indicator" aria-hidden="true">
            <span class="ddga-card__checkbox" x-bind:data-state="chosen ? 'checked' : 'unchecked'"><x-dga::glyph x-show="chosen" name="Check" class="ddga-card__checkbox-check"/></span>
        </span>
    @endif
    @if ($image)<div data-slot="card-image" class="ddga-card__image">{{ $image }}</div>@endif
    @if ($header || $title || $icon || $description)
        <div data-slot="card-header" class="ddga-card__header">
            @if ($icon)<span data-slot="card-icon" class="ddga-card__icon {{ $featured ? 'ddga-card__icon--featured' : '' }} {{ $featured && $size === 'lg' ? 'ddga-card__icon--lg' : '' }}">{{ $icon }}</span>@endif
            @if ($title)<h3 data-slot="card-title" class="ddga-card__title">{{ $title }}</h3>@endif
            @if ($description)
                <p data-slot="card-description" class="ddga-card__description {{ $clamp ? 'ddga-card__description--clamp' : '' }}"
                    @style(['--ddga-card-description-min-lines:'.(int)$minLines => $minLines, '--ddga-card-description-clamp:'.(int)$clamp => $clamp])>{{ $description }}</p>
            @endif
            {{ $header }}
        </div>
    @endif
    @if (filled($slot))<div class="ddga-card__content" data-slot="card-content">{{ $slot }}</div>@endif
    @if ($expandable)
        <div x-show="revealed" x-cloak id="{{ $detailId }}" data-slot="card-expandable-content" class="ddga-card__expandable-content">{{ $details }}</div>
        <div class="ddga-card__expand-row">
            <x-dga::button variant="ghost" size="icon" :aria-label="$expandLabel ?? __('dga::ui.details')" :aria-controls="$detailId"
                x-bind:aria-expanded="String(revealed)" x-on:click="revealed = !revealed; $dispatch('dga-expanded', {open:revealed})" :disabled="$disabled">
                <x-dga::glyph name="ChevronDown" class="ddga-card__chevron" x-bind:class="revealed && 'ddga-card__chevron--up'"/>
            </x-dga::button>
        </div>
    @endif
    @if ($footer)<div class="ddga-card__footer" data-slot="card-footer">{{ $footer }}</div>@endif
</div>
