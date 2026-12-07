<?php

declare(strict_types=1);

use App\Handler\HelloHandler;
use Mezzio\Application;

return static function (Application $app): void {
    $app->get('/hello', HelloHandler::class, 'hello');
};
