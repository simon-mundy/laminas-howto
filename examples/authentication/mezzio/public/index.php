<?php

declare(strict_types=1);

use Mezzio\Application;
use Psr\Container\ContainerInterface;

chdir(dirname(__DIR__));
require 'vendor/autoload.php';

(static function (): void {
    /** @var ContainerInterface $container */
    $container = require 'config/container.php';
    $app       = $container->get(Application::class);

    /** @var Closure(Application): void $pipeline */
    $pipeline = require 'config/pipeline.php';
    /** @var Closure(Application): void $routes */
    $routes = require 'config/routes.php';

    $pipeline($app);
    $routes($app);

    $app->run();
})();
