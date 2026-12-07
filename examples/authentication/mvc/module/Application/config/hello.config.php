<?php

declare(strict_types=1);

namespace Application;

use Laminas\Router\Http\Literal;
use Laminas\ServiceManager\Factory\InvokableFactory;

return [
    'router'      => [
        'routes' => [
            'hello' => [
                'type'    => Literal::class,
                'options' => [
                    'route'    => '/hello',
                    'defaults' => ['controller' => Controller\HelloController::class, 'action' => 'greet'],
                ],
            ],
        ],
    ],
    'controllers' => [
        'factories' => [
            Controller\HelloController::class => InvokableFactory::class,
        ],
    ],
];
