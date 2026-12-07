<?php

declare(strict_types=1);

namespace Application\Authentication;

use Laminas\Authentication\AuthenticationService;
use Laminas\Authentication\Storage\Session;
use Laminas\Session\SessionManager;
use Psr\Container\ContainerInterface;

/** @api */
final class AuthenticationServiceFactory
{
    public function __invoke(ContainerInterface $container): AuthenticationService
    {
        return new AuthenticationService(
            new Session(manager: $container->get(SessionManager::class)),
        );
    }
}
