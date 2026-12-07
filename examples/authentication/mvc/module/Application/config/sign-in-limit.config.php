<?php

declare(strict_types=1);

namespace Application;

use App\Auth\AttemptStoreInterface;
use App\Auth\PdoAttemptStoreFactory;
use App\Auth\SignInThrottle;
use App\Auth\SignInThrottleFactory;

return [
    'sign_in'         => [
        'attempts_database' => __DIR__ . '/../../../data/sign-in-attempts.sqlite',
    ],
    'service_manager' => [
        'factories' => [
            AttemptStoreInterface::class => PdoAttemptStoreFactory::class,
            SignInThrottle::class        => SignInThrottleFactory::class,
        ],
    ],
];
