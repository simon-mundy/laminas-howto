<?php

declare(strict_types=1);

namespace App\Handler;

use Laminas\Form\FormElementManager;
use LaminasHowto\Forms\Password\ResetTokenLookupInterface;
use Mezzio\Template\TemplateRendererInterface;
use Psr\Container\ContainerInterface;

/** @api */
final class ResetPasswordHandlerFactory
{
    public function __invoke(ContainerInterface $container): ResetPasswordHandler
    {
        return new ResetPasswordHandler(
            $container->get(FormElementManager::class),
            $container->get(TemplateRendererInterface::class),
            $container->get(ResetTokenLookupInterface::class),
        );
    }
}
