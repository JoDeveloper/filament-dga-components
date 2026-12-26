@props(['shape' => 'text', 'animation' => 'shimmer', 'width' => null, 'height' => null])
@php
    $dimensions = [];
    foreach (compact('width','height') as $prop => $length) {
        if (is_numeric($length)) {
            $length .= 'px';
        }
        if (is_string($length) && preg_match('/^(?:auto|[0-9.]+(?:%|px|r?em|v[wh]|ch))$/D', $length)) {
            $dimensions[] = $prop.':'.$length;
        }
    }
@endphp
<div data-slot="skeleton" aria-hidden="true" {{ $attributes->class(['dga ddga-skeleton','ddga-skeleton--'.$shape,'ddga-skeleton--'.$animation])->style($dimensions) }}></div>
