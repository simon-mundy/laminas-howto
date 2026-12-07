<?php

declare(strict_types=1);

use App\Authentication\RequireSignInMiddleware;
use App\Handler\AccountHandler;
use Mezzio\Application;

return static function (Application $app): void {
    $app->route('/account', [RequireSignInMiddleware::class, AccountHandler::class], ['GET', 'POST'], 'account');
};
