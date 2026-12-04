<?php

declare(strict_types=1);

namespace Application\Controller;

use Laminas\Form\FormElementManager;
use LaminasHowto\Forms\Csrf\CsrfGuardInterface;
use LaminasHowto\Forms\Login\CredentialCheckerInterface;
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
        );
    }
}
