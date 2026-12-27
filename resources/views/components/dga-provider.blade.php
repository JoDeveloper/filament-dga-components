@props(['dir' => null, 'locale' => null, 'mode' => null, 'theme' => null, 'as' => 'div'])
@php
    $element = in_array($as, ['div', 'main', 'section', 'article', 'aside', 'nav', 'header', 'footer', 'span'], true) ? $as : 'div';
    $locale ??= $dir ? ($dir === 'rtl' ? 'ar' : 'en') : app()->getLocale();
    $dir ??= str_starts_with($locale, 'ar') ? 'rtl' : 'ltr';
    $primary = is_array($theme) ? ($theme['primary'] ?? $theme) : $theme;
    $brand = is_string($primary) && in_array($primary, ['sa-green','gray','error','warning','success','info','gold','lavender'], true);
    $palette = is_array($primary) ? $primary : ($primary && !$brand ? [600 => $primary] : []);
@endphp
<{{ $element }} {{ $attributes->class(['dga dga-provider', 'ddga-theme-'.($brand ? $primary : '') => $brand])
    ->merge(['dir' => $dir, 'lang' => str_replace('_','-',$locale), 'data-theme' => $mode, 'style' => $palette ? \FilamentDga\Support\Dga::brandVariables($palette) : null]) }}>{{ $slot }}</{{ $element }}>
