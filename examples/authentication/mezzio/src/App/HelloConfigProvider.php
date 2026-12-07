<?php

declare(strict_types=1);

namespace App;

use App\Handler\HelloHandler;
use App\Handler\HelloHandlerFactory;

/** @api */
final class HelloConfigProvider
{
    /** @return array<string, mixed> */
    public function __invoke(): array
    {
        return [
            'dependencies' => [
                'factories' => [
                    HelloHandler::class => HelloHandlerFactory::class,
                ],
            ],
        ];
    }
}
