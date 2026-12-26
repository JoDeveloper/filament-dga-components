<?php

declare(strict_types=1);

use Illuminate\Support\Str;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Workbench\Examples;

// Use the workbench examples for both the preview and the code tabs.
$catalog = Examples::catalog();

function demoProps(string $slug, array $props): array
{
    if ($slug === 'pagination') {
        $props['href'] = '?page={page}';
    }
    if ($slug === 'notification-toast') {
        $props += ['containerized' => true, 'duration' => 0];
    }

    return $props;
}

function demoStripLivewire(string $value): string
{
    $value = preg_replace(
        '/\s+wire:[^\s=]+(?:\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+))?/',
        '',
        $value,
    ) ?? $value;

    return preg_replace(
        '/\s+x-on:livewire-upload-[^\s=]+(?:\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+))?/',
        '',
        $value,
    ) ?? $value;
}

function demoPortablePhp(string $php): string
{
    // Examples::snippets adds a Livewire action for the interactive workbench.
    // The portable demo shows the component API without that server callback.
    $php = preg_replace('/\n\s*->action\(fn \(\) => \$this->save\(\)\)/', '', $php) ?? $php;

    return trim($php);
}

function demoSample(string $slug, bool $arabic, array $props): array
{
    $props = demoProps($slug, $props);
    [$php, $blade] = Examples::snippets($slug, $props);
    $originalLocale = app()->getLocale();
    app()->setLocale($arabic ? 'ar' : 'en');

    try {
        $slot = $slug === 'field'
            ? '<input type="text" name="applicant">'
            : e($props['slot'] ?? '');

        $props['slot'] = new ComponentSlot($slot);
        $props['attributes'] = new ComponentAttributeBag;

        $html = demoStripLivewire(
            '<section data-case="'.e($slug).'">'.view('dga::components.'.$slug, $props)->render().'</section>'
        );
    } finally {
        app()->setLocale($originalLocale);
    }

    return [
        'html' => $html,
        'php' => demoPortablePhp($php),
        'blade' => demoStripLivewire($blade),
    ];
}

$englishNames = [
    'dga-provider' => 'DGA Provider',
    'input-otp' => 'Input OTP',
    'saudi-riyal' => 'Saudi Riyal',
];

$result = [];
foreach ($catalog as $slug => $meta) {
    $locales = [];

    foreach ([false, true] as $arabic) {
        $lang = $arabic ? 'ar' : 'en';
        $name = $arabic
            ? ($meta['ar'] ?? Str::headline($slug))
            : ($englishNames[$slug] ?? Str::headline($slug));

        $locales[$lang] = [
            'name' => $name,
            ...demoSample($slug, $arabic, Examples::props($slug, $arabic)),
        ];
    }

    $result[$slug] = [
        'category' => $meta['category'],
        'en' => $locales['en'],
        'ar' => $locales['ar'],
    ];
}

return $result;
