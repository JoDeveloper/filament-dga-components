@php app()->setLocale('en'); @endphp
<!doctype html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Command and range controls</title>
    @filamentStyles
    @dgaStyles
    @livewireStyles
    <style>
        main { max-width: 42rem; margin: 2rem auto; padding: 1rem; }
        section, form { display: grid; gap: 1rem; margin-block: 2rem; }
        form > button { padding: .5rem 1rem; border: 1px solid; border-radius: .4rem; }
        output { overflow-wrap: anywhere; }
    </style>
</head>
<body>
<main class="dga">
    <h1>Service controls</h1>
    @php
        $commands = [
            ['label'=>'Requests', 'items'=>[
                ['label'=>'New', 'value'=>'new', 'keywords'=>['license']],
                ['label'=>'Renew', 'value'=>'renew', 'keywords'=>['license','تجديد']],
            ]],
            ['label'=>'Licenses', 'items'=>[
                ['label'=>'Old license', 'value'=>'license', 'disabled'=>true],
                ['label'=>'My license', 'value'=>'license-list'],
            ]],
        ];
    @endphp
    <section id="local" x-data="{selection:'renew'}">
        <x-dga::command x-model="selection" label="Search" :items="$commands" filter="services" default-value="renew"/>
        <output id="command-value" x-text="selection"></output>
        <button type="button" x-on:click="selection='license-list'">Highlight my license</button>
        <x-dga::command label="All commands" :items="$commands" :should-filter="false" filter="none"/>
        <x-dga::command label="Quick commands" description="Search licenses" :items="$commands" dialog shortcut="m" filter="services"/>
    </section>
    <form id="local-sliders">
        @foreach(['edge-proportional','edge','center'] as $alignment)
            <x-dga::slider :label="$alignment" :name="$alignment" :value="20" :thumb-alignment="$alignment" show-value/>
        @endforeach
        <x-dga::slider label="Crossing" name="cross" :value="[20,70]" :thumb-labels="['Low','High']" show-value format-value=":value%" />
        <x-dga::slider label="Preserved" name="ordered" :value="[20,40,70]" preserve-thumb-order :min-steps-between-thumbs="4" :step="2" show-value/>
        <x-dga::slider label="معكوس" name="rtl" dir="rtl" lang="ar" :value="40"/>
        <x-dga::slider label="Inverted" name="inverted" dir="rtl" inverted :value="40"/>
        <x-dga::slider label="Vertical" name="vertical" orientation="vertical" thumb-alignment="center" :value="40"/>
        <x-dga::slider label="Locked" name="locked" read-only :value="50"/>
        <x-dga::slider label="Disabled" name="disabled" disabled :value="35"/>
        <button type="reset">Reset sliders</button>
    </form>
    <form id="multi-choices" x-data="{ regions: [0, '01'] }">
        @php $regions = [0 => 'North', '01' => 'East', 1 => 'West']; @endphp
        <x-dga::select multiple searchable name="regions[]" label="Regions" :options="$regions" :value="[0, '01']" x-model="regions" />
        <x-dga::dropdown multiple searchable name="areas[]" label="Areas" :options="$regions" :value="[0, '01']" x-model="regions" />
        <button type="button" x-on:click="regions.splice(0, regions.length, 1)">Choose West</button>
        <button type="reset">Reset regions</button>
    </form>
    <section id="events" x-data="{ menu:null, logs:[] }">
        <x-dga::select label="Region" :options="['n'=>'North','s'=>'South']" x-on:dga-open-change="logs.push($event.detail.open)" />
        <x-dga::dropdown label="City" :options="['r'=>'Riyadh','j'=>'Jeddah']" searchable x-on:dga-open-change="logs.push($event.detail.open)" />
        <x-dga::filtration trigger="Filters" label="Status" :options="['pending'=>'Pending','closed'=>'Closed']"
            apply-label="Apply" :side-offset="8" x-on:dga-open-change="logs.push($event.detail.open)" />
        <x-dga::menubar label="Commands" x-model="menu" :items="[
            ['label'=>'Records','value'=>'records','items'=>[['label'=>'Applications']]],
            ['label'=>'Reports','value'=>'reports','items'=>[['label'=>'Export']]],
        ]"/>
        <output id="menu-value" x-text="menu ?? ''"></output>
        <output id="event-log" x-text="JSON.stringify(logs)"></output>
    </section>
    <section id="listeners" x-data="{log:[]}">
        <x-dga::modal title="Record" trigger="Open record" x-on:dga-open-change="log.push(['modal',$event.detail.open])" />
        <x-dga::drawer title="More" trigger="Open drawer" x-on:dga-open-change="log.push(['drawer',$event.detail.open])" />
        <x-dga::popover title="Details" trigger="Open details" x-on:dga-open-change="log.push(['popover',$event.detail.open])" />
        <x-dga::slideout-menu title="Navigation" trigger="Open navigation" :items="[['label'=>'Home','href'=>'#local']]" x-on:dga-open-change="log.push(['slideout-menu',$event.detail.open])"/>
        <x-dga::dropdown-menu trigger="Open actions" :items="[['label'=>'Save']]" x-on:dga-open-change="log.push(['dropdown-menu',$event.detail.open])" />
        <output id="dialog-log" x-text="JSON.stringify(log)"></output>
    </section>
    <section id="bound-fields" x-data="{ log:[] }">
        <x-dga::number-input label="Days" :value="1" x-on:dga-change="log.push(['number',$event.detail.value])"/>
        <x-dga::input-otp label="Code" :length="4" x-on:dga-change="log.push(['code',$event.detail.value])" x-on:dga-complete="log.push(['complete',$event.detail.value])"/>
        <x-dga::search-box label="Search services" x-on:dga-search="log.push(['search',$event.detail.value])" x-on:dga-clear="log.push(['clear'])"/>
        <x-dga::rating label="Quality" :value="2" x-on:dga-change="log.push(['quality',$event.detail.value])"/>
        <x-dga::file-upload label="Documents" x-on:dga-files-added="log.push(['upload'])"/>
        <output id="field-log" x-text="JSON.stringify(log)"></output>
    </section>
    @livewire(\Workbench\ControlForm::class)
</main>
@dgaScripts
<script>
    window.DgaCommand.registerFilter('services',(value,search,keywords) =>
        value.startsWith(search) ? 1 : keywords.includes(search) ? (value==='renew' ? .75 : .5) : 0)
</script>
@filamentScripts
@livewireScripts
</body>
</html>
