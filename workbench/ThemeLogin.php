<?php

declare(strict_types=1);

namespace Workbench;

use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Filament\Auth\Pages\Login;
use Livewire\Attributes\Locked;

/** Exercise Filament's native simple layout without authenticating against a database. */
final class ThemeLogin extends Login
{
    #[Locked]
    public string $lang = 'en';

    public function mount(): void
    {
        $this->lang = request('lang') === 'ar' ? 'ar' : 'en';
        app()->setLocale($this->lang);
        parent::mount();
    }

    public function hydrate(): void
    {
        app()->setLocale($this->lang);
    }

    public function getSubheading(): string
    {
        return $this->lang === 'ar' ? 'معاينة محلية. لا تدخل بيانات حقيقية.' : 'Local preview. Use sample data only.';
    }

    public function authenticate(): ?LoginResponse
    {
        $this->form->getState();
        $this->form->fill();

        return null;
    }
}
