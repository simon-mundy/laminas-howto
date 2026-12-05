<?php

declare(strict_types=1);

namespace App\Handler;

use Laminas\Form\FormElementManager;
use Mezzio\Template\TemplateRendererInterface;
use Psr\Container\ContainerInterface;

/** @api */
final class AvatarHandlerFactory
{
    public function __invoke(ContainerInterface $container): AvatarHandler
    {
        return new AvatarHandler(
            $container->get(FormElementManager::class),
            $container->get(TemplateRendererInterface::class),
        );
    }
}
