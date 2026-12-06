<?php

declare(strict_types=1);

namespace Application;

use App\Forms\Login\CredentialCheckerInterface;
use App\Forms\Login\DemoCredentialChecker;
use Laminas\Router\Http\Literal;
use Laminas\ServiceManager\Factory\InvokableFactory;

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
            'forms::login' => __DIR__ . '/../../../vendor/laminas-howto/forms-shared/templates/login.phtml',
        ],
    ],
];
