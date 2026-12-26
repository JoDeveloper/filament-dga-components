@props(['code'=>null,'renderCode'=>null,'languages'=>[],'inline'=>false,'prefix'=>null,'value'=>null,'defaultValue'=>null,'lineNumbers'=>true,
    'maxLines'=>null,'copyLabel'=>null,'copiedLabel'=>null,'showMoreLabel'=>null,'showLessLabel'=>null,'label'=>null])
@php
    $code ??= html_entity_decode((string)$slot,ENT_QUOTES | ENT_HTML5,'UTF-8');
    $languages = $languages ?: [['code'=>$code,'label'=>'Code','value'=>'code']];
    $languages = array_map(fn ($item) => $item + ['value'=>$item['language'] ?? $item['label'] ?? 'code'], $languages);
@endphp
<div dir="ltr" data-slot="{{ $inline ? 'code-snippet-inline' : 'code-snippet' }}" {{ $attributes->class(['dga',$inline ? 'ddga-code-snippet-inline' : 'ddga-code-snippet']) }}>
    @if ($inline)
        @include('dga::partials.code',['source'=>$code])
    @else
        @include('dga::partials.tabs',['items'=>$languages,'codeMode'=>true,'orientation'=>'horizontal','activationMode'=>'automatic','fullWidth'=>false,'flush'=>false,'disabled'=>false,'overflow'=>false])
    @endif
</div>
