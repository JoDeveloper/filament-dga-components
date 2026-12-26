@props(['title'=>null,'description'=>null,'icon'=>null,'actions'=>null,'open'=>true,'closeLabel'=>null,'live'=>null,
    'variant'=>'default','duration'=>4000,'position'=>'bottom-end','containerized'=>false,'closeButton'=>true,'hideIcon'=>false,'swipeDirection'=>null,
    'store'=>null,'toasts'=>[]])
@php
    $classes = 'dga ddga-notification-toast-viewport ddga-notification-toast-viewport--'.$position.($containerized ? ' ddga-notification-toast-viewport--containerized' : '');
    $content = filled($title) || filled($description) || filled($slot) || filled($actions);
@endphp
@if ($store === null && $content && empty($toasts))
    @php
        $live ??= $variant === 'destructive' ? 'assertive' : 'polite';
    @endphp
    <div data-slot="notification-toast-viewport" data-position="{{ $position }}" class="{{ $classes }}">
        @include('dga::partials.alert', ['kind'=>'notification-toast','type'=>$variant,'toast'=>true,'dismissible'=>$closeButton,'icon'=>$hideIcon ? false : $icon])
    </div>
@else
    @php
        $store ??= 'default';
        $initial = \FilamentDga\Components\DgaNotificationToast::pullToasts($store);
        foreach ($toasts as $item) {
            $initial[] = $item instanceof \FilamentDga\Components\DgaNotificationToast ? $item->toToast() : $item;
        }
        if ($content && $open) {
            $initial[] = ['title'=>$title, 'description'=>$description ?? (string) $slot, 'variant'=>$variant];
        }
        $swipeDirection ??= str_starts_with($position,'top') ? 'up' : 'down';
    @endphp
    <div {{ $attributes->class($classes) }} data-slot="notification-toast-viewport" data-position="{{ $position }}"
        data-store="{{ $store }}" x-data="dgaToastViewport(@js($store),@js((int) $duration),@js($initial))"
        @include('dga::partials.toast-pauses')
        wire:ignore>
        <template x-for="item in items" x-bind:key="item.id">
            <div class="ddga-notification-toast" data-slot="notification-toast" tabindex="-1"
                x-bind:class="'ddga-notification-toast--' + item.variant" x-bind:data-variant="item.variant"
                x-bind:data-state="item.open ? 'open' : 'closed'" x-bind:data-toast-id="item.id"
                x-bind:role="item.variant === 'destructive' ? 'alert' : 'status'"
                x-bind:aria-live="item.variant === 'destructive' ? 'assertive' : 'polite'"
                x-on:keydown.escape.stop="dismiss(item.id)" x-on:touchstart.passive="beginSwipe($event)"
                x-on:touchend="swipe(item.id, $event, @js($swipeDirection))">
                <span class="ddga-notification-toast__stripe" aria-hidden="true"></span>
                <div class="ddga-notification-toast__header">
                    @unless ($hideIcon)
                        <span class="ddga-notification-toast__icon" aria-hidden="true">
                            @foreach (['default'=>'Info','info'=>'Info','success'=>'CheckCircle','warning'=>'AlertCircle','destructive'=>'AlertTriangle'] as $type => $symbol)
                                <template x-if="item.variant === @js($type)">{{ \FilamentDga\Support\Dga::glyph($symbol) }}</template>
                            @endforeach
                        </span>
                    @endunless
                    <div class="ddga-notification-toast__text">
                        <p class="ddga-notification-toast__title" data-slot="notification-toast-title" x-show="item.title" x-text="item.title"></p>
                        <p class="ddga-notification-toast__description" data-slot="notification-toast-description" x-show="item.description" x-text="item.description"></p>
                    </div>
                    @if ($closeButton)
                        <button type="button" class="ddga-notification-toast__close" aria-label="{{ $closeLabel ?? __('dga::ui.dismiss') }}" x-on:click="dismiss(item.id)">
                            {{ \FilamentDga\Support\Dga::glyph('Close') }}
                        </button>
                    @endif
                </div>
                <div class="ddga-notification-toast__actions" data-slot="notification-toast-actions" x-show="item.action || item.secondaryAction">
                    <template x-for="(button,index) in [item.action, item.secondaryAction].filter(Boolean)" x-bind:key="index">
                        <button type="button" class="ddga-notification-toast__action" x-bind:aria-label="button.altText" x-text="button.label" x-on:click="activate(item, button)"></button>
                    </template>
                </div>
            </div>
        </template>
    </div>
@endif
