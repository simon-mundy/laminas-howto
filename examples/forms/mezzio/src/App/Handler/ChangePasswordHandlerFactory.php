<?php

declare(strict_types=1);

namespace App\Handler;

use Laminas\Form\FormElementManager;
use LaminasHowto\Forms\Login\CredentialCheckerInterface;
use LaminasHowto\Forms\Profile\ProfileProviderInterface;
use Mezzio\Template\TemplateRendererInterface;
use Psr\Container\ContainerInterface;

/** @api */
final class ChangePasswordHandlerFactory
{
    public function __invoke(ContainerInterface $container): ChangePasswordHandler
    {
        return new ChangePasswordHandler(
            $container->get(FormElementManager::class),
            $container->get(TemplateRendererInterface::class),
            $container->get(CredentialCheckerInterface::class),
            $container->get(ProfileProviderInterface::class),
        );
    }
}
