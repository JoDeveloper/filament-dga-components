@php
    $ar = request('lang','ar') === 'ar';
    app()->setLocale($ar ? 'ar' : 'en');
    $text = $ar ? 'طلب جديد' : 'New request';
    $dark = request('mode') === 'dark';
@endphp
<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ $ar ? 'rtl' : 'ltr' }}" data-theme="{{ $dark ? 'dark' : 'light' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $text }}</title>
    @dgaStyles
    @livewireStyles
    <style>body {margin:0} main {padding:16px} section {padding-block:12px}#tag{display:flex}</style>
</head>
<body>
<main class="dga" style="background:var(--ddga-color-background)">
    <section id="button"><x-dga::button>{{ $text }}</x-dga::button></section>
    <section id="tag"><x-dga::tag>{{ $text }}</x-dga::tag></section>
    <section id="text-input"><x-dga::text-input :label="$text" /></section>
    <section id="select"><x-dga::select :label="$text" :placeholder="$text" :options="[1=>$text]" /></section>
    <section id="accordion"><x-dga::accordion :items="[['label'=>$text,'content'=>$text]]" /></section>
    <section id="modal"><x-dga::modal :title="$text" :trigger="$text">{{ $text }}</x-dga::modal></section>
    <section id="table"><x-dga::table :caption="$text" :columns="['name'=>$text]" :rows="[['name'=>$text]]" /></section>
    <section id="logo-placeholder"><x-dga::logo-placeholder :label="$text" /></section>
    <section id="disabled"><x-dga::button disabled>{{ $text }}</x-dga::button></section>
    <section id="loading"><x-dga::button loading>{{ $text }}</x-dga::button></section>
    <section id="error"><x-dga::text-input :label="$text" :error-message="$text" /></section>
    <section id="readonly"><x-dga::text-input :label="$text" :value="$text" read-only /></section>
    <section id="selected"><x-dga::checkbox :label="$text" checked /></section>
    <section id="success"><x-dga::inline-alert type="success" :title="$text">{{ $text }}</x-dga::inline-alert></section>
    <section id="empty"><x-dga::empty-state :title="$text"/></section>
    <section id="expanded"><x-dga::accordion default-value="one" :items="[['label'=>$text,'value'=>'one','content'=>$text]]" /></section>
</main>
@dgaScripts
@livewireScripts
</body></html>
