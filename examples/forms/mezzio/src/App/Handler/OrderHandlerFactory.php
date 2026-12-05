<?php

declare(strict_types=1);

namespace App\Handler;

use Laminas\Form\FormElementManager;
use LaminasHowto\Forms\Order\OrderProviderInterface;
use Mezzio\Template\TemplateRendererInterface;
use Psr\Container\ContainerInterface;

/** @api */
final class OrderHandlerFactory
{
    public function __invoke(ContainerInterface $container): OrderHandler
    {
        return new OrderHandler(
            $container->get(FormElementManager::class),
            $container->get(TemplateRendererInterface::class),
            $container->get(OrderProviderInterface::class),
        );
    }
}
