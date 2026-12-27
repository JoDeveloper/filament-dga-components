<?php

declare(strict_types=1);

namespace FilamentDga\Tests\Feature;

use FilamentDga\Tests\Fixtures\CatalogForm;
use FilamentDga\Tests\TestCase;
use Illuminate\Support\Facades\Blade;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Workbench\Examples;
use Workbench\Variants;

class VariantExampleTest extends TestCase
{
    public static function components(): iterable
    {
        foreach (array_keys(Examples::catalog()) as $slug) {
            yield $slug => [$slug];
        }
    }

    public function test_demo_covers_catalog_choices_and_named_variants(): void
    {
        $aliases = [
            'AvatarStatus' => ['online', 'offline', 'busy', 'away'],
            'ArrowStyle' => ['primary', 'subtle', 'neutral'],
            'ArrowSize' => ['sm', 'md', 'lg'],
            'DotSize' => ['sm', 'md', 'lg'],
            'DigitalStampExtension' => ['gov.sa', 'edu.sa', 'med.sa', 'org.sa', 'sch.sa', 'sa'],
            'Trend' => ['up', 'down'],
            'ChangeType' => ['01', '02'],
            'ToastPosition' => ['top-start', 'top-center', 'top-end', 'bottom-start', 'bottom-center', 'bottom-end'],
            'Numerals' => ['latn', 'arab', 'auto'],
            'Orientation' => ['horizontal', 'vertical'],
            'ScrollAreaOrientation' => ['horizontal', 'vertical', 'both'],
            'ScrollAreaType' => ['auto', 'always', 'scroll', 'hover'],
            'ThumbAlignment' => ['center', 'edge', 'edge-proportional'],
            'ActivationMode' => ['manual', 'automatic'],
        ];
        foreach (Examples::catalog() as $slug => $meta) {
            $examples = [];
            foreach ([false, true] as $ar) {
                $examples[] = Examples::props($slug, $ar);
                foreach (Variants::for($slug, $ar) as $variant) {
                    if ($variant['component'] === $slug) {
                        $examples[] = $variant['props'];
                    }
                }
            }
            $source = file_get_contents(dirname(__DIR__, 2)."/resources/views/components/$slug.blade.php");
            preg_match('/@props\(\[(.*?)\]\)/s', $source, $definition);
            preg_match_all("/'(\w+)'\s*=>\s*'([^']+)'/", $definition[1], $pairs);
            $defaults = array_combine($pairs[1], $pairs[2]);
            foreach ($meta['props'][$meta['name']] ?? [] as $prop) {
                $key = $prop['name'];
                $type = $prop['type'];
                $choices = $aliases[$type] ?? [];
                if (preg_match('/^"[^"]+"(?: \| "[^"]+")+$/', $type)) {
                    $choices = explode('" | "', trim($type, '"'));
                }
                if (! $choices) {
                    continue;
                }
                $used = array_map(static fn ($props) => $props[$key] ?? $defaults[$key] ?? null, $examples);
                foreach ($choices as $choice) {
                    self::assertContains($choice, $used, "Missing $slug.$key = $choice");
                }
            }
        }
    }

    #[DataProvider('components')]
    public function test_renderable_variants_in_both_languages(string $slug): void
    {
        $english = Variants::for($slug, false);
        self::assertNotEmpty($english);
        self::assertSame(array_keys($english), array_keys(Variants::for($slug, true)));
        foreach (['en', 'ar'] as $locale) {
            app()->setLocale($locale);
            foreach (Variants::for($slug, $locale === 'ar') as $id => $variant) {
                $key = "$locale/$slug/$id";
                $component = $variant['component'];
                $class = Examples::component($component);
                $props = $variant['props'];
                self::assertNotSame(Examples::props($slug, $locale === 'ar'), $props, $key);
                [$php, $blade] = Examples::snippets($component, $props);
                self::assertNotEmpty(token_get_all("<?php\n".$php, TOKEN_PARSE), $key);
                self::assertNotEmpty(trim(Blade::render($blade)), $key);
                $config = Examples::filamentProps($component, $props);
                if ($slug === 'notification-toast') {
                    $notification = $class::make()->dga($config)->send();
                    $class::assertNotified($notification);

                    continue;
                }
                Livewire::test(CatalogForm::class, ['componentClass' => $class, 'props' => $config, 'useGallery' => true])
                    ->assertStatus(200);
            }
        }
    }
}
