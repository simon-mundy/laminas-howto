<?php

declare(strict_types=1);

namespace Application\Controller;

use App\Auth\SignInThrottle;
use App\Forms\Csrf\CsrfGuardInterface;
use App\Forms\Login\CredentialCheckerInterface;
use Laminas\Authentication\AuthenticationService;
use Laminas\Form\FormElementManager;
use Laminas\Session\ManagerInterface;
use Psr\Container\ContainerInterface;

/** @api */
final class LoginControllerFactory
{
    public function __invoke(ContainerInterface $container): LoginController
    {
        return new LoginController(
            $container->get(FormElementManager::class),
            $container->get(CsrfGuardInterface::class),
            $container->get(CredentialCheckerInterface::class),
            $container->get(AuthenticationService::class),
            $container->get(ManagerInterface::class),
            $container->get(SignInThrottle::class),
        );
    }
}
