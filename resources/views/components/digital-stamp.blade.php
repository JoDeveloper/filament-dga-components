@props([
    'extension'=>'gov.sa','statement'=>null,'triggerLabel'=>null,'domainTitle'=>null,'domainDescription'=>null,
    'securityTitle'=>null,'securityDescription'=>null,'registrationLabel'=>null,'registrationNumber'=>null,
    'registrationHref'=>null,'logo'=>null,'open'=>null,'defaultOpen'=>false,
])
@php
    $panel = \FilamentDga\Support\Dga::id();
    $extension = in_array($extension,['gov.sa','edu.sa','med.sa','org.sa','sch.sa','sa'],true) ? $extension : 'gov.sa';
@endphp
<section data-slot="digital-stamp" data-extension="{{ $extension }}" {{ $attributes->class('dga ddga-digital-stamp')->merge(['aria-label'=>__('dga::ui.verify')]) }}
    x-data="{ expanded:@js((bool) ($open ?? $defaultOpen)) }" x-modelable="expanded" x-bind:data-state="expanded ? 'open' : 'closed'">
    <div class="ddga-digital-stamp__row">
        <div class="ddga-digital-stamp__lead">
            {{ \FilamentDga\Support\Dga::glyph('SaudiFlag', ['class' => 'ddga-digital-stamp__flag']) }}
            <p class="ddga-digital-stamp__statement">{{ $statement ?? __('dga::ui.stamp') }}</p>
        </div>
        <button type="button" class="ddga-digital-stamp__trigger" aria-controls="{{ $panel }}" x-bind:aria-expanded="String(expanded)"
            x-on:click="expanded = !expanded; $dispatch('dga-open-change',{open:expanded})">
            <span class="ddga-digital-stamp__trigger-label">{{ $triggerLabel ?? __('dga::ui.verify_action') }}</span>
            {{ \FilamentDga\Support\Dga::glyph('ChevronDown', ['class' => 'ddga-digital-stamp__chevron']) }}
        </button>
    </div>
    <div class="ddga-digital-stamp__panel" id="{{ $panel }}" x-cloak x-show="expanded">
        <div class="ddga-digital-stamp__extension">
            @foreach (['domain-verification'=>'Link','security-confirmation'=>'Lock'] as $part=>$glyph)
                <div class="ddga-digital-stamp__column" data-slot="{{ $part }}">
                    <span class="ddga-digital-stamp__icon">{{ \FilamentDga\Support\Dga::glyph($glyph) }}</span>
                    <div class="ddga-digital-stamp__content">
                        @if ($glyph === 'Link')
                            <p class="ddga-digital-stamp__title">
                                @if ($domainTitle){{ $domainTitle }}@else{{ __('dga::ui.domain') }} <strong dir="ltr">.{{ $extension }}</strong>@endif
                            </p>
                            <p class="ddga-digital-stamp__description">{{ $domainDescription ?? __('dga::ui.domain_text') }}</p>
                        @else
                            <p class="ddga-digital-stamp__title">{{ $securityTitle ?? __('dga::ui.secure') }}</p>
                            <p class="ddga-digital-stamp__description">{{ $securityDescription ?? __('dga::ui.secure_text') }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        @if (filled($registrationNumber))
            <div class="ddga-digital-stamp__registration" data-slot="registration">
                @if ($logo)<span class="ddga-digital-stamp__logo" aria-hidden="true">{{ $logo }}</span>@endif
                <div class="ddga-digital-stamp__registration-text">
                    <p class="ddga-digital-stamp__registration-label">{{ $registrationLabel ?? __('dga::ui.registration') }}</p>
                    @if ($registrationHref)
                        <a class="ddga-digital-stamp__registration-link" href="{{ \FilamentDga\Support\Dga::url($registrationHref) }}">{{ $registrationNumber }}</a>
                    @else
                        <span class="ddga-digital-stamp__registration-number">{{ $registrationNumber }}</span>
                    @endif
                </div>
            </div>
        @endif
    </div>
</section>
