<?php

declare(strict_types=1);

namespace Application;

use Laminas\Router\Http\Literal;
use Laminas\ServiceManager\Factory\InvokableFactory;
use LaminasHowto\Forms\Login\CredentialCheckerInterface;
use LaminasHowto\Forms\Login\DemoCredentialChecker;

return [
    'router'          => [
        'routes' => [
            'login' => [
                'type'    => Literal::class,
                'options' => [
                    'route'    => '/login',
                    'defaults' => ['controller' => Controller\LoginController::class, 'action' => 'form'],
                ],
            ],
        ],
    ],
    'controllers'     => [
        'factories' => [
            Controller\LoginController::class => Controller\LoginControllerFactory::class,
        ],
    ],
    'service_manager' => [
        'aliases'   => [
            CredentialCheckerInterface::class => DemoCredentialChecker::class,
        ],
        'factories' => [
            DemoCredentialChecker::class => InvokableFactory::class,
        ],
    ],
    'view_manager'    => [
        'template_map' => [
            'forms::checkbox' => __DIR__ . '/../../../vendor/laminas-howto/forms-shared/templates/checkbox.phtml',
            'forms::login'    => __DIR__ . '/../../../vendor/laminas-howto/forms-shared/templates/login.phtml',
        ],
    ],
];
