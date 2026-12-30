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
            @include('dga::partials.calendar-grid')
        </div>
    </div>
    @includeWhen(filled($field->message), 'dga::partials.message')
</div>
