@php
    $sidebar = $kind==='sidebar';
    $base = $sidebar ? 'ddga-sidebar__menu' : 'ddga-slideout-menu__item';
    $button = $sidebar ? $base.($depth?'-sub':'').'-button' : $base;
@endphp
<ul class="{{ $sidebar ? $base.($depth?'-sub':'') : 'ddga-slideout-menu__list' }}">
    @foreach($items as $item)
        @php
            $children = filled($item['items']??[]);
            $tag = $children || !empty($item['disabled']) || !filled($item['href']??null) ? 'button' : 'a';
        @endphp
        <li class="{{ $sidebar ? $base.'-item' : $base.'-wrapper' }}" @if($children) x-data="{show:@js((bool)($item['expanded']??false))}" @endif>
            <{{ $tag }} @class([$button,$button.'--level-2'=>!$sidebar && $depth>0,$button.'--'.($size??'md')=>$sidebar])
                @if($tag==='a') href="{{ \FilamentDga\Support\Dga::url($item['href']??'#') }}" @else type="button" @disabled($item['disabled']??false) @endif
                @if($children) x-bind:aria-expanded="String(show)" x-on:click="show=!show"
                @elseif($tag==='button') x-on:click="$dispatch('dga-select',{value:@js($item['value'] ?? $item['label'])})" @endif
                @if($item['active']??false) aria-current="page" data-active="true" @endif
                title="{{ $item['label'] }}" aria-label="{{ $item['label'] }}">
                @isset($item['icon']){{ $item['icon'] }}@elseif($sidebar)<x-dga::glyph name="Link" x-show="!expanded" x-cloak/>@endisset
                <span @class(['ddga-slideout-menu__item-label'=>!$sidebar])>{{ $item['label'] }}</span>
                @if($children){{ \FilamentDga\Support\Dga::glyph('ChevronDown', ['class' => 'ddga-slideout-menu__chevron']) }}@endif
                @isset($item['trailing'])<span class="{{ $sidebar?'ddga-sidebar__menu-badge':'ddga-slideout-menu__item-trailing' }}">{{ $item['trailing'] }}</span>@endisset
            </{{ $tag }}>
            @if($children)
                <div x-show="show" x-cloak>@include('dga::partials.links',['items'=>$item['items'],'depth'=>$depth+1])</div>
            @endif
        </li>
    @endforeach
</ul>
