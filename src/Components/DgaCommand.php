<?php

declare(strict_types=1);

namespace FilamentDga\Components;

use Closure;
use Filament\Support\Components\Attributes\Exposed;
use FilamentDga\Concerns\HasDgaItems;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Renderless;

class DgaCommand extends DgaComponent
{
    use HasDgaItems;

    protected const string COMPONENT = 'command';

    /**
     * A registered client scorer or a PHP scorer called with (value, search, keywords).
     * PHP receives only configured commands. The client supplies a query, never a callable.
     */
    public function filter(string|Closure|null $filter): static
    {
        return $this->dga(['filter' => $filter]);
    }

    protected function configureDgaProperty(string $name, mixed $value): void
    {
        if ($name === 'filter' && $value instanceof Closure) {
            // Defer scoring until the user searches, bypassing eager configuration evaluation.
            $this->dgaProperties['filter'] = static fn (): Closure => $value;

            return;
        }

        parent::configureDgaProperty($name, $value);
    }

    public function getDgaView(): View
    {
        $view = parent::getDgaView();
        if ($this->getDgaProperty('filter') instanceof Closure) {
            $view->with('filterComponentKey', $this->getKey() ?? throw new \LogicException('Give a server-filtered command a unique schema key.'));
        }

        return $view;
    }

    /** @return array<string,float> */
    #[Exposed]
    #[Renderless]
    public function scoreCommands(string $search): array
    {
        $filter = $this->getDgaProperty('filter');
        if (! $filter instanceof Closure || ! $this->getDgaProperty('shouldFilter', true) ||
            $this->isDisabled() || $this->isHidden() || blank($search)) {
            return [];
        }

        $scores = [];
        foreach (array_values($this->getDgaProperty('items', [])) as $group => $entry) {
            foreach (array_values($entry['items'] ?? [$entry]) as $index => $item) {
                $item = is_array($item) ? $item : ['label' => $item];
                $score = (float) $filter((string) ($item['value'] ?? $item['label']), $search, array_values((array) ($item['keywords'] ?? [])));
                $scores["{$group}.{$index}"] = is_finite($score) ? max(0.0, min(1.0, $score)) : 0.0;
            }
        }

        return $scores;
    }

    public function value(string|Closure $value): static
    {
        return $this->dga(['value' => $value]);
    }

    public function description(string|Htmlable|Closure $description): static
    {
        return $this->dga(['description' => $description]);
    }

    public function open(bool|Closure $condition = true): static
    {
        return $this->dga(['open' => $condition]);
    }

    public function defaultOpen(bool|Closure $condition = true): static
    {
        return $this->dga(['defaultOpen' => $condition]);
    }

    public function disablePointerSelection(bool|Closure $condition = true): static
    {
        return $this->dga(['disablePointerSelection' => $condition]);
    }

    public function vimBindings(bool|Closure $condition = true): static
    {
        return $this->dga(['vimBindings' => $condition]);
    }

    public function trigger(string|Htmlable|Closure $trigger): static
    {
        return $this->dga(['trigger' => $trigger]);
    }

    public function placeholder(string|Closure $placeholder): static
    {
        return $this->dga(['placeholder' => $placeholder]);
    }

    public function loop(bool|Closure $condition = true): static
    {
        return $this->dga(['loop' => $condition]);
    }

    public function dialog(bool|Closure $condition = true): static
    {
        return $this->dga(['dialog' => $condition]);
    }

    public function shortcut(string|false|Closure $shortcut): static
    {
        return $this->dga(['shortcut' => $shortcut]);
    }

    public function shouldFilter(bool|Closure $condition = true): static
    {
        return $this->dga(['shouldFilter' => $condition]);
    }

    public function emptyMessage(string|Closure $emptyMessage): static
    {
        return $this->dga(['emptyMessage' => $emptyMessage]);
    }

    public function defaultValue(string|Closure $value): static
    {
        return $this->dga(['defaultValue' => $value]);
    }
}
