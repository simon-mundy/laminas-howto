<?php

declare(strict_types=1);

namespace App;

use App\Handler\RegisterHandler;
use App\Handler\RegisterHandlerFactory;

/** @api */
final class RegisterConfigProvider
{
    /** @return array<string, mixed> */
    public function __invoke(): array
    {
        return [
            'dependencies' => [
                'factories' => [
                    RegisterHandler::class => RegisterHandlerFactory::class,
                ],
            ],
        ];
    }
}
