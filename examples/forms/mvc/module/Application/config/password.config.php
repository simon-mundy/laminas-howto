<?php

declare(strict_types=1);

namespace Application;

use Laminas\Router\Http\Literal;
use Laminas\ServiceManager\Factory\InvokableFactory;
use PracticalCode\Forms\Login\CredentialCheckerInterface;
use PracticalCode\Forms\Login\DemoCredentialChecker;
use PracticalCode\Forms\Password\DemoResetTokenLookup;
use PracticalCode\Forms\Password\ResetTokenLookupInterface;
use PracticalCode\Forms\Profile\DemoProfileProvider;
use PracticalCode\Forms\Profile\ProfileProviderInterface;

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
            'change-password' => [
                'type'    => Literal::class,
                'options' => [
                    'route'    => '/change-password',
                    'defaults' => ['controller' => Controller\ChangePasswordController::class, 'action' => 'form'],
                ],
            ],
        ],
    ],
    'controllers'     => [
        'factories' => [
            Controller\ForgotPasswordController::class => Controller\ForgotPasswordControllerFactory::class,
            Controller\ResetPasswordController::class  => Controller\ResetPasswordControllerFactory::class,
            Controller\ChangePasswordController::class => Controller\ChangePasswordControllerFactory::class,
        ],
    ],
    'service_manager' => [
        'aliases'   => [
            CredentialCheckerInterface::class => DemoCredentialChecker::class,
            ProfileProviderInterface::class   => DemoProfileProvider::class,
            ResetTokenLookupInterface::class  => DemoResetTokenLookup::class,
        ],
        'factories' => [
            DemoCredentialChecker::class => InvokableFactory::class,
            DemoProfileProvider::class   => InvokableFactory::class,
            DemoResetTokenLookup::class  => InvokableFactory::class,
        ],
    ],
    'view_manager'    => [
        'template_map' => [
            'forms::forgot-password' =>
                __DIR__ . '/../../../vendor/practical-code/forms-shared/templates/forgot-password.phtml',
            'forms::reset-password' =>
                __DIR__ . '/../../../vendor/practical-code/forms-shared/templates/reset-password.phtml',
            'forms::reset-expired' =>
                __DIR__ . '/../../../vendor/practical-code/forms-shared/templates/reset-expired.phtml',
            'forms::change-password' =>
                __DIR__ . '/../../../vendor/practical-code/forms-shared/templates/change-password.phtml',
        ],
    ],
];
