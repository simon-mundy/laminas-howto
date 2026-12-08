<?php

declare(strict_types=1);

namespace Application;

use App\Forms\Password\DemoResetTokenLookup;
use App\Forms\Password\ResetTokenLookupInterface;
use Laminas\Router\Http\Literal;
use Laminas\ServiceManager\Factory\InvokableFactory;

return [
    'router'          => [
        'routes' => [
            'forgot-password' => [
                'type'    => Literal::class,
                'options' => [
                    'route'    => '/forgot-password',
                    'defaults' => ['controller' => Controller\ForgotPasswordController::class, 'action' => 'form'],
                ],
            ],
            'reset-password'  => [
                'type'    => Literal::class,
                'options' => [
                    'route'    => '/reset-password',
                    'defaults' => ['controller' => Controller\ResetPasswordController::class, 'action' => 'form'],
                ],
            ],
        ],
    ],
    'controllers'     => [
        'factories' => [
            Controller\ForgotPasswordController::class => Controller\ForgotPasswordControllerFactory::class,
            Controller\ResetPasswordController::class  => Controller\ResetPasswordControllerFactory::class,
        ],
    ],
    'service_manager' => [
        'aliases'   => [
            ResetTokenLookupInterface::class => DemoResetTokenLookup::class,
        ],
        'factories' => [
            DemoResetTokenLookup::class => InvokableFactory::class,
        ],
    ],
    'view_manager'    => [
        'template_map' => [
            'forms::forgot-password' =>
                __DIR__ . '/../../../vendor/laminas-howto/forms-shared/templates/forgot-password.phtml',
            'forms::reset-password' =>
                __DIR__ . '/../../../vendor/laminas-howto/forms-shared/templates/reset-password.phtml',
            'forms::reset-expired' =>
                __DIR__ . '/../../../vendor/laminas-howto/forms-shared/templates/reset-expired.phtml',
        ],
    ],
];
