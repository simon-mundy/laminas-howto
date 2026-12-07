<?php

declare(strict_types=1);

namespace Application;

use Laminas\Router\Http\Literal;

return [
    'router'       => [
        'routes' => [
            'home'   => [
                'type'    => Literal::class,
                'options' => [
                    'route'    => '/',
                    'defaults' => ['controller' => Controller\HomeController::class, 'action' => 'show'],
                ],
            ],
            'login'  => [
                'type'    => Literal::class,
                'options' => [
                    'route'    => '/login',
                    'defaults' => ['controller' => Controller\LoginController::class, 'action' => 'form'],
                ],
            ],
            'logout' => [
                'type'    => Literal::class,
                'options' => [
                    'route'    => '/logout',
                    'defaults' => ['controller' => Controller\LogoutController::class, 'action' => 'submit'],
                ],
            ],
        ],
    ],
    'controllers'  => [
        'factories' => [
            Controller\HomeController::class   => Controller\HomeControllerFactory::class,
            Controller\LoginController::class  => Controller\LoginControllerFactory::class,
            Controller\LogoutController::class => Controller\LogoutControllerFactory::class,
        ],
    ],
    'view_manager' => [
        'template_map' => [
            'auth::home'   => __DIR__ . '/../../../vendor/laminas-howto/authentication-shared/templates/home.phtml',
            'forms::login' => __DIR__ . '/../../../vendor/laminas-howto/forms-shared/templates/login.phtml',
        ],
    ],
];
