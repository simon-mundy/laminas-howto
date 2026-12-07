<?php

declare(strict_types=1);

namespace Application\Controller;

use App\Forms\Csrf\CsrfGuardInterface;
use Laminas\Form\FormElementManager;
use Psr\Container\ContainerInterface;

/** @api */
final class HomeControllerFactory
{
    public function __invoke(ContainerInterface $container): HomeController
    {
        return new HomeController(
            $container->get(FormElementManager::class),
            $container->get(CsrfGuardInterface::class),
        );
    }
}
