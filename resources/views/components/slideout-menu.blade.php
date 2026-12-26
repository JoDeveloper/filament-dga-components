@props(['items'=>[],'side'=>'start','background'=>'gray','modal'=>true,'trigger'=>null,'title'=>null,'description'=>null,'icon'=>null,'footer'=>null,
        'showCloseButton'=>true,'closeLabel'=>null,'open'=>null,'defaultOpen'=>false,'sidebarButton'=>false,'headerButton'=>false,'disabled'=>false,'id'=>null])
@php $uid=\FilamentDga\Support\Dga::id($id); @endphp
<div class="dga dga-contents" x-data="dgaDialog(@js((bool)($open??$defaultOpen)),true)" x-modelable="expanded"
    {{ $attributes->whereStartsWith(['wire:model','x-model','x-on:dga-open-change','@dga-open-change']) }} x-on:dga-close.window="requestClose($event)"
    x-on:dga-open.window="if ($event.detail?.id === $refs.dialog.id) expanded = true">
    @if($headerButton)<div class="ddga-header__menu-button">@endif
    <button type="button" aria-haspopup="dialog" aria-controls="{{ $uid }}" x-ref="trigger" data-slot="slideout-menu-trigger" x-on:click="expanded=!expanded" x-bind:aria-expanded="String(expanded)"
        @class(['ddga-button ddga-button--ghost ddga-button--icon'=>$headerButton,'ddga-sidebar__trigger'=>$sidebarButton,'ddga-button ddga-button--md ddga-button--primary'=>!$headerButton && !$sidebarButton])
        @disabled($disabled) aria-label="{{ $trigger ?? __('dga::nav.menu') }}">
        @if($headerButton){{ \FilamentDga\Support\Dga::glyph('Menu', ['class' => 'ddga-header__glyph']) }}@elseif($sidebarButton){{ \FilamentDga\Support\Dga::glyph('PanelLeft') }}@else{{ $trigger ?? __('dga::nav.menu') }}@endif
    </button>
    @if($headerButton)</div>@endif
    <dialog id="{{ $uid }}" x-ref="dialog" data-slot="slideout-menu-overlay"
            @include('dga::partials.dialog-attributes', ['kind'=>'slideout-menu'])
            {{ $attributes->whereDoesntStartWith(['wire:model','x-model','x-on:dga-open-change','@dga-open-change'])->except('id')->merge(['wire:key'=>'dga-slideout-menu-surface'])->class('dga-dialog ddga-slideout-menu__overlay') }}
            @if($description) aria-describedby="{{ $uid }}-description" @endif
            aria-labelledby="{{ $uid }}-title" x-bind:data-state="state">
        <div data-slot="slideout-menu-content" x-bind:data-state="state" class="ddga-slideout-menu ddga-slideout-menu--{{ $background }} ddga-slideout-menu--{{ $side }}">
            <div class="ddga-slideout-menu__header">
                @if($icon)<span class="ddga-slideout-menu__featured-icon">{{ $icon }}</span>@endif
                <div class="ddga-slideout-menu__header-text">
                    <h2 id="{{ $uid }}-title" class="ddga-slideout-menu__title">{{ $title ?? __('dga::nav.menu') }}</h2>
                    @if($description)<p id="{{ $uid }}-description" class="ddga-slideout-menu__description">{{ $description }}</p>@endif
                </div>
                @if($showCloseButton)<button class="ddga-slideout-menu__close" type="button" x-on:click="expanded=false" aria-label="{{ $closeLabel ?? __('dga::nav.close') }}">{{ \FilamentDga\Support\Dga::glyph('Close') }}</button>@endif
            </div>
            <div class="ddga-slideout-menu__body">
                @include('dga::partials.links',['kind'=>'slideout','depth'=>0])
                {{ $slot }}
            </div>
            @if($footer)<div class="ddga-slideout-menu__footer">{{ $footer }}</div>@endif
        </div>
    </dialog>
</div>
