@props(['tone' => 'neutral', 'status' => 'subtle', 'size' => 'md', 'label' => null])
<span data-slot="status-tag" {{ $attributes->class(['dga ddga-status-tag','ddga-status-tag--'.$tone,'ddga-status-tag--'.$status,'ddga-status-tag--'.$size]) }}>
    <span class="ddga-status-tag__dot" aria-hidden="true"></span>
    {{ $label ?? $slot }}
</span>
