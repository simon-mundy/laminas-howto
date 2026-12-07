<?php

declare(strict_types=1);

namespace Application;

use Laminas\Router\Http\Literal;
use Laminas\ServiceManager\Factory\InvokableFactory;

return [
    'listeners'       => [
        Authentication\RequireSignInListener::class,
    ],
    'service_manager' => [
        'factories' => [
            Authentication\RequireSignInListener::class => Authentication\RequireSignInListenerFactory::class,
        ],
    ],
    'router'          => [
        'routes' => [
            'account' => [
                'type'    => Literal::class,
                'options' => [
                    'route'    => '/account',
                    'defaults' => [
                        'controller'       => Controller\AccountController::class,
                        'action'           => 'show',
                        'requires_sign_in' => true,
                    ],
                ],
            ],
        ],
    ],
    'controllers'     => [
        'factories' => [
            Controller\AccountController::class => InvokableFactory::class,
        ],
    ],
    'view_manager'    => [
        'template_map' => [
            'auth::account' => __DIR__ . '/../../../vendor/laminas-howto/authentication-shared/templates/account.phtml',
        ],
    ],
];
