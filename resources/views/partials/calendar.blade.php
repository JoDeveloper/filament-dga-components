@php
    $field = new \FilamentDga\Support\FieldState($kind,$attributes,$id,$name,$error,$errorMessage,$helperText,$errors ?? null);
    $initial = $value ?? $defaultValue;
    $date = fn ($d) => $d instanceof DateTimeInterface ? $d->format('Y-m-d') : $d;
    $minValue = $date($minValue);
    $maxValue = $date($maxValue);
    $initial = !$range ? $date($initial) : ['from'=>$date($initial['from'] ?? $initial['start'] ?? null),'to'=>$date($initial['to'] ?? $initial['end'] ?? null)];
    $names = $range ? ['from'=>$startName ?? ($name ? $name.'[from]' : null),'to'=>$endName ?? ($name ? $name.'[to]' : null)] : ['from'=>$name];
    $base = 'ddga-'.$kind;
    $locked = $disabled || $readOnly;
@endphp
<div class="dga ddga-field" data-slot="{{ $kind }}-field"
    x-data="dgaCalendar(@js($initial),@js($range),@js($calendar ?? $defaultCalendar),@js($minValue),@js($maxValue),@js((bool)$showSecondaryCalendar))"
    x-modelable="current" {{ $attributes->whereStartsWith(['wire:model','x-model','x-on:dga-','@dga-']) }}
    x-on:click.outside="hide(false)" x-on:keydown.escape="if (expanded) { $event.preventDefault(); $event.stopPropagation(); hide() }"
    x-on:focusout="if ($event.relatedTarget && !$el.contains($event.relatedTarget)) hide(false)">
    @includeWhen(filled($label), 'dga::partials.label')
    <div x-ref="trigger" data-slot="{{ $kind }}-trigger"
        class="{{ $base }}-trigger {{ $base }}-trigger--{{ $size }} {{ $base }}-trigger--{{ $variant }} {{ $field->invalid ? $base.'-trigger--error' : '' }} {{ $attributes->get('class') }}"
        @if ($disabled) data-disabled @endif @if ($readOnly) data-readonly @endif x-bind:data-pressed="expanded ? '' : null">
        @foreach ($names as $key=>$inputName)
            @php
                $dateId = $field->id.($loop->first ? '' : '-end');
                $describedBy = trim($field->attributes->get('aria-describedby').' '.$dateId.'-spoken');
            @endphp
            @if (!$loop->first)<span class="ddga-date-range-picker__separator" aria-hidden="true">–</span>@endif
            <span class="{{ $base }}__input dga-date-field" data-slot="{{ $kind }}-input{{ $range ? ($loop->first ? '-start' : '-end') : '' }}">
                <input type="date" class="{{ $base }}__segment" data-slot="{{ $kind }}-segment" id="{{ $dateId }}" aria-describedby="{{ $describedBy }}"
                    @if ($loop->first) {{ $field->attributes->except(['id','name','class','aria-label','aria-describedby'])->whereDoesntStartWith(['wire:model','x-model','x-on:dga-','@dga-']) }} @else {{ $field->attributes->only(['aria-invalid','aria-errormessage']) }} @endif
                    aria-label="{{ trim(($label ?? $attributes->get('aria-label') ?? __('dga::ui.date')).' '.($range ? __('dga::ui.'.$key) : '')) }}"
                    @if ($inputName) name="{{ $inputName }}" @endif @if ($form) form="{{ $form }}" @endif
                    @required($required) @disabled($disabled) @readonly($readOnly)
                    x-bind:min="{{ $key === 'to' ? 'from || min' : 'min' }}" x-bind:max="{{ $range && $key === 'from' ? 'to || max' : 'max' }}"
                    x-bind:value="{{ $key }}" x-on:input="edit('{{ $key }}',$el.value)" x-bind:class="{{ $key }} && 'dga-date-hidden'"
                    @unless ($locked) x-on:keydown.alt.down.prevent="show()" @endunless>
                <span id="{{ $dateId }}-spoken" hidden x-text="{{ $key }} ? @js(__('dga::ui.date_value')).concat(' · ', hijri ? @js(__('dga::ui.hijri')) : @js(__('dga::ui.gregorian')), ' · ', describe({{ $key }})) : ''"></span>
                <span x-show="{{ $key }}" class="dga-date-display" aria-hidden="true" x-cloak>
                    <template x-for="(segment,index) in format({{ $key }})" x-bind:key="index">
                        <span class="{{ $base }}__segment" x-bind:data-type="segment==='/'?'literal':null" x-text="segment"></span>
                    </template>
                </span>
            </span>
        @endforeach
        <button type="button" class="{{ $base }}__open" data-slot="{{ $kind }}-trigger-button" x-ref="button" @disabled($locked)
            aria-haspopup="dialog" x-bind:aria-expanded="String(expanded)" aria-label="{{ trim(__('dga::ui.open_calendar').' '.($label ?? $attributes->get('aria-label'))) }}"
            aria-controls="{{ $field->id }}-calendar" x-on:click="expanded ? hide() : show()"></button>
    </div>
    <div id="{{ $field->id }}-calendar" popover="manual" class="dga-popup ddga-calendar-popover" data-slot="{{ $kind }}-popover" x-ref="popup"
        role="dialog" aria-label="{{ $label ?? __('dga::ui.date') }}">
        <div class="ddga-calendar-dialog" data-slot="{{ $kind }}-dialog">
            @if ($showCalendarToggle && !$calendar)
                <div class="ddga-calendar-toggle" role="group" aria-label="{{ __('dga::ui.system') }}" data-slot="calendar-toggle">
                    @foreach (['gregorian','hijri'] as $type)
                        <button type="button" class="ddga-calendar-toggle__button" x-on:click="$el.focus({preventScroll:true}); switchCalendar('{{ $type }}')"
                            x-bind:aria-pressed="String(system === '{{ $type }}')" x-bind:data-active="system === '{{ $type }}' ? '' : null">
                            {{ $calendarLabels[$type] ?? __('dga::ui.'.$type) }}
                        </button>
                    @endforeach
                </div>
            @endif
            <div class="ddga-calendar {{ $range ? 'ddga-calendar--range' : '' }}" data-slot="{{ $kind }}-calendar">
                <header class="ddga-calendar__header">
                    <div class="ddga-calendar__nav-selects" data-slot="calendar-nav">
                        <select class="ddga-calendar__select ddga-calendar__month-select" data-slot="calendar-month-select" aria-label="{{ __('dga::ui.month') }}"
                            x-on:change="jump(year,Number($el.value))">
                            <template x-for="item in months" x-bind:key="item.id">
                                <option x-bind:value="item.id" x-bind:selected="item.id === month" x-text="item.label"></option>
                            </template>
                        </select>
                        <span class="ddga-calendar__year-chip">
                            <select class="ddga-calendar__select ddga-calendar__year-select" data-slot="calendar-year-select" aria-label="{{ __('dga::ui.year') }}"
                                x-on:change="jump(Number($el.value),month)">
                                <template x-for="item in years" x-bind:key="item">
                                    <option x-bind:value="item" x-bind:selected="item === year" x-text="item"></option>
                                </template>
                            </select>
                            {{ \FilamentDga\Support\Dga::glyph('ChevronDown', ['class' => 'ddga-calendar__year-chevron']) }}
                        </span>
                    </div>
                    <div class="ddga-calendar__nav-group">
                        @foreach ([-1=>'prev',1=>'next'] as $amount=>$direction)
                            <button type="button" class="ddga-calendar__nav" data-slot="{{ $kind }}-calendar-{{ $direction }}" aria-label="{{ __('dga::ui.'.$direction) }}"
                                x-on:click="step({{ $amount }})">
                                {{ \FilamentDga\Support\Dga::glyph($amount < 0 ? 'ChevronLeft' : 'ChevronRight', ['class' => 'ddga-icon-flip']) }}
                            </button>
                        @endforeach
                    </div>
                </header>
                <table class="ddga-calendar__grid" x-on:keydown="key($event)">
                    <caption class="ddga-sr-only" x-text="caption" aria-live="polite"></caption>
                    <thead><tr><template x-for="label in weekdays"><th scope="col" class="ddga-calendar__weekday" x-text="label"></th></template></tr></thead>
                    <tbody>
                        <template x-for="week in weeks" x-bind:key="week[0].date">
                            <tr>
                                <template x-for="day in week" x-bind:key="day.date">
                                    <td>
                                        <button type="button" class="ddga-calendar__cell" data-slot="{{ $kind }}-day-cell"
                                            x-bind:data-date="day.date" x-bind:tabindex="day.date === cursor ? 0 : -1"
                                            x-bind:aria-label="day.full" x-bind:disabled="day.disabled" x-bind:data-disabled="day.disabled ? '' : null"
                                            x-bind:data-outside-month="day.outside ? '' : null" x-bind:data-today="day.today ? '' : null"
                                            x-bind:aria-pressed="String(selected(day.date))" x-bind:data-selected="selected(day.date) ? '' : null"
                                            x-bind:data-selection-start="from === day.date ? '' : null" x-bind:data-selection-end="to === day.date ? '' : null"
                                            x-on:click="pick(day.date)">
                                            <span class="ddga-calendar__cell-primary" x-text="day.day"></span>
                                            @if ($showSecondaryCalendar)<span class="ddga-calendar__cell-secondary" aria-hidden="true" x-text="day.other"></span>@endif
                                        </button>
                                    </td>
                                </template>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @includeWhen(filled($field->message), 'dga::partials.message')
</div>
