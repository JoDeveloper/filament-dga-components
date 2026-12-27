<?php

declare(strict_types=1);

namespace FilamentDga\Tests\Feature;

use FilamentDga\Tests\Fixtures\ApplicationForm;
use FilamentDga\Tests\TestCase;
use Illuminate\Support\Facades\Blade;
use Livewire\Livewire;

class ApplicationFormTest extends TestCase
{
    public function test_native_and_composed_fields_survive_validation_and_update_reactively(): void
    {
        Livewire::test(ApplicationForm::class)
            ->assertSee('جديد')
            ->assertSee('مراجعة الطلب')
            ->assertSee('طلب تجريبي')
            ->assertSee('المستفيد')
            ->assertDontSee('قسم التراخيص')
            ->assertSeeHtml('data-dga-component="text-input"')
            ->assertSeeHtml('data-dga-component="select"')
            ->assertSeeHtml('dga-theme')
            ->assertSeeHtml('custom-extra')
            ->assertSeeHtml('aria-labelledby="form.review-title"')
            ->call('save')
            ->assertHasErrors(['data.name' => 'required', 'data.department' => 'required'])
            ->set('data.name', str_repeat('x', 21))
            ->set('data.department', 'permits')
            ->assertSee('قسم التراخيص')
            ->assertSeeHtml('data-dga-variant="filled-lighter"')
            ->call('save')->assertHasErrors(['data.name' => 'max'])
            ->set('data.name', '<b>فو بار</b>')
            ->assertSeeHtml('&lt;b&gt;فو بار&lt;/b&gt;')
            ->assertDontSeeHtml('<b>فو بار</b>')
            ->call('save')->assertHasNoErrors()
            ->assertSet('submitted', ['name' => '<b>فو بار</b>', 'department' => 'permits']);
    }

    public function test_standalone_blade_supports_html_attributes_and_wire_bindings(): void
    {
        $html = Blade::render(<<<'BLADE'
            <x-dga::tag dismissible wire:click="deleteTag">{{ $content }}</x-dga::tag>
            <x-dga::text-input id="applicant" wire:model.live="name" required label="Applicant" />
            <x-dga::modal id="confirm" title="Confirm"><x-dga::tag>Approval</x-dga::tag></x-dga::modal>
            BLADE, ['content' => '<script>alert(1)</script>']);
        foreach (['wire:click="deleteTag"', 'wire:model.live="name"', 'for="applicant"', 'aria-controls="confirm"', 'Approval', '&lt;script&gt;'] as $fragment) {
            self::assertStringContainsString($fragment, $html);
        }
    }
}
