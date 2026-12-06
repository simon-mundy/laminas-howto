<?php

declare(strict_types=1);

namespace Application\Controller;

use App\Forms\Csrf\CsrfGuardInterface;
use Laminas\Form\FormElementManager;
use Psr\Container\ContainerInterface;

/** @api */
final class ForgotPasswordControllerFactory
{
    public function __invoke(ContainerInterface $container): ForgotPasswordController
    {
        return new ForgotPasswordController(
            $container->get(FormElementManager::class),
            $container->get(CsrfGuardInterface::class),
        );
    }
}
