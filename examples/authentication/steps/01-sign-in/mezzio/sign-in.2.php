<?php

declare(strict_types=1);

use App\Handler\HomeHandler;
use App\Handler\LoginHandler;
use App\Handler\LogoutHandler;
use Mezzio\Application;

return static function (Application $app): void {
    $app->get('/', HomeHandler::class, 'home');
    $app->route('/login', LoginHandler::class, ['GET', 'POST'], 'login');
    $app->post('/logout', LogoutHandler::class, 'logout');
};
