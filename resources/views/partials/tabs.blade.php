@php
    $id = \FilamentDga\Support\Dga::id($id ?? null);
    $options = \FilamentDga\Support\FieldState::options($items);
    $current = $value ?? $defaultValue ?? collect($options)->firstWhere('disabled',false)['value'] ?? null;
    $multiple = !$codeMode || count($options) > 1;
@endphp
<div data-slot="tabs" data-orientation="{{ $orientation }}"
    @if ($codeMode) class="ddga-tabs ddga-tabs--md ddga-code-snippet__tabs"
    @else {{ $attributes->class(['dga ddga-tabs','ddga-tabs--'.$size]) }} @endif
    x-data="dgaTabs(@js($current),@js($orientation),@js($activationMode === 'manual'),@js((bool)$overflow))" x-modelable="current">
    @if ($multiple)
        <div class="{{ $overflow ? 'ddga-tabs__list-wrap' : 'dga-tabs-scroll' }}" x-ref="wrap">
            <div class="ddga-tabs__list {{ $fullWidth ? 'ddga-tabs__list--full-width' : '' }} {{ $flush ? 'ddga-tabs__list--flush' : '' }} {{ $codeMode ? 'ddga-code-snippet__tab-list' : '' }}"
                data-slot="tabs-list" data-orientation="{{ $orientation }}" role="tablist" aria-orientation="{{ $orientation }}"
                aria-label="{{ $label ?? $attributes->get('aria-label') ?? __('dga::ui.tabs') }}" x-on:keydown="move($event)" x-ref="list">
                @foreach ($options as $i => $item)
                    <button type="button" role="tab" class="ddga-tabs__trigger" data-slot="tabs-trigger" id="{{ $id }}-tab-{{ $i }}" aria-controls="{{ $id }}-panel-{{ $i }}"
                        data-option="{{ $item['value'] }}" x-bind:tabindex="isActive($el) ? 0 : -1" x-bind:aria-selected="String(isActive($el))"
                        x-bind:data-state="isActive($el) ? 'active' : 'inactive'" x-on:click="activate($el)" @disabled($disabled || $item['disabled'])
                        @if ($disabled || $item['disabled']) data-disabled @endif
                        @if ($overflow) x-bind:class="{{ $i }} >= hiddenFrom && 'ddga-tabs__trigger--overflowed'" @endif>
                        @if (isset($item['startIcon']))<span class="ddga-tabs__icon" aria-hidden="true">{{ $item['startIcon'] }}</span>@endif
                        {{ $item['label'] }}
                        @if (isset($item['endIcon']))<span class="ddga-tabs__icon" aria-hidden="true">{{ $item['endIcon'] }}</span>@endif
                    </button>
                @endforeach
            </div>
            @if ($overflow)
                <label class="ddga-tabs__more dga-overflow" x-cloak x-show="hiddenFrom < {{ count($options) }}">
                    <span class="ddga-tabs__more-button" aria-hidden="true">{{ \FilamentDga\Support\Dga::glyph('MoreHorizontal', ['class' => 'ddga-tabs__more-icon']) }}</span>
                    <select aria-label="{{ $moreLabel ?? __('dga::ui.more_tabs') }}" x-on:change="activate($el.selectedOptions[0])">
                        <option value="" hidden>{{ $moreLabel ?? __('dga::ui.more_tabs') }}</option>
                        @foreach ($options as $i => $item)
                            <option value="{{ $item['value'] }}" data-option="{{ $item['value'] }}" x-bind:hidden="{{ $i }} < hiddenFrom"
                                x-bind:selected="isActive($el)" @disabled($disabled || $item['disabled'])>{{ $item['label'] }}</option>
                        @endforeach
                    </select>
                </label>
            @endif
        </div>
    @endif
    @foreach ($options as $i => $item)
        <div id="{{ $id }}-panel-{{ $i }}" data-option="{{ $item['value'] }}" data-slot="tabs-content"
            @if ($multiple) class="ddga-tabs__content {{ $codeMode ? 'ddga-code-snippet__tab-content' : '' }}" role="tabpanel" tabindex="0" aria-labelledby="{{ $id }}-tab-{{ $i }}"
                x-bind:data-state="isActive($el) ? 'active' : 'inactive'" x-show="isActive($el)" x-cloak @endif>
            @if ($codeMode)
                @include('dga::partials.code',['source'=>$item['code'] ?? ''])
            @else
                {{ $item['content'] ?? $slot }}
            @endif
        </div>
    @endforeach
</div>
