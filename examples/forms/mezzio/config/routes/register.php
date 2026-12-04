<?php

declare(strict_types=1);

use App\Handler\RegisterHandler;
use Mezzio\Application;

return static function (Application $app): void {
    $app->route('/register', RegisterHandler::class, ['GET', 'POST'], 'register');
};
