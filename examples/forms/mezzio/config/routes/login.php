<?php

declare(strict_types=1);

use App\Handler\LoginHandler;
use Mezzio\Application;

return static function (Application $app): void {
    $app->route('/login', LoginHandler::class, ['GET', 'POST'], 'login');
};
