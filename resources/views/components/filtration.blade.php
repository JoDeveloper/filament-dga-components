@props(['items'=>[],'options'=>[],'trigger'=>null,'label'=>null,'name'=>null,'open'=>null,'defaultOpen'=>false,'overlay'=>true,'size'=>'lg',
    'value'=>null,'defaultValue'=>[],'searchable'=>false,'searchPlaceholder'=>null,'collapseAfter'=>null,'applyLabel'=>null,'clearLabel'=>null,
    'closeOnApply'=>true,'multiple'=>true,'disabled'=>false,'side'=>'bottom','align'=>'start','sideOffset'=>4])
@php
    $uid=\FilamentDga\Support\Dga::id();
    $initial = $value ?? $defaultValue;
    $initial = $multiple ? array_map('strval',(array)$initial) : (is_array($initial) ? ($initial[0] ?? '') : $initial);
@endphp
<div data-slot="filtration" {{ $attributes->class('dga') }} x-data="dgaNavigation" x-modelable="selection" x-init="selection=@js($initial)">
    @if($overlay)
        <x-dga::button class="ddga-filtration__trigger" x-ref="filterTrigger" aria-controls="{{ $uid }}" variant="black" :size="$size" popovertarget="{{ $uid }}" aria-haspopup="dialog" aria-expanded="false" :disabled="$disabled">
            <x-slot:startIcon>{{ \FilamentDga\Support\Dga::glyph('Filter') }}</x-slot:startIcon>
            {{ $trigger ?? __('dga::nav.filter') }}
            <x-slot:endIcon>{{ \FilamentDga\Support\Dga::glyph('ChevronDown') }}</x-slot:endIcon>
        </x-dga::button>
    @endif
    <div id="{{ $uid }}" x-ref="panel" @if($overlay) popover="auto" role="dialog" tabindex="-1" x-on:toggle.self="filterToggle()" x-on:keydown.escape.stop.prevent="closeFilter()" @if(!$disabled && ($open??$defaultOpen)) x-init="$nextTick(()=>$el.showPopover())" @endif @endif
        aria-label="{{ $label ?? __('dga::nav.filter') }}" data-preferred="{{ $side }}" data-side="{{ $side }}" data-align="{{ $align }}" data-offset="{{ (int)$sideOffset }}"
        @class(['ddga-filtration-panel','ddga-popover dga-popup'=>$overlay,'ddga-filtration-panel--inline'=>!$overlay])>
        <fieldset class="ddga-filtration-section" @disabled($disabled)>
            <legend class="ddga-filtration-section__label">{{ $label ?? __('dga::nav.filter') }}
                <span class="ddga-filtration-section__count" x-text="Array.isArray(selection)?selection.length:Number(Boolean(selection))"></span>
            </legend>
            @if($searchable)
                <input type="search" class="ddga-command__input" x-model="query" aria-label="{{ __('dga::nav.search') }}" placeholder="{{ $searchPlaceholder ?? __('dga::nav.search') }}"/>
            @endif
            <div class="{{ $multiple?'ddga-filtration-checkbox-filter__list':'ddga-filtration-option-list' }}">
                @foreach($items ?: $options as $key=>$option)
                    @php $option = is_array($option) ? $option : ['label'=>$option]; @endphp
                    <label data-label="{{ $option['label'] }}" class="{{ $multiple?'ddga-checkbox':'ddga-filtration-option' }}"
                        x-show="query ? $el.dataset.label.toLocaleLowerCase().includes(query.toLocaleLowerCase()) : more || {{ $loop->iteration }} <= {{ (int)($collapseAfter??PHP_INT_MAX) }}">
                        <input type="{{ $multiple?'checkbox':'radio' }}" @disabled($option['disabled']??false)
                            name="{{ ($name??$uid).($multiple?'[]':'') }}" x-model="selection" value="{{ $option['value']??$key }}"/>
                        {{ $option['label'] }}
                        @isset($option['count'])<span class="ddga-filtration-checkbox-filter__count">{{ $option['count'] }}</span>@endisset
                    </label>
                @endforeach
            </div>
            @if($collapseAfter && count($items ?: $options)>$collapseAfter)
                <button type="button" class="ddga-filtration-checkbox-filter__more" x-on:click="more=!more" x-bind:aria-expanded="String(more)">{{ __('dga::nav.more') }}</button>
            @endif
        </fieldset>
        {{ $slot }}
        <div class="ddga-filtration-footer">
            <x-dga::button :disabled="$disabled" variant="ghost" x-on:click="selection=Array.isArray(selection)?[]:''; query=''; $dispatch('dga-clear')">{{ $clearLabel ?? __('dga::nav.clear') }}</x-dga::button>
            <x-dga::button :disabled="$disabled" class="ddga-filtration-footer__apply" x-on:click="$dispatch('dga-apply',{value:selection}); if({{ (int)($overlay && $closeOnApply) }}) closeFilter()">{{ $applyLabel ?? __('dga::nav.apply') }}</x-dga::button>
        </div>
    </div>
</div>
