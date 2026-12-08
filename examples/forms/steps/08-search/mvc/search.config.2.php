<?php

declare(strict_types=1);

namespace Application;

use Laminas\Router\Http\Literal;

return [
    'router'       => [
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
    'controllers'  => [
        'factories' => [
            Controller\SearchController::class => Controller\SearchControllerFactory::class,
        ],
    ],
    'view_manager' => [
        'template_map' => [
            'forms::search'     => __DIR__ . '/../../../vendor/laminas-howto/forms-shared/templates/search.phtml',
            'forms::checkbox'   => __DIR__ . '/../../../vendor/laminas-howto/forms-shared/templates/checkbox.phtml',
            'forms::checkboxes' => __DIR__ . '/../../../vendor/laminas-howto/forms-shared/templates/checkboxes.phtml',
        ],
    ],
];
