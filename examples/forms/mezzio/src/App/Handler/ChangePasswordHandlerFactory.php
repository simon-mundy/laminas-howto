<?php

declare(strict_types=1);

namespace App\Handler;

use App\Forms\Login\CredentialCheckerInterface;
use App\Forms\Profile\ProfileProviderInterface;
use Laminas\Form\FormElementManager;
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
