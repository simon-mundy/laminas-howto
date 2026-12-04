<?php

declare(strict_types=1);

use App\Handler\ProfileHandler;
use Mezzio\Application;

return static function (Application $app): void {
    $app->route('/profile', ProfileHandler::class, ['GET', 'POST'], 'profile');
};
