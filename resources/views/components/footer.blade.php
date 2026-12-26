@props(['items'=>[],'background'=>'default','caption'=>null,'logos'=>null,'meta'=>null,'legal'=>null,'icons'=>null])
<footer data-slot="footer" {{ $attributes->class(['dga ddga-footer','ddga-footer--dark'=>$background==='dark']) }}>
    <div class="ddga-footer__content">
        @if($items)
            <nav class="ddga-footer__nav" aria-label="{{ __('dga::nav.navigation') }}">
                @foreach($items as $group)
                    <div class="ddga-footer__column">
                        <div class="ddga-footer__group">
                            @isset($group['items'])<h3 class="ddga-footer__group-label">{{ $group['label'] }}</h3>@endisset
                            <ul class="ddga-footer__links">
                                @foreach($group['items'] ?? [$group] as $item)
                                    <li class="ddga-footer__list-item">
                                        <a @class(['ddga-footer__link','ddga-footer__link--underline'=>$item['underline']??false])
                                            href="{{ \FilamentDga\Support\Dga::url($item['href']??'#') }}">{{ $item['label'] }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endforeach
                @if($icons)<div class="ddga-footer__icons">{{ $icons }}</div>@endif
            </nav>
        @endif
        <div class="ddga-footer__legal">
            <div class="ddga-footer__legal-info">
                @if($legal)<div class="ddga-footer__legal-links">{{ $legal }}</div>@endif
                <p class="ddga-footer__caption">{{ $caption ?? $slot }}</p>
                @if($meta)<div class="ddga-footer__meta">{{ $meta }}</div>@endif
            </div>
            @if($logos)<div class="ddga-footer__logos">{{ $logos }}</div>@endif
        </div>
    </div>
</footer>
