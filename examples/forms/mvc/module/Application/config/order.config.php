<?php

declare(strict_types=1);

namespace Application;

use App\Forms\Order\DemoOrderProvider;
use App\Forms\Order\OrderProviderInterface;
use Laminas\Router\Http\Literal;
use Laminas\ServiceManager\Factory\InvokableFactory;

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
            'forms::order' => __DIR__ . '/../../../vendor/laminas-howto/forms-shared/templates/order.phtml',
        ],
    ],
];
