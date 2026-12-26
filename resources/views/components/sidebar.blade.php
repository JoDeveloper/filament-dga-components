@props(['items'=>[],'title'=>null,'footer'=>null,'side'=>'start','collapsible'=>'icon','variant'=>'sidebar','defaultOpen'=>true,'open'=>null,'mobileBreakpoint'=>768,'keyboardShortcut'=>'b','size'=>'md'])
<div {{ $attributes->class('dga ddga-sidebar-wrapper') }} data-slot="sidebar-wrapper" x-data="dgaNavigation" x-init="initSidebar(@js((bool)($open??$defaultOpen)),{{ max(1,(int)$mobileBreakpoint) }})"
    data-shortcut="{{ $keyboardShortcut===true?'b':$keyboardShortcut }}" x-on:keydown.window="sidebarKey($event)" x-on:resize.window="resizeSidebar()">
    <aside class="ddga-sidebar" data-variant="{{ $variant }}" data-side="{{ $side }}" data-collapsible="{{ $collapsible }}"
        x-bind:data-state="expanded?'expanded':'collapsed'" x-bind:inert="!expanded && $el.dataset.collapsible==='offcanvas'" x-show="!mobile" aria-label="{{ $title ?? __('dga::nav.menu') }}">
        <div class="ddga-sidebar__header">{{ $title }}</div>
        <nav class="ddga-sidebar__content">@include('dga::partials.links',['kind'=>'sidebar','depth'=>0])</nav>
        @if($footer)<div class="ddga-sidebar__footer">{{ $footer }}</div>@endif
    </aside>
    <div class="ddga-sidebar-inset">
        <div x-show="mobile" x-cloak><x-dga::slideout-menu :sidebar-button="true" :items="$items" :side="$side" :title="$title" :footer="$footer"/></div>
        @if($collapsible!=='none')
            <button type="button" class="ddga-sidebar__trigger" x-show="!mobile" x-on:click="toggleSidebar()" x-bind:aria-expanded="String(expanded)" aria-label="{{ __('dga::nav.toggle') }}">{{ \FilamentDga\Support\Dga::glyph('PanelLeft') }}</button>
        @endif
        {{ $slot }}
    </div>
</div>
