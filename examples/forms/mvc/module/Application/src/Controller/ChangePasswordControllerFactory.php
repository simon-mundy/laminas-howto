<?php

declare(strict_types=1);

namespace Application\Controller;

use Laminas\Form\FormElementManager;
use PracticalCode\Forms\Csrf\CsrfGuardInterface;
use PracticalCode\Forms\Login\CredentialCheckerInterface;
use PracticalCode\Forms\Profile\ProfileProviderInterface;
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
