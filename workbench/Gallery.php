<?php

declare(strict_types=1);

namespace Workbench;

use Filament\Actions\Action;
use Filament\Forms\Components\Field;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use FilamentDga\Components\DgaNotificationToast;
use Illuminate\Support\HtmlString;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Livewire\Attributes\Locked;

class Gallery extends Page
{
    protected string $view = 'gallery';

    #[Locked]
    public string $item = 'button';

    #[Locked]
    public string $state = 'default';

    #[Locked]
    public bool $ar = false;

    public array $data = [];

    public int $saved = 0;

    public function mount(): void
    {
        $this->ar = request('lang') === 'ar';
        app()->setLocale($this->ar ? 'ar' : 'en');
        $this->item = (string) request('item', 'button');
        abort_unless(isset(Examples::catalog()[$this->item]), 404);
        $this->state = (string) request('state', 'default');
        $this->preview->fill();
    }

    public function hydrate(): void
    {
        app()->setLocale($this->ar ? 'ar' : 'en');
    }

    public function preview(Schema $schema): Schema
    {
        $class = Examples::component($this->item);
        $props = Examples::props($this->item, $this->ar, $this->state);
        if ($this->item === 'notification-toast') {
            $component = Action::make('notify')->label($props['title'])->action(fn () => DgaNotificationToast::make()->dga($props)->send());
        } else {
            $component = $class::make('example')->dga($props);
            if ($component instanceof Action && $this->item !== 'link') {
                $component->action(fn () => $this->save());
            }
            if ($this->item === 'field') {
                $component->content(new HtmlString('<input type="text" class="fi-input" name="applicant">'));
            }
        }

        return $schema->components([$component])->statePath('data');
    }

    public function save(): void
    {
        $this->preview->getState();
        $this->saved++;
    }

    public function getHeading(): string
    {
        return '';
    }

    public function getTitle(): string
    {
        return $this->ar ? 'مكتبة المكونات' : 'Component library';
    }

    /** @return array<string, mixed>|null */
    private function comparison(): ?array
    {
        $manifest = __DIR__.'/resources/verification.json';
        if (! is_file($manifest)) {
            return null;
        }

        $report = json_decode(file_get_contents($manifest), true, flags: JSON_THROW_ON_ERROR)[$this->item] ?? null;
        if (! $report) {
            return null;
        }

        // Only show images from this family and the measured configuration.
        // The six contrast pairs also ship with the source documentation.
        $root = dirname(__DIR__);
        $sample = $report['samples'][$this->ar ? 'ar' : 'en'];
        $prefix = "$root/test-results/catalog/$sample-{$this->item}";
        if (! is_file("$prefix-reference.png") && isset($report['contrast'])) {
            $sample = $report['samples']['ar'];
            $prefix = "$root/docs/visual-evidence/{$this->item}";
        }
        if (is_file("$prefix-reference.png") && is_file("$prefix-actual.png")) {
            foreach (['reference', 'actual'] as $role) {
                $report['images'][$role] = 'data:image/png;base64,'.base64_encode(file_get_contents("$prefix-$role.png"));
            }
            [$report['lang'], $report['mode'], $report['width']] = explode('-', $sample);
        }

        return $report;
    }

    protected function getViewData(): array
    {
        $catalog = Examples::catalog();
        $meta = $catalog[$this->item];
        $props = Examples::props($this->item, $this->ar, $this->state);
        $code = Examples::snippets($this->item, $props);
        $text = $props['slot'] ?? '';
        unset($props['slot']);
        $slot = $this->item === 'field' ? '<input type="text" class="fi-input" name="applicant">' : e($text);
        $bladePreview = view('dga::components.'.$this->item, [
            ...$props, 'slot' => new ComponentSlot($slot), 'attributes' => new ComponentAttributeBag,
        ]);

        return compact('meta', 'catalog', 'code', 'bladePreview') + [
            'comparison' => $this->comparison(),
            'isField' => is_a(Examples::component($this->item), Field::class, true),
            'methods' => Examples::methods($this->item),
            'categories' => collect($catalog)->pluck('category')->unique(),
        ];
    }
}
