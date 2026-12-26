<?php

declare(strict_types=1);

namespace FilamentDga\Tests\Fixtures;

use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use FilamentDga\Components\DgaAction;
use FilamentDga\Components\DgaCard;
use FilamentDga\Components\DgaInputOTP;
use FilamentDga\Components\DgaSelect;
use FilamentDga\Components\DgaTabs;
use FilamentDga\Components\DgaTextInput;
use FilamentDga\Infolists\DgaTagEntry;
use Livewire\Component;

class PermitForm extends Component implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

    public array $data = [];

    public array $submitted = [];

    public bool $approved = false;

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->model(Permit::class)->components([
            DgaCard::make('Request')->schema([
                DgaTagEntry::make('status')->state('<b>Pending</b>')->variant('warning-subtle'),
                DgaSelect::make('department_id')->relationship('department', 'name')->searchable()->preload()->required(),
                DgaTabs::make('Details')->tabs([
                    Tab::make('Guests')->schema([
                        Repeater::make('guests')->defaultItems(0)->schema([
                            DgaTextInput::make('name')->required(),
                        ]),
                    ]),
                    Tab::make('Review')->schema([
                        DgaInputOTP::make('otp')->length(4)->required(),
                        DgaTextInput::make('locked')->default('fixed')->disabled(),
                    ]),
                ]),
            ]),
        ]);
    }

    public function approveAction(): DgaAction
    {
        return DgaAction::make('approve')->label('Approve')->requiresConfirmation()->action(function (): void {
            $this->approved = true;
        });
    }

    public function deniedAction(): DgaAction
    {
        return DgaAction::make('denied')->label('Forbidden operation')->authorize(false)->action(function (): void {
            $this->approved = true;
        });
    }

    public function save(): void
    {
        $this->submitted = $this->form->getState();
    }

    public function render(): string
    {
        return '<div>{{ $this->form }}{{ $this->approveAction }}{{ $this->deniedAction }}<x-filament-actions::modals /></div>';
    }
}
