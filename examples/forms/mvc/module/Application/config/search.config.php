<?php

declare(strict_types=1);

namespace Application;

use Laminas\Router\Http\Literal;
use Laminas\ServiceManager\Factory\InvokableFactory;
use PracticalCode\Forms\Search\DemoProductCatalogue;
use PracticalCode\Forms\Search\ProductCatalogueInterface;

return [
    'router'          => [
        'routes' => [
            'search' => [
                'type'    => Literal::class,
                'options' => [
                    'route'    => '/search',
                    'defaults' => ['controller' => Controller\SearchController::class, 'action' => 'form'],
                ],
            ],
        ],
    ],
    'controllers'     => [
        'factories' => [
            Controller\SearchController::class => Controller\SearchControllerFactory::class,
        ],
    ],
    'service_manager' => [
        'aliases'   => [
            ProductCatalogueInterface::class => DemoProductCatalogue::class,
        ],
        'factories' => [
            DemoProductCatalogue::class => InvokableFactory::class,
        ],
    ],
    'view_manager'    => [
        'template_map' => [
            'forms::search'     => __DIR__ . '/../../../vendor/practical-code/forms-shared/templates/search.phtml',
            'forms::checkbox'   => __DIR__ . '/../../../vendor/practical-code/forms-shared/templates/checkbox.phtml',
            'forms::checkboxes' => __DIR__ . '/../../../vendor/practical-code/forms-shared/templates/checkboxes.phtml',
        ],
    ],
];
