<?php

declare(strict_types=1);

namespace App\Handler;

use Laminas\Form\FormElementManager;
use Mezzio\Template\TemplateRendererInterface;
use PracticalCode\Forms\Search\ProductCatalogueInterface;
use Psr\Container\ContainerInterface;

/** @api */
final class SearchHandlerFactory
{
    public function __invoke(ContainerInterface $container): SearchHandler
    {
        return new SearchHandler(
            $container->get(FormElementManager::class),
            $container->get(TemplateRendererInterface::class),
            $container->get(ProductCatalogueInterface::class),
        );
    }
}
