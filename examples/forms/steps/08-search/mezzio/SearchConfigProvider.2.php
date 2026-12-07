<?php

declare(strict_types=1);

namespace App;

use App\Forms\Search\DemoProductCatalogue;
use App\Forms\Search\ProductCatalogueInterface;
use App\Handler\SearchHandler;
use App\Handler\SearchHandlerFactory;
use Laminas\ServiceManager\Factory\InvokableFactory;

/** @api */
final class SearchConfigProvider
{
    /** @return array<string, mixed> */
    public function __invoke(): array
    {
        return [
            'dependencies' => [
                'aliases'   => [
                    ProductCatalogueInterface::class => DemoProductCatalogue::class,
                ],
                'factories' => [
                    DemoProductCatalogue::class => InvokableFactory::class,
                    SearchHandler::class        => SearchHandlerFactory::class,
                ],
            ],
        ];
    }
}
