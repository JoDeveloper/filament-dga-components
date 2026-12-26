<?php

declare(strict_types=1);

namespace FilamentDga\Tests\Feature;

use FilamentDga\Tests\Fixtures\CatalogForm;
use FilamentDga\Tests\TestCase;
use Illuminate\Support\Facades\Blade;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Workbench\Examples;

class GalleryExampleTest extends TestCase
{
    public static function examples(): iterable
    {
        foreach (array_keys(Examples::catalog()) as $slug) {
            yield $slug => [$slug];
        }
    }

    #[DataProvider('examples')]
    public function test_gallery_snippets_render_in_both_languages(string $slug): void
    {
        $class = Examples::component($slug);
        foreach (['ar', 'en'] as $locale) {
            app()->setLocale($locale);
            $props = Examples::props($slug, $locale === 'ar');
            [$php, $blade] = Examples::snippets($slug, $props);

            self::assertNotEmpty(token_get_all("<?php\n".$php, TOKEN_PARSE));
            $html = Blade::render($blade);
            self::assertNotEmpty(trim($html));
            self::assertDoesNotMatchRegularExpression('/dga::(nav|ui|validation)\./', $html);
        }

        $props = Examples::props($slug, true);
        app()->setLocale('ar');
        if ($slug === 'notification-toast') {
            $notification = $class::make()->dga($props)->send();
            $class::assertNotified($notification);

            return;
        }

        Livewire::test(CatalogForm::class, ['componentClass' => $class, 'props' => $props, 'useGallery' => true])
            ->assertStatus(200);
    }
}
