<?php

declare(strict_types=1);

use App\Handler\AvatarHandler;
use Mezzio\Application;

return static function (Application $app): void {
    $app->route('/avatar', AvatarHandler::class, ['GET', 'POST'], 'avatar');
};
