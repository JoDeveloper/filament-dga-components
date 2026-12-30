@php
    $kind = 'date-picker';
    $type = $options['hasDate'] ? ($options['hasTime'] ? 'datetime' : 'date') : 'time';
    $locked = ($disabled ?? false) || ($readOnly ?? false);
@endphp
<div class="dga dga-picker" data-dga-picker="{{ $type }}"
    x-data="dgaDateTimePicker(@js($value), @js($options))"
    x-modelable="current" {{ $binding ?? '' }}
    x-on:click.outside="hide(false)"
    x-on:focusout="if ($event.relatedTarget && !$el.contains($event.relatedTarget)) hide(false)"
    x-on:keydown.escape="if (expanded) { $event.preventDefault(); $event.stopPropagation(); hide() }">
    <div x-ref="trigger" class="ddga-date-picker-trigger ddga-date-picker-trigger--lg ddga-date-picker-trigger--default"
        data-slot="date-picker-trigger" x-bind:data-pressed="expanded ? '' : null"
        @if ($disabled ?? false) data-disabled @endif @if ($readOnly ?? false) data-readonly @endif>
        <input id="{{ $id }}" x-ref="button" type="text" readonly autocomplete="off" @disabled($disabled ?? false)
            x-bind:value="display()" {{ ($input ?? new \Illuminate\View\ComponentAttributeBag)->class('dga-picker-display') }}
            @unless ($locked)
                role="combobox" aria-haspopup="dialog" aria-controls="{{ $id }}-calendar" x-bind:aria-expanded="String(expanded)"
                x-on:click="expanded ? hide() : show()" x-on:keydown.down.prevent="show()"
                x-on:keydown.space.prevent="show()" x-on:keydown.enter.prevent="show()"
                x-on:keydown.delete.prevent="clear()"
            @endunless>
        @unless ($locked)
            <button type="button" class="dga-picker-clear" x-show="current" x-cloak
                aria-label="{{ __('dga::ui.clear_value') }} · {{ $label }}" x-on:click="clear()">
                <span aria-hidden="true">×</span>
            </button>
        @endunless
    </div>
    @unless ($locked)
        <div id="{{ $id }}-calendar" popover="manual" class="dga-popup ddga-calendar-popover"
            data-slot="date-picker-popover" x-ref="popup" role="dialog" aria-label="{{ $label }}">
            <div class="ddga-calendar-dialog" data-slot="date-picker-dialog">
                @if ($options['hasDate'])
                    @include('dga::partials.calendar-grid', [
                        'range' => false, 'showCalendarToggle' => true, 'calendar' => null,
                        'showSecondaryCalendar' => false,
                    ])
                @endif
                @if ($options['hasTime'])
                    <div class="dga-picker-time">
                        <div dir="ltr" class="dga-picker-parts">
                            @foreach ($options['hasSeconds'] ? ['hour','minute','second'] : ['hour','minute'] as $index => $part)
                                @unless ($loop->first)<span aria-hidden="true">:</span>@endunless
                                <label>
                                    <span>{{ __('dga::ui.'.$part) }}</span>
                                    <input type="number" inputmode="numeric" min="0" max="{{ $index === 0 ? 23 : 59 }}"
                                        step="{{ $options['steps'][$index] ?? 1 }}" x-ref="{{ $part }}" data-dga-time-part="{{ $part }}"
                                        x-bind:value="timePart({{ $index }})" x-on:change="setTime({{ $index }}, $el)"
                                        x-on:focus="$el.select()" x-on:keydown.enter.prevent="$el.blur(); finish()">
                                </label>
                            @endforeach
                        </div>
                        <button type="button" class="dga-picker-done" x-on:click="finish()">{{ __('dga::ui.done') }}</button>
                    </div>
                @endif
            </div>
        </div>
    @endunless
</div>
