<?php

declare(strict_types=1);

namespace Application;

use Laminas\Router\Http\Literal;

return [
    'router'       => [
        'routes' => [
            'forgot-password' => [
                'type'    => Literal::class,
                'options' => [
                    'route'    => '/forgot-password',
                    'defaults' => ['controller' => Controller\ForgotPasswordController::class, 'action' => 'form'],
                ],
            ],
        ],
    ],
    'controllers'  => [
        'factories' => [
            Controller\ForgotPasswordController::class => Controller\ForgotPasswordControllerFactory::class,
        ],
    ],
    'view_manager' => [
        'template_map' => [
            'forms::forgot-password' =>
                __DIR__ . '/../../../vendor/laminas-howto/forms-shared/templates/forgot-password.phtml',
        ],
    ],
];
