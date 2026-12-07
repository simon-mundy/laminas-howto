<?php

declare(strict_types=1);

namespace App\Authentication;

use Mezzio\Authentication\AuthenticationInterface;
use Psr\Container\ContainerInterface;

/** @api */
final class RequireSignInMiddlewareFactory
{
    public function __invoke(ContainerInterface $container): RequireSignInMiddleware
    {
        return new RequireSignInMiddleware($container->get(AuthenticationInterface::class));
    }
}
