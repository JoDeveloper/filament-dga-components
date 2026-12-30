<?php

declare(strict_types=1);

namespace FilamentDga\Tests\Unit;

use ErrorException;
use Illuminate\Container\Container;
use Illuminate\Foundation\Application;
use PHPUnit\Framework\TestCase;
use stdClass;

final class ContainerCompatibilityTest extends TestCase
{
    public function test_closure_bindings_resolve_without_deprecations_before_providers_register(): void
    {
        $container = new Container;
        $service = new stdClass;
        $container->bind('inner', static fn () => $service);
        $container->bind('outer', static fn (Container $app) => $app->make('inner'));

        set_error_handler(static function (int $level, string $message, string $file, int $line): never {
            throw new ErrorException($message, 0, $level, $file, $line);
        }, E_DEPRECATED);

        try {
            $resolved = $container->make('outer');
        } finally {
            restore_error_handler();
        }

        self::assertSame($service, $resolved);
    }

    public function test_only_laravel_12_on_php_86_needs_a_fallback_for_closure_keys(): void
    {
        if (PHP_MAJOR_VERSION !== 8 || PHP_MINOR_VERSION !== 6 || ! str_starts_with(Application::VERSION, '12.')) {
            self::assertFalse(function_exists('Illuminate\Container\spl_object_hash'));

            return;
        }

        $container = new Container;
        $factory = static fn (Container $app) => $app->make('service');
        $otherFactory = clone $factory;

        // A contextual binding registered with PHP's original object hash must
        // still match this closure, but not a different one with the same code.
        $key = sprintf('%016x0000000000000000', spl_object_id($factory));
        $container->bind('service', static fn () => 'default');
        $container->addContextualBinding($key, 'service', static fn () => 'contextual');

        self::assertSame('contextual', $container->build($factory));
        self::assertSame('default', $container->build($otherFactory));
    }
}
