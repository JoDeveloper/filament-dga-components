<x-filament-panels::page>
@php
    $t = fn ($arabic,$english)=>$ar?$arabic:$english;
    $settings = ['item'=>$item,'state'=>$state,'lang'=>$ar?'ar':'en'];
    $url = fn($params)=>url('/dga/gallery').'?'.http_build_query(array_replace($settings,$params));
    $names = ['Actions & buttons'=>'الإجراءات والأزرار','Form inputs'=>'حقول الإدخال','Data display'=>'عرض البيانات','Data visualization'=>'الرسوم البيانية','Feedback'=>'التنبيهات','Overlays'=>'النوافذ','Navigation'=>'التنقل','App shell'=>'هيكل التطبيق','Provider & utilities'=>'الأدوات'];
@endphp
@include('styles')
<div class="library" x-data="{q:'',category:'',width:'100%',direction:@js($ar?'rtl':'ltr'),night:document.documentElement.classList.contains('dark')}" lang="{{ $ar?'ar':'en' }}" dir="{{ $ar?'rtl':'ltr' }}">
    <header class="library-head">
        <div>
            <p class="eyebrow">{{ $t('مشروع مستقل غير رسمي لا يتبع هيئة الحكومة الرقمية', 'Independent, unofficial project. No affiliation with the Digital Government Authority.') }}</p>
            <h1>{{ $this->getTitle() }}</h1>
        </div>
        <nav aria-label="{{ $t('الإعدادات','Settings') }}">
            <a href="{{ url('/dga/services') }}">{{ $t('منصة الخدمات','Service demos') }}</a>
            <a href="{{ url('/screen-reader').'?lang='.($ar ? 'ar' : 'en') }}">{{ $t('اختبار قارئ الشاشة','Screen reader checks') }}</a>
            <a href="{{ $url(['lang'=>$ar?'en':'ar']) }}" lang="{{ $ar ? 'en' : 'ar' }}">{{ $t('English','العربية') }}</a>
            <button type="button" x-on:click="direction=direction==='rtl'?'ltr':'rtl'" x-text="direction==='rtl'?'LTR':'RTL'"></button>
            <button type="button" x-on:click="night=!night;document.documentElement.classList.toggle('dark',night)" x-bind:aria-pressed="String(night)">{{ $t('الوضع الداكن','Dark mode') }}</button>
        </nav>
    </header>
    <div class="catalog">
        <aside aria-label="{{ $t('الفهرس','Catalog') }}">
            <input type="search" x-model="q" placeholder="{{ $t('ابحث عن مكوّن','Search components') }}" aria-label="{{ $t('بحث','Search') }}">
            <select x-model="category" aria-label="{{ $t('الفئة','Category') }}">
                <option value="">{{ $t('كل الفئات','All categories') }} · {{ count($catalog) }}</option>
                @foreach($categories as $category)<option value="{{ $category }}">{{ $ar ? ($names[$category]??$category) : $category }}</option>@endforeach
            </select>
            <nav aria-label="{{ $t('المكونات','Components') }}">
                @foreach($catalog as $key=>$entry)
                    <a href="{{ $url(['item'=>$key,'state'=>'default']) }}" wire:navigate data-category="{{ $entry['category'] }}"
                       x-show="(!category || category===$el.dataset.category) && $el.textContent.toLowerCase().includes(q.toLowerCase())"
                       @if($key===$item) aria-current="page" @endif>
                        <span>{{ $ar?$entry['ar']:$entry['name'] }}</span><small lang="{{ $ar ? 'en' : 'ar' }}" dir="auto">{{ $ar?$entry['name']:$entry['ar'] }}</small>
                    </a>
                @endforeach
            </nav>
        </aside>
        <article>
            <div class="eyebrow">{{ $ar?($names[$meta['category']]??$meta['category']):$meta['category'] }} · {{ $comparison ? $t('أمثلة مختبرة','Tested examples') : $t('مُنفّذ','Implemented') }}</div>
            <h2>{{ $ar?$meta['ar']:$meta['name'] }} <small lang="{{ $ar ? 'en' : 'ar' }}" dir="auto">{{ $ar?$meta['name']:$meta['ar'] }}</small></h2>
            <p><strong>{{ $t('وصف المكوّن الأصلي','Upstream description') }}</strong> · {{ $ar?$meta['descriptionAr']:$meta['description'] }}</p>
            <div class="tools">
                <select aria-label="{{ $t('عرض المعاينة','Preview width') }}" x-model="width">
                    <option value="100%">{{ $t('سطح المكتب','Desktop') }}</option>
                    <option value="768px">{{ $t('جهاز لوحي','Tablet') }}</option>
                    <option value="375px">{{ $t('جوال','Mobile') }}</option>
                </select>
                <select aria-label="{{ $t('الحالة','State') }}" x-on:change="location.assign($el.value)">
                    @foreach(['default'=>['عادي','Default'],'disabled'=>['معطّل','Disabled'],'readonly'=>['للقراءة','Read only'],'loading'=>['تحميل','Loading'],'error'=>['خطأ','Error'],'selected'=>['محدد','Selected'],'expanded'=>['مفتوح','Expanded'],'empty'=>['فارغ','Empty']] as $key=>$pair)
                        <option value="{{ $url(['state'=>$key]) }}" @selected($state===$key)>{{ $t(...$pair) }}</option>
                    @endforeach
                </select>
                @if(!in_array($item,['header','footer','field','logo-placeholder','second-nav-header']))
                    <a href="https://dev-dga-hub.vercel.app/components/{{ $item }}" target="_blank" rel="noopener noreferrer">{{ $t('المصدر','Reference') }} ↗</a>
                @endif
            </div>
            <div class="stage" x-bind:dir="direction" x-bind:style="{maxWidth:width}">
                <section class="sample" data-preview="php">
                    <h3>Filament</h3>
                    {{ $this->preview }}
                    @if($isField)<x-dga::button wire:click="save" wire:loading.attr="disabled">{{ $t('تحقق من البيانات','Validate') }}</x-dga::button>@endif
                    @if($saved)<span role="status">{{ $t('تم الحفظ','Saved') }} · {{ $saved }}</span>@endif
                </section>
                <section class="sample" data-preview="blade">
                    <h3>Blade</h3>
                    {!! $bladePreview !!}
                </section>
            </div>
            @if ($comparison)
                @include('gallery-comparison')
            @endif
            @foreach($code as $i=>$snippet)
                <section class="snippet" x-data="{copied:false}">
                    <h3>{{ $i?'Blade':'PHP' }} <button type="button" x-on:click="navigator.clipboard.writeText($refs.code.textContent).then(()=>copied=true)" x-text="copied?'✓':@js($t('نسخ','Copy'))"></button></h3>
                    <pre dir="ltr"><code x-ref="code">{{ $snippet }}</code></pre>
                </section>
            @endforeach
            <h3>{{ $t('دوال المكوّن','Component methods') }}</h3>
            <p dir="ltr" class="methods">{{ implode('() · ',$methods) }}()</p>
            <h3>{{ $t('إتاحة الوصول','Accessibility') }}</h3>
            <p>{{ $ar ? ($meta['accessibilityAr']??'تحقق من التسمية والتنقل بلوحة المفاتيح واتجاه القراءة.') : ($meta['accessibility']??'Check the accessible name, keyboard order and reading direction.') }}</p>
            <h3>{{ $t('خصائص وأحداث المصدر','Upstream properties and events') }}</h3>
            @foreach($meta['props'] as $part=>$props)
                <details @if($loop->first) open @endif dir="ltr">
                    <summary>{{ $part }} ({{ count($props) }})</summary>
                    @foreach($props as $p)
                        <div class="property"><b>{{ $p['name'] }}</b> <code>{{ $p['type'] }}</code>
                            @isset($p['defaultValue'])<small> = {{ $p['defaultValue'] }}</small>@endisset
                            <p>{{ $p['description'] }}</p>
                        </div>
                    @endforeach
                </details>
            @endforeach
        </article>
    </div>
</div>
</x-filament-panels::page>
