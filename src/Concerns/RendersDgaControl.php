<?php

declare(strict_types=1);

namespace FilamentDga\Concerns;

use Closure;
use FilamentDga\Support\Dga;
use Illuminate\Contracts\View\View;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;

trait RendersDgaControl
{
    /** @return array<string, Closure> */
    protected function extractPublicMethods(): array
    {
        if (isset($this->view) && Dga::usesPackageWrapper($this->getView(), 'control')) {
            return [
                'getFieldWrapperView' => $this->getFieldWrapperView(...),
                'getControlView' => $this->getControlView(...),
            ];
        }

        return parent::extractPublicMethods();
    }

    /** @return array<string,mixed> */
    protected function getControlProperties(): array
    {
        return $this->getDgaProps();
    }

    public function getControlView(): View
    {
        $attributes = (new ComponentAttributeBag)
            ->merge($this->getExtraAttributes())
            ->merge($this->getExtraInputAttributes())
            ->merge($this->getAccessibilityAttributes(), escape: false)
            ->merge([
                $this->applyStateBindingModifiers('wire:model') => $this->getStatePath(),
                'aria-label' => strip_tags((string) $this->getLabel()),
                'autofocus' => $this->isAutofocused(),
            ]);

        // Let the native wrapper own the label, helper and Livewire error announcements.
        return view('dga::components.'.$this->getDgaName(), [
            ...$this->getControlProperties(),
            'attributes' => $attributes,
            'slot' => new ComponentSlot,
            'id' => $this->getId(),
            'label' => null,
            'helperText' => null,
            'disabled' => $this->isDisabled(),
            'required' => $this->isRequired(),
            'readOnly' => $this->isReadOnly(),
            'error' => $this->hasValidationError(),
            'errorMessage' => '',
            'value' => $this->getRawState(),
        ]);
    }
}
