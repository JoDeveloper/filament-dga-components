@props(['value'=>null,'size'=>null,'tone'=>'default','decimals'=>null,'numerals'=>'latn','currencyLabel'=>null,'locale'=>null,'symbolOnly'=>false,'appearance'=>'plain'])
@php
    $locale ??= app()->getLocale();
    $arabic = str_starts_with($locale,'ar');
    $currencyLabel ??= __('dga::ui.sar');
    $numeric = is_int($value) || is_float($value);
    $visual = $value ?? $slot;
    if ($numeric) {
        $sign = $value < 0 ? '-' : '';
        $number = number_format(abs($value), max(0,min(20,$decimals ?? 3)), '.', ',');
        if ($decimals === null) {
            $number = rtrim(rtrim($number,'0'),'.');
        }
        if ($numerals === 'arab' || ($numerals === 'auto' && $arabic)) {
            $number = strtr($number,array_combine(str_split('0123456789.,'),mb_str_split('٠١٢٣٤٥٦٧٨٩٫٬')));
        }
        $visual = $arabic ? $number.$sign : $sign.$number;
    }
@endphp
@if (!$symbolOnly)
    <span data-slot="saudi-riyal" dir="ltr" {{ $attributes->class(['dga ddga-riyal','ddga-riyal--'.$size => filled($size),'ddga-riyal--'.$tone => $tone !== 'default']) }}>
@endif
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1124.14 1256.39" fill="currentColor" data-slot="saudi-riyal-symbol"
        @if ($symbolOnly)
            role="img" {{ $attributes->class(['dga ddga-riyal-symbol','ddga-riyal-symbol--'.$size=>filled($size),'ddga-riyal-symbol--'.$tone=>$tone!=='default','ddga-riyal-symbol--coin'=>$appearance==='coin'])->merge(['aria-label'=>$currencyLabel]) }}
        @else class="ddga-riyal-symbol ddga-riyal__symbol" aria-hidden="true" @endif>
        <path d="M699.62,1113.02h0c-20.06,44.48-33.32,92.75-38.4,143.37l424.51-90.24c20.06-44.47,33.31-92.75,38.4-143.37l-424.51,90.24Z" />
        <path d="M1085.73,895.8c20.06-44.47,33.32-92.75,38.4-143.37l-330.68,70.33v-135.2l292.27-62.11c20.06-44.47,33.32-92.75,38.4-143.37l-330.68,70.27V66.13c-50.67,28.45-95.67,66.32-132.25,110.99v403.35l-132.25,28.11V0c-50.67,28.44-95.67,66.32-132.25,110.99v525.69l-295.91,62.88c-20.06,44.47-33.33,92.75-38.42,143.37l334.33-71.05v170.26l-358.3,76.14c-20.06,44.47-33.32,92.75-38.4,143.37l375.04-79.7c30.53-6.35,56.77-24.4,73.83-49.24l68.78-101.97v-.02c7.14-10.55,11.3-23.27,11.3-36.97v-149.98l132.25-28.11v270.4l424.53-90.28Z" />
    </svg>
@if (!$symbolOnly)
        <span class="ddga-riyal__value" @if ($numeric) aria-hidden="true" @endif>{{ $visual }}</span>
        <span class="ddga-sr-only">{{ $numeric ? $sign.$number.' ' : '' }}{{ $currencyLabel }}</span>
    </span>
@endif
