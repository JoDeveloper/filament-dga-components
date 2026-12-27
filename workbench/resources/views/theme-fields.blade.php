<x-filament-panels::page>
    <div
        dir="{{ $lang === 'ar' ? 'rtl' : 'ltr' }}"
        lang="{{ $lang }}"
        data-testid="theme-fields-page"
    >
        <form
            wire:submit="save"
            novalidate
            data-testid="theme-fields-form"
        >
            {{ $this->form }}

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <x-filament::button
                    type="submit"
                    wire:loading.attr="disabled"
                    wire:target="save"
                    data-testid="theme-fields-submit"
                >
                    {{ $lang === 'ar' ? 'التحقق من النموذج' : 'Validate sample form' }}
                </x-filament::button>

                <x-filament::button
                    type="button"
                    color="gray"
                    wire:click="resetGallery"
                    data-testid="theme-fields-reset"
                >
                    {{ $lang === 'ar' ? 'إعادة القيم التجريبية' : 'Reset sample values' }}
                </x-filament::button>
            </div>
        </form>

        @if (filled($notice))
            <div
                class="mt-4 rounded-lg border border-success-200 bg-success-50 p-3 text-sm text-success-700 dark:border-success-800 dark:bg-success-950 dark:text-success-300"
                role="status"
                aria-live="polite"
                data-testid="theme-fields-notice"
            >
                {{ $notice }}
            </div>
        @endif
    </div>
</x-filament-panels::page>
