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
