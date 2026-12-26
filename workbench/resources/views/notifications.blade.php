<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Service notifications</title>
    @filamentStyles
    @dgaStyles
    @livewireStyles
    <style>
        main { max-width: 68rem; margin: 2rem auto; padding: 1rem; }
        .stores { display: grid; grid-template-columns: repeat(auto-fit,minmax(min(26rem,100%),1fr)); gap: 1rem; }
        section { position: relative; min-height: 18rem; border: 1px solid #ddd; padding: 1rem; }
        form { max-width: 30rem; margin-block: 1rem; }
        form > button { margin-top: .75rem; padding: .5rem 1rem; border: 1px solid; border-radius: .4rem; }
    </style>
</head>
<body>
<main class="dga">
    <h1>Service notifications</h1>
    <div class="stores">
        <section>
            <h2>Services</h2>
            <x-dga::notification-toast store="services" containerized position="top-start" :duration="0"/>
        </section>
        <section dir="rtl" lang="ar">
            <h2>التنبيهات</h2>
            <x-dga::notification-toast store="inbox" containerized position="bottom-end" close-label="إغلاق" :duration="0"/>
        </section>
    </div>
    <x-dga::notification-toast />
    <section id="inline-toast" x-data="{ notice: false }">
        <h2>Settings</h2>
        <button type="button" x-on:click="notice = true">Show inline notice</button>
        <x-dga::notification-toast title="Settings saved" x-model="notice" :open="false" :duration="750" containerized />
    </section>
    <form id="standalone-tags">
        <x-dga::tag-input label="Cities" name="cities[]" validate="city" :default-value="['Riyadh']" :max="4" :delimiters="[',','-','|']" />
        <button type="reset">Reset cities</button>
    </form>
    @livewire(\Workbench\NotificationForm::class)
</main>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.store('dgaTagValidators', {
            city: (tag, tags) => tag !== 'blocked' && (tag !== 'Dammam' || tags.includes('Jeddah')),
        })
    })
</script>
@dgaScripts
@filamentScripts
@livewireScripts
</body></html>
