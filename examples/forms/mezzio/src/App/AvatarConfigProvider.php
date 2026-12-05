<?php

declare(strict_types=1);

namespace App;

use App\Handler\AvatarHandler;
use App\Handler\AvatarHandlerFactory;

/** @api */
final class AvatarConfigProvider
{
    /** @return array<string, mixed> */
    public function __invoke(): array
    {
        return [
            'dependencies' => [
                'factories' => [
                    AvatarHandler::class => AvatarHandlerFactory::class,
                ],
            ],
        ];
    }
}
