<?php

declare(strict_types=1);

namespace App;

use App\Handler\ContactHandler;
use App\Handler\ContactHandlerFactory;

/** @api */
final class ContactConfigProvider
{
    /** @return array<string, mixed> */
    public function __invoke(): array
    {
        return [
            'dependencies' => [
                'factories' => [
                    ContactHandler::class => ContactHandlerFactory::class,
                ],
            ],
        ];
    }
}
