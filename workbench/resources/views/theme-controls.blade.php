@php
    $title = $ar ? 'الخدمات' : 'Services';
    $prompt = $ar ? 'ابحث عن خدمة' : 'Find a service';
    $choices = ['renew' => $ar ? 'تجديد' : 'Renew'];
@endphp
<section aria-label="{{ $title }}">
    <x-dga::command :label="$prompt" :items="array_values($choices)" />
    <x-dga::select :label="$title" :placeholder="$prompt" :options="$choices" />
    @foreach(['default','filled-lighter','filled-darker'] as $variant)
        <x-dga::search-box :label="$title" :placeholder="$prompt" :variant="$variant"/>
        <x-dga::dropdown :label="$title" :placeholder="$prompt" :options="$choices" :variant="$variant" />
    @endforeach
    <x-dga::slider :label="$title" :value="30" show-value />
    <x-dga::sidebar :title="$title" :items="[['label'=>$title, 'href'=>'#outside', 'active'=>true],['label'=>$prompt, 'value'=>'search']]"/>
</section>
