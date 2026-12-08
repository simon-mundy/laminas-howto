<?php

declare(strict_types=1);

namespace Application\Controller;

use App\Forms\Csrf\CsrfGuardInterface;
use Laminas\Authentication\AuthenticationService;
use Laminas\Form\FormElementManager;
use Laminas\Session\ManagerInterface;
use Psr\Container\ContainerInterface;

/** @api */
final class LogoutControllerFactory
{
    public function __invoke(ContainerInterface $container): LogoutController
    {
        return new LogoutController(
            $container->get(FormElementManager::class),
            $container->get(CsrfGuardInterface::class),
            $container->get(AuthenticationService::class),
            $container->get(ManagerInterface::class),
        );
    }
}
