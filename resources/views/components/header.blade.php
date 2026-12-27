@props(['items'=>[],'fullWidth'=>false,'brand'=>null,'title'=>null,'actions'=>null,'href'=>'/','label'=>null,'background'=>'default'])
<header data-slot="header" {{ $attributes->class(['dga ddga-header','ddga-header--full-width'=>$fullWidth]) }}
    x-data="{menu:null}" x-on:keydown.escape="if(menu!==null){$refs['item'+menu]?.focus();menu=null}" x-on:click.outside="menu=null">
    <div class="ddga-header__content">
        <x-dga::slideout-menu :items="$items" :title="$title" :header-button="true"/>
        <a class="ddga-header__brand" href="{{ \FilamentDga\Support\Dga::url($href) }}">
            @if($brand){{ $brand }}@else<x-dga::logo-placeholder :label="$title" />@endif
        </a>
        <nav class="ddga-header__nav" aria-label="{{ $label ?? __('dga::nav.header') }}">
            <ul class="ddga-header__list">
                @foreach($items as $item)
                    @php $child = filled($item['items']??[]); @endphp
                    <li class="ddga-header__list-item">
                        <{{ $child ? 'button':'a' }} class="ddga-header__item"
                            @if($child) type="button" x-ref="item{{ $loop->index }}" x-bind:aria-expanded="String(menu==={{ $loop->index }})" x-on:click="menu=menu==={{ $loop->index }}?null:{{ $loop->index }}"
                            @else href="{{ \FilamentDga\Support\Dga::url($item['href']??'#') }}" @endif
                            @if($item['active']??false) data-selected="true" aria-current="page" @endif>
                            @isset($item['icon'])<span class="ddga-header__icon">{{ $item['icon'] }}</span>@endisset
                            <span class="ddga-header__label">{{ $item['label'] }}</span>
                            @if($child){{ \FilamentDga\Support\Dga::glyph('ChevronDown', ['class' => 'ddga-header__chevron']) }}@endif
                            <span class="ddga-header__indicator"></span>
                        </{{ $child ? 'button':'a' }}>
                        @if($child)
                            <div x-show="menu==={{ $loop->index }}" x-cloak @class(['ddga-header__submenu','ddga-header__submenu--dark'=>$background==='dark'])>
                                <div class="ddga-header__submenu-content">
                                    <ul class="ddga-header__submenu-list">
                                        @foreach($item['items'] as $entry)
                                            <li><a class="ddga-header__submenu-item" href="{{ \FilamentDga\Support\Dga::url($entry['href']??'#') }}">
                                                @isset($entry['icon'])<span aria-hidden="true" @class(['ddga-header__submenu-icon', 'ddga-header__submenu-icon--boxed' => ($entry['iconStyle'] ?? 'simple') === 'boxed'])>{{ $entry['icon'] }}</span>@endisset
                                                <span class="ddga-header__submenu-item-label">{{ $entry['label'] }}</span>
                                                @isset($entry['description'])<span class="ddga-header__submenu-desc">{{ $entry['description'] }}</span>@endisset
                                            </a></li>
                                        @endforeach
                                    </ul>
                                    <button type="button" class="ddga-header__submenu-close" aria-label="{{ __('dga::nav.close') }}" x-on:click="$refs['item'+menu].focus();menu=null">{{ \FilamentDga\Support\Dga::glyph('Close') }}</button>
                                </div>
                            </div>
                        @endif
                    </li>
                @endforeach
            </ul>
        </nav>
        <div class="ddga-header__actions">
            @if (is_array($actions))
                @foreach ($actions as $action)
                    @php($iconOnly = ($action['iconOnly'] ?? false) && filled($action['icon'] ?? null))
                    <a @class(['ddga-header__item', 'ddga-header__item--action',
                            'ddga-header__item--icon-only' => $iconOnly,
                            'ddga-header__item--icon-top' => ($action['iconPosition'] ?? 'inline') === 'top'])
                        @if ($action['disabled'] ?? false) role="link" aria-disabled="true"
                        @else href="{{ \FilamentDga\Support\Dga::url($action['href'] ?? '#') }}" @endif
                        @if ($action['active'] ?? false) data-selected="true" aria-current="page" @endif
                        @if ($iconOnly) aria-label="{{ $action['label'] }}" @endif>
                        @isset($action['icon'])<span class="ddga-header__icon" aria-hidden="true">{{ $action['icon'] }}</span>@endisset
                        @unless ($iconOnly)<span class="ddga-header__label">{{ $action['label'] }}</span>@endunless
                        <span class="ddga-header__indicator"></span>
                    </a>
                @endforeach
            @else
                {{ $actions ?? $slot }}
            @endif
        </div>
    </div>
</header>
