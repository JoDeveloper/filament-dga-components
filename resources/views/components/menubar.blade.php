@props(['items'=>[],'label'=>null,'size'=>'md','variant'=>'default','disabled'=>false,'loop'=>true,'value'=>null,'defaultValue'=>null])
<div {{ $attributes->class('dga ddga-menubar')->merge(['aria-label'=>$label??__('dga::nav.menu')]) }} data-slot="menubar"
    role="menubar" x-data="dgaNavigation" x-modelable="menuValue" x-on:keydown="menuKey($event)" x-on:toggle.capture="menuToggle($event)"
    x-on:resize.window="positionMenus()" x-on:scroll.window="positionMenus()" data-loop="{{ (int)$loop }}"
    x-init="$nextTick(()=>initBar())">
    @foreach($items as $index=>$group)
        @php $popup=\FilamentDga\Support\Dga::id(); @endphp
        <button type="button" class="ddga-menubar__trigger ddga-menubar__trigger--{{ $group['variant'] ?? $variant }}" role="menuitem"
            aria-haspopup="menu" aria-expanded="false" data-option="{{ $group['value'] ?? $index }}" aria-controls="{{ $popup }}" popovertarget="{{ $popup }}" tabindex="-1"
            @if(($value ?? $defaultValue) === ($group['value'] ?? $index)) data-initial @endif
            @disabled($disabled || ($group['disabled'] ?? false))>{{ $group['label'] ?? $index }}</button>
        @include('dga::partials.menu',['prefix'=>'ddga-menubar-menu','items'=>$group['items']??[$group],'menuLabel'=>$group['label']??$index,'depth'=>0])
    @endforeach
    {{ $slot }}
</div>
