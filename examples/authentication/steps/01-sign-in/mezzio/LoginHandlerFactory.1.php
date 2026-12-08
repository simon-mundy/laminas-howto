<?php

declare(strict_types=1);

namespace App\Handler;

use App\Forms\Login\CredentialCheckerInterface;
use Laminas\Form\FormElementManager;
use Mezzio\Authentication\AuthenticationInterface;
use Mezzio\Template\TemplateRendererInterface;
use Psr\Container\ContainerInterface;

/** @api */
final class LoginHandlerFactory
{
    public function __invoke(ContainerInterface $container): LoginHandler
    {
        return new LoginHandler(
            $container->get(FormElementManager::class),
            $container->get(TemplateRendererInterface::class),
            $container->get(CredentialCheckerInterface::class),
            $container->get(AuthenticationInterface::class),
        );
    }
}
