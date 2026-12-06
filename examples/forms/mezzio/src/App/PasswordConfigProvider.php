<?php

declare(strict_types=1);

namespace App;

use App\Handler\ChangePasswordHandler;
use App\Handler\ChangePasswordHandlerFactory;
use App\Handler\ForgotPasswordHandler;
use App\Handler\ForgotPasswordHandlerFactory;
use App\Handler\ResetPasswordHandler;
use App\Handler\ResetPasswordHandlerFactory;
use Laminas\ServiceManager\Factory\InvokableFactory;
use PracticalCode\Forms\Login\CredentialCheckerInterface;
use PracticalCode\Forms\Login\DemoCredentialChecker;
use PracticalCode\Forms\Password\DemoResetTokenLookup;
use PracticalCode\Forms\Password\ResetTokenLookupInterface;
use PracticalCode\Forms\Profile\DemoProfileProvider;
use PracticalCode\Forms\Profile\ProfileProviderInterface;

/** @api */
final class PasswordConfigProvider
{
    /** @return array<string, mixed> */
    public function __invoke(): array
    {
        return [
            'dependencies' => [
                'aliases'   => [
                    CredentialCheckerInterface::class => DemoCredentialChecker::class,
                    ProfileProviderInterface::class   => DemoProfileProvider::class,
                    ResetTokenLookupInterface::class  => DemoResetTokenLookup::class,
                ],
                'factories' => [
                    DemoCredentialChecker::class => InvokableFactory::class,
                    DemoProfileProvider::class   => InvokableFactory::class,
                    DemoResetTokenLookup::class  => InvokableFactory::class,
                    ForgotPasswordHandler::class => ForgotPasswordHandlerFactory::class,
                    ResetPasswordHandler::class  => ResetPasswordHandlerFactory::class,
                    ChangePasswordHandler::class => ChangePasswordHandlerFactory::class,
                ],
            ],
        ];
    }
}
