<?php

declare(strict_types=1);

namespace App;

use App\Handler\SearchHandler;
use App\Handler\SearchHandlerFactory;
use Laminas\ServiceManager\Factory\InvokableFactory;
use PracticalCode\Forms\Search\DemoProductCatalogue;
use PracticalCode\Forms\Search\ProductCatalogueInterface;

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
