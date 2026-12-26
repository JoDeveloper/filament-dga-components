<div @if ($prefix==='ddga-dropdown-menu' && $depth===0)
        data-slot="dropdown-menu-content" popover="manual" x-ref="menu" data-dga-modal="{{ $modal ? 'true' : 'false' }}"
        wire:key="dga-dropdown-menu-surface" x-bind:data-state="expanded ? 'open' : 'closed'"
    @else popover="auto" @endif
    role="menu" aria-label="{{ $menuLabel }}" tabindex="-1" id="{{ $popup }}" data-depth="{{ $depth }}"
    data-align="{{ $align ?? 'start' }}" data-side="{{ $side ?? 'bottom' }}" data-offset="{{ (int)($sideOffset??4) }}"
    @class([$prefix,'dga-popup',$prefix.'--'.($size??'md')=>$prefix==='ddga-menubar-menu'])>
    @foreach($items as $key=>$entry)
        @php
            $item = is_array($entry) ? $entry : ['label'=>$entry];
            $kind = $item['type'] ?? 'item';
            $sub = isset($item['items']) ? \FilamentDga\Support\Dga::id() : null;
            $check = in_array($kind,['checkbox','radio'],true);
            $inactive = $item['disabled'] ?? false;
            $tag = isset($item['href']) && !$sub && !$inactive ? 'a' : 'button';
        @endphp
        @if($kind==='separator')
            <div role="separator" class="{{ $prefix }}__separator"></div>
        @elseif($kind==='label')
            <div class="{{ $prefix }}__group-label">{{ $item['label'] }}</div>
        @else
            <{{ $tag }} role="menuitem{{ $check?$kind:'' }}" tabindex="-1" data-value="{{ $item['value'] ?? $key }}"
                @class([$prefix.'__item',$prefix.'__item--sub'=>(bool)$sub,$prefix.'__item--checkable'=>$check])
                @if($tag==='a') href="{{ \FilamentDga\Support\Dga::url($item['href']) }}" @else type="button" @disabled($inactive) @endif
                @if($check) aria-checked="{{ ($item['checked']??false)?'true':'false' }}" data-group="{{ $item['group']??'default' }}" @endif
                @if($inactive) data-disabled="" aria-disabled="true" @endif
                @if($item['destructive']??false) data-destructive="" @endif
                @if($sub) aria-haspopup="menu" aria-expanded="false" aria-controls="{{ $sub }}" popovertarget="{{ $sub }}" @else x-on:click="pickMenu($el)" @endif
                x-on:focus="$el.setAttribute('data-highlighted','')" x-on:blur="$el.removeAttribute('data-highlighted')">
                @if($check)<span class="{{ $prefix }}__indicator"><x-dga::glyph name="Check" class="{{ $prefix }}__indicator-icon"/></span>@endif
                @if(isset($item['icon']) || isset($item['startIcon']))<span class="{{ $prefix }}__icon" aria-hidden="true">{{ $item['icon'] ?? $item['startIcon'] }}</span>@endif
                <span class="{{ $prefix }}__label">{{ $item['label'] ?? $key }}</span>
                @if($sub)<x-dga::glyph name="ChevronRight" class="{{ $prefix }}__sub-chevron"/>
                @elseif(isset($item['shortcut']) || isset($item['trailing']))<span class="{{ $prefix }}__{{ isset($item['shortcut'])?'shortcut':'trailing' }}">{{ $item['shortcut'] ?? $item['trailing'] }}</span>@endif
            </{{ $tag }}>
            @if($sub)
                @include('dga::partials.menu',['items'=>$item['items'],'popup'=>$sub,'menuLabel'=>$item['label']??$key,'depth'=>$depth+1,'menuSlot'=>''])
            @endif
        @endif
    @endforeach
    {{ $menuSlot ?? '' }}
</div>
