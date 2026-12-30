<?php

declare(strict_types=1);

namespace FilamentDga\Tests\Feature;

use Filament\Notifications\Notification;
use Filament\Schemas\Schema;
use FilamentDga\Components\DgaNotificationToast;
use FilamentDga\Components\DgaTagInput;
use FilamentDga\Support\TagRule;
use FilamentDga\Tests\TestCase;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema as DatabaseSchema;
use Illuminate\Support\Facades\Validator;
use Livewire\Livewire;
use Workbench\NotificationForm;

class NotificationTagTest extends TestCase
{
    public function test_database_sessions_deliver_a_scoped_toast_once_across_web_requests(): void
    {
        $this->withoutExceptionHandling();
        config([
            'database.connections.toasts' => ['driver' => 'sqlite', 'database' => ':memory:'],
            'session.connection' => 'toasts',
            'session.driver' => 'database',
            'session.table' => 'sessions',
        ]);
        DatabaseSchema::connection('toasts')->create('sessions', static function (Blueprint $table): void {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable();
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity');
        });

        Route::middleware('web')->get('/renew', static function () {
            DgaNotificationToast::make('renewed')->store('licenses')->title('License renewed')->send();

            return redirect('/licenses');
        });
        Route::middleware('web')->get('/licenses', static fn () => Blade::render('<x-dga::notification-toast store="licenses" />'));

        $cookie = config('session.cookie');
        $response = $this->get('/renew')->assertRedirect('/licenses')->assertCookie($cookie);
        $id = $response->getCookie($cookie)->getValue();
        $this->assertDatabaseHas('sessions', ['id' => $id], 'toasts');

        // Force each request to read the saved session, even inside the same test process.
        session()->forgetDrivers();
        $this->withCookie($cookie, $id)->get('/licenses')->assertOk()->assertSee('License renewed');
        session()->forgetDrivers();
        $this->get('/licenses')->assertOk()->assertDontSee('License renewed');
    }

    public function test_native_delivery_and_the_store_payload_have_independent_duration_defaults(): void
    {
        $toast = DgaNotificationToast::make('saved')->title('Saved')->variant('destructive');
        self::assertSame('danger', $toast->getStatus());
        self::assertSame('destructive', $toast->toToast()['variant']);
        self::assertArrayNotHasKey('duration', $toast->toToast());
        $toast->send();
        Notification::assertNotified('Saved');
        self::assertSame([], DgaNotificationToast::pullToasts('default'));
        self::assertSame(1500, $toast->seconds(1.5)->toToast()['duration']);
        self::assertSame(0, $toast->persistent()->toToast()['duration']);
    }

    public function test_scoped_flash_messages_render_once_as_escaped_data_and_keep_action_labels(): void
    {
        $unsafe = '<script>window.injected=true</script>';
        $toast = DgaNotificationToast::make('saved')->store(fn () => 'orders.open')
            ->title(fn () => $unsafe)->body('Order 1')->success()
            ->toastAction(fn () => 'View', 'open')->secondaryToastAction('Undo', 'undo', 'Undo update')
            ->send();
        self::assertSame('View', $toast->toToast()['action']['label']);
        self::assertSame('Undo update', $toast->toToast()['secondaryAction']['altText']);
        DgaNotificationToast::make('saved')->store('orders.open')->warning()->title('Updated')->send();
        DgaNotificationToast::make('other')->store('orders')->title('Another queue')->send();

        $html = Blade::render('<x-dga::notification-toast store="orders.open" close-label="Close toast" />');
        self::assertStringContainsString('data-store="orders.open"', $html);
        self::assertStringContainsString('Updated', $html);
        self::assertStringContainsString('aria-label="Close toast"', $html);
        self::assertStringContainsString('window.injected', $html);
        self::assertStringNotContainsString($unsafe, $html);
        self::assertStringNotContainsString('Another queue', $html);
        self::assertSame([], DgaNotificationToast::pullToasts('orders.open'));
        self::assertSame('other', DgaNotificationToast::pullToasts('orders')[0]['id']);

        $bare = Blade::render('<x-dga::notification-toast />');
        self::assertStringContainsString('data-store="default"', $bare);
        $seeded = Blade::render('<x-dga::notification-toast :toasts="[$toast]" />', compact('toast'));
        self::assertStringContainsString('Undo update', $seeded);
        $inline = Blade::render('<x-dga::notification-toast variant="destructive" title="Failed" />');
        self::assertStringContainsString('aria-live="assertive"', $inline);
        self::assertStringContainsString('Failed', $inline);
        self::assertStringNotContainsString('data-store=', $inline);
    }

