<?php

declare(strict_types=1);

namespace Application;

use Laminas\Router\Http\Literal;
use Laminas\ServiceManager\Factory\InvokableFactory;
use PracticalCode\Forms\Order\DemoOrderProvider;
use PracticalCode\Forms\Order\OrderProviderInterface;

return [
    'router'          => [
        'routes' => [
            'order' => [
                'type'    => Literal::class,
                'options' => [
                    'route'    => '/order',
                    'defaults' => ['controller' => Controller\OrderController::class, 'action' => 'form'],
                ],
            ],
        ],
    ],
    'controllers'     => [
        'factories' => [
            Controller\OrderController::class => Controller\OrderControllerFactory::class,
        ],
    ],
    'service_manager' => [
        'aliases'   => [
            OrderProviderInterface::class => DemoOrderProvider::class,
        ],
        'factories' => [
            DemoOrderProvider::class => InvokableFactory::class,
        ],
    ],
    'view_manager'    => [
        'template_map' => [
            'forms::order' => __DIR__ . '/../../../vendor/practical-code/forms-shared/templates/order.phtml',
        ],
    ],
];
