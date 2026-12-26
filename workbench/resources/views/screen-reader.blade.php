@php
    $ar = request('lang') !== 'en';
    $lang = $ar ? 'ar' : 'en';
    app()->setLocale($lang);
    $mode = request('mode') === 'dark' ? 'dark' : 'light';
    $catalog = \Workbench\Examples::catalog();
    $pages = (int) ceil(count($catalog) / 10);
    $batch = max(0, min($pages, request()->integer('batch')));
    $start = max(0, $batch - 1) * 10;
    $names = array_slice($catalog, $start, $batch ? 10 : null, true);
    $title = $ar ? 'اختبار قارئ الشاشة' : 'Screen reader checks';
    $defaults = compact('lang', 'batch', 'mode');
    $link = fn (array $params) => url('/screen-reader').'?'.http_build_query($params + $defaults);
@endphp
<!doctype html>
<html lang="{{ $lang }}" dir="{{ $ar ? 'rtl' : 'ltr' }}" data-theme="{{ $mode }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · Filament DGA</title>
    @dgaStyles
    @livewireStyles
    <style>
        @include('compare-style')
        body.dga { background:var(--ddga-color-background); color:var(--ddga-text-primary) }
        .reader-bar, .reader-index { padding:var(--ddga-space-4) }
        .reader-bar nav, .reader-walk { display:flex; flex-wrap:wrap; align-items:center; gap:var(--ddga-space-3) }
        .reader-walk { margin-block-start:1rem }
        .reader-walk button, .reader-walk select { color:inherit; background:inherit; border:1px solid currentColor; border-radius:.3rem; padding:.5rem }
        [data-case] [tabindex="-1"]:focus, .reader-index:focus { outline:3px solid currentColor; outline-offset:2px }
        .reader-bar a { padding:var(--ddga-space-2); color:inherit; text-decoration:underline }
        .reader-bar [aria-current] { font-weight:700; text-decoration:none }
        .reader-index { margin:0; background:var(--ddga-color-muted); font-size:1.1rem }
        .reader-bar h1 { font-size:1.5rem }
    </style>