    public function test_standalone_tag_rule_checks_the_prior_set_and_rejects_forged_input(): void
    {
        $visits = [];
        $rule = new TagRule(function (string $tag, array $tags) use (&$visits): bool {
            $visits[] = [$tag, $tags];

            return $tag !== 'blocked';
        }, max: 3);

        $passes = fn ($tags) => Validator::make(['tags' => $tags], ['tags' => [$rule]])->passes();

        self::assertTrue($passes(['A', 'B']));
        self::assertSame([['A', []], ['B', ['A']]], $visits);
        foreach ([['blocked'], ['A', 'a'], ['a', 'b', 'c', 'd'], [''], [' B '], [12], [['a']], ['x' => 'a']] as $tags) {
            self::assertFalse($passes($tags));
        }
        self::assertTrue((new TagRule(caseSensitive: true))->accepts('a', ['A']));
        self::assertTrue((new TagRule(allowDuplicates: true))->accepts('a', ['a']));
        self::assertFalse((new TagRule)->accepts('é', ['É']));

        self::assertFalse(DgaTagInput::make('native')->hasView());
        $field = DgaTagInput::make('codes')->container(Schema::make())->dga(['validate' => fn ($tag) => $tag === 'ok']);
        self::assertSame('dga::filament.control', $field->getView());
        self::assertFalse($field->readOnly()->acceptsTag('ok', []));
        self::assertFalse($field->readOnly(false)->disabled()->acceptsTag('ok', []));
    }

    public function test_livewire_candidates_and_submission_use_the_same_rule_and_send_to_the_named_store(): void
    {
        Livewire::test(NotificationForm::class)
            ->assertSeeHtml('wire:model.live="data.codes"')
            ->call('callSchemaComponentMethod', 'form.codes', 'acceptsTag', ['second', []])->assertReturned(false)
            ->call('callSchemaComponentMethod', 'form.codes', 'acceptsTag', ['second', ['first']])->assertReturned(true)
            ->call('callSchemaComponentMethod', 'form.codes', 'acceptsTag', ['blocked', ['first']])->assertReturned(false)
            ->assertSet('data.codes', [])
            ->set('data.codes', ['first', 'blocked'])->call('save')->assertHasErrors(['data.codes'])
            ->assertSee(__('dga::validation.tag'))
            ->set('data.codes', ['first', 'FIRST'])->call('save')->assertHasErrors(['data.codes'])
            ->set('data.codes', ['second', 'first'])->call('save')->assertHasErrors(['data.codes'])
            ->set('data.codes', ['a', 'b', 'c', 'd'])->call('save')->assertHasErrors(['data.codes' => 'max'])
            ->set('data.codes', ['first', 'second'])->call('save')->assertHasNoErrors()
            ->assertSet('submitted.codes', ['first', 'second'])
            ->assertDispatched('dga-toast', fn ($event, array $params): bool => $params['store'] === 'services' && $params['toast']['id'] === 'saved'
                && $params['toast']['description'] === 'first, second' && $params['toast']['action']['key'] === 'view')
            ->call('dismiss')->assertDispatched('dga-toast-dismiss', store: 'services', id: 'saved');
    }
}
