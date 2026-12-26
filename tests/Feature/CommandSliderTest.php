<?php

declare(strict_types=1);

namespace FilamentDga\Tests\Feature;

use Filament\Schemas\Schema;
use FilamentDga\Components\DgaCommand;
use FilamentDga\Components\DgaSlider;
use FilamentDga\Support\SliderRangeRule;
use FilamentDga\Tests\TestCase;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Validator;
use Livewire\Livewire;
use Workbench\ControlForm;

class CommandSliderTest extends TestCase
{
    public function test_command_filter_only_scores_the_configured_items_on_demand(): void
    {
        $visited = [];
        $command = DgaCommand::make('palette')
            ->items(static fn () => [
                'group' => ['label' => 'Group', 'items' => [
                    'first' => ['label' => 'Book', 'value' => 'reserve', 'keywords' => ['appointment']],
                    'second' => ['label' => 'Cancel', 'keywords' => 'reservation'],
                ]],
                'other' => 'Track',
            ])->filter(function (string $value, string $search, array $keywords) use (&$visited): float {
                $visited[] = [$value, $search, $keywords];

                return match ($value) {
                    'reserve' => 2,
                    'Cancel' => 0.5,
                    default => -1,
                };
            });
        Schema::make()->components([$command])->getComponents();

        self::assertStringContainsString('data-component="palette"', $command->getDgaView()->render());
        self::assertSame([], $command->scoreCommands(' '));
        self::assertSame([], $visited);
        self::assertSame(['0.0' => 1.0, '0.1' => 0.5, '1.0' => 0.0], $command->scoreCommands('حجز'));
        self::assertSame([['reserve', 'حجز', ['appointment']], ['Cancel', 'حجز', ['reservation']], ['Track', 'حجز', []]], $visited);
        self::assertSame([], $command->disabled()->scoreCommands('x'));
        self::assertSame([], $command->disabled(false)->hidden()->scoreCommands('x'));
        self::assertSame([], $command->hidden(false)->shouldFilter(false)->scoreCommands('x'));
        self::assertSame([], $command->shouldFilter()->filter('client')->scoreCommands('x'));
        self::assertCount(3, $visited);
    }

    public function test_client_filter_and_keywords_are_escaped_as_data(): void
    {
        $name = 'keyword"><script>alert(1)</script>';
        $html = Blade::render('<x-dga::command :items="$items" :filter="$name" dialog :shortcut="false"/>', [
            'items' => [['label' => 'Service', 'keywords' => [$name]]],
            'name' => $name,
        ]);
        self::assertStringContainsString('data-scorer="keyword&quot;', $html);
        self::assertStringNotContainsString('<script>', $html);
        self::assertStringNotContainsString('data-shortcut=', $html);
        self::assertStringNotContainsString('data-component=', $html);
    }

    public function test_slider_uses_native_view_until_a_dga_control_option_is_requested(): void
    {
        $field = DgaSlider::make('limits')->default([0, 3])->step(0.25);
        self::assertFalse($field->hasView());
        $field->preserveThumbOrder(fn () => true)->thumbAlignment(fn () => 'center')
            ->thumbLabels(['Start', 'End'])->minStepsBetweenThumbs(2)->formatValue(':value%')->showValue();
        self::assertTrue($field->getDgaProperty('preserveThumbOrder'));
        self::assertSame('center', $field->getDgaProperty('thumbAlignment'));
        self::assertSame('dga::filament.control', $field->getView());
        self::assertSame('edge-proportional', (clone $field)->thumbAlignment('edge-proportional')->getDgaProperty('thumbAlignment'));
        self::assertSame('center', $field->getDgaProperty('thumbAlignment'));
    }

    public function test_multi_thumb_posts_preserve_native_form_attributes_and_description(): void
    {
        $html = Blade::render(<<<'BLADE'
            <x-dga::slider id="price" name="price" label="Price" helper-text="Choose an interval."
                thumb-alignment="edge" preserve-thumb-order :value="[2,7,10]" :step="0.25" :min-steps-between-thumbs="3"
                form="order" :thumb-labels="['Floor','Target','Ceiling']" format-value=":value SAR" read-only />
        BLADE);
        foreach (['data-alignment="edge"', 'data-preserve-order', 'data-spacing="0.75"', 'role="group"', 'aria-labelledby="price-label"', 'aria-label="Target"', 'data-format=":value SAR"'] as $text) {
            self::assertStringContainsString($text, $html);
        }
        foreach (['name="price[]"', 'form="order"', 'aria-describedby="price-helper"', 'aria-readonly="true"'] as $text) {
            self::assertSame(3, substr_count($html, $text));
        }
    }

    public function test_spacing_rule_accepts_decimal_steps_and_rejects_malformed_or_out_of_order_lists(): void
    {
        $check = fn ($range) => Validator::make(['range' => $range], ['range' => ['required', new SliderRangeRule(0.1, 0.5, 2)]])->passes();

        self::assertTrue($check([0.2, 0.3]));
        self::assertTrue($check(['0.25', '0.75']));
        foreach ([1, ['first' => 1, 'last' => 1.5], [2, 1], [2, 2], [1, 2], [1], [1, 1.2, 1.4], [1, NAN], [1, 'invalid']] as $input) {
            self::assertFalse($check($input));
        }
    }

    public function test_livewire_submission_checks_handle_count_spacing_bounds_and_step(): void
    {
        Livewire::test(ControlForm::class)
            ->assertSeeHtml('data-alignment="edge"')
            ->assertSeeHtml('data-spacing="0.5"')
            ->set('data.endpoint', 7)->call('save')->assertHasErrors(['data.endpoint'])
            ->set('data.endpoint', 8)->call('save')->assertHasNoErrors()->assertSet('submitted.endpoint', 8)
            ->set('data.limits', [2, 2.25])->call('save')->assertHasErrors(['data.limits'])
            ->set('data.limits', [2])->call('save')->assertHasErrors(['data.limits'])
            ->set('data.limits', 2)->call('save')->assertHasErrors(['data.limits'])
            ->set('data.limits', [2, 11])->call('save')->assertHasErrors(['data.limits.1'])
            ->set('data.limits', [2, 4.1])->call('save')->assertHasErrors(['data.limits.1'])
            ->set('data.limits', [2.25, 2.75])->call('save')->assertHasNoErrors()
            ->assertSet('submitted.limits', [2.25, 2.75])
            ->call('restrict')->assertSeeHtml('data-alignment="center"')->assertSee('Review request')
            ->assertSet('data.limits', [3, 5]);
    }

    public function test_default_rail_step_is_enforced_on_the_server_without_changing_native_sliders(): void
    {
        self::assertNull(DgaSlider::make('native')->getStep());
        Livewire::test(ControlForm::class)
            ->set('data.offset', 1.5)->call('save')->assertHasErrors(['data.offset'])
            ->set('data.offset', -2)->call('save')->assertHasNoErrors()
            ->assertSet('submitted.offset', -2);
    }
}
