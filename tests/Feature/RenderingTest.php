<?php

declare(strict_types=1);

namespace FilamentDga\Tests\Feature;

use Filament\Schemas\Schema;
use FilamentDga\Components\DgaDivider;
use FilamentDga\Components\DgaLink;
use FilamentDga\Components\DgaRating;
use FilamentDga\Tests\Fixtures\CatalogForm;
use FilamentDga\Tests\TestCase;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;
use Illuminate\Support\HtmlString;

class RenderingTest extends TestCase
{
    public function test_link_resolves_inline_once_per_render_and_rechecks_it_on_the_next_render(): void
    {
        $calls = 0;
        $link = DgaLink::make('help')->inline(static function () use (&$calls): bool {
            return ++$calls === 1;
        });

        $first = $link->getExtraAttributes()['class'];
        self::assertSame(1, $calls);
        self::assertStringContainsString('ddga-link--inline', $first);
        self::assertStringNotContainsString('ddga-link--standalone', $first);
        $next = $link->getExtraAttributes()['class'];
        self::assertSame(2, $calls);
        self::assertStringNotContainsString('ddga-link--inline', $next);
        self::assertStringContainsString('ddga-link--standalone', $next);
    }

    public function test_custom_and_published_wrappers_keep_their_filament_bindings(): void
    {
        $path = storage_path('framework/testing/wrappers-'.bin2hex(random_bytes(6)));
        File::ensureDirectoryExists($path.'/filament');
        try {
            foreach (['component', 'control', 'custom'] as $name) {
                File::put($path.'/filament/'.$name.'.blade.php', '{{ $getDgaName() }} {{ $getDgaProperty("size") }} {{ $suffix }}');
            }

            view()->prependNamespace('dga', $path);
            view()->getFinder()->flush();
            $schema = Schema::make(new CatalogForm);
            foreach ([DgaDivider::make('title'), DgaRating::make('rating')] as $component) {
                $component->container($schema)->dga(['size' => 'sm'])->viewData(['suffix' => 'OK']);
                $expected = $component->getDgaName().' sm OK';
                self::assertSame($expected, trim($component->toHtml()));
                self::assertSame($expected, trim($component->view('dga::filament.custom')->toHtml()));
            }
        } finally {
            File::deleteDirectory($path);
        }
    }

    public function test_rating_reuses_the_default_star_without_trusting_user_markup(): void
    {
        $template = '<x-dga::rating :max="3" :icon="$icon" />';
        foreach ([null, '<b>unsafe</b>', new HtmlString('<b>safe</b>')] as $icon) {
            $html = Blade::render($template, compact('icon'));
            self::assertSame(6, substr_count($html, $icon === null ? '<svg' : e($icon)));
            self::assertStringNotContainsString('<b>unsafe</b>', $html);
        }
    }

    public function test_row_selection_retains_strict_id_types_and_explicit_row_overrides(): void
    {
        $rows = [
            ['id' => 1], ['id' => '1'], ['id' => true], ['id' => '01'],
            ['id' => '01', 'selected' => false], ['id' => '1', 'selected' => true],
        ];
        $selected = [1, '01'];
        foreach (['table', 'structured-list'] as $slug) {
            $columns = ['id' => 'ID'];
            $template = '<x-dga::'.$slug.' :rows="$rows" :selected="$selected" :columns="$columns" />';
            $dom = $this->parseHtml(Blade::render($template, compact('rows', 'selected', 'columns')));
            $states = [];
            foreach ($dom->query('//tbody/tr') as $node) {
                $states[] = $node->getAttribute('data-state');
            }
            self::assertSame(['selected', 'unselected', 'unselected', 'selected', 'unselected', 'selected'], $states);
        }
    }

    public function test_multiple_values_preserve_string_identity_and_do_not_leak_between_renders(): void
    {
        $items = [['value' => '01', 'label' => 'Padded'], ['value' => 1, 'label' => 'One'], ['value' => 0, 'label' => 'Zero']];
        foreach ([['01', '0', '0'], [1], []] as $value) {
            $props = compact('items', 'value');
            foreach (['select', 'dropdown', 'accordion'] as $slug) {
                $accordion = $slug === 'accordion';
                $template = $accordion
                    ? '<x-dga::accordion type="multiple" :items="$items" :value="$value" />'
                    : '<x-dga::'.$slug.' multiple :options="$items" :value="$value" />';
                $dom = $this->parseHtml(Blade::render($template, $props));
                $query = $accordion ? '//button[@aria-expanded="true"]' : '//option[@selected]';
                $labels = [];
                foreach ($dom->query($query) as $node) {
                    $labels[] = trim($node->textContent);
                }
                self::assertSame(match ($value) {
                    [1] => ['One'],
                    [] => [],
                    default => ['Padded', 'Zero'],
                }, $labels);
            }
        }
    }
}
