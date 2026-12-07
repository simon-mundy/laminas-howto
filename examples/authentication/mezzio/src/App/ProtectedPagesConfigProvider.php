<?php

declare(strict_types=1);

namespace App;

use App\Authentication\RequireSignInMiddleware;
use App\Authentication\RequireSignInMiddlewareFactory;
use App\Handler\AccountHandler;
use App\Handler\AccountHandlerFactory;

/** @api */
final class ProtectedPagesConfigProvider
{
    /** @return array<string, mixed> */
    public function __invoke(): array
    {
        return [
            'dependencies' => [
                'factories' => [
                    AccountHandler::class          => AccountHandlerFactory::class,
                    RequireSignInMiddleware::class => RequireSignInMiddlewareFactory::class,
                ],
            ],
        ];
    }
}
