<?php

declare(strict_types=1);

namespace Application\Controller;

use Laminas\Form\FormElementManager;
use PracticalCode\Forms\Csrf\CsrfGuardInterface;
use Psr\Container\ContainerInterface;

/** @api */
final class ContactControllerFactory
{
    public function __invoke(ContainerInterface $container): ContactController
    {
        return new ContactController(
            $container->get(FormElementManager::class),
            $container->get(CsrfGuardInterface::class),
        );
    }
}
