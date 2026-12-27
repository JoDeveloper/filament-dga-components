<?php

declare(strict_types=1);

namespace FilamentDga\Tests\Feature;

use Filament\Support\Enums\Size;
use FilamentDga\Components\DgaButton;
use FilamentDga\Components\DgaFloatingButton;
use FilamentDga\Components\DgaLink;
use FilamentDga\Tests\Fixtures\Department;
use FilamentDga\Tests\Fixtures\Permit;
use FilamentDga\Tests\Fixtures\PermitForm;
use FilamentDga\Tests\Fixtures\PermitTable;
use FilamentDga\Tests\TestCase;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;

class NativeExtensionTest extends TestCase
{
    private function createTables(): void
    {
        Schema::create('departments', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
        });
        Schema::create('permits', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('status');
            $table->foreignId('department_id')->nullable();
        });
    }

    public function test_native_table_handles_pagination_filtering_search_and_sorting(): void
    {
        $this->createTables();
        $first = Permit::create(['title' => 'First', 'status' => 'pending']);
        $second = Permit::create(['title' => 'Second', 'status' => 'approved']);
        $third = Permit::create(['title' => 'Third', 'status' => 'pending']);

        Livewire::test(PermitTable::class)
            ->assertCanSeeTableRecords([$first, $second])
            ->assertCanNotSeeTableRecords([$third])
            ->assertSeeHtml('ddga-status-tag--success')
            ->call('nextPage')->assertCanSeeTableRecords([$third])
            ->filterTable('status', 'pending')
            ->assertCanSeeTableRecords([$first, $third])
            ->assertCanNotSeeTableRecords([$second])
            ->sortTable('title', 'desc')->assertCanSeeTableRecords([$third, $first], inOrder: true)
            ->searchTable('Third')->assertCanNotSeeTableRecords([$first])
            ->assertCanSeeTableRecords([$third]);
    }

    public function test_relationship_otp_repeater_disabled_state_and_authorized_actions(): void
    {
        $this->createTables();
        $department = Department::create(['name' => 'التراخيص']);
        Livewire::test(PermitForm::class)
            ->assertSeeHtml('ddga-tag--warning-subtle')
            ->assertSeeHtml('&lt;b&gt;Pending&lt;/b&gt;')
            ->assertDontSeeHtml('<b>Pending</b>')
            ->assertActionHidden('denied')->assertActionVisible('approve')
            ->mountAction('denied')->assertSet('approved', false)
            ->set('data.department_id', $department->id)
            ->set('data.otp', '12')
            ->set('data.guests', [['name' => '']])
            ->call('save')->assertHasErrors(['data.otp', 'data.guests.0.name'])
            ->set('data.otp', '0123')
            ->set('data.guests', [['name' => 'ضيف ١'], ['name' => 'ضيف ٢']])
            ->set('data.locked', 'changed')
            ->call('save')->assertHasNoErrors()
            ->assertSet('submitted.guests.1.name', 'ضيف ٢')
            ->assertSet('submitted.otp', '0123')
            ->assertSet('submitted', fn (array $data) => ! array_key_exists('locked', $data) && $data['department_id'] == $department->id)
            ->set('data.guests', [['name' => 'ضيف ١']])
            ->call('save')->assertHasNoErrors()
            ->assertSet('submitted.guests', [['name' => 'ضيف ١']])
            ->mountAction('approve')->assertSet('approved', false)
            ->callMountedAction()->assertSet('approved', true);
    }

    public function test_action_styles_and_native_size_mapping(): void
    {
        $button = DgaButton::make('apply')->variant(fn () => 'destructive-outline')->size('icon-sm')
            ->icon('heroicon-o-check')->extraAttributes(['class' => 'existing']);
        self::assertSame(Size::Small, $button->getSize());
        self::assertTrue($button->isLabelHidden());
        self::assertTrue($button->isOutlined());
        self::assertSame('danger', $button->getColor());
        foreach (['existing', 'dga-theme', 'ddga-button--destructive-outline', 'ddga-button--icon-sm'] as $class) {
            self::assertStringContainsString($class, $button->getExtraAttributes()['class']);
        }

        $link = DgaLink::make('details')->href('javascript:bad')->tone('neutral')->inline();
        self::assertSame('#', $link->getUrl());
        self::assertStringContainsString('ddga-link--inline', $link->getExtraAttributes()['class']);
        self::assertStringContainsString('ddga-link--neutral', $link->getExtraAttributes()['class']);
        $floating = DgaFloatingButton::make('new')->loading();
        self::assertTrue($floating->isDisabled());
        self::assertSame('true', $floating->getExtraAttributes()['aria-busy']);
        self::assertStringContainsString('ddga-floating-button--lg', $floating->getExtraAttributes()['class']);
    }
}
