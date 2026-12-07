<?php

declare(strict_types=1);

namespace App\Auth;

use Psr\Container\ContainerInterface;

/** @api */
final class SignInThrottleFactory
{
    public function __invoke(ContainerInterface $container): SignInThrottle
    {
        return new SignInThrottle($container->get(AttemptStoreInterface::class));
    }
}
