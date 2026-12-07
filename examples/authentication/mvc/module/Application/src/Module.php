<?php

declare(strict_types=1);

namespace Application;

use Laminas\Stdlib\ArrayUtils;

/** @api */
final class Module
{
    /** @return array<array-key, mixed> */
    public function getConfig(): array
    {
        $config = [];

        foreach (['module', 'hello', 'authentication', 'sign-in', 'protected-pages', 'sign-in-limit'] as $name) {
            /** @var array<array-key, mixed> $part */
            $part   = require __DIR__ . "/../config/{$name}.config.php";
            $config = ArrayUtils::merge($config, $part);
        }

        return $config;
    }
}
