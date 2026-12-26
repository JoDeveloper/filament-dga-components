@props(['size' => null, 'tone' => null, 'label' => null])
<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" data-slot="spinner"
    {{ $attributes->class(['dga ddga-spinner', 'ddga-spinner--'.$size => filled($size), 'ddga-spinner--'.($tone === 'onColor' ? 'on-color' : $tone) => filled($tone)])
        ->merge($attributes->get('aria-hidden') ? [] : ['role' => 'status', 'aria-label' => $label ?? __('dga::ui.loading')]) }}>
    <circle aria-hidden="true" class="ddga-spinner__track" cx="12" cy="12" r="10" stroke-width="2" />
    <circle aria-hidden="true" class="ddga-spinner__arc" cx="12" cy="12" r="10" stroke-width="2" stroke-linecap="round" stroke-dasharray="47 16" />
</svg>
