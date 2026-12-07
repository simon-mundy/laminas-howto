<?php

declare(strict_types=1);

use Laminas\ServiceManager\ServiceManager;

/** @var array{dependencies: array{services?: array<string, mixed>}} $config */
$config = require __DIR__ . '/config.php';

$dependencies                       = $config['dependencies'];
$dependencies['services']['config'] = $config;

/** @mago-expect analysis:less-specific-nested-argument-type Merged configuration cannot be typed more precisely */
return new ServiceManager($dependencies);
