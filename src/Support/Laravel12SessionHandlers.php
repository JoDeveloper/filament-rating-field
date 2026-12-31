<?php

namespace Jodeveloper\FilamentRating\Support;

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
        // Laravel's Store manages session IDs itself. PHP 8.6 warns at class
        // declaration about two methods required by PHP's native handler in 9.0.
        foreach ([
            ArraySessionHandler::class,
            CacheBasedSessionHandler::class,
            CookieSessionHandler::class,
            DatabaseSessionHandler::class,
            FileSessionHandler::class,
            NullSessionHandler::class,
        ] as $handler) {
            if (class_exists($handler, false)) {
                continue;
            }

            $previous = set_error_handler(static function (int $level, string $message, string $file, int $line) use ($handler, &$previous): mixed {
                if ($level === E_WARNING && in_array($message, [
                    "Class {$handler} implementing SessionHandlerInterface is missing the create_sid() method which will be required in PHP 9.0",
                    "Class {$handler} implementing SessionHandlerInterface is missing the validateId() method which will be required in PHP 9.0",
                ], true)) {
                    $level = E_DEPRECATED;
                }

                return $previous ? $previous($level, $message, $file, $line) : false;
            });

            try {
                class_exists($handler);
            } finally {
                restore_error_handler();
            }
        }
    }
}
