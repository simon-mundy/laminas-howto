<?php

declare(strict_types=1);

namespace Application\Authentication;

use Laminas\Authentication\AuthenticationService;
use Psr\Container\ContainerInterface;

/** @api */
final class RequireSignInListenerFactory
{
    public function __invoke(ContainerInterface $container): RequireSignInListener
    {
        return new RequireSignInListener(
            $container->get(AuthenticationService::class),
        );
    }
}
