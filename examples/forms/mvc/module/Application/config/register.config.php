<?php

declare(strict_types=1);

namespace Application;

use Laminas\Router\Http\Literal;
use Laminas\ServiceManager\Factory\InvokableFactory;
use LaminasHowto\Forms\Register\DemoEmailAvailability;
use LaminasHowto\Forms\Register\EmailAvailabilityInterface;
use LaminasHowto\Forms\Register\RegisterForm;
use LaminasHowto\Forms\Register\RegisterFormFactory;

return [
    'router'          => [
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
    'controllers'     => [
        'factories' => [
            Controller\RegisterController::class => Controller\RegisterControllerFactory::class,
        ],
    ],
    'service_manager' => [
        'aliases'   => [
            EmailAvailabilityInterface::class => DemoEmailAvailability::class,
        ],
        'factories' => [
            DemoEmailAvailability::class => InvokableFactory::class,
        ],
    ],
    // The form has a dependency, so the form element manager needs a factory for it
    'form_elements' => [
        'factories' => [
            RegisterForm::class => RegisterFormFactory::class,
        ],
    ],
    'view_manager'  => [
        'template_map' => [
            'forms::register' => __DIR__ . '/../../../vendor/laminas-howto/forms-shared/templates/register.phtml',
        ],
    ],
];
