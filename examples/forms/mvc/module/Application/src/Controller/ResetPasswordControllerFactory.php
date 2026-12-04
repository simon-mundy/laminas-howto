<?php

declare(strict_types=1);

namespace Application\Controller;

use Laminas\Form\FormElementManager;
use LaminasHowto\Forms\Csrf\CsrfGuardInterface;
use LaminasHowto\Forms\Password\ResetTokenLookupInterface;
use Psr\Container\ContainerInterface;

/** @api */
final class ResetPasswordControllerFactory
{
    public function __invoke(ContainerInterface $container): ResetPasswordController
    {
        return new ResetPasswordController(
            $container->get(FormElementManager::class),
            $container->get(CsrfGuardInterface::class),
            $container->get(ResetTokenLookupInterface::class),
        );
    }
}
