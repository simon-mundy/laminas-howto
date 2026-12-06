<?php

declare(strict_types=1);

namespace Application\Controller;

use App\Forms\Csrf\CsrfGuardInterface;
use App\Forms\Login\CredentialCheckerInterface;
use App\Forms\Profile\ProfileProviderInterface;
use Laminas\Form\FormElementManager;
use Psr\Container\ContainerInterface;

/** @api */
final class ChangePasswordControllerFactory
{
    public function __invoke(ContainerInterface $container): ChangePasswordController
    {
        return new ChangePasswordController(
            $container->get(FormElementManager::class),
            $container->get(CsrfGuardInterface::class),
            $container->get(CredentialCheckerInterface::class),
            $container->get(ProfileProviderInterface::class),
        );
    }
}
