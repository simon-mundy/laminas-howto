<?php

declare(strict_types=1);

use Laminas\Mvc\Application;

chdir(dirname(__DIR__));
require 'vendor/autoload.php';

/** @var array<string, mixed> $config */
$config = require 'config/application.config.php';

Application::init($config)->run();