</head>
<body class="dga">
    <header class="reader-bar">
        <h1>{{ $title }}</h1>
        <p>{{ $ar ? 'مشروع مستقل غير رسمي، لا يتبع هيئة الحكومة الرقمية.' : 'Independent, unofficial project. No affiliation with the Digital Government Authority.' }}</p>
        <nav aria-label="{{ $ar ? 'عينات المكونات' : 'Component samples' }}">
            <a href="#sample-{{ $start + 1 }}">{{ $ar ? 'بدء الاختبار' : 'Begin checks' }}</a>
            <a href="{{ $link(['lang'=>$ar ? 'en' : 'ar']) }}" lang="{{ $ar ? 'en' : 'ar' }}">{{ $ar ? 'English' : 'العربية' }}</a>
            <a href="{{ $link(['mode'=>$mode === 'dark' ? 'light' : 'dark']) }}">{{ $ar ? ($mode === 'dark' ? 'الوضع الفاتح' : 'الوضع الداكن') : ($mode === 'dark' ? 'Light mode' : 'Dark mode') }}</a>
            @for($i=0; $i<=$pages; $i++)
                <a href="{{ $link(['batch'=>$i]) }}" @if($i === $batch) aria-current="page" @endif><bdi dir="ltr">{{ $i ? (($i - 1)*10 + 1).'–'.min(count($catalog), $i*10) : ($ar ? 'الكل' : 'All') }}</bdi></a>
            @endfor
        </nav>
        <p id="walk-help">{{ $ar ? 'تنقل يدويًا بين العناوين أو ابدأ جولة تركيز مؤقتة. تتوقف الجولة عند ضغط أي مفتاح أو النقر. يتخطى القارئ هيكل التحميل الزخرفي.' : 'Browse by heading or start a timed focus walk. Any key or click stops the walk. The decorative skeleton is skipped.' }}</p>
        <div class="reader-walk">
            <button id="walk-start" type="button" aria-describedby="walk-help">{{ $ar ? 'بدء جولة التركيز' : 'Start focus walk' }}</button>
            <label for="walk-interval">{{ $ar ? 'الثواني لكل عينة' : 'Seconds per sample' }}</label>
            <select id="walk-interval">
                @foreach([5, 8, 15] as $seconds)<option>{{ $seconds }}</option>@endforeach
            </select>
            <span id="walk-progress"></span>
        </div>
    </header>
    <main>
        @foreach($names as $slug => $meta)
            <h2 tabindex="-1" class="reader-index" id="sample-{{ $start + $loop->iteration }}">{{ $start + $loop->iteration }} · {{ $ar ? $meta['ar'] : $meta['name'] }}</h2>
            @include('fixture')
        @endforeach
    </main>
    <footer class="reader-bar">
        <h2>{{ $ar ? 'نهاية العينات' : 'End of samples' }}</h2>
        @if ($batch > 0 && $batch < $pages)
            <a href="{{ $link(['batch'=>$batch+1]) }}">{{ $ar ? 'المجموعة التالية' : 'Next group' }}</a>
        @endif
        <a href="{{ url('/dga/gallery').'?lang='.$lang }}">{{ $ar ? 'مكتبة المكونات' : 'Component library' }}</a>
    </footer>
    @dgaScripts
    @livewireScripts
    <script>
        // Workbench only. Move native focus without synthesizing speech, names, roles or state.
        const startWalk = document.getElementById('walk-start')
        const progress = document.getElementById('walk-progress')
        const targets = {
            avatar: '[role="img"]', card: 'h3', carousel: '[data-slot="carousel-next"]',
            charts: 'table', 'description-list': 'dt', dropdown: '[role="combobox"]',
            'empty-state': 'h3', header: 'nav a, .ddga-header__brand',
            'inline-alert': '[data-slot="inline-alert-title"]', list: 'li', notification: '[data-slot="notification-lead"]',
            'notification-toast': '[data-slot="notification-toast-title"]', 'number-input': 'input[type="number"]',
            pagination: '[aria-current="page"]', progress: '[role="progressbar"]',
            'progress-indicator': 'li', quote: 'blockquote', select: '[role="combobox"]',
            'structured-list': 'table', table: 'table', 'tag-input': '[data-slot="tag-input"]', timeline: 'li',
        }
        let timer
        function stopWalk() {
            clearTimeout(timer)
            startWalk.removeAttribute('aria-disabled')
        }
        document.addEventListener('keydown', stopWalk, true)
        document.addEventListener('pointerdown', stopWalk, true)
        document.addEventListener('visibilitychange', stopWalk)
        window.addEventListener('blur', stopWalk)
        startWalk.addEventListener('click', () => {
            stopWalk()
            const samples = [...document.querySelectorAll('main [data-case]:not([data-case="skeleton"])')]
            const interval = Number(document.getElementById('walk-interval').value) * 1000
            startWalk.setAttribute('aria-disabled', 'true')
            function step() {
                const sample = samples.shift()
                if (!sample) return stopWalk()
                const selector = targets[sample.dataset.case] ?? 'input:not([type="hidden"]),textarea,button,a[href],[tabindex="0"]'
                const target = [...sample.querySelectorAll(selector)].find(node =>
                    !node.closest('[hidden],[inert],[aria-hidden="true"]') && node.getClientRects().length
                ) ?? sample.firstElementChild
                if (!target.hasAttribute('tabindex') && target.tabIndex < 0) {
                    target.tabIndex = -1
                    target.addEventListener('blur', () => target.removeAttribute('tabindex'), { once: true })
                }
                progress.textContent = sample.previousElementSibling.textContent
                target.scrollIntoView({ block: 'center', behavior: 'instant' })
                target.focus({preventScroll: true})
                if (document.activeElement !== target) return stopWalk()
                timer = setTimeout(() => document.activeElement === target ? step() : stopWalk(), interval)
            }
            step()
        })
    </script>
</body>
</html>
