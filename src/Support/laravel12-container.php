<?php

namespace Illuminate\Container;

use Illuminate\Foundation\Application;

// Closure bindings are resolved before service providers register. Supply the
// container's unqualified call only, preserving existing contextual binding keys.
if (str_starts_with(PHP_VERSION, '8.6.')
    && ! function_exists(__NAMESPACE__.'\spl_object_hash')
    && class_exists(Application::class)
    && str_starts_with(Application::VERSION, '12.')) {
    function spl_object_hash(object $object): string
    {
        return sprintf('%016x0000000000000000', spl_object_id($object));
    }
}
