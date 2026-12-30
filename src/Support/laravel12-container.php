<?php

declare(strict_types=1);

namespace Illuminate\Container;

use Illuminate\Foundation\Application;

// Laravel 12 resolves closures before providers register. Only its container's
// unqualified call needs this fallback, so leave PHP's global function alone.
if (str_starts_with(PHP_VERSION, '8.6.')
    && ! function_exists(__NAMESPACE__.'\spl_object_hash')
    && class_exists(Application::class)
    && str_starts_with(Application::VERSION, '12.')) {
    function spl_object_hash(object $object): string
    {
        // Preserve PHP 8.6's 32-character key for existing contextual bindings.
        return sprintf('%016x%016x', spl_object_id($object), 0);
    }
}
