<?php

declare(strict_types=1);

namespace Application;

use App\Forms\Profile\DemoProfileProvider;
use App\Forms\Profile\ProfileForm;
use App\Forms\Profile\ProfileFormFactory;
use App\Forms\Profile\ProfileProviderInterface;
use App\Forms\Register\DemoEmailAvailability;
use App\Forms\Register\EmailAvailabilityInterface;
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
            EmailAvailabilityInterface::class => DemoEmailAvailability::class,
            ProfileProviderInterface::class   => DemoProfileProvider::class,
        ],
        'factories' => [
            DemoEmailAvailability::class => InvokableFactory::class,
            DemoProfileProvider::class   => InvokableFactory::class,
        ],
    ],
    'form_elements'   => [
        'factories' => [
            ProfileForm::class => ProfileFormFactory::class,
        ],
    ],
    'view_manager'    => [
        'template_map' => [
            'forms::profile' => __DIR__ . '/../../../vendor/laminas-howto/forms-shared/templates/profile.phtml',
            'forms::radios'  => __DIR__ . '/../../../vendor/laminas-howto/forms-shared/templates/radios.phtml',
        ],
    ],
];
