<?php

declare(strict_types=1);

namespace Application\Controller;

use Laminas\Form\FormElementManager;
use PracticalCode\Forms\Csrf\CsrfGuardInterface;
use PracticalCode\Forms\Password\ResetTokenLookupInterface;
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
