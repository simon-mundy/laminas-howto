<?php

declare(strict_types=1);

use App\Handler\ContactHandler;
use Mezzio\Application;

return static function (Application $app): void {
    $app->route('/contact', ContactHandler::class, ['GET', 'POST'], 'contact');
};
