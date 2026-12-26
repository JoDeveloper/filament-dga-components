<details class="comparison" data-comparison="{{ $item }}" wire:key="comparison-{{ $item }}-{{ $ar ? 'ar' : 'en' }}">
    <summary>{{ $t('المقارنة البصرية مع المصدر', 'Visual comparison with Dev-DGA') }}</summary>
    <p>
        {{ $t('تطابق Blade مع المصدر الأصلي', 'Blade matches against the original') }}
        <bdi dir="ltr">{{ $comparison['original'] }}/{{ $comparison['total'] }}</bdi>
        · {{ $t('بعد تطبيق الحد الأدنى للتباين في المرجع', 'With minimum text contrast applied to the reference') }}
        <bdi dir="ltr">{{ $comparison['accessible'] }}/{{ $comparison['total'] }}</bdi>
    </p>
    <p>{{ $t('تغطي النتائج الحالة الافتراضية بخمسة عروض وباللغتين والوضعين. لا تتغير اللقطات عند تعديل المعاينة.', 'Results cover the default state at five widths, in both languages and themes. The screenshots stay fixed as you change the live preview.') }}</p>
    @isset($comparison['contrast'])
        <p>
            {{ $t('رفعنا تباين النص ليتجاوز الحد الأدنى المحدد في دليل إتاحة الوصول للهيئة.', 'The text color was adjusted to meet the DGA minimum contrast of 4.5:1.') }}
            <a href="https://dga.gov.sa/sites/default/files/2024-05/Guideline%20For%20Web%20Accessibility%20of%20Digital%20Channels%20Content%20to%20Serve%20People%20with%20Disabilities%20and%20the%20Elderly-V2.0_0.pdf#page=43"
                target="_blank" rel="noopener noreferrer">{{ $t('دليل الهيئة، ص ٤٣', 'DGA guideline, p. 43') }} (PDF)</a>
        </p>
    @endisset
    @isset($comparison['images'])
        <p>
            {{ $comparison['lang'] === 'ar' ? $t('العربية', 'Arabic') : $t('الإنجليزية', 'English') }}
            · {{ $comparison['mode'] === 'dark' ? $t('داكن', 'Dark') : $t('فاتح', 'Light') }}
            · <bdi dir="ltr">{{ $comparison['width'] }} px</bdi>
        </p>
        <div class="pair">
            @foreach (['reference' => 'Dev-DGA React 1.9.0', 'actual' => 'Filament DGA · Blade'] as $role => $name)
                <figure>
                    <figcaption><bdi dir="ltr">{{ $name }}</bdi>
                        @isset($comparison['contrast'])
                            · {{ $t('التباين', 'Contrast') }} <bdi dir="ltr">{{ number_format($comparison['contrast'][$role], 2) }}:1</bdi>
                        @endisset
                    </figcaption>
                    <img loading="lazy" src="{{ $comparison['images'][$role] }}"
                        alt="{{ $ar ? $meta['ar'] : $meta['name'] }} · {{ $name }}" />
                </figure>
            @endforeach
        </div>
    @else
        <p>{{ $t('لتوليد لقطات المقارنة محليًا شغّل', 'Generate local comparison images with') }} <code dir="ltr">npm run catalog</code>.</p>
    @endisset
</details>
