<?php

declare(strict_types=1);

namespace App;

use App\Handler\ForgotPasswordHandler;
use App\Handler\ForgotPasswordHandlerFactory;

/** @api */
final class PasswordConfigProvider
{
    /** @return array<string, mixed> */
    public function __invoke(): array
    {
        return [
            'dependencies' => [
                'factories' => [
                    ForgotPasswordHandler::class => ForgotPasswordHandlerFactory::class,
                ],
            ],
        ];
    }
}
