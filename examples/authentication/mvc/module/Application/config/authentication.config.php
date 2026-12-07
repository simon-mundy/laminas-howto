<?php

declare(strict_types=1);

namespace Application;

use App\Forms\Login\CredentialCheckerInterface;
use App\Forms\Login\DemoCredentialChecker;
use Laminas\Authentication\AuthenticationService;
use Laminas\ServiceManager\Factory\InvokableFactory;

return [
    'service_manager' => [
        'aliases'   => [
            CredentialCheckerInterface::class => DemoCredentialChecker::class,
        ],
        'factories' => [
            AuthenticationService::class => Authentication\AuthenticationServiceFactory::class,
            DemoCredentialChecker::class => InvokableFactory::class,
        ],
    ],
];
