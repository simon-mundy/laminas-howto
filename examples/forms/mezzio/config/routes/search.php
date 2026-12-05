<?php

declare(strict_types=1);

use App\Handler\SearchHandler;
use Mezzio\Application;

return static function (Application $app): void {
    $app->route('/search', SearchHandler::class, ['GET'], 'search');
};
