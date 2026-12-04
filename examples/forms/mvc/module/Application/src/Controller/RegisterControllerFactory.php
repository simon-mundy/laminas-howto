<?php

declare(strict_types=1);

namespace Application\Controller;

use Laminas\Form\FormElementManager;
use LaminasHowto\Forms\Csrf\CsrfGuardInterface;
use Psr\Container\ContainerInterface;

/** @api */
final class RegisterControllerFactory
{
    public function __invoke(ContainerInterface $container): RegisterController
    {
        return new RegisterController(
            $container->get(FormElementManager::class),
            $container->get(CsrfGuardInterface::class),
        );
    }
}
