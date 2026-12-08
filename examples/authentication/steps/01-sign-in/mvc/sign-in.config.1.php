<?php

declare(strict_types=1);

namespace Application;

use Laminas\Router\Http\Literal;
use Laminas\ServiceManager\Factory\InvokableFactory;

return [
    'router'       => [
        'routes' => [
            'home'  => [
                'type'    => Literal::class,
                'options' => [
                    'route'    => '/',
                    'defaults' => ['controller' => Controller\HomeController::class, 'action' => 'show'],
                ],
            ],
            'login' => [
                'type'    => Literal::class,
                'options' => [
                    'route'    => '/login',
                    'defaults' => ['controller' => Controller\LoginController::class, 'action' => 'form'],
                ],
            ],
        ],
    ],
    'controllers'  => [
        'factories' => [
            Controller\HomeController::class  => InvokableFactory::class,
            Controller\LoginController::class => Controller\LoginControllerFactory::class,
        ],
    ],
    'view_manager' => [
        'template_map' => [
            'auth::home'   => __DIR__ . '/../../../vendor/laminas-howto/authentication-shared/templates/home.phtml',
            'forms::login' => __DIR__ . '/../../../vendor/laminas-howto/forms-shared/templates/login.phtml',
        ],
    ],
];
