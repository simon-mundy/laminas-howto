<?php

declare(strict_types=1);

use App\Handler\ChangePasswordHandler;
use App\Handler\ForgotPasswordHandler;
use App\Handler\ResetPasswordHandler;
use Mezzio\Application;

return static function (Application $app): void {
    $app->route('/forgot-password', ForgotPasswordHandler::class, ['GET', 'POST'], 'forgot-password');
    $app->route('/reset-password', ResetPasswordHandler::class, ['GET', 'POST'], 'reset-password');
    $app->route('/change-password', ChangePasswordHandler::class, ['GET', 'POST'], 'change-password');
};
