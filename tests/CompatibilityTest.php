<?php

use Illuminate\Container\Container;
use Illuminate\Foundation\Application;
use Illuminate\Session\ArraySessionHandler;
use Illuminate\Session\FileSessionHandler;
use Illuminate\Session\Store;

it('limits the container fallback to Laravel 12 on PHP 8.6', function () {
    $affected = PHP_MAJOR_VERSION === 8 && PHP_MINOR_VERSION === 6 && str_starts_with(Application::VERSION, '12.');

    expect(function_exists('Illuminate\Container\spl_object_hash'))->toBe($affected);
});

it('keeps contextual bindings specific to the original closure', function () {
    $container = new Container;
    $factory = static fn (Container $app) => $app->make('value');
    $other = clone $factory;
    $key = str_starts_with(Application::VERSION, '12.')
        ? sprintf('%016x%016x', spl_object_id($factory), 0)
        : spl_object_id($factory);

    $container->bind('value', static fn () => 'default');
    $container->addContextualBinding($key, 'value', static fn () => 'specific');

    expect($container->build($factory))->toBe('specific')
        ->and($container->build($other))->toBe('default');
});

it('preserves Laravel session drivers, stored data and the application error handler', function () {
    $currentHandler = static function () {
        $handler = set_error_handler(static fn () => false);
        restore_error_handler();

        return $handler;
    };

    $before = $currentHandler();
    $session = app('session')->driver('array');
    $file = app('session')->driver('file');

    expect($currentHandler())->toBe($before)
        ->and($session->getHandler())->toBeInstanceOf(ArraySessionHandler::class)
        ->and($file->getHandler())->toBeInstanceOf(FileSessionHandler::class);

    $session->start();
    $session->put('rating', 4);
    $session->save();

    $next = new Store($session->getName(), $session->getHandler(), $session->getId());
    $next->start();

    expect($next->get('rating'))->toBe(4);
});
