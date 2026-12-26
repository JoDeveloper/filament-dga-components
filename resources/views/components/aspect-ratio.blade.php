@props(['ratio' => 1])
<div data-slot="aspect-ratio" {{ $attributes->class('dga ddga-aspect-ratio')->style(['--ddga-aspect-ratio:'.(is_numeric($ratio) && $ratio > 0 ? (float) $ratio : 1)]) }}>{{ $slot }}</div>
