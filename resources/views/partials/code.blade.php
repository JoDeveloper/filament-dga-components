@php($lines = explode("\n",(string)$source))
<div class="{{ $inline ? 'dga-contents' : 'ddga-code-snippet__panel' }}" data-slot="code-snippet-panel" x-data="dgaCode">
    @if ($inline)
        <span class="ddga-code-snippet-inline__text">
            @if ($prefix)<span class="ddga-code-snippet-inline__prefix">{{ $prefix }}</span>@endif
            <span class="ddga-code-snippet-inline__command">{{ $source }}</span>
        </span>
    @else
        <div class="ddga-code-snippet__viewport" @if ($maxLines && count($lines)>$maxLines)
            x-bind:class="!expanded && 'ddga-code-snippet__viewport--collapsed'" style="--ddga-code-snippet-max-lines:{{ (int)$maxLines }}" @endif>
            @if ($lineNumbers)
                <div class="ddga-code-snippet__gutter" aria-hidden="true">
                    @foreach ($lines as $line)<span class="ddga-code-snippet__line-number">{{ $loop->iteration }}</span>@endforeach
                </div>
            @endif
            <div class="ddga-code-snippet__scroll" tabindex="0">
                @if($renderCode instanceof Closure)
                    <pre class="ddga-code-snippet__code"><code>{{ $renderCode($source, $item['language'] ?? $item['value'] ?? '') }}</code></pre>
                @else
                    <pre class="ddga-code-snippet__code"><code>@foreach ($lines as $line)<span class="ddga-code-snippet__line {{ preg_match('~^\s*(//|#|/\*|<!--|--)~',$line) ? 'ddga-code-snippet__line--comment' : '' }}">{{ $line }}</span>@endforeach</code></pre>
                @endif
            </div>
        </div>
    @endif
    <button type="button" class="ddga-code-snippet__copy-button ddga-code-snippet__copy-button--{{ $inline ? 'sm' : 'md' }}" data-slot="code-snippet-copy"
        aria-label="{{ $copyLabel ?? __('dga::ui.copy') }}" x-on:click="copy(@js((string)$source))">
        <x-dga::glyph name="Copy" x-show="!copied"/><x-dga::glyph name="Check" x-show="copied" x-cloak/>
    </button>
    <span class="ddga-sr-only" role="status" x-text="copied ? @js($copiedLabel ?? __('dga::ui.copied')) : (failed ? @js(__('dga::ui.failed')) : '')"></span>
    @if (!$inline && $maxLines && count($lines)>$maxLines)
        <button class="ddga-code-snippet__show-more" type="button" x-bind:aria-expanded="String(expanded)" x-on:click="expanded = !expanded">
            <span x-text="expanded ? @js($showLessLabel ?? __('dga::ui.less')) : @js($showMoreLabel ?? __('dga::ui.show_more'))"></span>
            <x-dga::glyph name="ChevronDown" class="ddga-code-snippet__show-more-icon" x-bind:class="expanded && 'ddga-code-snippet__show-more-icon--up'"/>
        </button>
    @endif
</div>
