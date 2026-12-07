<?php

declare(strict_types=1);

namespace App;

use App\Handler\SearchHandler;
use App\Handler\SearchHandlerFactory;

/** @api */
final class SearchConfigProvider
{
    /** @return array<string, mixed> */
    public function __invoke(): array
    {
        return [
            'dependencies' => [
                'factories' => [
                    SearchHandler::class => SearchHandlerFactory::class,
                ],
            ],
        ];
    }
}
