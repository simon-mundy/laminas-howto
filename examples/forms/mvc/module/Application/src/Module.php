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

        // The shared settings first, then one file for each example
        foreach ([
            'module',
            'hello',
            'contact',
            'login',
            'register',
            'profile',
            'password',
            'order',
            'avatar',
            'search',
        ] as $name) {
            /** @var array<array-key, mixed> $part */
            $part   = require __DIR__ . "/../config/{$name}.config.php";
            $config = ArrayUtils::merge($config, $part);
        }

        return $config;
    }
}
