<?php

declare(strict_types=1);

use App\Handler\OrderHandler;
use Mezzio\Application;

return static function (Application $app): void {
    $app->route('/order', OrderHandler::class, ['GET', 'POST'], 'order');
};
