@props(['id'=>null,'value'=>null,'defaultValue'=>null,'items'=>[],'label'=>null,'placeholder'=>null,'emptyMessage'=>null,'description'=>null,'loop'=>false,'shouldFilter'=>true,'filter'=>null,'filterComponentKey'=>null,'dialog'=>false,'shortcut'=>null,'trigger'=>null,'defaultOpen'=>false,'open'=>null,'disabled'=>false,'disablePointerSelection'=>false,'vimBindings'=>true])
@php
    $uid = \FilamentDga\Support\Dga::id($id);
    $label ??= __('dga::nav.search');
    $bindings = ['x-model','wire:model','x-on:dga-', '@dga-'];
@endphp
<div class="dga dga-contents" x-data="dgaCommand" x-modelable="current" {{ $attributes->whereStartsWith($bindings) }} @if($dialog && $shortcut !== false) x-on:keydown.window="shortcut($event)" data-shortcut="{{ $shortcut ?? 'k' }}" @endif>
    @if($dialog)
        <x-dga::button aria-haspopup="dialog" x-ref="opener" aria-controls="{{ $uid }}-dialog" x-bind:aria-expanded="String(expanded)"
            :disabled="$disabled" x-on:click="toggleDialog()">{{ $trigger ?? $label }}</x-dga::button>
        <dialog id="{{ $uid }}-dialog" x-ref="commandDialog" aria-label="{{ $label }}" class="ddga-command-dialog"
            @if($description) aria-describedby="{{ $uid }}-description" @endif
            x-on:click.self="toggleDialog()" x-on:close="closed()" x-bind:open="expanded"
            @if($open??$defaultOpen) data-initial-open @endif>
            @if($description)<p class="ddga-sr-only" id="{{ $uid }}-description">{{ $description }}</p>@endif
    @endif
    <div data-slot="command" {{ $attributes->whereDoesntStartWith($bindings)->class(['ddga-command','ddga-command--dialog'=>$dialog]) }} data-loop="{{ (int)$loop }}" data-filter="{{ (int)$shouldFilter }}" data-vim="{{ (int)$vimBindings }}"
         x-ref="command" data-initial="{{ $value ?? $defaultValue }}"
         @if(is_string($filter)) data-scorer="{{ $filter }}" @endif
         @if($filterComponentKey) data-component="{{ $filterComponentKey }}" @endif>
        <div class="ddga-command__input-wrapper">
            {{ \FilamentDga\Support\Dga::glyph('Search', ['class' => 'ddga-command__search-icon']) }}
            <input class="ddga-command__input" x-ref="input" role="combobox" autocomplete="off" @disabled($disabled) placeholder="{{ $placeholder ?? $label }}" aria-label="{{ $label }}" aria-autocomplete="list"
                aria-expanded="true" aria-controls="{{ $uid }}-list" x-bind:aria-activedescendant="activeId" x-on:input="if (!$event.isComposing) findCommands($el.value,null,false,true)" x-on:keydown="commandKey($event)" />
        </div>
        <div class="ddga-command__list" x-ref="list" x-show="!failed" x-bind:aria-busy="String(busy)" id="{{ $uid }}-list" role="listbox" aria-label="{{ $label }}">
            @foreach($items as $key=>$entry)
                @php $group = $entry['items'] ?? [$entry]; @endphp
                <div role="group" @if($entry['forceMount'] ?? false) data-force-mount @endif data-index="{{ $loop->index }}" class="ddga-command__group" @isset($entry['items']) aria-label="{{ $entry['label'] }}" @endisset>
                    @isset($entry['items'])<div cmdk-group-heading aria-hidden="true">{{ $entry['label'] }}</div>@endisset
                    @foreach($group as $item)
                        @php $item = is_array($item) ? $item : ['label'=>$item]; @endphp
                        <div class="ddga-command__item" role="option" id="{{ $uid }}-{{ $loop->parent->index }}-{{ $loop->index }}"
                            @if($item['forceMount'] ?? false) data-force-mount @endif
                            data-command-key="{{ $loop->parent->index }}.{{ $loop->index }}" data-index="{{ $loop->index }}"
                            data-keywords="{{ json_encode(array_values((array) ($item['keywords'] ?? [])), JSON_THROW_ON_ERROR) }}" data-value="{{ $item['value'] ?? $item['label'] }}"
                            data-href="{{ isset($item['href']) ? \FilamentDga\Support\Dga::url($item['href']) : '' }}"
                            data-disabled="{{ ($disabled || ($item['disabled']??false))?'true':'false' }}" aria-disabled="{{ ($disabled || ($item['disabled']??false))?'true':'false' }}"
                            x-bind:aria-selected="String(activeId===$el.id)" x-bind:data-selected="String(activeId===$el.id)"
                            @unless($disablePointerSelection) x-on:pointermove="highlightCommand($el)" @endunless x-on:click="chooseCommand($el)">
                            @if(isset($item['startIcon']) || isset($item['icon']))<span class="ddga-command__item-icon">{{ $item['startIcon'] ?? $item['icon'] }}</span>@endif
                            <span class="ddga-command__item-label">{{ $item['label'] }}</span>
                            @isset($item['shortcut'])<kbd class="ddga-command__item-shortcut">{{ $item['shortcut'] }}</kbd>@endisset
                        </div>
                    @endforeach
                </div>
            @endforeach
            {{ $slot }}
        </div>
        <div class="ddga-command__empty" role="status" x-cloak x-show="empty && !busy && !failed">{{ $emptyMessage ?? __('dga::nav.empty') }}</div>
        <div class="ddga-command__empty" role="alert" x-cloak x-show="failed">{{ __('dga::nav.filter_failed') }}</div>
    </div>
    @if($dialog)</dialog>@endif
</div>
