<?php

declare(strict_types=1);

namespace App;

use App\Auth\AttemptStoreInterface;
use App\Auth\PdoAttemptStoreFactory;
use App\Auth\SignInThrottle;
use App\Auth\SignInThrottleFactory;

/** @api */
final class SignInLimitConfigProvider
{
    /** @return array<string, mixed> */
    public function __invoke(): array
    {
        return [
            'sign_in'      => [
                'attempts_database' => __DIR__ . '/../../data/sign-in-attempts.sqlite',
            ],
            'dependencies' => [
                'factories' => [
                    AttemptStoreInterface::class => PdoAttemptStoreFactory::class,
                    SignInThrottle::class        => SignInThrottleFactory::class,
                ],
            ],
        ];
    }
}
