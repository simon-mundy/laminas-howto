<?php

declare(strict_types=1);

namespace Application;

use Laminas\Router\Http\Literal;

return [
    'router'       => [
        'routes' => [
            'register' => [
                'type'    => Literal::class,
                'options' => [
                    'route'    => '/register',
                    'defaults' => ['controller' => Controller\RegisterController::class, 'action' => 'form'],
                ],
            ],
        ],
    ],
    'controllers'  => [
        'factories' => [
            Controller\RegisterController::class => Controller\RegisterControllerFactory::class,
        ],
    ],
    'view_manager' => [
        'template_map' => [
            'forms::register' => __DIR__ . '/../../../vendor/laminas-howto/forms-shared/templates/register.phtml',
        ],
    ],
];
