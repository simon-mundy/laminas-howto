<?php

declare(strict_types=1);

namespace App;

use App\Forms\Profile\DemoProfileProvider;
use App\Forms\Profile\ProfileProviderInterface;
use App\Handler\ProfileHandler;
use App\Handler\ProfileHandlerFactory;
use Laminas\ServiceManager\Factory\InvokableFactory;

/** @api */
final class ProfileConfigProvider
{
    /** @return array<string, mixed> */
    public function __invoke(): array
    {
        return [
            'dependencies' => [
                'aliases'   => [
                    ProfileProviderInterface::class => DemoProfileProvider::class,
                ],
                'factories' => [
                    DemoProfileProvider::class => InvokableFactory::class,
                    ProfileHandler::class      => ProfileHandlerFactory::class,
                ],
            ],
        ];
    }
}
