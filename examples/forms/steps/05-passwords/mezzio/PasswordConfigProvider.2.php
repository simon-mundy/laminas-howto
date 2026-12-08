<?php

declare(strict_types=1);

namespace App;

use App\Forms\Password\DemoResetTokenLookup;
use App\Forms\Password\ResetTokenLookupInterface;
use App\Handler\ForgotPasswordHandler;
use App\Handler\ForgotPasswordHandlerFactory;
use App\Handler\ResetPasswordHandler;
use App\Handler\ResetPasswordHandlerFactory;
use Laminas\ServiceManager\Factory\InvokableFactory;

/** @api */
final class PasswordConfigProvider
{
    /** @return array<string, mixed> */
    public function __invoke(): array
    {
        return [
            'dependencies' => [
                'aliases'   => [
                    ResetTokenLookupInterface::class => DemoResetTokenLookup::class,
                ],
                'factories' => [
                    DemoResetTokenLookup::class  => InvokableFactory::class,
                    ForgotPasswordHandler::class => ForgotPasswordHandlerFactory::class,
                    ResetPasswordHandler::class  => ResetPasswordHandlerFactory::class,
                ],
            ],
        ];
    }
}
