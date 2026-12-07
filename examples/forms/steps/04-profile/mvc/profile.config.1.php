<?php

declare(strict_types=1);

namespace Application;

use App\Forms\Profile\DemoProfileProvider;
use App\Forms\Profile\ProfileProviderInterface;
use Laminas\Router\Http\Literal;
use Laminas\ServiceManager\Factory\InvokableFactory;

return [
    'router'          => [
        'routes' => [
            'profile' => [
                'type'    => Literal::class,
                'options' => [
                    'route'    => '/profile',
                    'defaults' => ['controller' => Controller\ProfileController::class, 'action' => 'form'],
                ],
            ],
        ],
    ],
    'controllers'     => [
        'factories' => [
            Controller\ProfileController::class => Controller\ProfileControllerFactory::class,
        ],
    ],
    'service_manager' => [
        'aliases'   => [
            ProfileProviderInterface::class => DemoProfileProvider::class,
        ],
        'factories' => [
            DemoProfileProvider::class => InvokableFactory::class,
        ],
    ],
    'view_manager'    => [
        'template_map' => [
            'forms::profile' => __DIR__ . '/../../../vendor/laminas-howto/forms-shared/templates/profile.phtml',
            'forms::radios'  => __DIR__ . '/../../../vendor/laminas-howto/forms-shared/templates/radios.phtml',
        ],
    ],
];
