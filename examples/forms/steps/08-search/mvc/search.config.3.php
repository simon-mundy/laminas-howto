<?php

declare(strict_types=1);

namespace Application;

use App\Forms\Search\DemoProductCatalogue;
use App\Forms\Search\ProductCatalogueInterface;
use Laminas\Router\Http\Literal;
use Laminas\ServiceManager\Factory\InvokableFactory;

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
            'forms::search'     => __DIR__ . '/../../../vendor/laminas-howto/forms-shared/templates/search.phtml',
            'forms::checkbox'   => __DIR__ . '/../../../vendor/laminas-howto/forms-shared/templates/checkbox.phtml',
            'forms::checkboxes' => __DIR__ . '/../../../vendor/laminas-howto/forms-shared/templates/checkboxes.phtml',
        ],
    ],
];
