@props(['items'=>[],'actions'=>null,'fullWidth'=>false,'divider'=>true,'background'=>'default'])
<nav data-slot="second-nav-header" {{ $attributes->class(['dga ddga-second-nav-header','ddga-second-nav-header--primary'=>$background==='primary','ddga-second-nav-header--no-divider'=>!$divider,'ddga-second-nav-header--full-width'=>$fullWidth])->merge(['aria-label'=>__('dga::nav.navigation')]) }}>
    <div class="ddga-second-nav-header__content">
        <div class="ddga-second-nav-header__items">
            @foreach($items as $item)
                <a class="ddga-second-nav-header__item" href="{{ \FilamentDga\Support\Dga::url($item['href']??'#') }}" @if($item['active']??false) aria-current="page" @endif>
                    @isset($item['icon'])<span class="ddga-second-nav-header__icon">{{ $item['icon'] }}</span>@endisset
                    {{ $item['label'] }}
                </a>
            @endforeach
            {{ $slot }}
        </div>
        @if($actions)<div class="ddga-second-nav-header__actions">{{ $actions }}</div>@endif
    </div>
</nav>
