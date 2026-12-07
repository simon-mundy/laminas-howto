<?php

declare(strict_types=1);

namespace Application;

use App\Forms\Register\DemoEmailAvailability;
use App\Forms\Register\EmailAvailabilityInterface;
use App\Forms\Register\RegisterForm;
use App\Forms\Register\RegisterFormFactory;
use Laminas\Router\Http\Literal;
use Laminas\ServiceManager\Factory\InvokableFactory;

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
