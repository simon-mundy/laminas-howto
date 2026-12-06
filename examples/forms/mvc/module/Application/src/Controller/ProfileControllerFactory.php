<?php

declare(strict_types=1);

namespace Application\Controller;

use App\Forms\Csrf\CsrfGuardInterface;
use App\Forms\Profile\ProfileProviderInterface;
use Laminas\Form\FormElementManager;
use Psr\Container\ContainerInterface;

/** @api */
final class ProfileControllerFactory
{
    public function __invoke(ContainerInterface $container): ProfileController
    {
        return new ProfileController(
            $container->get(FormElementManager::class),
            $container->get(CsrfGuardInterface::class),
            $container->get(ProfileProviderInterface::class),
        );
    }
}
