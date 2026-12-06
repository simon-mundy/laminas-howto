<?php

declare(strict_types=1);

namespace Application;

use Laminas\Router\Http\Literal;

return [
    'router'       => [
        'routes' => [
            'contact' => [
                'type'    => Literal::class,
                'options' => [
                    'route'    => '/contact',
                    'defaults' => ['controller' => Controller\ContactController::class, 'action' => 'form'],
                ],
            ],
        ],
    ],
    'controllers'  => [
        'factories' => [
            Controller\ContactController::class => Controller\ContactControllerFactory::class,
        ],
    ],
    'view_manager' => [
        'template_map' => [
            'forms::contact' => __DIR__ . '/../../../vendor/practical-code/forms-shared/templates/contact.phtml',
        ],
    ],
];
