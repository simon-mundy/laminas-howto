<?php

declare(strict_types=1);

namespace App\Handler;

use App\Forms\Profile\ProfileProviderInterface;
use Laminas\Form\FormElementManager;
use Mezzio\Template\TemplateRendererInterface;
use Psr\Container\ContainerInterface;

/** @api */
final class ProfileHandlerFactory
{
    public function __invoke(ContainerInterface $container): ProfileHandler
    {
        return new ProfileHandler(
            $container->get(FormElementManager::class),
            $container->get(TemplateRendererInterface::class),
            $container->get(ProfileProviderInterface::class),
        );
    }
}
