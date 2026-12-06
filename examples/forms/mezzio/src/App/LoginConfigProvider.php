<?php

declare(strict_types=1);

namespace App;

use App\Handler\LoginHandler;
use App\Handler\LoginHandlerFactory;
use Laminas\ServiceManager\Factory\InvokableFactory;
use PracticalCode\Forms\Login\CredentialCheckerInterface;
use PracticalCode\Forms\Login\DemoCredentialChecker;

/** @api */
final class LoginConfigProvider
{
    /** @return array<string, mixed> */
    public function __invoke(): array
    {
        return [
            'dependencies' => [
                'aliases'   => [
                    CredentialCheckerInterface::class => DemoCredentialChecker::class,
                ],
                'factories' => [
                    DemoCredentialChecker::class => InvokableFactory::class,
                    LoginHandler::class          => LoginHandlerFactory::class,
                ],
            ],
        ];
    }
}
