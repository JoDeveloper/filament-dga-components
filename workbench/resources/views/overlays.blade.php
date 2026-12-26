@php
    $menu = [['label'=>'Edit'], ['label'=>'Disabled', 'disabled'=>true], ['label'=>'Other', 'items'=>[['label'=>'Save']]]];
    app()->setLocale('en');
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Overlay examples</title>
    @dgaStyles
    @livewireStyles
    <style>
        body { margin:0; }
        main { padding:4rem 1rem; margin:auto; max-width:62rem; min-height:170vh; }
        section { display:flex; flex-wrap:wrap; gap:1rem; padding-block:1rem; }
        #outside { position:fixed; inset-block-start:10px; left:50%; transform:translateX(-50%); }
    </style>
</head>
<body>
<main class="dga" x-data="{ clicks: 0 }">
    <h1>Overlay examples</h1>
    <button type="button" id="outside" x-on:click="clicks++">Outside <span x-text="clicks"></span></button>
    <button type="button" inert id="preexisting">Inactive</button>
    @foreach ([true, false] as $mode)
        <section id="{{ $mode ? 'blocking' : 'floating' }}" dir="{{ $mode ? 'ltr' : 'rtl' }}">
            <x-dga::modal :modal="$mode" title="Confirm" trigger="Modal">
                <x-dga::button>First</x-dga::button> <x-dga::button>Last</x-dga::button>
            </x-dga::modal>
            <x-dga::drawer :modal="$mode" title="Review" trigger="Drawer">
                <x-dga::button>First</x-dga::button> <x-dga::button>Last</x-dga::button>
            </x-dga::drawer>
            <x-dga::slideout-menu :modal="$mode" title="Navigation" trigger="Slideout" :items="[['label'=>'Requests','href'=>'#requests']]" />
            <x-dga::dropdown-menu :modal="$mode" trigger="Menu" :items="$menu" />
            <x-dga::popover :modal="$mode" trigger="Popover">
                <x-dga::button>First</x-dga::button> <x-dga::button>Last</x-dga::button>
            </x-dga::popover>
        </section>
    @endforeach
    <section id="nested">
        <x-dga::modal title="Details" trigger="Nested">
            <x-dga::popover trigger="Help"><button type="button">OK</button></x-dga::popover>
            <x-dga::dropdown-menu trigger="Actions" :items="$menu" />
            <x-dga::select label="Area" :options="['east'=>'East','west'=>'West']"/>
            <x-dga::drawer title="More details" trigger="More">
                <button type="button" x-on:click="$dispatch('dga-close')">Close details</button>
            </x-dga::drawer>
        </x-dga::modal>
        <x-dga::modal title="Confirm" trigger="Locked" :dismissible="false">Confirm your request.</x-dga::modal>
    </section>
    <section id="tips">
        <x-dga::tooltip trigger="Eligibility" text="Applicants must be registered" :delay-duration="0" />
        <input aria-label="Account number" />
        <x-dga::modal title="Registration" trigger="Registration help">
            <x-dga::help-icon label="Guidance" text="Find this value on the form" />
        </x-dga::modal>
    </section>
    @livewire(\Workbench\OverlayProbe::class)
</main>
@dgaScripts
@livewireScripts
</body>
</html>
