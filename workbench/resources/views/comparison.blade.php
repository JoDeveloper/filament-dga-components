@php
    $ar = request('lang')==='ar';
    $lang=$ar?'ar':'en';
    app()->setLocale($lang);
    $mode=request('mode')==='dark'?'dark':'light';
    $items=array_keys(\Workbench\Examples::catalog());
@endphp
<!doctype html><html lang="{{ $lang }}" dir="{{ $ar?'rtl':'ltr' }}" data-theme="{{ $mode }}"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Comparison</title>
@dgaStyles
@livewireStyles
<style>@include('compare-style')</style>
</head><body><main class="dga">
@foreach($items as $slug)
    @php
        $props=\Workbench\Examples::props($slug,$ar);
        $slot=$slug==='field'?'<input type="text" name="applicant">':e($props['slot']??'');
        if ($slug==='notification-toast') $props+=['containerized'=>true,'duration'=>0,'variant'=>'success'];
        $props['slot']=new Illuminate\View\ComponentSlot($slot);
        $props['attributes']=new Illuminate\View\ComponentAttributeBag;
    @endphp
    <section data-case="{{ $slug }}">{!! view('dga::components.'.$slug,$props)->render() !!}</section>
@endforeach
</main>
@dgaScripts
@livewireScripts
</body></html>
