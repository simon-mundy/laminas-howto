<?php

declare(strict_types=1);

namespace Application\Controller;

use App\Forms\Csrf\CsrfGuardInterface;
use App\Forms\Password\ResetTokenLookupInterface;
use Laminas\Form\FormElementManager;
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
