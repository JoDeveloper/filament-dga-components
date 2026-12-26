<?php

declare(strict_types=1);

namespace FilamentDga\Tests\Feature;

use FilamentDga\Components\DgaNotificationToast;
use FilamentDga\Tests\Fixtures\CatalogForm;
use FilamentDga\Tests\TestCase;
use Illuminate\Support\Facades\Blade;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;

class CatalogTest extends TestCase
{
    public static function catalog(): iterable
    {
        $catalog = json_decode(file_get_contents(__DIR__.'/../../resources/catalog.json'), true, flags: JSON_THROW_ON_ERROR);
        foreach ($catalog as $slug => $item) {
            yield $slug => [$slug, $item['name']];
        }

        foreach ([
            'avatar-group' => 'AvatarGroup',
            'circular-progress' => 'CircularProgress',
            'field-message' => 'FieldMessage',
            'help-icon' => 'HelpIcon',
            'bar-chart' => 'BarChart',
            'line-chart' => 'LineChart',
            'pie-chart' => 'PieChart',
        ] as $slug => $name) {
            yield $slug => [$slug, $name];
        }
    }

    #[DataProvider('catalog')]
    public function test_component_has_a_fluent_factory_and_renders_in_filament(string $slug, string $name): void
    {
        $class = 'FilamentDga\\Components\\'.(str_starts_with($name, 'Dga') ? '' : 'Dga').$name;
        $instance = $class::make('example');
        self::assertInstanceOf($class, $instance);
        self::assertSame($instance, $instance->dga(['label' => static fn () => 'الطلب']));
        self::assertSame('الطلب', $instance->getDgaProperty('label'));

        $props = $this->props($slug);
        if ($instance instanceof DgaNotificationToast) {
            $instance->dga(['type' => 'critical']);
            self::assertSame('danger', $instance->getStatus());
            $instance->variant(fn () => 'success')->duration(4000)->send();
            DgaNotificationToast::assertNotified($instance);
            $notification = $instance->toArray();
            self::assertSame('الطلب', $notification['title']);
            self::assertSame('success', $notification['status']);
            self::assertSame(4000, $notification['duration']);

            return;
        }

        $page = Livewire::test(CatalogForm::class, ['componentClass' => $class, 'props' => $props]);
        self::assertMatchesRegularExpression('/(?:ddga-|dga-|data-slot=|fi-fo-field|fi-btn|fi-link)/', $page->html());
        $page->call('$refresh')->assertStatus(200);
    }

    #[DataProvider('catalog')]
    public function test_anonymous_blade_component_renders_in_both_locales(string $slug, string $name): void
    {
        $props = $this->props($slug);
        if (str_ends_with($slug, '-chart')) {
            $props['type'] = str_replace('-chart', '', $slug);
            $slug = 'charts';
        }

        $bindings = collect(array_keys($props))->map(fn ($key) => ':'.str($key)->kebab().'="$props[\''.$key.'\']"')->implode(' ');
        $markup = '<x-dga::'.$slug.' '.$bindings.'>Example</x-dga::'.$slug.'>';
        foreach (['ar', 'en'] as $locale) {
            app()->setLocale($locale);
            $html = Blade::render($markup, compact('props'));
            self::assertNotSame('', trim($html));
            self::assertDoesNotMatchRegularExpression('/dga::(nav|ui|validation)\./', $html);
        }
    }

    private function props(string $slug): array
    {
        $items = [['label' => 'الطلب', 'value' => 'a', 'content' => 'مراجعة']];
        $points = [['label' => 'الطلب', 'value' => 4], ['label' => 'المستفيد', 'value' => 3]];

        return match ($slug) {
            'accordion', 'breadcrumb', 'command', 'description-list', 'dropdown-menu', 'list', 'menubar',
            'progress-indicator', 'sidebar', 'slideout-menu', 'tabs', 'timeline', 'avatar-group' => compact('items'),
            'table', 'structured-list' => ['columns' => ['label' => 'الاسم'], 'rows' => $items],
            'charts', 'bar-chart', 'line-chart', 'pie-chart' => ['data' => $points, 'title' => 'عدد الطلبات'],
            'chip', 'avatar', 'tag', 'status-tag', 'logo-placeholder', 'button', 'floating-button', 'link' => ['label' => 'الطلب'],
            'content-switcher', 'dropdown', 'radio', 'select' => ['options' => ['a' => 'مراجعة']],
            'code-snippet' => ['languages' => [['label' => 'PHP', 'language' => 'php', 'code' => 'echo 1;']]],
            'field-message' => ['message' => 'المستفيد'],
            'modal', 'drawer', 'popover', 'tooltip' => ['title' => 'مراجعة', 'trigger' => 'عرض'],
            'metric', 'progress', 'circular-progress', 'saudi-riyal' => ['value' => 42],
            'notification', 'inline-alert', 'empty-state', 'card' => ['title' => 'مراجعة', 'description' => 'معلومات الطلب'],
            default => [],
        };
    }
}
