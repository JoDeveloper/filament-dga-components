@props(['items'=>[], 'orientation'=>'horizontal','appearance'=>'circles','current'=>null])
<ol role="list" data-slot="progress-indicator" data-orientation="{{ $orientation }}" data-appearance="{{ $appearance }}"
    {{ $attributes->class(['dga ddga-progress-indicator','ddga-progress-indicator--'.$orientation,'ddga-progress-indicator--'.$appearance])->merge(['aria-label'=>__('dga::nav.steps')]) }}>
    @foreach($items as $item)
        @php
            $item = is_array($item) ? $item : ['label'=>$item];
            $state = $item['state'] ?? ($loop->iteration == $current ? 'current' : ($loop->iteration < $current ? 'completed' : 'upcoming'));
        @endphp
        <li class="ddga-progress-indicator__step ddga-progress-indicator__step--{{ $state }}" data-state="{{ $state }}" @if($state==='current') aria-current="step" @endif>
            <span aria-hidden="true" class="ddga-progress-indicator__indicator">
                {{ \FilamentDga\Support\Dga::glyph('Check', ['class' => 'ddga-progress-indicator__indicator-check']) }}
                <span class="ddga-progress-indicator__indicator-number">{{ $item['step'] ?? $loop->iteration }}</span>
            </span>
            <div class="ddga-progress-indicator__content">
                <span class="ddga-progress-indicator__title"><span class="ddga-sr-only">{{ __('dga::nav.step_number', ['number' => $item['step'] ?? $loop->iteration]) }}@if(in_array($state, ['completed','upcoming'], true)) · {{ __('dga::nav.'.$state) }}@endif · </span>{{ $item['title'] ?? $item['label'] ?? '' }}</span>
                @isset($item['description'])<span class="ddga-progress-indicator__description">{{ $item['description'] }}</span>@endisset
            </div>
        </li>
    @endforeach
    {{ $slot }}
</ol>
