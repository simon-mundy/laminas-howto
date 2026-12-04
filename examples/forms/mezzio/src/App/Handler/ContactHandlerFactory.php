<?php

declare(strict_types=1);

namespace App\Handler;

use Laminas\Form\FormElementManager;
use Mezzio\Template\TemplateRendererInterface;
use Psr\Container\ContainerInterface;

/** @api */
final class ContactHandlerFactory
{
    public function __invoke(ContainerInterface $container): ContactHandler
    {
        return new ContactHandler(
            $container->get(FormElementManager::class),
            $container->get(TemplateRendererInterface::class),
        );
    }
}
