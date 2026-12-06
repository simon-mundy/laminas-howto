<?php

declare(strict_types=1);

namespace Application;

use Laminas\Router\Http\Literal;
use Laminas\ServiceManager\Factory\InvokableFactory;
use PracticalCode\Forms\Profile\DemoProfileProvider;
use PracticalCode\Forms\Profile\ProfileForm;
use PracticalCode\Forms\Profile\ProfileFormFactory;
use PracticalCode\Forms\Profile\ProfileProviderInterface;
use PracticalCode\Forms\Register\DemoEmailAvailability;
use PracticalCode\Forms\Register\EmailAvailabilityInterface;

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
            'forms::profile' => __DIR__ . '/../../../vendor/practical-code/forms-shared/templates/profile.phtml',
            'forms::radios'  => __DIR__ . '/../../../vendor/practical-code/forms-shared/templates/radios.phtml',
        ],
    ],
];
