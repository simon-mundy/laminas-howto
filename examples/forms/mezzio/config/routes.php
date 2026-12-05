<?php

declare(strict_types=1);

use Mezzio\Application;

return static function (Application $app): void {
    foreach ([
        'hello',
        'contact',
        'login',
        'register',
        'profile',
        'password',
        'order',
        'avatar',
        'search',
    ] as $example) {
        /** @var Closure(Application): void $routes */
        $routes = require __DIR__ . "/routes/{$example}.php";
        $routes($app);
    }
};
