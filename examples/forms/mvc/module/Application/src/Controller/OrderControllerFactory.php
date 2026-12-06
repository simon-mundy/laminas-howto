<?php

declare(strict_types=1);

namespace Application\Controller;

use App\Forms\Csrf\CsrfGuardInterface;
use App\Forms\Order\OrderProviderInterface;
use Laminas\Form\FormElementManager;
use Psr\Container\ContainerInterface;

/** @api */
final class OrderControllerFactory
{
    public function __invoke(ContainerInterface $container): OrderController
    {
        return new OrderController(
            $container->get(FormElementManager::class),
            $container->get(CsrfGuardInterface::class),
            $container->get(OrderProviderInterface::class),
        );
    }
}
