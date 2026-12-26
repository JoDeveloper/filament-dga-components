<!doctype html>
<html lang="ar" dir="rtl" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>المظهر والتباين</title>
    @dgaStyles
    @livewireStyles
    <style>
        main { max-inline-size: 44rem; margin: auto; }
        .dga-provider { padding: 1rem; }
        section { display: grid; gap: 1rem; margin-block: 1rem; }
    </style>
</head>
<body>
    <main>
        <div id="outside">خارج نطاق المكوّنات</div>
        <x-dga::dga-provider id="inherited" locale="ar">
            <h1>المظهر والتباين</h1>
            @include('theme-controls',['ar'=>true])
            <x-dga::dga-provider id="light" locale="en" mode="light">
                @include('theme-controls',['ar'=>false])
                <x-dga::dga-provider id="dark" locale="ar" mode="dark">
                    @include('theme-controls',['ar'=>true])
                </x-dga::dga-provider>
            </x-dga::dga-provider>
        </x-dga::dga-provider>
    </main>
    @dgaScripts
    @livewireScripts
</body>
</html>
