<?php

declare(strict_types=1);

namespace App;

use App\Handler\HomeHandler;
use App\Handler\HomeHandlerFactory;
use App\Handler\LoginHandler;
use App\Handler\LoginHandlerFactory;

/** @api */
final class SignInConfigProvider
{
    /** @return array<string, mixed> */
    public function __invoke(): array
    {
        return [
            'dependencies' => [
                'factories' => [
                    HomeHandler::class  => HomeHandlerFactory::class,
                    LoginHandler::class => LoginHandlerFactory::class,
                ],
            ],
        ];
    }
}
