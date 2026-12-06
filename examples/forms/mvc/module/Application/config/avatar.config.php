<?php

declare(strict_types=1);

namespace Application;

use Laminas\Router\Http\Literal;

return [
    'router'       => [
        'routes' => [
            'avatar' => [
                'type'    => Literal::class,
                'options' => [
                    'route'    => '/avatar',
                    'defaults' => ['controller' => Controller\AvatarController::class, 'action' => 'form'],
                ],
            ],
        ],
    ],
    'controllers'  => [
        'factories' => [
            Controller\AvatarController::class => Controller\AvatarControllerFactory::class,
        ],
    ],
    'view_manager' => [
        'template_map' => [
            'forms::avatar' => __DIR__ . '/../../../vendor/practical-code/forms-shared/templates/avatar.phtml',
        ],
    ],
];
