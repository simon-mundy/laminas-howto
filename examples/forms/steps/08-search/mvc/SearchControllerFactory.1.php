<?php

declare(strict_types=1);

namespace Application\Controller;

use Laminas\Form\FormElementManager;
use Psr\Container\ContainerInterface;

/** @api */
final class SearchControllerFactory
{
    public function __invoke(ContainerInterface $container): SearchController
    {
        return new SearchController(
            $container->get(FormElementManager::class),
        );
    }
}
