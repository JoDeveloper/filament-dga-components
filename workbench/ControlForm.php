<?php

declare(strict_types=1);

namespace Workbench;

use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use FilamentDga\Components\DgaCommand;
use FilamentDga\Components\DgaSlider;
use Livewire\Component;

class ControlForm extends Component implements HasSchemas
{
    use InteractsWithSchemas;

    public array $data = [];

    public array $submitted = [];

    public bool $limited = false;

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            DgaCommand::make('services')->label('Find a service')
                ->items(fn (): array => $this->limited
                    ? [['value' => 'review', 'label' => 'Review request', 'keywords' => ['track']]]
                    : [
                        ['value' => 'book', 'label' => 'Book an appointment', 'keywords' => ['request']],
                        ['value' => 'renew', 'label' => 'Renew license', 'keywords' => ['request', 'تجديد']],
                        ['value' => 'request', 'label' => 'New request'],
                    ])
                ->filter(static fn (string $value, string $search, array $keywords): float => match (true) {
                    $search === $value => 1,
                    str_starts_with($value, $search) => 0.8,
                    in_array($search, $keywords, true) => 0.5,
                    default => 0,
                }),
            DgaSlider::make('limits')->label('Limits')->range(0, 10)->step(0.25)
                ->default([2.25, 8.5])->preserveThumbOrder()->minStepsBetweenThumbs(2)
                ->thumbLabels(['From', 'To'])->thumbAlignment(fn (): string => $this->limited ? 'center' : 'edge')
                ->showValue()->formatValue(':value kg')->helperText('Select a range.')->live(),
            DgaSlider::make('endpoint')->label('Endpoint')->range(0, 8)->step(3)->default(6)->showValue(),
            DgaSlider::make('offset')->label('Offset')->range(-10, 10)->default(1)->thumbAlignment('center'),
        ]);
    }

    public function restrict(): void
    {
        $this->limited = true;
        $this->data['limits'] = [3, 5];
    }

    public function save(): void
    {
        $this->submitted = $this->form->getState();
    }

    public function render(): string
    {
        return <<<'BLADE'
            <form id="native-controls" wire:submit="save">
                {{ $this->form }}
                <button type="button" wire:click="restrict">Limit services</button>
                <button type="submit">Save range</button>
                <output id="current">{{ json_encode($data) }}</output>
                <output id="submitted">{{ json_encode($submitted) }}</output>
            </form>
        BLADE;
    }
}
