<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use Filament\Notifications\Notification;
use FilamentDga\Concerns\HasDgaProperties;
use Livewire\Component;

class DgaNotificationToast extends Notification
{
    use HasDgaProperties;

    protected const string COMPONENT = 'notification-toast';

    private bool $hasToastDuration = false;

    public function store(string|Closure $name = 'default'): static
    {
        return $this->dga(['store' => $name]);
    }

    public function duration(int|string|Closure|null $duration): static
    {
        $this->hasToastDuration = true;

        return parent::duration($duration);
    }

    public function toastAction(string|Closure $label, string|Closure $key, string|Closure|null $altText = null): static
    {
        return $this->dga(['action' => compact('label', 'key', 'altText')]);
    }

    public function secondaryToastAction(string|Closure $label, string|Closure $key, string|Closure|null $altText = null): static
    {
        return $this->dga(['secondaryAction' => compact('label', 'key', 'altText')]);
    }

    public function getStoreName(): string
    {
        return $this->getDgaProperty('store', 'default');
    }

    /** @return array<string,mixed> */
    public function toToast(): array
    {
        $status = $this->getStatus();
        $toast = [
            'id' => $this->getId(),
            'title' => $this->getTitle(),
            'description' => $this->getBody(),
            'variant' => match ($status) {
                'danger' => 'destructive',
                'info', 'success', 'warning' => $status,
                default => 'default',
            },
        ];

        if ($this->hasToastDuration) {
            $toast['duration'] = (int) $this->getDuration();
        }

        foreach (['action', 'secondaryAction'] as $name) {
            $action = $this->getDgaProperty($name);
            if (is_array($action) && isset($action['label'])) {
                $toast[$name] = [
                    'key' => (string) $this->evaluate($action['key'] ?? $name),
                    'label' => (string) $this->evaluate($action['label']),
                    'altText' => $this->evaluate($action['altText'] ?? null),
                ];
            }
        }

        return $toast;
    }

    /** Push to the current page from a Livewire request. */
    public function dispatchTo(Component $livewire): static
    {
        $livewire->dispatch('dga-toast', store: $this->getStoreName(), toast: $this->toToast());

        return $this;
    }

    public function dismissFrom(Component $livewire): static
    {
        $livewire->dispatch('dga-toast-dismiss', store: $this->getStoreName(), id: $this->getId());

        return $this;
    }

    /** Native Filament delivery unless a DGA store was explicitly selected. */
    public function send(): static
    {
        if (! array_key_exists('store', $this->dgaProperties)) {
            return parent::send();
        }

        $key = self::sessionKey($this->getStoreName());
        session()->flash($key, [...session()->get($key, []), $this->toToast()]);

        return $this;
    }

    /** @return list<array<string,mixed>> */
    public static function pullToasts(string $store): array
    {
        return session()->pull(self::sessionKey($store), []);
    }

    private static function sessionKey(string $store): string
    {
        return 'filament-dga-toasts-'.hash('sha256', $store);
    }

    protected function configureDgaProperty(string $name, mixed $value): void
    {
        match ($name) {
            'title', 'label' => $this->title($value),
            'slot', 'description', 'body', 'message' => $this->body($value),
            'type', 'status', 'variant' => $this->status(static function (self $notification) use ($value): string {
                $status = $notification->evaluate($value);

                return in_array($status, ['critical', 'destructive', 'error'], true) ? 'danger' : $status;
            }),
            'duration' => $this->duration($value),
            'icon' => $this->icon($value),
            default => null,
        };
    }
}
