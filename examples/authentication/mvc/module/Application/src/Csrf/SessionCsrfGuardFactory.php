<?php

declare(strict_types=1);

namespace Application\Csrf;

use Laminas\Session\Container;
use Laminas\Session\ManagerInterface;
use Psr\Container\ContainerInterface;

/** @api */
final class SessionCsrfGuardFactory
{
    public function __invoke(ContainerInterface $container): SessionCsrfGuard
    {
        return new SessionCsrfGuard(new Container('csrf', $container->get(ManagerInterface::class)));
    }
}
