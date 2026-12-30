<?php

declare(strict_types=1);

namespace FilamentDga\Support;

use Illuminate\Session\ArraySessionHandler;
use Illuminate\Session\CacheBasedSessionHandler;
use Illuminate\Session\CookieSessionHandler;
use Illuminate\Session\DatabaseSessionHandler;
use Illuminate\Session\FileSessionHandler;
use Illuminate\Session\NullSessionHandler;

/** @internal */
final class Laravel12SessionHandlers
{
    public static function load(): void
    {
        // PHP 8.6 reports two future PHP 9 requirements as warnings at class declaration.
        // Laravel's Store already generates and validates its own IDs. Send only these
        // notices through Laravel's deprecation channel while loading its handlers.
        foreach ([
            ArraySessionHandler::class,
            CacheBasedSessionHandler::class,
            CookieSessionHandler::class,
            DatabaseSessionHandler::class,
            FileSessionHandler::class,
            NullSessionHandler::class,
        ] as $class) {
            if (class_exists($class, false)) {
                continue;
            }

            $previous = set_error_handler(static function (int $level, string $message, string $file, int $line) use (&$previous, $class) {
                if ($level === E_WARNING && in_array($message, [
                    "Class {$class} implementing SessionHandlerInterface is missing the create_sid() method which will be required in PHP 9.0",
                    "Class {$class} implementing SessionHandlerInterface is missing the validateId() method which will be required in PHP 9.0",
                ], true)) {
                    $level = E_DEPRECATED;
                }

                return $previous ? $previous($level, $message, $file, $line) : false;
            });

            try {
                class_exists($class);
            } finally {
                restore_error_handler();
            }
        }
    }
}
