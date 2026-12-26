@props(['size' => 'lg', 'whiteBackground' => true, 'quoteTitle' => null, 'author' => null, 'authorTitle' => null, 'avatar' => null, 'cite' => null])
@php
    $element = $author || $authorTitle ? 'figure' : 'blockquote';
    $source = $cite ? \FilamentDga\Support\Dga::url($cite) : null;
@endphp
<{{ $element }} {{ $attributes->class(['dga ddga-quote', 'ddga-quote--'.$size, 'ddga-quote--tint' => $whiteBackground]) }}
    data-slot="quote" @if ($source && $element === 'blockquote') cite="{{ $source }}" @endif>
    <span aria-hidden="true" class="ddga-quote__mark ddga-quote__mark--open">”</span>
    <span aria-hidden="true" class="ddga-quote__mark ddga-quote__mark--close">”</span>
    @if ($element === 'figure')<blockquote class="ddga-quote__blockquote" data-slot="quote-blockquote" @if ($source) cite="{{ $source }}" @endif>@endif
        <div class="ddga-quote__body" data-slot="quote-body">
            @if ($quoteTitle)<p class="ddga-quote__title" data-slot="quote-title">{{ $quoteTitle }}</p>@endif
            <div class="ddga-quote__content" data-slot="quote-content">{{ $slot }}</div>
        </div>
    @if ($element === 'figure')
        </blockquote>
        <figcaption class="ddga-quote__caption" data-slot="quote-caption">
            @if ($avatar)<span class="ddga-quote__avatar" aria-hidden="true">{{ $avatar }}</span>@endif
            <span class="ddga-quote__author-info">
                @if ($author)<span class="ddga-quote__author">{{ $author }}</span>@endif
                @if ($authorTitle)<span class="ddga-quote__author-title">{{ $authorTitle }}</span>@endif
            </span>
        </figcaption>
    @endif
</{{ $element }}>
